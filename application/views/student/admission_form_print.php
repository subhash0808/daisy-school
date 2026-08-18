<?php
$logo_dir = !empty($sch_setting->admin_logo) ? 'admin_logo' : 'admin_small_logo';
$logo_file = !empty($sch_setting->admin_logo) ? $sch_setting->admin_logo : $sch_setting->admin_small_logo;
$logo_url = base_url('uploads/school_content/' . $logo_dir . '/' . $logo_file);
$student_name = trim($student['firstname'] . ' ' . $student['lastname']);
$class_section = trim($student['class'] . (!empty($student['section']) ? ' (' . $student['section'] . ')' : ''));
$admission_date = !empty($student['admission_date']) ? date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['admission_date'])) : '';
$dob = !empty($student['dob']) ? date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob'])) : '';

if (!function_exists('admission_doc_status')) {
    function admission_doc_status($docs, $needle)
    {
        foreach ($docs as $doc) {
            if (stripos($doc['title'], $needle) !== false) {
                return '<span class="received">Received</span>';
            }
        }
        return '<span class="not-received">Not Received</span>';
    }
}
?>
<style>
    .admission-form-page {
        background: #fff;
        color: #111;
        max-width: 210mm;
        min-height: 297mm;
        margin: 0 auto;
        padding: 7mm;
        font-family: Arial, Helvetica, sans-serif;
        box-shadow: 0 0 10px rgba(0,0,0,.18);
    }
    .admission-print-actions {
        max-width: 210mm;
        margin: 12px auto;
        text-align: right;
    }
    .af-header {
        display: grid;
        grid-template-columns: 78px 1fr 180px;
        gap: 8px;
        align-items: center;
        border: 2px solid #1a1a1a;
        border-bottom: 0;
        padding: 7px;
    }
    .af-logo {
        width: 68px;
        height: 68px;
        object-fit: contain;
        border-radius: 50%;
        border: 1px solid #ddd;
    }
    .af-school h1 {
        margin: 0;
        color: #e31b0c;
        font-size: 29px;
        line-height: 1.05;
        font-weight: 800;
        text-align: center;
    }
    .af-school .meta {
        text-align: center;
        color: #1b5e20;
        font-size: 13px;
        font-weight: 700;
        margin-top: 3px;
    }
    .af-contact {
        font-size: 12px;
        font-weight: 700;
        line-height: 1.6;
        text-align: right;
    }
    .af-title {
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-left: 2px solid #1a1a1a;
        border-right: 2px solid #1a1a1a;
        background: #9d0808;
        color: #fff;
        font-size: 17px;
        font-weight: 800;
        text-align: center;
    }
    .af-title div {
        padding: 2px 4px;
    }
    .af-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 185px;
        border-left: 2px solid #1a1a1a;
        border-right: 2px solid #1a1a1a;
        border-bottom: 2px solid #1a1a1a;
    }
    .af-info {
        grid-column: span 2;
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-right: 1px solid #777;
    }
    .af-field {
        min-height: 23px;
        border-right: 1px solid #999;
        border-bottom: 1px solid #999;
        padding: 3px 5px;
        font-size: 15px;
        line-height: 1.1;
    }
    .af-field.full {
        grid-column: span 2;
    }
    .af-label {
        color: #071d83;
        font-weight: 800;
    }
    .received {
        color: #139900;
        font-weight: 800;
    }
    .not-received {
        color: #f00;
        font-weight: 800;
    }
    .af-photo-box {
        padding: 6px;
        border-bottom: 1px solid #999;
        text-align: center;
    }
    .af-photo {
        width: 145px;
        height: 155px;
        object-fit: cover;
        border: 1px solid #2c4cff;
        background: #fafafa;
    }
    .af-photo-caption {
        font-size: 11px;
        color: #666;
        margin-top: 4px;
    }
    .af-large-area {
        border-left: 2px solid #1a1a1a;
        border-right: 2px solid #1a1a1a;
        min-height: 130px;
    }
    .af-declaration {
        border: 1px dotted #777;
        margin-top: 22px;
        padding: 10px;
        min-height: 90px;
        font-size: 14px;
    }
    .af-signatures {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        margin-top: 42px;
        text-align: center;
        font-weight: 700;
    }
    .af-signatures div:before {
        content: "";
        display: block;
        border-top: 1px solid #111;
        width: 70%;
        margin: 0 auto 6px;
    }
    @media print {
        .main-header, .main-sidebar, .content-header, .admission-print-actions, .main-footer { display: none !important; }
        .content-wrapper { margin: 0 !important; padding: 0 !important; }
        .content { padding: 0 !important; }
        .admission-form-page {
            width: 210mm;
            min-height: 297mm;
            margin: 0;
            padding: 5mm;
            box-shadow: none;
            page-break-after: avoid;
        }
        @page { size: A4 portrait; margin: 5mm; }
    }
</style>

