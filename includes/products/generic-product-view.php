<?php
$isAutomation = strpos($productId, '-automation') !== false;
$AUTOMATION_SECTORS = [
    'home-automation' => ['title' => 'DASA SmartHome Automation', 'sector' => 'Home Automation', 'tagline' => 'Offline-First Luxury Living, Lighting, Climate & Security', 'metrics' => ['< 20ms Local Latency', '100% Offline Resilient', 'Zigbee 3.0 & Matter', 'Zero Wall Hacking'], 'features' => ['Capacitive glass touch switches & voice integration', 'Multi-zone HVAC climate scheduling & circadian lighting', 'Biometric smart door locks & motorized curtain control', 'Local edge gateway — works even without internet']],
    'hospital-automation' => ['title' => 'DASA Hospital & Clinical Automation', 'sector' => 'Hospital Automation', 'tagline' => 'Patient Life-Safety, OT Cleanroom Telemetry & Nurse Call', 'metrics' => ['+28.4 Pa Cleanroom DP', '4.3 Bar O2 Gas Alert', '100% NABH Audit Logs', 'IP Nurse Call Desk'], 'features' => ['IP-based bedside nurse call & emergency code blue dispatch', 'Operation Theatre positive-pressure differential telemetry', 'Medical Gas Pipeline (MGPS) pressure drop alarms', 'Automated NABH digital compliance incident logging']],
    'office-automation' => ['title' => 'DASA Office & Workplace Automation', 'sector' => 'Office Automation', 'tagline' => 'Intelligent Workplace & Commercial Energy Management', 'metrics' => ['35% Energy Saved', '1-Touch Boardroom AV', '8-Min Auto Cutoff', 'Biometric HRMS Sync'], 'features' => ['One-touch presentation & boardroom AV scene launch', 'Multi-zone occupancy HVAC setback & daylight harvesting', '8-minute inactivity energy auto-cutoff for conference rooms', 'Biometric RFID turnstiles synced with HRMS payroll']],
    'hotel-automation' => ['title' => 'DASA Hotel Automation (GRMS)', 'sector' => 'Hotel Automation (GRMS)', 'tagline' => 'Guest Room Management System, Keyless Entry & Welcome Scenes', 'metrics' => ['Keyless Mobile Check-In', 'DND / MUR Touch Glass', '38% HVAC Savings', 'PMS Real-Time Sync'], 'features' => ['Automated welcome lighting & curtain opening on check-in', 'Bedside capacitive glass master control panels', 'Digital Do-Not-Disturb & Make-Up-Room corridor indicators', 'Instant HVAC setback when guest vacates room']],
    'industrial-automation' => ['title' => 'DASA Industrial Automation & Plant Telemetry', 'sector' => 'Industrial Automation', 'tagline' => 'Factory Floor Motor Management, PLC/SCADA & Energy Metering', 'metrics' => ['99.4% Machine OEE', 'Siemens / Modbus OPC', 'Per-Machine kWh', 'Safety Interlocks'], 'features' => ['Real-time motor, spindle, and pump vibration telemetry', 'Per-machine power factor & kWh energy sub-metering', 'Safety light curtains & emergency interlock monitoring', 'Direct Siemens S7-1500 PLC & Modbus TCP integration']],
    'agri-automation' => ['title' => 'DASA AgriSmart Automation', 'sector' => 'Agri Automation', 'tagline' => 'Smart Agri Automation & Solar Pump VFD Telemetry', 'metrics' => ['45% Water Saved', '48.5 Hz Solar VFD', 'LoRa 5km Mesh', '< 3s Dry-Run Trip'], 'features' => ['Automated multi-plot solenoid drip irrigation & fertigation', 'Solar VFD pump sun-tracking & dry-run burnout protection', 'Multi-depth root-zone soil moisture & EC telemetry', '5km LoRaWAN wireless field nodes with zero SIM fees']],
    'cold-storage-automation' => ['title' => 'DASA Cold Storage & Refrigeration Automation', 'sector' => 'Cold Storage Automation', 'tagline' => 'Sub-Zero Telemetry (-40°C), Peak Load Shedding & Gas Alerts', 'metrics' => ['-40°C to +15°C', 'Ammonia Leak Alert', '22% Peak Savings', '21 CFR Audit Logs'], 'features' => ['Multi-point sub-zero temperature & humidity logging', 'Automated compressor peak-load shedding within safe thermal bands', 'Ammonia / refrigerant gas leak detection & SMS/Signal alerts', 'Per-freezer circuit energy metering & compliance exports']],
];

