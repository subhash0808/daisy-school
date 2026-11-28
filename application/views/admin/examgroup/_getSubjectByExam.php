<style>
    .exam-marks-workspace {
        color: #2d3748;
    }
    .exam-marks-workspace .exam-context {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        padding: 14px;
        margin-bottom: 16px;
        background: #f7f9fc;
        border: 1px solid #dbe3ec;
        border-radius: 4px;
    }
    .exam-marks-workspace .context-label {
        display: block;
        margin-bottom: 3px;
        color: #6b7785;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .exam-marks-workspace .context-value {
        display: block;
        color: #152536;
        font-size: 15px;
        font-weight: 700;
    }
    .exam-marks-workspace .filter-panel {
        padding: 14px;
        margin-bottom: 16px;
        border: 1px solid #dbe3ec;
        border-left: 4px solid #0b7285;
        background: #fff;
    }
    .exam-marks-workspace .subject-name {
        color: #087f8c;
        font-weight: 700;
    }
    .exam-marks-workspace .marks-range {
        white-space: nowrap;
        font-weight: 700;
    }
    .exam-marks-workspace .empty-state {
        padding: 34px 20px;
        color: #667585;
        text-align: center;
        border: 1px dashed #c8d2dc;
        background: #fbfcfd;
    }
    @media (max-width: 767px) {
        .exam-marks-workspace .exam-context {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="exam-marks-workspace">
    <div class="exam-context">
        <div>
            <span class="context-label"><?php echo $this->lang->line('exam'); ?></span>
            <span class="context-value"><?php echo html_escape($examgroupDetail->exam); ?></span>
        </div>
        <div>
            <span class="context-label"><?php echo $this->lang->line('exam') . ' ' . $this->lang->line('group'); ?></span>
            <span class="context-value"><?php echo html_escape($examgroupDetail->exam_group_name); ?></span>
        </div>
        <div>
            <span class="context-label"><?php echo $this->lang->line('session'); ?></span>
            <span class="context-value"><?php echo html_escape($examgroupDetail->session); ?></span>
        </div>
    </div>

    <form id="examMarksFilterForm" class="filter-panel" method="post">
        <input type="hidden" name="recordid" value="<?php echo (int) $examgroupDetail->id; ?>">
        <input type="hidden" name="session_id" value="<?php echo (int) $examgroupDetail->session_id; ?>">
        <div class="row">
            <div class="col-sm-5">
                <div class="form-group">
                    <label><?php echo $this->lang->line('class'); ?><small class="req"> *</small></label>
                    <select name="class_id" id="marks_class_id" class="form-control">
                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                        <?php foreach ($classlist as $class) { ?>
                            <option value="<?php echo (int) $class['id']; ?>" <?php echo ((int) $selected_class_id === (int) $class['id']) ? 'selected' : ''; ?>>
                                <?php echo html_escape($class['class']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-sm-5">
                <div class="form-group">
                    <label><?php echo $this->lang->line('section'); ?><small class="req"> *</small></label>
                    <select name="section_id" id="marks_section_id" class="form-control">
                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                        <?php foreach ($sectionlist as $section) { ?>
                            <option value="<?php echo (int) $section['section_id']; ?>" <?php echo ((int) $selected_section_id === (int) $section['section_id']) ? 'selected' : ''; ?>>
                                <?php echo html_escape($section['section']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-sm-2">
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary btn-block" data-loading-text="<i class='fa fa-spinner fa-spin'></i>">
                        <i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?>
                    </button>
                </div>
            </div>
        </div>
    </form>

    <?php if (!$filter_applied) { ?>
        <div class="empty-state">
            <i class="fa fa-filter fa-2x"></i>
            <p class="mb0">Select class and section to load the assigned subjects.</p>
        </div>
    <?php } elseif (empty($exam_subjects)) { ?>
        <div class="alert alert-info mb0">
            No subjects are assigned to the selected class and section for this exam.
        </div>
    <?php } else { ?>
        <div class="text-right mb10">
            <a class="btn btn-success" href="<?php echo site_url('admin/examworkspace/marks') . '?' . http_build_query(array(
                'session_id' => (int) $examgroupDetail->session_id,
                'exam_group_id' => (int) $examgroupDetail->exam_group_id,
                'exam_id' => (int) $examgroupDetail->id,
                'class_id' => (int) $selected_class_id,
                'section_id' => (int) $selected_section_id,
            )); ?>">
                <i class="fa fa-th"></i> Open Bulk Marks Entry
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb0" id="subjects_table">
                <thead>
                    <tr>
                        <th><?php echo $this->lang->line('subject'); ?></th>
                        <th><?php echo $this->lang->line('date'); ?></th>
                        <th><?php echo $this->lang->line('time'); ?></th>
                        <th><?php echo $this->lang->line('room') . ' ' . $this->lang->line('no'); ?></th>
                        <th><?php echo $this->lang->line('marks'); ?></th>
                        <th class="text-center"><?php echo $this->lang->line('action'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($exam_subjects as $exam_subject) { ?>
                        <tr>
                            <td class="subject-name"><?php echo html_escape($exam_subject->subject_name); ?></td>
                            <td><?php echo date($this->customlib->getSchoolDateFormat(), strtotime($exam_subject->date_from)); ?></td>
                            <td><?php echo html_escape($exam_subject->time_from); ?></td>
                            <td><?php echo html_escape($exam_subject->room_no ?: '-'); ?></td>
                            <td class="marks-range">
                                <?php if (!empty($exam_subject->is_grade_only)) { ?>
                                    Grade only
                                <?php } else { ?>
                                    Theory: <?php echo number_format((float) ($exam_subject->theory_max_marks !== null ? $exam_subject->theory_max_marks : $exam_subject->max_marks), 2); ?>
                                    / <?php echo number_format((float) ($exam_subject->theory_min_marks !== null ? $exam_subject->theory_min_marks : $exam_subject->min_marks), 2); ?>
                                    <?php if ((float) $exam_subject->practical_max_marks > 0) { ?>
                                        <br><small>Practical: <?php echo number_format((float) $exam_subject->practical_max_marks, 2); ?> / <?php echo number_format((float) $exam_subject->practical_min_marks, 2); ?></small>
                                    <?php } ?>
                                <?php } ?>
                            </td>
                            <td class="text-center">
                                <button
                                    type="button"
                                    class="btn btn-primary btn-sm openMarksEntry"
                                    data-subject-id="<?php echo (int) $exam_subject->id; ?>"
                                    data-subject-name="<?php echo html_escape($exam_subject->subject_name); ?>"
                                    data-class-id="<?php echo (int) $selected_class_id; ?>"
                                    data-section-id="<?php echo (int) $selected_section_id; ?>"
                                    data-session-id="<?php echo (int) $examgroupDetail->session_id; ?>"
                                    data-max-marks="<?php echo html_escape($exam_subject->max_marks); ?>"
                                    data-min-marks="<?php echo html_escape($exam_subject->min_marks); ?>"
                                    title="<?php echo $this->lang->line('enter') . ' ' . $this->lang->line('marks'); ?>">
                                    <i class="fa fa-pencil-square-o"></i> <?php echo $this->lang->line('enter') . ' ' . $this->lang->line('marks'); ?>
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
