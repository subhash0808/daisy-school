<?php

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

try {
    $lang = array();
    require dirname(__DIR__) . '/application/language/English/app_files/system_lang.php';
    foreach (array('student1', 'detail', 'file', 'upload_documents1') as $key) {
        if (!isset($lang[$key]) || trim($lang[$key]) === '') {
            throw new RuntimeException('Missing English language line: ' . $key);
        }
    }
    echo "PASS: production student-page language labels are defined.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
