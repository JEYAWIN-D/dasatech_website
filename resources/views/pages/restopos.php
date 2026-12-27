<?php
$rp = require __DIR__ . '/../../../app/data/restopos_data.php';
require_once __DIR__ . '/../partials/restopos/ui-mockups.php';

$pageTitle = 'RestoPOS – Restaurant Billing & Management Software | DASA TECH';
$pageDescription = 'Manage restaurant billing, kitchen tokens, parcel orders, expenses, employee wages and Cash & Bank reconciliation with RestoPOS by DASA TECH.';
$pageKeywords = 'Restaurant POS Software, Restaurant Billing Software, Restaurant Management Software, Hotel Billing Software, Restaurant ERP Software, Touchscreen POS Software, Kitchen Token Management System, Tamil Restaurant Billing Software, Restaurant Cash & Bank Reconciliation, GST Billing Software for Restaurants';
$canonicalPath = '/products/restopos';
$ogImage = 'https://dasatech.in/assets/img/restopos/hero-pos.jpg';
$defaultService = 'RestoPOS Restaurant Management Software';

$faqSchema = $rp['faqs'];

$schemaJson = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            'name' => 'DASA TECH Software Solutions',
            'url' => 'https://dasatech.in',
            'logo' => 'https://dasatech.in/assets/img/brand/dasa-wordmark.png',
            'telephone' => '+91-76399-30148',
        ],
        [
            '@type' => 'SoftwareApplication',
            'name' => 'RestoPOS',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web, Windows, Linux (Touchscreen Browser POS)',
            'description' => $pageDescription,
            'provider' => [
                '@type' => 'Organization',
                'name' => 'DASA TECH Software Solutions',
                'url' => 'https://dasatech.in',
            ],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://dasatech.in/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => 'https://dasatech.in/products'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'RestoPOS', 'item' => 'https://dasatech.in/products/restopos'],
            ],
        ],
        [
            '@type' => 'WebPage',
            'name' => $pageTitle,
            'url' => 'https://dasatech.in/products/restopos',
            'description' => $pageDescription,
        ],
    ],
];

include __DIR__ . '/../../layouts/header.php';
?>
<link rel="stylesheet" href="/assets/css/restopos-saas.css?v=20261227" />