<div class="content-wrapper">
    <section class="content">
        <div class="admission-print-actions">
            <a href="<?php echo site_url('student/view/' . $student['id']); ?>" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>
            <button onclick="window.print()" class="btn btn-primary"><i class="fa fa-print"></i> Print Admission Form</button>
        </div>
        <div class="admission-form-page">
            <div class="af-header">
                <div><img src="<?php echo $logo_url; ?>" class="af-logo" alt="Logo"></div>
                <div class="af-school">
                    <h1><?php echo html_escape($sch_setting->name); ?></h1>
                    <div class="meta"><?php echo html_escape($sch_setting->address); ?></div>
                </div>
                <div class="af-contact">
                    <?php if (!empty($sch_setting->dise_code)) { ?>UDISE Code - <?php echo html_escape($sch_setting->dise_code); ?><br><?php } ?>
                    <?php if (!empty($sch_setting->phone)) { ?><i class="fa fa-phone"></i> <?php echo html_escape($sch_setting->phone); ?><br><?php } ?>
                    <?php if (!empty($sch_setting->email)) { ?><i class="fa fa-envelope"></i> <?php echo html_escape($sch_setting->email); ?><?php } ?>
                </div>
            </div>
            <div class="af-title">
                <div>Session <?php echo html_escape($session_name); ?></div>
                <div>Admission Form</div>
            </div>
            <div class="af-grid">
                <div class="af-info">
                    <div class="af-field"><span class="af-label">Admission Date :</span> <?php echo html_escape($admission_date); ?></div>
                    <div class="af-field"><span class="af-label">Aadhar No:</span> <?php echo html_escape($student['adhar_no']); ?></div>
                    <div class="af-field"><span class="af-label">Student ID:</span> <?php echo html_escape($student['admission_no']); ?></div>
                    <div class="af-field"><span class="af-label">Registration No:</span> <?php echo html_escape($student['roll_no']); ?></div>
                    <div class="af-field"><span class="af-label">Class:</span> <?php echo html_escape($class_section); ?></div>
                    <div class="af-field"><span class="af-label">Samagra ID:</span> <?php echo html_escape($student['samagra_id']); ?></div>
                    <div class="af-field full"><span class="af-label">Name:</span> <?php echo html_escape($student_name); ?></div>
                    <div class="af-field full"><span class="af-label">Father:</span> <?php echo html_escape($student['father_name']); ?></div>
                    <div class="af-field full"><span class="af-label">Mother:</span> <?php echo html_escape($student['mother_name']); ?></div>
                    <div class="af-field"><span class="af-label">Mobile No.:</span> <?php echo html_escape($student['mobileno']); ?></div>
                    <div class="af-field"><span class="af-label">E-Mail:</span> <?php echo html_escape($student['email']); ?></div>
                    <div class="af-field"><span class="af-label">Birth Date:</span> <?php echo html_escape($dob); ?></div>
                    <div class="af-field"><span class="af-label">Gender:</span> <?php echo html_escape($student['gender']); ?></div>
                    <div class="af-field"><span class="af-label">Religion:</span> <?php echo html_escape($student['religion']); ?></div>
                    <div class="af-field"><span class="af-label">Category:</span> <?php echo html_escape($student['category']); ?> &nbsp; <span class="af-label">Caste:</span> <?php echo html_escape($student['cast']); ?></div>
                    <div class="af-field"><span class="af-label">Vehicle:</span> <?php echo !empty($student['vehicle_no']) ? html_escape($student['vehicle_no']) : 'No Vehicle Alloted'; ?></div>
                    <div class="af-field"><span class="af-label">Location:</span> <?php echo html_escape($student['route_title']); ?></div>
                    <div class="af-field full"><span class="af-label">Address:</span> <?php echo html_escape($student['current_address']); ?></div>
                    <div class="af-field"><span class="af-label">Transfer Certificate:</span> <?php echo admission_doc_status($student_doc, 'transfer'); ?></div>
                    <div class="af-field"><span class="af-label">Character Certificate:</span> <?php echo admission_doc_status($student_doc, 'character'); ?></div>
                    <div class="af-field"><span class="af-label">Last Exam Report Card:</span> <?php echo admission_doc_status($student_doc, 'report'); ?></div>
                    <div class="af-field"><span class="af-label">Birth Certificate:</span> <?php echo admission_doc_status($student_doc, 'birth'); ?></div>
                    <div class="af-field full"><span class="af-label">Previous School Name:</span> <?php echo html_escape($student['previous_school']); ?></div>
                    <div class="af-field"><span class="af-label">Previous Exam:</span></div>
                    <div class="af-field"><span class="af-label">Previous Exam Result:</span></div>
                    <div class="af-field"><span class="af-label">Bank A/c No:</span> <?php echo html_escape($student['bank_account_no']); ?></div>
                    <div class="af-field"><span class="af-label">IFSC Code:</span> <?php echo html_escape($student['ifsc_code']); ?></div>
                    <div class="af-field"><span class="af-label">PEN No:</span> <?php echo html_escape($custom_values['pen']); ?></div>
                    <div class="af-field"><span class="af-label">Blood Group:</span> <?php echo html_escape($student['blood_group']); ?></div>
                    <div class="af-field"><span class="af-label">Father's Adhar:</span> <?php echo html_escape($custom_values['father_aadhaar']); ?></div>
                    <div class="af-field"><span class="af-label">Mother's Adhar:</span> <?php echo html_escape($custom_values['mother_aadhaar']); ?></div>
                    <div class="af-field full"><span class="af-label">Apaar ID:</span> <?php echo html_escape($custom_values['apaar']); ?></div>
                </div>
                <div class="af-photo-box">
                    <?php $photo = !empty($student['image']) ? base_url($student['image']) : base_url('uploads/student_images/no_image.png'); ?>
                    <img src="<?php echo $photo; ?>" class="af-photo" alt="Student Photo">
                    <div class="af-photo-caption">Student Photo</div>
                </div>
            </div>
            <div class="af-large-area"></div>
            <div class="af-declaration">
                <b>Declaration :</b>
                <p>I hereby declare that the information furnished above is true and correct to the best of my knowledge. I agree to follow the rules and regulations of the school.</p>
            </div>
            <div class="af-signatures">
                <div>Parent / Guardian Sign</div>
                <div>Class Teacher</div>
                <div>Principal</div>
            </div>
        </div>
    </section>
</div>

<?php if (!empty($auto_print)) { ?>
<script>
    window.addEventListener('load', function () {
        setTimeout(function () { window.print(); }, 600);
    });
</script>
<?php } ?>
