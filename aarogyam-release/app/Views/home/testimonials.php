<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container"><h1><?= esc(lang('App.section.testimonials')) ?></h1>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
  </div>
</section>
<section class="pad">
  <div class="container">
    <div class="grid g3">
      <?php foreach ($items as $t): ?>
        <div class="quote-card">
          <div class="stars"><?= str_repeat('★', (int)$t['rating']) ?></div>
          <p><?= esc(tr_field($t,'message')) ?></p>
          <div class="who">— <?= esc($t['name']) ?>, <?= esc($t['city']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
