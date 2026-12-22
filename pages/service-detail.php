<?php
require_once __DIR__ . '/../includes/services/catalog.php';

$serviceId = $serviceId ?? 'custom-erp';
$srv = $SERVICES_CATALOG[$serviceId] ?? $SERVICES_CATALOG['custom-erp'];

$pageTitle = $srv['seo_title'] ?? ($srv['title'] . ' | DASA TECH Software Solutions');
$pageDescription = $srv['seo_desc'] ?? $srv['intro'];
$pageKeywords = $srv['seo_keywords'] ?? ($srv['title'] . ', DASA TECH, Erode, Tamil Nadu');
$canonicalPath = '/services/' . $srv['id'];
$ogImage = 'https://dasatech.in' . ($srv['img'] ?? '/assets/img/services/software-development.jpg');

// Structured Data: BreadcrumbList + Service + WebPage
$schemaJson = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://dasatech.in/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => 'https://dasatech.in/services'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $srv['title'], 'item' => 'https://dasatech.in' . $canonicalPath],
            ],
        ],
        [
            '@type' => 'Service',
            'name' => $srv['title'],
            'serviceType' => $srv['category'],
            'description' => $srv['seo_desc'] ?? $srv['intro'],
            'provider' => [
                '@type' => 'Organization',
                'name' => 'DASA TECH Software Solutions',
                'url' => 'https://dasatech.in',
                'telephone' => '+91-76399-30148',
            ],
            'areaServed' => [
                '@type' => 'State',
                'name' => 'Tamil Nadu, India',
            ],
        ],
        [
            '@type' => 'WebPage',
            'name' => $pageTitle,
            'url' => 'https://dasatech.in' . $canonicalPath,
            'description' => $pageDescription,
        ],
    ],
];

$faqSchema = [];
foreach ($srv['faqs'] ?? [] as $fq) {
    $faqSchema[] = ['q' => $fq['q'], 'a' => $fq['a']];
}

$waPrefill = rawurlencode("Hello DASA TECH, I am interested in your {$srv['title']} services. I would like to discuss my requirements.");
$defaultService = $srv['title'];

