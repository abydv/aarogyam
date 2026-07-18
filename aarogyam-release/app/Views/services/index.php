<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container"><h1><?= esc(lang('App.section.services')) ?></h1>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
    <p class="crumbs"><a href="<?= site_url('/') ?>"><?= esc(lang('App.nav.home')) ?></a> · <?= esc(lang('App.nav.services')) ?></p>
    <div class="mt-2">
      <a href="<?= site_url('services') ?>" class="pill" style="<?= !$category?'background:var(--saffron);color:#fff':'' ?>">All</a>
      <a href="<?= site_url('services?cat=panchkarma') ?>" class="pill" style="<?= $category==='panchkarma'?'background:var(--saffron);color:#fff':'' ?>">Panchkarma</a>
      <a href="<?= site_url('services?cat=naturopathy') ?>" class="pill" style="<?= $category==='naturopathy'?'background:var(--saffron);color:#fff':'' ?>">Naturopathy</a>
    </div>
  </div>
</section>
<section class="pad">
  <div class="container">
    <div class="grid g3">
      <?php foreach ($services as $s): ?>
        <a href="<?= site_url('services/'.$s['slug']) ?>" style="border:none;color:inherit">
        <div class="card">
          <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
          <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
          <img src="https://aarogyamnaturopathy.in/wp-content/uploads/2024/07/<?= esc(basename($s['image'])) ?>" alt="<?= esc(tr_field($s,'title')) ?>">
          <h3><?= esc(tr_field($s,'title')) ?></h3>
          <p class="meta"><?= esc(ucfirst($s['category'])) ?> · <?= (int)$s['duration_min'] ?> min</p>
          <p><?= esc(character_limiter(strip_tags(tr_field($s,'short')), 140)) ?></p>
          <div class="price">₹ <?= number_format((float)$s['price'],0) ?></div>
        </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
