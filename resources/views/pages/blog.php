<?php
$pageTitle = 'Engineering & Architecture Journal | DASA TECH Blog';
$pageDescription = 'Explore how DASA TECH designs resilient ERPs, high-precision computer vision systems, edge IoT telemetry networks, and mission-critical cloud infrastructure in South India.';
$canonicalPath = '/blog';

include __DIR__ . '/../../layouts/header.php';

$BLOG_POSTS = [
    [
        'id' => 'current-erp-situation-south-india',
        'title' => 'The Current State of ERP in South India: Why Traditional Systems Are Failing and the Shift Toward Custom Cloud-IoT Architectures',
        'excerpt' => 'An in-depth analysis of how manufacturing, textile, school, and retail hubs across Tamil Nadu, Karnataka, and Andhra Pradesh are replacing fragmented desktop software with modern distributed ERPs.',
        'category' => 'Enterprise ERP',
        'icon' => 'database',
        'readTime' => '10 min read',
        'date' => 'Nov 10, 2026',
        'author' => 'Jeyawin D • Founder & CEO',
        'image' => '/assets/img/media/smart-garment-iot-factory.jpg',
        'tags' => ['South India ERP', 'Textile ERP', 'Manufacturing', 'GST E-Invoicing', 'IoT SCADA'],
        'featured' => true,
        'link' => '/blog/current-erp-situation-south-india',
    ],
    [
        'id' => 'ai-vision-defect-detection-pipeline',
        'title' => 'Architecting Real-Time AI Computer Vision for Factory Optical Defect Inspection',
        'excerpt' => 'How we engineered sub-40ms defect classification pipelines on assembly lines using edge TensorRT inference and high-speed industrial cameras.',
        'category' => 'AI & Vision',
        'icon' => 'cpu',
        'readTime' => '6 min read',
        'date' => 'Aug 28, 2026',
        'author' => 'Mithul PR • Architecture Lead',
        'image' => '/assets/img/media/ai-computer-vision.jpg',
        'tags' => ['Computer Vision', 'PyTorch', 'TensorRT', 'Edge Inference'],
        'featured' => false,
        'link' => '/blog/current-erp-situation-south-india',
    ],
    [
        'id' => 'offline-first-enterprise-erp-sync',
        'title' => 'Offline-First Database Synchronization in Multi-Branch Pharmacy & School ERPs',
        'excerpt' => 'Solving intermittent network challenges in tier-2 and tier-3 hospital and school deployments using event-driven delta replication and SQLite caching.',
        'category' => 'Enterprise ERP',
        'icon' => 'database',
        'readTime' => '8 min read',
        'date' => 'Aug 14, 2026',
        'author' => 'DASA Engineering Team',
        'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=90',
        'tags' => ['PostgreSQL', 'Delta Sync', 'Offline-First', 'Healthcare ERP'],
        'featured' => false,
        'link' => '/blog/current-erp-situation-south-india',
    ],
    [
        'id' => 'industrial-nfc-smart-factory-workflows',
        'title' => 'Eliminating Paper Job Slips: Touchless NFC Workstation Workflows in Manufacturing',
        'excerpt' => 'Replacing printed batch slips with ruggedized NFC tags and live shop-floor tablets for instant machine routing and stage verification.',
        'category' => 'Industrial IoT',
        'icon' => 'radio',
        'readTime' => '5 min read',
        'date' => 'Jul 30, 2026',
        'author' => 'Hardware & IoT Lab',
        'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=90',
        'tags' => ['NFC Tags', 'Smart Factory', 'SCADA', 'Shop Floor'],
        'featured' => false,
        'link' => '/blog/current-erp-situation-south-india',
    ],
    [
        'id' => 'securing-iot-telemetry-at-the-edge',
        'title' => 'Hardware-Rooted Telemetry: Securing Industrial Edge Gateways with Cryptographic Elements',
        'excerpt' => 'Implementing mutual TLS (mTLS), tamper-resistant key storage with ATECC608 chips, and encrypted MQTT transport across distributed telemetry meshes.',
        'category' => 'Security & IoT',
        'icon' => 'shield-check',
        'readTime' => '7 min read',
        'date' => 'Jul 12, 2026',
        'author' => 'Security Operations',
        'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=90',
        'tags' => ['mTLS', 'Hardware Security', 'MQTT', 'EdgeMesh'],
        'featured' => false,
        'link' => '/blog/current-erp-situation-south-india',
    ],
    [
        'id' => 'high-concurrency-pos-checkout-architecture',
        'title' => 'Engineering Sub-30-Second POS Cashier Workflows in Multi-Counter Supermarkets',
        'excerpt' => 'Optimizing barcode scanner ingestion, real-time GST tax computation, and thermal printer rasterization for high-rush retail counter performance.',
        'category' => 'Application Architecture',
        'icon' => 'trending-up',
        'readTime' => '4 min read',
        'date' => 'Jun 25, 2026',
        'author' => 'DASA Engineering Team',
        'image' => 'https://images.unsplash.com/photo-1556742049-0a67daf40955?auto=format&fit=crop&w=1200&q=90',
        'tags' => ['POS Systems', 'Retail Tech', 'GST Billing'],
        'featured' => false,
        'link' => '/blog/current-erp-situation-south-india',
    ],
];

