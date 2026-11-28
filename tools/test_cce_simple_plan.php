<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

function cceCheck($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}

try {
    $root = dirname(__DIR__);
    $view = file_get_contents($root . '/application/views/admin/examworkspace/cce.php');
    $controller = file_get_contents($root . '/application/controllers/admin/Examworkspace.php');
    $model = file_get_contents($root . '/application/models/Examworkspace_model.php');
    cceCheck(strpos($view, 'name="class_ids[]"') !== false && strpos($view, 'type="checkbox"') !== false, 'Class group checklist is missing.');
    cceCheck(strpos($view, 'name="class_group_id"') !== false && strpos($view, 'New Class Group') !== false, 'Class group master selection is missing.');
    cceCheck(strpos($view, 'name="exam_group_id"') !== false, 'Exam group selection is missing.');
    cceCheck(strpos($view, 'name="weightages[') !== false && strpos($view, 'reset_weightage') !== false, 'Exam weightage and reset workflow is missing.');
    cceCheck(strpos($view, 'name="calculation_mode"') !== false && strpos($view, 'Actual Marks Contribution') !== false, 'School-specific calculation mode is missing.');
    cceCheck(strpos($view, 'Dynamic Exam to CCE Component Mapping') === false && strpos($view, 'Add CCE Component') === false, 'Legacy technical CCE UI is still visible.');
    cceCheck(strpos($controller, 'save_class_group') !== false && strpos($controller, 'save_weightage') !== false && strpos($controller, 'reset_weightage') !== false, 'Class group CCE actions are not handled by the controller.');
    cceCheck(strpos($model, 'exam_cce_group_exam_weights') !== false && strpos($model, 'saveCceExamWeightages') !== false, 'Class-group-specific exam weights are not persisted.');
    cceCheck(strpos($model, "w.exam_id AS id") !== false && strpos($model, "\$weightages[(int) \$row['id']]") !== false, 'Saved CCE exam rows do not use a consistent exam ID key.');
    cceCheck(strpos($model, 'getCceExamWeightages($session_id, (int) $group_class') !== false, 'Result calculation does not consume the class-group-specific exam weights.');
    cceCheck(strpos($model, 'getCceExamCalculationMode') !== false && strpos($model, "'calculation_mode' => \$calculation_mode") !== false, 'Calculation mode is not persisted in result scope.');
    echo "PASS: class group master, exam-group weightage, reset workflow and result scope wiring are present. No DB accessed.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
