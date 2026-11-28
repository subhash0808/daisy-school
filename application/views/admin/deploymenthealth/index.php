<div class="content-wrapper">
    <section class="content-header"><h1>Deployment Health</h1></section>
    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Exam Upgrade Check</h3>
                <a class="btn btn-default btn-sm pull-right" href="<?php echo site_url('admin/deploymenthealth'); ?>"><i class="fa fa-refresh"></i> Run Again</a>
            </div>
            <div class="box-body">
                <p class="text-muted">Read-only check of this school's configured database and deployed exam files. It does not run migrations or change data.</p>
                <?php if ($page_error !== '') { ?><div class="alert alert-danger"><?php echo html_escape($page_error); ?></div><?php } ?>
                <?php if ($report !== null) { ?>
                    <p><strong>Database:</strong> <?php echo html_escape($report['database']); ?> &nbsp; <strong>Contract:</strong> <?php echo html_escape($report['release']); ?></p>
                    <div class="alert <?php echo $report['status'] === 'FAIL' ? 'alert-danger' : ($report['status'] === 'WARN' ? 'alert-warning' : 'alert-success'); ?>">
                        <strong><?php echo html_escape($report['status']); ?></strong> &nbsp;
                        <?php echo (int) $report['summary']['FAIL']; ?> failures, <?php echo (int) $report['summary']['WARN']; ?> warnings
                    </div>
                    <?php if (empty($report['findings'])) { ?><p>No missing schema, file, migration or data-integrity items found.</p><?php } ?>
                    <?php if (!empty($report['findings'])) { ?><div class="table-responsive"><table class="table table-striped table-bordered">
                        <thead><tr><th>Status</th><th>Type</th><th>Item</th><th>Details</th></tr></thead>
                        <tbody><?php foreach ($report['findings'] as $finding) { ?><tr>
                            <td><span class="label <?php echo $finding['status'] === 'FAIL' ? 'label-danger' : 'label-warning'; ?>"><?php echo html_escape($finding['status']); ?></span></td>
                            <td><?php echo html_escape($finding['kind']); ?></td>
                            <td><?php echo html_escape($finding['item']); ?></td>
                            <td><?php echo html_escape($finding['detail']); ?></td>
                        </tr><?php } ?></tbody>
                    </table></div><?php } ?>
                    <?php if ($report['status'] !== 'PASS') { ?><p class="text-muted">Back up and review these findings before deploying an exam upgrade. No repair is performed here.</p><?php } ?>
                <?php } ?>
            </div>
        </div>
    </section>
</div>
