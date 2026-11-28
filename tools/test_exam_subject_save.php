<?php
// CLI-only fixture tests. No real database connection is made.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', __DIR__);
class CI_Model { public $db; public function __construct() {} }
class Admin_Controller extends stdClass {}
$events = array();
function log_message($level, $message) { $GLOBALS['events'][] = $message; }
require dirname(__DIR__) . '/application/models/Examsubject_model.php';
require dirname(__DIR__) . '/application/controllers/admin/Examgroup.php';
function check($condition, $message) { if (!$condition) { throw new RuntimeException($message); } }
class ResultFixture {
    private $rows;
    public function __construct($rows) { $this->rows = $rows; }
    public function result_array() { return $this->rows; }
    public function num_rows() { return count($this->rows); }
}
class DbFixture {
    public $database = 'fixture_only';
    public $db_debug = true;
    public $fail = '';
    public $calls = array();
    public $verify_count = 1;
    public $delete_rows = array();
    public $used_count = 0;
    public $gets = 0;
    public $transaction_ok = true;
    public function trans_begin() { $this->calls[] = 'begin'; return $this->fail !== 'begin'; }
    public function trans_commit() { $this->calls[] = 'commit'; return $this->fail !== 'commit'; }
    public function trans_rollback() { $this->calls[] = 'rollback'; return true; }
    public function trans_status() { return $this->transaction_ok; }
    public function insert($table, $row) { $this->calls[] = 'insert'; return $this->fail !== 'insert'; }
    public function insert_id() { return 44; }
    public function affected_rows() { return 1; }
    public function update_batch($table, $rows, $key) { $this->calls[] = 'update'; return $this->fail === 'update' ? false : 0; }
    public function select($value, $escape = true) { return $this; }
    public function where($key, $value) { return $this; }
    public function where_in($key, $value) { return $this; }
    public function where_not_in($key, $value) { return $this; }
    public function group_by($key) { return $this; }
    public function get($table) {
        $this->gets++;
        if ($this->fail === 'query') { return false; }
        return new ResultFixture($this->gets === 1 ? $this->delete_rows : array_fill(0, $this->verify_count, array('id' => 44)));
    }
    public function count_all_results($table) { return $this->used_count; }
    public function delete($table) { $this->calls[] = 'delete'; return $this->fail !== 'delete'; }
    public function error() { return array('code' => $this->fail ? 1054 : 0, 'message' => 'PRIVATE SQL MUST NOT BE LOGGED'); }
}
function modelFixture() { $model = new Examsubject_model(); $model->db = new DbFixture(); return $model; }
class InputFixture {
    public function post($key) {
        $post = array('examgroup_id' => 20, 'exam_group_class_batch_exam_id' => 1,
            'class_id' => 1, 'section_id' => 1, 'rows' => array());
        return isset($post[$key]) ? $post[$key] : null;
    }
}
class PassFixture {
    public function hasPrivilege($a, $b) { return true; }
    public function set_rules($a, $b, $c) {}
    public function run() { return true; }
    public function line($key) { return $key; }
    public function getExamByID($id) { return (object) array('exam_group_id' => 20, 'session_id' => 21); }
    public function getClassSectionSubjects($a, $b, $c) { return array(); }
}
try {
    $m = modelFixture();
    check(!$m->add(array(), array(), array(), 1, 1, 1)['status'], 'Empty submission accepted');
    check(empty($m->db->calls), 'Empty submission touched database');
    $m = modelFixture();
    check(!$m->add(array(array('subject_id' => 2)), array(), array(), 1, 0, 0)['status'], 'Missing scope accepted');
    check(empty($m->db->calls), 'Missing scope touched database');
    $m = modelFixture();
    check($m->add(array(array('subject_id' => 2)), array(), array(), 1, 1, 1)['status'], 'Valid insert failed');
    check(in_array('commit', $m->db->calls, true) && $m->db->db_debug, 'Commit/debug restore missing');
    $m = modelFixture();
    check($m->add(array(), array(array('id' => 44)), array(44), 1, 1, 1)['status'], 'Unchanged update incorrectly failed');
    check(empty($GLOBALS['events']), 'Normal save or validation creates diagnostic log noise');
    foreach (array('begin', 'insert', 'query', 'commit') as $failure) {
        $m = modelFixture(); $m->db->fail = $failure;
        check(!$m->add(array(array('subject_id' => 2)), array(), array(), 1, 1, 1)['status'], 'Failure returned success: ' . $failure);
        check($m->db->db_debug, 'db_debug not restored: ' . $failure);
        if ($failure !== 'begin') { check(in_array('rollback', $m->db->calls, true), 'Missing rollback: ' . $failure); }
    }
    $m = modelFixture(); $m->db->fail = 'update';
    check(!$m->add(array(), array(array('id' => 44)), array(44), 1, 1, 1)['status'], 'Failed update accepted');
    $m = modelFixture(); $m->db->verify_count = 0;
    check(!$m->add(array(array('subject_id' => 2)), array(), array(), 1, 1, 1)['status'], 'Missing persisted row accepted');
    check(!in_array('commit', $m->db->calls, true), 'Missing row committed');
    $m = modelFixture(); $m->db->delete_rows = array(array('id' => 88)); $m->db->used_count = 1;
    check(!$m->add(array(array('subject_id' => 2)), array(), array(), 1, 1, 1)['status'], 'Saved-mark deletion accepted');
    check(!in_array('delete', $m->db->calls, true), 'Saved marks were deleted');
    $failure_count = count($GLOBALS['events']);
    $controller = (new ReflectionClass('Examgroup'))->newInstanceWithoutConstructor();
    $controller->db = new DbFixture();
    $controller->input = new InputFixture();
    $controller->rbac = $controller->lang = $controller->form_validation = new PassFixture();
    $controller->examgroup_model = $controller->batchsubject_model = new PassFixture();
    ob_start(); $controller->addexamsubject(); $response = json_decode(ob_get_clean(), true);
    check($response['status'] === '0', 'Controller accepted empty rows');
    check(empty($controller->db->calls), 'Controller empty submission touched DB');
    $log = implode("\n", $GLOBALS['events']);
    check(count($GLOBALS['events']) === $failure_count, 'Controller empty-save validation logged routine data');
    check(strpos($log, '[EXAM_SUBJECT_SAVE]') !== false, 'Actual failures are not logged');
    check(strpos($log, 'EXAM_SUBJECT_TRACE') === false, 'Diagnostic logs remain');
    check(!method_exists('Examsubject_model', 'traceLoadScope'), 'Diagnostic database query remains');
    $controller_source = file_get_contents(dirname(__DIR__) . '/application/controllers/admin/Examgroup.php');
    check(strpos($controller_source, 'examSubjectTrace') === false && strpos($controller_source, 'traceLoadScope') === false, 'Controller still uses tracing');
    check(strpos($log, 'PRIVATE SQL') === false, 'SQL leaked into log');
    echo "PASS: controller empty-save guard, model insert/update verification and commit.\n";
    echo "PASS: query/insert/update/commit failure, rollback and saved-mark protection.\n";
    echo "PASS: routine traces/diagnostic query removed, actual errors logged, DB debug restored. No real DB accessed.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL); exit(1);
}
