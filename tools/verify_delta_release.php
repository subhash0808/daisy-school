<?php

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

try {
    $releaseRoot = __DIR__;
    $targetRoot = realpath(isset($argv[1]) ? $argv[1] : $releaseRoot);
    if ($targetRoot === false) {
        throw new RuntimeException('Target folder not found.');
    }
    $manifestPath = $releaseRoot . '/release-manifest.json';
    $manifest = is_file($manifestPath) ? json_decode(file_get_contents($manifestPath), true) : null;
    if (empty($manifest['files']) || !is_array($manifest['files'])) {
        throw new RuntimeException('Invalid delta release manifest.');
    }
    foreach ($manifest['files'] as $entry) {
        $relative = isset($entry['path']) ? $entry['path'] : '';
        if (!preg_match('~^application/(controllers|models|libraries|views|config|language/English/app_files)/[A-Za-z0-9_/.-]+\.php$~', $relative)
            || strpos($relative, '..') !== false) {
            throw new RuntimeException('Invalid delta payload path.');
        }
        $target = $targetRoot . '/' . $relative;
        if (!is_file($target)) {
            throw new RuntimeException('Missing: ' . $relative);
        }
        if (!hash_equals($entry['sha256'], hash_file('sha256', $target))) {
            throw new RuntimeException('Different: ' . $relative);
        }
        token_get_all(file_get_contents($target), TOKEN_PARSE);
        echo 'OK: ' . $relative . PHP_EOL;

        if ($targetRoot === realpath($releaseRoot)) {
            $payload = $releaseRoot . '/deploy_payload/' . $relative;
            if (!is_file($payload) || !hash_equals($entry['sha256'], hash_file('sha256', $payload))) {
                throw new RuntimeException('Deploy payload missing or different: ' . $relative);
            }
        }
    }
    echo 'PASS: delta release hashes and PHP syntax verified.' . PHP_EOL;
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