$categories = ['All Topics', 'AI & Vision', 'Enterprise ERP', 'Industrial IoT', 'Security & IoT', 'Application Architecture'];
$featuredPost = $BLOG_POSTS[0];
?>
<style>
  /* Crisp GPU Text Rasterization & 3D Focal Zone Snap Rules */
  .blog-ambient-layer {
    opacity: 0.25;
    pointer-events: none;
  }
  .blog-3d-stage {
    perspective: 1400px;
  }
  .blog-3d-card {
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    text-rendering: optimizeLegibility;
    transform-style: flat;
    transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease, box-shadow 0.25s ease;
    will-change: transform;
  }
  .blog-3d-card.is-focal,
  .blog-clean-mode .blog-3d-card {
    transform: perspective(1400px) rotateX(0deg) rotateY(0deg) translate3d(0, 0, 0) !important;
  }
  /* High-Contrast Solid/Semi-Opaque Card Surface (WCAG AAA) */
  .blog-card-surface {
    background-color: rgba(255, 255, 255, 0.96);
    border: 1px solid #CBD5E1;
    color: #0F172A;
    backface-visibility: hidden;
    -webkit-font-smoothing: antialiased;
  }
  .blog-card-excerpt {
    color: #0F172A;
    font-size: 1rem;
    line-height: 1.7;
  }
  .blog-card-title {
    color: #0F172A;
    -webkit-font-smoothing: antialiased;
  }
  @media (max-width: 767px) {
    .blog-3d-stage {
      perspective: none !important;
    }
    .blog-3d-card {
      transform: none !important;
      will-change: auto;
    }
  }
</style>

