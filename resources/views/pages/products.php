<?php
require_once __DIR__ . '/../../../app/data/products_catalog.php';

$pageTitle = 'Business Software Solutions, Enterprise ERP & Automation Products | DASA TECH';
$pageDescription = 'Explore DASA TECH business software solutions in Erode, Tamil Nadu: DASA EXPENCES, RestoPOS, Pharmacy ERP, LIMS, IoT Textile ERP, EduCore Campus ERP, Smart Home & Industrial Automation.';
$pageKeywords = 'Business Software Solutions, ERP Software Solutions, Enterprise Software Platforms, Custom ERP Development, Pharmacy Management Software, School ERP Software, Textile ERP Software, Warehouse Management Software, Smart Home Automation, Industrial IoT Solutions, E-Commerce Software';
$canonicalPath = '/products';
$ogImage = 'https://dasatech.in/assets/img/media/textile-iot-erp.jpg';
$defaultService = 'Product Demonstration & Consultation';

$faqSchema = $PRODUCTS_FAQS;

// Compute dynamic counts from dataset
$catCounts = [];
foreach ($PRODUCTS_CATEGORIES as $c) {
    $catCounts[$c['id']] = 0;
}
foreach ($PRODUCTS_ITEMS as $item) {
    $cid = $item['category_id'];
    $catCounts[$cid] = ($catCounts[$cid] ?? 0) + 1;
}
$totalPlatforms = count($PRODUCTS_ITEMS);
$totalCategories = count($PRODUCTS_CATEGORIES);

// Structured Data: BreadcrumbList + ItemList + Organization
$itemListElements = [];
foreach ($PRODUCTS_ITEMS as $idx => $p) {
    $itemUrl = $p['external'] ? $p['url'] : ('https://dasatech.in' . $p['url']);
    $itemListElements[] = [
        '@type' => 'ListItem',
        'position' => $idx + 1,
        'name' => $p['name'],
        'url' => $itemUrl,
    ];
}

$schemaJson = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            'name' => 'DASA TECH Software Solutions',
            'url' => 'https://dasatech.in',
            'logo' => 'https://dasatech.in/assets/img/brand/dasa-wordmark.png',
            'telephone' => '+91-76399-30148',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Erode',
                'addressRegion' => 'Tamil Nadu',
                'addressCountry' => 'IN',
            ],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://dasatech.in/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => 'https://dasatech.in/products'],
            ],
        ],
        [
            '@type' => 'ItemList',
            'name' => 'DASA TECH Software & Automation Product Directory',
            'numberOfItems' => $totalPlatforms,
            'itemListElement' => $itemListElements,
        ],
    ],
];

include __DIR__ . '/../../layouts/header.php';
?>
<link rel="stylesheet" href="/assets/css/products-directory.css?v=20261227" />

