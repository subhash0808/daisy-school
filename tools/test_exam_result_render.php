<?php
// Render the real Exam Result view with fixtures; no database or student data is changed.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', dirname(__DIR__) . '/system/');
define('APPPATH', dirname(__DIR__) . '/application/');
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});
function html_escape($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function base_url($path = '') { return 'http://localhost:8080/Daisy/' . $path; }
function site_url($path = '') { return base_url($path); }
function set_value($key, $default = '') { return $default; }
function form_error($key) { return ''; }
function check_result($condition, $message) {
    if (!$condition) { throw new RuntimeException($message); }
}
class ResultRenderLanguage {
    public function line($key) { return ucwords(str_replace('_', ' ', $key)); }
}
class ResultRenderCustomlib {
    public function getCSRF() { return ''; }
    public function getAppName() { return 'Sample School'; }
    public function getSchoolDateFormat() { return 'd-m-Y'; }
}
class ResultRenderRbac {
    public function hasPrivilege($key, $action) { return false; }
}
class ResultRenderView {
    public $lang;
    public $customlib;
    public $rbac;
    public function render($data) {
        $this->lang = new ResultRenderLanguage();
        $this->customlib = new ResultRenderCustomlib();
        $this->rbac = new ResultRenderRbac();
        extract($data);
        ob_start();
        try {
            include APPPATH . 'views/admin/examresult/index.php';
            return ob_get_clean();
        } catch (Throwable $error) {
            ob_end_clean();
            throw $error;
        }
    }
}

$mode = isset($argv[1]) ? $argv[1] : 'school_grade_system';
$type = $mode === 'gpa-zero-credit' ? 'gpa' : $mode;
$subjects = array();
foreach (array('HINDI', 'COMPUTER THEORY', 'SPORT', 'ART', 'UNCONFIGURED', 'MATHS') as $i => $name) {
    $subjects[] = (object) array(
        'id' => 100 + $i, 'subject_id' => $i + 1, 'subject_name' => $name,
        'subject_code' => $i + 1, 'max_marks' => array('60', '0', '100', '0', '0', '60')[$i],
        'min_marks' => '20', 'credit_hours' => $mode === 'gpa-zero-credit' ? '0' : '2',
        'is_grade_only' => in_array($i, array(1, 2), true) ? 1 : 0,
        'result_category' => $i === 3 ? 'elective' : 'core',
    );
}
function render_mark($subject, $marks, $grade = null, $attendance = 'present', $note = '') {
    return (object) array(
        'id' => $subject->id, 'subject_id' => $subject->subject_id,
        'exam_group_class_batch_exam_subject_id' => $subject->id,
        'get_marks' => $marks, 'grade_value' => $grade,
        'attendence' => $attendance, 'note' => $note,
    );
}
$wrong_mapping = render_mark($subjects[0], '99');
$wrong_mapping->id = 999;
$wrong_mapping->exam_group_class_batch_exam_subject_id = 999;
$rows = array(
    array($wrong_mapping, render_mark($subjects[0], '45'), render_mark($subjects[1], '0.00', 'A'),
        render_mark($subjects[2], '99', 'B+'), render_mark($subjects[3], '0', 'B'),
        render_mark($subjects[4], '0'), render_mark($subjects[5], '0')),
    array(render_mark($subjects[1], '0', 'B'), render_mark($subjects[2], '0', '')),
    array(render_mark($subjects[0], null, null, 'absent', '<script>unsafe</script>')),
    array(render_mark($subjects[0], '', null), render_mark($subjects[1], '0', '<b>A</b>')),
);
$students = array();
foreach ($rows as $i => $results) {
    $students[] = (object) array('admission_no' => 'TEST-' . $i, 'exam_roll_no' => $i + 1,
        'student_id' => $i + 1, 'firstname' => 'Sample', 'lastname' => 'Student ' . ($i + 1),
        'subject_results' => $results);
}
$data = array(
    'examgrouplist' => array((object) array('id' => 13, 'name' => 'Test Exam Group')),
    'sessionlist' => array(array('id' => 20, 'session' => '2026-27')),
    'classlist' => array(array('id' => 1, 'class' => 'I')), 'current_session' => 20,
    'exam_id' => 1, 'exam_group_id' => 13, 'session_id' => 20, 'class_id' => 1, 'section_id' => 1,
    'marksheet_template' => '',
    'exam_details' => (object) array('exam_group_type' => $type, 'exam' => 'Monthly Exam', 'session' => '2026-27', 'exam_group_name' => 'Test Exam Group'),
    'subjectList' => $subjects, 'studentList' => $students,
    'exam_grades' => array((object) array('mark_from' => 100, 'mark_upto' => 60, 'name' => 'A', 'point' => 4),
        (object) array('mark_from' => 59.99, 'mark_upto' => 0, 'name' => 'D', 'point' => 0)),
    'sch_setting' => (object) array('name' => 'Sample School', 'address' => 'Sample address'),
    'selected_class' => array('class' => 'I'), 'selected_section' => array('section' => 'A'),
);
$html = (new ResultRenderView())->render($data);
libxml_use_internal_errors(true);
$document = new DOMDocument();
$document->loadHTML($html);
$xpath = new DOMXPath($document);
$table_rows = $xpath->query('//table[contains(@class,"exam-result-table")]/tbody/tr');
check_result($table_rows->length === 4, 'View must finish rendering every student.');
$cells = function ($row) use ($table_rows) {
    $values = array();
    foreach ($table_rows->item($row)->getElementsByTagName('td') as $cell) {
        $values[] = trim($cell->textContent);
    }
    return $values;
};
$first = $cells(0);
check_result($first[4] === 'A' && $first[5] === 'B+' && $first[6] === 'B', 'Grade-only/elective values must render without numeric grades.');
check_result($first[7] === '-', 'Unconfigured zero maximum must not divide or invent a grade.');
check_result(strpos($first[3], '99') === false, 'A different class/section mapping must not supply the result.');
check_result(strpos($html, '<script>unsafe</script>') === false && strpos($html, '&lt;b&gt;A&lt;/b&gt;') !== false, 'Notes and grades must be escaped.');
if ($type === 'gpa') {
    check_result($cells(1)[9] === '-' && $cells(3)[9] === '-', 'No credits/marks must render an empty GPA.');
    check_result($first[9] === ($mode === 'gpa-zero-credit' ? '-' : '8/4=2.00'), 'GPA must exclude grade-only and zero-max subjects.');
} else {
    check_result($first[9] === '45.00/120.00' && $first[10] === '37.50', 'Grade-only values must not inflate numeric totals.');
    check_result(strpos($cells(2)[3], 'Absent') !== false && $cells(2)[9] === '0.00/60.00', 'ABS with null marks must count as an absence.');
    check_result($cells(3)[3] === '-', 'Blank marks must not turn into a real zero.');
    check_result(strpos($first[8], '0') === 0, 'Entered zero must remain a numeric mark.');
}

// Exercise the model's projection contract used by the existing result engine.
class CI_Model {}
require APPPATH . 'models/Examresult_model.php';
require APPPATH . 'libraries/Exam_result_engine.php';
class ResultProjectionDb {
    public $selection = '';
    public function select($fields) { $this->selection = $fields; return $this; }
    public function __call($name, $args) { return $this; }
    public function result() {
        $row = (object) array('subject_id' => 1, 'get_marks' => 45, 'attendence' => 'present');
        if (strpos($this->selection, 'exam_group_exam_results.exam_group_class_batch_exam_subject_id') !== false) {
            $row->exam_group_class_batch_exam_subject_id = 100;
        }
        return array($row);
    }
}
class ResultProjectionModel extends Examresult_model {
    public $db;
    public function __construct() { $this->db = new ResultProjectionDb(); }
}
$model = new ResultProjectionModel();
foreach (array('getStudentResultByExam', 'getStudentResultByExam2') as $method) {
    $summary = (new Exam_result_engine())->calculate(array($subjects[0]), $model->$method(1, 1));
    check_result($summary['status'] === 'Pass' && $summary['obtained_marks'] === 45.0, $method . ': mapping must reach the result engine.');
}
if (!empty($argv[2])) {
    $page = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<link rel="stylesheet" href="' . base_url('backend/bootstrap/css/bootstrap.min.css') . '">'
        . '<link rel="stylesheet" href="' . base_url('backend/dist/css/style-main.css') . '">'
        . '<style>.content-wrapper{margin-left:0}</style></head><body>' . $html . '</body></html>';
    file_put_contents($argv[2], $page);
}
echo 'PASS: ' . $mode . ' - grade-only, zero maximum/credits, blank/zero/ABS, mapping, escaped output and complete rendering.' . PHP_EOL;
