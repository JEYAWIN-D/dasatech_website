<?php
$pageTitle = 'Industrial IoT, NFC Factory Workflows, PLC SCADA & Agri Automation | DASA TECH';
$pageDescription = 'Industrial IoT and automation solutions for factories, textile mills, agricultural operations, and commercial buildings: NFC workflows, PLC/SCADA telemetry, LoRaWAN, and production dashboards.';
$canonicalPath = '/industrial-automation';
$defaultService = 'Industrial IoT & Automation';

include __DIR__ . '/../includes/header.php';
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] select-none pt-16 sm:pt-20">
  <section class="relative bg-[#0E0A12] text-white py-20 sm:py-28 overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="/assets/img/services/industrial-iot.jpg" alt="DASA TECH Industrial IoT & Factory Automation" class="w-full h-full object-cover opacity-40" />
      <div class="absolute inset-0 bg-gradient-to-t from-[#0E0A12] via-[#0E0A12]/70 to-[#0E0A12]/40"></div>
    </div>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 relative z-10 space-y-6">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('factory', 'w-3.5 h-3.5 text-amber-400') ?>
        <span>INDUSTRIAL IOT, FACTORY &amp; AGRI AUTOMATION</span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl text-white tracking-tight max-w-4xl leading-[1.08]">
        Connected Factories, <span class="text-color-shift">PLC Telemetry &amp; Smart Agriculture</span>
      </h1>
      <p class="text-slate-300 text-base sm:text-xl max-w-3xl leading-relaxed">
        Purpose-built industrial hardware and software integration for textile mills, manufacturing plants, cold storages, and farms—distinct from residential smart home systems.
      </p>
      <div class="flex flex-wrap items-center gap-4 pt-2">
        <a href="tel:+917639930148" class="px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm inline-flex items-center gap-2">
          <?= icon('phone', 'w-4 h-4') ?>
          <span>Call Industrial IoT Team (+91 76399 30148)</span>
        </a>
        <a href="/home-automation" class="px-5 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-xs font-mono text-slate-200">
          Looking for Residential Smart Home? →
        </a>
      </div>
    </div>
  </section>

  <section class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 py-20 space-y-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
      $indCaps = [
          ['NFC Factory Workflows', 'Eliminate paper job cards with touchless NFC workstation tags tracking order intake through execution.'],
          ['PLC & SCADA Integration', 'Connect Siemens, Delta, and Modbus TCP/RTU controllers to live supervisory dashboards.'],
          ['Per-Machine Energy Metering', 'Monitor kWh, power factor, and machine downtime across factory floors in real time.'],
          ['Textile Loom & Mill Telemetry', 'Track loom efficiency, stoppage reasons, yarn lot traceability, and operator shift output.'],
          ['LoRaWAN & Agri Pump Automation', 'Long-range wireless soil moisture telemetry, solar VFD pump control, and dry-run protection.'],
          ['Cold Storage Telemetry', 'Sub-zero multi-zone temperature logging, ammonia leak alerts, and compressor load management.'],
      ];
      foreach ($indCaps as $ic): ?>
        <div class="p-7 rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-sm space-y-3">
          <h3 class="font-display font-black text-xl text-[#141017]"><?= htmlspecialchars($ic[0]) ?></h3>
          <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($ic[1]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <?php
  require_once __DIR__ . '/../includes/services/catalog.php';
  $srv = $SERVICES_CATALOG['iot-solutions'];
  include __DIR__ . '/../includes/services/architecture-diagram.php';
  include __DIR__ . '/../includes/services/deliverables-grid.php';
  ?>

  <div id="service-enquiry">
    <?php include __DIR__ . '/../includes/sections/cta.php'; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