<div class="products-hub min-h-screen pt-16 sm:pt-20">

  <!-- BREADCRUMB -->
  <nav aria-label="Breadcrumb" class="bg-white border-b border-[#EFE6D8]">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-3 flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
      <ol class="flex flex-wrap items-center gap-2 text-slate-500">
        <li><a href="/" class="hover:text-amber-700 font-semibold">Home</a></li>
        <li aria-hidden="true">/</li>
        <li class="text-[#141017] font-bold" aria-current="page">Products</li>
      </ol>
      <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 font-bold text-[11px] uppercase tracking-wider">
        Software Platforms &amp; Smart Automation
      </span>
    </div>
  </nav>

  <!-- SECTION 1: PREMIUM EDITORIAL HERO -->
  <section class="bg-gradient-to-b from-white via-[#FAF7F2] to-[#FAF7F2] border-b border-[#EFE6D8]">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-12 sm:py-16 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-7 space-y-5">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-mono font-bold uppercase tracking-wider">
          <?= icon('layers', 'w-3.5 h-3.5 text-amber-600') ?>
          <span>DASA TECH PRODUCT PORTFOLIO</span>
        </div>

        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-[#141017] tracking-tight leading-[1.08]">
          Technology That Moves Your <span class="text-color-shift">Business Forward.</span>
        </h1>

        <p class="font-display font-bold text-lg sm:text-xl text-slate-800 leading-snug">
          Discover intelligent software, enterprise ERP platforms and smart automation solutions designed to simplify operations and accelerate business growth.
        </p>

        <p class="text-slate-600 text-base leading-relaxed max-w-2xl">
          From business management and industry-specific ERP to AI-powered platforms and IoT automation, DASA TECH builds technology for real-world business challenges.
        </p>

        <!-- 3 Verified Portfolio Statistics -->
        <div class="grid grid-cols-3 gap-3 sm:gap-4 pt-2 max-w-xl">
          <div class="rounded-2xl bg-white border border-[#EFE6D8] p-3.5 sm:p-4 shadow-2xs">
            <div class="font-display font-black text-xl sm:text-2xl text-[#141017]"><?= $totalPlatforms ?></div>
            <div class="text-[11px] sm:text-xs font-semibold text-slate-600">Software Platforms</div>
          </div>
          <div class="rounded-2xl bg-white border border-[#EFE6D8] p-3.5 sm:p-4 shadow-2xs">
            <div class="font-display font-black text-xl sm:text-2xl text-amber-700"><?= $totalCategories ?></div>
            <div class="text-[11px] sm:text-xs font-semibold text-slate-600">Product Categories</div>
          </div>
          <div class="rounded-2xl bg-white border border-[#EFE6D8] p-3.5 sm:p-4 shadow-2xs">
            <div class="font-display font-black text-xl sm:text-2xl text-[#141017]">Multiple</div>
            <div class="text-[11px] sm:text-xs font-semibold text-slate-600">Industry Solutions</div>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-3.5 pt-2">
          <a href="#product-explorer" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shadow-lg hover:scale-[1.02] transition-transform">
            <span>Explore Products</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a href="#custom-enquiry" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white border border-[#E5DCCD] hover:border-amber-400 text-[#141017] font-display font-bold text-sm transition-colors">
            <span>Discuss Your Requirements</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-5">
        <div class="rounded-3xl bg-white border border-[#EFE6D8] p-3 shadow-xl">
          <div class="rounded-2xl overflow-hidden aspect-[16/10] bg-[#141017]">
            <img
              src="/assets/img/media/textile-iot-erp.jpg"
              alt="DASA TECH enterprise ERP and industrial software platforms"
              width="1200"
              height="750"
              loading="eager"
              fetchpriority="high"
              class="w-full h-full object-cover"
            />
          </div>
          <div class="px-3 pt-3 pb-1 flex items-center justify-between text-xs font-mono text-slate-600">
            <span>Built in Erode, Tamil Nadu</span>
            <a href="tel:+917639930148" class="font-bold text-amber-800 hover:underline">+91 76399 30148</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 2: PROMINENT PRODUCT SEARCH -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 -mt-6 relative z-20">
    <div class="rounded-2xl bg-white border border-[#EFE6D8] shadow-lg p-3 sm:p-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
      <div class="relative flex-1 flex items-center">
        <span class="absolute left-4 text-slate-400 pointer-events-none"><?= icon('search', 'w-5 h-5') ?></span>
        <input
          id="product-search-input"
          type="search"
          aria-label="Search products, industries or business solutions"
          placeholder="Search products, industries or business solutions..."
          class="w-full pl-12 pr-10 py-3 rounded-xl bg-[#FAF7F2] border border-[#E5DCCD] text-sm text-[#141017] focus:outline-none focus:border-amber-500"
        />
        <button
          id="product-search-clear"
          type="button"
          aria-label="Clear search"
          class="hidden absolute right-3 px-2 py-1 rounded-lg bg-slate-200 hover:bg-slate-300 text-[11px] font-mono font-bold text-[#141017] cursor-pointer"
        >Clear</button>
      </div>
      <div class="flex flex-wrap gap-1.5 text-[11px] font-mono px-1">
        <?php foreach (['Pharmacy', 'Restaurant', 'Textile', 'SmartHome', 'Expenses'] as $hint): ?>
          <button type="button" data-search-hint="<?= htmlspecialchars($hint) ?>" class="px-2.5 py-1.5 rounded-lg bg-[#FAF7F2] hover:bg-amber-50 border border-[#EFE6D8] text-slate-700 cursor-pointer">
            <?= htmlspecialchars($hint) ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- SECTION 3: 5-CATEGORY EXPLORER -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-14 sm:py-16 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
      <div class="space-y-1">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">BROWSE BY SOLUTION AREA</span>
        <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Category Explorer</h2>
      </div>
      <span class="text-xs font-mono text-slate-500">Click any category to filter platforms below</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
      <?php foreach ($PRODUCTS_CATEGORIES as $cat): $cnt = $catCounts[$cat['id']] ?? 0; ?>
        <button
          type="button"
          data-category-jump="<?= htmlspecialchars($cat['id']) ?>"
          class="ph-card text-left rounded-2xl p-5 flex flex-col justify-between gap-4 cursor-pointer"
        >
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center">
                <?= icon($cat['icon'], 'w-5 h-5') ?>
              </div>
              <span class="px-2.5 py-1 rounded-full bg-[#FAF7F2] border border-[#EFE6D8] font-mono text-[11px] font-bold text-[#141017]">
                <?= $cnt ?> <?= $cnt === 1 ? 'Product' : 'Products' ?>
              </span>
            </div>
            <h3 class="font-display font-black text-base text-[#141017] leading-snug"><?= htmlspecialchars($cat['name']) ?></h3>
            <p class="text-xs text-slate-600 leading-relaxed"><?= htmlspecialchars($cat['desc']) ?></p>
          </div>
          <div class="flex items-center gap-1.5 text-xs font-display font-bold text-amber-700 pt-1">
            <span>Explore Category</span>
            <?= icon('arrow-right', 'w-3.5 h-3.5') ?>
          </div>
        </button>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- SECTION 4: PRODUCT EXPLORER -->
  <section id="product-explorer" class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 pb-16 space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 border-b border-[#EFE6D8] pb-6">
      <div class="space-y-1">
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Explore Our Software Platforms</h2>
        <p class="text-sm sm:text-base text-slate-600">Find the right technology for your business, industry and operational requirements.</p>
      </div>
      <div class="flex items-center gap-3">
        <span id="explorer-results-count" class="text-xs font-mono font-bold text-slate-600">Showing <?= $totalPlatforms ?> of <?= $totalPlatforms ?></span>
        <button id="explorer-reset-btn" type="button" class="hidden px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 font-mono text-xs font-bold cursor-pointer">
          Reset Filters
        </button>
      </div>
    </div>

    <!-- Filter & Sort Bar -->
    <div class="space-y-4">
      <!-- Category Pills (Horizontal scroll on mobile) -->
      <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none" role="tablist" aria-label="Product Categories">
        <button type="button" data-filter-cat="all" class="px-4 py-2 rounded-xl text-xs font-display font-bold shrink-0 cursor-pointer bg-[#141017] text-white">
          All Products (<?= $totalPlatforms ?>)
        </button>
        <?php foreach ($PRODUCTS_CATEGORIES as $cat): ?>
          <button type="button" data-filter-cat="<?= htmlspecialchars($cat['id']) ?>" class="px-4 py-2 rounded-xl text-xs font-display font-bold shrink-0 cursor-pointer bg-white border border-[#EFE6D8] text-[#141017] hover:border-amber-400">
            <?= htmlspecialchars($cat['short']) ?> (<?= $catCounts[$cat['id']] ?? 0 ?>)
          </button>
        <?php endforeach; ?>
      </div>

      <!-- Secondary Filters: Industry, Availability, Sort -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <select id="filter-industry" aria-label="Filter by Industry" class="px-3.5 py-2.5 rounded-xl bg-white border border-[#EFE6D8] text-xs font-semibold text-[#141017] focus:outline-none focus:border-amber-500">
          <option value="all">All Industries</option>
          <?php foreach ($PRODUCTS_INDUSTRIES as $ind): ?>
            <option value="<?= htmlspecialchars($ind) ?>"><?= htmlspecialchars($ind) ?></option>
          <?php endforeach; ?>
          <option value="Creative & Studio Operations">Creative &amp; Studio Operations</option>
        </select>

        <select id="filter-status" aria-label="Filter by Availability" class="px-3.5 py-2.5 rounded-xl bg-white border border-[#EFE6D8] text-xs font-semibold text-[#141017] focus:outline-none focus:border-amber-500">
          <option value="all">All Availability Statuses</option>
          <option value="Live">Live</option>
          <option value="In Development">In Development</option>
          <option value="Architecture / Concept">Architecture / Concept</option>
        </select>

        <select id="filter-sort" aria-label="Sort Products" class="px-3.5 py-2.5 rounded-xl bg-white border border-[#EFE6D8] text-xs font-semibold text-[#141017] focus:outline-none focus:border-amber-500">
          <option value="recommended">Sort: Recommended</option>
          <option value="alpha">Sort: Alphabetical (A–Z)</option>
          <option value="category">Sort: Category</option>
        </select>
      </div>
    </div>

    <!-- Product Grid (3 cols desktop, 2 cols tablet, 1 col mobile) -->
    <div id="products-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($PRODUCTS_ITEMS as $idx => $p):
        $statusClass = $p['status'] === 'Live'
          ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
          : ($p['status'] === 'In Development' ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-slate-100 text-slate-700 border-slate-200');
        $searchBlob = strtolower($p['name'] . ' ' . $p['category_label'] . ' ' . $p['industry'] . ' ' . $p['benefit'] . ' ' . $p['type'] . ' ' . implode(' ', $p['features']));
      ?>
        <article
          class="ph-card rounded-2xl overflow-hidden flex flex-col justify-between"
          data-product-card
          data-order="<?= $idx ?>"
          data-id="<?= htmlspecialchars($p['id']) ?>"
          data-name="<?= htmlspecialchars($p['name']) ?>"
          data-cat="<?= htmlspecialchars($p['category_id']) ?>"
          data-industry="<?= htmlspecialchars($p['industry']) ?>"
          data-status="<?= htmlspecialchars($p['status']) ?>"
          data-compare-group="<?= htmlspecialchars($p['compare_group']) ?>"
          data-search="<?= htmlspecialchars($searchBlob) ?>"
        >
          <div>
            <div class="relative aspect-[16/10] overflow-hidden bg-[#141017]">
              <img
                src="<?= htmlspecialchars($p['img']) ?>"
                alt="<?= htmlspecialchars($p['name']) ?> — <?= htmlspecialchars($p['industry']) ?>"
                width="800"
                height="500"
                loading="lazy"
                class="w-full h-full object-cover"
              />
              <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-mono font-bold border <?= $statusClass ?>">
                <?= htmlspecialchars($p['status']) ?>
              </span>
              <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-[#141017]/80 text-white text-[10px] font-mono">
                <?= htmlspecialchars($p['type']) ?>
              </span>
            </div>

            <div class="p-6 space-y-3">
              <div class="flex items-center justify-between gap-2 text-[11px] font-mono text-amber-800 font-bold uppercase">
                <span><?= htmlspecialchars($p['category_label']) ?></span>
              </div>
              <h3 class="font-display font-black text-xl text-[#141017] leading-snug"><?= htmlspecialchars($p['name']) ?></h3>
              <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($p['benefit']) ?></p>

              <ul class="space-y-1.5 pt-1 text-xs text-slate-700">
                <?php foreach (array_slice($p['features'], 0, 4) as $feat): ?>
                  <li class="flex items-start gap-2">
                    <span class="text-emerald-600 shrink-0 mt-0.5"><?= icon('check', 'w-3.5 h-3.5') ?></span>
                    <span><?= htmlspecialchars($feat) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>

          <div class="px-6 pb-6 pt-3 border-t border-[#F3ECE1] space-y-3">
            <div class="flex flex-wrap items-center gap-2">
              <a
                href="<?= htmlspecialchars($p['url']) ?>"
                <?= $p['external'] ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#141017] hover:bg-amber-700 text-white font-display font-bold text-xs transition-colors"
              >
                <span><?= htmlspecialchars($p['cta']) ?></span>
                <?= icon($p['external'] ? 'external-link' : 'arrow-right', 'w-3.5 h-3.5') ?>
              </a>
              <button
                type="button"
                data-enquire-product="<?= htmlspecialchars($p['name']) ?>"
                class="px-3.5 py-2.5 rounded-xl bg-[#FAF7F2] hover:bg-amber-50 border border-[#E5DCCD] text-[#141017] font-display font-bold text-xs cursor-pointer transition-colors"
              >
                Request Demo
              </button>
            </div>

            <label class="flex items-center gap-2 text-[11px] font-mono text-slate-500 cursor-pointer select-none">
              <input type="checkbox" class="compare-checkbox rounded border-slate-300 text-amber-600" data-compare-id="<?= htmlspecialchars($p['id']) ?>" />
              <span>Compare in category (up to 3)</span>
            </label>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- Empty State -->
    <div id="products-empty-state" class="hidden rounded-3xl bg-white border border-[#EFE6D8] p-12 text-center space-y-4">
      <div class="font-display font-black text-2xl text-[#141017]">No Matching Software Platforms Found</div>
      <p class="text-sm text-slate-600 max-w-md mx-auto">Try clearing your search keyword or switching filters—or contact us to discuss a custom-built solution for your business.</p>
      <div class="flex justify-center gap-3">
        <button type="button" id="empty-reset-btn" class="px-5 py-2.5 rounded-full bg-[#141017] text-white text-xs font-display font-bold cursor-pointer">Show All Products</button>
        <a href="#custom-enquiry" class="px-5 py-2.5 rounded-full bg-amber-50 border border-amber-200 text-amber-900 text-xs font-display font-bold">Discuss Custom Solution</a>
      </div>
    </div>

    <!-- SECTION 5: LIGHTWEIGHT PRODUCT COMPARISON PANEL -->
    <div id="compare-bar" class="hidden rounded-2xl bg-[#141017] text-white p-5 space-y-4 shadow-xl">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="text-xs font-mono">
          <span class="text-amber-400 font-bold">COMPARE PLATFORMS:</span>
          <span id="compare-status-text" class="text-slate-300 ml-1">Select up to 3 comparable products in the same group.</span>
        </div>
        <button type="button" id="compare-clear-btn" class="px-3 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-mono cursor-pointer">Clear Comparison</button>
      </div>
      <div id="compare-table-wrap" class="overflow-x-auto"></div>
    </div>
  </section>

  <!-- SECTION 6: INDUSTRY-BASED DISCOVERY -->
  <section class="bg-white border-y border-[#EFE6D8] py-16 sm:py-20">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-8">
      <div class="max-w-3xl space-y-2">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">FIND BY SECTOR</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Technology Built Around Your Industry</h2>
        <p class="text-sm sm:text-base text-slate-600">Select your industry below to see relevant existing platforms or discuss a tailored build.</p>
      </div>

      <div class="flex flex-wrap gap-2" id="industry-selector">
        <?php foreach ($PRODUCTS_INDUSTRIES as $idx => $ind): ?>
          <button
            type="button"
            data-ind-pick="<?= htmlspecialchars($ind) ?>"
            class="ind-pick-btn px-4 py-2 rounded-xl text-xs font-display font-bold cursor-pointer transition-colors <?= $idx === 0 ? 'bg-[#141017] text-white' : 'bg-[#FAF7F2] border border-[#EFE6D8] text-[#141017] hover:border-amber-400' ?>"
          >
            <?= htmlspecialchars($ind) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div id="industry-result-box" class="rounded-3xl bg-[#FAF7F2] border border-[#EFE6D8] p-6 sm:p-8 space-y-5"></div>
    </div>
  </section>

  <!-- SECTION 7: CUSTOM SOFTWARE CTA -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16">
    <div class="rounded-3xl bg-[#141017] text-white p-8 sm:p-12 flex flex-col lg:flex-row lg:items-center justify-between gap-8 shadow-xl">
      <div class="space-y-3 max-w-2xl">
        <span class="font-mono text-xs font-bold uppercase tracking-wider text-amber-400">CUSTOM ENGINEERING</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-white">Your Business Is Unique. Your Software Should Be Too.</h2>
        <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
          Looking for a solution beyond our existing platforms? DASA TECH develops customised ERP systems, web applications, mobile platforms and intelligent automation solutions based on your business workflows.
        </p>
      </div>
      <div class="flex flex-wrap gap-3 shrink-0">
        <a href="#custom-enquiry" class="px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shadow-lg">Discuss Your Project</a>
        <a href="/contact" class="px-6 py-3.5 rounded-full bg-white/10 border border-white/20 text-white font-display font-bold text-sm hover:bg-white/20">Request Consultation</a>
      </div>
    </div>
  </section>

  <!-- SECTION 8: 10-QUESTION FAQ -->
  <section class="bg-white border-t border-[#EFE6D8] py-16 sm:py-20">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-8">
      <div class="max-w-3xl space-y-2">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">COMMON QUESTIONS</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Product Portfolio FAQs</h2>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <?php foreach ($PRODUCTS_FAQS as $fq): ?>
          <details class="rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] open:border-amber-400 p-5 sm:p-6">
            <summary class="font-display font-bold text-base text-[#141017] cursor-pointer flex items-center justify-between gap-4 list-none">
              <span><?= htmlspecialchars($fq['q']) ?></span>
              <span class="text-amber-700 font-mono text-lg shrink-0">+</span>
            </summary>
            <p class="mt-3 pt-3 border-t border-[#EFE6D8] text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($fq['a']) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- SECTION 9: INTEGRATED ENQUIRY & DEMO SECTION -->
  <div id="custom-enquiry">
    <?php include __DIR__ . '/../partials/cta.php'; ?>
  </div>
</div>

<script>
(function () {
  var PRODUCTS = <?= json_encode($PRODUCTS_ITEMS, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;

  var state = { search: '', cat: 'all', industry: 'all', status: 'all', sort: 'recommended' };
  var grid = document.getElementById('products-grid');
  var cards = Array.prototype.slice.call(document.querySelectorAll('[data-product-card]'));
  var searchInput = document.getElementById('product-search-input');
  var clearSearchBtn = document.getElementById('product-search-clear');
  var industrySel = document.getElementById('filter-industry');
  var statusSel = document.getElementById('filter-status');
  var sortSel = document.getElementById('filter-sort');
  var countLbl = document.getElementById('explorer-results-count');
  var resetBtn = document.getElementById('explorer-reset-btn');
  var emptyState = document.getElementById('products-empty-state');

  function applyFilters() {
    var visible = [];
    var q = state.search.trim().toLowerCase();
    if (clearSearchBtn) clearSearchBtn.classList.toggle('hidden', q === '');

    cards.forEach(function (card) {
      var matchSearch = !q || card.getAttribute('data-search').indexOf(q) !== -1;
      var matchCat = state.cat === 'all' || card.getAttribute('data-cat') === state.cat;
      var matchInd = state.industry === 'all' || card.getAttribute('data-industry') === state.industry;
      var matchStatus = state.status === 'all' || card.getAttribute('data-status') === state.status;
      var show = matchSearch && matchCat && matchInd && matchStatus;
      card.classList.toggle('hidden', !show);
      if (show) visible.push(card);
    });

    visible.sort(function (a, b) {
      if (state.sort === 'alpha') return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
      if (state.sort === 'category') return a.getAttribute('data-cat').localeCompare(b.getAttribute('data-cat'));
      return parseInt(a.getAttribute('data-order'), 10) - parseInt(b.getAttribute('data-order'), 10);
    });
    visible.forEach(function (c) { grid.appendChild(c); });

    countLbl.textContent = 'Showing ' + visible.length + ' of ' + cards.length;
    emptyState.classList.toggle('hidden', visible.length > 0);
    var hasFilter = q !== '' || state.cat !== 'all' || state.industry !== 'all' || state.status !== 'all';
    resetBtn.classList.toggle('hidden', !hasFilter);

    document.querySelectorAll('[data-filter-cat]').forEach(function (b) {
      var act = b.getAttribute('data-filter-cat') === state.cat;
      b.className = act
        ? 'px-4 py-2 rounded-xl text-xs font-display font-bold shrink-0 cursor-pointer bg-[#141017] text-white'
        : 'px-4 py-2 rounded-xl text-xs font-display font-bold shrink-0 cursor-pointer bg-white border border-[#EFE6D8] text-[#141017] hover:border-amber-400';
    });
  }

  function resetAll() {
    state = { search: '', cat: 'all', industry: 'all', status: 'all', sort: 'recommended' };
    if (searchInput) searchInput.value = '';
    if (industrySel) industrySel.value = 'all';
    if (statusSel) statusSel.value = 'all';
    if (sortSel) sortSel.value = 'recommended';
    applyFilters();
  }

  if (searchInput) searchInput.addEventListener('input', function () { state.search = searchInput.value; applyFilters(); });
  if (clearSearchBtn) clearSearchBtn.addEventListener('click', function () { state.search = ''; searchInput.value = ''; applyFilters(); searchInput.focus(); });
  document.querySelectorAll('[data-search-hint]').forEach(function (b) {
    b.addEventListener('click', function () {
      state.search = b.getAttribute('data-search-hint');
      searchInput.value = state.search;
      applyFilters();
      document.getElementById('product-explorer').scrollIntoView({ behavior: 'smooth' });
    });
  });
  document.querySelectorAll('[data-filter-cat]').forEach(function (b) {
    b.addEventListener('click', function () { state.cat = b.getAttribute('data-filter-cat'); applyFilters(); });
  });
  document.querySelectorAll('[data-category-jump]').forEach(function (b) {
    b.addEventListener('click', function () {
      state.cat = b.getAttribute('data-category-jump');
      applyFilters();
      document.getElementById('product-explorer').scrollIntoView({ behavior: 'smooth' });
    });
  });
  if (industrySel) industrySel.addEventListener('change', function () { state.industry = industrySel.value; applyFilters(); });
  if (statusSel) statusSel.addEventListener('change', function () { state.status = statusSel.value; applyFilters(); });
  if (sortSel) sortSel.addEventListener('change', function () { state.sort = sortSel.value; applyFilters(); });
  if (resetBtn) resetBtn.addEventListener('click', resetAll);
  var emptyReset = document.getElementById('empty-reset-btn');
  if (emptyReset) emptyReset.addEventListener('click', resetAll);

  // Request Demo pre-fill
  document.querySelectorAll('[data-enquire-product]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var prodName = btn.getAttribute('data-enquire-product');
      var ctaSec = document.getElementById('custom-enquiry');
      var msgEl = ctaSec ? ctaSec.querySelector('textarea[name="message"]') : null;
      if (msgEl) msgEl.value = 'I would like to request a demonstration / consultation for ' + prodName + '.';
      if (ctaSec) ctaSec.scrollIntoView({ behavior: 'smooth' });
    });
  });

  // Lightweight Comparable Products Comparison (same compare_group only)
  var selectedIds = [];
  var compareBar = document.getElementById('compare-bar');
  var compareWrap = document.getElementById('compare-table-wrap');
  var compareText = document.getElementById('compare-status-text');

  function renderCompare() {
    if (selectedIds.length === 0) {
      compareBar.classList.add('hidden');
      compareWrap.innerHTML = '';
      return;
    }
    compareBar.classList.remove('hidden');
    var items = selectedIds.map(function (id) { return PRODUCTS.find(function (p) { return p.id === id; }); }).filter(Boolean);
    compareText.textContent = items.length + ' selected (same category group).';
    var html = '<table class="w-full text-left text-xs border-collapse min-w-[540px]"><thead><tr class="border-b border-white/15 text-amber-300 font-mono"><th class="py-2 pr-4">Attribute</th>';
    items.forEach(function (p) { html += '<th class="py-2 pr-4">' + p.name + '</th>'; });
    html += '</tr></thead><tbody class="divide-y divide-white/10 text-slate-200">';
    [['Purpose', 'benefit'], ['Target Industry', 'industry'], ['Availability', 'status'], ['Integrations', 'integration']].forEach(function (row) {
      html += '<tr><td class="py-2.5 pr-4 font-mono text-slate-400">' + row[0] + '</td>';
      items.forEach(function (p) { html += '<td class="py-2.5 pr-4">' + p[row[1]] + '</td>'; });
      html += '</tr>';
    });
    html += '<tr><td class="py-2.5 pr-4 font-mono text-slate-400">Key Features</td>';
    items.forEach(function (p) { html += '<td class="py-2.5 pr-4">' + p.features.slice(0, 3).join(' • ') + '</td>'; });
    html += '</tr></tbody></table>';
    compareWrap.innerHTML = html;
  }

  document.querySelectorAll('.compare-checkbox').forEach(function (cb) {
    cb.addEventListener('change', function () {
      var id = cb.getAttribute('data-compare-id');
      var item = PRODUCTS.find(function (p) { return p.id === id; });
      if (cb.checked) {
        if (selectedIds.length >= 3) { cb.checked = false; alert('You can compare up to 3 products at a time.'); return; }
        if (selectedIds.length > 0) {
          var first = PRODUCTS.find(function (p) { return p.id === selectedIds[0]; });
          if (first && item && first.compare_group !== item.compare_group) {
            cb.checked = false;
            alert('Please compare products within a similar functional category (e.g., ERPs together or Automation suites together).');
            return;
          }
        }
        selectedIds.push(id);
      } else {
        selectedIds = selectedIds.filter(function (x) { return x !== id; });
      }
      renderCompare();
    });
  });
  var clearCmp = document.getElementById('compare-clear-btn');
  if (clearCmp) clearCmp.addEventListener('click', function () {
    selectedIds = [];
    document.querySelectorAll('.compare-checkbox').forEach(function (c) { c.checked = false; });
    renderCompare();
  });

  // Industry-Based Discovery
  var indBox = document.getElementById('industry-result-box');
  function renderIndustry(ind) {
    var matches = PRODUCTS.filter(function (p) { return p.industry === ind; });
    if (matches.length === 0) {
      indBox.innerHTML = '<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4"><div><h3 class="font-display font-black text-xl text-[#141017]">Need a solution designed for your industry?</h3><p class="text-sm text-slate-600">We engineer custom software and automation tailored to ' + ind + '.</p></div><a href="#custom-enquiry" class="px-6 py-3 rounded-full bg-[#141017] text-white font-display font-bold text-xs shrink-0">Discuss a Custom Solution</a></div>';
      return;
    }
    var html = '<div class="flex flex-wrap items-center justify-between gap-2"><h3 class="font-display font-black text-xl text-[#141017]">Recommended for ' + ind + '</h3><a href="#custom-enquiry" class="text-xs font-display font-bold text-amber-700 hover:underline">Need a Custom Solution? →</a></div><div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
    matches.forEach(function (m) {
      html += '<a href="' + m.url + '"' + (m.external ? ' target="_blank" rel="noopener noreferrer"' : '') + ' class="p-5 rounded-2xl bg-white border border-[#EFE6D8] hover:border-amber-400 flex items-center justify-between gap-4 transition-colors"><div><span class="font-mono text-[10px] font-bold text-amber-700 uppercase">' + m.status + '</span><div class="font-display font-black text-base text-[#141017]">' + m.name + '</div><p class="text-xs text-slate-600 mt-1">' + m.benefit + '</p></div><span class="text-amber-700 font-bold text-sm shrink-0">→</span></a>';
    });
    html += '</div>';
    indBox.innerHTML = html;
  }

  document.querySelectorAll('.ind-pick-btn').forEach(function (b) {
    b.addEventListener('click', function () {
      var ind = b.getAttribute('data-ind-pick');
      document.querySelectorAll('.ind-pick-btn').forEach(function (x) {
        var act = x === b;
        x.className = act
          ? 'ind-pick-btn px-4 py-2 rounded-xl text-xs font-display font-bold cursor-pointer transition-colors bg-[#141017] text-white'
          : 'ind-pick-btn px-4 py-2 rounded-xl text-xs font-display font-bold cursor-pointer transition-colors bg-[#FAF7F2] border border-[#EFE6D8] text-[#141017] hover:border-amber-400';
      });
      renderIndustry(ind);
    });
  });
  renderIndustry('Healthcare & Diagnostics');
})();
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
