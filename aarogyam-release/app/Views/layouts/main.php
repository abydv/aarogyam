<?php $lang = site_lang(); ?>
<!doctype html>
<html lang="<?= $lang ?>" class="<?= $lang ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?= $this->include('layouts/_seo') ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Tiro+Devanagari+Sanskrit:ital@0;1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/vintage.css') ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="alternate" hreflang="en" href="<?= base_url('lang/en') ?>">
<link rel="alternate" hreflang="hi" href="<?= base_url('lang/hi') ?>">
<link rel="alternate" hreflang="x-default" href="<?= base_url('/') ?>">
</head>
<body>
<?php if (setting('seo.google_tag_manager','')): ?>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= esc(setting('seo.google_tag_manager')) ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<?php endif; ?>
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
<a href="https://wa.me/<?= esc(preg_replace('/\D/','', setting('contact.whatsapp','+919876543210'))) ?>?text=Namaste!%20I%20would%20like%20to%20know%20more%20about%20your%20therapies." target="_blank" rel="noopener" class="whatsapp-fab" aria-label="Chat on WhatsApp">
  <i class="fa-brands fa-whatsapp"></i>
</a>
<script src="<?= asset('js/site.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
