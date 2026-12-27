<?php
/**
 * DASA TECH — Unified Enterprise Product Experience Template
 * Renders complete, product-specific presentation pages for all 15 /products/<slug> routes.
 */
require_once __DIR__ . '/product-mockups.php';

$statusColors = [
    'Live' => 'bg-emerald-500/15 text-emerald-700 border-emerald-500/30',
    'In Development' => 'bg-amber-500/15 text-amber-800 border-amber-500/30',
    'Architecture / Concept' => 'bg-sky-500/15 text-sky-800 border-sky-500/30',
];
$statusDot = [
    'Live' => 'bg-emerald-500',
    'In Development' => 'bg-amber-500',
    'Architecture / Concept' => 'bg-sky-500',
];
$statusClass = $statusColors[$pd['status']] ?? $statusColors['Architecture / Concept'];
$dotClass = $statusDot[$pd['status']] ?? $statusDot['Architecture / Concept'];

$layoutStyle = $pd['layout_style'] ?? 'editorial-split';
$isDarkHero = in_array($layoutStyle, ['industrial-telemetry', 'cold-chain', 'textile-iot', 'commercial-dark'], true);
$isCenteredHero = in_array($layoutStyle, ['clinical-grid', 'hospitality-luxury', 'ai-studio'], true);
?>
<style>
  .prod-exp .hidden { display: none !important; }
  .prod-exp details summary::-webkit-details-marker { display: none; }
</style>

