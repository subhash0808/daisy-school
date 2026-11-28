<style>
    .bulk-edit-wrap {
        overflow-x: auto;
        border: 1px solid #dbe3ee;
        background: #fff;
    }

    .bulk-edit-table {
        min-width: 1420px;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .bulk-edit-table th {
        background: #eef5ff;
        color: #1f2d3d;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        vertical-align: middle !important;
        border-color: #d5e0ec !important;
    }

    .bulk-edit-table td {
        vertical-align: middle !important;
        border-color: #edf1f5 !important;
    }

    .bulk-edit-table .readonly-cell {
        background: #f1f3f5;
        color: #53606c;
        font-weight: 600;
    }

    .bulk-edit-table .form-control {
        min-width: 130px;
        height: 34px;
        border-color: #ccd6e0;
        box-shadow: none;
    }

    .bulk-edit-table textarea.form-control {
        min-width: 220px;
        height: 48px;
        resize: vertical;
    }

    .bulk-edit-table .dob-input {
        min-width: 115px;
    }

    .bulk-edit-note {
        border-left: 4px solid #3c8dbc;
        background: #f4f9ff;
        padding: 10px 12px;
        margin-bottom: 12px;
        color: #34495e;
    }

    .bulk-edit-actions {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
        margin: 12px 0;
    }

    .bulk-stream-toolbar {
        display: flex;
        align-items: flex-end;
        gap: 8px;
        padding: 10px 12px;
        margin-bottom: 12px;
        border: 1px solid #d5e0ec;
        background: #f7fafc;
    }

    .bulk-stream-toolbar .form-group {
        min-width: 260px;
        margin: 0;
    }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-users"></i> Student Bulk Edit
        </h1>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <?php if ($this->session->flashdata('msg')) { ?>
                    <?php echo $this->session->flashdata('msg'); ?>
                <?php } ?>

                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Search Students</h3>
                    </div>
                    <form action="<?php echo site_url('student/bulkedit'); ?>" method="post" accept-charset="utf-8">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('class'); ?></label>
                                        <select id="class_id" name="class_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php foreach ($classlist as $class) { ?>
                                                <option value="<?php echo $class['id']; ?>" <?php echo ((string) $class_id === (string) $class['id']) ? 'selected="selected"' : ''; ?>><?php echo $class['class']; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('section'); ?></label>
                                        <select id="section_id" name="section_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fa fa-search"></i> Search
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <?php if ($searched) { ?>
                    <?php
                    $show_class_column   = empty($class_id);
                    $show_section_column = empty($section_id);
                    $show_stream_column  = !empty($stream_options) && !empty($class_id) && !empty($section_id);
                    ?>
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Bulk Edit Government / Bank Details</h3>
                            <div class="box-tools pull-right">
                                <span class="label label-info"><?php echo count($resultlist); ?> Student(s)</span>
                            </div>
                        </div>
                        <div class="box-body">
                            <div class="bulk-edit-note">
                                Admission No and Student Name are locked. Editable fields:<?php echo $show_stream_column ? ' Stream,' : ''; ?> DOB, Address, PEN, Aadhaar, SSSMID, APAAR, Bank Name, Account No and IFSC Code.
                            </div>

                            <?php if (!empty($class_id) && !empty($section_id) && !$show_stream_column) { ?>
                                <div class="alert alert-warning text-left bulk-stream-empty">
                                    <?php if (!empty($stream_schema_ready)) { ?>
                                        No stream is mapped to this class and section. <a href="<?php echo site_url('admin/academicstream'); ?>">Open Stream Master</a> to add the mapping.
                                    <?php } else { ?>
                                        Stream setup is unavailable. Run the release database migrations first.
                                    <?php } ?>
                                </div>
                            <?php } ?>

                            <?php if (!empty($resultlist)) { ?>
                                <form action="<?php echo site_url('student/bulkeditsave'); ?>" method="post" accept-charset="utf-8">
                                    <?php echo $this->customlib->getCSRF(); ?>
                                    <input type="hidden" name="class_id" value="<?php echo html_escape($class_id); ?>">
                                    <input type="hidden" name="section_id" value="<?php echo html_escape($section_id); ?>">

                                    <?php if ($show_stream_column) { ?>
                                        <div class="bulk-stream-toolbar">
                                            <div class="form-group">
                                                <label for="bulk_stream_apply">Apply Stream to All Listed Students</label>
                                                <select id="bulk_stream_apply" class="form-control">
                                                    <option value="">Select stream</option>
                                                    <?php foreach ($stream_options as $stream) { ?>
                                                        <option value="<?php echo (int) $stream['id']; ?>"><?php echo html_escape($stream['stream']); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <button type="button" id="apply_stream_to_all" class="btn btn-default">
                                                <i class="fa fa-check-square-o"></i> Apply to All
                                            </button>
                                        </div>
                                    <?php } ?>

                                    <div class="bulk-edit-actions">
                                        <button type="submit" class="btn btn-success">
                                            <i class="fa fa-save"></i> Save Bulk Changes
                                        </button>
                                    </div>

                                    <div class="bulk-edit-wrap">
                                        <table class="table table-bordered table-striped bulk-edit-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 55px;">S.N.</th>
                                                    <th>Admission No</th>
                                                    <th>Student Name</th>
                                                    <?php if ($show_class_column) { ?>
                                                        <th>Class</th>
                                                    <?php } ?>
                                                    <?php if ($show_section_column) { ?>
                                                        <th>Section</th>
                                                    <?php } ?>
                                                    <?php if ($show_stream_column) { ?>
                                                        <th>Stream</th>
                                                    <?php } ?>
                                                    <th>DOB</th>
                                                    <th>Address</th>
                                                    <th><?php echo !empty($pen_field['name']) ? html_escape($pen_field['name']) : 'PEN Number'; ?></th>
                                                    <th>Aadhaar Number</th>
                                                    <th>SSSMID</th>
                                                    <th><?php echo !empty($apaar_field['name']) ? html_escape($apaar_field['name']) : 'APAAR ID'; ?></th>
                                                    <th>Bank Name</th>
                                                    <th>Account No</th>
                                                    <th>IFSC Code</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $sn = 1; ?>
                                                <?php foreach ($resultlist as $student) { ?>
                                                    <?php
                                                    $student_id   = $student['id'];
                                                    $student_name = trim($student['firstname'] . ' ' . $student['lastname']);
                                                    $dob          = '';
                                                    if (!empty($student['dob']) && strtotime($student['dob']) > 0) {
                                                        $dob = date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob']));
                                                    }
                                                    ?>
                                                    <tr>
                                                        <td class="readonly-cell text-center"><?php echo $sn++; ?></td>
                                                        <td class="readonly-cell"><?php echo html_escape($student['admission_no']); ?></td>
                                                        <td class="readonly-cell"><?php echo html_escape($student_name); ?></td>
                                                        <?php if ($show_class_column) { ?>
                                                            <td class="readonly-cell"><?php echo html_escape($student['class']); ?></td>
                                                        <?php } ?>
                                                        <?php if ($show_section_column) { ?>
                                                            <td class="readonly-cell"><?php echo html_escape($student['section']); ?></td>
                                                        <?php } ?>
                                                        <?php if ($show_stream_column) { ?>
                                                            <td>
                                                                <select name="student_streams[<?php echo (int) $student['student_session_id']; ?>]" class="form-control student-stream-select">
                                                                    <option value="">Select stream</option>
                                                                    <?php foreach ($stream_options as $stream) { ?>
                                                                        <option value="<?php echo (int) $stream['id']; ?>" <?php echo (int) $student['stream_id'] === (int) $stream['id'] ? 'selected="selected"' : ''; ?>><?php echo html_escape($stream['stream']); ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </td>
                                                        <?php } ?>
                                                        <td>
                                                            <input type="text" name="students[<?php echo $student_id; ?>][dob]" value="<?php echo html_escape($dob); ?>" class="form-control date dob-input">
                                                        </td>
                                                        <td>
                                                            <textarea name="students[<?php echo $student_id; ?>][current_address]" class="form-control"><?php echo html_escape($student['current_address']); ?></textarea>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="students[<?php echo $student_id; ?>][pen_no]" value="<?php echo html_escape($student['pen_value']); ?>" class="form-control">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="students[<?php echo $student_id; ?>][adhar_no]" value="<?php echo html_escape($student['adhar_no']); ?>" class="form-control">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="students[<?php echo $student_id; ?>][samagra_id]" value="<?php echo html_escape($student['samagra_id']); ?>" class="form-control">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="students[<?php echo $student_id; ?>][apaar_id]" value="<?php echo html_escape($student['apaar_value']); ?>" class="form-control">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="students[<?php echo $student_id; ?>][bank_name]" value="<?php echo html_escape($student['bank_name']); ?>" class="form-control">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="students[<?php echo $student_id; ?>][bank_account_no]" value="<?php echo html_escape($student['bank_account_no']); ?>" class="form-control">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="students[<?php echo $student_id; ?>][ifsc_code]" value="<?php echo html_escape($student['ifsc_code']); ?>" class="form-control">
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="bulk-edit-actions">
                                        <button type="submit" class="btn btn-success">
                                            <i class="fa fa-save"></i> Save Bulk Changes
                                        </button>
                                    </div>
                                </form>
                            <?php } else { ?>
                                <div class="alert alert-info">No active students found for selected criteria.</div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    function getSectionByClass(class_id, section_id) {
        $('#section_id').html('<option value=""><?php echo $this->lang->line('select'); ?></option>');
        if (class_id == "") {
            return;
        }

        $.ajax({
            type: "GET",
            url: "<?php echo base_url(); ?>sections/getByClass",
            data: {'class_id': class_id},
            dataType: "json",
            success: function (data) {
                var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                $.each(data, function (i, obj) {
                    var sel = "";
                    if (section_id == obj.section_id) {
                        sel = "selected";
                    }
                    div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                });
                $('#section_id').html(div_data);
            }
        });
    }

    $(document).ready(function () {
        var class_id = $('#class_id').val();
        var section_id = '<?php echo isset($section_id) ? $section_id : ''; ?>';
        getSectionByClass(class_id, section_id);

        $(document).on('change', '#class_id', function () {
            getSectionByClass($(this).val(), '');
        });

        $(document).on('click', '#apply_stream_to_all', function () {
            var streamId = $('#bulk_stream_apply').val();
            if (!streamId) {
                errorMsg('Select a stream to apply.');
                return;
            }
            $('.student-stream-select').val(streamId);
        });
    });
</script>
