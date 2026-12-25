<?php
$dmData = require __DIR__ . '/../../../app/data/digital_marketing.php';

$pageTitle = 'Digital Marketing Agency in Erode | SEO, Reels & AI Search – DASA TECH';
$pageDescription = 'Grow your business with DASA TECH, a digital marketing agency in Erode offering professional Reels production, video shooting, SEO, social media marketing, GEO, AEO and performance marketing.';
$pageKeywords = 'Digital Marketing Agency in Erode, Digital Marketing Company in Erode, SEO Company in Erode, Social Media Marketing Agency in Erode, Professional Reels Shooting in Erode, Video Production Company in Erode, GEO Services, AEO Services, Search Experience Optimization, Digital Marketing Agency Tamil Nadu';
$canonicalPath = '/digital-marketing';
$ogImage = 'https://dasatech.in/assets/img/digital-marketing/hero-studio.jpg';
$defaultService = 'Digital Marketing & SEO/GEO';

$faqSchema = [
    ['q' => 'What digital marketing services does DASA TECH provide?', 'a' => 'DASA TECH provides 29 integrated digital marketing services across five pillars: Creative Production (Reels, video shooting, motion graphics, product photography, posters, branding), Social Media & Content (Instagram, Facebook, YouTube Shorts, YouTube SEO, English/Tamil blogs, WhatsApp/email, review management), Search Engine Optimization (Technical SEO, Local SEO, Google Business Profile, sitemaps, schema), AI Search Intelligence (GEO, AEO, AIO, SXO), and Performance Ads (Google Ads, Meta Ads, GA4 tracking).'],
    ['q' => 'How much does digital marketing cost?', 'a' => 'Monthly retainers are structured into three transparent plans: Starter at ₹18,000/month + GST, Growth at ₹29,000/month + GST, and Premium at ₹39,000/month + GST. Custom packages and individual services can also be quoted separately based on your exact scope.'],
    ['q' => 'Do you provide professional Reels shooting?', 'a' => 'Yes. We offer Reels WITH on-location shooting (where our team visits your showroom, factory, clinic, or office with camera and lighting gear) as well as Reels WITHOUT shooting (using your photos/clips with motion graphics and editing).'],
    ['q' => 'Can you manage Instagram and Facebook?', 'a' => 'Yes. Our Social Media Management covers content calendars, Reels, posters, captions, hashtags, cross-posting across Instagram, Facebook, and YouTube Shorts, and community engagement workflows.'],
    ['q' => 'Do you provide SEO services?', 'a' => 'Yes. We handle keyword & intent research, on-page optimization, technical Core Web Vitals fixes, Local SEO, Google Business Profile optimization, XML sitemaps, Google Search Console indexing, and structured data.'],
    ['q' => 'What is the difference between SEO and GEO?', 'a' => 'SEO focuses on improving organic rankings in traditional search engines like Google and Google Maps. GEO (Generative Engine Optimization) structures your company descriptions, service clarity, original insights, and citations so generative AI platforms like ChatGPT, Gemini, Perplexity, and Google AI Overviews can accurately discover and reference your business.'],
    ['q' => 'What are AEO, AIO and SXO?', 'a' => 'AEO (Answer Engine Optimization) structures content around direct customer questions and FAQs; AIO (AI Search Optimization) uses entity-based copy and JSON-LD structured data for machine readability; SXO (Search Experience Optimization) ensures fast, intent-matched landing pages that convert search visitors into phone, WhatsApp, and form enquiries.'],
    ['q' => 'Can you help businesses appear in AI search results?', 'a' => 'No ethical agency can promise guaranteed inclusion in ChatGPT, Gemini, Perplexity, or Google AI Overviews. However, clear factual service pages, original industry articles, consistent brand details, and validated structured data improve your eligibility and discoverability.'],
    ['q' => 'Do you provide Google Ads and Meta Ads?', 'a' => 'Yes. We plan, structure, and manage Google Search/Display Ads and Meta (Instagram & Facebook) awareness and lead campaigns with GA4 conversion tracking.'],
    ['q' => 'Do you create Tamil marketing content?', 'a' => 'Yes. Reels scripts, voice-overs, captions, posters, and SEO blog articles can be produced in English, Tamil, or both depending on your regional audience.'],
    ['q' => 'How long does SEO take?', 'a' => 'Technical indexing and early keyword movement are typically observed within 2 to 3 months, while stronger competitive organic rankings and lead momentum build over 4 to 6 months and beyond.'],
    ['q' => 'Is the advertising budget included?', 'a' => 'No. Paid advertising spend for Google Ads and Meta Ads is always separate and paid directly by the client to the advertising platform.'],
    ['q' => 'Is travel allowance included?', 'a' => 'No. Travel allowance (travel, food, and stay where required) for on-location video or photo shoots outside our base location in Erode is billed separately at actuals or per the approved quotation.'],
    ['q' => 'Can I choose individual services?', 'a' => 'Yes. You can engage DASA TECH for standalone services—such as Website SEO, Google Business Profile optimization, Product Photography, Corporate Video, or Reels packages—without committing to a full bundle.'],
    ['q' => 'How do you measure campaign performance?', 'a' => 'We configure Google Analytics 4 (GA4) and Google Search Console to track organic impressions, keyword clicks, ad reach/ROAS, phone call clicks, WhatsApp taps, and enquiry form submissions in clear monthly reports.'],
];

$schemaJson = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebSite',
            'name' => 'DASA TECH Software Solutions',
            'url' => 'https://dasatech.in',
        ],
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
            '@type' => 'ProfessionalService',
            'name' => 'DASA TECH Digital Marketing & Creative Production',
            'url' => 'https://dasatech.in/digital-marketing',
            'image' => $ogImage,
            'telephone' => '+91-76399-30148',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Erode',
                'addressRegion' => 'Tamil Nadu',
                'addressCountry' => 'IN',
            ],
            'areaServed' => ['Erode', 'Coimbatore', 'Tirupur', 'Salem', 'Tamil Nadu', 'India'],
        ],
        [
            '@type' => 'Service',
            'name' => 'Digital Marketing, Reels Production, SEO, GEO, AEO, AIO & SXO',
            'serviceType' => 'Digital Marketing Agency',
            'provider' => [
                '@type' => 'Organization',
                'name' => 'DASA TECH Software Solutions',
                'url' => 'https://dasatech.in',
            ],
            'areaServed' => ['@type' => 'State', 'name' => 'Tamil Nadu'],
            'description' => $pageDescription,
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://dasatech.in/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => 'https://dasatech.in/services'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Digital Marketing', 'item' => 'https://dasatech.in/digital-marketing'],
            ],
        ],
        [
            '@type' => 'WebPage',
            'name' => $pageTitle,
            'url' => 'https://dasatech.in/digital-marketing',
            'description' => $pageDescription,
        ],
    ],
];

