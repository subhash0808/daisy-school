<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

function termPlanCheck($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}

function html_escape($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function exam_mark_number($value) { return fmod((float) $value, 1.0) === 0.0 ? (string) (int) $value : rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.'); }
function exam_is_absent($row) { return !empty($row['is_absent']); }
function exam_max_total($row) { return (float) $row['max_marks']; }
function exam_obtained_total($row) { return exam_is_absent($row) ? 0.0 : (float) $row['get_marks']; }
function exam_max_cell($row) { return $row ? exam_mark_number(exam_max_total($row)) : '-'; }
function exam_grade_from_ranges($percentage, $exam_type, $grade_ranges) { return $percentage >= 70 ? 'B-1' : 'C'; }
function exam_score_display($obtained, $maximum, $grade_report, $exam_type, $grade_ranges) { return exam_mark_number($obtained); }

try {
    $root = dirname(__DIR__);
    $model = file_get_contents($root . '/application/models/Examworkspace_model.php');
    $controller = file_get_contents($root . '/application/controllers/admin/Examworkspace.php');
    $header = file_get_contents($root . '/application/views/admin/examworkspace/header.php');
    $marksheet = file_get_contents($root . '/application/views/admin/examworkspace/marksheet.php');
    $term_table = file_get_contents($root . '/application/views/admin/examworkspace/_marksheet_term_table.php');

    termPlanCheck(strpos($model, "'marksheet_plans'") !== false, 'Plans are not isolated by exam group.');
    termPlanCheck(strpos($model, "array('auto', 'marks', 'grade', 'both')") !== false, 'Marks/grade display modes are missing.');
    termPlanCheck(strpos($model, "array('column', 'header')") !== false, 'Maximum marks display setting is missing.');
    termPlanCheck(strpos($model, "'background_opacity' => 20") !== false && strpos($model, '$background_opacity < 5 || $background_opacity > 100') !== false, 'Background opacity is not defaulted and validated.');
    termPlanCheck(strpos($model, "array('no_terms', 'terms')") !== false, 'No-term and term-based modes are missing.');
    termPlanCheck(strpos($model, "'include_in_total'") !== false, 'Per-exam term total control is missing.');
    termPlanCheck(strpos($controller, "is_uploaded_file") !== false && strpos($controller, "IMAGETYPE_PNG") !== false, 'Validated background upload is missing.');
    termPlanCheck(strpos($header, 'Marksheet Term &amp; Design Plan') !== false, 'Marksheet plan editor is missing.');
    termPlanCheck(strpos($header, 'Remove current background') !== false, 'Background removal is missing.');
    termPlanCheck(strpos($header, 'Choose Background Image') !== false && strpos($header, 'marksheetBackgroundName') !== false, 'Visible background image picker is missing.');
    termPlanCheck(strpos($header, 'marksheetBackgroundOpacity') !== false, 'Background opacity slider is missing.');
    termPlanCheck(strpos($header, 'Show in Exam Header') !== false, 'Maximum marks header option is missing.');
    termPlanCheck(strpos($marksheet, "\$term_blocks") !== false && strpos($marksheet, 'Total (Core)') !== false, 'Term grouping or core totals are missing.');
    termPlanCheck(strpos($marksheet, 'exam_obtained_total') !== false && strpos($marksheet, 'term-obtained') !== false, 'Term totals are not calculated.');
    termPlanCheck(strpos($marksheet, 'template-cbse-term-grid .academic-section') !== false && strpos($marksheet, 'template-cbse-term-grid .academic-table { width:100%') !== false, 'CBSE combined term grid does not use the full report width.');
    termPlanCheck(strpos($marksheet, '.combined-term-table .term-subject-column { width:24mm; }') !== false && strpos($marksheet, 'white-space:nowrap; font-size:7px; font-weight:700;') !== false, 'Term-grid subject names are not kept bold on one line.');
    termPlanCheck(strpos($marksheet, '.combined-term-table .term-heading { background:#f2f2f2; color:#111;') !== false, 'Term headers still use the accent-colored background.');
    termPlanCheck(strpos($model, "'cbse_split_terms' => 'CBSE Separate Term Tables'") === false, 'Duplicate CBSE Separate Term Tables option is still exposed.');
    termPlanCheck(strpos($model, "return \$template_key === 'cbse_split_terms' ? 'cbse_term_grid' : \$template_key;") !== false, 'Legacy separate-term settings are not mapped to CBSE Term Grid.');
    termPlanCheck(strpos($marksheet, 'template-cbse-split-terms') === false, 'Obsolete separate-term stylesheet is still present.');
    termPlanCheck(strpos($marksheet, 'class="report-background"') !== false, 'Background is not rendered as a printable image layer.');
    termPlanCheck(strpos($marksheet, 'number_format($background_opacity / 100') !== false, 'Saved background opacity is not applied to the report image.');
    termPlanCheck(substr_count($term_table, '<table class="academic-table combined-term-table">') === 1, 'Term plans are not rendered in one combined table.');
    termPlanCheck(strpos($term_table, 'class="term-subject-column"') !== false, 'Term-grid subject column does not have a stable width.');
    termPlanCheck(strpos($term_table, 'foreach ($term_blocks as $term_block)') !== false && strpos($term_table, 'term-heading') !== false, 'TERM I/II/III grouped headers are missing.');
    termPlanCheck(strpos($term_table, '$score_column_count = $score_both ? 2 : 1;') !== false, 'Marks + Grade does not reserve separate score columns.');
    termPlanCheck(strpos($term_table, '$render_score_cells') !== false, 'Separate obtained-mark and grade cell rendering is missing.');
    termPlanCheck(strpos($term_table, '<th>Obt.</th><th>Grade</th>') !== false, 'Marks + Grade headers are not separate.');
    termPlanCheck(strpos($term_table, 'Obt./Grade') === false, 'Combined Obt./Grade column is still present.');
    termPlanCheck(strpos($marksheet, "array_chunk(\$student_exam_list,4,true)") !== false, 'Backward-compatible flat report fallback is missing.');

    $student_exam_blocks = array(array(
        'title' => 'TERM 1',
        'include_ids' => array(1),
        'exams' => array(array('id' => 1, 'name' => 'Periodic Test', 'has_practical' => false)),
    ));
    $core_subjects = array(array(
        'subject_id' => 10,
        'subject_name' => 'HINDI',
        'final_maximum' => 10,
        'final_obtained' => 7,
        'is_failed' => false,
    ));
    $additional_subjects = array();
    $student_exam_rows = array(10 => array(array(
        'exam_id' => 1,
        'max_marks' => 10,
        'get_marks' => 7,
        'theory_max_marks' => 10,
        'theory_marks' => 7,
        'practical_max_marks' => 0,
        'practical_marks' => null,
        'is_absent' => 0,
    )));
    $max_marks_display = 'header';
    $score_both = true;
    $grade_report = false;
    $exam_type = 1;
    $grade_ranges = array(array('name' => 'B-1'));
    $core_final = array('maximum' => 10, 'obtained' => 7);
    ob_start();
    include $root . '/application/views/admin/examworkspace/_marksheet_term_table.php';
    $rendered = ob_get_clean();
    termPlanCheck(strpos($rendered, '<th>Obt.</th><th>Grade</th>') !== false, 'Rendered Marks + Grade headers are not separate.');
    termPlanCheck(strpos($rendered, '<td>7</td><td>B-1</td>') !== false, 'Rendered obtained mark and grade are not in separate cells.');
    termPlanCheck(strpos($rendered, '7 / B-1') === false, 'Rendered Marks + Grade value is still combined.');

    echo "PASS: per-exam-group term plans, no-term fallback, term totals, display modes and background controls are wired.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
