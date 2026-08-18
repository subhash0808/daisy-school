<?php
declare(strict_types=1);

function fail(string $message, int $code = 1): void
{
    fwrite(STDERR, $message . PHP_EOL);
    exit($code);
}

$root = dirname(__DIR__);
$schemaPath = $root . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'sms_v1_schema.sql';
$seedPath   = $root . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'sms_v1_seed.sql';

if (!file_exists($schemaPath)) {
    fail("Schema file not found: {$schemaPath}");
}
if (!file_exists($seedPath)) {
    fail("Seed file not found: {$seedPath}");
}

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbPort = (int) (getenv('DB_PORT') ?: 3306);
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: 'DbAdmin.123';
$dbName = getenv('DB_NAME') ?: 'school_db';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $mysqli = mysqli_init();
    $mysqli->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
    $mysqli->real_connect($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    $mysqli->set_charset('utf8mb4');
} catch (Throwable $e) {
    fail("DB connect failed: " . $e->getMessage());
}

function runSqlFile(mysqli $mysqli, string $path): void
{
    $sql = file_get_contents($path);
    if ($sql === false) {
        fail("Could not read: {$path}");
    }

    // Remove BOM if present.
    $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql);

    // Execute as multi-query so CREATE TABLE blocks work.
    $mysqli->multi_query($sql);
    do {
        if ($result = $mysqli->store_result()) {
            $result->free();
        }
    } while ($mysqli->more_results() && $mysqli->next_result());
}

try {
    runSqlFile($mysqli, $schemaPath);
    runSqlFile($mysqli, $seedPath);

    $res = $mysqli->query("SHOW TABLES LIKE 'sms\\_%'");
    $count = $res->num_rows;
    $res->free();

    fwrite(STDOUT, "Import complete. sms_* tables present: {$count}" . PHP_EOL);
} catch (Throwable $e) {
    fail("Import failed: " . $e->getMessage());
} finally {
    $mysqli->close();
}

