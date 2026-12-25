<?php
$pageTitle = 'Contact DASA TECH — Schedule Enterprise Software & ERP Consultation';
$pageDescription = 'Connect with DASA TECH in Erode, Tamil Nadu. Scope your custom ERP, DASA EXPENCES, AI computer vision, or industrial IoT project and connect via Signal @dasatech.99 or +91 76399 30148.';
$canonicalPath = '/contact';

include __DIR__ . '/../../layouts/header.php';

$ESTIMATOR_PROJECTS = [
    ['id' => 'dasa-expenses', 'category' => 'FINTECH SAAS', 'title' => 'DASA EXPENCES Platform', 'img' => 'https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=600&q=85'],
    ['id' => 'pharmacy-erp', 'category' => 'HEALTHCARE ERP', 'title' => 'Pharmacy & Clinical ERP', 'img' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=600&q=85'],
    ['id' => 'textile-erp', 'category' => 'TEXTILE IOT', 'title' => 'IoT Textile & Factory ERP', 'img' => '/assets/img/media/textile-iot-erp.jpg'],
    ['id' => 'school-erp', 'category' => 'EDUCATION', 'title' => 'EduCore Campus ERP', 'img' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=600&q=85'],
    ['id' => 'warehouse-wms', 'category' => 'LOGISTICS', 'title' => 'Warehouse WMS Hub', 'img' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=600&q=85'],
    ['id' => 'snapflow-ai', 'category' => 'AI VISION', 'title' => 'SnapFlow Studio AI', 'img' => 'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?auto=format&fit=crop&w=600&q=85'],
    ['id' => 'ecommerce', 'category' => 'RETAIL', 'title' => 'Headless CommerceEngine', 'img' => 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&w=600&q=85'],
    ['id' => 'smart-home', 'category' => 'AUTOMATION', 'title' => 'SmartHome & Office IoT', 'img' => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=600&q=85'],
    ['id' => 'agri-iot', 'category' => 'AGRITECH', 'title' => 'AgriSmart Solar Telemetry', 'img' => 'https://images.unsplash.com/photo-1586771107445-d3ca888129ff?auto=format&fit=crop&w=600&q=85'],
    ['id' => 'digital-growth', 'category' => 'MARKETING', 'title' => 'SEO & Brand Growth', 'img' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=600&q=85'],
];
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] select-none">

  <!-- HERO -->
  <section class="relative pt-32 sm:pt-40 pb-16 bg-[#0E0A12] text-white border-b border-amber-500/20 overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="/assets/img/services/crm-automation.jpg" alt="Contact DASA TECH Engineering Consultation" class="w-full h-full object-cover opacity-35" />
      <div class="absolute inset-0 bg-gradient-to-t from-[#0E0A12] via-[#0E0A12]/75 to-[#0E0A12]/45"></div>
    </div>
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10 space-y-5">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span>DIRECT ENGINEERING CONSULTATION</span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl text-white tracking-tight max-w-4xl leading-tight">
        Scope Your <span class="text-color-shift">Technology Architecture</span>
      </h1>
      <p class="text-slate-300 text-base sm:text-lg max-w-2xl leading-relaxed">
        Select the software solutions or automation systems you need below, attach them to your inquiry, or connect immediately with our team on Signal or phone.
      </p>

      <!-- Direct Channels -->
      <div class="flex flex-wrap items-center gap-4 pt-3">
        <a href="https://signal.me/#u/dasatech.99" target="_blank" rel="noreferrer" class="inline-flex items-center gap-2.5 px-5 py-3 rounded-2xl bg-[#3A76F0] hover:bg-[#2F65D6] text-white font-mono text-xs font-bold shadow-lg transition">
          <?= signal_icon('w-4 h-4') ?>
          <span>Signal: @dasatech.99</span>
        </a>
        <a href="tel:+917639930148" class="inline-flex items-center gap-2.5 px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/15 text-white font-mono text-xs font-bold transition">
          <?= icon('phone', 'w-4 h-4 text-amber-400') ?>
          <span>+91 76399 30148</span>
        </a>
        <div class="inline-flex items-center gap-2 px-4 py-3 rounded-2xl bg-white/[0.04] border border-white/10 text-slate-300 font-mono text-xs">
          <?= icon('map-pin', 'w-4 h-4 text-amber-400') ?>
          <span>Erode, Tamil Nadu, India</span>
        </div>
      </div>
    </div>
  </section>

  <!-- INTERACTIVE SOLUTION SELECTOR -->
  <section class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-12">
    <div class="relative rounded-[28px] p-6 sm:p-8 lg:p-10 bg-[#0B0F1D] border border-slate-800 shadow-[0_20px_50px_rgba(15,23,42,0.2)] space-y-7 text-white overflow-hidden" data-solution-estimator>
      <div class="absolute top-0 inset-x-0 h-[2px] bg-gradient-to-r from-transparent via-amber-500/80 to-transparent pointer-events-none"></div>

      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5 border-b border-white/10 pb-6">
        <div class="space-y-2.5 max-w-2xl">
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-display font-semibold tracking-wide uppercase">
            <?= icon('sparkles', 'w-3.5 h-3.5 text-amber-300') ?>
            <span>Select Solutions For Your Inquiry</span>
          </div>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-white font-display tracking-tight">
            Which <span class="bg-gradient-to-r from-amber-300 via-orange-300 to-rose-300 bg-clip-text text-transparent">software solutions</span> are you interested in?
          </h2>
          <p class="text-slate-300 text-sm">Click any cards below to attach them to your consultation brief.</p>
        </div>

        <div class="px-4 py-2 rounded-full font-mono text-xs font-bold border bg-amber-500/15 border-amber-400/40 text-amber-200 flex items-center gap-2 shrink-0">
          <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
          <span id="estimator-count">0 Selected</span>
        </div>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5 sm:gap-4">
        <?php foreach ($ESTIMATOR_PROJECTS as $proj): ?>
          <button
            type="button"
            data-estimator-card="<?= htmlspecialchars($proj['title']) ?>"
            class="rounded-2xl text-left border flex flex-col justify-between overflow-hidden cursor-pointer relative transition-all duration-200 bg-[#13192B] hover:bg-[#182138] border-white/10 hover:border-amber-400/60"
          >
            <div class="relative h-28 w-full overflow-hidden bg-slate-950">
              <img src="<?= htmlspecialchars($proj['img']) ?>" alt="<?= htmlspecialchars($proj['title']) ?>" loading="lazy" class="w-full h-full object-cover" />
              <div class="absolute inset-0 bg-gradient-to-t from-[#13192B] via-transparent to-transparent"></div>
              <div data-card-check class="hidden absolute top-2.5 right-2.5 w-6 h-6 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white items-center justify-center shadow-lg">
                <?= icon('check', 'w-3.5 h-3.5 stroke-[3]') ?>
              </div>
            </div>
            <div class="p-3 space-y-1 flex-1 bg-[#13192B]">
              <div class="text-[10px] font-mono text-amber-400 uppercase tracking-wider font-bold truncate"><?= htmlspecialchars($proj['category']) ?></div>
              <h4 class="font-display font-bold text-xs sm:text-[13px] text-slate-100 leading-snug"><?= htmlspecialchars($proj['title']) ?></h4>
            </div>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- MAIN CONSULTATION FORM -->
  <?php include __DIR__ . '/../partials/cta.php'; ?>
</div>
<?php include __DIR__ . '/../../layouts/footer.php'; ?>
