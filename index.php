<?php
/**
 * DASA TECH — PHP Front Controller & Clean URL Router
 */

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$parsedPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';

// Allow PHP built-in dev server (`php -S`) to serve static files directly
if (php_sapi_name() === 'cli-server') {
    $staticFile = __DIR__ . $parsedPath;
    if ($parsedPath !== '/' && is_file($staticFile)) {
        return false;
    }
}

$path = '/' . trim($parsedPath, '/');
if ($path !== '/') {
    $path = rtrim($path, '/');
}
$currentPath = $path;

// External Product Redirects
if ($path === '/pharmacy' || $path === '/pharmacy-erp') {
    header('Location: https://pharmacy.dasatech.in/', true, 302);
    exit;
}

// Route Dispatcher
switch (true) {
    case $path === '/':
        require __DIR__ . '/pages/home.php';
        break;

    case $path === '/about':
        require __DIR__ . '/pages/about.php';
        break;

    case $path === '/services':
        require __DIR__ . '/pages/services.php';
        break;

    case preg_match('#^/services/([a-z0-9-]+)$#', $path, $m):
        $serviceId = $m[1];
        require __DIR__ . '/pages/service-detail.php';
        break;

    case $path === '/products':
        require __DIR__ . '/pages/products.php';
        break;

    case $path === '/products/erp' || $path === '/erp-development':
        require __DIR__ . '/pages/erp.php';
        break;

    case $path === '/products/iot' || $path === '/iot-development':
        require __DIR__ . '/pages/iot.php';
        break;

    case $path === '/products/ems':
        require __DIR__ . '/pages/ems.php';
        break;

    case preg_match('#^/products/([a-z0-9-]+)$#', $path, $m):
        $productId = $m[1];
        require __DIR__ . '/pages/product-detail.php';
        break;

    case $path === '/software-development' || $path === '/custom-software-development':
        require __DIR__ . '/pages/software-development.php';
        break;

    case $path === '/textile-erp':
        require __DIR__ . '/pages/textile-erp.php';
        break;

    case $path === '/industrial-automation':
        require __DIR__ . '/pages/industrial-automation.php';
        break;

    case $path === '/home-automation':
        require __DIR__ . '/pages/home-automation.php';
        break;

    case $path === '/ai-development':
        require __DIR__ . '/pages/ai-solutions.php';
        break;

    case $path === '/digital-marketing':
        require __DIR__ . '/pages/digital-marketing.php';
        break;

    case $path === '/rnd':
        require __DIR__ . '/pages/rnd.php';
        break;

    case $path === '/ecommerce':
        require __DIR__ . '/pages/ecommerce.php';
        break;

    case $path === '/automations':
        $automationId = 'home';
        require __DIR__ . '/pages/automations.php';
        break;

    case preg_match('#^/automations/([a-z0-9-]+)$#', $path, $m):
        $automationId = $m[1];
        require __DIR__ . '/pages/automations.php';
        break;

    case $path === '/projects':
        require __DIR__ . '/pages/projects.php';
        break;

    case preg_match('#^/projects/([a-z0-9-]+)$#', $path, $m):
        $projectId = $m[1];
        require __DIR__ . '/pages/project-detail.php';
        break;

    case $path === '/blog':
        require __DIR__ . '/pages/blog.php';
        break;

    case $path === '/blog/current-erp-situation-south-india' || $path === '/blog/erp-situation-south-india':
        require __DIR__ . '/pages/blog-erp-south-india.php';
        break;

    case preg_match('#^/blog/([a-z0-9-]+)$#', $path, $m):
        $slug = $m[1];
        require __DIR__ . '/pages/blog-post.php';
        break;

    case $path === '/careers':
        require __DIR__ . '/pages/careers.php';
        break;

    case $path === '/contact':
        require __DIR__ . '/pages/contact.php';
        break;

    case $path === '/team':
        require __DIR__ . '/pages/team.php';
        break;

    case $path === '/privacy':
        require __DIR__ . '/pages/privacy.php';
        break;

    case $path === '/terms':
        require __DIR__ . '/pages/terms.php';
        break;

    case $path === '/security':
        require __DIR__ . '/pages/security.php';
        break;

    default:
        http_response_code(404);
        require __DIR__ . '/pages/home.php';
        break;
}
