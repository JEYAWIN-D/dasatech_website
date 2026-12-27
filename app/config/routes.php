<?php
/**
 * DASA TECH — Centralized Application Routes
 * Returns an associative configuration for exact routes, pattern routes, and redirects.
 */
return [
    'redirects' => [
        '/pharmacy'     => 'https://pharmacy.dasatech.in/',
        '/pharmacy-erp' => 'https://pharmacy.dasatech.in/',
    ],
    'exact' => [
        '/'                                     => 'resources/views/pages/home.php',
        '/about'                                => 'resources/views/pages/about.php',
        '/services'                             => 'resources/views/pages/services.php',
        '/services/laboratory-management-system' => 'resources/views/pages/laboratory-management-system.php',
        '/products'                             => 'resources/views/pages/products.php',
        '/products/restopos'                    => 'resources/views/pages/restopos.php',
        '/products/erp'                         => 'resources/views/pages/erp.php',
        '/erp-development'                      => 'resources/views/pages/erp.php',
        '/products/iot'                         => 'resources/views/pages/iot.php',
        '/iot-development'                      => 'resources/views/pages/iot.php',
        '/products/ems'                         => 'resources/views/pages/ems.php',
        '/software-development'                 => 'resources/views/pages/software-development.php',
        '/custom-software-development'          => 'resources/views/pages/software-development.php',
        '/textile-erp'                          => 'resources/views/pages/textile-erp.php',
        '/industrial-automation'                => 'resources/views/pages/industrial-automation.php',
        '/home-automation'                      => 'resources/views/pages/home-automation.php',
        '/ai-development'                       => 'resources/views/pages/ai-solutions.php',
        '/digital-marketing'                    => 'resources/views/pages/digital-marketing.php',
        '/rnd'                                  => 'resources/views/pages/rnd.php',
        '/ecommerce'                            => 'resources/views/pages/ecommerce.php',
        '/projects'                             => 'resources/views/pages/projects.php',
        '/blog'                                 => 'resources/views/pages/blog.php',
        '/blog/current-erp-situation-south-india' => 'resources/views/pages/blog-erp-south-india.php',
        '/blog/erp-situation-south-india'       => 'resources/views/pages/blog-erp-south-india.php',
        '/careers'                              => 'resources/views/pages/careers.php',
        '/contact'                              => 'resources/views/pages/contact.php',
        '/team'                                 => 'resources/views/pages/team.php',
        '/privacy'                              => 'resources/views/pages/privacy.php',
        '/terms'                                => 'resources/views/pages/terms.php',
        '/security'                             => 'resources/views/pages/security.php',
        '/api/contact'                          => 'app/controllers/contact.php',
        '/api/contact.php'                      => 'app/controllers/contact.php',
    ],
];
