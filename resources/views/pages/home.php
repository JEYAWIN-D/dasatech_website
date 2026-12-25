<?php
$pageTitle = 'DASA TECH — Custom Software, ERP, Industrial IoT, Smart Home & Digital Marketing';
$pageDescription = 'DASA TECH Software Solutions (Erode, Tamil Nadu) builds intelligent business software, customized ERP platforms, modern websites, mobile apps, industrial automation, smart home systems, and SEO/GEO/AEO digital growth.';
$canonicalPath = '/';
$schemaJson = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => 'DASA TECH Software Solutions',
    'url' => 'https://dasatech.in',
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => 'https://dasatech.in/services?q={search_term_string}',
        'query-input' => 'required name=search_term_string'
    ]
];

$faqSchema = [
    ['q' => 'What services does DASA TECH Software Solutions provide?', 'a' => 'DASA TECH provides three core pillars: BUILD (Custom ERP, Software, Websites, Mobile Apps, E-Commerce), AUTOMATE (Smart Home Automation with Nexomatic, Industrial IoT, NFC Workflows, Agricultural Automation), and GROW (Digital Marketing, Reels, SEO, GEO, AEO, AIO, SXO).'],
    ['q' => 'Where is DASA TECH located and which areas do you serve?', 'a' => 'DASA TECH is headquartered in Erode, Tamil Nadu, India, serving startups, SMEs, and enterprises across Erode, Tirupur, Coimbatore, Salem, Chennai, Bengaluru, and pan-India.'],
    ['q' => 'Do you build custom ERP software without per-seat recurring fees?', 'a' => 'Yes. DASA TECH builds modular custom ERP platforms for textiles, pharmacies, schools, warehouses, and manufacturing with tailored workflows, GST compliance, and no per-seat licensing penalties.'],
    ['q' => 'Can I enquire for Smart Home Automation or Digital Marketing separately?', 'a' => 'Yes. Each service—whether Smart Home Automation (in collaboration with Nexomatic), Industrial IoT, Custom ERP, or Digital Marketing packages—can be requested individually. Call or WhatsApp +91 76399 30148.'],
];

include __DIR__ . '/../../layouts/header.php';

