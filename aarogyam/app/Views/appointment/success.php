<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Booking Confirmed</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section class="pad">
  <div class="container" style="max-width:720px">
    <div class="card">
      <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
      <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
      <h2 style="text-align:center;color:var(--forest-dark)"><i class="fa-solid fa-circle-check"></i> Namaste, <?= esc($appointment['name']) ?></h2>
      <p class="text-center italic">Your appointment request has been received. Please complete payment to confirm.</p>
      <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
      <table style="width:100%">
        <tr><td><strong>Booking ID:</strong></td><td>#<?= (int)$appointment['id'] ?></td></tr>
        <tr><td><strong>Therapy:</strong></td><td><?= esc(tr_field($service,'title')) ?></td></tr>
        <tr><td><strong>Date:</strong></td><td><?= esc($appointment['appointment_date']) ?></td></tr>
        <tr><td><strong>Time:</strong></td><td><?= esc($appointment['appointment_time']) ?></td></tr>
        <tr><td><strong>Amount:</strong></td><td class="price">₹ <?= number_format((float)$appointment['amount'],0) ?></td></tr>
        <tr><td><strong>Status:</strong></td><td><span class="badge <?= esc($appointment['status']) ?>"><?= esc($appointment['status']) ?></span></td></tr>
        <tr><td><strong>Payment:</strong></td><td><span class="badge <?= esc($appointment['payment_status']) ?>"><?= esc($appointment['payment_status']) ?></span></td></tr>
      </table>
      <div id="payStatus"></div>
      <?php if ($appointment['payment_status'] !== 'paid'): ?>
        <button class="btn btn-block mt-3" onclick="launchRazorpay(<?= (int)$appointment['id'] ?>)"><i class="fa-solid fa-lock"></i> <?= esc(lang('App.form.pay')) ?> — ₹ <?= number_format((float)$appointment['amount'],0) ?></button>
        <p class="text-center italic mt-2" style="font-size:.85rem">Secure payment powered by Razorpay</p>
      <?php else: ?>
        <div class="flash success mt-3">Payment received. See you soon!</div>
      <?php endif; ?>
      <a href="<?= site_url('dashboard/appointments') ?>" class="btn btn-outline btn-block mt-2">Go to My Appointments</a>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
  window.PAY_CREATE_URL = '<?= site_url('payment/create') ?>';
  window.PAY_VERIFY_URL = '<?= site_url('payment/verify') ?>';
</script>
<?= $this->endSection() ?>
