<?php
/**
 * DASA Pharmacy ERP (PharmaPulse) — Preserved Emerald Mint & Deep Slate Design
 */
?>
<div class="min-h-screen bg-[#FAFDFC] text-[#061812] select-none pt-16 sm:pt-20">
  <!-- Sticky Top Bar -->
  <section class="border-b border-emerald-100 bg-white sticky top-16 sm:top-20 z-40 shadow-xs">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-2 sm:gap-3 text-xs font-mono">
        <a href="/products" class="text-slate-500 hover:text-emerald-700 transition flex items-center gap-1 font-bold">
          <?= icon('arrow-left', 'w-3.5 h-3.5') ?>
          <span>Back to Products</span>
        </a>
        <span class="text-slate-300">/</span>
        <span class="text-emerald-800 font-bold bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">PharmaPulse Pharmacy ERP</span>
      </div>
      <a href="https://pharmacy.dasatech.in/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs font-display font-bold text-white bg-emerald-600 hover:bg-emerald-500 px-4 py-2 rounded-full transition-all shadow-sm shadow-emerald-600/30">
        <span>Launch Live Pharmacy ERP</span>
        <?= icon('external-link', 'w-3.5 h-3.5') ?>
      </a>
    </div>
  </section>

  <!-- Hero -->
  <section class="relative overflow-hidden bg-gradient-to-b from-[#04120E] via-[#061812] to-[#082119] text-white pt-16 sm:pt-24 pb-20 sm:pb-28">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10 space-y-8">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-400/40 text-emerald-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('pill', 'w-3.5 h-3.5 text-emerald-400') ?>
        <span>HEALTHCARE &amp; CLINICAL PHARMACY ERP</span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl lg:text-7xl text-white tracking-tight leading-[1.08] max-w-4xl">
        PharmaPulse — <span class="text-emerald-400">Multi-Branch Pharmacy ERP</span> &amp; Clinical Billing
      </h1>
      <p class="text-slate-300 text-base sm:text-xl max-w-3xl leading-relaxed">
        Sub-second keyboard-first POS thermal billing, automated FEFO batch expiry prevention, Schedule H1 narcotic registers, cold-chain IoT temperature monitoring, and GST return automation.
      </p>
      <div class="flex flex-wrap items-center gap-4 pt-2">
        <a href="https://pharmacy.dasatech.in/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white font-display font-bold text-sm shadow-lg shadow-emerald-600/30 transition-all hover:scale-105">
          <span>Launch Live Pharmacy ERP</span>
          <?= icon('external-link', 'w-4 h-4') ?>
        </a>
        <span class="text-xs font-mono text-emerald-300 font-semibold">pharmacy.dasatech.in</span>
      </div>
    </div>
  </section>

  <!-- Core Modules -->
  <section class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-20 space-y-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
      $pharmaModules = [
          ['FEFO Batch Intelligence', 'Automatic priority selection of shortest-expiry batches to eliminate medicine waste.', 'cpu'],
          ['High-Speed POS Billing', '24-second average checkout with barcode scanner input and ESC/POS thermal receipt sync.', 'zap'],
          ['Schedule H1 Compliance', 'Tamper-evident digital narcotics register with licensed pharmacist authorization.', 'shield-check'],
          ['Cold Chain IoT Telemetry', 'Continuous 2°C - 8°C vaccine refrigerator monitoring with instant breach alerts.', 'thermometer'],
          ['Smart Rack & Bin Locator', 'Exact Warehouse -> Rack -> Shelf mapping for rapid counter fulfillment.', 'warehouse'],
          ['Automated GST Returns', '1-click GSTR-1, GSTR-3B, and 3-way supplier invoice reconciliation.', 'bar-chart-3'],
      ];
      foreach ($pharmaModules as $pm): ?>
        <div class="p-7 rounded-3xl bg-white border border-emerald-100 hover:border-emerald-400 shadow-sm hover:shadow-lg transition-all space-y-3">
          <div class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center">
            <?= icon($pm[2], 'w-5 h-5') ?>
          </div>
          <h3 class="font-display font-black text-xl text-[#061812]"><?= htmlspecialchars($pm[0]) ?></h3>
          <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($pm[1]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="p-10 rounded-3xl bg-[#061812] text-white text-center space-y-6">
      <h2 class="font-display font-black text-3xl sm:text-4xl">Experience PharmaPulse Live</h2>
      <a href="https://pharmacy.dasatech.in/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white font-display font-bold text-sm shadow-xl shadow-emerald-600/30 transition-all hover:scale-105">
        <span>Open pharmacy.dasatech.in</span>
        <?= icon('external-link', 'w-4 h-4') ?>
      </a>
    </div>
  </section>
</div>
