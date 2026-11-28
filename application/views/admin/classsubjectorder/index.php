<div class="content-wrapper">
    <section class="content-header"><h1><i class="fa fa-sort-numeric-asc"></i> Class Subject Order</h1></section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>
        <?php if ($page_error !== '') { ?><div class="alert alert-danger"><?php echo html_escape($page_error); ?></div><?php } ?>
        <?php if (!$order_ready) { ?><div class="alert alert-warning">Run the latest exam subject order migration before using this page.</div><?php } ?>
        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">Select Class &amp; Section</h3></div>
            <form method="get" action="<?php echo site_url('admin/classsubjectorder'); ?>">
                <div class="box-body"><div class="row">
                    <div class="col-sm-5"><div class="form-group"><label>Class</label><small class="req"> *</small><select class="form-control" id="subject_order_class" name="class_id" required><option value="">Select</option><?php foreach ($classlist as $class) { ?><option value="<?php echo (int) $class['id']; ?>" <?php echo (int) $class_id === (int) $class['id'] ? 'selected' : ''; ?>><?php echo html_escape($class['class']); ?></option><?php } ?></select></div></div>
                    <div class="col-sm-5"><div class="form-group"><label>Section</label><small class="req"> *</small><select class="form-control" id="subject_order_section" name="section_id" required><option value="">Select</option><?php foreach ($sectionlist as $section) { ?><option value="<?php echo (int) $section['section_id']; ?>" <?php echo (int) $section_id === (int) $section['section_id'] ? 'selected' : ''; ?>><?php echo html_escape($section['section']); ?></option><?php } ?></select></div></div>
                    <div class="col-sm-2"><div class="form-group"><label>&nbsp;</label><button class="btn btn-info btn-block"><i class="fa fa-search"></i> Load</button></div></div>
                </div></div>
            </form>
        </div>

        <?php if ($class_id > 0 && $section_id > 0) { ?>
        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">Subject Sequence</h3></div>
            <form method="post" action="<?php echo site_url('admin/classsubjectorder'); ?>">
                <?php echo $this->customlib->getCSRF(); ?>
                <input type="hidden" name="class_id" value="<?php echo (int) $class_id; ?>">
                <input type="hidden" name="section_id" value="<?php echo (int) $section_id; ?>">
                <div class="box-body table-responsive">
                    <table class="table table-bordered table-striped subject-order-table">
                        <thead><tr><th class="order-column">Order</th><th>Subject</th><th>Code</th><th class="action-column">Move</th></tr></thead>
                        <tbody id="subjectOrderRows">
                        <?php if (empty($subjects)) { ?><tr class="empty-row"><td colspan="4" class="text-center text-muted">No subjects are assigned to this class and section.</td></tr><?php } ?>
                        <?php foreach ($subjects as $subject) { ?><tr data-subject-id="<?php echo (int) $subject['subject_id']; ?>">
                            <td><strong class="order-label"><?php echo (int) $subject['display_order']; ?></strong><input class="order-value" type="hidden" name="orders[<?php echo (int) $subject['subject_id']; ?>]" value="<?php echo (int) $subject['display_order']; ?>"></td>
                            <td><strong><?php echo html_escape($subject['subject_name']); ?></strong></td>
                            <td><?php echo html_escape($subject['subject_code']); ?></td>
                            <td><button type="button" class="btn btn-default btn-xs move-up" title="Move up"><i class="fa fa-arrow-up"></i></button> <button type="button" class="btn btn-default btn-xs move-down" title="Move down"><i class="fa fa-arrow-down"></i></button></td>
                        </tr><?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php if (!empty($subjects)) { ?><div class="box-footer"><button class="btn btn-primary pull-right" name="save_order" value="1"><i class="fa fa-save"></i> Save Order</button></div><?php } ?>
            </form>
        </div>
        <?php } ?>
    </section>
</div>
<style>.subject-order-table{max-width:900px}.subject-order-table td{vertical-align:middle!important}.order-column{width:90px}.action-column{width:110px}.order-label{display:inline-block;min-width:32px;text-align:center}</style>
<script>
(function(){
    function refreshOrder(){ $('#subjectOrderRows tr[data-subject-id]').each(function(index){ $(this).find('.order-label').text(index+1); $(this).find('.order-value').val(index+1); }); }
    $('#subjectOrderRows').on('click','.move-up',function(){var row=$(this).closest('tr');var previous=row.prev('tr[data-subject-id]');if(previous.length){row.insertBefore(previous);refreshOrder();}});
    $('#subjectOrderRows').on('click','.move-down',function(){var row=$(this).closest('tr');var next=row.next('tr[data-subject-id]');if(next.length){row.insertAfter(next);refreshOrder();}});
    $('#subject_order_class').on('change',function(){var classId=$(this).val();var section=$('#subject_order_section');section.html('<option value="">Select</option>');if(!classId){return;}$.getJSON('<?php echo base_url('sections/getByClass'); ?>',{class_id:classId},function(rows){$.each(rows,function(_,row){section.append($('<option>',{value:row.section_id,text:row.section}));});});});
}());
</script>
