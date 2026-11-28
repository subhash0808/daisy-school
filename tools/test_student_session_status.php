<?php

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', __DIR__);
class CI_Model { public $db; public function __construct() {} }

class StudentSessionStatusDb
{
    public $columns;
    public $where = array();
    public $update = array();
    public function __construct($columns) { $this->columns = $columns; }
    public function field_exists($column, $table)
    {
        return $table === 'student_session' && in_array($column, $this->columns, true);
    }
    public function where($column, $value) { $this->where[$column] = $value; return $this; }
    public function update($table, $data) { $this->update = array($table, $data); return true; }
}

function sessionStatusCheck($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}

require dirname(__DIR__) . '/application/models/Studentsession_model.php';

try {
    $model = (new ReflectionClass('Studentsession_model'))->newInstanceWithoutConstructor();
    $model->current_session = 21;

    $model->db = new StudentSessionStatusDb(array());
    sessionStatusCheck($model->setStudentSessionStatus(55, 'no', 4, 'Left school'), 'Legacy status update failed.');
    sessionStatusCheck($model->db->update[1] === array('is_active' => 'no'),
        'Legacy schema received unavailable disable columns.');

    $columns = array('disable_reason_id', 'disable_note', 'disabled_at');
    $model->db = new StudentSessionStatusDb($columns);
    sessionStatusCheck($model->setStudentSessionStatus(55, 'no', 4, 'Left school'), 'Full status update failed.');
    $data = $model->db->update[1];
    sessionStatusCheck($data['is_active'] === 'no' && $data['disable_reason_id'] === 4
        && $data['disable_note'] === 'Left school' && $data['disabled_at'] === date('Y-m-d'),
        'Full schema did not retain disable details.');

    $model->db = new StudentSessionStatusDb($columns);
    sessionStatusCheck($model->setStudentSessionStatus(55, 'yes'), 'Enable update failed.');
    $data = $model->db->update[1];
    sessionStatusCheck($data['is_active'] === 'yes' && $data['disable_reason_id'] === null
        && $data['disable_note'] === null && $data['disabled_at'] === null,
        'Enable did not clear available disable details.');
    sessionStatusCheck($model->db->where === array('student_id' => 55, 'session_id' => 21),
        'Status update escaped the current student-session scope.');

    echo "PASS: student status works with legacy, partial and full student_session schemas.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
