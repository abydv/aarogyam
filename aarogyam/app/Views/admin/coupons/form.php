<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1><?= esc($title) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <form method="post" class="form-card">
    <div class="form-row">
      <div class="form-group"><label>Code</label><input name="code" class="form-control" required style="text-transform:uppercase" value="<?= esc($item['code'] ?? '') ?>"></div>
      <div class="form-group"><label>Title</label><input name="title" class="form-control" value="<?= esc($item['title'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Type</label>
        <select name="type" class="form-control">
          <option value="percent" <?= (($item['type'] ?? '')==='percent')?'selected':'' ?>>Percentage %</option>
          <option value="flat" <?= (($item['type'] ?? '')==='flat')?'selected':'' ?>>Flat amount ₹</option>
        </select>
      </div>
      <div class="form-group"><label>Value</label><input type="number" step="0.01" name="value" class="form-control" required value="<?= esc($item['value'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Min order amount (₹)</label><input type="number" step="1" name="min_amount" class="form-control" value="<?= esc($item['min_amount'] ?? 0) ?>"></div>
      <div class="form-group"><label>Max discount cap (₹, optional)</label><input type="number" step="1" name="max_discount" class="form-control" value="<?= esc($item['max_discount'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Valid From</label><input type="date" name="valid_from" class="form-control" value="<?= esc($item['valid_from'] ?? '') ?>"></div>
      <div class="form-group"><label>Valid Until</label><input type="date" name="valid_to" class="form-control" value="<?= esc($item['valid_to'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Max uses (leave blank for unlimited)</label><input type="number" name="max_uses" class="form-control" value="<?= esc($item['max_uses'] ?? '') ?>"></div>
      <div class="form-group"><label>Restrict to Service (optional)</label>
        <select name="service_id" class="form-control">
          <option value="">All services</option>
          <?php foreach ($services as $s): ?>
            <option value="<?= $s['id'] ?>" <?= (($item['service_id'] ?? 0)==$s['id'])?'selected':'' ?>><?= esc($s['title_en']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <label><input type="checkbox" name="is_active" <?= (($item['is_active'] ?? 1))?'checked':'' ?>> Active</label>
    <button class="btn btn-block mt-3">Save Coupon</button>
  </form>
</div></section>
<?= $this->endSection() ?>
