<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h3 class="mb-0">Fees</h3>
    <div class="text-muted">Invoices and payments</div>
  </div>
  <a class="btn btn-primary" href="<?php echo site_url('sms/fees/invoices/create'); ?>">Create Invoice</a>
</div>

<?php if (!empty($success)): ?>
  <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card sms-card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>Invoice</th>
            <th>Student</th>
            <th>Year</th>
            <th>Issue</th>
            <th>Due</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($invoices)): ?>
            <tr><td colspan="7" class="text-muted">No invoices created yet.</td></tr>
          <?php else: ?>
            <?php foreach ($invoices as $inv): ?>
              <tr>
                <td class="fw-semibold"><?php echo html_escape($inv['invoice_no']); ?></td>
                <td><?php echo html_escape(trim(($inv['first_name'] ?? '').' '.($inv['last_name'] ?? ''))); ?> <span class="text-muted">(<?php echo html_escape($inv['admission_no']); ?>)</span></td>
                <td><?php echo html_escape($inv['academic_year']); ?></td>
                <td><?php echo html_escape($inv['issue_date']); ?></td>
                <td><?php echo html_escape($inv['due_date'] ?: '-'); ?></td>
                <td>
                  <?php $st = $inv['status'] ?? 'Unpaid'; ?>
                  <span class="badge <?php echo $st==='Paid'?'text-bg-success':($st==='PartiallyPaid'?'text-bg-warning':'text-bg-secondary'); ?>">
                    <?php echo html_escape($st); ?>
                  </span>
                </td>
                <td class="text-end">
                  <a class="btn btn-outline-primary btn-sm" href="<?php echo site_url('sms/fees/invoices/view/'.(int)$inv['id']); ?>">View</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

