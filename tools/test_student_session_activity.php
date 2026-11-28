<?php
// CLI regression test. Uses connection-local temporary tables only.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', dirname(__DIR__) . '/system/');
define('APPPATH', dirname(__DIR__) . '/application/');
define('ENVIRONMENT', 'production');
define('UPDATE_RECORD_CONSTANT', 'Update');
define('INSERT_RECORD_CONSTANT', 'Insert');
function log_message($level, $message) {}
function is_php($version) { return version_compare(PHP_VERSION, $version, '>='); }
function show_error($message) { throw new RuntimeException('Database operation failed.'); }
class MY_Model {
    public $db;
    public function log($message = null, $record_id = null, $action = null) {}
}
function checkActivity($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
}

try {
    require APPPATH . 'config/database.php';
    $config = $db[$active_group];
    $config['db_debug'] = false;
    require BASEPATH . 'database/DB.php';
    $connection = DB($config, true);
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $mysqli = $connection->conn_id;
    $mysqli->query('CREATE TEMPORARY TABLE students (id INT PRIMARY KEY,is_active VARCHAR(3)) ENGINE=InnoDB');
    $mysqli->query('CREATE TEMPORARY TABLE student_session (id INT AUTO_INCREMENT PRIMARY KEY,session_id INT,student_id INT,class_id INT,is_active VARCHAR(3) DEFAULT \'no\', UNIQUE KEY uq_session_student(session_id,student_id)) ENGINE=InnoDB');
    $mysqli->query("INSERT INTO students VALUES (1,'yes'),(2,'no'),(3,'yes'),(4,'yes')");
    $mysqli->query("INSERT INTO student_session(session_id,student_id,class_id,is_active) VALUES (21,3,1,'no')");
    require APPPATH . 'models/Student_model.php';
    $model = (new ReflectionClass('Student_model'))->newInstanceWithoutConstructor();
    $model->db = $connection;

    $model->add_student_session(array('session_id' => 21, 'student_id' => 1, 'class_id' => 1));
    $model->add_student_session(array('session_id' => 21, 'student_id' => 2, 'class_id' => 1));
    $model->add_student_session(array('session_id' => 21, 'student_id' => 3, 'class_id' => 2));
    $model->add_student_session(array('session_id' => 21, 'student_id' => 4, 'class_id' => 1, 'is_active' => 'no'));
    $rows = $connection->select('student_id,class_id,is_active')->order_by('student_id')->get('student_session')->result_array();
    checkActivity($rows === array(
        array('student_id' => '1', 'class_id' => '1', 'is_active' => 'yes'),
        array('student_id' => '2', 'class_id' => '1', 'is_active' => 'no'),
        array('student_id' => '3', 'class_id' => '2', 'is_active' => 'no'),
        array('student_id' => '4', 'class_id' => '1', 'is_active' => 'no'),
    ), 'Insert/update status behavior changed: ' . json_encode($rows));
    echo "PASS: new active/inactive session rows copy master status; existing status and explicit status are preserved.\n";
    echo "PASS: temporary tables only; no school records changed.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . get_class($error) . ' code ' . $error->getCode() . PHP_EOL);
    exit(1);
}
