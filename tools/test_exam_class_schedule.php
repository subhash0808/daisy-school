<?php
// Fixture-only regression test. No school database is opened.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', __DIR__);
class CI_Model { public $db; public function __construct() {} }
class Admin_Controller {}
function log_message($level, $message) {}
require dirname(__DIR__) . '/application/models/Examsubject_model.php';
require dirname(__DIR__) . '/application/controllers/admin/Examgroup.php';

function ensure($condition, $message) {
    if (!$condition) { throw new RuntimeException($message); }
}
class ClassScheduleRows {
    private $rows;
    public function __construct($rows) { $this->rows = $rows; }
    public function result_array() { return $this->rows; }
}
class ClassScheduleDb {
    public $db_debug = true;
    public $scopes = array();
    public $existing = array();
    public $saved_marks = 0;
    public $verify_count = 0;
    public $fail_insert = false;
    public $events = array();
    public $inserted = array();
    public $updated = array();
    public $removed = array();
    private $last_where_in = array();
    public function table_exists($table) { return true; }
    public function trans_begin() { $this->events[] = 'begin'; return true; }
    public function trans_commit() { $this->events[] = 'commit'; return true; }
    public function trans_rollback() { $this->events[] = 'rollback'; return true; }
    public function trans_status() { return true; }
    public function query($sql, $params) {
        return new ClassScheduleRows(strpos($sql, 'exam_roster_scopes') !== false ? $this->scopes : $this->existing);
    }
    public function where($field, $value) { return $this; }
    public function where_in($field, $value) { $this->last_where_in = $value; return $this; }
    public function count_all_results($table) {
        return $table === 'exam_group_exam_results' ? $this->saved_marks : $this->verify_count;
    }
    public function update($table, $row) { $this->events[] = 'update'; $this->updated[] = $row; return true; }
    public function insert($table, $row) {
        $this->events[] = 'insert';
        $this->inserted[] = $row;
        return !$this->fail_insert;
    }
    public function insert_id() { return 500 + count($this->inserted); }
    public function delete($table) { $this->events[] = 'delete'; $this->removed = $this->last_where_in; return true; }
}
class ClassScheduleSections {
    public function getClassBySection($class_id) {
        return array(array('section_id' => 1, 'section' => 'A'), array('section_id' => 2, 'section' => 'B'));
    }
}
class ClassScheduleSubjects {
    public function getClassSectionSubjects($class_id, $section_id, $session_id) {
        $common = array('id' => 10, 'name' => 'HINDI', 'display_order' => 1);
        return $section_id === 1 ? array($common) : array($common, array('id' => 20, 'name' => 'BIOLOGY', 'display_order' => 2));
    }
}

