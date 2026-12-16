<!-- Floating DASA AI Assistant Chatbot + Scroll-To-Top -->
<div id="dasa-chatbot-root" class="fixed bottom-5 right-5 z-[90] flex flex-col items-end gap-3 select-none">
  <!-- Chat Window -->
  <div
    id="dasa-chat-window"
    class="hidden w-[340px] sm:w-[390px] max-h-[540px] rounded-3xl bg-[#0E0A12]/98 border border-amber-500/30 shadow-[0_24px_80px_rgba(0,0,0,0.65)] backdrop-blur-2xl overflow-hidden flex-col text-white"
  >
    <!-- Header -->
    <div class="p-4 bg-gradient-to-r from-[#17121F] via-[#221626] to-[#17121F] border-b border-amber-500/20 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-2xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 flex items-center justify-center shadow-lg">
          <?= icon('bot', 'w-5 h-5 text-white') ?>
        </div>
        <div>
          <div class="font-display font-bold text-sm text-white flex items-center gap-1.5">
            <span>DASA AI Assistant</span>
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
          </div>
          <div class="text-[11px] font-mono text-amber-300/90">Enterprise Architecture Concierge</div>
        </div>
      </div>
      <button
        id="dasa-chat-close"
        type="button"
        class="p-2 rounded-xl bg-white/5 hover:bg-white/15 text-slate-300 hover:text-white transition"
        aria-label="Close AI Chat"
      >
        <?= icon('x', 'w-4 h-4') ?>
      </button>
    </div>

    <!-- Messages Container -->
    <div id="dasa-chat-messages" class="flex-1 p-4 space-y-3 overflow-y-auto max-h-[340px] text-xs leading-relaxed">
      <div class="p-3.5 rounded-2xl bg-[#17121F] border border-amber-500/20 text-slate-200 space-y-2">
        <div class="font-mono text-[10px] font-bold text-amber-400 uppercase tracking-wider">DASA AI • Online</div>
        <p>Welcome to <strong>DASA TECH</strong>! Ask me about our Custom ERP suites, <strong>DASA EXPENCES</strong>, Pharmacy ERP, Industrial IoT, AI Vision, or scheduling a consultation.</p>
      </div>
    </div>

    <!-- Quick Chips -->
    <div class="px-4 pb-2 flex flex-wrap gap-1.5">
      <button type="button" data-chat-prompt="Tell me about DASA EXPENCES" class="px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-200 hover:bg-amber-500/25 text-[10px] font-mono transition">DASA EXPENCES</button>
      <button type="button" data-chat-prompt="What ERP solutions do you build?" class="px-2.5 py-1 rounded-full bg-white/5 border border-white/15 text-slate-300 hover:text-white text-[10px] font-mono transition">Custom ERPs</button>
      <button type="button" data-chat-prompt="How can I contact DASA TECH?" class="px-2.5 py-1 rounded-full bg-white/5 border border-white/15 text-slate-300 hover:text-white text-[10px] font-mono transition">Contact &amp; Signal</button>
    </div>

    <!-- Input Bar -->
    <form id="dasa-chat-form" class="p-3 border-t border-white/10 bg-[#120D16] flex items-center gap-2">
      <input
        id="dasa-chat-input"
        type="text"
        placeholder="Ask about ERP, IoT, DASA Expenses..."
        class="flex-1 bg-[#1B1422] border border-white/10 focus:border-amber-400 rounded-xl px-3.5 py-2 text-xs text-white placeholder-slate-400 outline-none"
      />
      <button
        type="submit"
        class="p-2.5 rounded-xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white hover:opacity-95 transition shadow-md"
        aria-label="Send Message"
      >
        <?= icon('send', 'w-4 h-4') ?>
      </button>
    </form>
  </div>

  <!-- Action Buttons Row -->
  <div class="flex items-center gap-2.5">
    <button
      id="scroll-to-top-btn"
      type="button"
      class="hidden w-11 h-11 rounded-full bg-[#120D16]/90 border border-amber-500/30 text-amber-300 hover:text-white hover:border-amber-400 shadow-xl backdrop-blur-md items-center justify-center transition-all hover:-translate-y-0.5"
      aria-label="Scroll to top"
      title="Back to top"
    >
      <?= icon('arrow-up', 'w-4 h-4') ?>
    </button>

    <button
      id="dasa-chat-toggle"
      type="button"
      class="group relative w-14 h-14 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white shadow-[0_8px_30px_rgba(234,88,12,0.45)] border-2 border-amber-300/40 flex items-center justify-center transition-transform hover:scale-105 cursor-pointer"
      aria-label="Open DASA AI Assistant"
    >
      <?= icon('bot', 'w-6 h-6') ?>
      <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-emerald-400 border-2 border-[#0E0A12] text-[9px] font-bold text-black flex items-center justify-center">1</span>
    </button>
  </div>
</div>
