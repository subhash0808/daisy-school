<?php
$summary       = $dashboard['summary'];
$students      = $dashboard['students'];
$route_summary = $dashboard['route_summary'];

if (!function_exists('smart_due_money')) {
    function smart_due_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}

if (!function_exists('smart_due_phone')) {
    function smart_due_phone($student)
    {
        $phone = !empty($student['guardian_phone']) ? $student['guardian_phone'] : $student['father_phone'];
        $phone = preg_replace('/\D+/', '', (string) $phone);
        if (strlen($phone) == 10) {
            $phone = '91' . $phone;
        }

        return $phone;
    }
}

if (!function_exists('smart_due_badge')) {
    function smart_due_badge($student)
    {
        if ($student['missing_transport']) {
            return '<span class="label label-warning">Route / Bus Missing</span>';
        }
        if ($student['expected_transport'] > 0 && !$student['transport_synced']) {
            return '<span class="label label-info">Sync Needed</span>';
        }
        if ($student['transport_due'] > 0) {
            return '<span class="label label-danger">Transport Due</span>';
        }
        if ($student['total_due'] > 0) {
            return '<span class="label label-primary">Fee Due</span>';
        }

        return '<span class="label label-success">Clear</span>';
    }
}

if (!function_exists('smart_due_aging_badge')) {
    function smart_due_aging_badge($student)
    {
        if ($student['total_due'] <= 0) {
            return '<span class="label label-success">Clear</span>';
        }

        if ($student['aging_bucket'] == 'age_31_plus') {
            return '<span class="label label-danger">' . $student['aging_label'] . '</span>';
        }
        if ($student['aging_bucket'] == 'age_8_30') {
            return '<span class="label label-warning">' . $student['aging_label'] . '</span>';
        }
        if ($student['aging_bucket'] == 'age_1_7') {
            return '<span class="label label-info">' . $student['aging_label'] . '</span>';
        }

        return '<span class="label label-default">Current</span>';
    }
}

if (!function_exists('smart_due_last_reminder')) {
    function smart_due_last_reminder($student)
    {
        if (empty($student['last_reminder'])) {
            return '<span class="text-muted">Not reminded</span>';
        }

        return '<span class="text-success">' . date('d-m-Y h:i A', strtotime($student['last_reminder']['created_at'])) . '</span>';
    }
}
?>

