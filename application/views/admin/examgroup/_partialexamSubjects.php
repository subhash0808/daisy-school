<style>
    .exam-subject-table {
        min-width: 1645px;
        table-layout: fixed;
    }
    .exam-subject-table th,
    .exam-subject-table td {
        vertical-align: middle !important;
    }
    .exam-subject-table .marks-input {
        min-width: 96px;
        padding-left: 8px;
        padding-right: 8px;
    }
    .exam-subject-table input:disabled {
        background-color: #eef1f4;
    }
    .exam-section-options {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        border: 1px solid #cbd2d9;
        padding: 10px 12px;
    }
    .exam-section-options > label:first-child {
        margin: 0 12px 0 0;
        font-weight: 600;
    }
    .exam-section-options .checkbox-inline {
        margin: 0 !important;
        min-width: 48px;
    }
</style>

    <div class="row pb10">
        <div class="col-lg-2 col-md-3 col-sm-12">   
            <p class="examinfo"><span><?php echo $this->lang->line('exam'); ?></span><?php echo $examgroupDetail->exam; ?></p>
        </div>
        <div class="col-lg-10 col-md-9 col-sm-12">   
            <p class="examinfo"><span><?php echo $this->lang->line('exam')." ".$this->lang->line('group');?></span><?php echo $examgroupDetail->exam_group_name; ?></p>
        </div> 
    </div>    
  <div class="divider2"></div>

<form action="<?php echo site_url('admin/examgroup/addexamsubject') ?>" method="POST" class="ssaddSubject ptt10" data-all-sections="<?php echo !empty($all_sections_mode) ? '1' : '0'; ?>">
    <?php echo $this->customlib->getCSRF(); ?>
    <div class="alert alert-danger subject-save-error hide" role="alert"></div>
    <input type="hidden" name="examgroup_id" value="<?php echo $examgroupDetail->exam_group_id; ?>">
    <input type="hidden" name="exam_group_class_batch_exam_id" value="<?php echo $exam_id; ?>">
    <input type="hidden" name="class_id" value="<?php echo $selected_class_id; ?>">
    <input type="hidden" name="section_id" value="<?php echo $selected_section_id; ?>">

<div class="row">
    <div class="col-sm-4">
        <div class="form-group">
            <label><?php echo $this->lang->line('class'); ?><small class="req"> *</small></label>
            <select id="exam_subject_class_id" class="form-control">
                <option value=""><?php echo $this->lang->line('select'); ?></option>
                <?php
                if (!empty($classlist)) {
                    foreach ($classlist as $class) {
                        ?>
                        <option value="<?php echo $class['id']; ?>" <?php echo ($selected_class_id == $class['id']) ? 'selected' : ''; ?>><?php echo $class['class']; ?></option>
                        <?php
                    }
                }
                ?>
            </select>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label>Schedule scope</label>
            <div class="pt5">
                <label class="radio-inline"><input type="radio" name="subject_scope_mode" value="all" <?php echo empty($selected_section_id) || !empty($all_sections_mode) ? 'checked' : ''; ?>> Selected sections</label>
                <label class="radio-inline"><input type="radio" name="subject_scope_mode" value="single" <?php echo !empty($selected_section_id) && empty($all_sections_mode) ? 'checked' : ''; ?>> Edit one section</label>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label>&nbsp;</label>
            <button type="button" class="btn btn-info btn-sm btn-block" id="loadExamClassSubjects" data-exam_id="<?php echo $exam_id; ?>">
                <i class="fa fa-refresh"></i> Load Subjects
            </button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-sm-12">
        <div id="exam_subject_section_checks" class="form-group" style="display:none"></div>
        <div id="exam_subject_single_section" class="form-group" style="display:none">
            <label for="exam_subject_section_id">Section<small class="req"> *</small></label>
            <select id="exam_subject_section_id" class="form-control" data-selected="<?php echo html_escape($selected_section_id); ?>" style="max-width:320px">
                <option value=""><?php echo $this->lang->line('select'); ?></option>
                <option value="all" hidden>Selected Sections</option>
            </select>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 pt5">
        <?php if (!empty($selected_class_id) && !empty($selected_section_id)) { ?>
            <button type="button" name="add" class="btn btn-primary btn-sm add pull-right" autocomplete="off"><span class="fa fa-plus"></span> <?php echo $this->lang->line('add')." ".$this->lang->line('exam')." ".$this->lang->line('subject');?></button>
            <?php if (!empty($all_sections_mode)) { ?>
                <button type="button" class="btn btn-default btn-sm add-all-class-subjects pull-right" style="margin-right:8px"><span class="fa fa-list"></span> Add All Class Subjects</button>
            <?php } ?>
        <?php } ?>
    </div>
