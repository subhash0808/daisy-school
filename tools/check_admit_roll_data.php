<?php
// Read-only diagnostic for admit-card roll numbers. It never updates school data.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

define('BASEPATH', dirname(__DIR__) . '/system/');
$config = require dirname(__DIR__) . '/application/config/database_local.php';
$db = new mysqli($config['hostname'], $config['username'], $config['password'], $config['database'], (int) $config['port']);
if ($db->connect_errno) {
    fwrite(STDERR, "DB connection failed.\n");
    exit(1);
}
$db->set_charset('utf8mb4');

function scalar(mysqli $db, $sql) {
    $result = $db->query($sql);
    if (!$result) { throw new RuntimeException($db->error); }
    $row = $result->fetch_row();
    return $row ? $row[0] : null;
}

try {
    $has_active = (int) scalar($db, "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'student_session' AND COLUMN_NAME = 'is_active'");
    echo 'student_session.is_active: ' . ($has_active ? 'YES' : 'NO') . PHP_EOL;
    $session_id = (int) scalar($db, 'SELECT session_id FROM sch_settings ORDER BY id LIMIT 1');
    echo 'Current session ID: ' . $session_id . PHP_EOL;

    $active_condition = $has_active ? " AND student_session.is_active = 'yes'" : '';
    $scope = " FROM student_session INNER JOIN students ON students.id = student_session.student_id WHERE student_session.session_id = {$session_id}{$active_condition}";
    echo 'Active current-session rows: ' . scalar($db, 'SELECT COUNT(*)' . $scope) . PHP_EOL;
    echo 'Active rows with roll 0/blank: ' . scalar($db, "SELECT COUNT(*)" . $scope . " AND (student_session.roll_no IS NULL OR TRIM(student_session.roll_no) = '' OR CAST(student_session.roll_no AS UNSIGNED) = 0)") . PHP_EOL;
    echo 'Students with duplicate current-session rows: ' . scalar($db, "SELECT COUNT(*) FROM (SELECT student_id FROM student_session WHERE session_id = {$session_id} GROUP BY student_id HAVING COUNT(*) > 1) duplicate_rows") . PHP_EOL;
    $summary = $db->query("SELECT classes.class, sections.section, COUNT(*) total, SUM(CASE WHEN student_session.roll_no IS NULL OR TRIM(student_session.roll_no) = '' OR CAST(student_session.roll_no AS UNSIGNED) = 0 THEN 1 ELSE 0 END) zero_roll FROM student_session INNER JOIN students ON students.id=student_session.student_id INNER JOIN classes ON classes.id=student_session.class_id INNER JOIN sections ON sections.id=student_session.section_id WHERE student_session.session_id={$session_id}{$active_condition} GROUP BY student_session.class_id, student_session.section_id ORDER BY classes.class, sections.section");
    if (!$summary) { throw new RuntimeException($db->error); }
    while ($row = $summary->fetch_assoc()) {
        if ((int) $row['zero_roll'] > 0) {
            echo sprintf("CLASS: %s / %s total=%d zero_roll=%d\n", $row['class'], $row['section'], $row['total'], $row['zero_roll']);
        }
    }
    $target = $db->query("SELECT students.admission_no, students.firstname, students.lastname, student_session.id student_session_id, student_session.roll_no FROM student_session INNER JOIN students ON students.id=student_session.student_id INNER JOIN classes ON classes.id=student_session.class_id INNER JOIN sections ON sections.id=student_session.section_id WHERE student_session.session_id={$session_id}{$active_condition} AND classes.class='I' AND sections.section='A' AND (student_session.roll_no IS NULL OR TRIM(student_session.roll_no)='' OR CAST(student_session.roll_no AS UNSIGNED)=0) ORDER BY students.firstname, students.lastname");
    if (!$target) { throw new RuntimeException($db->error); }
    while ($row = $target->fetch_assoc()) {
        echo sprintf("CLASS I/A ZERO: admission=%s student_session_id=%s name=%s %s\n", $row['admission_no'], $row['student_session_id'], $row['firstname'], $row['lastname']);
    }

    $sql = "SELECT students.admission_no, students.firstname, students.lastname, student_session.id AS student_session_id, student_session.roll_no, students.roll_no AS legacy_roll_no"
        . $scope
        . " AND (student_session.roll_no IS NULL OR TRIM(student_session.roll_no) = '' OR CAST(student_session.roll_no AS UNSIGNED) = 0)"
        . ' ORDER BY students.admission_no LIMIT 30';
    $result = $db->query($sql);
    if (!$result) { throw new RuntimeException($db->error); }
    while ($row = $result->fetch_assoc()) {
        echo sprintf("ZERO: admission=%s student_session_id=%s session_roll=%s legacy_roll=%s name=%s %s\n",
            $row['admission_no'], $row['student_session_id'], var_export($row['roll_no'], true), var_export($row['legacy_roll_no'], true), $row['firstname'], $row['lastname']);
    }
    echo "READ ONLY: no records changed.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
