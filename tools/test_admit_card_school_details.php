<?php
// Render the real print view with fixtures only; no school database is accessed.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});
function html_escape($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function base_url($path = '') { return 'http://localhost:8080/Daisy/' . $path; }
function check_admit($condition, $message) {
    if (!$condition) { throw new RuntimeException($message); }
}
class AdmitSchoolRender {
    public $customlib;
    public $setting_model;
    public function get() {
        return array(array('name' => 'Legacy Controller School', 'image' => 'legacy.png'));
    }
    public function getSchoolDateFormat() { return 'd-m-Y'; }
    public function render($school_setting, $subjectCount = 4, $cards_per_page = 4, $studentCount = 7, $display_exam_time = '', $template = null, $school_header = array()) {
        $this->customlib = $this;
        $this->setting_model = $this;
        $admitcard = $template ?: (object) array('heading' => 'OLD SCHOOL HEADING', 'title' => 'Admit Card');
        $exam = (object) array('exam' => 'Terminal Examination', 'session' => '2026-27');
        $exam_subjects = array_fill(0, $subjectCount, (object) array(
            'subject_name' => 'Hindi', 'date_from' => '2026-09-03', 'time_from' => '09:00:00',
        ));
        $subject_names = array('Hindi', 'English', 'Mathematics', 'Environmental Studies', 'GK + Computer', 'Moral Education');
        foreach ($exam_subjects as $index => $subject) {
            $exam_subjects[$index] = clone $subject;
            $exam_subjects[$index]->subject_name = $subject_names[$index % count($subject_names)];
        }
        $student_details = array_fill(0, $studentCount, (object) array(
            'firstname' => 'Aarav', 'lastname' => 'Sharma', 'father_name' => 'Mr. Rajesh Kumar Sharma',
            'admission_no' => 'TEST-1', 'dob' => '2019-01-01', 'section' => 'A',
            'new_roll_no' => 1, 'class' => 'I', 'mother_name' => 'Mrs. Kavita Sharma',
            'gender' => 'Male', 'current_address' => 'Sample Student Address',
            'permanent_address' => '', 'image' => 'uploads/student_images/aarav.png',
        ));
        ob_start();
        try {
            include dirname(__DIR__) . '/application/views/admin/admitcard/_printadmitcard.php';
            return ob_get_clean();
        } catch (Throwable $error) {
            ob_end_clean();
            throw $error;
        }
    }
}
try {
    $view = new AdmitSchoolRender();
    $first = $view->render(array('name' => 'School Alpha', 'address' => "Road & Campus\nCity", 'phone' => '0123456789', 'image' => 'alpha logo.png'));
    $second = $view->render(array('name' => 'School Beta', 'address' => '<script>test</script>', 'phone' => '9876543210', 'image' => 'beta.png'), 5);
    check_admit(substr_count($first, '<h2>SCHOOL ALPHA</h2>') === 7, 'Configured school name missing on a card.');
    check_admit(strpos($first, 'Road &amp; Campus<br') !== false, 'Multiline address not escaped/rendered.');
    check_admit(substr_count($first, 'Contact No. : 0123456789') === 7, 'Configured phone missing.');
    check_admit(strpos($first, 'uploads/school_content/logo/alpha%20logo.png') !== false, 'Configured logo URL is incorrect.');
    check_admit(strpos($second, '<h2>SCHOOL BETA</h2>') !== false && strpos($second, 'SCHOOL ALPHA') === false, 'School settings leaked between renders.');
    check_admit(strpos($second, '&lt;script&gt;test&lt;/script&gt;') !== false, 'Address HTML is not escaped.');
    check_admit(strpos($second, 'uploads/school_content/logo/beta.png') !== false, 'Second school logo not used.');
    $workspace_header = array(
        'school_name' => 'Workspace Header School', 'school_address' => 'Header Campus Road',
        'school_code' => 'SCH-172092', 'dise_code' => 'DISE-23070633204',
        'phone' => '9999999999', 'logo_path' => 'uploads/school_content/logo/header.png',
    );
    $header_card = $view->render(array('name' => 'Wrong Legacy School', 'dise_code' => 'WRONG-CODE'), 4, 4, 1, '', null, $workspace_header);
    check_admit(strpos($header_card, '<h2>WORKSPACE HEADER SCHOOL</h2>') !== false, 'Session report header school name is not used.');
    check_admit(strpos($header_card, 'School Code : SCH-172092') !== false && strpos($header_card, 'DISE Code : DISE-23070633204') !== false, 'School Code and DISE Code are not taken separately from the session report header.');
    check_admit(strpos($header_card, 'WRONG-CODE') === false, 'Legacy DISE value overrides the session report header.');
    check_admit(strpos($header_card, 'uploads/school_content/logo/header.png') !== false, 'Session report header logo is not used.');
    check_admit(strpos($first, 'Use of unfair means or smuggling out an answer script') !== false, 'General instruction for unfair means is missing.');
    check_admit(strpos($first, 'Students must deposit all dues before commencement') !== false, 'General instruction for dues is missing.');
    $empty = $view->render(array());
    $legacy = $view->render(null);
    check_admit(strpos($legacy, '<h2>LEGACY CONTROLLER SCHOOL</h2>') !== false, 'Older controllers cannot load school settings.');
    check_admit(strpos($legacy, 'uploads/school_content/logo/legacy.png') !== false, 'Older controllers cannot load the configured logo.');
    check_admit(strpos($empty, '<img ') === false && strpos($empty, 'Contact No.') === false, 'Blank settings produce a logo/contact placeholder.');
    check_admit(strpos($empty, 'school-head no-logo') !== false, 'Missing-logo layout not applied.');
    foreach (array($first, $second, $empty) as $html) {
        foreach (array('OLD SCHOOL HEADING', 'EcoalLogo.jpg', 'WAIDHAN', '7610313116', 'E-COAL INTERNATIONAL SCHOOL') as $old) {
            check_admit(strpos($html, $old) === false, 'Old school branding leaked: ' . $old);
        }
        check_admit(substr_count($html, '<div class="admit-card">') === 7, 'Student card count changed.');
    }
    check_admit(substr_count($first, '<div class="admit-page four-card">') === 2, 'Default four-card pagination failed.');
    check_admit(substr_count($second, '<div class="admit-page four-card">') === 2, 'Four-card pagination changed.');
    $manual_time = $view->render(array('name' => 'Sample School'), 4, 4, 1, '09:30 AM - 12:30 PM');
    check_admit(strpos($manual_time, 'Terminal Examination - 2026-27') !== false, 'Exam session is not included in the exam heading.');
    check_admit(strpos($manual_time, 'Session 2026-27') === false, 'A separate session label is still printed.');
    check_admit(strpos($manual_time, '<span class="header-exam-time">Exam Time: 09:30 AM - 12:30 PM</span>') !== false, 'Manual exam time is not printed in the admit-card heading.');
    check_admit(strpos($manual_time, '>Thursday</td>') !== false, 'Full weekday name is not printed in the Day column.');
    $selected_template = (object) array(
        'is_name' => 1, 'is_father_name' => 0, 'is_mother_name' => 0, 'is_dob' => 0,
        'is_admission_no' => 0, 'is_roll_no' => 0, 'is_address' => 0, 'is_gender' => 0,
        'is_photo' => 1, 'is_class' => 1, 'is_section' => 0,
        'left_logo' => 'left crest.png', 'right_logo' => 'right crest.png',
        'background_img' => 'card background.png', 'sign' => 'principal sign.png',
    );
    $configured = $view->render(array('name' => 'Sample School'), 4, 4, 1, '', $selected_template);
    check_admit(strpos($configured, "<span>Candidate's Name</span>") !== false, 'Selected student name is missing.');
    check_admit(strpos($configured, "Father's Name") === false && strpos($configured, 'Scholar No.') === false && strpos($configured, 'Roll No.') === false, 'Disabled student fields are still printed.');
    check_admit(strpos($configured, '<span>Class</span>') !== false && strpos($configured, 'Class / Sec.') === false, 'Class/section toggle selection is not respected.');
    check_admit(strpos($configured, 'uploads/student_images/aarav.png') !== false, 'Selected student photo is missing.');
    check_admit(strpos($configured, 'uploads/admit_card/left%20crest.png') !== false && strpos($configured, 'uploads/admit_card/right%20crest.png') !== false, 'Selected template logos are missing.');
    check_admit(strpos($configured, 'uploads/admit_card/card%20background.png') !== false && strpos($configured, 'uploads/admit_card/principal%20sign.png') !== false, 'Selected template background or signature is missing.');
    $escaped_time = $view->render(array('name' => 'Sample School'), 1, 4, 1, '<script>time</script>');
    check_admit(strpos($escaped_time, '&lt;script&gt;time&lt;/script&gt;') !== false && strpos($escaped_time, '<script>time</script>') === false, 'Manual exam time is not escaped.');
    foreach (array(2, 4, 6) as $layout) {
        foreach (array(0, 1, 4, 5, 6, 7, 12, 13) as $count) {
            $html = $view->render(array('name' => 'Sample School'), 6, $layout, $count);
            check_admit(substr_count($html, '<div class="admit-page ') === (int) ceil($count / $layout), 'Page count mismatch.');
            check_admit(substr_count($html, '<div class="signature">Class Teacher</div>') === $count, 'Teacher signature missing.');
            check_admit(substr_count($html, '<div class="signature">Principal</div>') === $count, 'Principal signature missing.');
            check_admit(strpos($html, 'Exam Controller') === false && strpos($html, 'School<br>Seal') === false, 'Removed approval blocks are still printed.');
        }
    }
    if (isset($argv[1])) {
        if (!is_dir($argv[1])) mkdir($argv[1], 0777, true);
        foreach (array(2, 4, 6) as $layout) {
            foreach (array(6, 12) as $subjects) {
                $sample = $view->render(array('name' => 'Everest Academy Senior Secondary School', 'address' => 'Sample Campus Road, City', 'phone' => '0000000000', 'image' => '1.jpg'), $subjects, $layout);
                file_put_contents($argv[1] . '/admit-' . $layout . '-' . $subjects . '.html', '<!doctype html><html><head><meta charset="utf-8"></head><body>' . $sample . '</body></html>');
            }
        }
        $template_sample = $view->render(array('name' => 'Everest Academy Senior Secondary School', 'address' => 'Sample Campus Road, City', 'phone' => '0000000000', 'image' => '1.jpg'), 6, 4, 4, '', $selected_template);
        file_put_contents($argv[1] . '/admit-template-toggles.html', '<!doctype html><html><head><meta charset="utf-8"></head><body>' . $template_sample . '</body></html>');
    }
    echo "PASS: dynamic school names, addresses, phones and logo URLs; escaped output.\n";
    echo "PASS: multiple schools, blank settings, repeated renders and pagination.\n";
    $root = dirname(__DIR__);
    $exam_student_model = file_get_contents($root . '/application/models/Examstudent_model.php');
    $student_model = file_get_contents($root . '/application/models/Student_model.php');
    $controller = file_get_contents($root . '/application/controllers/admin/Examresult.php');
    $list_view = file_get_contents($root . '/application/views/admin/examresult/admitcard.php');
    $admitcard_controller = file_get_contents($root . '/application/controllers/admin/Admitcard.php');
    $admitcard_edit_view = file_get_contents($root . '/application/views/admin/admitcard/editadmitcard.php');
    check_admit(strpos($exam_student_model, "update_batch('exam_group_class_batch_exam_students'") === false, 'Printing still writes generated roll numbers.');
    check_admit(strpos($list_view, 'name="exam_time"') !== false && strpos($list_view, 'name="card_order"') !== false, 'Exam time or card-order control missing.');
    check_admit(strpos($controller, "post('exam_time', true)") !== false, 'Manual exam time is not sanitized.');
    check_admit(strpos($student_model, 'students.mother_name,students.rte') !== false, 'Active admit-card students do not include mother name for the template toggle.');
    check_admit(strpos($controller, "admitcard_model->get(\$this->input->post('admitcard_template'))") !== false, 'Selected admit-card template is not passed to printing.');
    check_admit(strpos($controller, 'examworkspace_model->getSchoolHeader($post_session_id)') !== false, 'Session report header is not passed to admit-card printing.');
    foreach (array('left_logo', 'right_logo', 'sign', 'background_img') as $asset_name) {
        check_admit(strpos($admitcard_edit_view, 'name="remove_' . $asset_name . '"') !== false, 'Remove control missing for ' . $asset_name . '.');
        check_admit(strpos($admitcard_controller, "post('remove_" . $asset_name . "')") !== false, 'Remove save handling missing for ' . $asset_name . '.');
    }
    echo "PASS: manual time rendering and controls; no automatic roll updates.\n";
    echo "No school records changed.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
