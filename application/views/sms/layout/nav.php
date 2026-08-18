<?php $u = $sms_user ?? null; ?>
<?php if (!empty($u)): ?>
<div class="container-fluid">
  <div class="row">
    <aside class="col-12 col-lg-2 p-3 sms-sidebar">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="text-white fw-semibold">SMS v1</div>
        <span class="badge text-bg-light"><?php echo html_escape($u['role_code'] ?? ''); ?></span>
      </div>

      <div class="text-white-50 small mb-3">
        Signed in as<br>
        <span class="text-white"><?php echo html_escape($u['full_name'] ?? ''); ?></span>
      </div>

      <?php $seg = $this->uri->segment(2) ?: ''; ?>
      <nav class="d-grid gap-2">
        <a class="<?php echo $seg==='dashboard'?'active':''; ?>" href="<?php echo site_url('sms/dashboard'); ?>">Dashboard</a>
        <a class="<?php echo $seg==='students'?'active':''; ?>" href="<?php echo site_url('sms/students'); ?>">Students</a>
        <a class="<?php echo $seg==='fees'?'active':''; ?>" href="<?php echo site_url('sms/fees'); ?>">Fees</a>
        <a class="<?php echo $seg==='attendance'?'active':''; ?>" href="<?php echo site_url('sms/attendance'); ?>">Attendance</a>
        <hr class="border-light opacity-25">
        <a href="<?php echo site_url('sms/logout'); ?>">Logout</a>
      </nav>
    </aside>

    <main class="col-12 col-lg-10 p-4">
<?php endif; ?>

