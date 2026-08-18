<?php
if (!function_exists('account_opening_money')) {
    function account_opening_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-calculator"></i> Account <small>Opening Balances</small></h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Opening Balances</li>
        </ol>
    </section>

    <section class="content">
        <?php echo $this->session->flashdata('account_msg'); ?>
        <?php if (!$installed) { ?><div class="alert alert-warning">Accounting tables are not installed.</div><?php } ?>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-balance-scale"></i> Ledger Opening Balance</h3>
                <div class="box-tools pull-right"><span class="text-muted">Use Dr for assets/expenses, Cr for liabilities/income.</span></div>
            </div>
            <form method="post" action="<?php echo site_url('account/opening_balances'); ?>">
                <?php echo $this->customlib->getCSRF(); ?>
                <div class="box-body table-responsive">
                    <table class="table table-striped table-bordered table-hover example">
                        <thead>
                            <tr>
                                <th>Ledger</th>
                                <th>Group</th>
                                <th>Type</th>
                                <th style="width:170px;" class="text-right">Opening Amount</th>
                                <th style="width:90px;">Dr/Cr</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ledgers as $ledger) { ?>
                                <tr>
                                    <td>
                                        <?php echo html_escape($ledger['name']); ?>
                                        <?php if ($ledger['is_system']) { ?><span class="label label-default">System</span><?php } ?>
                                        <input type="hidden" name="ledger_id[]" value="<?php echo $ledger['id']; ?>">
                                    </td>
                                    <td><?php echo html_escape($ledger['group_name']); ?></td>
                                    <td><?php echo html_escape($ledger['ledger_type']); ?></td>
                                    <td>
                                        <input type="number" step="0.01" name="opening_balance[]" class="form-control text-right" value="<?php echo html_escape($ledger['opening_balance']); ?>">
                                    </td>
                                    <td>
                                        <select name="opening_balance_type[]" class="form-control">
                                            <option value="dr" <?php echo $ledger['opening_balance_type'] == 'dr' ? 'selected="selected"' : ''; ?>>Dr</option>
                                            <option value="cr" <?php echo $ledger['opening_balance_type'] == 'cr' ? 'selected="selected"' : ''; ?>>Cr</option>
                                        </select>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-save"></i> Save Opening Balances</button>
                </div>
            </form>
        </div>
    </section>
</div>
