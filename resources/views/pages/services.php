<?php
require_once __DIR__ . '/../../../app/data/services/catalog.php';

$pageTitle = 'Enterprise Software Services, Custom ERP, Web, Mobile, IoT & Digital Marketing | DASA TECH';
$pageDescription = 'Explore DASA TECH engineering services in Erode, Tamil Nadu: Custom Software, ERP Development, Website & Mobile Apps, E-Commerce, Industrial IoT, Smart Home Automation, AI, and Digital Marketing.';
$canonicalPath = '/services';

$SERVICE_ORDER = [
    'software-development',
    'custom-erp',
    'website-development',
    'web-mobile',
    'ecommerce-development',
    'iot-solutions',
    'home-automation',
    'digital-marketing',
    'ai-solutions',
    'crm-solutions',
    'business-automation',
];

include __DIR__ . '/../../layouts/header.php';
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017]">

  <!-- HERO -->
  <section class="relative pt-32 sm:pt-40 pb-20 sm:pb-24 bg-[#0E0A12] text-white overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="/assets/img/services/business-automation.jpg" alt="DASA TECH Enterprise Engineering Services" class="w-full h-full object-cover opacity-40" />
      <div class="absolute inset-0 bg-gradient-to-t from-[#0E0A12] via-[#0E0A12]/70 to-[#0E0A12]/40"></div>
    </div>
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 relative z-10 space-y-6">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('sparkles', 'w-3.5 h-3.5 text-amber-400') ?>
        <span>BUILD • AUTOMATE • GROW</span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl lg:text-7xl text-white tracking-tight leading-[1.08] max-w-4xl">
        Full-Stack Technology <span class="text-color-shift">Built Around Your Business</span>
      </h1>
      <p class="text-slate-300 text-base sm:text-xl max-w-3xl leading-relaxed">
        Inspect detailed system architectures, layer-by-layer blueprints, categorized deliverables, and implementation workflows across every service DASA TECH delivers.
      </p>
      <div class="flex flex-wrap gap-3 pt-2">
        <a href="#services-directory" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-amber-500 text-[#120D16] font-display font-bold text-sm hover:bg-amber-400 transition-colors">
          <span>Browse All 11 Services</span>
          <?= icon('arrow-right', 'w-4 h-4') ?>
        </a>
        <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/10 border border-white/20 text-white font-mono font-bold text-sm hover:bg-white/20 transition-colors">
          <?= icon('phone', 'w-4 h-4 text-amber-300') ?>
          <span>+91 76399 30148</span>
        </a>
      </div>
    </div>
  </section>

  <!-- SERVICES GRID -->
  <section id="services-directory" class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-24 space-y-12">
    <div class="max-w-3xl space-y-2">
      <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">COMPLETE SERVICE CATALOG</span>
      <h2 class="font-display font-black text-3xl sm:text-5xl text-[#141017]">Explore Architectures &amp; Deliverables</h2>
      <p class="text-slate-600 text-base sm:text-lg">Select any service below to inspect its dedicated architecture diagram, tech stack, security model, and tangible deliverables.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
      <?php foreach ($SERVICE_ORDER as $sId): ?>
        <?php if (!isset($SERVICES_CATALOG[$sId])) continue; $srv = $SERVICES_CATALOG[$sId]; ?>
        <a href="/services/<?= htmlspecialchars($srv['id']) ?>" class="group rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-sm hover:shadow-2xl transition-all duration-300 overflow-hidden flex flex-col">
          <div class="relative h-52 overflow-hidden bg-[#120D16]">
            <img src="<?= htmlspecialchars($srv['img']) ?>" alt="<?= htmlspecialchars($srv['img_alt'] ?? $srv['title']) ?>" loading="lazy" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500" />
            <div class="absolute inset-0 bg-gradient-to-t from-[#120D16]/80 via-transparent to-transparent"></div>
            <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-[#120D16]/85 border border-white/20 text-amber-300 text-[10px] font-mono font-bold uppercase tracking-wider">
              <?= htmlspecialchars($srv['category']) ?>
            </span>
          </div>
          <div class="p-6 sm:p-7 space-y-4 flex-1 flex flex-col justify-between">
            <div class="space-y-3">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
                  <?= icon($srv['icon'] ?? 'layers', 'w-5 h-5') ?>
                </div>
                <h3 class="font-display font-black text-xl text-[#141017] group-hover:text-amber-700 transition-colors">
                  <?= htmlspecialchars($srv['title']) ?>
                </h3>
              </div>
              <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($srv['headline']) ?></p>
            </div>

            <div class="space-y-3 pt-2">
              <div class="flex flex-wrap gap-1.5">
                <?php $tags = array_slice($srv['tech_stack'] ?? [], 0, 2); ?>
                <?php foreach ($tags as $cat => $items): ?>
                  <?php foreach (array_slice($items, 0, 2) as $t): ?>
                    <span class="text-[10px] font-mono font-bold text-amber-900 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200/80"><?= htmlspecialchars($t) ?></span>
                  <?php endforeach; ?>
                <?php endforeach; ?>
              </div>
              <div class="flex items-center gap-2 text-xs font-display font-bold text-amber-700 group-hover:text-amber-900 pt-1">
                <span>Explore Architecture &amp; Deliverables</span>
                <?= icon('arrow-right', 'w-4 h-4 group-hover:translate-x-1 transition-transform') ?>
              </div>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <?php include __DIR__ . '/../partials/cta.php'; ?>
</div>
<?php include __DIR__ . '/../../layouts/footer.php'; ?>
