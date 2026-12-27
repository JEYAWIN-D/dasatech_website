<?php
$pageTitle = 'Enterprise Software Products, DASA EXPENCES & ERP Suites | DASA TECH';
$pageDescription = 'Discover DASA TECH proprietary software products: DASA EXPENCES SaaS (expense.dasatech.in), DASA Pharmacy ERP, SmartHome & Factory Automation, SnapFlow Studio AI, Headless Commerce, and Campus ERP.';
$canonicalPath = '/products';
$schemaJson = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => 'DASA TECH Proprietary Software Product Suite',
    'brand' => ['@type' => 'Brand', 'name' => 'DASA TECH'],
    'description' => 'Enterprise ERP, DASA EXPENCES Project FinOps SaaS, AI Studio OS, Headless Commerce, and Smart IoT Automation Suites.'
];

include __DIR__ . '/../../layouts/header.php';

$PRODUCTS_CATALOG = [
    // Smart Automation Solutions
    [
        'id' => 'home-automation',
        'categoryGroup' => 'Smart Automation Solutions',
        'category' => 'HOME AUTOMATION',
        'name' => 'DASA SmartHome Automation',
        'headline' => 'Intelligent Residential Lighting, Climate, Curtains & Offline Gateway',
        'summary' => 'Centralized app and voice control for lights, fans, ACs, curtains, and security. 100% offline-first edge architecture and retrofit installation without wall hacking.',
        'tags' => ['Offline Edge Gateway', 'Voice & Touch Keypads', 'Retrofit Ready'],
        'img' => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=1200&q=90',
    ],
    [
        'id' => 'hospital-automation',
        'categoryGroup' => 'Smart Automation Solutions',
        'category' => 'HOSPITAL AUTOMATION',
        'name' => 'DASA Hospital & Clinical Automation',
        'headline' => 'Operation Theater Precision Climate, Nurse Call & Cleanroom Controls',
        'summary' => 'Clinical-grade patient room environment, laminar OT precision temperature/humidity, medical gas line alarms, and wireless IP nurse call systems with instant audio intercom.',
        'tags' => ['Nurse Call Telemetry', 'OT Cleanroom Climate', 'NABH Compliant'],
        'img' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1200&q=90',
    ],
    [
        'id' => 'office-automation',
        'categoryGroup' => 'Smart Automation Solutions',
        'category' => 'OFFICE AUTOMATION',
        'name' => 'DASA Office & Workplace Automation',
        'headline' => 'Smart Conference Rooms, Centralized HVAC & Occupancy Lighting',
        'summary' => 'Commercial workplace intelligence: one-touch meeting room launch, occupancy and daylight harvesting, centralized AC scheduling, and IAQ indoor air quality monitoring.',
        'tags' => ['Smart Meeting Rooms', 'Occupancy Lighting', 'Centralized HVAC'],
        'img' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=90',
    ],
    [
        'id' => 'hotel-automation',
        'categoryGroup' => 'Smart Automation Solutions',
        'category' => 'HOTEL AUTOMATION',
        'name' => 'DASA Hotel Automation (GRMS)',
        'headline' => 'Guest Room Management System (GRMS), Keyless Entry & Master Consoles',
        'summary' => 'Luxury hospitality tech: automated welcome scenes, keyless mobile check-in, bedside capacitive touch master panels, DND/MUR indicators, and energy cut on vacancy.',
        'tags' => ['GRMS System', 'Welcome Scenes', 'Bedside Master Glass'],
        'img' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1200&q=90',
    ],
    [
        'id' => 'industrial-automation',
        'categoryGroup' => 'Smart Automation Solutions',
        'category' => 'INDUSTRIAL AUTOMATION',
        'name' => 'DASA Industrial Automation & Plant Telemetry',
        'headline' => 'Factory Floor Motor Management, Per-Machine Metering & Safety Interlocks',
        'summary' => 'Heavy-duty industrial controls: motor and pump telemetry, per-machine energy metering, safety monitoring, light curtains, and PLC/SCADA integration.',
        'tags' => ['Per-Machine Metering', 'PLC / SCADA', 'Safety Interlocks'],
        'img' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=90',
    ],
    [
        'id' => 'agri-automation',
        'categoryGroup' => 'Smart Automation Solutions',
        'category' => 'AGRI AUTOMATION',
        'name' => 'DASA AgriSmart Automation',
        'headline' => 'Precision Soil Moisture Telemetry, Dry-Run Protection & Drip Control',
        'summary' => 'Automated drip and micro-sprinkler irrigation, dry-run pump protection, multi-depth soil probes, and solar pump remote control via LoRaWAN.',
        'tags' => ['Dry-Run Pump Protection', 'LoRaWAN Long-Range', 'Automated Fertigation'],
        'img' => 'https://images.unsplash.com/photo-1586771107445-d3ca888129ff?auto=format&fit=crop&w=1200&q=90',
    ],
    [
        'id' => 'cold-storage-automation',
        'categoryGroup' => 'Smart Automation Solutions',
        'category' => 'COLD STORAGE AUTOMATION',
        'name' => 'DASA Cold Storage & Refrigeration Automation',
        'headline' => 'Multi-Zone Temperature Logging (-40°C), Peak Load Shedding & Gas Detection',
        'summary' => 'Refrigeration energy management: multi-point data logging (-40°C to +15°C), per-freezer circuit metering, peak load shedding within safe limits, and ammonia leak alarms.',
        'tags' => ['Sub-Zero Telemetry', 'Peak Load Shedding', 'Ammonia Gas Alert'],
        'img' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=90',
    ],

    // Business Operations Suites
    [
        'id' => 'dasa-expenses',
        'categoryGroup' => 'Business Operations Suites',
        'category' => 'FINTECH & PROJECT EXPENSES',
        'name' => 'DASA EXPENCES',
        'headline' => 'From Quotation to Project Handover — Every Rupee Accounted For',
        'summary' => 'Integrated quotation versioning, advance split payments (Cash + UPI + Bank), custom % milestone billing, project expense P&L, and 6-point handover verification gate.',
        'tags' => ['Advance Split Payments', 'Quotation Versioning', 'Milestone Billing', 'Handover Gate'],
        'img' => 'https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=1200&q=90',
        'link' => 'https://expense.dasatech.in',
        'ctaText' => 'Launch Live DASA Expenses',
    ],
    [
        'id' => 'pharmacy-erp',
        'categoryGroup' => 'Business Operations Suites',
        'category' => 'HEALTHCARE & PHARMA',
        'name' => 'DASA Pharmacy ERP',
        'headline' => 'Multi-Branch Pharmacy ERP & Prescription Inventory',
        'summary' => 'Sub-second POS thermal billing, automated FIFO batch expiry alerts, Schedule H1 drug registers, and automated supplier reordering.',
        'tags' => ['FIFO Expiry', 'Schedule H1', 'POS Thermal Billing'],
        'img' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=90',
        'link' => 'https://pharmacy.dasatech.in/',
        'ctaText' => 'Launch Live Pharmacy ERP',
    ],
    [
        'id' => 'laboratory-management-system',
        'categoryGroup' => 'Business Operations Suites',
        'category' => 'HEALTHCARE & DIAGNOSTICS LIMS',
        'name' => 'DASA LIMS (Laboratory Management System)',
        'headline' => 'End-to-End Diagnostic Lab ERP — Dwaragaa Sai Diagnostics, Tirupur',
        'summary' => 'Connected LIMS unifying patient registration, Code128 barcode sample tracking, ASTM/HL7 analyzer integration, pathologist validation, bilingual QR reports, Westgard QC & reagent inventory.',
        'tags' => ['ASTM / HL7 Analyzers', 'Bilingual QR Reports', 'Westgard QC & FEFO'],
        'img' => '/assets/img/lims/hero-lab.jpg',
        'link' => '/services/laboratory-management-system',
        'ctaText' => 'Explore LIMS Architecture',
    ],
    [
        'id' => 'restopos',
        'categoryGroup' => 'Business Operations Suites',
        'category' => 'RESTAURANT POS & ERP',
        'name' => 'DASA RestoPOS',
        'headline' => 'Touchscreen Restaurant Billing, Kitchen Tokens & Cash & Bank Reconciliation',
        'summary' => 'Complete restaurant daily operations suite unifying Tamil/English touchscreen POS, kitchen tokens, parcel & catering orders, expenses, staff wages, and shift Cash & Bank reconciliation.',
        'tags' => ['Touchscreen POS', 'Kitchen Tokens', 'Cash & Bank Ledger'],
        'img' => '/assets/img/restopos/hero-pos.jpg',
        'link' => '/products/restopos',
        'ctaText' => 'Explore RestoPOS',
    ],
    [
        'id' => 'finance-accounting',
        'categoryGroup' => 'Business Operations Suites',
        'category' => 'FINANCE & ACCOUNTING',
        'name' => 'DASA LedgerFlow & GST Finance',
        'headline' => 'Double-Entry Accounting, Automated GST & Financial Ledger ERP',
        'summary' => 'Strict atomic general ledger balancing, bank statement OCR parser, automated accounts receivable aging reminders, and statutory GST returns.',
        'tags' => ['Double-Entry Core', 'Bank OCR Parser', 'GST E-Filing'],
        'img' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=1200&q=90',
    ],
    [
        'id' => 'factory-erp',
        'categoryGroup' => 'Business Operations Suites',
        'category' => 'TEXTILE & GARMENT IOT',
        'name' => 'IoT Textile ERP',
        'headline' => 'Smart Textile Mill ERP, Loom IoT Telemetry & Garment SCADA',
        'summary' => 'Real-time loom and spinning telemetry, raw yarn lot traceability, NFC piece-rate bundle tracking, automated OEE metrics, and barcode roll inventory.',
        'tags' => ['Loom IoT Telemetry', 'Yarn Lot Traceability', 'NFC Bundle MES'],
        'img' => '/assets/img/media/textile-iot-erp.jpg',
    ],
    [
        'id' => 'warehouse-erp',
        'categoryGroup' => 'Business Operations Suites',
        'category' => 'LOGISTICS & SUPPLY CHAIN',
        'name' => 'DASA WMS Hub',
        'headline' => 'Smart Warehouse Management & Bin Location Inventory ERP',
        'summary' => '3D multi-aisle bin location routing, shortest-path wave picking, handheld Android PDA barcode scanning, and continuous cycle counting.',
        'tags' => ['3D Bin Matrix', 'Shortest Wave Pick', 'Android PDA Scanners'],
        'img' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1200&q=90',
    ],

    // Standalone Platforms
    [
        'id' => 'ecommerce-engine',
        'categoryGroup' => 'Standalone Platforms',
        'category' => 'E-COMMERCE & RETAIL',
        'name' => 'DASA CommerceEngine',
        'headline' => 'Next-Gen Headless Commerce & Multi-Vendor Marketplace',
        'summary' => 'Sub-600ms edge-rendered Next.js storefront, frictionless one-click checkout, automated vendor commission splits, and retail store stock sync.',
        'tags' => ['Headless Next.js', '1-Click Checkout', 'Vendor Splits'],
        'img' => 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&w=1200&q=90',
    ],
    [
        'id' => 'snapshare-social',
        'categoryGroup' => 'Standalone Platforms',
        'category' => 'AI & PHOTOGRAPHY PLATFORM',
        'name' => 'DASA SnapFlow Studio AI',
        'headline' => 'AI-Powered Event Photo Distribution & Studio CRM Operating System',
        'summary' => 'DASA SnapFlow combines 512D facial vector AI, dynamic QR photo access, studio CRM, secure galleries, digital contracts, automated invoicing, and MinIO S3 storage into one centralized platform.',
        'tags' => ['InsightFace 512D', 'Dynamic QR Hubs', 'Studio CRM', 'MinIO S3 Vault'],
        'img' => 'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?auto=format&fit=crop&w=1200&q=90',
    ],
    [
        'id' => 'school-erp',
        'categoryGroup' => 'Standalone Platforms',
        'category' => 'EDUCATION & ACADEMICS',
        'name' => 'DASA EduCore Campus ERP',
        'headline' => 'Unified Campus Management, SIS & Academic Operating System',
        'summary' => 'Comprehensive School & College ERP bringing admissions, biometric attendance, student records, conflict-free timetables, online fee collections, gradebooks, HR, and bus GPS tracking into one platform.',
        'tags' => ['Biometric Gate Sync', 'CBSE / State Grades', 'Automated Fee Gateway', 'Fleet GPS'],
        'img' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=90',
    ],
];

