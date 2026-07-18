<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container">
    <h1><?= esc(tr_field($service,'title')) ?></h1>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
    <p class="crumbs"><a href="<?= site_url('services') ?>"><?= esc(lang('App.nav.services')) ?></a> · <?= esc(tr_field($service,'title')) ?></p>
  </div>
</section>
<section class="pad">
  <div class="container" style="display:grid;grid-template-columns:1.4fr 1fr;gap:36px;align-items:start">
    <div>
      <img src="https://aarogyamnaturopathy.in/wp-content/uploads/2024/07/<?= esc(basename($service['image'])) ?>" style="width:100%;border:1px solid var(--gold);padding:6px;background:var(--paper)" alt="">
      <div class="prose mt-3">
        <?= nl2p(tr_field($service,'body')) ?>
      </div>
    </div>
    <aside>
      <div class="card">
        <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
        <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
        <h3>Therapy Details</h3>
        <p><strong>Duration:</strong> <?= (int)$service['duration_min'] ?> minutes</p>
        <p><strong>Category:</strong> <?= esc(ucfirst($service['category'])) ?></p>
        <p class="price">₹ <?= number_format((float)$service['price'],0) ?> per session</p>
        <a href="<?= site_url('book-appointment?service='.$service['id']) ?>" class="btn btn-block mt-3"><?= esc(lang('App.btn.book')) ?></a>
      </div>
    </aside>
  </div>
  <?php if (!empty($related)): ?>
  <div class="container mt-4">
    <h3 class="text-center">Related Therapies</h3>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
    <div class="grid g4">
      <?php foreach ($related as $r): ?>
      <a href="<?= site_url('services/'.$r['slug']) ?>" style="border:none;color:inherit">
        <div class="card">
          <img src="https://aarogyamnaturopathy.in/wp-content/uploads/2024/07/<?= esc(basename($r['image'])) ?>" style="height:150px" alt="">
          <h4 style="font-size:1rem"><?= esc(tr_field($r,'title')) ?></h4>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</section>
<?= $this->endSection() ?>
