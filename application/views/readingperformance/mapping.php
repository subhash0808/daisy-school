<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-link"></i> Reading Performance <small>Teacher &amp; Subject Setup</small></h1>
    </section>
    <section class="content">
        <?php if ($this->session->flashdata('msg')) { echo $this->session->flashdata('msg'); } ?>
        <div class="row">
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?php echo !empty($edit) ? 'Edit Mapping' : 'Add Mapping'; ?></h3>
                    </div>
                    <form method="post" action="<?php echo site_url('readingperformance/mapping_save'); ?>">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <div class="box-body">
                            <div class="form-group">
                                <label>Teacher</label>
                                <select id="mapping_staff_id" name="staff_id" class="form-control" required>
                                    <option value="">Select</option>
                                    <?php foreach ($stafflist as $staff) { ?>
                                        <?php $staff_name = trim($staff['name'] . ' ' . $staff['surname']); ?>
                                        <option value="<?php echo $staff['id']; ?>" <?php echo (!empty($edit['staff_id']) && $edit['staff_id'] == $staff['id']) ? 'selected' : ''; ?>><?php echo html_escape($staff_name); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Subjects <small class="req">*</small></label>
                                <div class="well well-sm" style="max-height:260px;overflow-y:auto;margin-bottom:7px">
                                    <?php foreach ($subjectlist as $subject) { ?>
                                        <div class="checkbox" style="margin:6px 0">
                                            <label>
                                                <input class="mapping-subject" type="checkbox" name="subject_ids[]" value="<?php echo $subject['id']; ?>">
                                                <?php echo html_escape($subject['name']); ?>
                                                <?php if (!empty($subject['code'])) { ?><span class="text-muted">(<?php echo html_escape($subject['code']); ?>)</span><?php } ?>
                                            </label>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <p class="help-block">Select all subjects associated with this teacher, then save once.</p>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button>
                            <a href="<?php echo site_url('readingperformance/mapping'); ?>" class="btn btn-default">Clear</a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-8">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Associated Subjects</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered table-hover example">
                            <thead>
                                <tr>
                                    <th>Teacher</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mappings as $row) { ?>
                                    <tr>
                                        <td><?php echo html_escape(trim($row['name'] . ' ' . $row['surname'])); ?></td>
                                        <td><?php echo html_escape($row['subject_name']); ?></td>
                                        <td><?php echo $row['is_active'] ? '<span class="label label-success">Active</span>' : '<span class="label label-default">Inactive</span>'; ?></td>
                                        <td class="text-right">
                                            <a class="btn btn-default btn-xs" href="<?php echo site_url('readingperformance/mapping?edit=' . $row['id']); ?>" title="Edit teacher subjects"><i class="fa fa-pencil"></i> Edit</a>
                                            <?php if ($row['is_active']) { ?>
                                                <a class="btn btn-default btn-xs" href="<?php echo site_url('readingperformance/mapping_toggle/' . $row['id']); ?>" onclick="return confirm('Deactivate this mapping?');"><i class="fa fa-ban"></i> Deactivate</a>
                                            <?php } else { ?>
                                                <a class="btn btn-success btn-xs" href="<?php echo site_url('readingperformance/mapping_toggle/' . $row['id']); ?>" onclick="return confirm('Activate this mapping?');"><i class="fa fa-check"></i> Activate</a>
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
<script>
function loadMappedSubjects(staffId) {
    $('.mapping-subject').prop('checked', false);
    if (!staffId) return;
    $.getJSON('<?php echo site_url('readingperformance/teacher_subjects'); ?>', {staff_id: staffId}, function(rows) {
        $.each(rows, function(i, row) {
            $('.mapping-subject[value="' + row.id + '"]').prop('checked', true);
        });
    });
}
$(function() {
    $('#mapping_staff_id').on('change', function() {
        loadMappedSubjects(this.value);
    });
    if ($('#mapping_staff_id').val()) {
        loadMappedSubjects($('#mapping_staff_id').val());
    }
});
</script>
