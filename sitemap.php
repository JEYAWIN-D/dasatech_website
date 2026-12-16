<?php
header('Content-Type: application/xml; charset=utf-8');
require_once __DIR__ . '/data/blog-posts.php';

$today = date('Y-m-d');
$staticRoutes = [
    ['loc' => '/', 'priority' => '1.0', 'freq' => 'daily'],
    ['loc' => '/about', 'priority' => '0.85', 'freq' => 'monthly'],
    ['loc' => '/services', 'priority' => '0.9', 'freq' => 'weekly'],
    ['loc' => '/products', 'priority' => '0.95', 'freq' => 'daily'],
    ['loc' => '/products/dasa-expenses', 'priority' => '0.95', 'freq' => 'weekly'],
    ['loc' => '/products/pharmacy-erp', 'priority' => '0.95', 'freq' => 'weekly'],
    ['loc' => '/products/factory-erp', 'priority' => '0.9', 'freq' => 'weekly'],
    ['loc' => '/products/school-erp', 'priority' => '0.9', 'freq' => 'weekly'],
    ['loc' => '/products/home-automation', 'priority' => '0.9', 'freq' => 'weekly'],
    ['loc' => '/products/hospital-automation', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/products/office-automation', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/products/hotel-automation', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/products/industrial-automation', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/products/agri-automation', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/products/cold-storage-automation', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/products/warehouse-erp', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/products/finance-accounting', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/products/snapshare-social', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/products/ecommerce-engine', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/services/custom-erp', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/services/ai-solutions', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/services/iot-solutions', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/services/crm-solutions', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/services/web-mobile', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/services/digital-marketing', 'priority' => '0.8', 'freq' => 'weekly'],
    ['loc' => '/software-development', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/erp-development', 'priority' => '0.9', 'freq' => 'weekly'],
    ['loc' => '/textile-erp', 'priority' => '0.9', 'freq' => 'weekly'],
    ['loc' => '/iot-development', 'priority' => '0.85', 'freq' => 'weekly'],
    ['loc' => '/blog', 'priority' => '0.95', 'freq' => 'daily'],
    ['loc' => '/blog/current-erp-situation-south-india', 'priority' => '0.9', 'freq' => 'monthly'],
    ['loc' => '/projects', 'priority' => '0.8', 'freq' => 'monthly'],
    ['loc' => '/careers', 'priority' => '0.75', 'freq' => 'monthly'],
    ['loc' => '/contact', 'priority' => '0.9', 'freq' => 'monthly'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($staticRoutes as $r) {
    echo "  <url>\n";
    echo "    <loc>https://dasatech.in" . htmlspecialchars($r['loc']) . "</loc>\n";
    echo "    <lastmod>{$today}</lastmod>\n";
    echo "    <changefreq>{$r['freq']}</changefreq>\n";
    echo "    <priority>{$r['priority']}</priority>\n";
    echo "  </url>\n";
}

foreach ($BLOG_ARTICLES as $post) {
    echo "  <url>\n";
    echo "    <loc>https://dasatech.in/blog/" . htmlspecialchars($post['slug']) . "</loc>\n";
    echo "    <lastmod>" . htmlspecialchars($post['isoDate']) . "</lastmod>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>0.92</priority>\n";
    echo "  </url>\n";
}

echo "</urlset>\n";
