<?php
/**
 * DASA TECH — Adaptive 5-Architecture Product Experience Dispatcher
 * Routes each of the 15 /products/<slug> pages to its own bespoke layout architecture.
 */
require_once __DIR__ . '/product-mockups.php';

$statusMap = [
    'Live' => ['pill' => 'pe-pill-status--live', 'dot' => 'pe-dot--live'],
    'In Development' => ['pill' => 'pe-pill-status--dev', 'dot' => 'pe-dot--dev'],
    'Architecture / Concept' => ['pill' => 'pe-pill-status--arch', 'dot' => 'pe-dot--arch'],
];
$st = $statusMap[$pd['status']] ?? $statusMap['Architecture / Concept'];

$layoutMap = [
    'home-automation' => 'layout-smart-living.php',
    'hotel-automation' => 'layout-smart-living.php',
    'hospital-automation' => 'layout-precision-monitoring.php',
    'agri-automation' => 'layout-precision-monitoring.php',
    'cold-storage-automation' => 'layout-precision-monitoring.php',
    'industrial-automation' => 'layout-industrial-command.php',
    'office-automation' => 'layout-industrial-command.php',
    'factory-erp' => 'layout-industrial-command.php',
    'dasa-expenses' => 'layout-enterprise-saas.php',
    'pharmacy-erp' => 'layout-enterprise-saas.php',
    'finance-accounting' => 'layout-enterprise-saas.php',
    'school-erp' => 'layout-enterprise-saas.php',
    'warehouse-erp' => 'layout-digital-platform.php',
    'ecommerce-engine' => 'layout-digital-platform.php',
    'snapshare-social' => 'layout-digital-platform.php',
];
$layoutFile = $layoutMap[$pd['id']] ?? 'layout-enterprise-saas.php';
?>
<link rel="stylesheet" href="/assets/css/product-experience.css?v=20261227b" />

<div class="pe-root">
  <?php include __DIR__ . '/layouts/' . $layoutFile; ?>
  <?php include __DIR__ . '/layouts/partials-footer-band.php'; ?>
</div>
