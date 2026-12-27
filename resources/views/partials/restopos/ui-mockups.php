<?php
/**
 * RestoPOS Interactive & Static HTML/CSS Product UI Mockups (Fictional Sample Data Only)
 */
function render_restopos_bill_gst_mockup(): void {
    ?>
    <div class="rounded-3xl bg-white border border-[#E2E8F0] shadow-xl overflow-hidden text-xs">
      <div class="bg-[#0B162C] text-white px-5 py-3.5 flex items-center justify-between">
        <span class="font-mono font-bold uppercase tracking-wider text-[11px]">Sample Bill Snapshot (Fictional)</span>
        <span class="px-2.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-mono text-[10px]">IDEMPOTENT • PAISE PRECISION</span>
      </div>
      <div class="p-5 sm:p-6 space-y-4">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-[#E2E8F0] text-[10px] font-mono uppercase text-[#475569]">
                <th class="py-2 pr-3">Item (Historical Snapshot)</th>
                <th class="py-2 pr-3">Qty</th>
                <th class="py-2 pr-3">Unit Price</th>
                <th class="py-2 text-right">Line Total</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr>
                <td class="py-2 pr-3 font-semibold text-[#0B162C]">Ghee Roast Dosa (நெய் ரோஸ்ட்)</td>
                <td class="py-2 pr-3 font-mono">2</td>
                <td class="py-2 pr-3 font-mono">₹120.00</td>
                <td class="py-2 text-right font-mono font-bold">₹240.00</td>
              </tr>
              <tr>
                <td class="py-2 pr-3 font-semibold text-[#0B162C]">Veg Meals Full (சைவ உணவு)</td>
                <td class="py-2 pr-3 font-mono">4</td>
                <td class="py-2 pr-3 font-mono">₹160.00</td>
                <td class="py-2 text-right font-mono font-bold">₹640.00</td>
              </tr>
              <tr>
                <td class="py-2 pr-3 font-semibold text-[#0B162C]">Filter Coffee</td>
                <td class="py-2 pr-3 font-mono">3</td>
                <td class="py-2 pr-3 font-mono">₹40.00</td>
                <td class="py-2 text-right font-mono font-bold">₹120.00</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="border-t border-[#E2E8F0] pt-3 space-y-1.5 font-mono text-xs">
          <div class="flex justify-between text-[#475569]"><span>Gross Amount</span><span>₹1,000.00</span></div>
          <div class="flex justify-between text-[#EA580C]"><span>Discount (5% Approved)</span><span>- ₹50.00</span></div>
          <div class="flex justify-between text-[#475569]"><span>Optional GST (Disabled by Default)</span><span>₹0.00</span></div>
          <div class="flex justify-between text-[#475569]"><span>Round-Off (Separate — Nearest)</span><span>+ ₹0.00</span></div>
          <div class="flex justify-between text-base font-black text-[#0B162C] pt-2 border-t border-[#E2E8F0]">
            <span>Final Payable</span>
            <span>₹950.00</span>
          </div>
        </div>
      </div>
    </div>
    <?php
}

function render_restopos_split_payment_mockup(): void {
    ?>
    <div class="rounded-3xl bg-[#0B162C] text-white border border-white/15 p-6 sm:p-8 shadow-xl space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-3">
        <span class="font-mono text-xs font-bold uppercase text-[#F97316]">SPLIT SETTLEMENT LEDGER MAPPING</span>
        <span class="font-mono text-xs font-bold text-white">Bill Amount: ₹1,000</span>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
        <div class="rounded-2xl bg-[#132342] border border-white/10 p-4 space-y-1">
          <div class="font-mono text-[10px] text-slate-400">CASH COUNTER</div>
          <div class="font-display font-black text-lg text-white">₹400</div>
          <div class="text-[10px] text-emerald-400 font-mono">→ Cash Account</div>
        </div>
        <div class="rounded-2xl bg-[#132342] border border-white/10 p-4 space-y-1">
          <div class="font-mono text-[10px] text-slate-400">GPAY / UPI</div>
          <div class="font-display font-black text-lg text-white">₹350</div>
          <div class="text-[10px] text-[#0D9488] font-mono">→ UPI Bank A/C</div>
        </div>
        <div class="rounded-2xl bg-[#132342] border border-white/10 p-4 space-y-1">
          <div class="font-mono text-[10px] text-slate-400">CARD POS</div>
          <div class="font-display font-black text-lg text-white">₹150</div>
          <div class="text-[10px] text-sky-400 font-mono">→ Card Settlement</div>
        </div>
        <div class="rounded-2xl bg-[#132342] border border-[#F97316]/40 p-4 space-y-1">
          <div class="font-mono text-[10px] text-amber-300">CREDIT PENDING</div>
          <div class="font-display font-black text-lg text-[#F97316]">₹100</div>
          <div class="text-[10px] text-amber-300 font-mono">→ Customer Due</div>
        </div>
      </div>
      <div class="flex items-center justify-between text-xs font-mono pt-2 border-t border-white/10 text-slate-300">
        <span>Total Accounted Across Ledgers</span>
        <span class="font-bold text-emerald-400">₹1,000 / ₹1,000 Settled</span>
      </div>
    </div>
    <?php
}

function render_restopos_kds_mockup(): void {
    ?>
    <div class="rounded-3xl bg-[#0B162C] text-white border border-white/15 p-6 sm:p-8 space-y-5 shadow-xl">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-3">
        <span class="font-mono text-xs font-bold uppercase text-[#F97316]">LIVE KITCHEN TOKEN DISPLAY (SAMPLE ORDERS)</span>
        <div class="font-mono text-[11px] text-slate-300">PENDING → PREPARING → READY → DELIVERED</div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
        <?php foreach ([
          ['#T-104', 'PENDING', 'bg-amber-500/20 text-amber-300 border-amber-400/30', 'Dine-In • T4', ['2x Masala Dosa (Less Oil)', '2x Filter Coffee']],
          ['#T-103', 'PREPARING', 'bg-sky-500/20 text-sky-300 border-sky-400/30', 'Parcel • Counter 1', ['3x Chicken Biryani (Spicy)', '3x Raita Pack']],
          ['#T-102', 'READY', 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30', 'Dine-In • T2', ['1x Paneer Butter Masala', '4x Butter Naan']],
          ['#T-101', 'DELIVERED', 'bg-slate-500/20 text-slate-300 border-white/15', 'Takeaway', ['2x Veg Fried Rice', '1x Gobi Manchurian']],
        ] as $tok): ?>
          <div class="rounded-2xl bg-[#132342] border border-white/10 p-4 space-y-3">
            <div class="flex items-center justify-between">
              <span class="font-mono font-black text-sm text-white"><?= $tok[0] ?></span>
              <span class="px-2 py-0.5 rounded border font-mono text-[10px] font-bold <?= $tok[2] ?>"><?= $tok[1] ?></span>
            </div>
            <div class="font-mono text-[10px] text-slate-400"><?= htmlspecialchars($tok[3]) ?></div>
            <ul class="space-y-1 text-slate-200">
              <?php foreach ($tok[4] as $it): ?>
                <li>• <?= htmlspecialchars($it) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php
}

function render_restopos_reconciliation_mockup(): void {
    ?>
    <div class="rounded-3xl bg-white border border-[#E2E8F0] shadow-2xl overflow-hidden">
      <div class="bg-[#0B162C] text-white px-6 py-4 flex flex-wrap items-center justify-between gap-3">
        <div>
          <span class="font-mono text-[10px] font-bold uppercase text-[#F97316] block">SHIFT CLOSING &amp; LEDGER RECONCILIATION (ILLUSTRATIVE EXAMPLE)</span>
          <span class="font-display font-bold text-base">Expected Closing = Opening Balance + Credits - Debits</span>
        </div>
        <span class="px-3 py-1 rounded-full bg-rose-500/20 border border-rose-400/40 text-rose-300 font-mono text-xs font-bold">Difference: -₹100 Shortage</span>
      </div>
      <div class="p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
        <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
          <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-4 space-y-1">
            <div class="font-mono text-[10px] text-[#475569]">OPENING CASH</div>
            <div class="font-display font-black text-xl text-[#0B162C]">₹5,000</div>
          </div>
          <div class="rounded-2xl bg-[#F0FDFA] border border-[#99F6E4] p-4 space-y-1">
            <div class="font-mono text-[10px] text-[#0D9488]">SALES RECEIVED (+)</div>
            <div class="font-display font-black text-xl text-[#0D9488]">+ ₹12,000</div>
          </div>
          <div class="rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] p-4 space-y-1">
            <div class="font-mono text-[10px] text-[#EA580C]">EXPENSES (-)</div>
            <div class="font-display font-black text-xl text-[#EA580C]">- ₹2,000</div>
          </div>
          <div class="rounded-2xl bg-[#FFF7ED] border border-[#FED7AA] p-4 space-y-1">
            <div class="font-mono text-[10px] text-[#EA580C]">SUPPLIER PAID (-)</div>
            <div class="font-display font-black text-xl text-[#EA580C]">- ₹1,000</div>
          </div>
          <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-4 space-y-1">
            <div class="font-mono text-[10px] text-[#475569]">EXPECTED CASH</div>
            <div class="font-display font-black text-xl text-[#0B162C]">₹14,000</div>
          </div>
          <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 space-y-1">
            <div class="font-mono text-[10px] text-rose-700">PHYSICAL CASH</div>
            <div class="font-display font-black text-xl text-rose-700">₹13,900</div>
          </div>
        </div>
        <div class="lg:col-span-5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-5 space-y-2.5 text-xs text-[#475569]">
          <div class="font-display font-bold text-sm text-[#0B162C]">Separate Account Integrity</div>
          <p>• <strong>Cash, UPI, Bank &amp; Card</strong> accounts are reconciled separately—UPI transfers never distort physical cash drawer counts.</p>
          <p>• <strong>Internal Transfers</strong> (e.g., Cash Counter → Bank Deposit) move balances cleanly without inflating sales or expenses.</p>
          <p>• <strong>Manager Verification</strong> logs cash denominations and any shortage/excess reason before shift lock.</p>
        </div>
      </div>
    </div>
    <?php
}

function render_restopos_interactive_demo(): void {
    ?>
    <div id="restopos-demo" class="rounded-3xl bg-white border border-[#E2E8F0] shadow-2xl overflow-hidden">
      <div class="bg-[#0B162C] text-white px-6 py-4 flex flex-wrap items-center justify-between gap-3">
        <div>
          <span class="font-mono text-[10px] font-bold uppercase text-[#F97316] block">INTERACTIVE TOUCHSCREEN SIMULATION (ISOLATED SAMPLE)</span>
          <h3 class="font-display font-black text-lg sm:text-xl text-white">Try RestoPOS Counter Billing Live</h3>
        </div>
        <div class="flex items-center gap-2 text-xs font-mono">
          <button type="button" data-demo-mode="Dine-In" class="demo-mode-btn px-3.5 py-1.5 rounded-lg bg-[#EA580C] text-white font-bold cursor-pointer">Dine-In</button>
          <button type="button" data-demo-mode="Parcel" class="demo-mode-btn px-3.5 py-1.5 rounded-lg bg-white/10 text-slate-200 font-bold cursor-pointer">Parcel</button>
        </div>
      </div>

      <div class="p-5 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left: Categories & Menu Items -->
        <div class="lg:col-span-7 space-y-5">
          <div class="flex flex-wrap gap-2" id="demo-cats">
            <button type="button" data-demo-cat="all" class="demo-cat-btn px-3.5 py-2 rounded-xl bg-[#0B162C] text-white text-xs font-bold cursor-pointer">All Items</button>
            <button type="button" data-demo-cat="tiffin" class="demo-cat-btn px-3.5 py-2 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B162C] text-xs font-bold cursor-pointer">Tiffin</button>
            <button type="button" data-demo-cat="meals" class="demo-cat-btn px-3.5 py-2 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B162C] text-xs font-bold cursor-pointer">Meals &amp; Biryani</button>
            <button type="button" data-demo-cat="beverages" class="demo-cat-btn px-3.5 py-2 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-[#0B162C] text-xs font-bold cursor-pointer">Tea &amp; Bakery</button>
          </div>

          <div id="demo-menu-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-3"></div>
        </div>

        <!-- Right: Cart, GST/Discount, Split Payment & Sample Receipt -->
        <div class="lg:col-span-5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] p-5 space-y-4">
          <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-2.5">
            <span class="font-display font-bold text-sm text-[#0B162C]">Current Bill (<span id="demo-mode-label">Dine-In</span>)</span>
            <button type="button" id="demo-clear-btn" class="text-[11px] font-mono text-rose-600 font-bold hover:underline cursor-pointer">Clear</button>
          </div>

          <div id="demo-cart-items" class="space-y-2 max-h-44 overflow-y-auto text-xs"></div>

          <div class="border-t border-[#E2E8F0] pt-3 space-y-2.5 text-xs">
            <div class="flex items-center justify-between">
              <label class="flex items-center gap-2 font-semibold text-[#0B162C] cursor-pointer">
                <input type="checkbox" id="demo-gst-toggle" class="rounded text-[#EA580C]" />
                <span>Enable Optional GST (5%)</span>
              </label>
              <span class="font-mono" id="demo-gst-val">₹0.00</span>
            </div>
            <div class="flex items-center justify-between gap-3">
              <span class="font-semibold text-[#0B162C]">Discount (₹)</span>
              <input type="number" id="demo-discount-input" min="0" value="0" class="w-24 px-2.5 py-1 rounded-lg border border-[#E2E8F0] bg-white text-right font-mono" />
            </div>
            <div class="flex justify-between text-[#475569] font-mono"><span>Subtotal</span><span id="demo-subtotal">₹0.00</span></div>
            <div class="flex justify-between text-base font-black text-[#0B162C] pt-1 border-t border-[#E2E8F0]"><span>Payable</span><span id="demo-total">₹0.00</span></div>
          </div>

          <!-- Split Payment Inputs -->
          <div class="border-t border-[#E2E8F0] pt-3 space-y-2 text-xs">
            <div class="font-mono text-[10px] font-bold uppercase text-[#475569]">Split Settlement (₹)</div>
            <div class="grid grid-cols-3 gap-2">
              <div>
                <label class="text-[10px] text-[#475569] block">Cash</label>
                <input type="number" id="demo-pay-cash" min="0" value="0" class="w-full px-2 py-1.5 rounded-lg border border-[#E2E8F0] bg-white font-mono" />
              </div>
              <div>
                <label class="text-[10px] text-[#475569] block">UPI</label>
                <input type="number" id="demo-pay-upi" min="0" value="0" class="w-full px-2 py-1.5 rounded-lg border border-[#E2E8F0] bg-white font-mono" />
              </div>
              <div>
                <label class="text-[10px] text-[#475569] block">Card</label>
                <input type="number" id="demo-pay-card" min="0" value="0" class="w-full px-2 py-1.5 rounded-lg border border-[#E2E8F0] bg-white font-mono" />
              </div>
            </div>
            <div class="flex justify-between font-mono text-[11px] pt-1">
              <span id="demo-balance-label" class="text-[#475569]">Pending / Balance:</span>
              <span id="demo-balance-val" class="font-bold text-[#EA580C]">₹0.00</span>
            </div>
          </div>

          <button type="button" id="demo-generate-receipt" class="rp-btn-primary w-full py-2.5 rounded-xl font-display font-bold text-xs cursor-pointer">
            Generate Sample Receipt
          </button>

          <pre id="demo-receipt-out" class="hidden rounded-xl bg-white border border-dashed border-slate-300 p-3 font-mono text-[11px] text-[#0B162C] whitespace-pre-wrap"></pre>
        </div>
      </div>

      <div class="bg-[#FFF7ED] border-t border-[#FED7AA] px-6 py-3.5 flex flex-wrap items-center justify-between gap-3 text-xs">
        <span class="text-[#0B162C] font-semibold">Want This System for Your Restaurant? (Demo is isolated—no real bills are created.)</span>
        <a href="#restopos-enquiry" class="font-display font-bold text-[#EA580C] hover:underline">Request a Free Demo →</a>
      </div>
    </div>
    <?php
}
