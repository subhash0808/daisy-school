<div class="content-wrapper">
    <section class="content-header"><h1><i class="fa fa-code-fork"></i> Stream Master</h1></section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?>
        <?php if ($page_error !== '') { ?><div class="alert alert-danger"><?php echo html_escape($page_error); ?></div><?php } ?>
        <?php if (!$stream_ready) { ?><div class="alert alert-warning">Run the latest stream migration before using Stream Master.</div><?php } ?>
        <div class="row">
            <div class="col-md-7">
                <div class="box box-primary">
                    <div class="box-header with-border"><h3 class="box-title"><?php echo $stream_id > 0 ? 'Edit Stream' : 'Add Stream'; ?></h3></div>
                    <form method="post">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <input type="hidden" name="stream_id" value="<?php echo (int) $stream_id; ?>">
                        <div class="box-body">
                            <div class="form-group"><label>Stream Name</label><small class="req"> *</small><input type="text" name="stream_name" class="form-control" maxlength="60" value="<?php echo html_escape(isset($stream['stream']) ? $stream['stream'] : ''); ?>" required></div>
                            <label>Applicable Class &amp; Sections</label><small class="req"> *</small>
                            <div class="table-responsive stream-scope"><table class="table table-bordered table-condensed">
                                <thead><tr><th class="stream-class-col">Class</th><th>Sections</th></tr></thead>
                                <tbody><?php foreach ($class_section_matrix as $class_id => $class_row) { ?><tr>
                                    <td><label class="class-toggle"><input type="checkbox" data-class="<?php echo (int) $class_id; ?>"> <strong><?php echo html_escape($class_row['class']); ?></strong></label></td>
                                    <td><?php foreach ($class_row['sections'] as $section) { ?><label class="checkbox-inline"><input type="checkbox" class="section-check class-<?php echo (int) $class_id; ?>" name="class_section_ids[]" value="<?php echo (int) $section['class_section_id']; ?>" <?php echo in_array((int) $section['class_section_id'], $selected_class_section_ids, true) ? 'checked' : ''; ?>> <?php echo html_escape($section['section']); ?></label><?php } ?></td>
                                </tr><?php } ?></tbody>
                            </table></div>
                        </div>
                        <div class="box-footer">
                            <?php if ($stream_id > 0) { ?><a class="btn btn-default" href="<?php echo site_url('admin/academicstream'); ?>"><i class="fa fa-plus"></i> New Stream</a><?php } ?>
                            <button class="btn btn-primary pull-right" name="save_stream" value="1"><i class="fa fa-save"></i> Save Stream</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-5">
                <div class="box box-primary">
                    <div class="box-header with-border"><h3 class="box-title">Stream List</h3></div>
                    <div class="box-body table-responsive"><table class="table table-striped">
                        <thead><tr><th>Stream</th><th>Class / Section</th><th class="text-right">Action</th></tr></thead>
                        <tbody>
                        <?php if (empty($stream_list)) { ?><tr><td colspan="3" class="text-center text-muted">No streams added.</td></tr><?php } ?>
                        <?php foreach ($stream_list as $row) { ?><tr><td><strong><?php echo html_escape($row['stream']); ?></strong></td><td><span class="scope-text"><?php echo html_escape(empty($row['scope_labels']) ? 'Not mapped' : implode(', ', $row['scope_labels'])); ?></span></td><td class="text-right"><a class="btn btn-xs btn-default" title="Edit" href="<?php echo site_url('admin/academicstream?stream_id=' . (int) $row['id']); ?>"><i class="fa fa-pencil"></i></a></td></tr><?php } ?>
                        </tbody>
                    </table></div>
                </div>
            </div>
        </div>
    </section>
</div>
<style>
.stream-scope{max-height:470px;border:1px solid #ddd}.stream-scope .table{margin-bottom:0}.stream-scope .checkbox-inline{margin:0 22px 0 0}.stream-class-col{width:150px}.scope-text{display:block;max-width:260px;white-space:normal;line-height:1.35}
</style>
<script>
(function(){
    $('.class-toggle input').on('change',function(){$('.class-'+$(this).data('class')).prop('checked',this.checked);});
    $('.class-toggle input').each(function(){var checks=$('.class-'+$(this).data('class'));this.checked=checks.length>0&&checks.filter(':checked').length===checks.length;});
}());
</script>
