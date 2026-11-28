<?php
$selected_session = set_value('session_id', isset($current_session) ? $current_session : '');
$selected_group   = set_value('exam_group_id');
$selected_exam_id = set_value('exam_id');
$totals = array(
    'students' => 0,
    'pass' => 0,
    'supplementary' => 0,
    'fail' => 0,
    'pending' => 0,
    'percentage_sum' => 0,
);
foreach ($summary_rows as $row) {
    $row_total = (int) $row['total_students'];
    $totals['students'] += $row_total;
    $totals['pass'] += (int) $row['pass_count'];
    $totals['supplementary'] += (int) $row['supplementary_count'];
    $totals['fail'] += (int) $row['fail_count'];
    $totals['pending'] += (int) $row['pending_count'];
    $totals['percentage_sum'] += ((float) $row['average_percentage']) * $row_total;
}
$overall_average = $totals['students'] > 0 ? $totals['percentage_sum'] / $totals['students'] : 0;
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-map-o"></i> <?php echo $this->lang->line('examinations'); ?></h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary exam-summary-criteria">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <form method="post" action="<?php echo site_url('admin/examresult/schoolsummary'); ?>">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <div class="box-body">
                            <?php if (!empty($summary_error)) { ?><div class="alert alert-danger"><?php echo html_escape($summary_error); ?></div><?php } ?>
                            <?php if (validation_errors()) { ?><div class="alert alert-danger"><?php echo validation_errors(); ?></div><?php } ?>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('session'); ?><small class="req"> *</small></label>
                                        <select id="summary_session_id" name="session_id" class="form-control" required>
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php foreach ($sessionlist as $session) { ?>
                                                <option value="<?php echo (int) $session['id']; ?>" <?php echo (int) $selected_session === (int) $session['id'] ? 'selected' : ''; ?>><?php echo html_escape($session['session']); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('exam') . ' ' . $this->lang->line('group'); ?><small class="req"> *</small></label>
                                        <select id="summary_exam_group_id" name="exam_group_id" class="form-control" required>
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php foreach ($examgrouplist as $group) { ?>
                                                <option value="<?php echo (int) $group->id; ?>" <?php echo (int) $selected_group === (int) $group->id ? 'selected' : ''; ?>><?php echo html_escape($group->name); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('exam'); ?><small class="req"> *</small></label>
                                        <select id="summary_exam_id" name="exam_id" class="form-control" required>
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php if ($searched && empty($summary_error)) { ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-bar-chart"></i> School Result Summary<?php echo !empty($selected_exam) ? ' - ' . html_escape($selected_exam->exam) : ''; ?></h3>
                            <?php if (!empty($summary_rows)) { ?>
                                <button type="button" class="btn btn-default btn-sm pull-right" onclick="window.print();" title="Print"><i class="fa fa-print"></i></button>
                            <?php } ?>
                        </div>
                        <div class="box-body">
                            <?php if (empty($summary_rows)) { ?>
                                <div class="alert alert-info">No generated result is available for this exam.</div>
                            <?php } else { ?>
                                <div class="row exam-school-summary">
                                    <div class="col-sm-2 col-xs-6"><strong>Total</strong><span><?php echo $totals['students']; ?></span></div>
                                    <div class="col-sm-2 col-xs-6 text-success"><strong>Pass</strong><span><?php echo $totals['pass']; ?></span></div>
                                    <div class="col-sm-2 col-xs-6 text-warning"><strong>Supplementary</strong><span><?php echo $totals['supplementary']; ?></span></div>
                                    <div class="col-sm-2 col-xs-6 text-danger"><strong>Fail</strong><span><?php echo $totals['fail']; ?></span></div>
                                    <div class="col-sm-2 col-xs-6 text-muted"><strong>Pending</strong><span><?php echo $totals['pending']; ?></span></div>
                                    <div class="col-sm-2 col-xs-6"><strong>Average</strong><span><?php echo number_format($overall_average, 2); ?>%</span></div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th><?php echo $this->lang->line('class'); ?></th>
                                                <th><?php echo $this->lang->line('section'); ?></th>
                                                <th class="text-right">Total</th>
                                                <th class="text-right">Pass</th>
                                                <th class="text-right">Supplementary</th>
                                                <th class="text-right">Fail</th>
                                                <th class="text-right">Pending</th>
                                                <th class="text-right">Average (%)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($summary_rows as $row) { ?>
                                                <tr>
                                                    <td><?php echo html_escape($row['class_name']); ?></td>
                                                    <td><?php echo html_escape($row['section_name']); ?></td>
                                                    <td class="text-right"><?php echo (int) $row['total_students']; ?></td>
                                                    <td class="text-right text-success"><?php echo (int) $row['pass_count']; ?></td>
                                                    <td class="text-right text-warning"><?php echo (int) $row['supplementary_count']; ?></td>
                                                    <td class="text-right text-danger"><?php echo (int) $row['fail_count']; ?></td>
                                                    <td class="text-right"><?php echo (int) $row['pending_count']; ?></td>
                                                    <td class="text-right"><?php echo number_format((float) $row['average_percentage'], 2); ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </section>
</div>

<style>
    .exam-school-summary { margin-bottom: 15px; }
    .exam-school-summary > div { border-right: 1px solid #eee; margin-bottom: 10px; min-height: 48px; }
    .exam-school-summary strong, .exam-school-summary span { display: block; }
    .exam-school-summary span { font-size: 20px; font-weight: 600; }
    @media print {
        .main-header, .main-sidebar, .content-header, .exam-summary-criteria, .btn, .main-footer { display: none !important; }
        .content-wrapper { margin-left: 0 !important; }
    }
</style>
<script>
    (function () {
        var selectedExam = <?php echo json_encode((string) $selected_exam_id); ?>;

        function loadExams() {
            var groupId = $('#summary_exam_group_id').val();
            var sessionId = $('#summary_session_id').val();
            var examSelect = $('#summary_exam_id').html('<option value=""><?php echo $this->lang->line('select'); ?></option>');
            if (!groupId || !sessionId) {
                return;
            }

            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: '<?php echo site_url('admin/examgroup/getExamByExamgroup'); ?>',
                data: {exam_group_id: groupId, session_id: sessionId},
                beforeSend: function () { examSelect.addClass('dropdownloading'); },
                success: function (rows) {
                    $.each(rows, function (_, row) {
                        examSelect.append($('<option>', {
                            value: row.id,
                            text: row.exam,
                            selected: String(row.id) === String(selectedExam)
                        }));
                    });
                },
                complete: function () { examSelect.removeClass('dropdownloading'); }
            });
        }

        $(document).on('change', '#summary_session_id, #summary_exam_group_id', function () {
            selectedExam = '';
            loadExams();
        });
        loadExams();
    }());
</script>
