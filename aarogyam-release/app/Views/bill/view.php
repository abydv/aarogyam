<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Invoice <?= esc($bill['invoice_number']) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section class="pad">
  <div class="container">
    <div class="text-center mb-3 no-print">
      <a href="<?= site_url('bill/'.$bill['id'].'/print') ?>" class="btn" target="_blank"><i class="fa-solid fa-print"></i> Print / Save as PDF</a>
      <a href="<?= site_url('dashboard/bills') ?>" class="btn btn-outline">All my invoices</a>
    </div>
    <?= $this->include('bill/_body') ?>
  </div>
</section>
<?= $this->endSection() ?>
