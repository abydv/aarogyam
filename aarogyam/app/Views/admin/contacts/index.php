<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-banner"><div class="container"><h1>Contact Messages</h1>
  <div class="divider"><span class="line"></span><span class="diamond"></span><span class="line"></span></div>
</div></section>
<section><div class="container app-wrap">
  <?= $this->include('admin/_sidebar') ?>
  <div>
    <?php foreach($items as $m): ?>
      <div class="card mb-3">
        <p class="meta"><?= esc($m['created_at']) ?> · <?= $m['is_read']?'Read':'<strong>New</strong>' ?></p>
        <h4><?= esc($m['subject'] ?: 'No subject') ?></h4>
        <p><strong><?= esc($m['name']) ?></strong> — <?= esc($m['email']) ?> · <?= esc($m['phone']) ?></p>
        <p><?= nl2br(esc($m['message'])) ?></p>
      </div>
    <?php endforeach; ?>
    <?php if(empty($items)): ?><p class="italic">No messages yet.</p><?php endif; ?>
  </div>
</div></section>
<?= $this->endSection() ?>
