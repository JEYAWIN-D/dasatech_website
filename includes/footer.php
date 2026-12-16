</div><!-- /.flex-grow -->

<?php include __DIR__ . '/chatbot.php'; ?>

<footer class="bg-[#0E0A12] text-slate-400 border-t border-amber-500/15 pt-16 pb-10 select-none relative overflow-hidden">
  <!-- Subtle Luxury Ambient Glow -->
  <div class="absolute top-0 left-1/2 -translate-x-1/2 w-96 h-24 bg-gradient-to-r from-amber-500/10 via-orange-600/10 to-transparent blur-3xl pointer-events-none"></div>
  <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 pb-12">
      <!-- Column 1: DASA TECH Brand & Bio -->
      <div class="lg:col-span-4 space-y-5">
        <a href="/" class="inline-flex items-center group select-none">
          <img
            src="/assets/img/dasa-wordmark.png"
            alt="DASA TECH"
            class="h-10 sm:h-12 w-auto object-contain drop-shadow-[0_2px_14px_rgba(235,110,40,0.3)] group-hover:scale-105 transition-transform"
          />
        </a>
        <p class="text-sm text-slate-400 leading-relaxed max-w-sm font-normal">
          Engineering proprietary enterprise software, real-time AI computer vision, industrial workflow automation, and tailored digital solutions.
        </p>
        <div class="flex items-center gap-3 pt-1">
          <a
            href="https://www.linkedin.com/in/jeyawin-d/"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="LinkedIn"
            class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#0A66C2] text-white flex items-center justify-center transition-all duration-200 hover:scale-110 shadow-xs"
            title="LinkedIn"
          >
            <?= icon('linkedin', 'w-3.5 h-3.5') ?>
          </a>
          <a
            href="https://signal.me/#u/dasatech.99"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Signal"
            class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#3A76F0] text-white flex items-center justify-center transition-all duration-200 hover:scale-110 shadow-xs"
            title="Connect on Signal: @dasatech.99"
          >
            <?= signal_icon('w-3.5 h-3.5') ?>
          </a>
        </div>
      </div>

      <!-- Column 2: SERVICES -->
      <div class="lg:col-span-3 space-y-4">
        <h4 class="font-display font-bold text-sm text-white uppercase tracking-wider">SERVICES</h4>
        <ul class="space-y-3 text-sm font-normal">
          <li><a href="/services/custom-erp" class="hover:text-white transition-colors duration-200">Custom ERP Development</a></li>
          <li><a href="/services/ai-solutions" class="hover:text-white transition-colors duration-200">AI &amp; Computer Vision</a></li>
          <li><a href="/services/iot-solutions" class="hover:text-white transition-colors duration-200">Industrial Automation</a></li>
          <li><a href="/services/web-mobile" class="hover:text-white transition-colors duration-200">Web &amp; Mobile Apps</a></li>
          <li><a href="/services/software-development" class="hover:text-white transition-colors duration-200">Cloud &amp; DevOps</a></li>
          <li><a href="/services/digital-marketing" class="hover:text-white transition-colors duration-200">Digital Marketing</a></li>
        </ul>
      </div>

      <!-- Column 3: COMPANY -->
      <div class="lg:col-span-2 space-y-4">
        <h4 class="font-display font-bold text-sm text-white uppercase tracking-wider">COMPANY</h4>
        <ul class="space-y-3 text-sm font-normal">
          <li><a href="/about" class="hover:text-white transition-colors duration-200">About Us</a></li>
          <li><a href="/services" class="hover:text-white transition-colors duration-200">Services</a></li>
          <li><a href="/products" class="hover:text-white transition-colors duration-200">Products</a></li>
          <li><a href="/projects" class="hover:text-white transition-colors duration-200">Case Studies</a></li>
          <li><a href="/careers" class="hover:text-white transition-colors duration-200">Careers</a></li>
          <li><a href="/blog" class="hover:text-white transition-colors duration-200">Blog</a></li>
        </ul>
      </div>

      <!-- Column 4: CONTACT -->
      <div class="lg:col-span-3 space-y-4">
        <h4 class="font-display font-bold text-sm text-white uppercase tracking-wider">CONTACT</h4>
        <ul class="space-y-3.5 text-sm font-normal">
          <li>
            <a
              href="https://signal.me/#u/dasatech.99"
              target="_blank"
              rel="noreferrer"
              class="flex items-center gap-3 text-slate-300 hover:text-white transition-colors group"
            >
              <?= signal_icon('w-4 h-4 text-[#3A76F0] shrink-0 group-hover:scale-110 transition-transform') ?>
              <span>@dasatech.99 (Signal)</span>
            </a>
          </li>
          <li>
            <a href="/contact" class="flex items-center gap-3 text-slate-300 hover:text-amber-300 transition-colors group">
              <?= icon('arrow-right', 'w-4 h-4 text-amber-400 shrink-0 group-hover:translate-x-0.5 transition-transform') ?>
              <span>Consultation Portal</span>
            </a>
          </li>
          <li class="flex items-start gap-3 text-slate-300">
            <?= icon('map-pin', 'w-4 h-4 text-amber-400 shrink-0 mt-0.5') ?>
            <span>Erode, Tamil Nadu, India</span>
          </li>
        </ul>
      </div>
    </div>

    <!-- Bottom Centered Copyright Bar -->
    <div class="border-t border-white/10 pt-8 text-center text-xs text-slate-400 font-normal">
      <p>
        &copy; <?= date('Y') ?> DASA TECH. All rights reserved.
        <a href="/privacy" class="hover:text-white underline underline-offset-4 transition-colors">Privacy Policy</a>
        &amp;
        <a href="/terms" class="hover:text-white underline underline-offset-4 transition-colors">Terms of Services</a>
      </p>
    </div>
  </div>
</footer>

<script src="/assets/js/main.js?v=20261209" defer></script>
</body>
</html>
