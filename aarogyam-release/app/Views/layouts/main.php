<?php $lang = site_lang(); ?>
<!doctype html>
<html lang="<?= $lang ?>" class="<?= $lang ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= esc($title ?? lang('App.siteName')) ?> · <?= esc(lang('App.siteName')) ?></title>
<meta name="description" content="<?= esc(lang('App.siteTagline')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Tiro+Devanagari+Sanskrit:ital@0;1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/vintage.css') ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
<?= $this->include('layouts/_ribbon') ?>
<?= $this->include('layouts/_header') ?>

<main>
<?php if (session()->getFlashdata('success')): ?>
  <div class="container mt-3"><div class="flash success"><?= esc(session()->getFlashdata('success')) ?></div></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="container mt-3"><div class="flash error"><?= esc(session()->getFlashdata('error')) ?></div></div>
<?php endif; ?>

<?= $this->renderSection('content') ?>
</main>

<?= $this->include('layouts/_footer') ?>
<script src="<?= asset('js/site.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
