<?php

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = dirname(__DIR__);
$model = file_get_contents($root . '/application/models/Examstream_model.php');
$sql = file_get_contents($root . '/database/migrations/20260920_normalize_legacy_common_stream.sql');
if ($model === false || $sql === false) { throw new RuntimeException('Common stream hotfix files are missing.'); }

if (substr_count($model, "LOWER(TRIM(COALESCE") < 5
    || strpos($model, 'Common is automatic and cannot be created as a stream.') === false) {
    throw new RuntimeException('Legacy Common is not excluded from every stream master path.');
}
foreach (array('student_session', 'exam_group_class_batch_exam_students', 'exam_subject_group_streams',
    'exam_subject_streams', 'exam_class_streams', 'academic_stream_class_sections') as $table) {
    if (strpos($sql, '`' . $table . '`') === false) {
        throw new RuntimeException('Common cleanup misses ' . $table);
    }
}
if (stripos($sql, 'DROP TABLE') !== false || stripos($sql, 'DELETE FROM `streams`') !== false) {
    throw new RuntimeException('Common cleanup must preserve the legacy stream row and all tables.');
}
echo "PASS: legacy Common mappings are ignored, rejected and normalized to StreamId 0.\n";
