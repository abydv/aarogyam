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
      <div class="form-group"><label>Category</label>
        <select name="category" class="form-control">
          <?php foreach(['panchkarma','naturopathy','yoga','consultation'] as $c): ?>
            <option <?= (($item['category'] ?? '')===$c)?'selected':'' ?>><?= $c ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Title (EN)</label><input name="title_en" class="form-control" required value="<?= esc($item['title_en'] ?? '') ?>"></div>
      <div class="form-group"><label>Title (HI)</label><input name="title_hi" class="form-control" value="<?= esc($item['title_hi'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Price (INR)</label><input type="number" step="1" name="price" class="form-control" value="<?= esc($item['price'] ?? 0) ?>"></div>
      <div class="form-group"><label>Duration (min)</label><input type="number" name="duration_min" class="form-control" value="<?= esc($item['duration_min'] ?? 60) ?>"></div>
    </div>
    <div class="form-group"><label>Image path (assets/img/services/xxx.jpg)</label><input name="image" class="form-control" value="<?= esc($item['image'] ?? '') ?>"></div>
    <div class="form-group"><label>Short (EN)</label><textarea name="short_en" class="form-control"><?= esc($item['short_en'] ?? '') ?></textarea></div>
    <div class="form-group"><label>Short (HI)</label><textarea name="short_hi" class="form-control"><?= esc($item['short_hi'] ?? '') ?></textarea></div>
    <div class="form-group"><label>Body (EN)</label><textarea name="body_en" class="form-control" rows="6"><?= esc($item['body_en'] ?? '') ?></textarea></div>
    <div class="form-group"><label>Body (HI)</label><textarea name="body_hi" class="form-control" rows="6"><?= esc($item['body_hi'] ?? '') ?></textarea></div>
    <label><input type="checkbox" name="is_active" <?= (($item['is_active'] ?? 1))?'checked':'' ?>> Active</label>
    <button class="btn btn-block mt-3">Save</button>
  </form>
</div></section>
<?= $this->endSection() ?>
