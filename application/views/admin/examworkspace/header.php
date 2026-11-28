<?php $h = (array) $school_header; ?>
<div class="content-wrapper">
    <section class="content-header"><h1><i class="fa fa-university"></i> School Report Header</h1></section>
    <section class="content">
        <?php echo $this->session->flashdata('msg'); ?><?php if ($page_error !== '') { ?><div class="alert alert-danger"><?php echo html_escape($page_error); ?></div><?php } ?>
        <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Session-wise Report Identity</h3></div><form method="post"><?php echo $this->customlib->getCSRF(); ?><div class="box-body">
            <div class="row"><div class="col-sm-4"><div class="form-group"><label><?php echo $this->lang->line('session'); ?></label><select name="session_id" class="form-control" onchange="location.href='<?php echo site_url('admin/examworkspace/header'); ?>?session_id='+this.value"><?php foreach($sessionlist as $session){ ?><option value="<?php echo (int)$session['id']; ?>" <?php echo (int)$session_id===(int)$session['id']?'selected':''; ?>><?php echo html_escape($session['session']); ?></option><?php } ?></select></div></div></div>
            <div class="row">
            <?php $fields=array('school_code'=>'School Code','dise_code'=>'DISE Code','school_name'=>'School Name *','school_level'=>'School Level','district_name'=>'District Name','block_name'=>'Block Name','assembly_name'=>'Assembly Name','jan_shiksha_kendra'=>'Jan Shiksha Kendra','village_ward'=>'Village / Ward','session_label'=>'Academic Session Label','phone'=>'Phone','email'=>'Email','logo_path'=>'Logo Asset Path'); foreach($fields as $field=>$label){ ?><div class="col-sm-4"><div class="form-group"><label><?php echo $label; ?></label><input type="<?php echo $field==='email'?'email':'text'; ?>" name="<?php echo $field; ?>" class="form-control" value="<?php echo html_escape(isset($h[$field])?$h[$field]:''); ?>" <?php echo $field==='school_name'?'required':''; ?>></div></div><?php } ?>
            <div class="col-sm-12"><div class="form-group"><label>School Address</label><textarea name="school_address" class="form-control" rows="2"><?php echo html_escape(isset($h['school_address'])?$h['school_address']:''); ?></textarea></div></div>
            </div>
        </div><div class="box-footer"><button name="save_header" value="1" class="btn btn-primary pull-right"><i class="fa fa-save"></i> <?php echo $this->lang->line('save'); ?></button></div></form></div>

        <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Class Group Report Templates</h3></div>
            <form method="post"><?php echo $this->customlib->getCSRF(); ?><input type="hidden" name="session_id" value="<?php echo (int) $session_id; ?>">
                <div class="box-body table-responsive"><table class="table table-bordered table-hover">
                    <thead><tr><th>CCE Class Group</th><th>Classes</th><th>Patrak Format</th><th>Marksheet Format</th><th style="width:110px">Accent</th></tr></thead>
                    <tbody>
                    <?php foreach ((array) $report_template_assignments as $assignment) { $group_id = (int) $assignment['id']; ?>
                        <tr>
                            <td><?php echo html_escape($assignment['name']); ?></td>
                            <td><?php echo html_escape(empty($assignment['class_names']) ? '-' : implode(', ', $assignment['class_names'])); ?></td>
                            <td><select class="form-control" name="template_assignments[<?php echo $group_id; ?>][patrak_template_key]">
                                <?php foreach ($report_template_presets['patrak'] as $key => $label) { ?><option value="<?php echo html_escape($key); ?>" <?php echo $assignment['patrak_template_key'] === $key ? 'selected' : ''; ?>><?php echo html_escape($label); ?></option><?php } ?>
                            </select></td>
                            <td><select class="form-control" name="template_assignments[<?php echo $group_id; ?>][marksheet_template_key]">
                                <?php foreach ($report_template_presets['marksheet'] as $key => $label) { ?><option value="<?php echo html_escape($key); ?>" <?php echo $assignment['marksheet_template_key'] === $key ? 'selected' : ''; ?>><?php echo html_escape($label); ?></option><?php } ?>
                            </select></td>
                            <td><input type="color" class="form-control" name="template_assignments[<?php echo $group_id; ?>][accent_color]" value="<?php echo html_escape($assignment['accent_color']); ?>" title="Report accent color"></td>
                        </tr>
                    <?php } ?>
                    <?php if (empty($report_template_assignments)) { ?><tr><td colspan="5" class="text-center text-muted">Create session-wise CCE class groups first.</td></tr><?php } ?>
                    </tbody>
                </table></div>
                <?php if (!empty($report_template_assignments)) { ?><div class="box-footer"><button name="save_templates" value="1" class="btn btn-primary pull-right"><i class="fa fa-save"></i> <?php echo $this->lang->line('save'); ?></button></div><?php } ?>
            </form>
        </div>

        <?php
        $plan = is_array($marksheet_plan) ? $marksheet_plan : array();
        $plan_mappings = isset($plan['exam_mappings']) && is_array($plan['exam_mappings']) ? $plan['exam_mappings'] : array();
        $layout_mode = isset($plan['layout_mode']) ? $plan['layout_mode'] : 'no_terms';
        ?>
        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">Marksheet Term &amp; Design Plan</h3></div>
            <div class="box-body">
                <form method="get" class="row no-print">
                    <input type="hidden" name="session_id" value="<?php echo (int) $session_id; ?>">
                    <div class="col-sm-5"><div class="form-group"><label>Class Group</label><select name="design_cce_group_id" class="form-control" required>
                        <?php foreach ((array) $report_template_assignments as $assignment) { ?><option value="<?php echo (int) $assignment['id']; ?>" <?php echo (int) $design_cce_group_id === (int) $assignment['id'] ? 'selected' : ''; ?>><?php echo html_escape($assignment['name'] . ' (' . implode(', ', $assignment['class_names']) . ')'); ?></option><?php } ?>
                    </select></div></div>
                    <div class="col-sm-5"><div class="form-group"><label>Exam Group</label><select name="design_exam_group_id" class="form-control" required>
                        <?php foreach ((array) $examgrouplist as $exam_group) { ?><option value="<?php echo (int) $exam_group['id']; ?>" <?php echo (int) $design_exam_group_id === (int) $exam_group['id'] ? 'selected' : ''; ?>><?php echo html_escape($exam_group['name']); ?></option><?php } ?>
                    </select></div></div>
                    <div class="col-sm-2"><div class="form-group"><label>&nbsp;</label><button type="submit" class="btn btn-info btn-block"><i class="fa fa-search"></i> Load</button></div></div>
                </form>
            </div>
            <?php if ($design_cce_group_id > 0 && $design_exam_group_id > 0 && !empty($marksheet_plan_exams)) { ?>
            <form method="post" enctype="multipart/form-data">
                <?php echo $this->customlib->getCSRF(); ?>
                <input type="hidden" name="session_id" value="<?php echo (int) $session_id; ?>">
                <input type="hidden" name="design_cce_group_id" value="<?php echo (int) $design_cce_group_id; ?>">
                <input type="hidden" name="design_exam_group_id" value="<?php echo (int) $design_exam_group_id; ?>">
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-3"><div class="form-group"><label>Term Structure</label><select id="marksheetLayoutMode" name="marksheet_plan[layout_mode]" class="form-control">
                            <option value="no_terms" <?php echo $layout_mode === 'no_terms' ? 'selected' : ''; ?>>No Terms</option>
                            <option value="terms" <?php echo $layout_mode === 'terms' ? 'selected' : ''; ?>>Term Based</option>
                        </select></div></div>
                        <div class="col-sm-3"><div class="form-group"><label>Marksheet Format</label><select name="marksheet_plan[template_key]" class="form-control">
                            <?php foreach ($report_template_presets['marksheet'] as $key => $label) { ?><option value="<?php echo html_escape($key); ?>" <?php echo isset($plan['template_key']) && $plan['template_key'] === $key ? 'selected' : ''; ?>><?php echo html_escape($label); ?></option><?php } ?>
                        </select></div></div>
                        <div class="col-sm-2"><div class="form-group"><label>Page</label><select name="marksheet_plan[page_orientation]" class="form-control">
                            <option value="portrait" <?php echo !isset($plan['page_orientation']) || $plan['page_orientation'] === 'portrait' ? 'selected' : ''; ?>>Portrait</option>
                            <option value="landscape" <?php echo isset($plan['page_orientation']) && $plan['page_orientation'] === 'landscape' ? 'selected' : ''; ?>>Landscape</option>
                        </select></div></div>
                        <div class="col-sm-2"><div class="form-group"><label>Score Display</label><select name="marksheet_plan[score_display]" class="form-control">
                            <?php $score_display = isset($plan['score_display']) ? $plan['score_display'] : 'auto'; foreach (array('auto'=>'From Exam Type','marks'=>'Marks','grade'=>'Grade','both'=>'Marks + Grade') as $key=>$label) { ?><option value="<?php echo $key; ?>" <?php echo $score_display === $key ? 'selected' : ''; ?>><?php echo $label; ?></option><?php } ?>
                        </select></div></div>
                        <div class="col-sm-3"><div class="form-group"><label>Maximum Marks</label><select name="marksheet_plan[max_marks_display]" class="form-control">
                            <option value="column" <?php echo !isset($plan['max_marks_display']) || $plan['max_marks_display'] === 'column' ? 'selected' : ''; ?>>Separate Max Column</option>
                            <option value="header" <?php echo isset($plan['max_marks_display']) && $plan['max_marks_display'] === 'header' ? 'selected' : ''; ?>>Show in Exam Header</option>
                        </select></div></div>
                        <div class="col-sm-2"><div class="form-group"><label>Accent</label><input type="color" name="marksheet_plan[accent_color]" class="form-control" value="<?php echo html_escape(isset($plan['accent_color']) ? $plan['accent_color'] : '#2444a5'); ?>"></div></div>
                        <div class="col-sm-6"><div class="form-group"><label>Background Image (JPG/PNG, max 5 MB)</label>
                            <div class="marksheet-background-picker">
                                <input type="file" id="marksheetBackgroundInput" name="marksheet_background" class="marksheet-background-input" accept="image/jpeg,image/png" aria-describedby="marksheetBackgroundName">
                                <label for="marksheetBackgroundInput" class="btn btn-default marksheet-background-button"><i class="fa fa-upload"></i> <?php echo !empty($plan['background_image']) ? 'Replace Background Image' : 'Choose Background Image'; ?></label>
                                <span id="marksheetBackgroundName" class="marksheet-background-name">No new image selected</span>
                            </div>
                            <input type="hidden" name="marksheet_plan[background_image]" value="<?php echo html_escape(isset($plan['background_image']) ? $plan['background_image'] : ''); ?>">
                            <?php if (!empty($plan['background_image'])) { ?><p class="help-block"><i class="fa fa-image"></i> Current image: <?php echo html_escape(basename($plan['background_image'])); ?></p><?php } ?>
                        </div></div>
                        <div class="col-sm-3"><div class="form-group"><label for="marksheetBackgroundOpacity">Background Opacity</label><div class="marksheet-opacity-control"><input type="range" id="marksheetBackgroundOpacity" name="marksheet_plan[background_opacity]" min="5" max="100" step="5" value="<?php echo (int) (isset($plan['background_opacity']) ? $plan['background_opacity'] : 20); ?>"><output id="marksheetBackgroundOpacityValue" for="marksheetBackgroundOpacity"><?php echo (int) (isset($plan['background_opacity']) ? $plan['background_opacity'] : 20); ?>%</output></div></div></div>
                        <div class="col-sm-3"><div class="form-group"><label>Background</label><div class="checkbox"><label><input type="checkbox" name="marksheet_plan[remove_background]" value="1"> Remove current background</label></div></div></div>
                    </div>
                    <div class="table-responsive"><table class="table table-bordered table-striped" id="marksheetTermTable">
                        <thead><tr><th>Exam</th><th>Term Name</th><th style="width:110px">Term Order</th><th style="width:110px">Exam Order</th><th style="width:130px">Include in Total</th></tr></thead>
                        <tbody><?php foreach ((array) $marksheet_plan_exams as $index => $exam) {
                            $exam_id = (int) $exam['id'];
                            $mapping = isset($plan_mappings[$exam_id]) ? $plan_mappings[$exam_id] : array();
                            $default_term_order = (int) floor($index / 4) + 1;
                            $default_term_name = 'TERM ' . $default_term_order;
                        ?><tr>
                            <td><strong><?php echo html_escape($exam['exam']); ?></strong></td>
                            <td><input type="text" class="form-control term-field term-name" name="marksheet_plan[exam_mappings][<?php echo $exam_id; ?>][term_name]" value="<?php echo html_escape(isset($mapping['term_name']) && $mapping['term_name'] !== '' ? $mapping['term_name'] : $default_term_name); ?>"></td>
                            <td><input type="number" min="1" class="form-control term-field" name="marksheet_plan[exam_mappings][<?php echo $exam_id; ?>][term_order]" value="<?php echo (int) (isset($mapping['term_order']) ? $mapping['term_order'] : $default_term_order); ?>"></td>
                            <td><input type="number" min="1" class="form-control" name="marksheet_plan[exam_mappings][<?php echo $exam_id; ?>][exam_order]" value="<?php echo (int) (isset($mapping['exam_order']) ? $mapping['exam_order'] : ($index + 1)); ?>"></td>
                            <td class="text-center"><input type="hidden" name="marksheet_plan[exam_mappings][<?php echo $exam_id; ?>][include_in_total]" value="0"><input type="checkbox" name="marksheet_plan[exam_mappings][<?php echo $exam_id; ?>][include_in_total]" value="1" <?php echo !isset($mapping['include_in_total']) || !empty($mapping['include_in_total']) ? 'checked' : ''; ?>></td>
                        </tr><?php } ?></tbody>
                    </table></div>
                </div>
                <div class="box-footer"><button name="save_marksheet_plan" value="1" class="btn btn-primary pull-right"><i class="fa fa-save"></i> Save Marksheet Plan</button></div>
            </form>
            <?php } elseif ($design_exam_group_id > 0) { ?><div class="box-body"><div class="alert alert-info">No exams are available in this session and exam group.</div></div><?php } ?>
        </div>
    </section>
