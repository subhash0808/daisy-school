<?php

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', __DIR__);
class CI_Model { public $db; public function __construct() {} }

class StreamAssignmentResult
{
    private $row;
    public function __construct($row) { $this->row = $row; }
    public function row_array() { return $this->row; }
}

class StreamAssignmentDb
{
    public $oldStreamId = 0;
    public $marksCount = 0;
    public $incompatibleCount = 0;
    public $mappingTableExists = true;
    public $compatibilitySql = '';

    public function select($columns) { return $this; }
    public function where($column, $value) { return $this; }
    public function get($table) { return new StreamAssignmentResult(array('StreamId' => $this->oldStreamId)); }
    public function from($table) { return $this; }
    public function join($table, $condition) { return $this; }
    public function count_all_results() { return $this->marksCount; }
    public function table_exists($table) { return $table === 'exam_subject_streams' ? $this->mappingTableExists : true; }
    public function query($sql, $bindings)
    {
        $this->compatibilitySql = $sql;
        return new StreamAssignmentResult(array('incompatible_count' => $this->incompatibleCount));
    }
}

function assignmentCheck($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}

require dirname(__DIR__) . '/application/models/Examstream_model.php';

try {
    $model = new Examstream_model();
    $model->db = new StreamAssignmentDb();
    assignmentCheck($model->studentStreamChangeError(10, 0) === '', 'Unchanged common assignment was blocked.');

    $model->db->oldStreamId = 2;
    assignmentCheck($model->studentStreamChangeError(10, 3) === '', 'A change without saved marks was blocked.');

    $model->db->marksCount = 1;
    assignmentCheck($model->studentStreamChangeError(10, 3) === 'Stream cannot be changed after exam marks or grades have been saved.',
        'A real stream change with saved marks was not blocked.');

    $model->db->oldStreamId = 0;
    $model->db->incompatibleCount = 0;
    assignmentCheck($model->studentStreamChangeError(10, 3) === '', 'Compatible first stream assignment was blocked.');
    assignmentCheck(strpos($model->db->compatibilitySql, 'NOT EXISTS') !== false,
        'First assignment did not run the subject compatibility check.');

    $model->db->incompatibleCount = 1;
    assignmentCheck(strpos($model->studentStreamChangeError(10, 3), 'conflicts with saved exam subjects') !== false,
        'Incompatible first stream assignment was allowed.');

    $model->db->mappingTableExists = false;
    assignmentCheck(strpos($model->studentStreamChangeError(10, 3), 'latest stream migration') !== false,
        'First assignment was allowed without the stream mapping migration.');

    echo "PASS: first stream assignment allows compatible saved subjects and protects real stream changes.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
