<?php
if (!function_exists('account_master_money')) {
    function account_master_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-calculator"></i> Account <small>Master Setup</small></h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Master Setup</li>
        </ol>
    </section>

    <section class="content">
        <?php echo $this->session->flashdata('account_msg'); ?>
        <?php if (!$installed) { ?>
            <div class="alert alert-warning">Accounting tables are not installed. Please run the migration script first.</div>
        <?php } ?>

        <div class="row">
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-plus"></i> Add Ledger</h3>
                    </div>
                    <form method="post" action="<?php echo site_url('account/masters'); ?>">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <div class="box-body">
                            <div class="form-group">
                                <label>Ledger Name</label><small class="req"> *</small>
                                <input type="text" name="name" class="form-control" value="<?php echo set_value('name'); ?>">
                                <span class="text-danger"><?php echo form_error('name'); ?></span>
                            </div>
                            <div class="form-group">
                                <label>Account Group</label><small class="req"> *</small>
                                <select name="account_group_id" class="form-control">
                                    <option value="">Select</option>
                                    <?php foreach ($groups as $group) { ?>
                                        <option value="<?php echo $group['id']; ?>" <?php echo set_value('account_group_id') == $group['id'] ? 'selected="selected"' : ''; ?>>
                                            <?php echo html_escape($group['name']); ?> (<?php echo ucfirst($group['nature']); ?>)
                                        </option>
                                    <?php } ?>
                                </select>
                                <span class="text-danger"><?php echo form_error('account_group_id'); ?></span>
                            </div>
                            <div class="form-group">
                                <label>Ledger Type</label>
                                <select name="ledger_type" class="form-control">
                                    <?php
                                    $types = array('general' => 'General', 'cash' => 'Cash', 'bank' => 'Bank', 'student_fee' => 'Student Fee', 'transport_fee' => 'Transport Fee', 'fine' => 'Fine', 'vendor' => 'Vendor', 'purchase' => 'Purchase/Expense', 'salary' => 'Salary');
                                    foreach ($types as $key => $label) { ?>
                                        <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-xs-8">
                                    <div class="form-group">
                                        <label>Opening Balance</label>
                                        <input type="number" step="0.01" name="opening_balance" class="form-control" value="<?php echo set_value('opening_balance', '0.00'); ?>">
                                    </div>
                                </div>
                                <div class="col-xs-4">
                                    <div class="form-group">
                                        <label>Dr/Cr</label>
                                        <select name="opening_balance_type" class="form-control">
                                            <option value="dr">Dr</option>
                                            <option value="cr">Cr</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Bank Name</label>
                                <input type="text" name="bank_name" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Account Number</label>
                                <input type="text" name="account_number" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Contact / Vendor Phone</label>
                                <input type="text" name="contact_phone" class="form-control">
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-save"></i> Save Ledger</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-calendar"></i> Financial Year</h3>
                    </div>
                    <div class="box-body">
                        <?php if (!empty($financial_year)) { ?>
                            <b><?php echo html_escape($financial_year['year_name']); ?></b>
                            <span class="text-muted">
                                <?php echo date('d-m-Y', strtotime($financial_year['start_date'])); ?> to
                                <?php echo date('d-m-Y', strtotime($financial_year['end_date'])); ?>
                            </span>
                            <span class="label label-success"><?php echo html_escape($financial_year['status']); ?></span>
                        <?php } else { ?>
                            <span class="text-muted">Financial year will be created after migration.</span>
                        <?php } ?>
                    </div>
                </div>

                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list"></i> Ledger Master</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered table-hover example">
                            <thead>
                                <tr>
                                    <th>Ledger</th>
                                    <th>Group</th>
                                    <th>Nature</th>
                                    <th>Type</th>
                                    <th class="text-right">Opening</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ledgers as $ledger) { ?>
                                    <tr>
                                        <td>
                                            <?php echo html_escape($ledger['name']); ?>
                                            <?php if ($ledger['is_system']) { ?><span class="label label-default">System</span><?php } ?>
                                        </td>
                                        <td><?php echo html_escape($ledger['group_name']); ?></td>
                                        <td><?php echo ucfirst($ledger['nature']); ?></td>
                                        <td><?php echo html_escape($ledger['ledger_type']); ?></td>
                                        <td class="text-right">
                                            <?php echo account_master_money($ledger['opening_balance'], $currency_symbol); ?>
                                            <?php echo strtoupper($ledger['opening_balance_type']); ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-sitemap"></i> Account Groups</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Group</th>
                                    <th>Parent</th>
                                    <th>Nature</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($groups as $group) { ?>
                                    <tr>
                                        <td><?php echo html_escape($group['name']); ?></td>
                                        <td><?php echo html_escape($group['parent_name']); ?></td>
                                        <td><?php echo ucfirst($group['nature']); ?></td>
                                        <td><?php echo html_escape($group['group_type']); ?></td>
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
