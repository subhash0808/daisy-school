<?php
$fmt = function ($amount) {
    return number_format((float) $amount, 2, '.', '');
};
$fmt_date = function ($date) {
    if (empty($date) || $date == '0000-00-00') {
        return '';
    }
    return date('d-m-Y', strtotime($date));
};
$student_name = '';
if (!empty($student)) {
    $student_name = trim($student['firstname'] . ' ' . $student['lastname']);
}
$today = date('d-m-Y');
$summary = !empty($fee_card['summary']) ? $fee_card['summary'] : array();
$transactions = !empty($fee_card['transactions']) ? $fee_card['transactions'] : array();
$totals = !empty($fee_card['totals']) ? $fee_card['totals'] : array(
    'fee_amount' => 0,
    'tuition_paid' => 0,
    'old_paid' => 0,
    'bus_paid' => 0,
    'remain' => 0,
    'discount' => 0,
    'fine' => 0,
    'paid' => 0,
    'received' => 0,
);
?>
<style>
    .fees-card-search {
        display: flex;
        gap: 10px;
        align-items: flex-end;
        flex-wrap: wrap;
    }
    .fees-card-search .form-group {
        margin-bottom: 0;
    }
    .fees-card-wrap {
        width: 100%;
        max-width: 980px;
        margin: 0 auto;
        background: #fff;
        color: #000;
        font-family: "Times New Roman", serif;
        font-size: 15px;
        line-height: 1.18;
        padding: 28px;
        border: 2px solid #222;
        box-shadow: 8px 8px 0 #111;
    }
    .fees-card-inner {
        border: 1px dotted #333;
        padding: 12px;
        min-height: 920px;
    }
    .fees-card-title {
        text-align: center;
        font-weight: bold;
    }
    .fees-card-title h2 {
        margin: 0;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: 0;
    }
    .fees-card-title h4 {
        margin: 6px 0;
        font-size: 20px;
        font-weight: bold;
    }
    .fees-card-meta {
        width: 100%;
        margin: 6px 0 12px;
        font-size: 16px;
        font-weight: bold;
    }
    .fees-card-meta td {
        padding: 3px 4px;
        white-space: nowrap;
    }
    .fees-card-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .fees-card-table th,
    .fees-card-table td {
        border: 2px solid #111;
        padding: 6px 5px;
        vertical-align: middle;
        overflow: hidden;
        text-overflow: clip;
    }
    .fees-card-table th {
        text-align: center;
        font-weight: bold;
    }
    .fees-card-table .num {
        text-align: right;
    }
    .fees-card-table .center {
        text-align: center;
    }
    .fees-card-total-line {
        width: 100%;
        margin: 5px 0 12px;
        border-bottom: 2px solid #111;
        font-size: 16px;
        font-weight: bold;
    }
    .fees-card-total-line td {
        padding: 4px 8px;
    }
    .fees-card-bottom {
        width: 100%;
        margin-top: 8px;
        font-size: 16px;
        font-weight: bold;
    }
    .fees-card-bottom td {
        padding: 5px 8px;
    }
    .fees-card-words {
        margin-top: 3px;
        font-size: 16px;
    }
    .fees-card-sign {
        display: flex;
        justify-content: space-between;
        margin: 32px 90px 0 90px;
        font-weight: bold;
        font-size: 16px;
    }
    .fees-card-actions {
        max-width: 980px;
        margin: 12px auto;
        text-align: right;
    }
    @media print {
        @page {
            size: A4 portrait;
            margin: 5mm;
        }
        html,
        body {
            width: 210mm;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
        }
        .no-print,
        .main-sidebar,
        .main-header,
        .content-header {
            display: none !important;
        }
        .content-wrapper,
        .right-side,
        .main-footer,
        .content,
        .row,
        .col-md-12 {
            margin: 0 !important;
            padding: 0 !important;
            min-height: 0 !important;
            width: 100% !important;
        }
        .box {
            border: 0 !important;
            box-shadow: none !important;
            margin: 0 !important;
        }
        .box-body {
            padding: 0 !important;
        }
        .fees-card-wrap {
            width: 196mm;
            max-width: none;
            margin: 0 auto !important;
            padding: 4mm;
            border: 2px solid #222;
            box-shadow: none;
            font-size: 10.8px;
            line-height: 1.05;
            page-break-inside: avoid;
        }
        .fees-card-inner {
            min-height: 0;
            padding: 4mm;
        }
        .fees-card-title h2 {
            font-size: 20px;
            line-height: 1.05;
        }
        .fees-card-title h4 {
            margin: 3px 0 5px;
            font-size: 15px;
            line-height: 1.05;
        }
        .fees-card-title div {
            font-size: 11px;
            line-height: 1.05;
        }
        .fees-card-meta {
            margin: 3px 0 6px;
            font-size: 11px;
            line-height: 1.05;
        }
        .fees-card-meta td {
            padding: 1px 3px;
        }
        .fees-card-table {
            font-size: 10.5px;
            line-height: 1.05;
        }
        .fees-card-table th,
        .fees-card-table td {
            border-width: 1px;
            padding: 2px 3px;
        }
        .fees-card-table th {
            font-size: 10.3px;
        }
        .fees-card-total-line {
            margin: 2px 0 5px;
            font-size: 11px;
            border-bottom-width: 1px;
        }
        .fees-card-total-line td {
            padding: 2px 4px;
        }
        .fees-card-bottom {
            margin-top: 3px;
            font-size: 11px;
        }
        .fees-card-bottom td {
            padding: 2px 4px;
        }
        .fees-card-words {
            font-size: 11px;
        }
        .fees-card-sign {
            margin: 14px 45px 0 45px;
            font-size: 11px;
        }
    }
