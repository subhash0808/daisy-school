<?php
$summary      = $dashboard['summary'];
$report_meta  = $report_types[$active_type];
$current_url  = site_url($report_meta['url']);
$query_suffix = !empty($filter_query) ? '?' . $filter_query : '';

if (!function_exists('gov_report_date')) {
    function gov_report_date($date)
    {
        if (empty($date) || $date == '0000-00-00') {
            return '';
        }

        return date('d-m-Y', strtotime($date));
    }
}

if (!function_exists('gov_report_mask_id')) {
    function gov_report_mask_id($value)
    {
        $value = preg_replace('/\D+/', '', (string) $value);
        if ($value === '') {
            return '';
        }
        if (strlen($value) <= 4) {
            return $value;
        }

        return str_repeat('x', max(strlen($value) - 4, 0)) . substr($value, -4);
    }
}

if (!function_exists('gov_report_status')) {
    function gov_report_status($status)
    {
        $status = trim((string) $status);
        if ($status === '') {
            $status = 'unknown';
        }

        $key = strtolower($status);
        $class = 'default';
        if (in_array($key, array('matched', 'match', 'collected', 'linked', 'not_required', 'yes'), true)) {
            $class = 'success';
        } elseif (in_array($key, array('mismatch', 'not_linked', 'rejected'), true)) {
            $class = 'danger';
        } elseif (in_array($key, array('pending', 'unknown', 'not_collected'), true)) {
            $class = 'warning';
        }

        return '<span class="label label-' . $class . '">' . html_escape(ucwords(str_replace('_', ' ', $status))) . '</span>';
    }
}

if (!function_exists('gov_report_student_name')) {
    function gov_report_student_name($student)
    {
        return trim($student['firstname'] . ' ' . $student['lastname']);
    }
}
?>

