<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1><?= esc($title) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <form method="post" class="form-card">
    <div class="form-row">
      <div class="form-group"><label>Name</label><input name="name" class="form-control" required value="<?= esc($item['name'] ?? '') ?>"></div>
      <div class="form-group"><label>Slug</label><input name="slug" class="form-control" value="<?= esc($item['slug'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Title</label><input name="title" class="form-control" value="<?= esc($item['title'] ?? '') ?>"></div>
      <div class="form-group"><label>Qualification</label><input name="qualification" class="form-control" value="<?= esc($item['qualification'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Specialty</label><input name="specialty" class="form-control" value="<?= esc($item['specialty'] ?? '') ?>"></div>
      <div class="form-group"><label>Experience (yrs)</label><input type="number" name="experience" class="form-control" value="<?= esc($item['experience'] ?? 0) ?>"></div>
    </div>
    <div class="form-group"><label>Bio (EN)</label><textarea name="bio_en" class="form-control" rows="4"><?= esc($item['bio_en'] ?? '') ?></textarea></div>
    <div class="form-group"><label>Bio (HI)</label><textarea name="bio_hi" class="form-control" rows="4"><?= esc($item['bio_hi'] ?? '') ?></textarea></div>
    <label><input type="checkbox" name="is_active" <?= (($item['is_active'] ?? 1))?'checked':'' ?>> Active</label>
    <button class="btn btn-block mt-3">Save</button>
  </form>
</div></section>
<?= $this->endSection() ?>
