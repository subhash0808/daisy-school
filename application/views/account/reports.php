<?php
if (!function_exists('account_report_money')) {
    function account_report_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}
$report_titles = array(
    'day_book'      => 'Day Book',
    'cash_book'     => 'Cash Book',
    'bank_book'     => 'Bank Book',
    'ledger'        => 'Ledger',
    'trial_balance' => 'Trial Balance',
    'profit_loss'   => 'Profit & Loss',
    'balance_sheet' => 'Balance Sheet',
    'receipt_payment' => 'Receipt & Payment',
);
$title_text = isset($report_titles[$type]) ? $report_titles[$type] : 'Day Book';
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-calculator"></i> Account <small><?php echo html_escape($title_text); ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Reports</li>
        </ol>
    </section>

    <section class="content">
        <?php if (!$installed) { ?>
            <div class="alert alert-warning">Accounting tables are not installed. Please run the migration script first.</div>
        <?php } ?>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-filter"></i> Report Filter</h3>
                <div class="box-tools pull-right">
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('account/reports/day_book'); ?>">Day Book</a>
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('account/reports/cash_book'); ?>">Cash Book</a>
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('account/reports/bank_book'); ?>">Bank Book</a>
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('account/reports/ledger'); ?>">Ledger</a>
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('account/reports/trial_balance'); ?>">Trial Balance</a>
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('account/reports/profit_loss'); ?>">P&L</a>
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('account/reports/balance_sheet'); ?>">Balance Sheet</a>
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('account/reports/receipt_payment'); ?>">Receipt & Payment</a>
                </div>
            </div>
            <div class="box-body">
                <form method="get" action="<?php echo site_url('account/reports/' . $type); ?>">
                    <div class="row">
                        <div class="col-md-3"><input type="date" name="date_from" class="form-control" value="<?php echo html_escape($filters['date_from']); ?>"></div>
                        <div class="col-md-3"><input type="date" name="date_to" class="form-control" value="<?php echo html_escape($filters['date_to']); ?>"></div>
                        <?php if ($type == 'ledger') { ?>
                            <div class="col-md-4">
                                <select name="ledger_id" class="form-control">
                                    <option value="">Select Ledger</option>
                                    <?php foreach ($ledgers as $ledger) { ?>
                                        <option value="<?php echo $ledger['id']; ?>" <?php echo $filters['ledger_id'] == $ledger['id'] ? 'selected="selected"' : ''; ?>>
                                            <?php echo html_escape($ledger['name']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        <?php } ?>
                        <div class="col-md-2"><button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search"></i> Search</button></div>
                    </div>
                </form>
            </div>
        </div>

        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-file-text-o"></i> <?php echo html_escape($title_text); ?></h3>
                <div class="box-tools pull-right">
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('account/export_report/' . $type . '?' . http_build_query($filters)); ?>"><i class="fa fa-download"></i> Export CSV</a>
                    <button type="button" class="btn btn-default btn-sm" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
                </div>
            </div>
            <div class="box-body table-responsive">
                <?php if ($type == 'profit_loss') { ?>
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Income</h4>
                            <table class="table table-bordered table-striped">
                                <thead><tr><th>Ledger</th><th>Group</th><th class="text-right">Amount</th></tr></thead>
                                <tbody>
                                    <?php foreach ($statement['income'] as $row) { ?>
                                        <tr><td><?php echo html_escape($row['ledger_name']); ?></td><td><?php echo html_escape($row['group_name']); ?></td><td class="text-right"><?php echo account_report_money($row['amount'], $currency_symbol); ?></td></tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot><tr><th colspan="2" class="text-right">Total Income</th><th class="text-right"><?php echo account_report_money($statement['gross_income'], $currency_symbol); ?></th></tr></tfoot>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h4>Expense</h4>
                            <table class="table table-bordered table-striped">
                                <thead><tr><th>Ledger</th><th>Group</th><th class="text-right">Amount</th></tr></thead>
                                <tbody>
                                    <?php foreach ($statement['expense'] as $row) { ?>
                                        <tr><td><?php echo html_escape($row['ledger_name']); ?></td><td><?php echo html_escape($row['group_name']); ?></td><td class="text-right"><?php echo account_report_money($row['amount'], $currency_symbol); ?></td></tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot><tr><th colspan="2" class="text-right">Total Expense</th><th class="text-right"><?php echo account_report_money($statement['gross_expense'], $currency_symbol); ?></th></tr></tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="alert alert-info text-right"><b>Net <?php echo $statement['net'] >= 0 ? 'Surplus' : 'Deficit'; ?>:</b> <?php echo account_report_money(abs($statement['net']), $currency_symbol); ?></div>
                <?php } elseif ($type == 'balance_sheet') { ?>
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Liabilities</h4>
                            <table class="table table-bordered table-striped">
                                <thead><tr><th>Ledger</th><th>Group</th><th class="text-right">Amount</th></tr></thead>
                                <tbody>
                                    <?php foreach ($statement['liabilities'] as $row) { ?>
                                        <tr><td><?php echo html_escape($row['ledger_name']); ?></td><td><?php echo html_escape($row['group_name']); ?></td><td class="text-right"><?php echo account_report_money($row['amount'], $currency_symbol); ?></td></tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot><tr><th colspan="2" class="text-right">Total Liabilities</th><th class="text-right"><?php echo account_report_money($statement['liability_total'], $currency_symbol); ?></th></tr></tfoot>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h4>Assets</h4>
                            <table class="table table-bordered table-striped">
                                <thead><tr><th>Ledger</th><th>Group</th><th class="text-right">Amount</th></tr></thead>
                                <tbody>
                                    <?php foreach ($statement['assets'] as $row) { ?>
                                        <tr><td><?php echo html_escape($row['ledger_name']); ?></td><td><?php echo html_escape($row['group_name']); ?></td><td class="text-right"><?php echo account_report_money($row['amount'], $currency_symbol); ?></td></tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot><tr><th colspan="2" class="text-right">Total Assets</th><th class="text-right"><?php echo account_report_money($statement['asset_total'], $currency_symbol); ?></th></tr></tfoot>
                            </table>
                        </div>
                    </div>
                <?php } elseif ($type == 'receipt_payment') { ?>
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Receipts</h4>
                            <table class="table table-bordered table-striped">
                                <thead><tr><th>Ledger</th><th class="text-right">Amount</th></tr></thead>
                                <tbody>
                                    <?php foreach ($statement['receipts'] as $ledger => $amount) { ?>
                                        <tr><td><?php echo html_escape($ledger); ?></td><td class="text-right"><?php echo account_report_money($amount, $currency_symbol); ?></td></tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot><tr><th class="text-right">Total</th><th class="text-right"><?php echo account_report_money($statement['receipt_total'], $currency_symbol); ?></th></tr></tfoot>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h4>Payments</h4>
                            <table class="table table-bordered table-striped">
                                <thead><tr><th>Ledger</th><th class="text-right">Amount</th></tr></thead>
                                <tbody>
                                    <?php foreach ($statement['payments'] as $ledger => $amount) { ?>
                                        <tr><td><?php echo html_escape($ledger); ?></td><td class="text-right"><?php echo account_report_money($amount, $currency_symbol); ?></td></tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot><tr><th class="text-right">Total</th><th class="text-right"><?php echo account_report_money($statement['payment_total'], $currency_symbol); ?></th></tr></tfoot>
                            </table>
                        </div>
                    </div>
                <?php } elseif ($type == 'trial_balance') { ?>
                    <table class="table table-striped table-bordered table-hover example">
                        <thead>
                            <tr>
                                <th>Ledger</th>
                                <th>Group</th>
                                <th>Nature</th>
                                <th class="text-right">Debit</th>
                                <th class="text-right">Credit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total_dr = 0; $total_cr = 0; foreach ($rows as $row) { $total_dr += $row['debit']; $total_cr += $row['credit']; ?>
                                <tr>
                                    <td><?php echo html_escape($row['ledger_name']); ?></td>
                                    <td><?php echo html_escape($row['group_name']); ?></td>
                                    <td><?php echo ucfirst($row['nature']); ?></td>
                                    <td class="text-right"><?php echo account_report_money($row['debit'], $currency_symbol); ?></td>
                                    <td class="text-right"><?php echo account_report_money($row['credit'], $currency_symbol); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">Total</th>
                                <th class="text-right"><?php echo account_report_money($total_dr, $currency_symbol); ?></th>
                                <th class="text-right"><?php echo account_report_money($total_cr, $currency_symbol); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                <?php } elseif ($type == 'ledger') { ?>
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Voucher</th>
                                <th>Type</th>
                                <th>Narration</th>
                                <th class="text-right">Debit</th>
                                <th class="text-right">Credit</th>
                                <th class="text-right">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6"><b>Opening Balance</b></td>
                                <td class="text-right"><b><?php echo account_report_money($ledger_report['opening'], $currency_symbol); ?></b></td>
                            </tr>
                            <?php foreach ($ledger_report['rows'] as $row) { ?>
                                <tr>
                                    <td><?php echo date('d-m-Y', strtotime($row['voucher_date'])); ?></td>
                                    <td><?php echo html_escape($row['voucher_no']); ?></td>
                                    <td><?php echo ucwords(str_replace('_', ' ', $row['voucher_type'])); ?></td>
                                    <td><?php echo html_escape(!empty($row['line_narration']) ? $row['line_narration'] : $row['narration']); ?></td>
                                    <td class="text-right"><?php echo $row['dr_cr'] == 'dr' ? account_report_money($row['amount'], $currency_symbol) : ''; ?></td>
                                    <td class="text-right"><?php echo $row['dr_cr'] == 'cr' ? account_report_money($row['amount'], $currency_symbol) : ''; ?></td>
                                    <td class="text-right"><?php echo account_report_money($row['running_balance'], $currency_symbol); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } else { ?>
                    <table class="table table-striped table-bordered table-hover example">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Voucher</th>
                                <th>Type</th>
                                <th>Ledger</th>
                                <th>Dr/Cr</th>
                                <th class="text-right">Amount</th>
                                <th>Narration</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $row) { ?>
                                <tr>
                                    <td><?php echo date('d-m-Y', strtotime($row['voucher_date'])); ?></td>
                                    <td><?php echo html_escape($row['voucher_no']); ?></td>
                                    <td><?php echo ucwords(str_replace('_', ' ', $row['voucher_type'])); ?></td>
                                    <td><?php echo html_escape($row['ledger_name']); ?></td>
                                    <td><?php echo strtoupper($row['dr_cr']); ?></td>
                                    <td class="text-right"><?php echo account_report_money($row['amount'], $currency_symbol); ?></td>
                                    <td><?php echo html_escape($row['narration']); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } ?>
            </div>
        </div>
    </section>
</div>
