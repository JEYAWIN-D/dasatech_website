<?php
/**
 * Layout 6: Industrial IoT & Automation — Dark Steel Telemetry & Edge-to-Plant Layout
 */
render_service_breadcrumb($srv);
?>
<div data-service-layout="industrial-telemetry">
  <!-- Full-Width Industrial Telemetry Hero -->
  <section class="relative bg-[#0E0A12] text-white overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="/assets/img/services/industrial-iot.jpg" alt="<?= htmlspecialchars($srv['img_alt']) ?>" loading="eager" class="w-full h-full object-cover opacity-40" />
      <div class="absolute inset-0 bg-gradient-to-t from-[#0E0A12] via-[#0E0A12]/75 to-[#0E0A12]/40"></div>
    </div>
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-24 relative z-10 space-y-6">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('radio', 'w-3.5 h-3.5 text-amber-400') ?>
        <span>INDUSTRIAL IOT • TEXTILE • SCADA • AGRI</span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl text-white tracking-tight max-w-4xl leading-[1.08]">
        <?= htmlspecialchars($srv['title']) ?>
      </h1>
      <p class="text-amber-300 text-lg sm:text-2xl font-display font-bold max-w-3xl"><?= htmlspecialchars($srv['headline']) ?></p>
      <p class="text-slate-300 text-base sm:text-lg max-w-3xl leading-relaxed"><?= htmlspecialchars($srv['intro']) ?></p>
      <div class="flex flex-wrap gap-3 pt-2">
        <a href="#service-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-amber-500 text-[#120D16] font-display font-bold text-sm">
          <span>Discuss Your Project</span>
          <?= icon('arrow-right', 'w-4 h-4') ?>
        </a>
        <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/10 border border-white/20 text-white font-mono font-bold text-sm">
          <?= icon('phone', 'w-4 h-4 text-amber-300') ?>
          <span>+91 76399 30148</span>
        </a>
        <a href="/services/home-automation" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full bg-white/5 border border-white/15 text-slate-300 font-mono text-xs hover:text-amber-300">
          <span>Residential Smart Home? →</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Industrial vs Agricultural Split Visuals -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="rounded-3xl bg-white border border-[#EFE6D8] overflow-hidden shadow-sm">
      <div class="h-56 overflow-hidden">
        <img src="/assets/img/media/smart-garment-iot-factory.jpg" alt="Smart textile and garment factory NFC automation" loading="lazy" class="w-full h-full object-cover" />
      </div>
      <div class="p-7 space-y-3">
        <span class="font-mono text-xs font-bold text-amber-700 uppercase">FACTORY &amp; TEXTILE FLOOR</span>
        <h2 class="font-display font-black text-2xl text-[#141017]">PLC, SCADA, NFC &amp; Machine Monitoring</h2>
        <p class="text-sm text-slate-600 leading-relaxed">Real-time loom efficiency, shift stoppages, NFC job-card tracking, and safe Modbus/OPC UA telemetry gateways where supported.</p>
      </div>
    </div>

    <div class="rounded-3xl bg-white border border-[#EFE6D8] overflow-hidden shadow-sm">
      <div class="h-56 overflow-hidden">
        <img src="/assets/img/media/textile-iot-erp.jpg" alt="Industrial telemetry dashboards and remote pump control" loading="lazy" class="w-full h-full object-cover" />
      </div>
      <div class="p-7 space-y-3">
        <span class="font-mono text-xs font-bold text-emerald-700 uppercase">AGRICULTURAL &amp; REMOTE SITES</span>
        <h2 class="font-display font-black text-2xl text-[#141017]">LoRaWAN &amp; Smart Pump Control</h2>
        <p class="text-sm text-slate-600 leading-relaxed">Long-range farm telemetry, dry-run and phase-fault protection, scheduled irrigation valves, and cold-storage temperature alerting.</p>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../architecture-diagram.php'; ?>
  <?php include __DIR__ . '/../deliverables-grid.php'; ?>
  <?php render_service_tail($srv, $SERVICES_CATALOG); ?>
</div>
