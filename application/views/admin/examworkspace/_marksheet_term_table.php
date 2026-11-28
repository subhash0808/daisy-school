<?php
$term_blocks = $student_exam_blocks;
$header_maximum = $max_marks_display === 'header';
$score_heading = $grade_report ? 'Grade' : 'Obt.';
$score_column_count = $score_both ? 2 : 1;
$final_header_maximum = !empty($core_subjects) && isset($core_subjects[0]['final_maximum'])
    ? (float) $core_subjects[0]['final_maximum'] : 0.0;
$exam_core_totals = array();

foreach ($term_blocks as &$term_block) {
    $term_block['column_span'] = ($header_maximum ? 0 : 1) + $score_column_count;
    $term_block['subject_maximum'] = 0.0;
    foreach ($term_block['exams'] as &$exam) {
        $exam_score_columns = ($exam['has_practical'] ? 2 : 1) * $score_column_count;
        $exam['column_span'] = ($header_maximum ? 0 : 1) + $exam_score_columns;
        $term_block['column_span'] += $exam['column_span'];
        $maximum_labels = array();
        foreach ($student_exam_rows as $subject_exam_rows) {
            foreach ($subject_exam_rows as $candidate_row) {
                if ((int) $candidate_row['exam_id'] === (int) $exam['id']) {
                    $label = exam_max_cell($candidate_row);
                    if ($label !== '-') $maximum_labels[$label] = true;
                }
            }
        }
        $maximum_labels = array_keys($maximum_labels);
        $exam['maximum_label'] = count($maximum_labels) === 1 ? $maximum_labels[0] : (empty($maximum_labels) ? '-' : 'Varies');
    }
    unset($exam);
    if (!empty($core_subjects)) {
        $first_subject_id = (int) $core_subjects[0]['subject_id'];
        $first_subject_rows = isset($student_exam_rows[$first_subject_id]) ? $student_exam_rows[$first_subject_id] : array();
        foreach ($first_subject_rows as $candidate_row) {
            if (in_array((int) $candidate_row['exam_id'], $term_block['include_ids'], true)) {
                $term_block['subject_maximum'] += exam_max_total($candidate_row);
            }
        }
    }
}
unset($term_block);

foreach ($core_subjects as $subject) {
    $subject_id = (int) $subject['subject_id'];
    foreach (isset($student_exam_rows[$subject_id]) ? $student_exam_rows[$subject_id] : array() as $row) {
        $exam_id = (int) $row['exam_id'];
        if (!isset($exam_core_totals[$exam_id])) {
            $exam_core_totals[$exam_id] = array('max'=>0.0,'theory_max'=>0.0,'practical_max'=>0.0,'theory'=>0.0,'practical'=>0.0);
        }
        $exam_core_totals[$exam_id]['max'] += exam_max_total($row);
        $exam_core_totals[$exam_id]['theory_max'] += (float) $row['theory_max_marks'] > 0 ? (float) $row['theory_max_marks'] : (float) $row['max_marks'];
        $exam_core_totals[$exam_id]['practical_max'] += (float) $row['practical_max_marks'];
        if (!exam_is_absent($row)) {
            $exam_core_totals[$exam_id]['theory'] += (float) ($row['theory_marks'] !== null ? $row['theory_marks'] : $row['get_marks']);
            if ((float) $row['practical_max_marks'] > 0 && $row['practical_marks'] !== null) {
                $exam_core_totals[$exam_id]['practical'] += (float) $row['practical_marks'];
            }
        }
    }
}

$term_table_columns = 1 + ($header_maximum ? 1 : 2) + $score_column_count;
foreach ($term_blocks as $term_block) $term_table_columns += $term_block['column_span'];

