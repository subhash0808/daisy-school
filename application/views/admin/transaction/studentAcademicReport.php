<?php
$currency_symbol = $this->customlib->getSchoolCurrencyFormat();
?>
<style type="text/css">
    /* General Styles */
    .carousel-row { margin-bottom: 10px; }
    .slide-row { padding: 0; background-color: #ffffff; min-height: 150px; border: 1px solid #e7e7e7; overflow: hidden; height: auto; position: relative; }
    table { border-collapse: collapse; border-spacing: 0; width: 100%; border: 1px solid #ddd; }
    th, td { text-align: left; padding: 8px; }
    tr:nth-child(even){ background-color: #f2f2f2; }
    .text-right { text-align: right !important; }
    
    /* DataTable Dark/Custom Styling to match your screenshots */
    #headerTable_wrapper .dataTables_filter { margin-bottom: 10px; }
    tfoot tr { font-weight: bold; background-color: #f9f9f9; border-top: 2px solid #444; }
    #headerTable thead th.sortable { cursor: pointer; user-select: none; }
    #headerTable thead th.sortable:after { content: "  \f0dc"; font-family: FontAwesome; color: #bbb; font-size: 11px; }
    #headerTable thead th {
        background: #f7fafc;
        border-bottom: 2px solid #d7e2ec;
        color: #1f2d3d;
        white-space: nowrap;
    }
    #headerTable tbody tr.balance-main-row {
        transition: background-color .18s ease, box-shadow .18s ease;
    }
    #headerTable tbody tr.balance-main-row:hover {
        background: #eef7ff;
        box-shadow: inset 3px 0 0 #2f80ed;
    }
    .balance-amount {
        font-weight: 700;
        color: #8a3b12;
    }
    .total-amount {
        font-weight: 700;
        color: #17456d;
    }
    .paid-amount {
        color: #147a3c;
        font-weight: 600;
    }
    .due-toggle-btn {
        width: 26px;
        height: 24px;
        padding: 0;
        border: 1px solid #c8d6e5;
        background: #fff;
        color: #0e4f85;
        transition: all .18s ease;
    }
    .due-toggle-btn:hover,
    .due-toggle-btn.active {
        background: #0e4f85;
        color: #fff;
        border-color: #0e4f85;
    }
    .due-toggle-btn i {
        transition: transform .18s ease;
    }
    .due-toggle-btn.active i {
        transform: rotate(45deg);
    }
    .due-detail-cell {
        padding: 0 !important;
        background: #f8fbff;
        border-left: 3px solid #2f80ed;
        border-right: 1px solid #dbe7f3;
    }
    .due-detail-panel {
        margin: 10px 12px 14px;
        border: 1px solid #cfe0f2;
        background: #fff;
        border-radius: 4px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(31, 79, 130, .08);
    }
    .due-detail-title {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: center;
        padding: 10px 12px;
        background: #eaf4ff;
        color: #17456d;
        font-weight: 700;
        border-bottom: 1px solid #cfe0f2;
    }
    .due-balance-pill {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 999px;
        background: #fff2e8;
        color: #9a4b15;
        border: 1px solid #ffd5b8;
        font-weight: 700;
    }
    .due-total-pill {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 999px;
        background: #eaf4ff;
        color: #17456d;
        border: 1px solid #bad7f5;
        font-weight: 700;
        margin-right: 6px;
    }
    .due-detail-table {
        margin: 0;
        border: 0;
    }
    .due-detail-table th {
        background: #f3f7fb;
        color: #31465a;
        border-bottom: 1px solid #dce7f2;
    }
    .due-detail-table tbody tr:hover {
        background: #fff9ed;
    }
    .due-popup-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.45);
        z-index: 9998;
    }
    .due-popup {
        display: none;
        position: fixed;
        left: 50%;
        top: 8%;
        transform: translateX(-50%);
        width: min(980px, 92vw);
        max-height: 82vh;
        overflow: auto;
        background: #fff;
        border: 1px solid #999;
        box-shadow: 0 6px 24px rgba(0,0,0,.25);
        z-index: 9999;
    }
    .due-popup-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        border-bottom: 1px solid #ddd;
        font-weight: 700;
        font-size: 18px;
    }
    .due-popup-body {
        padding: 12px;
    }
    .due-popup-close {
        border: 0;
        background: transparent;
        font-size: 24px;
        line-height: 1;
    }
