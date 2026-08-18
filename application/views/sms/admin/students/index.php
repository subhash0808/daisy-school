<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h3 class="mb-0">Students</h3>
    <div class="text-muted">Add, edit, delete and manage student records</div>
  </div>
  <a class="btn btn-primary" href="<?php echo site_url('sms/students/create'); ?>">Add Student</a>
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
            <th>#</th>
            <th>Admission No</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($list)): ?>
            <tr><td colspan="6" class="text-muted">No students found.</td></tr>
          <?php else: ?>
            <?php foreach ($list as $i => $s): ?>
              <tr>
                <td><?php echo (int) ($i + 1); ?></td>
                <td class="fw-semibold"><?php echo html_escape($s['admission_no']); ?></td>
                <td><?php echo html_escape(trim(($s['first_name'] ?? '').' '.($s['last_name'] ?? ''))); ?></td>
                <td><?php echo html_escape($s['guardian_phone'] ?? ''); ?></td>
                <td>
                  <?php if ((int) ($s['is_active'] ?? 0) === 1): ?>
                    <span class="badge text-bg-success">Active</span>
                  <?php else: ?>
                    <span class="badge text-bg-secondary">Inactive</span>
                  <?php endif; ?>
                </td>
                <td class="text-end">
                  <a class="btn btn-outline-primary btn-sm" href="<?php echo site_url('sms/students/edit/'.(int)$s['id']); ?>">Edit</a>
                  <a class="btn btn-outline-danger btn-sm"
                     href="<?php echo site_url('sms/students/delete/'.(int)$s['id']); ?>"
                     onclick="return confirm('Delete this student?');">
                     Delete
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

