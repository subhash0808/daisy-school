<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

function gradeMatrixCheck($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}

try {
    $root = dirname(__DIR__);
    $model = file_get_contents($root . '/application/models/Examworkspace_model.php');
    $view = file_get_contents($root . '/application/views/admin/examworkspace/grades.php');
    gradeMatrixCheck(substr_count($model, "->where('est.exam_group_class_batch_exam_id', (int) \$exam_id)") >= 2, 'Grade and marks reload queries must remain limited to the selected exam.');
    gradeMatrixCheck(strpos($model, "\$grade_value === '' && \$remark === '' && empty(\$existing)") !== false, 'Blank grade cells should not create empty result rows.');
    gradeMatrixCheck(strpos($view, 'data-field-name=') !== false && strpos($view, "removeAttr('name')") !== false, 'Blank grade remarks still consume POST variables.');
    gradeMatrixCheck(strpos($view, 'name="grades[') !== false, 'Grade values are not posted.');
    echo "PASS: grade matrix keeps blank remarks out of POST, scopes reload to the selected exam and avoids empty grade rows. No DB accessed.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
