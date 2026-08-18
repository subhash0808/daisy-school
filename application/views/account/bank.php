<?php
if (!function_exists('account_bank_money')) {
    function account_bank_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-calculator"></i> Account <small>Bank Module</small></h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Bank Module</li>
        </ol>
    </section>

    <section class="content">
        <?php echo $this->session->flashdata('account_msg'); ?>
        <?php if (!empty($error_message)) { ?><div class="alert alert-danger"><?php echo html_escape($error_message); ?></div><?php } ?>
        <?php if (!$installed) { ?><div class="alert alert-warning">Accounting tables are not installed.</div><?php } ?>

        <div class="row">
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-bank"></i> Bank Deposit / Withdrawal / Transfer</h3>
                    </div>
                    <form method="post" action="<?php echo site_url('account/bank'); ?>">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <input type="hidden" name="action_type" value="transaction">
                        <div class="box-body">
                            <div class="form-group">
                                <label>Transaction Type</label>
                                <select name="transaction_type" id="bankTransactionType" class="form-control">
                                    <option value="deposit">Bank Deposit</option>
                                    <option value="withdrawal">Bank Withdrawal</option>
                                    <option value="transfer">Bank Transfer</option>
                                </select>
                            </div>
                            <div class="form-group single-bank">
                                <label>Bank Ledger</label>
                                <select name="bank_ledger_id" class="form-control">
                                    <option value="">Select Bank</option>
                                    <?php foreach ($bank_ledgers as $ledger) { ?>
                                        <option value="<?php echo $ledger['id']; ?>"><?php echo html_escape($ledger['name']); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="row transfer-bank" style="display:none;">
                                <div class="col-xs-6">
                                    <div class="form-group">
                                        <label>From Bank</label>
                                        <select name="from_bank_ledger_id" class="form-control">
                                            <option value="">Select</option>
                                            <?php foreach ($bank_ledgers as $ledger) { ?>
                                                <option value="<?php echo $ledger['id']; ?>"><?php echo html_escape($ledger['name']); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <div class="form-group">
                                        <label>To Bank</label>
                                        <select name="to_bank_ledger_id" class="form-control">
                                            <option value="">Select</option>
                                            <?php foreach ($bank_ledgers as $ledger) { ?>
                                                <option value="<?php echo $ledger['id']; ?>"><?php echo html_escape($ledger['name']); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-6">
                                    <div class="form-group">
                                        <label>Date</label>
                                        <input type="date" name="transaction_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <div class="form-group">
                                        <label>Amount</label>
                                        <input type="number" step="0.01" name="amount" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Reference / Cheque No</label>
                                <input type="text" name="reference_no" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Narration</label>
                                <textarea name="narration" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-save"></i> Post Bank Voucher</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-check-square-o"></i> Bank Reconciliation</h3>
                    </div>
                    <div class="box-body">
                        <form method="get" action="<?php echo site_url('account/bank'); ?>">
                            <div class="row">
                                <div class="col-md-3"><input type="date" name="date_from" class="form-control" value="<?php echo html_escape($filters['date_from']); ?>"></div>
                                <div class="col-md-3"><input type="date" name="date_to" class="form-control" value="<?php echo html_escape($filters['date_to']); ?>"></div>
                                <div class="col-md-4">
                                    <select name="ledger_id" class="form-control">
                                        <option value="">Select Bank</option>
                                        <?php foreach ($bank_ledgers as $ledger) { ?>
                                            <option value="<?php echo $ledger['id']; ?>" <?php echo $filters['ledger_id'] == $ledger['id'] ? 'selected="selected"' : ''; ?>><?php echo html_escape($ledger['name']); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-2"><button class="btn btn-primary btn-block"><i class="fa fa-search"></i></button></div>
                            </div>
                        </form>
                        <hr>
                        <form method="post" action="<?php echo site_url('account/bank'); ?>">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <input type="hidden" name="action_type" value="brs">
                            <input type="hidden" name="brs_ledger_id" value="<?php echo html_escape($filters['ledger_id']); ?>">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Voucher</th>
                                            <th>Dr/Cr</th>
                                            <th class="text-right">Amount</th>
                                            <th>Bank Date</th>
                                            <th>Ref</th>
                                            <th>Cleared</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($brs_rows as $row) { ?>
                                            <tr>
                                                <td><?php echo date('d-m-Y', strtotime($row['voucher_date'])); ?></td>
                                                <td><?php echo html_escape($row['voucher_no']); ?></td>
                                                <td><?php echo strtoupper($row['dr_cr']); ?></td>
                                                <td class="text-right"><?php echo account_bank_money($row['amount'], $currency_symbol); ?></td>
                                                <td>
                                                    <input type="hidden" name="line_id[]" value="<?php echo $row['line_id']; ?>">
                                                    <input type="hidden" name="ledger_id[]" value="<?php echo html_escape($filters['ledger_id']); ?>">
                                                    <input type="date" name="bank_date[]" class="form-control input-sm" value="<?php echo html_escape($row['bank_date']); ?>">
                                                </td>
                                                <td><input type="text" name="cheque_no[]" class="form-control input-sm" value="<?php echo html_escape($row['cheque_no']); ?>"></td>
                                                <td class="text-center">
                                                    <input type="hidden" name="remarks[]" value="<?php echo html_escape($row['remarks']); ?>">
                                                    <input type="checkbox" name="is_cleared[<?php echo $row['line_id']; ?>]" value="1" <?php echo $row['is_cleared'] ? 'checked="checked"' : ''; ?>>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php if (!empty($brs_rows)) { ?>
                                <button type="submit" class="btn btn-success pull-right"><i class="fa fa-check"></i> Save BRS</button>
                            <?php } ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        function toggleBankFields() {
            if ($('#bankTransactionType').val() === 'transfer') {
                $('.single-bank').hide();
                $('.transfer-bank').show();
            } else {
                $('.single-bank').show();
                $('.transfer-bank').hide();
            }
        }
        $('#bankTransactionType').on('change', toggleBankFields);
        toggleBankFields();
    });
</script>
