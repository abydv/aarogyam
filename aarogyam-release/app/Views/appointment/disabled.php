<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container"><h1>Booking Temporarily Closed</h1>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
  </div>
</section>
<section class="pad">
  <div class="container narrow" style="text-align:center">
    <div class="card">
      <p>Online appointment booking is currently disabled. Please call us to schedule your visit:</p>
      <h3 style="color:var(--maroon)"><?= esc(setting('contact.phone')) ?></h3>
      <p class="italic"><?= esc(setting('contact.email')) ?></p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
