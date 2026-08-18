<?php
$student_details = is_array($student_details) ? $student_details : array();

if (!function_exists('tc_value')) {
    function tc_value($data, $key, $default = '-')
    {
        return isset($data[$key]) && trim((string) $data[$key]) !== '' ? trim((string) $data[$key]) : $default;
    }
}

if (!function_exists('tc_date')) {
    function tc_date($value)
    {
        if (empty($value) || $value === '0000-00-00') {
            return '-';
        }
        $timestamp = strtotime($value);
        return $timestamp ? date('d-m-Y', $timestamp) : $value;
    }
}

if (!function_exists('tc_number_words')) {
    function tc_number_words($number)
    {
        $words = array(
            0 => 'Zero', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
            6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
            11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
            15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
            19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty',
            50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
        );
        $number = (int) $number;
        if ($number < 21) {
            return $words[$number];
        }
        if ($number < 100) {
            return $words[10 * floor($number / 10)] . (($number % 10) ? ' ' . $words[$number % 10] : '');
        }
        if ($number < 1000) {
            return $words[floor($number / 100)] . ' Hundred' . (($number % 100) ? ' ' . tc_number_words($number % 100) : '');
        }
        if ($number < 100000) {
            return tc_number_words(floor($number / 1000)) . ' Thousand' . (($number % 1000) ? ' ' . tc_number_words($number % 1000) : '');
        }
        return (string) $number;
    }
}

if (!function_exists('tc_date_words')) {
    function tc_date_words($value)
    {
        if (empty($value) || $value === '0000-00-00') {
            return '-';
        }
        $timestamp = strtotime($value);
        if (!$timestamp) {
            return '-';
        }
        return strtoupper(tc_number_words(date('j', $timestamp)) . ' ' . date('F', $timestamp) . ' ' . tc_number_words(date('Y', $timestamp)));
    }
}