</div>
<style>
.marksheet-background-picker { display:flex; align-items:center; gap:10px; min-height:34px; }
.marksheet-background-input { position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
.marksheet-background-button { margin:0; flex:0 0 auto; }
.marksheet-background-name { min-width:0; color:#555; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.marksheet-opacity-control { display:flex; align-items:center; gap:10px; min-height:34px; }
.marksheet-opacity-control input[type="range"] { min-width:0; width:100%; }
.marksheet-opacity-control output { min-width:42px; padding:4px 6px; border:1px solid #d2d6de; background:#fff; color:#333; text-align:center; }
@media (max-width:767px) {
    .marksheet-background-picker { align-items:flex-start; flex-direction:column; }
    .marksheet-background-name { max-width:100%; }
}
</style>
<script>
(function(){
    var mode=document.getElementById('marksheetLayoutMode');
    if(mode){
        function syncTermFields(){
            var disabled=mode.value!=='terms';
            var fields=document.querySelectorAll('#marksheetTermTable .term-field');
            for(var i=0;i<fields.length;i++)fields[i].disabled=disabled;
        }
        mode.addEventListener('change',syncTermFields);
        syncTermFields();
    }
    var backgroundInput=document.getElementById('marksheetBackgroundInput');
    var backgroundName=document.getElementById('marksheetBackgroundName');
    if(backgroundInput&&backgroundName){
        backgroundInput.addEventListener('change',function(){
            backgroundName.textContent=this.files&&this.files.length?this.files[0].name:'No new image selected';
        });
    }
    var opacityInput=document.getElementById('marksheetBackgroundOpacity');
    var opacityValue=document.getElementById('marksheetBackgroundOpacityValue');
    if(opacityInput&&opacityValue){
        opacityInput.addEventListener('input',function(){opacityValue.textContent=this.value+'%';});
    }
})();
</script>
