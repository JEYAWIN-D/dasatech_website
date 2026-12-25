<?php
/**
 * Shared Service Page Helpers: Breadcrumb, Industry/Benefits, Related, FAQs, Enquiry CTA
 * Preserves unique layout freedom per service while keeping consistent DASA TECH nav, schema, and CTA.
 */
function render_service_breadcrumb(array $srv): void {
    ?>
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
    <?php
}

function render_service_tail(array $srv, array $SERVICES_CATALOG): void {
    ?>
    <!-- Industry Applications & Business Benefits -->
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

    <!-- Related Services -->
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

    <!-- FAQs -->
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

    <div id="service-enquiry">
      <?php
      $defaultService = $srv['title'];
      include __DIR__ . '/../partials/cta.php';
      ?>
    </div>
    <?php
}