</div>
    <?php if (!empty($all_sections_mode) && !empty($section_summary)) { ?>
        <div class="alert alert-info">Schedule and marks will apply to <?php echo html_escape($section_summary); ?>. Existing room numbers stay section-specific. Sections with saved marks must be edited individually.</div>
    <?php } ?>
    <?php if (!empty($section_conflicts)) { ?>
        <div class="alert alert-warning">Selected sections currently have different dates, times or marks for <?php echo html_escape(implode(', ', $section_conflicts)); ?>. Saving will use the values shown here for those sections.</div>
    <?php } ?>
    <?php if (empty($selected_class_id) || empty($selected_section_id)) { ?>
        <div class="alert alert-info">Select class and section, then click Load Subjects.</div>
    <?php } elseif (empty($batch_subjects)) { ?>
        <div class="alert alert-warning">No exam subject is assigned in the subject group for this class/section.</div>
    <?php } ?>
    <?php if (!empty($selected_class_id) && !empty($selected_section_id)) { ?>
    <div class="table-responsive">
      <table class="table table-bordered exam-subject-table" id="item_table">
        <colgroup>
            <col style="width: 260px;">
            <col style="width: 85px;">
            <col style="width: 190px;">
            <col style="width: 180px;">
            <col style="width: 100px;">
            <col style="width: 105px;">
            <col style="width: 90px;">
            <col style="width: 110px;">
            <col style="width: 110px;">
            <col style="width: 90px;">
            <col style="width: 115px;">
            <col style="width: 115px;">
            <col style="width: 95px;">
            <col style="width: 70px;">
        </colgroup>
        <thead>
            <tr>
                <th class=""><?php echo $this->lang->line('subject'); ?></th>
                <th class="text-center">Class Order</th>
                <th class=""><?php echo $this->lang->line('date'); ?><small class="req"> *</small></th>
                <th class=""><?php echo $this->lang->line('time');?><small class="req"> *</small></th>
                <th class=""><?php echo $this->lang->line('duration')?><small class="req"> *</small></th>
                <th class=""><?php echo $this->lang->line('credit')." ".$this->lang->line('hours') ?></th>
                <th class=""><?php echo $this->lang->line('room')." ".$this->lang->line('no')?></th>
                <th>Theory Max<small class="req"> *</small></th>
                <th>Theory Min<small class="req"> *</small></th>
                <th class="text-center">Practical</th>
                <th>Practical Max</th>
                <th>Practical Min</th>
                <th class="text-center">Grade Only</th>
                <th class="text-center"><?php echo $this->lang->line('action'); ?></th>
               
            </tr>
        </thead>
        <?php
        if (!empty($exam_subjects)) {
            $count = 1;
            foreach ($exam_subjects as $exam_subject_key => $exam_subject_value) {
                ?>
                <tr>
                    <td>
                        <select class="form-control item_unit" name="subject_<?php echo $count; ?>">
                            <option value=""><?php echo $this->lang->line('select')?></option>

                            <?php
                            if (!empty($batch_subjects)) {
                                foreach ($batch_subjects as $subject_key => $subject_value) {
                                    ?>
                                    <option value="<?php echo $subject_value['id'] ?>" data-order="<?php echo (int) $subject_value['display_order']; ?>" <?php echo set_select('subject_' . $count, $subject_value['id'], ($exam_subject_value->subject_id == $subject_value['id']) ? true : false); ?>><?php echo $subject_value['name']." (".$subject_value['code'].")"; ?></option>

                                    <?php
                                }
                            }
                            ?>
                        </select>
                    </td>
                    <td>
                        <input class="form-control subject-order" name="subject_order_<?php echo $count; ?>" type="number" value="<?php echo (int) $exam_subject_value->subject_order; ?>" aria-label="Class subject display order" readonly>
                    </td>
                    <td>
                        <div class="input-group datepicker_init">
                            <input class="form-control" name="date_from_<?php echo $count; ?>" type="text" required value="<?php echo $this->customlib->dateyyyymmddToDateTimeformat($exam_subject_value->date_from); ?>">
                            <span class="input-group-addon" id="basic-addon2">
                                <i class="fa fa-calendar">
                                </i>
                            </span>
                            </input>
                        </div>
                    </td>
                    <td >
                        <div class="input-group datepicker_init_time">
            <input type="text" name="time_from<?php echo $count; ?>" class="form-control" required value="<?php echo $exam_subject_value->time_from; ?>">
                            <span class="input-group-addon" id="basic-addon2">
                                <i class="fa fa-calendar"></i>
                            </span>
                        </div>
                    </td>

<td>
<input type="text" name="duration<?php echo $count; ?>" class="form-control duration" required value="<?php echo $exam_subject_value->duration; ?>" autocomplete="off">
</td>

                    <td>
                        <input class="form-control credit_hours" name="credit_hours_<?php echo $count; ?>" type="text" value="<?php echo $exam_subject_value->credit_hours; ?>"/>
                    </td>
                    <td>
                        <?php if (!empty($all_sections_mode)) { ?>
                            <span class="text-muted">Per-section</span>
                        <?php } else { ?>
                            <input class="form-control room_no" name="room_no_<?php echo $count; ?>" type="text" value="<?php echo html_escape($exam_subject_value->room_no); ?>"/>
                        <?php } ?>
                    </td>
                    <?php
                    $theory_max = $exam_subject_value->theory_max_marks !== null ? $exam_subject_value->theory_max_marks : ((float) $exam_subject_value->practical_max_marks > 0 ? 0 : $exam_subject_value->max_marks);
                    $theory_min = $exam_subject_value->theory_min_marks !== null ? $exam_subject_value->theory_min_marks : ((float) $exam_subject_value->practical_max_marks > 0 ? 0 : $exam_subject_value->min_marks);
                    $has_practical = (float) $exam_subject_value->practical_max_marks > 0;
                    ?>
                    <td><input class="form-control marks-input theory_max_marks" name="theory_max_marks_<?php echo $count; ?>" type="text" inputmode="decimal" pattern="[0-9]+([.][0-9]{1,2})?" maxlength="10" autocomplete="off" placeholder="Max" aria-label="Theory maximum marks" required value="<?php echo html_escape($theory_max); ?>"/></td>
                    <td>
                        <input name="rows[]" type="hidden" value="<?php echo $count; ?>">
                        <input name="prev_row[<?php echo $count; ?>]" type="hidden" value="<?php echo $exam_subject_value->id; ?>">
                        <input class="form-control marks-input theory_min_marks" name="theory_min_marks_<?php echo $count; ?>" type="text" inputmode="decimal" pattern="[0-9]+([.][0-9]{1,2})?" maxlength="10" autocomplete="off" placeholder="Min" aria-label="Theory minimum marks" required value="<?php echo html_escape($theory_min); ?>"/>
                    </td>
                    <td class="text-center"><input type="checkbox" class="practical-toggle" name="practical_enabled_<?php echo $count; ?>" value="1" <?php echo $has_practical ? 'checked' : ''; ?>></td>
                    <td><input class="form-control marks-input practical-field practical-max-marks" name="practical_max_marks_<?php echo $count; ?>" type="text" inputmode="decimal" pattern="[0-9]+([.][0-9]{1,2})?" maxlength="10" autocomplete="off" placeholder="Max" aria-label="Practical maximum marks" value="<?php echo html_escape($exam_subject_value->practical_max_marks); ?>" <?php echo $has_practical ? 'required' : 'disabled'; ?>/></td>
                    <td><input class="form-control marks-input practical-field practical-min-marks" name="practical_min_marks_<?php echo $count; ?>" type="text" inputmode="decimal" pattern="[0-9]+([.][0-9]{1,2})?" maxlength="10" autocomplete="off" placeholder="Min" aria-label="Practical minimum marks" value="<?php echo html_escape($exam_subject_value->practical_min_marks); ?>" <?php echo $has_practical ? 'required' : 'disabled'; ?>/></td>
                    <td class="text-center"><input type="checkbox" class="grade-only-toggle" name="is_grade_only_<?php echo $count; ?>" value="1" <?php echo !empty($exam_subject_value->is_grade_only) ? 'checked' : ''; ?>></td>
                    
                    <td class="text-center" style="vertical-align: middle; cursor: pointer;">
                        <span class="text text-danger remove glyphicon glyphicon-remove"></span>
                    </td>
        
                   
                </tr>

                <?php
                $count++;
            }
        }
        ?>
    </table>
  </div>  
  <?php } ?>
  <div class="modal-footer"> 
   <div class="row"> 
    <?php 
    if($this->rbac->hasPrivilege('exam_subject','can_edit')){
        ?>
        <button type="submit" class="btn btn-primary pull-right" id="load" data-loading-text="<i class='fa fa-spinner fa-spin '></i> Saving..."><?php echo $this->lang->line('save')?></button>
        <?php
    }
    ?>
    
  </div>  
</div>

</form>
