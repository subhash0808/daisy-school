param(
    [Parameter(Mandatory = $true)][string]$OutputDirectory,
    [string]$PhpBinary
)
$ErrorActionPreference = 'Stop'
$sourceRoot = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path
if (-not $PhpBinary) {
    $PhpBinary = Join-Path (Split-Path (Split-Path $sourceRoot -Parent) -Parent) 'php/php.exe'
}
if (-not (Test-Path -LiteralPath $PhpBinary -PathType Leaf)) { throw 'Provide a valid PHP CLI path with -PhpBinary.' }
$manifest = Get-Content -LiteralPath (Join-Path $sourceRoot 'deployment/exam_release.json') -Raw | ConvertFrom-Json
$output = [IO.Path]::GetFullPath($OutputDirectory)
if (Test-Path -LiteralPath $output) { throw 'Output already exists. Use a new release folder; never edit old releases.' }
if (@($manifest.files | Select-Object -Unique).Count -ne $manifest.files.Count) { throw 'Duplicate release paths.' }
foreach ($required in $manifest.requiredFiles) {
    if ($required -notin $manifest.files) { throw "Required dependency missing from manifest: $required" }
}
$entries = @()
foreach ($relative in $manifest.files) {
    if ($relative -notmatch '^application/(controllers|models|libraries|views|language/English/app_files)/[A-Za-z0-9_/.-]+\.php$' -or $relative.Contains('..')) {
        throw "Disallowed payload path: $relative"
    }
    $source = Join-Path $sourceRoot $relative
    if (-not (Test-Path -LiteralPath $source -PathType Leaf)) { throw "Missing source file: $relative" }
    & $PhpBinary -l $source
    if ($LASTEXITCODE -ne 0) { throw "PHP lint failed: $relative" }
    $entries += [ordered]@{path = $relative; sha256 = (Get-FileHash -LiteralPath $source -Algorithm SHA256).Hash.ToLowerInvariant()}
}
foreach ($test in $manifest.tests) {
    & $PhpBinary (Join-Path $sourceRoot $test)
    if ($LASTEXITCODE -ne 0) { throw "Regression test failed: $test" }
}
New-Item -ItemType Directory -Path $output | Out-Null
foreach ($entry in $entries) {
    $target = Join-Path $output $entry.path
    New-Item -ItemType Directory -Path (Split-Path $target -Parent) -Force | Out-Null
    Copy-Item -LiteralPath (Join-Path $sourceRoot $entry.path) -Destination $target
    $sourceHash = (Get-FileHash -LiteralPath (Join-Path $sourceRoot $entry.path) -Algorithm SHA256).Hash.ToLowerInvariant()
    $copiedHash = (Get-FileHash -LiteralPath $target -Algorithm SHA256).Hash.ToLowerInvariant()
    if ($copiedHash -ne $entry.sha256 -or $sourceHash -ne $entry.sha256) { throw "Source changed during build: $($entry.path). Discard this partial release." }
}
Copy-Item -LiteralPath (Join-Path $sourceRoot 'deployment/exam_release_README.txt') -Destination (Join-Path $output 'README.txt')
Copy-Item -LiteralPath (Join-Path $sourceRoot 'tools/verify_exam_release.php') -Destination (Join-Path $output 'verify_release.php')
Copy-Item -LiteralPath (Join-Path $sourceRoot 'tools/check_exam_database.php') -Destination (Join-Path $output 'check_database.php')
Copy-Item -LiteralPath (Join-Path $sourceRoot 'tools/exam_schema_health.php') -Destination (Join-Path $output 'exam_schema_health.php')
Copy-Item -LiteralPath (Join-Path $sourceRoot 'deployment/exam_schema_contract.json') -Destination (Join-Path $output 'exam_schema_contract.json')
foreach ($support in $manifest.supportFiles) {
    if ($support.source -notmatch '^(deployment|database/migrations)/[A-Za-z0-9_-]+\.(sql|txt)$' -or $support.target -notmatch '^[A-Za-z0-9_-]+\.(sql|txt)$') {
        throw 'Invalid release support file.'
    }
    Copy-Item -LiteralPath (Join-Path $sourceRoot $support.source) -Destination (Join-Path $output $support.target)
}
$upgradeFiles = @($manifest.upgradeSql)
if ($upgradeFiles.Count -eq 0 -or @($upgradeFiles | Select-Object -Unique).Count -ne $upgradeFiles.Count) {
    throw 'Cumulative migration list is empty or duplicated.'
}
$migrationEntries = @()
$upgradeText = "-- Exam release cumulative upgrade. Back up the selected school DB first.`n"
$upgradeText += "-- Run against exactly one selected school DB; stop on any SQL error.`n"
$upgradeText += "CREATE TABLE IF NOT EXISTS app_schema_migrations (`n"
$upgradeText += "  migration_name VARCHAR(100) NOT NULL PRIMARY KEY,`n"
$upgradeText += "  checksum CHAR(64) NOT NULL,`n"
$upgradeText += "  applied_at DATETIME NOT NULL`n"
$upgradeText += ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;`n"
foreach ($file in $upgradeFiles) {
    if ($file -notmatch '^[A-Za-z0-9_-]+\.sql$') { throw "Invalid migration name: $file" }
    $source = Join-Path $output $file
    if (-not (Test-Path -LiteralPath $source -PathType Leaf)) { throw "Migration not bundled: $file" }
    $hash = (Get-FileHash -LiteralPath $source -Algorithm SHA256).Hash.ToLowerInvariant()
    $migrationEntries += [ordered]@{path = $file; sha256 = $hash}
    $upgradeText += "`n-- START $file`n"
    $upgradeText += [IO.File]::ReadAllText($source).TrimEnd() + "`n"
    $upgradeText += "-- END $file`n"
    $upgradeText += "INSERT INTO app_schema_migrations (migration_name, checksum, applied_at)`n"
    $upgradeText += "VALUES ('$file', '$hash', UTC_TIMESTAMP())`n"
    $upgradeText += "ON DUPLICATE KEY UPDATE migration_name = migration_name;`n"
}
[IO.File]::WriteAllText((Join-Path $output 'upgrade_exam.sql'), $upgradeText, (New-Object Text.UTF8Encoding($false)))
$release = [ordered]@{
    name = $manifest.name
    builtAtUtc = [DateTime]::UtcNow.ToString('o')
    sourceRoot = $sourceRoot
    requiredFiles = $manifest.requiredFiles
    files = $entries
    schemaContractSha256 = (Get-FileHash -LiteralPath (Join-Path $output 'exam_schema_contract.json') -Algorithm SHA256).Hash.ToLowerInvariant()
    upgradeSqlSha256 = (Get-FileHash -LiteralPath (Join-Path $output 'upgrade_exam.sql') -Algorithm SHA256).Hash.ToLowerInvariant()
    migrations = $migrationEntries
}
$json = $release | ConvertTo-Json -Depth 6
[IO.File]::WriteAllText((Join-Path $output 'release-manifest.json'), $json, (New-Object Text.UTF8Encoding($false)))
$healthData = [ordered]@{
    contract = (Get-Content -LiteralPath (Join-Path $output 'exam_schema_contract.json') -Raw | ConvertFrom-Json)
    files = $entries
    migrations = $migrationEntries
}
$healthJson = $healthData | ConvertTo-Json -Depth 16 -Compress
$encoded = [Convert]::ToBase64String([Text.Encoding]::UTF8.GetBytes($healthJson))
$healthPhp = "<?php`ndefined('BASEPATH') or exit('No direct script access allowed');`nreturn json_decode(base64_decode('$encoded'), true);`n"
$healthTarget = Join-Path $output 'application/config/exam_deployment_manifest.php'
New-Item -ItemType Directory -Path (Split-Path $healthTarget -Parent) -Force | Out-Null
[IO.File]::WriteAllText($healthTarget, $healthPhp, (New-Object Text.UTF8Encoding($false)))
& $PhpBinary -l $healthTarget
if ($LASTEXITCODE -ne 0) { throw 'Generated UI health manifest failed PHP lint.' }
$payloadRoot = Join-Path $output 'deploy_payload'
foreach ($entry in $entries) {
    $source = Join-Path $output $entry.path
    $target = Join-Path $payloadRoot $entry.path
    New-Item -ItemType Directory -Path (Split-Path $target -Parent) -Force | Out-Null
    Copy-Item -LiteralPath $source -Destination $target
    if ((Get-FileHash -LiteralPath $target -Algorithm SHA256).Hash.ToLowerInvariant() -ne $entry.sha256) {
        throw "Deploy payload hash mismatch: $($entry.path)"
    }
}
$payloadHealth = Join-Path $payloadRoot 'application/config/exam_deployment_manifest.php'
New-Item -ItemType Directory -Path (Split-Path $payloadHealth -Parent) -Force | Out-Null
Copy-Item -LiteralPath $healthTarget -Destination $payloadHealth
if ((Get-FileHash -LiteralPath $payloadHealth -Algorithm SHA256).Hash -ne (Get-FileHash -LiteralPath $healthTarget -Algorithm SHA256).Hash) {
    throw 'Deploy payload health manifest mismatch.'
}
& $PhpBinary (Join-Path $output 'verify_release.php') $output
if ($LASTEXITCODE -ne 0) { throw 'Package verification failed. Do not deploy.' }
& $PhpBinary (Join-Path $output 'verify_release.php') $sourceRoot
if ($LASTEXITCODE -ne 0) { throw 'Main source changed during build. Do not deploy.' }
Write-Output "RELEASE READY: $output"
Write-Output 'All payload files were built from and verified against the main source. No server/database was changed.'
