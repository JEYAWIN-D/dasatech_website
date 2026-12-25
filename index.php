<?php
/**
 * DASA TECH — Enterprise PHP Front Controller
 */

define('BASE_PATH', __DIR__);

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$parsedPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';

// Allow PHP built-in dev server (`php -S`) to serve static files directly
if (php_sapi_name() === 'cli-server') {
    $staticFile = BASE_PATH . $parsedPath;
    if ($parsedPath !== '/' && is_file($staticFile)) {
        return false;
    }
}

$path = '/' . trim($parsedPath, '/');
if ($path !== '/') {
    $path = rtrim($path, '/');
}
$currentPath = $path;

$routes = require BASE_PATH . '/app/config/routes.php';

// External Redirects
if (isset($routes['redirects'][$path])) {
    header('Location: ' . $routes['redirects'][$path], true, 302);
    exit;
}

// Exact Route Match
if (isset($routes['exact'][$path])) {
    require BASE_PATH . '/' . $routes['exact'][$path];
    exit;
}

// Dynamic Pattern Routes
switch (true) {
    case preg_match('#^/services/([a-z0-9-]+)$#', $path, $m):
        $serviceId = $m[1];
        require BASE_PATH . '/resources/views/pages/service-detail.php';
        break;

    case preg_match('#^/products/([a-z0-9-]+)$#', $path, $m):
        $productId = $m[1];
        require BASE_PATH . '/resources/views/pages/product-detail.php';
        break;

    case $path === '/automations':
        $automationId = 'home';
        require BASE_PATH . '/resources/views/pages/automations.php';
        break;

    case preg_match('#^/automations/([a-z0-9-]+)$#', $path, $m):
        $automationId = $m[1];
        require BASE_PATH . '/resources/views/pages/automations.php';
        break;

    case preg_match('#^/projects/([a-z0-9-]+)$#', $path, $m):
        $projectId = $m[1];
        require BASE_PATH . '/resources/views/pages/project-detail.php';
        break;

    default:
        http_response_code(404);
        require BASE_PATH . '/resources/views/pages/home.php';
        break;
}
