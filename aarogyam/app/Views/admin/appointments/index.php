<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Appointments</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="mb-3">
      <?php foreach ([''=>'All','pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled'] as $k=>$v): ?>
        <a href="<?= site_url('admin/appointments'.($k?'?status='.$k:'')) ?>" class="pill" style="<?= $status==$k?'background:var(--saffron);color:#fff':'' ?>"><?= $v ?></a>
      <?php endforeach; ?>
    </div>
    <table class="classic">
      <thead><tr><th>#</th><th>Patient</th><th>Therapy</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Payment</th><th>Amount</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($items as $a): ?>
        <tr>
          <td>#<?= $a['id'] ?></td>
          <td><?= esc($a['user_name'] ?? $a['name']) ?><br><small><?= esc($a['email']) ?> · <?= esc($a['phone']) ?></small></td>
          <td><?= esc($a['service_title_en'] ?? '—') ?></td>
          <td><?= esc($a['doctor_name'] ?? '—') ?></td>
          <td><?= esc($a['appointment_date']) ?></td>
          <td><?= esc($a['appointment_time']) ?></td>
          <td><span class="badge <?= esc($a['status']) ?>"><?= esc($a['status']) ?></span></td>
          <td><span class="badge <?= esc($a['payment_status']) ?>"><?= esc($a['payment_status']) ?></span></td>
          <td>₹ <?= number_format((float)$a['amount'],0) ?></td>
          <td><a href="<?= site_url('admin/appointments/'.$a['id']) ?>" class="btn btn-sm btn-outline">View</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if(empty($items)): ?><tr><td colspan="10" class="text-center italic">No appointments.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div></section>
<?= $this->endSection() ?>
