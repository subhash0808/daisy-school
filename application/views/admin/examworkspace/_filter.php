<?php
$show_exam = isset($show_exam) ? (bool) $show_exam : false;
$stream_id = isset($stream_id) ? (int) $stream_id : 0;
$form_action = isset($form_action) ? $form_action : current_url();
$filter_button = isset($filter_button) ? $filter_button : $this->lang->line('search');
?>
<form method="get" action="<?php echo html_escape($form_action); ?>" class="exam-workspace-filter">
    <div class="row">
        <div class="col-sm-<?php echo $show_exam ? '2' : '3'; ?>">
            <div class="form-group">
                <label><?php echo $this->lang->line('session'); ?><small class="req"> *</small></label>
                <select name="session_id" class="form-control exam-session" required>
                    <?php foreach ($sessionlist as $session) { ?>
                        <option value="<?php echo (int) $session['id']; ?>" <?php echo (int) $session_id === (int) $session['id'] ? 'selected' : ''; ?>><?php echo html_escape($session['session']); ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <div class="col-sm-<?php echo $show_exam ? '2' : '3'; ?>">
            <div class="form-group">
                <label><?php echo $this->lang->line('exam') . ' ' . $this->lang->line('group'); ?><small class="req"> *</small></label>
                <select name="exam_group_id" class="form-control exam-group" required>
                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                    <?php foreach ($examgrouplist as $group) { ?>
                        <option value="<?php echo (int) $group['id']; ?>" <?php echo (int) $exam_group_id === (int) $group['id'] ? 'selected' : ''; ?>><?php echo html_escape($group['name']); ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <?php if ($show_exam) { ?>
            <div class="col-sm-2">
                <div class="form-group">
                    <label><?php echo $this->lang->line('exam'); ?><small class="req"> *</small></label>
                    <select name="exam_id" class="form-control exam-id" data-selected="<?php echo (int) $exam_id; ?>" required>
                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                    </select>
                </div>
            </div>
        <?php } ?>
        <div class="col-sm-2">
            <div class="form-group">
                <label><?php echo $this->lang->line('class'); ?><small class="req"> *</small></label>
                <select name="class_id" class="form-control exam-class" required>
                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                    <?php foreach ($classlist as $class) { ?>
                        <option value="<?php echo (int) $class['id']; ?>" <?php echo (int) $class_id === (int) $class['id'] ? 'selected' : ''; ?>><?php echo html_escape($class['class']); ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <div class="col-sm-2">
            <div class="form-group">
                <label><?php echo $this->lang->line('section'); ?><small class="req"> *</small></label>
                <select name="section_id" class="form-control exam-section" data-selected="<?php echo (int) $section_id; ?>" required>
                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                </select>
            </div>
        </div>
        <div class="col-sm-2 exam-stream-wrap" style="display:none">
            <div class="form-group">
                <label>Stream<small class="req"> *</small></label>
                <select name="stream_id" class="form-control exam-stream" data-selected="<?php echo $stream_id; ?>">
                    <option value="">Select</option>
                </select>
            </div>
        </div>
        <div class="col-sm-<?php echo $show_exam ? '2' : '2'; ?>">
            <div class="form-group">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search"></i> <?php echo html_escape($filter_button); ?></button>
            </div>
        </div>
    </div>
</form>
<script>
(function () {
    var form = $('.exam-workspace-filter').last();
    var section = form.find('.exam-section');
    var exam = form.find('.exam-id');
    var stream = form.find('.exam-stream');
    var streamWrap = form.find('.exam-stream-wrap');
    var streamRequest = null;

    function loadSections() {
        var selected = section.data('selected');
        section.html('<option value=""><?php echo $this->lang->line('select'); ?></option>');
        if (!form.find('.exam-class').val()) return;
        $.getJSON('<?php echo site_url('admin/examworkspace/sections'); ?>', {class_id: form.find('.exam-class').val()}, function (rows) {
            $.each(rows, function (_, row) {
                section.append($('<option>', {value: row.id, text: row.section, selected: String(row.id) === String(selected)}));
            });
        });
    }
    function loadExams() {
        if (!exam.length) return;
        var selected = exam.data('selected');
        exam.html('<option value=""><?php echo $this->lang->line('select'); ?></option>');
        if (!form.find('.exam-session').val() || !form.find('.exam-group').val()) return;
        $.getJSON('<?php echo site_url('admin/examworkspace/exams'); ?>', {
            session_id: form.find('.exam-session').val(), exam_group_id: form.find('.exam-group').val()
        }, function (rows) {
            $.each(rows, function (_, row) {
                exam.append($('<option>', {value: row.id, text: row.exam, selected: String(row.id) === String(selected)}));
            });
        });
    }
    function loadStreams() {
        if (streamRequest) streamRequest.abort();
        var selected = stream.data('selected');
        stream.html('<option value="">Select</option>').prop('required', false);
        streamWrap.hide();
        if (!form.find('.exam-session').val() || !form.find('.exam-class').val()) return;
        streamRequest = $.getJSON('<?php echo site_url('admin/examworkspace/classstreams'); ?>', {
            session_id: form.find('.exam-session').val(), class_id: form.find('.exam-class').val(), section_id: form.find('.exam-section').val()
        }, function (rows) {
            if (!rows.length) return;
            $.each(rows, function (_, row) {
                stream.append($('<option>', {value: row.id, text: row.stream, selected: String(row.id) === String(selected)}));
            });
            stream.prop('required', true);
            streamWrap.show();
        }).always(function () { streamRequest = null; });
    }
    form.on('change', '.exam-class', function () { section.data('selected', ''); stream.data('selected', ''); loadSections(); loadStreams(); });
    form.on('change', '.exam-session', function () { stream.data('selected', ''); loadStreams(); });
    form.on('change', '.exam-section', function () { stream.data('selected', ''); loadStreams(); });
    form.on('change', '.exam-session, .exam-group', function () { exam.data('selected', ''); loadExams(); });
    loadSections();
    loadExams();
    loadStreams();
}());
</script>
