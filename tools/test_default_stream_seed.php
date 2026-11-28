<?php

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = dirname(__DIR__);
$sql = file_get_contents($root . '/database/migrations/20260920_seed_default_streams.sql');
if ($sql === false) { throw new RuntimeException('Default stream seed is missing.'); }

foreach (array('BIO', 'Math', 'Commerce', 'Arts') as $stream) {
    if (substr_count($sql, "'" . $stream . "'") !== 1) {
        throw new RuntimeException('Default stream must occur exactly once: ' . $stream);
    }
}
if (preg_match("/SELECT\s+'Common'/i", $sql)
    || stripos($sql, 'NOT EXISTS') === false
    || stripos($sql, 'LOWER(TRIM(COALESCE') === false
    || stripos($sql, "'yes'") === false
    || preg_match('/\bUPDATE\s+`?streams`?/i', $sql)
    || preg_match('/\bDELETE\s+.*`?streams`?/i', $sql)) {
    throw new RuntimeException('Default stream seed is not safely idempotent.');
}

$manifest = json_decode(file_get_contents($root . '/deployment/exam_release.json'), true);
$seedPosition = array_search('seed_default_streams.sql', $manifest['upgradeSql'], true);
if ($seedPosition === false || $seedPosition !== count($manifest['upgradeSql']) - 2
    || end($manifest['upgradeSql']) !== 'normalize_legacy_common_stream.sql') {
    throw new RuntimeException('Default stream seed must run immediately before Common normalization.');
}
echo "PASS: default streams are seeded without Common, duplicates, updates or deletes.\n";
