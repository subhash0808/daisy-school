<?php
$CI =& get_instance();
if (!isset($CI->student_photo)) {
    $CI->load->library('Student_photo');
}
$student_photo = $CI->student_photo;

$orientation = isset($orientation) && $orientation == 'portrait' ? 'portrait' : 'landscape';
$card_design = isset($card_design) && in_array($card_design, array('design-1', 'design-2', 'design-3', 'design-4', 'design-5')) ? $card_design : 'design-1';
if ($card_design === 'design-5') {
    $orientation = 'portrait';
}
$school      = !empty($sch_setting[0]) ? $sch_setting[0] : array();
$school_name = !empty($school['name']) ? $school['name'] : 'E-COAL INTERNATIONAL SCHOOL';
$school_address = !empty($school['address']) ? $school['address'] : 'BEHIND WAIDHAN COURT DISTT. SINGRAULI (M.P.)-486886';
$phone       = !empty($school['phone']) ? $school['phone'] : '7610313116';
$session     = !empty($school['current_session']['session']) ? $school['current_session']['session'] : '';
$logo_url    = base_url('uploads/EcoalLogo.jpg');
$signature_url = base_url('uploads/student_id_card/background/Sign.png');
$classic_background_url = base_url('uploads/student_id_card/background/ecoal_student_id_background.png');

function idcard_text($value)
{
    return strtoupper(trim((string) $value));
}

function idcard_photo_attributes($urls)
{
    $first = reset($urls);
    $fallbacks = array_slice($urls, 1);
    return 'src="' . html_escape($first) . '" data-photo-fallbacks="'
        . html_escape(json_encode($fallbacks)) . '" onerror="idcardPhotoFallback(this)"';
}

