<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/exam_schema_health.php';

$contract = json_decode(file_get_contents(__DIR__ . '/../deployment/exam_schema_contract.json'), true);
if (!is_array($contract) || empty($contract['tables'])) { throw new RuntimeException('Invalid exam schema contract.'); }

$actual = array('tables' => array('student_session' => array('engine' => 'MyISAM')),
    'columns' => array('student_session' => array('StreamId' => array('data_type' => 'varchar'))),
    'indexes' => array());
$findings = examSchemaCompare(array(
    'tables' => array('student_session' => array('StreamId', 'student_id'), 'streams' => array('id')),
    'types' => array('student_session.StreamId' => 'int'),
    'indexes' => array('student_session' => array('uq_example' => array('student_id'))),
    'transactionalTables' => array('student_session'),
), $actual);
$labels = array_map(function ($row) { return $row['kind'] . ':' . $row['item']; }, $findings);
foreach (array('table:streams', 'column:student_session.student_id', 'type:student_session.StreamId',
    'index:student_session.uq_example', 'engine:student_session') as $expected) {
    if (!in_array($expected, $labels, true)) { throw new RuntimeException('Health check missed ' . $expected); }
}

$manifest = json_decode(file_get_contents(__DIR__ . '/../deployment/exam_release.json'), true);
if (count($manifest['upgradeSql']) !== 8 || $manifest['upgradeSql'][0] !== '01_exam_enterprise_foundation.sql'
    || $manifest['upgradeSql'][1] !== '02_exam_complete_workflow.sql'
    || $manifest['upgradeSql'][6] !== 'seed_default_streams.sql'
    || $manifest['upgradeSql'][7] !== 'normalize_legacy_common_stream.sql') {
    throw new RuntimeException('Cumulative migration order changed.');
}
echo "PASS: release contract reports missing tables, columns, indexes, types and engines; cumulative SQL order is fixed.\n";
