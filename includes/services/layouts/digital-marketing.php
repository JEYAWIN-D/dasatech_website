<?php
/**
 * Layout 8: Digital Marketing — Creative Studio, 5 Search Disciplines & Package Overview
 */
render_service_breadcrumb($srv);
?>
<div data-service-layout="digital-marketing-studio">
  <!-- Studio Production Split Hero -->
  <section class="bg-[#0E0A12] text-white py-14 sm:py-20 border-b border-amber-500/20">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
          <?= icon('megaphone', 'w-3.5 h-3.5 text-amber-400') ?>
          <span>REELS • SEO • GEO • AEO • AIO • SXO</span>
        </div>
        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.08]">
          <?= htmlspecialchars($srv['title']) ?>
        </h1>
        <p class="text-amber-300 text-lg sm:text-2xl font-display font-bold leading-snug"><?= htmlspecialchars($srv['headline']) ?></p>
        <p class="text-slate-300 text-base sm:text-lg leading-relaxed"><?= htmlspecialchars($srv['intro']) ?></p>
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="/digital-marketing#packages" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shadow-xl">
            <span>Compare Monthly Packages</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/10 border border-white/20 text-white font-mono font-bold text-sm">
            <?= icon('phone', 'w-4 h-4 text-amber-300') ?>
            <span>+91 76399 30148</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-6">
        <div class="rounded-3xl overflow-hidden border border-white/15 shadow-2xl aspect-[4/3]">
          <img src="/assets/img/services/digital-marketing.jpg" alt="<?= htmlspecialchars($srv['img_alt']) ?>" loading="eager" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>
  </section>

  <!-- Studio Production & SEO Analytics Dual Showcase -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 pt-16 grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="rounded-3xl bg-white border border-[#EFE6D8] overflow-hidden shadow-sm">
      <div class="h-56 overflow-hidden">
        <img src="/assets/img/services/dm-product-shoot.jpg" alt="Commercial product photography and Reels studio shoot" loading="lazy" class="w-full h-full object-cover" />
      </div>
      <div class="p-7 space-y-2">
        <span class="font-mono text-xs font-bold text-amber-700 uppercase">CREATIVE PRODUCTION STUDIO</span>
        <h2 class="font-display font-black text-2xl text-[#141017]">Reels Shooting &amp; Product Photography</h2>
        <p class="text-sm text-slate-600 leading-relaxed">On-location factory/product shoots, motion-graphics Reels, and brand posters engineered for Instagram, Facebook, and YouTube Shorts.</p>
      </div>
    </div>
    <div class="rounded-3xl bg-white border border-[#EFE6D8] overflow-hidden shadow-sm">
      <div class="h-56 overflow-hidden">
        <img src="/assets/img/services/dm-seo-analytics.jpg" alt="SEO and digital marketing specialists reviewing search analytics" loading="lazy" class="w-full h-full object-cover" />
      </div>
      <div class="p-7 space-y-2">
        <span class="font-mono text-xs font-bold text-emerald-700 uppercase">SEARCH &amp; PERFORMANCE ANALYTICS</span>
        <h2 class="font-display font-black text-2xl text-[#141017]">SEO, GEO, AEO &amp; ROI Reporting</h2>
        <p class="text-sm text-slate-600 leading-relaxed">Keyword intent mapping, Google Search Console indexing, GA4 lead tracking, and Google/Meta ad optimization with clear monthly reports.</p>
      </div>
    </div>
  </section>

  <!-- 5 Search Optimization Disciplines Strip -->
  <section class="bg-white border-b border-[#EFE6D8] py-16">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-8">
      <div class="max-w-3xl space-y-2">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">FIVE-DISCIPLINE SEARCH FRAMEWORK</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">How SEO, GEO, AEO, AIO &amp; SXO Work Together</h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <?php foreach ([
          ['SEO', 'Search visibility in Google & local map packs'],
          ['GEO', 'Generative AI discovery (ChatGPT, Gemini, Perplexity)'],
          ['AEO', 'Direct, concise answers to buyer questions'],
          ['AIO', 'Structured, machine-readable brand & service facts'],
          ['SXO', 'Smooth search-to-enquiry user experience'],
        ] as $d): ?>
          <div class="rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] p-5 space-y-2">
            <div class="font-mono text-sm font-black text-amber-700"><?= $d[0] ?></div>
            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed"><?= htmlspecialchars($d[1]) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../architecture-diagram.php'; ?>
  <?php include __DIR__ . '/../deliverables-grid.php'; ?>
  <?php render_service_tail($srv, $SERVICES_CATALOG); ?>
</div>