?>
<script>
function idcardPhotoFallback(image) {
    var fallbacks = [];
    try {
        fallbacks = JSON.parse(image.getAttribute('data-photo-fallbacks') || '[]');
    } catch (error) {
        fallbacks = [];
    }
    if (!fallbacks.length) {
        image.onerror = null;
        return;
    }
    image.setAttribute('data-photo-fallbacks', JSON.stringify(fallbacks.slice(1)));
    image.src = fallbacks[0];
}
</script>
<style type="text/css">
    @page {
        size: <?php echo $orientation == 'portrait' ? 'A4 landscape' : 'A4 portrait'; ?>;
        margin: 7mm;
    }

    * {
        box-sizing: border-box;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color-adjust: exact !important;
    }

    body {
        margin: 0;
        padding: 0;
        background: #fff;
        color: #172033;
        font-family: Arial, Helvetica, sans-serif;
    }

    .id-page {
        width: <?php echo $orientation == 'portrait' ? '283mm' : '196mm'; ?>;
        min-height: <?php echo $orientation == 'portrait' ? '196mm' : '283mm'; ?>;
        display: grid;
        grid-template-columns: <?php echo $orientation == 'portrait' ? 'repeat(5, 54mm)' : 'repeat(2, 85.6mm)'; ?>;
        grid-auto-rows: <?php echo $orientation == 'portrait' ? '85.6mm' : '54mm'; ?>;
        gap: <?php echo $orientation == 'portrait' ? '5mm 3mm' : '2.8mm 5mm'; ?>;
        align-content: start;
        justify-content: center;
        page-break-after: always;
    }

    .id-page:last-child {
        page-break-after: auto;
    }

    .id-card {
        width: <?php echo $orientation == 'portrait' ? '54mm' : '85.6mm'; ?>;
        height: <?php echo $orientation == 'portrait' ? '85.6mm' : '54mm'; ?>;
        border: 1px solid #163b63;
        border-radius: 2.2mm;
        overflow: hidden;
        background: #ffffff;
        position: relative;
        page-break-inside: avoid;
        box-shadow: inset 0 0 0 .45mm #e8f3ff;
    }

    .id-card:before,
    .id-card:after {
        content: "";
        position: absolute;
        z-index: 0;
        pointer-events: none;
    }

    .id-card > * {
        position: relative;
        z-index: 1;
    }

    .design-5-background {
        display: none;
    }

    .card-head {
        min-height: <?php echo $orientation == 'portrait' ? '19mm' : '14.5mm'; ?>;
        padding: <?php echo $orientation == 'portrait' ? '2.2mm 1.5mm 1.4mm' : '1.6mm 2mm 1.1mm'; ?>;
        background: #071b3f !important;
        background-image: linear-gradient(135deg, #061a3f 0%, #0b2f6d 58%, #084b7a 100%) !important;
        color: #fff !important;
        display: grid;
        grid-template-columns: <?php echo $orientation == 'portrait' ? '10mm 1fr' : '11mm 1fr'; ?>;
        gap: 1.2mm;
        align-items: center;
        border-bottom: .7mm solid #ff9d19 !important;
    }

    .school-logo {
        width: <?php echo $orientation == 'portrait' ? '9mm' : '10mm'; ?>;
        height: <?php echo $orientation == 'portrait' ? '9mm' : '10mm'; ?>;
        object-fit: contain;
        background: #fff;
        border-radius: 50%;
        padding: .5mm;
    }

    .school-title {
        text-align: center;
        line-height: 1.08;
    }

    .school-title h2 {
        margin: 0;
        font-family: "Times New Roman", serif;
        font-size: <?php echo $orientation == 'portrait' ? '8px' : '10.8px'; ?>;
        letter-spacing: .2px;
        color: #ffffff !important;
        text-shadow: 0 .25mm .45mm rgba(0, 0, 0, .5);
    }

    .school-title p {
        margin: .4mm 0 0;
        font-size: <?php echo $orientation == 'portrait' ? '5.2px' : '6.4px'; ?>;
        font-weight: 700;
        color: #e9f7ff !important;
        text-shadow: 0 .2mm .35mm rgba(0, 0, 0, .5);
    }

    .id-ribbon {
        height: <?php echo $orientation == 'portrait' ? '5.8mm' : '5.2mm'; ?>;
        background: #071b3f !important;
        color: #ffffff !important;
        text-align: center;
        font-weight: 800;
        font-size: <?php echo $orientation == 'portrait' ? '8.4px' : '9.6px'; ?>;
        line-height: <?php echo $orientation == 'portrait' ? '5.8mm' : '5.2mm'; ?>;
        letter-spacing: .8px;
        border-bottom: .45mm solid #ff9d19 !important;
        text-shadow: 0 .3mm .5mm rgba(0, 0, 0, .35);
    }

    .card-body {
        padding: <?php echo $orientation == 'portrait' ? '1.4mm 1.8mm 1.5mm' : '1.5mm 2mm'; ?>;
        display: grid;
        grid-template-columns: <?php echo $orientation == 'portrait' ? '1fr' : '18mm 1fr'; ?>;
        gap: <?php echo $orientation == 'portrait' ? '1.1mm' : '2mm'; ?>;
    }

    .photo {
        width: <?php echo $orientation == 'portrait' ? '17mm' : '17mm'; ?>;
        height: <?php echo $orientation == 'portrait' ? '20mm' : '20mm'; ?>;
        margin: <?php echo $orientation == 'portrait' ? '0 auto' : '0'; ?>;
        border: 1.2px solid #071b3f;
        border-radius: 1.5mm;
        object-fit: cover;
        background: #f2f5f8;
        box-shadow: 0 0 0 .6mm #ffffff, 0 .6mm 1.2mm rgba(7, 27, 63, .22);
    }

    .student-name {
        color: #071b3f;
        font-family: "Times New Roman", serif;
        font-size: <?php echo $orientation == 'portrait' ? '8.5px' : '10.5px'; ?>;
        font-weight: 800;
        text-align: <?php echo $orientation == 'portrait' ? 'center' : 'left'; ?>;
        line-height: 1.05;
        margin-bottom: .8mm;
    }

    .detail-row {
        display: grid;
        grid-template-columns: <?php echo $orientation == 'portrait' ? '15mm 1fr' : '18mm 1fr'; ?>;
        gap: .8mm;
        font-size: <?php echo $orientation == 'portrait' ? '6.5px' : '7.8px'; ?>;
        line-height: 1.14;
        margin-bottom: <?php echo $orientation == 'portrait' ? '.55mm' : '.65mm'; ?>;
    }

    .detail-row span:first-child {
        color: #071b3f;
        font-weight: 800;
    }

    .detail-row span:last-child {
        color: #111;
        font-weight: 700;
        word-break: break-word;
    }

    .card-signature {
        position: absolute;
        right: <?php echo $orientation == 'portrait' ? '2mm' : '2.5mm'; ?>;
        bottom: <?php echo $orientation == 'portrait' ? '5.8mm' : '5.3mm'; ?>;
        width: <?php echo $orientation == 'portrait' ? '15mm' : '18mm'; ?>;
        height: <?php echo $orientation == 'portrait' ? '8mm' : '7mm'; ?>;
        object-fit: contain;
        object-position: right bottom;
        z-index: 3;
    }

    .card-foot {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: <?php echo $orientation == 'portrait' ? '5mm' : '4.5mm'; ?>;
        background: #0c4170;
        color: #fff;
        text-align: center;
        font-size: <?php echo $orientation == 'portrait' ? '5.6px' : '6.4px'; ?>;
        line-height: <?php echo $orientation == 'portrait' ? '5mm' : '4.5mm'; ?>;
        font-weight: 700;
    }

    .design-1 {
        border-color: #0aa690;
        box-shadow: inset 0 0 0 .45mm #c9fff5;
    }

    .design-1:before {
        width: 17mm;
        height: 60mm;
        left: -8mm;
        top: 13mm;
        background: #11b8a2;
        border-radius: 0 14mm 14mm 0;
    }

    .design-1:after {
        width: 16mm;
        height: 38mm;
        right: -9mm;
        top: 18mm;
        background: #ff9d19;
        border-radius: 14mm 0 0 14mm;
    }

    .design-1 .card-head {
        background: #071b3f !important;
        background-image: linear-gradient(135deg, #071b3f 0%, #083869 54%, #0aa690 100%) !important;
        color: #fff !important;
    }

    .design-1 .school-title p {
        color: #fff2d8 !important;
    }

    .design-1 .id-ribbon {
        background: #071b3f !important;
        color: #fff !important;
        border-bottom-color: #ff9d19 !important;
    }

    .design-1 .card-foot {
        background: #ff9d19;
        color: #fff;
    }

    .design-2 {
        border-color: #048318;
        background: linear-gradient(160deg, #027114 0 30%, #ffffff 30% 100%);
        box-shadow: 0 1mm 3mm rgba(0, 0, 0, .18);
    }

    .design-2:after {
        width: 100%;
        height: 14mm;
        top: 28mm;
        left: 0;
        background: linear-gradient(158deg, transparent 0 49%, #ffc400 50% 55%, rgba(255,255,255,.92) 56% 100%);
    }

    .design-2 .card-head {
        background: #071b3f !important;
        background-image: linear-gradient(135deg, #071b3f 0%, #016d13 100%) !important;
        color: #fff !important;
    }

    .design-2 .id-ribbon {
        background: #071b3f !important;
        color: #fff !important;
        border-bottom-color: #ffc400 !important;
    }

    .design-2 .photo {
        border: 1.4px solid #08a51e;
        box-shadow: 0 0 0 1mm #fff;
    }

    .design-2 .card-foot {
        background: #08a51e;
    }

    .design-3 {
        border-color: #2646b8;
        box-shadow: inset 0 0 0 .45mm #dfe7ff;
    }

    .design-3:before {
        width: 110%;
        height: 19mm;
        left: -5%;
        top: -5mm;
        background: #3158c9;
        border-radius: 0 0 50% 50%;
    }

    .design-3 .card-head {
        background: #071b3f !important;
        background-image: linear-gradient(135deg, #071b3f 0%, #2446b8 100%) !important;
        color: #fff !important;
    }

    .design-3 .id-ribbon {
        background: #071b3f !important;
        color: #fff !important;
        border-bottom-color: #ff9b22 !important;
    }

    .design-3 .photo {
        border: 1.4px solid #ff9b22;
        border-radius: 2mm;
    }

    .design-3 .detail-row span:first-child,
    .design-3 .student-name {
        color: #2646b8;
    }

    .design-3 .card-foot {
        background: #3158c9;
    }

    .design-4 {
        border-color: #047c69;
        background: linear-gradient(115deg, #dfffd9 0%, #fff8c6 55%, #bdf2dd 100%);
        box-shadow: inset 0 0 0 .45mm #b8f4dd;
    }

    .design-4:before {
        width: 19mm;
        height: 19mm;
        top: -8mm;
        right: -5mm;
        background: #40d3a6;
        border-radius: 50%;
    }

    .design-4:after {
        width: 17mm;
        height: 17mm;
        bottom: -6mm;
        left: -6mm;
        background: #40d3a6;
        border-radius: 50%;
    }

    .design-4 .card-head {
        background: #071b3f !important;
        background-image: linear-gradient(135deg, #071b3f 0%, #047c69 100%) !important;
        color: #f2fff9 !important;
    }

    .design-4 .id-ribbon {
        background: #071b3f !important;
        color: #fff !important;
        border-bottom-color: #40d3a6 !important;
    }

    .design-4 .card-foot {
        background: #047c69;
        color: #fff;
    }

    .design-4 .photo {
        border-color: #047c69;
    }

    .design-5 {
        border: 0;
        border-radius: 1.8mm;
        background: #fff;
        box-shadow: 0 .8mm 2.5mm rgba(17, 24, 39, .2);
    }

    .design-5 .design-5-background {
        display: block;
        position: absolute;
        inset: 0;
        z-index: 0;
        width: 100%;
        height: 100%;
        object-fit: fill;
    }

    .design-5 .card-head,
    .design-5 .id-ribbon,
    .design-5 .card-signature,
    .design-5 .card-foot {
        display: none;
    }

    .design-5 .card-body {
        position: absolute;
        inset: 0;
        z-index: 2;
        display: block;
        padding: 0;
    }

    .design-5 .photo {
        position: absolute;
        top: 18.5mm;
        left: 50%;
        width: 22.2mm;
        height: 25mm;
        margin: 0;
        transform: translateX(-50%);
        border: 0;
        border-radius: 2.4mm;
        background: #dce4ec;
        box-shadow: none;
        object-fit: cover;
    }

    .design-5 .student-details {
        position: absolute;
        top: 45.5mm;
        left: 3.2mm;
        right: 3.2mm;
        padding: 0;
        border: 0;
        background: transparent;
    }

    .design-5 .student-name {
        margin-bottom: 1.2mm;
        color: #17126f;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 9px;
        line-height: 1.1;
        text-shadow: 0 .25mm 0 #fff, .25mm 0 0 #fff, 0 -.25mm 0 #fff, -.25mm 0 0 #fff;
    }

    .design-5 .detail-row {
        grid-template-columns: 12mm 1fr;
        gap: .8mm;
        margin-bottom: .65mm;
        font-size: 6.5px;
        line-height: 1.13;
    }

    .design-5 .detail-row span:first-child {
        color: #17126f;
        text-shadow: 0 .2mm 0 #fff, .2mm 0 0 #fff, 0 -.2mm 0 #fff, -.2mm 0 0 #fff;
    }

    .design-5 .detail-row span:last-child {
        color: #111827;
        text-shadow: 0 .2mm 0 #fff, .2mm 0 0 #fff, 0 -.2mm 0 #fff, -.2mm 0 0 #fff;
    }
</style>

<?php
if (!empty($students)) {
    $per_page = 10;
    $index    = 0;
    foreach ($students as $student) {
        if ($index % $per_page == 0) {
            if ($index > 0) {
                echo '</div>';
            }
            echo '<div class="id-page">';
        }

        $name    = trim($student->firstname . ' ' . $student->lastname);
        $mobile  = trim((string) $student->mobileno);
        $father_mobile = trim((string) $student->father_phone);
        $phones  = trim($mobile . ((!empty($mobile) && !empty($father_mobile)) ? ' / ' : '') . $father_mobile);
        $address = !empty($student->current_address) ? $student->current_address : $student->permanent_address;
        ?>
        <div class="id-card <?php echo $card_design; ?>">
            <img class="design-5-background" src="<?php echo $classic_background_url; ?>" alt="">
            <div class="card-head">
                <img class="school-logo" src="<?php echo $logo_url; ?>" alt="School Logo">
                <div class="school-title">
                    <h2><?php echo idcard_text($school_name); ?></h2>
                    <p><?php echo idcard_text($school_address); ?></p>
                    <p>Contact No. : <?php echo $phone; ?></p>
                </div>
            </div>
            <div class="id-ribbon">IDENTITY CARD<?php echo !empty($session) ? ' - ' . $session : ''; ?></div>
            <div class="card-body">
                <img class="photo" <?php echo idcard_photo_attributes($student_photo->candidates($student->image, $student->admission_no)); ?> alt="Student Photo">
                <div class="student-details">
                    <div class="student-name"><?php echo idcard_text($name); ?></div>
                    <div class="detail-row"><span>Father</span><span><?php echo idcard_text($student->father_name); ?></span></div>
                    <div class="detail-row"><span>Mother</span><span><?php echo idcard_text($student->mother_name); ?></span></div>
                    <div class="detail-row"><span>DOB</span><span><?php echo !empty($student->dob) && $student->dob != '0000-00-00' ? date($this->customlib->getSchoolDateFormat(), $this->customlib->dateYYYYMMDDtoStrtotime($student->dob)) : ''; ?></span></div>
                    <div class="detail-row"><span>Class</span><span><?php echo idcard_text($student->class . ' - ' . $student->section); ?></span></div>
                    <div class="detail-row"><span>Mobile</span><span><?php echo $phones; ?></span></div>
                    <div class="detail-row"><span>Address</span><span><?php echo idcard_text($address); ?></span></div>
                </div>
            </div>
            <img class="card-signature" src="<?php echo $signature_url; ?>" alt="Signature">
            <div class="card-foot">E-COAL INTERNATIONAL SCHOOL</div>
        </div>
        <?php
        $index++;
    }
    if ($index > 0) {
        echo '</div>';
    }
}
?>
