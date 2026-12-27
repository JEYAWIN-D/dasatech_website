<?php
$lims = require __DIR__ . '/../../../app/data/lims_data.php';
require_once __DIR__ . '/../partials/lims/ui-mockups.php';

$pageTitle = 'Laboratory Management System (LIMS) | DASA TECH';
$pageDescription = 'Explore integrated Laboratory Management System (LIMS) solutions by DASA TECH. Streamline diagnostic lab operations, sample tracking, billing, testing, reports, QC and inventory management.';
$pageKeywords = 'Laboratory Management System, LIMS Software, Laboratory Management Software, Diagnostic Lab Software, Pathology Lab Management System, Blood Testing Software, Laboratory ERP Software, Diagnostic Centre Software, Medical Laboratory Information System, Lab Billing Software, Sample Tracking Software, Laboratory Quality Control Software, Healthcare ERP Development, Laboratory Management Software Tamil Nadu, Tirupur, Dwaragaa Sai Diagnostics';
$canonicalPath = '/services/laboratory-management-system';
$ogImage = 'https://dasatech.in/assets/img/lims/hero-lab.jpg';
$defaultService = 'Laboratory Management System (LIMS)';

$faqSchema = $lims['faqs'];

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
            '@type' => 'Service',
            'name' => 'Laboratory Management System (LIMS)',
            'serviceType' => 'Healthcare ERP & LIMS Software Development',
            'description' => $pageDescription,
            'provider' => [
                '@type' => 'Organization',
                'name' => 'DASA TECH Software Solutions',
                'url' => 'https://dasatech.in',
            ],
            'areaServed' => ['Tirupur', 'Erode', 'Coimbatore', 'Tamil Nadu', 'India'],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://dasatech.in/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => 'https://dasatech.in/services'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Laboratory Management System (LIMS)', 'item' => 'https://dasatech.in/services/laboratory-management-system'],
            ],
        ],
        [
            '@type' => 'WebPage',
            'name' => $pageTitle,
            'url' => 'https://dasatech.in/services/laboratory-management-system',
            'description' => $pageDescription,
        ],
    ],
];

include __DIR__ . '/../../layouts/header.php';
?>
<link rel="stylesheet" href="/assets/css/lims-saas.css?v=20261227" />

