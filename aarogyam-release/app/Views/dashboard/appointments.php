<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1><?= esc(lang('App.dashboard.upcoming')) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('dashboard/_sidebar') ?>
  <div>
    <?php if(empty($items)): ?>
      <div class="card"><p class="italic">No appointments yet. <a href="<?= site_url('book-appointment') ?>">Book your first consultation</a>.</p></div>
    <?php else: foreach ($items as $a): ?>
      <div class="card mb-3">
        <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
        <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px">
          <div>
            <h4>Appointment #<?= (int)$a['id'] ?></h4>
            <p class="meta"><?= esc($a['appointment_date']) ?> · <?= esc($a['appointment_time']) ?> · Vaidya: <?= esc($a['doctor_name'] ?? 'Any available') ?></p>
          </div>
          <div style="text-align:right">
            <span class="badge <?= esc($a['status']) ?>"><?= esc($a['status']) ?></span>
            <span class="badge <?= esc($a['payment_status']) ?>"><?= esc($a['payment_status']) ?></span>
          </div>
        </div>
        <ul style="margin:10px 0">
          <?php foreach ($a['services'] as $sv): ?>
            <li><?= esc(tr_field($sv,'title')) ?> — <?= money($sv['price']) ?></li>
          <?php endforeach; ?>
        </ul>
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;align-items:center;gap:10px">
          <strong>Total: <?= money($a['amount']) ?></strong>
          <div>
            <a href="<?= site_url('appointment/success/'.$a['id']) ?>" class="btn btn-sm btn-outline">View / Pay</a>
            <?php if($a['status']==='pending'||$a['status']==='confirmed'): ?>
              <a href="<?= site_url('appointment/cancel/'.$a['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this appointment?')">Cancel</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div></section>
<?= $this->endSection() ?>