<style>
    .advanced-due-wrap .metric-card {
        background: #fff;
        border: 1px solid #dfe5eb;
        border-radius: 6px;
        padding: 14px 16px;
        margin-bottom: 15px;
        min-height: 94px;
    }
    .advanced-due-wrap .metric-card .metric-label {
        color: #5d6975;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0;
        margin-bottom: 6px;
    }
    .advanced-due-wrap .metric-card .metric-value {
        color: #17202a;
        font-size: 22px;
        font-weight: 700;
        line-height: 1.2;
    }
    .advanced-due-wrap .metric-card .metric-note {
        color: #7b8794;
        font-size: 12px;
        margin-top: 6px;
    }
    .advanced-due-wrap .metric-card.due { border-left: 4px solid #d9534f; }
    .advanced-due-wrap .metric-card.transport { border-left: 4px solid #f0ad4e; }
    .advanced-due-wrap .metric-card.ok { border-left: 4px solid #5cb85c; }
    .advanced-due-wrap .metric-card.info { border-left: 4px solid #337ab7; }
    .advanced-due-wrap .metric-card.warn { border-left: 4px solid #8a6d3b; }
    .advanced-due-wrap .student-name {
        font-weight: 700;
        color: #243342;
    }
    .advanced-due-wrap .muted-line {
        color: #6d7782;
        font-size: 12px;
        margin-top: 2px;
    }
    .advanced-due-wrap .action-btns .btn {
        margin: 1px 0;
    }
    .advanced-due-wrap .action-btns form {
        display: inline-block;
        margin: 1px 0;
    }
    .advanced-due-wrap .quick-actions .btn {
        margin-left: 4px;
    }
    .advanced-due-wrap .aging-strip {
        background: #fff;
        border: 1px solid #dfe5eb;
        border-radius: 6px;
        margin-bottom: 15px;
    }
    .advanced-due-wrap .aging-cell {
        border-right: 1px solid #edf1f5;
        padding: 12px 14px;
        min-height: 82px;
    }
    .advanced-due-wrap .aging-cell:last-child {
        border-right: 0;
    }
    .advanced-due-wrap .aging-label {
        color: #66727f;
        font-size: 12px;
        text-transform: uppercase;
    }
    .advanced-due-wrap .aging-value {
        color: #17202a;
        font-size: 18px;
        font-weight: 700;
        margin-top: 4px;
    }
    .advanced-due-wrap .aging-note {
        color: #7b8794;
        font-size: 12px;
        margin-top: 3px;
    }
    .advanced-due-wrap .route-box {
        border: 1px solid #dfe5eb;
        border-radius: 6px;
        padding: 12px;
        margin-bottom: 10px;
        background: #fff;
    }
    .advanced-due-wrap .route-title {
        font-weight: 700;
        color: #243342;
        margin-bottom: 6px;
    }
    .advanced-due-wrap .route-stats {
        color: #687482;
        font-size: 12px;
        line-height: 1.7;
    }
</style>

<div class="content-wrapper advanced-due-wrap" style="min-height: 946px;">
    <section class="content-header">
        <h1><i class="fa fa-bolt"></i> Advanced System</h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Smart Fee + Transport Due</li>
        </ol>
    </section>

    <section class="content">
        <?php echo $this->session->flashdata('advancedfee_msg'); ?>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-filter"></i> Smart Fee + Transport Due</h3>
                <div class="box-tools pull-right quick-actions">
                    <a class="btn btn-default btn-sm" target="_blank" href="<?php echo site_url('advancedfee/print_due') . (!empty($filter_query) ? '?' . $filter_query : ''); ?>">
                        <i class="fa fa-print"></i> Print
                    </a>
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('advancedfee/export') . (!empty($filter_query) ? '?' . $filter_query : ''); ?>">
                        <i class="fa fa-download"></i> Export
                    </a>
                    <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_add')) { ?>
                        <form method="post" action="<?php echo site_url('advancedfee/sync_transport'); ?>" style="display:inline;">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <input type="hidden" name="class_id" value="<?php echo html_escape($filters['class_id']); ?>">
                            <input type="hidden" name="section_id" value="<?php echo html_escape($filters['section_id']); ?>">
                            <button type="submit" class="btn btn-warning btn-sm">
                                <i class="fa fa-refresh"></i> Sync Transport Fees
                            </button>
                        </form>
                    <?php } ?>
                </div>
            </div>
            <div class="box-body">
                <form method="get" action="<?php echo site_url('advancedfee'); ?>">
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label><?php echo $this->lang->line('class'); ?></label>
                                <select id="class_id" name="class_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php foreach ($classlist as $class) { ?>
                                        <option value="<?php echo $class['id']; ?>" <?php echo $filters['class_id'] == $class['id'] ? 'selected="selected"' : ''; ?>>
                                            <?php echo $class['class']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label><?php echo $this->lang->line('section'); ?></label>
                                <select id="section_id" name="section_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <?php foreach ($status_options as $key => $label) { ?>
                                        <option value="<?php echo $key; ?>" <?php echo $filters['status'] == $key ? 'selected="selected"' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Student / Admission / Phone</label>
                                <input type="text" name="search_text" class="form-control" value="<?php echo html_escape($filters['search_text']); ?>" placeholder="Search">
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
                <div class="metric-card due">
                    <div class="metric-label">Total Due</div>
                    <div class="metric-value"><?php echo smart_due_money($summary['total_due'], $currency_symbol); ?></div>
                    <div class="metric-note"><?php echo $summary['due_students']; ?> student(s)</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card transport">
                    <div class="metric-label">Transport Due</div>
                    <div class="metric-value"><?php echo smart_due_money($summary['transport_due'], $currency_symbol); ?></div>
                    <div class="metric-note"><?php echo $summary['transport_due_students']; ?> student(s)</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card info">
                    <div class="metric-label">Fee Due</div>
                    <div class="metric-value"><?php echo smart_due_money($summary['fee_due'], $currency_symbol); ?></div>
                    <div class="metric-note">Non-transport balance</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card warn">
                    <div class="metric-label">Missing Route / Bus</div>
                    <div class="metric-value"><?php echo $summary['missing_transport']; ?></div>
                    <div class="metric-note">Needs transport update</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card info">
                    <div class="metric-label">Sync Needed</div>
                    <div class="metric-value"><?php echo $summary['unsynced_transport']; ?></div>
                    <div class="metric-note">Fare not in fee master</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card ok">
                    <div class="metric-label">Today Collection</div>
                    <div class="metric-value"><?php echo smart_due_money($summary['today_collection'], $currency_symbol); ?></div>
                    <div class="metric-note"><?php echo $summary['total_students']; ?> record(s)</div>
                </div>
            </div>
        </div>

        <div class="aging-strip">
            <div class="row">
                <div class="col-md-3 col-sm-6 aging-cell">
                    <div class="aging-label">Current Due</div>
                    <div class="aging-value"><?php echo smart_due_money($summary['age_current_amount'], $currency_symbol); ?></div>
                    <div class="aging-note"><?php echo $summary['age_current_count']; ?> student(s)</div>
                </div>
                <div class="col-md-3 col-sm-6 aging-cell">
                    <div class="aging-label">1-7 Days</div>
                    <div class="aging-value"><?php echo smart_due_money($summary['age_1_7_amount'], $currency_symbol); ?></div>
                    <div class="aging-note"><?php echo $summary['age_1_7_count']; ?> student(s)</div>
                </div>
                <div class="col-md-3 col-sm-6 aging-cell">
                    <div class="aging-label">8-30 Days</div>
                    <div class="aging-value"><?php echo smart_due_money($summary['age_8_30_amount'], $currency_symbol); ?></div>
                    <div class="aging-note"><?php echo $summary['age_8_30_count']; ?> student(s)</div>
                </div>
                <div class="col-md-3 col-sm-6 aging-cell">
                    <div class="aging-label">31+ Days Critical</div>
                    <div class="aging-value"><?php echo smart_due_money($summary['age_31_plus_amount'], $currency_symbol); ?></div>
                    <div class="aging-note"><?php echo $summary['age_31_plus_count']; ?> student(s), <?php echo $summary['reminders_today']; ?> reminded today</div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-9">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list"></i> Student Action Queue</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered table-hover example">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Class</th>
                                    <th>Parent Phone</th>
                                    <th>Route / Bus</th>
                                    <th class="text-right">Fee Due</th>
                                    <th class="text-right">Transport Due</th>
                                    <th>Aging</th>
                                    <th>Reminder</th>
                                    <th>Status</th>
                                    <th class="text-right no-print">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student) {
                                    $student_name = trim($student['firstname'] . ' ' . $student['lastname']);
                                    $phone = smart_due_phone($student);
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="student-name"><?php echo html_escape($student_name); ?></div>
                                            <div class="muted-line">Adm: <?php echo html_escape($student['admission_no']); ?></div>
                                        </td>
                                        <td>
                                            <?php echo html_escape($student['class'] . ' - ' . $student['section']); ?>
                                        </td>
                                        <td>
                                            <?php echo html_escape(!empty($student['guardian_phone']) ? $student['guardian_phone'] : $student['father_phone']); ?>
                                            <div class="muted-line"><?php echo html_escape($student['guardian_name']); ?></div>
                                        </td>
                                        <td>
                                            <?php echo !empty($student['route_title']) ? html_escape($student['route_title']) : '<span class="text-muted">No Route</span>'; ?>
                                            <div class="muted-line"><?php echo !empty($student['vehicle_no']) ? 'Bus: ' . html_escape($student['vehicle_no']) : 'Bus not selected'; ?></div>
                                        </td>
                                        <td class="text-right"><?php echo smart_due_money($student['fee_due'], $currency_symbol); ?></td>
                                        <td class="text-right"><?php echo smart_due_money($student['transport_due'], $currency_symbol); ?></td>
                                        <td>
                                            <?php echo smart_due_aging_badge($student); ?>
                                            <?php if (!empty($student['oldest_due_date'])) { ?>
                                                <div class="muted-line">Since: <?php echo date('d-m-Y', strtotime($student['oldest_due_date'])); ?></div>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <?php echo smart_due_last_reminder($student); ?>
                                            <div class="muted-line">Count: <?php echo $student['reminder_count']; ?></div>
                                        </td>
                                        <td><?php echo smart_due_badge($student); ?></td>
                                        <td class="text-right action-btns">
                                            <?php if ($this->rbac->hasPrivilege('collect_fees', 'can_add')) { ?>
                                                <a class="btn btn-xs btn-primary" href="<?php echo base_url(); ?>studentfee/addfee/<?php echo $student['student_session_id']; ?>">
                                                    <i class="fa fa-money"></i> Collect
                                                </a>
                                            <?php } ?>
                                            <a class="btn btn-xs btn-default" href="<?php echo base_url(); ?>student/edit/<?php echo $student['student_id']; ?>">
                                                <i class="fa fa-bus"></i> Transport
                                            </a>
                                            <?php if (!empty($phone) && $student['total_due'] > 0) { ?>
                                                <form method="post" action="<?php echo site_url('advancedfee/whatsapp_draft'); ?>" target="_blank">
                                                    <?php echo $this->customlib->getCSRF(); ?>
                                                    <input type="hidden" name="student_session_id" value="<?php echo $student['student_session_id']; ?>">
                                                    <button type="submit" class="btn btn-xs btn-success">
                                                        <i class="fa fa-whatsapp"></i> Draft
                                                    </button>
                                                </form>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-road"></i> Route Wise Transport</h3>
                    </div>
                    <div class="box-body">
                        <?php if (empty($route_summary)) { ?>
                            <p class="text-muted">No route data found.</p>
                        <?php } ?>
                        <?php foreach ($route_summary as $route) { ?>
                            <div class="route-box">
                                <div class="route-title"><?php echo html_escape($route['route_title']); ?></div>
                                <div class="route-stats">
                                    Students: <b><?php echo $route['students']; ?></b><br>
                                    Expected: <b><?php echo smart_due_money($route['expected_transport'], $currency_symbol); ?></b><br>
                                    Paid: <b><?php echo smart_due_money($route['transport_paid'], $currency_symbol); ?></b><br>
                                    Due: <b class="<?php echo $route['transport_due'] > 0 ? 'text-danger' : 'text-success'; ?>"><?php echo smart_due_money($route['transport_due'], $currency_symbol); ?></b><br>
                                    Missing Bus: <b><?php echo $route['missing_bus']; ?></b><br>
                                    31+ Days: <b><?php echo $route['overdue_students']; ?></b>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    function getSmartDueSectionByClass(class_id, section_id) {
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
        getSmartDueSectionByClass(class_id, section_id);

        $(document).on('change', '#class_id', function () {
            getSmartDueSectionByClass($(this).val(), '');
        });
    });
</script>
