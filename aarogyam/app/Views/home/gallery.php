<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container">
    <h1><?= esc(lang('App.section.gallery')) ?></h1>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
    <p class="crumbs"><a href="<?= site_url('/') ?>"><?= esc(lang('App.nav.home')) ?></a> · <?= esc(lang('App.section.gallery')) ?></p>
  </div>
</section>
<section class="pad">
  <div class="container">
    <div class="gallery-grid">
      <?php foreach ($images as $img): ?>
        <a href="https://aarogyamnaturopathy.in/wp-content/uploads/2024/07/<?= esc($img) ?>" target="_blank" rel="noopener">
          <img src="https://aarogyamnaturopathy.in/wp-content/uploads/2024/07/<?= esc(str_replace('.jpg','-400x516.jpg.webp',$img)) ?>" alt="Gallery" onerror="this.src='https://aarogyamnaturopathy.in/wp-content/uploads/2024/07/<?= esc($img) ?>'">
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
