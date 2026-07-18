<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container">
    <h1><?= esc(tr_field($post,'title')) ?></h1>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
    <p class="crumbs italic">By <?= esc($post['author']) ?> · <?= date('d M Y', strtotime($post['created_at'])) ?></p>
  </div>
</section>
<section class="pad">
  <div class="narrow prose">
    <?= tr_field($post,'body') ?>
    <?php if ($more): ?>
      <div class="divider mt-4"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
      <h3>More Reading</h3>
      <div class="grid g3">
        <?php foreach ($more as $m): ?>
          <a href="<?= site_url('blog/'.$m['slug']) ?>" style="border:none;color:inherit">
            <div class="card"><h4><?= esc(tr_field($m,'title')) ?></h4><p class="meta"><?= date('d M Y', strtotime($m['created_at'])) ?></p></div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?= $this->endSection() ?>