$render_score_cells = function ($obtained, $maximum, $is_absent = false) use ($score_both, $grade_report, $exam_type, $grade_ranges) {
    if ($is_absent) {
        echo '<td>ABS</td>';
        if ($score_both) echo '<td>ABS</td>';
        return;
    }
    if ($score_both) {
        $grade = (float) $maximum > 0 ? exam_grade_from_ranges(((float) $obtained * 100) / (float) $maximum, $exam_type, $grade_ranges) : null;
        echo '<td>' . ((float) $maximum > 0 ? exam_mark_number($obtained) : '-') . '</td>';
        echo '<td>' . html_escape($grade === null ? '-' : $grade) . '</td>';
        return;
    }
    echo '<td>' . html_escape(exam_score_display($obtained, $maximum, $grade_report, $exam_type, $grade_ranges)) . '</td>';
};

$render_term_subject = function ($subject, $include_final) use ($term_blocks, $student_exam_rows, $header_maximum, $score_both, $render_score_cells) {
    $subject_id = (int) $subject['subject_id'];
    $by_exam = array();
    foreach (isset($student_exam_rows[$subject_id]) ? $student_exam_rows[$subject_id] : array() as $row) {
        $by_exam[(int) $row['exam_id']] = $row;
    }
    echo '<tr><td>' . html_escape($subject['subject_name']) . '</td>';
    foreach ($term_blocks as $term_block) {
        $term_maximum = 0.0;
        $term_obtained = 0.0;
        foreach ($term_block['exams'] as $exam) {
            $row = isset($by_exam[(int) $exam['id']]) ? $by_exam[(int) $exam['id']] : null;
            if ($row && in_array((int) $exam['id'], $term_block['include_ids'], true)) {
                $term_maximum += exam_max_total($row);
                $term_obtained += exam_obtained_total($row);
            }
            if (!$header_maximum) echo '<td>' . exam_max_cell($row) . '</td>';
            if ($exam['has_practical']) {
                $render_score_cells($row ? (float) ($row['theory_marks'] !== null ? $row['theory_marks'] : $row['get_marks']) : 0, $row ? ((float) $row['theory_max_marks'] > 0 ? (float) $row['theory_max_marks'] : (float) $row['max_marks']) : 0, $row && exam_is_absent($row));
                $render_score_cells($row && $row['practical_marks'] !== null ? (float) $row['practical_marks'] : 0, $row ? (float) $row['practical_max_marks'] : 0, $row && exam_is_absent($row));
            } else {
                $render_score_cells($row ? exam_obtained_total($row) : 0, $row ? exam_max_total($row) : 0, $row && exam_is_absent($row));
            }
        }
        if (!$header_maximum) echo '<td>' . exam_mark_number($term_maximum) . '</td>';
        $render_score_cells($term_obtained, $term_maximum);
    }
    if ($include_final) {
        $maximum = isset($subject['final_maximum']) ? (float) $subject['final_maximum'] : 0.0;
        $obtained = isset($subject['final_obtained']) ? (float) $subject['final_obtained'] : 0.0;
        if (!$header_maximum) echo '<td>' . exam_mark_number($maximum) . '</td>';
        $render_score_cells($obtained, $maximum);
        echo '<td>' . (!empty($subject['is_failed']) ? html_escape($subject['fail_reason']) : '') . '</td>';
    } else {
        if (!$header_maximum) echo '<td></td>';
        echo '<td></td>';
        if ($score_both) echo '<td></td>';
        echo '<td></td>';
    }
    echo '</tr>';
};
?>
<section class="academic-section combined-term-section"><h4>PART - B &nbsp; ACADEMIC PERFORMANCE</h4>
    <table class="academic-table combined-term-table">
        <colgroup><col class="term-subject-column"><col span="<?php echo max(1, (int) $term_table_columns - 1); ?>"></colgroup>
        <thead>
            <tr><th rowspan="3">Subject</th><?php foreach ($term_blocks as $term_block) { ?><th colspan="<?php echo (int) $term_block['column_span']; ?>" class="term-heading"><?php echo html_escape($term_block['title']); ?></th><?php } ?><th colspan="<?php echo ($header_maximum ? 1 : 2) + $score_column_count; ?>" class="final-heading">Final Result</th></tr>
            <tr><?php foreach ($term_blocks as $term_block) { foreach ($term_block['exams'] as $exam) { ?><th colspan="<?php echo (int) $exam['column_span']; ?>"><?php echo html_escape($exam['name']); ?><?php if ($header_maximum) { ?><small>(<?php echo html_escape($exam['maximum_label']); ?> M)</small><?php } ?></th><?php } ?><th colspan="<?php echo ($header_maximum ? 0 : 1) + $score_column_count; ?>"><?php echo html_escape($term_block['title']); ?> Total<?php if ($header_maximum) { ?><small>(<?php echo exam_mark_number($term_block['subject_maximum']); ?> M)</small><?php } ?></th><?php } ?><th colspan="<?php echo ($header_maximum ? 1 : 2) + $score_column_count; ?>">Overall<?php if ($header_maximum) { ?><small>(<?php echo exam_mark_number($final_header_maximum); ?> M)</small><?php } ?></th></tr>
            <tr><?php foreach ($term_blocks as $term_block) { foreach ($term_block['exams'] as $exam) { if (!$header_maximum) { ?><th>Max</th><?php } if ($exam['has_practical']) { if($score_both){ ?><th>Th Obt.</th><th>Th Grade</th><th>Pr Obt.</th><th>Pr Grade</th><?php }else{ ?><th>Th <?php echo $score_heading; ?></th><th>Pr <?php echo $score_heading; ?></th><?php } } else { if($score_both){ ?><th>Obt.</th><th>Grade</th><?php }else{ ?><th><?php echo $score_heading; ?></th><?php } } } if (!$header_maximum) { ?><th>Max</th><?php } if($score_both){ ?><th>Obt.</th><th>Grade</th><?php }else{ ?><th><?php echo $score_heading; ?></th><?php } } if (!$header_maximum) { ?><th>Max</th><?php } if($score_both){ ?><th>Obt.</th><th>Grade</th><?php }else{ ?><th><?php echo $score_heading; ?></th><?php } ?><th>Remark</th></tr>
        </thead>
        <tbody>
            <?php foreach ($core_subjects as $subject) $render_term_subject($subject, true); ?>
            <tr class="total-row"><td>Total (Core)</td>
                <?php foreach ($term_blocks as $term_block) { $term_core_maximum=0.0;$term_core_obtained=0.0; foreach ($term_block['exams'] as $exam) { $totals=isset($exam_core_totals[(int)$exam['id']])?$exam_core_totals[(int)$exam['id']]:array('max'=>0,'theory_max'=>0,'practical_max'=>0,'theory'=>0,'practical'=>0); if(in_array((int)$exam['id'],$term_block['include_ids'],true)){$term_core_maximum+=$totals['max'];$term_core_obtained+=$totals['theory']+$totals['practical'];} if(!$header_maximum){ ?><td><?php echo exam_mark_number($totals['max']); ?></td><?php } if($exam['has_practical']){ $render_score_cells($totals['theory'],$totals['theory_max']);$render_score_cells($totals['practical'],$totals['practical_max']); }else{ $render_score_cells($totals['theory'],$totals['theory_max']); } } if(!$header_maximum){ ?><td><?php echo exam_mark_number($term_core_maximum); ?></td><?php } $render_score_cells($term_core_obtained,$term_core_maximum); } ?>
                <?php if(!$header_maximum){ ?><td><?php echo exam_mark_number($core_final['maximum']); ?></td><?php } $render_score_cells($core_final['obtained'],$core_final['maximum']); ?><td></td>
            </tr>
            <?php if (!empty($additional_subjects)) { ?><tr class="additional-heading"><td colspan="<?php echo (int) $term_table_columns; ?>">Additional Subjects (not included in Total or Final Result)</td></tr><?php foreach ($additional_subjects as $subject) $render_term_subject($subject, false); } ?>
        </tbody>
    </table>
</section>
