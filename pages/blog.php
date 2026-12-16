<?php
require_once __DIR__ . '/../data/blog-posts.php';
require_once __DIR__ . '/../includes/seo.php';

$pageTitle = 'Technology & Engineering Insights | DASA TECH Blog';
$pageDescription = 'Explore DASA TECH engineering deep-dives on Custom ERP, Industrial RFID & IoT, Multilingual AI Voice CRM, Smart Home Energy, and B2B FinOps architectures.';
$canonicalPath = '/blog';
$extraSchemas = [
    seo_breadcrumb_schema([
        ['name' => 'Home', 'url' => 'https://dasatech.in/'],
        ['name' => 'Engineering Blog', 'url' => 'https://dasatech.in/blog'],
    ]),
];

include __DIR__ . '/../includes/header.php';

$categories = ['All', 'Industrial IoT & ERP', 'AI & Voice Automation', 'Smart Infrastructure', 'FinOps & SaaS'];
?>
<main class="min-h-screen bg-[#090B10] text-[#F8FAFC] relative overflow-x-clip select-none">

  <!-- Subtle Architectural Grid Background -->
  <div class="fixed inset-0 pointer-events-none opacity-25 z-0" style="background-image: linear-gradient(rgba(37, 99, 235, 0.14) 1px, transparent 1px), linear-gradient(90deg, rgba(37, 99, 235, 0.14) 1px, transparent 1px); background-size: 56px 56px; mask-image: radial-gradient(ellipse 85% 75% at 50% 25%, black 35%, transparent 100%);"></div>

  <!-- 1. EXECUTIVE 3D HERO + INTERACTIVE 3D TECH NODE CANVAS -->
  <section class="relative z-10 pt-32 sm:pt-40 pb-14 px-6 sm:px-10 lg:px-16 max-w-[1440px] mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

      <div class="lg:col-span-7 space-y-6">
        <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-[#2563EB]/15 border border-[#2563EB]/40 text-blue-300 text-xs font-mono font-bold uppercase tracking-wider">
          <span class="w-2 h-2 rounded-full bg-[#10B981] animate-pulse"></span>
          <span>TECHNOLOGY &amp; ENGINEERING INSIGHTS</span>
        </div>

        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.08]">
          Architecting <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#2563EB] via-cyan-400 to-[#10B981]">Enterprise ERP, IoT &amp; AI</span> at Scale
        </h1>

        <p class="text-slate-300 text-base sm:text-lg max-w-2xl leading-relaxed">
          Deep-dive engineering blueprints from DASA TECH (Erode, India) covering UHF RFID garment tracking, Tamil/Tanglish voice AI pipelines, offline Zigbee energy gateways, and zero-leakage FinOps.
        </p>

        <!-- Search Input -->
        <div class="max-w-xl pt-1">
          <div class="relative">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"><?= icon('search', 'w-4 h-4') ?></span>
            <input
              id="blog-search-input"
              type="text"
              placeholder="Search articles by architecture, RFID, AI, FinOps..."
              class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-white/[0.05] border border-white/15 focus:border-[#2563EB] outline-none text-sm text-white placeholder-slate-400 backdrop-blur-md"
            />
          </div>
        </div>
      </div>

      <!-- Interactive 3D Tech Node Wireframe Canvas -->
      <div class="lg:col-span-5 flex flex-col items-center">
        <div class="relative w-full max-w-[420px] h-[280px] sm:h-[320px] rounded-3xl bg-white/[0.03] border border-white/10 backdrop-blur-xl overflow-hidden shadow-[0_20px_70px_rgba(37,99,235,0.18)] flex flex-col justify-between p-4">
          <div class="flex items-center justify-between text-[11px] font-mono z-10">
            <span class="text-slate-400">3D ARCHITECTURE TELEMETRY</span>
            <span id="tech-node-label" class="text-[#10B981] font-bold">ERP + IOT + AI MESH</span>
          </div>
          <canvas id="tech-node-3d" class="absolute inset-0 w-full h-full pointer-events-auto cursor-grab active:cursor-grabbing"></canvas>
          <div class="flex items-center justify-between text-[10px] font-mono text-slate-400 z-10 pointer-events-none">
            <span>DRAG TO ROTATE • SCROLL SYNCED</span>
            <span class="text-blue-400">WEBGL / 60FPS</span>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- 2. FLOATING 3D READING PROGRESS & CATEGORY DOCK -->
  <nav aria-label="Blog Categories" class="sticky top-16 sm:top-20 z-30 border-y border-white/10 bg-[#090B10]/90 backdrop-blur-xl">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-3 flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0 scrollbar-none">
        <?php foreach ($categories as $idx => $cat): ?>
          <button
            type="button"
            data-blog-filter="<?= htmlspecialchars($cat) ?>"
            class="px-4 py-1.5 rounded-full text-xs font-mono font-bold transition-all shrink-0 cursor-pointer <?= $idx === 0 ? 'bg-[#2563EB] text-white shadow-lg shadow-blue-600/30' : 'bg-white/[0.05] border border-white/10 text-slate-300 hover:text-white hover:border-[#2563EB]/60' ?>"
          >
            <?= htmlspecialchars($cat) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="hidden md:flex items-center gap-4 text-[11px] font-mono text-slate-400">
        <span>DEPTH: <strong id="hud-scroll-pct" class="text-[#10B981]">0%</strong></span>
        <span>•</span>
        <span><strong id="hud-article-count"><?= count($BLOG_ARTICLES) ?></strong> TECHNICAL PAPERS</span>
      </div>
    </div>
  </nav>

  <!-- 3. CRAWLABLE HYBRID 3D Z-AXIS DEPTH TUNNEL STAGE -->
  <section class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-16 pb-24">
    <div id="blog-3d-stage" class="blog-3d-perspective grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-10">
      <?php foreach ($BLOG_ARTICLES as $idx => $post): ?>
        <article
          data-blog-card
          data-3d-card
          data-index="<?= $idx ?>"
          data-category="<?= htmlspecialchars($post['category']) ?>"
          data-search="<?= htmlspecialchars(strtolower($post['title'] . ' ' . $post['excerpt'] . ' ' . implode(' ', $post['keywords']))) ?>"
          class="blog-3d-card group rounded-3xl bg-[#111520]/90 border border-white/10 hover:border-[#2563EB]/70 shadow-[0_24px_60px_rgba(0,0,0,0.45)] overflow-hidden flex flex-col justify-between transition-colors duration-300"
        >
          <a href="/blog/<?= htmlspecialchars($post['slug']) ?>" class="block flex-1">
            <div class="relative h-56 sm:h-64 overflow-hidden bg-slate-950">
              <img
                src="<?= htmlspecialchars($post['image']) ?>"
                alt="<?= htmlspecialchars($post['title']) ?>"
                loading="<?= $idx < 2 ? 'eager' : 'lazy' ?>"
                class="w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-700"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-[#111520] via-[#111520]/30 to-transparent"></div>
              <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
                <span class="px-3 py-1 rounded-full bg-[#090B10]/85 border border-[#2563EB]/50 text-blue-300 text-[10px] font-mono font-bold uppercase tracking-wider backdrop-blur-md">
                  <?= htmlspecialchars($post['category']) ?>
                </span>
                <span class="px-2.5 py-1 rounded-full bg-[#090B10]/85 border border-[#10B981]/40 text-[#10B981] text-[10px] font-mono font-bold backdrop-blur-md">
                  <?= htmlspecialchars($post['readTime']) ?>
                </span>
              </div>
            </div>

            <div class="p-7 sm:p-8 space-y-4">
              <div class="flex items-center gap-2 text-[11px] font-mono text-slate-400">
                <span>0<?= $idx + 1 ?></span>
                <span>•</span>
                <time datetime="<?= htmlspecialchars($post['isoDate']) ?>"><?= htmlspecialchars($post['date']) ?></time>
                <span>•</span>
                <span><?= htmlspecialchars($post['authorName']) ?></span>
              </div>

              <h2 class="font-display font-black text-xl sm:text-2xl text-white group-hover:text-blue-300 transition-colors leading-snug">
                <?= htmlspecialchars($post['title']) ?>
              </h2>

              <p class="text-sm text-slate-300 leading-relaxed line-clamp-3">
                <?= htmlspecialchars($post['excerpt']) ?>
              </p>

              <div class="flex flex-wrap gap-1.5 pt-1">
                <?php foreach (array_slice($post['keywords'], 0, 3) as $kw): ?>
                  <span class="text-[10px] font-mono text-slate-300 bg-white/[0.05] border border-white/10 px-2.5 py-1 rounded-lg">
                    <?= htmlspecialchars($kw) ?>
                  </span>
                <?php endforeach; ?>
              </div>
            </div>
          </a>

          <div class="px-7 sm:px-8 pb-7 pt-3 border-t border-white/10 flex items-center justify-between gap-4">
            <a href="/blog/<?= htmlspecialchars($post['slug']) ?>" class="inline-flex items-center gap-2 text-xs font-display font-bold text-[#10B981] hover:text-emerald-300 transition-colors">
              <span>Read Technical Paper</span>
              <?= icon('arrow-right', 'w-4 h-4 group-hover:translate-x-1 transition-transform') ?>
            </a>
            <a
              href="<?= htmlspecialchars($post['productLink']) ?>"
              <?= strpos($post['productLink'], 'http') === 0 ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
              class="text-[11px] font-mono text-blue-300 hover:text-white underline underline-offset-4"
            >
              Product Architecture ↗
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- Legacy South India ERP Analysis Banner -->
    <div class="mt-14 p-7 sm:p-9 rounded-3xl bg-gradient-to-r from-[#111520] via-[#151D2E] to-[#111520] border border-[#2563EB]/30 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
      <div class="space-y-2 max-w-2xl">
        <div class="text-[11px] font-mono font-bold text-[#10B981] uppercase tracking-wider">REGIONAL INDUSTRY REPORT</div>
        <h3 class="font-display font-black text-xl sm:text-2xl text-white">The Current State of ERP in South India: Traditional vs Cloud-IoT</h3>
        <p class="text-sm text-slate-300">Our comprehensive regional analysis covering Tirupur, Erode, Coimbatore, Chennai, and Bengaluru industrial corridors.</p>
      </div>
      <a href="/blog/current-erp-situation-south-india" class="px-6 py-3 rounded-full bg-[#2563EB] hover:bg-blue-500 text-white font-display font-bold text-xs sm:text-sm shrink-0 transition shadow-lg shadow-blue-600/30">
        Read Regional Report →
      </a>
    </div>
  </section>

</main>

<script src="/assets/js/blog3d.js?v=20261216" defer></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
