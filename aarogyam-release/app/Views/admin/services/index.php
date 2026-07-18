<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Services</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="mb-3 text-center" style="text-align:right"><a href="<?= site_url('admin/services/new') ?>" class="btn btn-sm">+ New Service</a></div>
    <table class="classic">
      <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Price</th><th>Duration</th><th>Active</th><th></th></tr></thead>
      <tbody>
      <?php foreach($items as $s): ?>
        <tr>
          <td><?= $s['id'] ?></td><td><?= esc($s['title_en']) ?></td><td><?= esc($s['category']) ?></td>
          <td>₹<?= number_format((float)$s['price'],0) ?></td><td><?= $s['duration_min'] ?> min</td>
          <td><?= $s['is_active']?'Yes':'No' ?></td>
          <td>
            <a href="<?= site_url('admin/services/edit/'.$s['id']) ?>" class="btn btn-sm btn-outline">Edit</a>
            <a href="<?= site_url('admin/services/delete/'.$s['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Del</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></section>
<?= $this->endSection() ?>
