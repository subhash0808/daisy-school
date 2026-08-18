<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h3 class="mb-0">Create Invoice</h3>
    <div class="text-muted">Select student and add fee items</div>
  </div>
  <a class="btn btn-outline-secondary" href="<?php echo site_url('sms/fees'); ?>">Back</a>
</div>

<?php if (validation_errors()): ?>
  <div class="alert alert-danger"><?php echo validation_errors(); ?></div>
<?php endif; ?>

<div class="card sms-card">
  <div class="card-body">
    <form method="post" action="<?php echo site_url('sms/fees/invoices/create'); ?>">
      <div class="row g-3">
        <div class="col-12 col-lg-6">
          <label class="form-label">Student</label>
          <select class="form-select" name="student_id" required>
            <option value="">Select…</option>
            <?php $sid = (string) set_value('student_id'); ?>
            <?php foreach ($students as $s): ?>
              <option value="<?php echo (int)$s['id']; ?>" <?php echo $sid===(string)$s['id']?'selected':''; ?>>
                <?php echo html_escape($s['admission_no'].' - '.$s['first_name'].' '.$s['last_name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12 col-lg-3">
          <label class="form-label">Academic Year</label>
          <input class="form-control" name="academic_year" required placeholder="2025-2026"
                 value="<?php echo html_escape(set_value('academic_year', '2025-2026')); ?>">
        </div>
        <div class="col-12 col-lg-3">
          <label class="form-label">Issue Date</label>
          <input type="date" class="form-control" name="issue_date" required
                 value="<?php echo html_escape(set_value('issue_date', date('Y-m-d'))); ?>">
        </div>
        <div class="col-12 col-lg-3">
          <label class="form-label">Due Date (optional)</label>
          <input type="date" class="form-control" name="due_date"
                 value="<?php echo html_escape(set_value('due_date')); ?>">
        </div>
      </div>

      <hr class="my-4">

      <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="fw-semibold">Fee Items</div>
        <button class="btn btn-outline-primary btn-sm" type="button" id="addItemBtn">Add Item</button>
      </div>

      <div class="table-responsive">
        <table class="table table-sm align-middle" id="itemsTable">
          <thead>
            <tr>
              <th style="width:55%">Fee Head</th>
              <th style="width:25%">Amount</th>
              <th class="text-end" style="width:20%">Remove</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <select class="form-select" name="fee_head_id[]">
                  <option value="">Select…</option>
                  <?php foreach ($heads as $h): ?>
                    <option value="<?php echo (int)$h['id']; ?>"><?php echo html_escape($h['name']); ?></option>
                  <?php endforeach; ?>
                </select>
              </td>
              <td><input class="form-control" name="amount[]" type="number" step="0.01" min="0"></td>
              <td class="text-end"><button class="btn btn-outline-danger btn-sm" type="button" disabled>Remove</button></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-3">
        <button class="btn btn-primary" type="submit">Create Invoice</button>
      </div>
    </form>
  </div>
</div>

<script>
  (function () {
    const addBtn = document.getElementById('addItemBtn');
    const tbody = document.querySelector('#itemsTable tbody');
    addBtn.addEventListener('click', function () {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>
          <select class="form-select" name="fee_head_id[]">
            <option value="">Select…</option>
            <?php foreach ($heads as $h): ?>
              <option value="<?php echo (int)$h['id']; ?>"><?php echo html_escape($h['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </td>
        <td><input class="form-control" name="amount[]" type="number" step="0.01" min="0"></td>
        <td class="text-end"><button class="btn btn-outline-danger btn-sm" type="button">Remove</button></td>
      `;
      tbody.appendChild(tr);
      tr.querySelector('button').addEventListener('click', function () { tr.remove(); });
    });
  })();
</script>

