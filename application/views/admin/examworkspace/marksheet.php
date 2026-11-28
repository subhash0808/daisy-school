<?php
$logo_path = isset($school_header['logo_path']) ? trim((string)$school_header['logo_path']) : '';
$logo_exists = $logo_path !== '' && file_exists(FCPATH . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, ltrim($logo_path, '/\\')));
$report_accent = isset($report_template['accent_color']) && preg_match('/^#[0-9a-fA-F]{6}$/', $report_template['accent_color'])
    ? strtolower($report_template['accent_color']) : '#2444a5';
$marksheet_plan = isset($report_template['marksheet_plan']) && is_array($report_template['marksheet_plan']) ? $report_template['marksheet_plan'] : array();
$score_display_mode = isset($marksheet_plan['score_display']) ? $marksheet_plan['score_display'] : 'auto';
$configured_grade_report = isset($exam_type) && $exam_type !== 'basic_system' && !empty($grade_ranges);
$grade_report = $score_display_mode === 'grade' ? !empty($grade_ranges) : ($score_display_mode === 'auto' && $configured_grade_report);
$score_both = $score_display_mode === 'both' && !empty($grade_ranges);
$max_marks_display = isset($marksheet_plan['max_marks_display']) && $marksheet_plan['max_marks_display'] === 'header' ? 'header' : 'column';
$marksheet_template_key = isset($report_template['marksheet_template_key']) ? $report_template['marksheet_template_key'] : 'school_classic';
$page_orientation = isset($marksheet_plan['page_orientation']) && $marksheet_plan['page_orientation'] === 'landscape' ? 'landscape' : 'portrait';
$background_path = isset($marksheet_plan['background_image']) ? trim((string)$marksheet_plan['background_image']) : '';
$background_opacity = isset($marksheet_plan['background_opacity']) ? max(5, min(100, (int)$marksheet_plan['background_opacity'])) : 20;
$background_exists = $background_path !== '' && strpos($background_path, '..') === false
    && file_exists(FCPATH . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, ltrim($background_path, '/\\')));
