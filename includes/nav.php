<?php
$currentPath = $currentPath ?? '/';
$navLinks = [
    ['label' => 'Home', 'to' => '/'],
    ['label' => 'About', 'to' => '/about'],
    ['label' => 'Services', 'to' => '/services'],
    ['label' => 'Products', 'to' => '/products'],
    ['label' => 'Blogs', 'to' => '/blog'],
];
$isNavActive = function($to) use ($currentPath) {
    if ($to === '/') return $currentPath === '/';
    return strpos($currentPath, $to) === 0;
};
$isContact = $isNavActive('/contact');
?>
<!-- Top Precision Reading Progress Bar with Radiant Amber-Copper Glow -->
<div id="scroll-progress-bar" class="fixed top-0 left-0 right-0 h-[3px] origin-left z-[95] bg-gradient-to-r from-amber-400 via-orange-500 to-rose-500 shadow-[0_0_12px_rgba(245,158,11,0.8)]" style="transform: scaleX(0);"></div>

<!-- Main Navbar Header with High-Performance Glass Backdrop -->
<header
  id="main-navbar"
  style="background-image: linear-gradient(125deg, rgba(8, 11, 24, 0.96) 0%, rgba(18, 14, 34, 0.95) 25%, rgba(26, 15, 36, 0.95) 50%, rgba(16, 12, 30, 0.95) 75%, rgba(8, 11, 24, 0.96) 100%);"
  class="fixed top-0 left-0 right-0 z-[80] backdrop-blur-xl transition-all duration-300 select-none py-3 sm:py-5 border-b border-white/10 shadow-[0_8px_24px_rgba(0,0,0,0.3)]"
