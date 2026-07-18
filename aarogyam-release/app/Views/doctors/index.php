<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container"><h1><?= esc(lang('App.section.doctors')) ?></h1>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
  </div>
</section>
<section class="pad">
  <div class="container">
    <div class="grid g3">
      <?php foreach ($doctors as $d): ?>
        <div class="card doctor-card">
          <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
          <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
          <img src="https://ui-avatars.com/api/?background=c47616&color=fff&size=200&name=<?= urlencode($d['name']) ?>" class="avatar" alt="">
          <h3><?= esc($d['name']) ?></h3>
          <div class="title"><?= esc($d['title']) ?></div>
          <div class="exp"><?= (int)$d['experience'] ?>+ Years · <?= esc($d['specialty']) ?></div>
          <p class="mt-2"><?= esc(character_limiter(strip_tags(tr_field($d,'bio')), 200)) ?></p>
          <a href="<?= site_url('doctors/'.$d['slug']) ?>" class="btn btn-sm btn-outline mt-2"><?= esc(lang('App.btn.readMore')) ?></a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
