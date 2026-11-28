<?php

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$fixture = sys_get_temp_dir() . '/student-photo-' . bin2hex(random_bytes(5)) . '/';
define('BASEPATH', __DIR__);
define('FCPATH', $fixture);
function base_url($path = '') { return 'https://school.test/' . ltrim($path, '/'); }

try {
    mkdir($fixture . 'uploads/student_images', 0777, true);
    $one_pixel_png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
    file_put_contents($fixture . 'uploads/student_images/24088.png', $one_pixel_png);
    file_put_contents($fixture . 'uploads/student_images/24088.BMP', 'corrupt image');
    touch($fixture . 'uploads/student_images/24088.png', 1000000000);
    touch($fixture . 'uploads/student_images/24088.BMP', 1000000010);
    require dirname(__DIR__) . '/application/libraries/Student_photo.php';
    $photos = new Student_photo();

    $candidates = $photos->candidates('uploads/student_images/saved-name.jpg', '24088');
    if ($candidates !== array(
        'https://school.test/uploads/student_images/24088.png',
        'https://school.test/uploads/student_images/saved-name.jpg',
        'https://school.test/uploads/student_images/no_image.png',
    )) {
        throw new RuntimeException('Photo candidates are not valid, ordered, and complete.');
    }
    unlink($fixture . 'uploads/student_images/24088.BMP');
    unlink($fixture . 'uploads/student_images/24088.png');
    if ($photos->url('uploads/student_images/saved-name.jpg', '24088') !== 'https://school.test/uploads/student_images/saved-name.jpg') {
        throw new RuntimeException('Saved student image is not used after admission-number fallback.');
    }
    if ($photos->url('saved-name.png', '24088') !== 'https://school.test/uploads/student_images/saved-name.png') {
        throw new RuntimeException('Legacy filename-only stored image is not supported.');
    }
    if ($photos->url('', 'missing') !== 'https://school.test/uploads/student_images/no_image.png') {
        throw new RuntimeException('Missing photo does not use the real placeholder.');
    }
    if ($photos->url('../config/database.php', '') !== 'https://school.test/uploads/student_images/no_image.png') {
        throw new RuntimeException('Unsafe stored photo path was accepted.');
    }

    $multiple = file_get_contents(dirname(__DIR__) . '/application/views/admin/certificate/generatemultiple.php');
    $single = file_get_contents(dirname(__DIR__) . '/application/views/admin/certificate/studentidcard.php');
    if (strpos($multiple, '$student_photo->candidates($student->image, $student->admission_no)') === false
        || strpos($single, "\$student_photo->candidates(\$resultlist[0]['image'], \$resultlist[0]['admission_no'])") === false
        || strpos($multiple, "\$CI->load->library('Student_photo')") === false
        || strpos($single, "\$CI->load->library('Student_photo')") === false
        || strpos($multiple, 'idcardPhotoFallback') === false
        || strpos($single, 'idcardPhotoFallback') === false) {
        throw new RuntimeException('Both ID-card print paths do not use the browser fallback chain.');
    }
    $controller = file_get_contents(dirname(__DIR__) . '/application/controllers/admin/Generateidcard.php');
    $selection = file_get_contents(dirname(__DIR__) . '/application/views/admin/certificate/generateidcard.php');
    if (strpos($controller, "'design-5'") === false
        || strpos($selection, 'Design 5 - Classic White Wave') === false
        || strpos($multiple, '.design-5 .design-5-background') === false
        || strpos($multiple, 'ecoal_student_id_background.png') === false
        || strpos($multiple, 'class="student-details"') === false) {
        throw new RuntimeException('Classic White Wave selection or its original layout was removed.');
    }
    echo "PASS: ID cards skip corrupt files and fall back from admission photo to DB photo.\n";
} catch (Throwable $error) {
    fwrite(STDERR, 'FAIL: ' . $error->getMessage() . PHP_EOL);
    exit(1);
} finally {
    if (is_file($fixture . 'uploads/student_images/24088.png')) unlink($fixture . 'uploads/student_images/24088.png');
    if (is_file($fixture . 'uploads/student_images/24088.BMP')) unlink($fixture . 'uploads/student_images/24088.BMP');
    if (is_dir($fixture . 'uploads/student_images')) rmdir($fixture . 'uploads/student_images');
    if (is_dir($fixture . 'uploads')) rmdir($fixture . 'uploads');
    if (is_dir($fixture)) rmdir($fixture);
}
