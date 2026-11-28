<?php
function patrak_number($value, $decimals = 2)
{
    return rtrim(rtrim(number_format((float) $value, $decimals, '.', ''), '0'), '.');
}

function patrak_is_absent($row)
{
    return !empty($row) && in_array(strtolower(trim((string) $row['attendence'])), array('absent', 'abs', 'a'), true);
}

function patrak_raw_total($row)
{
    if (empty($row) || patrak_is_absent($row)) return 0.0;
    $theory = $row['theory_marks'] !== null ? (float) $row['theory_marks'] : (float) $row['get_marks'];
    return $theory + ($row['practical_marks'] !== null ? (float) $row['practical_marks'] : 0.0);
}

function patrak_weighted_result($component_rows, $subject_id, $component_id)
{
    if (!$component_id || empty($component_rows[$subject_id])) return null;
    foreach ($component_rows[$subject_id] as $row) {
        if ((int) $row['component_id'] === (int) $component_id) return $row;
    }
    return null;
}

function patrak_mark_cell($raw_row, $weighted_row)
{
    if (empty($raw_row)) return '-';
    if (patrak_is_absent($raw_row)) return 'ABS';
    $theory = $raw_row['theory_marks'] !== null ? (float) $raw_row['theory_marks'] : (float) $raw_row['get_marks'];
    if ((float) $raw_row['practical_max_marks'] > 0) {
        $practical = $raw_row['practical_marks'] === null ? '-' : patrak_number($raw_row['practical_marks']);
        $html = patrak_number($theory) . '/' . $practical;
    } else {
        $html = patrak_number($theory);
    }
    if (!empty($weighted_row)) $html .= '<small>(' . patrak_number($weighted_row['weighted_obtained']) . ')</small>';
    return $html;
}

function patrak_evs_grade($grade_rows)
{
    foreach ((array) $grade_rows as $row) {
        $name = strtoupper((string) $row['subject_name']);
        if (strpos($name, 'EVS') !== false || strpos($name, 'ENVIRONMENT') !== false) {
            return $row['grade_value'] === null || $row['grade_value'] === '' ? '-' : $row['grade_value'];
        }
    }
    return '-';
}

$patrak_template_key = isset($report_template['patrak_template_key']) ? $report_template['patrak_template_key'] : 'middle';
if (!in_array($patrak_template_key, array('middle', 'high_school', 'higher_secondary'), true)) $patrak_template_key = 'middle';
$patrak_titles = array(
    'middle' => 'वार्षिक परिणाम अभिलेख पत्र (नर्सरी से कक्षा 8)',
    'high_school' => 'वार्षिक परिणाम अभिलेख पत्र (High School)',
    'higher_secondary' => 'वार्षिक परिणाम अभिलेख पत्र (Higher Sec.)',
);
$show_secondary_columns = $patrak_template_key !== 'middle';

$exam_list = array();
$subject_list = array();
foreach ($exam_rows as $student_rows) foreach ($student_rows as $rows) foreach ($rows as $row) {
    $exam_id = (int) $row['exam_id'];
    $exam_list[$exam_id] = array(
        'id' => $exam_id, 'name' => $row['exam_name'], 'order' => (int) $row['exam_order'],
        'component_id' => (int) $row['component_id'],
    );
}
foreach ($subjects as $student_subjects) foreach ($student_subjects as $row) {
    if ($row['result_category'] === 'elective') continue;
    $subject_list[(int) $row['subject_id']] = array(
        'id' => (int) $row['subject_id'], 'name' => $row['subject_name'], 'order' => (int) $row['subject_order'],
    );
}
uasort($exam_list, function ($a, $b) { return $a['order'] === $b['order'] ? $a['id'] - $b['id'] : $a['order'] - $b['order']; });
uasort($subject_list, function ($a, $b) { return $a['order'] === $b['order'] ? strnatcasecmp($a['name'], $b['name']) : $a['order'] - $b['order']; });
$summary = ($session_id && $exam_group_id && $class_id && $section_id)
    ? $this->examworkspace_model->getClassSummary($session_id, $exam_group_id, $class_id, $section_id, isset($stream_id) ? $stream_id : 0) : null;
