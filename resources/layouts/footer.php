</div><!-- /.flex-grow -->

<?php include __DIR__ . '/../views/partials/chatbot.php'; ?>

<!-- Mobile Sticky Contact Bar -->
<div class="md:hidden fixed bottom-0 inset-x-0 z-[85] bg-[#0E0A12]/95 backdrop-blur-xl border-t border-amber-500/25 px-3 py-2 flex items-center justify-between gap-2 shadow-[0_-8px_30px_rgba(0,0,0,0.4)]">
  <a
    href="tel:+917639930148"
    class="flex-1 py-2.5 px-3 rounded-xl bg-white/10 border border-white/15 text-white font-mono text-xs font-bold flex items-center justify-center gap-1.5"
  >
    <?= icon('phone', 'w-3.5 h-3.5 text-amber-400') ?>
    <span>Call</span>
  </a>
  <a
    href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20would%20like%20to%20discuss%20a%20project."
    target="_blank"
    rel="noopener noreferrer"
    class="flex-1 py-2.5 px-3 rounded-xl bg-[#25D366] text-[#052e16] font-display text-xs font-bold flex items-center justify-center gap-1.5"
  >
    <?= whatsapp_icon('w-3.5 h-3.5') ?>
    <span>WhatsApp</span>
  </a>
  <a
    href="/contact"
    class="flex-1 py-2.5 px-3 rounded-xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display text-xs font-bold flex items-center justify-center gap-1.5"
  >
    <span>Enquire</span>
    <?= icon('arrow-right', 'w-3.5 h-3.5') ?>
  </a>
</div>

<footer class="bg-[#0E0A12] text-slate-400 border-t border-amber-500/15 pt-16 pb-20 md:pb-10 select-none relative overflow-hidden">
  <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 pb-12">
      <!-- Column 1: Brand -->
      <div class="lg:col-span-4 space-y-5">
        <a href="/" class="inline-flex items-center group select-none">
          <img
            src="/assets/img/brand/dasa-wordmark.png"
            alt="DASA TECH Software Solutions Logo"
            class="h-10 sm:h-12 w-auto object-contain drop-shadow-[0_2px_14px_rgba(235,110,40,0.3)]"
          />
        </a>
        <p class="text-sm text-slate-400 leading-relaxed max-w-sm font-normal">
          DASA TECH Software Solutions — Engineering custom ERPs, web &amp; mobile apps, industrial IoT, smart home automation, and SEO/GEO/AEO digital growth from Erode, Tamil Nadu.
        </p>
        <div class="flex items-center gap-3 pt-1">
          <a href="https://www.linkedin.com/in/jeyawin-d/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#0A66C2] text-white flex items-center justify-center transition-all">
            <?= icon('linkedin', 'w-3.5 h-3.5') ?>
          </a>
          <a href="https://wa.me/917639930148" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#25D366] hover:text-black text-white flex items-center justify-center transition-all">
            <?= whatsapp_icon('w-3.5 h-3.5') ?>
          </a>
          <a href="https://signal.me/#u/dasatech.99" target="_blank" rel="noopener noreferrer" aria-label="Signal" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#3A76F0] text-white flex items-center justify-center transition-all">
            <?= signal_icon('w-3.5 h-3.5') ?>
          </a>
        </div>
      </div>

      <!-- Column 2: SERVICES -->
      <div class="lg:col-span-3 space-y-4">
        <h4 class="font-display font-bold text-sm text-white uppercase tracking-wider">BUILD • AUTOMATE • GROW</h4>
        <ul class="space-y-2.5 text-sm font-normal">
          <li><a href="/services/custom-erp" class="hover:text-white transition-colors">Custom ERP Development</a></li>
          <li><a href="/services/web-mobile" class="hover:text-white transition-colors">Web &amp; Mobile Apps</a></li>
          <li><a href="/home-automation" class="hover:text-white transition-colors">Smart Home Automation</a></li>
          <li><a href="/industrial-automation" class="hover:text-white transition-colors">Industrial IoT &amp; SCADA</a></li>
          <li><a href="/digital-marketing" class="hover:text-white transition-colors">Digital Marketing &amp; SEO/GEO</a></li>
          <li><a href="/services/ai-solutions" class="hover:text-white transition-colors">AI &amp; Computer Vision</a></li>
        </ul>
      </div>

      <!-- Column 3: COMPANY -->
      <div class="lg:col-span-2 space-y-4">
        <h4 class="font-display font-bold text-sm text-white uppercase tracking-wider">COMPANY</h4>
        <ul class="space-y-2.5 text-sm font-normal">
          <li><a href="/about" class="hover:text-white transition-colors">About Us</a></li>
          <li><a href="/products" class="hover:text-white transition-colors">Products</a></li>
          <li><a href="/projects" class="hover:text-white transition-colors">Case Studies</a></li>
          <li><a href="/careers" class="hover:text-white transition-colors">Careers</a></li>
          <li><a href="/blog" class="hover:text-white transition-colors">Blog</a></li>
          <li><a href="/security" class="hover:text-white transition-colors">Security</a></li>
        </ul>
      </div>

      <!-- Column 4: CONTACT -->
      <div class="lg:col-span-3 space-y-4">
        <h4 class="font-display font-bold text-sm text-white uppercase tracking-wider">CONTACT</h4>
        <ul class="space-y-3 text-sm font-normal">
          <li>
            <a href="tel:+917639930148" class="flex items-center gap-3 text-amber-300 hover:text-white transition-colors font-mono font-bold">
              <?= icon('phone', 'w-4 h-4 text-amber-400 shrink-0') ?>
              <span>+91 76399 30148</span>
            </a>
          </li>
          <li>
            <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20would%20like%20to%20enquire%20about%20your%20services." target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 text-slate-300 hover:text-emerald-300 transition-colors">
              <?= whatsapp_icon('w-4 h-4 text-[#25D366] shrink-0') ?>
              <span>WhatsApp Enquiry</span>
            </a>
          </li>
          <li>
            <a href="https://signal.me/#u/dasatech.99" target="_blank" rel="noreferrer" class="flex items-center gap-3 text-slate-300 hover:text-white transition-colors">
              <?= signal_icon('w-4 h-4 text-[#3A76F0] shrink-0') ?>
              <span>@dasatech.99 (Signal)</span>
            </a>
          </li>
          <li class="flex items-start gap-3 text-slate-300">
            <?= icon('map-pin', 'w-4 h-4 text-amber-400 shrink-0 mt-0.5') ?>
            <span>Erode, Tamil Nadu, India</span>
          </li>
        </ul>
      </div>
    </div>

    <div class="border-t border-white/10 pt-8 text-center text-xs text-slate-400 font-normal">
      <p>
        &copy; <?= date('Y') ?> DASA TECH Software Solutions. All rights reserved.
        <a href="/privacy" class="hover:text-white underline underline-offset-4 transition-colors">Privacy Policy</a>
        &amp;
        <a href="/terms" class="hover:text-white underline underline-offset-4 transition-colors">Terms of Services</a>
      </p>
    </div>
  </div>
</footer>

<script src="/assets/js/main.js?v=20261222" defer></script>
</body>
</html>
