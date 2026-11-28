<style>
    .exam-result-print-template {
        display: none;
    }
</style>
<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-map-o"></i> <?php echo $this->lang->line('examinations'); ?></h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <div class="box-body">

                        <form role="form" action="<?php echo site_url('admin/examresult') ?>" method="post" >

                            <?php echo $this->customlib->getCSRF(); ?>

                            <div class="row"> 
                                <div class="col-sm-6 col-lg-3 col-md-3 col20">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('exam') . " " . $this->lang->line('group'); ?></label><small class="req"> *</small>
                                        <select autofocus="" id="exam_group_id" name="exam_group_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($examgrouplist as $ex_group_key => $ex_group_value) {
                                                ?>
                                                <option value="<?php echo $ex_group_value->id ?>" <?php
                                                if (set_value('exam_group_id') == $ex_group_value->id) {
                                                    echo "selected=selected";
                                                }
                                                ?>><?php echo $ex_group_value->name; ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('exam_group_id'); ?></span>
                                    </div>
                                </div><!--./col-md-3-->    
                                <div class="col-sm-6 col-lg-3 col-md-3 col20">
                                    <div class="form-group">  
                                        <label><?php echo $this->lang->line('exam') ?></label><small class="req"> *</small>
                                        <select  id="exam_id" name="exam_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('exam_id'); ?></span>
                                    </div>  
                                </div><!--./col-md-3-->
                                <div class="col-sm-6 col-lg-3 col-md-3 col20">
                                    <div class="form-group">   
                                        <label><?php echo $this->lang->line('session'); ?></label><small class="req"> *</small>
                                        <select  id="session_id" name="session_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($sessionlist as $session) {
                                                ?>
                                                <option value="<?php echo $session['id'] ?>" <?php
                                                $selected_session_id = set_value('session_id', isset($current_session) ? $current_session : '');
                                                if ($selected_session_id == $session['id']) {
                                                    echo "selected=selected";
                                                }
                                                ?>><?php echo $session['session'] ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('session_id'); ?></span>
                                    </div>  
                                </div><!--./col-md-3-->
                                <div class="col-sm-6 col-lg-3 col-md-12 col20">
                                    <div class="form-group">    
                                        <label><?php echo $this->lang->line('class'); ?></label><small class="req"> *</small>
                                        <select id="class_id" name="class_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php
                                            foreach ($classlist as $class) {
                                                ?>
                                                <option value="<?php echo $class['id'] ?>" <?php
                                                if (set_value('class_id') == $class['id']) {
                                                    echo "selected=selected";
                                                }
                                                ?>><?php echo $class['class'] ?></option>
                                                        <?php
                                                    }
                                                    ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>  
                                </div>

                                <div class="col-sm-6 col-lg-3 col-md-12 col20">
                                    <div class="form-group">    
                                        <label for="exampleInputEmail1"><?php echo $this->lang->line('section'); ?></label><small class="req"> *</small>
                                        <select  id="section_id" name="section_id" class="form-control" >
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>





                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <button type="submit" name="search" value="search_filter" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                    </div>
                                </div>
                            </div>  
                        </form>

                    </div>

                    <?php
                    if (isset($studentList)) {
                        ?>
                        <form method="post" action="<?php echo base_url('admin/examresult/printmarksheet') ?>" id="printMarksheet">
                            <input type="hidden" name="marksheet_template" value="<?php echo $marksheet_template; ?>">
                            <div class="" >
                                <div class="box-header ptbnull"></div>  
                                <div class="box-header ptbnull">
                                    <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo $this->lang->line('exam') . " " . $this->lang->line('result'); ?></h3>
                                    <?php if ($this->rbac->hasPrivilege('exam_result_generate', 'can_add') || $this->rbac->hasPrivilege('exam_result_generate', 'can_edit')) { ?>
                                        <button type="button" id="generateExamResult" class="btn btn-primary btn-sm pull-right"
                                            data-exam-group-id="<?php echo (int) $exam_group_id; ?>"
                                            data-exam-id="<?php echo (int) $exam_id; ?>"
                                            data-session-id="<?php echo (int) $session_id; ?>"
                                            data-class-id="<?php echo (int) $class_id; ?>"
                                            data-section-id="<?php echo (int) $section_id; ?>">
                                            <i class="fa fa-cogs"></i> Generate Result
                                        </button>
                                    <?php } ?>
                                </div>
                                <div class="box-body">
                                    <?php if (isset($class_summary)) { ?>
                                        <div class="row mb10 exam-result-summary" aria-label="Class result summary">
                                            <div class="col-sm-2 col-xs-6"><strong>Total</strong><span><?php echo (int) $class_summary['total']; ?></span></div>
                                            <div class="col-sm-2 col-xs-6 text-success"><strong>Pass</strong><span><?php echo (int) $class_summary['pass']; ?></span></div>
                                            <div class="col-sm-3 col-xs-6 text-warning"><strong>Supplementary</strong><span><?php echo (int) $class_summary['supplementary']; ?></span></div>
                                            <div class="col-sm-2 col-xs-6 text-danger"><strong>Fail</strong><span><?php echo (int) $class_summary['fail']; ?></span></div>
                                            <div class="col-sm-3 col-xs-6 text-muted"><strong>Pending</strong><span><?php echo (int) $class_summary['pending']; ?></span></div>
                                        </div>
                                    <?php } ?>
                                    <input type="hidden" name="post_exam_id" value="<?php echo $exam_id; ?>">
                                    <input type="hidden" name="post_exam_group_id" value="<?php echo $exam_group_id; ?>">
                                    <div class="tab-pane active table-responsive no-padding" id="tab_1">
                                        <div class="download_label"> <?php echo $this->lang->line('exam') . " " . $this->lang->line('result'); ?></div>
                                        <table class="table table-striped table-bordered table-hover exam-result-table" cellspacing="0" width="100%">
                                            <thead>
                                                <tr>

                                                    <th><?php echo $this->lang->line('admission_no'); ?></th>
                                                    <th><?php echo $this->lang->line('roll_no'); ?></th>
                                                    <th><?php echo $this->lang->line('student_name'); ?></th>
                                                    <?php
                                                    if (!empty($subjectList)) {
                                                        
                                                        foreach ($subjectList as $subject_key => $subject_value) {
                                                            ?>
                                                            <th>
                                                                <?php
                                                                echo html_escape($subject_value->subject_name);
                                                                echo "<br/>";
                                                                $is_grade_only = !empty($subject_value->is_grade_only) || (isset($subject_value->result_category) && $subject_value->result_category === 'elective');
                                                                echo $is_grade_only
                                                                    ? '(' . html_escape($this->lang->line('grade')) . ' - ' . html_escape($subject_value->subject_code) . ')'
                                                                    : '(' . html_escape($subject_value->min_marks . '/' . $subject_value->max_marks . ' - ' . $subject_value->subject_code) . ')';
                                                                if ($exam_details->exam_group_type == "gpa" && !$is_grade_only) {
                                                                    ?>
                                                                    <br/>
                                                                    (<?php echo $this->lang->line('grade') . " " . $this->lang->line('point'); ?>) * (<?php echo $this->lang->line('credit') . " " . $this->lang->line('hours') ?>)
                                                                    <?php
                                                                }
                                                                ?>

                                                            </th>
                                                            <?php
                                                        }

                                                        if ($exam_details->exam_group_type == "school_grade_system" || $exam_details->exam_group_type == "basic_system" || $exam_details->exam_group_type == "coll_grade_system") {
                                                            ?>

                                                            <th><?php echo $this->lang->line('grand') . " " . $this->lang->line('total'); ?></th>
                                                            <th><?php echo $this->lang->line('percent') ?> (%)</th>
                                                            <?php
                                                            if ($exam_details->exam_group_type != "gpa") {
                                                                ?>
                                                                <th><?php echo $this->lang->line('result') ?></th>
                                                                <?php
                                                            }
                                                            ?>

                                                            <?php
                                                        } elseif ($exam_details->exam_group_type == "gpa") {
                                                            ?>
                                                            <th><?php echo $this->lang->line('result') ?></th>
                                                            <?php
                                                        }
                                                    }
                                                    ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (empty($studentList)) {
                                                    ?>

                                                    <?php
                                                } else {
                                                    $count = 1;
                                                    foreach ($studentList as $student_key => $student_value) {

                                                        $result_status = 1;
                                                        $no_subject_result = 0;
                                                        $enterprise_summary = isset($student_value->result_summary) ? $student_value->result_summary : null;
                                                        $total_marks = 0;
                                                        $get_marks = 0;
                                                        $total_credit_hour = 0;
                                                        $total_quality_point = 0;
                                                        ?>
                                                        <tr>

                                                            <td><?php echo $student_value->admission_no; ?></td>
                                                            <td><?php echo ($student_value->exam_roll_no != 0) ? $student_value->exam_roll_no : "-"; ?> </td>
                                                            <td>
                                                                <a href="<?php echo base_url(); ?>student/view/<?php echo $student_value->student_id; ?>"><?php echo $student_value->firstname . " " . $student_value->lastname; ?>
                                                                </a>
                                                            </td>

                                                            <?php
                                                            if (!empty($subjectList)) {
                                                                foreach ($subjectList as $subject_key => $subject_value) {

                                                                    $subject_status = 1;
                                                                    
                                                                    ?>
                                                                    <td>
                                                                        <?php
                                                                        $result = getSubjectMarks($student_value->subject_results, $subject_value->subject_id, $subject_value->id);
                                                                        if ($result) {
                                                                            $is_grade_only = !empty($subject_value->is_grade_only) || (isset($subject_value->result_category) && $subject_value->result_category === 'elective');
                                                                            $is_absent = in_array(strtolower(trim((string) $result->attendence)), array('absent', 'abs', 'a'), true);
                                                                            $maximum = is_numeric($subject_value->max_marks) ? (float) $subject_value->max_marks : 0;
                                                                            $has_marks = isset($result->get_marks) && is_numeric($result->get_marks);
                                                                            $marks = $is_absent || !$has_marks ? 0 : (float) $result->get_marks;

                                                                            // Grade-only entries are display values, never percentage or GPA inputs.
                                                                            if ($is_grade_only) {
                                                                                $grade_value = isset($result->grade_value) ? trim((string) $result->grade_value) : '';
                                                                                echo $is_absent ? html_escape($this->lang->line('absent')) : ($grade_value !== '' ? html_escape($grade_value) : '-');
                                                                            } elseif ($maximum <= 0) {
                                                                                echo '<span class="text-muted" title="Maximum marks not configured">-</span>';
                                                                            } elseif (!$has_marks && !$is_absent) {
                                                                                echo '-';
                                                                            } elseif ($exam_details->exam_group_type == "gpa") {
                                                                                $subject_credit_hour = is_numeric($subject_value->credit_hours) ? max(0, (float) $subject_value->credit_hours) : 0;
                                                                                $point = $is_absent ? 0 : (float) findGradePoints($exam_grades, ($marks * 100) / $maximum);
                                                                                $total_credit_hour += $subject_credit_hour;
                                                                                $total_quality_point += $point * $subject_credit_hour;
                                                                                echo $point . ' X ' . $subject_credit_hour . ' = ' . number_format($point * $subject_credit_hour, 2, '.', '');
                                                                                if ($is_absent) {
                                                                                    echo '<p class="text">' . html_escape($this->lang->line('absent')) . '</p>';
                                                                                }
                                                                            } else {
                                                                                $no_subject_result = 1;
                                                                                $get_marks += $marks;
                                                                                $total_marks += $maximum;
                                                                                if ($is_absent || $marks < (float) $subject_value->min_marks) {
                                                                                    $result_status = 0;
                                                                                    $subject_status = 0;
                                                                                }
                                                                                echo $is_absent ? html_escape($this->lang->line('absent')) : html_escape($result->get_marks);
                                                                                if (!$is_absent && ($exam_details->exam_group_type == "school_grade_system" || $exam_details->exam_group_type == "coll_grade_system")) {
                                                                                    echo ' (' . html_escape(get_ExamGrade($exam_grades, ($marks * 100) / $maximum)) . ')';
                                                                                }
                                                                                if ($exam_details->exam_group_type == "basic_system" && !$subject_status) {
                                                                                    echo ' (F)';
                                                                                }
                                                                            }
                                                                            if (!empty($result->note)) {
                                                                                echo '<p class="text">' . html_escape($result->note) . '</p>';
                                                                            }
                                                                        } else {
                                                                            echo '-';
                                                                        }
                                                                        
                                                                        ?>

                                                                    </td>
                                                                    <?php
                                                                }

                                                                if ($exam_details->exam_group_type == "school_grade_system" || $exam_details->exam_group_type == "basic_system" || $exam_details->exam_group_type == "coll_grade_system") {
                                                                    ?>
                                                                    <td>
    <?php
    if (!empty($enterprise_summary)) {
        echo number_format($enterprise_summary['obtained_marks'], 2, '.', '') . "/" . number_format($enterprise_summary['maximum_marks'], 2, '.', '');
    } else {
        echo number_format($get_marks, 2, '.', '') . "/" . number_format($total_marks, 2, '.', '');
    }
    ?>
</td>
<td>
    <?php
    if (!empty($enterprise_summary)) {
        echo number_format($enterprise_summary['percentage'], 2, '.', '');
    } elseif ($total_marks > 0) {
        $total_percentage = ($get_marks * 100) / $total_marks;
        echo number_format($total_percentage, 2, '.', '');
    } else {
        echo "0.00";
    }
    ?>
</td>

                                                                    <?php
                                                                }
                                                                ?>


                                                                <?php
                                                            }
                                                            ?>

                                                            <?php
                                                            if ($exam_details->exam_group_type == "gpa") {
                                                                echo "<td>";
                                                                if ($total_credit_hour > 0) {
                                                                    $exam_qulity_point = number_format($total_quality_point / $total_credit_hour, 2, '.', '');
                                                                    echo $total_quality_point . "/" . $total_credit_hour . "=" . $exam_qulity_point;
                                                                } else {
                                                                    echo '-';
                                                                }
                                                                echo "</td>";
                                                            } elseif ($exam_details->exam_group_type == "school_grade_system" || $exam_details->exam_group_type == "basic_system" || $exam_details->exam_group_type == "coll_grade_system") {
                                                                echo "<td>";
                                                                if (!empty($enterprise_summary)) {
                                                                    $status_class = $enterprise_summary['status'] === 'Pass' ? 'label-success' : ($enterprise_summary['status'] === 'Supplementary' ? 'label-warning' : ($enterprise_summary['status'] === 'Pending' ? 'label-default' : 'label-danger'));
                                                                    echo '<label class="label ' . $status_class . '">' . html_escape($enterprise_summary['status']) . '</label>';
                                                                    if ($enterprise_summary['status'] === 'Pass' && !empty($enterprise_summary['division'])) {
                                                                        echo '<br><small>' . html_escape($enterprise_summary['division']) . ' Division</small>';
                                                                    }
                                                                } elseif ($no_subject_result) {
                                                                    if ($result_status) {
                                                                        ?>
                                                                <label class="label label-success" ><?php echo $this->lang->line('pass'); ?></label>
                                                                <?php
                                                                    } else {
                                                                        ?>
                                                                <label class="label label-danger"><?php echo $this->lang->line('fail'); ?></label>
                                                                <?php
                                                                    }
                                                                }

                                                        echo "</td>";
                                                    }
                                                    ?>


                                                    </tr>
                                                    <?php
                                                    $count++;
                                                }
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                        <?php
                                        $print_school_name = !empty($sch_setting->name) ? $sch_setting->name : $this->customlib->getAppName();
                                        $print_school_logo = !empty($sch_setting->image)
                                            ? base_url('uploads/school_content/logo/' . $sch_setting->image)
                                            : base_url('uploads/school_content/logo/images.png');
                                        $print_class_name = !empty($selected_class['class']) ? $selected_class['class'] : '-';
                                        $print_section_name = !empty($selected_section['section']) ? $selected_section['section'] : '-';
                                        ?>
                                        <div class="exam-result-print-template" id="examResultPrintTemplate">
                                            <div class="exam-print-page">
                                                <header class="exam-print-header">
                                                    <div class="exam-print-brand">
                                                        <img src="<?php echo html_escape($print_school_logo); ?>" alt="School Logo">
                                                        <div>
                                                            <h1><?php echo html_escape($print_school_name); ?></h1>
                                                            <div class="exam-print-school-meta">
                                                                <?php echo html_escape($sch_setting->address); ?>
                                                                <?php if (!empty($sch_setting->dise_code)) { ?>
                                                                    <span>DISE: <?php echo html_escape($sch_setting->dise_code); ?></span>
                                                                <?php } ?>
                                                            </div>
                                                            <div class="exam-print-school-contact">
                                                                <?php if (!empty($sch_setting->phone)) { ?>
                                                                    <span>Phone: <?php echo html_escape($sch_setting->phone); ?></span>
                                                                <?php } ?>
                                                                <?php if (!empty($sch_setting->email)) { ?>
                                                                    <span>Email: <?php echo html_escape($sch_setting->email); ?></span>
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="exam-print-document">
                                                        <strong>EXAM RESULT REGISTER</strong>
                                                        <span>Generated: <?php echo date('d-m-Y h:i A'); ?></span>
                                                        <span>Session: <?php echo html_escape($exam_details->session); ?></span>
                                                    </div>
                                                </header>

                                                <section class="exam-print-title">
                                                    <h2><?php echo html_escape($exam_details->exam); ?></h2>
                                                    <p><?php echo html_escape($exam_details->exam_group_name); ?></p>
                                                </section>

                                                <section class="exam-print-summary">
                                                    <span>Class: <strong><?php echo html_escape($print_class_name); ?></strong></span>
                                                    <span>Section: <strong><?php echo html_escape($print_section_name); ?></strong></span>
                                                    <span>Students: <strong data-print-student-count><?php echo count($studentList); ?></strong></span>
                                                    <span>Subjects: <strong><?php echo count($subjectList); ?></strong></span>
                                                </section>

                                                <div id="examResultPrintTable"></div>

                                                <footer class="exam-print-footer">
                                                    <div class="exam-print-signature"><span>Class Teacher</span></div>
                                                    <div class="exam-print-signature"><span>Exam In-charge</span></div>
                                                    <div class="exam-print-stamp">SCHOOL<br>SEAL</div>
                                                    <div class="exam-print-signature"><span>Principal</span></div>
                                                </footer>
                                                <div class="exam-print-note">
                                                    Computer-generated result register from the school database.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>    
                    <?php
                }
                ?>
            </div>
        </div>
    </section>
</div>
<style>
    .exam-result-summary {
        border-top: 1px solid #e5e5e5;
        border-bottom: 1px solid #e5e5e5;
        padding: 10px 0;
    }
    .exam-result-summary > div {
        min-height: 42px;
        border-right: 1px solid #eeeeee;
    }
    .exam-result-summary > div:last-child {
        border-right: 0;
    }
    .exam-result-summary strong,
    .exam-result-summary span {
        display: block;
    }
    .exam-result-summary span {
        font-size: 18px;
        line-height: 22px;
    }
</style>

<?php

function getSubjectMarks($subject_results, $subject_id, $mapping_id = null) {
    if (!empty($subject_results)) {
        foreach ($subject_results as $subject_result_key => $subject_result_value) {
            if ($subject_id == $subject_result_value->subject_id) {
                $result_mapping_id = isset($subject_result_value->exam_group_class_batch_exam_subject_id)
                    ? $subject_result_value->exam_group_class_batch_exam_subject_id
                    : (isset($subject_result_value->id) ? $subject_result_value->id : null);
                if ($mapping_id !== null && $result_mapping_id !== null && (int) $mapping_id !== (int) $result_mapping_id) {
                    continue;
                }
                return $subject_result_value;
            }
        }
    }
    return false;
}

function get_ExamGrade($exam_grades, $percentage) {
    if (!empty($exam_grades)) {
        foreach ($exam_grades as $exam_grade_key => $exam_grade_value) {

            if ($exam_grade_value->mark_from >= $percentage && $exam_grade_value->mark_upto <= $percentage) {
                return $exam_grade_value->name;
            }
        }
    }

    return "-";
}

function findGradePoints($exam_grades, $percentage) {

    if (!empty($exam_grades)) {
        foreach ($exam_grades as $exam_grade_key => $exam_grade_value) {

            if ($exam_grade_value->mark_from >= $percentage && $exam_grade_value->mark_upto <= $percentage) {
                return $exam_grade_value->point;
            }
        }
    }

    return 0;
}
?>

<script type="text/javascript">
    $(document).ready(function () {
        if ($('.exam-result-table').length) {
            var reportTitle = 'Exam Result - <?php echo isset($exam_details->exam) ? html_escape($exam_details->exam) : ''; ?>';

            $('.exam-result-table').DataTable({
                aaSorting: [],
                paging: false,
                info: false,
                searching: true,
                ordering: true,
                autoWidth: false,
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'copyHtml5',
                        text: '<i class="fa fa-files-o"></i>',
                        titleAttr: 'Copy',
                        title: reportTitle,
                        exportOptions: {columns: ':visible'}
                    },
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fa fa-file-excel-o"></i>',
                        titleAttr: 'Excel',
                        title: reportTitle,
                        exportOptions: {columns: ':visible'}
                    },
                    {
                        extend: 'csvHtml5',
                        text: '<i class="fa fa-file-text-o"></i>',
                        titleAttr: 'CSV',
                        title: reportTitle,
                        exportOptions: {columns: ':visible'}
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fa fa-file-pdf-o"></i>',
                        titleAttr: 'PDF',
                        title: reportTitle,
                        orientation: 'landscape',
                        pageSize: 'A4',
                        exportOptions: {columns: ':visible'}
                    },
                    {
                        text: '<i class="fa fa-print"></i>',
                        titleAttr: 'Print',
                        action: function () {
                            printExamResultRegister();
                        }
                    },
                    {
                        extend: 'colvis',
                        text: '<i class="fa fa-columns"></i>',
                        titleAttr: 'Columns',
                        postfixButtons: ['colvisRestore']
                    }
                ]
            });
        }
    });

    function printExamResultRegister() {
        var template = document.getElementById('examResultPrintTemplate');
        if (!template || !$.fn.DataTable.isDataTable('.exam-result-table')) {
            window.print();
            return;
        }

        var dataTable = $('.exam-result-table').DataTable();
        var visibleColumns = dataTable.columns(':visible').indexes().toArray();
        var rows = dataTable.rows({search: 'applied', order: 'applied'}).data().toArray();
        var headers = [];

        visibleColumns.forEach(function (columnIndex) {
            headers.push($(dataTable.column(columnIndex).header()).html());
        });

        var tableHtml = '<table class="exam-print-table"><thead><tr><th>Sr. No.</th>';
        headers.forEach(function (header) {
            tableHtml += '<th>' + header + '</th>';
        });
        tableHtml += '</tr></thead><tbody>';

        rows.forEach(function (row, rowIndex) {
            tableHtml += '<tr><td>' + (rowIndex + 1) + '</td>';
            visibleColumns.forEach(function (columnIndex) {
                tableHtml += '<td>' + (row[columnIndex] === null ? '' : row[columnIndex]) + '</td>';
            });
            tableHtml += '</tr>';
        });
        tableHtml += '</tbody></table>';

        var report = template.cloneNode(true);
        report.removeAttribute('id');
        report.style.display = 'block';
        report.querySelector('#examResultPrintTable').innerHTML = tableHtml;
        report.querySelector('[data-print-student-count]').textContent = rows.length;

        var columnCount = visibleColumns.length + 1;
        var tableFontSize = columnCount > 14 ? '6.4pt' : (columnCount > 11 ? '7pt' : '7.8pt');
        var cellPadding = columnCount > 14 ? '2.2px 2.5px' : '3px 3.5px';
        var css = `
            @page { size: A4 landscape; margin: 7mm; }
            * {
                box-sizing: border-box;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            html, body {
                background: #ffffff;
                color: #172033;
                font-family: "Segoe UI", Arial, Helvetica, sans-serif;
                margin: 0;
                padding: 0;
                width: 100%;
            }
            .exam-print-page {
                width: 100%;
            }
            .exam-print-header {
                align-items: center;
                border-bottom: 3px double #172033;
                display: flex;
                gap: 18px;
                justify-content: space-between;
                padding: 0 0 6px;
            }
            .exam-print-brand {
                align-items: center;
                display: flex;
                flex: 1 1 auto;
                gap: 10px;
                min-width: 0;
            }
            .exam-print-brand img {
                height: 48px;
                object-fit: contain;
                width: 48px;
            }
            .exam-print-brand h1 {
                color: #101828;
                font-size: 17pt;
                font-weight: 800;
                letter-spacing: 0;
                line-height: 1.05;
                margin: 0;
                text-transform: uppercase;
            }
            .exam-print-school-meta,
            .exam-print-school-contact {
                color: #475467;
                font-size: 7.8pt;
                font-weight: 600;
                line-height: 1.35;
                margin-top: 2px;
            }
            .exam-print-school-meta span,
            .exam-print-school-contact span + span {
                border-left: 1px solid #98a2b3;
                margin-left: 7px;
                padding-left: 7px;
            }
            .exam-print-document {
                color: #475467;
                display: flex;
                flex: 0 0 auto;
                flex-direction: column;
                font-size: 7.5pt;
                font-weight: 700;
                line-height: 1.4;
                text-align: right;
                text-transform: uppercase;
            }
            .exam-print-document strong {
                color: #101828;
                font-size: 9.5pt;
            }
            .exam-print-title {
                margin: 7px 0 5px;
                text-align: center;
            }
            .exam-print-title h2 {
                color: #101828;
                font-size: 12pt;
                font-weight: 800;
                margin: 0;
                text-transform: uppercase;
            }
            .exam-print-title p {
                color: #475467;
                font-size: 8pt;
                font-weight: 700;
                margin: 1px 0 0;
            }
            .exam-print-summary {
                background: #f2f4f7;
                border: 1px solid #d0d5dd;
                display: grid;
                font-size: 7.8pt;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                margin-bottom: 6px;
                padding: 4px 7px;
            }
            .exam-print-summary span {
                text-align: center;
            }
            .exam-print-table {
                border-collapse: collapse;
                table-layout: fixed;
                width: 100%;
            }
            .exam-print-table thead {
                display: table-header-group;
            }
            .exam-print-table tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .exam-print-table th {
                background: #e8edf4;
                border: 1px solid #98a2b3;
                color: #101828;
                font-size: ${tableFontSize};
                font-weight: 800;
                line-height: 1.15;
                overflow-wrap: anywhere;
                padding: ${cellPadding};
                text-align: center;
                vertical-align: middle;
            }
            .exam-print-table td {
                border: 1px solid #c7cdd6;
                color: #1d2939;
                font-size: ${tableFontSize};
                font-weight: 600;
                line-height: 1.2;
                overflow-wrap: anywhere;
                padding: ${cellPadding};
                text-align: center;
                vertical-align: middle;
            }
            .exam-print-table tbody tr:nth-child(even) td {
                background: #f9fafb;
            }
            .exam-print-table th:first-child,
            .exam-print-table td:first-child {
                width: 25px;
            }
            .exam-print-table th:nth-child(2),
            .exam-print-table td:nth-child(2),
            .exam-print-table th:nth-child(3),
            .exam-print-table td:nth-child(3) {
                width: 52px;
            }
            .exam-print-table th:nth-child(4),
            .exam-print-table td:nth-child(4) {
                text-align: left;
                width: 85px;
            }
            .exam-print-table a {
                color: #1d2939;
                text-decoration: none;
            }
            .exam-print-table p {
                display: inline;
                margin: 0 0 0 2px;
            }
            .exam-print-table .label {
                background: transparent !important;
                color: #1d2939 !important;
                font-size: inherit;
                padding: 0;
            }
            .exam-print-footer {
                align-items: flex-end;
                break-inside: avoid;
                display: grid;
                gap: 22px;
                grid-template-columns: 1fr 1fr 65px 1fr;
                margin-top: 18px;
                page-break-inside: avoid;
                padding: 18px 8px 0;
            }
            .exam-print-signature {
                border-top: 1px solid #667085;
                color: #344054;
                font-size: 8pt;
                font-weight: 700;
                padding-top: 4px;
                text-align: center;
            }
            .exam-print-stamp {
                align-items: center;
                border: 1px dashed #98a2b3;
                border-radius: 50%;
                color: #667085;
                display: flex;
                font-size: 6.8pt;
                font-weight: 700;
                height: 52px;
                justify-content: center;
                text-align: center;
                width: 52px;
            }
            .exam-print-note {
                border-top: 1px solid #e4e7ec;
                color: #98a2b3;
                font-size: 6.8pt;
                margin-top: 8px;
                padding-top: 3px;
                text-align: center;
            }
        `;

        var printWindow = window.open('', '_blank');
        printWindow.document.open();
        printWindow.document.write(
            '<!doctype html><html><head><meta charset="utf-8"><title>Exam Result Register</title><style>' +
            css +
            '</style></head><body>' +
            report.innerHTML +
            '</body></html>'
        );
        printWindow.document.close();
        printWindow.focus();
        printWindow.onload = function () {
            setTimeout(function () {
                printWindow.print();
            }, 250);
        };
        printWindow.onafterprint = function () {
            printWindow.close();
        };
    }

    var date_format = '<?php echo $result = strtr($this->customlib->getSchoolDateFormat(), ['d' => 'dd', 'm' => 'mm', 'Y' => 'yyyy']) ?>';
    var class_id = '<?php echo set_value('class_id') ?>';
    var section_id = '<?php echo set_value('section_id') ?>';
    var session_id = '<?php echo set_value('session_id', isset($current_session) ? $current_session : '') ?>';
    var exam_group_id = '<?php echo set_value('exam_group_id') ?>';
    var exam_id = '<?php echo set_value('exam_id') ?>';
    getSectionByClass(class_id, section_id);

    // getExamgroupByClassSectionSession(class_id, section_id, session_id);
    getExamByExamgroup(exam_group_id, exam_id);
    $(document).on('change', '#exam_group_id', function (e) {
        $('#exam_id').html("");
        var exam_group_id = $(this).val();
        getExamByExamgroup(exam_group_id, 0);
    });

    $(document).on('change', '#session_id', function () {
        getExamByExamgroup($('#exam_group_id').val(), 0);
    });

    $(document).on('change', '#class_id', function (e) {
        $('#section_id').html("");
        var class_id = $(this).val();
        getSectionByClass(class_id, 0);
    });

    function getSectionByClass(class_id, section_id) {

        if (class_id !== "") {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';


            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                beforeSend: function () {
                    $('#section_id').addClass('dropdownloading');
                },
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (section_id === obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                },
                complete: function () {
                    $('#section_id').removeClass('dropdownloading');
                }
            });
        }
    }


    function getExamByExamgroup(exam_group_id, exam_id) {

        if (exam_group_id !== "") {
            $('#exam_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';


            $.ajax({
                type: "POST",
                url: base_url + "admin/examgroup/getExamByExamgroup",
                data: {'exam_group_id': exam_group_id, 'session_id': $('#session_id').val()},
                dataType: "json",
                beforeSend: function () {
                    $('#exam_id').addClass('dropdownloading');
                },
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (exam_id === obj.id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.id + " " + sel + ">" + obj.exam + "</option>";
                    });
                    $('#exam_id').append(div_data);
                },
                complete: function () {
                    $('#exam_id').removeClass('dropdownloading');
                }
            });
        }
    }

    $(document).on('click', '#generateExamResult', function () {
        var button = $(this);
        if (!confirm('Generate the current calculated result snapshot?')) {
            return;
        }

        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '<?php echo site_url('admin/examresult/generate'); ?>',
            data: {
                exam_group_id: button.data('exam-group-id'),
                exam_id: button.data('exam-id'),
                session_id: button.data('session-id'),
                class_id: button.data('class-id'),
                section_id: button.data('section-id')
            },
            beforeSend: function () {
                button.button('loading');
            },
            success: function (response) {
                if (response.status == 1) {
                    successMsg(response.message);
                } else {
                    errorMsg(response.message);
                }
            },
            error: function () {
                errorMsg('Result generation request failed. Please check the application log.');
            },
            complete: function () {
                button.button('reset');
            }
        });
    });
</script>

