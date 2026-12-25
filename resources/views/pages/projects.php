<?php
$pageTitle = 'Case Studies & Enterprise Deployments | DASA TECH Projects';
$pageDescription = 'Explore real-world enterprise software, SCADA manufacturing, AI optical vision, and smart automation case studies engineered by DASA TECH.';
$canonicalPath = '/projects';

include __DIR__ . '/../../layouts/header.php';

$PROJECTS = [
    ['id' => 'erp-healthcare', 'num' => '01', 'title' => 'Smart Pharmacy & Multi-Branch Hospital ERP Suite', 'category' => 'ERP & Cloud Architecture', 'client' => 'Apex Healthcare Network (50+ Clinical Branches)', 'stat' => '50,000+ Daily Prescriptions', 'metric' => '99.98% System Uptime', 'problem' => 'Manual prescription entry and fragmented inventory across 50 branches caused stock-outs and medication expiry tracking challenges.', 'solution' => 'Engineered a centralized PostgreSQL distributed ledger with real-time barcode POS cashier sync, rack-level mapping, and automated GST tax filing.', 'results' => ['Sub-second billing latency (< 12ms)', '100% expiry loss prevention', '1-click GST tax return generation']],
    ['id' => 'scada-manufacturing', 'num' => '02', 'title' => 'Industrial SCADA & Machine Telemetry Monitoring', 'category' => 'Industrial Automation & SCADA', 'client' => 'Precision Heavy Machinery Plant', 'stat' => '120+ CNC Machines Telemetry', 'metric' => '99.4% Machine Uptime', 'problem' => 'Unscheduled spindle bearing failures on high-speed CNC milling cells caused factory downtime.', 'solution' => 'Deployed ruggedized IoT edge gateways capturing high-frequency vibration and temperature telemetry directly into Siemens S7-1500 PLCs.', 'results' => ['Early bearing anomaly alerts', 'OEE improved to 99.4%', 'Live factory floor supervisory cloud mirror']],
    ['id' => 'ai-vision-inspection', 'num' => '03', 'title' => 'High-Speed AI Optical Inspection Vision System', 'category' => 'Artificial Intelligence & Vision', 'client' => 'Automotive Component Foundry', 'stat' => '12 Castings / Sec Inspected', 'metric' => '99.7% Accuracy', 'problem' => 'Manual quality control struggled to detect hairline micro-fractures on rapid automotive conveyor lines.', 'solution' => 'Built custom optical computer vision pipelines running quantized neural networks on NVIDIA Jetson edge accelerators.', 'results' => ['60+ FPS real-time inference', 'Near-zero defect escape rate', 'Automated optical defect archives']],
    ['id' => 'ems-energy-campus', 'num' => '04', 'title' => 'Campus-Wide IoT Energy Management System (EMS)', 'category' => 'IoT Telemetry & Energy', 'client' => 'Tech Park Campus (2.4M Sq. Ft.)', 'stat' => '850 Smart Energy Meters', 'metric' => '22% Peak Power Savings', 'problem' => 'Surging peak utility tariff charges and lack of sub-meter visibility across commercial buildings.', 'solution' => 'Integrated RS485 Modbus telemetry gateways across 850 smart meters with automated chiller load shedding algorithms.', 'results' => ['Peak tariff penalties cut by 22%', 'Power Factor stabilized to 0.99 PF', 'Automated ESG carbon reporting']],
];
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] select-none">
  <section class="relative pt-32 sm:pt-40 pb-20 bg-[#0E0A12] text-white overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="/assets/img/media/smart-garment-iot-factory.jpg" alt="DASA TECH Production Case Studies" class="w-full h-full object-cover opacity-40" />
      <div class="absolute inset-0 bg-gradient-to-t from-[#0E0A12] via-[#0E0A12]/70 to-[#0E0A12]/40"></div>
    </div>
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10 space-y-6">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('layers', 'w-3.5 h-3.5 text-amber-400') ?>
        <span>CASE STUDIES &amp; DEPLOYMENTS</span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl text-white tracking-tight max-w-4xl leading-tight">
        Proven Systems Running in <span class="text-color-shift">Production</span>
      </h1>
      <p class="text-slate-300 text-base sm:text-xl max-w-2xl leading-relaxed">
        Real-world enterprise architectures deployed across healthcare networks, heavy manufacturing, automotive foundries, and commercial campuses.
      </p>
    </div>
  </section>

  <section class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-20 space-y-8">
    <?php foreach ($PROJECTS as $p): ?>
      <div class="p-7 sm:p-10 rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-md hover:shadow-xl transition-all grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-4 space-y-4">
          <div class="flex items-center gap-3">
            <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 font-mono text-xs font-bold">CASE <?= $p['num'] ?></span>
            <span class="text-xs font-mono text-slate-500"><?= htmlspecialchars($p['category']) ?></span>
          </div>
          <h2 class="font-display font-black text-2xl text-[#141017]"><?= htmlspecialchars($p['title']) ?></h2>
          <div class="text-xs font-mono text-slate-500 font-semibold"><?= htmlspecialchars($p['client']) ?></div>
          <div class="grid grid-cols-2 gap-3 pt-2">
            <div class="p-3 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8]">
              <div class="font-display font-black text-sm text-amber-700"><?= htmlspecialchars($p['stat']) ?></div>
            </div>
            <div class="p-3 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8]">
              <div class="font-display font-black text-sm text-emerald-700"><?= htmlspecialchars($p['metric']) ?></div>
            </div>
          </div>
        </div>

        <div class="lg:col-span-8 space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] space-y-1">
              <div class="text-[11px] font-mono font-bold text-rose-700 uppercase">Challenge</div>
              <p class="text-xs sm:text-sm text-slate-700 leading-relaxed"><?= htmlspecialchars($p['problem']) ?></p>
            </div>
            <div class="p-4 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] space-y-1">
              <div class="text-[11px] font-mono font-bold text-amber-800 uppercase">DASA Architecture</div>
              <p class="text-xs sm:text-sm text-slate-700 leading-relaxed"><?= htmlspecialchars($p['solution']) ?></p>
            </div>
          </div>
          <div class="flex flex-wrap gap-2.5 pt-1">
            <?php foreach ($p['results'] as $res): ?>
              <span class="inline-flex items-center gap-1.5 text-xs font-mono font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">
                <?= icon('check-circle-2', 'w-3.5 h-3.5 text-emerald-600') ?>
                <span><?= htmlspecialchars($res) ?></span>
              </span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </section>

  <?php include __DIR__ . '/../partials/cta.php'; ?>
</div>
<?php include __DIR__ . '/../../layouts/footer.php'; ?>
