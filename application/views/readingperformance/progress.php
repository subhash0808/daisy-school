<?php
$risk_classes = array(
    'High' => 'danger',
    'Watch' => 'warning',
    'On Track' => 'success',
    'Not Assessed' => 'default',
);
?>
<style>
.rp-dashboard{display:grid;grid-template-columns:repeat(6,minmax(125px,1fr));gap:10px;margin-bottom:15px}
.rp-stat{background:#fff;border:1px solid #dce4eb;border-top:3px solid #3c8dbc;padding:11px 13px;min-height:78px}
.rp-stat span{display:block;color:#647584;font-size:11px;text-transform:uppercase}
.rp-stat strong{display:block;color:#1d3346;font-size:24px;margin-top:3px}
.rp-progress-table th{background:#edf4f8;white-space:nowrap}
.rp-progress-table td{vertical-align:middle!important}
.rp-bar{height:7px;background:#e6ebef;min-width:90px}
.rp-bar span{display:block;height:100%;background:#2aa876}
.rp-growth-positive{color:#14864b;font-weight:700}.rp-growth-negative{color:#c0392b;font-weight:700}
.rp-insight{border-left:4px solid #00a7b5;background:#f0fbfc;padding:11px 13px;margin-bottom:14px;color:#29434e}
.rp-goal-summary{font-size:12px;color:#5f6f7d;line-height:1.5}
@media(max-width:1100px){.rp-dashboard{grid-template-columns:repeat(3,1fr)}}
@media(max-width:640px){.rp-dashboard{grid-template-columns:repeat(2,1fr)}}
@media print{
    @page{size:A4 landscape;margin:9mm}
    .main-sidebar,.main-header,.content-header,.no-print,.modal{display:none!important}
    .content-wrapper{margin:0!important}.content{padding:0!important}.box{border:0;box-shadow:none}
    .rp-progress-table{font-size:9px}.rp-progress-table th,.rp-progress-table td{padding:4px!important}
}
</style>
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-line-chart"></i> Reading Performance <small>Progress Dashboard</small></h1>
    </section>
    <section class="content">
        <?php if ($this->session->flashdata('msg')) { echo $this->session->flashdata('msg'); } ?>

        <div class="box box-primary no-print">
            <div class="box-header with-border"><h3 class="box-title">Dashboard Filters</h3></div>
            <form method="get" action="<?php echo site_url('readingperformance/progress'); ?>">
                <div class="box-body">
                    <div class="row">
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
                        <div class="col-md-2">
                            <label>Risk</label>
                            <select name="risk_level" class="form-control">
                                <option value="">All Risk Levels</option>
                                <?php foreach (array('High', 'Watch', 'On Track', 'Not Assessed') as $risk) { ?>
                                    <option value="<?php echo $risk; ?>" <?php echo $filters['risk_level'] === $risk ? 'selected' : ''; ?>><?php echo $risk; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <button class="btn btn-primary"><i class="fa fa-search"></i> Apply</button>
                            <a href="<?php echo site_url('readingperformance/progress'); ?>" class="btn btn-default"><i class="fa fa-refresh"></i></a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="rp-dashboard">
            <div class="rp-stat"><span>Current Students</span><strong><?php echo $summary['students']; ?></strong></div>
            <div class="rp-stat"><span>Assessed</span><strong><?php echo $summary['assessed']; ?></strong></div>
            <div class="rp-stat"><span>On Track</span><strong><?php echo $summary['on_track']; ?></strong></div>
            <div class="rp-stat"><span>Needs Support</span><strong><?php echo $summary['needs_support']; ?></strong></div>
            <div class="rp-stat"><span>Review Due</span><strong><?php echo $summary['review_due']; ?></strong></div>
            <div class="rp-stat"><span>Average Score / WPM</span><strong><?php echo $summary['average_score']; ?> / <?php echo $summary['average_wpm']; ?></strong></div>
        </div>

        <div class="rp-insight">
            <i class="fa fa-magic"></i>
            <b>Smart Insight:</b>
            <?php if ($summary['students'] === 0) { ?>
                No current students match the selected filters.
            <?php } elseif ($summary['needs_support'] > 0) { ?>
                <?php echo $summary['needs_support']; ?> student(s) need targeted support. Prioritize overdue reviews, set measurable WPM and accuracy goals, and reassess after the intervention cycle.
            <?php } elseif ($summary['assessed'] < $summary['students']) { ?>
                Complete baseline assessment for <?php echo $summary['students'] - $summary['assessed']; ?> student(s) before comparing growth.
            <?php } else { ?>
                Current performance is stable. Continue scheduled reassessment and close goals only after target evidence is recorded.
            <?php } ?>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Student Growth &amp; Intervention</h3>
                <div class="box-tools pull-right no-print"><button type="button" onclick="window.print()" class="btn btn-default btn-sm"><i class="fa fa-print"></i></button></div>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped rp-progress-table">
                    <thead><tr>
                        <th>Student</th><th>Class / Section</th><th>Teacher / Subject</th><th>Tests</th>
                        <th>Latest Level</th><th>Score</th><th>WPM Growth</th><th>Accuracy Growth</th>
                        <th>Goal Progress</th><th>Risk</th><th>Next Review</th><th class="no-print">Action</th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($rows as $row) {
                        $latest = $row['latest'];
                        $goal = $row['goal'];
                        $goal_json = html_escape(json_encode($goal), true);
                    ?>
                        <tr>
                            <td><b><?php echo html_escape(trim($row['firstname'] . ' ' . $row['lastname'])); ?></b><br><small><?php echo html_escape($row['admission_no']); ?></small></td>
                            <td><?php echo html_escape($row['class'] . ' / ' . $row['section']); ?></td>
                            <td><?php echo html_escape(trim($row['staff_name'] . ' ' . $row['staff_surname'])); ?><br><small><?php echo html_escape($row['subject_name']); ?></small></td>
                            <td class="text-center"><?php echo $row['test_count']; ?></td>
                            <td><?php echo !empty($latest['reading_level']) ? html_escape($latest['reading_level']) : '<span class="text-muted">Not rated</span>'; ?></td>
                            <td><?php echo isset($latest['overall_score']) && $latest['overall_score'] !== null ? number_format($latest['overall_score'], 1) . '%' : '-'; ?></td>
                            <td><?php
                                if ($row['wpm_growth'] === null) { echo '-'; }
                                else { echo '<span class="' . ($row['wpm_growth'] >= 0 ? 'rp-growth-positive' : 'rp-growth-negative') . '">' . ($row['wpm_growth'] >= 0 ? '+' : '') . number_format($row['wpm_growth'], 1) . '</span>'; }
                            ?></td>
                            <td><?php
                                if ($row['accuracy_growth'] === null) { echo '-'; }
                                else { echo '<span class="' . ($row['accuracy_growth'] >= 0 ? 'rp-growth-positive' : 'rp-growth-negative') . '">' . ($row['accuracy_growth'] >= 0 ? '+' : '') . number_format($row['accuracy_growth'], 1) . '%</span>'; }
                            ?></td>
                            <td>
                                <?php if ($row['progress_percent'] !== null) { ?>
                                    <div class="rp-bar"><span style="width:<?php echo min(100, $row['progress_percent']); ?>%"></span></div>
                                    <small><?php echo number_format($row['progress_percent'], 1); ?>%</small>
                                <?php } else { ?><span class="text-muted">Goal not set</span><?php } ?>
                            </td>
                            <td><span class="label label-<?php echo $risk_classes[$row['risk_level']]; ?>"><?php echo html_escape($row['risk_level']); ?></span></td>
                            <td><?php echo !empty($latest['next_review_date']) ? date('d-m-Y', strtotime($latest['next_review_date'])) : '-'; ?><?php echo $row['review_due'] ? '<br><span class="text-danger"><b>Due</b></span>' : ''; ?></td>
                            <td class="no-print">
                                <button type="button" class="btn btn-primary btn-xs rp-goal-btn"
                                    data-assignment="<?php echo $row['id']; ?>"
                                    data-student="<?php echo html_escape(trim($row['firstname'] . ' ' . $row['lastname'])); ?>"
                                    data-goal="<?php echo $goal_json; ?>">
                                    <i class="fa fa-bullseye"></i> Goal
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (empty($rows)) { ?><tr><td colspan="12" class="text-center text-muted">No current reading assignments found.</td></tr><?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="goalModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form method="post" action="<?php echo site_url('readingperformance/goal_save'); ?>">
                <?php echo $this->customlib->getCSRF(); ?>
                <?php foreach ($filters as $filter_name => $filter_value) { ?><input type="hidden" name="<?php echo $filter_name; ?>" value="<?php echo html_escape($filter_value); ?>"><?php } ?>
                <input type="hidden" name="assignment_id" id="goal_assignment_id">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Reading Goal: <span id="goal_student_name"></span></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3"><label>Baseline Level</label><select name="baseline_level" id="baseline_level" class="form-control"><option value="">Select</option><?php foreach ($reading_levels as $level) { ?><option value="<?php echo $level; ?>"><?php echo $level; ?></option><?php } ?></select></div>
                        <div class="col-md-3"><label>Target Level</label><select name="target_level" id="target_level" class="form-control"><option value="">Select</option><?php foreach ($reading_levels as $level) { ?><option value="<?php echo $level; ?>"><?php echo $level; ?></option><?php } ?></select></div>
                        <div class="col-md-3"><label>Start Date</label><input type="date" name="start_date" id="start_date" class="form-control" required></div>
                        <div class="col-md-3"><label>Target Date</label><input type="date" name="target_date" id="target_date" class="form-control"></div>
                    </div>
                    <div class="row" style="margin-top:10px">
                        <div class="col-md-3"><label>Baseline WPM</label><input type="number" min="0" step="0.01" name="baseline_wpm" id="baseline_wpm" class="form-control"></div>
                        <div class="col-md-3"><label>Target WPM</label><input type="number" min="0" step="0.01" name="target_wpm" id="target_wpm" class="form-control"></div>
                        <div class="col-md-3"><label>Baseline Accuracy %</label><input type="number" min="0" max="100" step="0.01" name="baseline_accuracy" id="baseline_accuracy" class="form-control"></div>
                        <div class="col-md-3"><label>Target Accuracy %</label><input type="number" min="0" max="100" step="0.01" name="target_accuracy" id="target_accuracy" class="form-control"></div>
                    </div>
                    <div class="row" style="margin-top:10px">
                        <div class="col-md-3"><label>Review Frequency</label><select name="review_frequency" id="review_frequency" class="form-control"><?php foreach (array('Daily','Weekly','Fortnightly','Monthly') as $frequency) { ?><option value="<?php echo $frequency; ?>"><?php echo $frequency; ?></option><?php } ?></select></div>
                        <div class="col-md-3"><label>Goal Status</label><select name="goal_status" id="goal_status" class="form-control"><?php foreach (array('Active','Achieved','Paused','Closed') as $status) { ?><option value="<?php echo $status; ?>"><?php echo $status; ?></option><?php } ?></select></div>
                        <div class="col-md-6"><label>Notes</label><input type="text" name="notes" id="goal_notes" class="form-control"></div>
                    </div>
                    <div style="margin-top:10px"><label>Intervention Plan</label><textarea name="intervention_plan" id="intervention_plan" rows="4" class="form-control"></textarea></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save Goal</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function loadProgressSections(classId, selected) {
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
    loadProgressSections($('#class_id').val(), '<?php echo html_escape($filters['section_id']); ?>');
    $('#class_id').on('change', function(){ loadProgressSections(this.value, ''); });
    $('.rp-goal-btn').on('click', function(){
        var goal = $(this).data('goal') || {};
        $('#goal_assignment_id').val($(this).data('assignment'));
        $('#goal_student_name').text($(this).data('student'));
        $('#baseline_level').val(goal.baseline_level || '');
        $('#target_level').val(goal.target_level || '');
        $('#baseline_wpm').val(goal.baseline_wpm || '');
        $('#target_wpm').val(goal.target_wpm || '');
        $('#baseline_accuracy').val(goal.baseline_accuracy || '');
        $('#target_accuracy').val(goal.target_accuracy || '');
        $('#start_date').val(goal.start_date || '<?php echo date('Y-m-d'); ?>');
        $('#target_date').val(goal.target_date || '');
        $('#review_frequency').val(goal.review_frequency || 'Weekly');
        $('#goal_status').val(goal.goal_status || 'Active');
        $('#goal_notes').val(goal.notes || '');
        $('#intervention_plan').val(goal.intervention_plan || '');
        $('#goalModal').modal('show');
    });
});
</script>
