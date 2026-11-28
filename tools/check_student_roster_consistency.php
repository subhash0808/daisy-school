<?php
// CLI-only: execute actual model reads in a read-only database transaction.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', dirname(__DIR__) . '/system/');
define('APPPATH', dirname(__DIR__) . '/application/');
define('ENVIRONMENT', 'testing');
function log_message($level, $message) {}
function show_error($message) { throw new RuntimeException(is_array($message) ? implode(' ', $message) : $message); }
function is_php($version) { return version_compare(PHP_VERSION, $version, '>='); }
class CI_Model { public $db; public $setting_model; public $customfield_model; public $customlib; public $student_model; public function __construct() {} }
class MY_Model extends CI_Model {}
require BASEPATH . 'database/DB.php';
require APPPATH . 'models/Student_model.php';
require APPPATH . 'models/Examgroupstudent_model.php';
require APPPATH . 'models/Examstudent_model.php';
$config = require APPPATH . 'config/database_local.php';
$config += array('dbdriver'=>'mysqli', 'db_debug'=>false, 'pconnect'=>false, 'char_set'=>'utf8mb4', 'dbcollat'=>'utf8mb4_general_ci');
$db = DB($config, true);
$db->query('START TRANSACTION READ ONLY');
class RosterDependencies {
    public $session;
    public function getCurrentSession() { return $this->session; }
    public function getDateYmd() { return date('Y-m-d'); }
    public function get_custom_fields($a, $b) { return array(); }
    public function getUserData() { return array('id'=>0, 'role_id'=>1, 'class_teacher'=>'no'); }
}
$deps = new RosterDependencies();
$deps->session = (int) $db->query('SELECT session_id FROM sch_settings ORDER BY id LIMIT 1')->row()->session_id;
function rosterModel($class, $db, $deps) {
    $model = (new ReflectionClass($class))->newInstanceWithoutConstructor();
    $model->db = $db; $model->setting_model = $deps; $model->customfield_model = $deps; $model->customlib = $deps;
    $model->__construct();
    return $model;
}
function rosterIds($rows) {
    $ids = array();
    foreach ($rows as $row) { $row = (array) $row; $ids[] = (int) ($row['student_id'] ?? $row['id']); }
    sort($ids); return $ids;
}
try {
    $students = rosterModel('Student_model', $db, $deps);
    $exams = rosterModel('Examgroupstudent_model', $db, $deps);
    $print = rosterModel('Examstudent_model', $db, $deps);
    $print->student_model = $students;
    $groups = $db->query('SELECT DISTINCT class_id, section_id FROM student_session WHERE session_id=' . $deps->session)->result();
    $exam_rows = $db->where('session_id', $deps->session)->get('exam_group_class_batch_exams')->result();
    $mismatches = 0; $checked = 0;
    foreach ($groups as $group) {
        $search = $students->searchByClassSection($group->class_id, $group->section_id);
        $attendance = $students->newSearchByClassSectionWithSession($group->class_id, $group->section_id, $deps->session);
        $search_ids = rosterIds($search); $attendance_ids = rosterIds($attendance);
        $rolls = array_column($search, 'roll_no', 'id');
        foreach ($attendance as $row) {
            if (isset($rolls[$row['id']]) && (string) $rolls[$row['id']] !== (string) $row['roll_no']) throw new RuntimeException('Search/attendance roll mismatch');
        }
        if ($search_ids !== $attendance_ids) { $mismatches++; echo "SEARCH/ATTENDANCE DIFFER: class={$group->class_id}, section={$group->section_id}, search=" . count($search_ids) . ', attendance=' . count($attendance_ids) . PHP_EOL; }
        foreach ($exam_rows as $exam) {
            if (in_array('--before', $GLOBALS['argv'], true)) {
                $cards = $exams->searchExamStudents($exam->exam_group_id, $exam->id, $group->class_id, $group->section_id, $deps->session);
            } else {
                $cards = $print->getStudentsAdmitCardByExamAndStudentID($search_ids, $exam->id, 'roll_no', $group->class_id, $group->section_id, $deps->session);
            }
            $checked++;
            if (rosterIds($cards) !== $search_ids) { $mismatches++; echo "ADMIT DIFFER: exam={$exam->id}, class={$group->class_id}, section={$group->section_id}, search=" . count($search_ids) . ', admit=' . count($cards) . PHP_EOL; }
            if (!in_array('--before', $argv, true)) {
                $list = $students->getActiveAdmitCardStudents($group->class_id, $group->section_id, $deps->session);
                if (rosterIds($list) !== $search_ids) throw new RuntimeException('Admit list mismatch');
                foreach ($cards as $card) if ((string) $rolls[$card->student_id] !== (string) $card->new_roll_no) throw new RuntimeException('Print roll mismatch');
                $subset = array_slice($search_ids, 0, 2);
                $printed = $print->getStudentsAdmitCardByExamAndStudentID(array_merge($subset, $subset, array(-1)), $exam->id, 'roll_no', $group->class_id, $group->section_id, $deps->session);
                if (rosterIds($printed) !== $subset) throw new RuntimeException('Selected subset or duplicate filtering failed');
                if ($print->getStudentsAdmitCardByExamAndStudentID($search_ids, $exam->id, 'roll_no', $group->class_id, $group->section_id, 999999)) throw new RuntimeException('Wrong-session printing allowed');
            }
        }
    }
    echo "Session={$deps->session}; class/sections=" . count($groups) . "; exam scopes={$checked}; mismatches={$mismatches}\n";
    if (!in_array('--before', $argv, true)) {
        $full = $students->searchFullText('');
        $all = $students->newSearchByClassSectionWithSession(null, null, $deps->session);
        if (rosterIds($full) !== rosterIds($all)) throw new RuntimeException('Full-text roster mismatch');
        echo "PASS: same student IDs and rolls, selected subset, no duplicate prints, session isolation, full-text roster. No DB writes.\n";
    }
    if (!in_array('--before', $argv, true) && $mismatches) throw new RuntimeException('Roster mismatch');
} finally { $db->query('ROLLBACK'); }
