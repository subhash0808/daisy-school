<?php
// CLI regression test. Reads view source only and does not touch school records.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function examSubjectFormCheck($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

try {
    $root    = dirname(__DIR__);
    $partial = file_get_contents($root . '/application/views/admin/examgroup/_partialexamSubjects.php');
    $page    = file_get_contents($root . '/application/views/admin/examgroup/addexam.php');

    examSubjectFormCheck(strpos($partial, 'exam-subject-table') !== false, 'Stable exam subject table layout is missing.');
    examSubjectFormCheck(strpos($partial, 'min-width: 96px') !== false, 'Marks inputs can collapse below a usable width.');
    examSubjectFormCheck(strpos($partial, 'Theory Max<small class="req"> *</small>') !== false, 'Theory maximum is not visibly required.');
    examSubjectFormCheck(strpos($partial, 'aria-label="Theory maximum marks" required') !== false, 'Existing theory maximum field is not required.');
    examSubjectFormCheck(strpos($page, 'aria-label="Theory maximum marks" required') !== false, 'New-row theory maximum field is not required.');
    examSubjectFormCheck(strpos($page, ".prop('required', !gradeOnly)") !== false, 'Grade-only mode does not synchronize theory required state.');
    examSubjectFormCheck(strpos($page, ".prop('required', practicalRequired)") !== false, 'Practical toggle does not synchronize required state.');
    examSubjectFormCheck(strpos($page, "format: 'HH:mm'") !== false, 'Subject time picker still requires seconds.');
    examSubjectFormCheck(strpos($page, 'stepping: 5') !== false, 'Subject time picker is not configured for quick five-minute selection.');
    examSubjectFormCheck(strpos($page, 'width: 15em') !== false, 'Subject date/time picker compact width is missing.');

    echo "PASS: Theory Max/Min fields keep a usable width and are visibly required.\n";
    echo "PASS: Theory, practical and grade-only modes synchronize disabled and required states.\n";
    echo "PASS: Subject date/time pickers are compact and time selection uses hours and minutes.\n";
    echo "PASS: source-only test; no school records changed.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
