<div class="top-ribbon">
  <div class="container">
    <div>
      <i class="fa-solid fa-phone"></i> <?= esc(env('contact.phone','+91-9876543210')) ?>
      &nbsp;·&nbsp;
      <i class="fa-solid fa-envelope"></i> <?= esc(env('contact.email','info@aarogyamnaturopathy.in')) ?>
    </div>
    <div>
      <?php $l = site_lang(); ?>
      <a href="<?= site_url('lang/en') ?>" style="<?= $l==='en'?'text-decoration:underline':'' ?>">EN</a> ·
      <a href="<?= site_url('lang/hi') ?>" style="<?= $l==='hi'?'text-decoration:underline':'' ?>">हिन्दी</a>
      <?php if (session()->get('user_id')): ?>
        &nbsp;·&nbsp; <i class="fa-solid fa-user"></i> <?= esc(session()->get('user_name')) ?>
        <?php if (session()->get('role')==='admin'): ?> &nbsp;·&nbsp; <a href="<?= site_url('admin') ?>">Admin</a><?php endif; ?>
        &nbsp;·&nbsp; <a href="<?= site_url('auth/logout') ?>"><?= esc(lang('App.nav.logout')) ?></a>
      <?php else: ?>
        &nbsp;·&nbsp; <a href="<?= site_url('auth/login') ?>"><?= esc(lang('App.nav.login')) ?></a>
      <?php endif; ?>
    </div>
  </div>
</div>
