<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Reports</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <div class="card mb-3">
      <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
      <h3>Monthly Revenue (last 12 months)</h3>
      <?php $max = max(1, max(array_column($months,'total'))); ?>
      <div style="display:flex;align-items:flex-end;height:220px;gap:8px;padding:20px 0;border-bottom:1px solid var(--gold)">
        <?php foreach ($months as $m): ?>
          <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px">
            <div style="font-size:.7rem;color:var(--sepia)"><?= money($m['total']) ?></div>
            <div style="width:100%;background:linear-gradient(180deg,var(--saffron),var(--saffron-dark));height:<?= max(3, (int)($m['total']/$max*180)) ?>px;border:1px solid var(--saffron-dark)"></div>
            <div style="font-size:.72rem;font-family:'Cinzel',serif;letter-spacing:.05em"><?= esc($m['month']) ?></div>
            <div style="font-size:.7rem;color:var(--sepia)"><?= $m['count'] ?> pmts</div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="card">
      <h3>Top Booked Therapies (all time)</h3>
      <table class="classic">
        <thead><tr><th>Service</th><th>Bookings</th><th>Revenue</th></tr></thead>
        <tbody>
        <?php foreach ($topServices as $t): ?>
          <tr>
            <td><?= esc($t['title_en']) ?></td>
            <td><?= (int)$t['bookings'] ?></td>
            <td><?= money($t['revenue']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if(empty($topServices)): ?><tr><td colspan="3" class="italic text-center">No bookings yet.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div></section>
<?= $this->endSection() ?>
