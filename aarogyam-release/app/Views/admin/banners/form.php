<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1><?= esc($title) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <form method="post" class="form-card">
    <div class="form-row">
      <div class="form-group"><label>Title (EN)</label><input name="title_en" class="form-control" required value="<?= esc($item['title_en'] ?? '') ?>"></div>
      <div class="form-group"><label>Title (HI)</label><input name="title_hi" class="form-control" value="<?= esc($item['title_hi'] ?? '') ?>"></div>
    </div>
    <div class="form-group"><label>Subtitle (EN)</label><input name="subtitle_en" class="form-control" value="<?= esc($item['subtitle_en'] ?? '') ?>"></div>
    <div class="form-group"><label>Subtitle (HI)</label><input name="subtitle_hi" class="form-control" value="<?= esc($item['subtitle_hi'] ?? '') ?>"></div>
    <div class="form-group"><label>Image URL / path (e.g. assets/img/banners/my.jpg)</label>
      <input name="image" class="form-control" required value="<?= esc($item['image'] ?? '') ?>"></div>
    <div class="form-row">
      <div class="form-group"><label>CTA Text (EN)</label><input name="cta_text_en" class="form-control" value="<?= esc($item['cta_text_en'] ?? 'Book Now') ?>"></div>
      <div class="form-group"><label>CTA Text (HI)</label><input name="cta_text_hi" class="form-control" value="<?= esc($item['cta_text_hi'] ?? '') ?>"></div>
    </div>
    <div class="form-group"><label>CTA Link</label><input name="cta_link" class="form-control" value="<?= esc($item['cta_link'] ?? '/book-appointment') ?>"></div>
    <div class="form-row">
      <div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" class="form-control" value="<?= esc($item['sort_order'] ?? 0) ?>"></div>
      <div class="form-group" style="display:flex;align-items:end"><label><input type="checkbox" name="is_active" <?= (($item['is_active'] ?? 1))?'checked':'' ?>> Active</label></div>
    </div>
    <button class="btn btn-block">Save Banner</button>
  </form>
</div></section>
<?= $this->endSection() ?>
