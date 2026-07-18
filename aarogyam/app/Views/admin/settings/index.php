<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Site Settings</h1>
  <p class="crumbs italic">All content on the public site is editable here.</p>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <form method="post" action="<?= site_url('admin/settings') ?>">
    <?php foreach ($sections as $section => $rows): ?>
      <div class="card mb-3">
        <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
        <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
        <h3 style="text-transform:capitalize;color:var(--saffron-dark)"><i class="fa-solid fa-<?= [
          'site'=>'building','homepage'=>'house','contact'=>'phone','social'=>'share-nodes',
          'seo'=>'magnifying-glass-chart','booking'=>'calendar','footer'=>'shoe-prints',
          'payment'=>'credit-card','invoice'=>'file-invoice-dollar','general'=>'gear',
        ][$section] ?? 'gear' ?>"></i> <?= esc($section) ?></h3>
        <?php foreach ($rows as $r): ?>
          <div class="form-group">
            <label><?= esc($r['label'] ?: $r['key']) ?> <small style="color:var(--sepia);font-weight:400"><?= esc($r['key']) ?></small></label>
            <?php if ($r['type']==='textarea'): ?>
              <textarea name="<?= esc($r['key']) ?>" class="form-control" rows="3"><?= esc($r['value']) ?></textarea>
            <?php else: ?>
              <input name="<?= esc($r['key']) ?>" class="form-control" value="<?= esc($r['value']) ?>">
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
    <button class="btn btn-block">Save All Settings</button>
  </form>
</div></section>
<?= $this->endSection() ?>
