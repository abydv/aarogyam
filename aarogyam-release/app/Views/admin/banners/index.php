<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Homepage Banners</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="mb-3" style="text-align:right"><a href="<?= site_url('admin/banners/new') ?>" class="btn btn-sm">+ New Banner</a></div>
    <table class="classic">
      <thead><tr><th>#</th><th>Preview</th><th>Title</th><th>CTA</th><th>Order</th><th>Active</th><th></th></tr></thead>
      <tbody>
      <?php foreach($items as $b): ?>
        <tr>
          <td><?= $b['id'] ?></td>
          <td><img src="<?= esc(asset_url($b['image'])) ?>" style="width:120px;height:60px;object-fit:cover;border:1px solid var(--gold)"></td>
          <td><strong><?= esc($b['title_en']) ?></strong><br><small class="italic"><?= esc($b['subtitle_en']) ?></small></td>
          <td><?= esc($b['cta_text_en']) ?><br><small><?= esc($b['cta_link']) ?></small></td>
          <td><?= $b['sort_order'] ?></td>
          <td><?= $b['is_active']?'Yes':'No' ?></td>
          <td>
            <a href="<?= site_url('admin/banners/edit/'.$b['id']) ?>" class="btn btn-sm btn-outline">Edit</a>
            <a href="<?= site_url('admin/banners/delete/'.$b['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Del</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></section>
<?= $this->endSection() ?>
