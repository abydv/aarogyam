<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1><?= esc($title) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <form method="post" class="form-card">
    <div class="form-row">
      <div class="form-group"><label>Name</label><input name="name" class="form-control" required></div>
      <div class="form-group"><label>City</label><input name="city" class="form-control"></div>
    </div>
    <div class="form-group"><label>Rating (1-5)</label><input type="number" min="1" max="5" name="rating" class="form-control" value="5"></div>
    <div class="form-group"><label>Message (EN)</label><textarea name="message_en" class="form-control" required></textarea></div>
    <div class="form-group"><label>Message (HI)</label><textarea name="message_hi" class="form-control"></textarea></div>
    <button class="btn btn-block">Save</button>
  </form>
</div></section>
<?= $this->endSection() ?>
