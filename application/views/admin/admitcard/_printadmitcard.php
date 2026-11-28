<?php
$cards_per_page = isset($cards_per_page) && in_array((int) $cards_per_page, array(2, 4, 6), true) ? (int) $cards_per_page : 4;
$layout_class = array(2 => 'two-card', 4 => 'four-card', 6 => 'six-card')[$cards_per_page];
$subject_count = count((array) ($exam_subjects ?? array()));
foreach ((array) ($exam_subjects_by_stream ?? array()) as $stream_subjects) {
    $subject_count = max($subject_count, count((array) $stream_subjects));
}
// Older print controllers do not pass school settings to the view.
if (!isset($school_setting)) {
    $school_settings = $this->setting_model->get();
    $school_setting = !empty($school_settings[0]) ? $school_settings[0] : array();
}
$school_setting = (array) $school_setting;
$school_header = (array) ($school_header ?? array());
$school_header_value = function ($field, $setting_field = null) use ($school_header, $school_setting) {
    $header_value = trim((string) ($school_header[$field] ?? ''));
    if ($header_value !== '') return $header_value;
    return trim((string) ($school_setting[$setting_field === null ? $field : $setting_field] ?? ''));
};
$school_name = $school_header_value('school_name', 'name');
$school_address = $school_header_value('school_address', 'address');
$school_phone = $school_header_value('phone');
$school_code = $school_header_value('school_code');
$school_dise_code = $school_header_value('dise_code');
$school_header_logo_path = trim((string) ($school_header['logo_path'] ?? ''));
$school_logo = trim((string) ($school_setting['image'] ?? ''));
$admitcard_values = (array) ($admitcard ?? array());
$admitcard_value = function ($field, $default = '') use ($admitcard_values) {
    return array_key_exists($field, $admitcard_values) ? $admitcard_values[$field] : $default;
};
$admitcard_field_enabled = function ($field, $default = false) use ($admitcard_values) {
    return array_key_exists($field, $admitcard_values) ? (int) $admitcard_values[$field] === 1 : $default;
};
$template_left_logo = trim((string) $admitcard_value('left_logo'));
$template_right_logo = trim((string) $admitcard_value('right_logo'));
$template_background = trim((string) $admitcard_value('background_img'));
$template_sign = trim((string) $admitcard_value('sign'));
$configured_logo_url = $school_header_logo_path !== ''
    ? base_url(ltrim($school_header_logo_path, '/\\'))
    : ($school_logo !== '' ? base_url('uploads/school_content/logo/' . rawurlencode($school_logo)) : '');
$logo_url = $template_left_logo !== ''
    ? base_url('uploads/admit_card/' . rawurlencode($template_left_logo))
    : $configured_logo_url;
$right_logo_url = $template_right_logo !== '' ? base_url('uploads/admit_card/' . rawurlencode($template_right_logo)) : '';
$background_url = $template_background !== '' ? base_url('uploads/admit_card/' . rawurlencode($template_background)) : '';
$sign_url = $template_sign !== '' ? base_url('uploads/admit_card/' . rawurlencode($template_sign)) : '';
$exam_title = !empty($exam->exam) ? $exam->exam : (!empty($admitcard->title) ? $admitcard->title : '');
$session_label = trim((string) ($exam->session ?? $school_setting['session'] ?? ''));
$exam_heading = $exam_title !== '' && $session_label !== ''
    ? $exam_title . ' - ' . $session_label
    : ($exam_title !== '' ? $exam_title : $session_label);
