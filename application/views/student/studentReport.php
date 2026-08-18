    <div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1>
            <i class="fa fa-line-chart"></i> <?php echo $this->lang->line('reports'); ?></h1>
    </section>
    <style>
        .student-report-box .student-report-toolbar {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: space-between;
            margin-bottom: 10px;
            overflow: visible;
        }
        .student-report-box .student-report-actions {
            margin-left: auto;
            order: 2;
        }
        .student-report-box .dataTables_filter {
            margin: 0;
            order: 1;
            text-align: left;
        }
        .student-report-box .dt-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            justify-content: flex-end;
            position: relative;
            z-index: 5;
        }
        .student-report-box .dt-button-collection {
            max-height: 60vh;
            overflow: auto;
        }
        .student-report-table-wrap {
            clear: both;
            overflow-x: auto;
            width: 100%;
        }
        .student-info-report th,
        .student-info-report td {
            vertical-align: top !important;
            white-space: normal;
        }
        .student-info-report td {
            min-width: 90px;
        }
        .student-manifest-print {
            display: none;
        }
        .manifest-class-title {
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 800;
        }
    </style>
    <!-- Main content -->
    <section class="content" >
        <?php $this->load->view('reports/_studentinformation'); ?>
        <div class="row">
            <div class="col-md-12">

                <div class="box removeboxmius">
                    <div class="box-header ptbnull"></div>
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                 <div class="box-body">    
                    <form role="form" action="<?php echo site_url('student/studentreport') ?>" method="post" class="">
                        <div class="row">

                            <?php echo $this->customlib->getCSRF(); ?>

                            <div class="col-sm-6 col-md-3">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('class'); ?></label>
                                    <select autofocus="" id="class_id" name="class_id" class="form-control" >
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        foreach ($classlist as $class) {
                                            ?>
                                            <option value="<?php echo $class['id'] ?>" <?php if ((isset($class_id) && $class_id == $class['id']) || set_value('class_id') == $class['id']) echo "selected=selected" ?>><?php echo $class['class'] ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                </div>
                            </div> 
                            <div class="col-sm-6 col-md-3">
                                <div class="form-group">  
                                    <label><?php echo $this->lang->line('section'); ?></label>
                                    <select  id="section_id" name="section_id" class="form-control" >
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                </div>  
                            </div>
							<?php if ($sch_setting->category) {  ?>
                            <div class="col-sm-3 col-md-2">
                                <div class="form-group"> 
                                    <label><?php echo $this->lang->line('category'); ?></label>
                                    <select  id="category_id" name="category_id" class="form-control" >
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        foreach ($categorylist as $category) {
                                            ?>
                                            <option value="<?php echo $category['id'] ?>" <?php if ((isset($category_id) && $category_id == $category['id']) || set_value('category_id') == $category['id']) echo "selected=selected"; ?>><?php echo $category['category'] ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>  
                            </div>
							<?php } ?>
                            <div class="col-sm-3 col-md-2">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('gender'); ?></label>
                                    <select class="form-control" name="gender">
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        foreach ($genderList as $key => $value) {
                                            ?>
                                            <option value="<?php echo $key; ?>" <?php if ((isset($gender) && $gender == $key) || set_value('gender') == $key) echo "selected"; ?>><?php echo $value; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>  
                            </div>
							<?php  if ($sch_setting->rte) { ?>
                            <div class="col-sm-3 col-md-2">
                                <div class="form-group"> 
                                    <label><?php echo $this->lang->line('rte'); ?></label>
                                    <select  id="rte" name="rte" class="form-control" >
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php
                                        foreach ($RTEstatusList as $k => $rte) {
                                            ?>
                                            <option value="<?php echo $k; ?>" <?php if ((isset($rte_status) && $rte_status == $k) || set_value('rte') == $k) echo "selected"; ?>><?php echo $rte; ?></option>

                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>  
                            </div>
							<?php } ?>
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm checkbox-toggle pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                </div>
                            </div>
                       </div><!--./row-->     
                    </form>
                 </div><!--./box-body-->   
               
             
            <?php
            if (isset($resultlist)) {
                ?>
                <div class="">
                   <div class="box-header ptbnull"></div> 
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo form_error('student'); ?> <?php echo $this->lang->line('student') . " " . $this->lang->line('report'); ?></h3>
                    </div>
                    <div class="box-body student-report-box">
					<div ><?php echo $this->lang->line('student') . " " . $this->lang->line('report')."<br>";$this->customlib->get_postmessage();
                        ?></div>
                        <?php
                        $student_custom_fields = isset($student_custom_fields) ? $student_custom_fields : array();
                        ?>
                        <div class="table-responsive student-report-table-wrap">
                        <?php
                        $hide_class_column = !empty($class_id);
                        $hide_section_column = !empty($section_id);
                        ?>
                        <table class="table table-striped table-bordered table-hover student-info-report" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th> Sr No.</th>
                                    <th><?php echo $this->lang->line('admission_no'); ?></th>
                                    <th><?php echo $this->lang->line('admission_date'); ?></th>
                                    <?php if (!$hide_class_column) { ?><th><?php echo $this->lang->line('class'); ?></th><?php } ?>
                                    <?php if (!$hide_section_column) { ?><th><?php echo $this->lang->line('section'); ?></th><?php } ?>
                                    <th><?php echo $this->lang->line('student_name'); ?></th>
                                    <th><?php echo $this->lang->line('rte'); ?></th>
                                    <th><?php echo $this->lang->line('mobile_no'); ?></th>
                                    <th><?php echo $this->lang->line('religion'); ?></th>
                                    <th><?php echo $this->lang->line('cast'); ?></th>
                                    <th><?php echo $this->lang->line('date_of_birth'); ?></th>
                                    <th><?php echo $this->lang->line('gender'); ?></th>
                                    <th>Medium</th>
                                    <th><?php echo $this->lang->line('current_address'); ?></th>
                                    <th><?php echo $this->lang->line('permanent_address'); ?></th>
                                    <th><?php echo $this->lang->line('category'); ?> ID</th>
                                    <th><?php echo $this->lang->line('category'); ?></th>
                                    <th><?php echo $this->lang->line('route'); ?> ID</th>
                                    <th>AADHAR NO</th>
                                    <th>SSSM ID</th>
                                    <th><?php echo $this->lang->line('bank_account_no'); ?></th>
                                    <th><?php echo $this->lang->line('bank_name'); ?></th>
                                    <th><?php echo $this->lang->line('ifsc_code'); ?></th>
                                    <th><?php echo $this->lang->line('father_name'); ?></th>
                                    <th><?php echo $this->lang->line('father_occupation'); ?></th>
                                    <th><?php echo $this->lang->line('father_phone'); ?></th>
                                    <th><?php echo $this->lang->line('mother_name'); ?></th>
                                    <th><?php echo $this->lang->line('guardian_name'); ?></th>
                                    <th><?php echo $this->lang->line('guardian_relation'); ?></th>
                                    <?php foreach ($student_custom_fields as $custom_field) { ?>
                                        <th><?php echo $custom_field->name; ?></th>
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($resultlist)) { ?>
                                <?php } else { $counter = 0;
                                    foreach ($resultlist as $student) {        ?>
                                <tr>
                                    <td><?php echo ++$counter; ?></td>
                                    <td><?php echo $student['admission_no']; ?></td>
                                    <td><?php echo (!empty($student['admission_date']) && $student['admission_date'] != '0000-00-00') ? date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['admission_date'])) : ''; ?></td>
                                    <?php if (!$hide_class_column) { ?><td><?php echo $student['class']; ?></td><?php } ?>
                                    <?php if (!$hide_section_column) { ?><td><?php echo $student['section']; ?></td><?php } ?>
                                    <td>
                                        <a href="<?php echo base_url(); ?>student/view/<?php echo $student['id']; ?>"><?php echo $student['firstname'] . " " . $student['lastname']; ?></a>
                                    </td>
                                    <td><?php echo $student['rte']; ?></td>
                                    <td><?php echo $student['mobileno']; ?></td>
                                    <td><?php echo $student['religion']; ?></td>
                                    <td><?php echo $student['cast']; ?></td>
                                    <td><?php echo (!empty($student['dob']) && $student['dob'] != '0000-00-00') ? date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($student['dob'])) : ''; ?></td>
                                    <td><?php echo $student['gender']; ?></td>
                                    <td><?php echo $student['Medium']; ?></td>
                                    <td><?php echo $student['current_address']; ?></td>
                                    <td><?php echo $student['permanent_address']; ?></td>
                                    <td><?php echo $student['category_id']; ?></td>
                                    <td><?php echo $student['category']; ?></td>
                                    <td><?php echo $student['route_id']; ?></td>
                                    <td><?php echo $student['adhar_no']; ?></td>
                                    <td><?php echo $student['samagra_id']; ?></td>
                                    <td><?php echo $student['bank_account_no']; ?></td>
                                    <td><?php echo $student['bank_name']; ?></td>
                                    <td><?php echo $student['ifsc_code']; ?></td>
                                    <td><?php echo $student['father_name']; ?></td>
                                    <td><?php echo $student['father_occupation']; ?></td>
                                    <td><?php echo $student['father_phone']; ?></td>
                                    <td><?php echo $student['mother_name']; ?></td>
                                    <td><?php echo $student['guardian_name']; ?></td>
                                    <td><?php echo $student['guardian_relation']; ?></td>
                                    <?php foreach ($student_custom_fields as $custom_field) { ?>
                                        <td><?php echo isset($student['custom_field_' . $custom_field->id]) ? $student['custom_field_' . $custom_field->id] : ''; ?></td>
                                    <?php } ?>
                                </tr>
                                <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                        </div>
                        <?php
                        $print_total = !empty($resultlist) ? count($resultlist) : 0;
                        $criteria_class = 'All';
                        $criteria_section = 'All Sections Combined';
                        if (!empty($class_id)) {
                            foreach ($classlist as $class_item) {
                                if ($class_item['id'] == $class_id) {
                                    $criteria_class = $class_item['class'];
                                    break;
                                }
                            }
                        }
                        if (!empty($section_id) && !empty($resultlist)) {
                            foreach ($resultlist as $student_item) {
                                if ($student_item['section_id'] == $section_id) {
                                    $criteria_section = $student_item['section'];
                                    break;
                                }
                            }
                        }
                        ?>
                        <div class="student-manifest-print" id="studentManifestPrint">
                            <div class="manifest-page">
                                <div class="manifest-header">
                                    <div class="manifest-brand">
                                        <div class="manifest-logo"><?php echo strtoupper(substr($sch_setting->name, 0, 1)); ?></div>
                                        <div>
                                            <h1><?php echo html_escape($sch_setting->name); ?></h1>
                                            <div class="manifest-school-meta">
                                                <?php echo html_escape($sch_setting->address); ?>
                                                <?php if (!empty($sch_setting->dise_code)) { echo ' | DISE: ' . html_escape($sch_setting->dise_code); } ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="manifest-doc">
                                        <strong>STUDENT REPORT MANIFEST</strong><br>
                                        Generated: <?php echo date('d-m-Y h:i A'); ?><br>
                                        Session: <?php echo html_escape($this->setting_model->getCurrentSessionName()); ?>
                                    </div>
                                </div>
                                <div class="manifest-rules">
                                    <span>Class Level: <strong><?php echo html_escape($criteria_class); ?></strong></span>
                                    <span>Section: <strong><?php echo html_escape($criteria_section); ?></strong></span>
                                    <span>Sorting: <strong>Class wise / Alphabetical</strong></span>
                                    <span>Total Students Count: <strong><?php echo $print_total; ?></strong></span>
                                </div>
                                <div id="manifestDynamicTable"></div>
                                <div class="manifest-footer">
                                    <div>
                                        <strong>Class Teacher Remarks:</strong><br>
                                        Records generated from school database and sorted class wise.
                                    </div>
                                    <div class="manifest-stamp">SCHOOL<br>STAMP</div>
                                    <div class="manifest-sign">Principal Signature</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
               </div><!--./box box-primary -->
             
                <?php
            }
            ?>
           </div><!-- ./col-md-12 -->  
        </div>       
</div>  
</section>
</div>

<script type="text/javascript">
    function getSectionByClass(class_id, section_id) {
        if (class_id != "") {
            $('#section_id').html("");
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        var sel = "";
                        if (section_id == obj.section_id) {
                            sel = "selected";
                        }
                        div_data += "<option value=" + obj.section_id + " " + sel + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                }
            });
        }
    }

    $(document).ready(function () {
        var class_id = $('#class_id').val();
        var section_id = '<?php echo isset($section_id) ? $section_id : set_value('section_id'); ?>';
        getSectionByClass(class_id, section_id);
        $(document).on('change', '#class_id', function (e) {
            $('#section_id').html("");
            var class_id = $(this).val();
            var base_url = '<?php echo base_url() ?>';
            var div_data = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
            $.ajax({
                type: "GET",
                url: base_url + "sections/getByClass",
                data: {'class_id': class_id},
                dataType: "json",
                success: function (data) {
                    $.each(data, function (i, obj)
                    {
                        div_data += "<option value=" + obj.section_id + ">" + obj.section + "</option>";
                    });
                    $('#section_id').append(div_data);
                }
            });
        });

        if ($('.student-info-report').length) {
            var reportTitle = $('.download_label').html() || 'Student Report';
            $('.student-info-report').DataTable({
                aaSorting: [],
                autoWidth: false,
                dom: '<"student-report-toolbar"<"student-report-actions"B>f>rtip',
                buttons: [
                    {
                        extend: 'copyHtml5',
                        text: '<i class="fa fa-files-o"></i>',
                        titleAttr: 'Copy',
                        title: reportTitle,
                        exportOptions: {columns: ':not(.no-export)'}
                    },
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fa fa-file-excel-o"></i>',
                        titleAttr: 'Excel',
                        title: reportTitle,
                        exportOptions: {columns: ':not(.no-export)'}
                    },
                    {
                        extend: 'csvHtml5',
                        text: '<i class="fa fa-file-text-o"></i>',
                        titleAttr: 'CSV',
                        title: reportTitle,
                        exportOptions: {columns: ':not(.no-export)'}
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fa fa-file-pdf-o"></i>',
                        titleAttr: 'PDF',
                        title: reportTitle,
                        orientation: 'landscape',
                        pageSize: 'A2',
                        exportOptions: {columns: ':visible'},
                        customize: function (doc) {
                            doc.defaultStyle.fontSize = 6;
                            doc.styles.tableHeader.fontSize = 6;
                            doc.styles.tableHeader.alignment = 'left';
                            doc.pageMargins = [10, 10, 10, 10];
                            if (doc.content[1] && doc.content[1].table) {
                                var columnCount = doc.content[1].table.body[0].length;
                                doc.content[1].table.widths = Array(columnCount).fill('*');
                            }
                        }
                    },
                    {
                        extend: 'print',
                        text: '<i class="fa fa-print"></i>',
                        titleAttr: 'Print',
                        action: function () {
                            printStudentManifest();
                        }
                    },
                    {
                        extend: 'colvis',
                        text: '<i class="fa fa-columns"></i>',
                        titleAttr: 'Columns',
                        title: reportTitle,
                        postfixButtons: ['colvisRestore']
                    }
                ]
            });
        }
    });

    function printStudentManifest() {
        var manifest = document.getElementById('studentManifestPrint');
        if (!manifest) {
            window.print();
            return;
        }

        var manifestClone = manifest.cloneNode(true);
        var tableData = buildStudentManifestTable();
        var tableTarget = manifestClone.querySelector('#manifestDynamicTable');
        if (tableTarget) {
            tableTarget.innerHTML = tableData.html;
        }

        var columnCount = tableData.columnCount;
        var pageSize = columnCount > 18 ? 'A3 landscape' : 'A4 landscape';
        var pageMinHeight = columnCount > 18 ? '275mm' : '188mm';
        var pagePadding = columnCount > 18 ? '9mm 7mm 7mm' : '12mm 10mm 8mm';
        var bodyFontSize = columnCount > 18 ? '7.6px' : '9.4px';
        var tableFontSize = columnCount > 18 ? '7.1px' : '8.8px';
        var cellPadding = columnCount > 18 ? '3px 3px' : '5px 4px';
        var headerFontSize = columnCount > 18 ? '16px' : '22px';

        var css = `
            @page { size: ${pageSize}; margin: 8mm; }
            * { box-sizing: border-box; }
            body {
                margin: 0;
                padding: 0;
                background: #ffffff;
                color: #111827;
                font-family: "Segoe UI", Arial, sans-serif;
                font-size: ${bodyFontSize};
                line-height: 1.25;
            }
            .manifest-page {
                border: 5px solid #0b1020;
                border-radius: 8px;
                min-height: ${pageMinHeight};
                padding: ${pagePadding};
                position: relative;
            }
            .manifest-header {
                align-items: center;
                border-bottom: 3px double #1f2937;
                display: flex;
                justify-content: space-between;
                gap: 20px;
                padding-bottom: 10px;
            }
            .manifest-brand {
                align-items: center;
                display: flex;
                gap: 12px;
            }
            .manifest-logo {
                align-items: center;
                background: #0b1020;
                border-radius: 10px;
                color: #ffffff;
                display: flex;
                font-size: 24px;
                font-weight: 900;
                height: 48px;
                justify-content: center;
                width: 48px;
            }
            .manifest-header h1 {
                color: #111827;
                font-size: ${headerFontSize};
                font-weight: 900;
                letter-spacing: .3px;
                margin: 0;
                text-transform: uppercase;
            }
            .manifest-school-meta {
                color: #64748b;
                font-size: 10.5px;
                font-weight: 700;
                margin-top: 3px;
                text-transform: uppercase;
            }
            .manifest-doc {
                color: #64748b;
                font-size: 10px;
                font-weight: 800;
                line-height: 1.45;
                text-align: right;
                text-transform: uppercase;
            }
            .manifest-doc strong {
                color: #111827;
                letter-spacing: .4px;
            }
            .manifest-rules {
                align-items: center;
                background: #f8fafc;
                border: 1px solid #e5e7eb;
                border-radius: 7px;
                display: flex;
                gap: 18px;
                justify-content: space-between;
                margin: 14px 0;
                padding: 9px 10px;
            }
            .manifest-table {
                border-collapse: collapse;
                table-layout: auto;
                width: 100%;
            }
            .manifest-table th {
                background: #eef2f7;
                border: 1px solid #d8dee8;
                color: #334155;
                font-size: ${tableFontSize};
                font-weight: 900;
                padding: ${cellPadding};
                text-align: left;
                white-space: normal;
            }
            .manifest-table td {
                border: 1px solid #edf1f7;
                color: #475569;
                font-size: ${tableFontSize};
                padding: ${cellPadding};
                word-break: break-word;
                white-space: normal;
            }
            .manifest-table tr:nth-child(even):not(.manifest-class-title) td {
                background: #fbfdff;
            }
            .manifest-class-title td {
                background: #e0e7ff !important;
                color: #3730a3;
                font-size: 10px;
                font-weight: 900;
                padding: 5px 6px;
                text-transform: uppercase;
            }
            .manifest-footer {
                align-items: flex-end;
                border-top: 1px solid #e5e7eb;
                display: flex;
                justify-content: space-between;
                gap: 30px;
                margin-top: 18px;
                padding-top: 18px;
                page-break-inside: avoid;
            }
            .manifest-footer div:first-child {
                color: #94a3b8;
                width: 38%;
            }
            .manifest-stamp {
                align-items: center;
                border: 1px dashed #cbd5e1;
                border-radius: 50%;
                color: #94a3b8;
                display: flex;
                font-size: 9px;
                font-weight: 800;
                height: 58px;
                justify-content: center;
                text-align: center;
                width: 58px;
            }
            .manifest-sign {
                border-top: 1px solid #94a3b8;
                color: #475569;
                font-size: 10px;
                font-weight: 900;
                padding-top: 8px;
                text-align: center;
                width: 190px;
            }
        `;

        var printWindow = window.open('', '_blank');
        printWindow.document.open();
            printWindow.document.write('<!doctype html><html><head><title>Student Report Manifest</title><style>' + css + '</style></head><body>' + manifestClone.innerHTML + '</body></html>');
            printWindow.document.close();
            printWindow.focus();
            printWindow.onload = function () {
                printWindow.print();
                printWindow.close();
            };
        }

    function buildStudentManifestTable() {
        var headers = [];
        var rows = [];
        var table = $('.student-info-report');

        table.find('thead th').each(function () {
            headers.push(cleanManifestText($(this).text()));
        });

        if ($.fn.DataTable && $.fn.DataTable.isDataTable('.student-info-report')) {
            var dataTable = table.DataTable();
            dataTable.rows({ search: 'applied', order: 'applied' }).every(function () {
                rows.push(this.data());
            });
        } else {
            table.find('tbody tr').each(function () {
                var row = [];
                $(this).find('td').each(function () {
                    row.push($(this).html());
                });
                rows.push(row);
            });
        }

        var html = '<table class="manifest-table"><thead><tr>';
        headers.forEach(function (header) {
            html += '<th>' + escapeManifestHtml(header) + '</th>';
        });
        html += '</tr></thead><tbody>';

        rows.forEach(function (row) {
            html += '<tr>';
            for (var i = 0; i < headers.length; i++) {
                html += '<td>' + escapeManifestHtml(cleanManifestText(row[i] || '')) + '</td>';
            }
            html += '</tr>';
        });

        html += '</tbody></table>';

        return {
            html: html,
            columnCount: headers.length
        };
    }

    function cleanManifestText(value) {
        var temp = document.createElement('div');
        temp.innerHTML = String(value);
        return (temp.textContent || temp.innerText || '').replace(/\s+/g, ' ').trim();
    }

    function escapeManifestHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
</script>
