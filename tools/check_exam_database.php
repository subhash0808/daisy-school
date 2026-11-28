<?php
// Read-only deployment check. Run the packaged copy against one school application.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/exam_schema_health.php';

function examHealthFinding(&$findings, $status, $kind, $item, $detail)
{
    $findings[] = array('status' => $status, 'kind' => $kind, 'item' => $item, 'detail' => $detail);
}

function examHealthCount(mysqli $db, array $actual, array $dependencies, $sql, $item, &$findings)
{
    foreach ($dependencies as $dependency) {
        list($table, $column) = explode('.', $dependency, 2);
        if (!isset($actual['columns'][$table][$column])) { return; }
    }
    try {
        $count = (int) $db->query($sql)->fetch_row()[0];
        if ($count > 0) {
            examHealthFinding($findings, 'WARN', 'data', $item, $count . ' affected row(s); review before deploying.');
        }
    } catch (Throwable $error) {
        examHealthFinding($findings, 'WARN', 'data', $item, 'Could not complete this data check.');
    }
}

try {
    $root = isset($argv[1]) ? realpath($argv[1]) : false;
    $expectedDb = '';
    $jsonOutput = false;
    foreach (array_slice($argv, 2) as $argument) {
        if (strpos($argument, '--expect-db=') === 0) { $expectedDb = substr($argument, 12); }
        elseif ($argument === '--json') { $jsonOutput = true; }
        else { throw new RuntimeException('Unknown option: ' . $argument); }
    }
    if ($root === false || !is_file($root . '/application/config/database.php') || $expectedDb === '') {
        throw new RuntimeException('Usage: php check_database.php /path/to/school --expect-db=DATABASE [--json]');
    }
    $manifest = json_decode(file_get_contents(__DIR__ . '/release-manifest.json'), true);
    $contract = json_decode(file_get_contents(__DIR__ . '/exam_schema_contract.json'), true);
    if (!is_array($manifest) || !is_array($contract) || empty($manifest['migrations']) || empty($contract['tables'])) {
        throw new RuntimeException('Release manifest or schema contract is missing/invalid.');
    }
    if (!hash_equals($manifest['schemaContractSha256'], hash_file('sha256', __DIR__ . '/exam_schema_contract.json'))) {
        throw new RuntimeException('Schema contract checksum differs from the release manifest.');
    }
    if (!defined('BASEPATH')) { define('BASEPATH', $root . '/system/'); }
    if (!defined('APPPATH')) { define('APPPATH', $root . '/application/'); }
    if (!defined('ENVIRONMENT')) { define('ENVIRONMENT', 'production'); }
    require $root . '/application/config/database.php';
    $config = $db[isset($active_group) ? $active_group : 'default'];
    $configuredDb = (string) $config['database'];
    if ($configuredDb !== $expectedDb) {
        throw new RuntimeException('Configured database does not match --expect-db. No connection attempted.');
    }
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connection = new mysqli($config['hostname'], $config['username'], $config['password'],
        $configuredDb, isset($config['port']) ? (int) $config['port'] : 3306);
    $connection->set_charset('utf8mb4');
    $selectedDb = (string) $connection->query('SELECT DATABASE()')->fetch_row()[0];
    if ($selectedDb !== $expectedDb) { throw new RuntimeException('Connected database differs from --expect-db.'); }

    $findings = array();
    foreach ($manifest['files'] as $entry) {
        $relative = $entry['path'];
        if (!preg_match('~^application/(controllers|models|libraries|views)/[A-Za-z0-9_/.-]+\.php$~', $relative)
            || strpos($relative, '..') !== false) { throw new RuntimeException('Invalid payload path in manifest.'); }
        $file = $root . '/' . $relative;
        if (!is_file($file)) { examHealthFinding($findings, 'FAIL', 'file', $relative, 'Missing deployed file'); }
        elseif (!hash_equals($entry['sha256'], hash_file('sha256', $file))) {
            examHealthFinding($findings, 'FAIL', 'file', $relative, 'Deployed file differs from release');
        }
    }

    $actual = array('tables' => array(), 'columns' => array(), 'indexes' => array());
    foreach ($connection->query("SELECT TABLE_NAME, ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()") as $row) {
        $actual['tables'][$row['TABLE_NAME']] = array('engine' => (string) $row['ENGINE']);
    }
    foreach ($connection->query("SELECT TABLE_NAME, COLUMN_NAME, DATA_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE()") as $row) {
        $actual['columns'][$row['TABLE_NAME']][$row['COLUMN_NAME']] = array('data_type' => $row['DATA_TYPE']);
    }
    foreach ($connection->query("SELECT TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX, COLUMN_NAME, NON_UNIQUE FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX") as $row) {
        $table = $row['TABLE_NAME'];
        $name = $row['INDEX_NAME'];
        if (!isset($actual['indexes'][$table][$name])) {
            $actual['indexes'][$table][$name] = array('columns' => array(), 'unique' => (int) $row['NON_UNIQUE'] === 0);
        }
        $actual['indexes'][$table][$name]['columns'][] = $row['COLUMN_NAME'];
    }
    $findings = array_merge($findings, examSchemaCompare($contract, $actual));

    if (!isset($actual['tables']['app_schema_migrations'])) {
        examHealthFinding($findings, 'WARN', 'migration', 'app_schema_migrations', 'No migration ledger; run upgrade_exam.sql after backup.');
    } elseif (isset($actual['columns']['app_schema_migrations']['migration_name'], $actual['columns']['app_schema_migrations']['checksum'])) {
        $applied = array();
        foreach ($connection->query('SELECT migration_name, checksum FROM app_schema_migrations') as $row) {
            $applied[$row['migration_name']] = strtolower($row['checksum']);
        }
        foreach ($manifest['migrations'] as $migration) {
            $name = $migration['path'];
            if (!isset($applied[$name])) {
                examHealthFinding($findings, 'WARN', 'migration', $name, 'Not recorded in migration ledger; schema checks are authoritative.');
            } elseif (!hash_equals($migration['sha256'], $applied[$name])) {
                examHealthFinding($findings, 'FAIL', 'migration', $name, 'Recorded migration checksum differs from this release.');
            }
        }
    } else {
        examHealthFinding($findings, 'FAIL', 'migration', 'app_schema_migrations', 'Ledger columns are missing.');
    }

    examHealthCount($connection, $actual, array('student_session.StreamId', 'streams.id'),
        'SELECT COUNT(*) FROM student_session ss LEFT JOIN streams st ON st.id = ss.StreamId WHERE ss.StreamId > 0 AND st.id IS NULL',
        'student_session.orphan_stream', $findings);
    examHealthCount($connection, $actual, array('exam_group_class_batch_exam_students.student_session_id', 'student_session.id'),
        'SELECT COUNT(*) FROM exam_group_class_batch_exam_students es LEFT JOIN student_session ss ON ss.id = es.student_session_id WHERE es.student_session_id > 0 AND ss.id IS NULL',
        'exam_roster.orphan_student_session', $findings);
    examHealthCount($connection, $actual, array('exam_group_exam_results.exam_group_class_batch_exam_student_id', 'exam_group_class_batch_exam_students.id'),
        'SELECT COUNT(*) FROM exam_group_exam_results r LEFT JOIN exam_group_class_batch_exam_students es ON es.id = r.exam_group_class_batch_exam_student_id WHERE es.id IS NULL',
        'exam_results.orphan_roster', $findings);
    examHealthCount($connection, $actual, array('academic_class_subject_orders.class_section_id', 'academic_class_subject_orders.display_order'),
        'SELECT COUNT(*) FROM (SELECT class_section_id, display_order FROM academic_class_subject_orders GROUP BY class_section_id, display_order HAVING COUNT(*) > 1) duplicate_orders',
        'academic_subjects.duplicate_order', $findings);

    $summary = array('PASS' => 0, 'WARN' => 0, 'FAIL' => 0);
    foreach ($findings as $finding) { $summary[$finding['status']]++; }
    $report = array('release' => $contract['version'], 'database' => $selectedDb,
        'status' => $summary['FAIL'] > 0 ? 'FAIL' : ($summary['WARN'] > 0 ? 'WARN' : 'PASS'),
        'summary' => $summary, 'findings' => $findings);
    if ($jsonOutput) { echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), PHP_EOL; }
    else {
        echo 'Exam deployment health: ', $report['status'], ' | database: ', $selectedDb,
            ' | fail: ', $summary['FAIL'], ' | warning: ', $summary['WARN'], PHP_EOL;
        foreach ($findings as $finding) {
            echo $finding['status'], ' ', $finding['kind'], ' ', $finding['item'], ': ', $finding['detail'], PHP_EOL;
        }
    }
    exit($summary['FAIL'] > 0 ? 2 : ($summary['WARN'] > 0 ? 1 : 0));
} catch (Throwable $error) {
    fwrite(STDERR, 'Health check could not complete: ' . $error->getMessage() . PHP_EOL);
    exit(3);
}
