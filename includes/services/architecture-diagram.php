<?php
/**
 * Reusable Enterprise Architecture Diagram & Layer Explorer Component
 * Expects $srv array with:
 *   - architecture_overview (string)
 *   - architecture_flows (array of ['id' => ..., 'label' => ..., 'subtitle' => ..., 'nodes' => [['step' => '01', 'title' => ..., 'sub' => ..., 'group' => ...], ...]])
 *   - architecture_layers (array of ['layer' => ..., 'role' => ..., 'why' => ..., 'communication' => ..., 'value' => ...])
 *   - tech_stack (array of category => [tech1, tech2, ...])
 *   - security_architecture (array of ['title' => ..., 'desc' => ...])
 *   - scalability_architecture (array of ['title' => ..., 'desc' => ...])
 */
$flows = $srv['architecture_flows'] ?? [];
$layers = $srv['architecture_layers'] ?? [];
$techStack = $srv['tech_stack'] ?? [];
$securityItems = $srv['security_architecture'] ?? [];
$scalabilityItems = $srv['scalability_architecture'] ?? [];
$archId = 'arch-' . preg_replace('/[^a-z0-9]/', '', strtolower($srv['id'] ?? 'service'));
?>

<section id="explore-architecture" class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-24 space-y-14">
  <!-- Section Header -->
  <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 border-b border-[#EFE6D8] pb-8">
    <div class="space-y-3 max-w-3xl">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-mono font-bold uppercase tracking-wider">
        <?= icon('layers', 'w-3.5 h-3.5 text-amber-600') ?>
        <span>EXPLORE ARCHITECTURE</span>
      </div>
      <h2 class="font-display font-black text-3xl sm:text-5xl text-[#141017] tracking-tight">
        System Architecture &amp; Technical Blueprint
      </h2>
      <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
        <?= htmlspecialchars($srv['architecture_overview'] ?? '') ?>
      </p>
    </div>
    <a href="#service-enquiry" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#141017] text-white font-display font-bold text-xs hover:bg-amber-700 transition-colors shrink-0 self-start lg:self-auto">
      <span>Discuss This Architecture</span>
      <?= icon('arrow-right', 'w-4 h-4') ?>
    </a>
  </div>

  <!-- Interactive Architecture & Workflow Diagrams -->
  <?php if (!empty($flows)): ?>
  <div class="rounded-3xl bg-[#120D16] text-white border border-amber-500/25 shadow-2xl overflow-hidden" data-arch-root="<?= htmlspecialchars($archId) ?>">
    <!-- Diagram Header + Tabs -->
    <div class="px-6 sm:px-8 py-5 border-b border-white/10 bg-[#1A1423] flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-300">Interactive System Flow</span>
      </div>
      <?php if (count($flows) > 1): ?>
      <div class="flex flex-wrap gap-2" role="tablist">
        <?php foreach ($flows as $fIdx => $flow): ?>
          <button
            type="button"
            role="tab"
            aria-selected="<?= $fIdx === 0 ? 'true' : 'false' ?>"
            data-arch-tab="<?= htmlspecialchars($archId . '-' . $flow['id']) ?>"
            class="arch-tab-btn px-3.5 py-2 rounded-lg text-xs font-mono font-bold transition-all cursor-pointer <?= $fIdx === 0 ? 'bg-amber-500 text-[#120D16]' : 'bg-white/10 text-slate-300 hover:bg-white/20' ?>"
          >
            <?= htmlspecialchars($flow['label']) ?>
          </button>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Diagram Panels -->
    <div class="p-6 sm:p-10">
      <?php foreach ($flows as $fIdx => $flow): ?>
        <div
          id="<?= htmlspecialchars($archId . '-' . $flow['id']) ?>"
          class="arch-tab-panel space-y-6 <?= $fIdx === 0 ? '' : 'hidden' ?>"
        >
          <?php if (!empty($flow['subtitle'])): ?>
            <p class="text-sm text-slate-300 max-w-3xl leading-relaxed"><?= htmlspecialchars($flow['subtitle']) ?></p>
          <?php endif; ?>

          <!-- Responsive Grid with Clear Directional Arrows -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 relative">
            <?php $nodes = $flow['nodes'] ?? []; $totalNodes = count($nodes); ?>
            <?php foreach ($nodes as $nIdx => $node): ?>
              <div class="relative flex flex-col">
                <div class="h-full rounded-2xl bg-[#1C1524] border border-white/15 hover:border-amber-400/60 p-5 flex flex-col justify-between gap-3 transition-colors">
                  <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-0.5 rounded-md bg-amber-500/15 border border-amber-400/30 text-amber-300 font-mono text-[10px] font-bold uppercase tracking-wider">
                      <?= htmlspecialchars($node['group'] ?? ('Layer ' . ($nIdx + 1))) ?>
                    </span>
                    <span class="font-mono text-xs font-bold text-slate-500">0<?= $nIdx + 1 ?></span>
                  </div>
                  <div class="space-y-1.5">
                    <h3 class="font-display font-bold text-base text-white leading-snug"><?= htmlspecialchars($node['title']) ?></h3>
                    <p class="text-xs text-slate-300 leading-relaxed"><?= htmlspecialchars($node['sub']) ?></p>
                  </div>
                  <?php if ($nIdx < $totalNodes - 1): ?>
                    <div class="pt-2 flex items-center gap-1.5 text-[11px] font-mono text-amber-400">
                      <span>Next</span>
                      <svg class="w-4 h-4 hidden md:inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                      <svg class="w-4 h-4 md:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 13l7 7 7-7"/></svg>
                    </div>
                  <?php else: ?>
                    <div class="pt-2 flex items-center gap-1.5 text-[11px] font-mono text-emerald-400">
                      <span>Verified Output</span>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Layer-by-Layer Architecture Breakdown -->
  <?php if (!empty($layers)): ?>
  <div class="space-y-6">
    <div class="space-y-2">
      <h3 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Layer-by-Layer System Breakdown</h3>
      <p class="text-sm sm:text-base text-slate-600">How each architectural tier operates, communicates, and creates measurable business reliability.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <?php foreach ($layers as $lIdx => $ly): ?>
        <div class="rounded-2xl bg-white border border-[#EFE6D8] hover:border-amber-400 p-6 sm:p-7 shadow-sm space-y-4 transition-colors">
          <div class="flex items-center justify-between gap-3 border-b border-[#F3ECE1] pb-3">
            <h4 class="font-display font-black text-lg text-[#141017]"><?= htmlspecialchars($ly['layer']) ?></h4>
            <span class="px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 font-mono text-[11px] font-bold">L0<?= $lIdx + 1 ?></span>
          </div>
          <dl class="space-y-2.5 text-sm">
            <div>
              <dt class="font-mono text-[11px] font-bold uppercase tracking-wider text-slate-500">What It Does</dt>
              <dd class="text-slate-700 mt-0.5 leading-relaxed"><?= htmlspecialchars($ly['role']) ?></dd>
            </div>
            <div>
              <dt class="font-mono text-[11px] font-bold uppercase tracking-wider text-slate-500">Why It Is Required</dt>
              <dd class="text-slate-700 mt-0.5 leading-relaxed"><?= htmlspecialchars($ly['why']) ?></dd>
            </div>
            <div>
              <dt class="font-mono text-[11px] font-bold uppercase tracking-wider text-slate-500">Inter-Layer Communication</dt>
              <dd class="text-slate-700 mt-0.5 leading-relaxed"><?= htmlspecialchars($ly['communication']) ?></dd>
            </div>
            <div class="pt-1">
              <dt class="font-mono text-[11px] font-bold uppercase tracking-wider text-emerald-700">Business Value</dt>
              <dd class="text-slate-800 font-medium mt-0.5 leading-relaxed"><?= htmlspecialchars($ly['value']) ?></dd>
            </div>
          </dl>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Categorized Technology Stack -->
  <?php if (!empty($techStack)): ?>
  <div class="rounded-3xl bg-white border border-[#EFE6D8] p-6 sm:p-10 shadow-sm space-y-6">
    <div class="space-y-2">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-mono font-bold uppercase tracking-wider">
        <?= icon('cpu', 'w-3.5 h-3.5 text-amber-600') ?>
        <span>TECHNOLOGY STACK</span>
      </div>
      <h3 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Purpose-Built Technologies for This Solution</h3>
      <p class="text-sm text-slate-600">Selected specifically for the workload requirements, maintainability, and long-term operational cost.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ($techStack as $cat => $items): ?>
        <div class="rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] p-5 space-y-3">
          <div class="font-mono text-xs font-bold uppercase tracking-wider text-amber-800"><?= htmlspecialchars($cat) ?></div>
          <div class="flex flex-wrap gap-2">
            <?php foreach ($items as $tech): ?>
              <span class="px-3 py-1.5 rounded-lg bg-white border border-[#E5DCCD] text-xs font-semibold text-[#141017] shadow-2xs">
                <?= htmlspecialchars($tech) ?>
              </span>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Security & Scalability Architecture -->
  <?php if (!empty($securityItems) || !empty($scalabilityItems)): ?>
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <?php if (!empty($securityItems)): ?>
    <div class="rounded-3xl bg-[#141017] text-white p-7 sm:p-9 border border-white/10 space-y-5">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-400 flex items-center justify-center">
          <?= icon('shield', 'w-5 h-5') ?>
        </div>
        <div>
          <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-emerald-400">SECURITY ARCHITECTURE</span>
          <h3 class="font-display font-black text-xl text-white">Defense-in-Depth Controls</h3>
        </div>
      </div>
      <div class="space-y-3.5">
        <?php foreach ($securityItems as $sec): ?>
          <div class="rounded-xl bg-white/5 border border-white/10 p-4 space-y-1">
            <div class="font-display font-bold text-sm text-amber-300"><?= htmlspecialchars($sec['title']) ?></div>
            <p class="text-xs text-slate-300 leading-relaxed"><?= htmlspecialchars($sec['desc']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($scalabilityItems)): ?>
    <div class="rounded-3xl bg-white border border-[#EFE6D8] p-7 sm:p-9 shadow-sm space-y-5">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center">
          <?= icon('trending-up', 'w-5 h-5') ?>
        </div>
        <div>
          <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-amber-700">SCALABILITY ARCHITECTURE</span>
          <h3 class="font-display font-black text-xl text-[#141017]">Realistic Growth &amp; Capacity Planning</h3>
        </div>
      </div>
      <div class="space-y-3.5">
        <?php foreach ($scalabilityItems as $sc): ?>
          <div class="rounded-xl bg-[#FAF7F2] border border-[#EFE6D8] p-4 space-y-1">
            <div class="font-display font-bold text-sm text-[#141017]"><?= htmlspecialchars($sc['title']) ?></div>
            <p class="text-xs text-slate-600 leading-relaxed"><?= htmlspecialchars($sc['desc']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</section>

<script>
(function () {
  var root = document.querySelector('[data-arch-root="<?= htmlspecialchars($archId) ?>"]');
  if (!root) return;
  var buttons = root.querySelectorAll('.arch-tab-btn');
  var panels = root.querySelectorAll('.arch-tab-panel');
  buttons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = btn.getAttribute('data-arch-tab');
      buttons.forEach(function (b) {
        var active = b === btn;
        b.setAttribute('aria-selected', active ? 'true' : 'false');
        b.classList.toggle('bg-amber-500', active);
        b.classList.toggle('text-[#120D16]', active);
        b.classList.toggle('bg-white/10', !active);
        b.classList.toggle('text-slate-300', !active);
      });
      panels.forEach(function (p) {
        p.classList.toggle('hidden', p.id !== targetId);
      });
    });
  });
})();
</script>
