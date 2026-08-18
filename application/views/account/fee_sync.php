<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-calculator"></i> Account <small>Fee Accounting Sync</small></h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo base_url(); ?>admin/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active">Fee Accounting Sync</li>
        </ol>
    </section>

    <section class="content">
        <?php echo $this->session->flashdata('account_msg'); ?>
        <?php if (!$installed) { ?><div class="alert alert-warning">Accounting tables are not installed.</div><?php } ?>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-refresh"></i> Existing Fee Receipt Sync</h3>
            </div>
            <div class="box-body">
                <p class="text-muted">
                    This utility posts accounting receipt vouchers for older fee collections. Duplicate receipts are skipped using source reference, so it is safe to run in batches.
                </p>
                <form method="post" action="<?php echo site_url('account/fee_sync'); ?>" class="form-inline">
                    <?php echo $this->customlib->getCSRF(); ?>
                    <div class="form-group">
                        <label>Batch Limit</label>
                        <input type="number" name="limit" class="form-control" value="500" min="1" max="5000">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-refresh"></i> Sync Existing Fee Vouchers</button>
                </form>
            </div>
        </div>
    </section>
</div>
