<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1><?= esc($title) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <form method="post" class="form-card">
    <div class="form-row">
      <div class="form-group"><label>Name</label><input name="name" class="form-control" required value="<?= esc($item['name'] ?? '') ?>"></div>
      <div class="form-group"><label>Phone</label><input name="phone" class="form-control" value="<?= esc($item['phone'] ?? '') ?>"></div>
    </div>
    <div class="form-group"><label>Email</label><input name="email" type="email" class="form-control" required value="<?= esc($item['email'] ?? '') ?>" <?= isset($item)?'readonly':'' ?>></div>
    <div class="form-group"><label>Role</label>
      <select name="role" class="form-control">
        <?php foreach (['admin'=>'Admin (full access)','editor'=>'Editor (blogs only)','receptionist'=>'Receptionist (appointments &amp; bills)'] as $k=>$v): ?>
          <option value="<?= $k ?>" <?= (($item['role'] ?? 'editor')===$k)?'selected':'' ?>><?= $v ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group"><label>Password <?= isset($item)?'(leave blank to keep unchanged)':'' ?></label>
      <input type="password" name="password" class="form-control" <?= !isset($item)?'required':'' ?>></div>
    <button class="btn btn-block">Save</button>
  </form>
</div></section>
<?= $this->endSection() ?>
