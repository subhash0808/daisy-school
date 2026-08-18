<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h3 class="mb-0">Attendance</h3>
    <div class="text-muted">View daily attendance and mark new entries</div>
  </div>
  <a class="btn btn-primary" href="<?php echo site_url('sms/attendance/mark?date='.urlencode($date)); ?>">Mark Attendance</a>
</div>

<?php if (!empty($success)): ?>
  <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<form class="row g-2 mb-3" method="get" action="<?php echo site_url('sms/attendance'); ?>">
  <div class="col-auto">
    <input type="date" class="form-control" name="date" value="<?php echo html_escape($date); ?>">
  </div>
  <div class="col-auto">
    <button class="btn btn-outline-primary" type="submit">Load</button>
  </div>
</form>

<div class="card sms-card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>Student</th>
            <th>Class</th>
            <th>Status</th>
            <th>Remarks</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($list)): ?>
            <tr><td colspan="4" class="text-muted">No attendance marked for this date.</td></tr>
          <?php else: ?>
            <?php foreach ($list as $a): ?>
              <tr>
                <td><?php echo html_escape(trim(($a['first_name'] ?? '').' '.($a['last_name'] ?? ''))); ?>
                  <span class="text-muted">(<?php echo html_escape($a['admission_no'] ?? ''); ?>)</span>
                </td>
                <td><?php echo html_escape(($a['class_name'] ?? '').' '.$a['section_name']); ?></td>
                <td><span class="badge text-bg-light"><?php echo html_escape($a['status'] ?? ''); ?></span></td>
                <td class="text-muted"><?php echo html_escape($a['remarks'] ?? ''); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

