<?php
$roster_status = isset($roster['status_name']) ? $roster['status_name'] : 'draft';
$is_editable = in_array($roster_status, array('draft', 'schedule_ready'), true);
$status_labels = array(
    'draft' => 'Draft - live active roster',
    'schedule_ready' => 'Schedule ready',
    'marks_entry_open' => 'Marks entry open - roster fixed',
    'locked' => 'Locked',
    'published' => 'Published',
);
?>
<div class="alert alert-info" style="margin-bottom:12px;">
    <strong>Students: <?php echo (int) $roster['eligible_count']; ?> Active</strong>
    &nbsp;|&nbsp; Excluded: <?php echo (int) $roster['excluded_count']; ?>
    &nbsp;|&nbsp; <?php echo html_escape(isset($status_labels[$roster_status]) ? $status_labels[$roster_status] : $roster_status); ?>
</div>

<?php if (in_array($roster_status, array('marks_entry_open', 'locked', 'published'), true)) { ?>
    <div class="alert alert-warning">Marks entry has started, so this roster is fixed. Sync only adds newly active eligible students and never changes saved marks.</div>
<?php } ?>

<form method="post" action="<?php echo site_url('admin/examgroup/saverosterexclusions'); ?>" class="exam-roster-form">
    <input type="hidden" name="exam_id" value="<?php echo (int) $exam_id; ?>">
    <input type="hidden" name="class_id" value="<?php echo (int) $class_id; ?>">
    <input type="hidden" name="section_id" value="<?php echo (int) $section_id; ?>">
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Roll No.</th>
                    <th>Admission No.</th>
                    <th>Student</th>
                    <th>Stream</th>
                    <th>Father Name</th>
                    <th style="width:100px;">Exclude</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roster['students'] as $student) { ?>
                    <tr>
                        <td><?php echo (int) $student['roll_no'] > 0 ? html_escape($student['roll_no']) : 'Not assigned'; ?></td>
                        <td><?php echo html_escape($student['admission_no']); ?></td>
                        <td><?php echo html_escape(trim($student['firstname'] . ' ' . $student['lastname'])); ?></td>
                        <td><?php echo html_escape(!empty($student['stream_name']) ? $student['stream_name'] : '-'); ?></td>
                        <td><?php echo html_escape($student['father_name']); ?></td>
                        <td class="text-center">
                            <input type="checkbox" class="roster-exclude" name="excluded_student_session_id[]" value="<?php echo (int) $student['student_session_id']; ?>" <?php echo !empty($student['is_excluded']) ? 'checked' : ''; ?> <?php echo !$is_editable ? 'disabled' : ''; ?>>
                        </td>
                        <td>
                            <input type="text" class="form-control input-sm roster-reason" name="exclusion_reason[<?php echo (int) $student['student_session_id']; ?>]" maxlength="255" value="<?php echo html_escape($student['exclusion_reason']); ?>" placeholder="Required only when excluded" <?php echo !$is_editable ? 'disabled' : ''; ?>>
                        </td>
                    </tr>
                <?php } ?>
                <?php if (empty($roster['students'])) { ?>
                    <tr><td colspan="7" class="text-center text-muted">No active student_session records found for this class and section.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <div class="clearfix">
        <?php if ($this->rbac->hasPrivilege('exam_assign_view_student', 'can_edit')) { ?>
            <?php if (!in_array($roster_status, array('locked', 'published'), true)) { ?>
                <button type="button" class="btn btn-default btn-sm sync-exam-roster pull-left" data-exam-id="<?php echo (int) $exam_id; ?>" data-class-id="<?php echo (int) $class_id; ?>" data-section-id="<?php echo (int) $section_id; ?>"><i class="fa fa-refresh"></i> Sync New Active Students</button>
            <?php } ?>
            <?php if ($is_editable) { ?>
                <button type="submit" class="btn btn-primary btn-sm pull-right">Save Review / Exclude</button>
            <?php } ?>
            <?php if ($roster_status === 'marks_entry_open') { ?>
                <button type="button" class="btn btn-warning btn-sm pull-right roster-lifecycle" data-target-status="locked" data-exam-id="<?php echo (int) $exam_id; ?>" data-class-id="<?php echo (int) $class_id; ?>" data-section-id="<?php echo (int) $section_id; ?>">Lock Roster</button>
            <?php } elseif ($roster_status === 'locked') { ?>
                <button type="button" class="btn btn-success btn-sm pull-right roster-lifecycle" data-target-status="published" data-exam-id="<?php echo (int) $exam_id; ?>" data-class-id="<?php echo (int) $class_id; ?>" data-section-id="<?php echo (int) $section_id; ?>">Mark Published</button>
            <?php } ?>
        <?php } ?>
    </div>
</form>
