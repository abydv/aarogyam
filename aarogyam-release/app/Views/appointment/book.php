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
    <form method="post" action="<?= site_url('book-appointment') ?>" class="form-card">
      <?php $errors = session()->getFlashdata('errors') ?? []; ?>
      <div class="form-row">
        <div class="form-group"><label><?= esc(lang('App.form.name')) ?></label>
          <input name="name" class="form-control" required value="<?= esc(old('name', session()->get('user_name'))) ?>"></div>
        <div class="form-group"><label><?= esc(lang('App.form.phone')) ?></label>
          <input name="phone" class="form-control" required value="<?= esc(old('phone')) ?>"></div>
      </div>
      <div class="form-group"><label><?= esc(lang('App.form.email')) ?></label>
        <input type="email" name="email" class="form-control" required value="<?= esc(old('email', session()->get('user_email'))) ?>"></div>
      <div class="form-row">
        <div class="form-group"><label><?= esc(lang('App.form.service')) ?></label>
          <select name="service_id" class="form-control" required>
            <option value="">Select therapy…</option>
            <?php foreach ($services as $s): ?>
              <option value="<?= $s['id'] ?>" <?= ($prefill_service==$s['id'])?'selected':'' ?>><?= esc(tr_field($s,'title')) ?> — ₹<?= number_format((float)$s['price'],0) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label><?= esc(lang('App.form.doctor')) ?></label>
          <select name="doctor_id" class="form-control">
            <option value="">Any available</option>
            <?php foreach ($doctors as $d): ?><option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group"><label><?= esc(lang('App.form.date')) ?></label>
          <input type="date" name="appointment_date" class="form-control" required min="<?= date('Y-m-d') ?>"></div>
        <div class="form-group"><label><?= esc(lang('App.form.time')) ?></label>
          <select name="appointment_time" class="form-control" required>
            <?php foreach (['09:00','10:00','11:00','12:00','14:00','15:00','16:00','17:00'] as $t): ?>
              <option value="<?= $t ?>"><?= $t ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group"><label><?= esc(lang('App.form.notes')) ?></label>
        <textarea name="notes" class="form-control" placeholder="Any current ailments, allergies, or notes…"></textarea></div>
      <button class="btn btn-block"><?= esc(lang('App.form.submit')) ?></button>
    </form>
  </div>
</section>
<?= $this->endSection() ?>
