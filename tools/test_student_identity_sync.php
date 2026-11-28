<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('BASEPATH', dirname(__DIR__) . '/system/');

class MY_Model
{
    public $db;
}

class Admin_Controller
{
    public $db;
}

class StudentIdentityFakeResult
{
    private $rows;

    public function __construct($rows)
    {
        $this->rows = array_values($rows);
    }

    public function result_array()
    {
        return $this->rows;
    }

    public function row()
    {
        return empty($this->rows) ? null : (object) $this->rows[0];
    }
}

class StudentIdentityFakeDb
{
    public $student_updates = array();
    public $custom_values = array();
    private $where = array();

    public function field_exists($column, $table)
    {
        return $table === 'students' && in_array($column, array('pen_no', 'apaar_id'), true);
    }

    public function select($fields)
    {
        return $this;
    }

    public function where($key, $value)
    {
        $this->where[$key] = $value;
        return $this;
    }

    public function get($table)
    {
        $this->where = array();
        if ($table === 'custom_fields') {
            return new StudentIdentityFakeResult(array(
                array('id' => 1, 'name' => 'APAAR ID'),
                array('id' => 2, 'name' => 'PEN NO'),
            ));
        }
        return new StudentIdentityFakeResult(array());
    }

    public function get_where($table, $where)
    {
        $matches = array();
        foreach ($this->custom_values as $row) {
            if ($row['belong_table_id'] == $where['belong_table_id'] && $row['custom_field_id'] == $where['custom_field_id']) {
                $matches[] = $row;
            }
        }
        return new StudentIdentityFakeResult($matches);
    }

    public function update($table, $data)
    {
        if ($table === 'students') {
            $this->student_updates[(int) $this->where['id']] = $data;
        } elseif ($table === 'custom_field_values') {
            foreach ($this->custom_values as $key => $row) {
                if ($row['id'] == $this->where['id']) {
                    $this->custom_values[$key] = array_merge($row, $data);
                }
            }
        }
        $this->where = array();
        return true;
    }

    public function insert($table, $data)
    {
        if ($table === 'custom_field_values') {
            $data['id'] = count($this->custom_values) + 1;
            $this->custom_values[] = $data;
        }
        return true;
    }

    public function trans_begin()
    {
        return true;
    }

    public function trans_status()
    {
        return true;
    }

    public function trans_commit()
    {
        return true;
    }

    public function trans_rollback()
    {
        return true;
    }
}

function studentIdentityCheck($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

require dirname(__DIR__) . '/application/models/Student_model.php';
require dirname(__DIR__) . '/application/controllers/Student.php';

try {
    $db = new StudentIdentityFakeDb();
    $model = (new ReflectionClass('Student_model'))->newInstanceWithoutConstructor();
    $model->db = $db;

    $resolver = new ReflectionMethod('Student_model', 'resolveBulkEditIdentityFieldId');
    $resolver->setAccessible(true);
    studentIdentityCheck($resolver->invoke($model, null, 'pen') === 2, 'PEN custom field fallback was not resolved.');
    studentIdentityCheck($resolver->invoke($model, null, 'apaar') === 1, 'APAAR custom field fallback was not resolved.');

    $saved = $model->saveBulkEditStudents(array(
        1850 => array(
            'dob' => '2019-01-25',
            'pen_no' => ' 456 ',
            'apaar_id' => ' 123 ',
        ),
    ));

    studentIdentityCheck($saved === 1, 'Bulk save did not report one updated student.');
    studentIdentityCheck($db->student_updates[1850]['pen_no'] === '456', 'Native PEN column was not mapped correctly.');
    studentIdentityCheck($db->student_updates[1850]['apaar_id'] === '123', 'Native APAAR column was not mapped correctly.');

    $custom_by_field = array();
    foreach ($db->custom_values as $row) {
        $custom_by_field[$row['custom_field_id']] = $row['field_value'];
    }
    studentIdentityCheck(isset($custom_by_field[2]) && $custom_by_field[2] === '456', 'PEN custom field was not synchronized: ' . json_encode($db->custom_values));
    studentIdentityCheck(isset($custom_by_field[1]) && $custom_by_field[1] === '123', 'APAAR custom field was not synchronized: ' . json_encode($db->custom_values));

    $controller = (new ReflectionClass('Student'))->newInstanceWithoutConstructor();
    $controller->db = $db;
    $method = new ReflectionMethod('Student', 'applyStudentIdentityColumns');
    $method->setAccessible(true);
    $mapped = $method->invoke($controller, array('id' => 1850), array(1 => '123', 2 => '456'), array(
        'pen' => array('id' => 2),
        'apaar' => array('id' => 1),
    ));

    studentIdentityCheck($mapped['pen_no'] === '456', 'Normal edit did not synchronize PEN to the native column.');
    studentIdentityCheck($mapped['apaar_id'] === '123', 'Normal edit did not synchronize APAAR to the native column.');

    echo 'PASS: bulk and normal student edit keep PEN/APAAR native columns and custom fields synchronized.' . PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
