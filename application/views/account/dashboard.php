<?php
if (!function_exists('account_money')) {
    function account_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}
?>

<style>
    .account-wrap .metric-card {
        background: #fff;
        border: 1px solid #dfe5eb;
        border-radius: 6px;
        padding: 14px 16px;
        min-height: 98px;
        margin-bottom: 15px;
    }
    .account-wrap .metric-label {
        color: #65717f;
        font-size: 12px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .account-wrap .metric-value {
        color: #17202a;
        font-size: 22px;
        font-weight: 700;
    }
    .account-wrap .metric-note {
        color: #7b8794;
        font-size: 12px;
        margin-top: 5px;
    }
    .account-wrap .metric-card.success { border-left: 4px solid #00a65a; }
    .account-wrap .metric-card.info { border-left: 4px solid #3c8dbc; }
    .account-wrap .metric-card.warning { border-left: 4px solid #f39c12; }
    .account-wrap .metric-card.danger { border-left: 4px solid #dd4b39; }
</style>

<div class="content-wrapper account-wrap">
    <section class="content-header">
        <h1><i class="fa fa-calculator"></i> Account</h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Accounting Dashboard</li>
        </ol>
    </section>

    <section class="content">
        <?php if (!$installed) { ?>
            <div class="alert alert-warning">Accounting tables are not installed. Please run the migration script first.</div>
        <?php } ?>

        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="metric-card success">
                    <div class="metric-label">Today's Receipt</div>
                    <div class="metric-value"><?php echo account_money(isset($summary['today_receipt']) ? $summary['today_receipt'] : 0, $currency_symbol); ?></div>
                    <div class="metric-note">Posted receipt vouchers</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="metric-card danger">
                    <div class="metric-label">Today's Payment</div>
                    <div class="metric-value"><?php echo account_money(isset($summary['today_payment']) ? $summary['today_payment'] : 0, $currency_symbol); ?></div>
                    <div class="metric-note">Posted payment vouchers</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="metric-card info">
                    <div class="metric-label">Cash in Hand</div>
                    <div class="metric-value"><?php echo account_money(isset($summary['cash_balance']) ? $summary['cash_balance'] : 0, $currency_symbol); ?></div>
                    <div class="metric-note">Cash ledger balance</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="metric-card info">
                    <div class="metric-label">Bank Balance</div>
                    <div class="metric-value"><?php echo account_money(isset($summary['bank_balance']) ? $summary['bank_balance'] : 0, $currency_symbol); ?></div>
                    <div class="metric-note">Bank ledger balance</div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="metric-card success">
                    <div class="metric-label">Monthly Receipt</div>
                    <div class="metric-value"><?php echo account_money(isset($summary['month_receipt']) ? $summary['month_receipt'] : 0, $currency_symbol); ?></div>
                    <div class="metric-note">Current month inflow</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="metric-card danger">
                    <div class="metric-label">Monthly Payment</div>
                    <div class="metric-value"><?php echo account_money(isset($summary['month_payment']) ? $summary['month_payment'] : 0, $currency_symbol); ?></div>
                    <div class="metric-note">Current month outflow</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="metric-card success">
                    <div class="metric-label">Income Ledger</div>
                    <div class="metric-value"><?php echo account_money(isset($summary['income']) ? $summary['income'] : 0, $currency_symbol); ?></div>
                    <div class="metric-note">Ledger based income</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="metric-card warning">
                    <div class="metric-label">Expense Ledger</div>
                    <div class="metric-value"><?php echo account_money(isset($summary['expense']) ? $summary['expense'] : 0, $currency_symbol); ?></div>
                    <div class="metric-note">Ledger based expenses</div>
                </div>
            </div>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-road"></i> Next Accounting Steps</h3>
            </div>
            <div class="box-body">
                <a class="btn btn-primary" href="<?php echo site_url('account/masters'); ?>"><i class="fa fa-list"></i> Master Setup</a>
                <a class="btn btn-success" href="<?php echo site_url('account/vouchers'); ?>"><i class="fa fa-exchange"></i> Voucher Entry</a>
                <a class="btn btn-warning" href="<?php echo site_url('account/bank'); ?>"><i class="fa fa-bank"></i> Bank Module</a>
                <a class="btn btn-default" href="<?php echo site_url('account/purchase'); ?>"><i class="fa fa-shopping-cart"></i> Purchase & Vendor</a>
                <a class="btn btn-info" href="<?php echo site_url('account/reports/day_book'); ?>"><i class="fa fa-file-text-o"></i> Day Book</a>
                <a class="btn btn-default" href="<?php echo site_url('advancedfinance'); ?>"><i class="fa fa-line-chart"></i> AI Finance Dashboard</a>
            </div>
        </div>
    </section>
</div>
