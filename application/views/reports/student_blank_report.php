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
        .student-info-report {
            table-layout: auto;
            width: 100%;
        }
        .student-info-report th,
        .student-info-report td {
            vertical-align: middle !important;
        }
        /* Data columns apne content jitni width lenge. */
        .student-info-report th:nth-child(-n+4),
        .student-info-report td:nth-child(-n+4) {
            width: 1%;
            white-space: nowrap;
        }
        .student-info-report th:nth-child(1),
        .student-info-report td:nth-child(1) {
            text-align: center;
        }
        /* Blank column bachi hui poori width lega. */
        .student-info-report th:nth-child(5),
        .student-info-report td:nth-child(5) {
            min-width: 360px;
            width: 100%;
        }
        .student-info-report tbody td {
            height: 38px;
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
                    <form role="form" action="<?php echo site_url('report/student_blank_report') ?>" method="post" class="">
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
                        <h3 class="box-title titlefix"><i class="fa fa-columns"></i> Student Blank Column Report</h3>
                    </div>
                    <div class="box-body student-report-box">
					<div class="download_label">Student Blank Column Report<br><?php $this->customlib->get_postmessage();
                        ?></div>
                        <div class="table-responsive student-report-table-wrap">
                        <table class="table table-striped table-bordered table-hover student-info-report" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th><?php echo $this->lang->line('admission_no'); ?></th>
                                    <th><?php echo $this->lang->line('roll_no'); ?></th>
                                    <th><?php echo $this->lang->line('student_name'); ?></th>
                                    <th aria-label="Blank column">&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($resultlist)) { ?>
                                <?php } else { $counter = 0;
                                    foreach ($resultlist as $student) {        ?>
                                <tr>
                                    <td><?php echo ++$counter; ?></td>
                                    <td><?php echo $student['admission_no']; ?></td>
                                    <td><?php echo $student['roll_no']; ?></td>
                                    <td>
                                        <a href="<?php echo base_url(); ?>student/view/<?php echo $student['id']; ?>"><?php echo $student['firstname'] . " " . $student['lastname']; ?></a>
                                    </td>
                                    <td>&nbsp;</td>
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
                                        <strong>STUDENT BLANK COLUMN REPORT</strong><br>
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
            var reportTitle = 'Student Blank Column Report';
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
                        pageSize: 'A4',
                        exportOptions: {columns: ':visible'},
                        customize: function (doc) {
                            doc.defaultStyle.fontSize = 10;
                            doc.styles.tableHeader.fontSize = 10;
                            doc.styles.tableHeader.alignment = 'left';
                            doc.pageMargins = [22, 24, 22, 24];
                            if (doc.content[1] && doc.content[1].table) {
                                doc.content[1].table.widths = ['auto', 'auto', 'auto', 'auto', '*'];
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

        // Orientation intentionally force nahi ki gayi hai. Browser print dialog se
        // customer Portrait ya Landscape select kar sakta hai.
        var pageSize = 'A4';
        var pagePadding = '2mm 1mm 4mm';
        var bodyFontSize = '11px';
        var tableFontSize = '10.5px';
        var cellPadding = '5px 5px';
        var headerFontSize = '18px';

        var css = `
            @page { size: ${pageSize}; margin: 7mm; }
            * {
                box-sizing: border-box;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            html, body {
                margin: 0;
                padding: 0;
                width: 100%;
            }
            body {
                background: #ffffff;
                color: #111827;
                font-family: "Segoe UI", Arial, Helvetica, sans-serif;
                font-size: ${bodyFontSize};
                line-height: 1.3;
            }
            .manifest-page {
                padding: ${pagePadding};
                width: 100%;
            }
            .manifest-header {
                align-items: center;
                border-bottom: 3px double #1f2937;
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                gap: 12px 20px;
                padding-bottom: 8px;
            }
            .manifest-brand {
                align-items: center;
                display: flex;
                flex: 1 1 65%;
                gap: 10px;
                min-width: 0;
            }
            .manifest-logo {
                align-items: center;
                background: #0b1020;
                border-radius: 7px;
                color: #ffffff;
                display: flex;
                flex: 0 0 42px;
                font-size: 21px;
                font-weight: 900;
                height: 42px;
                justify-content: center;
                width: 42px;
            }
            .manifest-header h1 {
                color: #111827;
                font-size: ${headerFontSize};
                font-weight: 900;
                letter-spacing: .2px;
                line-height: 1.1;
                margin: 0;
                text-transform: uppercase;
            }
            .manifest-school-meta {
                color: #475569;
                font-size: 10px;
                font-weight: 700;
                margin-top: 3px;
                text-transform: uppercase;
            }
            .manifest-doc {
                color: #475569;
                flex: 0 1 auto;
                font-size: 9.5px;
                font-weight: 800;
                line-height: 1.4;
                text-align: right;
                text-transform: uppercase;
            }
            .manifest-doc strong {
                color: #111827;
                letter-spacing: .3px;
            }
            .manifest-rules {
                background: #f8fafc;
                border: 1px solid #cbd5e1;
                border-radius: 5px;
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 5px 14px;
                margin: 9px 0;
                padding: 7px 8px;
            }
            .manifest-rules span {
                white-space: nowrap;
            }
            .manifest-table {
                border-collapse: collapse;
                table-layout: auto;
                width: 100%;
            }
            .manifest-table thead {
                display: table-header-group;
            }
            .manifest-table tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            /* Pehle 4 columns content jitni jagah lenge. */
            .manifest-table th:nth-child(-n+4),
            .manifest-table td:nth-child(-n+4) {
                width: 1%;
                white-space: nowrap;
            }
            .manifest-table th:nth-child(1),
            .manifest-table td:nth-child(1) {
                text-align: center;
            }
            /* Blank column bachi hui maximum width lega. */
            .manifest-table th:nth-child(5),
            .manifest-table td:nth-child(5) {
                min-width: 55mm;
                width: 100%;
            }
            .manifest-table th {
                background: #e9eef5;
                border: 1px solid #94a3b8;
                color: #111827;
                font-size: ${tableFontSize};
                font-weight: 800;
                padding: ${cellPadding};
                text-align: left;
            }
            .manifest-table td {
                border: 1px solid #cbd5e1;
                color: #111827;
                font-size: ${tableFontSize};
                font-weight: 600;
                height: 31px;
                padding: ${cellPadding};
                vertical-align: middle;
                word-break: normal;
            }
            .manifest-table tr:nth-child(even):not(.manifest-class-title) td {
                background: #fafafa;
            }
            .manifest-class-title td {
                background: #e0e7ff !important;
                color: #312e81;
                font-size: 10px;
                font-weight: 900;
                padding: 5px 6px;
                text-transform: uppercase;
            }
            .manifest-footer {
                align-items: flex-end;
                border-top: 1px solid #cbd5e1;
                break-inside: avoid;
                display: flex;
                justify-content: space-between;
                gap: 20px;
                margin-top: 12px;
                padding-top: 12px;
                page-break-inside: avoid;
            }
            .manifest-footer div:first-child {
                color: #64748b;
                width: 38%;
            }
            .manifest-stamp {
                align-items: center;
                border: 1px dashed #94a3b8;
                border-radius: 50%;
                color: #64748b;
                display: flex;
                font-size: 9px;
                font-weight: 800;
                height: 52px;
                justify-content: center;
                text-align: center;
                width: 52px;
            }
            .manifest-sign {
                border-top: 1px solid #64748b;
                color: #334155;
                font-size: 10px;
                font-weight: 900;
                padding-top: 7px;
                text-align: center;
                width: 170px;
            }
            @media print and (orientation: portrait) {
                .manifest-header { align-items: flex-start; }
                .manifest-header h1 { font-size: 16px; }
                .manifest-rules { grid-template-columns: repeat(2, minmax(0, 1fr)); }
                .manifest-table th:nth-child(5),
                .manifest-table td:nth-child(5) { min-width: 45mm; }
            }
            @media print and (orientation: landscape) {
                .manifest-rules { grid-template-columns: repeat(4, minmax(0, 1fr)); }
            }
        `;

        var printWindow = window.open('', '_blank');
        printWindow.document.open();
            printWindow.document.write('<!doctype html><html><head><title>Student Blank Column Report</title><style>' + css + '</style></head><body>' + manifestClone.innerHTML + '</body></html>');
            printWindow.document.close();
            printWindow.focus();
            printWindow.onload = function () {
                setTimeout(function () {
                    printWindow.print();
                }, 250);
            };
            printWindow.onafterprint = function () {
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

        var html = '<table class="manifest-table">' +
            '<thead><tr>';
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
