<style>
.rp-note{background:#fff8e8;border-left:4px solid #f39c12;padding:10px 12px;margin-bottom:12px}
.rp-table th{background:#f7f3e8;white-space:nowrap}
.rp-table td{vertical-align:middle!important}
.transfer-fields{display:none}
</style>
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-exchange"></i> Reading Performance <small>Student Transfer / Release</small></h1>
    </section>
    <section class="content">
        <?php if ($this->session->flashdata('msg')) { echo $this->session->flashdata('msg'); } ?>
        <div class="box box-warning">
            <div class="box-header with-border"><h3 class="box-title">Current Student Filters</h3></div>
            <form method="get" action="<?php echo site_url('readingperformance/promotion'); ?>">
                <div class="box-body">
                    <div class="rp-note">Teacher is required. Subject, class and section are optional; leave them blank to view all current students assigned to the teacher.</div>
                    <div class="row">
                        <?php if ($can_manage) { ?>
                        <div class="col-md-3">
                            <label>Current Teacher <small class="req">*</small></label>
                            <select id="from_staff_id" name="from_staff_id" class="form-control" required>
                                <option value="">Select</option>
                                <?php foreach ($stafflist as $staff) { ?>
                                    <option value="<?php echo $staff['id']; ?>" <?php echo $filters['from_staff_id'] == $staff['id'] ? 'selected' : ''; ?>><?php echo html_escape(trim($staff['name'] . ' ' . $staff['surname'])); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } else { ?>
                            <input id="from_staff_id" type="hidden" name="from_staff_id" value="<?php echo html_escape($filters['from_staff_id']); ?>">
                        <?php } ?>
                        <div class="col-md-2">
                            <label>Current Subject</label>
                            <select id="from_subject_id" name="from_subject_id" class="form-control"><option value="">All Subjects</option></select>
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
                        <div class="col-md-1">
                            <label>&nbsp;</label>
                            <button class="btn btn-primary btn-block"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <?php if ($searched) { ?>
        <form method="post" action="<?php echo site_url('readingperformance/promotion_save'); ?>">
            <?php echo $this->customlib->getCSRF(); ?>
            <input type="hidden" name="from_staff_id" value="<?php echo html_escape($filters['from_staff_id']); ?>">
            <input type="hidden" name="from_subject_id" value="<?php echo html_escape($filters['from_subject_id']); ?>">
            <input type="hidden" name="class_id" value="<?php echo html_escape($filters['class_id']); ?>">
            <input type="hidden" name="section_id" value="<?php echo html_escape($filters['section_id']); ?>">
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title">Selected Student Action</h3>
                    <span class="label label-warning"><?php echo count($students); ?> Current</span>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-2">
                            <label>Action <small class="req">*</small></label>
                            <select id="action_type" name="action_type" class="form-control">
                                <option value="transfer">Transfer Teacher</option>
                                <option value="release">Release Student</option>
                            </select>
                        </div>
                        <div class="col-md-3 transfer-fields">
                            <label>Destination Teacher <small class="req">*</small></label>
                            <select id="to_staff_id" name="to_staff_id" class="form-control">
                                <option value="">Select</option>
                                <?php foreach ($stafflist as $staff) { ?>
                                    <option value="<?php echo $staff['id']; ?>"><?php echo html_escape(trim($staff['name'] . ' ' . $staff['surname'])); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-2 transfer-fields">
                            <label>Destination Subject <small class="req">*</small></label>
                            <select id="to_subject_id" name="to_subject_id" class="form-control"><option value="">Select teacher</option></select>
                        </div>
                        <div class="col-md-2">
                            <label>Transfer / Release Date</label>
                            <input type="date" name="event_date" value="<?php echo html_escape($filters['event_date']); ?>" class="form-control" required>
                        </div>
                    </div>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped rp-table">
                            <thead>
                                <tr>
                                    <th style="width:42px"><input type="checkbox" id="select_all"></th>
                                    <th>Admission No</th>
                                    <th>Student</th>
                                    <th>Class</th>
                                    <th>Section</th>
                                    <th>Current Teacher</th>
                                    <th>Current Subject</th>
                                    <th>Assigned Date</th>
                                    <th>Latest Status</th>
                                    <th style="min-width:240px">Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student) { ?>
                                    <tr>
                                        <td><input type="checkbox" name="assignment_ids[]" value="<?php echo $student['id']; ?>"></td>
                                        <td><?php echo html_escape($student['admission_no']); ?></td>
                                        <td><b><?php echo html_escape(trim($student['firstname'] . ' ' . $student['lastname'])); ?></b></td>
                                        <td><?php echo html_escape($student['class']); ?></td>
                                        <td><?php echo html_escape($student['section']); ?></td>
                                        <td><?php echo html_escape(trim($student['staff_name'] . ' ' . $student['staff_surname'])); ?></td>
                                        <td><?php echo html_escape($student['subject_name']); ?></td>
                                        <td><?php echo date('d-m-Y', strtotime($student['assigned_date'])); ?></td>
                                        <td><?php echo !empty($student['latest_status']) ? '<span class="label label-info">' . html_escape($student['latest_status']) . '</span>' : ''; ?></td>
                                        <td>
                                            <input type="text" name="student_remarks[<?php echo (int) $student['id']; ?>]" class="form-control input-sm" placeholder="Optional individual remark">
                                        </td>
                                    </tr>
                                <?php } ?>
                                <?php if (empty($students)) { ?><tr><td colspan="10" class="text-center text-muted">No current students found.</td></tr><?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="box-footer text-right">
                    <button id="action_button" class="btn btn-warning"><i class="fa fa-exchange"></i> Transfer Selected</button>
                </div>
            </div>
        </form>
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
function loadSubjects(staffId, target, selected, allLabel) {
    var $target = $(target);
    $target.html('<option value="">' + allLabel + '</option>');
    if (!staffId) return;
    $.getJSON('<?php echo site_url('readingperformance/teacher_subjects'); ?>', {staff_id: staffId}, function(rows) {
        var html = '<option value="">' + allLabel + '</option>';
        $.each(rows, function(i, row) {
            html += '<option value="' + row.id + '"' + (String(selected) === String(row.id) ? ' selected' : '') + '>' + row.name + '</option>';
        });
        $target.html(html);
    });
}
function updateActionFields() {
    var transfer = $('#action_type').val() === 'transfer';
    $('.transfer-fields').toggle(transfer);
    $('#to_staff_id,#to_subject_id').prop('required', transfer);
    $('#action_button').attr('class', transfer ? 'btn btn-warning' : 'btn btn-danger')
        .html(transfer ? '<i class="fa fa-exchange"></i> Transfer Selected' : '<i class="fa fa-unlink"></i> Release Selected');
}
$(function() {
    loadSections($('#class_id').val(), '<?php echo html_escape($filters['section_id']); ?>');
    loadSubjects($('#from_staff_id').val(), '#from_subject_id', '<?php echo html_escape($filters['from_subject_id']); ?>', 'All Subjects');
    $('#class_id').on('change', function(){ loadSections(this.value, ''); });
    $('#from_staff_id').on('change', function(){ loadSubjects(this.value, '#from_subject_id', '', 'All Subjects'); });
    $('#to_staff_id').on('change', function(){ loadSubjects(this.value, '#to_subject_id', '', 'Select'); });
    $('#action_type').on('change', updateActionFields);
    $('#select_all').on('change', function(){ $('input[name="assignment_ids[]"]').prop('checked', this.checked); });
    updateActionFields();
});
</script>
