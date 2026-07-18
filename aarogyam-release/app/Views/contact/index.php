<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container"><h1><?= esc(lang('App.contact.title')) ?></h1>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
  </div>
</section>
<section class="pad">
  <div class="container" style="display:grid;grid-template-columns:1fr 1.3fr;gap:36px">
    <div>
      <h3><?= esc(lang('App.contact.title')) ?></h3>
      <p><i class="fa-solid fa-location-dot"></i> <strong><?= esc(lang('App.contact.address')) ?>:</strong><br><?= esc(env('contact.address','Haridwar, India')) ?></p>
      <p><i class="fa-solid fa-phone"></i> <strong><?= esc(lang('App.contact.phone')) ?>:</strong> <?= esc(env('contact.phone')) ?></p>
      <p><i class="fa-solid fa-envelope"></i> <strong><?= esc(lang('App.contact.email')) ?>:</strong> <?= esc(env('contact.email')) ?></p>
      <p><i class="fa-brands fa-whatsapp"></i> <strong>WhatsApp:</strong> <?= esc(env('contact.whatsapp')) ?></p>
      <div class="mt-3" style="border:1px solid var(--gold);padding:6px;background:var(--paper)">
        <iframe src="<?= esc(env('contact.mapEmbed','https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d13780')) ?>" width="100%" height="280" style="border:0" allowfullscreen loading="lazy"></iframe>
      </div>
    </div>
    <div>
      <form action="<?= site_url('contact') ?>" method="post" class="form-card">
        <?php $errors = session()->getFlashdata('errors') ?? []; ?>
        <h3>Send us a Message</h3>
        <div class="form-row">
          <div class="form-group">
            <label><?= esc(lang('App.form.name')) ?></label>
            <input name="name" class="form-control" value="<?= esc(old('name')) ?>" required>
            <?php if(isset($errors['name'])): ?><div class="form-error"><?= esc($errors['name']) ?></div><?php endif; ?>
          </div>
          <div class="form-group">
            <label><?= esc(lang('App.form.phone')) ?></label>
            <input name="phone" class="form-control" value="<?= esc(old('phone')) ?>">
          </div>
        </div>
        <div class="form-group">
          <label><?= esc(lang('App.form.email')) ?></label>
          <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
          <?php if(isset($errors['email'])): ?><div class="form-error"><?= esc($errors['email']) ?></div><?php endif; ?>
        </div>
        <div class="form-group">
          <label><?= esc(lang('App.form.subject')) ?></label>
          <input name="subject" class="form-control" value="<?= esc(old('subject')) ?>">
        </div>
        <div class="form-group">
          <label><?= esc(lang('App.form.message')) ?></label>
          <textarea name="message" class="form-control" required><?= esc(old('message')) ?></textarea>
          <?php if(isset($errors['message'])): ?><div class="form-error"><?= esc($errors['message']) ?></div><?php endif; ?>
        </div>
        <button class="btn btn-block"><?= esc(lang('App.form.send')) ?></button>
      </form>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
