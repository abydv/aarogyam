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

      <?php if ($bill): ?>
        <p class="text-center mt-3">
          <a href="<?= site_url('bill/'.$bill['id']) ?>" class="btn btn-outline"><i class="fa-solid fa-file-invoice"></i> View Invoice <?= esc($bill['invoice_number']) ?></a>
        </p>
      <?php endif; ?>

      <div id="payStatus"></div>
      <?php if ($require_payment && $appointment['payment_status'] !== 'paid'): ?>
        <?php if (count($gateways) > 1): ?>
          <div class="mt-3">
            <label style="font-family:'Cinzel',serif;letter-spacing:.08em;font-size:.85rem;color:var(--sepia)">CHOOSE PAYMENT METHOD</label>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:8px">
              <?php foreach ($gateways as $g): ?>
                <label class="pill" style="cursor:pointer;padding:12px 20px;font-size:1rem">
                  <input type="radio" name="gateway" value="<?= esc($g) ?>" <?= $g===$gateways[0]?'checked':'' ?>>
                  <?= $g==='razorpay' ? '<i class="fa-solid fa-credit-card"></i> Razorpay (Cards / UPI / Netbanking)' : '<i class="fa-solid fa-mobile-screen"></i> PhonePe' ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
        <button class="btn btn-block mt-3" onclick="launchPay(<?= (int)$appointment['id'] ?>)">
          <i class="fa-solid fa-lock"></i> <?= esc(lang('App.form.pay')) ?> — <?= money($appointment['amount']) ?>
        </button>
        <p class="text-center italic mt-2" style="font-size:.85rem"><i class="fa-solid fa-shield-halved"></i> Secure online payment · <strong>Cash on arrival not accepted</strong></p>
      <?php elseif ($appointment['payment_status'] === 'paid'): ?>
        <div class="flash success mt-3">✓ Payment received. Your appointment is confirmed.</div>
      <?php endif; ?>

      <?php if ($terms): ?>
        <div class="mt-3" style="font-size:.85rem;color:var(--sepia);border-top:1px dashed rgba(181,138,60,.4);padding-top:12px">
          <strong>Terms:</strong> <?= esc($terms) ?>
        </div>
      <?php endif; ?>

      <a href="<?= site_url('dashboard/appointments') ?>" class="btn btn-outline btn-block mt-2">My Appointments</a>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
window.PAY_CREATE_URL = '<?= site_url('payment/create') ?>';
window.PAY_VERIFY_URL = '<?= site_url('payment/verify') ?>';
function launchPay(apptId){
  const gw = document.querySelector('input[name="gateway"]:checked')?.value || '<?= esc($gateways[0] ?? 'razorpay') ?>';
  const fd = new FormData();
  fd.append('appointment_id', apptId);
  fd.append('gateway', gw);
  fetch(window.PAY_CREATE_URL, {method:'POST', body:fd})
    .then(r=>r.json())
    .then(data=>{
      if (data.error) { alert('Error: '+data.error); return; }
      if (data.gateway === 'razorpay') {
        const options = {
          key: data.key, amount: data.amount, currency: data.currency,
          name: data.name, description: data.description, order_id: data.order_id,
          prefill: data.prefill, theme:{color:'#a25a08'},
          handler: function(resp){
            const f = new FormData();
            f.append('razorpay_order_id', resp.razorpay_order_id);
            f.append('razorpay_payment_id', resp.razorpay_payment_id);
            f.append('razorpay_signature', resp.razorpay_signature);
            f.append('appointment_id', apptId);
            fetch(window.PAY_VERIFY_URL, {method:'POST', body:f})
              .then(r=>r.json())
              .then(res=>{
                if (res.status==='ok'){
                  document.getElementById('payStatus').innerHTML='<div class="flash success">Payment successful!</div>';
                  setTimeout(()=>location.reload(), 1200);
                } else alert('Verification failed: '+(res.error||'unknown'));
              });
          },
        };
        (new Razorpay(options)).open();
      } else if (data.gateway === 'phonepe') {
        if (data.redirect_url) {
          window.location.href = data.redirect_url;
        } else {
          alert('PhonePe redirect URL missing');
        }
      }
    })
    .catch(e => alert('Error: '+e.message));
}
</script>
<?= $this->endSection() ?>
