<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

function rosterCheck($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

try {
    $root = dirname(__DIR__);
    $migration = file_get_contents($root . '/deployment/exam_central_roster.sql');
    $preflight = file_get_contents($root . '/deployment/bulk_marks_preflight.sql');
    rosterCheck(strpos($migration, 'exam_roster_scopes') !== false, 'Roster scope migration missing.');
    rosterCheck(strpos($migration, 'exam_roster_exclusions') !== false, 'Roster exclusion migration missing.');
    rosterCheck(strpos($preflight, "'exam_roster_scopes', 'roster_status'") !== false, 'Preflight does not verify roster schema.');
    rosterCheck(strpos($preflight, "'student_session', 'StreamId'") !== false && strpos($preflight, "'streams', 'stream'") !== false, 'Preflight does not verify stream dependencies.');

    $roster = file_get_contents($root . '/application/models/Examroster_model.php');
    rosterCheck(strpos($roster, "->where('ss.is_active', 'yes')") !== false, 'Roster is not sourced from active student_session records.');
    rosterCheck(strpos($roster, "students.is_active', 'yes'") === false, 'Roster must not depend on students.is_active.');
    rosterCheck(strpos($roster, "field_exists('StreamId', 'student_session')") !== false && strpos($roster, "table_exists('streams')") !== false, 'Roster does not tolerate an older database before stream dependencies are installed.');
    rosterCheck(strpos($roster, 'markScheduleReady') !== false && strpos($roster, 'schedule_ready') !== false, 'Schedule-ready lifecycle missing.');
    rosterCheck(strpos($roster, 'openMarksEntry') !== false && strpos($roster, 'marks_entry_open') !== false, 'Roster snapshot lifecycle missing.');
    rosterCheck(strpos($roster, 'changeLifecycleState') !== false && strpos($roster, "'published'") !== false, 'Lock/publish lifecycle missing.');
    rosterCheck(strpos($roster, 'saveExclusions') !== false && strpos($roster, 'Sync New Active Students') === false, 'Roster exclusion service missing.');

    $controller = file_get_contents($root . '/application/controllers/admin/Examgroup.php');
    rosterCheck(strpos($controller, 'saverosterexclusions') !== false, 'Review/exclude endpoint missing.');
    rosterCheck(strpos($controller, 'syncroster') !== false, 'New student sync endpoint missing.');
    rosterCheck(strpos($controller, 'updaterosterstate') !== false, 'Roster lifecycle endpoint missing.');
    rosterCheck(strpos($controller, 'openMarksEntry(') !== false, 'Legacy marks entry does not lock a roster snapshot.');
    rosterCheck(strpos($controller, 'examroster_model->sync(') !== false, 'Subject save does not auto-sync the roster.');

    $workspace = file_get_contents($root . '/application/models/Examworkspace_model.php');
    rosterCheck(strpos($workspace, 'getScopeStatus($exam_id, $class_id, $section_id)') !== false, 'Bulk marks is not reading the locked roster.');
    rosterCheck(strpos($workspace, "->where('ss.is_active', 'yes')") !== false, 'Workspace live roster is not student_session based.');

    $admit = file_get_contents($root . '/application/controllers/admin/Examresult.php');
    rosterCheck(strpos($admit, 'getEligibleStudentIds') !== false, 'Admit card ignores centralized roster exclusions.');

    $roster_view = file_get_contents($root . '/application/views/admin/examgroup/_partialexamRoster.php');
    rosterCheck(strpos($roster_view, 'Lock Roster') !== false && strpos($roster_view, 'Mark Published') !== false, 'Roster lifecycle controls missing from review UI.');

    $manifest = json_decode(file_get_contents($root . '/deployment/exam_release.json'), true);
    foreach (array('application/models/Examroster_model.php', 'application/views/admin/examgroup/_partialexamRoster.php') as $file) {
        rosterCheck(in_array($file, $manifest['files'], true), 'Release is missing ' . $file);
    }
    rosterCheck(in_array('tools/test_exam_central_roster.php', $manifest['tests'], true), 'Roster regression test absent from release manifest.');
    echo "PASS: central student_session roster, snapshot, exclusion, workspace and admit-card wiring. No DB accessed.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