$marqueeItems = [
    ['name' => 'DASA EXPENCES SaaS', 'tagline' => 'Quotation to Project Handover', 'image' => 'https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=600&q=85', 'icon' => 'dollar-sign', 'link' => 'https://expense.dasatech.in'],
    ['name' => 'MedFlow Pharmacy ERP', 'tagline' => 'Pharmacy Operations & Billing', 'image' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=600&q=85', 'icon' => 'pill', 'link' => 'https://pharmacy.dasatech.in/'],
    ['name' => 'EduCore School System', 'tagline' => 'School & Campus Management', 'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=600&q=85', 'icon' => 'graduation-cap', 'link' => '/products/school-erp'],
    ['name' => 'IoT Factory Automation', 'tagline' => 'Smart Factory & NFC Workflows', 'image' => 'https://images.unsplash.com/photo-1616401784845-180882ba9ba8?auto=format&fit=crop&w=600&q=85', 'icon' => 'factory', 'link' => '/industrial-automation'],
    ['name' => 'Smart Home Automation', 'tagline' => 'Nexomatic × DASA TECH', 'image' => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=600&q=85', 'icon' => 'home', 'link' => '/home-automation'],
    ['name' => 'Digital Marketing & SEO/GEO', 'tagline' => 'Reels, SEO, GEO, AEO & Ads', 'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=600&q=85', 'icon' => 'megaphone', 'link' => '/digital-marketing'],
    ['name' => 'WareFlex Warehouse WMS', 'tagline' => 'Smart Inventory & Bin Control', 'image' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=600&q=85', 'icon' => 'boxes', 'link' => '/products/warehouse-erp'],
];
$infiniteMarquee = array_merge($marqueeItems, $marqueeItems, $marqueeItems);

$capabilities = [
    ['id' => 'erp-solutions', 'icon' => 'database', 'title' => 'Custom ERP Solutions', 'category' => 'ENTERPRISE PLATFORMS', 'desc' => 'Custom all-in-one business software for managing inventory, GST billing, multi-branch stores, textiles, and daily operations.', 'tags' => ['Pharmacy ERP', 'School ERP', 'Textile ERP', 'Warehouse WMS'], 'img' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/custom-erp'],
    ['id' => 'web-mobile', 'icon' => 'globe', 'title' => 'Website & Mobile Development', 'category' => 'DIGITAL PRODUCTS', 'desc' => 'Fast, SEO-ready websites, headless e-commerce stores, and cross-platform Android/iOS mobile apps tailored for your business.', 'tags' => ['Business Websites', 'Mobile Apps', 'E-Commerce', 'Fast APIs'], 'img' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/web-mobile'],
    ['id' => 'industrial-iot', 'icon' => 'factory', 'title' => 'Industrial IoT & Automation', 'category' => 'FACTORY AUTOMATION', 'desc' => 'NFC factory workflows, machine connectivity, PLC/SCADA integration, LoRaWAN agriculture, and live production dashboards.', 'tags' => ['NFC Workflows', 'PLC / SCADA', 'Agri Automation', 'Telemetry'], 'img' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=90', 'link' => '/industrial-automation'],
    ['id' => 'smart-home', 'icon' => 'home', 'title' => 'Smart Home Automation', 'category' => 'NEXOMATIC × DASA TECH', 'desc' => 'Residential smart lighting, switches, AC/TV control, AI energy insights, water tank automation, smart gates, and safety sensors.', 'tags' => ['Smart Switches', 'Energy Insights', 'Safety Sensors', 'Offline Ready'], 'img' => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=1200&q=90', 'link' => '/home-automation'],
    ['id' => 'digital-marketing', 'icon' => 'trending-up', 'title' => 'Digital Marketing & SEO/GEO', 'category' => 'GROWTH & MEDIA', 'desc' => 'Reels production, branded posters, SEO, GEO, AEO, AIO, SXO, YouTube Video SEO, Google Business Profile, and Meta/Google Ads.', 'tags' => ['Reels & Posters', 'SEO + GEO', 'AEO & AIO', 'Performance Ads'], 'img' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=90', 'link' => '/digital-marketing'],
    ['id' => 'ai-vision', 'icon' => 'cpu', 'title' => 'AI & Computer Vision', 'category' => 'ARTIFICIAL INTELLIGENCE', 'desc' => 'Optical defect inspection, facial recognition studio tools, and private RAG AI assistants for enterprise workflows.', 'tags' => ['Computer Vision', 'Edge AI', 'Smart Search', 'Automation'], 'img' => '/assets/img/media/ai-computer-vision.jpg', 'link' => '/services/ai-solutions'],
];

$homeProducts = [
    ['id' => 'dasa-expenses', 'title' => 'DASA EXPENCES SaaS', 'category' => 'FINTECH & PROJECT EXPENSES', 'desc' => 'Integrated quotation versioning, advance split payments (Cash + UPI + Bank), custom milestone billing, and 6-point handover verification gate.', 'img' => 'https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=1200&q=90', 'link' => 'https://expense.dasatech.in', 'cta' => 'Launch Live DASA Expenses', 'external' => true],
    ['id' => 'pharmacy-erp', 'title' => 'DASA Pharmacy ERP', 'category' => 'HEALTHCARE & PHARMA', 'desc' => 'Sub-second POS billing, automated FEFO batch expiry alerts, Schedule H1 drug compliance, and multi-branch stock sync.', 'img' => '/assets/img/media/dasa-pharmacy-erp.jpg', 'link' => 'https://pharmacy.dasatech.in/', 'cta' => 'Launch Live Pharmacy ERP', 'external' => true],
    ['id' => 'school-erp', 'title' => 'DASA School & Campus ERP', 'category' => 'EDUCATION & CAMPUS', 'desc' => 'Unified school management connecting admissions, biometric attendance, fee billing, gradebooks, and parent communication.', 'img' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=90', 'link' => '/products/school-erp', 'cta' => 'Explore School ERP', 'external' => false],
    ['id' => 'warehouse-wms', 'title' => 'DASA Warehouse WMS Hub', 'category' => 'LOGISTICS & SUPPLY CHAIN', 'desc' => '3D bin location tracking, wave picking, handheld PDA barcode scanning, and multi-depot inventory control.', 'img' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1200&q=90', 'link' => '/products/warehouse-erp', 'cta' => 'Explore Warehouse WMS', 'external' => false],
    ['id' => 'snapshare', 'title' => 'DASA SnapFlow Studio AI', 'category' => 'AI PHOTOGRAPHY & CRM', 'desc' => '512D facial recognition photo search, dynamic QR guest galleries, digital contracts, and studio billing.', 'img' => 'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?auto=format&fit=crop&w=1200&q=90', 'link' => '/products/snapshare-social', 'cta' => 'Explore SnapFlow AI', 'external' => false],
    ['id' => 'ecommerce', 'title' => 'DASA Commerce Engine', 'category' => 'DIGITAL COMMERCE', 'desc' => 'Fast online storefronts, frictionless UPI/card checkout, vendor commission splits, and live inventory sync.', 'img' => 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&w=1200&q=90', 'link' => '/products/ecommerce-engine', 'cta' => 'Explore Commerce Engine', 'external' => false],
];
?>
<main class="flex-grow w-full overflow-x-hidden bg-[#FAF7F2] text-[#141017]">

  <!-- 1. HERO SECTION -->
  <section id="top" class="relative min-h-[82vh] lg:min-h-[92vh] flex flex-col justify-center overflow-hidden bg-[#120D16] text-white select-none pt-24 sm:pt-28 pb-16">
    <div class="absolute inset-0 z-0 overflow-hidden">
      <img
        src="/assets/img/hero-bg.jpg?v=2"
        alt="DASA TECH Software Solutions — Enterprise ERP, Automation and Digital Growth"
        class="w-full h-full object-cover object-center opacity-85"
      />
      <div class="absolute inset-0" style="background: linear-gradient(to right, #120D16 0%, rgba(18,13,22,0.92) 48%, rgba(18,13,22,0.55) 75%, rgba(18,13,22,0.35) 100%);"></div>
    </div>

    <div class="relative z-10 max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 w-full py-6 lg:py-10">
      <div class="max-w-4xl space-y-6">
        <div class="inline-flex flex-wrap items-center gap-3 text-xs sm:text-sm text-amber-300 font-mono font-bold">
          <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/15 border border-amber-400/30">
            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
            <span>Erode, Tamil Nadu • Pan-India Delivery</span>
          </span>
          <a href="tel:+917639930148" class="inline-flex items-center gap-1.5 text-white hover:text-amber-300 transition">
            <?= icon('phone', 'w-3.5 h-3.5 text-amber-400') ?>
            <span>+91 76399 30148</span>
          </a>
        </div>

        <h1 class="font-display font-black text-3xl sm:text-5xl lg:text-6xl xl:text-[64px] leading-[1.1] tracking-tight text-white">
          Technology That Simplifies Business.
          <span class="text-color-shift block mt-1">Innovation That Moves It Forward.</span>
        </h1>

        <p class="text-slate-200 text-base sm:text-xl max-w-2xl leading-relaxed font-normal">
          DASA TECH builds intelligent business software, customized ERP platforms, modern websites, mobile applications, industrial automation systems and digital growth solutions that help businesses operate smarter and grow confidently.
        </p>

        <!-- Primary & Secondary CTAs -->
        <div class="pt-2 flex flex-wrap items-center gap-4">
          <a
            href="/contact"
            class="inline-flex items-center gap-3 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 hover:from-amber-400 hover:to-rose-500 px-7 py-3.5 font-display font-bold text-sm text-white shadow-xl shadow-orange-500/25 transition-all hover:-translate-y-0.5"
          >
            <span>Discuss Your Project</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a
            href="#solutions"
            class="inline-flex items-center gap-2 rounded-full bg-white/10 hover:bg-white/20 border border-white/25 px-6 py-3.5 font-display font-bold text-sm text-white transition-all"
          >
            <span>Explore Our Solutions</span>
          </a>
        </div>

        <!-- Clear Customer Pathways -->
        <div class="pt-4 border-t border-white/10">
          <div class="text-[11px] font-mono uppercase tracking-wider text-slate-400 mb-2.5">Quick Pathways — Choose What You Need:</div>
          <div class="flex flex-wrap gap-2">
            <a href="/software-development" class="px-3.5 py-1.5 rounded-full bg-white/[0.07] hover:bg-amber-500/20 border border-white/15 hover:border-amber-400/50 text-xs font-medium text-slate-200 transition">Business Software</a>
            <a href="/services/custom-erp" class="px-3.5 py-1.5 rounded-full bg-white/[0.07] hover:bg-amber-500/20 border border-white/15 hover:border-amber-400/50 text-xs font-medium text-slate-200 transition">ERP Development</a>
            <a href="/services/web-mobile" class="px-3.5 py-1.5 rounded-full bg-white/[0.07] hover:bg-amber-500/20 border border-white/15 hover:border-amber-400/50 text-xs font-medium text-slate-200 transition">Website Development</a>
            <a href="/services/web-mobile" class="px-3.5 py-1.5 rounded-full bg-white/[0.07] hover:bg-amber-500/20 border border-white/15 hover:border-amber-400/50 text-xs font-medium text-slate-200 transition">Mobile Applications</a>
            <a href="/industrial-automation" class="px-3.5 py-1.5 rounded-full bg-white/[0.07] hover:bg-amber-500/20 border border-white/15 hover:border-amber-400/50 text-xs font-medium text-slate-200 transition">Industrial Automation</a>
            <a href="/home-automation" class="px-3.5 py-1.5 rounded-full bg-white/[0.07] hover:bg-amber-500/20 border border-white/15 hover:border-amber-400/50 text-xs font-medium text-slate-200 transition">Smart Home Automation</a>
            <a href="/digital-marketing" class="px-3.5 py-1.5 rounded-full bg-white/[0.07] hover:bg-amber-500/20 border border-white/15 hover:border-amber-400/50 text-xs font-medium text-slate-200 transition">Digital Marketing &amp; SEO</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- TECH MARQUEE -->
  <section class="w-full py-5 bg-white border-y border-[#EFE6D8] overflow-hidden relative select-none z-20">
    <div class="w-full overflow-hidden relative py-2">
      <div class="animate-marquee flex items-center gap-5 w-max py-1">
        <?php foreach ($infiniteMarquee as $item): ?>
          <a
            href="<?= htmlspecialchars($item['link']) ?>"
            <?= strpos($item['link'], 'http') === 0 ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
            class="flex items-center gap-3.5 p-3 pr-5 rounded-2xl transition-all shrink-0 bg-[#FAF7F2] border border-[#EFE6D8] hover:border-amber-400 hover:bg-white shadow-2xs"
          >
            <div class="w-12 h-12 rounded-xl overflow-hidden shrink-0 border border-[#EFE6D8] bg-slate-900">
              <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy" class="w-full h-full object-cover" />
            </div>
            <div>
              <div class="font-display font-bold text-sm text-[#141017]"><?= htmlspecialchars($item['name']) ?></div>
              <div class="text-[11px] font-mono text-slate-500"><?= htmlspecialchars($item['tagline']) ?></div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 2. PRIMARY SERVICES: BUILD • AUTOMATE • GROW -->
  <section id="solutions" class="py-16 lg:py-24 bg-[#FAF7F2] border-b border-[#EFE6D8]">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 space-y-12">
      <div class="max-w-3xl space-y-3">
        <div class="text-xs font-mono font-bold text-amber-800 uppercase tracking-wider">Three Core Business Strengths</div>
        <h2 class="font-display font-black text-3xl sm:text-4xl lg:text-5xl text-[#141017] tracking-tight">
          Build. Automate. <span class="text-color-shift">Grow.</span>
        </h2>
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
          Everything your business needs—from custom software and ERP systems to physical automation and measurable online visibility.
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
        <!-- BUILD -->
        <div class="p-8 rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-sm hover:shadow-xl transition-all flex flex-col justify-between space-y-6">
          <div class="space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-mono font-bold">01 • BUILD</div>
            <h3 class="font-display font-black text-2xl text-[#141017]">Software, ERP, Web &amp; Mobile</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Custom ERP platforms, websites, mobile applications, e-commerce stores, and SaaS systems tailored to your exact workflows without per-seat software bloat.
            </p>
            <ul class="space-y-2 text-xs text-slate-700 font-medium">
              <li class="flex items-center gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0') ?><span>Custom ERP (Textile, Pharmacy, School, WMS)</span></li>
              <li class="flex items-center gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0') ?><span>Websites, E-Commerce &amp; Flutter Mobile Apps</span></li>
              <li class="flex items-center gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0') ?><span>DASA EXPENCES Project Finance SaaS</span></li>
            </ul>
          </div>
          <a href="/services/custom-erp" class="inline-flex items-center gap-2 text-sm font-display font-bold text-amber-700 hover:text-amber-900">
            <span>Explore Software &amp; ERP</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
        </div>

        <!-- AUTOMATE -->
        <div class="p-8 rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-sm hover:shadow-xl transition-all flex flex-col justify-between space-y-6">
          <div class="space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-mono font-bold">02 • AUTOMATE</div>
            <h3 class="font-display font-black text-2xl text-[#141017]">Smart Home &amp; Industrial IoT</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Two dedicated automation pathways: residential Smart Home Automation (in collaboration with Nexomatic) and Industrial IoT, NFC workflows, PLC/SCADA &amp; Agri telemetry.
            </p>
            <ul class="space-y-2 text-xs text-slate-700 font-medium">
              <li class="flex items-center gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0') ?><span>Smart Home (Lights, AC, Water Tank, Gate, Safety)</span></li>
              <li class="flex items-center gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0') ?><span>Industrial NFC Factory Workflows &amp; PLC/SCADA</span></li>
              <li class="flex items-center gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0') ?><span>LoRaWAN &amp; Agricultural Pump Automation</span></li>
            </ul>
          </div>
          <div class="flex flex-wrap gap-4">
            <a href="/home-automation" class="inline-flex items-center gap-1.5 text-sm font-display font-bold text-amber-700 hover:text-amber-900">
              <span>Smart Home</span>
              <?= icon('arrow-right', 'w-4 h-4') ?>
            </a>
            <a href="/industrial-automation" class="inline-flex items-center gap-1.5 text-sm font-display font-bold text-slate-700 hover:text-amber-800">
              <span>Industrial IoT</span>
              <?= icon('arrow-right', 'w-4 h-4') ?>
            </a>
          </div>
        </div>

        <!-- GROW -->
        <div class="p-8 rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-sm hover:shadow-xl transition-all flex flex-col justify-between space-y-6">
          <div class="space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-mono font-bold">03 • GROW</div>
            <h3 class="font-display font-black text-2xl text-[#141017]">Digital Marketing &amp; Search</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Reels production, poster creatives, YouTube SEO, Google Business Profile, Paid Ads, and all 5 search disciplines (SEO, GEO, AEO, AIO, SXO).
            </p>
            <ul class="space-y-2 text-xs text-slate-700 font-medium">
              <li class="flex items-center gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0') ?><span>Reels (With / Without Shooting) &amp; Posters</span></li>
              <li class="flex items-center gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0') ?><span>SEO, GEO, AEO, AIO &amp; SXO Optimization</span></li>
              <li class="flex items-center gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0') ?><span>Monthly Plans Starting ₹18,000 + GST</span></li>
            </ul>
          </div>
          <a href="/digital-marketing" class="inline-flex items-center gap-2 text-sm font-display font-bold text-amber-700 hover:text-amber-900">
            <span>Explore Digital Marketing</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. BUSINESS PROBLEMS WE SOLVE -->
  <section class="py-16 lg:py-24 bg-white border-b border-[#EFE6D8]">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 space-y-10">
      <div class="max-w-3xl space-y-3">
        <div class="text-xs font-mono font-bold text-amber-800 uppercase tracking-wider">Real Operational Challenges</div>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Business Problems We Solve</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $problems = [
            ['Manual Billing & Fragmented Spreadsheets', 'Replacing disconnected Excel sheets and paper challans with a single GST-ready ERP covering stock, billing, and branches.', '/services/custom-erp'],
            ['Uncollected Project Dues & Expense Leakage', 'Tracking quotations, split receipts (Cash + UPI + Bank), and blocking final deliverable release until dues clear with DASA EXPENCES.', '/products/dasa-expenses'],
            ['Outdated Websites & Poor Mobile Experience', 'Building fast, responsive, conversion-focused websites and Flutter mobile apps that load cleanly on every device.', '/services/web-mobile'],
            ['Factory Floor Blind Spots & Paper Job Cards', 'Digitizing production stages with touchless NFC workstations, PLC telemetry, and real-time OEE dashboards.', '/industrial-automation'],
            ['High Home Electricity Bills & Safety Worries', 'Automating switches, ACs, water tank pumps, smart gates, and safety sensors for Indian homes via Nexomatic × DASA TECH.', '/home-automation'],
            ['Invisible Online Brand & Zero Enquiries', 'Driving discoverability across Google Search, Maps, Reels, YouTube, and AI answers through SEO, GEO, AEO, AIO & SXO.', '/digital-marketing'],
        ];
        foreach ($problems as $prob): ?>
          <a href="<?= $prob[2] ?>" class="p-6 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] hover:border-amber-400 transition-all space-y-2.5 group">
            <h3 class="font-display font-bold text-lg text-[#141017] group-hover:text-amber-700 transition-colors"><?= htmlspecialchars($prob[0]) ?></h3>
            <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($prob[1]) ?></p>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 4. OUR TECHNOLOGY CAPABILITIES (INTERACTIVE STAGE) -->
  <section class="py-16 lg:py-24 bg-[#FAF7F2] text-[#141017] border-b border-[#EFE6D8]" data-capabilities-story>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 space-y-10">
      <div class="max-w-3xl space-y-3">
        <div class="text-xs font-mono font-bold text-amber-800 uppercase tracking-wider">Our Technology Capabilities</div>
        <h2 class="font-display font-black text-3xl sm:text-4xl lg:text-5xl text-[#141017]">
          Full-Spectrum Engineering <span class="text-color-shift">Under One Roof</span>
        </h2>
      </div>

      <div class="grid grid-cols-12 gap-8 items-stretch">
        <div class="col-span-12 lg:col-span-6 space-y-3">
          <?php foreach ($capabilities as $idx => $cap): $isActive = $idx === 0; ?>
            <div data-cap-item="<?= $idx ?>" class="group relative p-5 rounded-2xl transition-all cursor-pointer border <?= $isActive ? 'bg-white border-amber-400 shadow-sm' : 'bg-white/70 border-[#EFE6D8] hover:bg-white' ?>">
              <div data-cap-indicator class="<?= $isActive ? '' : 'hidden' ?> absolute left-0 top-3 bottom-3 w-1.5 bg-gradient-to-b from-amber-500 to-rose-600 rounded-r-full"></div>
              <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                  <span class="p-2.5 rounded-xl bg-[#FAF7F2] border border-[#EFE6D8] text-amber-700"><?= icon($cap['icon'], 'w-4 h-4') ?></span>
                  <h3 class="font-display font-bold text-lg sm:text-xl text-[#141017]"><?= htmlspecialchars($cap['title']) ?></h3>
                </div>
                <?= icon('chevron-right', 'w-5 h-5 text-amber-600') ?>
              </div>
              <div data-cap-mobile class="lg:hidden <?= $isActive ? '' : 'hidden' ?> pt-4 mt-4 border-t border-[#EFE6D8] space-y-3">
                <p class="text-sm text-slate-600"><?= htmlspecialchars($cap['desc']) ?></p>
                <a href="<?= htmlspecialchars($cap['link']) ?>" class="inline-flex items-center gap-1.5 text-xs font-display font-bold text-amber-700">Explore <?= htmlspecialchars($cap['title']) ?> <?= icon('arrow-right', 'w-3.5 h-3.5') ?></a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="hidden lg:block col-span-12 lg:col-span-6">
          <div class="sticky top-28 h-[460px] w-full rounded-3xl overflow-hidden border border-[#EFE6D8] bg-[#120D16] shadow-xl">
            <?php foreach ($capabilities as $idx => $cap): ?>
              <div data-cap-stage="<?= $idx ?>" class="<?= $idx === 0 ? 'flex' : 'hidden' ?> relative w-full h-full flex-col justify-between p-8 text-white">
                <img src="<?= htmlspecialchars($cap['img']) ?>" alt="<?= htmlspecialchars($cap['title']) ?>" loading="lazy" class="absolute inset-0 w-full h-full object-cover opacity-60" />
                <div class="absolute inset-0 bg-gradient-to-t from-[#120D16] via-[#120D16]/60 to-transparent"></div>
                <div class="relative z-10">
                  <span class="px-3 py-1 rounded-full bg-black/50 border border-white/20 text-xs font-mono font-bold text-amber-300"><?= htmlspecialchars($cap['category']) ?></span>
                </div>
                <div class="relative z-10 space-y-4">
                  <h4 class="font-display font-black text-3xl text-white"><?= htmlspecialchars($cap['title']) ?></h4>
                  <p class="text-slate-200 text-base leading-relaxed"><?= htmlspecialchars($cap['desc']) ?></p>
                  <div class="flex flex-wrap gap-2">
                    <?php foreach ($cap['tags'] as $tag): ?>
                      <span class="text-xs font-mono font-bold bg-white/15 px-3 py-1 rounded-lg border border-white/20"><?= htmlspecialchars($tag) ?></span>
                    <?php endforeach; ?>
                  </div>
                  <a href="<?= htmlspecialchars($cap['link']) ?>" class="inline-flex items-center gap-2 font-display font-bold text-sm text-amber-300 hover:text-white pt-1">
                    <span>Explore <?= htmlspecialchars($cap['title']) ?></span>
                    <?= icon('arrow-right', 'w-4 h-4') ?>
                  </a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5-9. DEDICATED SOLUTION SPOTLIGHTS (ERP, WEB/MOBILE, INDUSTRIAL IOT, SMART HOME, DIGITAL MARKETING) -->
  <section class="py-16 lg:py-24 bg-white border-b border-[#EFE6D8]">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 space-y-10">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- 5. Industry-Specific ERP -->
        <div class="p-8 rounded-3xl bg-[#FAF7F2] border border-[#EFE6D8] space-y-4">
          <div class="text-xs font-mono font-bold text-amber-800 uppercase">Industry-Specific ERP Solutions</div>
          <h3 class="font-display font-black text-2xl text-[#141017]">ERP Built for Indian Industries</h3>
          <p class="text-sm text-slate-600 leading-relaxed">
            Custom ERP suites for <strong>Textiles &amp; Garments</strong> (Tirupur, Erode, Karur), <strong>Pharmacies</strong> (FEFO &amp; Schedule H1), <strong>Schools &amp; Colleges</strong>, <strong>Manufacturing &amp; Dairy</strong>, and <strong>Warehouses</strong>—with full GST E-Invoicing.
          </p>
          <a href="/services/custom-erp" class="inline-flex items-center gap-2 text-sm font-display font-bold text-amber-700">Explore Custom ERP <?= icon('arrow-right', 'w-4 h-4') ?></a>
        </div>

        <!-- 6. Website & Mobile Development -->
        <div class="p-8 rounded-3xl bg-[#FAF7F2] border border-[#EFE6D8] space-y-4">
          <div class="text-xs font-mono font-bold text-amber-800 uppercase">Website &amp; Mobile Development</div>
          <h3 class="font-display font-black text-2xl text-[#141017]">Websites, E-Commerce &amp; Mobile Apps</h3>
          <p class="text-sm text-slate-600 leading-relaxed">
            Fast, SEO-structured corporate websites, online stores, and Flutter Android/iOS apps engineered for mobile responsiveness, clean UX, and enquiry conversion.
          </p>
          <a href="/services/web-mobile" class="inline-flex items-center gap-2 text-sm font-display font-bold text-amber-700">Explore Web &amp; Mobile <?= icon('arrow-right', 'w-4 h-4') ?></a>
        </div>

        <!-- 7. Industrial IoT & Automation -->
        <div class="p-8 rounded-3xl bg-[#FAF7F2] border border-[#EFE6D8] space-y-4">
          <div class="text-xs font-mono font-bold text-amber-800 uppercase">Industrial IoT &amp; Automation</div>
          <h3 class="font-display font-black text-2xl text-[#141017]">Factories, Textile &amp; Agriculture</h3>
          <p class="text-sm text-slate-600 leading-relaxed">
            Touchless NFC job workflows, Siemens PLC &amp; Modbus SCADA machine telemetry, per-machine energy metering, and LoRaWAN agricultural pump &amp; drip irrigation automation.
          </p>
          <a href="/industrial-automation" class="inline-flex items-center gap-2 text-sm font-display font-bold text-amber-700">Explore Industrial IoT <?= icon('arrow-right', 'w-4 h-4') ?></a>
        </div>

        <!-- 8. Smart Home Automation (Nexomatic x DASA TECH) -->
        <div class="p-8 rounded-3xl bg-[#FAF7F2] border border-[#EFE6D8] space-y-4">
          <div class="text-xs font-mono font-bold text-amber-800 uppercase">Nexomatic – In Collaboration with DASA TECH</div>
          <h3 class="font-display font-black text-2xl text-[#141017]">Smart Living. Stronger India.</h3>
          <p class="text-sm text-slate-600 leading-relaxed">
            Residential smart switches, AC/TV IR control, AI energy insights, water tank automation, smart gates, CCTV hubs, and safety sensors for 1 BHK to 4+ BHK villas.
          </p>
          <a href="/home-automation" class="inline-flex items-center gap-2 text-sm font-display font-bold text-amber-700">Explore Smart Home Automation <?= icon('arrow-right', 'w-4 h-4') ?></a>
        </div>
      </div>

      <!-- 9. Digital Marketing Banner -->
      <div class="p-8 sm:p-10 rounded-3xl bg-[#120D16] text-white flex flex-col lg:flex-row lg:items-center justify-between gap-6 border border-amber-500/25">
        <div class="space-y-2 max-w-2xl">
          <div class="text-xs font-mono font-bold text-amber-400 uppercase tracking-wider">Digital Marketing &amp; Online Growth</div>
          <h3 class="font-display font-black text-2xl sm:text-3xl text-white">Reels, Posters, SEO, GEO, AEO, AIO, SXO &amp; Paid Ads</h3>
          <p class="text-sm text-slate-300 leading-relaxed">
            Get found on Google, YouTube, Instagram, and AI search tools. Starter (₹18,000/mo), Growth (₹29,000/mo), and Premium (₹39,000/mo) + GST packages available.
          </p>
        </div>
        <a href="/digital-marketing" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shrink-0 shadow-lg">
          <span>View Digital Marketing Services</span>
          <?= icon('arrow-right', 'w-4 h-4') ?>
        </a>
      </div>
    </div>
  </section>

  <!-- 10. PRODUCTS & PROPRIETARY PLATFORMS -->
  <section class="py-16 lg:py-24 bg-[#FAF7F2] border-b border-[#EFE6D8]">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 space-y-10">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="space-y-2">
          <div class="text-xs font-mono font-bold text-amber-800 uppercase tracking-wider">Products &amp; Proprietary Platforms</div>
          <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Production-Ready Software Suites</h2>
        </div>
        <a href="/products" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#141017] text-white hover:bg-amber-700 text-xs font-display font-bold transition">
          <span>View All Platforms</span>
          <?= icon('arrow-right', 'w-4 h-4') ?>
        </a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($homeProducts as $prod): ?>
          <a href="<?= htmlspecialchars($prod['link']) ?>" <?= $prod['external'] ? 'target="_blank" rel="noopener noreferrer"' : '' ?> class="group rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-sm hover:shadow-xl overflow-hidden flex flex-col justify-between transition-all">
            <div>
              <div class="h-48 overflow-hidden bg-slate-900 relative">
                <img src="<?= htmlspecialchars($prod['img']) ?>" alt="<?= htmlspecialchars($prod['title']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#120D16]/90 text-amber-300 text-[10px] font-mono font-bold"><?= htmlspecialchars($prod['category']) ?></span>
              </div>
              <div class="p-6 space-y-2">
                <h3 class="font-display font-black text-xl text-[#141017] group-hover:text-amber-700 transition-colors"><?= htmlspecialchars($prod['title']) ?></h3>
                <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($prod['desc']) ?></p>
              </div>
            </div>
            <div class="px-6 pb-6 pt-2 flex items-center justify-between text-xs font-display font-bold text-amber-700">
              <span><?= htmlspecialchars($prod['cta']) ?></span>
              <?= icon($prod['external'] ? 'external-link' : 'arrow-right', 'w-4 h-4') ?>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 11 & 14. CUSTOMERS SHOWCASE & TECHNOLOGY PARTNERS -->
  <?php include __DIR__ . '/../partials/customers-showcase.php'; ?>

  <!-- 12 & 13. ENGINEERING APPROACH & WHY CHOOSE DASA TECH -->
  <section class="py-16 lg:py-24 bg-white border-b border-[#EFE6D8]">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-12">
      <div class="lg:col-span-6 space-y-6">
        <div class="text-xs font-mono font-bold text-amber-800 uppercase">Our Engineering Approach</div>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Structured Delivery, Zero Guesswork</h2>
        <div class="space-y-4">
          <?php
          $approach = [
              ['01. Discovery', 'Understanding your business workflow, bottlenecks, and goals.'],
              ['02. Architecture', 'Designing clean databases, responsive UIs, and hardware/software flows.'],
              ['03. Build & QA', 'Iterative implementation with security, performance, and mobile testing.'],
              ['04. Launch & Support', 'Smooth deployment, team training, and ongoing engineering support.'],
          ];
          foreach ($approach as $ap): ?>
            <div class="p-4 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] flex items-start gap-3">
              <?= icon('check-circle-2', 'w-5 h-5 text-amber-600 shrink-0 mt-0.5') ?>
              <div>
                <div class="font-display font-bold text-base text-[#141017]"><?= htmlspecialchars($ap[0]) ?></div>
                <p class="text-sm text-slate-600"><?= htmlspecialchars($ap[1]) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="lg:col-span-6 space-y-6">
        <div class="text-xs font-mono font-bold text-amber-800 uppercase">Why Choose DASA TECH</div>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Built for Long-Term Trust</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <?php
          $reasons = [
              ['Direct Founder Partnership', 'Work directly with Founder & CEO Jeyawin D and our senior engineers.'],
              ['Software + IoT + Growth', 'One accountable partner across ERP, automation, websites, and SEO/GEO.'],
              ['Zero Seat Penalties', 'Custom-built systems tailored to your business without inflated per-user fees.'],
              ['Honest Reporting', 'Clear deliverables, real analytics, and transparent communication.'],
          ];
          foreach ($reasons as $re): ?>
            <div class="p-5 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] space-y-2">
              <h3 class="font-display font-bold text-base text-[#141017]"><?= htmlspecialchars($re[0]) ?></h3>
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($re[1]) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="pt-2">
          <div class="text-xs font-mono font-bold text-slate-500 uppercase mb-3">Technology Collaborators</div>
          <div class="flex flex-wrap items-center gap-4">
            <div class="px-5 py-3 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] flex items-center gap-3">
              <img src="/assets/img/partners/dc-innovision-logo.png" alt="DC Innovision Logo" class="h-7 w-auto object-contain" />
              <span class="font-display font-bold text-sm text-[#141017]">DC Innovision</span>
            </div>
            <div class="px-5 py-3 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] flex items-center gap-3">
              <img src="/assets/img/partners/nexomatic-logo.svg" alt="Nexomatic Logo" class="h-7 w-auto object-contain" />
              <span class="font-display font-bold text-sm text-[#141017]">Nexomatic</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 15. FREQUENTLY ASKED QUESTIONS (AEO / GEO) -->
  <section class="py-16 lg:py-24 bg-[#FAF7F2]">
    <div class="max-w-4xl mx-auto px-4 sm:px-10 space-y-8">
      <div class="text-center space-y-2">
        <div class="text-xs font-mono font-bold text-amber-800 uppercase">Frequently Asked Questions</div>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Answers to Common Questions</h2>
      </div>
      <div class="space-y-4">
        <?php foreach ($faqSchema as $faq): ?>
          <details class="group p-6 rounded-2xl bg-white border border-[#EFE6D8] open:border-amber-400 shadow-2xs">
            <summary class="font-display font-bold text-base sm:text-lg text-[#141017] cursor-pointer list-none flex items-center justify-between gap-4">
              <span><?= htmlspecialchars($faq['q']) ?></span>
              <span class="text-amber-600 shrink-0"><?= icon('chevron-down', 'w-5 h-5') ?></span>
            </summary>
            <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed pt-3 border-t border-[#EFE6D8]"><?= htmlspecialchars($faq['a']) ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 16. FINAL ENQUIRY CTA -->
  <?php include __DIR__ . '/../partials/cta.php'; ?>

</main>
<?php include __DIR__ . '/../../layouts/footer.php'; ?>
