<?php
  $s = $student ?? [];
  $mode = $mode ?? 'create';
  $action = $mode === 'edit'
    ? site_url('sms/students/edit/'.(int)($s['id'] ?? 0))
    : site_url('sms/students/create');
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h3 class="mb-0"><?php echo $mode === 'edit' ? 'Edit Student' : 'Add Student'; ?></h3>
    <div class="text-muted">Student profile details</div>
  </div>
  <a class="btn btn-outline-secondary" href="<?php echo site_url('sms/students'); ?>">Back</a>
</div>

<?php if (validation_errors()): ?>
  <div class="alert alert-danger"><?php echo validation_errors(); ?></div>
<?php endif; ?>

<div class="card sms-card">
  <div class="card-body">
    <form method="post" action="<?php echo $action; ?>">
      <div class="row g-3">
        <div class="col-12 col-md-4">
          <label class="form-label">Admission No</label>
          <input class="form-control" name="admission_no" required
                 value="<?php echo html_escape(set_value('admission_no', $s['admission_no'] ?? '')); ?>">
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label">Roll No</label>
          <input class="form-control" name="roll_no"
                 value="<?php echo html_escape(set_value('roll_no', $s['roll_no'] ?? '')); ?>">
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label">Status</label>
          <select class="form-select" name="is_active" required>
            <?php $active = (string) set_value('is_active', isset($s['is_active']) ? (string)$s['is_active'] : '1'); ?>
            <option value="1" <?php echo $active==='1'?'selected':''; ?>>Active</option>
            <option value="0" <?php echo $active==='0'?'selected':''; ?>>Inactive</option>
          </select>
        </div>

        <div class="col-12 col-md-6">
          <label class="form-label">First Name</label>
          <input class="form-control" name="first_name" required
                 value="<?php echo html_escape(set_value('first_name', $s['first_name'] ?? '')); ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label">Last Name</label>
          <input class="form-control" name="last_name"
                 value="<?php echo html_escape(set_value('last_name', $s['last_name'] ?? '')); ?>">
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label">Gender</label>
          <?php $g = (string) set_value('gender', $s['gender'] ?? ''); ?>
          <select class="form-select" name="gender">
            <option value="">--</option>
            <option value="Male" <?php echo $g==='Male'?'selected':''; ?>>Male</option>
            <option value="Female" <?php echo $g==='Female'?'selected':''; ?>>Female</option>
            <option value="Other" <?php echo $g==='Other'?'selected':''; ?>>Other</option>
          </select>
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label">DOB</label>
          <input type="date" class="form-control" name="dob"
                 value="<?php echo html_escape(set_value('dob', $s['dob'] ?? '')); ?>">
        </div>
        <div class="col-12 col-md-4">
          <label class="form-label">Guardian Phone</label>
          <input class="form-control" name="guardian_phone"
                 value="<?php echo html_escape(set_value('guardian_phone', $s['guardian_phone'] ?? '')); ?>">
        </div>

        <div class="col-12 col-md-6">
          <label class="form-label">Guardian Name</label>
          <input class="form-control" name="guardian_name"
                 value="<?php echo html_escape(set_value('guardian_name', $s['guardian_name'] ?? '')); ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label">Address</label>
          <input class="form-control" name="address"
                 value="<?php echo html_escape(set_value('address', $s['address'] ?? '')); ?>">
        </div>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit"><?php echo $mode === 'edit' ? 'Save Changes' : 'Create Student'; ?></button>
        <a class="btn btn-outline-secondary" href="<?php echo site_url('sms/students'); ?>">Cancel</a>
      </div>
    </form>
  </div>
</div>

