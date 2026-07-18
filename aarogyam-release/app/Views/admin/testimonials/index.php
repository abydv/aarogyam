<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Testimonials</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="mb-3" style="text-align:right"><a href="<?= site_url('admin/testimonials/new') ?>" class="btn btn-sm">+ Add</a></div>
    <div class="grid g3">
      <?php foreach($items as $t): ?>
        <div class="quote-card">
          <div class="stars"><?= str_repeat('★',(int)$t['rating']) ?></div>
          <p><?= esc(character_limiter($t['message_en'],140)) ?></p>
          <div class="who">— <?= esc($t['name']) ?>, <?= esc($t['city']) ?></div>
          <a href="<?= site_url('admin/testimonials/delete/'.$t['id']) ?>" class="btn btn-sm btn-danger mt-2" onclick="return confirm('Delete?')">Delete</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div></section>
<?= $this->endSection() ?>
