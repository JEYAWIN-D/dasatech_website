<?php
/**
 * DASA TECH — Unified Product Detail Page Controller
 * Serves complete, product-specific enterprise presentations for all 15 /products/<slug> routes.
 */
$productId = $productId ?? 'dasa-expenses';

$aliases = [
    'expense-management' => 'dasa-expenses',
    'iot-telemetry' => 'industrial-automation',
];
if (isset($aliases[$productId])) {
    $productId = $aliases[$productId];
}

$PD_ALL = require __DIR__ . '/../../../app/data/product_details/all.php';
$pd = $PD_ALL[$productId] ?? $PD_ALL['dasa-expenses'];

$pageTitle = $pd['seo_title'] ?? ($pd['name'] . ' | DASA TECH Software Solutions');
$pageDescription = $pd['seo_desc'] ?? $pd['hero_desc'];
$canonicalPath = '/products/' . $pd['id'];
if (!empty($pd['img']) && strpos($pd['img'], 'http') !== 0) {
    $ogImage = 'https://dasatech.in' . $pd['img'];
}

$baseUrl = 'https://dasatech.in';
$schemas = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $baseUrl . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => $baseUrl . '/products'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $pd['name'], 'item' => $baseUrl . $canonicalPath],
        ],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => $pd['name'],
        'applicationCategory' => $pd['category'],
        'operatingSystem' => 'Web, Cloud, Android, iOS, Embedded IoT',
        'description' => $pageDescription,
        'url' => $baseUrl . $canonicalPath,
        'provider' => [
            '@type' => 'Organization',
            'name' => 'DASA TECH Software Solutions',
            'url' => $baseUrl,
        ],
    ],
];

if (!empty($pd['faqs'])) {
    $faqEntities = [];
    foreach ($pd['faqs'] as $f) {
        $faqEntities[] = [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $f['a'],
            ],
        ];
    }
    $schemas[] = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqEntities,
    ];
}

$schemaJson = json_encode($schemas, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

include __DIR__ . '/../../layouts/header.php';
include __DIR__ . '/../products/product-experience.php';
include __DIR__ . '/../../layouts/footer.php';
?>
