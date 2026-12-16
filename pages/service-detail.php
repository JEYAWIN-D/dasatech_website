<?php
$serviceId = $serviceId ?? 'custom-erp';

$SERVICES_DATA = [
    'custom-erp' => [
        'title' => 'Custom ERP Development',
        'category' => 'ENTERPRISE PLATFORMS',
        'headline' => 'Tailor-Made Enterprise Resource Planning with Zero Per-Seat Penalties',
        'desc' => 'We design and deploy modular ERP systems tailored to Indian GST laws, multi-branch inventory, factory BOMs, and offline-first branch synchronization.',
        'highlights' => ['ACID-compliant PostgreSQL financial & inventory ledgers', 'Multi-branch real-time synchronization & offline POS support', 'Automated GST E-Invoicing, E-Way bills & TDS calculations', 'Custom RBAC permissions & executive telemetry dashboards'],
    ],
    'ai-solutions' => [
        'title' => 'AI & Computer Vision Engineering',
        'category' => 'ARTIFICIAL INTELLIGENCE',
        'headline' => 'Sub-40ms Optical Defect Detection, 512D Face AI & Enterprise LLMs',
        'desc' => 'From high-speed factory quality inspection cameras to custom RAG knowledge assistants, we build deterministic AI pipelines that run on edge or cloud.',
        'highlights' => ['60 FPS TensorRT & YOLOv8 optical defect inspection', '512D facial recognition pipelines for SnapFlow Studio', 'Private RAG LLM agents over company ERP & SOP documents', 'NVIDIA Jetson edge acceleration with zero cloud latency'],
    ],
    'iot-solutions' => [
        'title' => 'Industrial IoT & Automation Telemetry',
        'category' => 'INDUSTRIAL AUTOMATION',
        'headline' => 'Touchless NFC Factory Workflows, PLC SCADA & LoRaWAN Telemetry',
        'desc' => 'Connect physical factory machinery, textile looms, agricultural pumps, and cold-storage compressors directly to live cloud dashboards.',
        'highlights' => ['Touchless NFC workstation tracking from order to dispatch', 'Siemens S7-1500 PLC, OPC UA & RS485 Modbus TCP gateways', 'LoRaWAN 5km agricultural irrigation & solar VFD automation', 'Mutual TLS (mTLS) hardware-rooted edge telemetry security'],
    ],
    'web-mobile' => [
        'title' => 'Web & Mobile App Development',
        'category' => 'APPLICATION ARCHITECTURE',
        'headline' => 'High-Concurrency Web Platforms & Native Flutter Mobile Apps',
        'desc' => 'Responsive enterprise web portals, headless e-commerce engines, and cross-platform Android/iOS mobile applications engineered for speed.',
        'highlights' => ['Modern web architectures with sub-second page transitions', 'Flutter & React Native mobile apps with offline SQLite sync', 'Barcode, QR, NFC, and Bluetooth thermal printer SDK integration', 'Role-based customer, staff, and executive mobile portals'],
    ],
    'crm-solutions' => [
        'title' => 'CRM & Sales Pipeline Automation',
        'category' => 'CUSTOMER RELATIONSHIP',
        'headline' => 'Visual Deal Pipelines, Signal Lead Ingestion & Quotation Versioning',
        'desc' => 'Convert leads faster with automated quotation revisions, multi-channel follow-ups, and real-time conversion analytics.',
        'highlights' => ['Interactive Kanban deal stages from lead to closed won', 'Automated Signal & web consultation brief ingestion', 'Itemized quotation versioning with 1-click project conversion', 'Customer health radar & renewal reminder automation'],
    ],
    'software-development' => [
        'title' => 'Cloud Architecture & DevOps',
        'category' => 'INFRASTRUCTURE & SCALE',
        'headline' => 'Zero-Downtime Linux/Docker Infrastructure & 24/7 Observability',
        'desc' => 'Hardened production servers, automated encrypted database backups, Nginx SSL reverse proxies, and CI/CD deployment pipelines.',
        'highlights' => ['Dockerized microservices & Nginx TLS 1.3 hardening', 'Automated daily PostgreSQL backups & point-in-time recovery', '99.98% production SLA with real-time uptime alerting', 'Zero-downtime rolling deployments & edge CDN caching'],
    ],
    'business-automation' => [
        'title' => 'Business Process Automation',
        'category' => 'WORKFLOW & PROCESS',
        'headline' => 'Eliminate Manual Spreadsheets with Automated PDF & OCR Pipelines',
        'desc' => 'Automate bank statement parsing, milestone invoice generation, WhatsApp/Signal alerts, and cross-system webhook orchestration.',
        'highlights' => ['Bank statement & supplier bill OCR extraction', 'Automated vector PDF receipts, certificates & GST invoices', 'Scheduled daily executive P&L and stock alert digests', 'API bridges connecting legacy accounting to modern web apps'],
    ],
    'digital-marketing' => [
        'title' => 'Digital Marketing & Technical SEO',
        'category' => 'GROWTH & MEDIA',
        'headline' => 'Technical SEO, Brand Video Production & High-Intent Lead Generation',
        'desc' => 'Dominate Google search across Erode, Coimbatore, Tirupur, and South India with technical schema SEO, studio video production, and targeted campaigns.',
        'highlights' => ['Technical Core Web Vitals, JSON-LD schema & local SEO', 'Commercial brand video shooting, editing & motion graphics', 'High-converting social media posters & product creatives', 'ROI-tracked Google & Meta performance ad campaigns'],
    ],
];

