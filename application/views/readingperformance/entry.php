<style>
.rp-toolbar{background:#f7fbff;border:1px solid #d9e6f2;padding:12px;margin-bottom:12px}
.rp-table th{background:#eef5ff;white-space:nowrap}
.rp-table td{vertical-align:middle!important}
.rp-readonly{background:#f3f5f7;font-weight:600;color:#34495e}
.rp-remark{min-width:240px}
.rp-advanced-row{display:none;background:#fbfcfe}
.rp-advanced-grid{display:grid;grid-template-columns:repeat(6,minmax(120px,1fr));gap:10px;padding:12px}
.rp-advanced-grid label{font-size:12px;color:#4b5d6b;margin-bottom:4px}
.rp-advanced-grid .rp-wide{grid-column:span 2}
.rp-evidence-list{margin:5px 0 0;padding:0;list-style:none}
.rp-evidence-list li{display:inline-block;margin-right:8px}
@media(max-width:1100px){.rp-advanced-grid{grid-template-columns:repeat(3,minmax(120px,1fr))}}
</style>
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-check-square-o"></i> Reading Performance <small>Entry</small></h1>
    </section>
    <section class="content">
        <?php if ($this->session->flashdata('msg')) { echo $this->session->flashdata('msg'); } ?>
        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">Select Teacher &amp; Subject</h3></div>
            <form method="get" action="<?php echo site_url('readingperformance/entry'); ?>">
                <div class="box-body">
                    <div class="rp-toolbar">Only students currently assigned to the selected teacher are shown. Class and section are optional filters.</div>
                    <div class="row">
                        <?php if ($can_manage) { ?>
                        <div class="col-md-3">
                            <label>Teacher <small class="req">*</small></label>
                            <select id="staff_id" name="staff_id" class="form-control" required>
                                <option value="">Select</option>
                                <?php foreach ($stafflist as $staff) { ?>
                                    <option value="<?php echo $staff['id']; ?>" <?php echo $filters['staff_id'] == $staff['id'] ? 'selected' : ''; ?>><?php echo html_escape(trim($staff['name'] . ' ' . $staff['surname'])); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } else { ?>
                            <input id="staff_id" type="hidden" name="staff_id" value="<?php echo html_escape($filters['staff_id']); ?>">
                        <?php } ?>
                        <div class="col-md-2">
                            <label>Associated Subject <small class="req">*</small></label>
                            <select id="subject_id" name="subject_id" class="form-control" required><option value="">Select</option></select>
                        </div>
                        <div class="col-md-2">
                            <label>Class</label>
                            <select id="class_id" name="class_id" class="form-control">
                                <option value="">All Classes</option>
                                <?php foreach ($classlist as $class) { ?>
                                    <option value="<?php echo $class['id']; ?>" <?php echo $filters['class_id'] == $class['id'] ? 'selected' : ''; ?>><?php echo html_escape($class['class']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Section</label>
                            <select id="section_id" name="section_id" class="form-control"><option value="">All Sections</option></select>
                        </div>
                        <div class="col-md-2">
                            <label>Test Date <small class="req">*</small></label>
                            <input type="date" name="test_date" value="<?php echo html_escape($filters['test_date']); ?>" class="form-control" required>
                        </div>
                        <div class="col-md-1">
                            <label>&nbsp;</label>
                            <button class="btn btn-primary btn-block"><i class="fa fa-search"></i></button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <?php if ($searched) { ?>
        <form method="post" enctype="multipart/form-data" action="<?php echo site_url('readingperformance/entry_save'); ?>">
            <?php echo $this->customlib->getCSRF(); ?>
            <?php foreach ($filters as $name => $value) { ?><input type="hidden" name="<?php echo $name; ?>" value="<?php echo html_escape($value); ?>"><?php } ?>
            <div class="box box-success">
                <div class="box-header with-border">
                    <h3 class="box-title">Current Assigned Students <span class="label label-success"><?php echo count($students); ?></span></h3>
                    <div class="box-tools pull-right"><button type="submit" class="btn btn-success btn-sm"><i class="fa fa-save"></i> Save Performance</button></div>
                </div>
                <div class="box-body table-responsive">
                    <table class="table table-bordered table-striped rp-table">
                        <thead>
                            <tr>
                                <th>S.N.</th>
                                <th>Admission No</th>
                                <th>Student Name</th>
                                <th>Father Name</th>
                                <th>Class</th>
                                <th>Section</th>
                                <th>Status</th>
                                <th>Remark</th>
                                <th class="text-center">Assessment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $sn = 1; foreach ($students as $student) { ?>
                                <?php $saved = isset($performance_map[$student['id']]) ? $performance_map[$student['id']] : array(); ?>
                                <tr>
                                    <td class="rp-readonly text-center"><?php echo $sn++; ?></td>
                                    <td class="rp-readonly"><?php echo html_escape($student['admission_no']); ?></td>
                                    <td class="rp-readonly"><?php echo html_escape(trim($student['firstname'] . ' ' . $student['lastname'])); ?></td>
                                    <td class="rp-readonly"><?php echo html_escape($student['father_name']); ?></td>
                                    <td><?php echo html_escape($student['class']); ?></td>
                                    <td><?php echo html_escape($student['section']); ?></td>
                                    <td>
                                        <select name="assignments[<?php echo $student['id']; ?>][status]" class="form-control">
                                            <option value="">Select</option>
                                            <?php foreach ($statuses as $status) { ?>
                                                <option value="<?php echo $status; ?>" <?php echo (!empty($saved['status']) && $saved['status'] == $status) ? 'selected' : ''; ?>><?php echo $status; ?></option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                    <td><input type="text" name="assignments[<?php echo $student['id']; ?>][remark]" value="<?php echo !empty($saved['remark']) ? html_escape($saved['remark']) : ''; ?>" class="form-control rp-remark"></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-info btn-sm rp-advanced-toggle" data-target="advanced_<?php echo $student['id']; ?>" title="Advanced assessment">
                                            <i class="fa fa-sliders"></i> Advanced
                                        </button>
                                    </td>
                                </tr>
                                <tr id="advanced_<?php echo $student['id']; ?>" class="rp-advanced-row">
                                    <td colspan="9">
                                        <div class="rp-advanced-grid">
                                            <div>
                                                <label>Assessment Type</label>
                                                <select name="assignments[<?php echo $student['id']; ?>][assessment_type]" class="form-control">
                                                    <?php foreach ($assessment_types as $assessment_type) { ?>
                                                        <option value="<?php echo html_escape($assessment_type); ?>" <?php echo (!empty($saved['assessment_type']) ? $saved['assessment_type'] : 'Routine') === $assessment_type ? 'selected' : ''; ?>><?php echo html_escape($assessment_type); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div>
                                                <label>Reading Level</label>
                                                <select name="assignments[<?php echo $student['id']; ?>][reading_level]" class="form-control">
                                                    <option value="">Not Rated</option>
                                                    <?php foreach ($reading_levels as $reading_level) { ?>
                                                        <option value="<?php echo html_escape($reading_level); ?>" <?php echo (!empty($saved['reading_level']) && $saved['reading_level'] === $reading_level) ? 'selected' : ''; ?>><?php echo html_escape($reading_level); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div><label>Words Per Minute</label><input type="number" min="0" max="1000" step="0.01" name="assignments[<?php echo $student['id']; ?>][words_per_minute]" value="<?php echo isset($saved['words_per_minute']) ? html_escape($saved['words_per_minute']) : ''; ?>" class="form-control"></div>
                                            <div><label>Accuracy %</label><input type="number" min="0" max="100" step="0.01" name="assignments[<?php echo $student['id']; ?>][accuracy_percentage]" value="<?php echo isset($saved['accuracy_percentage']) ? html_escape($saved['accuracy_percentage']) : ''; ?>" class="form-control"></div>
                                            <div><label>Error Count</label><input type="number" min="0" max="10000" name="assignments[<?php echo $student['id']; ?>][error_count]" value="<?php echo isset($saved['error_count']) ? html_escape($saved['error_count']) : ''; ?>" class="form-control"></div>
                                            <div><label>Letter Recognition %</label><input type="number" min="0" max="100" step="0.01" name="assignments[<?php echo $student['id']; ?>][letter_score]" value="<?php echo isset($saved['letter_score']) ? html_escape($saved['letter_score']) : ''; ?>" class="form-control rp-skill-score"></div>
                                            <div><label>Word Reading %</label><input type="number" min="0" max="100" step="0.01" name="assignments[<?php echo $student['id']; ?>][word_score]" value="<?php echo isset($saved['word_score']) ? html_escape($saved['word_score']) : ''; ?>" class="form-control rp-skill-score"></div>
                                            <div><label>Sentence Reading %</label><input type="number" min="0" max="100" step="0.01" name="assignments[<?php echo $student['id']; ?>][sentence_score]" value="<?php echo isset($saved['sentence_score']) ? html_escape($saved['sentence_score']) : ''; ?>" class="form-control rp-skill-score"></div>
                                            <div><label>Paragraph Reading %</label><input type="number" min="0" max="100" step="0.01" name="assignments[<?php echo $student['id']; ?>][paragraph_score]" value="<?php echo isset($saved['paragraph_score']) ? html_escape($saved['paragraph_score']) : ''; ?>" class="form-control rp-skill-score"></div>
                                            <div><label>Fluency %</label><input type="number" min="0" max="100" step="0.01" name="assignments[<?php echo $student['id']; ?>][fluency_score]" value="<?php echo isset($saved['fluency_score']) ? html_escape($saved['fluency_score']) : ''; ?>" class="form-control rp-skill-score"></div>
                                            <div><label>Comprehension %</label><input type="number" min="0" max="100" step="0.01" name="assignments[<?php echo $student['id']; ?>][comprehension_score]" value="<?php echo isset($saved['comprehension_score']) ? html_escape($saved['comprehension_score']) : ''; ?>" class="form-control rp-skill-score"></div>
                                            <div><label>Pronunciation %</label><input type="number" min="0" max="100" step="0.01" name="assignments[<?php echo $student['id']; ?>][pronunciation_score]" value="<?php echo isset($saved['pronunciation_score']) ? html_escape($saved['pronunciation_score']) : ''; ?>" class="form-control rp-skill-score"></div>
                                            <div><label>Confidence %</label><input type="number" min="0" max="100" step="0.01" name="assignments[<?php echo $student['id']; ?>][confidence_score]" value="<?php echo isset($saved['confidence_score']) ? html_escape($saved['confidence_score']) : ''; ?>" class="form-control rp-skill-score"></div>
                                            <div>
                                                <label>Next Review Date</label>
                                                <input type="date" name="assignments[<?php echo $student['id']; ?>][next_review_date]" value="<?php echo !empty($saved['next_review_date']) ? html_escape($saved['next_review_date']) : ''; ?>" class="form-control">
                                            </div>
                                            <div>
                                                <label>Support Required</label>
                                                <div class="checkbox"><label><input type="checkbox" name="assignments[<?php echo $student['id']; ?>][intervention_required]" value="1" <?php echo !empty($saved['intervention_required']) ? 'checked' : ''; ?>> Intervention required</label></div>
                                            </div>
                                            <div class="rp-wide">
                                                <label>Evidence (JPG, PNG, PDF, MP3, WAV, M4A; max 10 MB)</label>
                                                <input type="file" name="evidence_<?php echo $student['id']; ?>" accept=".jpg,.jpeg,.png,.pdf,.mp3,.wav,.m4a" class="form-control">
                                                <?php if (!empty($saved['id']) && !empty($evidence_map[$saved['id']])) { ?>
                                                    <ul class="rp-evidence-list">
                                                        <?php foreach ($evidence_map[$saved['id']] as $evidence) { ?>
                                                            <li><a href="<?php echo base_url($evidence['file_path']); ?>" target="_blank"><i class="fa fa-paperclip"></i> <?php echo html_escape($evidence['file_name']); ?></a></li>
                                                        <?php } ?>
                                                    </ul>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if (empty($students)) { ?><tr><td colspan="9" class="text-center text-muted">No current assigned students found.</td></tr><?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="box-footer text-right"><button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Save Performance</button></div>
            </div>
        </form>
        <?php } ?>
    </section>
</div>
<script>
function loadSections(classId, selected) {
    $('#section_id').html('<option value="">All Sections</option>');
    if (!classId) return;
    $.getJSON('<?php echo base_url(); ?>sections/getByClass', {class_id: classId}, function(rows) {
        var html = '<option value="">All Sections</option>';
        $.each(rows, function(i, row) {
            html += '<option value="' + row.section_id + '"' + (String(selected) === String(row.section_id) ? ' selected' : '') + '>' + row.section + '</option>';
        });
        $('#section_id').html(html);
    });
}
function loadTeacherSubjects(staffId, selected) {
    $('#subject_id').html('<option value="">Select</option>');
    if (!staffId) return;
    $.getJSON('<?php echo site_url('readingperformance/teacher_subjects'); ?>', {staff_id: staffId}, function(rows) {
        var html = '<option value="">Select</option>';
        $.each(rows, function(i, row) {
            html += '<option value="' + row.id + '"' + (String(selected) === String(row.id) ? ' selected' : '') + '>' + row.name + '</option>';
        });
        $('#subject_id').html(html);
    });
}
$(function() {
    loadSections($('#class_id').val(), '<?php echo html_escape($filters['section_id']); ?>');
    loadTeacherSubjects($('#staff_id').val(), '<?php echo html_escape($filters['subject_id']); ?>');
    $('#class_id').on('change', function(){ loadSections(this.value, ''); });
    $('#staff_id').on('change', function(){ loadTeacherSubjects(this.value, ''); });
    $('.rp-advanced-toggle').on('click', function(){
        $('#' + $(this).data('target')).toggle();
    });
});
</script>
