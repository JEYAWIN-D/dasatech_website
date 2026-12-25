<?php
$pageTitle = 'Careers at DASA TECH — Join Our Engineering Team in Erode, India';
$pageDescription = 'Explore open software, AI computer vision, embedded IoT, and UI/UX product design roles at DASA TECH in Erode, Tamil Nadu.';
$canonicalPath = '/careers';

include __DIR__ . '/../../layouts/header.php';

$OPEN_POSITIONS = [
    [
        'id' => 'fullstack-engineer',
        'title' => 'Senior Full-Stack Engineer',
        'department' => 'Software Engineering',
        'location' => 'Erode, Tamil Nadu (Hybrid / On-site)',
        'type' => 'Full-time',
        'experience' => '2 - 5 Years',
        'summary' => 'Lead development of modular enterprise ERP architectures, real-time sync engines, and customer-facing web platforms.',
        'responsibilities' => [
            'Architect robust, multi-tenant database schemas in PostgreSQL with offline-first caching.',
            'Build responsive, high-density enterprise dashboards and thermal POS UIs.',
            'Develop high-throughput REST and WebSocket APIs powering pharmacy, school, and factory ERPs.',
        ],
    ],
    [
        'id' => 'ai-computer-vision-engineer',
        'title' => 'AI & Computer Vision Engineer',
        'department' => 'AI & Research Lab',
        'location' => 'Erode, Tamil Nadu (Hybrid / On-site)',
        'type' => 'Full-time',
        'experience' => '1 - 4 Years',
        'summary' => 'Design and deploy real-time optical inspection models, object detection pipelines, and neural edge inference for industrial factory automation.',
        'responsibilities' => [
            'Train, fine-tune, and quantize YOLOv8 and custom CNN/ViT architectures for optical defect detection.',
            'Optimize neural networks for sub-50ms inference on NVIDIA Jetson using TensorRT.',
            'Integrate camera RTSP streams into live browser telemetry HUDs.',
        ],
    ],
    [
        'id' => 'embedded-iot-engineer',
        'title' => 'Embedded Systems & IoT Firmware Engineer',
        'department' => 'Hardware & IoT',
        'location' => 'Erode, Tamil Nadu (On-site Lab)',
        'type' => 'Full-time',
        'experience' => '1 - 3 Years',
        'summary' => 'Develop robust embedded C/C++ firmware, NFC smart station controllers, and wireless sensor telemetry gateways for factory automation.',
        'responsibilities' => [
            'Write modular, low-power firmware for ESP32, STM32, and Nordic microcontrollers in C/C++.',
            'Interface hardware with RS485 Modbus, CAN-bus, SPI, I2C, and NFC reader modules.',
            'Implement encrypted MQTT and mutual TLS (mTLS) over Wi-Fi and NB-IoT.',
        ],
    ],
    [
        'id' => 'product-designer-uiux',
        'title' => 'UI/UX Product Designer & Visual Lead',
        'department' => 'Product & Design',
        'location' => 'Remote / Hybrid (India)',
        'type' => 'Full-time',
        'experience' => '1 - 4 Years',
        'summary' => 'Craft world-class enterprise software interfaces, high-density data tables, mobile applications, and interactive brand experiences.',
        'responsibilities' => [
            'Design intuitive, ergonomic workflows for POS screens, clinic dashboards, and FinOps portals.',
            'Maintain and expand the DASA TECH design token system in Figma.',
            'Collaborate directly with engineers to ensure pixel-perfect CSS and layout parity.',
        ],
    ],
];
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] select-none">
  <section class="relative pt-32 sm:pt-40 pb-20 bg-[#0E0A12] text-white overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="/assets/img/services/software-development.jpg" alt="Careers at DASA TECH" class="w-full h-full object-cover opacity-35" />
      <div class="absolute inset-0 bg-gradient-to-t from-[#0E0A12] via-[#0E0A12]/75 to-[#0E0A12]/45"></div>
    </div>
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10 space-y-6">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('briefcase', 'w-3.5 h-3.5 text-amber-400') ?>
        <span>CAREERS AT DASA TECH</span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl text-white tracking-tight max-w-4xl leading-tight">
        Build Software That Powers <span class="text-color-shift">Real-World Enterprises</span>
      </h1>
      <p class="text-slate-300 text-base sm:text-xl max-w-2xl leading-relaxed">
        Your code runs actual pharmacies, factories, hospitals, and FinOps platforms. Join our engineering lab in Erode, Tamil Nadu.
      </p>
    </div>
  </section>

  <section class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-20 space-y-8">
    <div class="space-y-2">
      <div class="text-xs font-mono font-bold text-amber-800 uppercase tracking-wider">Open Engineering Roles</div>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Current Openings</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <?php foreach ($OPEN_POSITIONS as $pos): ?>
        <div class="p-7 sm:p-8 rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-sm hover:shadow-xl transition-all space-y-5 flex flex-col justify-between">
          <div class="space-y-4">
            <div class="flex flex-wrap items-center gap-2">
              <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-mono font-bold"><?= htmlspecialchars($pos['department']) ?></span>
              <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-mono font-semibold"><?= htmlspecialchars($pos['type']) ?> • <?= htmlspecialchars($pos['experience']) ?></span>
            </div>
            <h3 class="font-display font-black text-2xl text-[#141017]"><?= htmlspecialchars($pos['title']) ?></h3>
            <div class="flex items-center gap-2 text-xs font-mono text-slate-500">
              <?= icon('map-pin', 'w-3.5 h-3.5 text-amber-600') ?>
              <span><?= htmlspecialchars($pos['location']) ?></span>
            </div>
            <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($pos['summary']) ?></p>
            <ul class="space-y-2 pt-1">
              <?php foreach ($pos['responsibilities'] as $resp): ?>
                <li class="flex items-start gap-2 text-xs text-slate-700">
                  <?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0 mt-0.5') ?>
                  <span><?= htmlspecialchars($resp) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="pt-4 border-t border-[#EFE6D8] flex flex-wrap items-center gap-3">
            <a href="/contact" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-xs shadow-md hover:scale-105 transition-transform">
              <span>Apply via Consultation Portal</span>
              <?= icon('arrow-right', 'w-3.5 h-3.5') ?>
            </a>
            <a href="https://signal.me/#u/dasatech.99" target="_blank" rel="noreferrer" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#3A76F0]/10 text-[#3A76F0] border border-[#3A76F0]/30 font-mono text-xs font-bold hover:bg-[#3A76F0] hover:text-white transition">
              <?= signal_icon('w-3.5 h-3.5') ?>
              <span>Signal @dasatech.99</span>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>
<?php include __DIR__ . '/../../layouts/footer.php'; ?>
