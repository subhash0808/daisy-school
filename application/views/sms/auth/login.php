<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card sms-card">
        <div class="card-body p-4">
          <h5 class="mb-1">Admin Login</h5>
          <p class="text-muted mb-4">Sign in to manage students, fees and attendance.</p>

          <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
          <?php endif; ?>
          <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
          <?php endif; ?>

          <form method="post" action="<?php echo site_url('sms/login'); ?>">
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input class="form-control" name="username" value="<?php echo html_escape(set_value('username')); ?>" autocomplete="username" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" name="password" autocomplete="current-password" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Login</button>
          </form>

          <div class="mt-3 small text-muted">
            First time? Run setup: <a href="<?php echo site_url('sms/setup'); ?>">Create default users</a>
          </div>
        </div>
      </div>
      <div class="text-center small text-muted mt-3">SMS v1 (Bootstrap + CodeIgniter)</div>
    </div>
  </div>
</div>

