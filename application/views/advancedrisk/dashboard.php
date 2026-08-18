<?php
$summary       = $dashboard['summary'];
$students      = $dashboard['students'];
$class_summary = $dashboard['class_summary'];

if (!function_exists('advanced_risk_money')) {
    function advanced_risk_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}

if (!function_exists('advanced_risk_percent')) {
    function advanced_risk_percent($value)
    {
        return $value === null ? 'N/A' : number_format((float) $value, 2, '.', '') . '%';
    }
}

if (!function_exists('advanced_risk_date')) {
    function advanced_risk_date($date)
    {
        if (empty($date) || $date == '0000-00-00') {
            return '';
        }

        return date('d-m-Y', strtotime($date));
    }
}
?>

<style>
    .advanced-risk-wrap .metric-card {
        background: #fff;
        border: 1px solid #dfe5eb;
        border-radius: 6px;
        padding: 14px 16px;
        margin-bottom: 15px;
        min-height: 94px;
    }
    .advanced-risk-wrap .metric-card .metric-label {
        color: #5d6975;
        font-size: 12px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .advanced-risk-wrap .metric-card .metric-value {
        color: #17202a;
        font-size: 22px;
        font-weight: 700;
        line-height: 1.2;
    }
    .advanced-risk-wrap .metric-card .metric-note {
        color: #7b8794;
        font-size: 12px;
        margin-top: 6px;
    }
    .advanced-risk-wrap .metric-card.danger { border-left: 4px solid #d9534f; }
    .advanced-risk-wrap .metric-card.warning { border-left: 4px solid #f0ad4e; }
    .advanced-risk-wrap .metric-card.success { border-left: 4px solid #5cb85c; }
    .advanced-risk-wrap .metric-card.info { border-left: 4px solid #337ab7; }
    .advanced-risk-wrap .student-name {
        color: #243342;
        font-weight: 700;
    }
    .advanced-risk-wrap .muted-line {
        color: #6d7782;
        font-size: 12px;
        margin-top: 2px;
    }
    .advanced-risk-wrap .reason-line {
        display: inline-block;
        margin: 2px 3px 2px 0;
    }
    .advanced-risk-wrap .class-risk-row {
        border: 1px solid #dfe5eb;
        border-radius: 6px;
        padding: 11px 12px;
        margin-bottom: 10px;
        background: #fff;
    }
    .advanced-risk-wrap .class-risk-title {
        font-weight: 700;
        color: #243342;
        margin-bottom: 6px;
    }
    .advanced-risk-wrap .class-risk-stats {
        color: #687482;
        font-size: 12px;
        line-height: 1.7;
    }
    .advanced-risk-wrap .progress {
        height: 8px;
        margin-bottom: 6px;
        background: #edf1f5;
    }
    .advanced-risk-wrap .risk-actions .btn {
        margin: 1px 0;
    }
</style>

<div class="content-wrapper advanced-risk-wrap" style="min-height: 946px;">
    <section class="content-header">
        <h1><i class="fa fa-bolt"></i> Advanced System</h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Exam/Attendance Risk Dashboard</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-dashboard"></i> Exam/Attendance Risk Dashboard</h3>
                <div class="box-tools pull-right">
                    <span class="text-muted">Last 60 days attendance, last 45 days homework</span>
                </div>
            </div>
            <div class="box-body">
                <form method="get" action="<?php echo site_url('advancedrisk'); ?>">
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label><?php echo $this->lang->line('class'); ?></label>
                                <select id="class_id" name="class_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php foreach ($classlist as $class) { ?>
                                        <option value="<?php echo $class['id']; ?>" <?php echo $filters['class_id'] == $class['id'] ? 'selected="selected"' : ''; ?>>
                                            <?php echo html_escape($class['class']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label><?php echo $this->lang->line('section'); ?></label>
                                <select id="section_id" name="section_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label>Risk</label>
                                <select name="risk" class="form-control">
                                    <?php foreach ($risk_options as $key => $label) { ?>
                                        <option value="<?php echo $key; ?>" <?php echo $filters['risk'] == $key ? 'selected="selected"' : ''; ?>>
                                            <?php echo html_escape($label); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="form-group">
                                <label>Student / Admission / Phone</label>
                                <input type="text" name="search_text" class="form-control" value="<?php echo html_escape($filters['search_text']); ?>" placeholder="Search risk dashboard">
                            </div>
                        </div>
                        <div class="col-md-1 col-sm-12">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search"></i></button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-md-2 col-sm-4">
                <div class="metric-card info">
                    <div class="metric-label">Students</div>
                    <div class="metric-value"><?php echo (int) $summary['total_students']; ?></div>
                    <div class="metric-note">Current filter</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card danger">
                    <div class="metric-label">High Attention</div>
                    <div class="metric-value"><?php echo (int) $summary['high_attention']; ?></div>
                    <div class="metric-note"><?php echo (int) $summary['needs_followup']; ?> follow-up</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card warning">
                    <div class="metric-label">Low Attendance</div>
                    <div class="metric-value"><?php echo (int) $summary['low_attendance']; ?></div>
                    <div class="metric-note">Avg: <?php echo advanced_risk_percent($summary['avg_attendance']); ?></div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card warning">
                    <div class="metric-label">Exam Weak</div>
                    <div class="metric-value"><?php echo (int) $summary['exam_weak']; ?></div>
                    <div class="metric-note">Avg: <?php echo advanced_risk_percent($summary['avg_exam']); ?></div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card info">
                    <div class="metric-label">Homework Pending</div>
                    <div class="metric-value"><?php echo (int) $summary['homework_pending']; ?></div>
                    <div class="metric-note"><?php echo (int) $summary['missing_exam']; ?> missing exam</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card danger">
                    <div class="metric-label">Fee Due</div>
                    <div class="metric-value"><?php echo (int) $summary['fee_due_students']; ?></div>
                    <div class="metric-note"><?php echo advanced_risk_money($summary['total_due'], $currency_symbol); ?></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-th"></i> Class Risk Heatmap</h3>
                    </div>
                    <div class="box-body">
                        <?php if (empty($class_summary)) { ?>
                            <p class="text-muted">No class risk data found.</p>
                        <?php } ?>
                        <?php foreach ($class_summary as $row) {
                            $high_percent = $row['total'] > 0 ? round(($row['high'] / $row['total']) * 100, 2) : 0;
                            ?>
                            <div class="class-risk-row">
                                <div class="class-risk-title"><?php echo html_escape($row['class'] . ' - ' . $row['section']); ?></div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-danger" style="width: <?php echo $high_percent; ?>%;"></div>
                                </div>
                                <div class="class-risk-stats">
                                    Students: <b><?php echo (int) $row['total']; ?></b><br>
                                    High: <b class="text-danger"><?php echo (int) $row['high']; ?></b>,
                                    Follow-up: <b class="text-warning"><?php echo (int) $row['followup']; ?></b><br>
                                    Low attendance: <b><?php echo (int) $row['low_attendance']; ?></b><br>
                                    Avg score: <b><?php echo number_format((float) $row['avg_score'], 2, '.', ''); ?></b>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list"></i> Student Risk Queue</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered table-hover example">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Risk</th>
                                    <th>Attendance</th>
                                    <th>Latest Exam</th>
                                    <th>Homework</th>
                                    <th class="text-right">Fee Due</th>
                                    <th>Reasons</th>
                                    <th class="text-right no-print">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student) {
                                    $student_name = trim($student['firstname'] . ' ' . $student['lastname']);
                                    $parent_query = http_build_query(array(
                                        'class_id'           => $student['class_id'],
                                        'section_id'         => $student['section_id'],
                                        'student_session_id' => $student['student_session_id'],
                                    ));
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="student-name"><?php echo html_escape($student_name); ?></div>
                                            <div class="muted-line">Adm: <?php echo html_escape($student['admission_no']); ?> | <?php echo html_escape($student['class'] . ' - ' . $student['section']); ?></div>
                                            <div class="muted-line"><?php echo html_escape(!empty($student['guardian_phone']) ? $student['guardian_phone'] : $student['father_phone']); ?></div>
                                        </td>
                                        <td>
                                            <span class="label label-<?php echo html_escape($student['risk_class']); ?>"><?php echo html_escape($student['risk_level']); ?></span>
                                            <div class="muted-line">Score: <?php echo (int) $student['risk_score']; ?></div>
                                        </td>
                                        <td>
                                            <b><?php echo advanced_risk_percent($student['attendance_percentage']); ?></b>
                                            <div class="muted-line">
                                                Days: <?php echo (int) $student['attendance_days']; ?>,
                                                Absent: <?php echo (int) $student['attendance_absent']; ?>
                                            </div>
                                            <?php if (!empty($student['last_absent_date'])) { ?>
                                                <div class="muted-line">Last absent: <?php echo advanced_risk_date($student['last_absent_date']); ?></div>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <b><?php echo advanced_risk_percent($student['exam_percentage']); ?></b>
                                            <div class="muted-line"><?php echo html_escape($student['exam_name']); ?></div>
                                            <?php if (!empty($student['weak_subjects'])) { ?>
                                                <div class="muted-line">Weak: <?php echo html_escape(implode(', ', $student['weak_subjects'])); ?></div>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <b><?php echo (int) $student['homework_pending']; ?></b> pending
                                            <div class="muted-line"><?php echo (int) $student['homework_complete']; ?> complete / <?php echo (int) $student['homework_total']; ?> total</div>
                                            <?php if (!empty($student['latest_homework_due'])) { ?>
                                                <div class="muted-line">Due: <?php echo advanced_risk_date($student['latest_homework_due']); ?></div>
                                            <?php } ?>
                                        </td>
                                        <td class="text-right">
                                            <?php echo advanced_risk_money($student['total_due'], $currency_symbol); ?>
                                            <div class="muted-line">Transport: <?php echo advanced_risk_money($student['transport_due'], $currency_symbol); ?></div>
                                        </td>
                                        <td>
                                            <?php foreach ($student['risk_reasons'] as $reason) { ?>
                                                <span class="label label-default reason-line"><?php echo html_escape($reason); ?></span>
                                            <?php } ?>
                                            <?php if (empty($student['risk_reasons'])) { ?>
                                                <span class="text-muted">No major risk</span>
                                            <?php } ?>
                                        </td>
                                        <td class="text-right risk-actions">
                                            <a class="btn btn-xs btn-primary" href="<?php echo site_url('advancedparent?' . $parent_query); ?>">
                                                <i class="fa fa-comments"></i> Parent Summary
                                            </a>
                                            <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_add')) { ?>
                                                <a class="btn btn-xs btn-default" href="<?php echo base_url(); ?>studentfee/addfee/<?php echo $student['student_session_id']; ?>">
                                                    <i class="fa fa-money"></i> Fees
                                                </a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    function getAdvancedRiskSectionByClass(class_id, section_id) {
        $('#section_id').html('<option value=""><?php echo $this->lang->line('select'); ?></option>');
        if (class_id === '') {
            return;
        }

        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>sections/getByClass',
            data: {'class_id': class_id},
            dataType: 'json',
            success: function (data) {
                var options = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                $.each(data, function (i, obj) {
                    var selected = section_id == obj.section_id ? ' selected="selected"' : '';
                    options += '<option value="' + obj.section_id + '"' + selected + '>' + obj.section + '</option>';
                });
                $('#section_id').html(options);
            }
        });
    }

    $(document).ready(function () {
        var class_id = $('#class_id').val();
        var section_id = '<?php echo html_escape($filters['section_id']); ?>';
        getAdvancedRiskSectionByClass(class_id, section_id);

        $(document).on('change', '#class_id', function () {
            getAdvancedRiskSectionByClass($(this).val(), '');
        });
    });
</script>
