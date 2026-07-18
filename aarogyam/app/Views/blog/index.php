<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container"><h1><?= esc(lang('App.section.blog')) ?></h1>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
  </div>
</section>
<section class="pad">
  <div class="container">
    <div class="grid g3">
      <?php foreach ($blogs as $b): ?>
        <a href="<?= site_url('blog/'.$b['slug']) ?>" style="border:none;color:inherit">
          <div class="card">
            <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
            <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
            <div style="height:180px;background:linear-gradient(135deg,#c47616,#7a4a1e);color:#fff;display:grid;place-items:center;margin-bottom:14px"><i class="fa-solid fa-scroll" style="font-size:3rem;opacity:.7"></i></div>
            <h3><?= esc(tr_field($b,'title')) ?></h3>
            <p class="meta">By <?= esc($b['author']) ?> · <?= date('d M Y', strtotime($b['created_at'])) ?></p>
            <p><?= esc(character_limiter(strip_tags(tr_field($b,'excerpt')), 160)) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <?php if ($pager): ?>
      <div class="text-center mt-4"><?= $pager->links('blogs') ?></div>
    <?php endif; ?>
  </div>
</section>
<?= $this->endSection() ?>