>
  <!-- Subtle Ambient Radial Light Accent -->
  <div class="absolute inset-0 overflow-hidden pointer-events-none -z-10">
    <div class="absolute top-0 left-1/4 w-96 h-24 bg-amber-500/10 rounded-full blur-3xl"></div>
    <div class="absolute top-0 right-1/4 w-96 h-24 bg-orange-600/10 rounded-full blur-3xl"></div>
  </div>

  <nav class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-12 flex items-center justify-between gap-3 sm:gap-6 relative z-10">
    <!-- Official Brand Logo -->
    <a href="/" class="group relative flex items-center shrink-0 select-none py-1">
      <div class="absolute -inset-2 bg-gradient-to-r from-amber-500/20 via-orange-600/15 to-transparent blur-xl rounded-full -z-10 opacity-70 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
      <div class="flex items-center shrink-0 transition-transform duration-300 group-hover:scale-[1.03]">
        <img
          src="/assets/img/dasa-wordmark.png"
          alt="DASA TECH"
          class="h-10 sm:h-12 md:h-13 w-auto object-contain drop-shadow-[0_2px_16px_rgba(235,110,40,0.4)]"
        />
      </div>
    </a>

    <!-- Center Navigation Island -->
    <div class="hidden lg:flex items-center gap-1 p-1 bg-white/[0.06] border border-white/10 rounded-full backdrop-blur-2xl shadow-[0_4px_24px_rgba(0,0,0,0.3)]">
      <?php foreach ($navLinks as $item): $active = $isNavActive($item['to']); ?>
        <a
          href="<?= $item['to'] ?>"
          class="relative px-5 py-2 rounded-full text-[14px] font-display transition-colors duration-200 select-none flex items-center justify-center <?= $active ? 'text-white font-bold' : 'text-slate-300 font-medium hover:text-white hover:bg-white/[0.08]' ?>"
        >
          <?php if ($active): ?>
            <span class="absolute inset-0 bg-white/15 border border-white/20 rounded-full shadow-[0_2px_12px_rgba(255,255,255,0.08),inset_0_1px_1px_rgba(255,255,255,0.25)] -z-10"></span>
          <?php endif; ?>
          <span class="relative z-10 transition-colors duration-200"><?= htmlspecialchars($item['label']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Right Area: Schedule Consultation CTA + Mobile Trigger -->
    <div class="flex items-center gap-3.5">
      <a
        href="/contact"
        class="hidden sm:inline-flex group relative items-center gap-2.5 px-6 py-2.5 rounded-full font-display text-sm font-bold text-white transition-all duration-300 hover:-translate-y-0.5 <?= $isContact ? 'bg-gradient-to-r from-amber-500 via-orange-600 to-rose-600 border-2 border-amber-300 shadow-[0_0_25px_rgba(245,158,11,0.5)]' : 'bg-gradient-to-r from-amber-500 via-orange-600 to-rose-600 hover:from-amber-400 hover:via-orange-500 hover:to-rose-500 border border-white/20 shadow-[0_0_20px_rgba(235,110,40,0.35)] hover:shadow-[0_0_30px_rgba(235,110,40,0.6)]' ?>"
      >
        <?php if ($isContact): ?>
          <span class="absolute bottom-0 inset-x-8 h-[2px] bg-gradient-to-r from-transparent via-amber-200 to-transparent opacity-90"></span>
        <?php endif; ?>
        <span class="relative z-10">Schedule Consultation</span>
        <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 transition-all duration-300 <?= $isContact ? 'bg-white text-orange-900 shadow-sm' : 'bg-white/20 text-white group-hover:scale-110' ?>">
          <?php if ($isContact): ?>
            <?= icon('check', 'w-3 h-3 stroke-[3]') ?>
          <?php else: ?>
            <?= icon('arrow-up-right', 'w-3.5 h-3.5 group-hover:rotate-45 transition-transform duration-300') ?>
          <?php endif; ?>
        </span>
      </a>

      <!-- Mobile Menu Trigger -->
      <button
        id="mobile-menu-toggle"
        type="button"
        class="lg:hidden p-2.5 rounded-xl border border-white/15 text-white bg-white/10 hover:bg-white/20 transition cursor-pointer shadow-xs backdrop-blur-md"
        aria-label="Toggle menu"
        aria-expanded="false"
      >
        <span id="mobile-menu-icon-open"><?= icon('menu', 'w-5 h-5') ?></span>
        <span id="mobile-menu-icon-close" class="hidden"><?= icon('x', 'w-5 h-5') ?></span>
      </button>
    </div>
  </nav>

  <!-- Mobile Drawer Menu -->
  <div
    id="mobile-drawer"
    class="hidden lg:hidden mx-3 sm:mx-4 mt-2 rounded-2xl sm:rounded-3xl p-4 sm:p-5 flex-col gap-3 max-h-[82vh] overflow-y-auto border border-amber-500/20 bg-[#120D16]/98 backdrop-blur-2xl shadow-2xl z-[100] text-white"
  >
    <div class="flex flex-col gap-1.5 pt-0.5">
      <?php foreach ($navLinks as $item): $active = $isNavActive($item['to']); ?>
        <a
          href="<?= $item['to'] ?>"
          class="py-2.5 px-4 rounded-xl text-sm sm:text-base font-display transition-all duration-200 flex items-center justify-between <?= $active ? 'bg-gradient-to-r from-amber-500/20 via-orange-500/20 to-rose-600/20 text-amber-300 font-bold border border-amber-500/40 shadow-xs' : 'text-slate-300 hover:text-white hover:bg-white/5 font-medium' ?>"
        >
          <span><?= htmlspecialchars($item['label']) ?></span>
          <?php if ($active): ?>
            <span class="w-2 h-2 rounded-full bg-amber-400 shadow-[0_0_10px_#f59e0b]"></span>
          <?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="pt-2.5 border-t border-white/10">
      <a
        href="/contact"
        class="w-full inline-flex items-center justify-center gap-2.5 py-3 px-5 rounded-xl font-display text-sm sm:text-base font-bold text-white transition-all text-center bg-gradient-to-r from-amber-500 via-orange-600 to-rose-600 hover:from-amber-400 hover:to-rose-500 border border-white/25 shadow-lg"
      >
        <span>Schedule Consultation</span>
        <?= icon('arrow-up-right', 'w-4 h-4') ?>
      </a>
    </div>
  </div>
</header>
