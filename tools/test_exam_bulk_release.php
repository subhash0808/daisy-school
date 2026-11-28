<?php
// Render current bulk entry views with synthetic data. No DB writes/connections.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('APPPATH', dirname(__DIR__) . '/application/');
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) { return false; }
    throw new ErrorException($message, 0, $severity, $file, $line);
});
function html_escape($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function site_url($path = '') { return 'https://school.example/adminroot/' . $path; }
function bulkCheck($condition, $message) { if (!$condition) { throw new RuntimeException($message); } }
class BulkViewFixture {
    public $lang;
    public $customlib;
    public $session;
    public function line($key) { return $key; }
    public function getSchoolDateFormat() { return 'd-m-Y'; }
    public function getCSRF() { return '<input type="hidden" name="test_token" value="fixture">'; }
    public function flashdata($key) { return ''; }
    public function render($view, $data) {
        $this->lang = $this->customlib = $this->session = $this;
        extract($data);
        ob_start();
        try { include APPPATH . 'views/' . $view . '.php'; return ob_get_clean(); }
        catch (Throwable $e) { ob_end_clean(); throw $e; }
    }
}
try {
    $root = dirname(__DIR__);
    $manifest = json_decode(file_get_contents($root . '/deployment/exam_release.json'), true);
    $required = array(
        'application/views/admin/examgroup/_getSubjectByExam.php',
        'application/controllers/admin/Examworkspace.php',
        'application/models/Examworkspace_model.php',
        'application/libraries/Exam_result_engine.php',
        'application/views/admin/examworkspace/marks.php',
        'application/views/admin/examworkspace/_filter.php',
        'application/models/Batchsubject_model.php',
    );
    foreach ($required as $file) {
        bulkCheck(in_array($file, $manifest['files'], true) && is_file($root . '/' . $file), 'Release missing bulk dependency: ' . $file);
    }
    foreach (glob(APPPATH . 'views/admin/examworkspace/*.php') as $file) {
        $relative = 'application/views/admin/examworkspace/' . basename($file);
        bulkCheck(in_array($relative, $manifest['files'], true), 'Workspace view absent from release: ' . $relative);
    }
    $subject = (object) array('id'=>7,'subject_name'=>'Hindi','date_from'=>'2026-09-04','time_from'=>'09:00:00','room_no'=>'',
        'max_marks'=>80,'min_marks'=>33,'theory_max_marks'=>60,'theory_min_marks'=>20,
        'practical_max_marks'=>20,'practical_min_marks'=>8,'is_grade_only'=>0);
    $data = array(
        'examgroupDetail'=>(object) array('id'=>1,'session_id'=>21,'exam_group_id'=>20,'exam'=>'Terminal','exam_group_name'=>'Exam Group','session'=>'2026-27'),
        'classlist'=>array(array('id'=>1,'class'=>'I')), 'sectionlist'=>array(array('section_id'=>2,'section'=>'A')),
        'selected_class_id'=>1,'selected_section_id'=>2,'filter_applied'=>true,'exam_subjects'=>array($subject),
    );
    $view = new BulkViewFixture();
    $html = $view->render('admin/examgroup/_getSubjectByExam', $data);
    $doc = new DOMDocument(); @$doc->loadHTML($html); $xp = new DOMXPath($doc);
    $links = $xp->query('//a[contains(@href,"admin/examworkspace/marks")]');
    bulkCheck($links->length === 1, 'Bulk marks button missing');
    parse_str(parse_url($links->item(0)->getAttribute('href'), PHP_URL_QUERY), $scope);
    bulkCheck($scope == array('session_id'=>21,'exam_group_id'=>20,'exam_id'=>1,'class_id'=>1,'section_id'=>2), 'Bulk link loses selected scope');
    bulkCheck(strpos($html, 'Practical:') !== false && strpos($html, 'Theory:') !== false, 'Component marks not rendered');
    $data['exam_subjects'] = array();
    bulkCheck(strpos($view->render('admin/examgroup/_getSubjectByExam', $data), 'Open Bulk Marks Entry') === false, 'Empty subject scope exposes bulk link');
    $matrix = array('session_id'=>21,'exam_group_id'=>20,'exam_id'=>1,'class_id'=>1,'section_id'=>2,
        'filters_complete'=>true,
        'sessionlist'=>array(array('id'=>21,'session'=>'2026-27')), 'classlist'=>$data['classlist'],
        'examgrouplist'=>array(array('id'=>20,'name'=>'Exam Group')), 'page_error'=>'',
        'configs'=>array(array('exam_subject_id'=>7,'subject_name'=>'Hindi','theory_max_marks'=>60,'practical_max_marks'=>20,'max_marks'=>80)),
        'students'=>array(array('student_session_id'=>99,'admission_no'=>'TEST','roll_no'=>1,'student_name'=>'Fixture Student')),
        'saved_marks'=>array(99=>array(7=>array('attendence'=>'present','theory_marks'=>'0','practical_marks'=>'12','get_marks'=>'12'))));
    $html = $view->render('admin/examworkspace/marks', $matrix);
    @$doc->loadHTML($html); $xp = new DOMXPath($doc);
    $theory = $xp->query('//input[@name="marks[99][7][theory]"]');
    bulkCheck($theory->length === 1 && $theory->item(0)->getAttribute('value') === '0', 'Saved zero not restored');
    bulkCheck($xp->query('//input[@name="marks[99][7][practical]" and @value="12"]')->length === 1, 'Saved practical mark missing');
    bulkCheck($xp->query('//button[@name="save_marks"]')->length === 1, 'Save Marks command missing');
    $matrix['saved_marks'][99][7]['attendence'] = 'absent';
    @$doc->loadHTML($view->render('admin/examworkspace/marks', $matrix)); $xp = new DOMXPath($doc);
    bulkCheck($xp->query('//input[@name="marks[99][7][theory]" and @disabled]')->length === 1, 'ABS does not disable theory');
    echo "PASS: bulk release dependencies, scoped link, component labels, empty state, saved zero/practical marks, ABS and Save Marks. No DB accessed.\n";
} catch (Throwable $error) { fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL); exit(1); }
