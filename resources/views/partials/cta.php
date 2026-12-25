<?php
$defaultService = $defaultService ?? 'Custom ERP Development';
$waServiceText = rawurlencode("Hello DASA TECH, I am interested in your {$defaultService} services. Please contact me.");
?>
<section id="contact" class="py-20 lg:py-24 bg-[#0E0A12] text-white relative overflow-hidden border-t border-amber-500/15 select-none">
  <div class="max-w-6xl mx-auto px-4 sm:px-10 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
      <!-- Left Column -->
      <div class="lg:col-span-5 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-mono font-bold tracking-widest uppercase">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
          <span>CORPORATE ENGAGEMENT</span>
        </div>

        <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white leading-[1.18] tracking-tight">
          Discuss Your Project with DASA TECH
        </h2>

        <p class="text-slate-300 text-base leading-relaxed font-normal">
          Need custom software, ERP, website/mobile development, smart home automation, industrial IoT, or digital marketing? Reach our Erode engineering team directly.
        </p>

        <div class="space-y-3 pt-2 text-sm text-slate-300">
          <a href="tel:+917639930148" class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-amber-400/60 transition-all group">
            <div class="w-9 h-9 rounded-xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-amber-400 shrink-0">
              <?= icon('phone', 'w-4 h-4') ?>
            </div>
            <div>
              <div class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Primary Phone / Click-to-Call</div>
              <div class="text-white font-mono font-bold text-sm">+91 76399 30148</div>
            </div>
          </a>

          <a href="https://wa.me/917639930148?text=<?= $waServiceText ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-emerald-400/60 transition-all group">
            <div class="w-9 h-9 rounded-xl bg-[#25D366]/20 border border-[#25D366]/40 flex items-center justify-center text-[#25D366] shrink-0">
              <?= whatsapp_icon('w-4 h-4') ?>
            </div>
            <div>
              <div class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">WhatsApp Enquiry</div>
              <div class="text-white font-display font-bold text-sm">Chat on WhatsApp (+91 76399 30148)</div>
            </div>
          </a>

          <a href="https://signal.me/#u/dasatech.99" target="_blank" rel="noreferrer" class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-[#3A76F0]/60 transition-all group">
            <div class="w-9 h-9 rounded-xl bg-[#3A76F0]/20 border border-[#3A76F0]/30 flex items-center justify-center text-[#3A76F0] shrink-0">
              <?= signal_icon('w-4 h-4') ?>
            </div>
            <div>
              <div class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Official Signal Channel</div>
              <div class="text-white font-mono font-bold text-sm">@dasatech.99</div>
            </div>
          </a>

          <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/[0.04] border border-white/10 text-slate-300">
            <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-slate-400 shrink-0">
              <?= icon('map-pin', 'w-4 h-4') ?>
            </div>
            <div>
              <div class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Headquarters</div>
              <div class="text-slate-200 font-display font-medium text-sm">Erode, Tamil Nadu, India</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Validated Form -->
      <div class="lg:col-span-7">
        <div class="p-5 sm:p-8 rounded-2xl sm:rounded-3xl bg-white/[0.04] border border-white/10 backdrop-blur-md shadow-2xl space-y-5">
          <div id="cta-status-sent" class="hidden p-5 rounded-2xl bg-emerald-950/80 border border-emerald-500/40 text-emerald-200 text-sm space-y-3">
            <div class="flex items-center gap-2 font-bold text-emerald-300">
              <?= icon('check-circle-2', 'w-5 h-5 shrink-0') ?>
              <span>Enquiry Saved &amp; Dispatched!</span>
            </div>
            <p class="text-xs text-emerald-100 leading-relaxed">
              Reference code: <strong id="cta-ref-code">DASA-REF</strong>. Our team will contact you shortly, or reach us directly on <a href="tel:+917639930148" class="underline font-bold">+91 76399 30148</a>.
            </p>
          </div>

          <div id="cta-status-error" class="hidden p-4 rounded-2xl bg-rose-950/80 border border-rose-500/40 text-rose-200 text-sm space-y-2">
            <div class="flex items-center gap-2 font-bold text-rose-300">
              <?= icon('alert-triangle', 'w-5 h-5 shrink-0') ?>
              <span>Submission Notice</span>
            </div>
            <p class="text-xs text-rose-100" id="cta-error-msg">Unable to save enquiry. Please call or WhatsApp +91 76399 30148.</p>
          </div>

          <form id="cta-contact-form" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>" />
            <!-- Honeypot spam trap -->
            <input type="text" name="website_url" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="text-xs font-semibold text-slate-300 block mb-1.5">Your Name *</label>
                <input required name="name" class="w-full rounded-xl bg-white/[0.06] border border-white/15 px-4 py-3 text-white placeholder-slate-400 text-sm outline-none focus:border-amber-400" placeholder="Full Name" />
              </div>
              <div>
                <label class="text-xs font-semibold text-slate-300 block mb-1.5">Phone / WhatsApp Number *</label>
                <input required type="tel" name="phone" class="w-full rounded-xl bg-white/[0.06] border border-white/15 px-4 py-3 text-white placeholder-slate-400 text-sm outline-none focus:border-amber-400" placeholder="+91 98765 43210" />
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="text-xs font-semibold text-slate-300 block mb-1.5">Email Address <span class="text-slate-400 font-normal">(Optional)</span></label>
                <input type="email" name="email" class="w-full rounded-xl bg-white/[0.06] border border-white/15 px-4 py-3 text-white placeholder-slate-400 text-sm outline-none focus:border-amber-400" placeholder="you@company.com" />
              </div>
              <div>
                <label class="text-xs font-semibold text-slate-300 block mb-1.5">Company Name <span class="text-slate-400 font-normal">(Optional)</span></label>
                <input name="company" class="w-full rounded-xl bg-white/[0.06] border border-white/15 px-4 py-3 text-white placeholder-slate-400 text-sm outline-none focus:border-amber-400" placeholder="Company / Organization" />
              </div>
            </div>

            <div>
              <label class="text-xs font-semibold text-slate-300 block mb-1.5">Service Required *</label>
              <select name="service" required class="w-full rounded-xl bg-[#1A1423] border border-white/15 px-4 py-3 text-white text-sm outline-none focus:border-amber-400">
                <?php
                $servicesList = [
                    'Custom ERP Development',
                    'Custom Software Development',
                    'Website Development',
                    'Mobile App Development',
                    'Digital Marketing & SEO/GEO',
                    'Smart Home Automation (Nexomatic × DASA TECH)',
                    'Industrial IoT & Automation',
                    'DASA EXPENCES / Pharmacy ERP',
                ];
                foreach ($servicesList as $opt):
                    $sel = ($opt === $defaultService) ? 'selected' : '';
                ?>
                  <option value="<?= htmlspecialchars($opt) ?>" <?= $sel ?>><?= htmlspecialchars($opt) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div>
              <label class="text-xs font-semibold text-slate-300 block mb-1.5">Project Requirements *</label>
              <textarea required rows="3" name="message" class="w-full rounded-xl bg-white/[0.06] border border-white/15 px-4 py-3 text-white placeholder-slate-400 text-sm outline-none focus:border-amber-400 resize-none" placeholder="Describe your requirements, business type, or goals..."></textarea>
            </div>

            <label class="flex items-start gap-2.5 text-xs text-slate-300 cursor-pointer">
              <input type="checkbox" name="consent" value="1" required class="mt-0.5 accent-amber-500 rounded" />
              <span>I consent to DASA TECH contacting me by phone, WhatsApp, or email regarding this enquiry.</span>
            </label>

            <div class="pt-1 flex flex-col sm:flex-row items-center gap-3">
              <button type="submit" id="cta-submit-btn" class="w-full sm:flex-1 py-3.5 px-6 rounded-xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 hover:from-amber-400 hover:to-rose-500 text-white font-display font-bold text-sm shadow-xl transition-all flex items-center justify-center gap-2 cursor-pointer">
                <span>Submit Project Enquiry</span>
                <?= icon('send', 'w-4 h-4') ?>
              </button>
              <a href="https://wa.me/917639930148?text=<?= $waServiceText ?>" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto py-3.5 px-5 rounded-xl bg-[#25D366]/15 hover:bg-[#25D366] text-[#25D366] hover:text-black border border-[#25D366]/40 font-display font-bold text-sm transition-all flex items-center justify-center gap-2">
                <?= whatsapp_icon('w-4 h-4') ?>
                <span>WhatsApp</span>
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