$first_student = empty($students) ? array() : reset($students);
$class_label = empty($first_student) ? '-' : trim($first_student['class_name'] . ' / ' . $first_student['section_name'] . (!empty($first_student['stream_name']) ? ' / ' . $first_student['stream_name'] : ''));
$grade_subjects = array();
foreach ($grades as $rows) foreach ($rows as $row) $grade_subjects[$row['subject_name']] = $row['subject_name'];
$exam_weights = array();
foreach ($exam_list as $exam) {
    $exam_weights[$exam['id']] = '-';
    foreach ($components as $student_components) {
        foreach ($student_components as $subject_components) {
            foreach ($subject_components as $row) {
                if ((int) $row['component_id'] === (int) $exam['component_id']) {
                    $exam_weights[$exam['id']] = patrak_number($row['weighted_maximum']);
                    break 3;
                }
            }
        }
    }
}
?>
<div class="content-wrapper patrak-page">
    <section class="content-header"><h1><i class="fa fa-table"></i> Class Patrak</h1></section>
    <section class="content">
        <div class="box box-primary no-print"><div class="box-header with-border"><h3 class="box-title"><?php echo $this->lang->line('select_criteria'); ?></h3></div><div class="box-body">
            <?php $show_exam=false; $form_action=site_url('admin/examworkspace/patrak'); $filter_button='Load Patrak'; include APPPATH.'views/admin/examworkspace/_filter.php'; ?>
            <?php if (!empty($students)) { ?>
                <div class="btn-group" role="group"><button class="btn btn-primary" id="marksView"><i class="fa fa-table"></i> Marks View</button><button class="btn btn-default" id="gradeView"><i class="fa fa-list"></i> Grade View</button></div>
                <button class="btn btn-success" onclick="window.print()"><i class="fa fa-print"></i> Print / PDF</button>
            <?php } ?>
        </div></div>
        <?php if ($session_id && $exam_group_id && $class_id && $section_id && empty($students)) { ?><div class="alert alert-info">Generate this class result first. No Patrak data is available.</div><?php } ?>

        <?php if (!empty($students)) { ?>
        <article class="patrak-sheet marks-mode template-<?php echo html_escape($patrak_template_key); ?>" data-template="<?php echo html_escape($patrak_template_key); ?>">
            <header class="patrak-title">
                <strong>शाला का कोड : <?php echo html_escape(isset($school_header['school_code']) ? $school_header['school_code'] : '-'); ?></strong>
                <h2><?php echo html_escape($patrak_titles[$patrak_template_key]); ?><small>शिक्षण सत्र : <?php echo html_escape(isset($school_header['session_label']) ? $school_header['session_label'] : $first_student['session_name']); ?></small></h2>
                <strong>डाइस कोड : <?php echo html_escape(isset($school_header['dise_code']) ? $school_header['dise_code'] : '-'); ?></strong>
            </header>

            <table class="school-meta"><tbody>
                <tr><th>जिले का नाम</th><td><?php echo html_escape(isset($school_header['district_name']) ? $school_header['district_name'] : '-'); ?></td><th>विधानसभा क्षेत्र का नाम</th><td><?php echo html_escape(isset($school_header['assembly_name']) ? $school_header['assembly_name'] : '-'); ?></td><th>विकासखण्ड</th><td><?php echo html_escape(isset($school_header['block_name']) ? $school_header['block_name'] : '-'); ?></td></tr>
                <tr><th>जनशिक्षा केन्द्र</th><td><?php echo html_escape(isset($school_header['jan_shiksha_kendra']) ? $school_header['jan_shiksha_kendra'] : '-'); ?></td><th>ग्राम पंचायत / नगर निकाय</th><td><?php echo html_escape(isset($school_header['village_ward']) ? $school_header['village_ward'] : '-'); ?></td><th>गाँव / वार्ड</th><td><?php echo html_escape(isset($school_header['village_ward']) ? $school_header['village_ward'] : '-'); ?></td></tr>
                <tr><th>कक्षा / सेक्शन / स्ट्रीम</th><td><?php echo html_escape($class_label); ?></td><th>शाला का स्तर</th><td><?php echo html_escape(isset($school_header['school_level']) ? $school_header['school_level'] : '-'); ?></td><th>शाला का नाम</th><td><?php echo html_escape(isset($school_header['school_name']) ? $school_header['school_name'] : '-'); ?></td></tr>
                <tr><th>डाइस कोड (11 अंकों का)</th><td colspan="5"><?php echo html_escape(isset($school_header['dise_code']) ? $school_header['dise_code'] : '-'); ?></td></tr>
            </tbody></table>

            <div class="summary-row">
                <?php if ($summary) { ?><table class="band-table"><tbody>
                    <tr><th class="summary-label">कक्षा <?php echo html_escape($class_label); ?><br>परिणाम का सारांश<br>(संख्या भरें)</th><th>नामांकित</th><th>सम्मिलित</th><th>ग्रेड प्राप्तांक<br>(प्रतिशत में)</th><th>A+<small>85 से अधिक</small></th><th>A<small>76-85</small></th><th>B+<small>66-75</small></th><th>B<small>56-65</small></th><th>C+<small>51-55</small></th><th>C<small>46-50</small></th><th>D<small>33-45</small></th><th>E<small>33 से कम</small></th></tr>
                    <tr><td></td><td><?php echo (int) $summary['total_enrolled']; ?></td><td><?php echo (int) $summary['total_present']; ?></td><td></td><td><?php echo (int) $summary['85_plus']; ?></td><td><?php echo (int) $summary['76_85']; ?></td><td><?php echo (int) $summary['66_75']; ?></td><td><?php echo (int) $summary['56_65']; ?></td><td><?php echo (int) $summary['51_55']; ?></td><td><?php echo (int) $summary['46_50']; ?></td><td><?php echo (int) $summary['33_45']; ?></td><td><?php echo (int) $summary['below_33']; ?></td></tr>
                </tbody></table><?php } ?>
                <div class="instructions"><strong>निर्देश :</strong><br>वार्षिक परिणाम के इस पत्र में कक्षाध्यापक द्वारा परीक्षा परिणाम को जोड़कर संकलित किया जाए। कोष्ठक में CCE weightage के अनुसार गणना किए गए अंक दिए गए हैं। छात्र-छात्राओं के नाम तथा अन्य विवरण सावधानीपूर्वक भरें।</div>
            </div>

            <div class="patrak-scroll marks-pane"><table class="patrak-table marks-table">
                <thead><tr><th rowspan="2">क्र.</th><th rowspan="2">रोल नं.</th><th rowspan="2">स्कॉलर नं.</th><th rowspan="2">विद्यार्थी का नाम</th><th rowspan="2">पिता का नाम</th><th rowspan="2">माता का नाम</th><th rowspan="2">जन्म दिनांक</th><th rowspan="2">वर्ग</th>
                    <?php foreach ($exam_list as $exam) { ?><th colspan="<?php echo count($subject_list) + 1; ?>"><?php echo html_escape($exam['name']); ?></th><?php } ?>
                    <th rowspan="2">Grand Total</th><th rowspan="2">%</th><th rowspan="2">Grade</th><th rowspan="2">Result</th><?php if ($show_secondary_columns) { ?><th rowspan="2">EVS Grade</th><?php } ?><th rowspan="2">Supplementary</th><?php if ($show_secondary_columns) { ?><th rowspan="2">Attendance</th><?php } ?></tr>
                    <tr><?php foreach ($exam_list as $exam) { foreach ($subject_list as $subject) { ?><th><?php echo html_escape($subject['name']); ?></th><?php } ?><th>Total</th><?php } ?></tr>
                </thead><tbody>
                <?php $sr=1; foreach ($students as $student) { $sid=(int)$student['student_session_id']; $raw=isset($exam_rows[$sid])?$exam_rows[$sid]:array(); $weighted=isset($components[$sid])?$components[$sid]:array(); ?>
                    <tr><td><?php echo $sr++; ?></td><td><?php echo html_escape($student['roll_no'] ?: '-'); ?></td><td><?php echo html_escape($student['admission_no']); ?></td><td class="text-left"><?php echo html_escape($student['student_name']); ?></td><td class="text-left"><?php echo html_escape($student['father_name'] ?: '-'); ?></td><td class="text-left"><?php echo html_escape($student['mother_name'] ?: '-'); ?></td><td><?php echo $student['dob'] ? date('d-m-Y', strtotime($student['dob'])) : '-'; ?></td><td><?php echo html_escape($student['category_name'] ?: '-'); ?></td>
                    <?php foreach ($exam_list as $exam) { $exam_raw_total=0; $exam_weighted_total=0; foreach ($subject_list as $subject) { $found=null; foreach (isset($raw[$subject['id']])?$raw[$subject['id']]:array() as $row) if ((int)$row['exam_id']===$exam['id']) { $found=$row; break; } $weighted_row=patrak_weighted_result($weighted,$subject['id'],$exam['component_id']); if ($found) $exam_raw_total+=patrak_raw_total($found); if ($weighted_row) $exam_weighted_total+=(float)$weighted_row['weighted_obtained']; ?><td><?php echo patrak_mark_cell($found,$weighted_row); ?></td><?php } ?><td><?php echo patrak_number($exam_raw_total); ?><small>(<?php echo patrak_number($exam_weighted_total); ?>)</small></td><?php } ?>
                    <td><?php echo patrak_number($student['core_obtained']); ?></td><td><?php echo number_format((float)$student['percentage'],2); ?></td><td><?php echo html_escape($student['grade_name'] ?: '-'); ?></td><td><?php echo html_escape($student['result_status']); ?></td><?php if ($show_secondary_columns) { ?><td><?php echo html_escape(patrak_evs_grade(isset($grades[$sid]) ? $grades[$sid] : array())); ?></td><?php } ?><td><?php echo html_escape($student['supplementary_subjects'] ?: '-'); ?></td><?php if ($show_secondary_columns) { ?><td><?php echo (int) $student['total_attendant_lecture']; ?> / <?php echo (int) $student['total_lecture']; ?></td><?php } ?></tr>
                <?php } ?></tbody>
            </table></div>

            <div class="patrak-scroll grade-pane" style="display:none"><table class="patrak-table grade-patrak-table"><thead><tr><th>क्र.</th><th>रोल नं.</th><th>स्कॉलर नं.</th><th>विद्यार्थी का नाम</th><?php foreach ($grade_subjects as $name) { ?><th><?php echo html_escape($name); ?></th><?php } ?></tr></thead><tbody>
                <?php $sr=1; foreach ($students as $student) { $sid=(int)$student['student_session_id']; $student_grade_map=array(); foreach(isset($grades[$sid])?$grades[$sid]:array() as $row) $student_grade_map[$row['subject_name']]=$row['grade_value']; ?><tr><td><?php echo $sr++; ?></td><td><?php echo html_escape($student['roll_no'] ?: '-'); ?></td><td><?php echo html_escape($student['admission_no']); ?></td><td class="text-left"><?php echo html_escape($student['student_name']); ?></td><?php foreach($grade_subjects as $name){ ?><td><?php echo html_escape(isset($student_grade_map[$name])?$student_grade_map[$name]:'-'); ?></td><?php } ?></tr><?php } ?>
            </tbody></table></div>

            <footer class="patrak-footer">
                <div class="notes"><strong>टिप्पणी :</strong> मुख्य अंक वास्तविक प्राप्तांक हैं और कोष्ठक के अंक configured CCE weightage के अनुसार calculated marks हैं। ABS अनुपस्थित विद्यार्थी को दर्शाता है। Grand Total और परिणाम Generate Result द्वारा तैयार किए गए dataset से लिए गए हैं।</div>
                <div class="weightage-boxes"><?php foreach ($exam_list as $exam) { ?><div><strong><?php echo html_escape($exam['name']); ?></strong><br>Weightage: <?php echo $exam_weights[$exam['id']]; ?></div><?php } ?></div>
                <div class="signatures"><span>कक्षाध्यापक के हस्ताक्षर</span><span>प्रधानाध्यापक के हस्ताक्षर</span></div>
            </footer>
        </article>
        <?php } ?>
    </section>
