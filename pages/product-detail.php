<?php
$productId = $productId ?? 'dasa-expenses';

$PRODUCT_CATALOG = [
    'dasa-expenses' => ['name' => 'DASA EXPENCES SaaS', 'category' => 'Project Financial Management & FinOps', 'liveUrl' => 'https://expense.dasatech.in'],
    'expense-management' => ['name' => 'DASA EXPENCES SaaS', 'category' => 'Project Financial Management & FinOps', 'liveUrl' => 'https://expense.dasatech.in'],
    'pharmacy-erp' => ['name' => 'DASA Pharmacy ERP (PharmaPulse)', 'category' => 'Healthcare & Pharma', 'liveUrl' => 'https://pharmacy.dasatech.in/'],
    'finance-accounting' => ['name' => 'DASA LedgerFlow & GST Finance', 'category' => 'Finance & Accounting'],
    'factory-erp' => ['name' => 'IoT Textile ERP', 'category' => 'Textile & Garment IoT'],
    'warehouse-erp' => ['name' => 'DASA WMS Hub', 'category' => 'Logistics & Supply Chain'],
    'ecommerce-engine' => ['name' => 'DASA CommerceEngine', 'category' => 'E-Commerce & Retail'],
    'snapshare-social' => ['name' => 'DASA SnapFlow Studio AI', 'category' => 'Creative Media & AI Studio'],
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
$pageTitle = $productInfo['name'] . ' | DASA TECH Software Solutions';
$pageDescription = 'Discover ' . $productInfo['name'] . ' (' . $productInfo['category'] . ') by DASA TECH. Enterprise-grade software engineering, custom ERP platforms, and industrial automation designed for scale.';
$canonicalPath = '/products/' . $productId;

include __DIR__ . '/../includes/header.php';

if ($productId === 'dasa-expenses' || $productId === 'expense-management'):
    include __DIR__ . '/../includes/products/dasa-expenses-view.php';
elseif ($productId === 'pharmacy-erp'):
    include __DIR__ . '/../includes/products/pharmacy-erp-view.php';
else:
    include __DIR__ . '/../includes/products/generic-product-view.php';
endif;

include __DIR__ . '/../includes/footer.php';
?>
