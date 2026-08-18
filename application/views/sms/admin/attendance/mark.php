<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h3 class="mb-0">Mark Attendance</h3>
    <div class="text-muted">Date: <?php echo html_escape($date); ?> • Year: <?php echo html_escape($academic_year); ?></div>
  </div>
  <a class="btn btn-outline-secondary" href="<?php echo site_url('sms/attendance?date='.urlencode($date)); ?>">Back</a>
</div>

<div class="card sms-card">
  <div class="card-body">
    <form method="post" action="<?php echo site_url('sms/attendance/mark?date='.urlencode($date).'&year='.urlencode($academic_year)); ?>">
      <div class="table-responsive">
        <table class="table table-sm align-middle">
          <thead>
            <tr>
              <th>Student</th>
              <th>Class</th>
              <th style="width:180px;">Status</th>
              <th>Remarks</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($students)): ?>
              <tr><td colspan="4" class="text-muted">No enrolled students found for this year.</td></tr>
            <?php else: ?>
              <?php foreach ($students as $i => $s): ?>
                <?php $ex = $existing_map[(int)$s['enrollment_id']] ?? null; ?>
                <?php $status = $ex['status'] ?? 'Present'; ?>
                <tr>
                  <td>
                    <?php echo html_escape(trim(($s['first_name'] ?? '').' '.($s['last_name'] ?? ''))); ?>
                    <span class="text-muted">(<?php echo html_escape($s['admission_no'] ?? ''); ?>)</span>
                    <input type="hidden" name="enrollment_id[]" value="<?php echo (int)$s['enrollment_id']; ?>">
                  </td>
                  <td><?php echo html_escape(($s['class_name'] ?? '').' '.$s['section_name']); ?></td>
                  <td>
                    <select class="form-select form-select-sm" name="status[]">
                      <option value="Present" <?php echo $status==='Present'?'selected':''; ?>>Present</option>
                      <option value="Absent" <?php echo $status==='Absent'?'selected':''; ?>>Absent</option>
                      <option value="Late" <?php echo $status==='Late'?'selected':''; ?>>Late</option>
                      <option value="HalfDay" <?php echo $status==='HalfDay'?'selected':''; ?>>Half Day</option>
                    </select>
                  </td>
                  <td>
                    <input class="form-control form-control-sm" name="remarks[]" value="<?php echo html_escape($ex['remarks'] ?? ''); ?>">
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if (!empty($students)): ?>
        <button class="btn btn-primary" type="submit">Save Attendance</button>
      <?php endif; ?>
    </form>
  </div>
</div>

