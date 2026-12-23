<?php
/**
 * Layout 1: Custom Software Development — Dark Technical Blueprint & Stepped Engineering Layout
 */
render_service_breadcrumb($srv);
?>
<div data-service-layout="software-blueprint">
  <!-- Full-Bleed Technical Blueprint Hero -->
  <section class="relative bg-[#0B0910] text-white overflow-hidden border-b border-amber-500/20">
    <div class="absolute inset-0 z-0">
      <img src="/assets/img/services/software-development.jpg" alt="<?= htmlspecialchars($srv['img_alt']) ?>" class="w-full h-full object-cover opacity-35" loading="eager" />
      <div class="absolute inset-0 bg-gradient-to-r from-[#0B0910] via-[#0B0910]/85 to-[#0B0910]/45"></div>
    </div>
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-24 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-7 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
          <?= icon('code', 'w-3.5 h-3.5 text-amber-400') ?>
          <span>BESPOKE SYSTEMS ENGINEERING</span>
        </div>
        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.08]">
          <?= htmlspecialchars($srv['title']) ?>
        </h1>
        <p class="text-amber-300 text-lg sm:text-2xl font-display font-bold leading-snug"><?= htmlspecialchars($srv['headline']) ?></p>
        <p class="text-slate-300 text-base sm:text-lg leading-relaxed max-w-2xl"><?= htmlspecialchars($srv['intro']) ?></p>
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="#service-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shadow-xl">
            <span>Discuss Your Project</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/10 border border-white/20 text-white font-mono font-bold text-sm">
            <?= icon('phone', 'w-4 h-4 text-amber-300') ?>
            <span>+91 76399 30148</span>
          </a>
        </div>
      </div>

      <!-- Technical Engineering Spec Card -->
      <div class="lg:col-span-5 rounded-3xl bg-[#15111D]/95 border border-white/15 p-6 sm:p-8 space-y-5 shadow-2xl">
        <div class="flex items-center justify-between border-b border-white/10 pb-3">
          <span class="font-mono text-xs font-bold text-amber-300 uppercase tracking-wider">Engineering Scope Matrix</span>
          <span class="px-2.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-mono text-[10px] font-bold">SDLC READY</span>
        </div>
        <div class="grid grid-cols-2 gap-3 text-xs">
          <div class="rounded-xl bg-white/5 border border-white/10 p-3.5 space-y-1">
            <div class="font-mono text-[10px] text-slate-400">ARCHITECTURE</div>
            <div class="font-display font-bold text-white">Modular REST &amp; RBAC</div>
          </div>
          <div class="rounded-xl bg-white/5 border border-white/10 p-3.5 space-y-1">
            <div class="font-mono text-[10px] text-slate-400">PERSISTENCE</div>
            <div class="font-display font-bold text-white">ACID PostgreSQL</div>
          </div>
          <div class="rounded-xl bg-white/5 border border-white/10 p-3.5 space-y-1">
            <div class="font-mono text-[10px] text-slate-400">MODERNIZATION</div>
            <div class="font-display font-bold text-white">Legacy Data Migration</div>
          </div>
          <div class="rounded-xl bg-white/5 border border-white/10 p-3.5 space-y-1">
            <div class="font-mono text-[10px] text-slate-400">SUPPORT</div>
            <div class="font-display font-bold text-white">SLA Maintenance</div>
          </div>
        </div>
        <a href="https://wa.me/917639930148?text=<?= rawurlencode('Hello DASA TECH, I am interested in Custom Software Development. Please contact me.') ?>" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#25D366] text-[#052e16] font-display font-bold text-xs">
          <?= whatsapp_icon('w-4 h-4') ?>
          <span>Request Consultation on WhatsApp</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Alternating Overview + Visual Story -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 space-y-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-5">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">WHY BESPOKE SOFTWARE</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Solving Workflow Fragmentation at the Root</h2>
        <p class="text-slate-600 text-base leading-relaxed"><?= htmlspecialchars($srv['solution']) ?></p>
        <div class="space-y-3 pt-2">
          <?php foreach ($srv['problems'] as $p): ?>
            <div class="flex items-start gap-3 p-4 rounded-2xl bg-white border border-rose-200/70">
              <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-700 font-bold text-xs flex items-center justify-center shrink-0">!</span>
              <span class="text-sm text-slate-700"><?= htmlspecialchars($p) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="lg:col-span-6">
        <div class="rounded-3xl overflow-hidden border border-[#EFE6D8] shadow-xl bg-white aspect-[4/3]">
          <img src="/assets/img/services/software-api-cloud.jpg" alt="Software architect and backend engineer reviewing API microservices and cloud database telemetry" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>

    <!-- 6-Card Capability Grid -->
    <div class="space-y-6">
      <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Core Engineering Capabilities</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($srv['features'] as $idx => $feat): ?>
          <div class="rounded-2xl bg-white border border-[#EFE6D8] hover:border-amber-400 p-6 space-y-3 shadow-sm">
            <span class="font-mono text-xs font-bold text-amber-700">CAPABILITY 0<?= $idx + 1 ?></span>
            <p class="text-sm sm:text-base font-semibold text-[#141017] leading-relaxed"><?= htmlspecialchars($feat) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Vertical Implementation Timeline -->
    <div class="rounded-3xl bg-white border border-[#EFE6D8] p-7 sm:p-10 space-y-6">
      <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Software Delivery Lifecycle</h2>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <?php foreach ($srv['how_it_works'] as $hw): ?>
          <div class="border-l-2 border-amber-500 pl-4 space-y-1.5">
            <div class="font-mono text-xs font-bold text-amber-700">PHASE <?= htmlspecialchars($hw['step']) ?></div>
            <h3 class="font-display font-black text-lg text-[#141017]"><?= htmlspecialchars($hw['title']) ?></h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($hw['desc']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../architecture-diagram.php'; ?>
  <?php include __DIR__ . '/../deliverables-grid.php'; ?>
  <?php render_service_tail($srv, $SERVICES_CATALOG); ?>
</div>
