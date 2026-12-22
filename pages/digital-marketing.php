<?php
$pageTitle = 'Digital Marketing, Reels, SEO, GEO, AEO, AIO & SXO Services | DASA TECH';
$pageDescription = 'Digital Marketing That Makes Your Business Visible, Trusted and Chosen. Reels production, posters, SEO, GEO, AEO, AIO, SXO, YouTube SEO, and monthly plans starting ₹18,000 + GST.';
$canonicalPath = '/digital-marketing';
$defaultService = 'Digital Marketing & SEO/GEO';

$faqSchema = [
    ['q' => 'What is digital marketing?', 'a' => 'Digital marketing uses online channels—Google Search, AI search tools, Reels, Instagram, Facebook, YouTube, and Google Business Profile—to help customers find, trust, and enquire from your business.'],
    ['q' => 'How does SEO help my business?', 'a' => 'SEO (Search Engine Optimization) improves your website structure, speed, keywords, and content so your business ranks higher on Google when customers actively search for your products or services.'],
    ['q' => 'What is the difference between SEO and GEO?', 'a' => 'SEO focuses on ranking in traditional search engines like Google, while GEO (Generative Engine Optimization) structures your business information, FAQs, and citations so AI tools like ChatGPT, Gemini, Perplexity, and Google AI Overviews can accurately reference your brand.'],
    ['q' => 'What is AEO, AIO, and SXO?', 'a' => 'AEO (Answer Engine Optimization) targets direct question-and-answer formats; AIO (AI Optimization) organizes entities and structured data for machine readability; SXO (Search Experience Optimization) ensures visitors who click from search enjoy a fast, clear landing page that converts into enquiries.'],
    ['q' => 'Can AI search engines recommend my business?', 'a' => 'While no agency can guarantee inclusion in AI-generated answers, clear structured data, accurate service pages, original articles, and consistent web presence improve the likelihood of being discovered and cited.'],
    ['q' => 'How long does SEO take?', 'a' => 'Early movement is typically seen in the first 2 to 3 months, with stronger organic results building over 4 to 6 months and beyond.'],
    ['q' => 'Do you provide video shooting and is travel allowance included?', 'a' => 'Yes, we offer both Reels WITH on-location shooting and Reels WITHOUT shooting (using client photos/clips + motion graphics). Travel allowance for on-location shoots outside our base location is charged extra at actuals / as per quotation.'],
    ['q' => 'Can I purchase individual services and is advertising budget included?', 'a' => 'Yes, every service can be taken individually or as a package. Paid ad spend (Meta/Google Ads) is always separate and paid directly by the client to the platform.'],
    ['q' => 'Can you create Tamil and English content?', 'a' => 'Yes. Reels, captions, posters, and SEO blog articles can be created in English, Tamil, or both depending on your audience.'],
];

include __DIR__ . '/../includes/header.php';

