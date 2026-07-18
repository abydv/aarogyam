<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container"><h1><?= esc(lang('App.auth.login')) ?></h1>
    <p class="crumbs italic"><?= esc(lang('App.auth.welcome')) ?></p>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
  </div>
</section>
<section class="pad">
  <div class="container">
    <form method="post" action="<?= site_url('auth/login') ?>" class="form-card">
      <div class="form-group">
        <label><?= esc(lang('App.form.email')) ?></label>
        <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
      </div>
      <div class="form-group">
        <label><?= esc(lang('App.form.password')) ?></label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-block"><?= esc(lang('App.auth.login')) ?></button>
      <p class="text-center mt-3"><?= esc(lang('App.auth.noAccount')) ?> <a href="<?= site_url('auth/register') ?>"><?= esc(lang('App.auth.register')) ?></a></p>
      <p class="text-center italic" style="font-size:.85rem;color:var(--sepia)">Demo: admin@aarogyamnaturopathy.in / admin@123 &nbsp;·&nbsp; patient@test.com / patient@123</p>
    </form>
  </div>
</section>
<?= $this->endSection() ?>
