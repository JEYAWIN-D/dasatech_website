<?php
require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/seo.php';
$pageTitle = $pageTitle ?? 'DASA TECH — Custom ERP, IoT & AI Software India';
$pageDescription = $pageDescription ?? 'DASA TECH engineers custom ERP software, Industrial & Home IoT automation, AI voice CRM, and FinOps SaaS from Erode, Tamil Nadu for India & global enterprises.';
$pageKeywords = $pageKeywords ?? 'Custom ERP Development India, IoT Textile & Garment ERP, School Management ERP Tamil Nadu, Zero-Rewiring Smart Home Automation India, AI Call Summarization & Voice-to-Text CRM, Software Development Company in Erode, Industrial IoT Solutions Tirupur & Erode';
$canonicalPath = $canonicalPath ?? '/';
$canonicalUrl = 'https://dasatech.in' . ($canonicalPath === '/' ? '/' : rtrim($canonicalPath, '/'));
$schemaJson = $schemaJson ?? null;
$extraSchemas = $extraSchemas ?? [];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>" />
    <meta name="keywords" content="<?= htmlspecialchars($pageKeywords) ?>" />
    <meta name="author" content="DASA TECH" />
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>" />

    <!-- Official Multi-Resolution Favicon Suite -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico" />
    <link rel="shortcut icon" href="/favicon.ico" />
    <link rel="icon" type="image/png" sizes="48x48" href="/favicon-48x48.png" />
    <link rel="icon" type="image/png" sizes="192x192" href="/favicon-192x192.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png" />
    <link rel="icon" type="image/png" sizes="512x512" href="/favicon-512x512.png" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
    <link rel="manifest" href="/site.webmanifest" />
    <meta name="theme-color" content="#0E0A12" />
    <meta name="msapplication-TileColor" content="#0E0A12" />
    <meta name="msapplication-TileImage" content="/favicon-192x192.png" />

    <!-- Open Graph -->
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="DASA TECH" />
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>" />
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>" />
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>" />
    <meta property="og:image" content="https://dasatech.in/dasa-wordmark.png" />
    <meta property="og:image:secure_url" content="https://dasatech.in/dasa-wordmark.png" />
    <meta property="og:image:type" content="image/png" />
    <meta property="og:image:width" content="873" />
    <meta property="og:image:height" content="188" />
    <meta property="og:image:alt" content="DASA TECH Software Solutions Logo" />
    <meta property="og:locale" content="en_IN" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?= htmlspecialchars($pageTitle) ?>" />
    <meta name="twitter:description" content="<?= htmlspecialchars($pageDescription) ?>" />
    <meta name="twitter:image" content="https://dasatech.in/dasa-wordmark.png" />

    <!-- Geographic Coordinates (Erode, Tamil Nadu) -->
    <meta name="geo.region" content="IN-TN" />
    <meta name="geo.placename" content="Erode, Tamil Nadu, India" />
    <meta name="geo.position" content="11.3410;77.7172" />
    <meta name="ICBM" content="11.3410, 77.7172" />

    <!-- Preconnect Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Orbitron:wght@700;800;900&display=swap" rel="stylesheet" />

    <!-- Compiled Tailwind + Luxury Brand Stylesheet -->
    <link rel="stylesheet" href="/assets/css/style.css?v=20261209" />

    <!-- Entity Disambiguation Organization & LocalBusiness Schema -->
    <script type="application/ld+json"><?= json_encode(seo_organization_schema(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <?php if ($schemaJson): ?>
    <script type="application/ld+json"><?= is_string($schemaJson) ? $schemaJson : json_encode($schemaJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <?php endif; ?>
    <?php foreach ($extraSchemas as $es): ?>
    <script type="application/ld+json"><?= is_string($es) ? $es : json_encode($es, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <?php endforeach; ?>
  </head>
  <body class="font-body min-h-screen w-full max-w-[100vw] overflow-x-hidden bg-white text-slate-900 flex flex-col justify-between relative selection:bg-amber-500 selection:text-white">
<?php include __DIR__ . '/nav.php'; ?>
<div class="flex-grow">
