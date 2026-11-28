<?php
// Uses connection-local TEMPORARY tables for migration/model tests; real rows are never written.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) return false;
    throw new ErrorException($message, 0, $severity, $file, $line);
});
require __DIR__ . '/install_exam_help.php';
function checkHelp($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
}
function log_message($level, $message) {}
function is_php($version) { return version_compare(PHP_VERSION, $version, '>='); }
function show_error($message) { throw new RuntimeException($message); }
class MY_Model { public $db; }

try {
    $articles = examHelpArticles();
    $slugs = array_column($articles, 'slug');
    checkHelp(count($articles) === 17, 'Expected 17 ordered exam guides.');
    foreach ($articles as $index => $article) {
        checkHelp($article['sort_order'] === $index, 'Guide order mismatch.');
        checkHelp(strpos($article['content'], '<ol>') !== false, 'Numbered process missing: ' . $article['slug']);
        checkHelp(str_word_count(strip_tags($article['content'])) >= 200, 'Guide lacks detail: ' . $article['slug']);
        checkHelp(!preg_match('#localhost|jsprsoft|mountlitera|<script|<iframe|onclick=#i', $article['content']), 'Unsafe or school-specific content.');
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<!doctype html><html><body>' . $article['content'] . '</body></html>');
        $errors = libxml_get_errors();
        libxml_clear_errors();
        foreach ($errors as $error) {
            // libxml's HTML4 parser does not recognize these valid HTML5 elements.
            checkHelp(strpos($error->message, 'Tag details invalid') !== false || strpos($error->message, 'Tag summary invalid') !== false,
                'Malformed article HTML: ' . trim($error->message));
        }
        foreach ($dom->getElementsByTagName('a') as $link) {
            $href = $link->getAttribute('href');
            checkHelp($href === '../../helpcenter?category=examination' || in_array($href, $slugs, true), 'Broken guide link: ' . $href);
        }
    }
    echo 'PASS: 17 guides, ordered steps, HTML, portable links and no school-specific data.' . PHP_EOL;
    define('BASEPATH', dirname(__DIR__) . '/system/');
    define('APPPATH', dirname(__DIR__) . '/application/');
    define('ENVIRONMENT', 'production');
    require APPPATH . 'config/database.php';
    require BASEPATH . 'database/DB.php';
    $connection = DB($db[$active_group], true);
    $mysqli = $connection->conn_id;
    checkHelp($mysqli instanceof mysqli, 'Database connection unavailable.');
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    // MySQL/MariaDB resolve these names to this connection's temporary tables only.
    foreach (array('help_categories','help_articles','help_user_progress') as $table) {
        $schema = $mysqli->query('SHOW CREATE TABLE ' . $table)->fetch_assoc();
        $ddl = preg_replace('/^CREATE TABLE /', 'CREATE TEMPORARY TABLE ', $schema['Create Table'], 1);
        checkHelp(strpos($ddl, 'CREATE TEMPORARY TABLE ') === 0, 'Cannot isolate table: ' . $table);
        checkHelp($mysqli->query($ddl), 'Temporary-table setup failed: ' . $table);
        checkHelp((int) $mysqli->query('SELECT COUNT(*) AS n FROM ' . $table)->fetch_assoc()['n'] === 0,
            'Refusing fixture writes: temporary table is not empty.');
    }
    $mysqli->query("INSERT INTO help_categories (id,name,slug) VALUES (5,'Examination','examination'),(99,'Other','other')");
    $mysqli->query("INSERT INTO help_articles (id,category_id,title,slug,content,roles) VALUES (6,5,'Old exam guide','exam-result-workflow','Old content','all'),(999,99,'Unrelated custom guide','custom-guide','Do not change','admin')");
    $mysqli->query("INSERT INTO help_user_progress (staff_id,article_id,is_completed) VALUES (77,6,1)");
    $before = $mysqli->query('SELECT * FROM help_articles WHERE id=999')->fetch_assoc();
    $progress_before = $mysqli->query('SELECT * FROM help_user_progress')->fetch_all(MYSQLI_ASSOC);
    $sqls = examHelpSqlStatements($articles);
    $first_ids = null;
    foreach (array('first import', 're-import') as $run) {
        $mysqli->begin_transaction();
        foreach ($sqls as $sql) checkHelp($mysqli->query($sql), 'Migration statement failed.');
        $mysqli->commit();
        $ids = $mysqli->query('SELECT id,slug FROM help_articles ORDER BY id')->fetch_all(MYSQLI_ASSOC);
        checkHelp(count($ids) === 18, 'Duplicate/missing article on ' . $run . ': ' . json_encode($ids));
        if ($first_ids !== null) checkHelp($ids === $first_ids, 'Re-import changed article IDs.');
        $first_ids = $ids;
        checkHelp($mysqli->query('SELECT * FROM help_articles WHERE id=999')->fetch_assoc() === $before, 'Unrelated content modified.');
        checkHelp($mysqli->query('SELECT * FROM help_user_progress')->fetch_all(MYSQLI_ASSOC) === $progress_before, 'Progress modified.');
    }
    require APPPATH . 'models/Helpcenter_model.php';
    $model = new Helpcenter_model();
    $model->db = $connection;
    foreach (array('teacher', 'admin', 'super_admin', 'accountant') as $role) {
        $rows = $model->getArticles(array('category_slug' => 'examination', 'role' => $role));
        checkHelp(array_column($rows, 'slug') === $slugs, 'Visibility/order mismatch for ' . $role);
    }
    checkHelp((int) $model->getArticleBySlug('exam-result-workflow', 'teacher')['id'] === 6, 'Start guide ID was not preserved.');
    checkHelp($model->getArticleBySlug('custom-guide', 'teacher') === array(), 'Existing role restrictions regressed.');
    $searches = array('partial save'=>'exam-student-marks-entry','A3'=>'exam-a3-patrak-print','Grade Only'=>'exam-student-grade-entry','CCE'=>'exam-cce-weightage-mapping');
    foreach ($searches as $term => $slug) {
        $results = $model->getArticles(array('role' => 'teacher', 'search' => $term));
        checkHelp(in_array($slug, array_column($results, 'slug'), true), 'Missing search result: ' . $term);
        checkHelp(count($results) < 17, 'Guide contents polluted every search: ' . $term);
    }
    $contexts = array(
        'admin/examgroup/addexam/13'=>'exam-subject-marks-configuration',
        'admin/subjectgroup'=>'exam-session-subject-mapping',
        'admin/examworkspace/cce'=>'exam-cce-weightage-mapping',
        'admin/examworkspace/marks'=>'exam-student-marks-entry',
        'admin/examworkspace/grades'=>'exam-student-grade-entry',
        'admin/examworkspace/generate'=>'exam-generate-result-scope',
        'admin/examworkspace/header'=>'exam-school-header-templates',
        'admin/examworkspace/summary'=>'exam-class-summary-check',
        'admin/examworkspace/marksheet'=>'exam-a4-marksheet-print',
        'admin/examworkspace/patrak'=>'exam-a3-patrak-print',
        'admin/examresult'=>'exam-result-screens-rules',
        'admin/grade'=>'exam-result-screens-rules',
        'admin/examresult/admitcard'=>'exam-schedule-admit-cards',
        'admin/exam_schedule'=>'exam-schedule-admit-cards',
    );
    foreach ($contexts as $path => $slug) {
        checkHelp(in_array($slug, array_column($model->getContextArticles($path, 'teacher'), 'slug'), true), 'Screen help missing within first 8: ' . $path);
    }
    checkHelp($model->getProgressMap(77) === array(6 => true), 'Existing completion no longer visible.');
    checkHelp($model->toggleProgress(77, 6) === false && $model->toggleProgress(77, 6) === true, 'Completion toggle failed in temporary fixture.');
    echo 'PASS: repeat import, stable IDs, unrelated content/progress, actual Helpcenter model search, roles, 14 contexts and completion toggle.' . PHP_EOL;
    $mysqli->close();
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
