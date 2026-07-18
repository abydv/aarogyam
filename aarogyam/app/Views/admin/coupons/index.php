<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Discount Coupons</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="mb-3" style="text-align:right"><a href="<?= site_url('admin/coupons/new') ?>" class="btn btn-sm">+ New Coupon</a></div>
    <table class="classic">
      <thead><tr><th>Code</th><th>Title</th><th>Type</th><th>Value</th><th>Uses</th><th>Valid</th><th>Active</th><th></th></tr></thead>
      <tbody>
      <?php foreach($items as $c): ?>
        <tr>
          <td><strong style="font-family:monospace;color:var(--saffron-dark)"><?= esc($c['code']) ?></strong></td>
          <td><?= esc($c['title']) ?></td>
          <td><?= esc($c['type']) ?></td>
          <td><?= $c['type']==='percent' ? $c['value'].'%' : money($c['value']) ?></td>
          <td><?= $c['uses_count'] ?><?php if ($c['max_uses']): ?> / <?= $c['max_uses'] ?><?php endif; ?></td>
          <td><small><?= esc($c['valid_from'] ?: '—') ?> → <?= esc($c['valid_to'] ?: '—') ?></small></td>
          <td><?= $c['is_active']?'Yes':'No' ?></td>
          <td>
            <a href="<?= site_url('admin/coupons/edit/'.$c['id']) ?>" class="btn btn-sm btn-outline">Edit</a>
            <a href="<?= site_url('admin/coupons/delete/'.$c['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Del</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if(empty($items)): ?><tr><td colspan="8" class="text-center italic">No coupons yet.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div></section>
<?= $this->endSection() ?>
