<?php
$selected_class_ids = isset($class_group['class_ids']) ? $class_group['class_ids'] : array();
$weightage_exams = isset($weightage_configuration['exams']) ? $weightage_configuration['exams'] : array();
$saved_weightages = isset($weightage_configuration['weightages']) ? $weightage_configuration['weightages'] : array();
$has_saved_weightage = !empty($weightage_configuration['is_saved']);
$calculation_mode = isset($weightage_configuration['calculation_mode']) && $weightage_configuration['calculation_mode'] === 'marks'
    ? 'marks' : 'percentage';
?>
<div class="content-wrapper">
    <section class="content-header"><h1><i class="fa fa-balance-scale"></i> CCE Weightage</h1></section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>
        <?php if ($page_error !== '') { ?><div class="alert alert-danger"><?php echo html_escape($page_error); ?></div><?php } ?>

        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">1. Class Group</h3></div>
            <div class="box-body">
                <form method="get" class="row cce-selector-form">
                    <div class="col-sm-4"><div class="form-group"><label><?php echo $this->lang->line('session'); ?></label><select name="session_id" class="form-control" onchange="this.form.submit()"><?php foreach ($sessionlist as $session) { ?><option value="<?php echo (int) $session['id']; ?>" <?php echo (int) $session_id === (int) $session['id'] ? 'selected' : ''; ?>><?php echo html_escape($session['session']); ?></option><?php } ?></select></div></div>
                    <div class="col-sm-5"><div class="form-group"><label>Select Class Group</label><select name="class_group_id" class="form-control" onchange="this.form.submit()"><option value="0">New Class Group</option><?php foreach ($class_groups as $group) { ?><option value="<?php echo (int) $group['id']; ?>" <?php echo (int) $group['id'] === (int) $class_group_id ? 'selected' : ''; ?>><?php echo html_escape($group['name']); ?><?php echo empty($group['class_names']) ? '' : ' (' . html_escape(implode(', ', $group['class_names'])) . ')'; ?></option><?php } ?></select></div></div>
                    <?php if ((int) $exam_group_id > 0) { ?><input type="hidden" name="exam_group_id" value="<?php echo (int) $exam_group_id; ?>"><?php } ?>
                </form>
                <form method="post" id="cceClassGroupForm">
                    <?php echo $this->customlib->getCSRF(); ?>
                    <input type="hidden" name="session_id" value="<?php echo (int) $session_id; ?>">
                    <input type="hidden" name="class_group_id" value="<?php echo (int) $class_group_id; ?>">
                    <div class="row">
                        <div class="col-sm-4"><div class="form-group"><label>Class Group Name<small class="req"> *</small></label><input type="text" name="group_name" class="form-control" value="<?php echo html_escape(isset($class_group['name']) ? $class_group['name'] : ''); ?>" placeholder="Example: Nursery-UKG" required></div></div>
                        <div class="col-sm-8"><div class="form-group"><label>Classes<small class="req"> *</small></label><div class="cce-class-checks"><?php foreach ($classlist as $class) { ?><label class="checkbox-inline"><input type="checkbox" name="class_ids[]" value="<?php echo (int) $class['id']; ?>" <?php echo in_array((int) $class['id'], $selected_class_ids, true) ? 'checked' : ''; ?>> <?php echo html_escape($class['class']); ?></label><?php } ?></div></div></div>
                    </div>
                    <button type="submit" name="save_class_group" value="1" class="btn btn-primary"><i class="fa fa-save"></i> Save Class Group</button>
                </form>
            </div>
        </div>

        <div class="box box-success">
            <div class="box-header with-border"><h3 class="box-title">2. Exam Weightage</h3></div>
            <div class="box-body">
                <?php if ((int) $class_group_id <= 0) { ?>
                    <div class="alert alert-info">First save a class group, then select it here to set exam weightage.</div>
                <?php } else { ?>
                    <form method="get" class="row cce-selector-form">
                        <input type="hidden" name="session_id" value="<?php echo (int) $session_id; ?>">
                        <input type="hidden" name="class_group_id" value="<?php echo (int) $class_group_id; ?>">
                        <div class="col-sm-6"><div class="form-group"><label>Class Group</label><input type="text" class="form-control" value="<?php echo html_escape($class_group['name']); ?>" readonly></div></div>
                        <div class="col-sm-6"><div class="form-group"><label>Exam Group<small class="req"> *</small></label><select name="exam_group_id" class="form-control" onchange="this.form.submit()"><option value="0">Select Exam Group</option><?php foreach ($examgrouplist as $exam_group) { ?><option value="<?php echo (int) $exam_group['id']; ?>" <?php echo (int) $exam_group_id === (int) $exam_group['id'] ? 'selected' : ''; ?>><?php echo html_escape($exam_group['name']); ?></option><?php } ?></select></div></div>
                    </form>
                    <?php if ((int) $exam_group_id > 0) { ?>
                        <?php if ($has_saved_weightage) { ?><div class="alert alert-success">Saved mapping is shown below. Use Reset only when you want to select exams again.</div><?php } ?>
                        <?php if (empty($weightage_exams)) { ?><div class="alert alert-warning">No exams are available in this exam group for the selected session.</div><?php } else { ?>
                            <form method="post" id="cceWeightageForm">
                                <?php echo $this->customlib->getCSRF(); ?>
                                <input type="hidden" name="session_id" value="<?php echo (int) $session_id; ?>">
                                <input type="hidden" name="class_group_id" value="<?php echo (int) $class_group_id; ?>">
                                <input type="hidden" name="exam_group_id" value="<?php echo (int) $exam_group_id; ?>">
                                <div class="row"><div class="col-sm-6"><div class="form-group"><label>Calculation Mode</label><select name="calculation_mode" id="cceCalculationMode" class="form-control"><option value="percentage" <?php echo $calculation_mode === 'percentage' ? 'selected' : ''; ?>>Percentage Weightage (total must be 100)</option><option value="marks" <?php echo $calculation_mode === 'marks' ? 'selected' : ''; ?>>Actual Marks Contribution (school-defined total)</option></select></div></div><div class="col-sm-6"><div id="cceModeHelp" class="alert alert-info cce-mode-help"></div></div></div>
                                <div class="table-responsive"><table class="table table-bordered table-hover"><thead><tr><th>Exam</th><th id="cceValueHeading" style="width:260px">Weightage (%)</th></tr></thead><tbody><?php foreach ($weightage_exams as $exam) { $exam_id = (int) $exam['id']; ?><tr><td><strong><?php echo html_escape($exam['exam']); ?></strong></td><td><input type="number" min="0" max="1000" step="0.01" class="form-control cce-weight" name="weightages[<?php echo $exam_id; ?>]" value="<?php echo html_escape(isset($saved_weightages[$exam_id]) ? $saved_weightages[$exam_id] : 0); ?>"></td></tr><?php } ?></tbody><tfoot><tr><th class="text-right">Final Maximum</th><th id="cceTotal">0.00</th></tr></tfoot></table></div>
                                <button type="submit" name="save_weightage" value="1" class="btn btn-success"><i class="fa fa-save"></i> Save Weightage</button>
                                <?php if ($has_saved_weightage) { ?><button type="submit" name="reset_weightage" value="1" class="btn btn-default" onclick="return confirm('Reset this saved exam weightage?');"><i class="fa fa-refresh"></i> Reset</button><?php } ?>
                            </form>
                        <?php } ?>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </section>
</div>
<style>
.cce-selector-form { margin-bottom: 5px; }
.cce-class-checks { display:flex; flex-wrap:wrap; gap:8px 18px; padding:9px 10px; border:1px solid #d2d6de; min-height:40px; }
.cce-class-checks .checkbox-inline { margin:0; min-width:78px; }
.cce-mode-help { margin:24px 0 0; padding:8px 12px; min-height:34px; }
</style>
<script>
function refreshCceTotal(){
    var mode=$('#cceCalculationMode').val()||'percentage',total=0;
    $('.cce-weight').each(function(){total+=parseFloat(this.value)||0;});
    var valid=mode==='marks'?total>0:Math.abs(total-100)<.001;
    $('#cceTotal').text(total.toFixed(2)+(mode==='percentage'?'%':' marks')).toggleClass('text-danger',!valid).toggleClass('text-success',valid);
    $('#cceValueHeading').text(mode==='percentage'?'Weightage (%)':'Result Marks Contribution');
    $('#cceModeHelp').text(mode==='percentage'?'Existing method: all exam weightages together must total 100.':'Use each exam\'s result contribution, for example 10 + 5 + 5 + 80 + 10 + 5 + 5 + 80 = 200.');
}
$(document).on('input','.cce-weight',refreshCceTotal);
$(document).on('change','#cceCalculationMode',refreshCceTotal);
refreshCceTotal();
</script>