$GLOBALS['score_both'] = $score_both;
function exam_mark_number($value) {
    return rtrim(rtrim(number_format((float)$value, 2, '.', ''), '0'), '.');
}
function exam_is_absent($row) {
    if (empty($row)) return false;
    return in_array(strtolower(trim((string)$row['attendence'])), array('absent','abs','a'), true);
}
function exam_theory_cell($row) {
    if (empty($row)) return '-';
    if (exam_is_absent($row)) return 'ABS';
    $theory = $row['theory_marks'] !== null ? (float)$row['theory_marks'] : (float)$row['get_marks'];
    return exam_mark_number($theory);
}
function exam_practical_cell($row) {
    if (empty($row) || (float)$row['practical_max_marks'] <= 0) return '-';
    if (exam_is_absent($row)) return 'ABS';
    return $row['practical_marks'] === null ? '-' : exam_mark_number($row['practical_marks']);
}
function exam_max_cell($row) {
    if (empty($row)) return '-';
    $theory = (float)$row['theory_max_marks']; $practical = (float)$row['practical_max_marks'];
    if ($theory <= 0 && $practical <= 0) return exam_mark_number($row['max_marks']);
    return $practical > 0 ? exam_mark_number($theory).'/'.exam_mark_number($practical) : exam_mark_number($theory);
}
function exam_max_total($row) {
    if (empty($row)) return 0.0;
    $theory = (float)$row['theory_max_marks']; $practical = (float)$row['practical_max_marks'];
    return ($theory > 0 || $practical > 0) ? $theory + $practical : (float)$row['max_marks'];
}
function exam_obtained_total($row) {
    if (empty($row) || exam_is_absent($row)) return 0.0;
    $theory = $row['theory_marks'] !== null ? (float)$row['theory_marks'] : (float)$row['get_marks'];
    return $theory + ((float)$row['practical_max_marks'] > 0 && $row['practical_marks'] !== null ? (float)$row['practical_marks'] : 0.0);
}
function exam_next_class($class_name) {
    $map = array(
        'NURSERY' => 'LKG', 'LKG' => 'UKG', 'UKG' => 'I',
        'I' => 'II', 'II' => 'III', 'III' => 'IV', 'IV' => 'V', 'V' => 'VI', 'VI' => 'VII',
        'VII' => 'VIII', 'VIII' => 'IX', 'IX' => 'X', 'X' => 'XI', 'XI' => 'XII', 'XII' => '-',
        '1' => '2', '2' => '3', '3' => '4', '4' => '5', '5' => '6', '6' => '7',
        '7' => '8', '8' => '9', '9' => '10', '10' => '11', '11' => '12', '12' => '-',
    );
    $key = strtoupper(trim((string)$class_name));
    return isset($map[$key]) ? $map[$key] : '-';
}
function exam_grade_from_ranges($percentage, $exam_type, $grade_ranges) {
    foreach ((array)$grade_ranges as $range) {
        if (isset($range['exam_type']) && (string)$range['exam_type'] !== (string)$exam_type) continue;
        if (!isset($range['mark_from'], $range['mark_upto']) || !is_numeric($range['mark_from']) || !is_numeric($range['mark_upto'])) continue;
        $lower=min((float)$range['mark_from'],(float)$range['mark_upto']);
        $upper=max((float)$range['mark_from'],(float)$range['mark_upto']);
        if ((float)$percentage >= $lower && (float)$percentage <= $upper) {
            $name=isset($range['name'])?trim((string)$range['name']):'';
            return $name===''?null:$name;
        }
    }
    return null;
}
function exam_score_display($obtained, $maximum, $grade_report, $exam_type, $grade_ranges) {
    if ((float)$maximum <= 0) return '-';
    $grade=exam_grade_from_ranges(((float)$obtained*100)/(float)$maximum,$exam_type,$grade_ranges);
    if (!empty($GLOBALS['score_both'])) return exam_mark_number($obtained).' / '.($grade===null?'-':$grade);
    if (!$grade_report) return exam_mark_number($obtained);
    return $grade===null?'-':$grade;
}
function exam_core_final_summary($core_subjects, $class_name, $exam_type, $grade_ranges) {
    $obtained = 0.0;
    $maximum = 0.0;
    $failed_subjects = array();
    foreach ($core_subjects as $subject) {
        $obtained += isset($subject['final_obtained']) ? (float)$subject['final_obtained'] : 0.0;
        $maximum += isset($subject['final_maximum']) ? (float)$subject['final_maximum'] : 0.0;
        if (!empty($subject['is_failed'])) $failed_subjects[] = $subject;
    }
    $percentage = $maximum > 0 ? ($obtained * 100) / $maximum : 0.0;
    $failed_count = count($failed_subjects);
    $status = $failed_count === 0 ? 'Pass' : ($failed_count <= 2 ? 'Supplementary' : 'Fail');
    $division = null;
    $grade = null;
    $promoted_to = null;
    if ($status === 'Pass' && $percentage >= 33) {
        $division = $percentage >= 60 ? 'First' : ($percentage >= 45 ? 'Second' : 'Third');
        $configured_grade=exam_grade_from_ranges($percentage,$exam_type,$grade_ranges);
        $grade=$configured_grade!==null?$configured_grade:($percentage >= 75 ? 'A' : ($percentage >= 60 ? 'B' : ($percentage >= 45 ? 'C' : 'D')));
        $promoted_to = exam_next_class($class_name);
    } elseif ($status === 'Pass') {
        $status = 'Fail';
    }
    return array(
        'obtained' => $obtained,
        'maximum' => $maximum,
        'percentage' => $percentage,
        'status' => $status,
        'division' => $division,
        'grade' => $grade,
        'promoted_to' => $promoted_to,
        'supplementary_subjects' => implode(', ', array_map(function($subject) { return $subject['subject_name']; }, $failed_subjects)),
    );
}
?>
<div class="content-wrapper marksheet-page" style="--report-accent:<?php echo html_escape($report_accent); ?>">
    <section class="content-header"><h1><i class="fa fa-file-text-o"></i> Print Marksheet</h1></section>
    <section class="content">
        <div class="box box-primary no-print"><div class="box-header with-border"><h3 class="box-title"><?php echo $this->lang->line('select_criteria'); ?></h3></div><div class="box-body">
            <?php $show_exam=false;$form_action=site_url('admin/examworkspace/marksheet');$filter_button='Load All';include APPPATH.'views/admin/examworkspace/_filter.php'; ?>
            <?php if (!empty($students)) { ?><div class="row"><div class="col-sm-5"><select id="marksheetStudent" class="form-control"><option value="">All Students</option><?php foreach($students as $student){ ?><option value="<?php echo (int)$student['student_session_id']; ?>"><?php echo html_escape($student['admission_no'].' - '.$student['student_name']); ?></option><?php } ?></select></div><div class="col-sm-2"><button class="btn btn-info btn-block" id="loadOneMarksheet"><i class="fa fa-user"></i> Load Student</button></div><div class="col-sm-2"><button class="btn btn-success btn-block" onclick="window.print()"><i class="fa fa-print"></i> Print / PDF</button></div></div><?php } ?>
        </div></div>
        <?php if ($session_id && $exam_group_id && $class_id && $section_id && empty($students)) { ?><div class="alert alert-info">No saved marks or grades are available for this selection.</div><?php } ?>
        <div class="marksheet-stack">
        <?php foreach ($students as $student) {
            $sid=(int)$student['student_session_id'];
            $student_subjects=isset($subjects[$sid])?$subjects[$sid]:array();
            $student_components=isset($components[$sid])?$components[$sid]:array();
            $student_exam_rows=isset($exam_rows[$sid])?$exam_rows[$sid]:array();
            $student_grades=isset($grades[$sid])?$grades[$sid]:array();
            $core_subjects=array_values(array_filter($student_subjects,function($subject){return isset($subject['result_category']) && $subject['result_category']==='core';}));
            $additional_subjects=array_values(array_filter($student_subjects,function($subject){return isset($subject['result_category']) && $subject['result_category']==='additional';}));
            // The master category is authoritative; do not trust a result snapshot made before a category correction.
            $core_final=exam_core_final_summary(
                $core_subjects,
                $student['class_name'],
                isset($exam_type)?$exam_type:'basic_system',
                isset($grade_ranges)?$grade_ranges:array()
            );
            $student_exam_list=array();
            foreach($student_exam_rows as $rows) foreach($rows as $row){
                $exam_id=(int)$row['exam_id'];
                if(!isset($student_exam_list[$exam_id])) $student_exam_list[$exam_id]=array('id'=>$exam_id,'name'=>$row['exam_name'],'order'=>(int)$row['exam_order'],'has_practical'=>false);
                if((float)$row['practical_max_marks']>0) $student_exam_list[$exam_id]['has_practical']=true;
            }
            uasort($student_exam_list,function($a,$b){return $a['order']===$b['order']?$a['id']-$b['id']:$a['order']-$b['order'];});
            $student_exam_blocks=array();
            $plan_mappings=isset($marksheet_plan['exam_mappings'])&&is_array($marksheet_plan['exam_mappings'])?$marksheet_plan['exam_mappings']:array();
            if(isset($marksheet_plan['layout_mode'])&&$marksheet_plan['layout_mode']==='terms'&&!empty($plan_mappings)){
                $term_blocks=array();
                foreach($student_exam_list as $exam_id=>$exam){
                    $mapping=isset($plan_mappings[$exam_id])?$plan_mappings[$exam_id]:array();
                    $term_name=trim(isset($mapping['term_name'])?(string)$mapping['term_name']:'');
                    if($term_name==='')$term_name='Unassigned Exams';
                    $term_key=strtolower($term_name);
                    if(!isset($term_blocks[$term_key]))$term_blocks[$term_key]=array('title'=>$term_name,'order'=>(int)(isset($mapping['term_order'])?$mapping['term_order']:999),'exams'=>array(),'include_ids'=>array());
                    $exam['plan_order']=(int)(isset($mapping['exam_order'])?$mapping['exam_order']:$exam['order']);
                    $term_blocks[$term_key]['exams'][$exam_id]=$exam;
                    if(!empty($mapping['include_in_total']))$term_blocks[$term_key]['include_ids'][]=(int)$exam_id;
                }
                uasort($term_blocks,function($a,$b){return $a['order']===$b['order']?strcmp($a['title'],$b['title']):$a['order']-$b['order'];});
                foreach($term_blocks as $term){uasort($term['exams'],function($a,$b){return $a['plan_order']===$b['plan_order']?$a['id']-$b['id']:$a['plan_order']-$b['plan_order'];});$student_exam_blocks[]=$term;}
            }else{
                foreach(array_chunk($student_exam_list,4,true) as $exams)$student_exam_blocks[]=array('title'=>'','order'=>0,'exams'=>$exams,'include_ids'=>array());
            }
            $has_final_result=!empty($student['generated_result_id']);
        ?>
            <article class="progress-report orientation-<?php echo $page_orientation; ?> template-<?php echo html_escape($marksheet_template_key); ?>" data-student-session-id="<?php echo $sid; ?>">
                <?php if($background_exists){ ?><img class="report-background" src="<?php echo html_escape(base_url(ltrim($background_path,'/'))); ?>" style="opacity:<?php echo number_format($background_opacity / 100, 2, '.', ''); ?>" alt=""><?php } ?>
                <header class="report-school-header">
                    <div class="report-codes">
                        <span>SCHOOL CODE: <strong><?php echo html_escape(isset($school_header['school_code'])?$school_header['school_code']:'-'); ?></strong></span>
                        <span>DISE CODE: <strong><?php echo html_escape(isset($school_header['dise_code'])?$school_header['dise_code']:'-'); ?></strong></span>
                    </div>
                    <div class="report-school-identity">
                        <div class="school-logo-slot"><?php if ($logo_exists) { ?><img class="school-logo" src="<?php echo html_escape(base_url(ltrim($logo_path,'/'))); ?>" alt="School logo"><?php } ?></div>
                        <div class="report-school-name">
                            <h2><?php echo html_escape(isset($school_header['school_name'])?$school_header['school_name']:'School'); ?></h2>
                            <p><?php echo html_escape(isset($school_header['school_address'])?$school_header['school_address']:''); ?></p>
                            <small><?php echo html_escape(trim((isset($school_header['phone'])?$school_header['phone']:'').' '.(isset($school_header['email'])?$school_header['email']:''))); ?></small>
                        </div>
                        <div class="student-photo">
                            <?php $photo_path = isset($student['image']) ? ltrim((string)$student['image'], '/\\') : '';
                            if ($photo_path !== '' && is_file(FCPATH . $photo_path)) { ?><img src="<?php echo html_escape(base_url($photo_path)); ?>" alt="Student photo"><?php } ?>
                        </div>
                    </div>
                    <h3>PROGRESS REPORT CARD - <?php echo html_escape(isset($school_header['session_label'])?$school_header['session_label']:$student['session_name']); ?></h3>
                </header>
                <section><h4>PART - A &nbsp; STUDENT PROFILE</h4>
                    <table class="profile-table"><tbody>
                        <tr><td><strong>Student's Name:</strong> <?php echo html_escape($student['student_name']); ?></td><td><strong>Admission / Roll No:</strong> <?php echo html_escape($student['admission_no'].' / '.($student['roll_no']?:'-')); ?></td><td><strong>Father's Name:</strong> <?php echo html_escape($student['father_name']?:'-'); ?></td></tr>
                        <tr><td><strong>Aadhaar No:</strong> <?php echo html_escape($student['adhar_no']?:'-'); ?></td><td><strong>SSSMID:</strong> <?php echo html_escape($student['samagra_id']?:'-'); ?></td><td><strong>Mother's Name:</strong> <?php echo html_escape($student['mother_name']?:'-'); ?></td></tr>
                        <tr><td><strong>Date of Birth:</strong> <?php echo $student['dob']?date('d-m-Y',strtotime($student['dob'])):'-'; ?></td><td><strong>Class / Sec.<?php echo !empty($student['stream_name']) ? ' / Stream' : ''; ?>:</strong> <?php echo html_escape($student['class_name'].' / '.$student['section_name'].(!empty($student['stream_name']) ? ' / '.$student['stream_name'] : '')); ?></td><td><strong>PEN / APAAR:</strong> <?php echo html_escape(($student['pen_no']?:'-').' / '.($student['apaar_id']?:'-')); ?></td></tr>
                    </tbody></table>
                </section>
                <?php if (!empty($student_exam_blocks) && (!empty($core_subjects) || !empty($additional_subjects))) {
                    if (isset($marksheet_plan['layout_mode']) && $marksheet_plan['layout_mode'] === 'terms') {
                        include APPPATH . 'views/admin/examworkspace/_marksheet_term_table.php';
                    } else { ?><section class="academic-section"><h4>PART - B &nbsp; ACADEMIC PERFORMANCE</h4>
                <?php foreach ($student_exam_blocks as $block_index => $exam_block) {
                    $block_exams=$exam_block['exams'];
                    $include_ids=array_map('intval',$exam_block['include_ids']);
                    $show_term_total=$exam_block['title']!=='';
                    $show_final=$has_final_result&&$block_index===count($student_exam_blocks)-1;
                    $academic_column_count=1+($show_term_total?2:0)+($show_final?3:0);
                    foreach($block_exams as $exam)$academic_column_count+=$exam['has_practical']?3:2;
                    $score_heading=$score_both?'Obt./Grade':($grade_report?'Grade':'Obt.');
                ?>
                    <table class="academic-table">
                        <?php if($show_term_total){ ?><caption><?php echo html_escape($exam_block['title']); ?></caption><?php } ?>
                        <colgroup><col class="subject-column"><?php foreach($block_exams as $exam){ ?><col span="<?php echo $exam['has_practical']?3:2; ?>"><?php } if($show_term_total){ ?><col><col><?php } if($show_final){ ?><col class="final-max-column"><col class="final-obtained-column"><col class="remark-column"><?php } ?></colgroup>
                        <thead><tr><th rowspan="2">Subject</th><?php foreach($block_exams as $exam){ ?><th colspan="<?php echo $exam['has_practical']?3:2; ?>"><?php echo html_escape($exam['name']); ?></th><?php } if($show_term_total){ ?><th colspan="2"><?php echo html_escape($exam_block['title']); ?> Total</th><?php } if($show_final){ ?><th colspan="3">Final Result</th><?php } ?></tr>
                        <tr><?php foreach($block_exams as $exam){ ?><th>Max</th><th><?php echo $exam['has_practical']?'Th ':''; ?><?php echo $score_heading; ?></th><?php if($exam['has_practical']){ ?><th>Pr <?php echo $score_heading; ?></th><?php } } if($show_term_total){ ?><th>Max</th><th><?php echo $score_heading; ?></th><?php } if($show_final){ ?><th>Max</th><th><?php echo $score_heading; ?></th><th>Remark</th><?php } ?></tr></thead>
                        <tbody>
                        <?php $exam_totals=array(); foreach($core_subjects as $subject){
                            $sub_id=(int)$subject['subject_id'];$by_exam=array();$term_subject_max=0.0;$term_subject_obtained=0.0;
                            foreach(isset($student_exam_rows[$sub_id])?$student_exam_rows[$sub_id]:array() as $r)$by_exam[(int)$r['exam_id']]=$r;
                        ?><tr><td><?php echo html_escape($subject['subject_name']); ?></td>
                            <?php foreach($block_exams as $exam){
                                $r=isset($by_exam[$exam['id']])?$by_exam[$exam['id']]:null;
                                if(!isset($exam_totals[$exam['id']]))$exam_totals[$exam['id']]=array('max'=>0,'theory_max'=>0,'practical_max'=>0,'theory'=>0,'practical'=>0);
                                if($r){
                                    $row_max=exam_max_total($r);$row_obtained=exam_obtained_total($r);
                                    $exam_totals[$exam['id']]['max']+=$row_max;
                                    $exam_totals[$exam['id']]['theory_max']+=(float)$r['theory_max_marks']>0?(float)$r['theory_max_marks']:(float)$r['max_marks'];
                                    $exam_totals[$exam['id']]['practical_max']+=(float)$r['practical_max_marks'];
                                    if(!exam_is_absent($r)){
                                        $exam_totals[$exam['id']]['theory']+=(float)($r['theory_marks']!==null?$r['theory_marks']:$r['get_marks']);
                                        if((float)$r['practical_max_marks']>0)$exam_totals[$exam['id']]['practical']+=(float)$r['practical_marks'];
                                    }
                                    if(in_array((int)$exam['id'],$include_ids,true)){$term_subject_max+=$row_max;$term_subject_obtained+=$row_obtained;}
                                }
                            ?><td><?php echo exam_max_cell($r); ?></td><td><?php echo $r&&exam_is_absent($r)?'ABS':html_escape(exam_score_display($r?(float)($r['theory_marks']!==null?$r['theory_marks']:$r['get_marks']):0,$r?((float)$r['theory_max_marks']>0?(float)$r['theory_max_marks']:(float)$r['max_marks']):0,$grade_report,$exam_type,$grade_ranges)); ?></td><?php if($exam['has_practical']){ ?><td><?php echo $r&&exam_is_absent($r)?'ABS':html_escape(exam_score_display($r&&$r['practical_marks']!==null?(float)$r['practical_marks']:0,$r?(float)$r['practical_max_marks']:0,$grade_report,$exam_type,$grade_ranges)); ?></td><?php } } ?>
                            <?php if($show_term_total){ ?><td><?php echo exam_mark_number($term_subject_max); ?></td><td class="term-obtained"><?php echo html_escape(exam_score_display($term_subject_obtained,$term_subject_max,$grade_report,$exam_type,$grade_ranges)); ?></td><?php } ?>
                            <?php if($show_final){$subject_final_obtained=isset($subject['final_obtained'])?(float)$subject['final_obtained']:0;$subject_final_maximum=isset($subject['final_maximum'])?(float)$subject['final_maximum']:0;?><td><?php echo exam_mark_number($subject_final_maximum); ?></td><td class="final-obtained"><?php echo html_escape(exam_score_display($subject_final_obtained,$subject_final_maximum,$grade_report,$exam_type,$grade_ranges)); ?></td><td><?php echo !empty($subject['is_failed'])?html_escape($subject['fail_reason']):''; ?></td><?php } ?></tr>
                        <?php } ?>
                        <tr class="total-row"><td>Total (Core)</td><?php $term_core_max=0.0;$term_core_obtained=0.0;foreach($block_exams as $exam){$totals=isset($exam_totals[$exam['id']])?$exam_totals[$exam['id']]:array('max'=>0,'theory_max'=>0,'practical_max'=>0,'theory'=>0,'practical'=>0);if(in_array((int)$exam['id'],$include_ids,true)){$term_core_max+=$totals['max'];$term_core_obtained+=$totals['theory']+$totals['practical'];} ?>
                            <td><?php echo exam_mark_number($totals['max']); ?></td><td><?php echo html_escape(exam_score_display($totals['theory'],$totals['theory_max'],$grade_report,$exam_type,$grade_ranges)); ?></td><?php if($exam['has_practical']){ ?><td><?php echo html_escape(exam_score_display($totals['practical'],$totals['practical_max'],$grade_report,$exam_type,$grade_ranges)); ?></td><?php } } ?>
                            <?php if($show_term_total){ ?><td><?php echo exam_mark_number($term_core_max); ?></td><td class="term-obtained"><?php echo html_escape(exam_score_display($term_core_obtained,$term_core_max,$grade_report,$exam_type,$grade_ranges)); ?></td><?php } ?>
                            <?php if($show_final){ ?><td><?php echo exam_mark_number($core_final['maximum']); ?></td><td class="final-obtained"><?php echo html_escape(exam_score_display($core_final['obtained'],$core_final['maximum'],$grade_report,$exam_type,$grade_ranges)); ?></td><td></td><?php } ?>
                        </tr>
                        <?php if(!empty($additional_subjects)){ ?><tr class="additional-heading"><td colspan="<?php echo $academic_column_count; ?>">Additional Subjects (not included in Total or Final Result)</td></tr>
                        <?php foreach($additional_subjects as $subject){$sub_id=(int)$subject['subject_id'];$by_exam=array();$term_subject_max=0.0;$term_subject_obtained=0.0;foreach(isset($student_exam_rows[$sub_id])?$student_exam_rows[$sub_id]:array() as $r)$by_exam[(int)$r['exam_id']]=$r; ?>
                            <tr><td><?php echo html_escape($subject['subject_name']); ?></td><?php foreach($block_exams as $exam){$r=isset($by_exam[$exam['id']])?$by_exam[$exam['id']]:null;if($r&&in_array((int)$exam['id'],$include_ids,true)){$term_subject_max+=exam_max_total($r);$term_subject_obtained+=exam_obtained_total($r);} ?><td><?php echo exam_max_cell($r); ?></td><td><?php echo $r&&exam_is_absent($r)?'ABS':html_escape(exam_score_display($r?(float)($r['theory_marks']!==null?$r['theory_marks']:$r['get_marks']):0,$r?((float)$r['theory_max_marks']>0?(float)$r['theory_max_marks']:(float)$r['max_marks']):0,$grade_report,$exam_type,$grade_ranges)); ?></td><?php if($exam['has_practical']){ ?><td><?php echo $r&&exam_is_absent($r)?'ABS':html_escape(exam_score_display($r&&$r['practical_marks']!==null?(float)$r['practical_marks']:0,$r?(float)$r['practical_max_marks']:0,$grade_report,$exam_type,$grade_ranges)); ?></td><?php } } ?><?php if($show_term_total){ ?><td><?php echo exam_mark_number($term_subject_max); ?></td><td><?php echo html_escape(exam_score_display($term_subject_obtained,$term_subject_max,$grade_report,$exam_type,$grade_ranges)); ?></td><?php } ?><?php if($show_final){ ?><td></td><td></td><td></td><?php } ?></tr>
                        <?php } } ?></tbody>
                    </table>
                <?php } ?></section><?php } } ?>
                <?php if(!empty($student_grades)) { ?><section><h4>PART - C &nbsp; CO-SCHOLASTIC AREA</h4>
                    <table class="grade-table"><colgroup><?php for($i=0;$i<3;$i++) { ?><col class="activity-column"><col class="grade-column"><?php } ?></colgroup>
                        <thead><tr><?php for($i=0;$i<3;$i++) { ?><th>Activity</th><th>Grade</th><?php } ?></tr></thead>
                        <tbody><?php foreach(array_chunk($student_grades,3) as $grade_chunk) { ?><tr><?php foreach($grade_chunk as $grade) { ?><td><?php echo html_escape($grade['subject_name']); ?></td><td><?php echo html_escape($grade['grade_value']?:'-'); ?></td><?php } for($i=count($grade_chunk);$i<3;$i++) { ?><td></td><td></td><?php } ?></tr><?php } ?></tbody>
                    </table>
                </section><?php } ?>
                <?php if ($has_final_result) { ?><section class="report-final"><h4>FINAL RESULT</h4><table class="final-table"><thead><tr><th>Obtained</th><th>Percentage</th><th>Division</th><th>Grade</th><th>Promoted to Class</th><th>Result</th><th>Attendance</th><th>Result Open Date</th></tr></thead><tbody><tr><td><?php echo number_format((float)$core_final['obtained'],2); ?></td><td><?php echo number_format((float)$core_final['percentage'],2); ?>%</td><td><?php echo html_escape($core_final['division']?:'-'); ?></td><td><?php echo html_escape($core_final['grade']?:'-'); ?></td><td><?php echo html_escape($core_final['promoted_to']?:'-'); ?></td><td><?php echo html_escape($core_final['status']); ?></td><td><?php echo (int)$student['total_attendant_lecture'].' / '.(int)$student['total_lecture']; ?></td><td><?php echo date('d/m/Y',strtotime($student['generated_at'])); ?></td></tr><tr><td colspan="8" class="supplementary-subjects"><strong>Supplementary subjects:</strong> <?php echo html_escape($core_final['supplementary_subjects']?:'Nil'); ?></td></tr></tbody></table></section><?php } ?>
                <footer><span>Class Teacher</span><span>Principal</span></footer>
            </article>
        <?php } ?>
        </div>
    </section>