$filterTabs = [
    ['id' => 'all', 'label' => 'All Categories'],
    ['id' => 'Smart Automation Solutions', 'label' => 'Smart Automation Solutions'],
    ['id' => 'Business Operations Suites', 'label' => 'Business Operations Suites'],
    ['id' => 'Standalone Platforms', 'label' => 'Standalone Platforms'],
];
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] relative overflow-hidden select-none">

  <!-- 1. HERO -->
  <section class="relative min-h-[85vh] lg:min-h-screen flex items-end pb-16 sm:pb-24 overflow-hidden bg-[#0A0D18] select-none pt-28 sm:pt-32">
    <div class="absolute inset-0 z-0 overflow-hidden" data-parallax-bg>
      <img src="/assets/img/media/textile-iot-erp.jpg" alt="DASA TECH Enterprise Software Platforms" class="w-full h-full object-cover opacity-45" />
      <div class="absolute inset-0 bg-gradient-to-t from-[#0A0D18] via-[#0A0D18]/65 to-[#0A0D18]/30 pointer-events-none"></div>
      <div class="absolute inset-0 bg-gradient-to-r from-[#0A0D18]/80 via-[#0A0D18]/40 to-transparent pointer-events-none"></div>
    </div>

    <div class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 w-full">
      <div class="flex items-center gap-3 mb-8 sm:mb-10">
        <span class="w-8 h-px bg-gradient-to-r from-amber-500 to-orange-500"></span>
        <span class="text-xs font-semibold tracking-wider text-amber-400 uppercase">Enterprise Software &amp; Automations</span>
      </div>

      <div class="mb-8 space-y-1">
        <div class="font-display font-black text-[38px] sm:text-[62px] lg:text-[78px] xl:text-[88px] text-white leading-[1.12] sm:leading-[1.08] tracking-tight pb-2 sm:pb-3">
          Enterprise Platform Systems
        </div>
        <div class="font-display font-black text-[38px] sm:text-[62px] lg:text-[78px] xl:text-[88px] text-white leading-[1.12] sm:leading-[1.08] tracking-tight pb-2 sm:pb-3">
          Engineered for <span class="text-color-shift">Global</span> Growth.
        </div>
      </div>

      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 sm:gap-10">
        <p class="text-slate-300 text-sm sm:text-base lg:text-[17px] max-w-xl leading-relaxed font-normal">
          Explore our production-ready ERP platforms, standalone cloud suites, and industry-specific software architectures.
        </p>
        <div class="flex flex-wrap items-center gap-3 shrink-0">
          <a href="#catalog" class="px-6 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 hover:from-amber-400 hover:to-rose-500 text-white font-display font-black text-sm transition-all flex items-center gap-2 group shadow-2xl shadow-amber-500/30">
            <span>Explore Platform Portfolio</span>
            <?= icon('arrow-right', 'w-4 h-4 group-hover:translate-x-0.5 transition-transform duration-300') ?>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. CATALOG HEADER & CATEGORY FILTER -->
  <section id="catalog" class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 pt-16 pb-8">
    <div class="space-y-6 pb-6 border-b border-[#EFE6D8]">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="space-y-1">
          <span class="text-xs font-bold tracking-wider text-amber-800 uppercase block">Software &amp; Automations Portfolio</span>
          <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017] tracking-tight">
            Production-Ready <span class="text-color-shift">Software Platforms</span>
          </h2>
        </div>
        <span id="products-count-label" class="text-xs font-mono font-semibold text-slate-500">
          Showing <?= count($PRODUCTS_CATALOG) ?> Platforms
        </span>
      </div>

      <div class="flex items-center gap-3 overflow-x-auto pb-2 scrollbar-none">
        <?php foreach ($filterTabs as $idx => $tab): $active = $idx === 0; ?>
          <button
            type="button"
            data-product-filter="<?= htmlspecialchars($tab['id']) ?>"
            class="px-5 py-2.5 rounded-2xl text-xs font-mono font-bold tracking-wide transition-all duration-300 shrink-0 cursor-pointer <?= $active ? 'bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white shadow-md shadow-amber-500/30' : 'text-[#64748B] hover:text-[#141017] bg-white border border-[#EFE6D8] hover:border-amber-300 hover:bg-[#FAF7F2]' ?>"
          >
            <?= htmlspecialchars($tab['label']) ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 3. PRODUCT GRID -->
  <section class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 pb-24">
    <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 items-stretch">
      <?php foreach ($PRODUCTS_CATALOG as $product):
        $isExternal = !empty($product['link']) && strpos($product['link'], 'http') === 0;
        $targetLink = $product['link'] ?? '/products/' . $product['id'];
        $ctaLabel = $product['ctaText'] ?? ($isExternal ? 'Launch Live ' . $product['name'] : 'View Architecture & Case Study');
      ?>
        <div
          data-product-card
          data-category-group="<?= htmlspecialchars($product['categoryGroup']) ?>"
          onclick="window.location.href='<?= htmlspecialchars($targetLink) ?>'"
          class="relative w-full h-[320px] sm:h-[350px] rounded-[24px] overflow-hidden border-2 border-[#EFE6D8] hover:border-amber-400 bg-[#120D16] shadow-md hover:shadow-2xl hover:shadow-amber-500/20 transition-all duration-500 cursor-pointer group select-none"
        >
          <img src="<?= htmlspecialchars($product['img']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 opacity-95 group-hover:opacity-85" />
          <div class="absolute inset-0 bg-gradient-to-t from-[#120D16]/90 via-[#120D16]/30 to-transparent pointer-events-none"></div>

          <!-- Top Badges -->
          <div class="absolute top-4 left-4 right-4 z-10 flex items-center justify-between transition-opacity duration-300 group-hover:opacity-0">
            <span class="text-[10px] font-mono font-bold text-white bg-[#120D16]/80 backdrop-blur-md px-3 py-1 rounded-full border border-white/20 uppercase tracking-wider shadow-md">
              <?= htmlspecialchars($product['category']) ?>
            </span>
            <span class="text-[9px] font-mono font-bold text-amber-300 bg-[#120D16]/90 backdrop-blur-md px-2.5 py-0.5 rounded-full border border-amber-500/40 flex items-center gap-1 shadow-md">
              <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
              <span><?= $isExternal ? 'LIVE CLOUD SYSTEM' : 'Production Ready' ?></span>
            </span>
          </div>

          <!-- Default Base Card -->
          <div class="absolute bottom-4 left-4 right-4 z-10 transition-all duration-300 group-hover:opacity-0 group-hover:pointer-events-none">
            <div class="p-4 rounded-2xl bg-[#120D16]/85 backdrop-blur-md border border-white/20 shadow-2xl flex items-center justify-between gap-3">
              <div class="space-y-0.5">
                <span class="text-[9px] font-mono font-bold text-amber-400 uppercase tracking-wider block"><?= htmlspecialchars($product['categoryGroup']) ?></span>
                <h3 class="font-display font-black text-lg sm:text-xl text-white tracking-tight leading-tight"><?= htmlspecialchars($product['name']) ?></h3>
              </div>
              <div class="w-8 h-8 rounded-full bg-gradient-to-r from-amber-500 to-rose-600 text-white flex items-center justify-center shadow-lg shrink-0 border border-amber-300/40">
                <?= icon($isExternal ? 'external-link' : 'arrow-right', 'w-4 h-4') ?>
              </div>
            </div>
          </div>

          <!-- Hover Reveal Card -->
          <div class="absolute inset-x-0 bottom-0 z-20 transition-all duration-500 translate-y-full opacity-0 group-hover:translate-y-0 group-hover:opacity-100">
            <div style="background-color: #FFFFFF;" class="p-5 sm:p-6 rounded-t-[24px] border-t-2 border-amber-500 shadow-2xl space-y-3">
              <div class="flex items-center justify-between gap-2">
                <div>
                  <span class="text-[9px] font-mono font-bold text-amber-800 uppercase tracking-wider block"><?= htmlspecialchars($product['category']) ?></span>
                  <h3 class="font-display font-black text-lg sm:text-xl text-[#0F172A]"><?= htmlspecialchars($product['name']) ?></h3>
                </div>
                <span class="text-[10px] font-mono font-bold text-amber-900 bg-amber-50 px-2.5 py-1 rounded-full border border-amber-200 shrink-0">
                  <?= $isExternal ? 'LIVE' : 'ARCHITECTURE' ?>
                </span>
              </div>

              <p class="text-xs text-[#334155] leading-relaxed font-semibold line-clamp-2"><?= htmlspecialchars($product['summary']) ?></p>

              <div class="flex flex-wrap gap-1.5 pt-0.5">
                <?php foreach ($product['tags'] as $tag): ?>
                  <span class="text-[10px] font-mono font-bold text-amber-900 bg-amber-50/80 px-2.5 py-1 rounded-md border border-amber-200/80"><?= htmlspecialchars($tag) ?></span>
                <?php endforeach; ?>
              </div>

              <div class="pt-1">
                <a
                  href="<?= htmlspecialchars($targetLink) ?>"
                  onclick="event.stopPropagation();"
                  class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 hover:from-amber-400 hover:to-rose-500 text-white font-display font-black text-xs shadow-md transition-all group/btn"
                >
                  <span><?= htmlspecialchars($ctaLabel) ?></span>
                  <?= icon($isExternal ? 'external-link' : 'arrow-right', 'w-3.5 h-3.5') ?>
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 4. CONSULTATION CTA -->
  <section class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-16 text-center">
    <div class="relative p-10 sm:p-14 rounded-[32px] border border-[#EFE6D8] bg-gradient-to-b from-[#FAF7F2] via-white to-[#FDF8EE] shadow-lg overflow-hidden space-y-4">
      <div class="text-xs font-bold tracking-wider text-amber-800 uppercase">Custom Development &amp; Deployment</div>
      <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-[#141017] font-display tracking-tight">
        Need a <span class="text-color-shift">Customized ERP</span> or Dedicated Software?
      </h2>
      <p class="text-[#64748B] max-w-xl mx-auto font-normal text-sm sm:text-base leading-relaxed">
        We customize and deploy our proprietary ERPs, mobile platforms, and e-commerce engines to match your exact business hierarchy, compliance laws, and workflows.
      </p>
      <div class="pt-2">
        <a href="/contact" class="inline-flex items-center gap-2.5 px-8 py-4 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shadow-xl shadow-orange-500/25 hover:scale-105 transition-transform">
          <span>Request Custom Development Consultation</span>
          <?= icon('arrow-up-right', 'w-4 h-4') ?>
        </a>
      </div>
    </div>
  </section>

</div>
<?php include __DIR__ . '/../../layouts/footer.php'; ?>
