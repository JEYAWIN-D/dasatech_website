<?php
$EXPENSE_MODULES = [
    [
        'id' => 'quotations',
        'num' => '01',
        'module' => 'Quotation Engine',
        'title' => 'Quotation Management & Version Auditing',
        'tagline' => 'Itemized Pricing, Revisions, GST, and 1-Click Conversion',
        'description' => 'Build detailed professional quotations with granular line items, custom taxes, discount limits, and payment terms. Maintain complete revision histories (Rev 0, Rev 1, Rev 2) so client negotiations are completely transparent.',
        'features' => [
            'Itemized line items with description, quantity, rates, and individual discounts',
            'Built-in GST & TDS compliance with automatic CGST, SGST, IGST calculations',
            'Revision audit snapshots preserving every client negotiation proposal',
            'Digital signature and official company seal stamping with secure PIN authorization',
            'One-click conversion into an active project upon client approval',
            'Change order handling to track approved additional scope without overwriting base quote',
        ],
        'kpi' => 'Rev 2 (Final Locked)',
        'badge' => 'Sales Acceleration',
        'icon' => 'file-text',
    ],
    [
        'id' => 'split-payments',
        'num' => '02',
        'module' => 'Split Payments',
        'title' => 'Advance Split Payment Reconciliation',
        'tagline' => 'Multi-Method Receipts: Cash ₹9k + GPay ₹1k + Bank ₹1.2k = ₹11.2k',
        'description' => 'The fintech engine built for the way Indian and global businesses actually get paid. When a client pays through multiple channels in one transaction, DASA EXPENCES records the split seamlessly with zero double counting.',
        'features' => [
            'Dynamic multi-method payment rows within a single verified receipt',
            'Independent cash, UPI, and bank account selection with transaction reference IDs',
            'Elimination of double-counted GPay / bank settlements',
            'Automatic calculation of client outstanding receivable balances',
            'Separation of reported payment from cleared bank funds',
            'Instant generation of signed split payment receipt acknowledgements',
        ],
        'kpi' => '₹11,200 Balanced',
        'badge' => 'Zero Discrepancy',
        'icon' => 'split',
    ],
    [
        'id' => 'milestones',
        'num' => '03',
        'module' => 'Milestone Billing',
        'title' => 'Custom Payment Milestones',
        'tagline' => 'Flexible % or Fixed Schedules (e.g. 50% Advance, 30% Dev, 20% Handover)',
        'description' => 'Create unlimited project phases tailored to your billing agreements. Automatic mathematical validation ensures all percentage milestones total exactly 100%, preventing revenue leakage.',
        'features' => [
            'Percentage-based or fixed-amount milestone billing schedules',
            'Automated payment due date tracking and reminder generation',
            'Partial payment collection and reconciliation against each milestone phase',
            'Automatic triggering of milestone invoices upon phase completion',
            'Visual milestone timeline indicators across the project lifecycle',
            'Dispute prevention with clear milestone deliverables criteria',
        ],
        'kpi' => '100% Phase Validated',
        'badge' => 'Predictable Cashflow',
        'icon' => 'award',
    ],
    [
        'id' => 'project-ledger',
        'num' => '04',
        'module' => 'Expense P&L Ledger',
        'title' => 'Project Expense Ledger & Deductions',
        'tagline' => 'Tag Cloud Costs, Subcontractors & Travel Directly to Project P&L',
        'description' => 'Stop losing money to untracked miscellaneous costs. Every expense incurred during project delivery is logged against the project code and deducted from net profitability in real time.',
        'features' => [
            'Project-tagged expense logging with bill attachments and vendor names',
            'Categorization by Cloud Hosting, Hardware, Freelancers, Licenses, and Travel',
            'Real-time remaining project budget calculations',
            'Multi-currency and statutory tax tracking on internal expenses',
            'Direct connection to bank account or cash vault deductions',
            'Live gross and net project profit margin tracking',
        ],
        'kpi' => '76.5% Net Margin Protected',
        'badge' => 'Profit Guard',
        'icon' => 'wallet',
    ],
    [
        'id' => 'cash-bank',
        'num' => '05',
        'module' => 'Cash & Bank Management',
        'title' => 'Multi-Account Cash & Bank Balancing',
        'tagline' => 'Total Clarity on Cash Vaults, Current Accounts & UPI Settlements',
        'description' => 'Indian project firms juggle physical cash drawers, current bank accounts, and UPI Merchant accounts. DASA EXPENCES keeps balances synchronized with zero double counting.',
        'features' => [
            'Real-time cash in hand vs bank balance visibility across all branches',
            'Audit-grade double-entry journal logs behind every transaction',
            'Inter-account transfers (e.g. Cash withdrawal to petty cash drawer)',
            'Monthly bank reconciliation with balance discrepancy detection',
            'No confusion between unearned advance receipts and earned company profit',
            'Comprehensive financial statement generation on demand',
        ],
        'kpi' => 'Audit-Grade Double Entry',
        'badge' => 'Treasury Control',
        'icon' => 'landmark',
    ],
    [
        'id' => 'handover-gate',
        'num' => '06',
        'module' => 'Handover Verification',
        'title' => 'Final Handover Verification Gate',
        'tagline' => 'Block Premature Deliverable Release until Every Rupee Clears',
        'description' => 'Eliminate the common problem of clients receiving final deliverables while leaving final invoices or expenses unsettled. The Handover Gate enforces systematic 6-point reconciliation before release.',
        'features' => [
            'Systematic 6-point completion and payment reconciliation checklist',
            'Automatic flags for unsettled cheques, pending change orders, or open invoices',
            'Blocks final handover release until full customer payment clears',
            'Documented management override logs for approved exceptions',
            'Issues authorized Handover Certificate upon full verification',
            'Protects business cash flow and guarantees zero unpaid receivables',
        ],
        'kpi' => 'Zero Unpaid Receivables',
        'badge' => 'Revenue Protection',
        'icon' => 'shield-check',
    ],
];
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] selection:bg-amber-200 select-none pt-16 sm:pt-20">

  <!-- 1. STICKY BREADCRUMB BAR -->
  <section class="border-b border-[#EFE6D8] bg-white sticky top-16 sm:top-20 z-40 shadow-xs">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-2 sm:gap-3 text-xs font-mono">
        <a href="/products" class="text-[#64748B] hover:text-amber-700 transition flex items-center gap-1 font-bold">
          <?= icon('arrow-left', 'w-3.5 h-3.5') ?>
          <span>Back to Products</span>
        </a>
        <span class="text-[#CBD5E1]">/</span>
        <span class="text-amber-800 font-bold bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200">DASA EXPENCES SaaS</span>
      </div>

      <div class="flex items-center gap-3">
        <span class="hidden md:inline-flex items-center gap-1.5 text-[11px] font-mono text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
          <span>Official Live Production SaaS</span>
        </span>
        <a
          href="https://expense.dasatech.in"
          target="_blank"
          rel="noopener noreferrer"
          class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 hover:from-amber-400 hover:to-rose-500 text-white font-display font-bold text-xs shadow-md shadow-orange-500/20 transition-all hover:scale-105"
        >
          <span>Launch Live DASA Expenses</span>
          <?= icon('external-link', 'w-3.5 h-3.5') ?>
        </a>
      </div>
    </div>
  </section>

  <!-- 2. HERO -->
  <section class="relative overflow-hidden bg-gradient-to-b from-[#0E0A12] via-[#17121F] to-[#120D16] text-white pt-16 sm:pt-24 pb-20 sm:pb-28">
    <div class="absolute top-0 left-1/3 w-[600px] h-[400px] bg-gradient-to-br from-amber-500/15 via-orange-600/15 to-transparent rounded-full blur-[140px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-[500px] h-[300px] bg-gradient-to-tl from-rose-600/15 to-transparent rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10 space-y-8">
      <div class="flex flex-wrap items-center gap-3">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
          <?= icon('sparkles', 'w-3.5 h-3.5 text-amber-400') ?>
          <span>PROJECT FINANCIAL INTEGRITY • SAAS PLATFORM</span>
        </div>
        <span class="text-xs font-mono text-slate-400">Developed &amp; Owned by DASA TECH</span>
      </div>

      <div class="space-y-4 max-w-4xl">
        <h1 class="font-display font-black text-4xl sm:text-6xl lg:text-7xl text-white tracking-tight leading-[1.08]">
          From Quotation to Project Handover.
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-orange-400 to-rose-400">Every Rupee Accounted For.</span>
        </h1>
        <p class="text-slate-300 text-base sm:text-xl font-normal leading-relaxed max-w-3xl">
          Manage quotations, collect advances, track multi-method split payments, control project expenses, monitor cash and bank balances, and verify final settlements before deliverable release — all from one powerful SaaS platform.
        </p>
      </div>

      <div class="pt-2 flex flex-wrap items-center gap-4">
        <a href="https://expense.dasatech.in" target="_blank" rel="noopener noreferrer" class="px-8 py-4 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 hover:from-amber-400 hover:to-rose-500 text-white font-display font-black text-sm sm:text-base shadow-2xl shadow-orange-500/30 transition-all hover:scale-105 flex items-center gap-2.5 group">
          <span>Launch Live DASA Expenses</span>
          <?= icon('external-link', 'w-4 h-4') ?>
        </a>
        <a href="#interactive-demo" class="px-7 py-4 rounded-full bg-white/10 hover:bg-white/15 text-white border border-white/20 font-display font-bold text-sm transition-all">
          Explore FinOps Modules
        </a>
        <div class="flex items-center gap-2 pl-2">
          <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
          <span class="text-xs font-mono text-slate-300 font-semibold">Live at <strong class="text-white">expense.dasatech.in</strong></span>
        </div>
      </div>

      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 pt-6 border-t border-white/10">
        <?php
        $kpis = [
            ['₹0.00', 'Unaccounted Leakage', 'Every rupee tagged to project codes'],
            ['100%', 'Advance Split Precision', 'Cash + UPI + Bank settled cleanly'],
            ['6-Point', 'Handover Release Gate', 'Blocks deliverable release on open dues'],
            ['Zero', 'Double Counted Receipts', 'Atomic double-entry journal logs'],
        ];
        foreach ($kpis as $kpi): ?>
          <div class="p-4 sm:p-5 rounded-2xl bg-white/[0.04] border border-white/10 space-y-1">
            <div class="font-display font-black text-2xl sm:text-3xl text-amber-300"><?= $kpi[0] ?></div>
            <div class="text-xs font-bold text-white uppercase tracking-wider font-mono"><?= $kpi[1] ?></div>
            <div class="text-[11px] text-slate-400 leading-tight"><?= $kpi[2] ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 3. INTERACTIVE FINOPS WORKFLOW RAIL -->
  <section id="interactive-demo" class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-16 sm:py-24 space-y-12" data-tabs-container>
    <div class="space-y-3 max-w-3xl">
      <span class="text-xs font-bold tracking-wider text-amber-800 uppercase block font-mono">Full Project Financial Lifecycle</span>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017] tracking-tight">
        Six Connected Pillars of <span class="text-amber-700">Project Financial Integrity</span>
      </h2>
      <p class="text-[#64748B] text-sm sm:text-base leading-relaxed">
        Unlike generic accounting software or simplistic spreadsheets, DASA EXPENCES governs the complete timeline from the first client quote to verified final handover.
      </p>
    </div>

    <div class="flex items-center gap-2.5 overflow-x-auto pb-3 scrollbar-none">
      <?php foreach ($EXPENSE_MODULES as $idx => $m): $active = $m['id'] === 'split-payments'; ?>
        <button
          type="button"
          data-tab-btn="<?= htmlspecialchars($m['id']) ?>"
          class="px-4 py-2.5 rounded-2xl text-xs font-mono font-bold transition-all duration-300 shrink-0 flex items-center gap-2 cursor-pointer border <?= $active ? 'bg-[#120D16] text-amber-300 border-amber-500/50 shadow-md' : 'bg-white text-[#475569] border-[#EFE6D8] hover:border-amber-300 hover:text-black' ?>"
        >
          <?= icon($m['icon'], 'w-3.5 h-3.5') ?>
          <span><?= $m['num'] ?>. <?= htmlspecialchars($m['module']) ?></span>
        </button>
      <?php endforeach; ?>
    </div>

    <?php foreach ($EXPENSE_MODULES as $m): $active = $m['id'] === 'split-payments'; ?>
      <div data-tab-panel="<?= htmlspecialchars($m['id']) ?>" class="<?= $active ? 'grid' : 'hidden' ?> rounded-3xl border border-[#EFE6D8] bg-white p-6 sm:p-10 shadow-xl grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-6">
          <div class="flex flex-wrap items-center gap-3">
            <span class="px-3 py-1 rounded-full text-xs font-mono font-bold uppercase tracking-wider text-amber-900 bg-amber-100 border border-amber-300"><?= htmlspecialchars($m['badge']) ?></span>
            <span class="text-xs font-mono text-slate-500 font-semibold">Module <?= $m['num'] ?> of 06</span>
          </div>

          <div class="space-y-2">
            <h3 class="font-display font-black text-2xl sm:text-3xl text-[#141017] tracking-tight"><?= htmlspecialchars($m['title']) ?></h3>
            <div class="text-sm font-semibold text-amber-800 font-mono"><?= htmlspecialchars($m['tagline']) ?></div>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed pt-1"><?= htmlspecialchars($m['description']) ?></p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2">
            <?php foreach ($m['features'] as $feat): ?>
              <div class="flex items-start gap-2 text-xs font-medium text-slate-700 bg-[#FAF7F2] p-2.5 rounded-xl border border-[#EFE6D8]">
                <?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0 mt-0.5') ?>
                <span><?= htmlspecialchars($feat) ?></span>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="pt-2">
            <a href="https://expense.dasatech.in" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-xs shadow-md hover:scale-105 transition-transform">
              <span>Open <?= htmlspecialchars($m['module']) ?> in Live App</span>
              <?= icon('external-link', 'w-3.5 h-3.5') ?>
            </a>
          </div>
        </div>

        <div class="lg:col-span-5 bg-[#0E0A12] rounded-2xl p-6 text-white border border-amber-500/30 shadow-2xl space-y-5">
          <div class="flex items-center justify-between border-b border-white/10 pb-3 font-mono text-xs">
            <div class="flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
              <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
              <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
              <span class="text-amber-300 font-bold ml-1.5">expense.dasatech.in/<?= htmlspecialchars($m['id']) ?></span>
            </div>
            <span class="text-[10px] text-emerald-400 bg-emerald-950/80 px-2 py-0.5 rounded border border-emerald-500/40 font-bold">VERIFIED</span>
          </div>

          <div class="p-4 rounded-xl bg-[#17121F] border border-white/10 space-y-4">
            <div class="flex items-center justify-between">
              <div>
                <div class="text-[10px] font-mono text-slate-400 uppercase">Selected Project</div>
                <div class="text-sm font-display font-bold text-white">PRJ-2026-0101 • Apex Tower FinOps</div>
              </div>
              <span class="text-xs font-mono font-bold text-amber-300 bg-amber-950/60 px-2.5 py-1 rounded-md border border-amber-500/30"><?= htmlspecialchars($m['kpi']) ?></span>
            </div>
            <div class="space-y-2 text-xs font-mono text-slate-300">
              <div class="flex justify-between"><span>Contract Value:</span><span class="text-white font-bold">₹4,50,000.00</span></div>
              <div class="flex justify-between"><span>Cash + UPI + Bank Cleared:</span><span class="text-amber-400 font-bold">₹4,50,000.00</span></div>
              <div class="flex justify-between border-t border-white/10 pt-2 text-emerald-400 font-bold"><span>Net Margin Protected:</span><span>76.5% Verified</span></div>
            </div>
          </div>
          <div class="text-[11px] font-mono text-slate-400 text-center">Live Postgres Double-Entry Architecture • Real-Time Synchronized</div>
        </div>
      </div>
    <?php endforeach; ?>
  </section>

  <!-- 4. INTERACTIVE SPLIT PAYMENT & 6-POINT HANDOVER GATE PLAYGROUNDS -->
  <section class="bg-gradient-to-b from-[#120D16] to-[#0A070D] text-white py-20 px-6 sm:px-10 lg:px-16 border-y border-amber-500/20">
    <div class="max-w-[1440px] mx-auto space-y-16">
      <div class="text-center max-w-3xl mx-auto space-y-3">
        <span class="text-xs font-mono font-bold tracking-wider text-amber-400 uppercase">Interactive Live Simulators</span>
        <h2 class="font-display font-black text-3xl sm:text-5xl text-white tracking-tight">
          Test DASA EXPENCES <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-orange-400 to-rose-400">FinTech Logic</span>
        </h2>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Simulator 1: Split Payment Balancer -->
        <div class="p-6 sm:p-8 rounded-3xl bg-[#17121F] border border-amber-500/30 space-y-6 shadow-2xl" id="split-sim">
          <div class="flex items-center justify-between border-b border-white/10 pb-4">
            <div class="flex items-center gap-2.5">
              <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center"><?= icon('split', 'w-5 h-5') ?></div>
              <div>
                <h3 class="font-display font-bold text-lg text-white">Split Payment Engine</h3>
                <div class="text-[11px] font-mono text-slate-400">Multi-Channel Receipt Balancer</div>
              </div>
            </div>
            <span id="split-badge" class="px-3 py-1 rounded-full text-xs font-mono font-bold border bg-emerald-950/60 text-emerald-400 border-emerald-500/40">BALANCED</span>
          </div>

          <div class="space-y-4">
            <div>
              <div class="flex justify-between text-xs font-mono mb-1 text-slate-300">
                <span>Client Invoice Total:</span>
                <span id="split-invoice-label" class="text-white font-bold">₹50,000</span>
              </div>
              <input id="split-invoice-slider" type="range" min="10000" max="200000" step="5000" value="50000" class="w-full accent-amber-500 cursor-pointer" />
            </div>

            <div class="space-y-3 pt-2">
              <div class="p-3.5 rounded-2xl bg-black/40 border border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-2 text-xs font-mono text-slate-300"><?= icon('coins', 'w-4 h-4 text-amber-400') ?><span>Physical Cash Drawer:</span></div>
                <div class="flex items-center gap-2">
                  <button type="button" data-split-adj="cash:-1000" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 text-white font-mono text-xs">-</button>
                  <span id="split-cash-val" class="font-mono font-bold text-amber-300 w-24 text-right">₹15,000</span>
                  <button type="button" data-split-adj="cash:1000" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 text-white font-mono text-xs">+</button>
                </div>
              </div>
              <div class="p-3.5 rounded-2xl bg-black/40 border border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-2 text-xs font-mono text-slate-300"><?= icon('smartphone', 'w-4 h-4 text-orange-400') ?><span>Merchant UPI / GPay:</span></div>
                <div class="flex items-center gap-2">
                  <button type="button" data-split-adj="upi:-1000" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 text-white font-mono text-xs">-</button>
                  <span id="split-upi-val" class="font-mono font-bold text-orange-300 w-24 text-right">₹20,000</span>
                  <button type="button" data-split-adj="upi:1000" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 text-white font-mono text-xs">+</button>
                </div>
              </div>
              <div class="p-3.5 rounded-2xl bg-black/40 border border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-2 text-xs font-mono text-slate-300"><?= icon('landmark', 'w-4 h-4 text-rose-400') ?><span>Current Bank Account:</span></div>
                <div class="flex items-center gap-2">
                  <button type="button" data-split-adj="bank:-1000" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 text-white font-mono text-xs">-</button>
                  <span id="split-bank-val" class="font-mono font-bold text-rose-300 w-24 text-right">₹15,000</span>
                  <button type="button" data-split-adj="bank:1000" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 text-white font-mono text-xs">+</button>
                </div>
              </div>
            </div>

            <div id="split-status-box" class="p-4 rounded-2xl border text-center font-mono text-xs bg-emerald-950/40 border-emerald-500/40 text-emerald-300">
              <div id="split-status-title" class="font-bold text-sm">✓ Single Clean Receipt Issued (No Double Counting)</div>
            </div>
          </div>
        </div>

        <!-- Simulator 2: 6-Point Handover Gate -->
        <div class="p-6 sm:p-8 rounded-3xl bg-[#17121F] border border-amber-500/30 space-y-6 shadow-2xl" id="handover-sim">
          <div class="flex items-center justify-between border-b border-white/10 pb-4">
            <div class="flex items-center gap-2.5">
              <div class="w-10 h-10 rounded-xl bg-rose-500/20 text-rose-400 flex items-center justify-center"><?= icon('shield-check', 'w-5 h-5') ?></div>
              <div>
                <h3 class="font-display font-bold text-lg text-white">Handover Verification Gate</h3>
                <div class="text-[11px] font-mono text-slate-400">Pre-Release Deliverable Shield</div>
              </div>
            </div>
            <span id="gate-badge" class="px-3 py-1 rounded-full text-xs font-mono font-bold border bg-emerald-950/60 text-emerald-400 border-emerald-500/40">GATE OPEN</span>
          </div>

          <div class="space-y-2.5 text-xs font-mono">
            <?php
            $gateItems = [
                '1. Contract Scope & Deliverables Confirmed',
                '2. Milestone 1 (50% Advance): 100% Cleared',
                '3. Milestone 2 (30% Dev Progress): Cleared',
                '4. Milestone 3 (20% Final Settlement): Cleared',
                '5. All Vendor & Subcontractor Invoices Logged',
                '6. Outstanding Customer Balance: Exactly ₹0.00',
            ];
            foreach ($gateItems as $gi => $glabel): ?>
              <button
                type="button"
                data-gate-check="<?= $gi ?>"
                data-checked="1"
                class="w-full p-3 rounded-xl border text-left transition-all flex items-center justify-between cursor-pointer bg-emerald-950/30 border-emerald-500/40 text-emerald-200"
              >
                <span class="font-bold"><?= htmlspecialchars($glabel) ?></span>
                <span class="w-5 h-5 rounded-md border flex items-center justify-center bg-emerald-500 border-emerald-400 text-black font-bold">✓</span>
              </button>
            <?php endforeach; ?>
          </div>

          <div id="gate-status-box" class="p-4 rounded-2xl border text-center font-mono text-xs bg-emerald-950/60 border-emerald-400 text-emerald-300 font-bold text-sm">
            GATE UNLOCKED: Authorized to Release Deliverables &amp; Handover Certificate
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. FINAL LAUNCH CTA -->
  <section class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-20 text-center">
    <div class="relative p-10 sm:p-16 rounded-[36px] bg-gradient-to-r from-[#0E0A12] via-[#1A1222] to-[#0E0A12] text-white border border-amber-500/30 shadow-2xl overflow-hidden space-y-6">
      <h2 class="font-display font-black text-3xl sm:text-5xl text-white tracking-tight max-w-4xl mx-auto">
        Ready to Account for Every Rupee Across All Your Projects?
      </h2>
      <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
        <a href="https://expense.dasatech.in" target="_blank" rel="noopener noreferrer" class="px-8 py-4 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-black text-sm sm:text-base shadow-2xl hover:scale-105 transition-transform flex items-center gap-2">
          <span>Launch Live DASA Expenses</span>
          <?= icon('external-link', 'w-4 h-4') ?>
        </a>
        <a href="/contact" class="px-7 py-4 rounded-full bg-white/10 hover:bg-white/20 text-white border border-white/20 font-display font-bold text-sm sm:text-base transition-all">
          Request Custom Enterprise Onboarding
        </a>
      </div>
    </div>
  </section>

</div>