</style>

<div class="content-wrapper">
    <section class="content-header no-print">
        <h1><i class="fa fa-money"></i> Fees Card</h1>
    </section>
    <section class="content">
        <div class="box box-primary no-print">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-search"></i> Search Fees Card</h3>
            </div>
            <div class="box-body">
                <?php if ($this->session->flashdata('msg')) { echo $this->session->flashdata('msg'); } ?>
                <form method="get" action="<?php echo site_url('studentfee/feecard'); ?>" class="fees-card-search">
                    <div class="form-group" style="min-width:280px;">
                        <label>Scholar No / Admission No</label>
                        <input type="text" name="admission_no" class="form-control" value="<?php echo html_escape($admission_no); ?>" placeholder="Enter admission no">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
                    <?php if (!empty($student)) { ?>
                        <button type="button" onclick="window.print();" class="btn btn-default"><i class="fa fa-print"></i> Print A4</button>
                    <?php } ?>
                </form>
            </div>
        </div>

        <?php if (!empty($student)) { ?>
            <div class="fees-card-actions no-print">
                <button type="button" onclick="window.print();" class="btn btn-default"><i class="fa fa-print"></i> Print A4</button>
            </div>
            <div class="box box-primary">
                <div class="box-body">
                    <div class="fees-card-wrap">
                        <div class="fees-card-inner">
                            <div class="fees-card-title">
                                <h2><?php echo html_escape($setting->name); ?></h2>
                                <div><?php echo strtoupper(html_escape($setting->address)); ?></div>
                                <h4>Session <?php echo html_escape($student['session']); ?> Fees Collection Detail</h4>
                            </div>

                            <table class="fees-card-meta">
                                <tr>
                                    <td style="width:13%;">Scholar No : -</td>
                                    <td style="width:22%;"><?php echo html_escape($student['admission_no']); ?></td>
                                    <td style="width:9%;">Name : -</td>
                                    <td style="width:30%;"><?php echo html_escape($student_name); ?></td>
                                    <td style="width:12%;">Father Name : -</td>
                                    <td><?php echo html_escape($student['father_name']); ?></td>
                                </tr>
                                <tr>
                                    <td>Contact : -</td>
                                    <td><?php echo html_escape(!empty($student['mobileno']) ? $student['mobileno'] : (!empty($student['father_phone']) ? $student['father_phone'] : $student['guardian_phone'])); ?></td>
                                    <td colspan="2"></td>
                                    <td>Class Section : -</td>
                                    <td><?php echo html_escape($student['class'] . '-' . $student['section']); ?></td>
                                    <td><?php echo $today; ?></td>
                                </tr>
                            </table>

                            <table class="fees-card-table">
                                <thead>
                                    <tr>
                                        <th style="width:8%;">Sr. No.</th>
                                        <th>Fee Head</th>
                                        <th style="width:15%;">Fee Amount</th>
                                        <th style="width:15%;">Tution Paid</th>
                                        <th style="width:15%;">Old Paid</th>
                                        <th style="width:15%;">Bus Paid</th>
                                        <th style="width:14%;">Remain</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $sr = 1; foreach ($summary as $row) { ?>
                                        <tr>
                                            <td class="center"><?php echo $sr++; ?></td>
                                            <td><strong><?php echo html_escape($row['fee_head']); ?></strong></td>
                                            <td class="num"><strong><?php echo $fmt($row['fee_amount']); ?></strong></td>
                                            <td class="num"><?php echo $fmt($row['tuition_paid']); ?></td>
                                            <td class="num"><?php echo $fmt($row['old_paid']); ?></td>
                                            <td class="num"><?php echo $fmt($row['bus_paid']); ?></td>
                                            <td class="num"><strong><?php echo $fmt($row['remain']); ?></strong></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>

                            <table class="fees-card-total-line">
                                <tr>
                                    <td style="width:26%;">TOTAL : -</td>
                                    <td class="num"><?php echo $fmt($totals['fee_amount']); ?></td>
                                    <td class="num"><?php echo $fmt($totals['tuition_paid']); ?></td>
                                    <td class="num"><?php echo $fmt($totals['old_paid']); ?></td>
                                    <td class="num"><?php echo $fmt($totals['bus_paid']); ?></td>
                                    <td class="num"><?php echo $fmt($totals['remain']); ?></td>
                                </tr>
                            </table>

                            <table class="fees-card-table">
                                <thead>
                                    <tr>
                                        <th style="width:7%;">Sr. No</th>
                                        <th style="width:12%;">ReceiptNo</th>
                                        <th style="width:11%;">Date</th>
                                        <th>FeeTitle</th>
                                        <th style="width:11%;">Paid</th>
                                        <th style="width:10%;">Concess.</th>
                                        <th style="width:13%;">Payment Mode</th>
                                        <th style="width:12%;">Cheque No.</th>
                                        <th style="width:16%;">Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $sr = 1; foreach ($transactions as $row) { ?>
                                        <tr>
                                            <td class="center"><?php echo $sr++; ?></td>
                                            <td class="center"><?php echo html_escape($row['receipt_no']); ?></td>
                                            <td class="center"><?php echo $fmt_date($row['date']); ?></td>
                                            <td><?php echo html_escape($row['fee_title']); ?></td>
                                            <td class="num"><?php echo $fmt($row['paid']); ?></td>
                                            <td class="num"><?php echo $fmt($row['discount']); ?></td>
                                            <td><?php echo html_escape($row['payment_mode']); ?></td>
                                            <td><?php echo html_escape($row['cheque_no']); ?></td>
                                            <td><?php echo html_escape($row['remark']); ?></td>
                                        </tr>
                                    <?php } ?>
                                    <?php if (empty($transactions)) { ?>
                                        <tr>
                                            <td colspan="9" class="center">No payment found</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>

                            <table class="fees-card-bottom">
                                <tr>
                                    <td>Concession : <?php echo $fmt($totals['discount']); ?></td>
                                    <td>Late Fees : <?php echo $fmt($totals['fine']); ?></td>
                                    <td class="num">Paid Amount : <?php echo $fmt($totals['paid']); ?></td>
                                </tr>
                                <tr>
                                    <td>Total Bus Fees : <?php echo $fmt($totals['bus_paid']); ?></td>
                                    <td>Total Old Fees : <?php echo $fmt($totals['old_paid']); ?></td>
                                    <td class="num">Total Tution Fees : <?php echo $fmt($totals['tuition_paid']); ?></td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="fees-card-words"><?php echo html_escape($amount_words); ?></td>
                                    <td class="num">Actual Amount Received&nbsp;&nbsp;&nbsp;&nbsp; <?php echo $fmt($totals['received']); ?></td>
                                </tr>
                            </table>

                            <div class="fees-card-sign">
                                <span>Thanks!</span>
                                <span>Sign. of Receiver/Accountant</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } elseif ($admission_no === '') { ?>
            <div class="box box-primary">
                <div class="box-body">
                    <div class="alert alert-info">Fees Card banane ke liye Scholar No / Admission No enter karein.</div>
                </div>
            </div>
        <?php } ?>
    </section>
</div>