try {
    $template = array(
        'subject_id' => 10, 'date_from' => '2026-09-25', 'time_from' => '09:00',
        'max_marks' => 100, 'min_marks' => 30, 'room_no' => 'do not copy',
    );
    $model = new Examsubject_model();
    $model->db = new ClassScheduleDb();
    $model->db->scopes = array(
        array('section_id' => 1, 'roster_status' => 'schedule_ready'),
        array('section_id' => 2, 'roster_status' => 'draft'),
    );
    $model->db->existing = array(
        array('id' => 101, 'section_id' => 1, 'subject_id' => 10, 'room_no' => 'A-1'),
        array('id' => 102, 'section_id' => 2, 'subject_id' => 10, 'room_no' => 'B-1'),
    );
    $model->db->verify_count = 2;
    ensure($model->saveClassSchedule(array($template), 52, 23, array(1 => array(10 => 1), 2 => array(10 => 2)), array(10))['status'], 'Two-section update failed');
    ensure(count($model->db->updated) === 2, 'Both sections were not updated');
    ensure($model->db->updated[0]['room_no'] === 'A-1' && $model->db->updated[1]['room_no'] === 'B-1', 'Section room numbers were overwritten');
    ensure($model->db->updated[0]['subject_order'] === 1 && $model->db->updated[1]['subject_order'] === 2, 'Section-specific subject order was lost');
    ensure(end($model->db->events) === 'commit' && $model->db->db_debug, 'Commit or db_debug restore failed');

    $model->db = new ClassScheduleDb();
    $model->db->scopes = array(array('section_id' => 1, 'roster_status' => 'locked'));
    ensure(!$model->saveClassSchedule(array($template), 52, 23, array(1 => array(10 => 1)), array(10))['status'], 'Locked roster changed');
    ensure(in_array('rollback', $model->db->events, true) && !in_array('update', $model->db->events, true), 'Locked roster was not protected');

    $model->db = new ClassScheduleDb();
    $model->db->existing = array(array('id' => 101, 'section_id' => 1, 'subject_id' => 10, 'room_no' => 'A-1'));
    $model->db->saved_marks = 1;
    ensure(!$model->saveClassSchedule(array($template), 52, 23, array(1 => array(10 => 1)), array(10))['status'], 'Saved marks changed');
    ensure(in_array('rollback', $model->db->events, true) && !in_array('update', $model->db->events, true), 'Saved marks guard failed');

    $model->db = new ClassScheduleDb();
    $model->db->fail_insert = true;
    ensure(!$model->saveClassSchedule(array($template), 52, 23, array(1 => array(10 => 1)), array())['status'], 'Failed insert committed');
    ensure(in_array('rollback', $model->db->events, true) && !in_array('commit', $model->db->events, true), 'Insert failure was not rolled back');

    $model->db = new ClassScheduleDb();
    ensure(!$model->saveClassSchedule(array($template), 52, 23, array(1 => array(20 => 1)), array())['status'], 'Unassigned subject was applied to a section');
    ensure(empty($model->db->events), 'Invalid scope changed the database');

    $model->db = new ClassScheduleDb();
    $model->db->existing = array(
        array('id' => 101, 'section_id' => 1, 'subject_id' => 10, 'room_no' => 'A-1'),
        array('id' => 102, 'section_id' => 1, 'subject_id' => 20, 'room_no' => 'A-2'),
        array('id' => 103, 'section_id' => 1, 'subject_id' => 30, 'room_no' => 'A-3'),
    );
    $model->db->verify_count = 1;
    ensure($model->saveClassSchedule(array($template), 52, 23, array(1 => array(10 => 1, 20 => 2, 30 => 3)), array(10, 20))['status'], 'Managed removal failed');
    ensure($model->db->removed === array(102), 'Unmanaged subject was removed or selected subject was retained');

    $controller = (new ReflectionClass('Examgroup'))->newInstanceWithoutConstructor();
    $controller->section_model = new ClassScheduleSections();
    $controller->batchsubject_model = new ClassScheduleSubjects();
    $scopes_method = new ReflectionMethod('Examgroup', 'getClassScheduleScopes');
    $scopes_method->setAccessible(true);
    $selected = $scopes_method->invoke($controller, 23, 21, array(2));
    ensure(array_keys($selected['sections']) === array(2) && $selected['section_names'] === array('B'), 'Unselected section leaked into class save');
    ensure(count($selected['subjects']) === 2, 'Selected section subject union is incomplete');

    $view = file_get_contents(dirname(__DIR__) . '/application/views/admin/examgroup/_partialexamSubjects.php');
    $script = file_get_contents(dirname(__DIR__) . '/application/views/admin/examgroup/addexam.php');
    $controller = file_get_contents(dirname(__DIR__) . '/application/controllers/admin/Examgroup.php');
    ensure(strpos($view, 'exam_subject_section_checks') !== false && strpos($view, 'subject_scope_mode') !== false, 'Visible section mode and checkboxes missing');
    ensure(strpos($view, '<form action=') < strpos($view, 'id="exam_subject_section_checks"'), 'Section checkboxes are not in the save form');
    ensure(strpos($script, 'exam-section-check:checked') !== false && strpos($script, 'section_ids') !== false, 'Selected sections not sent to server');
    ensure(strpos($script, "initExamSubjectClassSection($(this).val(), 'all', [])") !== false, 'Class change does not default to multi-section mode');
    ensure(strpos($script, "input.val(now.format(date_format_time))") !== false, 'New schedule rows do not default to the current date');
    ensure(strpos($script, "input.val(now.format('HH:mm'))") !== false, 'New schedule rows do not default to the current time');
    ensure(strpos($script, "input[name^=\"date_from_\"]').val('')") === false, 'Add All Class Subjects clears the default date');
    ensure(strpos($script, "input[name^=\"time_from\"]').val('')") === false, 'Add All Class Subjects clears the default time');
    ensure(strpos($controller, 'saveClassSchedule(') !== false && strpos($controller, 'markScheduleReady(') !== false, 'Class save/roster propagation missing');
    echo "PASS: class schedule fans out to selected sections and preserves room/order.\n";
    echo "PASS: checkbox selection limits eligible sections and preserves section-specific subject sets.\n";
    echo "PASS: managed removal preserves hidden subjects; locked scopes, saved marks, invalid eligibility and insert failures are protected. No database accessed.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
