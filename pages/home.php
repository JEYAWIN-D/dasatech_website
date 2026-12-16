<?php
$pageTitle = 'DASA TECH — Custom Enterprise ERP, Industrial IoT & AI Software Development';
$pageDescription = 'DASA TECH engineers mission-critical custom ERP software, industrial IoT automation, AI computer vision, and cloud platforms for manufacturing, retail, and enterprises across South India.';
$canonicalPath = '/';
$schemaJson = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => 'DASA TECH',
    'url' => 'https://dasatech.in',
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => 'https://dasatech.in/services?q={search_term_string}',
        'query-input' => 'required name=search_term_string'
    ]
];

include __DIR__ . '/../includes/header.php';

$marqueeItems = [
    ['id' => 'expenses', 'name' => 'DASA EXPENCES SaaS', 'tagline' => 'Quotation to Project Handover', 'image' => 'https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=600&q=85', 'icon' => 'dollar-sign', 'link' => 'https://expense.dasatech.in'],
    ['id' => 'medflow', 'name' => 'MedFlow Pharmacy Software', 'tagline' => 'Pharmacy Operations & Billing', 'image' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=600&q=85', 'icon' => 'pill', 'link' => 'https://pharmacy.dasatech.in/'],
    ['id' => 'educore', 'name' => 'EduCore School System', 'tagline' => 'School & Campus Management', 'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=600&q=85', 'icon' => 'graduation-cap', 'link' => '/products/school-erp'],
    ['id' => 'factorysync', 'name' => 'IoT Factory Automation', 'tagline' => 'Smart Factory & Production Tracking', 'image' => 'https://images.unsplash.com/photo-1616401784845-180882ba9ba8?auto=format&fit=crop&w=600&q=85', 'icon' => 'factory', 'link' => '/products/factory-erp'],
    ['id' => 'wareflex', 'name' => 'WareFlex Warehouse System', 'tagline' => 'Smart Inventory & Stock Control', 'image' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=600&q=85', 'icon' => 'boxes', 'link' => '/products/warehouse-erp'],
    ['id' => 'snapshare', 'name' => 'SnapShare Photography Studio', 'tagline' => 'AI Photo Galleries & Event Studio CRM', 'image' => 'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?auto=format&fit=crop&w=600&q=85', 'icon' => 'sparkles', 'link' => '/products/snapshare-social'],
    ['id' => 'commerceengine', 'name' => 'CommerceEngine Store', 'tagline' => 'Online E-Commerce & Fast Checkout', 'image' => 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&w=600&q=85', 'icon' => 'shopping-cart', 'link' => '/products/ecommerce-engine'],
];
$infiniteMarquee = array_merge($marqueeItems, $marqueeItems, $marqueeItems);

$capabilities = [
    ['id' => 'ai-vision', 'icon' => 'cpu', 'title' => 'AI & Computer Vision', 'category' => 'ARTIFICIAL INTELLIGENCE', 'desc' => 'Smart AI tools, automated quality inspection, intelligent search, and decision support for your business.', 'tags' => ['Computer Vision', 'Smart Search', 'AI Inspection', 'Automated Quality'], 'img' => '/images/ai-computer-vision.jpg', 'link' => '/services/ai-solutions'],
    ['id' => 'erp-solutions', 'icon' => 'database', 'title' => 'ERP Solutions', 'category' => 'ENTERPRISE PLATFORMS', 'desc' => 'Custom all-in-one business software for managing inventory, billing, multi-branch stores, and daily operations.', 'tags' => ['Pharmacy ERP', 'School ERP', 'Warehouse WMS', 'Multi-Branch Sync'], 'img' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/custom-erp'],
    ['id' => 'crm-solutions', 'icon' => 'users', 'title' => 'CRM Solutions', 'category' => 'CUSTOMER RELATIONSHIP', 'desc' => 'Intelligent lead tracking, multi-channel customer communications, automated Signal inquiries, and visual sales pipelines.', 'tags' => ['Lead Pipeline', 'Signal Ingestion', 'Customer Radar', 'Sales Tracking'], 'img' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/crm-solutions'],
    ['id' => 'industrial-workflow-automation', 'icon' => 'radio', 'title' => 'Industrial Workflow Automation', 'category' => 'FACTORY AUTOMATION', 'desc' => 'Smart factory system that receives and manages orders using touchless NFC systems to automate production workflows from order handling to work execution.', 'tags' => ['Order Handling', 'NFC Smart Tags', 'Workflow Tracking', 'Automated Execution'], 'img' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/iot-solutions'],
    ['id' => 'web-mobile', 'icon' => 'globe', 'title' => 'Web & Mobile Development', 'category' => 'APPLICATION ARCHITECTURE', 'desc' => 'Fast, modern websites and mobile applications tailored for your customers and internal teams.', 'tags' => ['Mobile Apps', 'Web Applications', 'Custom Interfaces', 'Fast APIs'], 'img' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/web-mobile'],
    ['id' => 'cloud-devops', 'icon' => 'server', 'title' => 'Cloud & DevOps', 'category' => 'INFRASTRUCTURE & SCALE', 'desc' => 'Secure, reliable cloud hosting and setup to keep your applications fast, secure, and always online.', 'tags' => ['Cloud Hosting', '24/7 Availability', 'Secure Backups', 'Auto-Scaling'], 'img' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/software-development'],
    ['id' => 'business-automation', 'icon' => 'zap', 'title' => 'Business Automation', 'category' => 'WORKFLOW & PROCESS', 'desc' => 'Automated daily workflows, document scanning, digital forms, and instant system integrations.', 'tags' => ['Workflow Automation', 'Document Scanning', 'Task Schedulers', 'System Sync'], 'img' => 'https://images.unsplash.com/photo-1518432031352-d6fc5c10da5a?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/business-automation'],
    ['id' => 'digital-marketing', 'icon' => 'trending-up', 'title' => 'Digital Marketing', 'category' => 'GROWTH & MEDIA', 'desc' => 'Professional video making, poster designing, SEO, social media marketing, and targeted advertising tailored to your business goals.', 'tags' => ['Video Production', 'Poster Design', 'SEO & Search', 'Targeted Ads'], 'img' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/digital-marketing'],
];

$homeProducts = [
    ['id' => 'dasa-expenses', 'title' => 'DASA EXPENCES SaaS', 'category' => 'FINTECH & PROJECT EXPENSES', 'headline' => 'From Quotation to Project Handover. Every Rupee Accounted For.', 'desc' => 'Integrated quotation versioning, advance split payments, custom milestone billing, project expense P&L, and 6-point handover verification gate.', 'tags' => ['Split Payments', 'Milestone Billing', 'Handover Gate'], 'img' => 'https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=1200&q=90', 'link' => 'https://expense.dasatech.in', 'cta' => 'Launch Live DASA Expenses', 'external' => true],
    ['id' => 'pharmacy-erp', 'title' => 'DASA Pharmacy ERP', 'category' => 'HEALTHCARE & PHARMA', 'headline' => 'Complete pharmacy operations in one connected platform.', 'desc' => 'Automated batch & expiry management, medicine compliance tracking, quick customer billing, and smart stock alerts.', 'tags' => ['Batch Inventory', 'Regulated Drug Logs', 'Fast Billing'], 'img' => '/images/dasa-pharmacy-erp.jpg', 'link' => 'https://pharmacy.dasatech.in/', 'cta' => 'Launch Live Pharmacy ERP', 'external' => true],
    ['id' => 'school-erp', 'title' => 'DASA School & Campus ERP', 'category' => 'EDUCATION & CAMPUS', 'headline' => 'Unified institutional management for modern academia.', 'desc' => 'Complete school management system connecting student records, attendance, fee collection, and parent communication.', 'tags' => ['Student Records', 'Fee Management', 'Smart Attendance'], 'img' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=90', 'link' => '/products/school-erp', 'cta' => 'Explore DASA School & Campus ERP', 'external' => false],
    ['id' => 'warehouse-wms', 'title' => 'DASA Warehouse WMS Hub', 'category' => 'LOGISTICS & SUPPLY CHAIN', 'headline' => 'End-to-end inventory and depot control.', 'desc' => 'Real-time warehouse layout tracking, smart stock dispatching, barcode scanning, and multi-location inventory control.', 'tags' => ['Bin Layout', 'Smart Dispatch', 'Barcode Tracking'], 'img' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1200&q=90', 'link' => '/products/warehouse-erp', 'cta' => 'Explore DASA Warehouse WMS Hub', 'external' => false],
    ['id' => 'snapshare', 'title' => 'DASA SnapShare Photography Studio', 'category' => 'AI PHOTOGRAPHY & EVENT CRM', 'headline' => 'AI-powered event photo distribution and studio CRM.', 'desc' => '512D facial recognition photo search, dynamic QR guest galleries, digital contracts, and automated client delivery.', 'tags' => ['AI Face Search', 'Dynamic QR Hubs', 'Studio CRM'], 'img' => 'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?auto=format&fit=crop&w=1200&q=90', 'link' => '/products/snapshare-social', 'cta' => 'Explore DASA SnapShare Studio', 'external' => false],
    ['id' => 'ecommerce', 'title' => 'DASA Commerce Engine', 'category' => 'DIGITAL COMMERCE', 'headline' => 'High-concurrency storefronts engineered for scale.', 'desc' => 'Custom online stores, smooth checkout experience, payment processing, and automatic inventory sync.', 'tags' => ['Custom Store', 'Online Payments', 'Inventory Sync'], 'img' => 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&w=1200&q=90', 'link' => '/products/ecommerce-engine', 'cta' => 'Explore DASA Commerce Engine', 'external' => false],
];
?>
<main class="flex-grow w-full overflow-hidden bg-[#FAF7F2] text-[#141017]">

  <!-- 1. HERO SECTION -->
  <section id="top" class="relative min-h-screen flex flex-col justify-between overflow-hidden bg-[#120D16] text-white select-none pt-24 sm:pt-28">
    <div class="absolute inset-0 z-0 overflow-hidden" data-parallax-bg>
      <img
        src="/assets/img/hero-bg.jpg?v=2"
        alt="DASA TECH — Enterprise Software, ERP &amp; IoT Command Studio"
        class="w-full h-full object-cover object-center opacity-90"
      />
      <div class="absolute inset-0" style="background: linear-gradient(to right, #120D16 0%, rgba(18,13,22,0.88) 42%, rgba(18,13,22,0.45) 65%, transparent 100%);"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-[#120D16]/45 via-transparent to-[#120D16]/95"></div>
    </div>

    <div class="relative z-10 max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 w-full py-8 lg:py-12 my-auto pb-16">
      <div class="max-w-4xl space-y-6">
        <div class="flex items-center gap-2.5 text-xs sm:text-sm text-slate-300 font-medium reveal-on-scroll">
          <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
          <span class="text-white/90 font-medium tracking-wide">Enterprise Software, Automation &amp; IoT Systems</span>
        </div>

        <div class="font-display leading-[1.16] tracking-tight text-white drop-shadow-xl space-y-1">
          <div class="text-3xl sm:text-6xl lg:text-7xl font-extrabold pb-1">INTELLIGENT</div>
          <div class="text-3xl sm:text-6xl lg:text-7xl font-extrabold pb-1">ENTERPRISE</div>
          <div class="text-2xl sm:text-5xl lg:text-6xl font-light text-transparent tracking-wide pb-1" style="-webkit-text-stroke: 1.5px rgba(255, 255, 255, 0.9);">&amp; CONNECTED</div>
          <div class="text-3xl sm:text-6xl lg:text-7xl font-extrabold pb-1">DIGITAL</div>
          <div class="text-2xl sm:text-5xl lg:text-6xl font-light text-white/90 tracking-wide pb-1">SOLUTIONS FOR</div>
          <div class="text-3xl sm:text-6xl lg:text-7xl font-extrabold flex flex-wrap items-center gap-2 sm:gap-3 pb-1">
            <span class="text-color-shift">MODERN</span>
            <span class="text-3xl sm:text-6xl lg:text-7xl font-extrabold text-white">BUSINESSES</span>
          </div>
        </div>

        <p class="text-white/85 text-base sm:text-xl max-w-2xl leading-relaxed font-normal pt-2">
          We turn complex business challenges into reliable software, smart management platforms, and modern digital solutions built for growth.
        </p>

        <div class="pt-4 flex flex-wrap items-center gap-5">
          <a
            href="/contact"
            class="group inline-flex items-center gap-3 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 hover:from-amber-600 hover:via-orange-600 hover:to-rose-700 px-8 py-4 font-display font-bold text-sm text-white shadow-xl shadow-orange-500/30 hover:shadow-2xl hover:shadow-orange-500/50 hover:scale-105 border border-amber-300/40 transition-all duration-300 cursor-pointer"
          >
            <span>START YOUR PROJECT</span>
            <span class="w-8 h-8 rounded-full bg-white text-orange-600 flex items-center justify-center group-hover:scale-110 group-hover:rotate-45 transition-transform duration-300 shadow-xs">
              <?= icon('arrow-right', 'w-4 h-4') ?>
            </span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. TECH MARQUEE TICKER -->
  <section class="w-full py-6 bg-[#FAF7F2] border-y border-[#EFE6D8] overflow-hidden relative select-none z-20">
    <div class="w-full overflow-hidden relative py-3">
      <div class="animate-marquee flex items-center gap-6 w-max py-1">
        <?php foreach ($infiniteMarquee as $item): ?>
          <a
            href="<?= htmlspecialchars($item['link']) ?>"
            <?= strpos($item['link'], 'http') === 0 ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
            class="flex items-center gap-4 p-3.5 pr-6 rounded-2xl transition-all duration-300 shrink-0 cursor-pointer group bg-white/90 border border-[#EFE6D8] hover:border-amber-400 hover:bg-white hover:shadow-[0_8px_24px_rgba(217,119,6,0.14)] hover:-translate-y-0.5 shadow-2xs"
          >
            <div class="relative w-16 h-16 rounded-xl overflow-hidden shrink-0 border border-[#EFE6D8] bg-slate-900">
              <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
              <div class="absolute inset-0 bg-amber-500/10 group-hover:bg-transparent transition-colors"></div>
            </div>
            <div class="flex flex-col text-left">
              <div class="flex items-center gap-2">
                <div class="p-1.5 rounded-md bg-gradient-to-r from-amber-500 to-rose-600 text-white shadow-xs">
                  <?= icon($item['icon'], 'w-3.5 h-3.5') ?>
                </div>
                <span class="font-display font-black text-base leading-tight text-[#141017] group-hover:text-amber-700 transition-colors">
                  <?= htmlspecialchars($item['name']) ?>
                </span>
              </div>
              <div class="text-xs font-mono font-semibold text-[#6F6878] mt-1"><?= htmlspecialchars($item['tagline']) ?></div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 3. ABOUT DASA TECH -->
  <section id="about" class="relative text-white select-none">
    <div class="bg-[#130E17] py-16 sm:py-24 lg:py-32 relative overflow-clip border-t border-amber-500/10">
      <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-[radial-gradient(ellipse_at_center,rgba(245,158,11,0.14)_0%,rgba(225,29,72,0.06)_40%,transparent_70%)] pointer-events-none"></div>
      <div class="absolute top-0 right-0 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

      <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 relative z-10">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-16 items-center">
          <div class="lg:col-span-6 space-y-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-xs sm:text-sm font-mono font-bold text-amber-400 tracking-wider uppercase">
              <?= icon('sparkles', 'w-3.5 h-3.5 text-amber-400') ?>
              <span>About DASA TECH</span>
            </div>

            <div class="font-display leading-[1.18] tracking-tight space-y-2 pb-1">
              <h2 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-white">Building Smart</h2>
              <h2 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-white">Digital Solutions for</h2>
              <div class="text-3xl sm:text-6xl lg:text-7xl font-black text-color-shift pb-1">Growing Businesses</div>
            </div>

            <p class="text-amber-100/90 text-base sm:text-xl font-normal leading-relaxed max-w-xl">
              At DASA TECH, we combine deep technology experience with modern design to create easy-to-use software that connects your team, systems, and customers.
            </p>

            <div>
              <a
                href="/services"
                class="group inline-flex items-center gap-3 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 hover:from-amber-600 hover:via-orange-600 hover:to-rose-700 px-7 sm:px-8 py-3.5 sm:py-4 font-display font-bold text-sm text-white shadow-xl shadow-orange-500/30 hover:shadow-2xl hover:shadow-orange-500/50 border border-amber-300/40 transition-all duration-300 cursor-pointer"
              >
                <span>Explore Our Services</span>
                <span class="w-8 h-8 rounded-full bg-white text-orange-600 flex items-center justify-center group-hover:scale-110 group-hover:rotate-45 transition-transform duration-300 shadow-xs">
                  <?= icon('arrow-right', 'w-4 h-4') ?>
                </span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-6 relative">
            <div class="absolute -inset-4 rounded-3xl bg-gradient-to-tr from-amber-500/25 via-rose-500/15 to-transparent blur-2xl pointer-events-none"></div>
            <div class="relative rounded-3xl overflow-hidden border border-amber-500/30 bg-[#120D16] shadow-2xl group">
              <img
                src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=90"
                alt="Digital Engineering Environment"
                class="w-full h-[320px] sm:h-[460px] object-cover opacity-90 group-hover:scale-105 transition-transform duration-700"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-[#130E17]/95 via-[#130E17]/30 to-transparent"></div>

              <div class="absolute bottom-4 sm:bottom-6 left-4 sm:left-6 right-4 sm:right-6 p-3 sm:p-4 rounded-2xl bg-[#130E17]/90 backdrop-blur-md border border-amber-500/30 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 font-mono text-xs text-white">
                <div class="flex items-center gap-2.5 sm:gap-3">
                  <div class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse shrink-0"></div>
                  <div>
                    <div class="font-bold font-display text-xs sm:text-sm text-white">System Performance</div>
                    <div class="text-amber-200/80 text-[10px] sm:text-xs">24/7 Monitoring &amp; High Reliability</div>
                  </div>
                </div>
                <span class="self-start sm:self-auto font-bold text-[10px] sm:text-xs text-amber-300 bg-amber-500/20 px-2.5 py-1 rounded-full border border-amber-400/40">99.9% Uptime</span>
              </div>

              <div class="absolute top-6 right-6 p-3 rounded-2xl bg-gradient-to-r from-amber-500 to-rose-600 text-white shadow-lg flex items-center gap-2 font-mono text-xs font-bold border border-amber-300/40">
                <?= icon('cpu', 'w-4 h-4 text-amber-200') ?>
                <span>Connected Systems</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. CORE ENGINEERING CAPABILITIES (INTERACTIVE STAGE) -->
  <section class="py-24 lg:py-32 bg-[#FAF7F2] text-[#141017] relative overflow-hidden border-t border-[#EFE6D8] select-none" data-capabilities-story>
    <div class="absolute top-0 right-1/3 w-[600px] h-[600px] bg-gradient-to-br from-amber-500/10 via-orange-500/5 to-transparent rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-1/4 w-[500px] h-[500px] bg-gradient-to-tr from-amber-500/5 via-rose-500/5 to-transparent rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10 space-y-12 lg:space-y-16">
      <div class="max-w-3xl space-y-4">
        <div class="text-xs font-bold tracking-wider text-amber-800 uppercase">Core Engineering Capabilities</div>
        <h2 class="font-display font-black text-3xl sm:text-4xl lg:text-5xl text-[#141017] tracking-tight leading-[1.18] pb-1">
          Engineering Technology Built for <span class="text-color-shift">Real-World Impact.</span>
        </h2>
        <p class="text-[#64748B] text-base sm:text-lg leading-relaxed font-normal">
          Explore our core services to see how we help businesses streamline operations and build modern digital products.
        </p>
      </div>

      <div class="grid grid-cols-12 gap-8 lg:gap-14 items-stretch">
        <!-- Left List -->
        <div class="col-span-12 lg:col-span-6 flex flex-col justify-center space-y-3">
          <?php foreach ($capabilities as $idx => $cap): $isActive = $idx === 0; ?>
            <div
              data-cap-item="<?= $idx ?>"
              class="group relative p-5 lg:p-6 rounded-2xl transition-all duration-300 cursor-pointer border <?= $isActive ? 'bg-[#FDF8EE] border-amber-300 shadow-sm' : 'bg-white border-transparent hover:border-[#EFE6D8] hover:bg-[#FAF7F2]' ?>"
            >
              <div data-cap-indicator class="<?= $isActive ? '' : 'hidden' ?> absolute left-0 top-3 bottom-3 w-1.5 bg-gradient-to-b from-amber-500 via-orange-500 to-rose-600 rounded-r-full"></div>

              <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                  <span class="p-2.5 rounded-xl border transition-all duration-300 flex items-center justify-center <?= $isActive ? 'text-amber-700 bg-white border-amber-200 shadow-2xs scale-105' : 'text-[#94A3B8] bg-[#FAF7F2] border-[#EFE6D8] group-hover:text-amber-700 group-hover:bg-white' ?>">
                    <?= icon($cap['icon'], 'w-4 h-4') ?>
                  </span>
                  <h3 class="font-display font-bold text-lg sm:text-xl lg:text-2xl transition-colors <?= $isActive ? 'text-amber-800 font-black' : 'text-[#1E293B] group-hover:text-amber-800' ?>">
                    <?= htmlspecialchars($cap['title']) ?>
                  </h3>
                </div>
                <?= icon('chevron-right', 'w-5 h-5 transition-transform duration-300 ' . ($isActive ? 'text-amber-600 translate-x-1' : 'text-[#CBD5E1] group-hover:text-[#64748B]')) ?>
              </div>

              <!-- Mobile Inline Preview -->
              <div data-cap-mobile class="lg:hidden <?= $isActive ? '' : 'hidden' ?> pt-4 mt-4 border-t border-amber-200/60 space-y-4">
                <p class="text-sm text-[#475569] leading-relaxed"><?= htmlspecialchars($cap['desc']) ?></p>
                <div class="rounded-xl overflow-hidden border border-[#EFE6D8]">
                  <img src="<?= htmlspecialchars($cap['img']) ?>" alt="<?= htmlspecialchars($cap['title']) ?>" class="w-full h-48 object-cover" />
                </div>
                <div class="flex flex-wrap gap-2">
                  <?php foreach ($cap['tags'] as $tag): ?>
                    <span class="text-[11px] font-mono font-bold text-[#141017] bg-white px-2.5 py-1 rounded-md border border-[#EFE6D8]"><?= htmlspecialchars($tag) ?></span>
                  <?php endforeach; ?>
                </div>
                <a href="<?= htmlspecialchars($cap['link']) ?>" class="inline-flex items-center gap-2 font-display font-bold text-xs text-amber-700 hover:text-amber-900">
                  <span>Explore Capability</span>
                  <?= icon('arrow-right', 'w-3.5 h-3.5') ?>
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Right Sticky Stage (Desktop) -->
        <div class="hidden lg:block col-span-12 lg:col-span-6 relative">
          <div class="sticky top-28 h-[480px] w-full rounded-[28px] overflow-hidden border border-[#EFE6D8] bg-[#FAF7F2] shadow-xl flex flex-col justify-between p-2 group">
            <?php foreach ($capabilities as $idx => $cap): ?>
              <div data-cap-stage="<?= $idx ?>" class="<?= $idx === 0 ? 'flex' : 'hidden' ?> relative w-full h-full rounded-[24px] overflow-hidden flex-col justify-between">
                <img src="<?= htmlspecialchars($cap['img']) ?>" alt="<?= htmlspecialchars($cap['title']) ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" />
                <div class="absolute inset-0 bg-gradient-to-t from-[#141017]/95 via-[#141017]/60 to-transparent pointer-events-none"></div>
                <div class="absolute inset-0 bg-gradient-to-tr from-amber-500/20 via-orange-600/10 to-transparent pointer-events-none"></div>

                <div class="relative z-10 p-6 flex items-center justify-between">
                  <span class="text-[11px] font-mono font-bold text-white bg-black/40 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/20 uppercase tracking-wider">
                    <?= htmlspecialchars($cap['category']) ?>
                  </span>
                  <span class="text-xs font-mono font-bold text-white bg-gradient-to-r from-amber-500 to-rose-600 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-amber-300/40 flex items-center gap-1.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>CORE ARCHITECTURE</span>
                  </span>
                </div>

                <div class="relative z-10 p-6 sm:p-8 space-y-4 text-white">
                  <h4 class="font-display font-black text-2xl sm:text-3xl text-white tracking-tight leading-tight"><?= htmlspecialchars($cap['title']) ?></h4>
                  <p class="text-[#E2E8F0] text-sm sm:text-base leading-relaxed font-normal max-w-lg"><?= htmlspecialchars($cap['desc']) ?></p>
                  <div class="flex flex-wrap gap-2 pt-1">
                    <?php foreach ($cap['tags'] as $tag): ?>
                      <span class="text-[11px] font-mono font-bold text-white bg-white/15 backdrop-blur-md px-3 py-1 rounded-lg border border-white/20"><?= htmlspecialchars($tag) ?></span>
                    <?php endforeach; ?>
                  </div>
                  <div class="pt-2">
                    <a href="<?= htmlspecialchars($cap['link']) ?>" class="inline-flex items-center gap-2 font-display font-bold text-sm text-amber-300 hover:text-amber-100 transition-colors group/link">
                      <span>Explore <?= htmlspecialchars($cap['title']) ?></span>
                      <?= icon('arrow-right', 'w-4 h-4 group-hover/link:translate-x-1.5 transition-transform duration-300') ?>
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. PRODUCTS SHOWCASE -->
  <section class="py-24 lg:py-32 bg-[#FAF7F2] text-[#141017] relative overflow-hidden border-t border-[#EFE6D8] select-none">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 space-y-12">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-3 max-w-2xl">
          <div class="text-xs font-bold tracking-wider text-amber-800 uppercase">Products &amp; Solutions</div>
          <h2 class="font-display font-black text-3xl sm:text-4xl lg:text-5xl text-[#141017] tracking-tight leading-tight">
            Proprietary Software <span class="text-color-shift">Built for Scale</span>
          </h2>
          <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Production-ready SaaS platforms and custom enterprise suites running live across healthcare, fintech, education, and industrial manufacturing.
          </p>
        </div>
        <a href="/products" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#141017] text-white hover:bg-amber-600 font-display font-bold text-xs sm:text-sm transition-colors shadow-lg shrink-0">
          <span>View All 15+ Platforms</span>
          <?= icon('arrow-right', 'w-4 h-4') ?>
        </a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        <?php foreach ($homeProducts as $prod): ?>
          <a
            href="<?= htmlspecialchars($prod['link']) ?>"
            <?= $prod['external'] ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
            class="group relative h-[350px] rounded-[24px] overflow-hidden border-2 border-[#EFE6D8] hover:border-amber-400 bg-[#120D16] shadow-md hover:shadow-2xl hover:shadow-amber-500/20 transition-all duration-500 flex flex-col justify-between p-5"
          >
            <img src="<?= htmlspecialchars($prod['img']) ?>" alt="<?= htmlspecialchars($prod['title']) ?>" loading="lazy" class="absolute inset-0 w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-700" />
            <div class="absolute inset-0 bg-gradient-to-t from-[#120D16] via-[#120D16]/45 to-transparent"></div>

            <div class="relative z-10 flex items-center justify-between">
              <span class="text-[10px] font-mono font-bold text-white bg-[#120D16]/80 backdrop-blur-md px-3 py-1 rounded-full border border-white/20 uppercase tracking-wider">
                <?= htmlspecialchars($prod['category']) ?>
              </span>
              <span class="text-[9px] font-mono font-bold text-amber-300 bg-[#120D16]/90 px-2.5 py-0.5 rounded-full border border-amber-500/40 flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                <span><?= $prod['external'] ? 'LIVE CLOUD' : 'PRODUCTION READY' ?></span>
              </span>
            </div>

            <div class="relative z-10 space-y-3">
              <div class="p-4 rounded-2xl bg-[#120D16]/90 backdrop-blur-md border border-white/15 space-y-2">
                <h3 class="font-display font-black text-lg sm:text-xl text-white leading-tight"><?= htmlspecialchars($prod['title']) ?></h3>
                <p class="text-xs text-slate-300 line-clamp-2"><?= htmlspecialchars($prod['desc']) ?></p>
                <div class="pt-1 flex items-center justify-between">
                  <span class="text-xs font-display font-bold text-amber-300 group-hover:text-amber-200"><?= htmlspecialchars($prod['cta']) ?></span>
                  <span class="w-7 h-7 rounded-full bg-gradient-to-r from-amber-500 to-rose-600 text-white flex items-center justify-center shrink-0">
                    <?= icon($prod['external'] ? 'external-link' : 'arrow-right', 'w-3.5 h-3.5') ?>
                  </span>
                </div>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 6. CUSTOMERS SHOWCASE -->
  <?php include __DIR__ . '/../includes/sections/customers-showcase.php'; ?>

  <!-- 7. COLLABORATORS -->
  <section class="relative py-20 lg:py-24 bg-[#FAF7F2] overflow-hidden border-t border-b border-[#EFE6D8] select-none">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[300px] rounded-full blur-[120px] pointer-events-none opacity-40" style="background: radial-gradient(circle, rgba(245,158,11,0.15) 0%, rgba(225,29,72,0.06) 60%, transparent 80%);"></div>

    <div class="max-w-4xl mx-auto px-6 sm:px-10 relative z-10 space-y-12">
      <div class="text-center max-w-xl mx-auto space-y-3">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-50 border border-amber-200/80 shadow-2xs text-xs font-mono font-bold text-amber-800 tracking-wider uppercase">
          <?= icon('users', 'w-3.5 h-3.5 text-amber-600') ?>
          <span>OUR COLLABORATORS</span>
        </div>
        <h2 class="font-display font-black text-3xl sm:text-4xl lg:text-5xl text-[#141017] tracking-tight">
          Our Strategic <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600">Collaborators</span>
        </h2>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-normal">
          Partnering with visionary technology, software, and automation partners to deliver complete, future-ready solutions.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 lg:gap-8 max-w-2xl mx-auto items-stretch">
        <div class="group relative p-7 sm:p-8 rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 hover:shadow-xl hover:shadow-amber-500/10 shadow-xs hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center text-center gap-5">
          <div class="w-full h-24 rounded-2xl bg-gradient-to-b from-[#FAF7F2] to-white border border-[#EFE6D8] flex items-center justify-center p-4 shadow-2xs group-hover:scale-105 transition-transform duration-300">
            <img src="/images/dc-innovision-logo.png" alt="DC Innovision Logo" class="max-h-11 max-w-[135px] object-contain" />
          </div>
          <h3 class="font-display font-black text-xl sm:text-2xl text-[#141017] group-hover:text-amber-700 transition-colors">DC Innovision</h3>
        </div>
        <div class="group relative p-7 sm:p-8 rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 hover:shadow-xl hover:shadow-amber-500/10 shadow-xs hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center text-center gap-5">
          <div class="w-full h-24 rounded-2xl bg-gradient-to-b from-[#FAF7F2] to-white border border-[#EFE6D8] flex items-center justify-center p-4 shadow-2xs group-hover:scale-105 transition-transform duration-300">
            <img src="/images/nexomatic-logo.svg" alt="Nexomatic Logo" class="max-h-12 max-w-[110px] object-contain" />
          </div>
          <h3 class="font-display font-black text-xl sm:text-2xl text-[#141017] group-hover:text-amber-700 transition-colors">Nexomatic</h3>
        </div>
      </div>
    </div>
  </section>

  <!-- 8. FINAL CTA & CONSULTATION BRIEF -->
  <?php include __DIR__ . '/../includes/sections/cta.php'; ?>

</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
