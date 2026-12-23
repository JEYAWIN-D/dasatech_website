<?php
/**
 * Complete 13-Section Enterprise Product Landing Page Renderer
 * Expects $prod (from includes/products/catalog.php) and $PRODUCTS_DETAIL_CATALOG.
 */
$isAutomation = strpos($productId, '-automation') !== false;
$AUTOMATION_SLUGS = [
    'home-automation' => 'Home Automation',
    'hospital-automation' => 'Hospital Automation',
    'office-automation' => 'Office Automation',
    'hotel-automation' => 'Hotel Automation (GRMS)',
    'industrial-automation' => 'Industrial Automation',
    'agri-automation' => 'Agri Automation',
    'cold-storage-automation' => 'Cold Storage Automation',
];
$waProdText = rawurlencode("Hello DASA TECH, I would like to request a product demo / custom quote for {$prod['name']}. Please contact me.");
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] pt-16 sm:pt-20" data-product-view="<?= htmlspecialchars($prod['id']) ?>">

  <!-- Breadcrumb & Optional Automation Sector Switcher -->
  <section class="border-b border-[#EFE6D8] bg-white <?= $isAutomation ? 'sticky top-16 sm:top-20 z-40 shadow-xs' : '' ?>">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-3.5 space-y-3">
      <div class="flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
        <ol class="flex flex-wrap items-center gap-2 text-slate-500">
          <li><a href="/" class="hover:text-amber-700 font-semibold">Home</a></li>
          <li aria-hidden="true">/</li>
          <li><a href="/products" class="hover:text-amber-700 font-semibold">Products</a></li>
          <li aria-hidden="true">/</li>
          <li class="text-[#141017] font-bold" aria-current="page"><?= htmlspecialchars($prod['name']) ?></li>
        </ol>
        <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 font-bold text-[11px]">
          <?= htmlspecialchars($prod['status'] ?? $prod['category']) ?>
        </span>
      </div>
      <?php if ($isAutomation): ?>
      <div class="flex items-center gap-2 overflow-x-auto pb-1">
        <?php foreach ($AUTOMATION_SLUGS as $slug => $label): $isCurr = ($slug === $productId); ?>
          <a href="/products/<?= htmlspecialchars($slug) ?>" class="px-4 py-2 rounded-xl text-xs font-mono font-bold shrink-0 border transition-all <?= $isCurr ? 'bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white border-amber-400 shadow-md' : 'bg-[#FAF7F2] text-slate-600 border-[#EFE6D8] hover:border-amber-300 hover:text-black' ?>">
            <?= htmlspecialchars($label) ?>
          </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- 1. Product Hero -->
  <section class="bg-[#0E0A12] text-white py-14 sm:py-20 border-b border-amber-500/20">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
          <?= icon('layers', 'w-3.5 h-3.5 text-amber-400') ?>
          <span><?= htmlspecialchars($prod['category']) ?></span>
        </div>
        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.08]">
          <?= htmlspecialchars($prod['name']) ?>
        </h1>
        <p class="text-amber-300 text-lg sm:text-2xl font-display font-bold leading-snug">
          <?= htmlspecialchars($prod['tagline']) ?>
        </p>
        <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
          <?= htmlspecialchars($prod['intro']) ?>
        </p>
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="#product-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shadow-xl">
            <span>Request a Demo</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a href="#product-modules" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/10 border border-white/20 text-white font-display font-bold text-sm hover:bg-white/20">
            <span>Discuss Customization</span>
          </a>
          <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full bg-white/5 border border-amber-400/30 text-amber-300 font-mono font-bold text-sm">
            <?= icon('phone', 'w-4 h-4') ?>
            <span>+91 76399 30148</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-6">
        <div class="rounded-3xl overflow-hidden border border-white/15 shadow-2xl bg-[#1A1423] aspect-[4/3]">
          <img src="<?= htmlspecialchars($prod['img']) ?>" alt="<?= htmlspecialchars($prod['img_alt'] ?? $prod['name']) ?>" loading="eager" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Business Challenges & 3. Product Overview -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-6 rounded-3xl bg-white border border-rose-200/80 p-7 sm:p-9 shadow-sm space-y-5">
      <span class="font-mono text-xs font-bold uppercase tracking-widest text-rose-700">INDUSTRY PAIN POINTS</span>
      <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Business Challenges Solved</h2>
      <ul class="space-y-3.5">
        <?php foreach ($prod['challenges'] ?? [] as $ch): ?>
          <li class="flex items-start gap-3 text-sm sm:text-base text-slate-700 leading-relaxed">
            <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-700 font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">!</span>
            <span><?= htmlspecialchars($ch) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="lg:col-span-6 rounded-3xl bg-white border border-[#EFE6D8] p-7 sm:p-9 shadow-sm space-y-5">
      <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">PRODUCT OVERVIEW</span>
      <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Who It Is Built For &amp; How It Fits</h2>
      <dl class="space-y-3.5 text-sm">
        <div class="rounded-2xl bg-[#FAF7F2] p-4">
          <dt class="font-mono text-[11px] font-bold uppercase text-slate-500">Purpose</dt>
          <dd class="text-[#141017] font-medium mt-0.5"><?= htmlspecialchars($prod['overview']['purpose'] ?? '') ?></dd>
        </div>
        <div class="rounded-2xl bg-[#FAF7F2] p-4">
          <dt class="font-mono text-[11px] font-bold uppercase text-slate-500">Target Customers</dt>
          <dd class="text-[#141017] font-medium mt-0.5"><?= htmlspecialchars($prod['overview']['audience'] ?? '') ?></dd>
        </div>
        <div class="rounded-2xl bg-[#FAF7F2] p-4">
          <dt class="font-mono text-[11px] font-bold uppercase text-slate-500">Operating Environment</dt>
          <dd class="text-[#141017] font-medium mt-0.5"><?= htmlspecialchars($prod['overview']['environment'] ?? '') ?></dd>
        </div>
        <div class="rounded-2xl bg-[#FAF7F2] p-4">
          <dt class="font-mono text-[11px] font-bold uppercase text-slate-500">Supported Operations</dt>
          <dd class="text-[#141017] font-medium mt-0.5"><?= htmlspecialchars($prod['overview']['operations'] ?? '') ?></dd>
        </div>
      </dl>
    </div>
  </section>

  <!-- 4. Complete Module Breakdown -->
  <section id="product-modules" class="bg-white border-y border-[#EFE6D8] py-16 sm:py-20">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-10">
      <div class="max-w-3xl space-y-2">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">MODULE ARCHITECTURE</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Complete Feature &amp; Module Breakdown</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php foreach ($prod['modules'] ?? [] as $mIdx => $mod): ?>
          <div class="rounded-3xl bg-[#FAF7F2] border border-[#EFE6D8] hover:border-amber-400 p-7 space-y-4 transition-colors">
            <div class="flex items-center justify-between gap-3">
              <h3 class="font-display font-black text-xl text-[#141017]"><?= htmlspecialchars($mod['name']) ?></h3>
              <span class="px-2.5 py-1 rounded-lg bg-white border border-[#E5DCCD] font-mono text-xs font-bold text-amber-800">M0<?= $mIdx + 1 ?></span>
            </div>
            <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($mod['desc']) ?></p>
            <ul class="space-y-1.5">
              <?php foreach ($mod['functions'] ?? [] as $fn): ?>
                <li class="flex items-start gap-2 text-xs sm:text-sm text-[#141017]">
                  <span class="text-emerald-600 mt-0.5 shrink-0"><?= icon('check', 'w-4 h-4') ?></span>
                  <span><?= htmlspecialchars($fn) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
            <div class="pt-3 border-t border-[#E5DCCD] text-xs text-emerald-800 font-medium">
              <strong>User Benefit:</strong> <?= htmlspecialchars($mod['benefit'] ?? '') ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 5. End-to-End Workflow -->
  <?php if (!empty($prod['workflow'])): ?>
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 space-y-10">
    <div class="max-w-3xl space-y-2">
      <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">OPERATIONAL WORKFLOW</span>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">How <?= htmlspecialchars($prod['name']) ?> Works End-to-End</h2>
    </div>
    <div class="rounded-3xl bg-[#120D16] text-white p-6 sm:p-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ($prod['workflow'] as $wf): ?>
        <div class="rounded-2xl bg-[#1C1524] border border-white/10 p-5 space-y-2">
          <div class="font-mono text-xs font-bold text-amber-400">STEP <?= htmlspecialchars($wf['step']) ?></div>
          <h3 class="font-display font-bold text-lg text-white"><?= htmlspecialchars($wf['title']) ?></h3>
          <p class="text-xs sm:text-sm text-slate-300 leading-relaxed"><?= htmlspecialchars($wf['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 6. Product Screenshots / Interface Gallery (where available) -->
  <?php if (!empty($prod['gallery'])): ?>
  <section class="bg-white border-y border-[#EFE6D8] py-16 sm:py-20">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-8">
      <div class="max-w-3xl space-y-2">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">PRODUCT VISUALIZATIONS</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Screens &amp; Environment Previews</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php foreach ($prod['gallery'] as $gal): ?>
          <figure class="rounded-3xl bg-[#FAF7F2] border border-[#EFE6D8] overflow-hidden shadow-sm">
            <div class="aspect-[4/3] overflow-hidden bg-[#141017]">
              <img src="<?= htmlspecialchars($gal['src']) ?>" alt="<?= htmlspecialchars($gal['caption']) ?>" loading="lazy" class="w-full h-full object-cover" />
            </div>
            <figcaption class="px-5 py-3.5 text-xs font-mono text-slate-700 font-semibold border-t border-[#EFE6D8]">
              <?= htmlspecialchars($gal['caption']) ?>
            </figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 7. Business Benefits & 8. User Roles / Access -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-5 rounded-3xl bg-white border border-[#EFE6D8] p-7 sm:p-9 space-y-5">
      <span class="font-mono text-xs font-bold uppercase tracking-widest text-emerald-700">BUSINESS VALUE</span>
      <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Practical Operational Benefits</h2>
      <ul class="space-y-3">
        <?php foreach ($prod['benefits'] ?? [] as $ben): ?>
          <li class="flex items-start gap-2.5 text-sm text-slate-700">
            <span class="text-emerald-600 mt-0.5 shrink-0"><?= icon('check-circle', 'w-5 h-5') ?></span>
            <span><?= htmlspecialchars($ben) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="lg:col-span-7 rounded-3xl bg-white border border-[#EFE6D8] p-7 sm:p-9 space-y-5">
      <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">ACCESS CONTROL</span>
      <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">User Roles &amp; Permissions</h2>
      <div class="space-y-3">
        <?php foreach ($prod['roles'] ?? [] as $rl): ?>
          <div class="rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
              <div class="font-display font-bold text-sm text-[#141017]"><?= htmlspecialchars($rl['role']) ?></div>
              <div class="text-xs text-slate-600 mt-0.5"><?= htmlspecialchars($rl['resp']) ?></div>
            </div>
            <span class="px-3 py-1 rounded-lg bg-white border border-[#E5DCCD] font-mono text-[11px] font-bold text-amber-800 shrink-0 self-start sm:self-center">
              <?= htmlspecialchars($rl['scope']) ?>
            </span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 9. Integrations & 10. Security / Reliability -->
  <section class="bg-white border-y border-[#EFE6D8] py-16 sm:py-20">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="rounded-3xl bg-[#FAF7F2] border border-[#EFE6D8] p-7 sm:p-9 space-y-5">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">TECHNICAL CAPABILITIES</span>
        <h2 class="font-display font-black text-2xl text-[#141017]">Integrations &amp; Scope Clarity</h2>
        <?php foreach ($prod['integrations'] ?? [] as $grp => $items): ?>
          <div class="space-y-2">
            <div class="font-mono text-xs font-bold uppercase text-slate-600"><?= htmlspecialchars($grp) ?></div>
            <div class="flex flex-wrap gap-2">
              <?php foreach ($items as $it): ?>
                <span class="px-3 py-1.5 rounded-lg bg-white border border-[#E5DCCD] text-xs font-semibold text-[#141017]"><?= htmlspecialchars($it) ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="rounded-3xl bg-[#141017] text-white p-7 sm:p-9 space-y-5">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-emerald-400">SECURITY &amp; RELIABILITY</span>
        <h2 class="font-display font-black text-2xl text-white">Data Protection &amp; Continuity</h2>
        <ul class="space-y-3">
          <?php foreach ($prod['security'] ?? [] as $sec): ?>
            <li class="flex items-start gap-2.5 text-sm text-slate-300">
              <span class="text-emerald-400 mt-0.5 shrink-0"><?= icon('shield', 'w-4 h-4') ?></span>
              <span><?= htmlspecialchars($sec) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <!-- 11. Product FAQs -->
  <?php if (!empty($prod['faqs'])): ?>
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 space-y-8">
    <div class="max-w-3xl space-y-2">
      <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">PRODUCT FAQS</span>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Frequently Asked Questions</h2>
    </div>
    <div class="grid grid-cols-1 gap-4 max-w-4xl">
      <?php foreach ($prod['faqs'] as $fq): ?>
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

  <!-- 12. Related Products -->
  <?php if (!empty($prod['related'])): ?>
  <section class="bg-white border-t border-[#EFE6D8] py-16">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-8">
      <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Related DASA TECH Platforms</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($prod['related'] as $rId): ?>
          <?php if (!isset($PRODUCTS_DETAIL_CATALOG[$rId])) continue; $rel = $PRODUCTS_DETAIL_CATALOG[$rId]; ?>
          <a href="/products/<?= htmlspecialchars($rel['id']) ?>" class="group rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] hover:border-amber-400 p-6 flex flex-col justify-between gap-4 transition-all">
            <div class="space-y-2">
              <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-amber-700"><?= htmlspecialchars($rel['category']) ?></span>
              <h3 class="font-display font-black text-xl text-[#141017] group-hover:text-amber-700"><?= htmlspecialchars($rel['name']) ?></h3>
              <p class="text-xs sm:text-sm text-slate-600"><?= htmlspecialchars($rel['tagline']) ?></p>
            </div>
            <div class="flex items-center gap-1.5 text-xs font-display font-bold text-amber-700">
              <span>View Product Details</span>
              <?= icon('arrow-right', 'w-4 h-4 group-hover:translate-x-1 transition-transform') ?>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 13. Final Product Enquiry CTA -->
  <div id="product-enquiry">
    <?php
    $defaultService = $prod['name'];
    include __DIR__ . '/../sections/cta.php';
    ?>
  </div>
</div>
