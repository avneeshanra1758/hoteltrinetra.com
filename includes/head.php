<?php
if (!isset($site)) {
    require_once __DIR__ . '/../config/site.php';
}

$page_title       = $page_title       ?? ($site['name'] . ' | Hotel in Manali');
$page_description = $page_description ?? ('Hotel Trinetra in Manali offers comfortable rooms and warm hospitality. Enquire for room booking via WhatsApp or phone.');
$page_canonical   = $page_canonical   ?? ($site['domain'] . '/' . current_page());
$page_og_image    = $page_og_image    ?? ($site['domain'] . '/' . ltrim($site['og_image'], '/'));
$body_class       = $body_class       ?? '';
$hero_transparent = $hero_transparent ?? false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($page_description) ?>">
    <link rel="canonical" href="<?= e($page_canonical) ?>">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($site['name']) ?>">
    <meta property="og:title" content="<?= e($page_title) ?>">
    <meta property="og:description" content="<?= e($page_description) ?>">
    <meta property="og:url" content="<?= e($page_canonical) ?>">
    <meta property="og:image" content="<?= e($page_og_image) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($page_title) ?>">
    <meta name="twitter:description" content="<?= e($page_description) ?>">
    <meta name="twitter:image" content="<?= e($page_og_image) ?>">

    <link rel="icon" type="image/png" sizes="32x32" href="<?= asset('assets/favicon/favicon-32.png') ?>">
    <link rel="icon" type="image/png" sizes="48x48" href="<?= asset('assets/favicon/favicon-48.png') ?>">
    <link rel="apple-touch-icon" href="<?= asset('assets/favicon/favicon-180.png') ?>">
    <link rel="shortcut icon" href="<?= asset('favicon.ico') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/animations.css') ?>">
    <noscript>
        <style>
            .reveal,
            .reveal-stagger > * {
                opacity: 1 !important;
                transform: none !important;
            }
        </style>
    </noscript>
    <script>document.documentElement.classList.add("js");</script>

    <?php if (!empty($include_schema)): ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Hotel",
        "name": <?= json_encode($site['name'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>,
        "description": <?= json_encode($page_description, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>,
        "url": <?= json_encode($site['domain'], JSON_UNESCAPED_SLASHES) ?>,
        "telephone": <?= json_encode($site['phone'], JSON_UNESCAPED_UNICODE) ?>,
        "email": <?= json_encode($site['email'], JSON_UNESCAPED_SLASHES) ?>,
        "image": <?= json_encode($page_og_image, JSON_UNESCAPED_SLASHES) ?>,
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Kanyal Road, Rangri, Simsa Village",
            "addressLocality": "Manali",
            "addressRegion": "Himachal Pradesh",
            "postalCode": "175131",
            "addressCountry": "IN"
        }
    }
    </script>
    <?php endif; ?>
</head>
<body class="<?= e($body_class) ?><?= $hero_transparent ? ' has-transparent-header' : '' ?>">
<a class="skip-link" href="#main-content">Skip to content</a>
