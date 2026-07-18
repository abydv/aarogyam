<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Staff &amp; Roles</h1>
  <p class="crumbs italic">Create Editor accounts (blogs only) and Receptionist accounts (appointments &amp; bills).</p>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="mb-3" style="text-align:right"><a href="<?= site_url('admin/staff/new') ?>" class="btn btn-sm">+ New Staff</a></div>
    <table class="classic">
      <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Joined</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($items as $u): ?>
        <tr>
          <td><?= esc($u['name']) ?></td>
          <td><?= esc($u['email']) ?></td>
          <td><?= esc($u['phone']) ?></td>
          <td><span class="pill" style="background:var(--saffron);color:#fff"><?= esc($u['role']) ?></span></td>
          <td><?= esc($u['created_at']) ?></td>
          <td>
            <a href="<?= site_url('admin/staff/edit/'.$u['id']) ?>" class="btn btn-sm btn-outline">Edit</a>
            <a href="<?= site_url('admin/staff/delete/'.$u['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this staff?')">Del</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div class="card mt-3">
      <h4>Role capabilities</h4>
      <ul>
        <li><strong>admin</strong> — full access to everything.</li>
        <li><strong>editor</strong> — can create / edit / delete blog posts only.</li>
        <li><strong>receptionist</strong> — can view / update appointments, bills, hours, payments, contact messages.</li>
        <li><strong>patient</strong> — normal registered user (dashboard only).</li>
      </ul>
    </div>
  </div>
</div></section>
<?= $this->endSection() ?>
