<?php

$root = is_file(__DIR__ . '/application/libraries/Exam_deployment_health.php') ? __DIR__ : dirname(__DIR__);
if (!defined('BASEPATH')) { define('BASEPATH', $root . '/system/'); }
require_once $root . '/application/libraries/Exam_deployment_health.php';

function examSchemaCompare(array $contract, array $actual)
{
    return Exam_deployment_health::compare($contract, $actual);
}
