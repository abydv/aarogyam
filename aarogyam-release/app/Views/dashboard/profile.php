<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1><?= esc(lang('App.dashboard.profile')) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('dashboard/_sidebar') ?>
  <form method="post" action="<?= site_url('dashboard/profile') ?>" class="form-card">
    <div class="form-row">
      <div class="form-group"><label>Name</label><input name="name" class="form-control" value="<?= esc($user['name']) ?>" required></div>
      <div class="form-group"><label>Phone</label><input name="phone" class="form-control" value="<?= esc($user['phone']) ?>"></div>
    </div>
    <div class="form-group"><label>Email</label><input class="form-control" value="<?= esc($user['email']) ?>" disabled></div>
    <div class="form-row">
      <div class="form-group"><label>Gender</label>
        <select name="gender" class="form-control">
          <option value="">Select</option>
          <?php foreach(['Male','Female','Other'] as $g): ?>
          <option <?= ($user['gender']??'')==$g?'selected':'' ?>><?= $g ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Date of Birth</label><input type="date" name="dob" class="form-control" value="<?= esc($user['dob']) ?>"></div>
    </div>
    <div class="form-group"><label>Address</label><textarea name="address" class="form-control"><?= esc($user['address']) ?></textarea></div>
    <button class="btn btn-block">Save Profile</button>
  </form>
</div></section>
<?= $this->endSection() ?>
