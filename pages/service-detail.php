<?php
require_once __DIR__ . '/../includes/services/catalog.php';
require_once __DIR__ . '/../includes/services/shared-sections.php';

$serviceId = $serviceId ?? 'custom-erp';
$srv = $SERVICES_CATALOG[$serviceId] ?? $SERVICES_CATALOG['custom-erp'];

// Map alias slugs to their primary unique layout file
$layoutMap = [
    'mobile-app-development' => 'web-mobile',
    'erp-solutions' => 'custom-erp',
    'industrial-automation' => 'iot-solutions',
];
$layoutSlug = $layoutMap[$srv['id']] ?? $srv['id'];
$layoutFile = __DIR__ . '/../includes/services/layouts/' . $layoutSlug . '.php';
if (!is_file($layoutFile)) {
    $layoutFile = __DIR__ . '/../includes/services/layouts/software-development.php';
}

$pageTitle = $srv['seo_title'] ?? ($srv['title'] . ' | DASA TECH Software Solutions');
$pageDescription = $srv['seo_desc'] ?? $srv['intro'];
$pageKeywords = $srv['seo_keywords'] ?? ($srv['title'] . ', DASA TECH, Erode, Tamil Nadu');
$canonicalPath = '/services/' . $srv['id'];
$ogImage = 'https://dasatech.in' . ($srv['img'] ?? '/assets/img/services/software-development.jpg');

$schemaJson = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://dasatech.in/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => 'https://dasatech.in/services'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $srv['title'], 'item' => 'https://dasatech.in' . $canonicalPath],
            ],
        ],
        [
            '@type' => 'Service',
            'name' => $srv['title'],
            'serviceType' => $srv['category'],
            'description' => $srv['seo_desc'] ?? $srv['intro'],
            'provider' => [
                '@type' => 'Organization',
                'name' => 'DASA TECH Software Solutions',
                'url' => 'https://dasatech.in',
                'telephone' => '+91-76399-30148',
            ],
            'areaServed' => ['@type' => 'State', 'name' => 'Tamil Nadu, India'],
        ],
        [
            '@type' => 'WebPage',
            'name' => $pageTitle,
            'url' => 'https://dasatech.in' . $canonicalPath,
            'description' => $pageDescription,
        ],
    ],
];

$faqSchema = [];
foreach ($srv['faqs'] ?? [] as $fq) {
    $faqSchema[] = ['q' => $fq['q'], 'a' => $fq['a']];
}

include __DIR__ . '/../includes/header.php';
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] pt-16 sm:pt-20">
  <?php include $layoutFile; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
