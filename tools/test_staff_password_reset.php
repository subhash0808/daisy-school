<?php
// CLI regression test. Uses a connection-local temporary table only.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('BASEPATH', dirname(__DIR__) . '/system/');
define('APPPATH', dirname(__DIR__) . '/application/');
define('ENVIRONMENT', 'production');
define('UPDATE_RECORD_CONSTANT', 'Update');
define('INSERT_RECORD_CONSTANT', 'Insert');

function log_message($level, $message) {}
function is_php($version) { return version_compare(PHP_VERSION, $version, '>='); }
function show_error($message) { throw new RuntimeException('Database operation failed.'); }

class MY_Model
{
    public $db;

    public function log($message = null, $record_id = null, $action = null)
    {
        throw new RuntimeException('Password reset must not use authenticated audit logging.');
    }
}

function passwordResetDbCheck($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

try {
    require APPPATH . 'config/database.php';
    $config             = $db[$active_group];
    $config['db_debug'] = false;
    require BASEPATH . 'database/DB.php';
    $connection = DB($config, true);

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $mysqli = $connection->conn_id;
    $mysqli->query(
        "CREATE TEMPORARY TABLE staff ("
        . "id INT PRIMARY KEY, email VARCHAR(100), password VARCHAR(255), "
        . "verification_code VARCHAR(100) NOT NULL DEFAULT ''"
        . ") ENGINE=InnoDB"
    );
    $mysqli->query("INSERT INTO staff VALUES (1, 'admin@example.test', 'old-hash', '')");

    require APPPATH . 'models/Staff_model.php';
    $model     = (new ReflectionClass('Staff_model'))->newInstanceWithoutConstructor();
    $model->db = $connection;

    $token_hash = hash('sha256', 'test-reset-token');
    passwordResetDbCheck($model->setPasswordResetCode(1, $token_hash), 'Token hash was not saved.');
    passwordResetDbCheck($model->getByVerificationCode($token_hash)->id === '1', 'Saved token was not found.');

    passwordResetDbCheck($model->clearPasswordResetCode(1, 'wrong-token'), 'Wrong-token cleanup query failed.');
    passwordResetDbCheck($model->getByVerificationCode($token_hash)->id === '1', 'Wrong token cleared the valid token.');

    passwordResetDbCheck(
        !$model->resetPasswordByVerificationCode(1, 'wrong-token', 'wrong-password-hash'),
        'Wrong token unexpectedly reset the password.'
    );

    passwordResetDbCheck(
        $model->resetPasswordByVerificationCode(1, $token_hash, 'new-password-hash'),
        'Valid token did not reset the password.'
    );

    $row = $connection->where('id', 1)->get('staff')->row_array();
    passwordResetDbCheck($row['password'] === 'new-password-hash', 'New password hash was not stored.');
    passwordResetDbCheck($row['verification_code'] === '', 'Used reset token was not cleared.');
    passwordResetDbCheck(
        !$model->resetPasswordByVerificationCode(1, $token_hash, 'second-password-hash'),
        'Used token was accepted more than once.'
    );

    echo "PASS: password reset database writes do not require an authenticated admin session.\n";
    echo "PASS: reset tokens are checked atomically, single-use and cleared after success.\n";
    echo "PASS: temporary table only; no school records changed.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
