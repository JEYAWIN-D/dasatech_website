<?php
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /api/\n";
echo "Disallow: /data/\n";
echo "Disallow: /includes/\n\n";
echo "Sitemap: https://dasatech.in/sitemap.xml\n";
