<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Working Hours &amp; Holidays</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <form method="post" action="<?= site_url('admin/hours') ?>" class="card mb-3">
      <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
      <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
      <h3>Weekly Schedule</h3>
      <table class="classic">
        <thead><tr><th>Day</th><th>Open</th><th>Close</th><th>Slot (min)</th><th>Max/Slot</th><th>Closed</th></tr></thead>
        <tbody>
        <?php foreach ($hours as $h): ?>
          <tr>
            <td><strong><?= $days[$h['day_of_week']] ?></strong></td>
            <td><input type="time" name="hours[<?= $h['id'] ?>][start_time]" value="<?= esc($h['start_time']) ?>" class="form-control"></td>
            <td><input type="time" name="hours[<?= $h['id'] ?>][end_time]" value="<?= esc($h['end_time']) ?>" class="form-control"></td>
            <td><input type="number" min="15" step="15" name="hours[<?= $h['id'] ?>][slot_minutes]" value="<?= $h['slot_minutes'] ?>" class="form-control"></td>
            <td><input type="number" min="1" name="hours[<?= $h['id'] ?>][max_per_slot]" value="<?= $h['max_per_slot'] ?>" class="form-control"></td>
            <td><input type="checkbox" name="hours[<?= $h['id'] ?>][is_closed]" <?= $h['is_closed']?'checked':'' ?>></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <button class="btn mt-3">Save Schedule</button>
    </form>

    <div class="card">
      <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
      <h3>Holidays / Days Off</h3>
      <form method="post" action="<?= site_url('admin/hours/holiday') ?>" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end">
        <div class="form-group" style="margin:0"><label>Date</label><input type="date" name="date" class="form-control" required></div>
        <div class="form-group" style="margin:0;flex:1;min-width:200px"><label>Reason</label><input name="reason" class="form-control" placeholder="Diwali · Doctor unavailable, etc."></div>
        <button class="btn btn-sm">+ Add Holiday</button>
      </form>
      <?php if ($holidays): ?>
        <table class="classic mt-3">
          <thead><tr><th>Date</th><th>Reason</th><th></th></tr></thead>
          <tbody>
          <?php foreach($holidays as $h): ?>
            <tr>
              <td><?= esc($h['date']) ?></td>
              <td><?= esc($h['reason']) ?></td>
              <td><a href="<?= site_url('admin/hours/holiday/delete/'.$h['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Remove?')">Remove</a></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div></section>
<?= $this->endSection() ?>
