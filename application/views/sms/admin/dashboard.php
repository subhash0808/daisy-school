<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h3 class="mb-0">Dashboard</h3>
    <div class="text-muted">Quick stats overview</div>
  </div>
</div>

<div class="row g-3">
  <div class="col-12 col-md-6 col-xl-3">
    <div class="card sms-card">
      <div class="card-body">
        <div class="text-muted">Total Students</div>
        <div class="fs-3 fw-semibold"><?php echo (int) ($stats['total_students'] ?? 0); ?></div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-6 col-xl-3">
    <div class="card sms-card">
      <div class="card-body">
        <div class="text-muted">Pending Invoices</div>
        <div class="fs-3 fw-semibold"><?php echo (int) ($stats['pending_invoices'] ?? 0); ?></div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-6 col-xl-3">
    <div class="card sms-card">
      <div class="card-body">
        <div class="text-muted">Today Collection</div>
        <div class="fs-3 fw-semibold"><?php echo number_format((float) ($stats['today_collection'] ?? 0), 2); ?></div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-6 col-xl-3">
    <div class="card sms-card">
      <div class="card-body">
        <div class="text-muted">Attendance Marked (Today)</div>
        <div class="fs-3 fw-semibold"><?php echo (int) ($stats['today_attendance_marked'] ?? 0); ?></div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-12 col-xl-6">
    <div class="card sms-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="fw-semibold">Students</div>
            <div class="text-muted small">Manage student records</div>
          </div>
          <a class="btn btn-outline-primary btn-sm" href="<?php echo site_url('sms/students'); ?>">Open</a>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-xl-6">
    <div class="card sms-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="fw-semibold">Fees</div>
            <div class="text-muted small">Create invoices and record payments</div>
          </div>
          <a class="btn btn-outline-primary btn-sm" href="<?php echo site_url('sms/fees'); ?>">Open</a>
        </div>
      </div>
    </div>
  </div>
</div>

