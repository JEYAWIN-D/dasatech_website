<?php
/**
 * DASA TECH — Centralized Schema.org JSON-LD & Entity Disambiguation Builders
 */

function seo_organization_schema() {
    return [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => ['Organization', 'LocalBusiness', 'ProfessionalService'],
                '@id' => 'https://dasatech.in/#organization',
                'name' => 'DASA TECH',
                'legalName' => 'DASA TECH Software Solutions',
                'alternateName' => ['DASA TECH India', 'DASA TECH Erode'],
                'url' => 'https://dasatech.in',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => 'https://dasatech.in/favicon-512x512.png',
                    'width' => 512,
                    'height' => 512,
                ],
                'image' => 'https://dasatech.in/dasa-wordmark.png',
                'description' => 'DASA TECH is an Indian enterprise software, custom ERP, Industrial & Home IoT, AI automation, and B2B FinOps engineering company headquartered in Erode, Tamil Nadu, India.',
                'foundingDate' => '2025',
                'founder' => [
                    '@type' => 'Person',
                    'name' => 'Jeyawin D',
                    'jobTitle' => 'Founder & CEO',
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Erode',
                    'addressRegion' => 'Tamil Nadu',
                    'postalCode' => '638001',
                    'addressCountry' => 'IN',
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => 11.3410,
                    'longitude' => 77.7172,
                ],
                'areaServed' => [
                    ['@type' => 'Country', 'name' => 'India'],
                    ['@type' => 'Country', 'name' => 'United Kingdom'],
                    ['@type' => 'Place', 'name' => 'Europe'],
                    ['@type' => 'Place', 'name' => 'Global'],
                ],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'telephone' => '+91-76399-30148',
                    'contactType' => 'sales',
                    'areaServed' => ['IN', 'GB', 'EU'],
                    'availableLanguage' => ['English', 'Tamil'],
                ],
                'sameAs' => [
                    'https://www.linkedin.com/in/jeyawin-d/',
                    'https://signal.me/#u/dasatech.99',
                    'https://github.com/JEYAWIN-D',
                    'https://expense.dasatech.in',
                    'https://pharmacy.dasatech.in',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => 'https://dasatech.in/#website',
                'url' => 'https://dasatech.in',
                'name' => 'DASA TECH',
                'publisher' => ['@id' => 'https://dasatech.in/#organization'],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => 'https://dasatech.in/blog?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
        ],
    ];
}

function seo_breadcrumb_schema(array $items) {
    $list = [];
    foreach ($items as $idx => $item) {
        $list[] = [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'name' => $item['name'],
            'item' => $item['url'],
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $list,
    ];
}

function seo_blog_posting_schema(array $post) {
    return [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post['title'],
        'description' => $post['metaDescription'],
        'image' => 'https://dasatech.in' . $post['image'],
        'datePublished' => $post['isoDate'],
        'dateModified' => $post['isoDate'],
        'author' => [
            '@type' => 'Person',
            'name' => $post['authorName'],
            'jobTitle' => $post['authorRole'],
        ],
        'publisher' => [
            '@type' => 'Organization',
            '@id' => 'https://dasatech.in/#organization',
            'name' => 'DASA TECH',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => 'https://dasatech.in/favicon-512x512.png',
            ],
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => 'https://dasatech.in/blog/' . $post['slug'],
        ],
        'keywords' => implode(', ', $post['keywords']),
        'articleSection' => $post['category'],
    ];
}

function seo_faq_schema(array $faqs) {
    $entities = [];
    foreach ($faqs as $faq) {
        $entities[] = [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['a'],
            ],
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $entities,
    ];
}

function seo_software_schema(string $name, string $category, string $description, string $url) {
    return [
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => $name,
        'applicationCategory' => $category,
        'operatingSystem' => 'Web, Cloud, Android, iOS, Linux, Windows',
        'description' => $description,
        'url' => $url,
        'offers' => [
            '@type' => 'Offer',
            'priceCurrency' => 'INR',
            'availability' => 'https://schema.org/InStock',
        ],
        'provider' => [
            '@id' => 'https://dasatech.in/#organization',
        ],
    ];
}
