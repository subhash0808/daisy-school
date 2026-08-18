<?php
if (!function_exists('account_purchase_money')) {
    function account_purchase_money($amount, $currency_symbol)
    {
        return $currency_symbol . ' ' . number_format((float) $amount, 2, '.', '');
    }
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-calculator"></i> Account <small>Purchase & Vendor</small></h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Purchase & Vendor</li>
        </ol>
    </section>

    <section class="content">
        <?php echo $this->session->flashdata('account_msg'); ?>
        <?php if (!$installed) { ?><div class="alert alert-warning">Accounting tables are not installed.</div><?php } ?>

        <div class="row">
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-user-plus"></i> Vendor Master</h3></div>
                    <form method="post" action="<?php echo site_url('account/purchase'); ?>">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <input type="hidden" name="action_type" value="vendor">
                        <div class="box-body">
                            <div class="form-group">
                                <label>Vendor Name</label><small class="req"> *</small>
                                <input type="text" name="vendor_name" class="form-control">
                            </div>
                            <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
                            <div class="form-group"><label>Email</label><input type="text" name="email" class="form-control"></div>
                            <div class="form-group"><label>GST No</label><input type="text" name="gst_no" class="form-control"></div>
                            <div class="form-group"><label>Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
                        </div>
                        <div class="box-footer"><button class="btn btn-primary pull-right"><i class="fa fa-save"></i> Save Vendor</button></div>
                    </form>
                </div>

                <div class="box box-default">
                    <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-list"></i> Vendors</h3></div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead><tr><th>Vendor</th><th>Phone</th><th>Ledger</th></tr></thead>
                            <tbody>
                                <?php foreach ($vendors as $vendor) { ?>
                                    <tr>
                                        <td><?php echo html_escape($vendor['vendor_name']); ?></td>
                                        <td><?php echo html_escape($vendor['phone']); ?></td>
                                        <td><?php echo html_escape($vendor['ledger_name']); ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="box box-primary">
                    <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-shopping-cart"></i> Purchase Bill</h3></div>
                    <form method="post" action="<?php echo site_url('account/purchase'); ?>" id="purchaseForm">
                        <?php echo $this->customlib->getCSRF(); ?>
                        <input type="hidden" name="action_type" value="bill">
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Vendor</label>
                                        <select name="vendor_id" class="form-control">
                                            <option value="">Select Vendor</option>
                                            <?php foreach ($vendors as $vendor) { ?>
                                                <option value="<?php echo $vendor['id']; ?>"><?php echo html_escape($vendor['vendor_name']); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Expense Ledger</label>
                                        <select name="expense_ledger_id" class="form-control">
                                            <option value="">Default Purchase Expense</option>
                                            <?php foreach ($expense_ledgers as $ledger) { ?>
                                                <option value="<?php echo $ledger['id']; ?>"><?php echo html_escape($ledger['name']); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2"><div class="form-group"><label>Bill No</label><input type="text" name="bill_no" class="form-control"></div></div>
                                <div class="col-md-2"><div class="form-group"><label>Bill Date</label><input type="date" name="bill_date" class="form-control" value="<?php echo date('Y-m-d'); ?>"></div></div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered" id="purchaseItems">
                                    <thead><tr><th>Item / Expense</th><th style="width:120px;">Qty</th><th style="width:150px;">Rate</th><th style="width:42px;"></th></tr></thead>
                                    <tbody>
                                        <tr>
                                            <td><input type="text" name="item_name[]" class="form-control" value="Stationery / Expense"></td>
                                            <td><input type="number" step="0.01" name="quantity[]" class="form-control" value="1"></td>
                                            <td><input type="number" step="0.01" name="rate[]" class="form-control"></td>
                                            <td><button type="button" class="btn btn-default btn-sm remove-purchase-line"><i class="fa fa-remove"></i></button></td>
                                        </tr>
                                    </tbody>
                                    <tfoot><tr><th colspan="4"><button type="button" id="addPurchaseLine" class="btn btn-default btn-sm"><i class="fa fa-plus"></i> Add Item</button></th></tr></tfoot>
                                </table>
                            </div>

                            <div class="row">
                                <div class="col-md-3"><div class="form-group"><label>Discount</label><input type="number" step="0.01" name="discount" class="form-control" value="0"></div></div>
                                <div class="col-md-3"><div class="form-group"><label>Tax</label><input type="number" step="0.01" name="tax" class="form-control" value="0"></div></div>
                                <div class="col-md-3"><div class="form-group"><label>Due Date</label><input type="date" name="due_date" class="form-control"></div></div>
                                <div class="col-md-3"><div class="form-group"><label>Narration</label><input type="text" name="narration" class="form-control"></div></div>
                            </div>
                        </div>
                        <div class="box-footer"><button class="btn btn-primary pull-right"><i class="fa fa-save"></i> Post Purchase Bill</button></div>
                    </form>
                </div>

                <div class="box box-info">
                    <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-list"></i> Purchase Bills</h3></div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered table-hover example">
                            <thead><tr><th>Date</th><th>Bill No</th><th>Vendor</th><th>Expense</th><th class="text-right">Total</th><th>Status</th><th>Payment</th></tr></thead>
                            <tbody>
                                <?php foreach ($purchase_bills as $bill) { ?>
                                    <tr>
                                        <td><?php echo date('d-m-Y', strtotime($bill['bill_date'])); ?></td>
                                        <td><?php echo html_escape($bill['bill_no']); ?></td>
                                        <td><?php echo html_escape($bill['vendor_name']); ?></td>
                                        <td><?php echo html_escape($bill['expense_name']); ?></td>
                                        <td class="text-right"><?php echo account_purchase_money($bill['total'], $currency_symbol); ?></td>
                                        <td><?php echo $bill['status'] == 'paid' ? '<span class="label label-success">Paid</span>' : '<span class="label label-warning">Posted</span>'; ?></td>
                                        <td>
                                            <?php if ($bill['status'] != 'paid') { ?>
                                                <form method="post" action="<?php echo site_url('account/purchase'); ?>" class="form-inline">
                                                    <?php echo $this->customlib->getCSRF(); ?>
                                                    <input type="hidden" name="action_type" value="payment">
                                                    <input type="hidden" name="bill_id" value="<?php echo $bill['id']; ?>">
                                                    <input type="hidden" name="amount" value="<?php echo $bill['total']; ?>">
                                                    <input type="hidden" name="payment_date" value="<?php echo date('Y-m-d'); ?>">
                                                    <select name="pay_ledger_id" class="form-control input-sm">
                                                        <?php foreach ($pay_ledgers as $ledger) { ?>
                                                            <option value="<?php echo $ledger['id']; ?>"><?php echo html_escape($ledger['name']); ?></option>
                                                        <?php } ?>
                                                    </select>
                                                    <button class="btn btn-success btn-xs"><i class="fa fa-money"></i> Pay</button>
                                                </form>
                                            <?php } ?>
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
    $(document).ready(function () {
        $('#addPurchaseLine').on('click', function () {
            var row = $('#purchaseItems tbody tr:first').clone();
            row.find('input').val('');
            row.find('input[name="quantity[]"]').val('1');
            $('#purchaseItems tbody').append(row);
        });
        $(document).on('click', '.remove-purchase-line', function () {
            if ($('#purchaseItems tbody tr').length > 1) {
                $(this).closest('tr').remove();
            }
        });
    });
</script>