</div>
<style>
@page{size:A3 landscape;margin:5mm}.patrak-sheet{box-sizing:border-box;min-width:400mm;margin:0 auto 20px;background:#fff;color:#111;border:1px solid #111;font-family:Arial,"Nirmala UI",sans-serif}.patrak-title{display:grid;grid-template-columns:1fr 2fr 1fr;align-items:center;padding:1.5mm 2mm;border-bottom:1px solid #111;text-align:center}.patrak-title>strong:first-child{text-align:left}.patrak-title>strong:last-child{text-align:right}.patrak-title h2{margin:0;font-size:17px;line-height:1.1}.patrak-title h2 small{display:block;margin-top:1mm;font-size:12px;font-weight:700}.patrak-sheet table{width:100%;border-collapse:collapse;empty-cells:show;color:#111}.patrak-sheet th,.patrak-sheet td{border:1px solid #222;padding:1.2mm;font-size:8px;line-height:1.2;text-align:center;vertical-align:middle}.school-meta th{width:12%;text-align:left;font-size:9px}.school-meta td{width:21%;text-align:left;font-size:9px}.summary-row{display:grid;grid-template-columns:minmax(0,2fr) minmax(80mm,1fr);gap:3mm;padding:3mm 0}.band-table .summary-label{width:42mm;text-align:left}.band-table th{font-size:8px}.band-table th small,.patrak-table td small{display:block;font-size:6.5px;font-weight:400}.instructions{border:1px solid #222;padding:2mm;font-size:8px;line-height:1.35}.patrak-scroll{overflow:auto}.patrak-table{white-space:normal;table-layout:auto}.patrak-table thead{display:table-header-group}.patrak-table tr{break-inside:avoid}.patrak-table th{font-size:6.5px;padding:.8mm .5mm}.patrak-table td{font-size:7px;padding:.9mm .6mm;height:9mm}.marks-table th:nth-child(4),.marks-table td:nth-child(4){min-width:27mm}.marks-table th:nth-child(5),.marks-table td:nth-child(5),.marks-table th:nth-child(6),.marks-table td:nth-child(6){min-width:23mm}.text-left{text-align:left!important}.patrak-footer{padding:3mm 0}.notes{font-size:8px;line-height:1.4}.weightage-boxes{display:flex;justify-content:flex-end;gap:2mm;margin-top:2mm}.weightage-boxes div{min-width:33mm;border:1px solid #222;padding:1.5mm;text-align:center;font-size:7px}.signatures{display:flex;justify-content:space-between;padding:15mm 3mm 3mm;font-size:9px;font-weight:700}.grade-patrak-table td{height:8mm}@media print{html,body{margin:0!important;padding:0!important;background:#fff!important}.main-header,.main-sidebar,.content-header,.main-footer,.no-print,.control-sidebar,.control-sidebar-bg,.context-help-button,.context-help-drawer,.context-help-overlay{display:none!important}.wrapper{overflow:visible!important;min-height:0!important}.patrak-page.content-wrapper{margin:0!important;padding:0!important;min-height:0!important;background:#fff!important}.patrak-page>.content{margin:0!important;padding:0!important;min-height:0!important}.patrak-sheet{min-width:0;width:100%;margin:0;border:0}.patrak-scroll{overflow:visible}.patrak-sheet,.patrak-sheet *{-webkit-print-color-adjust:exact;print-color-adjust:exact}.patrak-table th{font-size:5.5px;padding:.55mm .35mm}.patrak-table td{font-size:6px;padding:.55mm .35mm;height:7.5mm}.marks-table th:nth-child(4),.marks-table td:nth-child(4){min-width:21mm}.marks-table th:nth-child(5),.marks-table td:nth-child(5),.marks-table th:nth-child(6),.marks-table td:nth-child(6){min-width:18mm}.patrak-sheet.marks-mode .grade-pane{display:none!important}.patrak-sheet.grade-mode .marks-pane{display:none!important}.patrak-sheet.grade-mode .grade-pane{display:block!important}.patrak-footer{break-inside:avoid}}
</style>
<script>$('#marksView').on('click',function(){$('.patrak-sheet').removeClass('grade-mode').addClass('marks-mode');$('.marks-pane').show();$('.grade-pane').hide();$(this).addClass('btn-primary').removeClass('btn-default');$('#gradeView').addClass('btn-default').removeClass('btn-primary');});$('#gradeView').on('click',function(){$('.patrak-sheet').removeClass('marks-mode').addClass('grade-mode');$('.marks-pane').hide();$('.grade-pane').show();$(this).addClass('btn-primary').removeClass('btn-default');$('#marksView').addClass('btn-default').removeClass('btn-primary');});</script>