$all29Services = [
    ['Professional Reels Production', 'Short-form 9:16 video with 3-second hooks, captions, and brand CTA.', 'video'],
    ['On-Location Video Shooting', 'Our team visits your showroom, factory, clinic, or event to shoot.', 'camera'],
    ['Video Editing & Motion Graphics', 'Trending cuts, text animation, sound design, and colour grading.', 'sparkles'],
    ['Poster & Creative Design', 'Custom branded creatives for offers, festivals, launches, and tips.', 'layers'],
    ['Social Media Management', 'Monthly content calendar, posting, captions, hashtags, and replies.', 'users'],
    ['Instagram Marketing', 'Reels, carousels, stories, and local audience growth on Instagram.', 'trending-up'],
    ['Facebook Marketing', 'Page optimization, cross-posting, and community engagement.', 'globe'],
    ['YouTube Shorts', 'Vertical short-form distribution to capture YouTube discovery.', 'play'],
    ['YouTube Video SEO', 'Keyword-rich titles, descriptions, chapters, tags, and thumbnails.', 'search'],
    ['Search Engine Optimization (SEO)', 'Keyword research, on-page/off-page SEO, and ranking reports.', 'target'],
    ['Generative Engine Optimization (GEO)', 'Structured answers and authority for ChatGPT, Gemini & Perplexity.', 'cpu'],
    ['Answer Engine Optimization (AEO)', 'Question-based headings, FAQs, and voice-search-ready answers.', 'help-circle'],
    ['AI Search Optimization (AIO)', 'Entity-based organization and machine-readable schema.', 'database'],
    ['Search Experience Optimization (SXO)', 'Fast, intent-matched landing pages built to convert clicks to leads.', 'zap'],
    ['Local SEO', 'Map pack visibility and location-targeted search optimization.', 'map-pin'],
    ['Google Business Profile Optimization', 'Profile cleanup, categories, photos, posts, and Q&A updates.', 'building-2'],
    ['Technical SEO', 'Speed optimization, mobile readiness, crawl fixes, and Core Web Vitals.', 'sliders'],
    ['SEO Blog Writing', 'Original English or Tamil articles written to rank and convert.', 'book-open'],
    ['Website Content Optimization', 'Clear service copy, heading hierarchy, and internal linking.', 'file-text'],
    ['Sitemap & Search Engine Indexing', 'XML sitemap, robots.txt, and Google Search Console indexing.', 'server'],
    ['Meta Tags & Structured Data', 'Unique meta titles, descriptions, Open Graph, and JSON-LD schema.', 'code-2'],
    ['Google Analytics & Tracking', 'GA4 setup tracking phone calls, form leads, and WhatsApp clicks.', 'bar-chart-3'],
    ['Google Ads', 'High-intent search and display campaigns with conversion tracking.', 'megaphone'],
    ['Meta Ads', 'Targeted Instagram and Facebook brand awareness and lead campaigns.', 'megaphone'],
    ['Product Photography', 'Clean commercial product photos for websites, catalogues, and ads.', 'camera'],
    ['Corporate Video Production', 'Company profile films, factory walkthroughs, and founder stories.', 'video'],
    ['Brand Identity & Creative Design', 'Logo, colour palette, typography, and reusable social templates.', 'award'],
    ['Reputation & Review Management', 'Ethical Google review collection and professional reply management.', 'star'],
    ['WhatsApp & Email Marketing', 'Broadcast catalogues and compliant automated customer follow-ups.', 'message-circle'],
];
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] select-none pt-16 sm:pt-20">

  <!-- HERO -->
  <section class="relative bg-[#0E0A12] text-white py-20 sm:py-28 overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="/assets/img/services/digital-marketing.jpg" alt="DASA TECH Digital Marketing & Video Production" class="w-full h-full object-cover opacity-40" />
      <div class="absolute inset-0 bg-gradient-to-t from-[#0E0A12] via-[#0E0A12]/70 to-[#0E0A12]/40"></div>
    </div>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 relative z-10 space-y-6">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('megaphone', 'w-3.5 h-3.5 text-amber-400') ?>
        <span>DASA TECH DIGITAL MARKETING &amp; GROWTH</span>
      </div>
      <h1 class="font-display font-black text-3xl sm:text-5xl lg:text-6xl text-white tracking-tight max-w-4xl leading-[1.1]">
        Digital Marketing That Makes Your Business <span class="text-color-shift">Visible, Trusted and Chosen.</span>
      </h1>
      <p class="text-slate-300 text-base sm:text-xl max-w-3xl leading-relaxed">
        From professional video production and social media creatives to SEO, GEO, AEO, AI search optimization and performance marketing, DASA TECH helps businesses build a stronger digital presence and generate meaningful enquiries.
      </p>
      <div class="flex flex-wrap items-center gap-4 pt-2">
        <a href="#packages" class="px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shadow-xl">View Monthly Packages</a>
        <a href="tel:+917639930148" class="px-6 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white font-mono text-sm font-bold inline-flex items-center gap-2">
          <?= icon('phone', 'w-4 h-4 text-amber-400') ?>
          <span>+91 76399 30148</span>
        </a>
        <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20am%20interested%20in%20your%20Digital%20Marketing%20and%20SEO%20services." target="_blank" rel="noopener noreferrer" class="px-6 py-3.5 rounded-full bg-[#25D366] text-[#052e16] font-display font-bold text-sm inline-flex items-center gap-2">
          <?= whatsapp_icon('w-4 h-4') ?>
          <span>WhatsApp Enquiry</span>
        </a>
      </div>
    </div>
  </section>

  <!-- SECTION 1: COMPLETE 29 DIGITAL MARKETING SERVICES -->
  <section class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 py-20 space-y-10">
    <div class="max-w-3xl space-y-3">
      <div class="text-xs font-mono font-bold text-amber-800 uppercase">Section 01 • Full Service Scope</div>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Complete Digital Marketing Services</h2>
      <p class="text-slate-600 text-sm sm:text-base">Every service can be taken individually or combined into a tailored monthly growth plan.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ($all29Services as $idx => $srv): ?>
        <div class="p-6 rounded-2xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-2xs transition-all space-y-2.5">
          <div class="flex items-center justify-between">
            <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center">
              <?= icon($srv[2], 'w-4 h-4') ?>
            </div>
            <span class="text-[11px] font-mono font-bold text-slate-400"><?= str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
          </div>
          <h3 class="font-display font-bold text-base text-[#141017]"><?= htmlspecialchars($srv[0]) ?></h3>
          <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($srv[1]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- SECTION 2: REELS PRODUCTION (WITH VS WITHOUT SHOOTING) -->
  <section class="bg-white border-y border-[#EFE6D8] py-20">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 space-y-10">
      <div class="max-w-3xl space-y-3">
        <div class="text-xs font-mono font-bold text-amber-800 uppercase">Section 02 • Short-Form Video</div>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Reels Production — Two Flexible Models</h2>
        <p class="text-slate-600 text-sm sm:text-base">Every reel includes a 3-second opening hook, your brand colours &amp; logo, vertical 9:16 export for Instagram/Facebook/YouTube Shorts, captions, and a clear call-to-action.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="p-8 rounded-3xl bg-[#FAF7F2] border border-[#EFE6D8] space-y-5">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-xs font-mono font-bold">A. REELS WITH SHOOTING</div>
          <h3 class="font-display font-black text-2xl text-[#141017]">On-Location Shoot &amp; Full Production</h3>
          <ul class="space-y-2.5 text-sm text-slate-700">
            <?php foreach (['On-location shooting at your showroom, factory, clinic, or event', 'Concept development, script, and shot planning', 'Product demonstrations, company intro, and industrial videos', 'Professional editing, captions, text, music & sound design', 'Brand identity integration, CTA, and vertical 9:16 export'] as $li): ?>
              <li class="flex items-start gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0 mt-0.5') ?><span><?= htmlspecialchars($li) ?></span></li>
            <?php endforeach; ?>
          </ul>
          <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs font-mono text-amber-900 font-semibold">
            Note: Travel allowance (travel, food, and stay if required) for on-location shooting outside our base location is charged extra at actuals / as per quotation.
          </div>
        </div>

        <div class="p-8 rounded-3xl bg-[#FAF7F2] border border-[#EFE6D8] space-y-5">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-200 text-slate-900 text-xs font-mono font-bold">B. REELS WITHOUT SHOOTING</div>
          <h3 class="font-display font-black text-2xl text-[#141017]">Remote Motion Graphics &amp; Editing</h3>
          <ul class="space-y-2.5 text-sm text-slate-700">
            <?php foreach (['Produced from customer-supplied photographs and video clips', 'Motion graphics, animated typography, and stock-assisted visuals', 'Ideal for product promotions, offer announcements & festival creatives', 'Educational/awareness videos with music and voice-over (if needed)', 'Zero travel cost — fast turnaround with captions & hashtags'] as $li): ?>
              <li class="flex items-start gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0 mt-0.5') ?><span><?= htmlspecialchars($li) ?></span></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 3: SEO, GEO, AEO, AIO & SXO (PRIORITY SECTION) -->
  <section class="py-20 bg-[#0E0A12] text-white">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 space-y-12">
      <div class="max-w-3xl space-y-3">
        <div class="text-xs font-mono font-bold text-amber-400 uppercase">Section 03 • Modern Search Architecture</div>
        <h2 class="font-display font-black text-3xl sm:text-5xl text-white">SEO, GEO, AEO, AIO &amp; SXO</h2>
        <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
          Five complementary disciplines working together so customers find you on Google, receive accurate answers in AI tools, and convert smoothly on your website.
        </p>
      </div>

      <!-- 5-Discipline Summary Strip -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <?php
        $fivePillars = [
            ['SEO', 'Search Visibility', 'Rank higher in traditional Google search & Maps.', ['Keyword & intent research', 'Technical & on-page SEO', 'Local SEO & Google Business Profile', 'XML sitemap, robots.txt & Search Console', 'Quality backlinks & monthly reports']],
            ['GEO', 'Generative AI Discovery', 'Improve likelihood of being referenced by ChatGPT, Gemini, Perplexity & AI Overviews.', ['Structured company & service descriptions', 'Location & contextual Q&A pages', 'Original useful articles & citations', 'Consistent brand entity across the web', 'AI visibility monitoring']],
            ['AEO', 'Direct Answers', 'Answer real customer questions directly for featured snippets and voice search.', ['Question-based headings & FAQs', 'Concise direct answers & how-to guides', 'Comparison articles', 'FAQ & supported schema markup', 'Voice-search-friendly phrasing']],
            ['AIO', 'AI Understanding', 'Make your business entities and service relationships machine-readable.', ['Entity-based content organization', 'Machine-readable JSON-LD structured data', 'Clear factual statements & accuracy reviews', 'Contextual links between services', 'No guaranteed AI citation claims']],
            ['SXO', 'Search-to-Customer UX', 'Turn search clicks into real phone calls, WhatsApp messages, and form enquiries.', ['Search-intent matched landing pages', 'Mobile-first speed & clear navigation', 'Visible +91 76399 30148 & WhatsApp CTA', 'Simple enquiry forms & trust elements', 'GA4 conversion & goal tracking']],
        ];
        foreach ($fivePillars as $fp): ?>
          <div class="p-6 rounded-2xl bg-[#17121F] border border-amber-500/25 space-y-4">
            <div>
              <div class="font-display font-black text-2xl text-amber-400"><?= $fp[0] ?></div>
              <div class="text-xs font-mono text-white font-bold mt-0.5"><?= $fp[0] ?> = <?= htmlspecialchars($fp[1]) ?></div>
            </div>
            <p class="text-xs text-slate-300 leading-relaxed"><?= htmlspecialchars($fp[2]) ?></p>
            <ul class="space-y-1.5 text-[11px] text-slate-300">
              <?php foreach ($fp[3] as $item): ?>
                <li class="flex items-start gap-1.5"><span class="text-amber-400">•</span><span><?= htmlspecialchars($item) ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- SECTION 4: PACKAGES (EXACT PDF PRICING + COMPARISON TABLE) -->
  <section id="packages" class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 py-20 space-y-12">
    <div class="max-w-3xl space-y-3">
      <div class="text-xs font-mono font-bold text-amber-800 uppercase">Section 04 • Transparent Monthly Plans</div>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Digital Marketing Packages</h2>
      <p class="text-slate-600 text-sm sm:text-base">
        All packages are billed monthly + applicable GST. <strong>Advertising budget is separate</strong> (paid directly to Meta/Google) and <strong>travel allowance for on-location shooting is separate</strong>. Custom packages can also be quoted separately.
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-7 items-stretch">
      <!-- Starter -->
      <div class="p-8 rounded-3xl bg-white border border-[#EFE6D8] shadow-sm flex flex-col justify-between space-y-6">
        <div class="space-y-4">
          <div class="text-xs font-mono font-bold text-slate-500 uppercase">STARTER</div>
          <div class="font-display font-black text-3xl text-[#141017]">₹18,000<span class="text-sm font-normal text-slate-500">/month + GST</span></div>
          <ul class="space-y-2.5 text-sm text-slate-700 pt-2">
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-emerald-600') ?><span>5 Reels</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-emerald-600') ?><span>4 Posts</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-emerald-600') ?><span>Basic SEO and Meta Tags</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-emerald-600') ?><span>Sitemap Indexing</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-emerald-600') ?><span>Facebook Page and Instagram</span></li>
            <li class="flex items-center gap-2 text-slate-400"><?= icon('x', 'w-4 h-4') ?><span>Paid Ad Spend &amp; Travel Allowance (Separate)</span></li>
          </ul>
        </div>
        <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20am%20interested%20in%20the%20Digital%20Marketing%20Starter%20Package%20(Rs%2018%2C000%2Fmo)." target="_blank" rel="noopener noreferrer" class="w-full py-3 rounded-full bg-[#141017] hover:bg-amber-700 text-white font-display font-bold text-sm text-center transition">Enquire Starter Plan</a>
      </div>

      <!-- Growth -->
      <div class="p-8 rounded-3xl bg-white border-2 border-amber-500 shadow-xl flex flex-col justify-between space-y-6 relative">
        <span class="absolute -top-3.5 right-6 px-3 py-1 rounded-full bg-gradient-to-r from-amber-500 to-rose-600 text-white text-[10px] font-mono font-bold uppercase">POPULAR</span>
        <div class="space-y-4">
          <div class="text-xs font-mono font-bold text-amber-800 uppercase">GROWTH</div>
          <div class="font-display font-black text-3xl text-[#141017]">₹29,000<span class="text-sm font-normal text-slate-500">/month + GST</span></div>
          <ul class="space-y-2.5 text-sm text-slate-700 pt-2">
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-emerald-600') ?><span>6 Reels</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-emerald-600') ?><span>6 Posts</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-emerald-600') ?><span>Website SEO</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-emerald-600') ?><span>2 Meta Brand Awareness Campaigns</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-emerald-600') ?><span>Cross-posting on FB, IG &amp; YouTube Shorts</span></li>
            <li class="flex items-center gap-2 text-slate-400"><?= icon('x', 'w-4 h-4') ?><span>Paid Ad Spend &amp; Travel Allowance (Separate)</span></li>
          </ul>
        </div>
        <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20am%20interested%20in%20the%20Digital%20Marketing%20Growth%20Package%20(Rs%2029%2C000%2Fmo)." target="_blank" rel="noopener noreferrer" class="w-full py-3 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm text-center shadow-lg">Enquire Growth Plan</a>
      </div>

      <!-- Premium -->
      <div class="p-8 rounded-3xl bg-[#120D16] text-white border border-amber-500/40 shadow-xl flex flex-col justify-between space-y-6">
        <div class="space-y-4">
          <div class="text-xs font-mono font-bold text-amber-400 uppercase">PREMIUM</div>
          <div class="font-display font-black text-3xl text-white">₹39,000<span class="text-sm font-normal text-slate-400">/month + GST</span></div>
          <ul class="space-y-2.5 text-sm text-slate-200 pt-2">
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-amber-400') ?><span>7 Reels &amp; 5 Posts</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-amber-400') ?><span>YouTube Shorts &amp; YouTube Video SEO</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-amber-400') ?><span>SEO Blog Articles, Sitemap &amp; Meta Tags</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-amber-400') ?><span>Google Analytics (GA4) Reporting</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-amber-400') ?><span>1 YouTube + 1 Instagram Awareness Campaign</span></li>
            <li class="flex items-center gap-2"><?= icon('check', 'w-4 h-4 text-amber-400') ?><span>Google Business Profile &amp; Review Management</span></li>
          </ul>
        </div>
        <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20am%20interested%20in%20the%20Digital%20Marketing%20Premium%20Package%20(Rs%2039%2C000%2Fmo)." target="_blank" rel="noopener noreferrer" class="w-full py-3 rounded-full bg-white text-[#120D16] hover:bg-amber-300 font-display font-bold text-sm text-center transition">Enquire Premium Plan</a>
      </div>
    </div>

    <!-- Custom Package Note -->
    <div class="p-6 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="text-sm text-amber-950">
        <strong>Need GEO, AEO, AIO, SXO or a Custom Mix?</strong> Custom packages are quoted separately based on your industry, languages (English/Tamil), and target channels.
      </div>
      <a href="/contact" class="px-5 py-2.5 rounded-full bg-amber-700 text-white text-xs font-display font-bold shrink-0">Request Custom Quote</a>
    </div>
  </section>

  <!-- SECTION 5 & 6: WORKFLOW & FAQS -->
  <section class="bg-white border-t border-[#EFE6D8] py-20">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 space-y-16">
      <div class="space-y-8">
        <div class="text-xs font-mono font-bold text-amber-800 uppercase">Section 05 • 5-Stage Process</div>
        <h2 class="font-display font-black text-3xl text-[#141017]">Our Digital Marketing Workflow</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
          <?php
          $dmWorkflow = [
              ['01', 'Discovery', 'Understand your business, services, audience, and top competitors.'],
              ['02', 'Audit & Strategy', 'Audit your website, social pages, Search Console, and search intent.'],
              ['03', 'Agreement & Planning', 'Confirm deliverables, content calendar, and quotation in writing.'],
              ['04', 'Execution & Optimization', 'Produce reels/posters, optimize SEO/GEO, and publish with approvals.'],
              ['05', 'Reporting & Improvement', 'Monthly GA4/Search Console reports and continuous optimization.'],
          ];
          foreach ($dmWorkflow as $wf): ?>
            <div class="p-5 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] space-y-2">
              <div class="text-xs font-mono font-bold text-amber-700">STAGE <?= $wf[0] ?></div>
              <h3 class="font-display font-bold text-base text-[#141017]"><?= htmlspecialchars($wf[1]) ?></h3>
              <p class="text-xs text-slate-600 leading-relaxed"><?= htmlspecialchars($wf[2]) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="max-w-4xl space-y-6">
        <h2 class="font-display font-black text-3xl text-[#141017]">Digital Marketing FAQs</h2>
        <div class="space-y-3">
          <?php foreach ($faqSchema as $faq): ?>
            <details class="p-5 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8]">
              <summary class="font-display font-bold text-base text-[#141017] cursor-pointer flex items-center justify-between gap-4 list-none">
                <span><?= htmlspecialchars($faq['q']) ?></span>
                <?= icon('chevron-down', 'w-4 h-4 text-amber-700 shrink-0') ?>
              </summary>
              <p class="mt-3 pt-3 border-t border-[#EFE6D8] text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($faq['a']) ?></p>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <?php
  require_once __DIR__ . '/../includes/services/catalog.php';
  $srv = $SERVICES_CATALOG['digital-marketing'];
  include __DIR__ . '/../includes/services/architecture-diagram.php';
  include __DIR__ . '/../includes/services/deliverables-grid.php';
  ?>

  <div id="service-enquiry">
    <?php include __DIR__ . '/../includes/sections/cta.php'; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