<div class="restopos-saas min-h-screen pt-16 sm:pt-20">

  <!-- BREADCRUMB -->
  <nav aria-label="Breadcrumb" class="bg-white border-b border-[#E2E8F0]">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-3 flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
      <ol class="flex flex-wrap items-center gap-2 text-[#475569]">
        <li><a href="/" class="hover:text-[#EA580C] font-semibold">Home</a></li>
        <li aria-hidden="true">/</li>
        <li><a href="/products" class="hover:text-[#EA580C] font-semibold">Products</a></li>
        <li aria-hidden="true">/</li>
        <li class="text-[#0B162C] font-bold" aria-current="page">RestoPOS</li>
      </ol>
      <span class="px-3 py-1 rounded-full bg-[#FFF7ED] border border-[#FED7AA] text-[#EA580C] font-bold text-[11px] uppercase tracking-wider">
        Every Order. Every Rupee. Every Shift. Under Control.
      </span>
    </div>
  </nav>

  <!-- 1. HERO SECTION -->
  <section class="bg-[#0B162C] text-white overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-14 sm:py-20 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
      <div class="lg:col-span-6 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F97316]/15 border border-[#F97316]/30 text-[#F97316] text-xs font-mono font-bold uppercase tracking-wider">
          <span>TOUCHSCREEN POS &amp; DAILY RESTAURANT ERP</span>
        </div>

        <h1 class="font-display font-black text-3xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.08]">
          Run Your Restaurant. <span class="text-[#F97316]">Control Every Transaction.</span>
        </h1>

        <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
          RestoPOS brings restaurant billing, kitchen token management, parcel orders, expenses, employee wages and Cash &amp; Bank reconciliation into one intelligent business management platform.
        </p>

        <div class="grid grid-cols-2 gap-2 text-xs font-mono text-slate-200">
          <?php foreach (['Touchscreen Billing', 'Live Kitchen Tokens', 'Parcel & Scheduled Orders', 'GST-Optional Billing', 'Split Payments', 'Cash & Bank Reconciliation', 'Expenses & Staff Wages', 'Business P&L Reports'] as $hl): ?>
            <div class="rounded-xl bg-white/5 border border-white/10 px-3 py-2 flex items-center gap-2">
              <span class="text-[#F97316]">•</span>
              <span><?= htmlspecialchars($hl) ?></span>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="flex flex-wrap items-center gap-3.5 pt-2">
          <a href="#restopos-demo" class="rp-btn-primary inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-display font-bold text-sm">
            <span>Explore RestoPOS</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a href="#restopos-enquiry" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white text-[#0B162C] font-display font-bold text-sm hover:bg-[#FFF7ED] transition-colors">
            <span>Request a Product Demo</span>
          </a>
          <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full bg-white/10 border border-white/20 text-white font-mono font-bold text-xs sm:text-sm">
            <?= icon('phone', 'w-4 h-4 text-[#F97316]') ?>
            <span>+91 76399 30148</span>
          </a>
        </div>

        <p class="text-xs font-mono text-[#0D9488] font-bold">
          One Integrated Platform. Complete Daily Business Visibility. (Not a food delivery marketplace.)
        </p>
      </div>

      <div class="lg:col-span-6 space-y-4">
        <div class="rounded-3xl overflow-hidden border border-white/15 shadow-2xl bg-[#070F1F]">
          <img
            src="/assets/img/restopos/hero-pos.jpg"
            alt="Restaurant cashier operating a touchscreen RestoPOS billing terminal and thermal printer"
            width="1408"
            height="792"
            loading="eager"
            fetchpriority="high"
            class="w-full h-auto object-cover"
          />
        </div>
        <div class="rounded-2xl bg-[#132342] border border-white/10 px-5 py-3.5 flex flex-wrap items-center justify-between gap-2 text-xs font-mono text-slate-300">
          <span>POS Billing → Kitchen Tokens → Payments → Cash &amp; Bank → Expenses → Wages → Reports</span>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. THE PROBLEM RestoPOS SOLVES -->
  <section class="bg-white border-b border-[#E2E8F0] py-16 sm:py-24">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-12">
      <div class="max-w-3xl space-y-3">
        <span class="font-mono text-xs font-bold uppercase text-[#EA580C]">BEYOND BILLING</span>
        <h2 class="font-display font-black text-3xl sm:text-5xl text-[#0B162C]">
          Stop Managing Your Restaurant Through Disconnected Records.
        </h2>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs sm:text-sm">
        <?php foreach ($rp['problems'] as $idx => $prob): ?>
          <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-4 flex items-start gap-2.5">
            <span class="font-mono text-[11px] font-bold text-rose-600">0<?= $idx + 1 ?></span>
            <span class="font-medium text-[#0B162C]"><?= htmlspecialchars($prob) ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-3xl bg-[#F8FAFC] border border-rose-200 p-7 space-y-3">
          <div class="font-mono text-xs font-bold uppercase text-rose-700">TRADITIONAL DISCONNECTED SETUP</div>
          <h3 class="font-display font-black text-xl text-[#0B162C]">Separate Billing &amp; Paper Registers</h3>
          <p class="text-sm text-[#475569] leading-relaxed">Separate billing app • Manual expense notebooks • Paper-based staff wage registers • Untracked customer credit dues • Manual end-of-day cash counting.</p>
        </div>
        <div class="rounded-3xl bg-[#0B162C] text-white p-7 space-y-3">
          <div class="font-mono text-xs font-bold uppercase text-[#F97316]">RESTOPOS UNIFIED PLATFORM</div>
          <h3 class="font-display font-black text-xl text-white">One Connected Daily Operations Ledger</h3>
          <p class="text-sm text-slate-300 leading-relaxed">Unified touchscreen billing • Central financial ledger • Automated employee wage &amp; advance tracking • Customer dues history • Shift Cash &amp; Bank reconciliation.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. INTERACTIVE TOUCHSCREEN POS DEMO -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 space-y-8">
    <div class="max-w-3xl space-y-2">
      <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">LIVE INTERACTIVE PREVIEW</span>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#0B162C]">Billing at the Speed of Service</h2>
      <p class="text-sm sm:text-base text-[#475569]">
        Touchscreen-first interface supporting <strong>Tamil</strong>, <strong>Tamil-English</strong>, and <strong>English</strong> UI, thermal 58mm/80mm &amp; A4/A5 printing, and keyboard shortcuts:
        <span class="font-mono text-xs bg-white border border-[#E2E8F0] px-2 py-0.5 rounded">F2 Search</span>
        <span class="font-mono text-xs bg-white border border-[#E2E8F0] px-2 py-0.5 rounded">F6 Payment</span>
        <span class="font-mono text-xs bg-white border border-[#E2E8F0] px-2 py-0.5 rounded">F7 Discount</span>
        <span class="font-mono text-xs bg-white border border-[#E2E8F0] px-2 py-0.5 rounded">F8 Bill &amp; Print</span>
      </p>
    </div>

    <?php render_restopos_interactive_demo(); ?>
  </section>

  <!-- 4. FEATURE SECTIONS (B - K) -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-10 sm:py-16 space-y-20">

    <!-- B. Smart Billing & GST Management -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-5 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#EA580C]">FEATURE B • PRECISION BILLING</span>
        <h2 class="font-display font-black text-2xl sm:text-4xl text-[#0B162C]">Flexible Billing. Accurate Calculations.</h2>
        <p class="text-sm sm:text-base text-[#475569]">GST is disabled by default and optionally enabled per deployment. Historical bills preserve original item prices even after menu updates, using integer-paise precision and idempotency protection.</p>
        <ul class="space-y-1.5 text-xs sm:text-sm text-[#0B162C]">
          <li>• Percentage &amp; fixed discounts with role-based limits &amp; manager approval</li>
          <li>• Separate round-off (Nearest, Round Up, Round Down, None) — never mixed with discounts</li>
          <li>• Duplicate billing protection via idempotent transactions</li>
        </ul>
      </div>
      <div class="lg:col-span-7">
        <?php render_restopos_bill_gst_mockup(); ?>
      </div>
    </div>

    <!-- C. Multiple Payment & Split Settlement -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-5 lg:order-2 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">FEATURE C • SPLIT SETTLEMENTS</span>
        <h2 class="font-display font-black text-2xl sm:text-4xl text-[#0B162C]">Every Payment. Properly Recorded.</h2>
        <p class="text-sm sm:text-base text-[#475569]">Accept Cash, GPay, UPI, PhonePe, Paytm, Card, Bank Transfer, and Credit Pending—even split across multiple methods on one bill, with cash change and excess tracking.</p>
      </div>
      <div class="lg:col-span-7 lg:order-1">
        <?php render_restopos_split_payment_mockup(); ?>
      </div>
    </div>

    <!-- D. Kitchen Token Management -->
    <div class="space-y-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-6 space-y-3">
          <span class="font-mono text-xs font-bold uppercase text-[#EA580C]">FEATURE D • KITCHEN DISPLAY &amp; TOKENS</span>
          <h2 class="font-display font-black text-2xl sm:text-4xl text-[#0B162C]">From Counter to Kitchen. Without Confusion.</h2>
          <p class="text-sm sm:text-base text-[#475569]">Automatic token generation on billing with item remarks, quantity details, token/bill reprinting, and live kitchen status transitions.</p>
        </div>
        <div class="lg:col-span-6">
          <div class="rounded-3xl overflow-hidden border border-[#E2E8F0] shadow-lg aspect-[16/9]">
            <img src="/assets/img/restopos/kitchen-display.jpg" alt="Modern restaurant kitchen pass counter with digital kitchen display screen" width="1408" height="792" loading="lazy" class="w-full h-full object-cover" />
          </div>
        </div>
      </div>
      <?php render_restopos_kds_mockup(); ?>
    </div>

    <!-- E. Parcel & Scheduled Order Management -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">FEATURE E • PARCEL &amp; CATERING COMMITMENTS</span>
        <h2 class="font-display font-black text-2xl sm:text-4xl text-[#0B162C]">Manage Today's Orders and Tomorrow's Commitments.</h2>
        <p class="text-sm sm:text-base text-[#475569]">Handle parcel, takeaway, delivery, pre-planned catering, and emergency orders—including transport arrangements (customer vehicle or restaurant driver), advance/remaining balances, and restaurant vessels given &amp; returned.</p>
      </div>
      <div class="lg:col-span-6">
        <div class="rounded-3xl overflow-hidden border border-[#E2E8F0] shadow-lg aspect-[16/9]">
          <img src="/assets/img/restopos/parcel-counter.jpg" alt="Restaurant takeaway and parcel packaging counter with order tickets" width="1408" height="792" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>

    <!-- F, G, H, I: Menu/Packaging, Expenses/Suppliers, Wages, Customer Dues -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="rp-card rounded-3xl p-7 space-y-3">
        <span class="font-mono text-xs font-bold uppercase text-[#EA580C]">FEATURE F • MENU &amp; PACKAGING</span>
        <h3 class="font-display font-black text-2xl text-[#0B162C]">Manage Your Menu and Packaging Independently.</h3>
        <p class="text-sm text-[#475569] leading-relaxed">Food categories, menu availability, and search alongside separate packaging categories (containers, carry bags, stock levels)—ensuring packaging charges never distort food revenue.</p>
      </div>
      <div class="rp-card rounded-3xl p-7 space-y-3">
        <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">FEATURE G • EXPENSES &amp; SUPPLIERS</span>
        <h3 class="font-display font-black text-2xl text-[#0B162C]">Know Where Every Rupee Goes.</h3>
        <p class="text-sm text-[#475569] leading-relaxed">Log electricity, rent, groceries, maintenance, and transport expenses plus supplier invoices and partial settlements—posted directly to the selected Cash or Bank ledger account.</p>
      </div>
      <div class="rp-card rounded-3xl p-7 space-y-3">
        <span class="font-mono text-xs font-bold uppercase text-[#EA580C]">FEATURE H • TEAM &amp; WAGES</span>
        <h3 class="font-display font-black text-2xl text-[#0B162C]">Manage Your Team. Calculate Wages Accurately.</h3>
        <p class="text-sm text-[#475569] leading-relaxed">Daily attendance (Present, Half-day, Absent, Overtime), daily/weekly/monthly/hourly wages, and employee advances &amp; recoveries handled cleanly without double-counting ledger entries.</p>
      </div>
      <div class="rp-card rounded-3xl p-7 space-y-3">
        <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">FEATURE I • CUSTOMER RECEIVABLES</span>
        <h3 class="font-display font-black text-2xl text-[#0B162C]">Complete Visibility into Receivables.</h3>
        <p class="text-sm text-[#475569] leading-relaxed">Track customer advance payments, credit pending bills, partial or full settlements, outstanding balances, and itemized settlement receipts.</p>
      </div>
    </div>

    <!-- J. CASH & BANK RECONCILIATION (FLAGSHIP DIFFERENTIATOR) -->
    <div class="space-y-6">
      <div class="max-w-3xl space-y-2">
        <span class="font-mono text-xs font-bold uppercase text-[#EA580C]">FEATURE J • CORE FINANCIAL DIFFERENTIATOR</span>
        <h2 class="font-display font-black text-3xl sm:text-5xl text-[#0B162C]">Know Exactly Where Your Money Is.</h2>
        <p class="text-sm sm:text-base text-[#475569]">RestoPOS connects every sale, payment, expense, wage, supplier settlement, and internal transfer through a central financial ledger.</p>
      </div>
      <?php render_restopos_reconciliation_mockup(); ?>
    </div>

    <!-- K. DASHBOARD & BUSINESS INTELLIGENCE -->
    <div class="rounded-3xl bg-[#0B162C] text-white p-7 sm:p-10 space-y-6 shadow-xl">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <span class="font-mono text-[10px] font-bold uppercase text-[#F97316] block">FEATURE K • MANAGEMENT BI (ILLUSTRATIVE SAMPLE)</span>
          <h2 class="font-display font-black text-2xl sm:text-3xl text-white">Your Entire Restaurant Performance at a Glance.</h2>
        </div>
        <span class="font-mono text-xs text-slate-300">Gross Collection ≠ Net Collection ≠ Profit</span>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
        <?php foreach ([
          ['Daily Sales & Volume', 'Category & item-wise'],
          ['Gross vs Net Collection', 'Separated from pending dues'],
          ['Expenses & Wages', 'Shift & date-wise outflows'],
          ['P&L & Supplier Balances', 'Accurate margin visibility'],
        ] as $bi): ?>
          <div class="rounded-2xl bg-[#132342] border border-white/10 p-4 space-y-1">
            <div class="font-display font-bold text-sm text-white"><?= htmlspecialchars($bi[0]) ?></div>
            <div class="font-mono text-[11px] text-[#0D9488]"><?= htmlspecialchars($bi[1]) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 5. USER ROLES, 12-STEP WORKFLOW & TECHNICAL ARCHITECTURE -->
  <section class="bg-white border-y border-[#E2E8F0] py-16 sm:py-24">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-16">
      <!-- 6 Roles -->
      <div class="space-y-6">
        <div class="max-w-3xl space-y-2">
          <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">ROLE-BASED ACCESS CONTROL</span>
          <h2 class="font-display font-black text-3xl text-[#0B162C]">6 Roles Enforced Across UI &amp; Backend APIs</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <?php foreach ($rp['roles'] as $role): ?>
            <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-5 space-y-1.5">
              <h3 class="font-display font-black text-base text-[#0B162C]"><?= htmlspecialchars($role[0]) ?></h3>
              <p class="text-xs sm:text-sm text-[#475569]"><?= htmlspecialchars($role[1]) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- 12-Step Daily Workflow -->
      <div class="space-y-6">
        <div class="max-w-3xl space-y-2">
          <span class="font-mono text-xs font-bold uppercase text-[#EA580C]">DAILY OPERATIONS LIFECYCLE</span>
          <h2 class="font-display font-black text-3xl text-[#0B162C]">12-Step Daily Restaurant Business Workflow</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <?php foreach ($rp['workflow'] as $wf): ?>
            <div class="rp-card rounded-2xl p-5 space-y-1.5">
              <span class="font-mono text-xs font-bold text-[#EA580C]">STEP <?= htmlspecialchars($wf[0]) ?></span>
              <h3 class="font-display font-bold text-sm text-[#0B162C]"><?= htmlspecialchars($wf[1]) ?></h3>
              <p class="text-xs text-[#475569]"><?= htmlspecialchars($wf[2]) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Monorepo Technical Architecture -->
      <div class="rounded-3xl bg-[#0B162C] text-white p-7 sm:p-10 space-y-6">
        <div class="space-y-1">
          <span class="font-mono text-xs font-bold uppercase text-[#F97316]">MONOREPO ARCHITECTURE</span>
          <h2 class="font-display font-black text-2xl sm:text-3xl text-white">Workspace Packages &amp; Financial Precision</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
          <?php foreach ([
            ['@pos/shared', ['Decimal-safe bill & GST math', 'Rounding & cash change', 'Wage calculations & TypeScript types', 'Default keyboard shortcuts']],
            ['@pos/database', ['PostgreSQL 16+', 'Prisma ORM schema', 'Seed scripts & relational integrity']],
            ['@pos/backend', ['Node.js & Express REST API', 'JWT auth, RBAC & Zod validation', 'Atomic transactions & advisory locks']],
            ['@pos/frontend', ['React & TypeScript', 'Tailwind CSS touchscreen UI', 'Vite dev & API proxy']],
          ] as $pkg): ?>
            <div class="rounded-2xl bg-[#132342] border border-white/10 p-5 space-y-2">
              <div class="font-mono text-sm font-bold text-[#F97316]"><?= htmlspecialchars($pkg[0]) ?></div>
              <ul class="space-y-1 text-slate-300">
                <?php foreach ($pkg[1] as $line): ?>
                  <li>• <?= htmlspecialchars($line) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="rounded-2xl bg-[#070F1F] border border-white/10 p-4 font-mono text-[11px] text-slate-300 overflow-x-auto">
          React Frontend → Vite API Proxy → Express REST API → Authentication → Permission Validation → Zod Request Validation → Prisma Transactions → PostgreSQL Database → Immutable Financial Ledger
        </div>
        <p class="text-xs text-slate-400">
          Hardware &amp; Printing: Supports 58mm &amp; 80mm thermal printers, A4/A5 printing, touchscreen monitors, cash counters, and kitchen displays (compatibility depends on printer model, OS driver, and deployment configuration).
        </p>
      </div>
    </div>
  </section>

  <!-- 6. BENEFITS, TARGET BUSINESSES & 20 FAQS -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-24 space-y-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
      <div class="lg:col-span-6 rounded-3xl bg-white border border-[#E2E8F0] p-7 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#EA580C]">WHY RESTAURANTS SWITCH</span>
        <h2 class="font-display font-black text-2xl sm:text-3xl text-[#0B162C]">More Control. Less Manual Work. Better Business Visibility.</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-[#0B162C]">
          <?php foreach (['Faster counter billing', 'Better kitchen coordination', 'Accurate payment recording', 'Better expense visibility', 'Controlled wage management', 'Transparent customer dues', 'Reliable shift reconciliation', 'Historical financial records', 'Better management decisions', 'One connected platform'] as $b): ?>
            <div class="flex items-center gap-2"><?= icon('check-circle', 'w-4 h-4 text-[#0D9488] shrink-0') ?><span><?= htmlspecialchars($b) ?></span></div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="lg:col-span-6 rounded-3xl bg-white border border-[#E2E8F0] p-7 space-y-4">
        <span class="font-mono text-xs font-bold uppercase text-[#0D9488]">BUILT FOR INDIAN FOOD BUSINESSES</span>
        <h2 class="font-display font-black text-2xl sm:text-3xl text-[#0B162C]">Supported Business Types</h2>
        <div class="flex flex-wrap gap-2.5">
          <?php foreach ($rp['business_types'] as $bt): ?>
            <span class="px-4 py-2 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-sm font-semibold text-[#0B162C]"><?= htmlspecialchars($bt) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="space-y-6">
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#0B162C]">RestoPOS Frequently Asked Questions</h2>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <?php foreach ($rp['faqs'] as $fq): ?>
          <details class="rp-card rounded-2xl p-5 sm:p-6">
            <summary class="font-display font-bold text-base text-[#0B162C] cursor-pointer flex items-center justify-between gap-4 list-none">
              <span><?= htmlspecialchars($fq['q']) ?></span>
              <span class="text-[#EA580C] font-mono text-lg shrink-0">+</span>
            </summary>
            <p class="mt-3 pt-3 border-t border-[#E2E8F0] text-sm text-[#475569] leading-relaxed"><?= htmlspecialchars($fq['a']) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 7. DEMO & CUSTOMISATION ENQUIRY CTA -->
  <section id="restopos-enquiry" class="bg-[#0B162C] text-white py-16 sm:py-24 border-t border-white/10">
    <div class="max-w-6xl mx-auto px-5 sm:px-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
      <div class="lg:col-span-5 space-y-6">
        <span class="inline-flex px-3.5 py-1 rounded-full bg-[#F97316]/15 border border-[#F97316]/30 text-[#F97316] font-mono text-xs font-bold uppercase">REQUEST A FREE DEMO</span>
        <h2 class="font-display font-black text-3xl sm:text-5xl text-white leading-[1.12]">
          Your Restaurant. Your Workflow. Your POS.
        </h2>
        <p class="text-slate-300 text-base leading-relaxed">
          Get a restaurant management solution designed around your billing, kitchen, staff, financial and operational requirements.
        </p>
        <div class="space-y-3 pt-2">
          <a href="tel:+917639930148" class="flex items-center gap-3.5 p-4 rounded-2xl bg-white/5 border border-white/10 hover:border-[#F97316] transition-colors">
            <div class="w-10 h-10 rounded-xl bg-[#F97316]/15 text-[#F97316] flex items-center justify-center shrink-0"><?= icon('phone', 'w-5 h-5') ?></div>
            <div>
              <div class="font-mono text-[10px] text-slate-400 uppercase">Contact DASA TECH</div>
              <div class="font-mono font-bold text-base text-white">+91 76399 30148</div>
            </div>
          </a>
          <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20would%20like%20to%20request%20a%20RestoPOS%20demonstration%20for%20our%20restaurant." target="_blank" rel="noopener noreferrer" class="flex items-center gap-3.5 p-4 rounded-2xl bg-white/5 border border-white/10 hover:border-[#25D366] transition-colors">
            <div class="w-10 h-10 rounded-xl bg-[#25D366]/20 text-[#25D366] flex items-center justify-center shrink-0"><?= whatsapp_icon('w-5 h-5') ?></div>
            <div>
              <div class="font-mono text-[10px] text-slate-400 uppercase">Discuss Customisation</div>
              <div class="font-display font-bold text-base text-white">WhatsApp RestoPOS Demo Desk</div>
            </div>
          </a>
        </div>
      </div>

      <div class="lg:col-span-7 bg-white text-[#0B162C] rounded-3xl p-7 sm:p-10 shadow-2xl">
        <form id="restopos-enquiry-form" class="space-y-4">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>" />
          <div class="hidden" aria-hidden="true">
            <label for="rp_website_url">Website</label>
            <input id="rp_website_url" type="text" name="website_url" tabindex="-1" autocomplete="off" />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="rp_name" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Name *</label>
              <input id="rp_name" name="name" type="text" required placeholder="Your full name" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-sm focus:outline-none focus:border-[#EA580C]" />
            </div>
            <div>
              <label for="rp_rest" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Restaurant Name *</label>
              <input id="rp_rest" name="company" type="text" required placeholder="Hotel / Restaurant / Café name" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-sm focus:outline-none focus:border-[#EA580C]" />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="rp_phone" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Phone *</label>
              <input id="rp_phone" name="phone" type="tel" required placeholder="+91 98765 43210" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-sm focus:outline-none focus:border-[#EA580C]" />
            </div>
            <div>
              <label for="rp_email" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Email</label>
              <input id="rp_email" name="email" type="email" placeholder="owner@restaurant.in" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-sm focus:outline-none focus:border-[#EA580C]" />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label for="rp_btype" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Business Type</label>
              <select id="rp_btype" name="business_type" class="w-full px-3 py-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-sm focus:outline-none focus:border-[#EA580C]">
                <option value="Restaurant / Small Hotel">Restaurant / Small Hotel</option>
                <option value="Café / Bakery">Café / Bakery</option>
                <option value="Catering Business">Catering Business</option>
                <option value="Parcel / Takeaway Counter">Parcel / Takeaway Counter</option>
                <option value="Multi-Counter Food Court">Multi-Counter Food Court</option>
              </select>
            </div>
            <div>
              <label for="rp_counters" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Counters</label>
              <select id="rp_counters" name="counters" class="w-full px-3 py-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-sm focus:outline-none focus:border-[#EA580C]">
                <option value="1 Counter">1 Counter</option>
                <option value="2 - 3 Counters">2 – 3 Counters</option>
                <option value="4+ Counters">4+ Counters</option>
              </select>
            </div>
            <div>
              <label for="rp_current" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Current Billing</label>
              <select id="rp_current" name="current_billing" class="w-full px-3 py-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-sm focus:outline-none focus:border-[#EA580C]">
                <option value="Manual / Paper Bills">Manual / Paper Bills</option>
                <option value="Basic Billing Machine">Basic Billing Machine</option>
                <option value="Existing POS Software">Existing POS Software</option>
              </select>
            </div>
          </div>

          <div>
            <label for="rp_features" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Required Features</label>
            <input id="rp_features" name="features" type="text" placeholder="e.g., Tamil/English POS, Kitchen Tokens, Cash & Bank Reconciliation, Wages" class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-sm focus:outline-none focus:border-[#EA580C]" />
          </div>

          <div>
            <label for="rp_message" class="block text-xs font-mono font-bold uppercase text-[#475569] mb-1.5">Message *</label>
            <textarea id="rp_message" name="message" rows="3" required placeholder="Tell us about your restaurant counters, kitchen workflow, and demo preference..." class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-sm focus:outline-none focus:border-[#EA580C]"></textarea>
          </div>

          <label class="flex items-start gap-2.5 text-xs text-[#475569] cursor-pointer">
            <input type="checkbox" name="consent" required class="mt-0.5 rounded border-[#E2E8F0] text-[#EA580C]" />
            <span>I consent to DASA TECH contacting me to schedule a RestoPOS demonstration.</span>
          </label>

          <div id="rp-form-status" class="hidden rounded-xl p-3.5 text-xs font-semibold"></div>

          <button type="submit" id="rp-submit-btn" class="rp-btn-primary w-full py-4 rounded-full font-display font-bold text-sm cursor-pointer">
            Request a Free Demo &amp; Submit Enquiry
          </button>
        </form>
      </div>
    </div>
  </section>

</div>

<script>
(function () {
  // Interactive RestoPOS Demo (Isolated Fictional Data, Integer Paise Precision)
  var MENU = [
    { id: 'dosa', cat: 'tiffin', name: 'Ghee Roast Dosa', pricePaise: 12000 },
    { id: 'idli', cat: 'tiffin', name: 'Idli (2 Pcs) & Vada', pricePaise: 6000 },
    { id: 'meals', cat: 'meals', name: 'South Indian Veg Meals', pricePaise: 16000 },
    { id: 'biryani', cat: 'meals', name: 'Chicken Biryani', pricePaise: 22000 },
    { id: 'coffee', cat: 'beverages', name: 'Filter Coffee', pricePaise: 4000 },
    { id: 'cake', cat: 'beverages', name: 'Plum Cake Slice', pricePaise: 7500 }
  ];
  var cart = { dosa: 2, coffee: 2 };
  var activeCat = 'all';
  var orderMode = 'Dine-In';

  function fmt(paise) {
    return '₹' + (paise / 100).toFixed(2);
  }

  function renderMenu() {
    var grid = document.getElementById('demo-menu-grid');
    if (!grid) return;
    grid.innerHTML = '';
    MENU.filter(function (m) { return activeCat === 'all' || m.cat === activeCat; }).forEach(function (item) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'text-left p-3.5 rounded-2xl bg-[#F8FAFC] hover:bg-[#FFF7ED] border border-[#E2E8F0] hover:border-[#EA580C] transition-colors cursor-pointer';
      btn.innerHTML = '<div class="font-display font-bold text-xs text-[#0B162C]">' + item.name + '</div><div class="font-mono text-xs font-bold text-[#EA580C] mt-1">' + fmt(item.pricePaise) + '</div>';
      btn.addEventListener('click', function () {
        cart[item.id] = (cart[item.id] || 0) + 1;
        renderCart();
      });
      grid.appendChild(btn);
    });
  }

  function calcTotals() {
    var subtotalPaise = 0;
    Object.keys(cart).forEach(function (id) {
      var item = MENU.find(function (m) { return m.id === id; });
      if (item && cart[id] > 0) subtotalPaise += item.pricePaise * cart[id];
    });
    var discRs = Math.max(0, parseFloat((document.getElementById('demo-discount-input') || {}).value || '0') || 0);
    var discPaise = Math.min(subtotalPaise, Math.round(discRs * 100));
    var taxablePaise = Math.max(0, subtotalPaise - discPaise);
    var gstOn = !!((document.getElementById('demo-gst-toggle') || {}).checked);
    var gstPaise = gstOn ? Math.round(taxablePaise * 0.05) : 0;
    var totalPaise = taxablePaise + gstPaise;
    return { subtotalPaise: subtotalPaise, discPaise: discPaise, gstPaise: gstPaise, totalPaise: totalPaise };
  }

  function renderCart() {
    var box = document.getElementById('demo-cart-items');
    if (!box) return;
    box.innerHTML = '';
    var keys = Object.keys(cart).filter(function (k) { return cart[k] > 0; });
    if (keys.length === 0) {
      box.innerHTML = '<div class="text-[#475569] italic py-2">Tap menu items on the left to build a sample bill.</div>';
    } else {
      keys.forEach(function (id) {
        var item = MENU.find(function (m) { return m.id === id; });
        var row = document.createElement('div');
        row.className = 'flex items-center justify-between gap-2 bg-white border border-[#E2E8F0] rounded-xl px-3 py-2';
        row.innerHTML = '<span class="font-semibold text-[#0B162C] truncate">' + item.name + '</span>' +
          '<div class="flex items-center gap-1.5 shrink-0">' +
          '<button type="button" data-q="-1" class="w-6 h-6 rounded bg-slate-100 font-bold cursor-pointer">-</button>' +
          '<span class="font-mono font-bold w-5 text-center">' + cart[id] + '</span>' +
          '<button type="button" data-q="1" class="w-6 h-6 rounded bg-slate-100 font-bold cursor-pointer">+</button>' +
          '</div>';
        row.querySelector('[data-q="-1"]').addEventListener('click', function () { cart[id] = Math.max(0, cart[id] - 1); renderCart(); });
        row.querySelector('[data-q="1"]').addEventListener('click', function () { cart[id] = cart[id] + 1; renderCart(); });
        box.appendChild(row);
      });
    }
    var t = calcTotals();
    document.getElementById('demo-subtotal').textContent = fmt(t.subtotalPaise);
    document.getElementById('demo-gst-val').textContent = fmt(t.gstPaise);
    document.getElementById('demo-total').textContent = fmt(t.totalPaise);

    var cashP = Math.round((parseFloat(document.getElementById('demo-pay-cash').value || '0') || 0) * 100);
    var upiP = Math.round((parseFloat(document.getElementById('demo-pay-upi').value || '0') || 0) * 100);
    var cardP = Math.round((parseFloat(document.getElementById('demo-pay-card').value || '0') || 0) * 100);
    var paidP = cashP + upiP + cardP;
    var diffP = t.totalPaise - paidP;
    var lbl = document.getElementById('demo-balance-label');
    var val = document.getElementById('demo-balance-val');
    if (diffP > 0) {
      lbl.textContent = 'Credit Pending:';
      val.textContent = fmt(diffP);
    } else if (diffP < 0) {
      lbl.textContent = 'Change / Excess:';
      val.textContent = fmt(Math.abs(diffP));
    } else {
      lbl.textContent = 'Status:';
      val.textContent = 'Fully Settled';
    }
  }

  document.querySelectorAll('.demo-cat-btn').forEach(function (b) {
    b.addEventListener('click', function () {
      activeCat = b.getAttribute('data-demo-cat');
      document.querySelectorAll('.demo-cat-btn').forEach(function (x) {
        var act = x === b;
        x.className = act
          ? 'demo-cat-btn px-3.5 py-2 rounded-xl bg-[#0B162C] text-white text-xs font-bold cursor-pointer'
          : 'demo-cat-btn px-3.5 py-2 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B162C] text-xs font-bold cursor-pointer';
      });
      renderMenu();
    });
  });

  document.querySelectorAll('.demo-mode-btn').forEach(function (b) {
    b.addEventListener('click', function () {
      orderMode = b.getAttribute('data-demo-mode');
      document.getElementById('demo-mode-label').textContent = orderMode;
      document.querySelectorAll('.demo-mode-btn').forEach(function (x) {
        var act = x === b;
        x.className = act
          ? 'demo-mode-btn px-3.5 py-1.5 rounded-lg bg-[#EA580C] text-white font-bold cursor-pointer'
          : 'demo-mode-btn px-3.5 py-1.5 rounded-lg bg-white/10 text-slate-200 font-bold cursor-pointer';
      });
    });
  });

  ['demo-gst-toggle', 'demo-discount-input', 'demo-pay-cash', 'demo-pay-upi', 'demo-pay-card'].forEach(function (id) {
    var el = document.getElementById(id);
    if (el) el.addEventListener('input', renderCart);
    if (el) el.addEventListener('change', renderCart);
  });

  var clr = document.getElementById('demo-clear-btn');
  if (clr) clr.addEventListener('click', function () {
    cart = {};
    document.getElementById('demo-receipt-out').classList.add('hidden');
    renderCart();
  });

  var gen = document.getElementById('demo-generate-receipt');
  if (gen) gen.addEventListener('click', function () {
    var t = calcTotals();
    var lines = ['=== RESTOPOS SAMPLE RECEIPT (' + orderMode.toUpperCase() + ') ==='];
    Object.keys(cart).forEach(function (id) {
      var item = MENU.find(function (m) { return m.id === id; });
      if (item && cart[id] > 0) lines.push(item.name + ' x' + cart[id] + '  ' + fmt(item.pricePaise * cart[id]));
    });
    lines.push('----------------------------------------');
    lines.push('Subtotal : ' + fmt(t.subtotalPaise));
    lines.push('Discount : -' + fmt(t.discPaise));
    lines.push('GST (5%) : ' + fmt(t.gstPaise));
    lines.push('PAYABLE  : ' + fmt(t.totalPaise));
    lines.push('=== SAMPLE ONLY • NOT A REAL BILL ===');
    var out = document.getElementById('demo-receipt-out');
    out.textContent = lines.join('\n');
    out.classList.remove('hidden');
  });

  renderMenu();
  renderCart();

  // Enquiry Form Submission
  var form = document.getElementById('restopos-enquiry-form');
  var statusBox = document.getElementById('rp-form-status');
  var submitBtn = document.getElementById('rp-submit-btn');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      submitBtn.disabled = true;
      submitBtn.textContent = 'Submitting...';
      statusBox.className = 'hidden rounded-xl p-3.5 text-xs font-semibold';

      var fd = new FormData(form);
      var msg = '[Type: ' + (fd.get('business_type') || '') + ' | Counters: ' + (fd.get('counters') || '') + ' | Current: ' + (fd.get('current_billing') || '') + ' | Features: ' + (fd.get('features') || 'Full RestoPOS') + '] ' + (fd.get('message') || '');
      fetch('/api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: fd.get('name'),
          company: fd.get('company'),
          email: fd.get('email'),
          phone: fd.get('phone'),
          service: 'RestoPOS Restaurant Management Software',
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
          statusBox.textContent = (res.data.message || 'Demo request submitted!') + (res.data.refCode ? ' Reference: ' + res.data.refCode : '');
          form.reset();
        } else {
          statusBox.classList.add('bg-rose-50', 'text-rose-800', 'border', 'border-rose-200');
          statusBox.textContent = (res.data && res.data.message) ? res.data.message : 'Unable to submit request. Please call +91 76399 30148.';
        }
      })
      .catch(function () {
        statusBox.classList.remove('hidden');
        statusBox.classList.add('bg-rose-50', 'text-rose-800', 'border', 'border-rose-200');
        statusBox.textContent = 'Network error. Please call +91 76399 30148 or message us on WhatsApp.';
      })
      .finally(function () {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Request a Free Demo & Submit Enquiry';
      });
    });
  }
})();
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
