<?php

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

try {
    $source = file_get_contents(dirname(__DIR__) . '/application/models/Student_model.php');
    if ($source === false) {
        throw new RuntimeException('Student model is missing.');
    }
    $start = strpos($source, 'public function getByStudentSession(');
    $end = strpos($source, 'public function get(', $start === false ? 0 : $start);
    if ($start === false || $end === false || $end <= $start) {
        throw new RuntimeException('Could not inspect getByStudentSession().');
    }
    $body = substr($source, $start, $end - $start);
    if (strpos($body, 'streams.stream AS stream_name') === false) {
        throw new RuntimeException('Fees student lookup does not select the stream name.');
    }
    if (strpos($body, "join('streams', 'streams.id = student_session.StreamId', 'left')") === false) {
        throw new RuntimeException('Fees student lookup selects streams.stream without joining streams.');
    }
    if (strpos($body, "where('student_session.id', \$student_session_id)") === false) {
        throw new RuntimeException('Fees student lookup lost its student-session scope.');
    }
    echo "PASS: Fees Collection student lookup joins the stream master without changing fee scope.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
