<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1><?= esc($title) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <form method="post" class="form-card">
    <div class="form-row">
      <div class="form-group"><label>Slug</label><input name="slug" class="form-control" value="<?= esc($item['slug'] ?? '') ?>"></div>
      <div class="form-group"><label>Author</label><input name="author" class="form-control" value="<?= esc($item['author'] ?? '') ?>"></div>
    </div>
    <div class="form-group"><label>Title (EN)</label><input name="title_en" class="form-control" required value="<?= esc($item['title_en'] ?? '') ?>"></div>
    <div class="form-group"><label>Title (HI)</label><input name="title_hi" class="form-control" value="<?= esc($item['title_hi'] ?? '') ?>"></div>
    <div class="form-group"><label>Excerpt (EN)</label><textarea name="excerpt_en" class="form-control"><?= esc($item['excerpt_en'] ?? '') ?></textarea></div>
    <div class="form-group"><label>Excerpt (HI)</label><textarea name="excerpt_hi" class="form-control"><?= esc($item['excerpt_hi'] ?? '') ?></textarea></div>
    <div class="form-group"><label>Body (EN) — HTML allowed</label><textarea name="body_en" class="form-control" rows="10"><?= esc($item['body_en'] ?? '') ?></textarea></div>
    <div class="form-group"><label>Body (HI) — HTML allowed</label><textarea name="body_hi" class="form-control" rows="10"><?= esc($item['body_hi'] ?? '') ?></textarea></div>
    <div class="form-group"><label>Tags (comma separated)</label><input name="tags" class="form-control" value="<?= esc($item['tags'] ?? '') ?>"></div>
    <label><input type="checkbox" name="published" <?= (($item['published'] ?? 1))?'checked':'' ?>> Published</label>
    <button class="btn btn-block mt-3">Save Post</button>
  </form>
</div></section>
<?= $this->endSection() ?>