$srv = $SERVICES_DATA[$serviceId] ?? $SERVICES_DATA['custom-erp'];
$pageTitle = $srv['title'] . ' | DASA TECH Software Solutions';
$pageDescription = $srv['desc'];
$canonicalPath = '/services/' . $serviceId;

include __DIR__ . '/../includes/header.php';
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] select-none pt-16 sm:pt-20">
  <section class="border-b border-[#EFE6D8] bg-white">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-4 flex items-center justify-between text-xs font-mono">
      <a href="/services" class="text-slate-500 hover:text-amber-700 font-bold flex items-center gap-1">
        <?= icon('arrow-left', 'w-3.5 h-3.5') ?>
        <span>Back to All Services</span>
      </a>
      <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 font-bold"><?= htmlspecialchars($srv['category']) ?></span>
    </div>
  </section>

  <section class="bg-[#0E0A12] text-white py-20 sm:py-28">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 space-y-6">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('sparkles', 'w-3.5 h-3.5 text-amber-400') ?>
        <span><?= htmlspecialchars($srv['category']) ?></span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl text-white tracking-tight max-w-4xl leading-tight">
        <?= htmlspecialchars($srv['title']) ?>
      </h1>
      <p class="text-amber-300 text-lg sm:text-2xl font-display font-bold max-w-3xl"><?= htmlspecialchars($srv['headline']) ?></p>
      <p class="text-slate-300 text-base sm:text-lg max-w-3xl leading-relaxed"><?= htmlspecialchars($srv['desc']) ?></p>
      <div class="pt-4">
        <a href="/contact" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shadow-xl hover:scale-105 transition-transform">
          <span>Schedule Architecture Discovery</span>
          <?= icon('arrow-right', 'w-4 h-4') ?>
        </a>
      </div>
    </div>
  </section>

  <section class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-20 space-y-10">
    <h2 class="font-display font-black text-3xl text-[#141017]">Core Deliverables &amp; Architecture</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <?php foreach ($srv['highlights'] as $idx => $h): ?>
        <div class="p-7 rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-sm flex items-start gap-4">
          <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 font-mono font-bold flex items-center justify-center shrink-0">0<?= $idx + 1 ?></div>
          <p class="text-base font-medium text-slate-700 leading-relaxed"><?= htmlspecialchars($h) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <?php include __DIR__ . '/../includes/sections/cta.php'; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
