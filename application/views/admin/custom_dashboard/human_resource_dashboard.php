<?php
$attendance = isset($attendance) ? $attendance : array();
$payroll = isset($payroll) ? $payroll : array();
$active_staff = isset($active_staff) ? (int) $active_staff : 0;
$attendance_marked = isset($attendance['marked']) ? (int) $attendance['marked'] : 0;
$attendance_rate = $active_staff > 0 ? round(($attendance_marked / $active_staff) * 100) : 0;
$max_department = 1;
foreach ($departments as $department) {
    $max_department = max($max_department, (int) $department['total']);
}
?>
<style>
    .hr-command { --hr-navy:#17233c; --hr-blue:#147ba8; --hr-green:#16855b; --hr-red:#c43d3d; --hr-amber:#c78313; color:#26364a; }
    .hr-command .box { border-radius:3px; box-shadow:none; border:1px solid #dce3ea; }
    .hr-page-head { display:flex; align-items:flex-start; justify-content:space-between; gap:20px; margin-bottom:15px; }
    .hr-page-head h2 { margin:0 0 5px; font-size:25px; font-weight:600; color:var(--hr-navy); }
    .hr-page-head p { margin:0; color:#6d7b8d; }
    .hr-live { display:inline-flex; align-items:center; gap:7px; padding:6px 10px; border:1px solid #b8d9c9; color:#16734f; background:#f2fbf7; font-size:12px; font-weight:600; }
    .hr-live-dot { width:7px; height:7px; background:#17a46f; border-radius:50%; }
    .hr-filter { padding:14px; margin-bottom:15px; background:#fff; }
    .hr-filter-grid { display:grid; grid-template-columns:minmax(190px,1fr) minmax(170px,.8fr) minmax(120px,.55fr) auto; gap:12px; align-items:end; }
    .hr-filter label { display:block; margin-bottom:5px; font-size:12px; color:#526176; text-transform:uppercase; }
    .hr-filter .form-control { height:36px; }
    .hr-btn { height:36px; min-width:44px; border:0; background:var(--hr-navy); color:#fff; padding:0 14px; }
    .hr-actions { display:grid; grid-template-columns:repeat(5,minmax(135px,1fr)); border:1px solid #dce3ea; background:#fff; margin-bottom:15px; }
    .hr-action { min-height:54px; display:flex; align-items:center; gap:10px; padding:10px 13px; border-right:1px solid #e5eaf0; border-bottom:1px solid #e5eaf0; color:#30445d; font-weight:600; }
    .hr-action:hover { background:#f5f8fb; color:#147ba8; }
    .hr-action i { width:25px; text-align:center; color:#147ba8; font-size:17px; }
    .hr-kpis { display:grid; grid-template-columns:repeat(6,minmax(130px,1fr)); gap:12px; margin-bottom:15px; }
    .hr-kpi { min-height:105px; padding:14px 15px; background:#fff; border:1px solid #dce3ea; border-top:3px solid #147ba8; }
    .hr-kpi.green { border-top-color:var(--hr-green); } .hr-kpi.red { border-top-color:var(--hr-red); }
    .hr-kpi.amber { border-top-color:var(--hr-amber); } .hr-kpi.navy { border-top-color:var(--hr-navy); }
    .hr-kpi-label { font-size:11px; color:#68788d; text-transform:uppercase; margin-bottom:8px; }
    .hr-kpi-value { font-size:27px; line-height:1; font-weight:700; color:#17233c; }
    .hr-kpi-meta { margin-top:8px; font-size:12px; color:#76869a; }
    .hr-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px; }
    .hr-panel { background:#fff; border:1px solid #dce3ea; }
    .hr-panel-head { display:flex; justify-content:space-between; align-items:center; min-height:49px; padding:11px 14px; border-bottom:1px solid #e5eaf0; }
    .hr-panel-head h3 { margin:0; font-size:16px; font-weight:600; color:#24364d; }
    .hr-panel-body { padding:14px; }
    .hr-status-row { display:grid; grid-template-columns:100px 1fr 38px; align-items:center; gap:10px; margin-bottom:11px; font-size:13px; }
    .hr-progress { height:8px; background:#edf1f5; overflow:hidden; }
    .hr-progress span { display:block; height:100%; background:#16855b; }
    .hr-progress.red span { background:#c43d3d; } .hr-progress.amber span { background:#c78313; }
    .hr-progress.blue span { background:#147ba8; } .hr-progress.gray span { background:#8794a5; }
    .hr-status-count { text-align:right; font-weight:700; }
    .hr-quality { display:grid; grid-template-columns:repeat(5,1fr); border:1px solid #e2e7ed; margin-top:13px; }
    .hr-quality-item { padding:11px; border-right:1px solid #e2e7ed; text-align:center; }
    .hr-quality-item:last-child { border-right:0; }
    .hr-quality-item strong { display:block; color:#b63838; font-size:19px; }
    .hr-quality-item span { color:#68788d; font-size:11px; }
    .hr-department { margin-bottom:11px; }
    .hr-department-line { display:flex; justify-content:space-between; gap:10px; margin-bottom:4px; font-size:12px; }
    .hr-table { width:100%; margin:0; }
    .hr-table th { padding:9px 10px; color:#5a697c; font-size:11px; text-transform:uppercase; border-bottom:1px solid #dce3ea; background:#f7f9fb; }
    .hr-table td { padding:9px 10px; border-bottom:1px solid #edf0f3; vertical-align:middle; }
    .hr-table tr:last-child td { border-bottom:0; }
    .hr-badge { display:inline-block; padding:3px 7px; font-size:11px; font-weight:700; background:#edf3f8; color:#33516d; }
    .hr-badge.red { background:#fdecec; color:#a63232; } .hr-badge.amber { background:#fff3dc; color:#8c5b0e; }
    .hr-empty { padding:25px; text-align:center; color:#7c8998; }
    .hr-readiness { display:flex; flex-wrap:wrap; gap:5px; }
    .hr-readiness span { font-size:10px; padding:3px 6px; background:#fff0f0; color:#a63232; }
    @media (max-width:1200px) { .hr-kpis{grid-template-columns:repeat(3,1fr);} .hr-actions{grid-template-columns:repeat(3,1fr);} }
    @media (max-width:767px) { .hr-page-head{display:block;} .hr-live{margin-top:10px;} .hr-filter-grid{grid-template-columns:1fr;} .hr-actions{grid-template-columns:1fr 1fr;} .hr-kpis{grid-template-columns:1fr 1fr;} .hr-grid-2{grid-template-columns:1fr;} .hr-quality{grid-template-columns:1fr 1fr;} .hr-quality-item{border-bottom:1px solid #e2e7ed;} .hr-table-wrap{overflow-x:auto;} }
</style>

<div class="content-wrapper hr-command">
    <section class="content">
        <div class="hr-page-head">
            <div>
                <h2>HR Command Center</h2>
                <p>Workforce operations, attendance, leave and payroll readiness in one view.</p>
            </div>
            <span class="hr-live"><span class="hr-live-dot"></span> Live operational view</span>
        </div>

        <form class="box hr-filter" method="get" action="<?php echo site_url('admin/adminnew/human_resources'); ?>">
            <div class="hr-filter-grid">
                <div>
                    <label for="attendance_date">Attendance snapshot</label>
                    <input id="attendance_date" name="attendance_date" type="date" class="form-control" value="<?php echo html_escape($attendance_date); ?>">
                </div>
                <div>
                    <label for="payroll_month">Payroll month</label>
                    <select id="payroll_month" name="payroll_month" class="form-control">
                        <?php foreach ($months as $month) { ?>
                            <option value="<?php echo $month; ?>" <?php echo $month === $payroll_month ? 'selected' : ''; ?>><?php echo $month; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div>
                    <label for="payroll_year">Payroll year</label>
                    <select id="payroll_year" name="payroll_year" class="form-control">
                        <?php for ($year = (int) date('Y') - 2; $year <= (int) date('Y') + 1; $year++) { ?>
                            <option value="<?php echo $year; ?>" <?php echo $year === (int) $payroll_year ? 'selected' : ''; ?>><?php echo $year; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <button type="submit" class="hr-btn" title="Refresh dashboard"><i class="fa fa-refresh"></i> Refresh</button>
            </div>
        </form>

        <div class="hr-actions">
            <?php if ($this->rbac->hasPrivilege('staff', 'can_view')) { ?><a class="hr-action" href="<?php echo site_url('admin/staff'); ?>"><i class="fa fa-users"></i> Staff Directory</a><?php } ?>
            <?php if ($this->rbac->hasPrivilege('staff_attendance', 'can_view')) { ?><a class="hr-action" href="<?php echo site_url('admin/staffattendance'); ?>"><i class="fa fa-calendar-check-o"></i> Staff Attendance</a><?php } ?>
            <?php if ($this->rbac->hasPrivilege('staff_payroll', 'can_view')) { ?><a class="hr-action" href="<?php echo site_url('admin/payroll'); ?>"><i class="fa fa-money"></i> Payroll</a><?php } ?>
            <?php if ($this->rbac->hasPrivilege('approve_leave_request', 'can_view')) { ?><a class="hr-action" href="<?php echo site_url('admin/leaverequest/leaverequest'); ?>"><i class="fa fa-check-square-o"></i> Approve Leave</a><?php } ?>
            <?php if ($this->rbac->hasPrivilege('apply_leave', 'can_view')) { ?><a class="hr-action" href="<?php echo site_url('admin/staff/leaverequest'); ?>"><i class="fa fa-file-text-o"></i> Apply Leave</a><?php } ?>
            <?php if ($this->rbac->hasPrivilege('leave_types', 'can_view')) { ?><a class="hr-action" href="<?php echo site_url('admin/leavetypes'); ?>"><i class="fa fa-list-alt"></i> Leave Types</a><?php } ?>
            <?php if ($this->rbac->hasPrivilege('teachers_rating', 'can_view')) { ?><a class="hr-action" href="<?php echo site_url('admin/staff/rating'); ?>"><i class="fa fa-star-o"></i> Teacher Ratings</a><?php } ?>
            <?php if ($this->rbac->hasPrivilege('department', 'can_view')) { ?><a class="hr-action" href="<?php echo site_url('admin/department/department'); ?>"><i class="fa fa-sitemap"></i> Departments</a><?php } ?>
            <?php if ($this->rbac->hasPrivilege('designation', 'can_view')) { ?><a class="hr-action" href="<?php echo site_url('admin/designation/designation'); ?>"><i class="fa fa-id-badge"></i> Designations</a><?php } ?>
            <?php if ($this->rbac->hasPrivilege('disable_staff', 'can_view')) { ?><a class="hr-action" href="<?php echo site_url('admin/staff/disablestafflist'); ?>"><i class="fa fa-user-times"></i> Disabled Staff</a><?php } ?>
        </div>

        <div class="hr-kpis">
            <div class="hr-kpi navy"><div class="hr-kpi-label">Active workforce</div><div class="hr-kpi-value"><?php echo $active_staff; ?></div><div class="hr-kpi-meta">Current active staff</div></div>
            <div class="hr-kpi green"><div class="hr-kpi-label">Attendance marked</div><div class="hr-kpi-value"><?php echo $attendance_rate; ?>%</div><div class="hr-kpi-meta"><?php echo $attendance_marked; ?> of <?php echo $active_staff; ?> staff</div></div>
            <div class="hr-kpi red"><div class="hr-kpi-label">Absent / half day</div><div class="hr-kpi-value"><?php echo (int) $attendance['Absent'] + (int) $attendance['Half Day']; ?></div><div class="hr-kpi-meta"><?php echo date('d M Y', strtotime($attendance_date)); ?></div></div>
            <div class="hr-kpi amber"><div class="hr-kpi-label">Pending leave</div><div class="hr-kpi-value"><?php echo (int) $pending_leave; ?></div><div class="hr-kpi-meta"><?php echo (int) $approved_leave; ?> on approved leave</div></div>
            <div class="hr-kpi"><div class="hr-kpi-label">Payroll generated</div><div class="hr-kpi-value"><?php echo (int) $payroll['generated']; ?></div><div class="hr-kpi-meta"><?php echo html_escape($payroll_month . ' ' . $payroll_year); ?></div></div>
            <div class="hr-kpi red"><div class="hr-kpi-label">Payroll pending</div><div class="hr-kpi-value"><?php echo (int) $payroll['pending']; ?></div><div class="hr-kpi-meta"><?php echo (int) $payroll['paid']; ?> payroll paid</div></div>
        </div>

        <div class="hr-grid-2">
            <section class="hr-panel">
                <div class="hr-panel-head"><h3>Attendance Control</h3><span class="hr-badge"><?php echo date('d M Y', strtotime($attendance_date)); ?></span></div>
                <div class="hr-panel-body">
                    <?php
                    $attendance_rows = array(
                        array('Present', 'green'), array('Late', 'amber'), array('Absent', 'red'),
                        array('Half Day', 'amber'), array('Holiday', 'blue'), array('Unmarked', 'gray')
                    );
                    foreach ($attendance_rows as $attendance_row) {
                        $key = $attendance_row[0] === 'Unmarked' ? 'unmarked' : $attendance_row[0];
                        $value = isset($attendance[$key]) ? (int) $attendance[$key] : 0;
                        $width = $active_staff > 0 ? min(100, round(($value / $active_staff) * 100)) : 0;
                    ?>
                        <div class="hr-status-row"><span><?php echo $attendance_row[0]; ?></span><div class="hr-progress <?php echo $attendance_row[1]; ?>"><span style="width:<?php echo $width; ?>%"></span></div><span class="hr-status-count"><?php echo $value; ?></span></div>
                    <?php } ?>
                </div>
            </section>

            <section class="hr-panel">
                <div class="hr-panel-head"><h3>Payroll Readiness</h3><span class="hr-badge"><?php echo html_escape($payroll_month . ' ' . $payroll_year); ?></span></div>
                <div class="hr-panel-body">
                    <div class="hr-status-row"><span>Generated</span><div class="hr-progress blue"><span style="width:<?php echo $active_staff ? round(((int) $payroll['generated'] / $active_staff) * 100) : 0; ?>%"></span></div><span class="hr-status-count"><?php echo (int) $payroll['generated']; ?></span></div>
                    <div class="hr-status-row"><span>Paid</span><div class="hr-progress green"><span style="width:<?php echo $active_staff ? round(((int) $payroll['paid'] / $active_staff) * 100) : 0; ?>%"></span></div><span class="hr-status-count"><?php echo (int) $payroll['paid']; ?></span></div>
                    <div class="hr-status-row"><span>Pending</span><div class="hr-progress red"><span style="width:<?php echo $active_staff ? round(((int) $payroll['pending'] / $active_staff) * 100) : 0; ?>%"></span></div><span class="hr-status-count"><?php echo (int) $payroll['pending']; ?></span></div>
                    <hr>
                    <div class="row"><div class="col-xs-6"><small>Net payroll</small><h4>&#8377;<?php echo number_format($payroll['net_total'], 2); ?></h4></div><div class="col-xs-6"><small>Attendance deduction</small><h4>&#8377;<?php echo number_format($payroll['leave_deduction'], 2); ?></h4></div></div>
                </div>
            </section>
        </div>

        <div class="hr-grid-2">
            <section class="hr-panel">
                <div class="hr-panel-head"><h3>Workforce by Department</h3><span class="hr-badge"><?php echo count($departments); ?> departments</span></div>
                <div class="hr-panel-body">
                    <?php foreach ($departments as $department) { $width = round(((int) $department['total'] / $max_department) * 100); ?>
                        <div class="hr-department"><div class="hr-department-line"><span><?php echo html_escape($department['department_name']); ?></span><strong><?php echo (int) $department['total']; ?></strong></div><div class="hr-progress blue"><span style="width:<?php echo $width; ?>%"></span></div></div>
                    <?php } ?>
                </div>
            </section>
            <section class="hr-panel">
                <div class="hr-panel-head"><h3>Employee Data Quality</h3><a href="<?php echo site_url('admin/staff'); ?>">Review staff <i class="fa fa-angle-right"></i></a></div>
                <div class="hr-panel-body">
                    <p class="text-muted">Incomplete employee records can block payroll, bank transfer and statutory reporting.</p>
                    <div class="hr-quality">
                        <div class="hr-quality-item"><strong><?php echo (int) $data_quality['bank_missing']; ?></strong><span>Bank details</span></div>
                        <div class="hr-quality-item"><strong><?php echo (int) $data_quality['salary_missing']; ?></strong><span>Basic salary</span></div>
                        <div class="hr-quality-item"><strong><?php echo (int) $data_quality['contact_missing']; ?></strong><span>Contact</span></div>
                        <div class="hr-quality-item"><strong><?php echo (int) $data_quality['email_missing']; ?></strong><span>Email</span></div>
                        <div class="hr-quality-item"><strong><?php echo (int) $data_quality['joining_missing']; ?></strong><span>Joining date</span></div>
                    </div>
                </div>
            </section>
        </div>

        <div class="hr-grid-2">
            <section class="hr-panel">
                <div class="hr-panel-head"><h3>Attendance Exceptions</h3><a href="<?php echo site_url('admin/staffattendance'); ?>">Open attendance <i class="fa fa-angle-right"></i></a></div>
                <div class="hr-table-wrap">
                    <?php if (empty($attendance_exceptions)) { ?><div class="hr-empty"><i class="fa fa-check-circle text-success"></i> No attendance exceptions for this date.</div><?php } else { ?>
                    <table class="hr-table"><thead><tr><th>Staff</th><th>Department</th><th>Status</th><th>Remark</th></tr></thead><tbody>
                    <?php foreach ($attendance_exceptions as $item) { ?><tr><td><strong><?php echo html_escape(trim($item['name'] . ' ' . $item['surname'])); ?></strong><br><small><?php echo html_escape($item['employee_id']); ?></small></td><td><?php echo html_escape($item['department_name']); ?></td><td><span class="hr-badge <?php echo strtolower($item['attendance_type']) === 'absent' ? 'red' : 'amber'; ?>"><?php echo html_escape($item['attendance_type']); ?></span></td><td><?php echo html_escape($item['remark']); ?></td></tr><?php } ?>
                    </tbody></table><?php } ?>
                </div>
            </section>
            <section class="hr-panel">
                <div class="hr-panel-head"><h3>Pending Leave Queue</h3><a href="<?php echo site_url('admin/leaverequest/leaverequest'); ?>">Review requests <i class="fa fa-angle-right"></i></a></div>
                <div class="hr-table-wrap">
                    <?php if (empty($pending_leave_requests)) { ?><div class="hr-empty"><i class="fa fa-check-circle text-success"></i> No pending leave requests.</div><?php } else { ?>
                    <table class="hr-table"><thead><tr><th>Staff</th><th>Period</th><th>Days</th><th>Reason</th></tr></thead><tbody>
                    <?php foreach ($pending_leave_requests as $leave) { ?><tr><td><strong><?php echo html_escape(trim($leave['name'] . ' ' . $leave['surname'])); ?></strong><br><small><?php echo html_escape($leave['employee_id']); ?></small></td><td><?php echo date('d M', strtotime($leave['leave_from'])); ?> - <?php echo date('d M', strtotime($leave['leave_to'])); ?></td><td><?php echo (int) $leave['leave_days']; ?></td><td><?php echo html_escape($leave['employee_remark']); ?></td></tr><?php } ?>
                    </tbody></table><?php } ?>
                </div>
            </section>
        </div>

        <section class="hr-panel">
            <div class="hr-panel-head"><h3>Payroll Readiness Exceptions</h3><a href="<?php echo site_url('admin/payroll'); ?>">Open payroll <i class="fa fa-angle-right"></i></a></div>
            <div class="hr-table-wrap">
                <?php if (empty($payroll_readiness)) { ?><div class="hr-empty"><i class="fa fa-check-circle text-success"></i> All active staff are payroll ready.</div><?php } else { ?>
                <table class="hr-table"><thead><tr><th>Staff ID</th><th>Employee</th><th>Basic Salary</th><th>Payroll</th><th>Action Required</th></tr></thead><tbody>
                <?php foreach ($payroll_readiness as $staff) { ?>
                    <tr><td><?php echo html_escape($staff['employee_id']); ?></td><td><strong><?php echo html_escape(trim($staff['name'] . ' ' . $staff['surname'])); ?></strong></td><td>&#8377;<?php echo number_format((float) $staff['basic_salary'], 2); ?></td><td><span class="hr-badge <?php echo $staff['payroll_generated'] ? '' : 'red'; ?>"><?php echo $staff['payroll_generated'] ? html_escape(ucfirst($staff['payroll_status'])) : 'Not generated'; ?></span></td><td><div class="hr-readiness"><?php if ((float) $staff['basic_salary'] <= 0) { ?><span>Salary missing</span><?php } ?><?php if (trim($staff['bank_name']) === '' || trim($staff['bank_account_no']) === '' || trim($staff['ifsc_code']) === '') { ?><span>Bank details incomplete</span><?php } ?><?php if (!$staff['payroll_generated']) { ?><span>Generate payroll</span><?php } ?></div></td></tr>
                <?php } ?>
                </tbody></table><?php } ?>
            </div>
        </section>
    </section>
</div>