$ENTERPRISE_PRODUCTS = [
    'finance-accounting' => ['title' => 'DASA LedgerFlow & GST Finance', 'sector' => 'Finance & Accounting', 'tagline' => 'Double-Entry Accounting, Bank OCR & Statutory GST E-Filing', 'metrics' => ['ACID Double-Entry', 'Bank Statement OCR', 'GSTR-1 & 3B Auto', 'Multi-Branch Ledger'], 'features' => ['Strict atomic general ledger balancing with zero drift', 'Automated bank statement PDF/CSV OCR reconciliation', 'Accounts receivable aging reminders & credit limits', 'One-click GSTR-1, GSTR-3B, and E-Invoice JSON exports']],
    'factory-erp' => ['title' => 'IoT Textile & Garment ERP', 'sector' => 'Textile & Garment IoT', 'tagline' => 'Smart Textile Mill ERP, Loom IoT Telemetry & NFC Bundle MES', 'metrics' => ['Loom IoT Telemetry', 'Yarn Lot Traceability', 'NFC Piece-Rate MES', 'Shrinkage & GSM'], 'features' => ['Real-time loom & spinning frame RPM/stoppage telemetry', 'Raw yarn lot to finished fabric roll barcode traceability', 'Touchless NFC bundle tracking & worker piece-rate payroll', 'Dyeing shrinkage, GSM tolerance & job-work challan GST']],
    'warehouse-erp' => ['title' => 'DASA WMS Hub', 'sector' => 'Logistics & Supply Chain', 'tagline' => '3D Bin Location Matrix, Wave Picking & Handheld PDA Sync', 'metrics' => ['3D Bin Matrix', 'Shortest Wave Pick', 'Android PDA Scan', 'Cycle Counting'], 'features' => ['3D multi-aisle rack, bin, and pallet location mapping', 'Shortest-path wave picking routes for warehouse operators', 'Rugged Android PDA barcode/QR scanning with offline sync', 'Automated reorder thresholds & inter-depot stock transfers']],
    'ecommerce-engine' => ['title' => 'DASA CommerceEngine', 'sector' => 'E-Commerce & Retail', 'tagline' => 'Headless High-Concurrency Storefront & Multi-Vendor Marketplace', 'metrics' => ['< 600ms Edge Load', '1-Click Checkout', 'Vendor Commission', 'POS Stock Sync'], 'features' => ['Edge-rendered storefront engineered for high traffic spikes', 'Frictionless UPI, card, and wallet checkout integration', 'Automated multi-vendor payouts & commission splitting', 'Real-time inventory sync with physical retail ERP counters']],
    'snapshare-social' => ['title' => 'DASA SnapFlow Studio AI', 'sector' => 'AI & Photography Platform', 'tagline' => '512D Facial Vector AI Photo Distribution & Studio CRM OS', 'metrics' => ['InsightFace 512D', 'Dynamic QR Hubs', 'Studio CRM & Bills', 'MinIO S3 Vault'], 'features' => ['Guests scan event QR and find all their photos in 2 seconds via selfie AI', 'Complete studio CRM, digital contracts, and milestone invoicing', 'High-speed watermarked proofing & client selection galleries', 'Self-hosted MinIO S3 object storage with zero per-GB surprises']],
    'school-erp' => ['title' => 'DASA EduCore Campus ERP', 'sector' => 'Education & Academics', 'tagline' => 'Unified School & College Management, SIS & Fleet GPS', 'metrics' => ['Biometric Gate Sync', 'CBSE / State Grades', 'Online Fee Gateway', 'School Bus GPS'], 'features' => ['Admissions, student SIS records, and conflict-free timetables', 'Biometric/RFID gate attendance with instant parent alerts', 'Automated tuition & transport fee billing with UPI receipts', 'Live school bus GPS tracking & exam report card generator']],
    'iot-telemetry' => ['title' => 'DASA EdgeMesh IoT', 'sector' => 'Smart Automation Solutions', 'tagline' => 'Industrial Edge Gateways, MQTT mTLS & Real-Time Telemetry', 'metrics' => ['Mutual TLS (mTLS)', 'Modbus & CAN-Bus', 'TimescaleDB Store', '< 15ms Telemetry'], 'features' => ['Hardware-rooted mTLS security on industrial edge gateways', 'Native RS485 Modbus, OPC UA, and LoRaWAN protocol support', 'High-frequency time-series storage & anomaly alerting', 'Browser-based live SCADA control and historical replay']],
];

