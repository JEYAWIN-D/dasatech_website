<?php
/**
 * Layout 3: Website Development — Editorial Browser-Frame Showcase & Transparent Scope Layout
 */
render_service_breadcrumb($srv);
?>
<div data-service-layout="website-editorial">
  <!-- Centered Editorial Hero + Framed Browser Visual -->
  <section class="bg-[#FAF7F2] pt-14 sm:pt-20 pb-16 border-b border-[#EFE6D8]">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-10">
      <div class="max-w-4xl space-y-5">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-[#E5DCCD] text-amber-800 text-xs font-mono font-bold uppercase tracking-wider">
          <?= icon('globe', 'w-3.5 h-3.5 text-amber-600') ?>
          <span>WEB &amp; DIGITAL PRESENCE</span>
        </div>
        <h1 class="font-display font-black text-4xl sm:text-6xl text-[#141017] tracking-tight leading-[1.08]">
          <?= htmlspecialchars($srv['title']) ?>
        </h1>
        <p class="text-slate-700 text-lg sm:text-2xl font-display font-semibold leading-snug"><?= htmlspecialchars($srv['headline']) ?></p>
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed max-w-3xl"><?= htmlspecialchars($srv['intro']) ?></p>
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="#service-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shadow-lg">
            <span>Discuss Your Project</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white border border-[#E5DCCD] text-[#141017] font-mono font-bold text-sm">
            <?= icon('phone', 'w-4 h-4 text-amber-700') ?>
            <span>+91 76399 30148</span>
          </a>
        </div>
      </div>

      <!-- Browser Mockup Container -->
      <div class="rounded-3xl bg-[#141017] p-3 sm:p-5 shadow-2xl border border-black/10">
        <div class="flex items-center gap-2 px-3 pb-3">
          <span class="w-3 h-3 rounded-full bg-rose-500"></span>
          <span class="w-3 h-3 rounded-full bg-amber-400"></span>
          <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
          <span class="ml-3 text-[11px] font-mono text-slate-400">https://yourbusiness.in — Responsive Desktop &amp; Mobile</span>
        </div>
        <div class="rounded-2xl overflow-hidden max-h-[480px]">
          <img src="/assets/img/services/website-development.jpg" alt="<?= htmlspecialchars($srv['img_alt']) ?>" loading="eager" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>
  </section>

  <!-- Website Types + UI/UX Studio + Included vs Additional Transparency -->
  <section class="bg-white py-16 sm:py-20 border-b border-[#EFE6D8]">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-12">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-6">
          <div class="rounded-3xl overflow-hidden border border-[#EFE6D8] shadow-lg aspect-[4/3]">
            <img src="/assets/img/services/web-uiux-studio.jpg" alt="UI/UX designer sketching website wireframes beside responsive desktop layout" loading="lazy" class="w-full h-full object-cover" />
          </div>
        </div>
        <div class="lg:col-span-6 space-y-4">
          <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">DESIGN TO DEPLOYMENT</span>
          <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Custom Wireframes, Fast Code &amp; Search Readiness</h2>
          <p class="text-slate-600 text-base leading-relaxed"><?= htmlspecialchars($srv['solution']) ?></p>
        </div>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($srv['features'] as $fIdx => $feat): ?>
          <div class="rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] p-6 space-y-2.5">
            <span class="font-mono text-[11px] font-bold text-amber-700">0<?= $fIdx + 1 ?> / WEB SOLUTION</span>
            <p class="font-display font-bold text-base text-[#141017]"><?= htmlspecialchars($feat) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Clear Inclusion vs Optional Notice -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-3xl bg-[#FAF7F2] border border-emerald-200 p-7 space-y-3">
          <div class="font-mono text-xs font-bold uppercase tracking-wider text-emerald-700">INCLUDED IN STANDARD WEBSITE BUILD</div>
          <p class="text-sm text-slate-700 leading-relaxed">Requirement analysis, sitemap, responsive mobile-to-desktop UI/UX, image compression, technical SEO meta/schema setup, CSRF-protected enquiry forms, analytics setup, and live deployment.</p>
        </div>
        <div class="rounded-3xl bg-[#FAF7F2] border border-amber-200 p-7 space-y-3">
          <div class="font-mono text-xs font-bold uppercase tracking-wider text-amber-800">ITEMIZED SEPARATELY (WHEN REQUIRED)</div>
          <p class="text-sm text-slate-700 leading-relaxed">Domain name registration, cloud/shared hosting renewals, premium third-party plugins/themes, professional copywriting/photography, and ongoing monthly maintenance retainers.</p>
        </div>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../architecture-diagram.php'; ?>
  <?php include __DIR__ . '/../deliverables-grid.php'; ?>
  <?php render_service_tail($srv, $SERVICES_CATALOG); ?>
</div>
