<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

define('BASEPATH', __DIR__);
require dirname(__DIR__) . '/application/libraries/Exam_result_engine.php';

function actualMarksCheck($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}

try {
    $engine = new Exam_result_engine();
    $exam_values = array(10, 5, 5, 80, 10, 5, 5, 80);
    $scores = array(8, 4, 5, 64, 9, 5, 4, 72);
    $configs = array();
    $marks = array();
    $component_map = array();
    $weightages = array();
    foreach ($exam_values as $index => $maximum) {
        $exam_id = $index + 1;
        $configs[] = array(
            'exam_subject_id' => $exam_id,
            'exam_id' => $exam_id,
            'exam_name' => 'Exam ' . $exam_id,
            'subject_id' => 1,
            'subject_name' => 'Hindi',
            'result_category' => 'core',
            'theory_max_marks' => $maximum,
            'practical_max_marks' => 0,
            'is_grade_only' => 0,
        );
        $marks[] = array(
            'student_session_id' => 1,
            'exam_subject_id' => $exam_id,
            'theory_marks' => $scores[$index],
            'practical_marks' => null,
            'get_marks' => $scores[$index],
            'attendence' => 'present',
        );
        $component_map[$exam_id] = $exam_id;
        $weightages[$exam_id] = $maximum;
    }
    $result = $engine->calculateScope(array(
        'students' => array(array('student_session_id' => 1, 'student_name' => 'Test Student')),
        'configs' => $configs,
        'marks' => $marks,
        'component_map' => $component_map,
        'weightages' => $weightages,
        'calculation_mode' => 'marks',
        'class_name' => 'I',
    ));
    actualMarksCheck(!empty($result['status']), 'Actual-marks mode rejected a school-defined total of 200.');
    actualMarksCheck(abs($result['student_results'][0]['core_maximum'] - 200) < 0.001, 'Final maximum is not 200.');
    actualMarksCheck(abs($result['student_results'][0]['core_obtained'] - array_sum($scores)) < 0.001, 'Entered marks were not counted directly.');

    echo "PASS: actual-marks mode accepts a school-defined 200 total and counts 8/10 as 8.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