$session_year = isset($session_name) && trim($session_name) !== '' ? trim($session_name) : date('Y') . '-' . date('y', strtotime('+1 year'));
$student_name = tc_value($student_details, 'student_name');
$father_name = tc_value($student_details, 'father_name');
$mother_name = tc_value($student_details, 'mother_name');
$admission_class = tc_value($student_details, 'nationality', tc_value($student_details, 'class'));
$category = tc_value($student_details, 'category');
$caste = tc_value($student_details, 'cast');
$dob = tc_value($student_details, 'dob', '');
$dob_display = tc_date($dob);
$dob_words = tc_date_words($dob);
$admission_date = tc_date(tc_value($student_details, 'admission_date', ''));
$date_application = tc_date(tc_value($student_details, 'dateofapplication', ''));
$date_issue = tc_date(tc_value($student_details, 'dateofissue', ''));
$subject = tc_value($student_details, 'subject', 'Hindi English Science Math');
$subject_parts = preg_split('/[\s,]+/', trim($subject));
$subject_parts = array_values(array_filter($subject_parts));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Transfer Certificate</title>
    <meta charset="UTF-8">
    <style>
        @page { size: A4 portrait; margin: 4mm; }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; background: #fff; color: #000; }
        body { font-family: "Times New Roman", Times, serif; font-size: 11px; line-height: 1.04; }
        .tc-page { width: 202mm; min-height: 289mm; margin: 0 auto; padding: 5mm 7mm 26mm; border: 2px solid #000; background: #fff; position: relative; page-break-inside: avoid; }
        .school { border: 1.5px solid #000; border-radius: 4px; min-height: 31mm; padding: 4mm 4mm 2mm; margin-bottom: 5px; position: relative; }
        .school-logo { position: absolute; left: 5mm; top: 4mm; width: 27mm; height: 27mm; object-fit: contain; }
        .school-text { padding-left: 31mm; text-align: center; }
        .school h1 { margin: 0; font-size: 27px; letter-spacing: .7px; font-weight: 700; line-height: 1; text-transform: uppercase; }
        .school .address { font-size: 16px; font-family: Arial, sans-serif; font-weight: 500; margin-top: 4px; line-height: 1.18; }
        .school .meta { display: flex; justify-content: space-between; gap: 8px; font-family: Arial, sans-serif; font-size: 13px; font-weight: 700; margin-top: 9px; }
        .title { text-align: center; color: #5b0000; font-size: 17px; font-weight: 700; margin: 5px 0 6px; text-decoration: underline; }
        .certificate-meta { margin-bottom: 4px; }
        .top-row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 6px; font-weight: 700; margin-bottom: 2px; }
        .top-row .center { text-align: center; }
        .top-row .right { text-align: right; }
        .line { border-bottom: 1px solid #000; display: inline-block; min-width: 70px; padding: 0 4px; font-weight: 700; }
        table.tc-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .tc-table td { vertical-align: top; padding: 1.25px 3px; }
        .tc-table .num { width: 22px; text-align: right; padding-right: 2px; }
        .tc-table .label { width: 56%; }
        .tc-table .value { border-bottom: 1px solid #000; font-weight: 700; min-height: 13px; }
        .subjects span { display: inline-block; min-width: 60px; border-bottom: 1px solid #000; margin-right: 5px; padding: 0 3px; }
        .footer { position: absolute; left: 7mm; right: 7mm; bottom: 7mm; display: grid; grid-template-columns: 1fr 1fr 1fr; align-items: end; gap: 10px; font-weight: 700; }
        .signature { text-align: center; padding-top: 14px; }
        .signature .sign-line { border-top: 1px solid #000; padding-top: 4px; }
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .tc-page { margin: 0; width: auto; height: 289mm; min-height: 0; page-break-after: avoid; overflow: hidden; }
        }
    </style>
</head>
<body>
<div class="tc-page">
    <div class="school">
        <img class="school-logo" src="<?php echo base_url('uploads/EcoalLogo.jpg'); ?>" alt="E-Coal International School">
        <div class="school-text">
            <h1>E-Coal International School</h1>
            <div class="address">BEHIND WAIDHAN COURT DISTT. SINGRAULI (M.P.) - 486886<br>+91-7610313116</div>
            <div class="meta">
                <span>Affiliated to : CBSE BOARD</span>
                <span>Affiliation No. : -1031203</span>
                <span>School Code No:- 23500822123</span>
            </div>
        </div>
    </div>

    <div class="title">TRANSFER CERTIFICATE - <?php echo $session_year; ?></div>

    <div class="certificate-meta">
    <div class="top-row">
        <div>Book No.: <span class="line"><?php echo tc_value($student_details, 'book_no'); ?></span></div>
        <div class="center">Sr. No.: <span class="line"><?php echo tc_value($student_details, 'searial_no'); ?></span></div>
        <div class="right">Scholar No.: <span class="line"><?php echo tc_value($student_details, 'admission_no'); ?></span></div>
    </div>
    <div class="top-row">
        <div>PEN: <span class="line"><?php echo tc_value($student_details, 'pen_number'); ?></span></div>
        <div class="center">SSSMID: <span class="line"><?php echo tc_value($student_details, 'samagra_id'); ?></span></div>
        <div class="right">Aadhar No.: <span class="line"><?php echo tc_value($student_details, 'adhar_no'); ?></span></div>
    </div>
    </div>

    <table class="tc-table">
        <tr><td class="num">1.</td><td class="label">Name of the Student</td><td class="value"><?php echo $student_name; ?></td></tr>
        <tr><td class="num">2.</td><td class="label">Father/Guardian's Name</td><td class="value"><?php echo $father_name; ?></td></tr>
        <tr><td class="num">3.</td><td class="label">Mother's Name</td><td class="value"><?php echo $mother_name; ?></td></tr>
        <tr><td class="num">4.</td><td class="label">Nationality</td><td class="value">Indian</td></tr>
        <tr><td class="num">5.</td><td class="label">Whether the candidate belongs to Schedule Caste / Schedule Tribe / OBC / General</td><td class="value"><?php echo $category; ?><?php echo $caste !== '-' ? ' &nbsp; Caste: ' . $caste : ''; ?></td></tr>
        <tr><td class="num">6.</td><td class="label">Date of first admission in the School with class</td><td class="value"><?php echo $admission_date; ?> &nbsp; Class: <?php echo $admission_class; ?></td></tr>
        <tr><td class="num">7.</td><td class="label">Date of birth (In Christian Era) according to Admission Register (In Figure)</td><td class="value"><?php echo $dob_display; ?></td></tr>
        <tr><td class="num"></td><td class="label">(In Words)</td><td class="value"><?php echo $dob_words; ?></td></tr>
        <tr><td class="num">8.</td><td class="label">Class in which the pupil last studied (In Figure)</td><td class="value"><?php echo tc_value($student_details, 'class'); ?></td></tr>
        <tr><td class="num">9.</td><td class="label">School / Board's Annual Examination last taken with result</td><td class="value"><?php echo tc_value($student_details, 'lastresult'); ?></td></tr>
        <tr><td class="num">10.</td><td class="label">Whether failed, if so once / twice in the same class</td><td class="value"><?php echo tc_value($student_details, 'iffailed', 'No'); ?></td></tr>
        <tr>
            <td class="num">11.</td><td class="label">Subject Studied</td>
            <td class="value subjects">
                <?php for ($i = 0; $i < 6; $i++) { ?>
                    <span><?php echo isset($subject_parts[$i]) ? ($i + 1) . '. ' . $subject_parts[$i] : ($i + 1) . '. '; ?></span>
                <?php } ?>
            </td>
        </tr>
        <tr><td class="num">12.</td><td class="label">Whether qualified for promotion to the higher class, if so, to which class</td><td class="value"><?php echo tc_value($student_details, 'promotionclass'); ?></td></tr>
        <tr><td class="num">13.</td><td class="label">Month up to which the pupil has paid school dues</td><td class="value"><?php echo tc_value($student_details, 'monthpaid'); ?></td></tr>
        <tr><td class="num">14.</td><td class="label">Any fee concession availed of, if so the nature of such concession</td><td class="value"><?php echo tc_value($student_details, 'conession', 'No'); ?></td></tr>
        <tr><td class="num">15.</td><td class="label">Total number of Working days</td><td class="value"><?php echo tc_value($student_details, 'workingdays'); ?></td></tr>
        <tr><td class="num">16.</td><td class="label">Total number of Working days present</td><td class="value"><?php echo tc_value($student_details, 'presentdays'); ?></td></tr>
        <tr><td class="num">17.</td><td class="label">Whether NCC Cadet / Boy Scout / Girl Guide (details may be given)</td><td class="value"><?php echo tc_value($student_details, 'activities', 'No'); ?></td></tr>
        <tr><td class="num">18.</td><td class="label">Games played or extra-curricular activities in which the pupil usually took part (Mention Achievement level therein)</td><td class="value"><?php echo tc_value($student_details, 'game'); ?></td></tr>
        <tr><td class="num">19.</td><td class="label">General conduct</td><td class="value"><?php echo tc_value($student_details, 'generalconduct', 'Good'); ?></td></tr>
        <tr><td class="num">20.</td><td class="label">Date of application for certificate</td><td class="value"><?php echo $date_application; ?></td></tr>
        <tr><td class="num">21.</td><td class="label">Date of issue of certificate</td><td class="value"><?php echo $date_issue; ?></td></tr>
        <tr><td class="num">22.</td><td class="label">Reason for leaving school</td><td class="value"><?php echo tc_value($student_details, 'reason'); ?></td></tr>
        <tr><td class="num">23.</td><td class="label">Any other remarks</td><td class="value"><?php echo tc_value($student_details, 'remark'); ?></td></tr>
    </table>

    <div class="footer">
        <div class="signature"><div class="sign-line">Checked By<br>(Full Name & Sign)</div></div>
        <div class="signature"><div class="sign-line">Incharge Scholar Register</div></div>
        <div class="signature"><div class="sign-line">Principal Signature<br>& Seal</div></div>
    </div>
</div>
</body>
</html>
