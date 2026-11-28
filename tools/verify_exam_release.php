<?php
// Read-only CLI verification, for either an extracted release or a deployed school.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
try {
    $root = realpath(isset($argv[1]) ? $argv[1] : __DIR__);
    if ($root === false) { throw new RuntimeException('Target folder not found.'); }
    $manifestPath = __DIR__ . '/release-manifest.json';
    if (!is_file($manifestPath)) { throw new RuntimeException('Run the copy bundled beside release-manifest.json.'); }
    $manifest = json_decode(file_get_contents($manifestPath), true);
    if (empty($manifest['files']) || !is_array($manifest['files'])) { throw new RuntimeException('Invalid release manifest.'); }
    $paths = array();
    $errors = array();
    foreach ($manifest['files'] as $entry) {
        $relative = $entry['path'];
        if (!preg_match('~^application/(controllers|models|libraries|views|language/English/app_files)/[A-Za-z0-9_/.-]+\\.php$~', $relative) || strpos($relative, '..') !== false) {
            throw new RuntimeException('Invalid payload path.');
        }
        $paths[] = $relative;
        $file = $root . '/' . $relative;
        if (!is_file($file)) { $errors[] = 'MISSING: ' . $relative; continue; }
        if (!hash_equals($entry['sha256'], hash_file('sha256', $file))) { $errors[] = 'DIFFERENT: ' . $relative; continue; }
        token_get_all(file_get_contents($file), TOKEN_PARSE);
        echo 'OK: ' . $relative . PHP_EOL;
    }
    if (!in_array('application/libraries/Exam_result_engine.php', $paths, true)) {
        $errors[] = 'REQUIRED dependency missing from release: Exam_result_engine.php';
    }
    foreach (isset($manifest['requiredFiles']) ? $manifest['requiredFiles'] : array() as $required) {
        if (!in_array($required, $paths, true)) { $errors[] = 'REQUIRED dependency missing from release: ' . $required; }
    }
    if (!empty($manifest['schemaContractSha256'])) {
        foreach (array('exam_schema_contract.json' => $manifest['schemaContractSha256'],
            'upgrade_exam.sql' => $manifest['upgradeSqlSha256']) as $name => $hash) {
            $file = __DIR__ . '/' . $name;
            if (!is_file($file) || !hash_equals($hash, hash_file('sha256', $file))) {
                $errors[] = 'RELEASE resource missing or changed: ' . $name;
            }
        }
        foreach ($manifest['migrations'] as $migration) {
            $name = $migration['path'];
            if (!preg_match('/^[A-Za-z0-9_-]+\.sql$/', $name)
                || !is_file(__DIR__ . '/' . $name)
                || !hash_equals($migration['sha256'], hash_file('sha256', __DIR__ . '/' . $name))) {
                $errors[] = 'RELEASE migration missing or changed: ' . $name;
            }
        }
    }
    if ($errors) { throw new RuntimeException(implode(PHP_EOL, $errors)); }
    define('BASEPATH', $root . '/system/');
    $healthPath = $root . '/application/config/exam_deployment_manifest.php';
    $isSourceRoot = isset($manifest['sourceRoot']) && realpath($manifest['sourceRoot']) === $root;
    if (!$isSourceRoot && is_file($healthPath)) {
        $health = require $healthPath;
        if (!is_array($health) || !isset($health['contract'], $health['files'], $health['migrations'])
            || $health['contract'] != json_decode(file_get_contents(__DIR__ . '/exam_schema_contract.json'), true)
            || $health['files'] != $manifest['files'] || $health['migrations'] != $manifest['migrations']) {
            throw new RuntimeException('Deployed UI health manifest differs from release.');
        }
    } elseif (!$isSourceRoot) {
        throw new RuntimeException('Generated UI health manifest is missing from deployment.');
    }
    if ($root === __DIR__) {
        $payloadRoot = __DIR__ . '/deploy_payload';
        $expected = array('application/config/exam_deployment_manifest.php' => true);
        foreach ($manifest['files'] as $entry) {
            $expected[$entry['path']] = true;
            $payloadFile = $payloadRoot . '/' . $entry['path'];
            if (!is_file($payloadFile) || !hash_equals($entry['sha256'], hash_file('sha256', $payloadFile))) {
                throw new RuntimeException('Deploy payload file missing or changed: ' . $entry['path']);
            }
        }
        $payloadHealth = $payloadRoot . '/application/config/exam_deployment_manifest.php';
        if (!is_file($payloadHealth) || !hash_equals(hash_file('sha256', $healthPath), hash_file('sha256', $payloadHealth))) {
            throw new RuntimeException('Deploy payload health manifest missing or changed.');
        }
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($payloadRoot, FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($payloadRoot) + 1));
            if (!isset($expected[$relative])) {
                throw new RuntimeException('Unexpected file in deploy payload: ' . $relative);
            }
        }
    }
    require $root . '/application/libraries/Exam_result_engine.php';
    $engine = new Exam_result_engine();
    $result = $engine->calculate(array(), array());
    if (!isset($result['status']) || $result['status'] !== 'Pending') { throw new RuntimeException('Engine smoke test failed.'); }
    echo 'PASS: release hashes, PHP syntax, required engine loading. Database compatibility not checked.' . PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
