<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>My Invoices</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('dashboard/_sidebar') ?>
  <div>
    <?php if (empty($items)): ?>
      <div class="card"><p class="italic">No invoices yet.</p></div>
    <?php else: ?>
      <table class="classic">
        <thead><tr><th>Invoice #</th><th>Date</th><th>Amount</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach($items as $b): ?>
          <tr>
            <td><strong style="font-family:monospace"><?= esc($b['invoice_number']) ?></strong></td>
            <td><?= esc($b['issued_date']) ?></td>
            <td><?= money($b['total']) ?></td>
            <td><span class="badge <?= $b['status']==='paid'?'paid':'unpaid' ?>"><?= esc($b['status']) ?></span></td>
            <td>
              <a href="<?= site_url('bill/'.$b['id']) ?>" class="btn btn-sm btn-outline">View</a>
              <a href="<?= site_url('bill/'.$b['id'].'/print') ?>" target="_blank" class="btn btn-sm"><i class="fa-solid fa-print"></i> Print</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div></section>
<?= $this->endSection() ?>
