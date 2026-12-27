<?php
/**
 * Merged Product Detail Registry (15 products routed via /products/<slug>)
 * Note: LIMS (/services/laboratory-management-system) & RestoPOS (/products/restopos) have dedicated standalone pages.
 */
return array_merge(
    require __DIR__ . '/automation_1_4.php',
    require __DIR__ . '/automation_5_7.php',
    require __DIR__ . '/business_erp_8_12.php',
    require __DIR__ . '/platforms_15_17.php'
);
