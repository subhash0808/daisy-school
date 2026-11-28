<?php
$rules = array_merge(array(
    'periodic_weight' => 10,
    'notebook_weight' => 20,
    'annual_weight' => 60,
    'enrichment_weight' => 10,
    'pass_percentage' => 33,
    'supplementary_max_subjects' => 2,
    'division_first_min' => 60,
    'division_second_min' => 45,
    'division_third_min' => 33,
), (array) $result_settings);
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-map-o"></i> <?php echo $this->lang->line('examinations'); ?></h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-sliders"></i> Result Rules</h3>
                    </div>
                    <form method="post" action="<?php echo site_url('admin/examresult/rules'); ?>">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <div class="box-body">
                            <?php echo $this->session->flashdata('msg'); ?>
                            <?php if (!empty($rules_error)) { ?><div class="alert alert-danger"><?php echo html_escape($rules_error); ?></div><?php } ?>
                            <?php if (validation_errors()) { ?><div class="alert alert-danger"><?php echo validation_errors(); ?></div><?php } ?>

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('session'); ?><small class="req"> *</small></label>
                                        <select name="session_id" class="form-control" required>
                                            <?php foreach ($sessionlist as $session) { ?>
                                                <option value="<?php echo (int) $session['id']; ?>" <?php echo (int) $session_id === (int) $session['id'] ? 'selected' : ''; ?>><?php echo html_escape($session['session']); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('class'); ?> <small>(all classes if blank)</small></label>
                                        <select name="class_id" id="rules_class_id" class="form-control">
                                            <option value="0">All Classes</option>
                                            <?php foreach ($classlist as $class) { ?>
                                                <option value="<?php echo (int) $class['id']; ?>" <?php echo (int) $class_id === (int) $class['id'] ? 'selected' : ''; ?>><?php echo html_escape($class['class']); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('section'); ?> <small>(all sections if blank)</small></label>
                                        <select name="section_id" id="rules_section_id" class="form-control">
                                            <option value="0">All Sections</option>
                                            <?php foreach ($sectionlist as $section) { ?>
                                                <option value="<?php echo (int) $section['section_id']; ?>" <?php echo (int) $section_id === (int) $section['section_id'] ? 'selected' : ''; ?>><?php echo html_escape($section['section']); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <h4>CCE Component Weightage</h4>
                            <div class="row">
                                <?php foreach (array('periodic_weight' => 'Periodic', 'notebook_weight' => 'Notebook', 'annual_weight' => 'Annual', 'enrichment_weight' => 'Enrichment') as $field => $label) { ?>
                                    <div class="col-sm-3"><div class="form-group"><label><?php echo $label; ?> (%)</label><input type="number" min="0" max="100" step="0.01" class="form-control cce-weight" name="<?php echo $field; ?>" value="<?php echo html_escape($rules[$field]); ?>" required></div></div>
                                <?php } ?>
                            </div>
                            <div class="alert alert-info">Total weight: <strong id="weightTotal">100.00</strong>%</div>

                            <h4>Pass, Supplementary and Division</h4>
                            <div class="row">
                                <div class="col-sm-2"><div class="form-group"><label>Pass (%)</label><input type="number" min="1" max="100" step="0.01" class="form-control" name="pass_percentage" value="<?php echo html_escape($rules['pass_percentage']); ?>" required></div></div>
                                <div class="col-sm-3"><div class="form-group"><label>Supplementary up to subjects</label><input type="number" min="0" step="1" class="form-control" name="supplementary_max_subjects" value="<?php echo (int) $rules['supplementary_max_subjects']; ?>" required></div></div>
                                <div class="col-sm-2"><div class="form-group"><label>First Division (%)</label><input type="number" min="1" max="100" step="0.01" class="form-control" name="division_first_min" value="<?php echo html_escape($rules['division_first_min']); ?>" required></div></div>
                                <div class="col-sm-2"><div class="form-group"><label>Second Division (%)</label><input type="number" min="1" max="100" step="0.01" class="form-control" name="division_second_min" value="<?php echo html_escape($rules['division_second_min']); ?>" required></div></div>
                                <div class="col-sm-2"><div class="form-group"><label>Third Division (%)</label><input type="number" min="1" max="100" step="0.01" class="form-control" name="division_third_min" value="<?php echo html_escape($rules['division_third_min']); ?>" required></div></div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <?php if ($this->rbac->hasPrivilege('exam_result_rules', 'can_add') || $this->rbac->hasPrivilege('exam_result_rules', 'can_edit')) { ?>
                                <button type="submit" name="save_rules" value="1" class="btn btn-primary pull-right"><i class="fa fa-save"></i> <?php echo $this->lang->line('save'); ?></button>
                            <?php } ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<script>
    function updateWeightTotal() {
        var total = 0;
        $('.cce-weight').each(function () { total += parseFloat($(this).val()) || 0; });
        $('#weightTotal').text(total.toFixed(2)).toggleClass('text-danger', Math.abs(total - 100) > 0.001);
    }
    $(document).on('input', '.cce-weight', updateWeightTotal);
    $(document).on('change', '#rules_class_id', function () {
        var classId = $(this).val();
        var section = $('#rules_section_id').html('<option value="0">All Sections</option>');
        if (classId == 0) { return; }
        $.getJSON('<?php echo site_url('sections/getByClass'); ?>', {class_id: classId}, function (rows) {
            $.each(rows, function (_, row) { section.append($('<option>', {value: row.section_id, text: row.section})); });
        });
    });
    updateWeightTotal();
</script>
