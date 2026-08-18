<?php
if (!function_exists('account_voucher_money')) {
    function account_voucher_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-calculator"></i> Account <small>Voucher Entry</small></h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Voucher Entry</li>
        </ol>
    </section>

    <section class="content">
        <?php echo $this->session->flashdata('account_msg'); ?>
        <?php if (!empty($error_message)) { ?>
            <div class="alert alert-danger"><?php echo html_escape($error_message); ?></div>
        <?php } ?>
        <?php if (!$installed) { ?>
            <div class="alert alert-warning">Accounting tables are not installed. Please run the migration script first.</div>
        <?php } ?>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-exchange"></i> New Voucher</h3>
            </div>
            <form method="post" action="<?php echo site_url('account/vouchers'); ?>" id="voucherForm">
                <?php echo $this->customlib->getCSRF(); ?>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label>Date</label><small class="req"> *</small>
                                <input type="date" name="voucher_date" class="form-control" value="<?php echo set_value('voucher_date', date('Y-m-d')); ?>">
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Voucher Type</label><small class="req"> *</small>
                                <select name="voucher_type" class="form-control">
                                    <?php foreach ($voucher_types as $key => $label) { ?>
                                        <option value="<?php echo $key; ?>"><?php echo html_escape($label); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label>Payment Mode</label>
                                <select name="payment_mode" class="form-control">
                                    <option value="">Select</option>
                                    <?php foreach ($payment_modes as $key => $label) { ?>
                                        <option value="<?php echo html_escape($key); ?>"><?php echo html_escape($label); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-6">
                            <div class="form-group">
                                <label>Reference No</label>
                                <input type="text" name="reference_no" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <div class="form-group">
                                <label>Narration</label>
                                <input type="text" name="narration" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered" id="voucherLines">
                            <thead>
                                <tr>
                                    <th style="width: 38%;">Ledger</th>
                                    <th style="width: 12%;">Dr/Cr</th>
                                    <th style="width: 18%;">Amount</th>
                                    <th>Narration</th>
                                    <th style="width: 42px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i < 2; $i++) { ?>
                                    <tr>
                                        <td>
                                            <select name="ledger_id[]" class="form-control">
                                                <option value="">Select Ledger</option>
                                                <?php foreach ($ledgers as $ledger) { ?>
                                                    <option value="<?php echo $ledger['id']; ?>"><?php echo html_escape($ledger['name'] . ' - ' . $ledger['group_name']); ?></option>
                                                <?php } ?>
                                            </select>
                                        </td>
                                        <td>
                                            <select name="dr_cr[]" class="form-control dc-select">
                                                <option value="dr" <?php echo $i == 0 ? 'selected="selected"' : ''; ?>>Dr</option>
                                                <option value="cr" <?php echo $i == 1 ? 'selected="selected"' : ''; ?>>Cr</option>
                                            </select>
                                        </td>
                                        <td><input type="number" step="0.01" name="amount[]" class="form-control amount-input" value=""></td>
                                        <td><input type="text" name="line_narration[]" class="form-control"></td>
                                        <td><button type="button" class="btn btn-default btn-sm remove-line"><i class="fa fa-remove"></i></button></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-right">Total</th>
                                    <th><span id="debitTotal">0.00</span> Dr / <span id="creditTotal">0.00</span> Cr</th>
                                    <th colspan="2"><button type="button" class="btn btn-default btn-sm" id="addLine"><i class="fa fa-plus"></i> Add Line</button></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-save"></i> Post Voucher</button>
                </div>
            </form>
        </div>

        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-list"></i> Posted Vouchers</h3>
            </div>
            <div class="box-body">
                <form method="get" action="<?php echo site_url('account/vouchers'); ?>">
                    <div class="row">
                        <div class="col-md-3"><input type="date" name="date_from" class="form-control" value="<?php echo html_escape($filters['date_from']); ?>"></div>
                        <div class="col-md-3"><input type="date" name="date_to" class="form-control" value="<?php echo html_escape($filters['date_to']); ?>"></div>
                        <div class="col-md-3">
                            <select name="voucher_type" class="form-control">
                                <option value="">All Voucher Types</option>
                                <?php foreach ($voucher_types as $key => $label) { ?>
                                    <option value="<?php echo $key; ?>" <?php echo $filters['voucher_type'] == $key ? 'selected="selected"' : ''; ?>><?php echo html_escape($label); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-3"><button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search"></i> Search</button></div>
                    </div>
                </form>
                <hr>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover example">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Voucher No</th>
                                <th>Type</th>
                                <th>Reference</th>
                                <th class="text-right">Debit</th>
                                    <th class="text-right">Credit</th>
                                    <th>Mode</th>
                                    <th>Status</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($vouchers as $voucher) { ?>
                                <tr>
                                    <td><?php echo date('d-m-Y', strtotime($voucher['voucher_date'])); ?></td>
                                    <td><?php echo html_escape($voucher['voucher_no']); ?></td>
                                    <td><?php echo ucwords(str_replace('_', ' ', $voucher['voucher_type'])); ?></td>
                                    <td><?php echo html_escape($voucher['reference_no']); ?></td>
                                    <td class="text-right"><?php echo account_voucher_money($voucher['debit'], $currency_symbol); ?></td>
                                    <td class="text-right"><?php echo account_voucher_money($voucher['credit'], $currency_symbol); ?></td>
                                    <td><?php echo html_escape($voucher['payment_mode']); ?></td>
                                    <td><?php echo $voucher['is_auto'] ? '<span class="label label-info">Auto</span>' : '<span class="label label-success">Manual</span>'; ?></td>
                                    <td class="text-right">
                                        <a class="btn btn-default btn-xs" target="_blank" href="<?php echo site_url('account/print_voucher/' . $voucher['id']); ?>" data-toggle="tooltip" title="Print Voucher">
                                            <i class="fa fa-print"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        function updateTotals() {
            var dr = 0;
            var cr = 0;
            $('#voucherLines tbody tr').each(function () {
                var amount = parseFloat($(this).find('.amount-input').val()) || 0;
                if ($(this).find('.dc-select').val() === 'dr') {
                    dr += amount;
                } else {
                    cr += amount;
                }
            });
            $('#debitTotal').text(dr.toFixed(2));
            $('#creditTotal').text(cr.toFixed(2));
        }

        $('#addLine').on('click', function () {
            var row = $('#voucherLines tbody tr:first').clone();
            row.find('input').val('');
            row.find('select').val('');
            row.find('.dc-select').val('dr');
            $('#voucherLines tbody').append(row);
            updateTotals();
        });

        $(document).on('click', '.remove-line', function () {
            if ($('#voucherLines tbody tr').length > 2) {
                $(this).closest('tr').remove();
                updateTotals();
            }
        });
        $(document).on('input change', '.amount-input, .dc-select', updateTotals);
    });
</script>
