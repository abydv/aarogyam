<!doctype html>
<html><head>
<meta charset="utf-8">
<title>Invoice <?= esc($bill['invoice_number']) ?></title>
<link rel="stylesheet" href="<?= asset('css/vintage.css') ?>">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Cormorant+Garamond:wght@400;500&display=swap" rel="stylesheet">
<style>body{background:#fff;margin:0;padding:0}</style>
</head><body onload="window.print()">
<?= $this->include('bill/_body') ?>
</body></html>
