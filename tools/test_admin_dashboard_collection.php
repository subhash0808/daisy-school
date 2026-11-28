<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

define('BASEPATH', dirname(__DIR__) . '/system/');
class Admin_Controller {}
require dirname(__DIR__) . '/application/controllers/admin/Admin.php';

function dashboardCollectionCheck($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

try {
    $controller = (new ReflectionClass('Admin'))->newInstanceWithoutConstructor();
    $rows = array(
        array('date' => '2026-08-31', 'amount' => '100.50', 'amount_fine' => '2.50'),
        array('date' => '2026-08-31', 'amount' => 25, 'amount_fine' => null),
        array('date' => '2026-08-31', 'amount' => '', 'amount_fine' => 'not-entered'),
        array('date' => '2026-08-31', 'amount' => '1,250.00', 'amount_fine' => '0'),
        array('date' => '2026-09-01', 'amount' => '999', 'amount_fine' => '1'),
    );
    $total = $controller->whatever($rows, '2026-08-31', '2026-08-31');
    dashboardCollectionCheck(abs($total - 1378.0) < 0.0001, 'Unexpected collection total: ' . $total);
    dashboardCollectionCheck($controller->whatever(array(), '2026-08-31', '2026-08-31') === 0, 'Empty collection should be zero.');
    $paid_method = new ReflectionMethod('Admin', 'dashboardPaidAmount');
    $paid_method->setAccessible(true);
    $paid = $paid_method->invoke($controller, array(
        array('amount' => '100.50'),
        array('amount' => 25),
        array('amount' => '1,250.00'),
        array('amount' => ''),
        array('amount' => 'not-entered'),
        array('wrong_key' => 500),
        'malformed-entry',
    ));
    dashboardCollectionCheck(abs($paid - 1375.5) < 0.0001, 'Unexpected paid amount: ' . $paid);
    dashboardCollectionCheck($paid_method->invoke($controller, null) === 0.0, 'Malformed JSON result should be zero.');
    $paid_check = new ReflectionMethod('Admin', 'dashboardFeeIsPaid');
    $paid_check->setAccessible(true);
    dashboardCollectionCheck($paid_check->invoke($controller, '1,375.50', $paid) === true, 'Equal numeric values should be paid.');
    dashboardCollectionCheck($paid_check->invoke($controller, 'bad-total', $paid) === false, 'Malformed total cannot be paid.');
    dashboardCollectionCheck($paid_check->invoke($controller, 0, 0) === false, 'Zero fee cannot be paid.');
    dashboardCollectionCheck($paid_check->invoke($controller, 100, 99) === false, 'Partial fee cannot be paid.');
    echo 'PASS: dashboard handles numeric, comma-formatted, blank, null, missing and malformed fee values without PHP 8 operand errors.' . PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
