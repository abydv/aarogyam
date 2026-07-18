<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Admin Dashboard</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="stat-row">
      <div class="stat"><div class="n"><?= $stats['appointments'] ?></div><div class="l">Appointments</div></div>
      <div class="stat"><div class="n"><?= $stats['pending'] ?></div><div class="l">Pending</div></div>
      <div class="stat"><div class="n"><?= $stats['confirmed'] ?></div><div class="l">Confirmed</div></div>
      <div class="stat"><div class="n"><?= $stats['completed'] ?></div><div class="l">Completed</div></div>
    </div>
    <div class="stat-row">
      <div class="stat"><div class="n"><?= $stats['users'] ?></div><div class="l">Patients</div></div>
      <div class="stat"><div class="n"><?= $stats['services'] ?></div><div class="l">Services</div></div>
      <div class="stat"><div class="n"><?= $stats['blogs'] ?></div><div class="l">Blog Posts</div></div>
      <div class="stat"><div class="n"><?= $stats['contacts'] ?></div><div class="l">Unread Msgs</div></div>
    </div>
    <h3>Recent Appointments</h3>
    <table class="classic">
      <thead><tr><th>ID</th><th>Name</th><th>Date</th><th>Status</th><th>Payment</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($recent as $a): ?>
        <tr>
          <td>#<?= $a['id'] ?></td>
          <td><?= esc($a['name']) ?></td>
          <td><?= esc($a['appointment_date']) ?> <?= esc($a['appointment_time']) ?></td>
          <td><span class="badge <?= esc($a['status']) ?>"><?= esc($a['status']) ?></span></td>
          <td><span class="badge <?= esc($a['payment_status']) ?>"><?= esc($a['payment_status']) ?></span></td>
          <td><a href="<?= site_url('admin/appointments/'.$a['id']) ?>" class="btn btn-sm btn-outline">Manage</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></section>
<?= $this->endSection() ?>
