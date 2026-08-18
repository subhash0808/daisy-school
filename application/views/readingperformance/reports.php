<?php
$report_type = $filters['report_type'];
$selected_student = null;
foreach ($students_list as $student_option) {
    if ((string) $student_option['student_id'] === (string) $filters['student_id']) {
        $selected_student = $student_option;
        break;
    }
}
$current_count = 0;
$released_count = 0;
$transferred_count = 0;
foreach ($assignment_rows as $assignment_row) {
    if ((int) $assignment_row['is_active'] === 1) {
        $current_count++;
    } elseif ($assignment_row['end_type'] === 'Released') {
        $released_count++;
    } elseif ($assignment_row['end_type'] === 'Transferred') {
        $transferred_count++;
    }
}
?>
<style>
.rp-tabs{display:flex;gap:0;border-bottom:1px solid #d8dee6;margin-bottom:16px}
.rp-tabs a{padding:10px 16px;color:#425466;background:#f7f9fb;border:1px solid #d8dee6;border-bottom:0;margin-right:4px}
.rp-tabs a.active{background:#fff;color:#0b6e99;font-weight:700;border-top:3px solid #0b6e99;padding-top:8px}
.rp-filter-note{background:#f5f9fc;border-left:4px solid #3c8dbc;padding:9px 12px;margin-bottom:12px;color:#425466}
.rp-metrics{display:grid;grid-template-columns:repeat(4,minmax(130px,1fr));gap:10px;margin-bottom:16px}
.rp-metric{border:1px solid #dce3ea;background:#fff;padding:12px}
.rp-metric span{display:block;color:#687887;font-size:12px;text-transform:uppercase}
.rp-metric strong{display:block;font-size:24px;color:#1f3347;margin-top:3px}
.rp-table th{background:#edf3f7;white-space:nowrap}
.rp-table td{vertical-align:middle!important}
.rp-status{display:inline-block;padding:3px 7px;background:#eaf4fb;color:#12628a;font-weight:600}
.rp-latest-remark{display:block;max-width:260px;margin-top:4px;color:#556574;white-space:normal;line-height:1.3}
.rp-status-released{background:#fcebea;color:#a52a2a}
.rp-status-transferred{background:#fff4dc;color:#8a5a00}
.rp-report-header{display:none}
.rp-signatures{display:flex;justify-content:space-between;margin-top:55px;padding:0 35px}
.rp-signatures div{border-top:1px solid #222;min-width:175px;text-align:center;padding-top:5px}
@media(max-width:900px){.rp-metrics{grid-template-columns:repeat(2,1fr)}.rp-tabs{overflow-x:auto}}
@media print{
    @page{size:A4 landscape;margin:10mm}
    .main-sidebar,.main-header,.content-header,.no-print,.box-header,.box-footer,.dt-buttons,.dataTables_filter,.dataTables_length,.dataTables_paginate{display:none!important}
    .content-wrapper{margin:0!important;background:#fff!important}
    .content{padding:0!important}
    .box{border:0!important;box-shadow:none!important}
    .rp-report-header{display:block;text-align:center;border-bottom:2px solid #111;margin-bottom:10px;padding-bottom:7px}
    .rp-report-header h2,.rp-report-header h3{margin:2px 0}
    .rp-metrics{grid-template-columns:repeat(4,1fr)}
    .rp-metric{padding:6px}
    .rp-metric strong{font-size:16px}
    .table-responsive{overflow:visible!important}
    .rp-table{font-size:9px}
    .rp-table th,.rp-table td{padding:4px!important}
    .label{border:1px solid #555;color:#111!important;background:#fff!important}
}
</style>
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-line-chart"></i> Reading Performance <small>Reports &amp; Complete History</small></h1>
    </section>
    <section class="content">
        <div class="box box-primary no-print">
            <div class="box-header with-border"><h3 class="box-title">Report Filters</h3></div>
            <div class="box-body">
                <div class="rp-tabs">
                    <a class="<?php echo $report_type === 'current' ? 'active' : ''; ?>" href="<?php echo site_url('readingperformance/reports?report_type=current'); ?>"><i class="fa fa-users"></i> Current Students</a>
                    <a class="<?php echo $report_type === 'past' ? 'active' : ''; ?>" href="<?php echo site_url('readingperformance/reports?report_type=past'); ?>"><i class="fa fa-history"></i> Past Students</a>
                    <a class="<?php echo $report_type === 'student' ? 'active' : ''; ?>" href="<?php echo site_url('readingperformance/reports?report_type=student'); ?>"><i class="fa fa-user"></i> Student History</a>
                </div>
                <form method="get" action="<?php echo site_url('readingperformance/reports'); ?>">
                    <input type="hidden" name="report_type" value="<?php echo html_escape($report_type); ?>">
                    <div class="rp-filter-note">
                        <?php if ($report_type === 'current') { ?>View the teacher's active students. Subject, class and section are optional.
                        <?php } elseif ($report_type === 'past') { ?>View previous assignments for transferred and released students.
                        <?php } else { ?>Select a student to view the complete teacher, subject, performance and transfer/release timeline.<?php } ?>
                    </div>
                    <div class="row">
                        <?php if ($report_type === 'student') { ?>
                        <div class="col-md-4">
                            <label>Student <small class="req">*</small></label>
                            <select id="student_history_id" name="student_id" class="form-control" required>
                                <option value="">Select Student</option>
                                <?php foreach ($students_list as $student) { ?>
                                    <option value="<?php echo $student['student_id']; ?>" <?php echo $filters['student_id'] == $student['student_id'] ? 'selected' : ''; ?>><?php echo html_escape($student['admission_no'] . ' - ' . trim($student['firstname'] . ' ' . $student['lastname'])); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } ?>
                        <?php if ($can_manage) { ?>
                        <div class="col-md-2">
                            <label>Teacher</label>
                            <select name="staff_id" class="form-control">
                                <option value="">All Teachers</option>
                                <?php foreach ($stafflist as $staff) { ?>
                                    <option value="<?php echo $staff['id']; ?>" <?php echo $filters['staff_id'] == $staff['id'] ? 'selected' : ''; ?>><?php echo html_escape(trim($staff['name'] . ' ' . $staff['surname'])); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } ?>
                        <div class="col-md-2">
                            <label>Subject</label>
                            <select name="subject_id" class="form-control">
                                <option value="">All Subjects</option>
                                <?php foreach ($subjectlist as $subject) { ?>
                                    <option value="<?php echo $subject['id']; ?>" <?php echo $filters['subject_id'] == $subject['id'] ? 'selected' : ''; ?>><?php echo html_escape($subject['name']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Class</label>
                            <select id="class_id" name="class_id" class="form-control">
                                <option value="">All Classes</option>
                                <?php foreach ($classlist as $class) { ?>
                                    <option value="<?php echo $class['id']; ?>" <?php echo $filters['class_id'] == $class['id'] ? 'selected' : ''; ?>><?php echo html_escape($class['class']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Section</label>
                            <select id="section_id" name="section_id" class="form-control"><option value="">All Sections</option></select>
                        </div>
                        <?php if ($report_type === 'student') { ?>
                        <div class="col-md-2">
                            <label>Performance Status</label>
                            <select name="status" class="form-control">
                                <option value="">All Statuses</option>
                                <?php foreach ($statuses as $status) { ?>
                                    <option value="<?php echo $status; ?>" <?php echo $filters['status'] == $status ? 'selected' : ''; ?>><?php echo html_escape($status); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } ?>
                    </div>
                    <div class="row" style="margin-top:10px">
                        <div class="col-md-2">
                            <label>From Date</label>
                            <input type="date" name="from_date" value="<?php echo html_escape($filters['from_date']); ?>" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label>To Date</label>
                            <input type="date" name="to_date" value="<?php echo html_escape($filters['to_date']); ?>" class="form-control">
                        </div>
                        <div class="col-md-8 text-right" style="padding-top:25px">
                            <button class="btn btn-primary"><i class="fa fa-search"></i> Show Report</button>
                            <a href="<?php echo site_url('readingperformance/reports?report_type=' . $report_type); ?>" class="btn btn-default"><i class="fa fa-refresh"></i> Reset</a>
                            <button type="button" id="ai_summary_btn" class="btn btn-info"><i class="fa fa-magic"></i> AI Insight</button>
                            <button type="button" onclick="window.print()" class="btn btn-default"><i class="fa fa-print"></i> Print</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="box box-primary">
            <div class="box-body">
                <div class="rp-report-header">
                    <h2><?php echo html_escape($sch_setting->name); ?></h2>
                    <div><?php echo html_escape($sch_setting->address); ?><?php echo !empty($sch_setting->phone) ? ' | Phone: ' . html_escape($sch_setting->phone) : ''; ?></div>
                    <h3><?php echo $report_type === 'current' ? 'Current Reading Students' : ($report_type === 'past' ? 'Past Reading Students' : 'Student Reading History'); ?></h3>
                    <div>Session: <?php echo html_escape($this->setting_model->getCurrentSessionName()); ?> | Generated: <?php echo date('d-m-Y h:i A'); ?></div>
                </div>
                <div id="ai_summary_box" class="alert alert-info no-print" style="display:none"></div>

                <?php if ($report_type === 'student' && empty($filters['student_id'])) { ?>
                    <div class="alert alert-info"><i class="fa fa-info-circle"></i> Select a student to view the complete history.</div>
                <?php } else { ?>
                    <div class="rp-metrics">
                        <div class="rp-metric"><span>Current Assignment</span><strong><?php echo $current_count; ?></strong></div>
                        <div class="rp-metric"><span>Past Assignment</span><strong><?php echo max(0, count($assignment_rows) - $current_count); ?></strong></div>
                        <div class="rp-metric"><span>Performance Tests</span><strong><?php echo count($performance_rows); ?></strong></div>
                        <div class="rp-metric"><span>Transfer / Release</span><strong><?php echo count($event_rows); ?></strong></div>
                    </div>

                    <?php if ($report_type === 'student' && $selected_student) { ?>
                        <h4><b><?php echo html_escape(trim($selected_student['firstname'] . ' ' . $selected_student['lastname'])); ?></b> <small>Admission No: <?php echo html_escape($selected_student['admission_no']); ?></small></h4>
                    <?php } ?>

                    <h4><?php echo $report_type === 'current' ? 'Current Students' : ($report_type === 'past' ? 'Past Assignment History' : 'Teacher Assignment Timeline'); ?></h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped rp-table">
                            <thead><tr>
                                <th style="width:45px">S.N.</th>
                                <th>Admission No</th><th>Student</th><th>Father</th><th>Class / Section</th>
                                <th>Teacher</th><th>Subject</th><th>Assigned</th><th>Last Status / Remark</th>
                                <?php if ($report_type !== 'current') { ?><th>Ended</th><th>End Type</th><th>Next Teacher</th><th>Remark</th><?php } ?>
                            </tr></thead>
                            <tbody>
                            <?php $report_sn = 1; foreach ($assignment_rows as $row) { ?>
                                <tr>
                                    <td><?php echo $report_sn++; ?></td>
                                    <td><?php echo html_escape($row['admission_no']); ?></td>
                                    <td><b><?php echo html_escape(trim($row['firstname'] . ' ' . $row['lastname'])); ?></b></td>
                                    <td><?php echo html_escape($row['father_name']); ?></td>
                                    <td><?php echo html_escape($row['class'] . ' / ' . $row['section']); ?></td>
                                    <td><?php echo html_escape(trim($row['staff_name'] . ' ' . $row['staff_surname'])); ?></td>
                                    <td><?php echo html_escape($row['subject_name']); ?></td>
                                    <td><?php echo !empty($row['assigned_date']) ? date('d-m-Y', strtotime($row['assigned_date'])) : ''; ?></td>
                                    <td>
                                        <?php echo !empty($row['latest_status']) ? '<span class="rp-status">' . html_escape($row['latest_status']) . '</span>' : ''; ?>
                                        <?php echo !empty($row['latest_remark']) ? '<small class="rp-latest-remark">' . html_escape($row['latest_remark']) . '</small>' : ''; ?>
                                    </td>
                                    <?php if ($report_type !== 'current') { ?>
                                        <td><?php echo !empty($row['ended_date']) ? date('d-m-Y', strtotime($row['ended_date'])) : '-'; ?></td>
                                        <td><?php
                                            if ((int) $row['is_active'] === 1) {
                                                echo '<span class="rp-status">Current</span>';
                                            } else {
                                                $status_class = $row['end_type'] === 'Released' ? 'rp-status-released' : 'rp-status-transferred';
                                                echo '<span class="rp-status ' . $status_class . '">' . html_escape($row['end_type']) . '</span>';
                                            }
                                        ?></td>
                                        <td><?php echo !empty($row['destination_staff_name']) ? html_escape(trim($row['destination_staff_name'] . ' ' . $row['destination_staff_surname']) . ' / ' . $row['destination_subject_name']) : '-'; ?></td>
                                        <td><?php echo html_escape(!empty($row['end_remark']) ? $row['end_remark'] : $row['assignment_remark']); ?></td>
                                    <?php } ?>
                                </tr>
                            <?php } ?>
                            <?php if (empty($assignment_rows)) { ?><tr><td colspan="<?php echo $report_type === 'current' ? 9 : 13; ?>" class="text-center text-muted">No assignment records found.</td></tr><?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($report_type === 'student') { ?>
                        <h4>Performance Date-wise</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped rp-table">
                                <thead><tr><th>Date</th><th>Teacher</th><th>Subject</th><th>Class / Section</th><th>Type</th><th>Status / Level</th><th>WPM</th><th>Accuracy</th><th>Score</th><th>Teacher Remark</th><th>Evidence</th></tr></thead>
                                <tbody>
                                <?php foreach ($performance_rows as $row) { ?>
                                    <tr>
                                        <td><?php echo date('d-m-Y', strtotime($row['test_date'])); ?></td>
                                        <td><?php echo html_escape(trim($row['staff_name'] . ' ' . $row['staff_surname'])); ?></td>
                                        <td><?php echo html_escape($row['subject_name']); ?></td>
                                        <td><?php echo html_escape($row['class'] . ' / ' . $row['section']); ?></td>
                                        <td><?php echo html_escape($row['assessment_type']); ?></td>
                                        <td><span class="rp-status"><?php echo html_escape($row['status']); ?></span><?php echo !empty($row['reading_level']) ? '<br><small>' . html_escape($row['reading_level']) . '</small>' : ''; ?></td>
                                        <td><?php echo $row['words_per_minute'] !== null ? number_format($row['words_per_minute'], 1) : '-'; ?></td>
                                        <td><?php echo $row['accuracy_percentage'] !== null ? number_format($row['accuracy_percentage'], 1) . '%' : '-'; ?></td>
                                        <td><?php echo $row['overall_score'] !== null ? number_format($row['overall_score'], 1) . '%' : '-'; ?></td>
                                        <td><?php echo html_escape($row['remark']); ?></td>
                                        <td>
                                            <?php if (!empty($evidence_map[$row['id']])) { foreach ($evidence_map[$row['id']] as $evidence) { ?>
                                                <a href="<?php echo base_url($evidence['file_path']); ?>" target="_blank" title="<?php echo html_escape($evidence['file_name']); ?>"><i class="fa fa-paperclip"></i></a>
                                            <?php } } else { echo '-'; } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                                <?php if (empty($performance_rows)) { ?><tr><td colspan="11" class="text-center text-muted">No performance records found.</td></tr><?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <h4>Transfer / Release Events</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped rp-table">
                                <thead><tr><th>Date</th><th>Action</th><th>From Teacher / Subject</th><th>To Teacher / Subject</th><th>Remark</th></tr></thead>
                                <tbody>
                                <?php foreach ($event_rows as $row) { ?>
                                    <tr>
                                        <td><?php echo date('d-m-Y', strtotime($row['promotion_date'])); ?></td>
                                        <td><?php echo html_escape($row['event_type']); ?></td>
                                        <td><?php echo html_escape(trim($row['from_staff_name'] . ' ' . $row['from_staff_surname']) . ' / ' . $row['from_subject_name']); ?></td>
                                        <td><?php echo !empty($row['to_staff_name']) ? html_escape(trim($row['to_staff_name'] . ' ' . $row['to_staff_surname']) . ' / ' . $row['to_subject_name']) : 'Released'; ?></td>
                                        <td><?php echo html_escape($row['promotion_remark']); ?></td>
                                    </tr>
                                <?php } ?>
                                <?php if (empty($event_rows)) { ?><tr><td colspan="5" class="text-center text-muted">No transfer/release events found.</td></tr><?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>
                    <div class="rp-signatures"><div>Class Teacher</div><div>Academic Coordinator</div><div>Principal / Authorized Sign</div></div>
                <?php } ?>
            </div>
        </div>
    </section>
</div>
<script>
function loadSections(classId, selected) {
    $('#section_id').html('<option value="">All Sections</option>');
    if (!classId) return;
    $.getJSON('<?php echo base_url(); ?>sections/getByClass', {class_id: classId}, function(rows) {
        var html = '<option value="">All Sections</option>';
        $.each(rows, function(i, row) {
            html += '<option value="' + row.section_id + '"' + (String(selected) === String(row.section_id) ? ' selected' : '') + '>' + row.section + '</option>';
        });
        $('#section_id').html(html);
    });
}
$(function(){
    if ($.fn.select2 && $('#student_history_id').length) {
        $('#student_history_id').select2({
            width: '100%',
            placeholder: 'Search by admission number or student name',
            allowClear: true
        });
    }
    loadSections($('#class_id').val(), '<?php echo html_escape($filters['section_id']); ?>');
    $('#class_id').on('change', function(){ loadSections(this.value, ''); });
    $('#ai_summary_btn').on('click', function(){
        var $box = $('#ai_summary_box').show().html('<i class="fa fa-spinner fa-spin"></i> Analysing selected records...');
        $.getJSON('<?php echo site_url('readingperformance/ai_summary?' . http_build_query($filters)); ?>')
            .done(function(res){ $box.text(res.summary || 'No insight available.'); })
            .fail(function(){ $box.text('Insight could not be generated. Please retry.'); });
    });
});
</script>
