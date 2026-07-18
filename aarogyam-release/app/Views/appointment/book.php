<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1><?= esc(lang('App.nav.book')) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section class="pad">
  <div class="container">
    <?php if (! session()->get('user_id')): ?>
      <div class="flash">Please <a href="<?= site_url('auth/login') ?>">sign in</a> or <a href="<?= site_url('auth/register') ?>">create an account</a> to book an appointment.</div>
    <?php endif; ?>
    <form method="post" action="<?= site_url('book-appointment') ?>" class="form-card" id="bookForm" style="max-width:800px">
      <?php $errors = session()->getFlashdata('errors') ?? []; ?>

      <h3>Personal Details</h3>
      <div class="form-row">
        <div class="form-group"><label><?= esc(lang('App.form.name')) ?></label>
          <input name="name" class="form-control" required value="<?= esc(old('name', session()->get('user_name'))) ?>"></div>
        <div class="form-group"><label><?= esc(lang('App.form.phone')) ?></label>
          <input name="phone" class="form-control" required value="<?= esc(old('phone')) ?>"></div>
      </div>
      <div class="form-group"><label><?= esc(lang('App.form.email')) ?></label>
        <input type="email" name="email" class="form-control" required value="<?= esc(old('email', session()->get('user_email'))) ?>"></div>

      <h3 class="mt-3">Select Therapy / Services</h3>
      <p class="italic" style="color:var(--sepia);font-size:.9rem">You may combine multiple therapies in a single visit.</p>
      <div class="svc-picker">
        <?php foreach ($services as $s): ?>
          <label>
            <input type="checkbox" name="service_ids[]" value="<?= $s['id'] ?>" class="svc-check" data-price="<?= (float)$s['price'] ?>" <?= $prefill_service==$s['id']?'checked':'' ?>>
            <span><?= esc(tr_field($s,'title')) ?></span>
            <span class="p"><?= money($s['price']) ?></span>
          </label>
        <?php endforeach; ?>
      </div>

      <h3 class="mt-3">Schedule</h3>
      <div class="form-row">
        <div class="form-group"><label><?= esc(lang('App.form.date')) ?></label>
          <input type="date" name="appointment_date" id="apptDate" class="form-control" required
                 min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+'.$advance_days.' days')) ?>"></div>
        <div class="form-group"><label><?= esc(lang('App.form.time')) ?></label>
          <select name="appointment_time" id="apptTime" class="form-control" required>
            <option value="">Pick a date first…</option>
          </select>
          <div id="slotHint" class="italic" style="font-size:.85rem;color:var(--sepia);margin-top:4px"></div>
        </div>
      </div>

      <div class="form-group"><label><?= esc(lang('App.form.doctor')) ?></label>
        <select name="doctor_id" class="form-control">
          <option value="">Any available Vaidya</option>
          <?php foreach ($doctors as $d): ?><option value="<?= $d['id'] ?>"><?= esc($d['name']) ?> — <?= esc($d['specialty']) ?></option><?php endforeach; ?>
        </select>
      </div>

      <div class="form-group"><label><?= esc(lang('App.form.notes')) ?></label>
        <textarea name="notes" class="form-control" placeholder="Current ailments, allergies, etc."></textarea></div>

      <h3 class="mt-3">Have a coupon code?</h3>
      <div class="coupon-row">
        <input type="text" name="coupon_code" id="couponCode" class="form-control" placeholder="e.g. WELCOME10" style="text-transform:uppercase">
        <button type="button" class="btn btn-outline" id="applyCoupon">Apply</button>
      </div>
      <div id="couponMsg"></div>

      <h3 class="mt-3">Summary</h3>
      <div class="card" style="padding:16px">
        <div class="summary-row"><span>Subtotal</span><span id="sumSubtotal"><?= money(0) ?></span></div>
        <?php if ($tax_percent > 0): ?>
        <div class="summary-row"><span>GST (<?= $tax_percent ?>%)</span><span id="sumTax"><?= money(0) ?></span></div>
        <?php endif; ?>
        <div class="summary-row" id="sumDiscountRow" style="display:none;color:var(--forest-dark)"><span>Discount</span><span id="sumDiscount">- <?= money(0) ?></span></div>
        <div class="summary-row total"><span>Total Payable</span><span id="sumTotal"><?= money(0) ?></span></div>
      </div>

      <p class="italic mt-3" style="font-size:.9rem;color:var(--sepia)">
        <i class="fa-solid fa-shield-halved"></i> Secure online payment via Razorpay. <strong>Cash on arrival is not accepted.</strong>
        <br>Cancellations 24 hours before appointment are eligible for full refund.
      </p>

      <button class="btn btn-block"><i class="fa-solid fa-calendar-check"></i> <?= esc(lang('App.form.submit')) ?></button>
    </form>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function(){
  const TAX = <?= (float)$tax_percent ?>;
  const currency = "<?= setting('site.currency_symbol','₹') ?>";
  function fmt(x){ return currency + ' ' + Math.round(x).toLocaleString('en-IN'); }

  const checks = document.querySelectorAll('.svc-check');
  const dateEl = document.getElementById('apptDate');
  const timeEl = document.getElementById('apptTime');
  const slotHint = document.getElementById('slotHint');
  const couponEl = document.getElementById('couponCode');
  const applyBtn = document.getElementById('applyCoupon');
  const couponMsg = document.getElementById('couponMsg');
  let discount = 0;
  let couponOk = false;

  function selectedIds(){
    return Array.from(checks).filter(c=>c.checked).map(c=>+c.value);
  }
  function subtotal(){
    return Array.from(checks).filter(c=>c.checked).reduce((a,c)=>a+parseFloat(c.dataset.price||0),0);
  }
  function render(){
    const st = subtotal();
    document.getElementById('sumSubtotal').innerText = fmt(st);
    const taxable = Math.max(0, st - discount);
    const tax = taxable * TAX / 100;
    document.getElementById('sumTax') && (document.getElementById('sumTax').innerText = fmt(tax));
    document.getElementById('sumDiscountRow').style.display = discount>0?'flex':'none';
    document.getElementById('sumDiscount').innerText = '- ' + fmt(discount);
    document.getElementById('sumTotal').innerText = fmt(taxable + tax);
    // Reset coupon if subtotal changed and no longer valid
    if (couponOk) reapplyCoupon();
  }
  checks.forEach(c=>c.addEventListener('change', render));
  render();

  // Slot loader
  dateEl?.addEventListener('change', async ()=>{
    const d = dateEl.value;
    if (!d) return;
    timeEl.innerHTML = '<option>Loading…</option>';
    slotHint.innerText = '';
    const fd = new FormData(); fd.append('date', d);
    const r = await fetch('<?= site_url('appointment/slots') ?>', {method:'POST', body:fd});
    const j = await r.json();
    if (!j.slots || !j.slots.length){
      timeEl.innerHTML = '<option value="">No slots available</option>';
      slotHint.innerText = j.reason || 'This day has no open slots. Please choose another date.';
    } else {
      timeEl.innerHTML = j.slots.map(s=>'<option>'+s+'</option>').join('');
      slotHint.innerText = j.slots.length + ' slots available';
    }
  });

  async function reapplyCoupon(){
    const code = couponEl.value.trim().toUpperCase();
    if (!code){ discount=0; couponOk=false; couponMsg.innerHTML=''; render(); return; }
    const fd = new FormData();
    fd.append('code', code); fd.append('subtotal', subtotal());
    selectedIds().forEach(id=>fd.append('service_ids[]', id));
    const r = await fetch('<?= site_url('appointment/coupon') ?>',{method:'POST',body:fd});
    const j = await r.json();
    if (j.ok){
      discount = j.discount; couponOk = true;
      couponMsg.innerHTML = '<div class="applied-coupon">✓ Coupon "'+code+'" applied — you save '+fmt(discount)+'</div>';
    } else {
      discount = 0; couponOk = false;
      couponMsg.innerHTML = '<div class="flash error" style="margin-top:10px">'+j.reason+'</div>';
    }
    render();
  }
  applyBtn.addEventListener('click', reapplyCoupon);
})();
</script>
<?= $this->endSection() ?>
