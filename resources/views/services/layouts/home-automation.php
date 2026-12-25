<?php
/**
 * Layout 7: Smart Home Automation — Warm Architectural Living & Nexomatic Collaboration
 */
render_service_breadcrumb($srv);
?>
<div data-service-layout="smart-home-architectural">
  <!-- Warm Living Room Hero -->
  <section class="relative bg-[#141017] text-white overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="/assets/img/services/home-automation.jpg" alt="<?= htmlspecialchars($srv['img_alt']) ?>" loading="eager" class="w-full h-full object-cover opacity-45" />
      <div class="absolute inset-0 bg-gradient-to-r from-[#141017] via-[#141017]/80 to-[#141017]/30"></div>
    </div>
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-24 relative z-10 max-w-4xl space-y-6">
      <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/20 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('home', 'w-3.5 h-3.5 text-amber-400') ?>
        <span>Nexomatic – In Collaboration with DASA TECH</span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl text-white tracking-tight leading-[1.08]">
        <?= htmlspecialchars($srv['title']) ?>
      </h1>
      <p class="text-amber-300 text-lg sm:text-2xl font-display font-bold"><?= htmlspecialchars($srv['headline']) ?></p>
      <p class="text-slate-200 text-base sm:text-lg leading-relaxed"><?= htmlspecialchars($srv['intro']) ?></p>
      <div class="flex flex-wrap gap-3 pt-2">
        <a href="#service-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shadow-xl">
          <span>Book Free Site Visit</span>
          <?= icon('arrow-right', 'w-4 h-4') ?>
        </a>
        <a href="/home-automation" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/10 border border-white/25 text-white font-display font-bold text-sm">
          <span>Explore Full Smart Home Configurations</span>
        </a>
        <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full bg-white/10 border border-white/20 text-amber-300 font-mono font-bold text-sm">
          <?= icon('phone', 'w-4 h-4') ?>
          <span>+91 76399 30148</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Local Control vs Remote Internet Accuracy Panel -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="rounded-3xl bg-white border border-[#EFE6D8] overflow-hidden shadow-sm">
      <div class="h-56 overflow-hidden">
        <img src="/assets/img/services/home-touch-panel.jpg" alt="Smart glass touch keypad beside automated curtains in modern Indian home" loading="lazy" class="w-full h-full object-cover" />
      </div>
      <div class="p-7 sm:p-9 space-y-4">
        <span class="font-mono text-xs font-bold uppercase tracking-wider text-emerald-700">WORKS LOCALLY ON YOUR HOME NETWORK</span>
        <h2 class="font-display font-black text-2xl text-[#141017]">Tactile Switches &amp; Local Scenes</h2>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">Physical wall switches, water-level tank cutoffs, and supported local hub scenes continue operating reliably inside your home even during internet interruptions.</p>
      </div>
    </div>
    <div class="rounded-3xl bg-[#141017] text-white overflow-hidden shadow-lg">
      <div class="h-56 overflow-hidden">
        <img src="/assets/img/services/home-security-gate.jpg" alt="Modern Indian villa with automated smart sliding gate and CCTV security" loading="lazy" class="w-full h-full object-cover" />
      </div>
      <div class="p-7 sm:p-9 space-y-4">
        <span class="font-mono text-xs font-bold uppercase tracking-wider text-amber-300">REQUIRES INTERNET CONNECTION</span>
        <h2 class="font-display font-black text-2xl text-white">Remote App Control &amp; Away Alerts</h2>
        <p class="text-sm sm:text-base text-slate-300 leading-relaxed">Checking gates while traveling, viewing Nexomatic CCTV remotely, voice assistants, and receiving gas-leak or elderly-care alerts away from home use encrypted cloud relay.</p>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../architecture-diagram.php'; ?>
  <?php include __DIR__ . '/../deliverables-grid.php'; ?>
  <?php render_service_tail($srv, $SERVICES_CATALOG); ?>
</div>
