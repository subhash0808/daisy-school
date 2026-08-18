<?php
$summary        = $dashboard['summary'];
$fee_collection = $dashboard['fee_collection'];
$income         = $dashboard['income'];
$expense        = $dashboard['expense'];
$salary         = $dashboard['salary'];
$trend          = $dashboard['monthly_trend'];
$transactions   = $dashboard['transactions'];
$insights       = $dashboard['ai_insights'];

if (!function_exists('advanced_finance_money')) {
    function advanced_finance_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}

if (!function_exists('advanced_finance_date')) {
    function advanced_finance_date($date)
    {
        if (empty($date) || $date == '0000-00-00') {
            return '';
        }

        return date('d-m-Y', strtotime($date));
    }
}

if (!function_exists('advanced_finance_bar_width')) {
    function advanced_finance_bar_width($value, $max)
    {
        if ($max <= 0) {
            return 0;
        }

        return max(4, min(100, round(((float) $value / (float) $max) * 100, 2)));
    }
}

$max_trend_value = 0;
foreach ($trend as $month) {
    $max_trend_value = max($max_trend_value, $month['inflow'], $month['outflow']);
}
?>

<style>
    .advanced-finance-wrap .metric-card {
        background: #fff;
        border: 1px solid #dfe5eb;
        border-radius: 6px;
        padding: 14px 16px;
        margin-bottom: 15px;
        min-height: 104px;
    }
    .advanced-finance-wrap .metric-card .metric-label {
        color: #5d6975;
        font-size: 12px;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .advanced-finance-wrap .metric-card .metric-value {
        color: #17202a;
        font-size: 22px;
        font-weight: 700;
        line-height: 1.2;
    }
    .advanced-finance-wrap .metric-card .metric-note {
        color: #7b8794;
        font-size: 12px;
        margin-top: 6px;
    }
    .advanced-finance-wrap .metric-card.success { border-left: 4px solid #00a65a; }
    .advanced-finance-wrap .metric-card.info { border-left: 4px solid #3c8dbc; }
    .advanced-finance-wrap .metric-card.warning { border-left: 4px solid #f39c12; }
    .advanced-finance-wrap .metric-card.danger { border-left: 4px solid #dd4b39; }
    .advanced-finance-wrap .metric-card.dark { border-left: 4px solid #34495e; }
    .advanced-finance-wrap .signal-card {
        border: 1px solid #dfe5eb;
        border-radius: 6px;
        padding: 12px 14px;
        margin-bottom: 10px;
        background: #fff;
    }
    .advanced-finance-wrap .signal-card .signal-title {
        font-weight: 700;
        color: #243342;
        margin-bottom: 4px;
    }
    .advanced-finance-wrap .signal-card .signal-text {
        color: #65717f;
        line-height: 1.5;
    }
    .advanced-finance-wrap .signal-card.danger { border-left: 4px solid #dd4b39; }
    .advanced-finance-wrap .signal-card.warning { border-left: 4px solid #f39c12; }
    .advanced-finance-wrap .signal-card.success { border-left: 4px solid #00a65a; }
    .advanced-finance-wrap .signal-card.info { border-left: 4px solid #3c8dbc; }
    .advanced-finance-wrap .signal-card.default { border-left: 4px solid #95a5a6; }
    .advanced-finance-wrap .mode-row,
    .advanced-finance-wrap .head-row {
        margin-bottom: 12px;
    }
    .advanced-finance-wrap .row-label {
        color: #243342;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .advanced-finance-wrap .row-value {
        color: #66727f;
        font-size: 12px;
        margin-bottom: 4px;
    }
    .advanced-finance-wrap .progress {
        height: 8px;
        margin-bottom: 0;
        background: #edf1f5;
    }
    .advanced-finance-wrap .trend-row {
        border-bottom: 1px solid #edf1f5;
        padding: 9px 0;
    }
    .advanced-finance-wrap .trend-row:last-child {
        border-bottom: 0;
    }
    .advanced-finance-wrap .trend-label {
        color: #243342;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .advanced-finance-wrap .muted-line {
        color: #6d7782;
        font-size: 12px;
        margin-top: 2px;
    }
    .advanced-finance-wrap .transaction-in {
        color: #008d4c;
        font-weight: 700;
    }
    .advanced-finance-wrap .transaction-out {
        color: #c23321;
        font-weight: 700;
    }
    .advanced-finance-wrap .finance-actions .btn {
        margin-left: 4px;
    }
</style>

<div class="content-wrapper advanced-finance-wrap" style="min-height: 946px;">
    <section class="content-header">
        <h1><i class="fa fa-calculator"></i> Account</h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">AI Finance Dashboard</li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-line-chart"></i> AI Finance Dashboard</h3>
                <div class="box-tools pull-right finance-actions">
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('advancedfee'); ?>">
                        <i class="fa fa-bolt"></i> Smart Fee Due
                    </a>
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('admin/income'); ?>">
                        <i class="fa fa-plus"></i> Income
                    </a>
                    <a class="btn btn-default btn-sm" href="<?php echo site_url('admin/expense'); ?>">
                        <i class="fa fa-minus"></i> Expense
                    </a>
                </div>
            </div>
            <div class="box-body">
                <form method="get" action="<?php echo site_url('advancedfinance'); ?>">
                    <div class="row">
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label>From Date</label>
                                <input type="date" name="date_from" class="form-control" value="<?php echo html_escape($filters['date_from']); ?>">
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label>To Date</label>
                                <input type="date" name="date_to" class="form-control" value="<?php echo html_escape($filters['date_to']); ?>">
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label><?php echo $this->lang->line('class'); ?></label>
                                <select id="class_id" name="class_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                    <?php foreach ($classlist as $class) { ?>
                                        <option value="<?php echo $class['id']; ?>" <?php echo $filters['class_id'] == $class['id'] ? 'selected="selected"' : ''; ?>>
                                            <?php echo html_escape($class['class']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label><?php echo $this->lang->line('section'); ?></label>
                                <select id="section_id" name="section_id" class="form-control">
                                    <option value=""><?php echo $this->lang->line('select'); ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-12">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search"></i> Analyze</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="metric-card success">
                    <div class="metric-label">Today's Fee Collection</div>
                    <div class="metric-value"><?php echo advanced_finance_money($summary['today_collection'], $currency_symbol); ?></div>
                    <div class="metric-note">Live fee receipts for today</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="metric-card info">
                    <div class="metric-label">Period Fee Collection</div>
                    <div class="metric-value"><?php echo advanced_finance_money($summary['fee_collection'], $currency_symbol); ?></div>
                    <div class="metric-note"><?php echo (int) $summary['collection_count']; ?> receipt entry(s), fine <?php echo advanced_finance_money($summary['fee_fine'], $currency_symbol); ?></div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="metric-card success">
                    <div class="metric-label">Other Income</div>
                    <div class="metric-value"><?php echo advanced_finance_money($summary['other_income'], $currency_symbol); ?></div>
                    <div class="metric-note"><?php echo (int) $income['count']; ?> income entry(s)</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="metric-card danger">
                    <div class="metric-label">Expense + Salary</div>
                    <div class="metric-value"><?php echo advanced_finance_money($summary['operating_expense'], $currency_symbol); ?></div>
                    <div class="metric-note">Expense <?php echo advanced_finance_money($summary['expense'], $currency_symbol); ?>, salary <?php echo advanced_finance_money($summary['salary_paid'], $currency_symbol); ?></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="metric-card <?php echo $summary['net_cashflow'] >= 0 ? 'success' : 'danger'; ?>">
                    <div class="metric-label">Net Cashflow</div>
                    <div class="metric-value"><?php echo advanced_finance_money($summary['net_cashflow'], $currency_symbol); ?></div>
                    <div class="metric-note">Total inflow minus expense and salary</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="metric-card warning">
                    <div class="metric-label">Outstanding Fee</div>
                    <div class="metric-value"><?php echo advanced_finance_money($summary['outstanding_fee'], $currency_symbol); ?></div>
                    <div class="metric-note"><?php echo (int) $summary['due_students']; ?> due student(s), <?php echo (int) $summary['overdue_students']; ?> overdue</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="metric-card warning">
                    <div class="metric-label">Transport Due</div>
                    <div class="metric-value"><?php echo advanced_finance_money($summary['transport_due'], $currency_symbol); ?></div>
                    <div class="metric-note">Collected <?php echo advanced_finance_money($summary['transport_collection'], $currency_symbol); ?></div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="metric-card dark">
                    <div class="metric-label">Cash / Bank Estimate</div>
                    <div class="metric-value"><?php echo advanced_finance_money($summary['cash_position'], $currency_symbol); ?></div>
                    <div class="metric-note">Non-cash estimate <?php echo advanced_finance_money($summary['non_cash_position'], $currency_symbol); ?></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-magic"></i> AI Finance Signals</h3>
                    </div>
                    <div class="box-body">
                        <?php foreach ($insights as $insight) { ?>
                            <div class="signal-card <?php echo html_escape($insight['level']); ?>">
                                <div class="signal-title">
                                    <i class="fa <?php echo html_escape($insight['icon']); ?>"></i>
                                    <?php echo html_escape($insight['title']); ?>
                                </div>
                                <div class="signal-text"><?php echo html_escape($insight['text']); ?></div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-credit-card"></i> Fee Payment Mode Mix</h3>
                    </div>
                    <div class="box-body">
                        <?php
                        $mode_total = max(1, $fee_collection['total']);
                        $mode_labels = array('cash' => 'Cash', 'online' => 'Online', 'cheque' => 'Cheque/DD', 'bank' => 'Bank', 'other' => 'Other');
                        foreach ($mode_labels as $key => $label) {
                            $value = isset($fee_collection[$key]) ? $fee_collection[$key] : 0;
                            ?>
                            <div class="mode-row">
                                <div class="row-label"><?php echo html_escape($label); ?></div>
                                <div class="row-value"><?php echo advanced_finance_money($value, $currency_symbol); ?></div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-aqua" style="width: <?php echo advanced_finance_bar_width($value, $mode_total); ?>%;"></div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-bar-chart"></i> 6 Month Income vs Expense</h3>
                    </div>
                    <div class="box-body">
                        <?php foreach ($trend as $month) { ?>
                            <div class="trend-row">
                                <div class="trend-label">
                                    <?php echo html_escape($month['label']); ?>
                                    <span class="pull-right <?php echo $month['net'] >= 0 ? 'text-success' : 'text-danger'; ?>">
                                        Net <?php echo advanced_finance_money($month['net'], $currency_symbol); ?>
                                    </span>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="row-value">Inflow <?php echo advanced_finance_money($month['inflow'], $currency_symbol); ?></div>
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-green" style="width: <?php echo advanced_finance_bar_width($month['inflow'], $max_trend_value); ?>%;"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="row-value">Outflow <?php echo advanced_finance_money($month['outflow'], $currency_symbol); ?></div>
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-red" style="width: <?php echo advanced_finance_bar_width($month['outflow'], $max_trend_value); ?>%;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="muted-line">
                                    Fee <?php echo advanced_finance_money($month['fee'], $currency_symbol); ?> |
                                    Other income <?php echo advanced_finance_money($month['income'], $currency_symbol); ?> |
                                    Expense <?php echo advanced_finance_money($month['expense'], $currency_symbol); ?> |
                                    Salary <?php echo advanced_finance_money($month['salary'], $currency_symbol); ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="box box-default">
                            <div class="box-header with-border">
                                <h3 class="box-title"><i class="fa fa-list"></i> Fee Heads</h3>
                            </div>
                            <div class="box-body">
                                <?php if (empty($fee_collection['heads'])) { ?>
                                    <p class="text-muted">No fee collection found.</p>
                                <?php } ?>
                                <?php foreach (array_slice($fee_collection['heads'], 0, 6, true) as $head => $value) { ?>
                                    <div class="head-row">
                                        <div class="row-label"><?php echo html_escape($head); ?></div>
                                        <div class="row-value"><?php echo advanced_finance_money($value, $currency_symbol); ?></div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="box box-default">
                            <div class="box-header with-border">
                                <h3 class="box-title"><i class="fa fa-plus"></i> Income Heads</h3>
                            </div>
                            <div class="box-body">
                                <?php if (empty($income['heads'])) { ?>
                                    <p class="text-muted">No other income found.</p>
                                <?php } ?>
                                <?php foreach (array_slice($income['heads'], 0, 6, true) as $head => $value) { ?>
                                    <div class="head-row">
                                        <div class="row-label"><?php echo html_escape($head); ?></div>
                                        <div class="row-value"><?php echo advanced_finance_money($value, $currency_symbol); ?></div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="box box-default">
                            <div class="box-header with-border">
                                <h3 class="box-title"><i class="fa fa-minus"></i> Expense Heads</h3>
                            </div>
                            <div class="box-body">
                                <?php if (empty($expense['heads']) && empty($salary['heads'])) { ?>
                                    <p class="text-muted">No expense found.</p>
                                <?php } ?>
                                <?php
                                $expense_heads = $expense['heads'];
                                foreach ($salary['heads'] as $head => $value) {
                                    if (!isset($expense_heads[$head])) {
                                        $expense_heads[$head] = 0;
                                    }
                                    $expense_heads[$head] += $value;
                                }
                                arsort($expense_heads);
                                foreach (array_slice($expense_heads, 0, 6, true) as $head => $value) { ?>
                                    <div class="head-row">
                                        <div class="row-label"><?php echo html_escape($head); ?></div>
                                        <div class="row-value"><?php echo advanced_finance_money($value, $currency_symbol); ?></div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-exchange"></i> Recent Financial Activity</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Head</th>
                                    <th>Mode</th>
                                    <th class="text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($transactions)) { ?>
                                    <tr>
                                        <td colspan="6" class="text-muted text-center">No financial activity found for selected period.</td>
                                    </tr>
                                <?php } ?>
                                <?php foreach ($transactions as $transaction) { ?>
                                    <tr>
                                        <td><?php echo advanced_finance_date($transaction['date']); ?></td>
                                        <td>
                                            <?php echo html_escape($transaction['type']); ?>
                                            <?php if (!empty($transaction['receipt'])) { ?>
                                                <div class="muted-line">Receipt/Invoice: <?php echo html_escape($transaction['receipt']); ?></div>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <?php echo html_escape($transaction['name']); ?>
                                            <?php if (!empty($transaction['class_section'])) { ?>
                                                <div class="muted-line"><?php echo html_escape($transaction['class_section']); ?></div>
                                            <?php } ?>
                                        </td>
                                        <td><?php echo html_escape($transaction['head']); ?></td>
                                        <td><?php echo html_escape($transaction['mode']); ?></td>
                                        <td class="text-right <?php echo $transaction['direction'] == 'in' ? 'transaction-in' : 'transaction-out'; ?>">
                                            <?php echo $transaction['direction'] == 'in' ? '+' : '-'; ?> <?php echo advanced_finance_money($transaction['amount'], $currency_symbol); ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    function getAdvancedFinanceSectionByClass(class_id, section_id) {
        $('#section_id').html('<option value=""><?php echo $this->lang->line('select'); ?></option>');
        if (class_id === '') {
            return;
        }

        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>sections/getByClass',
            data: {'class_id': class_id},
            dataType: 'json',
            success: function (data) {
                var options = '<option value=""><?php echo $this->lang->line('select'); ?></option>';
                $.each(data, function (i, obj) {
                    var selected = section_id == obj.section_id ? ' selected="selected"' : '';
                    options += '<option value="' + obj.section_id + '"' + selected + '>' + obj.section + '</option>';
                });
                $('#section_id').html(options);
            }
        });
    }

    $(document).ready(function () {
        var class_id = $('#class_id').val();
        var section_id = '<?php echo html_escape($filters['section_id']); ?>';
        getAdvancedFinanceSectionByClass(class_id, section_id);

        $(document).on('change', '#class_id', function () {
            getAdvancedFinanceSectionByClass($(this).val(), '');
        });
    });
</script>
