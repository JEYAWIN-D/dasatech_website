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
<div id="scroll-progress-bar" class="fixed top-0 left-0 right-0 h-[3px] origin-left z-[95] bg-gradient-to-r from-amber-400 via-orange-500 to-rose-500 shadow-[0_0_12px_rgba(245,158,11,0.8)]" style="transform: scaleX(0);"></div>

<header
  id="main-navbar"
  style="background-image: linear-gradient(125deg, rgba(8, 11, 24, 0.96) 0%, rgba(18, 14, 34, 0.95) 25%, rgba(26, 15, 36, 0.95) 50%, rgba(16, 12, 30, 0.95) 75%, rgba(8, 11, 24, 0.96) 100%);"
  class="fixed top-0 left-0 right-0 z-[80] backdrop-blur-xl transition-all duration-300 select-none py-3 sm:py-4 border-b border-white/10 shadow-[0_8px_24px_rgba(0,0,0,0.3)]"
>
  <nav class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-12 flex items-center justify-between gap-3 relative z-10">
    <!-- Brand Logo -->
    <a href="/" class="group relative flex items-center shrink-0 select-none py-1">
      <div class="flex items-center shrink-0 transition-transform duration-300 group-hover:scale-[1.03]">
        <img
          src="/assets/img/brand/dasa-wordmark.png"
          alt="DASA TECH Software Solutions Logo"
          class="h-9 sm:h-11 md:h-12 w-auto object-contain drop-shadow-[0_2px_16px_rgba(235,110,40,0.4)]"
        />
      </div>
    </a>

    <!-- Center Navigation Island -->
    <div class="hidden lg:flex items-center gap-1 p-1 bg-white/[0.06] border border-white/10 rounded-full backdrop-blur-2xl shadow-[0_4px_24px_rgba(0,0,0,0.3)]">
      <?php foreach ($navLinks as $item): $active = $isNavActive($item['to']); ?>
        <a
          href="<?= $item['to'] ?>"
          class="relative px-4 xl:px-5 py-2 rounded-full text-[14px] font-display transition-colors duration-200 select-none flex items-center justify-center <?= $active ? 'text-white font-bold' : 'text-slate-300 font-medium hover:text-white hover:bg-white/[0.08]' ?>"
        >
          <?php if ($active): ?>
            <span class="absolute inset-0 bg-white/15 border border-white/20 rounded-full shadow-[0_2px_12px_rgba(255,255,255,0.08),inset_0_1px_1px_rgba(255,255,255,0.25)] -z-10"></span>
          <?php endif; ?>
          <span class="relative z-10"><?= htmlspecialchars($item['label']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Right Area: Phone + CTA + Mobile Trigger -->
    <div class="flex items-center gap-2.5 sm:gap-3">
      <a
        href="tel:+917639930148"
        class="hidden xl:inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/[0.06] hover:bg-white/15 border border-white/15 text-amber-300 hover:text-white font-mono text-xs font-bold transition-all"
        aria-label="Call DASA TECH at +91 76399 30148"
      >
        <?= icon('phone', 'w-3.5 h-3.5 text-amber-400') ?>
        <span>+91 76399 30148</span>
      </a>

      <a
        href="/contact"
        class="hidden sm:inline-flex group relative items-center gap-2 px-5 py-2.5 rounded-full font-display text-xs sm:text-sm font-bold text-white transition-all duration-300 hover:-translate-y-0.5 <?= $isContact ? 'bg-gradient-to-r from-amber-500 via-orange-600 to-rose-600 border-2 border-amber-300' : 'bg-gradient-to-r from-amber-500 via-orange-600 to-rose-600 hover:from-amber-400 hover:to-rose-500 border border-white/20 shadow-[0_0_20px_rgba(235,110,40,0.35)]' ?>"
      >
        <span>Schedule Consultation</span>
        <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 bg-white/20 text-white">
          <?= icon($isContact ? 'check' : 'arrow-up-right', 'w-3.5 h-3.5') ?>
        </span>
      </a>

      <button
        id="mobile-menu-toggle"
        type="button"
        class="lg:hidden p-2.5 rounded-xl border border-white/15 text-white bg-white/10 hover:bg-white/20 transition cursor-pointer backdrop-blur-md"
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
    class="hidden lg:hidden mx-3 sm:mx-4 mt-2 rounded-2xl p-4 flex-col gap-3 max-h-[82vh] overflow-y-auto border border-amber-500/20 bg-[#120D16]/98 backdrop-blur-2xl shadow-2xl z-[100] text-white"
  >
    <div class="flex flex-col gap-1.5">
      <?php foreach ($navLinks as $item): $active = $isNavActive($item['to']); ?>
        <a
          href="<?= $item['to'] ?>"
          class="py-2.5 px-4 rounded-xl text-sm font-display transition-all flex items-center justify-between <?= $active ? 'bg-gradient-to-r from-amber-500/20 to-rose-600/20 text-amber-300 font-bold border border-amber-500/40' : 'text-slate-300 hover:text-white hover:bg-white/5 font-medium' ?>"
        >
          <span><?= htmlspecialchars($item['label']) ?></span>
          <?php if ($active): ?><span class="w-2 h-2 rounded-full bg-amber-400"></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
      <a href="/digital-marketing" class="py-2.5 px-4 rounded-xl text-sm font-display text-slate-300 hover:text-white hover:bg-white/5">Digital Marketing &amp; SEO</a>
      <a href="/home-automation" class="py-2.5 px-4 rounded-xl text-sm font-display text-slate-300 hover:text-white hover:bg-white/5">Smart Home Automation</a>
    </div>

    <div class="pt-2.5 border-t border-white/10 flex flex-col gap-2">
      <a href="tel:+917639930148" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-white/10 border border-white/15 font-mono text-xs font-bold text-amber-300">
        <?= icon('phone', 'w-4 h-4') ?>
        <span>Call +91 76399 30148</span>
      </a>
      <a href="/contact" class="w-full inline-flex items-center justify-center gap-2 py-3 px-5 rounded-xl font-display text-sm font-bold text-white bg-gradient-to-r from-amber-500 via-orange-600 to-rose-600">
        <span>Schedule Consultation</span>
        <?= icon('arrow-up-right', 'w-4 h-4') ?>
      </a>
    </div>
  </div>
</header>
