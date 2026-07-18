<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Users</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <table class="classic">
      <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Joined</th></tr></thead>
      <tbody>
      <?php foreach($items as $u): ?>
        <tr><td><?= $u['id'] ?></td><td><?= esc($u['name']) ?></td><td><?= esc($u['email']) ?></td>
        <td><?= esc($u['phone']) ?></td><td><?= esc($u['role']) ?></td><td><?= esc($u['created_at']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></section>
<?= $this->endSection() ?>
