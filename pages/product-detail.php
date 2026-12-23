<?php
require_once __DIR__ . '/../includes/products/catalog.php';

$productId = $productId ?? 'dasa-expenses';

$PRODUCT_CATALOG = [
    'dasa-expenses' => ['name' => 'DASA EXPENCES SaaS', 'category' => 'Project Financial Management & FinOps', 'liveUrl' => 'https://expense.dasatech.in'],
    'expense-management' => ['name' => 'DASA EXPENCES SaaS', 'category' => 'Project Financial Management & FinOps', 'liveUrl' => 'https://expense.dasatech.in'],
    'pharmacy-erp' => ['name' => 'DASA Pharmacy ERP (PharmaPulse)', 'category' => 'Healthcare & Pharma', 'liveUrl' => 'https://pharmacy.dasatech.in/'],
    'finance-accounting' => ['name' => 'DASA LedgerFlow & GST Finance', 'category' => 'Finance & Accounting'],
    'factory-erp' => ['name' => 'IoT Textile ERP', 'category' => 'Textile & Garment IoT'],
    'warehouse-erp' => ['name' => 'DASA WMS Hub', 'category' => 'Logistics & Supply Chain'],
    'ecommerce-engine' => ['name' => 'DASA CommerceEngine', 'category' => 'E-Commerce & Retail'],
    'snapshare-social' => ['name' => 'DASA SnapShare / SnapFlow Studio AI', 'category' => 'Photography Studio & Event Management'],
    'school-erp' => ['name' => 'DASA EduCore Campus ERP', 'category' => 'Education & Academics'],
    'iot-telemetry' => ['name' => 'DASA EdgeMesh IoT', 'category' => 'Smart Automation Solutions'],
    'home-automation' => ['name' => 'DASA SmartHome Automation', 'category' => 'Smart Automation Solutions'],
    'hospital-automation' => ['name' => 'DASA Hospital & Clinical Automation', 'category' => 'Smart Automation Solutions'],
    'office-automation' => ['name' => 'DASA Office & Workplace Automation', 'category' => 'Smart Automation Solutions'],
    'hotel-automation' => ['name' => 'DASA Hotel Automation (GRMS)', 'category' => 'Smart Automation Solutions'],
    'industrial-automation' => ['name' => 'DASA Industrial Automation & Plant Telemetry', 'category' => 'Smart Automation Solutions'],
    'agri-automation' => ['name' => 'DASA AgriSmart Automation', 'category' => 'Smart Automation Solutions'],
    'cold-storage-automation' => ['name' => 'DASA Cold Storage & Refrigeration Automation', 'category' => 'Smart Automation Solutions'],
];

$productInfo = $PRODUCT_CATALOG[$productId] ?? $PRODUCT_CATALOG['dasa-expenses'];
$prod = $PRODUCTS_DETAIL_CATALOG[$productId] ?? null;

$pageTitle = $productInfo['name'] . ' | DASA TECH Software Solutions';
$pageDescription = $prod ? $prod['intro'] : ('Discover ' . $productInfo['name'] . ' (' . $productInfo['category'] . ') by DASA TECH in Erode, Tamil Nadu.');
$canonicalPath = '/products/' . $productId;
if ($prod && !empty($prod['img'])) {
    $ogImage = 'https://dasatech.in' . $prod['img'];
}

$schemaJson = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://dasatech.in/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => 'https://dasatech.in/products'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $productInfo['name'], 'item' => 'https://dasatech.in' . $canonicalPath],
            ],
        ],
        [
            '@type' => 'SoftwareApplication',
            'name' => $productInfo['name'],
            'applicationCategory' => $productInfo['category'],
            'operatingSystem' => 'Web, Android, iOS',
            'description' => $pageDescription,
            'provider' => [
                '@type' => 'Organization',
                'name' => 'DASA TECH Software Solutions',
                'url' => 'https://dasatech.in',
            ],
        ],
    ],
];

$faqSchema = [];
if ($prod && !empty($prod['faqs'])) {
    foreach ($prod['faqs'] as $fq) {
        $faqSchema[] = ['q' => $fq['q'], 'a' => $fq['a']];
    }
}

include __DIR__ . '/../includes/header.php';

if ($productId === 'dasa-expenses' || $productId === 'expense-management'):
    include __DIR__ . '/../includes/products/dasa-expenses-view.php';
elseif ($productId === 'pharmacy-erp'):
    include __DIR__ . '/../includes/products/pharmacy-erp-view.php';
else:
    if (!$prod) {
        $prod = $PRODUCTS_DETAIL_CATALOG['factory-erp'];
    }
    include __DIR__ . '/../includes/products/generic-product-view.php';
endif;

include __DIR__ . '/../includes/footer.php';