<style>
    .government-report-wrap .metric-card {
        background: #fff;
        border: 1px solid #dfe5eb;
        border-radius: 6px;
        padding: 14px 16px;
        margin-bottom: 15px;
        min-height: 92px;
    }
    .government-report-wrap .metric-label {
        color: #65717e;
        font-size: 12px;
        margin-bottom: 6px;
        text-transform: uppercase;
    }
    .government-report-wrap .metric-value {
        color: #17202a;
        font-size: 22px;
        font-weight: 700;
        line-height: 1.2;
    }
    .government-report-wrap .metric-note {
        color: #7b8794;
        font-size: 12px;
        margin-top: 6px;
    }
    .government-report-wrap .metric-card.info { border-left: 4px solid #337ab7; }
    .government-report-wrap .metric-card.success { border-left: 4px solid #00a65a; }
    .government-report-wrap .metric-card.warning { border-left: 4px solid #f39c12; }
    .government-report-wrap .metric-card.danger { border-left: 4px solid #dd4b39; }
    .government-report-wrap .report-switch {
        margin-top: 10px;
    }
    .government-report-wrap .report-switch .btn {
        margin: 0 5px 6px 0;
        text-align: left;
    }
    .government-report-wrap .student-name {
        color: #243342;
        font-weight: 700;
    }
    .government-report-wrap .muted-line {
        color: #6d7782;
        font-size: 12px;
        margin-top: 2px;
    }
    .government-report-wrap .missing-list {
        line-height: 1.7;
        min-width: 170px;
    }
    .government-report-wrap .compact-table > tbody > tr > td,
    .government-report-wrap .compact-table > thead > tr > th,
    .government-report-wrap .compact-table > tfoot > tr > th {
        white-space: nowrap;
        vertical-align: middle;
    }
</style>

<div class="content-wrapper government-report-wrap" style="min-height: 946px;">
    <section class="content-header">
        <h1><i class="fa fa-bolt"></i> Advanced System</h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Government Reports</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-university"></i> Government Reports</h3>
                <div class="box-tools pull-right">
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('governmentreports/export/' . $active_type) . $query_suffix; ?>">
                        <i class="fa fa-download"></i> Export CSV
                    </a>
                </div>
            </div>
            <div class="box-body">
                <form method="get" action="<?php echo $current_url; ?>">
                    <div class="row">
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label><?php echo $this->lang->line('class'); ?></label>
                                <select name="class_id" class="form-control">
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
                                <select name="section_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php foreach ($sectionlist as $section) { ?>
                                        <option value="<?php echo $section['id']; ?>" <?php echo $filters['section_id'] == $section['id'] ? 'selected="selected"' : ''; ?>>
                                            <?php echo html_escape($section['section']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label>Category</label>
                                <select name="category_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php foreach ($categorylist as $category) { ?>
                                        <option value="<?php echo $category['id']; ?>" <?php echo $filters['category_id'] == $category['id'] ? 'selected="selected"' : ''; ?>>
                                            <?php echo html_escape($category['category']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label>Gender</label>
                                <select name="gender" class="form-control">
                                    <option value="">All</option>
                                    <option value="Male" <?php echo $filters['gender'] == 'Male' ? 'selected="selected"' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo $filters['gender'] == 'Female' ? 'selected="selected"' : ''; ?>>Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label>Age As On</label>
                                <input type="date" name="as_on" class="form-control" value="<?php echo html_escape($filters['as_on']); ?>">
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label>Search</label>
                                <div class="input-group">
                                    <input type="text" name="search_text" class="form-control" value="<?php echo html_escape($filters['search_text']); ?>" placeholder="Student / ID">
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="report-switch">
                    <?php foreach ($report_types as $key => $report) { ?>
                        <a class="btn btn-sm <?php echo $active_type == $key ? 'btn-primary' : 'btn-default'; ?>" href="<?php echo site_url($report['url']) . $query_suffix; ?>">
                            <i class="fa <?php echo $report['icon']; ?>"></i> <?php echo html_escape($report['label']); ?>
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-2 col-sm-4">
                <div class="metric-card info">
                    <div class="metric-label">Students</div>
                    <div class="metric-value"><?php echo (int) $summary['total_students']; ?></div>
                    <div class="metric-note">Current session filter</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card warning">
                    <div class="metric-label">DOB Missing</div>
                    <div class="metric-value"><?php echo (int) $summary['missing_dob']; ?></div>
                    <div class="metric-note">Age report blocker</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card warning">
                    <div class="metric-label">PEN/APAAR</div>
                    <div class="metric-value"><?php echo (int) $summary['missing_pen_apaar']; ?></div>
                    <div class="metric-note">Missing either ID</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card warning">
                    <div class="metric-label">Samagra</div>
                    <div class="metric-value"><?php echo (int) $summary['missing_samagra']; ?></div>
                    <div class="metric-note">Missing Samagra ID</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card danger">
                    <div class="metric-label">Aadhaar Review</div>
                    <div class="metric-value"><?php echo (int) $summary['aadhaar_review']; ?></div>
                    <div class="metric-note"><?php echo (int) $summary['aadhaar_mismatch']; ?> mismatch</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="metric-card success">
                    <div class="metric-label">Portal Ready</div>
                    <div class="metric-value"><?php echo (int) $summary['portal_ready']; ?></div>
                    <div class="metric-note"><?php echo (int) $summary['consent_missing']; ?> consent pending</div>
                </div>
            </div>
        </div>

        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa <?php echo $report_meta['icon']; ?>"></i> <?php echo html_escape($report_meta['label']); ?></h3>
                <div class="box-tools pull-right">
                    <span class="text-muted">Session: <?php echo html_escape($this->setting_model->getCurrentSessionName()); ?></span>
                </div>
            </div>
            <div class="box-body table-responsive">
                <?php if ($active_type == 'age_wise') {
                    $age_wise = $dashboard['age_wise'];
                    ?>
                    <table class="table table-striped table-bordered table-hover compact-table">
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>Section</th>
                                <th>Male</th>
                                <th>Female</th>
                                <th>Other</th>
                                <th>Total</th>
                                <?php foreach ($age_wise['buckets'] as $label) { ?>
                                    <th><?php echo html_escape($label); ?></th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($age_wise['rows'] as $row) { ?>
                                <tr>
                                    <td><?php echo html_escape($row['class']); ?></td>
                                    <td><?php echo html_escape($row['section']); ?></td>
                                    <td><?php echo (int) $row['male']; ?></td>
                                    <td><?php echo (int) $row['female']; ?></td>
                                    <td><?php echo (int) $row['other']; ?></td>
                                    <td><b><?php echo (int) $row['total']; ?></b></td>
                                    <?php foreach ($age_wise['buckets'] as $bucket => $label) { ?>
                                        <td><?php echo (int) $row['buckets'][$bucket]; ?></td>
                                    <?php } ?>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2">Grand Total</th>
                                <th><?php echo (int) $age_wise['total']['male']; ?></th>
                                <th><?php echo (int) $age_wise['total']['female']; ?></th>
                                <th><?php echo (int) $age_wise['total']['other']; ?></th>
                                <th><?php echo (int) $age_wise['total']['total']; ?></th>
                                <?php foreach ($age_wise['buckets'] as $bucket => $label) { ?>
                                    <th><?php echo (int) $age_wise['total']['buckets'][$bucket]; ?></th>
                                <?php } ?>
                            </tr>
                        </tfoot>
                    </table>
                <?php } elseif ($active_type == 'category_wise') {
                    $category_wise = $dashboard['category_wise'];
                    ?>
                    <table class="table table-striped table-bordered table-hover compact-table">
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>Section</th>
                                <th>Male</th>
                                <th>Female</th>
                                <th>Other</th>
                                <th>Total</th>
                                <?php foreach ($category_wise['categories'] as $category) { ?>
                                    <th><?php echo html_escape($category); ?></th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($category_wise['rows'] as $row) { ?>
                                <tr>
                                    <td><?php echo html_escape($row['class']); ?></td>
                                    <td><?php echo html_escape($row['section']); ?></td>
                                    <td><?php echo (int) $row['male']; ?></td>
                                    <td><?php echo (int) $row['female']; ?></td>
                                    <td><?php echo (int) $row['other']; ?></td>
                                    <td><b><?php echo (int) $row['total']; ?></b></td>
                                    <?php foreach ($category_wise['categories'] as $category) { ?>
                                        <td><?php echo (int) $row['categories'][$category]; ?></td>
                                    <?php } ?>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="6">Category Total</th>
                                <?php foreach ($category_wise['categories'] as $category) { ?>
                                    <th><?php echo (int) $category_wise['summary'][$category]['total']; ?></th>
                                <?php } ?>
                            </tr>
                        </tfoot>
                    </table>
                <?php } elseif (in_array($active_type, array('pen_apaar_missing', 'samagra_missing', 'aadhaar_mismatch'), true)) {
                    $students = $dashboard[$active_type];
                    ?>
                    <table class="table table-striped table-bordered table-hover example">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Class</th>
                                <th>DOB / Category</th>
                                <th>Samagra</th>
                                <th>PEN / APAAR</th>
                                <th>Aadhaar</th>
                                <th>Consent</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student) { ?>
                                <tr>
                                    <td>
                                        <div class="student-name"><?php echo html_escape(gov_report_student_name($student)); ?></div>
                                        <div class="muted-line">Adm: <?php echo html_escape($student['admission_no']); ?> | Roll: <?php echo html_escape($student['roll_no']); ?></div>
                                    </td>
                                    <td>
                                        <?php echo html_escape($student['class'] . ' - ' . $student['section']); ?>
                                        <div class="muted-line"><?php echo html_escape($student['gender']); ?></div>
                                    </td>
                                    <td>
                                        <?php echo gov_report_date($student['dob']); ?>
                                        <div class="muted-line"><?php echo html_escape(!empty($student['category']) ? $student['category'] : $student['cast']); ?></div>
                                    </td>
                                    <td><?php echo html_escape($student['samagra_id']); ?></td>
                                    <td>
                                        <b>PEN:</b> <?php echo html_escape($student['pen_no']); ?><br>
                                        <b>APAAR:</b> <?php echo html_escape($student['apaar_id']); ?>
                                    </td>
                                    <td>
                                        <?php echo html_escape(gov_report_mask_id($student['adhar_no'])); ?>
                                        <div class="muted-line"><?php echo html_escape($student['aadhaar_name']); ?></div>
                                        <?php echo gov_report_status($student['aadhaar_name_match_status']); ?>
                                    </td>
                                    <td>
                                        <?php echo gov_report_status($student['apaar_consent_status']); ?>
                                        <div class="muted-line"><?php echo gov_report_status($student['digilocker_status']); ?></div>
                                    </td>
                                    <td>
                                        <a class="btn btn-default btn-xs" href="<?php echo base_url(); ?>student/edit/<?php echo (int) $student['student_id']; ?>">
                                            <i class="fa fa-pencil"></i> Edit
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } else {
                    $rows = $dashboard['portal_export'];
                    ?>
                    <table class="table table-striped table-bordered table-hover example">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Class</th>
                                <th>DOB / Gender</th>
                                <th>Category</th>
                                <th>Govt IDs</th>
                                <th>Aadhaar</th>
                                <th>Readiness</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $row) { ?>
                                <tr>
                                    <td>
                                        <div class="student-name"><?php echo html_escape($row['Student Name']); ?></div>
                                        <div class="muted-line">Adm: <?php echo html_escape($row['Admission No']); ?> | Roll: <?php echo html_escape($row['Roll No']); ?></div>
                                    </td>
                                    <td><?php echo html_escape($row['Class'] . ' - ' . $row['Section']); ?></td>
                                    <td>
                                        <?php echo gov_report_date($row['DOB']); ?>
                                        <div class="muted-line"><?php echo html_escape($row['Gender']); ?></div>
                                    </td>
                                    <td>
                                        <?php echo html_escape($row['Category']); ?>
                                        <div class="muted-line"><?php echo html_escape($row['Caste']); ?></div>
                                    </td>
                                    <td>
                                        <b>Samagra:</b> <?php echo html_escape($row['Samagra ID']); ?><br>
                                        <b>PEN:</b> <?php echo html_escape($row['PEN No']); ?><br>
                                        <b>APAAR:</b> <?php echo html_escape($row['APAAR ID']); ?>
                                    </td>
                                    <td>
                                        <?php echo html_escape(gov_report_mask_id($row['Aadhaar No'])); ?>
                                        <div class="muted-line"><?php echo html_escape($row['Aadhaar Name']); ?></div>
                                        <?php echo gov_report_status($row['Aadhaar Status']); ?>
                                    </td>
                                    <td class="missing-list">
                                        <?php if (empty($row['Missing Fields'])) { ?>
                                            <span class="label label-success">Ready</span>
                                        <?php } else {
                                            $fields = explode(', ', $row['Missing Fields']);
                                            foreach ($fields as $field) { ?>
                                                <span class="label label-warning"><?php echo html_escape($field); ?></span>
                                            <?php }
                                        } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } ?>
            </div>
        </div>
    </section>
</div>
