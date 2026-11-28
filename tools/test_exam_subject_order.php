<?php

$root = dirname(__DIR__);
$errors = array();

function requireText($path, $needle, $label)
{
    global $errors;
    $text = file_get_contents($path);
    if ($text === false || strpos($text, $needle) === false) {
        $errors[] = $label;
    }
}

function forbidText($path, $needle, $label)
{
    global $errors;
    $text = file_get_contents($path);
    if ($text !== false && strpos($text, $needle) !== false) {
        $errors[] = $label;
    }
}

requireText($root . '/application/views/admin/examgroup/_partialexamSubjects.php', 'name="subject_order_', 'subject setup must expose an order input');
requireText($root . '/application/views/admin/examgroup/_partialexamSubjects.php', 'Class Order', 'exam subject setup must label the centralized class order');
requireText($root . '/application/views/admin/examgroup/_partialexamSubjects.php', 'readonly', 'exam-level subject order must not be editable');
forbidText($root . '/application/controllers/admin/Examgroup.php', "input->post('subject_order_'", 'exam subject save must not accept an independent order');
requireText($root . '/application/controllers/admin/Examgroup.php', "['display_order']", 'exam subject save must use the class subject order');
requireText($root . '/application/controllers/admin/Classsubjectorder.php', 'saveOrder', 'academic class subject order controller must save the master sequence');
requireText($root . '/application/models/Classsubjectorder_model.php', "update('exam_group_class_batch_exam_subjects'", 'class subject master must synchronize every exam mapping');
requireText($root . '/application/views/admin/classsubjectorder/index.php', 'move-up', 'class subject order page must provide simple reorder controls');
requireText($root . '/application/models/Batchsubject_model.php', 'subject_order > 0', 'admit card and subject schedule reads must use subject order');
requireText($root . '/application/models/Examresult_model.php', 'subject_order > 0', 'legacy result reads must use subject order');
requireText($root . '/application/models/Examworkspace_model.php', "order_by('es.subject_order', 'ASC')", 'workspace marksheets and entries must use subject order');
requireText($root . '/database/migrations/20260912_exam_subject_order.sql', 'tmp_exam_subject_order', 'legacy zero subject orders must be backfilled');
requireText($root . '/database/migrations/20260912_exam_subject_order.sql', 'idx_exam_subject_scope_order', 'subject order lookup index must be present');
requireText($root . '/database/migrations/20260912_academic_class_subject_order.sql', 'academic_class_subject_orders', 'central class-section subject order table must be deployable');

if (!empty($errors)) {
    fwrite(STDERR, "Exam subject order regression failed:\n- " . implode("\n- ", $errors) . "\n");
    exit(1);
}

echo "Exam subject order regression passed.\n";
