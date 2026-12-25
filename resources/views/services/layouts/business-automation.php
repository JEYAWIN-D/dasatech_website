<?php
/**
 * Layout 11: Business Process Automation — Before vs After & OCR Worker Pipeline
 */
render_service_breadcrumb($srv);
?>
<div data-service-layout="business-automation-stream">
  <section class="bg-[#0E0A12] text-white py-16 sm:py-24">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
          <?= icon('zap', 'w-3.5 h-3.5 text-amber-400') ?>
          <span>OCR • PDF PIPELINES • WEBHOOK WORKERS</span>
        </div>
        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.08]"><?= htmlspecialchars($srv['title']) ?></h1>
        <p class="text-amber-300 text-lg sm:text-2xl font-display font-bold"><?= htmlspecialchars($srv['headline']) ?></p>
        <p class="text-slate-300 text-base sm:text-lg leading-relaxed"><?= htmlspecialchars($srv['intro']) ?></p>
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="#service-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm">
            <span>Discuss Your Project</span>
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
          <img src="/assets/img/services/business-automation.jpg" alt="<?= htmlspecialchars($srv['img_alt']) ?>" loading="eager" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>
  </section>

  <!-- Manual vs Automated Comparison -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="rounded-3xl bg-white border border-rose-200 p-7 space-y-3">
      <span class="font-mono text-xs font-bold text-rose-700 uppercase">BEFORE AUTOMATION</span>
      <h2 class="font-display font-black text-2xl text-[#141017]">Manual Re-Entry &amp; CSV Silos</h2>
      <ul class="space-y-2 text-sm text-slate-700">
        <?php foreach ($srv['problems'] as $p): ?>
          <li>• <?= htmlspecialchars($p) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="rounded-3xl bg-white border border-emerald-200 p-7 space-y-3">
      <span class="font-mono text-xs font-bold text-emerald-700 uppercase">AFTER DASA AUTOMATION</span>
      <h2 class="font-display font-black text-2xl text-[#141017]">Verified Workers &amp; Audit Trails</h2>
      <p class="text-sm text-slate-700 leading-relaxed"><?= htmlspecialchars($srv['solution']) ?></p>
    </div>
  </section>

  <?php include __DIR__ . '/../architecture-diagram.php'; ?>
  <?php include __DIR__ . '/../deliverables-grid.php'; ?>
  <?php render_service_tail($srv, $SERVICES_CATALOG); ?>
</div>