include __DIR__ . '/../includes/header.php';
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] pt-16 sm:pt-20">

  <!-- 1. Breadcrumb Navigation -->
  <nav aria-label="Breadcrumb" class="border-b border-[#EFE6D8] bg-white">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-3.5 flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
      <ol class="flex flex-wrap items-center gap-2 text-slate-500">
        <li><a href="/" class="hover:text-amber-700 font-semibold">Home</a></li>
        <li aria-hidden="true">/</li>
        <li><a href="/services" class="hover:text-amber-700 font-semibold">Services</a></li>
        <li aria-hidden="true">/</li>
        <li class="text-[#141017] font-bold" aria-current="page"><?= htmlspecialchars($srv['title']) ?></li>
      </ol>
      <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 font-bold text-[11px] uppercase tracking-wider">
        <?= htmlspecialchars($srv['category']) ?>
      </span>
    </div>
  </nav>

  <!-- 2. Premium Hero Section -->
  <section class="relative bg-[#0E0A12] text-white overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-14 sm:py-20 lg:py-24">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <div class="lg:col-span-7 space-y-6">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
            <?= icon($srv['icon'] ?? 'sparkles', 'w-3.5 h-3.5 text-amber-400') ?>
            <span><?= htmlspecialchars($srv['category']) ?></span>
          </div>

          <h1 class="font-display font-black text-3xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.1]">
            <?= htmlspecialchars($srv['title']) ?>
          </h1>

          <p class="text-amber-300 text-lg sm:text-2xl font-display font-bold leading-snug">
            <?= htmlspecialchars($srv['headline']) ?>
          </p>

          <p class="text-slate-300 text-base sm:text-lg leading-relaxed max-w-2xl">
            <?= htmlspecialchars($srv['intro']) ?>
          </p>

          <div class="flex flex-wrap items-center gap-3.5 pt-2">
            <a href="#service-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shadow-xl hover:scale-[1.02] transition-transform">
              <span>Discuss Your Project</span>
              <?= icon('arrow-right', 'w-4 h-4') ?>
            </a>
            <a href="#explore-architecture" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/10 border border-white/20 text-white font-display font-bold text-sm hover:bg-white/20 transition-colors">
              <?= icon('layers', 'w-4 h-4 text-amber-300') ?>
              <span>Explore Architecture</span>
            </a>
            <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full bg-white/[0.06] border border-amber-400/30 text-amber-300 font-mono font-bold text-xs sm:text-sm hover:bg-amber-500/20 transition-colors">
              <?= icon('phone', 'w-4 h-4') ?>
              <span>+91 76399 30148</span>
            </a>
          </div>

          <div class="flex flex-wrap items-center gap-4 pt-2 text-xs text-slate-400 font-mono">
            <a href="https://wa.me/917639930148?text=<?= $waPrefill ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-[#25D366] hover:underline font-bold">
              <?= whatsapp_icon('w-4 h-4') ?>
              <span>WhatsApp Quick Consultation</span>
            </a>
            <span aria-hidden="true">•</span>
            <a href="#deliverables" class="hover:text-amber-300 underline decoration-white/20">View Tangible Deliverables</a>
          </div>
        </div>

        <div class="lg:col-span-5">
          <div class="relative rounded-3xl overflow-hidden border border-white/15 shadow-2xl bg-[#1A1423] aspect-[4/3]">
            <img
              src="<?= htmlspecialchars($srv['img']) ?>"
              alt="<?= htmlspecialchars($srv['img_alt'] ?? $srv['title']) ?>"
              class="w-full h-full object-cover"
              loading="eager"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-[#0E0A12]/80 via-transparent to-transparent"></div>
            <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between gap-3 rounded-2xl bg-[#120D16]/90 backdrop-blur-md border border-white/10 px-4 py-3 text-xs">
              <span class="font-mono font-bold text-amber-300 uppercase tracking-wider">Erode, Tamil Nadu</span>
              <span class="text-slate-300 font-semibold">Custom Architecture</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. Customer Problems vs Our Solution -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
      <div class="lg:col-span-6 rounded-3xl bg-white border border-rose-200/80 p-7 sm:p-9 shadow-sm space-y-5">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-mono font-bold uppercase tracking-wider">
          <span>COMMON BUSINESS CHALLENGES</span>
        </div>
        <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Problems We Solve</h2>
        <ul class="space-y-4">
          <?php foreach ($srv['problems'] ?? [] as $prob): ?>
            <li class="flex items-start gap-3 text-sm sm:text-base text-slate-700 leading-relaxed">
              <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center shrink-0 mt-0.5 text-xs font-bold">!</span>
              <span><?= htmlspecialchars($prob) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="lg:col-span-6 rounded-3xl bg-[#141017] text-white border border-amber-500/25 p-7 sm:p-9 shadow-xl space-y-5">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-[11px] font-mono font-bold uppercase tracking-wider">
          <span>DASA TECH ENGINEERING APPROACH</span>
        </div>
        <h2 class="font-display font-black text-2xl sm:text-3xl text-white">Our Solution</h2>
        <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
          <?= htmlspecialchars($srv['solution'] ?? '') ?>
        </p>
        <div class="pt-2">
          <a href="#service-enquiry" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-amber-500 text-[#120D16] font-display font-bold text-xs hover:bg-amber-400 transition-colors">
            <span>Request a Consultation</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Detailed Features & Capabilities -->
  <section class="bg-white border-y border-[#EFE6D8] py-16 sm:py-20">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-10">
      <div class="max-w-3xl space-y-2">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">CORE CAPABILITIES</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Key Features &amp; Scope</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($srv['features'] ?? [] as $fIdx => $feat): ?>
          <div class="rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] hover:border-amber-400 p-6 flex items-start gap-4 transition-colors">
            <div class="w-9 h-9 rounded-xl bg-white border border-[#E5DCCD] text-amber-700 font-mono text-xs font-bold flex items-center justify-center shrink-0">
              0<?= $fIdx + 1 ?>
            </div>
            <p class="text-sm sm:text-base font-medium text-[#141017] leading-relaxed"><?= htmlspecialchars($feat) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 5. How It Works / Implementation Workflow -->
  <?php if (!empty($srv['how_it_works'])): ?>
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 space-y-10">
    <div class="max-w-3xl space-y-2">
      <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">IMPLEMENTATION WORKFLOW</span>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">How DASA TECH Delivers It</h2>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <?php foreach ($srv['how_it_works'] as $hw): ?>
        <div class="rounded-2xl bg-white border border-[#EFE6D8] p-6 shadow-sm space-y-3">
          <div class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-amber-50 border border-amber-200 font-mono text-xs font-bold text-amber-800">
            STEP <?= htmlspecialchars($hw['step']) ?>
          </div>
          <h3 class="font-display font-black text-lg text-[#141017]"><?= htmlspecialchars($hw['title']) ?></h3>
          <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($hw['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 6. Explore Architecture (Visual Diagram, Layers, Tech Stack, Security & Scalability) -->
  <?php include __DIR__ . '/../includes/services/architecture-diagram.php'; ?>

  <!-- 7. Tangible Deliverables -->
  <?php include __DIR__ . '/../includes/services/deliverables-grid.php'; ?>

  <!-- 8. Industry Applications & Business Benefits -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
      <div class="lg:col-span-6 rounded-3xl bg-white border border-[#EFE6D8] p-7 sm:p-9 space-y-5">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">WHO NEEDS THIS</span>
        <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Industry Applications</h2>
        <div class="flex flex-wrap gap-2.5">
          <?php foreach ($srv['industries'] ?? [] as $ind): ?>
            <span class="px-4 py-2 rounded-xl bg-[#FAF7F2] border border-[#E5DCCD] text-sm font-semibold text-[#141017]">
              <?= htmlspecialchars($ind) ?>
            </span>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="lg:col-span-6 rounded-3xl bg-white border border-[#EFE6D8] p-7 sm:p-9 space-y-5">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-emerald-700">MEASURABLE IMPACT</span>
        <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Business Benefits</h2>
        <ul class="space-y-3">
          <?php foreach ($srv['benefits'] ?? [] as $ben): ?>
            <li class="flex items-start gap-2.5 text-sm sm:text-base text-slate-700">
              <span class="text-emerald-600 mt-0.5 shrink-0"><?= icon('check-circle', 'w-5 h-5') ?></span>
              <span><?= htmlspecialchars($ben) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <!-- 9. Related Services -->
  <?php if (!empty($srv['related'])): ?>
  <section class="bg-white border-t border-[#EFE6D8] py-16 sm:py-20">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-8">
      <div class="space-y-1">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">COMPLEMENTARY CAPABILITIES</span>
        <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Related Engineering Services</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($srv['related'] as $relId): ?>
          <?php if (!isset($SERVICES_CATALOG[$relId])) continue; $rel = $SERVICES_CATALOG[$relId]; ?>
          <a href="/services/<?= htmlspecialchars($rel['id']) ?>" class="group rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] hover:border-amber-400 p-6 flex flex-col justify-between gap-4 transition-all">
            <div class="space-y-2">
              <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-amber-700"><?= htmlspecialchars($rel['category']) ?></span>
              <h3 class="font-display font-black text-xl text-[#141017] group-hover:text-amber-700 transition-colors"><?= htmlspecialchars($rel['title']) ?></h3>
              <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($rel['headline']) ?></p>
            </div>
            <div class="flex items-center gap-1.5 text-xs font-display font-bold text-amber-700">
              <span>Explore Architecture</span>
              <?= icon('arrow-right', 'w-4 h-4 group-hover:translate-x-1 transition-transform') ?>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 10. Expandable FAQs -->
  <?php if (!empty($srv['faqs'])): ?>
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 space-y-8">
    <div class="max-w-3xl space-y-2">
      <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">COMMON QUESTIONS</span>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Frequently Asked Questions</h2>
    </div>
    <div class="grid grid-cols-1 gap-4 max-w-4xl">
      <?php foreach ($srv['faqs'] as $fq): ?>
        <details class="group rounded-2xl bg-white border border-[#EFE6D8] open:border-amber-400 p-5 sm:p-6 shadow-sm">
          <summary class="flex items-center justify-between gap-4 cursor-pointer list-none font-display font-bold text-base sm:text-lg text-[#141017]">
            <span><?= htmlspecialchars($fq['q']) ?></span>
            <span class="text-amber-600 font-mono text-xl shrink-0">+</span>
          </summary>
          <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed"><?= htmlspecialchars($fq['a']) ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 11. Final Enquiry CTA -->
  <div id="service-enquiry">
    <?php include __DIR__ . '/../includes/sections/cta.php'; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
