<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', dirname(__DIR__) . '/system/');
require dirname(__DIR__) . '/application/libraries/Exam_result_engine.php';

function coreOnlyCheck($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}

try {
    $scope = array(
        'students' => array(array('student_session_id' => 1, 'student_name' => 'Student One')),
        'configs' => array(),
        'marks' => array(),
        'component_map' => array(10 => 10, 11 => 11),
        'weightages' => array(10 => 50, 11 => 50),
        'exam_type' => 'school_grade_system',
        'grade_ranges' => array(
            array('exam_type' => 'school_grade_system', 'name' => 'A1', 'mark_from' => 75, 'mark_upto' => 100),
            array('exam_type' => 'school_grade_system', 'name' => 'B1', 'mark_from' => 60, 'mark_upto' => 74.99),
        ),
        'class_name' => 'I',
    );
    foreach (array(10, 11) as $exam_id) {
        $scope['configs'][] = array('exam_subject_id' => $exam_id * 10 + 1, 'exam_id' => $exam_id, 'exam_name' => 'Exam ' . $exam_id, 'subject_id' => 1, 'subject_name' => 'Hindi', 'result_category' => 'core', 'theory_max_marks' => 100, 'practical_max_marks' => 0, 'is_grade_only' => 0);
        $scope['configs'][] = array('exam_subject_id' => $exam_id * 10 + 2, 'exam_id' => $exam_id, 'exam_name' => 'Exam ' . $exam_id, 'subject_id' => 2, 'subject_name' => 'Computer', 'result_category' => 'additional', 'theory_max_marks' => 100, 'practical_max_marks' => 0, 'is_grade_only' => 0);
        $scope['marks'][] = array('student_session_id' => 1, 'exam_subject_id' => $exam_id * 10 + 1, 'attendence' => 'present', 'theory_marks' => 80, 'practical_marks' => null, 'get_marks' => null);
    }
    $result = (new Exam_result_engine())->calculateScope($scope);
    coreOnlyCheck(!empty($result['status']), 'Missing additional marks must not block a completed core result.');
    $student = $result['student_results'][0];
    coreOnlyCheck($student['core_maximum'] === 100.0 && $student['core_obtained'] === 80.0 && $student['percentage'] === 80.0, 'Additional marks inflated the core final result.');
    coreOnlyCheck($student['grade_name'] === 'A1', 'Configured /admin/grade range was not used for the final grade.');
    $subject_categories = array_column($result['subject_results'], 'result_category');
    coreOnlyCheck(in_array('additional', $subject_categories, true), 'Additional subject details should remain available for display.');
    $marksheet = file_get_contents(dirname(__DIR__) . '/application/views/admin/examworkspace/marksheet.php');
    $workspace_model = file_get_contents(dirname(__DIR__) . '/application/models/Examworkspace_model.php');
    coreOnlyCheck(strpos($marksheet, 'Total (Core)') !== false && strpos($marksheet, 'Additional Subjects (not included in Total or Final Result)') !== false, 'Marksheet does not separate core and additional totals.');
    coreOnlyCheck(strpos($marksheet, 'exam_grade_from_ranges') !== false, 'Marksheet does not use configured grade ranges.');
    coreOnlyCheck(strpos($marksheet, "\$score_display_mode") !== false && strpos($marksheet, "\$configured_grade_report") !== false && strpos($marksheet, "exam_score_display") !== false, 'Late Exam Type changes do not switch numeric output to configured grades.');
    coreOnlyCheck(strpos($workspace_model, 'findGradeName((float) $student[\'percentage\']') !== false, 'Generated reports do not refresh grades after a late Exam Type change.');
    echo "PASS: final result and total use only core subjects; additional details remain visible without blocking generation.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
