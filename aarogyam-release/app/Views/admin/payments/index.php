<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Payments · Accounting</h1>
  <p class="crumbs italic">All online payments received via Razorpay. No cash accepted.</p>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="stat-row">
      <div class="stat"><div class="n"><?= money($totals['today']) ?></div><div class="l">Today</div></div>
      <div class="stat"><div class="n"><?= money($totals['month']) ?></div><div class="l">This Month</div></div>
      <div class="stat"><div class="n"><?= money($totals['lifetime']) ?></div><div class="l">Lifetime</div></div>
      <div class="stat"><div class="n"><?= $totals['count'] ?></div><div class="l">Successful Txns</div></div>
    </div>
    <table class="classic">
      <thead><tr><th>#</th><th>Date</th><th>Patient</th><th>Appt</th><th>Amount</th><th>Method</th><th>Status</th><th>Razorpay IDs</th></tr></thead>
      <tbody>
      <?php foreach($items as $p): ?>
        <tr>
          <td>#<?= $p['id'] ?></td>
          <td><?= esc($p['created_at']) ?></td>
          <td><?= esc($p['patient_name'] ?? '—') ?></td>
          <td><?= esc($p['appointment_date'] ?? '—') ?> <?= esc($p['appointment_time'] ?? '') ?></td>
          <td><strong><?= money($p['amount']) ?></strong></td>
          <td><?= esc($p['method']) ?></td>
          <td><span class="badge <?= $p['status']==='success'?'paid':($p['status']==='failed'?'cancelled':'pending') ?>"><?= esc($p['status']) ?></span></td>
          <td><small>ord: <?= esc(substr($p['razorpay_order_id'] ?? '',0,18)) ?><br>pay: <?= esc(substr($p['razorpay_payment_id'] ?? '',0,18)) ?></small></td>
        </tr>
      <?php endforeach; ?>
      <?php if(empty($items)): ?><tr><td colspan="8" class="text-center italic">No payments recorded yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div></section>
<?= $this->endSection() ?>
