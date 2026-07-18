<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Bills &amp; Invoices</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="mb-3">
      <?php foreach ([''=>'All','unpaid'=>'Unpaid','paid'=>'Paid','cancelled'=>'Cancelled'] as $k=>$v): ?>
        <a href="<?= site_url('admin/bills'.($k?'?status='.$k:'')) ?>" class="pill" style="<?= $status==$k?'background:var(--saffron);color:#fff':'' ?>"><?= $v ?></a>
      <?php endforeach; ?>
    </div>
    <table class="classic">
      <thead><tr><th>Invoice #</th><th>Date</th><th>Patient</th><th>Appt</th><th>Total</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach($items as $b): ?>
        <tr>
          <td><strong style="font-family:monospace"><?= esc($b['invoice_number']) ?></strong></td>
          <td><?= esc($b['issued_date']) ?></td>
          <td><?= esc($b['patient'] ?? $b['bill_to_name']) ?></td>
          <td><?= esc($b['appointment_date']) ?> <?= esc($b['appointment_time'] ?? '') ?></td>
          <td><?= money($b['total']) ?></td>
          <td><span class="badge <?= $b['status']==='paid'?'paid':($b['status']==='cancelled'?'cancelled':'unpaid') ?>"><?= esc($b['status']) ?></span></td>
          <td>
            <a href="<?= site_url('admin/bills/'.$b['id']) ?>" class="btn btn-sm btn-outline">View</a>
            <a href="<?= site_url('admin/bills/edit/'.$b['id']) ?>" class="btn btn-sm">Edit</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if(empty($items)): ?><tr><td colspan="7" class="text-center italic">No bills yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div></section>
<?= $this->endSection() ?>
