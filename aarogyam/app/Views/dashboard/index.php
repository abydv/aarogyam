<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1><?= esc(lang('App.dashboard.title')) ?></h1>
  <p class="crumbs italic">Welcome, <?= esc(session()->get('user_name')) ?></p>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section>
  <div class="container app-wrap">
    <?= $this->include('dashboard/_sidebar') ?>
    <div>
      <div class="stat-row">
        <div class="stat"><div class="n"><?= (int)$stats['total'] ?></div><div class="l"><?= esc(lang('App.dashboard.total')) ?></div></div>
        <div class="stat"><div class="n"><?= (int)$stats['pending'] ?></div><div class="l"><?= esc(lang('App.dashboard.pending')) ?></div></div>
        <div class="stat"><div class="n"><?= (int)$stats['completed'] ?></div><div class="l"><?= esc(lang('App.dashboard.completed')) ?></div></div>
        <div class="stat"><div class="n"><?= count($recent_history) ?></div><div class="l">Records</div></div>
      </div>

      <h3><?= esc(lang('App.dashboard.upcoming')) ?></h3>
      <?php if (empty($upcoming)): ?>
        <p class="italic">No upcoming appointments. <a href="<?= site_url('book-appointment') ?>">Book one</a>.</p>
      <?php else: ?>
        <table class="classic">
          <thead><tr><th>Date</th><th>Time</th><th>Status</th><th>Payment</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($upcoming as $a): ?>
            <tr>
              <td><?= esc($a['appointment_date']) ?></td>
              <td><?= esc($a['appointment_time']) ?></td>
              <td><span class="badge <?= esc($a['status']) ?>"><?= esc($a['status']) ?></span></td>
              <td><span class="badge <?= esc($a['payment_status']) ?>"><?= esc($a['payment_status']) ?></span></td>
              <td><a href="<?= site_url('appointment/success/'.$a['id']) ?>">View</a></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>

      <h3 class="mt-4">Recent Treatment Records</h3>
      <?php if (empty($recent_history)): ?>
        <p class="italic">No treatment records yet.</p>
      <?php else: ?>
        <table class="classic">
          <thead><tr><th>Date</th><th>Diagnosis</th><th>Prescription</th></tr></thead>
          <tbody>
          <?php foreach ($recent_history as $h): ?>
            <tr>
              <td><?= esc($h['visit_date']) ?></td>
              <td><?= esc(character_limiter($h['diagnosis'] ?? '',80)) ?></td>
              <td><?= esc(character_limiter($h['prescription'] ?? '',80)) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
