<?php
// CLI regression test. Only SELECTs over synthetic derived rows, in a read-only transaction.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', dirname(__DIR__) . '/system/');
class MY_Model { public $db; }
class DisableDetailsSchema {
    private $columns;
    public function __construct($columns) { $this->columns = $columns; }
    public function field_exists($column, $table) {
        return $table === 'student_session' && in_array($column, $this->columns, true);
    }
}
require dirname(__DIR__) . '/application/models/Student_model.php';

try {
    $config = require dirname(__DIR__) . '/application/config/database_local.php';
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli($config['hostname'], $config['username'], $config['password'], $config['database']);
    $db->query('SET SESSION TRANSACTION READ ONLY');
    $db->begin_transaction();
    $model = (new ReflectionClass('Student_model'))->newInstanceWithoutConstructor();
    $method = new ReflectionMethod('Student_model', 'getDisableDetailsSelect');
    $method->setAccessible(true);
    $checked = 0;
    foreach (array(array(), array('disable_reason_id'), array('disable_note'), array('disable_reason_id', 'disable_note')) as $columns) {
        $model->db = new DisableDetailsSchema($columns);
        $expression = $method->invoke($model);
        foreach (array(array('NULL', 'NULL'), array('4', "'session note'"), array('0', "''")) as $values) {
            $session = array('1 AS placeholder');
            $expected_reason = 9;
            $expected_note = 'master note';
            if (in_array('disable_reason_id', $columns, true)) {
                $session[] = $values[0] . ' AS disable_reason_id';
                if ($values[0] !== 'NULL') $expected_reason = (int) $values[0];
            } elseif (strpos($expression, 'student_session.disable_reason_id') !== false) {
                throw new RuntimeException('Missing reason column referenced.');
            }
            if (in_array('disable_note', $columns, true)) {
                $session[] = $values[1] . ' AS disable_note';
                if ($values[1] !== 'NULL') $expected_note = trim($values[1], "'");
            } elseif (strpos($expression, 'student_session.disable_note') !== false) {
                throw new RuntimeException('Missing note column referenced.');
            }
            $sql = 'SELECT ' . $expression . " FROM (SELECT 9 AS dis_reason, 'master note' AS dis_note) students"
                . ' CROSS JOIN (SELECT ' . implode(',', $session) . ') student_session';
            $row = $db->query($sql)->fetch_assoc();
            if ((int) $row['dis_reason'] !== $expected_reason || $row['dis_note'] !== $expected_note) {
                throw new RuntimeException('Disable details fallback/precedence changed.');
            }
            $checked++;
        }
    }
    $db->rollback();
    echo 'PASS: ' . $checked . ' SELECT-only cases: absent/partial/full schema, NULL fallback, session precedence, zero and empty values.' . PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . get_class($error) . ' code ' . $error->getCode() . PHP_EOL);
    exit(1);
}