</style>

<div class="content-wrapper" style="min-height: 946px;">
    <section class="content-header">
        <h1><i class="fa fa-money"></i> <?php echo $this->lang->line('fees_collection'); ?> <small> <?php echo $this->lang->line('filter_by_name1'); ?></small></h1>
    </section>

    <section class="content">
        <?php $this->load->view('reports/_finance'); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="box removeboxmius">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> <?php echo $this->lang->line('select_criteria'); ?></h3>
                    </div>
                    <form action="<?php echo site_url('admin/transaction/studentacademicreport') ?>" method="post" accept-charset="utf-8">
                        <div class="box-body">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('class'); ?><small class="req"> *</small></label>
                                        <select autofocus="" id="class_id" name="class_id" class="form-control" onchange="loadSectionsForClass(this.value)">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php foreach ($classlist as $class) { ?>
                                                <option value="<?php echo $class['id'] ?>" <?php if (set_value('class_id') == $class['id']) echo "selected=selected" ?>><?php echo $class['class'] ?></option>
                                            <?php } ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('class_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label><?php echo $this->lang->line('section'); ?></label>
                                        <select id="section_id" name="section_id" class="form-control">
                                            <option value=""><?php echo $this->lang->line('select'); ?></option>
                                            <?php foreach($section_list as $value){ ?>
                                                <option <?php if($value['section_id']==$section_id){ echo "selected";}?> value="<?php echo $value['section_id']; ?>"><?php echo $value['section'];?></option>
                                            <?php } ?>
                                        </select>
                                        <span class="text-danger"><?php echo form_error('section_id'); ?></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Due Date Upto</label>
                                        <input type="text" name="as_of_date" class="form-control date" value="<?php echo isset($as_of_date) ? $as_of_date : date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat(date('Y-m-d'))); ?>" readonly="readonly" autocomplete="off">
                                        <span class="text-danger"><?php echo form_error('as_of_date'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary btn-sm pull-right"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                        </div>
                    </form>

                    <?php if (isset($student_due_fee)) { ?>
                    <div class="box-body" id="transfee">
                        <div class="box-header ptbnull">
                            <h3 class="box-title titlefix"><i class="fa fa-users"></i> <?php echo $this->lang->line('balance_fees_report'); ?></h3>
                        </div>
                        <div class="table-responsive">
                            <div class="dt-buttons pull-right" style="margin-bottom:10px;">
                                <a class="btn btn-default btn-xs" id="print" onclick="printDiv()"><i class="fa fa-print"></i></a>
                                <button class="btn btn-default btn-xs" id="btnExport" onclick="fnExcelReport();"><i class="fa fa-file-excel-o"></i></button>
                            </div>
                            
                            <table class="table table-striped table-hover" id="headerTable">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>
                                        <th onclick="sortBalanceTableByColumn(1)"><?php echo $this->lang->line('admission_no'); ?></th>
                                        <th onclick="sortBalanceTableByColumn(2)"><?php echo $this->lang->line('student_name'); ?></th>
                                        <?php if ($sch_setting->father_name) { ?>
                                        <th onclick="sortBalanceTableByColumn(3)"><?php echo $this->lang->line('father_name'); ?></th>
                                        <?php } ?>
                                        <th class="text-right" onclick="sortBalanceTableByColumn(<?php echo ($sch_setting->father_name) ? 4 : 3; ?>)">Total Fees (<?php echo $currency_symbol; ?>)</th>
                                        <th class="text-right" onclick="sortBalanceTableByColumn(<?php echo ($sch_setting->father_name) ? 5 : 4; ?>)">Paid Fees (<?php echo $currency_symbol; ?>)</th>
                                        <th class="text-right" onclick="sortBalanceTableByColumn(<?php echo ($sch_setting->father_name) ? 6 : 5; ?>)">Discount (<?php echo $currency_symbol; ?>)</th>
                                        <th class="text-right" onclick="sortBalanceTableByColumn(<?php echo ($sch_setting->father_name) ? 7 : 6; ?>)">Fine (<?php echo $currency_symbol; ?>)</th>
                                        <th class="text-right" onclick="sortBalanceTableByColumn(<?php echo ($sch_setting->father_name) ? 8 : 7; ?>)">Balance (<?php echo $currency_symbol; ?>)</th>
                                        <th class="text-center">Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $g_total = $g_deposit = $g_discount = $g_fine = $g_balance = 0;
                                    $serial_no = 0;
                                    if (!empty($resultarray)) {
                                        foreach ($resultarray as $key => $value) {
                                            foreach($value as $section){
                                                foreach($section['result'] as $students){
                                                    $g_total += $students->totalfee;
                                                    $g_deposit += $students->deposit;
                                                    $g_discount += $students->discount;
                                                    $g_fine += $students->fine;
                                                    $g_balance += $students->balance;
                                    ?>
                                    <tr class="balance-main-row">
                                        <td><?php echo ++$serial_no; ?></td>
                                        <td><?php echo $students->admission_no; ?></td>
                                        <td><?php echo $students->name; ?></td>
                                        <?php if ($sch_setting->father_name) { ?>
                                        <td><?php echo $students->father_name; ?></td>
                                        <?php } ?>
                                        <td class="text-right total-amount"><?php echo number_format($students->totalfee, 2, '.', ''); ?></td>
                                        <td class="text-right paid-amount"><?php echo number_format($students->deposit, 2, '.', ''); ?></td>
                                        <td class="text-right"><?php echo number_format($students->discount, 2, '.', ''); ?></td>
                                        <td class="text-right"><?php echo number_format($students->fine, 2, '.', ''); ?></td>
                                        <td class="text-right balance-amount"><?php echo number_format($students->balance, 2, '.', ''); ?></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-default btn-xs show-due-breakup due-toggle-btn" onclick="toggleDueBreakupRow('due_row_<?php echo $students->admission_no; ?>', this); return false;">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                            <div id="due_breakup_<?php echo $students->admission_no; ?>" class="hide due-breakup-content">
                                                <table class="table table-bordered table-condensed">
                                                    <thead>
                                                        <tr>
                                                            <th>Fees Group</th>
                                                            <th>Fees Head</th>
                                                            <th>Due Date</th>
                                                            <th class="text-right">Amount</th>
                                                            <th class="text-right">Paid</th>
                                                            <th class="text-right">Discount</th>
                                                            <th class="text-right">Fine</th>
                                                            <th class="text-right">Balance</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if (!empty($students->due_breakup)) { ?>
                                                            <?php foreach ($students->due_breakup as $due_head) { ?>
                                                                <tr>
                                                                    <td><?php echo $due_head['group']; ?></td>
                                                                    <td><?php echo $due_head['type']; ?></td>
                                                                    <td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($due_head['due_date'])); ?></td>
                                                                    <td class="text-right"><?php echo number_format($due_head['amount'], 2, '.', ''); ?></td>
                                                                    <td class="text-right"><?php echo number_format($due_head['paid'], 2, '.', ''); ?></td>
                                                                    <td class="text-right"><?php echo number_format($due_head['discount'], 2, '.', ''); ?></td>
                                                                    <td class="text-right"><?php echo number_format($due_head['fine'], 2, '.', ''); ?></td>
                                                                    <td class="text-right"><?php echo number_format($due_head['balance'], 2, '.', ''); ?></td>
                                                                </tr>
                                                            <?php } ?>
                                                        <?php } else { ?>
                                                            <tr><td colspan="8" class="text-center">No due heads found.</td></tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr id="due_row_<?php echo $students->admission_no; ?>" class="due-detail-row" style="display:none;background:#fff;">
                                        <td colspan="<?php echo ($sch_setting->father_name) ? 10 : 9; ?>" class="due-detail-cell">
                                            <div class="due-detail-panel">
                                                <div class="due-detail-title">
                                                    <span><?php echo $students->name . " - " . $students->admission_no; ?> Due Heads</span>
                                                    <span>
                                                        <span class="due-total-pill">Total: <?php echo $currency_symbol . number_format($students->totalfee, 2, '.', ''); ?></span>
                                                        <span class="due-balance-pill">Balance: <?php echo $currency_symbol . number_format($students->balance, 2, '.', ''); ?></span>
                                                    </span>
                                                </div>
                                                <table class="table table-bordered table-condensed due-detail-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Fees Group</th>
                                                            <th>Fees Head</th>
                                                            <th>Due Date</th>
                                                            <th class="text-right">Amount</th>
                                                            <th class="text-right">Paid</th>
                                                            <th class="text-right">Discount</th>
                                                            <th class="text-right">Fine</th>
                                                            <th class="text-right">Balance</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if (!empty($students->due_breakup)) { ?>
                                                            <?php foreach ($students->due_breakup as $due_head) { ?>
                                                                <tr>
                                                                    <td><?php echo $due_head['group']; ?></td>
                                                                    <td><?php echo $due_head['type']; ?></td>
                                                                    <td><?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($due_head['due_date'])); ?></td>
                                                                    <td class="text-right total-amount"><?php echo number_format($due_head['amount'], 2, '.', ''); ?></td>
                                                                    <td class="text-right paid-amount"><?php echo number_format($due_head['paid'], 2, '.', ''); ?></td>
                                                                    <td class="text-right"><?php echo number_format($due_head['discount'], 2, '.', ''); ?></td>
                                                                    <td class="text-right"><?php echo number_format($due_head['fine'], 2, '.', ''); ?></td>
                                                                    <td class="text-right balance-amount"><?php echo number_format($due_head['balance'], 2, '.', ''); ?></td>
                                                                </tr>
                                                            <?php } ?>
                                                        <?php } else { ?>
                                                            <tr><td colspan="8" class="text-center">No due heads found.</td></tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php 
                                                }
                                            }
                                        }
                                    } ?>
                                </tbody>
                                <tfoot>
                                <tr class="box box-solid total-bg" style="font-weight:bold;background:#222;color:#fff;">
    <td colspan="<?php echo ($sch_setting->father_name) ? 4 : 3; ?>" class="text-right">
        <?php echo $this->lang->line('grand_total'); ?>
    </td>
    <td class="text-right"><?php echo number_format($g_total,2,'.',''); ?></td>
    <td class="text-right"><?php echo number_format($g_deposit,2,'.',''); ?></td>
    <td class="text-right"><?php echo number_format($g_discount,2,'.',''); ?></td>
    <td class="text-right"><?php echo number_format($g_fine,2,'.',''); ?></td>
    <td class="text-right"><?php echo number_format($g_balance,2,'.',''); ?></td>
    <td></td>
</tr>
</tfoot>

                            </table>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="due-popup-backdrop"></div>
<div class="due-popup" id="dueBreakupPopup">
    <div class="due-popup-header">
        <span id="dueBreakupPopupLabel">Due Heads</span>
        <button type="button" class="due-popup-close" onclick="closeDueBreakup()" aria-label="Close">&times;</button>
    </div>
    <div class="due-popup-body" id="dueBreakupPopupBody"></div>
</div>

<script type="text/javascript">
var balanceSortState = {};

function loadSectionsForClass(classId) {
    var sectionSelect = document.getElementById('section_id');
    if (!sectionSelect) {
        return;
    }

    sectionSelect.innerHTML = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
    if (!classId) {
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open('GET', '<?php echo base_url(); ?>sections/getByClass?class_id=' + encodeURIComponent(classId), true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                var data = JSON.parse(xhr.responseText);
                data.forEach(function (obj) {
                    var option = document.createElement('option');
                    option.value = obj.section_id;
                    option.textContent = obj.section;
                    sectionSelect.appendChild(option);
                });
            } catch (e) {}
        }
    };
    xhr.send();
}

function openDueBreakup(button) {
    var targetId = button.getAttribute('data-target');
    var target = document.getElementById(targetId);
    document.getElementById('dueBreakupPopupLabel').textContent = button.getAttribute('data-title') || 'Due Heads';
    document.getElementById('dueBreakupPopupBody').innerHTML = target ? target.innerHTML : 'No due heads found.';
    document.querySelector('.due-popup-backdrop').style.display = 'block';
    document.getElementById('dueBreakupPopup').style.display = 'block';
}

function closeDueBreakup() {
    document.querySelector('.due-popup-backdrop').style.display = 'none';
    document.getElementById('dueBreakupPopup').style.display = 'none';
    document.getElementById('dueBreakupPopupBody').innerHTML = '';
}

function sortBalanceTableByColumn(columnIndex) {
    var table = document.getElementById('headerTable');
    if (!table || !table.tBodies.length) {
        return;
    }
    var asc = balanceSortState[columnIndex] !== 'asc';
    balanceSortState = {};
    balanceSortState[columnIndex] = asc ? 'asc' : 'desc';
    sortBalanceTable(table, columnIndex, asc);
    refreshSerialNumbers(table);
}

function toggleDueBreakupRow(rowId, button) {
    var row = document.getElementById(rowId);
    if (!row) {
        return;
    }
    var open = row.style.display === 'none' || row.style.display === '';
    row.style.display = open ? 'table-row' : 'none';
    if (button) {
        if (open) {
            button.classList.add('active');
        } else {
            button.classList.remove('active');
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && jQuery.fn.datepicker) {
        jQuery('.date').datepicker({
            format: date_format,
            autoclose: true,
            todayHighlight: true
        });
    }

    document.addEventListener('click', function (event) {
        if (event.target.classList.contains('due-popup-backdrop')) {
            closeDueBreakup();
        }
    });

    var table = document.getElementById('headerTable');
    if (table && table.tHead && table.tBodies.length) {
        var headers = table.tHead.rows[0].cells;
        Array.prototype.forEach.call(headers, function (header, index) {
            if (index === 0 || index === headers.length - 1) {
                return;
            }
            header.classList.add('sortable');
        });
        refreshSerialNumbers(table);
    }
});

function sortBalanceTable(table, columnIndex, asc) {
    var tbody = table.tBodies[0];
    var rows = Array.prototype.slice.call(tbody.rows).filter(function (row) {
        return row.className.indexOf('balance-main-row') !== -1;
    });
    rows.sort(function (a, b) {
        var aText = (a.cells[columnIndex] ? a.cells[columnIndex].innerText : '').trim();
        var bText = (b.cells[columnIndex] ? b.cells[columnIndex].innerText : '').trim();
        var aNum = parseFloat(aText.replace(/,/g, ''));
        var bNum = parseFloat(bText.replace(/,/g, ''));
        var result;
        if (!isNaN(aNum) && !isNaN(bNum)) {
            result = aNum - bNum;
        } else {
            result = aText.localeCompare(bText);
        }
        return asc ? result : -result;
    });
    rows.forEach(function (row) {
        var detailRow = row.nextElementSibling && row.nextElementSibling.className.indexOf('due-detail-row') !== -1 ? row.nextElementSibling : null;
        tbody.appendChild(row);
        if (detailRow) {
            tbody.appendChild(detailRow);
        }
    });
}

function refreshSerialNumbers(table) {
    var serial = 1;
    Array.prototype.forEach.call(table.tBodies[0].rows, function (row) {
        if (row.className.indexOf('balance-main-row') === -1) {
            return;
        }
        if (row.cells[0]) {
            row.cells[0].innerText = serial++;
        }
    });
}

function printDiv() {
    var divElements = document.getElementById('transfee').innerHTML;
    var oldPage = document.body.innerHTML;
    document.body.innerHTML = "<html><head><title></title></head><body>" + divElements + "</body>";
    window.print();
    document.body.innerHTML = oldPage;
    location.reload(true);
}

function fnExcelReport() {
    var tab_text="<table border='2px'><tr>";
    var tab = document.getElementById('headerTable'); 
    for(var j = 0 ; j < tab.rows.length ; j++) {     
        tab_text=tab_text+tab.rows[j].innerHTML+"</tr>";
    }
    tab_text=tab_text+"</table>";
    var sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));  
    return (sa);
}
</script>
