<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Appointment #<?= (int)$appt['id'] ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="card mb-3">
      <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
      <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
      <h3>Details</h3>
      <table style="width:100%">
        <tr><td><strong>Patient:</strong></td><td><?= esc($appt['user_name'] ?? $appt['name']) ?></td></tr>
        <tr><td><strong>Email:</strong></td><td><?= esc($appt['email']) ?></td></tr>
        <tr><td><strong>Phone:</strong></td><td><?= esc($appt['phone']) ?></td></tr>
        <tr><td><strong>Therapy:</strong></td><td><?= esc($appt['service_title'] ?? '—') ?></td></tr>
        <tr><td><strong>Doctor:</strong></td><td><?= esc($appt['doctor_name'] ?? '—') ?></td></tr>
        <tr><td><strong>Date &amp; Time:</strong></td><td><?= esc($appt['appointment_date']) ?> · <?= esc($appt['appointment_time']) ?></td></tr>
        <tr><td><strong>Notes:</strong></td><td><?= nl2br(esc($appt['notes'] ?? '')) ?></td></tr>
        <tr><td><strong>Status:</strong></td><td><span class="badge <?= esc($appt['status']) ?>"><?= esc($appt['status']) ?></span></td></tr>
        <tr><td><strong>Payment:</strong></td><td><span class="badge <?= esc($appt['payment_status']) ?>"><?= esc($appt['payment_status']) ?></span> — ₹ <?= number_format((float)$appt['amount'],0) ?></td></tr>
        <?php if($appt['razorpay_payment_id']): ?>
        <tr><td><strong>Payment ID:</strong></td><td><?= esc($appt['razorpay_payment_id']) ?></td></tr>
        <?php endif; ?>
      </table>
    </div>

    <div class="card mb-3">
      <h4>Update Status</h4>
      <form method="post" action="<?= site_url('admin/appointments/status/'.$appt['id']) ?>" style="display:flex;gap:10px;flex-wrap:wrap">
        <select name="status" class="form-control" style="max-width:220px">
          <?php foreach(['pending','confirmed','completed','cancelled'] as $st): ?>
            <option value="<?= $st ?>" <?= $appt['status']==$st?'selected':'' ?>><?= ucfirst($st) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-sm">Update</button>
      </form>
    </div>

    <div class="card">
      <h4>Add Treatment Record</h4>
      <form method="post" action="<?= site_url('admin/appointments/history/'.$appt['id']) ?>">
        <div class="form-row">
          <div class="form-group"><label>Visit Date</label><input type="date" name="visit_date" class="form-control" value="<?= $appt['appointment_date'] ?>"></div>
          <div class="form-group"><label>Vaidya</label>
            <select name="doctor_id" class="form-control">
              <?php foreach($doctors as $d): ?><option value="<?= $d['id'] ?>" <?= $appt['doctor_id']==$d['id']?'selected':'' ?>><?= esc($d['name']) ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group"><label>Diagnosis</label><textarea name="diagnosis" class="form-control" required></textarea></div>
        <div class="form-group"><label>Prescription</label><textarea name="prescription" class="form-control" placeholder="Medicines, dosages, therapies…"></textarea></div>
        <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control"></textarea></div>
        <button class="btn">Save Treatment Record &amp; Mark Completed</button>
      </form>
    </div>

    <?php if($history): ?>
      <h4 class="mt-4">Past Records</h4>
      <?php foreach($history as $h): ?>
        <div class="card mb-3">
          <p class="meta"><?= esc($h['visit_date']) ?></p>
          <p><strong>Diagnosis:</strong> <?= esc($h['diagnosis']) ?></p>
          <p><strong>Prescription:</strong><br><?= nl2br(esc($h['prescription'] ?? '')) ?></p>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div></section>
<?= $this->endSection() ?>
