<?php

// Standalone regression tests; no database connection or application bootstrap.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
define('BASEPATH', dirname(__DIR__) . '/system/');
require dirname(__DIR__) . '/application/libraries/Exam_result_engine.php';
class MY_Model { public $db; }
require dirname(__DIR__) . '/application/models/Examworkspace_model.php';

function check($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function fixture()
{
    $scope = array(
        'students' => array(), 'configs' => array(), 'marks' => array(),
        'components' => array(1 => 'Monthly', 2 => 'Annual'),
        'component_map' => array(1 => 1, 2 => 2),
        'weightages' => array(1 => 50, 2 => 50), 'class_name' => 'I',
    );
    foreach (array(101, 102, 103) as $id) {
        $scope['students'][] = array('student_session_id' => $id, 'student_name' => 'Student ' . $id);
    }
    foreach (array(1, 2) as $exam) {
        foreach (array(1, 2) as $subject) {
            $scope['configs'][] = array(
                'exam_subject_id' => $exam * 10 + $subject, 'exam_id' => $exam,
                'exam_name' => $scope['components'][$exam], 'subject_id' => $subject,
                'subject_name' => $subject === 1 ? 'Hindi' : 'EVS', 'result_category' => 'core',
                'theory_max_marks' => $subject === 1 ? 60 : 40,
                'practical_max_marks' => $subject === 1 ? 0 : 20, 'max_marks' => 60,
                'is_grade_only' => 0,
            );
        }
    }
    return $scope;
}

function completeMarks($scope, $student_id, $mode = 'present')
{
    $marks = array();
    foreach ($scope['configs'] as $config) {
        $marks[] = array(
            'student_session_id' => $student_id, 'exam_subject_id' => $config['exam_subject_id'],
            'attendence' => $mode === 'absent' ? 'absent' : 'present',
            'theory_marks' => $mode === 'absent' ? null : ($mode === 'zero' ? '0' : $config['theory_max_marks'] * .8),
            'practical_marks' => $mode === 'absent' ? null : ($mode === 'zero' ? '0' : $config['practical_max_marks'] * .8),
            'get_marks' => null,
        );
    }
    return $marks;
}

function expectStudents($result, $ids)
{
    check(!empty($result['status']), 'Expected successful calculation: ' . json_encode($result['errors']));
    foreach (array('student_results', 'subject_results', 'component_results') as $key) {
        $actual = array_values(array_unique(array_column($result[$key], 'student_session_id')));
        sort($actual);
        check($actual === $ids, $key . ' contains missing or skipped student rows.');
    }
}

$engine = new Exam_result_engine();
$scope = fixture();
$scope['marks'] = completeMarks($scope, 101);
$one = $engine->calculateScope($scope);
expectStudents($one, array(101));
check(count($one['skipped_students']) === 2, 'Two blank students must be skipped.');
check($one['skipped_students'][0]['reasons'] === array('No marks entered.'), 'Blank marks must not cause a weightage error.');
check($one['student_results'][0]['percentage'] === 80.0, 'Complete result changed.');
check(count($one['subject_results']) === 2 && count($one['component_results']) === 4, 'Unexpected calculated row count.');
echo "PASS: one completed student among blank students\n";

$more = $scope;
$more['marks'] = array_merge($more['marks'], completeMarks($more, 102));
expectStudents($engine->calculateScope($more), array(101, 102));
$more['marks'] = array_merge($more['marks'], completeMarks($more, 103));
$all = $engine->calculateScope($more);
expectStudents($all, array(101, 102, 103));
check($all['skipped_students'] === array(), 'Completed students must rejoin the next generation.');
echo "PASS: regeneration includes all newly completed students\n";

$partial = completeMarks($scope, 102);
array_pop($partial);
$scope['marks'] = array_merge($scope['marks'], $partial);
$result = $engine->calculateScope($scope);
expectStudents($result, array(101));
check(strpos(implode(' ', $result['skipped_students'][0]['reasons']), 'EVS - Annual is incomplete.') !== false, 'Missing student-specific reason.');
echo "PASS: partial components never leak into generated tables\n";

foreach (array('zero', 'absent') as $mode) {
    $variant = fixture();
    $variant['marks'] = completeMarks($variant, 101, $mode);
    $result = $engine->calculateScope($variant);
    expectStudents($result, array(101));
    check($result['student_results'][0]['core_obtained'] === 0.0, $mode . ' obtained marks changed.');
    check($result['student_results'][0]['result_status'] === 'Supplementary', $mode . ' must not produce a pass.');
}
echo "PASS: zero and ABS are real entries, not missing marks\n";

foreach (array(array('theory_marks', 61), array('theory_marks', -1), array('practical_marks', 21), array('practical_marks', null)) as $invalid) {
    $variant = fixture();
    $other = completeMarks($variant, 102);
    $index = $invalid[0] === 'theory_marks' ? 0 : 3;
    $other[$index][$invalid[0]] = $invalid[1];
    $variant['marks'] = array_merge(completeMarks($variant, 101), $other);
    expectStudents($engine->calculateScope($variant), array(101));
}
echo "PASS: invalid or incomplete marks skip only the affected student\n";

$variant = fixture();
$variant['configs'][] = array('exam_subject_id' => 99, 'is_grade_only' => 1);
$variant['marks'] = completeMarks(fixture(), 101);
expectStudents($engine->calculateScope($variant), array(101));
$legacy = fixture();
$legacy['configs'][0]['theory_max_marks'] = 0;
$legacy['marks'] = completeMarks(fixture(), 101);
$legacy['marks'][0]['get_marks'] = $legacy['marks'][0]['theory_marks'];
$legacy['marks'][0]['theory_marks'] = null;
expectStudents($engine->calculateScope($legacy), array(101));
echo "PASS: grade-only exclusion and legacy marks fallback preserved\n";

foreach (array('weight', 'mapping', 'maximum', 'negative_maximum') as $error) {
    $variant = $scope;
    if ($error === 'weight') { $variant['weightages'][1] = 30; }
    if ($error === 'mapping') { unset($variant['component_map'][1]); }
    if ($error === 'maximum') { $variant['configs'][0]['theory_max_marks'] = 0; $variant['configs'][0]['max_marks'] = 0; }
    if ($error === 'negative_maximum') { $variant['configs'][0]['practical_max_marks'] = -1; }
    $result = $engine->calculateScope($variant);
    check(!$result['status'] && !empty($result['errors']), 'Invalid shared ' . $error . ' must still block generation.');
}
$none = $engine->calculateScope(fixture());
check(!$none['status'] && count($none['skipped_students']) === 3, 'All blank must not be a successful empty replacement.');
echo "PASS: shared configuration errors and no eligible students remain protected\n";

class ResultDbSpy
{
    public $calls = array();
    public $valid = true;
    public function trans_begin() { $this->calls[] = array('begin'); }
    public function where($scope) { $this->calls[] = array('where', $scope); return $this; }
    public function delete($table) { $this->calls[] = array('delete', $table); }
    public function insert_batch($table, $rows) { $this->calls[] = array('insert', $table, $rows); }
    public function field_exists($field, $table) { return false; }
    public function trans_status() { return $this->valid; }
    public function trans_commit() { $this->calls[] = array('commit'); }
    public function trans_rollback() { $this->calls[] = array('rollback'); }
}
$model = new Examworkspace_model();
$model->db = new ResultDbSpy();
$filters = array('session_id' => 20, 'exam_group_id' => 13, 'class_id' => 1, 'section_id' => 1);
check(!$model->saveGeneratedResults($filters, $none, 1), 'Failed calculation must not persist.');
check(!$model->saveGeneratedResults($filters, array('status' => true, 'student_results' => array()), 1), 'Empty calculation must not persist.');
check($model->db->calls === array(), 'Empty generation must not touch DB.');
check($model->saveGeneratedResults($filters, $one, 1), 'Valid generation did not save.');
$calls = $model->db->calls;
check($calls[0] === array('begin') && end($calls) === array('commit'), 'Replacement must be atomic.');
$deleted = array();
foreach ($calls as $index => $call) {
    if ($call[0] === 'delete') {
        check($calls[$index - 1] === array('where', $filters), 'Delete must match all four selected filters.');
        $deleted[] = $call[1];
    }
    if ($call[0] === 'insert') {
        foreach ($call[2] as $row) {
            check(array_intersect_key($row, $filters) === $filters, 'Inserted row escaped selected scope.');
            check($row['student_session_id'] === 101, 'Skipped student must not be inserted.');
        }
    }
}
check($deleted === array('exam_cce_component_results', 'exam_cce_subject_results', 'exam_cce_student_results'), 'Only generated result tables may be deleted.');
$model->db = new ResultDbSpy();
$model->db->valid = false;
check(!$model->saveGeneratedResults($filters, $one, 1), 'Failed DB transaction must return false.');
check(end($model->db->calls) === array('rollback'), 'Failed inserts must roll back deletions.');
echo "PASS: exact filter replacement, marks untouched, empty guard and rollback\n";
