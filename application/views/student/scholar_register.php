<?php
$fmt_date = function ($date) {
    if (empty($date) || $date == '0000-00-00') {
        return '';
    }

    return date('d-m-Y', strtotime($date));
};

$date_value = function ($date) {
    if (empty($date) || $date == '0000-00-00') {
        return '';
    }

    return date('Y-m-d', strtotime($date));
};

$student_name = '';
if (!empty($student)) {
    $student_name = trim($student['firstname'] . ' ' . $student['lastname']);
}

$image = 'uploads/student_images/no_image.png';
if (!empty($student['image'])) {
    $image = $student['image'];
}

$can_edit = $this->rbac->hasPrivilege('student', 'can_edit');
?>
<style>
    .scholar-toolbar {
        display: flex;
        gap: 10px;
        align-items: flex-end;
        flex-wrap: wrap;
    }
    .scholar-toolbar .form-group {
        margin-bottom: 0;
    }
    .scholar-register {
        background: #fff;
        color: #111;
        border: 1px solid #222;
        padding: 18px;
        font-size: 13px;
    }
    .scholar-title {
        text-align: center;
        border-bottom: 2px solid #111;
        padding-bottom: 10px;
        margin-bottom: 12px;
    }
    .scholar-title h2 {
        margin: 0 0 4px;
        font-size: 24px;
        font-weight: 700;
    }
    .scholar-title .school-address {
        font-size: 12px;
    }
    .scholar-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 120px;
        gap: 0;
        border-top: 1px solid #333;
        border-left: 1px solid #333;
        margin-bottom: 14px;
    }
    .scholar-info-cell {
        min-height: 44px;
        border-right: 1px solid #333;
        border-bottom: 1px solid #333;
        padding: 7px 9px;
    }
    .scholar-info-cell label {
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        color: #444;
        margin-bottom: 3px;
        font-weight: 700;
    }
    .scholar-photo {
        grid-row: span 3;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 6px;
    }
    .scholar-photo img {
        max-width: 96px;
        max-height: 120px;
        border: 1px solid #777;
        padding: 3px;
        background: #fff;
    }
    .scholar-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    .scholar-table th,
    .scholar-table td {
        border: 1px solid #333;
        padding: 6px;
        vertical-align: top;
    }
    .scholar-table th {
        text-align: center;
        background: #f4f4f4;
        font-size: 12px;
    }
    .scholar-table input,
    .scholar-table select,
    .scholar-table textarea {
        width: 100%;
        border: 1px solid #bbb;
        padding: 4px 5px;
        font-size: 12px;
    }
    .scholar-table textarea {
        min-height: 34px;
        resize: vertical;
    }
    .scholar-print-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 12px;
    }
    .scholar-note {
        color: #666;
        font-size: 12px;
        margin-top: 8px;
    }
    @media print {
        @page {
            size: A4 landscape;
            margin: 10mm;
        }
        .no-print,
        .main-sidebar,
        .main-header,
        .content-header {
            display: none !important;
        }
        .content-wrapper,
        .right-side,
        .main-footer {
            margin: 0 !important;
            padding: 0 !important;
            min-height: 0 !important;
        }
        .box {
            border: 0 !important;
            box-shadow: none !important;
        }
        .box-body {
            padding: 0 !important;
        }
        .scholar-register {
            border: 1px solid #111;
            padding: 10px;
        }
        .scholar-table input,
        .scholar-table select,
        .scholar-table textarea {
            border: 0;
            padding: 0;
            appearance: none;
            -webkit-appearance: none;
        }
    }
</style>

