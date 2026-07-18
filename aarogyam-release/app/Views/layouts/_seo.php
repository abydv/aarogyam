<?php
/**
 * SEO Head partial — include inside <head>
 * Variables (all optional):
 *   $seo_title, $seo_desc, $seo_keywords, $seo_image, $seo_type, $seo_canonical, $seo_schema (array or JSON)
 */
$title    = $seo_title    ?? setting('seo.title');
$desc     = $seo_desc     ?? setting('seo.description');
$keywords = $seo_keywords ?? setting('seo.keywords');
$image    = $seo_image    ?? setting('seo.og_image');
if ($image && !preg_match('#^https?://#', $image)) $image = base_url($image);
$type     = $seo_type ?? 'website';
$url      = $seo_canonical ?? current_url();
$siteName = setting('site.name','Kesav Aarogyam');
$ga = setting('seo.google_analytics','');
$gtm = setting('seo.google_tag_manager','');
$gv = setting('seo.google_verification','');
$bv = setting('seo.bing_verification','');
?>
<title><?= esc($title) ?></title>
<meta name="description" content="<?= esc($desc) ?>">
<meta name="keywords" content="<?= esc($keywords) ?>">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="author" content="<?= esc($siteName) ?>">
<link rel="canonical" href="<?= esc($url) ?>">

<!-- Open Graph -->
<meta property="og:site_name" content="<?= esc($siteName) ?>">
<meta property="og:type" content="<?= esc($type) ?>">
<meta property="og:title" content="<?= esc($title) ?>">
<meta property="og:description" content="<?= esc($desc) ?>">
<meta property="og:url" content="<?= esc($url) ?>">
<?php if ($image): ?><meta property="og:image" content="<?= esc($image) ?>"><?php endif; ?>
<meta property="og:locale" content="<?= site_lang()==='hi'?'hi_IN':'en_IN' ?>">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= esc($title) ?>">
<meta name="twitter:description" content="<?= esc($desc) ?>">
<?php if ($image): ?><meta name="twitter:image" content="<?= esc($image) ?>"><?php endif; ?>

<?php if ($gv): ?><meta name="google-site-verification" content="<?= esc($gv) ?>"><?php endif; ?>
<?php if ($bv): ?><meta name="msvalidate.01" content="<?= esc($bv) ?>"><?php endif; ?>

<!-- Schema: Organization / LocalBusiness -->
<script type="application/ld+json">
<?= json_encode([
  '@context' => 'https://schema.org',
  '@type' => setting('seo.schema_business_type','MedicalOrganization'),
  'name' => $siteName,
  'url' => base_url('/'),
  'logo' => setting('site.logo') ? base_url(setting('site.logo')) : base_url('assets/img/logo.png'),
  'description' => $desc,
  'telephone' => setting('contact.phone'),
  'email' => setting('contact.email'),
  'address' => ['@type'=>'PostalAddress','streetAddress'=>setting('contact.address'),'addressCountry'=>'IN'],
  'sameAs' => array_values(array_filter([setting('social.facebook'), setting('social.instagram_url'), setting('social.youtube'), setting('social.twitter')])),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>

<?php if (!empty($seo_schema)): ?>
<script type="application/ld+json">
<?= is_string($seo_schema) ? $seo_schema : json_encode($seo_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
<?php endif; ?>

<?php if ($gtm): ?>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= esc($gtm) ?>');</script>
<?php endif; ?>
<?php if ($ga): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= esc($ga) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= esc($ga) ?>');</script>
<?php endif; ?>
