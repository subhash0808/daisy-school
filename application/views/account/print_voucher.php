<?php
if (!function_exists('account_print_money')) {
    function account_print_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}

if (!function_exists('account_print_words')) {
    function account_print_words($amount)
    {
        $amount = round((float) $amount, 2);
        $rupees = (int) floor($amount);
        $paise  = (int) round(($amount - $rupees) * 100);
        $words  = account_print_number_words($rupees) . ' Rupees';
        if ($paise > 0) {
            $words .= ' and ' . account_print_number_words($paise) . ' Paise';
        }

        return 'Amount in words: ' . $words . ' Only';
    }
}

if (!function_exists('account_print_number_words')) {
    function account_print_number_words($number)
    {
        $number = (int) $number;
        if ($number == 0) {
            return 'Zero';
        }

        $ones = array('', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen');
        $tens = array('', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety');
        $parts = array();

        $crore = (int) floor($number / 10000000);
        if ($crore > 0) {
            $parts[] = account_print_number_words($crore) . ' Crore';
            $number %= 10000000;
        }
        $lakh = (int) floor($number / 100000);
        if ($lakh > 0) {
            $parts[] = account_print_number_words($lakh) . ' Lakh';
            $number %= 100000;
        }
        $thousand = (int) floor($number / 1000);
        if ($thousand > 0) {
            $parts[] = account_print_number_words($thousand) . ' Thousand';
            $number %= 1000;
        }
        $hundred = (int) floor($number / 100);
        if ($hundred > 0) {
            $parts[] = $ones[$hundred] . ' Hundred';
            $number %= 100;
        }
        if ($number > 0) {
            if ($number < 20) {
                $parts[] = $ones[$number];
            } else {
                $parts[] = $tens[(int) floor($number / 10)] . ($number % 10 ? ' ' . $ones[$number % 10] : '');
            }
        }

        return implode(' ', $parts);
    }
}

$school_name = !empty($sch_setting->name) ? $sch_setting->name : 'School';
$address = array();
if (!empty($sch_setting->address)) {
    $address[] = $sch_setting->address;
}
if (!empty($sch_setting->phone)) {
    $address[] = 'Phone: ' . $sch_setting->phone;
}
if (!empty($sch_setting->email)) {
    $address[] = 'Email: ' . $sch_setting->email;
}
$voucher_title = ucwords(str_replace('_', ' ', $voucher['voucher_type'])) . ' Voucher';
$copy_labels = array('School Copy', 'Receiver Copy');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo html_escape($voucher['voucher_no']); ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 8mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
            margin: 0;
            padding: 16px;
            font-size: 11px;
            background: #ececec;
        }
        .print-sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            padding: 8mm;
            box-sizing: border-box;
        }
        .voucher {
            border: 1px solid #333;
            padding: 9px 14px;
            height: 136mm;
            box-sizing: border-box;
            overflow: hidden;
            position: relative;
        }
        .voucher + .voucher {
            margin-top: 5mm;
        }
        .copy-label {
            position: absolute;
            top: 9px;
            right: 14px;
            border: 1px solid #333;
            padding: 3px 9px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 6px;
            margin-bottom: 7px;
        }
        .school {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 2px;
        }
        .address {
            font-size: 10px;
            color: #555;
            line-height: 1.35;
            padding: 0 76px;
        }
        .title {
            text-align: center;
            font-size: 15px;
            font-weight: 700;
            margin: 7px 0;
            text-transform: uppercase;
        }
        .meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 7px;
        }
        .meta td {
            padding: 4px 6px;
            border: 1px solid #ddd;
        }
        .meta .label {
            width: 16%;
            font-weight: 700;
            background: #f5f5f5;
        }
        table.lines {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        .lines th,
        .lines td {
            border: 1px solid #333;
            padding: 5px 6px;
        }
        .lines th {
            background: #f1f1f1;
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .summary {
            margin-top: 8px;
            border: 1px solid #ddd;
            padding: 7px 9px;
            line-height: 1.45;
            min-height: 34px;
        }
        .signatures {
            display: table;
            width: 100%;
            margin-top: 28px;
        }
        .signature {
            display: table-cell;
            width: 33.33%;
            text-align: center;
            padding-top: 10px;
        }
        .signature span {
            border-top: 1px solid #333;
            padding: 5px 18px 0;
        }
        .actions {
            width: 210mm;
            margin: 0 auto 12px;
            text-align: right;
        }
        .btn {
            border: 1px solid #777;
            padding: 7px 12px;
            background: #fff;
            cursor: pointer;
        }
        @media print {
            body {
                padding: 0;
                background: #fff;
                font-size: 10.5px;
            }
            .actions { display: none; }
            .print-sheet {
                width: auto;
                min-height: auto;
                padding: 0;
            }
            .voucher {
                border: 1px solid #000;
                height: 136mm;
                page-break-inside: avoid;
            }
            .voucher + .voucher {
                margin-top: 5mm;
            }
        }
    </style>
</head>
<body>
    <div class="actions">
        <button class="btn" onclick="window.print()">Print</button>
    </div>
    <div class="print-sheet">
        <?php foreach ($copy_labels as $copy_label) { ?>
            <div class="voucher">
                <div class="copy-label"><?php echo html_escape($copy_label); ?></div>
                <div class="header">
                    <div class="school"><?php echo html_escape($school_name); ?></div>
                    <div class="address"><?php echo html_escape(implode(' | ', $address)); ?></div>
                </div>

                <div class="title"><?php echo html_escape($voucher_title); ?></div>

                <table class="meta">
                    <tr>
                        <td class="label">Voucher No</td>
                        <td><?php echo html_escape($voucher['voucher_no']); ?></td>
                        <td class="label">Date</td>
                        <td><?php echo date('d-m-Y', strtotime($voucher['voucher_date'])); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Type</td>
                        <td><?php echo html_escape(ucwords(str_replace('_', ' ', $voucher['voucher_type']))); ?></td>
                        <td class="label">Mode</td>
                        <td><?php echo html_escape($voucher['payment_mode']); ?></td>
                    </tr>
                    <tr>
                        <td class="label">Reference</td>
                        <td><?php echo html_escape($voucher['reference_no']); ?></td>
                        <td class="label">Generated</td>
                        <td><?php echo html_escape($generated_on); ?></td>
                    </tr>
                </table>

                <table class="lines">
                    <thead>
                        <tr>
                            <th style="width: 7%;">Dr/Cr</th>
                            <th>Ledger</th>
                            <th>Group</th>
                            <th>Narration</th>
                            <th class="text-right" style="width: 15%;">Debit</th>
                            <th class="text-right" style="width: 15%;">Credit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($voucher['lines'] as $line) { ?>
                            <tr>
                                <td><?php echo strtoupper($line['dr_cr']); ?></td>
                                <td><?php echo html_escape($line['ledger_name']); ?></td>
                                <td><?php echo html_escape($line['group_name']); ?></td>
                                <td><?php echo html_escape($line['narration']); ?></td>
                                <td class="text-right"><?php echo $line['dr_cr'] == 'dr' ? account_print_money($line['amount'], $currency_symbol) : ''; ?></td>
                                <td class="text-right"><?php echo $line['dr_cr'] == 'cr' ? account_print_money($line['amount'], $currency_symbol) : ''; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-right">Total</th>
                            <th class="text-right"><?php echo account_print_money($voucher['debit_total'], $currency_symbol); ?></th>
                            <th class="text-right"><?php echo account_print_money($voucher['credit_total'], $currency_symbol); ?></th>
                        </tr>
                    </tfoot>
                </table>

                <div class="summary">
                    <b>Narration:</b> <?php echo html_escape($voucher['narration']); ?><br>
                    <b><?php echo html_escape(account_print_words($voucher['debit_total'])); ?></b>
                </div>

                <div class="signatures">
                    <div class="signature"><span>Prepared By<?php echo !empty($voucher['created_by_name']) ? '<br>' . html_escape($voucher['created_by_name']) : ''; ?></span></div>
                    <div class="signature"><span>Checked By</span></div>
                    <div class="signature"><span>Receiver / Authorized Sign</span></div>
                </div>
            </div>
        <?php } ?>
    </div>
</body>
</html>
