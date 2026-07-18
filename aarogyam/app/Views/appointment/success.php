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
      <p class="text-center italic">Your booking is received. Please complete payment to confirm.</p>
      <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>

      <table style="width:100%">
        <tr><td><strong>Booking ID:</strong></td><td>#<?= (int)$appointment['id'] ?></td></tr>
        <tr><td><strong>Date &amp; Time:</strong></td><td><?= esc($appointment['appointment_date']) ?> · <?= esc($appointment['appointment_time']) ?></td></tr>
        <tr><td colspan="2"><strong>Therapies:</strong>
          <ul style="margin:6px 0 0 0">
            <?php foreach ($services as $sv): ?><li><?= esc(tr_field($sv,'title')) ?> — <?= money($sv['price']) ?></li><?php endforeach; ?>
          </ul>
        </td></tr>
        <?php if ($appointment['discount'] > 0): ?>
          <tr><td><strong>Subtotal:</strong></td><td><?= money($appointment['subtotal']) ?></td></tr>
          <tr><td><strong>Discount (<?= esc($appointment['coupon_code']) ?>):</strong></td><td style="color:var(--forest-dark)">- <?= money($appointment['discount']) ?></td></tr>
        <?php endif; ?>
        <tr><td><strong>Total Amount:</strong></td><td class="price"><?= money($appointment['amount']) ?></td></tr>
        <tr><td><strong>Status:</strong></td><td><span class="badge <?= esc($appointment['status']) ?>"><?= esc($appointment['status']) ?></span></td></tr>
        <tr><td><strong>Payment:</strong></td><td><span class="badge <?= esc($appointment['payment_status']) ?>"><?= esc($appointment['payment_status']) ?></span></td></tr>
      </table>

      <div id="payStatus"></div>
      <?php if ($require_payment && $appointment['payment_status'] !== 'paid'): ?>
        <button class="btn btn-block mt-3" onclick="launchRazorpay(<?= (int)$appointment['id'] ?>)">
          <i class="fa-solid fa-lock"></i> <?= esc(lang('App.form.pay')) ?> — <?= money($appointment['amount']) ?>
        </button>
        <p class="text-center italic mt-2" style="font-size:.85rem">Secure payment via Razorpay · UPI, Cards, Netbanking, Wallets</p>
      <?php elseif (!$require_payment): ?>
        <div class="flash mt-3">Please arrive 10 minutes early. Payment will be collected at the centre.</div>
      <?php else: ?>
        <div class="flash success mt-3">✓ Payment received. Your appointment is confirmed.</div>
      <?php endif; ?>

      <?php if ($terms): ?>
        <div class="mt-3" style="font-size:.85rem;color:var(--sepia);border-top:1px dashed rgba(181,138,60,.4);padding-top:12px">
          <strong>Terms:</strong> <?= esc($terms) ?>
        </div>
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
