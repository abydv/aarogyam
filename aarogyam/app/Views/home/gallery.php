<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container">
    <h1><?= esc(lang('App.section.gallery')) ?></h1>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
    <p class="crumbs italic">Moments from our sanctuary</p>
  </div>
</section>

<?php if (setting('social.lightwidget_id')): ?>
<section class="pad" style="padding-bottom:20px">
  <div class="container">
    <h3 class="text-center"><i class="fa-brands fa-instagram"></i> Live from Instagram <?= setting('social.instagram') ? '<em style="color:var(--sepia);font-weight:400">@'.esc(setting('social.instagram')).'</em>' : '' ?></h3>
    <div class="social-feed">
      <iframe src="https://cdn.lightwidget.com/widgets/<?= esc(setting('social.lightwidget_id')) ?>.html" scrolling="no" allowtransparency="true" style="width:100%;border:0;overflow:hidden" height="450"></iframe>
    </div>
    <p class="text-center italic" style="color:var(--sepia)">Follow us: 
      <?php if (setting('social.instagram_url')): ?><a href="<?= esc(setting('social.instagram_url')) ?>" target="_blank"><i class="fa-brands fa-instagram"></i> Instagram</a><?php endif; ?>
      <?php if (setting('social.facebook')): ?> &nbsp;·&nbsp; <a href="<?= esc(setting('social.facebook')) ?>" target="_blank"><i class="fa-brands fa-facebook"></i> Facebook</a><?php endif; ?>
    </p>
  </div>
</section>
<?php endif; ?>

<?php if (setting('social.facebook')): ?>
<section class="pad" style="padding-top:20px;padding-bottom:20px">
  <div class="container">
    <h3 class="text-center"><i class="fa-brands fa-facebook"></i> Facebook Timeline</h3>
    <div class="social-feed">
      <iframe src="https://www.facebook.com/plugins/page.php?href=<?= urlencode(setting('social.facebook')) ?>&tabs=timeline&width=1000&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true" height="500" style="border:none;overflow:hidden;width:100%" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="pad" style="padding-top:20px">
  <div class="container">
    <h3 class="text-center">Photo Gallery</h3>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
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