<div id="blog-page-root" class="min-h-screen bg-[#FAF7F2] text-[#0F172A] relative overflow-hidden select-none">

  <!-- Dimmed 3D Background Grid / Ambient Particles (opacity: 0.25) -->
  <div class="blog-ambient-layer fixed inset-0 z-0 dot-pattern"></div>

  <!-- HEADER WITH TOP-RIGHT 3D / CLEAN READER VIEW TOGGLE -->
  <section class="relative z-10 pt-32 sm:pt-40 pb-12 px-6 sm:px-10 lg:px-16 max-w-[1440px] mx-auto space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
      <div class="space-y-5 max-w-3xl">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/95 border border-[#CBD5E1] text-amber-800 text-xs font-mono font-bold uppercase tracking-wider shadow-2xs">
          <?= icon('book-open', 'w-3.5 h-3.5 text-amber-600') ?>
          <span>ENGINEERING &amp; ARCHITECTURE JOURNAL</span>
        </div>

        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-[#0F172A] tracking-tight">
          Insights from the <span class="text-color-shift">DASA TECH</span> Engineering Lab
        </h1>

        <p class="text-[#0F172A] text-base sm:text-lg leading-[1.7] max-w-2xl">
          Explore how DASA TECH designs resilient ERPs, high-precision computer vision systems, edge IoT telemetry networks, and mission-critical cloud infrastructure.
        </p>
      </div>

      <!-- Top-Right 3D View / Clean Reader View Toggle Switch (Desktop & Tablet) -->
      <div class="hidden md:flex items-center gap-3 self-start lg:mt-2 p-2 rounded-2xl bg-white/95 border border-[#CBD5E1] shadow-sm shrink-0">
        <span id="blog-toggle-label-3d" class="text-xs font-mono font-bold px-2.5 py-1 rounded-xl bg-[#0F172A] text-[#F8FAFC] transition-colors">
          3D View
        </span>
        <button
          id="blog-view-toggle"
          type="button"
          role="switch"
          aria-checked="true"
          aria-label="Toggle between 3D View and Clean Reader View"
          class="relative w-12 h-6 rounded-full bg-amber-500 transition-colors cursor-pointer flex items-center px-1"
        >
          <span id="blog-toggle-knob" class="w-4 h-4 rounded-full bg-white shadow-md transform transition-transform translate-x-0"></span>
        </button>
        <span id="blog-toggle-label-clean" class="text-xs font-mono font-bold px-2.5 py-1 rounded-xl text-[#475569] transition-colors">
          Clean Reader View
        </span>
      </div>
    </div>

    <!-- Search & Filter -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pt-2">
      <div class="relative w-full md:max-w-md">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"><?= icon('search', 'w-4 h-4') ?></span>
        <input
          id="blog-search-input"
          type="text"
          placeholder="Search articles by keyword, architecture, or tag..."
          class="w-full pl-11 pr-4 py-3 rounded-full bg-white/95 border border-[#CBD5E1] focus:border-amber-500 outline-none text-base text-[#0F172A] shadow-xs"
        />
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <?php foreach ($categories as $idx => $cat): ?>
          <button
            type="button"
            data-blog-filter="<?= htmlspecialchars($cat) ?>"
            class="px-4 py-2 rounded-full text-xs font-mono font-bold transition-all cursor-pointer <?= $idx === 0 ? 'bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white shadow-md' : 'bg-white/95 border border-[#CBD5E1] text-[#0F172A] hover:border-amber-400' ?>"
          >
            <?= htmlspecialchars($cat) ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- FEATURED POST (3D Focal-Snap Enabled, High-Contrast Card) -->
  <section class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 pb-12 blog-3d-stage">
    <div class="text-xs font-mono font-bold text-amber-800 uppercase tracking-wider mb-4">FEATURED DEEP DIVE</div>
    <a
      href="<?= htmlspecialchars($featuredPost['link']) ?>"
      data-blog-3d-card
      class="blog-3d-card blog-card-surface group grid grid-cols-1 lg:grid-cols-12 rounded-3xl hover:border-amber-500 shadow-lg hover:shadow-2xl overflow-hidden"
    >
      <div class="lg:col-span-6 h-72 lg:h-auto relative overflow-hidden bg-slate-900">
        <img src="<?= htmlspecialchars($featuredPost['image']) ?>" alt="<?= htmlspecialchars($featuredPost['title']) ?>" class="w-full h-full object-cover" />
      </div>
      <div class="lg:col-span-6 p-7 sm:p-10 flex flex-col justify-between space-y-6 bg-white/95">
        <div class="space-y-4">
          <div class="flex flex-wrap items-center gap-3 text-xs font-mono text-[#334155] font-semibold">
            <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-300 text-amber-900 font-bold"><?= htmlspecialchars($featuredPost['category']) ?></span>
            <span><?= htmlspecialchars($featuredPost['date']) ?></span>
            <span>•</span>
            <span><?= htmlspecialchars($featuredPost['readTime']) ?></span>
          </div>
          <h2 class="blog-card-title font-display font-black text-2xl sm:text-3xl group-hover:text-amber-700 transition-colors leading-tight">
            <?= htmlspecialchars($featuredPost['title']) ?>
          </h2>
          <p class="blog-card-excerpt"><?= htmlspecialchars($featuredPost['excerpt']) ?></p>
        </div>
        <div class="flex items-center justify-between pt-4 border-t border-[#CBD5E1]">
          <span class="text-xs font-mono font-bold text-[#0F172A]"><?= htmlspecialchars($featuredPost['author']) ?></span>
          <span class="inline-flex items-center gap-2 text-sm font-display font-bold text-amber-800">
            <span>Read Full Analysis</span>
            <?= icon('arrow-right', 'w-4 h-4 group-hover:translate-x-1 transition-transform') ?>
          </span>
        </div>
      </div>
    </a>
  </section>

  <!-- ALL POSTS GRID -->
  <section class="relative z-10 max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 pb-24 blog-3d-stage">
    <div id="blog-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
      <?php foreach ($BLOG_POSTS as $post): ?>
        <a
          href="<?= htmlspecialchars($post['link']) ?>"
          data-blog-card
          data-blog-3d-card
          data-category="<?= htmlspecialchars($post['category']) ?>"
          data-search="<?= htmlspecialchars(strtolower($post['title'] . ' ' . $post['excerpt'] . ' ' . implode(' ', $post['tags']))) ?>"
          class="blog-3d-card blog-card-surface group rounded-3xl hover:border-amber-500 shadow-sm hover:shadow-xl overflow-hidden flex flex-col justify-between"
        >
          <div>
            <div class="h-48 overflow-hidden bg-slate-900 relative">
              <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" loading="lazy" class="w-full h-full object-cover" />
              <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#0F172A]/95 text-[#F8FAFC] text-[11px] font-mono font-bold border border-white/20">
                <?= htmlspecialchars($post['category']) ?>
              </span>
            </div>
            <div class="p-6 space-y-3 bg-white/95">
              <div class="flex items-center gap-2 text-xs font-mono text-[#334155] font-semibold">
                <span><?= htmlspecialchars($post['date']) ?></span>
                <span>•</span>
                <span><?= htmlspecialchars($post['readTime']) ?></span>
              </div>
              <h3 class="blog-card-title font-display font-black text-xl group-hover:text-amber-700 transition-colors leading-snug">
                <?= htmlspecialchars($post['title']) ?>
              </h3>
              <p class="blog-card-excerpt line-clamp-3"><?= htmlspecialchars($post['excerpt']) ?></p>
            </div>
          </div>
          <div class="px-6 pb-6 pt-3 border-t border-[#E2E8F0] bg-white/95 flex items-center justify-between text-xs font-mono text-amber-800 font-bold">
            <span><?= htmlspecialchars($post['author']) ?></span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <?php include __DIR__ . '/../partials/cta.php'; ?>
</div>
<?php include __DIR__ . '/../../layouts/footer.php'; ?>