<div class="prod-exp bg-[#FAF7F2] text-[#141017]">
  <!-- HERO SECTION -->
  <section class="relative overflow-hidden border-b <?php echo $isDarkHero ? 'bg-[#141017] text-[#FAF7F2] border-white/10' : 'bg-[#FAF7F2] text-[#141017] border-[#141017]/10'; ?> pt-28 pb-16 sm:pt-32 sm:pb-20">
    <div class="pointer-events-none absolute inset-0 opacity-30" style="background: radial-gradient(circle at 82% 18%, rgba(234,88,12,0.16), transparent 45%), radial-gradient(circle at 12% 85%, rgba(225,29,72,0.12), transparent 40%);"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <!-- Breadcrumb & Back Link -->
      <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center justify-between gap-3 text-xs sm:text-sm">
        <ol class="flex flex-wrap items-center gap-2 <?php echo $isDarkHero ? 'text-[#FAF7F2]/70' : 'text-[#141017]/65'; ?>">
          <li><a href="/" class="hover:text-amber-500 transition-colors">Home</a></li>
          <li aria-hidden="true">/</li>
          <li><a href="/products" class="hover:text-amber-500 transition-colors">Products</a></li>
          <li aria-hidden="true">/</li>
          <li class="font-semibold <?php echo $isDarkHero ? 'text-amber-400' : 'text-amber-700'; ?>"><?php echo htmlspecialchars($pd['name']); ?></li>
        </ol>
        <a href="/products" class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold transition-colors <?php echo $isDarkHero ? 'border-white/15 bg-white/5 text-[#FAF7F2] hover:bg-white/10' : 'border-[#141017]/15 bg-white text-[#141017] hover:bg-[#EFE6D8]'; ?>">
          <span aria-hidden="true">&larr;</span> All 17 Products
        </a>
      </nav>

      <?php if ($isCenteredHero): ?>
      <!-- Centered Editorial Hero Variant -->
      <div class="mx-auto max-w-4xl text-center">
        <div class="mb-5 flex flex-wrap items-center justify-center gap-2.5">
          <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-amber-700">
            <?php echo htmlspecialchars($pd['category']); ?>
          </span>
          <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold <?php echo $statusClass; ?>">
            <span class="h-1.5 w-1.5 rounded-full <?php echo $dotClass; ?>"></span>
            <?php echo htmlspecialchars($pd['status']); ?>
          </span>
        </div>
        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-amber-700"><?php echo htmlspecialchars($pd['tagline']); ?></p>
        <h1 class="font-display text-3xl font-extrabold tracking-tight sm:text-5xl lg:text-[3.25rem] lg:leading-[1.1]">
          <?php echo htmlspecialchars($pd['headline']); ?>
        </h1>
        <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-[#141017]/75 sm:text-lg">
          <?php echo htmlspecialchars($pd['hero_desc']); ?>
        </p>
        <div class="mt-7 flex flex-wrap items-center justify-center gap-3.5">
          <?php if (!empty($pd['live_url'])): ?>
          <a href="<?php echo htmlspecialchars($pd['live_url']); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 via-orange-600 to-rose-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-orange-600/25 transition-transform hover:-translate-y-0.5">
            Launch Live Application <span aria-hidden="true">&#8599;</span>
          </a>
          <?php endif; ?>
          <a href="#product-enquiry" class="inline-flex items-center gap-2 rounded-xl <?php echo !empty($pd['live_url']) ? 'border border-[#141017]/20 bg-white text-[#141017] hover:bg-[#EFE6D8]' : 'bg-gradient-to-r from-amber-500 via-orange-600 to-rose-600 text-white shadow-lg shadow-orange-600/25'; ?> px-6 py-3.5 text-sm font-bold transition-transform hover:-translate-y-0.5">
            Request Product Demo
          </a>
          <a href="#workflow" class="inline-flex items-center gap-2 rounded-xl border border-[#141017]/15 bg-white px-5 py-3.5 text-sm font-semibold text-[#141017] hover:bg-[#EFE6D8] transition-colors">
            Explore Workflow
          </a>
        </div>
        <div class="mt-4 text-xs text-[#141017]/60">
          <span class="font-semibold text-[#141017]">Built for:</span> <?php echo htmlspecialchars($pd['audience']); ?>
        </div>
      </div>
      <div class="mx-auto mt-10 max-w-5xl overflow-hidden rounded-2xl border border-[#141017]/10 bg-white p-2 shadow-xl">
        <img src="<?php echo htmlspecialchars($pd['img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?> hero visual" class="h-64 w-full rounded-xl object-cover sm:h-96" loading="eager">
      </div>
      <?php else: ?>
      <!-- Split Screen / Telemetry Hero Variant -->
      <div class="grid items-center gap-10 lg:grid-cols-12">
        <div class="lg:col-span-7">
          <div class="mb-5 flex flex-wrap items-center gap-2.5">
            <span class="rounded-full border px-3.5 py-1 text-xs font-bold uppercase tracking-wider <?php echo $isDarkHero ? 'border-amber-400/30 bg-amber-400/10 text-amber-300' : 'border-amber-500/30 bg-amber-500/10 text-amber-800'; ?>">
              <?php echo htmlspecialchars($pd['category']); ?>
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold <?php echo $isDarkHero ? 'border-white/15 bg-white/10 text-white' : $statusClass; ?>">
              <span class="h-1.5 w-1.5 rounded-full <?php echo $dotClass; ?>"></span>
              <?php echo htmlspecialchars($pd['status']); ?>
            </span>
          </div>
          <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] <?php echo $isDarkHero ? 'text-amber-400' : 'text-amber-700'; ?>">
            <?php echo htmlspecialchars($pd['tagline']); ?>
          </p>
          <h1 class="font-display text-3xl font-extrabold tracking-tight sm:text-5xl lg:leading-[1.1]">
            <?php echo htmlspecialchars($pd['headline']); ?>
          </h1>
          <p class="mt-5 max-w-2xl text-base leading-relaxed <?php echo $isDarkHero ? 'text-[#FAF7F2]/80' : 'text-[#141017]/75'; ?> sm:text-lg">
            <?php echo htmlspecialchars($pd['hero_desc']); ?>
          </p>
          <div class="mt-5 rounded-xl border px-4 py-3 text-xs sm:text-sm <?php echo $isDarkHero ? 'border-white/10 bg-white/5 text-[#FAF7F2]/80' : 'border-[#141017]/10 bg-white text-[#141017]/75'; ?>">
            <span class="font-bold <?php echo $isDarkHero ? 'text-amber-400' : 'text-[#141017]'; ?>">Ideal For:</span>
            <?php echo htmlspecialchars($pd['audience']); ?>
          </div>
          <div class="mt-7 flex flex-wrap items-center gap-3.5">
            <?php if (!empty($pd['live_url'])): ?>
            <a href="<?php echo htmlspecialchars($pd['live_url']); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 via-orange-600 to-rose-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-orange-600/25 transition-transform hover:-translate-y-0.5">
              Launch Live Application <span aria-hidden="true">&#8599;</span>
            </a>
            <?php endif; ?>
            <a href="#product-enquiry" class="inline-flex items-center gap-2 rounded-xl <?php echo !empty($pd['live_url']) ? ($isDarkHero ? 'border border-white/20 bg-white/10 text-white hover:bg-white/15' : 'border border-[#141017]/20 bg-white text-[#141017] hover:bg-[#EFE6D8]') : 'bg-gradient-to-r from-amber-500 via-orange-600 to-rose-600 text-white shadow-lg shadow-orange-600/25'; ?> px-6 py-3.5 text-sm font-bold transition-transform hover:-translate-y-0.5">
              Request Product Demo
            </a>
            <a href="#interface-preview" class="inline-flex items-center gap-2 rounded-xl border px-5 py-3.5 text-sm font-semibold transition-colors <?php echo $isDarkHero ? 'border-white/15 bg-white/5 text-[#FAF7F2] hover:bg-white/10' : 'border-[#141017]/15 bg-white text-[#141017] hover:bg-[#EFE6D8]'; ?>">
              View Interface Preview
            </a>
          </div>
        </div>
        <div class="lg:col-span-5">
          <div class="overflow-hidden rounded-2xl border p-2 shadow-2xl <?php echo $isDarkHero ? 'border-white/15 bg-white/5' : 'border-[#141017]/10 bg-white'; ?>">
            <img src="<?php echo htmlspecialchars($pd['img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?>" class="h-64 w-full rounded-xl object-cover sm:h-80" loading="eager">
            <div class="mt-2.5 flex items-center justify-between px-2 py-1 text-xs <?php echo $isDarkHero ? 'text-[#FAF7F2]/70' : 'text-[#141017]/65'; ?>">
              <span class="font-semibold"><?php echo htmlspecialchars($pd['industry']); ?></span>
              <span>DASA TECH Platform</span>
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- PROBLEMS VS SOLUTION -->
  <section class="py-16 sm:py-20 border-b border-[#141017]/10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-6 rounded-2xl border border-rose-500/20 bg-white p-6 sm:p-8 shadow-sm">
          <span class="inline-block rounded-full bg-rose-500/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-rose-700">Operational Challenges</span>
          <h2 class="mt-3 font-display text-2xl font-bold text-[#141017] sm:text-3xl">Problems Without <?php echo htmlspecialchars($pd['name']); ?></h2>
          <ul class="mt-5 space-y-3.5">
            <?php foreach ($pd['problems'] as $problem): ?>
            <li class="flex items-start gap-3 text-sm leading-relaxed text-[#141017]/80 sm:text-base">
              <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-500/10 text-xs font-bold text-rose-600">!</span>
              <span><?php echo htmlspecialchars($problem); ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="lg:col-span-6 rounded-2xl border border-emerald-600/20 bg-[#EFE6D8]/55 p-6 sm:p-8 shadow-sm">
          <span class="inline-block rounded-full bg-emerald-600/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-800">The DASA TECH Solution</span>
          <h2 class="mt-3 font-display text-2xl font-bold text-[#141017] sm:text-3xl">How It Transforms Operations</h2>
          <p class="mt-4 text-sm leading-relaxed text-[#141017]/85 sm:text-base">
            <?php echo htmlspecialchars($pd['solution']); ?>
          </p>
          <?php if (!empty($pd['secondary_img'])): ?>
          <div class="mt-6 overflow-hidden rounded-xl border border-[#141017]/10 bg-white p-1.5">
            <img src="<?php echo htmlspecialchars($pd['secondary_img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?> operational view" class="h-48 w-full rounded-lg object-cover" loading="lazy">
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- CORE MODULES -->
  <section class="py-16 sm:py-20 bg-white border-b border-[#141017]/10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="max-w-2xl">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-700">Platform Capabilities</span>
        <h2 class="mt-2 font-display text-2xl font-bold text-[#141017] sm:text-4xl">Core Modules &amp; Features</h2>
        <p class="mt-3 text-sm text-[#141017]/70 sm:text-base">Every module is engineered around practical day-to-day workflows rather than generic templates.</p>
      </div>
      <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($pd['modules'] as $idx => $mod): ?>
        <div class="group rounded-2xl border border-[#141017]/10 bg-[#FAF7F2] p-6 transition-all hover:-translate-y-0.5 hover:border-amber-500/40 hover:shadow-md">
          <div class="mb-4 flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 text-xs font-bold text-white shadow-sm">
            <?php echo str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT); ?>
          </div>
          <h3 class="font-display text-lg font-bold text-[#141017]"><?php echo htmlspecialchars($mod[0]); ?></h3>
          <p class="mt-2 text-sm leading-relaxed text-[#141017]/75"><?php echo htmlspecialchars($mod[1]); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- INTERACTIVE WORKFLOW -->
  <section id="workflow" class="py-16 sm:py-20 bg-[#141017] text-[#FAF7F2]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-400">End-to-End Operations</span>
          <h2 class="mt-2 font-display text-2xl font-bold sm:text-4xl">Interactive Operational Workflow</h2>
        </div>
        <p class="text-xs text-[#FAF7F2]/65 sm:text-sm">Click any stage below to inspect the actor, action, and verified outcome.</p>
      </div>

      <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" role="tablist" aria-label="Product workflow stages">
        <?php foreach ($pd['workflow'] as $wIdx => $step): ?>
        <button type="button"
                data-wf-btn="<?php echo $wIdx; ?>"
                aria-selected="<?php echo $wIdx === 0 ? 'true' : 'false'; ?>"
                class="wf-step-btn text-left rounded-2xl border p-5 transition-all <?php echo $wIdx === 0 ? 'border-amber-400 bg-white/10 shadow-lg shadow-amber-500/10' : 'border-white/10 bg-white/5 hover:bg-white/10'; ?>">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Stage <?php echo htmlspecialchars($step[0]); ?></span>
            <span class="h-2 w-2 rounded-full <?php echo $wIdx === 0 ? 'bg-amber-400' : 'bg-white/25'; ?>"></span>
          </div>
          <div class="mt-2.5 font-display text-base font-bold text-white"><?php echo htmlspecialchars($step[1]); ?></div>
          <div class="mt-1 text-xs text-[#FAF7F2]/65"><?php echo htmlspecialchars($step[2]); ?></div>
        </button>
        <?php endforeach; ?>
      </div>

      <div class="mt-6 rounded-2xl border border-white/15 bg-white/[0.04] p-6 sm:p-8">
        <?php foreach ($pd['workflow'] as $wIdx => $step): ?>
        <div data-wf-panel="<?php echo $wIdx; ?>" class="wf-step-panel grid gap-6 md:grid-cols-3 <?php echo $wIdx === 0 ? '' : 'hidden'; ?>">
          <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-amber-400">Responsible Role / Actor</div>
            <div class="mt-1.5 text-base font-semibold text-white"><?php echo htmlspecialchars($step[2]); ?></div>
          </div>
          <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-amber-400">System &amp; Team Action</div>
            <div class="mt-1.5 text-sm leading-relaxed text-[#FAF7F2]/85"><?php echo htmlspecialchars($step[3]); ?></div>
          </div>
          <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-400">Verified Output</div>
            <div class="mt-1.5 text-sm font-semibold text-emerald-300"><?php echo htmlspecialchars($step[4]); ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ILLUSTRATIVE INTERFACE PREVIEW -->
  <section id="interface-preview" class="py-16 sm:py-20 border-b border-[#141017]/10 bg-[#FAF7F2]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-700">Interface Experience</span>
          <h2 class="mt-2 font-display text-2xl font-bold text-[#141017] sm:text-4xl">Live Interface Preview</h2>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#141017]/15 bg-white px-3 py-1 text-xs font-semibold text-[#141017]/75">
          Illustrative Product UI Mockup
        </span>
      </div>

      <div class="mt-8 overflow-hidden rounded-2xl border border-[#141017]/15 bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-[#141017]/10 bg-[#EFE6D8]/70 px-4 py-2.5">
          <div class="flex items-center gap-1.5">
            <span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>
            <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
            <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
          </div>
          <div class="text-xs font-semibold text-[#141017]/70"><?php echo htmlspecialchars($pd['name']); ?> — Workspace Preview</div>
          <div class="text-[11px] font-medium text-[#141017]/50"><?php echo htmlspecialchars($pd['status']); ?></div>
        </div>
        <div class="p-4 sm:p-6">
          <?php render_product_interface_preview($pd['id']); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ARCHITECTURE, INTEGRATIONS, SECURITY & DEPLOYMENT -->
  <section class="py-16 sm:py-20 bg-white border-b border-[#141017]/10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid gap-8 lg:grid-cols-12">
        <!-- Technical Architecture -->
        <div class="lg:col-span-7 rounded-2xl border border-[#141017]/10 bg-[#FAF7F2] p-6 sm:p-8">
          <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-700">System Architecture</span>
          <h2 class="mt-2 font-display text-2xl font-bold text-[#141017]">Technical Stack &amp; Layers</h2>
          <div class="mt-6 space-y-4">
            <?php foreach ($pd['architecture'] as $layer => $detail): ?>
            <div class="rounded-xl border border-[#141017]/10 bg-white p-4">
              <div class="text-xs font-bold uppercase tracking-wider text-amber-700"><?php echo htmlspecialchars($layer); ?></div>
              <div class="mt-1 text-sm leading-relaxed text-[#141017]/80"><?php echo htmlspecialchars($detail); ?></div>
            </div>
            <?php endforeach; ?>
          </div>

          <div class="mt-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#141017]/60">Supported Integrations</h3>
            <div class="mt-3 flex flex-wrap gap-2">
              <?php foreach ($pd['integrations'] as $intg): ?>
              <span class="rounded-lg border border-[#141017]/10 bg-white px-3 py-1.5 text-xs font-semibold text-[#141017]/85">
                <?php echo htmlspecialchars($intg); ?>
              </span>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Security & Deployment Clarity -->
        <div class="lg:col-span-5 space-y-6">
          <div class="rounded-2xl border border-[#141017]/10 bg-[#FAF7F2] p-6 sm:p-7">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-700">Security &amp; Governance</span>
            <h3 class="mt-2 font-display text-xl font-bold text-[#141017]">Access Control &amp; Data Protection</h3>
            <p class="mt-3 text-sm leading-relaxed text-[#141017]/80"><?php echo htmlspecialchars($pd['security']); ?></p>
          </div>

          <div class="rounded-2xl border border-[#141017]/10 bg-[#EFE6D8]/55 p-6 sm:p-7">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-800">Deployment &amp; Scope Clarity</span>
            <h3 class="mt-2 font-display text-xl font-bold text-[#141017]">Availability Breakdown</h3>
            <div class="mt-4 space-y-3">
              <?php foreach ($pd['deployment'] as $scope => $desc): ?>
              <div class="rounded-xl border border-[#141017]/10 bg-white p-3.5">
                <div class="text-xs font-bold text-[#141017]"><?php echo htmlspecialchars($scope); ?></div>
                <div class="mt-1 text-xs leading-relaxed text-[#141017]/75"><?php echo htmlspecialchars($desc); ?></div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <?php if (!empty($pd['tertiary_img'])): ?>
          <div class="overflow-hidden rounded-2xl border border-[#141017]/10 bg-[#FAF7F2] p-2">
            <img src="<?php echo htmlspecialchars($pd['tertiary_img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?> deployment environment" class="h-44 w-full rounded-xl object-cover" loading="lazy">
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- BUSINESS BENEFITS -->
  <section class="py-16 sm:py-20 bg-[#FAF7F2] border-b border-[#141017]/10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="max-w-2xl">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-700">Measurable Value</span>
        <h2 class="mt-2 font-display text-2xl font-bold text-[#141017] sm:text-4xl">Business Benefits</h2>
      </div>
      <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($pd['benefits'] as $benefit): ?>
        <div class="rounded-2xl border border-[#141017]/10 bg-white p-5 shadow-sm">
          <div class="mb-3 flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500/15 text-sm font-bold text-emerald-700">&#10003;</div>
          <p class="text-sm font-medium leading-relaxed text-[#141017]/85"><?php echo htmlspecialchars($benefit); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- RELATED PRODUCTS -->
  <?php if (!empty($pd['related']) && !empty($PD_ALL)): ?>
  <section class="py-16 sm:py-20 bg-white border-b border-[#141017]/10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex items-end justify-between gap-4">
        <div>
          <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-700">Continue Exploring</span>
          <h2 class="mt-2 font-display text-2xl font-bold text-[#141017] sm:text-3xl">Related DASA TECH Platforms</h2>
        </div>
        <a href="/products" class="text-xs font-bold text-amber-700 hover:underline sm:text-sm">View All 17 Products &rarr;</a>
      </div>
      <div class="mt-8 grid gap-6 md:grid-cols-3">
        <?php foreach ($pd['related'] as $relId):
          if (empty($PD_ALL[$relId])) continue;
          $rel = $PD_ALL[$relId];
        ?>
        <a href="/products/<?php echo htmlspecialchars($rel['id']); ?>" class="group flex flex-col overflow-hidden rounded-2xl border border-[#141017]/10 bg-[#FAF7F2] transition-all hover:-translate-y-1 hover:border-amber-500/40 hover:shadow-lg">
          <div class="h-44 overflow-hidden bg-[#EFE6D8]">
            <img src="<?php echo htmlspecialchars($rel['img']); ?>" alt="<?php echo htmlspecialchars($rel['name']); ?>" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
          </div>
          <div class="flex flex-1 flex-col p-5">
            <div class="flex items-center justify-between gap-2 text-[11px] font-bold uppercase tracking-wider text-amber-700">
              <span><?php echo htmlspecialchars($rel['category']); ?></span>
              <span class="text-[#141017]/55"><?php echo htmlspecialchars($rel['status']); ?></span>
            </div>
            <h3 class="mt-2 font-display text-lg font-bold text-[#141017] group-hover:text-amber-700 transition-colors"><?php echo htmlspecialchars($rel['name']); ?></h3>
            <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-[#141017]/75"><?php echo htmlspecialchars($rel['hero_desc']); ?></p>
            <div class="mt-auto pt-4 text-xs font-bold text-amber-700">Explore Product &rarr;</div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- PRODUCT FAQS -->
  <?php if (!empty($pd['faqs'])): ?>
  <section class="py-16 sm:py-20 bg-[#FAF7F2] border-b border-[#141017]/10">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
      <div class="text-center">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-700">Common Questions</span>
        <h2 class="mt-2 font-display text-2xl font-bold text-[#141017] sm:text-4xl"><?php echo htmlspecialchars($pd['name']); ?> FAQs</h2>
      </div>
      <div class="mt-10 space-y-3">
        <?php foreach ($pd['faqs'] as $fIdx => $faq): ?>
        <details class="group rounded-2xl border border-[#141017]/10 bg-white p-5 shadow-sm" <?php echo $fIdx === 0 ? 'open' : ''; ?>>
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-base font-bold text-[#141017]">
            <span><?php echo htmlspecialchars($faq['q']); ?></span>
            <span class="shrink-0 rounded-full bg-[#EFE6D8] px-2.5 py-0.5 text-xs font-bold text-[#141017] transition-transform group-open:rotate-45">+</span>
          </summary>
          <p class="mt-3 text-sm leading-relaxed text-[#141017]/75"><?php echo htmlspecialchars($faq['a']); ?></p>
        </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- PRODUCT-IDENTIFIED ENQUIRY SECTION -->
  <section id="product-enquiry" class="py-16 sm:py-20 bg-[#141017] text-[#FAF7F2]">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
      <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-5">
          <span class="inline-block rounded-full border border-amber-400/30 bg-amber-400/10 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-amber-300">
            Schedule a Consultation
          </span>
          <h2 class="mt-4 font-display text-3xl font-extrabold tracking-tight sm:text-4xl">
            Discuss <?php echo htmlspecialchars($pd['name']); ?> With Our Engineering Team
          </h2>
          <p class="mt-4 text-sm leading-relaxed text-[#FAF7F2]/75 sm:text-base">
            Share your operational requirements, branch count, or integration needs. Our Erode engineering team will prepare a tailored walkthrough and implementation plan.
          </p>
          <div class="mt-6 space-y-3 text-sm">
            <a href="tel:+917639930148" class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/5 px-4 py-3 hover:bg-white/10 transition-colors">
              <span class="font-bold text-amber-400">Call:</span>
              <span>+91 76399 30148</span>
            </a>
            <a href="https://wa.me/917639930148?text=<?php echo rawurlencode('Hi DASA TECH, I would like a demo of ' . $pd['name']); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-emerald-200 hover:bg-emerald-500/20 transition-colors">
              <span class="font-bold">WhatsApp:</span>
              <span>Chat directly about <?php echo htmlspecialchars($pd['name']); ?></span>
            </a>
          </div>
        </div>

        <div class="lg:col-span-7">
          <form id="product-demo-form" class="rounded-2xl border border-white/15 bg-white p-6 text-[#141017] shadow-2xl sm:p-8">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken ?? ''); ?>">
            <input type="hidden" name="service" value="<?php echo htmlspecialchars($pd['name']); ?>">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

            <div class="mb-5 flex items-center justify-between border-b border-[#141017]/10 pb-3">
              <div class="text-sm font-bold text-[#141017]">Product Demo / Enquiry</div>
              <span class="rounded-full bg-amber-500/15 px-3 py-0.5 text-xs font-bold text-amber-800"><?php echo htmlspecialchars($pd['name']); ?></span>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label class="mb-1.5 block text-xs font-bold text-[#141017]/80">Your Name *</label>
                <input type="text" name="name" required placeholder="Full name" class="w-full rounded-xl border border-[#141017]/20 bg-[#FAF7F2] px-3.5 py-2.5 text-sm outline-none focus:border-amber-600">
              </div>
              <div>
                <label class="mb-1.5 block text-xs font-bold text-[#141017]/80">Company / Organization</label>
                <input type="text" name="company" placeholder="Business or institution name" class="w-full rounded-xl border border-[#141017]/20 bg-[#FAF7F2] px-3.5 py-2.5 text-sm outline-none focus:border-amber-600">
              </div>
              <div>
                <label class="mb-1.5 block text-xs font-bold text-[#141017]/80">Phone / WhatsApp *</label>
                <input type="tel" name="phone" required placeholder="+91 ..." class="w-full rounded-xl border border-[#141017]/20 bg-[#FAF7F2] px-3.5 py-2.5 text-sm outline-none focus:border-amber-600">
              </div>
              <div>
                <label class="mb-1.5 block text-xs font-bold text-[#141017]/80">Email Address *</label>
                <input type="email" name="email" required placeholder="you@company.com" class="w-full rounded-xl border border-[#141017]/20 bg-[#FAF7F2] px-3.5 py-2.5 text-sm outline-none focus:border-amber-600">
              </div>
            </div>

            <div class="mt-4">
              <label class="mb-1.5 block text-xs font-bold text-[#141017]/80">Requirements *</label>
              <textarea name="message" rows="3" required placeholder="Tell us about your current workflow, number of users/sites, or timeline..." class="w-full rounded-xl border border-[#141017]/20 bg-[#FAF7F2] px-3.5 py-2.5 text-sm outline-none focus:border-amber-600"></textarea>
            </div>

            <label class="mt-4 flex items-start gap-2.5 text-xs text-[#141017]/75">
              <input type="checkbox" name="consent" required checked class="mt-0.5 rounded border-[#141017]/30 text-amber-600">
              <span>I agree to be contacted by DASA TECH regarding <?php echo htmlspecialchars($pd['name']); ?>.</span>
            </label>

            <div id="product-form-status" class="mt-4 hidden rounded-xl p-3 text-xs font-semibold"></div>

            <button type="submit" id="product-form-submit" class="mt-5 w-full rounded-xl bg-gradient-to-r from-amber-500 via-orange-600 to-rose-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-orange-600/25 transition-transform hover:-translate-y-0.5">
              Request <?php echo htmlspecialchars($pd['name']); ?> Demo
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
(function () {
  // Interactive Workflow Stage Switching
  var wfBtns = document.querySelectorAll('.wf-step-btn');
  var wfPanels = document.querySelectorAll('.wf-step-panel');
  wfBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = btn.getAttribute('data-wf-btn');
      wfBtns.forEach(function (b) {
        var active = b.getAttribute('data-wf-btn') === target;
        b.setAttribute('aria-selected', active ? 'true' : 'false');
        b.classList.toggle('border-amber-400', active);
        b.classList.toggle('bg-white/10', active);
        b.classList.toggle('border-white/10', !active);
        b.classList.toggle('bg-white/5', !active);
      });
      wfPanels.forEach(function (p) {
        p.classList.toggle('hidden', p.getAttribute('data-wf-panel') !== target);
      });
    });
  });

  // Product Enquiry Form Submission
  var form = document.getElementById('product-demo-form');
  var statusBox = document.getElementById('product-form-status');
  var submitBtn = document.getElementById('product-form-submit');
  if (form && statusBox && submitBtn) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = new FormData(form);
      var payload = {
        name: fd.get('name') || '',
        company: fd.get('company') || '',
        phone: fd.get('phone') || '',
        email: fd.get('email') || '',
        service: fd.get('service') || '',
        message: fd.get('message') || '',
        consent: !!fd.get('consent'),
        csrf_token: fd.get('csrf_token') || '',
        website_url: fd.get('website_url') || ''
      };
      submitBtn.disabled = true;
      var origText = submitBtn.textContent;
      submitBtn.textContent = 'Sending Request...';
      statusBox.className = 'mt-4 hidden';

      fetch('/api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (data && (data.success || data.ok)) {
          statusBox.className = 'mt-4 rounded-xl bg-emerald-500/15 border border-emerald-500/30 p-3 text-xs font-semibold text-emerald-800';
          statusBox.textContent = data.message || 'Thank you! Your enquiry has been received by our engineering team.';
          form.reset();
        } else {
          statusBox.className = 'mt-4 rounded-xl bg-rose-500/15 border border-rose-500/30 p-3 text-xs font-semibold text-rose-800';
          statusBox.textContent = (data && data.error) || 'Could not submit right now. Please call +91 76399 30148.';
        }
      })
      .catch(function () {
        statusBox.className = 'mt-4 rounded-xl bg-rose-500/15 border border-rose-500/30 p-3 text-xs font-semibold text-rose-800';
        statusBox.textContent = 'Network error. Please call or WhatsApp +91 76399 30148.';
      })
      .finally(function () {
        submitBtn.disabled = false;
        submitBtn.textContent = origText;
      });
    });
  }
})();
</script>
