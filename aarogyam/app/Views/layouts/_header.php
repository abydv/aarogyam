<header class="site-header">
  <div class="container">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px">
      <a href="<?= site_url('/') ?>" class="brand" aria-label="<?= esc(setting('site.name','Kesav Aarogyam')) ?>">
        <?php if (setting('site.logo')): ?>
          <img src="<?= esc(asset_url(setting('site.logo'))) ?>" alt="<?= esc(setting('site.name')) ?>" style="width:64px;height:64px;border-radius:50%;border:3px solid var(--gold);padding:3px;background:var(--parchment)">
        <?php else: ?>
          <div class="brand-mark">ॐ</div>
        <?php endif; ?>
        <div class="brand-text">
          <div class="brand-name"><?= esc(setting('site.name', lang('App.siteName'))) ?></div>
          <div class="brand-tag"><?= esc(setting('site.tagline', lang('App.siteTagline'))) ?></div>
        </div>
      </a>
      <a href="<?= site_url('book-appointment') ?>" class="btn"><i class="fa-regular fa-calendar-check"></i> <?= esc(lang('App.hero.cta')) ?></a>
    </div>
    <nav class="nav-row">
      <div class="main-nav">
        <a href="<?= site_url('/') ?>" class="<?= trim(uri_string(),'/')==='' ? 'active' : '' ?>"><?= esc(lang('App.nav.home')) ?></a>
        <a href="<?= site_url('about') ?>" class="<?= active_if('/about') ?>"><?= esc(lang('App.nav.about')) ?></a>
        <a href="<?= site_url('services') ?>" class="<?= active_if('/services') ?>"><?= esc(lang('App.nav.services')) ?></a>
        <a href="<?= site_url('doctors') ?>" class="<?= active_if('/doctors') ?>"><?= esc(lang('App.nav.doctors')) ?></a>
        <a href="<?= site_url('blog') ?>" class="<?= active_if('/blog') ?>"><?= esc(lang('App.nav.blog')) ?></a>
        <a href="<?= site_url('gallery') ?>" class="<?= active_if('/gallery') ?>"><?= esc(lang('App.nav.gallery')) ?></a>
        <a href="<?= site_url('testimonials') ?>" class="<?= active_if('/testimonials') ?>"><?= esc(lang('App.nav.testimonials')) ?></a>
        <a href="<?= site_url('contact') ?>" class="<?= active_if('/contact') ?>"><?= esc(lang('App.nav.contact')) ?></a>
        <?php if (session()->get('user_id')): ?>
          <a href="<?= site_url('dashboard') ?>" class="<?= active_if('/dashboard') ?>"><?= esc(lang('App.nav.dashboard')) ?></a>
        <?php endif; ?>
      </div>
    </nav>
    <div class="divider" style="margin-top:14px;margin-bottom:0">
      <span class="line"></span><span class="diamond"></span><span class="om">॥</span><span class="diamond"></span><span class="line"></span>
    </div>
  </div>
</header>
