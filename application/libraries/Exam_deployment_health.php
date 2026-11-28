<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Exam_deployment_health
{
    public static function compare(array $contract, array $actual)
    {
        $findings = array();
        $tables = isset($actual['tables']) ? $actual['tables'] : array();
        $columns = isset($actual['columns']) ? $actual['columns'] : array();
        $indexes = isset($actual['indexes']) ? $actual['indexes'] : array();

        foreach ($contract['tables'] as $table => $requiredColumns) {
            if (!isset($tables[$table])) {
                $findings[] = self::finding('FAIL', 'table', $table, 'Missing table');
                continue;
            }
            foreach ($requiredColumns as $column) {
                if (!isset($columns[$table][$column])) {
                    $findings[] = self::finding('FAIL', 'column', $table . '.' . $column, 'Missing column');
                }
            }
        }

        foreach ($contract['types'] as $path => $expectedType) {
            list($table, $column) = explode('.', $path, 2);
            if (isset($columns[$table][$column]) && strtolower($columns[$table][$column]['data_type']) !== strtolower($expectedType)) {
                $findings[] = self::finding('FAIL', 'type', $path,
                    'Expected ' . $expectedType . ', found ' . $columns[$table][$column]['data_type']);
            }
        }

        foreach ($contract['indexes'] as $table => $requiredIndexes) {
            if (!isset($tables[$table])) {
                continue;
            }
            foreach ($requiredIndexes as $name => $expectedColumns) {
                if (!isset($indexes[$table][$name])) {
                    $findings[] = self::finding('WARN', 'index', $table . '.' . $name, 'Missing index');
                    continue;
                }
                $found = $indexes[$table][$name];
                $uniqueExpected = strpos($name, 'uq_') === 0;
                if ($found['columns'] !== $expectedColumns || ($uniqueExpected && !$found['unique'])) {
                    $findings[] = self::finding('FAIL', 'index', $table . '.' . $name,
                        'Index definition differs: expected ' . implode(', ', $expectedColumns)
                        . ($uniqueExpected ? ' (unique)' : '') . ', found ' . implode(', ', $found['columns'])
                        . ($found['unique'] ? ' (unique)' : '') . '.');
                }
            }
        }

        foreach ($contract['transactionalTables'] as $table) {
            if (isset($tables[$table]) && strtoupper($tables[$table]['engine']) !== 'INNODB') {
                $findings[] = self::finding('FAIL', 'engine', $table,
                    'Expected InnoDB, found ' . $tables[$table]['engine']);
            }
        }
        return $findings;
    }

    public function inspect($db, $root)
    {
        $findings = array();
        $metadataFile = APPPATH . 'config/exam_deployment_manifest.php';
        if (is_file($metadataFile)) {
            $metadata = require $metadataFile;
        } else {
            $sourceContract = $root . '/deployment/exam_schema_contract.json';
            $metadata = is_file($sourceContract)
                ? array('contract' => json_decode(file_get_contents($sourceContract), true)) : null;
            $findings[] = self::finding('WARN', 'release', 'deployment manifest',
                'Deployed release metadata is unavailable; file and migration checksum checks are incomplete.');
        }
        if (!is_array($metadata) || empty($metadata['contract']['tables'])) {
            throw new RuntimeException('Exam schema contract is missing or invalid. Deploy the complete release.');
        }
        $contract = $metadata['contract'];
        if (isset($metadata['files'])) {
            foreach ($metadata['files'] as $entry) {
                $relative = $entry['path'];
                if (!preg_match('~^application/(controllers|models|libraries|views|language/English/app_files)/[A-Za-z0-9_/.-]+\.php$~', $relative)
                    || strpos($relative, '..') !== false) {
                    throw new RuntimeException('Invalid deployment manifest file path.');
                }
                $file = $root . '/' . $relative;
                if (!is_file($file)) {
                    $findings[] = self::finding('FAIL', 'file', $relative, 'Missing deployed file');
                } elseif (!hash_equals($entry['sha256'], hash_file('sha256', $file))) {
                    $findings[] = self::finding('FAIL', 'file', $relative, 'Deployed file differs from release');
                }
            }
        }

        $actual = array('tables' => array(), 'columns' => array(), 'indexes' => array());
        foreach ($this->rows($db, 'SELECT TABLE_NAME, ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()') as $row) {
            $actual['tables'][$row['TABLE_NAME']] = array('engine' => (string) $row['ENGINE']);
        }
        foreach ($this->rows($db, 'SELECT TABLE_NAME, COLUMN_NAME, DATA_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE()') as $row) {
            $actual['columns'][$row['TABLE_NAME']][$row['COLUMN_NAME']] = array('data_type' => $row['DATA_TYPE']);
        }
        foreach ($this->rows($db, 'SELECT TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX, COLUMN_NAME, NON_UNIQUE FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX') as $row) {
            $table = $row['TABLE_NAME'];
            $name = $row['INDEX_NAME'];
            if (!isset($actual['indexes'][$table][$name])) {
                $actual['indexes'][$table][$name] = array('columns' => array(), 'unique' => (int) $row['NON_UNIQUE'] === 0);
            }
            $actual['indexes'][$table][$name]['columns'][] = $row['COLUMN_NAME'];
        }
        $findings = array_merge($findings, self::compare($contract, $actual));

        if (!isset($actual['tables']['app_schema_migrations'])) {
            $findings[] = self::finding('WARN', 'migration', 'app_schema_migrations', 'No migration ledger; review the schema report.');
        } elseif (!isset($actual['columns']['app_schema_migrations']['migration_name'], $actual['columns']['app_schema_migrations']['checksum'])) {
            $findings[] = self::finding('FAIL', 'migration', 'app_schema_migrations', 'Ledger columns are missing.');
        } elseif (isset($metadata['migrations'])) {
            $applied = array();
            foreach ($this->rows($db, 'SELECT migration_name, checksum FROM app_schema_migrations') as $row) {
                $applied[$row['migration_name']] = strtolower($row['checksum']);
            }
            foreach ($metadata['migrations'] as $migration) {
                $name = $migration['path'];
                if (!isset($applied[$name])) {
                    $findings[] = self::finding('WARN', 'migration', $name, 'Not recorded in migration ledger; schema checks are authoritative.');
                } elseif (!hash_equals($migration['sha256'], $applied[$name])) {
                    $findings[] = self::finding('FAIL', 'migration', $name, 'Recorded migration checksum differs from this release.');
                }
            }
        }

        $checks = array(
            array(array('student_session.StreamId', 'streams.id'),
                'SELECT COUNT(*) AS total FROM student_session ss LEFT JOIN streams st ON st.id = ss.StreamId WHERE ss.StreamId > 0 AND st.id IS NULL', 'student_session.orphan_stream'),
            array(array('exam_group_class_batch_exam_students.student_session_id', 'student_session.id'),
                'SELECT COUNT(*) AS total FROM exam_group_class_batch_exam_students es LEFT JOIN student_session ss ON ss.id = es.student_session_id WHERE es.student_session_id > 0 AND ss.id IS NULL', 'exam_roster.orphan_student_session'),
            array(array('exam_group_exam_results.exam_group_class_batch_exam_student_id', 'exam_group_class_batch_exam_students.id'),
                'SELECT COUNT(*) AS total FROM exam_group_exam_results r LEFT JOIN exam_group_class_batch_exam_students es ON es.id = r.exam_group_class_batch_exam_student_id WHERE es.id IS NULL', 'exam_results.orphan_roster'),
            array(array('academic_class_subject_orders.class_section_id', 'academic_class_subject_orders.display_order'),
                'SELECT COUNT(*) AS total FROM (SELECT class_section_id, display_order FROM academic_class_subject_orders GROUP BY class_section_id, display_order HAVING COUNT(*) > 1) duplicate_orders', 'academic_subjects.duplicate_order'),
        );
        foreach ($checks as $check) {
            $ready = true;
            foreach ($check[0] as $dependency) {
                list($table, $column) = explode('.', $dependency, 2);
                if (!isset($actual['columns'][$table][$column])) { $ready = false; break; }
            }
            if (!$ready) { continue; }
            try {
                $rows = $this->rows($db, $check[1]);
                $count = (int) $rows[0]['total'];
                if ($count > 0) {
                    $findings[] = self::finding('WARN', 'data', $check[2], $count . ' affected row(s); review before deploying.');
                }
            } catch (Throwable $error) {
                $findings[] = self::finding('WARN', 'data', $check[2], 'Could not complete this data check.');
            }
        }
        $summary = array('PASS' => 0, 'WARN' => 0, 'FAIL' => 0);
        foreach ($findings as $finding) { $summary[$finding['status']]++; }
        return array('release' => $contract['version'], 'database' => (string) $db->database,
            'status' => $summary['FAIL'] ? 'FAIL' : ($summary['WARN'] ? 'WARN' : 'PASS'),
            'summary' => $summary, 'findings' => $findings);
    }

    private function rows($db, $sql)
    {
        $query = $db->query($sql);
        if ($query === false) { throw new RuntimeException('A database health query failed.'); }
        return $query->result_array();
    }

    private static function finding($status, $kind, $item, $detail)
    {
        return array('status' => $status, 'kind' => $kind, 'item' => $item, 'detail' => $detail);
    }
}