$display_exam_time = trim((string) ($display_exam_time ?? ''));
$school_date_format = $this->customlib->getSchoolDateFormat();
$admit_date = function ($value) use ($school_date_format) {
    $value = trim((string) $value);
    if ($value === '' || strpos($value, '0000-00-00') === 0) return '-';
    $stamp = strtotime($value);
    return $stamp === false ? $value : date($school_date_format, $stamp);
};
$admit_time = function ($value) {
    $value = trim((string) $value);
    if ($value === '') return '-';
    $stamp = strtotime($value);
    return $stamp === false ? $value : date('h:i A', $stamp);
};
$admit_day = function ($value) {
    $value = trim((string) $value);
    if ($value === '' || strpos($value, '0000-00-00') === 0) return '-';
    $stamp = strtotime($value);
    return $stamp === false ? '-' : date('l', $stamp);
};
$show_student_name = $admitcard_field_enabled('is_name', true);
$show_father_name = $admitcard_field_enabled('is_father_name', true);
$show_mother_name = $admitcard_field_enabled('is_mother_name');
$show_dob = $admitcard_field_enabled('is_dob', true);
$show_admission_no = $admitcard_field_enabled('is_admission_no', true);
$show_roll_no = $admitcard_field_enabled('is_roll_no', true);
$show_address = $admitcard_field_enabled('is_address');
$show_gender = $admitcard_field_enabled('is_gender');
$show_photo = $admitcard_field_enabled('is_photo');
$show_class = $admitcard_field_enabled('is_class', true);
$show_section = $admitcard_field_enabled('is_section', true);
?>
<style>
@page { size: A4 portrait; margin: 8mm; }
* { box-sizing: border-box; }
html, body { margin: 0; padding: 0; }
body { color: #000; background: #fff; font-family: Arial, Helvetica, sans-serif; }
.admit-page {
    width: 194mm; height: 280mm; margin: 0 auto;
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
    grid-template-rows: repeat(2, 137mm); gap: 6mm;
    break-after: page; page-break-after: always;
}
.admit-page:last-of-type { break-after: auto; page-break-after: auto; }
.admit-page.two-card { grid-template-columns: minmax(0, 1fr); }
.admit-card {
    min-width: 0; height: 137mm; border: .45mm solid #111; border-radius: 5mm;
    background: #fff; overflow: hidden; display: flex; flex-direction: column;
    background-position: center; background-repeat: no-repeat; background-size: cover;
    break-inside: avoid; page-break-inside: avoid;
}
.school-head {
    display: grid; grid-template-columns: 16mm minmax(0, 1fr);
    align-items: center; gap: 3mm; padding: 3mm 4mm 1.4mm;
}
.school-head.no-logo { grid-template-columns: minmax(0, 1fr); }
.school-head.has-right-logo { grid-template-columns: minmax(0, 1fr) 16mm; }
.school-head.has-left-logo.has-right-logo { grid-template-columns: 16mm minmax(0, 1fr) 16mm; }
.school-logo { width: 16mm; height: 16mm; object-fit: contain; }
.school-title { min-width: 0; text-align: center; overflow-wrap: anywhere; }
.school-title h2 { margin: 0 0 .7mm; font-size: 12px; line-height: 1.12; letter-spacing: 0; font-weight: 800; }
.school-title p { margin: .25mm 0 0; font-size: 7.4px; line-height: 1.18; }
.school-meta { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1fr); gap: 2mm; min-height: 4mm; padding: 0 4mm 1.6mm; font-size: 7px; }
.school-meta span:nth-child(2) { text-align: center; }
.school-meta span:last-child { text-align: right; }
.document-band { position: relative; border-top: .35mm solid #111; border-bottom: .35mm solid #111; padding: 1.3mm 4mm 1.5mm; text-align: center; }
.exam-title { margin: 0 11mm .7mm; min-height: 3mm; font-size: 9px; font-weight: 800; line-height: 1.15; overflow-wrap: anywhere; text-transform: uppercase; }
.document-heading { position: relative; min-height: 3.5mm; }
.document-heading h3 { margin: 0; font-size: 10.5px; letter-spacing: 0; }
.header-exam-time { position: absolute; right: 0; bottom: 0; font-size: 7px; white-space: nowrap; }
.student-summary { padding: 2.2mm 4mm 1.5mm; display: grid; grid-template-columns: minmax(0, 1fr); gap: 3mm; }
.student-summary.with-photo { grid-template-columns: minmax(0, 1fr) 18mm; align-items: start; }
.student-info { min-width: 0; display: grid; grid-template-columns: minmax(0, 1.23fr) minmax(0, .95fr); gap: 1.2mm 4mm; font-size: 8px; }
.student-info.single-column { grid-template-columns: minmax(0, 1fr); }
.student-column { min-width: 0; display: grid; gap: 1.1mm; }
.info-line { display: grid; grid-template-columns: 21mm minmax(0, 1fr); gap: 1mm; align-items: baseline; min-width: 0; line-height: 1.25; }
.info-line span { font-size: 7.5px; white-space: nowrap; }
.info-line b { min-width: 0; overflow-wrap: anywhere; border-bottom: .2mm dotted #444; font-weight: 800; }
.student-name { grid-column: 1 / -1; grid-template-columns: 28mm minmax(0, 1fr); gap: 1.4mm; }
.student-name b { font-size: 9px; text-transform: uppercase; }
.student-address { grid-column: 1 / -1; }
.student-photo { width: 18mm; height: 22mm; object-fit: cover; border: .25mm solid #111; background: #fff; }
.subject-wrap { padding: 0 4mm; flex: 1 0 auto; }
.schedule-content { display: grid; grid-template-columns: minmax(0, 1.5fr) minmax(25mm, .9fr); gap: 2.3mm; align-items: start; }
.subject-table { width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 7.5px; }
.subject-table th { border: .25mm solid #111; padding: .8mm .6mm; text-align: left; font-size: 7px; background: #f0f0f0; }
.subject-table td { border: .2mm solid #555; padding: .9mm .6mm; line-height: 1.15; vertical-align: middle; overflow-wrap: anywhere; }
.subject-table .serial { text-align: center; width: 8%; }
.subject-table .subject-name { width: 33%; font-weight: 800; }
.subject-table .day-column { width: 21%; }
.subject-table .date-column { width: 20%; }
.subject-table .time-column { width: 18%; }
.subject-table:not(.with-time) .subject-name { width: 40%; }
.subject-table:not(.with-time) .day-column { width: 22%; }
.subject-table:not(.with-time) .date-column { width: 30%; }
.subject-table .date-value, .subject-table .time-value { white-space: nowrap; }
.instructions { border-left: .35mm solid #7d293c; padding: .4mm 0 .4mm 2mm; font-size: 6.8px; line-height: 1.22; }
.exam-time { margin: 0 0 .7mm; font-size: 7px; font-weight: 800; }
.instructions h4 { margin: 0 0 .8mm; font-size: 7.5px; }
.instructions ol { margin: 0; padding-left: 3.2mm; }
.instructions li { margin: 0 0 .7mm; }
.card-approval { margin: auto 4mm 0; padding: 1mm 0 2.5mm; flex: 0 0 19mm; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: end; gap: 8mm; }
.signature { text-align: center; border-top: .25mm solid #111; padding-top: .9mm; font-size: 6.8px; }
.signature.has-template-signature { position: relative; padding-top: 7mm; }
.template-signature { position: absolute; width: 100%; max-width: 18mm; max-height: 6mm; object-fit: contain; left: 50%; bottom: 3mm; transform: translateX(-50%); }
.compact .subject-table td { padding-top: .45mm; padding-bottom: .45mm; font-size: 7px; }
.compact .student-info { padding-top: 1.5mm; padding-bottom: 1mm; gap: .8mm 3mm; }
.compact .instructions { font-size: 6.2px; }
.compact .instructions li { margin-bottom: .3mm; }
.compact .card-approval { flex-basis: 17mm; }
.two-card .school-head { grid-template-columns: 21mm minmax(0, 1fr); padding: 3.5mm 6mm 1.8mm; gap: 4mm; }
.two-card .school-head.no-logo { grid-template-columns: minmax(0, 1fr); }
.two-card .school-logo { width: 21mm; height: 20mm; }
.two-card .school-title h2 { font-size: 17px; }
.two-card .school-title p { font-size: 9px; }
.two-card .school-meta { padding-left: 6mm; padding-right: 6mm; font-size: 8px; }
.two-card .document-band { padding: 1.8mm 6mm; }
.two-card .document-heading h3 { font-size: 14px; }
.two-card .exam-title { font-size: 11px; }
.two-card .header-exam-time { font-size: 9px; }
.two-card .student-summary { padding: 2.8mm 6mm 2mm; gap: 5mm; }
.two-card .student-summary.with-photo { grid-template-columns: minmax(0, 1fr) 26mm; }
.two-card .student-info { gap: 1.6mm 9mm; font-size: 10px; }
.two-card .info-line { grid-template-columns: 27mm minmax(0, 1fr); }
.two-card .info-line span { font-size: 9px; }
.two-card .student-name b { font-size: 12px; }
.two-card .student-photo { width: 26mm; height: 32mm; }
.two-card .subject-wrap { padding: 0 6mm; }
.two-card .schedule-content { grid-template-columns: minmax(0, 1.55fr) minmax(48mm, .8fr); gap: 5mm; }
.two-card .subject-table { font-size: 10px; }
.two-card .subject-table th { padding: 1mm .9mm; font-size: 9px; }
.two-card .subject-table td { padding: 1.05mm .9mm; }
.two-card .instructions { font-size: 8.5px; padding-left: 3mm; }
.two-card .instructions h4 { font-size: 10px; }
.two-card .instructions li { margin-bottom: 1.2mm; }
.two-card .card-approval { margin-left: 6mm; margin-right: 6mm; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18mm; flex-basis: 24mm; }
.two-card .signature { font-size: 9px; }
.two-card .signature.has-template-signature { padding-top: 10mm; }
.two-card .template-signature { max-width: 28mm; max-height: 9mm; bottom: 4mm; }
.admit-page.six-card { grid-template-rows: repeat(3, 90mm); gap: 5mm 6mm; }
.six-card .admit-card { height: 90mm; }
.six-card .school-head { padding: 1.3mm 2.5mm .6mm; grid-template-columns: 10mm minmax(0, 1fr); gap: 1.5mm; }
.six-card .school-head.no-logo { grid-template-columns: minmax(0, 1fr); }
.six-card .school-logo { width: 10mm; height: 10mm; }
.six-card .school-title h2 { font-size: 10.5px; margin-bottom: .5mm; }
.six-card .school-title p { font-size: 7px; margin-top: .2mm; }
.six-card .school-meta { min-height: 2.5mm; padding: 0 2.5mm .7mm; font-size: 6px; }
.six-card .document-band { padding: .8mm 2.5mm; }
.six-card .document-heading h3 { font-size: 10px; }
.six-card .exam-title { font-size: 8px; margin-bottom: .4mm; }
.six-card .header-exam-time { right: 0; bottom: 0; font-size: 6px; }
.six-card .student-summary { padding: 1.2mm 2.5mm .9mm; gap: 1.5mm; }
.six-card .student-summary.with-photo { grid-template-columns: minmax(0, 1fr) 12mm; }
.six-card .student-info { gap: .6mm 2mm; font-size: 8px; }
.six-card .student-column { gap: .5mm; }
.six-card .info-line { grid-template-columns: 14mm minmax(0, 1fr); }
.six-card .info-line span { font-size: 6.7px; }
.six-card .student-name { grid-template-columns: 17mm minmax(0, 1fr); gap: .7mm; }
.six-card .student-name span { font-size: 5.8px; white-space: normal; }
.six-card .student-name b { font-size: 9px; }
.six-card .student-photo { width: 12mm; height: 15mm; }
.six-card .subject-wrap { padding: 0 2.5mm; }
.six-card .schedule-content { display: block; }
.six-card .instructions { display: block; border-left: 0; border-top: .2mm solid #7d293c; margin-top: .8mm; padding: .5mm 0 0; font-size: 6px; line-height: 1.12; }
.six-card .exam-time { margin: 0 0 .35mm; font-size: 6.3px; }
.six-card .instructions h4 { margin: 0 0 .35mm; font-size: 6.5px; }
.six-card .instructions ol { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .35mm 1.6mm; margin: 0; padding: 0; list-style-position: inside; }
.six-card .instructions li { display: list-item; margin: 0; }
.six-card.instructions-hidden .instructions { display: none; }
.six-card .subject-table th { padding: .45mm .55mm; font-size: 6.5px; }
.six-card .subject-table td { padding: .35mm .55mm; font-size: 7px; }
.six-card .card-approval { flex-basis: 14mm; margin: 1mm 2.5mm 0; padding-bottom: 1.2mm; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6mm; }
.six-card .signature { font-size: 7px; padding-top: .7mm; }
.six-card .signature.has-template-signature { padding-top: 5mm; }
.six-card .template-signature { max-width: 12mm; max-height: 4mm; bottom: 2.2mm; }
.six-card.compact .school-head { padding-top: 1mm; padding-bottom: 1mm; }
.six-card.compact .student-summary { padding-top: 1mm; padding-bottom: 1mm; }
.six-card.compact .subject-table td { padding-top: .1mm; padding-bottom: .1mm; font-size: 7px; }
.admit-card, .school-title h2, .school-title p, .school-meta, .header-exam-time,
.exam-title, .document-heading h3, .info-line span, .info-line b,
.subject-table th, .subject-table td, .instructions, .signature { color: #000; font-weight: 700; }
@media screen { body { background: #e8ecec; } .admit-page { margin: 8mm auto; } }
@media print { html, body { width: auto; background: #fff; } .admit-page { margin: 0; } }
</style>
<?php if (!empty($student_details)) {
    $card_index = 0;
    foreach ($student_details as $student_value) {
        $student_stream_id = isset($student_value->StreamId) ? (int) $student_value->StreamId : 0;
        $student_exam_subjects = $student_stream_id > 0 && isset($exam_subjects_by_stream[$student_stream_id])
            ? $exam_subjects_by_stream[$student_stream_id]
            : $exam_subjects;
        if ($card_index % $cards_per_page === 0) {
            if ($card_index > 0) echo '</div>';
            echo '<div class="admit-page ' . $layout_class . ($subject_count > 8 ? ' compact' : '') . (($cards_per_page === 6 && $subject_count > 8) ? ' instructions-hidden' : '') . '">';
        }
        $student_name = trim((string) $student_value->firstname . ' ' . (string) $student_value->lastname);
        $student_address = trim((string) ($student_value->current_address ?? ''));
        if ($student_address === '') $student_address = trim((string) ($student_value->permanent_address ?? ''));
        $student_photo_path = trim((string) ($student_value->image ?? ''));
        $student_photo_url = preg_match('#^https?://#i', $student_photo_path)
            ? $student_photo_path
            : base_url($student_photo_path !== '' ? ltrim($student_photo_path, '/\\') : 'uploads/student_images/no_image.png');
        $has_left_details = $show_father_name || $show_mother_name || $show_admission_no;
        $has_right_details = $show_roll_no || $show_dob || $show_gender || $show_class || $show_section || !empty($student_value->stream_name);
        $class_section_label = $show_class && $show_section ? 'Class / Sec.' : ($show_class ? 'Class' : 'Section');
        $class_section_value = $show_class && $show_section
            ? $student_value->class . ' / ' . $student_value->section
            : ($show_class ? $student_value->class : $student_value->section);
?>
<div class="admit-card<?php echo $background_url !== '' ? ' has-template-background' : ''; ?>"<?php if ($background_url !== '') { ?> style="background-image: url('<?php echo html_escape($background_url); ?>');"<?php } ?>>
    <div class="school-head<?php echo $logo_url === '' ? ' no-logo' : ' has-left-logo'; ?><?php echo $right_logo_url !== '' ? ' has-right-logo' : ''; ?>">
        <?php if ($logo_url !== '') { ?><img class="school-logo" src="<?php echo html_escape($logo_url); ?>" alt="School Logo"><?php } ?>
        <div class="school-title">
            <h2><?php echo html_escape(strtoupper($school_name)); ?></h2>
            <?php if ($school_address !== '') { ?><p><?php echo nl2br(html_escape($school_address)); ?></p><?php } ?>
        </div>
        <?php if ($right_logo_url !== '') { ?><img class="school-logo" src="<?php echo html_escape($right_logo_url); ?>" alt="School Logo"><?php } ?>
    </div>
    <div class="school-meta">
        <span><?php echo $school_code !== '' ? 'School Code : ' . html_escape($school_code) : ''; ?></span>
        <span><?php echo $school_dise_code !== '' ? 'DISE Code : ' . html_escape($school_dise_code) : ''; ?></span>
        <span><?php echo $school_phone !== '' ? 'Contact No. : ' . html_escape($school_phone) : ''; ?></span>
    </div>
    <div class="document-band">
        <p class="exam-title"><?php echo html_escape($exam_heading); ?></p>
        <div class="document-heading"><h3>ADMIT CARD</h3><?php if ($display_exam_time !== '') { ?><span class="header-exam-time">Exam Time: <?php echo html_escape($display_exam_time); ?></span><?php } ?></div>
    </div>
    <div class="student-summary<?php echo $show_photo ? ' with-photo' : ''; ?>">
        <div class="student-info<?php echo !$has_left_details || !$has_right_details ? ' single-column' : ''; ?>">
            <?php if ($show_student_name) { ?><div class="info-line student-name"><span>Candidate's Name</span><b><?php echo html_escape($student_name); ?></b></div><?php } ?>
            <?php if ($has_left_details) { ?><div class="student-column">
                <?php if ($show_father_name) { ?><div class="info-line"><span>Father's Name</span><b><?php echo html_escape($student_value->father_name ?? ''); ?></b></div><?php } ?>
                <?php if ($show_mother_name) { ?><div class="info-line"><span>Mother's Name</span><b><?php echo html_escape($student_value->mother_name ?? ''); ?></b></div><?php } ?>
                <?php if ($show_admission_no) { ?><div class="info-line"><span>Scholar No.</span><b><?php echo html_escape($student_value->admission_no ?? ''); ?></b></div><?php } ?>
            </div><?php } ?>
            <?php if ($has_right_details) { ?><div class="student-column">
                <?php if ($show_roll_no) { ?><div class="info-line"><span>Roll No.</span><b><?php echo (int) ($student_value->new_roll_no ?? 0) > 0 ? html_escape($student_value->new_roll_no) : '-'; ?></b></div><?php } ?>
                <?php if ($show_dob) { ?><div class="info-line"><span>Date of Birth</span><b><?php echo html_escape($admit_date($student_value->dob ?? '')); ?></b></div><?php } ?>
                <?php if ($show_gender) { ?><div class="info-line"><span>Gender</span><b><?php echo html_escape($student_value->gender ?? ''); ?></b></div><?php } ?>
                <?php if ($show_class || $show_section) { ?><div class="info-line"><span><?php echo $class_section_label; ?></span><b><?php echo html_escape($class_section_value); ?></b></div><?php } ?>
                <?php if (!empty($student_value->stream_name)) { ?><div class="info-line"><span>Stream</span><b><?php echo html_escape($student_value->stream_name); ?></b></div><?php } ?>
            </div><?php } ?>
            <?php if ($show_address) { ?><div class="info-line student-address"><span>Address</span><b><?php echo html_escape($student_address); ?></b></div><?php } ?>
        </div>
        <?php if ($show_photo) { ?><img class="student-photo" src="<?php echo html_escape($student_photo_url); ?>" alt="Student Photo"><?php } ?>
    </div>
    <div class="subject-wrap">
        <div class="schedule-content">
            <table class="subject-table<?php echo $display_exam_time === '' ? ' with-time' : ''; ?>">
                <thead><tr><th class="serial">S. No.</th><th class="subject-name">Subject</th><th class="day-column">Day</th><th class="date-column">Date</th><?php if ($display_exam_time === '') { ?><th class="time-column">Time</th><?php } ?></tr></thead>
                <tbody>
                <?php foreach ((array) $student_exam_subjects as $subject_index => $subject) { ?>
                    <tr><td class="serial"><?php echo (int) $subject_index + 1; ?></td>
                        <td class="subject-name"><?php echo html_escape($subject->subject_name); ?></td>
                        <td><?php echo html_escape($admit_day($subject->date_from)); ?></td>
                        <td class="date-value"><?php echo html_escape($admit_date($subject->date_from)); ?></td><?php if ($display_exam_time === '') { ?><td class="time-value"><?php echo html_escape($admit_time($subject->time_from ?? '')); ?></td><?php } ?></tr>
                <?php } ?>
                </tbody>
            </table>
            <aside class="instructions">
                <h4>General Instructions</h4>
                <ol>
                    <li>Use of unfair means or smuggling out an answer script will cancel the entire examination.</li>
                    <li>Students should bring this admit card every day during the examination.</li>
                    <li>Students must deposit all dues before commencement of the examination.</li>
                    <li>Students should reach the examination hall 30 minutes before time.</li>
                </ol>
            </aside>
        </div>
    </div>
    <div class="card-approval">
        <div class="signature">Class Teacher</div>
        <div class="signature<?php echo $sign_url !== '' ? ' has-template-signature' : ''; ?>"><?php if ($sign_url !== '') { ?><img class="template-signature" src="<?php echo html_escape($sign_url); ?>" alt="Principal Signature"><?php } ?>Principal</div>
    </div>
</div>
<?php $card_index++; }
    if ($card_index > 0) echo '</div>';
} ?>
