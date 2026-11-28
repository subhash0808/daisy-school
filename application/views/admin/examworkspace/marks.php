<div class="content-wrapper">
    <section class="content-header"><h1><i class="fa fa-pencil-square-o"></i> Student Marks Entry</h1></section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>
        <?php if ($page_error !== '') { ?><div class="alert alert-danger"><?php echo html_escape($page_error); ?></div><?php } ?>
        <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title"><?php echo $this->lang->line('select_criteria'); ?></h3></div><div class="box-body">
            <?php $show_exam=true;$form_action=site_url('admin/examworkspace/marks');$filter_button='Get Subjects';include APPPATH.'views/admin/examworkspace/_filter.php'; ?>
        </div></div>
        <?php if (!empty($filters_complete)) { ?>
        <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Marks Matrix</h3></div><form method="post" id="marksMatrixForm"><?php echo $this->customlib->getCSRF(); ?><div class="box-body marks-grid-wrap">
            <?php foreach(array('session_id','exam_group_id','exam_id','class_id','section_id','stream_id') as $field){ ?><input type="hidden" name="<?php echo $field; ?>" value="<?php echo (int)$$field; ?>"><?php } ?>
            <?php if(empty($configs)){ ?><div class="alert alert-info">No numeric subject configuration exists for this exam and class.</div><?php } elseif(empty($students)){ ?><div class="alert alert-info">No active students found.</div><?php } else { ?>
            <table class="table table-bordered marks-grid"><thead><tr><th class="identity">Admission</th><th class="identity">Roll</th><th class="student-name">Student</th><?php foreach($configs as $config){$theory_max=(float)$config['theory_max_marks'];$practical_max=(float)$config['practical_max_marks'];if($theory_max<=0&&$practical_max<=0)$theory_max=(float)$config['max_marks'];?><th><strong><?php echo html_escape($config['subject_name']); ?></strong><small>Theory <?php echo number_format($theory_max,0); ?><?php echo $practical_max>0?' + Practical '.number_format($practical_max,0):''; ?></small></th><?php } ?></tr></thead><tbody>
            <?php foreach($students as $student){$sid=(int)$student['student_session_id'];?><tr><td><?php echo html_escape($student['admission_no']); ?></td><td><?php echo html_escape($student['roll_no']); ?></td><td><strong><?php echo html_escape($student['student_name']); ?></strong></td><?php foreach($configs as $config){$cid=(int)$config['exam_subject_id'];$saved=isset($saved_marks[$sid][$cid])?$saved_marks[$sid][$cid]:array();$attendance=isset($saved['attendence'])?strtolower($saved['attendence']):'present';$theory_max=(float)$config['theory_max_marks'];$practical_max=(float)$config['practical_max_marks'];if($theory_max<=0&&$practical_max<=0)$theory_max=(float)$config['max_marks'];$theory=isset($saved['theory_marks'])&&$saved['theory_marks']!==null?$saved['theory_marks']:(isset($saved['get_marks'])?$saved['get_marks']:'');?><td class="mark-cell"><select class="form-control input-sm attendance-select" name="marks[<?php echo $sid; ?>][<?php echo $cid; ?>][attendance]"><option value="present" <?php echo $attendance!=='absent'?'selected':''; ?>>Present</option><option value="absent" <?php echo $attendance==='absent'?'selected':''; ?>>ABS</option></select><div class="mark-inputs"><input type="number" min="0" max="<?php echo $theory_max; ?>" step="0.01" class="form-control input-sm numeric-mark theory-mark" name="marks[<?php echo $sid; ?>][<?php echo $cid; ?>][theory]" value="<?php echo html_escape($theory); ?>" placeholder="Th" <?php echo $attendance==='absent'?'disabled':''; ?>><?php if($practical_max>0){ ?><input type="number" min="0" max="<?php echo $practical_max; ?>" step="0.01" class="form-control input-sm numeric-mark" name="marks[<?php echo $sid; ?>][<?php echo $cid; ?>][practical]" value="<?php echo html_escape(isset($saved['practical_marks'])?$saved['practical_marks']:''); ?>" placeholder="Pr" <?php echo $attendance==='absent'?'disabled':''; ?>><?php } ?></div></td><?php } ?></tr><?php } ?>
            </tbody></table><?php } ?>
        </div><?php if(!empty($configs)&&!empty($students)){ ?><div class="box-footer"><button name="save_marks" value="1" class="btn btn-primary pull-right"><i class="fa fa-save"></i> Save Marks</button></div><?php } ?></form></div>
        <?php } ?>
    </section>
</div>
<style>.marks-grid-wrap{overflow:auto;max-height:70vh}.marks-grid{min-width:max-content}.marks-grid th,.marks-grid td{vertical-align:middle!important}.marks-grid th{background:#f1f4f8}.marks-grid th small{display:block;color:#748094;font-weight:400}.marks-grid .identity{min-width:85px}.marks-grid .student-name{min-width:190px}.mark-cell{min-width:155px}.mark-inputs{display:grid;grid-template-columns:repeat(2,minmax(58px,1fr));gap:5px;margin-top:5px}.numeric-mark.mark-invalid{border-color:#dd4b39;background:#fff6f5}</style>
<script>
function validateObtainedMarks(input) {
    var value = $.trim(input.value);
    var maximum = parseFloat(input.getAttribute('max'));
    var minimum = parseFloat(input.getAttribute('min'));
    input.setCustomValidity('');
    $(input).removeClass('mark-invalid');

    if (input.disabled || value === '') {
        return true;
    }

    var obtained = Number(value);
    if (!Number.isFinite(obtained)) {
        input.setCustomValidity('Enter valid obtained marks.');
    } else if (!Number.isNaN(maximum) && obtained > maximum) {
        input.setCustomValidity('Obtained marks cannot be more than ' + maximum + '.');
    } else if (!Number.isNaN(minimum) && obtained < minimum) {
        input.setCustomValidity('Obtained marks cannot be less than ' + minimum + '.');
    }

    if (!input.checkValidity()) {
        $(input).addClass('mark-invalid');
        return false;
    }
    return true;
}

$(document).on('input change', '.numeric-mark', function () {
    validateObtainedMarks(this);
});

$(document).on('change', '.attendance-select', function () {
    var disabled = this.value === 'absent';
    $(this).closest('.mark-cell').find('.numeric-mark').prop('disabled', disabled).each(function () {
        validateObtainedMarks(this);
    });
});

$('#marksMatrixForm').on('submit', function (event) {
    var firstInvalid = null;
    $(this).find('.numeric-mark:not(:disabled)').each(function () {
        if (!validateObtainedMarks(this) && firstInvalid === null) {
            firstInvalid = this;
        }
    });
    if (firstInvalid !== null) {
        event.preventDefault();
        firstInvalid.focus();
        firstInvalid.reportValidity();
    }
});
</script>
