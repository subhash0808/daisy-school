<?php
// Synthetic fixtures only. No application login or database writes.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', dirname(__DIR__) . '/system/');
set_error_handler(function ($severity, $message, $file, $line) {
    if (error_reporting() & $severity) {
        throw new ErrorException($message, 0, $severity, $file, $line);
    }
});
function check($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
}
function site_url($path = '') { return '/test/' . $path; }
function base_url() { return '/test/'; }
function html_escape($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
class ListFormLibrary {
    public function getCSRF() { return '<input type="hidden" name="school_csrf_name" value="fixture-token">'; }
    public function getSchoolDateFormat() { return 'd-m-Y'; }
    public function dateyyyymmddTodateformat($date) { return strtotime($date); }
    public function getUserData() { return array('id' => 7, 'role_id' => 2); }
}
class ListFormLanguage {
    public function line($key) { return $key; }
}
class ListFormSession {
    public function flashdata($key) { return null; }
}
class ListFormView {
    public $customlib;
    public $lang;
    public $session;
    public function __construct() {
        $this->customlib = new ListFormLibrary();
        $this->lang = new ListFormLanguage();
        $this->session = new ListFormSession();
    }
    public function render($searched, $resultlist, $class_id = '', $section_id = '', $stream_options = array(), $stream_schema_ready = true) {
        $classlist = array(array('id' => 1, 'class' => 'I'));
        ob_start();
        include dirname(__DIR__) . '/application/views/student/bulk_edit.php';
        return ob_get_clean();
    }
}
$student = array_fill_keys(array('id', 'student_session_id', 'stream_id', 'firstname', 'lastname', 'admission_no', 'class', 'section',
    'dob', 'current_address', 'pen_value', 'adhar_no', 'samagra_id', 'apaar_value',
    'bank_name', 'bank_account_no', 'ifsc_code'), '');
$student = array_merge($student, array('id' => 1, 'student_session_id' => 91, 'stream_id' => 2, 'firstname' => 'Fixture', 'dob' => '2019-01-25',
    'pen_value' => '00123456789', 'apaar_value' => '001234567890'));
$view = new ListFormView();
foreach (array(array(false, array(), 1), array(true, array(), 1), array(true, array($student), 2)) as $case) {
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML($view->render($case[0], $case[1]));
    libxml_clear_errors();
    $xpath = new DOMXPath($doc);
    $forms = $xpath->query('//form[@method="post"]');
    check($forms->length === $case[2], 'Unexpected number of POST forms.');
    foreach ($forms as $form) {
        $tokens = $xpath->query('.//input[@type="hidden" and @name="school_csrf_name"]', $form);
        check($tokens->length === 1, 'Each form must render one CSRF token without footer JavaScript.');
        check($tokens->item(0)->getAttribute('value') === 'fixture-token', 'Token value missing.');
    }
    if ($case[2] === 2) {
        check($xpath->query('//input[@name="students[1][pen_no]" and @value="00123456789"]')->length === 1,
            'PEN leading zero lost.');
        check($xpath->query('//input[@name="students[1][apaar_id]" and @value="001234567890"]')->length === 1,
            'APAAR leading zero lost.');
    }
}
$streamHtml = $view->render(true, array($student), 1, 1, array(
    array('id' => 2, 'stream' => 'Mathematics'),
    array('id' => 3, 'stream' => 'Biology'),
));
$streamDoc = new DOMDocument();
libxml_use_internal_errors(true);
$streamDoc->loadHTML($streamHtml);
libxml_clear_errors();
$streamXpath = new DOMXPath($streamDoc);
check($streamXpath->query('//select[@id="bulk_stream_apply"]')->length === 1, 'Apply Stream to All control is missing.');
check($streamXpath->query('//select[@name="student_streams[91]"]/option[@value="2" and @selected]')->length === 1,
    'Current student-session stream is not selected.');
check(strpos($streamHtml, "$('.student-stream-select').val(streamId)") !== false, 'Apply-to-all action is not wired.');
$unmappedHtml = $view->render(true, array($student), 1, 1, array(), true);
check(strpos($unmappedHtml, 'Open Stream Master') !== false, 'Missing stream mapping guidance is not rendered.');
check(strpos($unmappedHtml, '/test/admin/academicstream') !== false, 'Stream Master link is missing.');
echo "PASS: Bulk Edit initial/empty/populated forms render CSRF tokens and preserve identity text.\n";
echo "PASS: Bulk Edit renders class-section stream assignment and Apply to All.\n";

class Admin_Controller {
    public $customlib;
    public $calendar_model;
}
class CalendarFixtureModel {
    public $events = array();
    public function getEvents() { return $this->events; }
}
require dirname(__DIR__) . '/application/controllers/admin/Calendar.php';
$calendar = (new ReflectionClass('Calendar'))->newInstanceWithoutConstructor();
$calendar->customlib = new ListFormLibrary();
$calendar->calendar_model = new CalendarFixtureModel();
function eventFixture($id, $type, $owner, $role = 2) {
    return array('id' => $id, 'event_type' => $type, 'event_for' => $owner, 'role_id' => $role,
        'event_title' => 'Fixture', 'start_date' => '2026-09-01', 'end_date' => '2026-09-01',
        'event_description' => '', 'event_color' => '#123456');
}
function expectEvents($calendar, $events, $expected) {
    $calendar->calendar_model->events = $events;
    ob_start();
    $calendar->getevents();
    $json = ob_get_clean();
    $result = json_decode($json, true);
    check(is_array($result), 'Calendar did not return a JSON array.');
    check(array_column($result, 'id') === $expected, 'Calendar event visibility changed.');
    if (!$expected) check($json === '[]', 'Empty calendar must return [].');
}
expectEvents($calendar, array(), array());
expectEvents($calendar, array(eventFixture(1, 'private', 9)), array());
expectEvents($calendar, array(eventFixture(1, 'unknown', 7)), array());
expectEvents($calendar, array(
    eventFixture(1, 'private', 7), eventFixture(2, 'private', 9),
    eventFixture(3, 'sameforall', 2), eventFixture(4, 'sameforall', 3),
    eventFixture(5, 'protected', 2), eventFixture(6, 'protected', 3),
    eventFixture(7, 'public', 0), eventFixture(8, 'unknown', 0),
    eventFixture(9, 'task', 7), eventFixture(10, 'task', 7, 3), eventFixture(11, 'task', 9)
), array(1, 3, 5, 7, 9));
echo "PASS: Calendar empty lists, owner/role visibility and unknown event types (warnings are test failures).\n";