<div class="content-wrapper">
    <section class="content-header no-print">
        <h1><i class="fa fa-book"></i> Scholar Register</h1>
    </section>
    <section class="content">
        <div class="box box-primary no-print">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-search"></i> Search Scholar Register</h3>
            </div>
            <div class="box-body">
                <?php if ($this->session->flashdata('msg')) { echo $this->session->flashdata('msg'); } ?>
                <form action="<?php echo site_url('student/scholarregister'); ?>" method="get" class="scholar-toolbar">
                    <div class="form-group" style="min-width:260px;">
                        <label>Scholar No / Admission No</label>
                        <input type="text" name="scholar_no" class="form-control" value="<?php echo html_escape($scholar_no); ?>" placeholder="Enter scholar number">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
                    <?php if (!empty($student)) { ?>
                        <button type="button" class="btn btn-default" onclick="window.print();"><i class="fa fa-print"></i> Print</button>
                    <?php } ?>
                </form>
                <div class="scholar-note">Scholar No ko current Admission No se match kiya gaya hai. TC banne par leaving date aur reason automatic TC details se show hoga.</div>
            </div>
        </div>

        <?php if (!empty($student)) { ?>
            <form action="<?php echo site_url('student/scholarregister_save'); ?>" method="post">
                <?php echo $this->customlib->getCSRF(); ?>
                <input type="hidden" name="student_id" value="<?php echo (int) $student['id']; ?>">
                <input type="hidden" name="scholar_no" value="<?php echo html_escape($student['admission_no']); ?>">

                <div class="box box-primary">
                    <div class="box-body">
                        <div class="scholar-register" id="scholarRegisterPrint">
                            <div class="scholar-title">
                                <h2><?php echo html_escape($sch_setting->name); ?></h2>
                                <div class="school-address">
                                    <?php echo html_escape($sch_setting->address); ?>
                                    <?php if (!empty($sch_setting->phone)) { echo ' | Phone: ' . html_escape($sch_setting->phone); } ?>
                                    <?php if (!empty($sch_setting->email)) { echo ' | Email: ' . html_escape($sch_setting->email); } ?>
                                </div>
                                <strong>Scholar Register</strong>
                            </div>

                            <div class="scholar-info-grid">
                                <div class="scholar-info-cell">
                                    <label>Scholar no</label>
                                    <?php echo html_escape($student['admission_no']); ?>
                                </div>
                                <div class="scholar-info-cell">
                                    <label>Aadhar no.</label>
                                    <?php echo html_escape($student['adhar_no']); ?>
                                </div>
                                <div class="scholar-info-cell scholar-photo">
                                    <img src="<?php echo base_url() . $image; ?>" alt="Student photo">
                                </div>
                                <div class="scholar-info-cell">
                                    <label>SSSMID</label>
                                    <?php echo html_escape($student['samagra_id']); ?>
                                </div>
                                <div class="scholar-info-cell">
                                    <label>FMID</label>
                                </div>
                                <div class="scholar-info-cell">
                                    <label>Scholar name & address</label>
                                    <strong><?php echo html_escape($student_name); ?></strong><br>
                                    <?php echo nl2br(html_escape($student['current_address'])); ?>
                                </div>
                                <div class="scholar-info-cell">
                                    <label>Date of Birth</label>
                                    <?php echo $fmt_date($student['dob']); ?>
                                </div>
                                <div class="scholar-info-cell">
                                    <label>Caste & Religion</label>
                                    <?php echo html_escape(trim($student['cast'] . ' ' . $student['category'] . ' / ' . $student['religion'])); ?>
                                </div>
                                <div class="scholar-info-cell">
                                    <label>Last School if any before joining this school</label>
                                    <?php echo html_escape($student['previous_school']); ?>
                                </div>
                                <div class="scholar-info-cell">
                                    <label>Date of Admission in this school</label>
                                    <?php echo $fmt_date($student['admission_date']); ?>
                                </div>
                                <div class="scholar-info-cell">
                                    <label>Date of leaving the school</label>
                                    <?php echo !empty($tc_info) ? html_escape($tc_info['dateofissue']) : ''; ?>
                                </div>
                                <div class="scholar-info-cell">
                                    <label>Reason of leaving the school</label>
                                    <?php echo !empty($tc_info) ? html_escape($tc_info['reason']) : ''; ?>
                                </div>
                            </div>

                            <table class="scholar-table">
                                <thead>
                                    <tr>
                                        <th style="width:9%;">Date of Admission in Class</th>
                                        <th style="width:8%;">Class</th>
                                        <th style="width:9%;">Session</th>
                                        <th style="width:9%;">Date of Passing Class</th>
                                        <th style="width:8%;">Pass / Fail</th>
                                        <th style="width:8%;">Present Days</th>
                                        <th style="width:8%;">Annual Days</th>
                                        <th style="width:9%;">Scholar Serial in Exam</th>
                                        <th style="width:13%;">Character / Practice</th>
                                        <th style="width:11%;">Remarks</th>
                                        <th style="width:8%;">Signature</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($entries as $entry) { ?>
                                        <tr>
                                            <td>
                                                <input type="date" name="entries[<?php echo (int) $entry['id']; ?>][class_admission_date]" value="<?php echo $date_value($entry['class_admission_date']); ?>" <?php echo $can_edit ? '' : 'readonly'; ?>>
                                            </td>
                                            <td><?php echo html_escape($entry['class'] . (!empty($entry['section']) ? ' - ' . $entry['section'] : '')); ?></td>
                                            <td><?php echo html_escape($entry['session']); ?></td>
                                            <td>
                                                <input type="date" name="entries[<?php echo (int) $entry['id']; ?>][passing_date]" value="<?php echo $date_value($entry['passing_date']); ?>" <?php echo $can_edit ? '' : 'readonly'; ?>>
                                            </td>
                                            <td>
                                                <select name="entries[<?php echo (int) $entry['id']; ?>][result_status]" <?php echo $can_edit ? '' : 'disabled'; ?>>
                                                    <option value="">Select</option>
                                                    <option value="Pass" <?php echo $entry['result_status'] == 'Pass' ? 'selected' : ''; ?>>Pass</option>
                                                    <option value="Fail" <?php echo $entry['result_status'] == 'Fail' ? 'selected' : ''; ?>>Fail</option>
                                                    <option value="Promoted" <?php echo $entry['result_status'] == 'Promoted' ? 'selected' : ''; ?>>Promoted</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" min="0" name="entries[<?php echo (int) $entry['id']; ?>][attendance_present_days]" value="<?php echo html_escape($entry['attendance_present_days']); ?>" <?php echo $can_edit ? '' : 'readonly'; ?>>
                                            </td>
                                            <td>
                                                <input type="number" min="0" name="entries[<?php echo (int) $entry['id']; ?>][attendance_total_days]" value="<?php echo html_escape($entry['attendance_total_days']); ?>" <?php echo $can_edit ? '' : 'readonly'; ?>>
                                            </td>
                                            <td>
                                                <input type="text" name="entries[<?php echo (int) $entry['id']; ?>][exam_serial_no]" value="<?php echo html_escape($entry['exam_serial_no']); ?>" <?php echo $can_edit ? '' : 'readonly'; ?>>
                                            </td>
                                            <td>
                                                <textarea name="entries[<?php echo (int) $entry['id']; ?>][character_particulars]" <?php echo $can_edit ? '' : 'readonly'; ?>><?php echo html_escape($entry['character_particulars']); ?></textarea>
                                            </td>
                                            <td>
                                                <textarea name="entries[<?php echo (int) $entry['id']; ?>][remarks]" <?php echo $can_edit ? '' : 'readonly'; ?>><?php echo html_escape($entry['remarks']); ?></textarea>
                                            </td>
                                            <td>
                                                <input type="text" name="entries[<?php echo (int) $entry['id']; ?>][principal_signature]" value="<?php echo html_escape($entry['principal_signature']); ?>" <?php echo $can_edit ? '' : 'readonly'; ?>>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="scholar-print-actions no-print">
                            <button type="button" class="btn btn-default" onclick="window.print();"><i class="fa fa-print"></i> Print</button>
                            <?php if ($can_edit) { ?>
                                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Register</button>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </form>
        <?php } elseif ($scholar_no === '') { ?>
            <div class="box box-primary">
                <div class="box-body">
                    <div class="alert alert-info">Scholar Register open karne ke liye Scholar No / Admission No enter karein.</div>
                </div>
            </div>
        <?php } ?>
    </section>
</div>
