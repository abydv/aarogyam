<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Invoice <?= esc($bill['invoice_number']) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="mb-3 no-print" style="display:flex;gap:8px;flex-wrap:wrap">
      <a href="<?= site_url('admin/bills/edit/'.$bill['id']) ?>" class="btn btn-sm">Edit</a>
      <a href="<?= site_url('bill/'.$bill['id'].'/print') ?>" target="_blank" class="btn btn-sm btn-outline"><i class="fa-solid fa-print"></i> Print</a>
      <?php if ($bill['status'] !== 'paid'): ?>
        <form method="post" action="<?= site_url('admin/bills/mark-paid/'.$bill['id']) ?>" style="display:inline-flex;gap:6px;align-items:center">
          <input name="payment_method" placeholder="Method (cash/bank/upi)" class="form-control" style="width:180px">
          <input name="payment_ref" placeholder="Reference #" class="form-control" style="width:180px">
          <button class="btn btn-sm btn-forest">Mark Paid</button>
        </form>
      <?php endif; ?>
    </div>
    <?= $this->include('bill/_body') ?>
  </div>
</div></section>
<?= $this->endSection() ?>
