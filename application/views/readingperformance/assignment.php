<style>
.rp-context{background:#f5f9fd;border-left:4px solid #3c8dbc;padding:10px 12px;margin-bottom:14px;color:#34495e}
.rp-table th{background:#eef5fb;white-space:nowrap}
.rp-table td{vertical-align:middle!important}
.rp-student-name{font-weight:600;color:#22364a}
.rp-count{font-size:12px;margin-left:8px}
.rp-overview-box{border-top-color:#24364b}
.rp-overview-header{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
.rp-overview-stats{display:flex;gap:24px;align-items:center;color:#52667a;font-size:13px}
.rp-overview-stat strong{display:block;color:#172b3f;font-size:20px;line-height:22px}
.rp-overview-grid-wrap{max-height:286px;overflow-y:auto;padding:10px;background:#f4f7f9}
.rp-overview-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(205px,1fr));gap:8px}
.rp-overview-tile{display:block;min-width:0;min-height:66px;padding:9px 10px;border:1px solid #d7e0e7;border-left:4px solid #3c8dbc;border-radius:4px;background:#fff;color:#203447;text-decoration:none!important;transition:border-color .15s,box-shadow .15s,transform .15s}
.rp-overview-tile:hover,.rp-overview-tile:focus{border-color:#3c8dbc;color:#203447;box-shadow:0 2px 7px rgba(31,53,73,.14);transform:translateY(-1px);outline:0}
.rp-overview-tile.is-selected{border-color:#00a65a;border-left-color:#00a65a;box-shadow:inset 0 0 0 1px rgba(0,166,90,.12)}
.rp-overview-teacher{display:block;overflow:hidden;color:#1f3549;font-size:13px;font-weight:700;text-overflow:ellipsis;white-space:nowrap}
.rp-overview-detail{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:8px}
.rp-overview-subject{overflow:hidden;color:#1682a9;font-size:12px;font-weight:700;text-overflow:ellipsis;white-space:nowrap}
.rp-overview-count{flex:0 0 auto;min-width:32px;padding:2px 7px;border-radius:3px;background:#fff3d9;color:#9a5b00;font-size:14px;font-weight:700;text-align:center}
.rp-overview-empty{padding:20px;text-align:center;color:#777;background:#fff;border:1px dashed #ccd6de}
@media(max-width:767px){.rp-overview-header{align-items:flex-start}.rp-overview-stats{gap:12px}.rp-overview-stat strong{font-size:17px}.rp-overview-grid{grid-template-columns:repeat(auto-fill,minmax(170px,1fr))}}
</style>
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-user-plus"></i> Reading Performance <small>Assign &amp; Current Students</small></h1>
    </section>
    <section class="content">
        <?php if ($this->session->flashdata('msg')) { echo $this->session->flashdata('msg'); } ?>

        <div class="box box-primary rp-overview-box">
            <div class="box-header with-border rp-overview-header">
                <h3 class="box-title"><i class="fa fa-users"></i> Teacher Assignment Overview</h3>
                <div class="rp-overview-stats">
                    <span class="rp-overview-stat"><strong><?php echo (int) $assignment_overview_totals['teachers']; ?></strong>Teachers</span>
                    <span class="rp-overview-stat"><strong><?php echo (int) $assignment_overview_totals['subjects']; ?></strong>Subject Mappings</span>
                    <span class="rp-overview-stat"><strong><?php echo (int) $assignment_overview_totals['students']; ?></strong>Active Students</span>
                </div>
            </div>
            <div class="rp-overview-grid-wrap">
                <?php if (!empty($assignment_overview)) { ?><div class="rp-overview-grid"><?php } ?>
                <?php foreach ($assignment_overview as $overview) {
                    $overview_url = site_url('readingperformance/assignment?' . http_build_query(array(
                        'staff_id' => $overview['staff_id'],
                        'subject_id' => $overview['subject_id'],
                        'assigned_date' => date('Y-m-d'),
                    )));
                    $is_selected = (int) $filters['staff_id'] === (int) $overview['staff_id']
                        && (int) $filters['subject_id'] === (int) $overview['subject_id'];
                ?>
                    <a class="rp-overview-tile<?php echo $is_selected ? ' is-selected' : ''; ?>" href="<?php echo html_escape($overview_url); ?>" title="Assign or view students">
                        <span class="rp-overview-teacher"><?php echo html_escape($overview['teacher_name']); ?></span>
                        <span class="rp-overview-detail">
                            <span class="rp-overview-subject"><?php echo html_escape($overview['subject_name']); ?></span>
                            <span class="rp-overview-count" title="Active students"><?php echo (int) $overview['student_count']; ?></span>
                        </span>
                    </a>
                <?php } ?>
                <?php if (!empty($assignment_overview)) { ?></div><?php } else { ?>
                    <div class="rp-overview-empty">No active teacher-subject mappings found. Add them from Teacher Subject Setup.</div>
                <?php } ?>
            </div>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Assignment Filters</h3>
            </div>
            <form method="get" action="<?php echo site_url('readingperformance/assignment'); ?>">
                <div class="box-body">
                    <div class="rp-context">Teacher and subject are required. Leave class blank for all classes, or leave section blank to include every section of the selected class.</div>
                    <div class="row">
                        <div class="col-md-3">
                            <label>Teacher <small class="req">*</small></label>
                            <select id="staff_id" name="staff_id" class="form-control" required>
                                <option value="">Select</option>
                                <?php foreach ($stafflist as $staff) { ?>
                                    <option value="<?php echo $staff['id']; ?>" <?php echo $filters['staff_id'] == $staff['id'] ? 'selected' : ''; ?>>
                                        <?php echo html_escape(trim($staff['name'] . ' ' . $staff['surname'] . ' (' . $staff['employee_id'] . ')')); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Associated Subject <small class="req">*</small></label>
                            <select id="subject_id" name="subject_id" class="form-control" required>
                                <option value="">Select teacher first</option>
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
                            <label>Assigned Date</label>
                            <input type="date" name="assigned_date" value="<?php echo html_escape($filters['assigned_date']); ?>" class="form-control">
                        </div>
                        <div class="col-md-1">
                            <label>&nbsp;</label>
                            <button class="btn btn-primary btn-block" title="Load students"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <?php if ($searched) { ?>
        <form method="post" action="<?php echo site_url('readingperformance/assignment_save'); ?>">
            <?php echo $this->customlib->getCSRF(); ?>
            <?php foreach ($filters as $name => $value) { ?>
                <input type="hidden" name="<?php echo $name; ?>" value="<?php echo html_escape($value); ?>">
            <?php } ?>
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">Available Students <span class="label label-success rp-count"><?php echo count($available_students); ?></span></h3>
                    <div class="box-tools pull-right">
                        <button type="submit" class="btn btn-success btn-sm"><i class="fa fa-user-plus"></i> Assign Selected</button>
                    </div>
                </div>
                <div class="box-body table-responsive">
                    <table class="table table-bordered table-hover rp-table">
                        <thead>
                            <tr>
                                <th style="width:42px"><input type="checkbox" id="select_all_available"></th>
                                <th>S.N.</th>
                                <th>Admission No</th>
                                <th>Student Name</th>
                                <th>Father Name</th>
                                <th>Class</th>
                                <th>Section</th>
                                <th style="min-width:240px">Assignment Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $sn = 1; foreach ($available_students as $student) { ?>
                                <tr>
                                    <td><input type="checkbox" name="student_ids[]" value="<?php echo $student['student_id']; ?>"></td>
                                    <td><?php echo $sn++; ?></td>
                                    <td><?php echo html_escape($student['admission_no']); ?></td>
                                    <td class="rp-student-name"><?php echo html_escape(trim($student['firstname'] . ' ' . $student['lastname'])); ?></td>
                                    <td><?php echo html_escape($student['father_name']); ?></td>
                                    <td><?php echo html_escape($student['class']); ?></td>
                                    <td><?php echo html_escape($student['section']); ?></td>
                                    <td>
                                        <input type="text" name="student_remarks[<?php echo (int) $student['student_id']; ?>]" class="form-control input-sm" placeholder="Optional individual remark">
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if (empty($available_students)) { ?>
                                <tr><td colspan="8" class="text-center text-muted">No unassigned students found for selected filters.</td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
        <?php } ?>

        <?php if (!empty($filters['staff_id'])) { ?>
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Teacher's Current Students <span class="label label-primary rp-count"><?php echo count($current_students); ?></span></h3>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped rp-table">
                    <thead>
                        <tr>
                            <th style="width:55px">S.N.</th>
                            <th>Admission No</th>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Section</th>
                            <th>Teacher</th>
                            <th>Subject</th>
                            <th>Assigned Date</th>
                            <th>Latest Performance</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $current_sn = 1; foreach ($current_students as $row) { ?>
                            <tr>
                                <td><?php echo $current_sn++; ?></td>
                                <td><?php echo html_escape($row['admission_no']); ?></td>
                                <td class="rp-student-name"><?php echo html_escape(trim($row['firstname'] . ' ' . $row['lastname'])); ?></td>
                                <td><?php echo html_escape($row['class']); ?></td>
                                <td><?php echo html_escape($row['section']); ?></td>
                                <td><?php echo html_escape(trim($row['staff_name'] . ' ' . $row['staff_surname'])); ?></td>
                                <td><?php echo html_escape($row['subject_name']); ?></td>
                                <td><?php echo date('d-m-Y', strtotime($row['assigned_date'])); ?></td>
                                <td>
                                    <?php if (!empty($row['latest_status'])) { ?>
                                        <span class="label label-info"><?php echo html_escape($row['latest_status']); ?></span>
                                        <small><?php echo date('d-m-Y', strtotime($row['latest_test_date'])); ?></small>
                                    <?php } else { ?>
                                        <span class="text-muted">Not assessed</span>
                                    <?php } ?>
                                </td>
                                <td class="text-right">
                                    <a class="btn btn-success btn-xs" title="Performance Entry" href="<?php echo site_url('readingperformance/entry?' . http_build_query(array('staff_id' => $row['staff_id'], 'subject_id' => $row['subject_id'], 'class_id' => $row['class_id'], 'section_id' => $row['section_id'], 'test_date' => date('Y-m-d')))); ?>"><i class="fa fa-check-square-o"></i></a>
                                    <a class="btn btn-warning btn-xs" title="Transfer or Release" href="<?php echo site_url('readingperformance/promotion?' . http_build_query(array('from_staff_id' => $row['staff_id'], 'from_subject_id' => $row['subject_id'], 'class_id' => $row['class_id'], 'section_id' => $row['section_id']))); ?>"><i class="fa fa-exchange"></i></a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if (empty($current_students)) { ?><tr><td colspan="10" class="text-center text-muted">No current students found.</td></tr><?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php } ?>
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
function loadTeacherSubjects(staffId, selected) {
    var $subject = $('#subject_id');
    $subject.html('<option value="">Select</option>');
    if (!staffId) return;
    $.getJSON('<?php echo site_url('readingperformance/teacher_subjects'); ?>', {staff_id: staffId}, function(rows) {
        var html = '<option value="">Select</option>';
        $.each(rows, function(i, row) {
            html += '<option value="' + row.id + '"' + (String(selected) === String(row.id) ? ' selected' : '') + '>' + row.name + '</option>';
        });
        $subject.html(html);
    });
}
$(function() {
    loadSections($('#class_id').val(), '<?php echo html_escape($filters['section_id']); ?>');
    loadTeacherSubjects($('#staff_id').val(), '<?php echo html_escape($filters['subject_id']); ?>');
    $('#class_id').on('change', function(){ loadSections(this.value, ''); });
    $('#staff_id').on('change', function(){ loadTeacherSubjects(this.value, ''); });
    $('#select_all_available').on('change', function(){ $('input[name="student_ids[]"]').prop('checked', this.checked); });
});
</script>
