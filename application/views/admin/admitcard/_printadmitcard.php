<?php
$subject_count  = !empty($exam_subjects) ? count($exam_subjects) : 0;
$cards_per_page = ($subject_count <= 4) ? 6 : 4;
$layout_class   = ($cards_per_page == 6) ? 'six-card' : 'four-card';
$logo_url       = base_url('uploads/EcoalLogo.jpg');
$school_name    = !empty($admitcard->heading) ? $admitcard->heading : 'E-COAL INTERNATIONAL SCHOOL';
$exam_title     = !empty($exam->exam) ? $exam->exam : (!empty($admitcard->title) ? $admitcard->title : 'ADMIT CARD');

function admit_card_text($value)
{
    return strtoupper(trim((string) $value));
}
?>
<style type="text/css">
    @page {
        size: A4 portrait;
        margin: 8mm;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
        color: #000;
        font-family: Arial, Helvetica, sans-serif;
        background: #fff;
    }

    .admit-page {
        width: 194mm;
        min-height: 281mm;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        align-content: start;
        gap: 5mm 6mm;
        page-break-after: always;
    }

    .admit-page:last-child {
        page-break-after: auto;
    }

    .admit-card {
        border: 1.4px solid #111;
        border-radius: 2px;
        overflow: hidden;
        background: #fff;
        display: flex;
        flex-direction: column;
        page-break-inside: avoid;
    }

    .four-card .admit-card {
        min-height: 132mm;
    }

    .six-card .admit-card {
        min-height: 86mm;
    }

    .school-head {
        display: grid;
        grid-template-columns: 16mm 1fr;
        gap: 2mm;
        align-items: center;
        padding: 2mm 3mm 1.5mm;
        border-bottom: 1.2px solid #111;
    }

    .school-logo {
        width: 14mm;
        height: 14mm;
        object-fit: contain;
    }

    .school-title {
        text-align: center;
        line-height: 1.15;
    }

    .school-title h2 {
        margin: 0;
        font-family: "Times New Roman", serif;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .2px;
    }

    .school-title p {
        margin: 1px 0 0;
        font-size: 9px;
        font-weight: 700;
    }

    .card-title {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        padding: 1mm 3mm;
        border-bottom: 1.2px solid #111;
        font-size: 10px;
        font-weight: 700;
    }

    .card-title .center {
        font-family: "Times New Roman", serif;
        font-size: 13px;
        text-align: center;
    }

    .student-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        column-gap: 4mm;
        row-gap: .8mm;
        padding: 2mm 3mm;
        border-bottom: 1.2px solid #111;
        font-size: 10px;
    }

    .info-line {
        display: grid;
        grid-template-columns: 22mm 1fr;
        gap: 1.5mm;
        line-height: 1.25;
    }

    .info-line span:first-child {
        font-weight: 700;
    }

    .info-line b {
        font-family: "Times New Roman", serif;
        font-size: 10.5px;
    }

    .subject-wrap {
        padding: 1.8mm 3mm 2.5mm;
        flex: 1;
    }

    .subject-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 9.5px;
    }

    .subject-table th,
    .subject-table td {
        border: 1.1px solid #111;
        padding: 1.2mm 1.4mm;
        line-height: 1.1;
        text-align: center;
        vertical-align: middle;
    }

    .subject-table th {
        font-family: "Times New Roman", serif;
        font-size: 10.5px;
        font-weight: 700;
    }

    .subject-table .subject-name {
        text-align: left;
        font-weight: 700;
    }

    .six-card .school-head {
        padding-top: 1.4mm;
        padding-bottom: 1mm;
    }

    .six-card .school-logo {
        width: 12mm;
        height: 12mm;
    }

    .six-card .school-title h2 {
        font-size: 11.5px;
    }

    .six-card .school-title p {
        font-size: 8px;
    }

    .six-card .card-title {
        font-size: 8.5px;
        padding: .8mm 2.5mm;
    }

    .six-card .card-title .center {
        font-size: 11.5px;
    }

    .six-card .student-info {
        font-size: 8.7px;
        padding: 1.4mm 2.5mm;
        column-gap: 2mm;
    }

    .six-card .info-line {
        grid-template-columns: 17mm 1fr;
    }

    .six-card .info-line b {
        font-size: 9px;
    }

    .six-card .subject-wrap {
        padding: 1.2mm 2.5mm 1.8mm;
    }

    .six-card .subject-table {
        font-size: 8.5px;
    }

    .six-card .subject-table th,
    .six-card .subject-table td {
        padding: .8mm 1mm;
    }

    @media print {
        html,
        body {
            width: 210mm;
            min-height: 297mm;
        }

        .admit-page {
            margin: 0;
            box-shadow: none;
        }
    }
</style>

<?php
if (!empty($student_details)) {
    $card_index = 0;
    foreach ($student_details as $student_key => $student_value) {
        if ($card_index % $cards_per_page == 0) {
            if ($card_index > 0) {
                echo '</div>';
            }
            echo '<div class="admit-page ' . $layout_class . '">';
        }

        $student_name = trim($student_value->firstname . ' ' . $student_value->lastname);
        ?>
        <div class="admit-card">
            <div class="school-head">
                <img class="school-logo" src="<?php echo $logo_url; ?>" alt="School Logo">
                <div class="school-title">
                    <h2><?php echo admit_card_text($school_name); ?></h2>
                    <p>BEHIND WAIDHAN COURT DISTT. SINGRAULI (M.P.)-486886</p>
                    <p>Contact No. : 7610313116</p>
                </div>
            </div>

            <div class="card-title">
                <div>Sc. No. <?php echo $student_value->admission_no; ?></div>
                <div class="center">ADMIT CARD</div>
                <div style="text-align:right;">Exam : <?php echo admit_card_text($exam_title); ?></div>
            </div>

            <div class="student-info">
                <div class="info-line"><span>Name :</span><b><?php echo admit_card_text($student_name); ?></b></div>
                <div class="info-line"><span>Exam Time :</span><b><?php echo !empty($exam_subjects[0]->time_from) ? $exam_subjects[0]->time_from : ''; ?></b></div>
                <div class="info-line"><span>Father :</span><b><?php echo admit_card_text($student_value->father_name); ?></b></div>
                <div class="info-line"><span>Stream :</span><b>Common</b></div>
                <div class="info-line"><span>DOB :</span><b><?php echo !empty($student_value->dob) ? date($this->customlib->getSchoolDateFormat(), strtotime($student_value->dob)) : ''; ?></b></div>
                <div class="info-line"><span>Section :</span><b><?php echo admit_card_text($student_value->section); ?></b></div>
                <div class="info-line"><span>Roll No. :</span><b><?php echo $student_value->new_roll_no; ?></b></div>
                <div class="info-line"><span>Class :</span><b><?php echo admit_card_text($student_value->class); ?></b></div>
            </div>

            <div class="subject-wrap">
                <table class="subject-table">
                    <thead>
                        <tr>
                            <th style="width: 12%;">SNo</th>
                            <th>Subject Name</th>
                            <th style="width: 30%;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($exam_subjects)) {
                            $subject_serial = 1;
                            foreach ($exam_subjects as $subject_value) {
                                ?>
                                <tr>
                                    <td><?php echo $subject_serial; ?></td>
                                    <td class="subject-name"><?php echo admit_card_text($subject_value->subject_name); ?></td>
                                    <td><?php echo date($this->customlib->getSchoolDateFormat(), strtotime($subject_value->date_from)); ?></td>
                                </tr>
                                <?php
                                $subject_serial++;
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
        $card_index++;
    }

    if ($card_index > 0) {
        echo '</div>';
    }
}
?>
