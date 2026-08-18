<?php
  $inv = $invoice ?? [];
  $student_name = trim(($inv['first_name'] ?? '').' '.($inv['last_name'] ?? ''));
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h3 class="mb-0">Invoice <?php echo html_escape($inv['invoice_no'] ?? ''); ?></h3>
    <div class="text-muted"><?php echo html_escape($student_name); ?> (<?php echo html_escape($inv['admission_no'] ?? ''); ?>)</div>
  </div>
  <a class="btn btn-outline-secondary" href="<?php echo site_url('sms/fees'); ?>">Back</a>
</div>

<?php if (!empty($success)): ?>
  <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="row g-3">
  <div class="col-12 col-xl-7">
    <div class="card sms-card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div>
            <div class="text-muted small">Academic Year</div>
            <div class="fw-semibold"><?php echo html_escape($inv['academic_year'] ?? ''); ?></div>
          </div>
          <div>
            <div class="text-muted small">Status</div>
            <?php $st = $inv['status'] ?? 'Unpaid'; ?>
            <span class="badge <?php echo $st==='Paid'?'text-bg-success':($st==='PartiallyPaid'?'text-bg-warning':'text-bg-secondary'); ?>">
              <?php echo html_escape($st); ?>
            </span>
          </div>
        </div>

        <hr>

        <div class="table-responsive">
          <table class="table table-sm">
            <thead>
              <tr>
                <th>Fee Head</th>
                <th class="text-end">Amount</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (($inv['items'] ?? []) as $it): ?>
                <tr>
                  <td><?php echo html_escape($it['fee_head_name'] ?? ''); ?></td>
                  <td class="text-end"><?php echo number_format((float)($it['amount'] ?? 0), 2); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <th>Total</th>
                <th class="text-end"><?php echo number_format((float)($inv['total_amount'] ?? 0), 2); ?></th>
              </tr>
              <tr>
                <th>Paid</th>
                <th class="text-end"><?php echo number_format((float)($inv['paid_amount'] ?? 0), 2); ?></th>
              </tr>
              <tr>
                <th>Balance</th>
                <th class="text-end"><?php echo number_format((float)($inv['balance_amount'] ?? 0), 2); ?></th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

    <div class="card sms-card mt-3">
      <div class="card-body">
        <div class="fw-semibold mb-2">Payments</div>
        <div class="table-responsive">
          <table class="table table-sm align-middle">
            <thead>
              <tr>
                <th>Date</th>
                <th>Method</th>
                <th>Reference</th>
                <th class="text-end">Amount</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($inv['payments'])): ?>
                <tr><td colspan="4" class="text-muted">No payments yet.</td></tr>
              <?php else: ?>
                <?php foreach ($inv['payments'] as $p): ?>
                  <tr>
                    <td><?php echo html_escape($p['paid_on']); ?></td>
                    <td><?php echo html_escape($p['method']); ?></td>
                    <td><?php echo html_escape($p['reference_no'] ?: '-'); ?></td>
                    <td class="text-end"><?php echo number_format((float)$p['amount'], 2); ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-5">
    <div class="card sms-card">
      <div class="card-body">
        <div class="fw-semibold mb-2">Add Payment</div>
        <?php if ((float)($inv['balance_amount'] ?? 0) <= 0): ?>
          <div class="alert alert-success mb-0">Invoice is fully paid.</div>
        <?php else: ?>
          <form method="post" action="<?php echo site_url('sms/fees/invoices/pay/'.(int)$inv['id']); ?>">
            <div class="row g-2">
              <div class="col-12 col-md-6">
                <label class="form-label">Paid On</label>
                <input type="date" class="form-control" name="paid_on" required value="<?php echo date('Y-m-d'); ?>">
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Amount</label>
                <input class="form-control" name="amount" type="number" step="0.01" min="0" max="<?php echo (float)$inv['balance_amount']; ?>" required>
                <div class="form-text">Balance: <?php echo number_format((float)$inv['balance_amount'], 2); ?></div>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Method</label>
                <select class="form-select" name="method" required>
                  <option value="Cash">Cash</option>
                  <option value="Card">Card</option>
                  <option value="UPI">UPI</option>
                  <option value="BankTransfer">BankTransfer</option>
                  <option value="Cheque">Cheque</option>
                </select>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label">Reference (optional)</label>
                <input class="form-control" name="reference_no">
              </div>
            </div>
            <button class="btn btn-primary mt-3" type="submit">Save Payment</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

