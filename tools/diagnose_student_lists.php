<?php
// Read-only CLI check: no student values, credentials, or raw SQL are printed.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', dirname(__DIR__) . '/system/');
define('APPPATH', dirname(__DIR__) . '/application/');
define('ENVIRONMENT', 'production');
function log_message($level, $message) {}
function is_php($version) { return version_compare(PHP_VERSION, $version, '>='); }
function show_error($message) { throw new RuntimeException('Database operation failed.'); }
class MY_Model {
    public $db;
    public $current_session;
    public $customfield_model;
    public $customlib;
    public function __construct() {}
}
class StudentListDiagnosticUser {
    public function getUserData() { return array('id' => 0, 'role_id' => 0, 'class_teacher' => 'no'); }
}

try {
    $options = getopt('', array('database:', 'session:', 'class:', 'section:', 'student:'));
    if (isset($options['student']) && (!ctype_digit((string) $options['student']) || (int) $options['student'] <= 0)) {
        throw new InvalidArgumentException('Student ID must be positive.');
    }
    require APPPATH . 'config/database.php';
    $config = $db[$active_group];
    if (isset($options['database'])) $config['database'] = $options['database'];
    $config['db_debug'] = false;
    require BASEPATH . 'database/DB.php';
    $connection = DB($config, true);
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $mysqli = $connection->conn_id;
    if (!$mysqli instanceof mysqli) throw new RuntimeException('Database connection unavailable.');
    $mysqli->query('SET SESSION TRANSACTION READ ONLY');
    $mysqli->begin_transaction();
    $settings = $connection->select('session_id')->limit(1)->get('sch_settings')->row_array();
    $session = isset($options['session']) ? (int) $options['session'] : (int) $settings['session_id'];
    $class = isset($options['class']) ? (int) $options['class'] : null;
    $section = isset($options['section']) ? (int) $options['section'] : null;
    echo 'Database: ' . $config['database'] . PHP_EOL;
    echo 'Session: ' . $session . ' (pass --session=N to match the browser selection)' . PHP_EOL;
    echo 'Class: ' . ($class ?: 'all') . '; section: ' . ($section ?: 'all') . PHP_EOL;
    foreach (array('controllers/Student.php', 'models/Student_model.php', 'views/student/bulk_edit.php') as $path) {
        echo $path . ' SHA256: ' . hash_file('sha256', APPPATH . $path) . PHP_EOL;
    }
    $counts = $connection->select('session_id,is_active,COUNT(*) AS row_count', false)
        ->from('student_session')->group_by(array('session_id', 'is_active'))->order_by('session_id', 'desc')
        ->get()->result_array();
    echo 'Session counts: ' . json_encode($counts) . PHP_EOL;
    $status_counts = $connection->select('student_session.is_active AS session_active,students.is_active AS student_active,COUNT(*) AS row_count', false)
        ->from('student_session')->join('students', 'students.id = student_session.student_id')
        ->where('student_session.session_id', $session)
        ->group_by(array('student_session.is_active', 'students.is_active'))->get()->result_array();
    echo 'Selected session vs master status: ' . json_encode($status_counts) . PHP_EOL;
    $session_labels = $connection->select('id,session')->order_by('id', 'desc')->get('sessions')->result_array();
    echo 'Session labels: ' . json_encode($session_labels) . PHP_EOL;
    require APPPATH . 'models/Student_model.php';
    require APPPATH . 'models/Customfield_model.php';
    $fields = new customfield_model();
    $fields->db = $connection;
    $model = (new ReflectionClass('Student_model'))->newInstanceWithoutConstructor();
    $model->db = $connection;
    $model->current_session = $session;
    $model->customfield_model = $fields;
    $model->customlib = new StudentListDiagnosticUser();
    $calls = array(
        'Student List' => function () use ($model, $class, $section) { return $model->searchByClassSection($class, $section); },
        'Keyword List (unrestricted diagnostic)' => function () use ($model) { return $model->searchFullText(''); },
        'Bulk Edit' => function () use ($model, $class, $section) { return $model->getBulkEditStudents($class, $section); },
    );
    if (isset($options['student'])) {
        $student_id = (int) $options['student'];
        $calls['Student Edit lookup'] = function () use ($model, $student_id) {
            $row = $model->get($student_id);
            if (!$row || (int) $row['id'] !== $student_id) {
                throw new RuntimeException('Requested student not found in the selected session.');
            }
            return array($row);
        };
        $calls['Disabled Student List'] = function () use ($model) { return $model->getdisableStudent(); };
    }
    $failed = false;
    foreach ($calls as $label => $call) {
        try {
            $rows = $call();
            echo $label . ': ' . count($rows) . ' rows; ' . count(array_unique(array_column($rows, 'id'))) . ' students' . PHP_EOL;
        } catch (Throwable $error) {
            $failed = true;
            // The failing function name and error code identify query/schema problems without exposing student data.
            echo $label . ': FAILED (' . get_class($error) . ' code ' . $error->getCode() . ')' . PHP_EOL;
            $connection->reset_query();
        }
    }
    $mysqli->rollback();
    echo 'Read-only check complete. No school records changed.' . PHP_EOL;
    exit($failed ? 1 : 0);
} catch (Throwable $error) {
    fwrite(STDERR, 'Diagnostic failed: ' . get_class($error) . ' code ' . $error->getCode() . PHP_EOL);
    exit(1);
}
