<?php
// Render synthetic students through the real view; no database or login required.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('APPPATH', dirname(__DIR__) . '/application/');
define('FCPATH', dirname(__DIR__) . '/');
function html_escape($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function base_url($path = '') { return 'http://localhost:8080/Daisy/' . $path; }
function site_url($path = '') { return base_url($path); }
class MarksheetTestLanguage { public function line($key) { return ucwords(str_replace('_', ' ', $key)); } }
class MarksheetTestView
{
    public $lang;
    public function render($data)
    {
        $this->lang = new MarksheetTestLanguage();
        extract($data);
        ob_start();
        include APPPATH . 'views/admin/examworkspace/marksheet.php';
        return ob_get_clean();
    }
}
$exam_count = isset($argv[2]) ? (int)$argv[2] : 4;
$is_interim = in_array('--interim', $argv, true);
$data = array(
    'session_id'=>20, 'exam_group_id'=>13, 'class_id'=>1, 'section_id'=>1,
    'sessionlist'=>array(array('id'=>20, 'session'=>'2026-27')),
    'examgrouplist'=>array(array('id'=>13, 'name'=>'EXAM 2026-27')),
    'classlist'=>array(array('id'=>1, 'class'=>'I')),
    'students'=>array(), 'subjects'=>array(), 'components'=>array(), 'exam_rows'=>array(), 'grades'=>array(),
    'school_header'=>array(
        'school_name'=>'MOUNT LITERA ZEE SCHOOL', 'school_code'=>'123456', 'dise_code'=>'123654123',
        'school_address'=>'Near Kayal Hospital, Balaji Institute Building, Vidisha Road / Infront of Laxmi Talkies, Takneri Road, Ashok Nagar.',
        'phone'=>'0123456789', 'email'=>'school@example.com', 'session_label'=>'2026-27',
        'logo_path'=>'uploads/school_content/logo/1.png',
    ),
    'report_template'=>array('marksheet_template_key'=>'school_classic','accent_color'=>'#2444a5'),
);
$subject_names = array('HINDI', 'ENGLISH', 'MATHEMATICS', 'ENVIRONMENTAL STUDIES');
$exam_names = array('Monthly Exam', 'Half Yearly Exam', 'Annual Exam', 'Project');
$grade_names = array('LITERARY', 'CULTURAL', 'SHARPNESS', 'CREATIVITY', 'SPORT', 'REGULARITY', 'PUNCTUALITY', 'CLEANLINESS', 'DISCIPLINE', 'DESIRE OF CO-OPERATION', 'SENSITIVITY FOR ENVIRONMENT', 'DESIRE OF LEADERSHIP', 'TRUTH', 'HONESTY', 'ATTITUDE');
foreach (array(1, 2) as $sid) {
    $data['students'][] = array(
        'student_session_id'=>$sid, 'student_name'=>'Sample Student ' . $sid,
        'admission_no'=>'MLZS/25/S/0400', 'roll_no'=>100+$sid, 'father_name'=>'Sample Father Name',
        'mother_name'=>'Sample Mother Name', 'adhar_no'=>'-', 'samagra_id'=>'-', 'dob'=>'2020-07-21',
        'class_name'=>'I', 'section_name'=>'A', 'pen_no'=>'12345678901', 'apaar_id'=>'123456789012',
        'image'=>'', 'session_name'=>'2026-27', 'core_maximum'=>400, 'core_obtained'=>313.00,
        'percentage'=>78.25, 'division_name'=>'First', 'grade_name'=>'A', 'promoted_to'=>'II',
        'result_status'=>'Pass', 'total_attendant_lecture'=>174, 'total_lecture'=>210,
        'generated_result_id'=>$is_interim?null:500+$sid, 'generated_at'=>'2026-08-30 10:00:00', 'supplementary_subjects'=>null,
    );
    foreach ($subject_names as $index => $name) {
        $subject_id=$index+1;
        $data['subjects'][$sid][] = array('subject_id'=>$subject_id, 'subject_name'=>$name,
            'result_category'=>'core', 'final_maximum'=>100, 'final_obtained'=>array(81.6667,73.60,80,77.73)[$index],
            'is_failed'=>0, 'fail_reason'=>null);
        for ($exam=1; $exam<=$exam_count; $exam++) {
            $data['exam_rows'][$sid][$subject_id][] = array(
                'exam_id'=>$exam, 'exam_name'=>isset($exam_names[$exam-1])?$exam_names[$exam-1]:'Assessment ' . $exam,
                'exam_order'=>$exam, 'attendence'=>'present', 'theory_max_marks'=>$index===3?40:60,
                'practical_max_marks'=>$index===3?20:0, 'max_marks'=>60,
                'theory_marks'=>$index===3?39:55, 'practical_marks'=>$index===3?12:null, 'get_marks'=>55,
            );
        }
    }
    foreach ($grade_names as $name) $data['grades'][$sid][] = array('subject_name'=>$name, 'grade_value'=>'A');
}
$view = new MarksheetTestView();
$html = $view->render($data);
foreach (array('60'=>'60', '60.00'=>'60', '60.50'=>'60.5', '0'=>'0') as $value=>$expected) {
    if (exam_mark_number($value) !== $expected) throw new RuntimeException('Raw mark formatting failed.');
}
if (!$is_interim) {
    foreach (array('81.67','73.60','80.00') as $expected) {
        if (strpos($html, 'class="final-obtained">' . $expected . '</td>') === false) throw new RuntimeException('Final result precision failed.');
    }
} elseif (strpos($html, 'class="report-final"') !== false || strpos($html, '>Final Result</th>') !== false) {
    throw new RuntimeException('Interim marksheet exposed generated final result fields.');
}
if (strpos($html, '40.00/20.00') !== false || strpos($html, '>60.00</td>') !== false) throw new RuntimeException('Unwanted raw decimal zeros.');
$doc = new DOMDocument();
libxml_use_internal_errors(true);
$doc->loadHTML('<?xml encoding="UTF-8">' . $html);
$xpath = new DOMXPath($doc);
foreach ($xpath->query('//script') as $script) $script->parentNode->removeChild($script);
if (in_array('--print-proof', $argv, true)) {
    foreach ($xpath->query('//style') as $style) {
        $style->nodeValue = str_replace('@media print', '@media all', $style->textContent);
    }
}
$articles = $xpath->query('//article');
if ($articles->length !== 2) throw new RuntimeException('Student page count mismatch.');
$tables = $xpath->query('//table[@class="academic-table"]');
if ($tables->length !== (int)ceil($exam_count/4)*2) throw new RuntimeException('Wide exam grouping failed.');
$path = isset($argv[1]) ? $argv[1] : FCPATH . 'temp/marksheet-layout-check.html';
$styles = '<link rel="stylesheet" href="' . base_url('backend/bootstrap/css/bootstrap.min.css') . '">'
    . '<link rel="stylesheet" href="' . base_url('backend/dist/css/style-main.css') . '">'
    . '<link rel="stylesheet" href="' . base_url('backend/dist/css/custom_style.css') . '">';
file_put_contents($path, '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
    . $styles . '</head><body class="hold-transition skin-blue fixed sidebar-mini"><div class="wrapper">'
    . implode('', array_map(function ($node) use ($doc) { return $doc->saveHTML($node); }, iterator_to_array($doc->getElementsByTagName('body')->item(0)->childNodes)))
    . '</div></body></html>');
echo "PASS: whole raw marks, two-decimal results, dynamic exams and two student pages.\n";
echo $path . PHP_EOL;
