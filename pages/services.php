<?php
$pageTitle = 'Enterprise Software Services, Custom ERP, AI & IoT | DASA TECH';
$pageDescription = 'Explore DASA TECH engineering services: Custom ERP Development, AI & Computer Vision, Industrial IoT & SCADA, Web & Mobile Apps, Cloud & DevOps, CRM, and Digital Marketing.';
$canonicalPath = '/services';

include __DIR__ . '/../includes/header.php';

$SERVICES = [
    ['id' => 'custom-erp', 'icon' => 'database', 'category' => 'ENTERPRISE PLATFORMS', 'title' => 'Custom ERP Development', 'desc' => 'Modular, offline-resilient enterprise resource planning systems for manufacturing, healthcare, textiles, retail, and education — with zero per-seat licensing fees.', 'tags' => ['PostgreSQL Ledger', 'Multi-Branch Sync', 'GST & E-Invoicing', 'Role-Based RBAC'], 'img' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/custom-erp'],
    ['id' => 'ai-solutions', 'icon' => 'cpu', 'category' => 'ARTIFICIAL INTELLIGENCE', 'title' => 'AI & Computer Vision', 'desc' => '60 FPS optical defect inspection, 512D facial recognition pipelines, custom LLM RAG agents, and TensorRT edge inference systems.', 'tags' => ['YOLOv8 / PyTorch', 'TensorRT Edge', 'RAG Pipelines', 'Optical QC'], 'img' => '/images/ai-computer-vision.jpg', 'link' => '/services/ai-solutions'],
    ['id' => 'iot-solutions', 'icon' => 'radio', 'category' => 'INDUSTRIAL AUTOMATION', 'title' => 'Industrial IoT & SCADA', 'desc' => 'Touchless NFC factory job tracking, Siemens PLC / Modbus TCP telemetry, LoRaWAN agriculture automation, and real-time OEE machine monitoring.', 'tags' => ['Modbus / OPC UA', 'NFC Workstations', 'LoRaWAN Mesh', 'OEE Dashboards'], 'img' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/iot-solutions'],
    ['id' => 'web-mobile', 'icon' => 'smartphone', 'category' => 'APPLICATIONS', 'title' => 'Web & Mobile App Development', 'desc' => 'High-concurrency web applications, headless e-commerce storefronts, and native iOS/Android Flutter apps engineered for speed.', 'tags' => ['React / Next.js', 'Flutter Mobile', 'Offline IndexedDB', 'REST & WebSockets'], 'img' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/web-mobile'],
    ['id' => 'crm-solutions', 'icon' => 'users', 'category' => 'SALES & OPERATIONS', 'title' => 'CRM & Pipeline Automation', 'desc' => 'Visual Kanban deal tracking, automated Signal & web lead ingestion, quotation versioning, and real-time sales analytics.', 'tags' => ['Kanban Pipelines', 'Lead Scoring', 'Automated Quotes', 'Client Portals'], 'img' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/crm-solutions'],
    ['id' => 'software-development', 'icon' => 'server', 'category' => 'CLOUD & DEVOPS', 'title' => 'Cloud Architecture & DevOps', 'desc' => 'Zero-downtime Nginx/Docker deployments, automated encrypted backups, high-availability clusters, and 24/7 telemetry monitoring.', 'tags' => ['Docker & Linux', 'Automated Backups', 'SSL & mTLS', '99.98% Uptime'], 'img' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/software-development'],
    ['id' => 'business-automation', 'icon' => 'zap', 'category' => 'WORKFLOWS', 'title' => 'Business Process Automation', 'desc' => 'Eliminate manual spreadsheets with automated PDF generation, OCR invoice parsing, webhook orchestrators, and scheduled reports.', 'tags' => ['OCR Parsers', 'PDF Generators', 'Webhook Buses', 'Scheduled Jobs'], 'img' => 'https://images.unsplash.com/photo-1518432031352-d6fc5c10da5a?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/business-automation'],
    ['id' => 'digital-marketing', 'icon' => 'trending-up', 'category' => 'GROWTH & SEO', 'title' => 'Digital Marketing & Technical SEO', 'desc' => 'Data-driven technical SEO, brand video production, poster design, and high-converting search & social campaigns.', 'tags' => ['Technical SEO', 'Video Production', 'Brand Posters', 'Performance Ads'], 'img' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=90', 'link' => '/services/digital-marketing'],
];
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] select-none">

  <!-- HERO -->
  <section class="relative pt-32 sm:pt-40 pb-20 sm:pb-28 bg-[#0E0A12] text-white overflow-hidden">
    <div class="absolute inset-0 z-0 opacity-35">
      <img src="/service-pg.png" alt="DASA TECH Services" class="w-full h-full object-cover" />
      <div class="absolute inset-0 bg-gradient-to-t from-[#0E0A12] via-[#0E0A12]/70 to-[#0E0A12]/40"></div>
    </div>
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10 space-y-6">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('sparkles', 'w-3.5 h-3.5 text-amber-400') ?>
        <span>ENGINEERING SERVICES &amp; SOLUTIONS</span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl lg:text-7xl text-white tracking-tight leading-[1.08] max-w-4xl">
        Full-Stack Technology <span class="text-color-shift">Built Around Your Business</span>
      </h1>
      <p class="text-slate-300 text-base sm:text-xl max-w-2xl leading-relaxed">
        From custom enterprise ERPs and AI computer vision to industrial IoT telemetry and growth marketing — engineered with precision in Erode, Tamil Nadu.
      </p>
    </div>
  </section>

  <!-- SERVICES GRID -->
  <section class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-20 space-y-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <?php foreach ($SERVICES as $srv): ?>
        <a href="<?= htmlspecialchars($srv['link']) ?>" class="group rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden flex flex-col">
          <div class="relative h-56 overflow-hidden bg-[#120D16]">
            <img src="<?= htmlspecialchars($srv['img']) ?>" alt="<?= htmlspecialchars($srv['title']) ?>" loading="lazy" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500" />
            <div class="absolute inset-0 bg-gradient-to-t from-[#120D16]/80 via-transparent to-transparent"></div>
            <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-[#120D16]/85 border border-white/20 text-amber-300 text-[10px] font-mono font-bold uppercase tracking-wider">
              <?= htmlspecialchars($srv['category']) ?>
            </span>
          </div>
          <div class="p-7 sm:p-8 space-y-4 flex-1 flex flex-col justify-between">
            <div class="space-y-3">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
                  <?= icon($srv['icon'], 'w-5 h-5') ?>
                </div>
                <h2 class="font-display font-black text-2xl text-[#141017] group-hover:text-amber-700 transition-colors">
                  <?= htmlspecialchars($srv['title']) ?>
                </h2>
              </div>
              <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($srv['desc']) ?></p>
            </div>
            <div class="space-y-4 pt-2">
              <div class="flex flex-wrap gap-1.5">
                <?php foreach ($srv['tags'] as $tag): ?>
                  <span class="text-[10px] font-mono font-bold text-amber-900 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200/80"><?= htmlspecialchars($tag) ?></span>
                <?php endforeach; ?>
              </div>
              <div class="flex items-center gap-2 text-xs font-display font-bold text-amber-700 group-hover:text-amber-900">
                <span>Explore Architecture &amp; Deliverables</span>
                <?= icon('arrow-right', 'w-4 h-4 group-hover:translate-x-1 transition-transform') ?>
              </div>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <?php include __DIR__ . '/../includes/sections/cta.php'; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
