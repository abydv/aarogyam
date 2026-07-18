<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1><?= esc(lang('App.dashboard.upcoming')) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('dashboard/_sidebar') ?>
  <div>
    <table class="classic">
      <thead><tr><th>Date</th><th>Time</th><th>Therapy</th><th>Doctor</th><th>Status</th><th>Payment</th><th>Amount</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($items as $a): ?>
        <tr>
          <td><?= esc($a['appointment_date']) ?></td>
          <td><?= esc($a['appointment_time']) ?></td>
          <td><?= esc(tr_field($a,'service_title')) ?></td>
          <td><?= esc($a['doctor_name'] ?? '—') ?></td>
          <td><span class="badge <?= esc($a['status']) ?>"><?= esc($a['status']) ?></span></td>
          <td><span class="badge <?= esc($a['payment_status']) ?>"><?= esc($a['payment_status']) ?></span></td>
          <td>₹ <?= number_format((float)$a['amount'],0) ?></td>
          <td>
            <a href="<?= site_url('appointment/success/'.$a['id']) ?>" class="btn btn-sm btn-outline">View</a>
            <?php if($a['status']==='pending'||$a['status']==='confirmed'): ?>
              <a href="<?= site_url('appointment/cancel/'.$a['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this appointment?')">Cancel</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if(empty($items)): ?><tr><td colspan="8" class="text-center italic">No appointments yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div></section>
<?= $this->endSection() ?>
