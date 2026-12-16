<?php
$automationId = $automationId ?? 'home';
$productId = $automationId . '-automation';
if (strpos($automationId, '-automation') !== false) {
    $productId = $automationId;
}
include __DIR__ . '/product-detail.php';
