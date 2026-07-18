<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1><?= esc(lang('App.dashboard.history')) ?></h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('dashboard/_sidebar') ?>
  <div>
    <?php if(empty($items)): ?>
      <div class="card"><p class="italic">No treatment records available. After your appointment is completed, your Vaidya will add a treatment record here.</p></div>
    <?php else: foreach ($items as $h): ?>
      <div class="card mb-3">
        <span class="card-corner c-tl"></span><span class="card-corner c-tr"></span>
        <span class="card-corner c-bl"></span><span class="card-corner c-br"></span>
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px">
          <div>
            <h4><?= esc(tr_field($h,'service_title') ?: 'General Consultation') ?></h4>
            <p class="meta"><?= esc($h['visit_date']) ?> · Vaidya: <?= esc($h['doctor_name'] ?? '—') ?></p>
          </div>
          <span class="badge completed">Completed</span>
        </div>
        <?php if(!empty($h['diagnosis'])): ?><p><strong>Diagnosis:</strong> <?= esc($h['diagnosis']) ?></p><?php endif; ?>
        <?php if(!empty($h['prescription'])): ?><p><strong>Prescription:</strong><br><?= nl2br(esc($h['prescription'])) ?></p><?php endif; ?>
        <?php if(!empty($h['notes'])): ?><p><em><?= esc($h['notes']) ?></em></p><?php endif; ?>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div></section>
<?= $this->endSection() ?>