<div class="lims-saas min-h-screen pt-16 sm:pt-20">

  <!-- BREADCRUMB -->
  <nav aria-label="Breadcrumb" class="bg-white border-b border-[#DCE6F2]">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-3 flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
      <ol class="flex flex-wrap items-center gap-2 text-[#475569]">
        <li><a href="/" class="hover:text-[#0D9488] font-semibold">Home</a></li>
        <li aria-hidden="true">/</li>
        <li><a href="/services" class="hover:text-[#0D9488] font-semibold">Services</a></li>
        <li aria-hidden="true">/</li>
        <li class="text-[#0B192C] font-bold" aria-current="page">Laboratory Management System (LIMS)</li>
      </ol>
      <span class="px-3 py-1 rounded-full bg-[#CCFBF1] text-[#0D9488] font-bold text-[11px] uppercase tracking-wider">
        Healthcare ERP • Dwaragaa Sai Diagnostics, Tirupur
      </span>
    </div>
  </nav>

  <!-- 1. HERO SECTION -->
  <section class="bg-[#0B192C] text-white overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-14 sm:py-20 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
      <div class="lg:col-span-6 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#06B6D4]/15 border border-[#06B6D4]/30 text-[#06B6D4] text-xs font-mono font-bold uppercase tracking-wider">
          <span class="w-2 h-2 rounded-full bg-[#06B6D4] lims-flow-dot"></span>
          <span>ENTERPRISE HEALTHCARE &amp; LIMS PLATFORM</span>
        </div>

        <h1 class="font-display font-black text-3xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.08]">
          Intelligent Laboratory Management. <span class="text-[#06B6D4]">Connected Healthcare Operations.</span>
        </h1>

        <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
          Transform diagnostic laboratory operations with an integrated Laboratory Information Management System (LIMS) that connects patient registration, sample collection, laboratory testing, clinical validation, billing, reporting, quality control and inventory management through one intelligent platform.
        </p>

        <!-- 6 Core Highlights -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-xs font-mono">
          <?php foreach (['Unified Laboratory ERP', 'End-to-End Sample Tracking', 'Automated Lab Workflows', 'Secure Clinical Reporting', 'Analyzer Integration', 'Healthcare Data Management'] as $hl): ?>
            <div class="rounded-xl bg-white/5 border border-white/10 px-3 py-2 text-slate-200 flex items-center gap-2">
              <span class="text-[#06B6D4]">•</span>
              <span><?= htmlspecialchars($hl) ?></span>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="flex flex-wrap items-center gap-3.5 pt-2">
          <a href="#lims-modules" class="lims-btn-primary inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-display font-bold text-sm">
            <span>Explore the LIMS Solution</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a href="#lims-enquiry" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white text-[#0B192C] font-display font-bold text-sm hover:bg-[#E0F2FE] transition-colors">
            <span>Discuss Your Laboratory Requirements</span>
          </a>
          <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full bg-white/10 border border-white/20 text-white font-mono font-bold text-xs sm:text-sm">
            <?= icon('phone', 'w-4 h-4 text-[#06B6D4]') ?>
            <span>+91 76399 30148</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-6">
        <div class="rounded-3xl overflow-hidden border border-white/15 shadow-2xl bg-[#071222]">
          <img
            src="/assets/img/lims/hero-lab.jpg"
            alt="Modern diagnostic laboratory with automated analyzers, barcoded sample tubes, and digital monitoring screens"
            width="1408"
            height="792"
            loading="eager"
            fetchpriority="high"
            class="w-full h-auto object-cover"
          />
        </div>
      </div>
    </div>
  </section>

  <!-- 2. FEATURED PROJECT — DWARAGAA SAI DIAGNOSTICS, TIRUPUR -->
  <section class="bg-white border-b border-[#DCE6F2] py-16 sm:py-24">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-12">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
        <div class="lg:col-span-8 space-y-3">
          <span class="inline-flex px-3 py-1 rounded-full bg-[#E0F2FE] text-[#1D4ED8] font-mono text-[11px] font-bold uppercase tracking-wider">
            FEATURED LABORATORY ECOSYSTEM • DWARAGAA SAI DIAGNOSTICS, TIRUPUR
          </span>
          <h2 class="font-display font-black text-3xl sm:text-5xl text-[#0B192C] tracking-tight">
            One Laboratory. One Integrated Digital Ecosystem.
          </h2>
          <p class="text-[#475569] text-base sm:text-lg leading-relaxed">
            Dwaragaa Sai Diagnostics, Tirupur, represents an integrated laboratory operations model where every department works through one connected LIMS platform and shared database.
          </p>
        </div>
        <div class="lg:col-span-4 rounded-2xl bg-[#F4F8FB] border border-[#DCE6F2] p-4 text-xs text-[#475569]">
          <strong class="text-[#0B192C] block mb-1">Project vs. Platform Distinction</strong>
          This showcase highlights the real-world diagnostic ecosystem built for Dwaragaa Sai Diagnostics alongside DASA TECH's broader custom <a href="/services/custom-erp" class="text-[#0D9488] underline font-semibold">Healthcare &amp; Enterprise ERP</a> capabilities.
        </div>
      </div>

      <!-- Interactive 12-Department Connected Hub -->
      <div class="rounded-3xl bg-[#0B192C] text-white p-6 sm:p-10 space-y-6 shadow-xl">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">
          <div class="flex items-center gap-2.5">
            <span class="w-2.5 h-2.5 rounded-full bg-[#06B6D4] lims-flow-dot"></span>
            <span class="font-mono text-xs font-bold uppercase tracking-wider text-[#06B6D4]">12 Connected Departments • Shared Relational Ledger</span>
          </div>
          <span class="font-mono text-[11px] text-slate-300">Hover or tap any department to inspect its role</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
          <?php foreach ($lims['departments'] as $dept): ?>
            <div class="group rounded-2xl bg-[#112540] border border-white/10 hover:border-[#06B6D4] p-4 transition-all space-y-1.5">
              <div class="flex items-center justify-between">
                <span class="font-mono text-[11px] font-bold text-[#06B6D4]"><?= htmlspecialchars($dept[0]) ?></span>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
              </div>
              <h3 class="font-display font-bold text-sm text-white"><?= htmlspecialchars($dept[1]) ?></h3>
              <p class="text-xs text-slate-300 leading-relaxed"><?= htmlspecialchars($dept[2]) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. COMPLETE LIMS MODULES (A - J) -->
  <section id="lims-modules" class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-24 space-y-20">
    <div class="max-w-3xl space-y-2">
      <span class="inline-flex px-3 py-1 rounded-full bg-[#CCFBF1] text-[#0D9488] font-mono text-[11px] font-bold uppercase tracking-wider">MODULES A – J</span>
      <h2 class="font-display font-black text-3xl sm:text-5xl text-[#0B192C]">Complete LIMS Functional Suite</h2>
      <p class="text-[#475569] text-base sm:text-lg">Every clinical, operational, quality, inventory, security, and analytical module engineered into one cohesive platform.</p>
    </div>

    <!-- Module A: Patient Registration & Queue Management -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">MODULE A • FRONT DESK</span>
        <h3 class="font-display font-black text-2xl sm:text-4xl text-[#0B192C]">Patient Registration &amp; Queue Management</h3>
        <p class="text-sm sm:text-base text-[#475569]">Eliminates duplicate patient records and waiting-area bottlenecks with instant ID matching, family linking, and live big-screen token displays.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-[#0B192C]">
          <?php foreach (['Lifetime unique patient ID', 'Automatic ID generation', 'Duplicate patient detection', 'Fuzzy patient matching', 'Family patient linking', 'Walk-in, appointment & home collection', 'Token management & live queue', 'Big-screen queue display', 'Test & package selection', 'Automatic duplicate test detection'] as $f): ?>
            <div class="flex items-start gap-2"><?= icon('check', 'w-4 h-4 text-[#0D9488] shrink-0 mt-0.5') ?><span><?= htmlspecialchars($f) ?></span></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="lg:col-span-6">
        <div class="rounded-3xl overflow-hidden border border-[#DCE6F2] shadow-lg aspect-[16/9]">
          <img src="/assets/img/lims/patient-registration.jpg" alt="Modern diagnostic laboratory reception and digital patient check-in queue" width="1408" height="792" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>

    <!-- Module B: Sample Collection & Barcode Tracking -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 lg:order-2 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#1D4ED8]">MODULE B • PHLEBOTOMY &amp; CHAIN OF CUSTODY</span>
        <h3 class="font-display font-black text-2xl sm:text-4xl text-[#0B192C]">Sample Collection &amp; Barcode Tracking</h3>
        <p class="text-sm sm:text-base text-[#475569]">Guides phlebotomists on exact vacutainer tube types and minimum tube counts while tracking every sample from draw to lab receiving.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-[#0B192C]">
          <?php foreach (['Phlebotomy workflow & ID check', 'Tube-type identification', 'Fasting status verification', 'Minimum tube calculation', 'Code128 barcode generation', 'QR code identification', 'Sample collection & receiving logs', 'Chain-of-custody records', 'Sample rejection management', 'Automatic recollection tasks'] as $f): ?>
            <div class="flex items-start gap-2"><?= icon('check', 'w-4 h-4 text-[#1D4ED8] shrink-0 mt-0.5') ?><span><?= htmlspecialchars($f) ?></span></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="lg:col-span-6 lg:order-1">
        <div class="rounded-3xl overflow-hidden border border-[#DCE6F2] shadow-lg aspect-[16/9]">
          <img src="/assets/img/lims/sample-phlebotomy.jpg" alt="Technician applying barcode label to vacutainer blood sample tube" width="1408" height="792" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>

    <!-- Module C: Laboratory Testing & Analyzer Integration -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">MODULE C • ANALYZER INTERFACE</span>
        <h3 class="font-display font-black text-2xl sm:text-4xl text-[#0B192C]">Laboratory Testing &amp; Analyzer Integration</h3>
        <p class="text-sm sm:text-base text-[#475569]">Priority-sorted technician worklists paired with bidirectional analyzer interfaces, duplicate message guards, and automated flagging.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-[#0B192C]">
          <?php foreach (['Technician worklists', 'STAT, Urgent & Routine priorities', 'Live turnaround-time monitoring', 'ASTM E1381 protocol support', 'HL7 v2 message integration', 'Duplicate message protection', 'Calibration monitoring', 'Automatic result calculations', 'Delta checks', 'LOW, HIGH & CRITICAL flags'] as $f): ?>
            <div class="flex items-start gap-2"><?= icon('check', 'w-4 h-4 text-[#0D9488] shrink-0 mt-0.5') ?><span><?= htmlspecialchars($f) ?></span></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="lg:col-span-6">
        <div class="rounded-3xl overflow-hidden border border-[#DCE6F2] shadow-lg aspect-[16/9]">
          <img src="/assets/img/lims/automated-analyzers.jpg" alt="Automated clinical chemistry and hematology laboratory analyzers" width="1408" height="792" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>

    <!-- Module D: Clinical Validation & Pathologist Authorization -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 lg:order-2 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#1D4ED8]">MODULE D • MAKER-CHECKER SIGN-OFF</span>
        <h3 class="font-display font-black text-2xl sm:text-4xl text-[#0B192C]">Clinical Validation &amp; Pathologist Authorization</h3>
        <p class="text-sm sm:text-base text-[#475569]">Enforces strict three-level clinical review so critical results are verified, called back, and read back before release.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-[#0B192C]">
          <?php foreach (['Three-level result verification', 'Technician result entry', 'Technical validator review', 'Pathologist authorization', 'Maker-checker enforcement', 'Critical result alerts', 'Call-back documentation', 'Read-back confirmation', 'Report release controls'] as $f): ?>
            <div class="flex items-start gap-2"><?= icon('check', 'w-4 h-4 text-[#1D4ED8] shrink-0 mt-0.5') ?><span><?= htmlspecialchars($f) ?></span></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="lg:col-span-6 lg:order-1">
        <div class="rounded-3xl overflow-hidden border border-[#DCE6F2] shadow-lg aspect-[16/9]">
          <img src="/assets/img/lims/pathologist-validation.jpg" alt="Senior pathologist reviewing laboratory results on dual-monitor clinical workstation" width="1408" height="792" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>

    <!-- Module E: Digital Reports & QR Verification (HTML/CSS UI Mockup) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-5 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">MODULE E • TAMPER-EVIDENT REPORTS</span>
        <h3 class="font-display font-black text-2xl sm:text-4xl text-[#0B192C]">Digital Reports &amp; QR Verification</h3>
        <p class="text-sm sm:text-base text-[#475569]">Generates bilingual English &amp; Tamil A4 PDF reports with cryptographic integrity checks, version control, and release rules.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-[#0B192C]">
          <?php foreach (['Bilingual English & Tamil reports', 'A4 PDF with embedded fonts', 'Digital authorizer signature', 'SHA-256 file integrity hash', 'Unique QR verification', 'Version-controlled amendments', 'VALID / SUPERSEDED / INVALID states', 'Payment & critical release controls'] as $f): ?>
            <div class="flex items-start gap-2"><?= icon('check', 'w-4 h-4 text-[#0D9488] shrink-0 mt-0.5') ?><span><?= htmlspecialchars($f) ?></span></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="lg:col-span-7">
        <?php render_lims_report_mockup(); ?>
      </div>
    </div>

    <!-- Module F: Patient, Doctor & Hospital Portals (Interactive HTML/CSS Switcher) -->
    <div class="rounded-3xl bg-white border border-[#DCE6F2] p-7 sm:p-10 shadow-sm space-y-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="space-y-2 max-w-2xl">
          <span class="font-mono text-xs font-bold uppercase text-[#1D4ED8]">MODULE F • CONNECTED PORTALS</span>
          <h3 class="font-display font-black text-2xl sm:text-4xl text-[#0B192C]">Patient, Doctor &amp; Hospital Portals</h3>
          <p class="text-sm text-[#475569]">Role-isolated web portals tailored for patients, referring physicians, and B2B partner hospitals.</p>
        </div>
        <div class="flex flex-wrap gap-2" role="tablist">
          <button type="button" role="tab" aria-selected="true" data-portal-tab="patient" class="lims-portal-btn px-4 py-2 rounded-xl text-xs font-mono font-bold bg-[#0B192C] text-white cursor-pointer">Patient Portal</button>
          <button type="button" role="tab" aria-selected="false" data-portal-tab="doctor" class="lims-portal-btn px-4 py-2 rounded-xl text-xs font-mono font-bold bg-[#F4F8FB] text-[#0B192C] border border-[#DCE6F2] cursor-pointer">Doctor Portal</button>
          <button type="button" role="tab" aria-selected="false" data-portal-tab="hospital" class="lims-portal-btn px-4 py-2 rounded-xl text-xs font-mono font-bold bg-[#F4F8FB] text-[#0B192C] border border-[#DCE6F2] cursor-pointer">Hospital Portal</button>
        </div>
      </div>

      <div id="portal-patient" class="lims-portal-panel grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php foreach (['OTP Authentication', 'Patient Profile & Family Switching', 'Live Sample Tracking', 'Report Downloads & Result Trends', 'Home Collection Booking', 'Payment Status Visibility'] as $pf): ?>
          <div class="rounded-2xl bg-[#F4F8FB] border border-[#DCE6F2] p-4 text-sm font-semibold text-[#0B192C] flex items-center gap-2.5">
            <?= icon('check-circle', 'w-4 h-4 text-[#0D9488] shrink-0') ?>
            <span><?= htmlspecialchars($pf) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
      <div id="portal-doctor" class="lims-portal-panel hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php foreach (['Referred Patient Access', 'Approved Report Access', 'Historical Reports Archive', 'Patient Result Trends View'] as $df): ?>
          <div class="rounded-2xl bg-[#F4F8FB] border border-[#DCE6F2] p-4 text-sm font-semibold text-[#0B192C] flex items-center gap-2.5">
            <?= icon('check-circle', 'w-4 h-4 text-[#1D4ED8] shrink-0') ?>
            <span><?= htmlspecialchars($df) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
      <div id="portal-hospital" class="lims-portal-panel hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php foreach (['Bulk Order Uploads & CSV Imports', 'Sample Manifests', 'FHIR R4 & Webhook Integration', 'Hospital-Specific Reports', 'Credit Limits & Monthly Statements'] as $hf): ?>
          <div class="rounded-2xl bg-[#F4F8FB] border border-[#DCE6F2] p-4 text-sm font-semibold text-[#0B192C] flex items-center gap-2.5">
            <?= icon('check-circle', 'w-4 h-4 text-[#0D9488] shrink-0') ?>
            <span><?= htmlspecialchars($hf) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Module G: NABL-Oriented Quality Control & CAPA -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-5 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">MODULE G • QUALITY ASSURANCE</span>
        <h3 class="font-display font-black text-2xl sm:text-4xl text-[#0B192C]">NABL-Oriented Quality Control &amp; CAPA</h3>
        <p class="text-sm sm:text-base text-[#475569]">Automated statistical quality control, CAPA corrective workflows, SOP acknowledgments, and equipment calibration logs. <em>(Supporting NABL-oriented workflows does not by itself constitute NABL accreditation.)</em></p>
        <div class="flex flex-wrap gap-2 pt-1">
          <?php foreach ($lims['westgard_rules'] as $wr): ?>
            <span title="<?= htmlspecialchars($wr[1]) ?>" class="px-3 py-1.5 rounded-lg bg-white border border-[#DCE6F2] font-mono text-xs font-bold text-[#0B192C]">
              Rule <?= htmlspecialchars($wr[0]) ?>
            </span>
          <?php endforeach; ?>
        </div>
        <ul class="space-y-1.5 text-xs sm:text-sm text-[#0B192C] pt-2">
          <li>• Automatic patient result holds on QC failures</li>
          <li>• CAPA investigation, root-cause &amp; authorized release</li>
          <li>• SOP versioning, staff acknowledgment &amp; calibration logs</li>
        </ul>
      </div>
      <div class="lg:col-span-7">
        <?php render_lims_lj_chart(); ?>
      </div>
    </div>

    <!-- Module H: Procurement & Inventory Management -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#1D4ED8]">MODULE H • REAGENTS &amp; SUPPLY CHAIN</span>
        <h3 class="font-display font-black text-2xl sm:text-4xl text-[#0B192C]">Procurement &amp; Inventory Management</h3>
        <p class="text-sm sm:text-base text-[#475569]">Prevents expired reagent usage and stockouts using FEFO issuing, automatic expired-batch locks, and three-way invoice matching.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-[#0B192C]">
          <?php foreach (['Vendor management & supplier records', 'Purchase requisitions & quotations', 'Purchase orders & GRN', 'Three-way invoice matching', 'Reagent batch & FEFO issuing', 'Expiry monitoring & minimum alerts', 'Automatic expired-batch lock'] as $f): ?>
            <div class="flex items-start gap-2"><?= icon('check', 'w-4 h-4 text-[#1D4ED8] shrink-0 mt-0.5') ?><span><?= htmlspecialchars($f) ?></span></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="lg:col-span-6">
        <div class="rounded-3xl overflow-hidden border border-[#DCE6F2] shadow-lg aspect-[16/9]">
          <img src="/assets/img/lims/inventory-reagents.jpg" alt="Cold-chain diagnostic laboratory reagent storage and barcode inventory scanning" width="1408" height="792" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>

    <!-- Module I: Security, Privacy & Governance -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 lg:order-2 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">MODULE I • CYBERSECURITY &amp; PRIVACY</span>
        <h3 class="font-display font-black text-2xl sm:text-4xl text-[#0B192C]">Security, Privacy &amp; Governance</h3>
        <p class="text-sm sm:text-base text-[#475569]">Engineered with deny-by-default permissions, cryptographic session controls, and DPDP Act 2023-aligned privacy controls for sensitive clinical data.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-[#0B192C]">
          <?php foreach (['16 granular system roles (RBAC)', 'Deny-by-default & branch scoping', 'Hospital data isolation', 'Argon2id password hashing', 'JWT & rotating refresh tokens', 'Mandatory MFA for privileged roles', 'AES-256-GCM data encryption', 'Hash-chained audit logs & maker-checker'] as $f): ?>
            <div class="flex items-start gap-2"><?= icon('shield', 'w-4 h-4 text-[#0D9488] shrink-0 mt-0.5') ?><span><?= htmlspecialchars($f) ?></span></div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="lg:col-span-6 lg:order-1">
        <div class="rounded-3xl overflow-hidden border border-[#DCE6F2] shadow-lg aspect-[16/9]">
          <img src="/assets/img/lims/healthcare-security.jpg" alt="Healthcare cybersecurity operations monitor and encrypted network infrastructure" width="1408" height="792" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>

    <!-- Module J: Management Analytics & Business Intelligence (HTML/CSS Mockup) -->
    <div class="rounded-3xl bg-[#0B192C] text-white p-7 sm:p-10 space-y-6 shadow-xl">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#06B6D4]">MODULE J • EXECUTIVE BI (ILLUSTRATIVE SAMPLE VIEW)</span>
          <h3 class="font-display font-black text-2xl sm:text-3xl text-white">Management Analytics &amp; Business Intelligence</h3>
        </div>
        <span class="px-3 py-1 rounded-full bg-white/10 font-mono text-[11px] text-slate-300">Custom Date-Range Analysis</span>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-xs">
        <?php foreach ([
          ['Daily Revenue', 'Channel-wise split'],
          ['Test Volume', 'Department throughput'],
          ['TAT Compliance', 'STAT & Routine SLA'],
          ['Pending Reports', 'Critical alerts'],
          ['Inventory Alerts', 'Expiry & low stock'],
          ['Hospital Credit', 'Utilization & dues'],
        ] as $bi): ?>
          <div class="rounded-2xl bg-[#112540] border border-white/10 p-4 space-y-1">
            <div class="font-display font-bold text-sm text-white"><?= htmlspecialchars($bi[0]) ?></div>
            <div class="text-[11px] text-[#06B6D4] font-mono"><?= htmlspecialchars($bi[1]) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 4. COMPLETE 12-STAGE END-TO-END WORKFLOW -->
  <section class="bg-white border-y border-[#DCE6F2] py-16 sm:py-24">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-10">
      <div class="max-w-3xl space-y-2">
        <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">END-TO-END LIFECYCLE</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#0B192C]">Complete 12-Stage Laboratory Workflow</h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php foreach ($lims['workflow_steps'] as $ws): ?>
          <div class="lims-card rounded-2xl p-5 space-y-2 relative">
            <div class="flex items-center justify-between">
              <span class="font-mono text-xs font-black text-[#0D9488] bg-[#CCFBF1] px-2.5 py-0.5 rounded"><?= htmlspecialchars($ws[0]) ?></span>
              <span class="text-[#0D9488] text-xs font-mono">→</span>
            </div>
            <h3 class="font-display font-bold text-base text-[#0B192C]"><?= htmlspecialchars($ws[1]) ?></h3>
            <p class="text-xs text-[#475569] leading-relaxed"><?= htmlspecialchars($ws[2]) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 5. TECHNICAL ARCHITECTURE -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-24 space-y-10">
    <div class="max-w-3xl space-y-2">
      <span class="font-mono text-xs font-bold uppercase text-[#1D4ED8]">SYSTEM ARCHITECTURE</span>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#0B192C]">Production Stack &amp; Healthcare Integrations</h2>
      <p class="text-sm sm:text-base text-[#475569]">Built on a transaction-safe relational core with clear separation between deployed core modules and scoped external hospital/analyzer integrations.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
      <?php foreach ([
        ['Frontend', ['Responsive React application', 'Role-specific dashboards', 'Mobile-ready interfaces']],
        ['Backend', ['Node.js & Express.js', 'TypeScript strict types', 'REST API + Zod validation']],
        ['Database', ['PostgreSQL relational core', 'Prisma ORM', 'Transaction-safe ledgers']],
        ['Integrations (Scoped)', ['ASTM E1381 & HL7 v2', 'FHIR R4 & Webhooks', 'QR, Code128, OTP & PDF']],
        ['Infrastructure', ['Argon2id, JWT & MFA', 'AES-256-GCM & Audit logs', 'Encrypted backups & monitoring']],
      ] as $arch): ?>
        <div class="lims-card rounded-2xl p-6 space-y-3">
          <div class="font-mono text-xs font-black uppercase text-[#0D9488] border-b border-[#DCE6F2] pb-2"><?= htmlspecialchars($arch[0]) ?></div>
          <ul class="space-y-2 text-xs sm:text-sm text-[#0B192C]">
            <?php foreach ($arch[1] as $item): ?>
              <li>• <?= htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 6. PHASE 2 — MOBILE APPLICATION ECOSYSTEM (PLANNED) -->
  <section class="bg-[#0B192C] text-white py-16 sm:py-24">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-5">
        <span class="inline-flex px-3.5 py-1 rounded-full bg-amber-500/20 border border-amber-400/40 text-amber-300 font-mono text-xs font-bold uppercase">
          PHASE 2 / PLANNED ROADMAP
        </span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-white">Upcoming Mobile Application Ecosystem</h2>
        <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
          Built on the existing API-first REST backend, Phase 2 extends laboratory operations into four dedicated mobile apps (planned):
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
          <?php foreach (['Patient Mobile Application', 'Sample Collector Mobile App', 'Doctor Mobile Application', 'Hospital Partner Mobile App'] as $app): ?>
            <div class="rounded-xl bg-[#112540] border border-white/10 p-3.5 font-semibold text-white flex items-center gap-2">
              <span class="text-[#06B6D4]">•</span>
              <span><?= htmlspecialchars($app) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <p class="text-xs text-slate-400 font-mono">Planned features: Live sample tracking, mobile report access, home collection assignment, push notifications &amp; secure API sync.</p>
      </div>
      <div class="lg:col-span-6">
        <div class="rounded-3xl overflow-hidden border border-white/15 shadow-2xl aspect-[16/9]">
          <img src="/assets/img/lims/mobile-roadmap.jpg" alt="Four smartphones showing planned Patient, Collector, Doctor, and Hospital LIMS apps" width="1408" height="792" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>
  </section>

  <!-- 7. WHY DASA TECH & 12 FAQS -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-24 space-y-16">
    <div class="space-y-8">
      <div class="max-w-3xl space-y-2">
        <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">WHY DASA TECH?</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#0B192C]">Engineering Healthcare Workflows, Not Just Software.</h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <?php foreach (['End-to-end lab process mastery', 'Custom healthcare ERP builds', 'Integrated clinical workflows', 'API-first REST architecture', 'Multi-branch & RBAC security'] as $why): ?>
          <div class="lims-card rounded-2xl p-5 text-sm font-bold text-[#0B192C]"><?= htmlspecialchars($why) ?></div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="space-y-6">
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#0B192C]">Laboratory Management System FAQs</h2>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <?php foreach ($lims['faqs'] as $fq): ?>
          <details class="lims-card rounded-2xl p-5 sm:p-6">
            <summary class="font-display font-bold text-base text-[#0B192C] cursor-pointer flex items-center justify-between gap-4 list-none">
              <span><?= htmlspecialchars($fq['q']) ?></span>
              <span class="text-[#0D9488] font-mono text-lg shrink-0">+</span>
            </summary>
            <p class="mt-3 pt-3 border-t border-[#DCE6F2] text-sm text-[#475569] leading-relaxed"><?= htmlspecialchars($fq['a']) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 8. CLOSING CTA & LABORATORY ENQUIRY FORM -->
  <section id="lims-enquiry" class="bg-[#0B192C] text-white py-16 sm:py-24 border-t border-white/10">
    <div class="max-w-6xl mx-auto px-5 sm:px-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
      <div class="lg:col-span-5 space-y-6">
        <span class="inline-flex px-3.5 py-1 rounded-full bg-[#06B6D4]/15 border border-[#06B6D4]/30 text-[#06B6D4] font-mono text-xs font-bold uppercase">BUILD YOUR LABORATORY ERP</span>
        <h2 class="font-display font-black text-3xl sm:text-5xl text-white leading-[1.12]">
          Ready to Digitise Your Diagnostic Laboratory?
        </h2>
        <p class="text-slate-300 text-base leading-relaxed">
          Whether you operate a diagnostic centre, pathology laboratory, hospital laboratory or multi-branch healthcare organisation, DASA TECH can help engineer an integrated digital platform around your operational requirements.
        </p>
        <div class="space-y-3 pt-2">
          <a href="tel:+917639930148" class="flex items-center gap-3.5 p-4 rounded-2xl bg-white/5 border border-white/10 hover:border-[#06B6D4] transition-colors">
            <div class="w-10 h-10 rounded-xl bg-[#06B6D4]/15 text-[#06B6D4] flex items-center justify-center shrink-0"><?= icon('phone', 'w-5 h-5') ?></div>
            <div>
              <div class="font-mono text-[10px] text-slate-400 uppercase">Contact DASA TECH</div>
              <div class="font-mono font-bold text-base text-white">+91 76399 30148</div>
            </div>
          </a>
          <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20would%20like%20to%20discuss%20a%20Laboratory%20Management%20System%20(LIMS)%20for%20our%20diagnostic%20laboratory." target="_blank" rel="noopener noreferrer" class="flex items-center gap-3.5 p-4 rounded-2xl bg-white/5 border border-white/10 hover:border-[#25D366] transition-colors">
            <div class="w-10 h-10 rounded-xl bg-[#25D366]/20 text-[#25D366] flex items-center justify-center shrink-0"><?= whatsapp_icon('w-5 h-5') ?></div>
            <div>
              <div class="font-mono text-[10px] text-slate-400 uppercase">WhatsApp Healthcare Desk</div>
              <div class="font-display font-bold text-base text-white">Discuss LIMS on WhatsApp</div>
            </div>
          </a>
        </div>
      </div>

      <div class="lg:col-span-7 bg-white text-[#0B192C] rounded-3xl p-7 sm:p-10 shadow-2xl">
        <form id="lims-enquiry-form" class="space-y-4">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>" />
          <div class="hidden" aria-hidden="true">
            <label for="lims_website_url">Website</label>
            <input id="lims_website_url" type="text" name="website_url" tabindex="-1" autocomplete="off" />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="lims_name" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Name *</label>
              <input id="lims_name" name="name" type="text" required placeholder="Your full name" class="w-full px-4 py-3 rounded-xl bg-[#F4F8FB] border border-[#DCE6F2] text-sm focus:outline-none focus:border-[#0D9488]" />
            </div>
            <div>
              <label for="lims_org" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Organisation *</label>
              <input id="lims_org" name="company" type="text" required placeholder="Diagnostic centre / hospital name" class="w-full px-4 py-3 rounded-xl bg-[#F4F8FB] border border-[#DCE6F2] text-sm focus:outline-none focus:border-[#0D9488]" />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="lims_email" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Email *</label>
              <input id="lims_email" name="email" type="email" required placeholder="you@laboratory.in" class="w-full px-4 py-3 rounded-xl bg-[#F4F8FB] border border-[#DCE6F2] text-sm focus:outline-none focus:border-[#0D9488]" />
            </div>
            <div>
              <label for="lims_phone" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Phone *</label>
              <input id="lims_phone" name="phone" type="tel" required placeholder="+91 98765 43210" class="w-full px-4 py-3 rounded-xl bg-[#F4F8FB] border border-[#DCE6F2] text-sm focus:outline-none focus:border-[#0D9488]" />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="lims_type" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Laboratory Type</label>
              <select id="lims_type" name="lab_type" class="w-full px-3.5 py-3 rounded-xl bg-[#F4F8FB] border border-[#DCE6F2] text-sm focus:outline-none focus:border-[#0D9488]">
                <option value="Diagnostic Centre">Diagnostic Centre</option>
                <option value="Pathology Laboratory">Pathology Laboratory</option>
                <option value="Hospital Laboratory">Hospital Laboratory</option>
                <option value="Multi-Branch Lab Network">Multi-Branch Lab Network</option>
              </select>
            </div>
            <div>
              <label for="lims_branches" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Number of Branches</label>
              <select id="lims_branches" name="branches" class="w-full px-3.5 py-3 rounded-xl bg-[#F4F8FB] border border-[#DCE6F2] text-sm focus:outline-none focus:border-[#0D9488]">
                <option value="1 Branch">1 Branch</option>
                <option value="2 - 5 Branches">2 – 5 Branches</option>
                <option value="6+ Branches">6+ Branches</option>
              </select>
            </div>
          </div>

          <div>
            <label for="lims_modules" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Required Modules</label>
            <input id="lims_modules" name="modules" type="text" placeholder="e.g., Registration, Barcode, Analyzer ASTM/HL7, QR Reports, QC, Inventory" class="w-full px-4 py-3 rounded-xl bg-[#F4F8FB] border border-[#DCE6F2] text-sm focus:outline-none focus:border-[#0D9488]" />
          </div>

          <div>
            <label for="lims_message" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Message *</label>
            <textarea id="lims_message" name="message" rows="3" required placeholder="Describe your current laboratory setup, analyzers, and goals..." class="w-full px-4 py-3 rounded-xl bg-[#F4F8FB] border border-[#DCE6F2] text-sm focus:outline-none focus:border-[#0D9488]"></textarea>
          </div>

          <label class="flex items-start gap-2.5 text-xs text-[#475569] cursor-pointer">
            <input type="checkbox" name="consent" required class="mt-0.5 rounded border-[#DCE6F2] text-[#0D9488]" />
            <span>I consent to DASA TECH contacting me regarding this LIMS enquiry via phone, WhatsApp, or email.</span>
          </label>

          <div id="lims-form-status" class="hidden rounded-xl p-3.5 text-xs font-semibold"></div>

          <button type="submit" id="lims-submit-btn" class="lims-btn-primary w-full py-4 rounded-full font-display font-bold text-sm cursor-pointer">
            Build Your Laboratory ERP &amp; Submit Enquiry
          </button>
        </form>
      </div>
    </div>
  </section>

</div>

<script>
(function () {
  var btns = document.querySelectorAll('[data-portal-tab]');
  btns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var key = btn.getAttribute('data-portal-tab');
      btns.forEach(function (b) {
        var active = b === btn;
        b.setAttribute('aria-selected', active ? 'true' : 'false');
        b.classList.toggle('bg-[#0B192C]', active);
        b.classList.toggle('text-white', active);
        b.classList.toggle('bg-[#F4F8FB]', !active);
        b.classList.toggle('text-[#0B192C]', !active);
      });
      document.querySelectorAll('.lims-portal-panel').forEach(function (p) {
        p.classList.toggle('hidden', p.id !== 'portal-' + key);
      });
    });
  });

  var form = document.getElementById('lims-enquiry-form');
  var statusBox = document.getElementById('lims-form-status');
  var submitBtn = document.getElementById('lims-submit-btn');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      submitBtn.disabled = true;
      submitBtn.textContent = 'Submitting...';
      statusBox.className = 'hidden rounded-xl p-3.5 text-xs font-semibold';

      var fd = new FormData(form);
      var msg = '[Lab Type: ' + (fd.get('lab_type') || '') + ' | Branches: ' + (fd.get('branches') || '') + ' | Modules: ' + (fd.get('modules') || 'Full LIMS') + '] ' + (fd.get('message') || '');
      fetch('/api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: fd.get('name'),
          company: fd.get('company'),
          email: fd.get('email'),
          phone: fd.get('phone'),
          service: 'Laboratory Management System (LIMS)',
          message: msg,
          consent: !!fd.get('consent'),
          csrf_token: fd.get('csrf_token'),
          website_url: fd.get('website_url')
        })
      })
      .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
      .then(function (res) {
        statusBox.classList.remove('hidden');
        if (res.ok && res.data && res.data.success) {
          statusBox.classList.add('bg-emerald-50', 'text-emerald-800', 'border', 'border-emerald-200');
          statusBox.textContent = (res.data.message || 'Enquiry submitted!') + (res.data.refCode ? ' Reference: ' + res.data.refCode : '');
          form.reset();
        } else {
          statusBox.classList.add('bg-rose-50', 'text-rose-800', 'border', 'border-rose-200');
          statusBox.textContent = (res.data && res.data.message) ? res.data.message : 'Unable to submit enquiry. Please call +91 76399 30148.';
        }
      })
      .catch(function () {
        statusBox.classList.remove('hidden');
        statusBox.classList.add('bg-rose-50', 'text-rose-800', 'border', 'border-rose-200');
        statusBox.textContent = 'Network error. Please call +91 76399 30148 or message us on WhatsApp.';
      })
      .finally(function () {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Build Your Laboratory ERP & Submit Enquiry';
      });
    });
  }
})();
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
