<div class="content-wrapper">
    <section class="content-header"><h1><i class="fa fa-check-square-o"></i> Student Grade Entry</h1></section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>
        <?php if ($page_error !== '') { ?><div class="alert alert-danger"><?php echo $page_error; ?></div><?php } ?>
        <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title"><?php echo $this->lang->line('select_criteria'); ?></h3></div><div class="box-body">
            <?php $show_exam = true; $form_action = site_url('admin/examworkspace/grades'); $filter_button = 'Load Subjects'; include APPPATH . 'views/admin/examworkspace/_filter.php'; ?>
        </div></div>
        <?php if (!empty($filters_complete)) { ?>
        <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Grade Matrix</h3></div><form method="post"><?php echo $this->customlib->getCSRF(); ?><div class="box-body table-responsive">
            <?php foreach (array('session_id','exam_group_id','exam_id','class_id','section_id','stream_id') as $field) { ?><input type="hidden" name="<?php echo $field; ?>" value="<?php echo (int) $$field; ?>"><?php } ?>
            <?php if (empty($configs)) { ?><div class="alert alert-info">No elective or grade-only subject is configured for this exam and class.</div><?php } elseif (empty($students)) { ?><div class="alert alert-info">No active students found.</div><?php } else { ?>
            <table class="table table-bordered table-striped grade-grid"><thead><tr><th class="grade-student">Student</th><?php foreach ($configs as $config) { ?><th><?php echo html_escape($config['subject_name']); ?><small><?php echo html_escape($config['subject_code']); ?></small></th><?php } ?></tr></thead><tbody><?php foreach ($students as $student) { ?><tr><td><strong><?php echo html_escape($student['student_name']); ?></strong><small><?php echo html_escape($student['admission_no']); ?> / <?php echo html_escape($student['roll_no']); ?></small></td><?php foreach ($configs as $config) { $saved = isset($grades[(int)$student['student_session_id']][(int)$config['exam_subject_id']]) ? $grades[(int)$student['student_session_id']][(int)$config['exam_subject_id']] : array(); $saved_note = isset($saved['note']) ? $saved['note'] : ''; $remark_name = 'grades[' . (int)$student['student_session_id'] . '][' . (int)$config['exam_subject_id'] . '][remark]'; ?><td><input type="text" maxlength="10" class="form-control text-center" name="grades[<?php echo (int)$student['student_session_id']; ?>][<?php echo (int)$config['exam_subject_id']; ?>][grade]" value="<?php echo html_escape(isset($saved['grade_value']) ? $saved['grade_value'] : ''); ?>" placeholder="-"><input type="text" class="form-control input-sm grade-remark" data-field-name="<?php echo html_escape($remark_name); ?>" <?php echo $saved_note !== '' ? 'name="' . html_escape($remark_name) . '"' : ''; ?> value="<?php echo html_escape($saved_note); ?>" placeholder="Remark"></td><?php } ?></tr><?php } ?></tbody></table>
            <?php } ?>
        </div><?php if (!empty($configs) && !empty($students)) { ?><div class="box-footer"><button name="save_grades" value="1" class="btn btn-primary pull-right"><i class="fa fa-save"></i> Save Grades</button></div><?php } ?></form></div>
        <?php } ?>
    </section>
</div>
<style>.grade-grid th,.grade-grid td{vertical-align:middle!important;min-width:130px}.grade-grid .grade-student{min-width:220px}.grade-grid small{display:block;color:#75808c;font-weight:400}.grade-grid td .input-sm{margin-top:5px}</style>
<script>
$(document).on('input', '.grade-remark', function(){ if ($.trim(this.value) === '') { $(this).removeAttr('name'); } else { $(this).attr('name', $(this).data('field-name')); } });
</script>
