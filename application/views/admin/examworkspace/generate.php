<div class="content-wrapper">
    <section class="content-header"><h1><i class="fa fa-cogs"></i> Generate Result</h1></section>
    <section class="content">
        <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title"><?php echo $this->lang->line('select_criteria'); ?></h3></div><div class="box-body">
            <?php $show_exam = false; $form_action = site_url('admin/examworkspace/generate'); $filter_button = 'Load'; include APPPATH . 'views/admin/examworkspace/_filter.php'; ?>
            <?php if ($page_error !== '') { ?><div class="alert alert-danger"><strong>Generation blocked:</strong><br><?php echo $page_error; ?></div><?php } ?>
            <?php if ($generated_count !== null) { ?><div class="alert alert-success"><strong><?php echo (int) $generated_count; ?></strong> student result(s) generated successfully.</div><?php } ?>
            <?php if (!empty($skipped_students)) { ?>
                <div class="alert alert-warning">
                    <details>
                        <summary><strong><?php echo count($skipped_students); ?></strong> student(s) skipped: marks missing, incomplete or invalid.</summary>
                        <div class="table-responsive"><table class="table"><thead><tr><th>Student</th><th>Reason</th></tr></thead><tbody>
                        <?php foreach ($skipped_students as $skipped) { ?><tr>
                            <td><?php echo html_escape($skipped['student_name']); ?></td>
                            <td><?php echo implode('<br>', array_map('html_escape', $skipped['reasons'])); ?></td>
                        </tr><?php } ?>
                        </tbody></table></div>
                    </details>
                </div>
            <?php } ?>
        </div>
        <?php if ($session_id && $exam_group_id && $class_id && $section_id) { ?><div class="box-footer"><form method="post"><?php echo $this->customlib->getCSRF(); ?><?php foreach (array('session_id','exam_group_id','class_id','section_id','stream_id') as $field) { ?><input type="hidden" name="<?php echo $field; ?>" value="<?php echo (int) $$field; ?>"><?php } ?><button name="generate_result" value="1" class="btn btn-primary pull-right" onclick="return confirm('Generate results for students with complete marks and replace the previous calculated results for this class?');"><i class="fa fa-cogs"></i> Generate Result</button></form></div><?php } ?>
        </div>
    </section>
</div>
