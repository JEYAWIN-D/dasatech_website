<section id="contact" class="py-20 lg:py-24 bg-[#0E0A12] text-white relative overflow-hidden border-t border-amber-500/15 select-none">
  <div
    class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[500px] pointer-events-none opacity-25"
    style="background: radial-gradient(ellipse at center, rgba(245, 158, 11, 0.35) 0%, rgba(225, 29, 72, 0.15) 50%, transparent 70%);"
  ></div>

  <div class="max-w-6xl mx-auto px-4 sm:px-10 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
      <!-- Left Column -->
      <div class="lg:col-span-5 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 text-xs font-mono font-bold tracking-widest uppercase">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
          <span>CORPORATE ENGAGEMENT</span>
        </div>

        <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white leading-[1.18] tracking-tight">
          Let's talk about your project.
        </h2>

        <p class="text-slate-300 text-base leading-relaxed font-normal">
          Have an idea, a business challenge, or need tailored software? Connect with our engineering leadership to review system architecture and receive a tailored estimate.
        </p>

        <div class="space-y-3.5 pt-2 text-sm text-slate-300 font-normal">
          <a
            href="https://signal.me/#u/dasatech.99"
            target="_blank"
            rel="noreferrer"
            class="flex items-center gap-3.5 p-3 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-[#3A76F0]/60 hover:bg-white/[0.07] transition-all group cursor-pointer"
          >
            <div class="w-9 h-9 rounded-xl bg-[#3A76F0]/20 border border-[#3A76F0]/30 flex items-center justify-center text-[#3A76F0] group-hover:scale-105 transition-transform shrink-0">
              <?= signal_icon('w-4 h-4') ?>
            </div>
            <div class="space-y-0.5">
              <div class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Official Signal Channel</div>
              <div class="text-white font-mono font-bold text-sm">@dasatech.99</div>
            </div>
          </a>

          <a
            href="/contact"
            class="flex items-center gap-3.5 p-3 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-amber-500/60 hover:bg-white/[0.07] transition-all group"
          >
            <div class="w-9 h-9 rounded-xl bg-amber-600/20 border border-amber-500/30 flex items-center justify-center text-amber-300 group-hover:scale-105 transition-transform shrink-0">
              <?= icon('arrow-right', 'w-4 h-4') ?>
            </div>
            <div class="space-y-0.5">
              <div class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Full Consultation Portal</div>
              <div class="text-white font-display font-bold text-sm">Scope Your Technology Architecture</div>
            </div>
          </a>

          <div class="flex items-center gap-3.5 p-3 rounded-2xl bg-white/[0.04] border border-white/10 text-slate-300">
            <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-slate-400 shrink-0">
              <?= icon('map-pin', 'w-4 h-4') ?>
            </div>
            <div class="space-y-0.5">
              <div class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">Company Headquarters</div>
              <div class="text-slate-200 font-display font-medium text-sm">Erode, Tamil Nadu, India</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: PHP-backed Form -->
      <div class="lg:col-span-7">
        <div class="p-5 sm:p-10 rounded-2xl sm:rounded-3xl bg-white/[0.04] border border-white/10 backdrop-blur-md shadow-2xl space-y-5">
          <div id="cta-status-sent" class="hidden p-5 rounded-2xl bg-emerald-950/80 border border-emerald-500/40 text-emerald-200 text-sm space-y-3">
            <div class="flex items-center gap-2 font-bold text-emerald-300">
              <?= icon('check-circle-2', 'w-5 h-5 shrink-0') ?>
              <span>Project Brief Successfully Dispatched!</span>
            </div>
            <p class="text-xs text-emerald-100 leading-relaxed font-body">
              Your requirements have been recorded under tracking code <strong id="cta-ref-code">DASA-REF</strong>. Our engineering architects will analyze your scope and follow up within 24 business hours.
            </p>
            <div class="pt-1 flex items-center gap-3">
              <a
                href="https://signal.me/#u/dasatech.99"
                target="_blank"
                rel="noreferrer"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#3A76F0] hover:bg-[#2F65D6] text-white font-mono text-xs font-bold transition-all shadow-sm"
              >
                <?= signal_icon('w-3.5 h-3.5') ?>
                <span>Connect on Signal: @dasatech.99</span>
              </a>
            </div>
          </div>

          <div id="cta-status-error" class="hidden p-4 rounded-2xl bg-rose-950/80 border border-rose-500/40 text-rose-200 text-sm space-y-2">
            <div class="flex items-center gap-2 font-bold text-rose-300">
              <?= icon('alert-triangle', 'w-5 h-5 shrink-0') ?>
              <span>Transmission Notice</span>
            </div>
            <p class="text-xs text-rose-100" id="cta-error-msg">Unable to send brief automatically. Please reach out directly on Signal: @dasatech.99.</p>
          </div>

          <form id="cta-contact-form" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="text-xs font-semibold text-slate-300 block mb-1.5">Your Name *</label>
                <input
                  required
                  name="name"
                  class="w-full rounded-xl bg-white/[0.06] border border-white/15 px-4 py-3 text-white placeholder-slate-400 text-sm outline-none focus:border-amber-400 focus:bg-white/[0.1] focus:ring-1 focus:ring-amber-400/30 transition-all font-medium"
                  placeholder="e.g. Alex Mercer"
                />
              </div>
              <div>
                <label class="text-xs font-semibold text-slate-300 block mb-1.5">Phone / Contact Number *</label>
                <input
                  required
                  type="tel"
                  name="phone"
                  class="w-full rounded-xl bg-white/[0.06] border border-white/15 px-4 py-3 text-white placeholder-slate-400 text-sm outline-none focus:border-amber-400 focus:bg-white/[0.1] focus:ring-1 focus:ring-amber-400/30 transition-all font-medium"
                  placeholder="+91 98765 43210"
                />
              </div>
            </div>

            <div>
              <label class="text-xs font-semibold text-slate-300 block mb-1.5">
                Company / Organization <span class="text-slate-400 font-normal">(Optional)</span>
              </label>
              <input
                name="company"
                class="w-full rounded-xl bg-white/[0.06] border border-white/15 px-4 py-3 text-white placeholder-slate-400 text-sm outline-none focus:border-amber-400 focus:bg-white/[0.1] transition-all font-medium"
                placeholder="e.g. Acme Enterprises"
              />
            </div>

            <div>
              <label class="text-xs font-semibold text-slate-300 block mb-1.5">Project Requirements / Brief *</label>
              <textarea
                required
                rows="4"
                name="message"
                class="w-full rounded-xl bg-white/[0.06] border border-white/15 px-4 py-3 text-white placeholder-slate-400 text-sm outline-none focus:border-amber-400 focus:bg-white/[0.1] transition-all resize-none font-medium"
                placeholder="Describe your technical requirements, goals, or operational scope..."
              ></textarea>
            </div>

            <div class="pt-2 flex flex-col sm:flex-row items-center gap-3">
              <button
                type="submit"
                id="cta-submit-btn"
                class="w-full sm:flex-1 py-3.5 px-6 rounded-xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 hover:from-amber-600 hover:via-orange-600 hover:to-rose-700 text-white font-display font-bold text-sm shadow-xl shadow-orange-500/25 border border-amber-300/40 hover:shadow-2xl transition-all flex items-center justify-center gap-2 cursor-pointer"
              >
                <span>Submit Project Brief</span>
                <?= icon('send', 'w-4 h-4') ?>
              </button>

              <a
                href="https://signal.me/#u/dasatech.99"
                target="_blank"
                rel="noreferrer"
                class="w-full sm:w-auto py-3.5 px-6 rounded-xl bg-[#3A76F0]/20 hover:bg-[#3A76F0] text-[#70A1FF] hover:text-white border border-[#3A76F0]/40 hover:border-[#3A76F0] font-display font-bold text-sm transition-all flex items-center justify-center gap-2 cursor-pointer text-center"
              >
                <?= signal_icon('w-4 h-4') ?>
                <span>Signal: @dasatech.99</span>
              </a>
            </div>

            <div class="pt-1 flex items-center justify-between text-[11px] font-mono text-slate-400">
              <div class="flex items-center gap-1.5">
                <?= icon('shield-check', 'w-3.5 h-3.5 text-emerald-400') ?>
                <span>Bilateral NDA Confidentiality</span>
              </div>
              <div class="flex items-center gap-1.5">
                <?= icon('lock', 'w-3.5 h-3.5 text-indigo-400') ?>
                <span>Signal Encrypted Direct Channel</span>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