$viewData = $isAutomation ? ($AUTOMATION_SECTORS[$productId] ?? $AUTOMATION_SECTORS['home-automation']) : ($ENTERPRISE_PRODUCTS[$productId] ?? $ENTERPRISE_PRODUCTS['factory-erp']);
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] select-none pt-16 sm:pt-20">

  <?php if ($isAutomation): ?>
  <!-- Automation Sector Switcher Rail -->
  <section class="border-b border-[#EFE6D8] bg-white sticky top-16 sm:top-20 z-40 shadow-xs">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8 py-3.5 space-y-3">
      <div class="flex items-center justify-between text-xs font-mono">
        <a href="/products" class="text-slate-500 hover:text-amber-700 font-bold flex items-center gap-1">
          <?= icon('arrow-left', 'w-3.5 h-3.5') ?>
          <span>Back to All Products &amp; Automations</span>
        </a>
        <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 font-bold">Sector: <?= htmlspecialchars($viewData['sector']) ?></span>
      </div>
      <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
        <?php foreach ($AUTOMATION_SECTORS as $slug => $sec): $isCurr = $slug === $productId; ?>
          <a href="/products/<?= $slug ?>" class="px-4 py-2 rounded-xl text-xs font-mono font-bold shrink-0 border transition-all <?= $isCurr ? 'bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white border-amber-400 shadow-md' : 'bg-[#FAF7F2] text-slate-600 border-[#EFE6D8] hover:border-amber-300 hover:text-black' ?>">
            <?= htmlspecialchars($sec['sector']) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Hero -->
  <section class="relative overflow-hidden bg-gradient-to-b from-[#0E0A12] via-[#17121F] to-[#120D16] text-white pt-16 sm:pt-24 pb-20 sm:pb-28">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10 space-y-8">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('cpu', 'w-3.5 h-3.5 text-amber-400') ?>
        <span><?= htmlspecialchars($viewData['sector']) ?></span>
      </div>

      <div class="space-y-4 max-w-4xl">
        <h1 class="font-display font-black text-4xl sm:text-6xl text-white tracking-tight leading-[1.08]">
          <?= htmlspecialchars($viewData['title']) ?>
        </h1>
        <p class="text-amber-200/90 text-lg sm:text-2xl font-display font-bold">
          <?= htmlspecialchars($viewData['tagline']) ?>
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-4 pt-2">
        <a href="/contact" class="px-8 py-4 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-black text-sm shadow-2xl shadow-orange-500/30 hover:scale-105 transition-transform flex items-center gap-2">
          <span>Schedule Live Architecture Demo</span>
          <?= icon('arrow-right', 'w-4 h-4') ?>
        </a>
        <a href="tel:+917639930148" class="px-7 py-4 rounded-full bg-white/10 hover:bg-white/15 text-white border border-white/20 font-display font-bold text-sm transition-all flex items-center gap-2">
          <?= icon('phone', 'w-4 h-4 text-amber-400') ?>
          <span>Call +91 76399 30148</span>
        </a>
      </div>

      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 pt-6 border-t border-white/10">
        <?php foreach ($viewData['metrics'] as $m): ?>
          <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10 font-display font-black text-lg sm:text-xl text-amber-300">
            <?= htmlspecialchars($m) ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Capabilities Grid -->
  <section class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-20 space-y-10">
    <div class="space-y-2">
      <div class="text-xs font-mono font-bold text-amber-800 uppercase tracking-wider">Key Engineering Capabilities</div>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Built for Production Reliability</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <?php foreach ($viewData['features'] as $idx => $feat): ?>
        <div class="p-6 sm:p-8 rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-sm hover:shadow-lg transition-all flex items-start gap-4">
          <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 font-mono font-bold flex items-center justify-center shrink-0">0<?= $idx + 1 ?></div>
          <p class="text-sm sm:text-base font-medium text-slate-700 leading-relaxed"><?= htmlspecialchars($feat) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <?php include __DIR__ . '/../includes/sections/cta.php'; ?>
</div>
