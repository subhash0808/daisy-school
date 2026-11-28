<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('APPPATH', dirname(__DIR__) . '/application/');
function html_escape($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function base_url($path = '') { return 'http://localhost:8080/Daisy/' . $path; }
function site_url($path = '') { return base_url($path); }
class PatrakLanguage { public function line($key) { return ucwords(str_replace('_', ' ', $key)); } }
class PatrakModelStub
{
    public function getClassSummary()
    {
        return array('total_enrolled'=>31,'total_present'=>31,'85_plus'=>4,'76_85'=>8,'66_75'=>7,'56_65'=>5,'51_55'=>3,'46_50'=>2,'33_45'=>2,'below_33'=>0);
    }
}
class PatrakView
{
    public $lang;
    public $examworkspace_model;
    public function render($data)
    {
        $this->lang = new PatrakLanguage();
        $this->examworkspace_model = new PatrakModelStub();
        extract($data);
        ob_start();
        include APPPATH . 'views/admin/examworkspace/patrak.php';
        return ob_get_clean();
    }
}
$data = array(
    'session_id'=>20,'exam_group_id'=>13,'class_id'=>1,'section_id'=>1,
    'sessionlist'=>array(array('id'=>20,'session'=>'2026-27')),
    'examgrouplist'=>array(array('id'=>13,'name'=>'EXAM 2026-27')),
    'classlist'=>array(array('id'=>1,'class'=>'I')),
    'students'=>array(),'subjects'=>array(),'components'=>array(),'exam_rows'=>array(),'grades'=>array(),
    'school_header'=>array('school_code'=>'652081','dise_code'=>'23340113903','session_label'=>'2026-27','district_name'=>'Raisen','assembly_name'=>'Badi','block_name'=>'KHARGONE','jan_shiksha_kendra'=>'Govt. Higher Secondary School Khargone','village_ward'=>'Khargone','school_level'=>'Primary','school_name'=>'MOUNT LITERA ZEE SCHOOL'),
    'report_template'=>array('patrak_template_key'=>isset($argv[2])?$argv[2]:'middle','accent_color'=>'#2444a5'),
);
$subjects = array(1=>'HINDI',2=>'ENGLISH',3=>'MATHS',4=>'EVS');
$exams = array(1=>'Monthly Exam',2=>'Half Yearly Exam',3=>'Annual Exam',4=>'Project');
for ($sid=1; $sid<=31; $sid++) {
    $data['students'][] = array('student_session_id'=>$sid,'roll_no'=>100+$sid,'admission_no'=>400+$sid,'student_name'=>'Sample Student '.$sid,'father_name'=>'Sample Father '.$sid,'mother_name'=>'Sample Mother '.$sid,'dob'=>'2018-02-03','category_name'=>$sid%2?'GENERAL':'OBC','class_name'=>'I','section_name'=>'A','session_name'=>'2026-27','core_obtained'=>229.17,'percentage'=>76.39,'grade_name'=>'A','result_status'=>'Pass','supplementary_subjects'=>null,'total_attendant_lecture'=>174,'total_lecture'=>210);
    foreach ($subjects as $subject_id=>$subject_name) {
        $data['subjects'][$sid][] = array('subject_id'=>$subject_id,'subject_name'=>$subject_name,'result_category'=>'core','subject_order'=>$subject_id);
        foreach ($exams as $exam_id=>$exam_name) {
            $raw = 47 + $subject_id;
            $data['exam_rows'][$sid][$subject_id][] = array('exam_id'=>$exam_id,'exam_name'=>$exam_name,'exam_order'=>$exam_id,'component_id'=>$exam_id,'attendence'=>'present','theory_marks'=>$raw,'get_marks'=>$raw,'practical_marks'=>null,'practical_max_marks'=>0);
            $data['components'][$sid][$subject_id][] = array('component_id'=>$exam_id,'weighted_obtained'=>$raw/6,'weighted_maximum'=>array(10,30,40,20)[$exam_id-1]);
        }
    }
    foreach (array('Literary','Cultural','Sport') as $name) $data['grades'][$sid][] = array('subject_name'=>$name,'grade_value'=>'A');
}
$html = (new PatrakView())->render($data);
if (strpos($html, '@page{size:A3 landscape') === false) throw new RuntimeException('A3 landscape print rule missing.');
$expected_template=isset($argv[2])?$argv[2]:'middle';
if (strpos($html, 'data-template="'.$expected_template.'"') === false) throw new RuntimeException('Selected Patrak preset was not rendered.');
if ($expected_template==='middle' && strpos($html, '<th rowspan="2">Attendance</th>') !== false) throw new RuntimeException('Middle preset includes secondary-only columns.');
if ($expected_template!=='middle' && strpos($html, '<th rowspan="2">Attendance</th>') === false) throw new RuntimeException('Secondary preset is missing attendance.');
if (strpos($html, '48<small>(8)</small>') === false) throw new RuntimeException('Raw and weighted marks were not paired.');
if (strpos($html, '>48.00<') !== false) throw new RuntimeException('Raw marks contain unwanted decimal zeros.');
if (strpos($html, '>76.39<') === false) throw new RuntimeException('Percentage precision changed.');
if (strpos($html, '.patrak-sheet.grade-mode .grade-pane{display:block!important}') === false || strpos($html, "addClass('grade-mode')") === false) throw new RuntimeException('Grade print mode is not preserved.');
$doc = new DOMDocument();
libxml_use_internal_errors(true);
$doc->loadHTML('<?xml encoding="UTF-8">'.$html);
$xpath = new DOMXPath($doc);
if ($xpath->query('//table[contains(@class,"marks-table")]/tbody/tr')->length !== 31) throw new RuntimeException('Student row count mismatch.');
if ($xpath->query('//table[contains(@class,"marks-table")]/thead/tr[1]/th[@colspan="5"]')->length !== 4) throw new RuntimeException('Dynamic exam/subject columns failed.');
foreach ($xpath->query('//script') as $script) $script->parentNode->removeChild($script);
foreach ($xpath->query('//style') as $style) $style->nodeValue = str_replace('@media print', '@media all', $style->textContent);
$body = $doc->getElementsByTagName('body')->item(0);
$content=''; foreach (iterator_to_array($body->childNodes) as $node) $content.=$doc->saveHTML($node);
$path=isset($argv[1])?$argv[1]:dirname(__DIR__).'/temp/patrak-layout-check.html';
$styles='<link rel="stylesheet" href="'.base_url('backend/bootstrap/css/bootstrap.min.css').'">'.'<link rel="stylesheet" href="'.base_url('backend/dist/css/style-main.css').'">';
file_put_contents($path,'<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'.$styles.'</head><body class="hold-transition skin-blue fixed sidebar-mini"><div class="wrapper">'.$content.'</div></body></html>');
echo "PASS: A3 landscape, 31 students, dynamic exams/subjects, weighted marks and number formatting.\n".$path.PHP_EOL;
