<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Doctors</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="mb-3" style="text-align:right"><a href="<?= site_url('admin/doctors/new') ?>" class="btn btn-sm">+ New Doctor</a></div>
    <table class="classic">
      <thead><tr><th>#</th><th>Name</th><th>Specialty</th><th>Experience</th><th></th></tr></thead>
      <tbody>
      <?php foreach($items as $d): ?>
        <tr>
          <td><?= $d['id'] ?></td><td><?= esc($d['name']) ?></td><td><?= esc($d['specialty']) ?></td><td><?= $d['experience'] ?>y</td>
          <td>
            <a href="<?= site_url('admin/doctors/edit/'.$d['id']) ?>" class="btn btn-sm btn-outline">Edit</a>
            <a href="<?= site_url('admin/doctors/delete/'.$d['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Del</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></section>
<?= $this->endSection() ?>
