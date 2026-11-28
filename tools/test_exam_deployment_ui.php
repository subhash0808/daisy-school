<?php

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = dirname(__DIR__);
define('BASEPATH', $root . '/system/');
define('APPPATH', $root . '/application/');
require $root . '/application/libraries/Exam_deployment_health.php';

class HealthTestResult
{
    public function result_array() { return array(); }
}

class HealthTestDb
{
    public $database = 'rockwood_test';
    public $queries = array();

    public function query($sql)
    {
        if (stripos(ltrim($sql), 'SELECT ') !== 0) {
            throw new RuntimeException('Health check attempted a write.');
        }
        $this->queries[] = $sql;
        return new HealthTestResult();
    }
}

$db = new HealthTestDb();
$health = new Exam_deployment_health();
$report = $health->inspect($db, $root);
if ($report['database'] !== 'rockwood_test' || $report['status'] !== 'FAIL'
    || count($db->queries) !== 3 || count($report['findings']) < 10) {
    throw new RuntimeException('UI health report did not identify the old schema.');
}
$controller = file_get_contents($root . '/application/controllers/admin/Deploymenthealth.php');
$view = file_get_contents($root . '/application/views/admin/deploymenthealth/index.php');
$service = file_get_contents($root . '/application/libraries/Exam_deployment_health.php');
if (strpos($controller, "hasPrivilege('superadmin')") === false
    || strpos($controller, 'inspect($this->db, FCPATH)') === false
    || strpos($controller, 'load->database(') !== false
    || strpos($controller, 'TABLE_SCHEMA AS name') !== false
    || strpos($view, 'name="database"') !== false
    || strpos($service, 'language/English/app_files') === false) {
    throw new RuntimeException('UI health check must be superadmin-only and current-database-only.');
}
echo "PASS: UI health service is read-only and reports missing old-schema items.\n";
