<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner">
  <div class="container"><h1><?= esc($doctor['name']) ?></h1>
    <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
    <p class="crumbs italic"><?= esc($doctor['title']) ?> · <?= esc($doctor['specialty']) ?></p>
  </div>
</section>
<section class="pad">
  <div class="container" style="display:grid;grid-template-columns:1fr 2fr;gap:36px">
    <div>
      <img src="https://ui-avatars.com/api/?background=c47616&color=fff&size=400&name=<?= urlencode($doctor['name']) ?>" style="width:100%;border:4px solid var(--gold);padding:6px;background:var(--paper)" alt="">
      <div class="card mt-3">
        <h4>Credentials</h4>
        <p><strong>Qualification:</strong> <?= esc($doctor['qualification']) ?></p>
        <p><strong>Experience:</strong> <?= (int)$doctor['experience'] ?>+ years</p>
        <p><strong>Specialty:</strong> <?= esc($doctor['specialty']) ?></p>
        <a href="<?= site_url('book-appointment') ?>" class="btn btn-block mt-2">Book Consultation</a>
      </div>
    </div>
    <div class="prose">
      <?= nl2p(tr_field($doctor,'bio')) ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
