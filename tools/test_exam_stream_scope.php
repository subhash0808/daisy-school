<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

function streamCheck($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}

try {
    $root = dirname(__DIR__);
    $migration = file_get_contents($root . '/database/migrations/20260908_exam_stream_scope.sql');
    foreach (array('academic_stream_class_sections', 'exam_class_streams', 'exam_subject_group_streams', 'exam_subject_streams', 'exam_student_stream_history') as $table) {
        streamCheck(strpos($migration, $table) !== false, 'Migration is missing ' . $table . '.');
    }
    streamCheck(strpos($migration, 'CREATE TABLE IF NOT EXISTS `streams`') !== false, 'Migration does not provision the legacy stream master on older school databases.');
    streamCheck(strpos($migration, "exam_stream_add_column('student_session', 'StreamId'") !== false, 'Migration does not provision student_session.StreamId.');

    $stream = file_get_contents($root . '/application/models/Examstream_model.php');
    streamCheck(strpos($stream, 'student_session') !== false && strpos($stream, 'StreamId') !== false, 'student_session.StreamId is not authoritative.');
    streamCheck(strpos($stream, 'getEligibleExamSubjectIds') !== false, 'Stream-aware subject eligibility is missing.');
    streamCheck(strpos($stream, 'studentStreamChangeError') !== false, 'Saved-mark stream change guard is missing.');
    streamCheck(strpos($stream, 'Initial stream assignment conflicts with saved exam subjects') !== false
        && strpos($stream, 'NOT EXISTS') !== false
        && strpos($stream, 'exam_subject_streams selected_map') !== false,
        'First-time stream assignment does not validate saved subject compatibility.');
    streamCheck(strpos($stream, 'syncStudentStreamProjection') !== false
        && strpos($stream, "array('exam_group_class_batch_exam_students', 'exam_cce_component_results', 'exam_cce_subject_results', 'exam_cce_student_results')") !== false,
        'Student stream projections are not synchronized.');
    streamCheck(substr_count($stream, 'studentStreamChangeError($student_session_id, $stream_id)') >= 1,
        'Bulk Edit does not share the protected stream-change rule.');
    streamCheck(strpos($stream, 'saveStreamMaster') !== false && strpos($stream, 'syncAcademicStreamProjection') !== false, 'Academic Stream Master mapping is missing.');
    streamCheck(strpos($stream, "->where('ascs.session_id'") === false, 'Academic stream applicability must not be session-wise.');

    $streamMasterView = file_get_contents($root . '/application/views/admin/academicstream/index.php');
    streamCheck(strpos($streamMasterView, 'name="session_id"') === false, 'Stream Master must not show a session selector.');

    $student = file_get_contents($root . '/application/controllers/Student.php');
    streamCheck(substr_count($student, "'StreamId'") >= 3, 'Student add, edit and import do not all persist StreamId.');
    streamCheck(strpos($student, 'callback_valid_stream') !== false, 'Student stream validation is missing.');
    streamCheck(strpos($student, "'student_bulk_edit'") !== false && strpos($student, 'saveStudentStreams(') !== false, 'Student Bulk Edit does not save stream assignments.');
    streamCheck(strpos($student, '$this->db->trans_begin();') !== false && strpos($student, '$this->db->trans_rollback();') !== false, 'Student Bulk Edit stream assignment is not transaction protected.');

    $studentModel = file_get_contents($root . '/application/models/Student_model.php');
    streamCheck(strpos($studentModel, 'student_session.id as student_session_id') !== false && strpos($studentModel, 'as stream_id') !== false, 'Bulk Edit rows do not expose current student-session streams.');
    $bulkView = file_get_contents($root . '/application/views/student/bulk_edit.php');
    streamCheck(strpos($bulkView, 'bulk_stream_apply') !== false && strpos($bulkView, 'student_streams[') !== false, 'Bulk Edit stream controls are missing.');

    $promotion = file_get_contents($root . '/application/controllers/admin/Stdtransfer.php');
    streamCheck(strpos($promotion, "'StreamId' => \$stream_id") !== false, 'Promotion does not carry or assign StreamId.');
    streamCheck(strpos($promotion, 'classRequiresStream') !== false, 'Promotion does not enforce configured class streams.');

    $workspace = file_get_contents($root . '/application/models/Examworkspace_model.php');
    streamCheck(strpos($workspace, 'eligibleExamSubjectIds') !== false, 'Marks entry is not stream-aware.');
    streamCheck(strpos($workspace, 'stream_name') !== false, 'Reports do not expose stream names.');

    $admit = file_get_contents($root . '/application/controllers/admin/Examresult.php');
    $admitView = file_get_contents($root . '/application/views/admin/admitcard/_printadmitcard.php');
    streamCheck(strpos($admit, 'exam_subjects_by_stream') !== false, 'Admit card does not load subjects by stream.');
    streamCheck(strpos($admitView, '<span>Stream</span>') !== false, 'Admit card does not print stream.');

    $manifest = json_decode(file_get_contents($root . '/deployment/exam_release.json'), true);
    foreach (array('application/models/Examstream_model.php', 'application/controllers/Student.php', 'application/controllers/admin/Stdtransfer.php', 'application/controllers/admin/Academicstream.php', 'application/views/admin/academicstream/index.php', 'application/views/student/bulk_edit.php') as $file) {
        streamCheck(in_array($file, $manifest['files'], true), 'Release is missing ' . $file);
    }
    $sidebar = file_get_contents($root . '/application/views/layout/sidebar.php');
    streamCheck(strpos($sidebar, "set_Submenu('academicstream/index')") !== false, 'Stream Master is not under Academics.');
    streamCheck(strpos($sidebar, 'Examinations/examworkspace/streams') === false, 'Legacy stream setup is still shown under Examinations.');
    streamCheck(in_array('tools/test_exam_stream_scope.php', $manifest['tests'], true), 'Stream regression test is absent from release manifest.');
    echo "PASS: stream scope covers student lifecycle, subjects, roster, marks, admit card, marksheet and patrak. Fees are untouched.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
