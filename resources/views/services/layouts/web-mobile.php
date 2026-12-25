<?php
/**
 * Layout 4: Mobile Application Development — App-Centric Smartphone Showcase & Offline-First Architecture
 */
render_service_breadcrumb($srv);
?>
<div data-service-layout="mobile-showcase">
  <!-- App Showcase Hero -->
  <section class="bg-[#120D16] text-white py-16 sm:py-24 overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-7 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
          <?= icon('smartphone', 'w-3.5 h-3.5 text-amber-400') ?>
          <span>ANDROID • iOS • FLUTTER</span>
        </div>
        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.08]">
          <?= htmlspecialchars($srv['title']) ?>
        </h1>
        <p class="text-amber-300 text-lg sm:text-2xl font-display font-bold leading-snug"><?= htmlspecialchars($srv['headline']) ?></p>
        <p class="text-slate-300 text-base sm:text-lg leading-relaxed max-w-2xl"><?= htmlspecialchars($srv['intro']) ?></p>
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="#service-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-amber-500 text-[#120D16] font-display font-bold text-sm">
            <span>Discuss Your Project</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/10 border border-white/20 text-white font-mono font-bold text-sm">
            <?= icon('phone', 'w-4 h-4 text-amber-300') ?>
            <span>+91 76399 30148</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-5 flex justify-center">
        <div class="rounded-[2.5rem] p-3 bg-[#241B2F] border-4 border-white/15 shadow-2xl max-w-md w-full">
          <div class="rounded-[2rem] overflow-hidden aspect-[4/3]">
            <img src="/assets/img/services/mobile-apps.jpg" alt="<?= htmlspecialchars($srv['img_alt']) ?>" loading="eager" class="w-full h-full object-cover" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Offline-First & Hardware Capabilities -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 space-y-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <?php foreach ($srv['problems'] as $idx => $prob): ?>
        <div class="rounded-3xl bg-white border border-[#EFE6D8] p-6 space-y-2 shadow-sm">
          <span class="font-mono text-xs font-bold text-rose-600">MOBILE CHALLENGE 0<?= $idx + 1 ?></span>
          <p class="text-sm text-slate-700 leading-relaxed"><?= htmlspecialchars($prob) ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="rounded-3xl bg-white border border-[#EFE6D8] p-7 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-7 space-y-4">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">FIELD &amp; ENTERPRISE READY</span>
        <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Engineered for Real-World Networks &amp; Devices</h2>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed"><?= htmlspecialchars($srv['solution']) ?></p>
        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
          <?php foreach ($srv['features'] as $feat): ?>
            <li class="flex items-start gap-2 text-xs sm:text-sm text-[#141017] font-medium">
              <span class="text-emerald-600 mt-0.5 shrink-0"><?= icon('check', 'w-4 h-4') ?></span>
              <span><?= htmlspecialchars($feat) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="lg:col-span-5">
        <div class="rounded-2xl overflow-hidden border border-[#EFE6D8] aspect-[4/3]">
          <img src="/assets/img/services/business-automation.jpg" alt="Mobile approval and backend sync operations" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../architecture-diagram.php'; ?>
  <?php include __DIR__ . '/../deliverables-grid.php'; ?>
  <?php render_service_tail($srv, $SERVICES_CATALOG); ?>
</div>
