<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container"><h1><?= esc(lang('App.auth.register')) ?></h1>
    <p class="crumbs italic"><?= esc(lang('App.auth.newHere')) ?></p>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
  </div>
</section>
<section class="pad">
  <div class="container">
    <form method="post" action="<?= site_url('auth/register') ?>" class="form-card">
      <?php $errors = session()->getFlashdata('errors') ?? []; ?>
      <div class="form-row">
        <div class="form-group">
          <label><?= esc(lang('App.form.name')) ?></label>
          <input name="name" class="form-control" value="<?= esc(old('name')) ?>" required>
          <?php if(isset($errors['name'])): ?><div class="form-error"><?= esc($errors['name']) ?></div><?php endif; ?>
        </div>
        <div class="form-group">
          <label><?= esc(lang('App.form.phone')) ?></label>
          <input name="phone" class="form-control" value="<?= esc(old('phone')) ?>" required>
        </div>
      </div>
      <div class="form-group">
        <label><?= esc(lang('App.form.email')) ?></label>
        <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
        <?php if(isset($errors['email'])): ?><div class="form-error"><?= esc($errors['email']) ?></div><?php endif; ?>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label><?= esc(lang('App.form.password')) ?></label>
          <input type="password" name="password" class="form-control" required>
          <?php if(isset($errors['password'])): ?><div class="form-error"><?= esc($errors['password']) ?></div><?php endif; ?>
        </div>
        <div class="form-group">
          <label><?= esc(lang('App.form.confirm')) ?></label>
          <input type="password" name="password_confirm" class="form-control" required>
          <?php if(isset($errors['password_confirm'])): ?><div class="form-error"><?= esc($errors['password_confirm']) ?></div><?php endif; ?>
        </div>
      </div>
      <button class="btn btn-block"><?= esc(lang('App.auth.register')) ?></button>
      <p class="text-center mt-3"><?= esc(lang('App.auth.haveAccount')) ?> <a href="<?= site_url('auth/login') ?>"><?= esc(lang('App.auth.login')) ?></a></p>
    </form>
  </div>
</section>
<?= $this->endSection() ?>