</div>
<style>
@page { size: A4 <?php echo $page_orientation; ?>; margin: 8mm; }
.marksheet-stack { max-width:100%; overflow-x:auto; padding:2px 0 18px; }
.progress-report { position:relative; isolation:isolate; box-sizing:border-box; width:<?php echo $page_orientation==='landscape'?'281mm':'194mm'; ?>; min-height:<?php echo $page_orientation==='landscape'?'194mm':'280mm'; ?>; margin:0 auto 24px; padding:3mm; border:1px solid #222; border-radius:4px; background-color:#fff; color:#102a43; font-family:Arial,sans-serif; line-height:1.25; display:flex; flex-direction:column; overflow:hidden; }
.progress-report > *:not(.report-background) { position:relative; z-index:1; }
.progress-report .report-background { position:absolute; z-index:0; inset:0; width:100%; height:100%; object-fit:fill; pointer-events:none; }
.progress-report * { box-sizing:border-box; letter-spacing:0; }
.report-school-header { text-align:center; }
.report-codes { display:flex; justify-content:space-between; gap:5mm; margin-bottom:3mm; font-size:7.5px; }
.report-codes strong { color:#cf2727; }
.report-school-identity { display:grid; grid-template-columns:22mm minmax(0,1fr) 22mm; gap:3mm; align-items:start; }
.school-logo-slot { padding:1mm; }
.progress-report .school-logo { display:block; width:20mm; height:24mm; object-fit:contain; }
.progress-report .student-photo { width:20mm; height:24mm; border:1px solid #111; justify-self:end; }
.student-photo img { display:block; width:100%; height:100%; object-fit:contain; }
.report-school-name { min-width:0; }
.report-school-header h2 { margin:0 0 2mm; font-family:Georgia,'Times New Roman',serif; font-weight:bold; font-size:24px; line-height:1.05; text-transform:uppercase; overflow-wrap:anywhere; }
.report-school-header p { margin:0 0 1mm; font-size:9px; line-height:1.35; overflow-wrap:anywhere; }
.report-school-header small { display:block; font-size:8px; overflow-wrap:anywhere; }
.report-school-header h3 { display:table; max-width:100%; margin:4mm auto 0; padding:1.2mm 10mm; border-radius:2px; background:#ce2828; color:#fff; font-family:Georgia,'Times New Roman',serif; font-weight:bold; font-size:13px; line-height:1.2; }
.progress-report section { margin-top:2mm; break-inside:avoid; }
.progress-report section h4 { margin:0; padding:1.4mm 2mm; border:1px solid var(--report-accent); border-bottom:0; background:var(--report-accent); color:#fff; font:700 11px/1.2 Arial,sans-serif; }
.progress-report table { width:100%; table-layout:fixed; border-collapse:collapse; empty-cells:show; color:inherit; }
.progress-report th,.progress-report td { border:1px solid #222; padding:1mm 1.2mm; font-size:10.5px; line-height:1.25; vertical-align:middle; overflow-wrap:anywhere; }
.progress-report th { font-weight:700; text-align:center; background:#f2f3f5; }
.progress-report .profile-table td { width:33.333%; padding:2mm 1.4mm; }
.academic-table { text-align:center; }
.academic-table + .academic-table { margin-top:2mm; }
.academic-table caption { padding:1.2mm 2mm; border:1px solid #222; border-bottom:0; background:#f5f6f8; color:#111; font-size:11px; font-weight:700; text-align:left; }
.academic-table .subject-column { width:15%; }
.academic-table .final-max-column { width:5.5%; }
.academic-table .final-obtained-column { width:6.5%; }
.academic-table .remark-column { width:7%; }
.progress-report .academic-table th,.progress-report .academic-table td { padding:1mm .5mm; font-size:10px; }
.progress-report .academic-table thead tr:last-child th { font-size:8px; padding:.8mm .3mm; }
.progress-report .academic-table td:first-child,.progress-report .academic-table th:first-child[rowspan] { text-align:left; padding-left:1.4mm; }
.academic-table thead { display:table-header-group; }
.academic-table tr { break-inside:avoid; }
.combined-term-table th small { display:block; margin-top:.4mm; font-size:6.5px; font-weight:700; }
.combined-term-table .term-subject-column { width:24mm; }
.combined-term-table .term-heading { background:#f2f2f2; color:#111; text-transform:uppercase; }
.combined-term-table .final-heading { background:#e7e9ee; }
.progress-report .combined-term-table th,.progress-report .combined-term-table td { padding:.7mm .35mm; font-size:8px; }
.progress-report .combined-term-table thead tr:last-child th { font-size:6.5px; }
.progress-report .combined-term-table th:first-child[rowspan],.progress-report .combined-term-table tbody tr:not(.additional-heading) td:first-child { white-space:nowrap; font-size:7px; font-weight:700; }
.progress-report .total-row { font-weight:700; }
.progress-report .term-obtained,.progress-report .final-obtained { font-weight:700; }
.progress-report.template-cbse-term-grid { border:2px solid var(--report-accent); }
.progress-report.template-cbse-term-grid .academic-table caption { color:var(--report-accent); text-align:center; text-transform:uppercase; }
.progress-report.template-cbse-term-grid .academic-section { display:block; }
.progress-report.template-cbse-term-grid .academic-table { width:100%; margin-top:0; }
.progress-report.template-cbse-term-grid .academic-table th,.progress-report.template-cbse-term-grid .academic-table td { padding:.65mm .3mm; font-size:7px; }
.progress-report.template-cbse-term-grid .academic-table thead tr:last-child th { font-size:6px; }
.progress-report.template-mp-board-classic { color:#111; }
.progress-report.template-mp-board-classic section h4 { background:#fff; color:#111; border-color:#222; border-bottom:1px solid #222; }
.grade-table .activity-column { width:25%; }
.grade-table .grade-column { width:8.333%; }
.grade-table td:nth-child(even) { text-align:center; }
.final-table { text-align:center; }
.progress-report .final-table th { font-size:9px; }
.progress-report .final-table td { font-size:10px; }
.progress-report .supplementary-subjects { text-align:left; }
.progress-report .report-final h4 { background:#f2f3f5; color:#102a43; border-color:#222; font-weight:400; }
.progress-report footer { display:flex; justify-content:space-between; gap:10mm; margin-top:auto; padding:20mm 16mm 7mm; break-inside:avoid; }
.progress-report footer span { min-width:32mm; padding:2mm 3mm 0; border-top:1px solid #222; text-align:center; font-size:11px; }
@media print {
    html,body { margin:0!important; padding:0!important; background:#fff!important; height:auto!important; }
    .main-header,.main-sidebar,.content-header,.main-footer,.no-print,.control-sidebar,.control-sidebar-bg,.context-help-button,.context-help-drawer,.context-help-overlay { display:none!important; }
    .wrapper { overflow:visible!important; min-height:0!important; }
    .marksheet-page.content-wrapper { margin:0!important; padding:0!important; min-height:0!important; background:#fff!important; }
    .marksheet-page > .content { margin:0!important; padding:0!important; min-height:0!important; }
    .marksheet-stack { overflow:visible; margin:0; padding:0; }
    .progress-report { margin:0; break-after:page; page-break-after:always; break-inside:avoid-page; page-break-inside:avoid; border-radius:0; box-shadow:none; }
    .progress-report:last-child { break-after:auto; page-break-after:auto; }
    .progress-report,.progress-report * { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .progress-report { background-color:#fff!important; }
    .progress-report .report-background { display:block!important; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .progress-report section h4 { background:var(--report-accent)!important; color:#fff!important; }
    .progress-report .report-final h4,.progress-report th { background:#f2f3f5!important; color:#102a43!important; }
    .report-school-header h3 { background:#ce2828!important; color:#fff!important; }
}
</style>
<script>$('#loadOneMarksheet').on('click',function(){var id=$('#marksheetStudent').val();if(!id)return;var url=new URL(window.location.href);url.searchParams.set('student_session_id',id);window.location.href=url.toString();});</script>