include __DIR__ . '/../../layouts/header.php';
?>
<link rel="stylesheet" href="/assets/css/dm-agency.css?v=20261225" />

<div class="dm-agency min-h-screen pt-16 sm:pt-20">

  <!-- BREADCRUMB -->
  <nav aria-label="Breadcrumb" class="bg-white border-b border-[#E2E7F5]">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-3 flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
      <ol class="flex flex-wrap items-center gap-2 text-[#68738A]">
        <li><a href="/" class="hover:text-[#315EF5] font-semibold">Home</a></li>
        <li aria-hidden="true">/</li>
        <li><a href="/services" class="hover:text-[#315EF5] font-semibold">Services</a></li>
        <li aria-hidden="true">/</li>
        <li class="text-[#101B35] font-bold" aria-current="page">Digital Marketing</li>
      </ol>
      <span class="dm-pill px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider">
        Creative Production • Search Intelligence • Growth
      </span>
    </div>
  </nav>

  <!-- 1. HERO SECTION -->
  <section class="relative bg-[#101B35] text-white overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-24 lg:py-28">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6 space-y-6 relative z-10">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#315EF5]/20 border border-[#477BFF]/40 text-[#E8E9FF] text-xs font-mono font-bold uppercase tracking-wider">
            <span class="w-2 h-2 rounded-full bg-[#06B6D4]"></span>
            <span>DASA TECH • ERODE &amp; TAMIL NADU</span>
          </div>

          <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.08]">
            Make Your Brand <span class="text-[#477BFF]">Impossible to Ignore.</span>
          </h1>

          <p class="font-display font-bold text-lg sm:text-2xl text-[#E8E9FF]">
            Creative Content. Intelligent Marketing. Measurable Growth.
          </p>

          <p class="text-slate-300 text-base sm:text-lg leading-relaxed max-w-2xl">
            DASA TECH combines professional video production, social media marketing, performance campaigns and modern search optimization to help businesses attract customers, build trust and generate meaningful enquiries.
          </p>

          <div class="flex flex-wrap items-center gap-3.5 pt-2">
            <a href="#services-hub" class="dm-btn-primary inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-display font-bold text-sm">
              <span>Explore Our Services</span>
              <?= icon('arrow-right', 'w-4 h-4') ?>
            </a>
            <a href="#dm-enquiry" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white text-[#101B35] font-display font-bold text-sm hover:bg-[#E8E9FF] transition-colors">
              <span>Start Your Growth Journey</span>
            </a>
            <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full bg-white/10 border border-white/20 text-white font-mono font-bold text-xs sm:text-sm hover:bg-white/20 transition-colors">
              <?= icon('phone', 'w-4 h-4 text-[#06B6D4]') ?>
              <span>+91 76399 30148</span>
            </a>
          </div>

          <div class="flex flex-wrap items-center gap-5 pt-2 text-xs font-mono text-slate-300">
            <a href="#dm-enquiry" class="hover:text-white underline decoration-white/30">Book a Consultation</a>
            <span aria-hidden="true">•</span>
            <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20am%20interested%20in%20your%20Digital%20Marketing%2C%20Reels%20Production%20and%20SEO%20services." target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-[#25D366] font-bold hover:underline">
              <?= whatsapp_icon('w-4 h-4') ?>
              <span>WhatsApp Growth Desk</span>
            </a>
          </div>
        </div>

        <!-- Editorial Multi-Visual Studio Stack -->
        <div class="lg:col-span-6 relative space-y-4">
          <div class="rounded-3xl overflow-hidden border border-white/15 shadow-2xl bg-[#0B1326]">
            <img
              src="/assets/img/digital-marketing/hero-studio.jpg"
              alt="DASA TECH creative director and cinematographer filming commercial studio video"
              width="1408"
              height="792"
              loading="eager"
              fetchpriority="high"
              class="w-full h-auto object-cover"
            />
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="rounded-2xl bg-[#162447] border border-white/15 p-4 flex items-center gap-3.5">
              <img src="/assets/img/digital-marketing/reels-on-location.jpg" alt="On-location Reels shooting rig" width="600" height="338" loading="eager" class="w-16 h-12 rounded-xl object-cover shrink-0" />
              <div>
                <div class="font-mono text-[10px] font-bold uppercase text-[#06B6D4]">IN-HOUSE PRODUCTION</div>
                <div class="font-display font-bold text-sm text-white">Reels, Corporate &amp; Product Shoots</div>
              </div>
            </div>
            <div class="rounded-2xl bg-[#162447] border border-white/15 p-4 flex items-center gap-3.5">
              <img src="/assets/img/services/dm-seo-analytics.jpg" alt="SEO and GA4 analytics dashboard" width="600" height="338" loading="eager" class="w-16 h-12 rounded-xl object-cover shrink-0" />
              <div>
                <div class="font-mono text-[10px] font-bold uppercase text-[#E8E9FF]">SEARCH INTELLIGENCE</div>
                <div class="font-display font-bold text-sm text-white">SEO, GEO, AEO, AIO &amp; SXO</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. ALL 29 SERVICES — INTERACTIVE 5-CATEGORY EDITORIAL SHOWCASE -->
  <section id="services-hub" class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-20 sm:py-24 space-y-12">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
      <div class="space-y-3 max-w-3xl">
        <span class="dm-pill inline-flex px-3 py-1 rounded-full font-mono text-[11px] font-bold uppercase tracking-wider">29 INTEGRATED CAPABILITIES</span>
        <h2 class="font-display font-black text-3xl sm:text-5xl text-[#101B35] tracking-tight">
          Full-Spectrum Growth Studio
        </h2>
        <p class="text-[#68738A] text-base sm:text-lg leading-relaxed">
          Explore our 29 digital marketing services organized into five specialized pillars. Take individual services or combine them into a tailored growth retainer.
        </p>
      </div>
      <a href="#packages" class="inline-flex items-center gap-2 text-sm font-display font-bold text-[#315EF5] hover:underline shrink-0">
        <span>Jump to Monthly Packages</span>
        <?= icon('arrow-right', 'w-4 h-4') ?>
      </a>
    </div>

    <!-- Category Tabs -->
    <div class="flex flex-wrap gap-2.5 border-b border-[#E2E7F5] pb-4" role="tablist" aria-label="Digital Marketing Service Categories">
      <?php foreach ($dmData['categories'] as $cIdx => $cat): ?>
        <button
          type="button"
          role="tab"
          aria-selected="<?= $cIdx === 0 ? 'true' : 'false' ?>"
          data-dm-cat-tab="<?= htmlspecialchars($cat['id']) ?>"
          class="dm-cat-btn px-4 py-2.5 rounded-xl font-display font-bold text-xs sm:text-sm transition-all cursor-pointer <?= $cIdx === 0 ? 'bg-[#101B35] text-white shadow-md' : 'bg-white text-[#101B35] border border-[#E2E7F5] hover:border-[#315EF5]' ?>"
        >
          <span><?= htmlspecialchars($cat['label']) ?></span>
          <span class="ml-1.5 font-mono text-[11px] opacity-75">(<?= (int)$cat['count'] ?>)</span>
        </button>
      <?php endforeach; ?>
    </div>

    <!-- Category Panels (Asymmetric Editorial Layout + Numbered List) -->
    <div>
      <?php foreach ($dmData['categories'] as $cIdx => $cat): ?>
        <div id="dm-panel-<?= htmlspecialchars($cat['id']) ?>" class="dm-cat-panel space-y-10 <?= $cIdx === 0 ? '' : 'hidden' ?>">
          <!-- Asymmetric Feature Banner -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center bg-white rounded-3xl border border-[#E2E7F5] p-6 sm:p-10 shadow-sm">
            <div class="lg:col-span-5 space-y-4">
              <div class="font-mono text-xs font-bold uppercase tracking-wider text-[#315EF5]"><?= htmlspecialchars($cat['eyebrow']) ?></div>
              <h3 class="font-display font-black text-2xl sm:text-4xl text-[#101B35] leading-tight"><?= htmlspecialchars($cat['title']) ?></h3>
              <p class="text-[#68738A] text-sm sm:text-base leading-relaxed"><?= htmlspecialchars($cat['summary']) ?></p>
              <div class="pt-2">
                <a href="#dm-enquiry" class="dm-btn-primary inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-display font-bold">
                  <span>Enquire <?= htmlspecialchars($cat['label']) ?></span>
                  <?= icon('arrow-right', 'w-3.5 h-3.5') ?>
                </a>
              </div>
            </div>
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="rounded-2xl overflow-hidden border border-[#E2E7F5] aspect-[16/10]">
                <img src="<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['image_alt']) ?>" width="800" height="500" loading="lazy" class="w-full h-full object-cover" />
              </div>
              <div class="rounded-2xl overflow-hidden border border-[#E2E7F5] aspect-[16/10]">
                <img src="<?= htmlspecialchars($cat['secondary_image']) ?>" alt="<?= htmlspecialchars($cat['secondary_alt']) ?>" width="800" height="500" loading="lazy" class="w-full h-full object-cover" />
              </div>
            </div>
          </div>

          <!-- Numbered Editorial Service Breakdown -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <?php foreach ($cat['services'] as $sIdx => $srv): ?>
              <div class="dm-card rounded-2xl p-6 sm:p-7 flex flex-col justify-between gap-4">
                <div class="space-y-3">
                  <div class="flex items-center justify-between gap-3">
                    <span class="font-mono text-xs font-bold text-[#315EF5] bg-[#E8E9FF] px-2.5 py-1 rounded-md">
                      0<?= $sIdx + 1 ?>
                    </span>
                    <span class="font-mono text-[11px] text-[#68738A]"><?= htmlspecialchars($srv['industries']) ?></span>
                  </div>
                  <h4 class="font-display font-black text-xl text-[#101B35]"><?= htmlspecialchars($srv['name']) ?></h4>
                  <p class="text-sm text-[#68738A] leading-relaxed"><?= htmlspecialchars($srv['desc']) ?></p>
                </div>
                <div class="pt-4 border-t border-[#EEF1FA] grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                  <div>
                    <span class="font-mono text-[10px] font-bold uppercase text-[#68738A] block">Key Deliverable</span>
                    <span class="font-semibold text-[#101B35]"><?= htmlspecialchars($srv['deliverable']) ?></span>
                  </div>
                  <div>
                    <span class="font-mono text-[10px] font-bold uppercase text-[#315EF5] block">Business Benefit</span>
                    <span class="font-semibold text-[#101B35]"><?= htmlspecialchars($srv['benefit']) ?></span>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 3. REELS & VIDEO PRODUCTION SHOWCASE -->
  <section class="bg-white border-y border-[#E2E7F5] py-20 sm:py-24">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-12">
      <div class="max-w-3xl space-y-3">
        <span class="dm-pill inline-flex px-3 py-1 rounded-full font-mono text-[11px] font-bold uppercase tracking-wider">CREATIVE VIDEO STUDIO</span>
        <h2 class="font-display font-black text-3xl sm:text-5xl text-[#101B35] tracking-tight">
          From Concept to Camera. From Camera to Customers.
        </h2>
        <p class="text-[#68738A] text-base sm:text-lg">
          Choose full on-location commercial shooting or fast remote motion-graphics production—every vertical 9:16 Reel includes a 3-second hook, brand colors, captions, and conversion CTA.
        </p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- A. With Shooting -->
        <div class="rounded-3xl bg-[#F7F8FC] border border-[#E2E7F5] overflow-hidden flex flex-col justify-between">
          <div>
            <div class="aspect-[16/9] overflow-hidden">
              <img src="/assets/img/digital-marketing/reels-on-location.jpg" alt="On-location Reels shooting in showroom with gimbal and LED lights" width="1408" height="792" loading="lazy" class="w-full h-full object-cover" />
            </div>
            <div class="p-7 sm:p-9 space-y-4">
              <span class="inline-flex px-3 py-1 rounded-full bg-[#101B35] text-white font-mono text-[11px] font-bold">A. REELS WITH PROFESSIONAL SHOOTING</span>
              <h3 class="font-display font-black text-2xl text-[#101B35]">On-Location Commercial Shooting</h3>
              <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm text-[#101B35]">
                <?php foreach (['Camera operators & lighting rig', 'Showroom & factory shooting', 'Product demonstrations', 'Scriptwriting & shot planning', 'Professional editing & color', 'Captions & motion graphics'] as $item): ?>
                  <li class="flex items-start gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-[#315EF5] shrink-0 mt-0.5') ?><span><?= htmlspecialchars($item) ?></span></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
          <div class="mx-7 sm:mx-9 mb-7 p-4 rounded-2xl bg-[#E8E9FF] border border-[#315EF5]/20 text-xs font-mono text-[#101B35]">
            <strong>Commercial Note:</strong> Travel allowance (travel, food, and stay if required) for on-location shoots outside our Erode base location is billed additionally at actuals / per quotation.
          </div>
        </div>

        <!-- B. Without Shooting -->
        <div class="rounded-3xl bg-[#F7F8FC] border border-[#E2E7F5] overflow-hidden flex flex-col justify-between">
          <div>
            <div class="aspect-[16/9] overflow-hidden">
              <img src="/assets/img/digital-marketing/reels-motion-editing.jpg" alt="Video editor crafting vertical 9:16 Reels motion graphics and color grading" width="1408" height="792" loading="lazy" class="w-full h-full object-cover" />
            </div>
            <div class="p-7 sm:p-9 space-y-4">
              <span class="inline-flex px-3 py-1 rounded-full bg-[#315EF5] text-white font-mono text-[11px] font-bold">B. REELS WITHOUT SHOOTING</span>
              <h3 class="font-display font-black text-2xl text-[#101B35]">Remote Motion Graphics &amp; Editing</h3>
              <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm text-[#101B35]">
                <?php foreach (['Client-provided footage editing', 'Motion graphics & animation', 'Product promo & offer reels', 'Animated kinetic typography', 'Voice-over & sound design', 'Zero shoot travel cost'] as $item): ?>
                  <li class="flex items-start gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-[#315EF5] shrink-0 mt-0.5') ?><span><?= htmlspecialchars($item) ?></span></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
          <div class="mx-7 sm:mx-9 mb-7 p-4 rounded-2xl bg-white border border-[#E2E7F5] text-xs font-mono text-[#68738A]">
            Ideal for brands across India/Tamil Nadu sending raw clips or product photos for fast studio turnaround.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. INTERACTIVE SEO, GEO, AEO, AIO & SXO ARCHITECTURE -->
  <section class="bg-[#101B35] text-white py-20 sm:py-24">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-10">
      <div class="max-w-3xl space-y-3">
        <span class="inline-flex px-3 py-1 rounded-full bg-[#315EF5]/25 border border-[#477BFF]/40 text-[#E8E9FF] font-mono text-[11px] font-bold uppercase tracking-wider">MODERN SEARCH ARCHITECTURE</span>
        <h2 class="font-display font-black text-3xl sm:text-5xl text-white">SEO, GEO, AEO, AIO &amp; SXO</h2>
        <p class="text-slate-300 text-base sm:text-lg">
          Select any discipline below to inspect how it works, its technical implementation, deliverables, and business impact.
        </p>
      </div>

      <!-- 5 Interactive Discipline Tabs -->
      <div class="flex flex-wrap gap-2.5" role="tablist" aria-label="Search Optimization Disciplines">
        <?php foreach ($dmData['search_disciplines'] as $dIdx => $disc): ?>
          <button
            type="button"
            role="tab"
            aria-selected="<?= $dIdx === 0 ? 'true' : 'false' ?>"
            data-dm-disc-tab="<?= htmlspecialchars($disc['code']) ?>"
            class="dm-disc-btn px-5 py-3 rounded-xl font-display font-bold text-sm transition-all cursor-pointer <?= $dIdx === 0 ? 'bg-[#315EF5] text-white shadow-lg' : 'bg-white/10 text-slate-200 hover:bg-white/20' ?>"
          >
            <span class="font-mono"><?= htmlspecialchars($disc['code']) ?></span>
            <span class="hidden sm:inline font-normal opacity-85 ml-1.5">— <?= htmlspecialchars($disc['tagline']) ?></span>
          </button>
        <?php endforeach; ?>
      </div>

      <!-- Discipline Detail Panels -->
      <div>
        <?php foreach ($dmData['search_disciplines'] as $dIdx => $disc): ?>
          <div id="dm-disc-<?= htmlspecialchars($disc['code']) ?>" class="dm-disc-panel rounded-3xl bg-[#162447] border border-white/15 p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center <?= $dIdx === 0 ? '' : 'hidden' ?>">
            <div class="lg:col-span-7 space-y-5">
              <div class="flex items-center gap-3">
                <span class="px-3.5 py-1 rounded-lg bg-[#315EF5] text-white font-mono text-sm font-black"><?= htmlspecialchars($disc['code']) ?></span>
                <h3 class="font-display font-black text-2xl sm:text-3xl text-white"><?= htmlspecialchars($disc['name']) ?></h3>
              </div>
              <p class="text-slate-200 text-sm sm:text-base leading-relaxed"><?= htmlspecialchars($disc['definition']) ?></p>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
                <div class="rounded-2xl bg-white/5 border border-white/10 p-4 space-y-1">
                  <div class="font-mono text-[10px] font-bold uppercase text-[#06B6D4]">HOW IT WORKS</div>
                  <p class="text-slate-300 leading-relaxed"><?= htmlspecialchars($disc['how']) ?></p>
                </div>
                <div class="rounded-2xl bg-white/5 border border-white/10 p-4 space-y-1">
                  <div class="font-mono text-[10px] font-bold uppercase text-[#E8E9FF]">TECHNICAL IMPLEMENTATION</div>
                  <p class="text-slate-300 leading-relaxed"><?= htmlspecialchars($disc['tech']) ?></p>
                </div>
                <div class="rounded-2xl bg-white/5 border border-white/10 p-4 space-y-1.5">
                  <div class="font-mono text-[10px] font-bold uppercase text-[#06B6D4]">DELIVERABLES</div>
                  <ul class="space-y-1 text-slate-200">
                    <?php foreach ($disc['deliverables'] as $del): ?>
                      <li>• <?= htmlspecialchars($del) ?></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
                <div class="rounded-2xl bg-white/5 border border-white/10 p-4 space-y-1">
                  <div class="font-mono text-[10px] font-bold uppercase text-[#E8E9FF]">BUSINESS VALUE &amp; EXAMPLE</div>
                  <p class="text-slate-200 font-medium"><?= htmlspecialchars($disc['value']) ?></p>
                  <p class="text-slate-400 text-xs pt-1"><em>Example:</em> <?= htmlspecialchars($disc['example']) ?></p>
                </div>
              </div>
            </div>

            <div class="lg:col-span-5">
              <div class="rounded-2xl overflow-hidden border border-white/15 aspect-[16/10]">
                <img src="<?= htmlspecialchars($disc['image']) ?>" alt="<?= htmlspecialchars($disc['name']) ?> visualization" width="800" height="500" loading="lazy" class="w-full h-full object-cover" />
              </div>
              <p class="mt-3 text-[11px] font-mono text-slate-400">
                Honesty Standard: Search optimization improves eligibility and clarity—we never promise guaranteed Google rankings or guaranteed AI citations.
              </p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 5. ILLUSTRATIVE PRODUCTION & CREATIVE SHOWCASE -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-20 sm:py-24 space-y-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
      <div class="space-y-2 max-w-2xl">
        <span class="dm-pill inline-flex px-3 py-1 rounded-full font-mono text-[11px] font-bold uppercase tracking-wider">CREATIVE FORMATS (ILLUSTRATIVE SAMPLES)</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#101B35]">Studio Production Showcase</h2>
        <p class="text-[#68738A] text-sm sm:text-base">Representative creative formats produced by our studio team—never fabricated client metrics or invented brands.</p>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php foreach ([
        ['/assets/img/digital-marketing/luxury-product-photo.jpg', 'Commercial Product Photography', 'Tethered studio lighting for websites, catalogues & ads'],
        ['/assets/img/digital-marketing/corporate-video-shoot.jpg', 'Corporate & Factory Films', 'Executive interviews & plant walkthrough productions'],
        ['/assets/img/digital-marketing/brand-identity-design.jpg', 'Brand Identity & Posters', 'Consistent color systems, typography & campaign grids'],
        ['/assets/img/services/dm-product-shoot.jpg', 'Product Launch Reels', 'Vertical 9:16 video production with captions & hooks'],
      ] as $item): ?>
        <div class="dm-card rounded-2xl overflow-hidden flex flex-col">
          <div class="aspect-[16/10] overflow-hidden">
            <img src="<?= htmlspecialchars($item[0]) ?>" alt="<?= htmlspecialchars($item[1]) ?>" width="640" height="400" loading="lazy" class="w-full h-full object-cover" />
          </div>
          <div class="p-5 space-y-1.5">
            <span class="font-mono text-[10px] font-bold uppercase text-[#315EF5]">ILLUSTRATIVE FORMAT</span>
            <h3 class="font-display font-bold text-base text-[#101B35]"><?= htmlspecialchars($item[1]) ?></h3>
            <p class="text-xs text-[#68738A]"><?= htmlspecialchars($item[2]) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 6. INDUSTRY-SPECIFIC MARKETING EXPLORER (10 INDUSTRIES) -->
  <section class="bg-white border-y border-[#E2E7F5] py-20 sm:py-24">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-10">
      <div class="max-w-3xl space-y-2">
        <span class="dm-pill inline-flex px-3 py-1 rounded-full font-mono text-[11px] font-bold uppercase tracking-wider">INDUSTRY PLAYBOOKS</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#101B35]">Tailored Growth Strategies by Industry</h2>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-4 flex flex-wrap lg:flex-col gap-2" role="tablist" aria-label="Industries">
          <?php foreach ($dmData['industries'] as $iIdx => $ind): ?>
            <button
              type="button"
              role="tab"
              aria-selected="<?= $iIdx === 0 ? 'true' : 'false' ?>"
              data-dm-ind-tab="<?= $iIdx ?>"
              class="dm-ind-btn text-left px-4 py-2.5 rounded-xl font-display font-bold text-xs sm:text-sm transition-all cursor-pointer <?= $iIdx === 0 ? 'bg-[#101B35] text-white' : 'bg-[#F7F8FC] text-[#101B35] border border-[#E2E7F5] hover:border-[#315EF5]' ?>"
            >
              <?= htmlspecialchars($ind['name']) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="lg:col-span-8">
          <?php foreach ($dmData['industries'] as $iIdx => $ind): ?>
            <div id="dm-ind-<?= $iIdx ?>" class="dm-ind-panel rounded-3xl bg-[#F7F8FC] border border-[#E2E7F5] p-7 sm:p-10 space-y-6 <?= $iIdx === 0 ? '' : 'hidden' ?>">
              <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E2E7F5] pb-4">
                <h3 class="font-display font-black text-2xl sm:text-3xl text-[#101B35]"><?= htmlspecialchars($ind['name']) ?></h3>
                <a href="#dm-enquiry" class="text-xs font-display font-bold text-[#315EF5] hover:underline">Get Industry Plan →</a>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                <div class="rounded-2xl bg-white border border-[#E2E7F5] p-5 space-y-1">
                  <span class="font-mono text-[10px] font-bold uppercase text-rose-600">MARKETING CHALLENGE</span>
                  <p class="text-[#101B35] font-medium"><?= htmlspecialchars($ind['challenge']) ?></p>
                </div>
                <div class="rounded-2xl bg-white border border-[#E2E7F5] p-5 space-y-1">
                  <span class="font-mono text-[10px] font-bold uppercase text-[#315EF5]">RECOMMENDED SERVICES</span>
                  <p class="text-[#101B35] font-medium"><?= htmlspecialchars($ind['services']) ?></p>
                </div>
                <div class="rounded-2xl bg-white border border-[#E2E7F5] p-5 space-y-1">
                  <span class="font-mono text-[10px] font-bold uppercase text-[#68738A]">CONTENT IDEAS</span>
                  <p class="text-[#68738A]"><?= htmlspecialchars($ind['content']) ?></p>
                </div>
                <div class="rounded-2xl bg-white border border-[#E2E7F5] p-5 space-y-1">
                  <span class="font-mono text-[10px] font-bold uppercase text-[#68738A]">SEARCH OPPORTUNITIES</span>
                  <p class="text-[#68738A]"><?= htmlspecialchars($ind['search']) ?></p>
                </div>
              </div>
              <div class="rounded-2xl bg-[#E8E9FF] border border-[#315EF5]/20 p-5 text-sm text-[#101B35]">
                <strong>Customer Acquisition Strategy:</strong> <?= htmlspecialchars($ind['strategy']) ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- 7. DIGITAL MARKETING PACKAGES (EXACT APPROVED PRICING) -->
  <section id="packages" class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-20 sm:py-24 space-y-12">
    <div class="max-w-3xl space-y-3">
      <span class="dm-pill inline-flex px-3 py-1 rounded-full font-mono text-[11px] font-bold uppercase tracking-wider">TRANSPARENT MONTHLY RETAINERS</span>
      <h2 class="font-display font-black text-3xl sm:text-5xl text-[#101B35] tracking-tight">Digital Marketing Packages</h2>
      <p class="text-[#68738A] text-sm sm:text-base leading-relaxed">
        All packages are billed monthly + applicable GST. <strong>Advertising budget is separate</strong> and <strong>travel allowance is separate where applicable</strong>. Final scope is governed by the approved quotation.
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-7 items-stretch">
      <!-- Starter -->
      <div class="rounded-3xl bg-white border border-[#E2E7F5] p-8 flex flex-col justify-between space-y-6 shadow-sm">
        <div class="space-y-4">
          <div class="font-mono text-xs font-bold uppercase text-[#68738A]">STARTER</div>
          <div class="font-display font-black text-3xl sm:text-4xl text-[#101B35]">₹18,000<span class="text-sm font-normal text-[#68738A]">/month + GST</span></div>
          <ul class="space-y-3 text-sm text-[#101B35] pt-3 border-t border-[#EEF1FA]">
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#315EF5]') ?><span>5 Reels</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#315EF5]') ?><span>4 Posts</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#315EF5]') ?><span>Basic SEO and Meta Tags</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#315EF5]') ?><span>Sitemap Indexing</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#315EF5]') ?><span>Facebook Page and Instagram</span></li>
            <li class="flex items-center gap-2.5 text-[#68738A]"><?= icon('x', 'w-4 h-4') ?><span>Ad Budget &amp; Travel Allowance (Separate)</span></li>
          </ul>
        </div>
        <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20am%20interested%20in%20the%20Digital%20Marketing%20Starter%20Package%20(Rs%2018%2C000%2Fmo)." target="_blank" rel="noopener noreferrer" class="w-full py-3.5 rounded-full bg-[#101B35] hover:bg-[#315EF5] text-white font-display font-bold text-sm text-center transition-colors">
          Enquire Starter Plan
        </a>
      </div>

      <!-- Growth -->
      <div class="rounded-3xl bg-white border-2 border-[#315EF5] p-8 flex flex-col justify-between space-y-6 shadow-xl relative">
        <span class="absolute -top-3.5 right-6 px-3.5 py-1 rounded-full bg-[#315EF5] text-white font-mono text-[10px] font-bold uppercase">MOST POPULAR</span>
        <div class="space-y-4">
          <div class="font-mono text-xs font-bold uppercase text-[#315EF5]">GROWTH</div>
          <div class="font-display font-black text-3xl sm:text-4xl text-[#101B35]">₹29,000<span class="text-sm font-normal text-[#68738A]">/month + GST</span></div>
          <ul class="space-y-3 text-sm text-[#101B35] pt-3 border-t border-[#EEF1FA]">
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#315EF5]') ?><span>6 Reels</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#315EF5]') ?><span>6 Posts</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#315EF5]') ?><span>Website SEO</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#315EF5]') ?><span>2 Meta Brand Awareness Campaigns</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#315EF5]') ?><span>Cross-posting on FB, IG &amp; YouTube Shorts</span></li>
            <li class="flex items-center gap-2.5 text-[#68738A]"><?= icon('x', 'w-4 h-4') ?><span>Ad Budget &amp; Travel Allowance (Separate)</span></li>
          </ul>
        </div>
        <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20am%20interested%20in%20the%20Digital%20Marketing%20Growth%20Package%20(Rs%2029%2C000%2Fmo)." target="_blank" rel="noopener noreferrer" class="dm-btn-primary w-full py-3.5 rounded-full font-display font-bold text-sm text-center">
          Enquire Growth Plan
        </a>
      </div>

      <!-- Premium -->
      <div class="rounded-3xl bg-[#101B35] text-white border border-white/15 p-8 flex flex-col justify-between space-y-6 shadow-xl">
        <div class="space-y-4">
          <div class="font-mono text-xs font-bold uppercase text-[#06B6D4]">PREMIUM</div>
          <div class="font-display font-black text-3xl sm:text-4xl text-white">₹39,000<span class="text-sm font-normal text-slate-300">/month + GST</span></div>
          <ul class="space-y-3 text-sm text-slate-200 pt-3 border-t border-white/10">
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#06B6D4]') ?><span>7 Reels &amp; 5 Posts</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#06B6D4]') ?><span>YouTube Shorts &amp; YouTube Video SEO</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#06B6D4]') ?><span>SEO Blog Articles, Sitemap &amp; Meta Tags</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#06B6D4]') ?><span>Google Analytics (GA4) Reporting</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#06B6D4]') ?><span>1 YouTube + 1 Instagram Awareness Campaign</span></li>
            <li class="flex items-center gap-2.5"><?= icon('check', 'w-4 h-4 text-[#06B6D4]') ?><span>Google Business Profile &amp; Review Management</span></li>
          </ul>
        </div>
        <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20am%20interested%20in%20the%20Digital%20Marketing%20Premium%20Package%20(Rs%2039%2C000%2Fmo)." target="_blank" rel="noopener noreferrer" class="w-full py-3.5 rounded-full bg-white text-[#101B35] hover:bg-[#E8E9FF] font-display font-bold text-sm text-center transition-colors">
          Enquire Premium Plan
        </a>
      </div>
    </div>

    <div class="rounded-2xl bg-[#E8E9FF] border border-[#315EF5]/20 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="text-sm text-[#101B35]">
        <strong>Custom Packages Available:</strong> Need full GEO/AEO/AIO/SXO architecture, multi-location shooting, or Tamil + English campaigns? Scope is tailored in your approved quotation.
      </div>
      <a href="#dm-enquiry" class="dm-btn-primary px-6 py-2.5 rounded-full text-xs font-display font-bold shrink-0 text-center">Request Custom Quote</a>
    </div>
  </section>

  <!-- 8. 8-STAGE WORKFLOW -->
  <section class="bg-white border-y border-[#E2E7F5] py-20 sm:py-24">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-10">
      <div class="max-w-3xl space-y-2">
        <span class="dm-pill inline-flex px-3 py-1 rounded-full font-mono text-[11px] font-bold uppercase tracking-wider">EXECUTION ROADMAP</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#101B35]">Our 8-Stage Growth Workflow</h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php foreach ($dmData['workflow'] as $wf): ?>
          <div class="dm-card rounded-2xl p-6 space-y-3">
            <div class="flex items-center justify-between">
              <span class="font-mono text-xs font-black text-[#315EF5] bg-[#E8E9FF] px-2.5 py-1 rounded-md">STAGE <?= htmlspecialchars($wf[0]) ?></span>
            </div>
            <h3 class="font-display font-bold text-lg text-[#101B35]"><?= htmlspecialchars($wf[1]) ?></h3>
            <p class="text-xs sm:text-sm text-[#68738A] leading-relaxed"><?= htmlspecialchars($wf[2]) ?></p>
            <div class="pt-2 border-t border-[#EEF1FA] text-[11px] font-mono text-[#101B35]">
              <strong>Output:</strong> <?= htmlspecialchars($wf[3]) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 9. EXPANDABLE TECHNICAL ARCHITECTURE & DELIVERABLES -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-14 space-y-4">
    <details class="rounded-3xl bg-white border border-[#E2E7F5] p-6 sm:p-8 shadow-sm">
      <summary class="cursor-pointer list-none flex items-center justify-between gap-4 font-display font-black text-xl sm:text-2xl text-[#101B35]">
        <span>Technical Growth Architecture &amp; Categorized Deliverables (Click to Expand)</span>
        <span class="px-3 py-1 rounded-full bg-[#E8E9FF] text-[#315EF5] font-mono text-xs">+ Inspect</span>
      </summary>
      <div class="mt-6 pt-6 border-t border-[#E2E7F5]">
        <?php
        require_once __DIR__ . '/../../../app/data/services/catalog.php';
        $srv = $SERVICES_CATALOG['digital-marketing'];
        include __DIR__ . '/../services/architecture-diagram.php';
        include __DIR__ . '/../services/deliverables-grid.php';
        ?>
      </div>
    </details>
  </section>

  <!-- 10. VERIFIABLE CAPABILITIES & TRUST -->
  <section class="bg-[#101B35] text-white py-20">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-10">
      <div class="max-w-3xl space-y-2">
        <span class="inline-flex px-3 py-1 rounded-full bg-white/10 text-[#06B6D4] font-mono text-[11px] font-bold uppercase tracking-wider">WHY DASA TECH</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-white">In-House Production Meets Engineering-Grade SEO</h2>
        <p class="text-slate-300 text-sm sm:text-base">Verifiable internal capabilities—built on real production gear, clean code, and transparent reporting.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ([
          ['In-House Creative & Video Production', 'Dedicated camera shooting, lighting, and studio editing rather than relying solely on generic templates.'],
          ['Full-Stack Website & Technical SEO', 'Because DASA TECH engineers websites and ERPs, we fix Core Web Vitals, schema, and UX directly in code.'],
          ['English & Tamil Bilingual Content', 'Reels, posters, and SEO blogs tailored naturally for both Tamil Nadu regional buyers and national/export markets.'],
          ['Modern Search Intelligence (SEO–SXO)', 'Structured optimization covering Google Search, Maps, answer engines, and AI discoverability without hype.'],
          ['Transparent Commercial Separation', 'Monthly retainers, paid ad budgets, and on-location travel costs are clearly itemized with zero hidden markups.'],
          ['GA4 & Search Console Attribution', 'You retain ownership of your analytics and ad accounts with clear monthly tracking of leads and enquiries.'],
        ] as $cap): ?>
          <div class="rounded-2xl bg-[#162447] border border-white/10 p-6 space-y-2">
            <h3 class="font-display font-bold text-base text-white"><?= htmlspecialchars($cap[0]) ?></h3>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed"><?= htmlspecialchars($cap[1]) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 11. 15 SEO-FOCUSED FAQS -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-20 space-y-8">
    <div class="max-w-3xl space-y-2">
      <span class="dm-pill inline-flex px-3 py-1 rounded-full font-mono text-[11px] font-bold uppercase tracking-wider">FREQUENTLY ASKED QUESTIONS</span>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#101B35]">Digital Marketing, Reels &amp; SEO FAQs</h2>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
      <?php foreach ($faqSchema as $fq): ?>
        <details class="dm-card rounded-2xl p-5 sm:p-6">
          <summary class="font-display font-bold text-base text-[#101B35] cursor-pointer flex items-center justify-between gap-4 list-none">
            <span><?= htmlspecialchars($fq['q']) ?></span>
            <span class="text-[#315EF5] font-mono text-lg shrink-0">+</span>
          </summary>
          <p class="mt-3 pt-3 border-t border-[#EEF1FA] text-sm text-[#68738A] leading-relaxed"><?= htmlspecialchars($fq['a']) ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 12. PREMIUM CONVERSION & ENQUIRY SECTION -->
  <section id="dm-enquiry" class="bg-[#101B35] text-white py-20 sm:py-24 border-t border-white/10">
    <div class="max-w-6xl mx-auto px-5 sm:px-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
      <div class="lg:col-span-5 space-y-6">
        <span class="inline-flex px-3.5 py-1 rounded-full bg-[#315EF5]/25 border border-[#477BFF]/40 text-[#E8E9FF] font-mono text-xs font-bold uppercase">START YOUR GROWTH</span>
        <h2 class="font-display font-black text-3xl sm:text-5xl text-white leading-[1.12]">
          Let's Build Your Brand's Next Growth Chapter.
        </h2>
        <p class="text-slate-300 text-base leading-relaxed">
          Share your business goals, preferred language, and services needed. Our digital marketing &amp; production team in Erode will respond with a practical roadmap.
        </p>
        <div class="space-y-3 pt-2">
          <a href="tel:+917639930148" class="flex items-center gap-3.5 p-4 rounded-2xl bg-white/5 border border-white/10 hover:border-[#477BFF] transition-colors">
            <div class="w-10 h-10 rounded-xl bg-[#315EF5]/25 text-[#477BFF] flex items-center justify-center shrink-0"><?= icon('phone', 'w-5 h-5') ?></div>
            <div>
              <div class="font-mono text-[10px] text-slate-400 uppercase">Call Now</div>
              <div class="font-mono font-bold text-base text-white">+91 76399 30148</div>
            </div>
          </a>
          <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20would%20like%20to%20discuss%20a%20Digital%20Marketing%20and%20Reels%20growth%20plan." target="_blank" rel="noopener noreferrer" class="flex items-center gap-3.5 p-4 rounded-2xl bg-white/5 border border-white/10 hover:border-[#25D366] transition-colors">
            <div class="w-10 h-10 rounded-xl bg-[#25D366]/20 text-[#25D366] flex items-center justify-center shrink-0"><?= whatsapp_icon('w-5 h-5') ?></div>
            <div>
              <div class="font-mono text-[10px] text-slate-400 uppercase">WhatsApp Consultation</div>
              <div class="font-display font-bold text-base text-white">Chat Directly on WhatsApp</div>
            </div>
          </a>
        </div>
      </div>

      <div class="lg:col-span-7 bg-white text-[#101B35] rounded-3xl p-7 sm:p-10 shadow-2xl">
        <form id="dm-enquiry-form" class="space-y-4">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>" />
          <div class="hidden" aria-hidden="true">
            <label for="dm_website_url">Website</label>
            <input id="dm_website_url" type="text" name="website_url" tabindex="-1" autocomplete="off" />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="dm_name" class="block text-xs font-mono font-bold uppercase text-[#68738A] mb-1.5">Full Name *</label>
              <input id="dm_name" name="name" type="text" required placeholder="Your full name" class="w-full px-4 py-3 rounded-xl bg-[#F7F8FC] border border-[#E2E7F5] text-sm focus:outline-none focus:border-[#315EF5]" />
            </div>
            <div>
              <label for="dm_phone" class="block text-xs font-mono font-bold uppercase text-[#68738A] mb-1.5">Phone / WhatsApp *</label>
              <input id="dm_phone" name="phone" type="tel" required placeholder="+91 98765 43210" class="w-full px-4 py-3 rounded-xl bg-[#F7F8FC] border border-[#E2E7F5] text-sm focus:outline-none focus:border-[#315EF5]" />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="dm_email" class="block text-xs font-mono font-bold uppercase text-[#68738A] mb-1.5">Email Address</label>
              <input id="dm_email" name="email" type="email" placeholder="you@company.com" class="w-full px-4 py-3 rounded-xl bg-[#F7F8FC] border border-[#E2E7F5] text-sm focus:outline-none focus:border-[#315EF5]" />
            </div>
            <div>
              <label for="dm_company" class="block text-xs font-mono font-bold uppercase text-[#68738A] mb-1.5">Company / Brand Name</label>
              <input id="dm_company" name="company" type="text" placeholder="Your business name" class="w-full px-4 py-3 rounded-xl bg-[#F7F8FC] border border-[#E2E7F5] text-sm focus:outline-none focus:border-[#315EF5]" />
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label for="dm_industry" class="block text-xs font-mono font-bold uppercase text-[#68738A] mb-1.5">Industry</label>
              <select id="dm_industry" name="industry" class="w-full px-3.5 py-3 rounded-xl bg-[#F7F8FC] border border-[#E2E7F5] text-sm focus:outline-none focus:border-[#315EF5]">
                <option value="Retail & E-Commerce">Retail &amp; E-Commerce</option>
                <option value="Restaurants & Hotels">Restaurants &amp; Hotels</option>
                <option value="Food Manufacturing">Food Manufacturing</option>
                <option value="Textile Industries">Textile Industries</option>
                <option value="Healthcare & Diagnostics">Healthcare &amp; Diagnostics</option>
                <option value="Educational Institutions">Educational Institutions</option>
                <option value="Real Estate">Real Estate</option>
                <option value="Manufacturing">Manufacturing</option>
                <option value="Professional Services">Professional Services</option>
                <option value="Local Business">Local Business</option>
              </select>
            </div>
            <div>
              <label for="dm_budget" class="block text-xs font-mono font-bold uppercase text-[#68738A] mb-1.5">Monthly Budget (Optional)</label>
              <select id="dm_budget" name="budget" class="w-full px-3.5 py-3 rounded-xl bg-[#F7F8FC] border border-[#E2E7F5] text-sm focus:outline-none focus:border-[#315EF5]">
                <option value="Not decided yet">Not decided yet</option>
                <option value="Starter (₹18,000/mo + GST)">Starter (₹18,000/mo + GST)</option>
                <option value="Growth (₹29,000/mo + GST)">Growth (₹29,000/mo + GST)</option>
                <option value="Premium (₹39,000/mo + GST)">Premium (₹39,000/mo + GST)</option>
                <option value="Custom / Individual Services">Custom / Individual Services</option>
              </select>
            </div>
            <div>
              <label for="dm_lang" class="block text-xs font-mono font-bold uppercase text-[#68738A] mb-1.5">Preferred Language</label>
              <select id="dm_lang" name="language" class="w-full px-3.5 py-3 rounded-xl bg-[#F7F8FC] border border-[#E2E7F5] text-sm focus:outline-none focus:border-[#315EF5]">
                <option value="English & Tamil">English &amp; Tamil</option>
                <option value="English">English</option>
                <option value="Tamil">Tamil</option>
              </select>
            </div>
          </div>

          <div>
            <label for="dm_service" class="block text-xs font-mono font-bold uppercase text-[#68738A] mb-1.5">Primary Service Required *</label>
            <select id="dm_service" name="service" class="w-full px-4 py-3 rounded-xl bg-[#F7F8FC] border border-[#E2E7F5] text-sm focus:outline-none focus:border-[#315EF5]">
              <option value="Digital Marketing — Full Retainer (Reels + SEO)">Digital Marketing — Full Retainer (Reels + SEO)</option>
              <option value="Reels Production & Video Shooting">Reels Production &amp; Video Shooting</option>
              <option value="SEO, GEO, AEO, AIO & SXO">SEO, GEO, AEO, AIO &amp; SXO</option>
              <option value="Google Ads & Meta Ads">Google Ads &amp; Meta Ads</option>
              <option value="Product Photography & Brand Design">Product Photography &amp; Brand Design</option>
            </select>
          </div>

          <div>
            <label for="dm_message" class="block text-xs font-mono font-bold uppercase text-[#68738A] mb-1.5">Project Description *</label>
            <textarea id="dm_message" name="message" rows="3" required placeholder="Tell us about your brand, location, and what growth goals you want to achieve..." class="w-full px-4 py-3 rounded-xl bg-[#F7F8FC] border border-[#E2E7F5] text-sm focus:outline-none focus:border-[#315EF5]"></textarea>
          </div>

          <label class="flex items-start gap-2.5 text-xs text-[#68738A] cursor-pointer">
            <input type="checkbox" name="consent" required class="mt-0.5 rounded border-[#E2E7F5] text-[#315EF5]" />
            <span>I consent to DASA TECH contacting me regarding this digital marketing enquiry via phone, WhatsApp, or email.</span>
          </label>

          <div id="dm-form-status" class="hidden rounded-xl p-3.5 text-xs font-semibold"></div>

          <button type="submit" id="dm-submit-btn" class="dm-btn-primary w-full py-4 rounded-full font-display font-bold text-sm cursor-pointer">
            Request a Consultation &amp; Submit Enquiry
          </button>
        </form>
      </div>
    </div>
  </section>

</div>

<script>
(function () {
  function initTabs(btnSelector, panelPrefix, activeClasses, inactiveClasses) {
    var btns = document.querySelectorAll(btnSelector);
    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var key = btn.getAttribute(btnSelector.replace(/[\[\]]/g, ''));
        var targetId = panelPrefix + key;
        btns.forEach(function (b) {
          var isSel = b === btn;
          b.setAttribute('aria-selected', isSel ? 'true' : 'false');
          activeClasses.forEach(function (c) { b.classList.toggle(c, isSel); });
          inactiveClasses.forEach(function (c) { b.classList.toggle(c, !isSel); });
        });
        document.querySelectorAll('[id^="' + panelPrefix + '"]').forEach(function (p) {
          p.classList.toggle('hidden', p.id !== targetId);
        });
      });
    });
  }

  initTabs('[data-dm-cat-tab]', 'dm-panel-', ['bg-[#101B35]', 'text-white', 'shadow-md'], ['bg-white', 'text-[#101B35]', 'border', 'border-[#E2E7F5]']);
  initTabs('[data-dm-disc-tab]', 'dm-disc-', ['bg-[#315EF5]', 'text-white', 'shadow-lg'], ['bg-white/10', 'text-slate-200']);
  initTabs('[data-dm-ind-tab]', 'dm-ind-', ['bg-[#101B35]', 'text-white'], ['bg-[#F7F8FC]', 'text-[#101B35]', 'border', 'border-[#E2E7F5]']);

  var form = document.getElementById('dm-enquiry-form');
  var statusBox = document.getElementById('dm-form-status');
  var submitBtn = document.getElementById('dm-submit-btn');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      submitBtn.disabled = true;
      submitBtn.textContent = 'Submitting...';
      statusBox.className = 'hidden rounded-xl p-3.5 text-xs font-semibold';

      var fd = new FormData(form);
      var details = '[Industry: ' + (fd.get('industry') || '') + ' | Budget: ' + (fd.get('budget') || '') + ' | Language: ' + (fd.get('language') || '') + '] ' + (fd.get('message') || '');
      var payload = {
        name: fd.get('name'),
        phone: fd.get('phone'),
        email: fd.get('email'),
        company: fd.get('company'),
        service: fd.get('service'),
        message: details,
        consent: !!fd.get('consent'),
        csrf_token: fd.get('csrf_token'),
        website_url: fd.get('website_url')
      };

      fetch('/api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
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
        submitBtn.textContent = 'Request a Consultation & Submit Enquiry';
      });
    });
  }
})();
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
