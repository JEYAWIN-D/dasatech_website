<?php
/**
 * Reusable Categorized Deliverables Grid Component
 * Expects $srv['deliverables'] array of:
 *   [
 *     'category' => 'UI/UX Design',
 *     'desc' => '...',
 *     'included' => ['...', '...'],
 *     'output' => '...',
 *     'applicable' => '...',
 *     'optional' => '...' (optional),
 *   ]
 * Also optional $srv['deliverables_note'] string.
 */
$deliverables = $srv['deliverables'] ?? [];
$deliverablesNote = $srv['deliverables_note'] ?? 'Source code ownership, hosting, ongoing maintenance, staff training, hardware devices, paid software licences, and third-party API/advertising costs are provided strictly according to the approved project quotation and agreement.';
?>

<section id="deliverables" class="bg-[#FAF7F2] border-y border-[#EFE6D8] py-16 sm:py-24">
  <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 space-y-12">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
      <div class="space-y-3 max-w-3xl">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-mono font-bold uppercase tracking-wider">
          <?= icon('check-circle', 'w-3.5 h-3.5 text-emerald-600') ?>
          <span>TANGIBLE DELIVERABLES</span>
        </div>
        <h2 class="font-display font-black text-3xl sm:text-5xl text-[#141017] tracking-tight">
          What You Receive Upon Completion
        </h2>
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
          Every engagement is structured around concrete, reviewable engineering outputs — never vague promises.
        </p>
      </div>
      <a href="#service-enquiry" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-amber-500 text-[#120D16] font-display font-bold text-xs hover:bg-amber-400 transition-colors shrink-0 self-start lg:self-auto">
        <span>Request Scope &amp; Quotation</span>
        <?= icon('arrow-right', 'w-4 h-4') ?>
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($deliverables as $dIdx => $del): ?>
        <div class="rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-sm hover:shadow-xl transition-all p-6 sm:p-7 flex flex-col justify-between gap-5">
          <div class="space-y-4">
            <div class="flex items-start justify-between gap-3">
              <div class="space-y-1">
                <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-amber-700">Deliverable 0<?= $dIdx + 1 ?></span>
                <h3 class="font-display font-black text-xl text-[#141017]"><?= htmlspecialchars($del['category']) ?></h3>
              </div>
              <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
                <?= icon('package', 'w-4 h-4') ?>
              </div>
            </div>

            <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($del['desc']) ?></p>

            <?php if (!empty($del['included'])): ?>
            <div class="space-y-2 pt-1">
              <div class="font-mono text-[10px] font-bold uppercase tracking-wider text-slate-500">What Is Included</div>
              <ul class="space-y-1.5">
                <?php foreach ($del['included'] as $item): ?>
                  <li class="flex items-start gap-2 text-xs sm:text-sm text-slate-700">
                    <span class="text-emerald-600 mt-0.5 shrink-0"><?= icon('check', 'w-4 h-4') ?></span>
                    <span><?= htmlspecialchars($item) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
            <?php endif; ?>
          </div>

          <div class="pt-4 border-t border-[#F3ECE1] space-y-2.5 text-xs">
            <div class="rounded-xl bg-[#FAF7F2] px-3.5 py-2.5">
              <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Expected Output</span>
              <span class="text-[#141017] font-semibold"><?= htmlspecialchars($del['output'] ?? '') ?></span>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-600">
              <span><strong class="text-slate-800">Applicable:</strong> <?= htmlspecialchars($del['applicable'] ?? '') ?></span>
            </div>
            <?php if (!empty($del['optional'])): ?>
              <div class="rounded-lg bg-amber-50/70 border border-amber-200/80 px-3 py-2 text-[11px] text-amber-900">
                <strong>Optional / Additional Scope:</strong> <?= htmlspecialchars($del['optional']) ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Transparent Scope & Licensing Notice -->
    <div class="rounded-2xl bg-white border border-[#EFE6D8] p-5 sm:p-6 flex items-start gap-3.5 text-xs sm:text-sm text-slate-600">
      <div class="w-8 h-8 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
        <?= icon('info', 'w-4 h-4') ?>
      </div>
      <div>
        <strong class="text-[#141017] block mb-0.5">Scope, Licensing &amp; Handover Clarity</strong>
        <span><?= htmlspecialchars($deliverablesNote) ?></span>
      </div>
    </div>
  </div>
</section>
