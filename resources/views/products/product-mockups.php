<?php
/**
 * Product-Specific Illustrative HTML/CSS Interface Previews (Fictional Sample Data Only)
 */
function render_product_interface_preview(string $productId): void {
    $previews = [
        'home-automation' => [
            'title' => 'SmartHome Room & Scene Controller',
            'badge' => 'LOCAL GATEWAY • ILLUSTRATIVE PREVIEW',
            'cards' => [
                ['Living Room', 'Evening Warm Scene • Lights 60% • Curtains Closed', 'ACTIVE'],
                ['Master AC & Fan', '24°C Eco Cool • Ceiling Fan Speed 3', 'ON'],
                ['Overhead Tank', 'Ultrasonic Level 85% • Pump Auto-Off', 'PROTECTED'],
                ['Main Compound Gate', 'Closed & Locked • Security Armed', 'SECURED'],
            ],
        ],
        'hospital-automation' => [
            'title' => 'Clinical Ward & OT Environment Console',
            'badge' => 'FACILITY MONITOR • ILLUSTRATIVE PREVIEW',
            'cards' => [
                ['OT Suite 01', 'Temp 20.5°C • RH 48% • Positive Pressure OK', 'NORMAL'],
                ['Ward B — Bed 04', 'Nurse Call Pressed • Acknowledged by Duty Station', 'LOGGED'],
                ['Medical Gas Manifold', 'O2 Line Pressure Normal • Backup Ready', 'OK'],
                ['Pharmacy Fridge', 'Cold Chain 4.2°C • Continuous Log Active', 'OK'],
            ],
        ],
        'office-automation' => [
            'title' => 'Workplace Floor & Meeting Room Console',
            'badge' => 'ENERGY & IAQ • ILLUSTRATIVE PREVIEW',
            'cards' => [
                ['Boardroom Alpha', 'Presentation Scene • Projector & Dimming Active', 'OCCUPIED'],
                ['Meeting Room 02', 'No Motion Detected • Auto-Cutoff Triggered', 'SAVING'],
                ['Indoor Air Quality', 'CO2 580 ppm • Fresh Air Normal', 'GOOD'],
                ['Floor 2 Lighting', 'Daylight Harvesting Active • Schedule 9AM–7PM', 'AUTO'],
            ],
        ],
        'hotel-automation' => [
            'title' => 'Hotel GRMS Room & Housekeeping Console',
            'badge' => 'HOSPITALITY GRMS • ILLUSTRATIVE PREVIEW',
            'cards' => [
                ['Room 204', 'Welcome Scene Active • Curtains Open • 23°C', 'OCCUPIED'],
                ['Room 208', 'Corridor Status: Make Up Room (MUR)', 'HOUSEKEEPING'],
                ['Room 301', 'Corridor Status: Do Not Disturb (DND)', 'PRIVACY'],
                ['Room 305', 'Vacant > 15 min • HVAC Eco Setback Active', 'SAVING'],
            ],
        ],
        'industrial-automation' => [
            'title' => 'Plant Telemetry & Energy Monitoring Console',
            'badge' => 'IIOT TELEMETRY • ILLUSTRATIVE PREVIEW',
            'cards' => [
                ['Loom Line A (1–12)', 'Running • Current Load Normal • Shift A', 'RUNNING'],
                ['Compressor Unit 02', 'kWh Metered • Pressure Nominal', 'ACTIVE'],
                ['Borewell / Utility Pump', 'Flow Normal • No Phase Fault', 'OK'],
                ['PLC / Modbus Gateway', 'Edge Buffer Synced • Heartbeat Online', 'ONLINE'],
            ],
        ],
        'agri-automation' => [
            'title' => 'Farm Zone Irrigation & Pump Telemetry',
            'badge' => 'LORAWAN AGRI • ILLUSTRATIVE PREVIEW',
            'cards' => [
                ['Block A — Drip Zone', 'Valve Open • Moisture 62% • Scheduled 30m', 'IRRIGATING'],
                ['Block B — Orchard', 'Moisture 74% • Next Cycle Tomorrow 6:00 AM', 'STANDBY'],
                ['Main Borewell Pump', '3-Phase Normal • Dry-Run Guard Armed', 'PROTECTED'],
                ['LoRaWAN Gateway', 'Field Nodes Connected • Battery Solar OK', 'ONLINE'],
            ],
        ],
        'cold-storage-automation' => [
            'title' => 'Multi-Zone Cold Chamber Logger',
            'badge' => 'COLD-CHAIN • ILLUSTRATIVE PREVIEW',
            'cards' => [
                ['Freezer Chamber 01', 'Temp -18.4°C • Door Closed • Target -18°C', 'IN RANGE'],
                ['Chiller Room 02', 'Temp +2.8°C • RH 82% • Logging 1m', 'IN RANGE'],
                ['Loading Bay Door', 'Closed • Last Opened 14 mins ago', 'SECURED'],
                ['Compressor Rack B', 'Circuit Power Normal • Zero Trips', 'ACTIVE'],
            ],
        ],
        'dasa-expenses' => [
            'title' => 'Project Financial & Milestone Tracker',
            'badge' => 'LIVE SAAS PREVIEW • SAMPLE PROJECT',
            'cards' => [
                ['Quotation v2 (Approved)', 'Client Sign-Off Locked • Itemized Scope', 'APPROVED'],
                ['Advance Split Receipt', 'Cash + UPI + Bank Posted to Project Ledger', 'RECEIVED'],
                ['Site Expenses & Vendors', 'Categorized Material, Transport & Labour', 'TRACKED'],
                ['Milestone 02 & Handover', 'Pending Balance Verified Before 6-Point Gate', 'ON TRACK'],
            ],
        ],
        'pharmacy-erp' => [
            'title' => 'Pharmacy Counter POS & Batch Expiry',
            'badge' => 'LIVE PHARMACY POS • SAMPLE VIEW',
            'cards' => [
                ['Counter POS Billing', 'Barcode Scan → Prescription → 80mm Thermal Bill', 'FAST POS'],
                ['FEFO Batch Control', 'Oldest Valid Batch Selected Automatically', 'ENFORCED'],
                ['Near-Expiry Watchlist', 'Batches Expiring in 60 Days Flagged for Return', 'ALERT'],
                ['Schedule H1 Register', 'Patient, Doctor & Batch Logged Automatically', 'RECORDED'],
            ],
        ],
        'finance-accounting' => [
            'title' => 'Double-Entry Ledger & Financial Statements',
            'badge' => 'ACCOUNTING CORE • ILLUSTRATIVE PREVIEW',
            'cards' => [
                ['Chart of Accounts', 'Assets, Liabilities, Income & Expense Groups', 'BALANCED'],
                ['Receivables & Payables', '30 / 60 / 90+ Day Ageing Summary', 'TRACKED'],
                ['Cash & Bank Books', 'Statement Matching & Categorized Expenses', 'RECONCILED'],
                ['Trial Balance & P&L', 'Real-Time Fiscal Summary & GST Workbooks', 'READY'],
            ],
        ],
        'factory-erp' => [
            'title' => 'Textile Floor, Yarn Lot & NFC Bundle Console',
            'badge' => 'TEXTILE ERP • ILLUSTRATIVE PREVIEW',
            'cards' => [
                ['Yarn Lot Store', 'Cone Weight & Dye Lot Issued to Weaving', 'TRACED'],
                ['NFC Bundle Station', 'Cutting → Stitching → Checking Scanned', 'LIVE WIP'],
                ['Operator Piece-Rate', 'Auto-Calculated from Verified NFC Scans', 'ACCURATE'],
                ['4-Point Fabric QC', 'Roll Tagging, Packing List & Dispatch Challan', 'READY'],
            ],
        ],
        'warehouse-erp' => [
            'title' => 'Warehouse 3D Bin & Dispatch Console',
            'badge' => 'WMS HUB • ILLUSTRATIVE PREVIEW',
            'cards' => [
                ['Inward GRN & PO Match', 'Barcode Verified Against Supplier PO', 'VERIFIED'],
                ['Bin Put-Away (Aisle B)', 'Rack B-04 • Shelf 02 • Bin 11 Updated', 'LOCATED'],
                ['Guided Order Picking', 'Shortest-Path Pick List on Handheld PDA', 'PICKING'],
                ['Rolling Cycle Count', 'Zero-Downtime Bin Verification Active', 'ACCURATE'],
            ],
        ],
        'ecommerce-engine' => [
            'title' => 'Online Storefront & Order Fulfillment Console',
            'badge' => 'COMMERCE ENGINE • ILLUSTRATIVE PREVIEW',
            'cards' => [
                ['Variant Catalogue', 'Size, Color, Offer Price & Stock Badge', 'SYNCED'],
                ['UPI / Card Checkout', 'Coupon Applied → Webhook Payment Verified', 'SECURED'],
                ['Stock Reservation', 'Inventory Held Atomically on Checkout', 'LOCKED'],
                ['Dispatch & Tracking', 'Packed → Shipped → Customer Alert Sent', 'FULFILLED'],
            ],
        ],
        'snapshare-social' => [
            'title' => 'Studio CRM, Event QR & Proofing Gallery',
            'badge' => 'SNAPFLOW STUDIO • SAMPLE VIEW',
            'cards' => [
                ['Client CRM & Contract', 'Event Package Signed • Advance Invoiced', 'BOOKED'],
                ['Event QR Access', 'PIN-Protected Gallery • Guest Consent Active', 'LIVE'],
                ['AI Photo Discovery', 'Consented Selfie Match Locates Guest Photos', 'INDEXED'],
                ['Watermarked Proofing', 'Client Selects Album Favourites Before Release', 'PROTECTED'],
            ],
        ],
        'school-erp' => [
            'title' => 'Campus Administration, Fees & Attendance',
            'badge' => 'EDUCORE CAMPUS • SAMPLE VIEW',
            'cards' => [
                ['Student & Parent SIS', 'Admission Profiles, Class & Route Linked', 'ACTIVE'],
                ['Daily Attendance', 'Class Roll Marked • Parent SMS Alert Sent', 'UPDATED'],
                ['Fee Billing & Receipts', 'Term & Bus Fees Collected • Receipt Printed', 'RECONCILED'],
                ['Exams & Gradebooks', 'Subject Marks Entered • Report Cards Ready', 'PUBLISHED'],
            ],
        ],
    ];

    $pv = $previews[$productId] ?? $previews['dasa-expenses'];
    ?>
    <div class="rounded-3xl bg-[#141017] text-white border border-amber-500/25 shadow-2xl overflow-hidden">
      <div class="px-6 py-4 bg-[#1D1624] border-b border-white/10 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2.5">
          <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
          <span class="font-display font-bold text-sm sm:text-base text-white"><?= htmlspecialchars($pv['title']) ?></span>
        </div>
        <span class="px-3 py-1 rounded-full bg-amber-500/15 border border-amber-400/30 text-amber-300 font-mono text-[10px] font-bold">
          <?= htmlspecialchars($pv['badge']) ?>
        </span>
      </div>
      <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php foreach ($pv['cards'] as $c): ?>
          <div class="rounded-2xl bg-white/5 border border-white/10 p-4 space-y-2">
            <div class="flex items-center justify-between gap-2">
              <span class="font-display font-bold text-sm text-white"><?= htmlspecialchars($c[0]) ?></span>
              <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-mono text-[10px] font-bold"><?= htmlspecialchars($c[2]) ?></span>
            </div>
            <p class="text-xs text-slate-300 leading-relaxed"><?= htmlspecialchars($c[1]) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="px-6 py-3 bg-[#0E0A12] border-t border-white/10 text-[11px] font-mono text-slate-400 flex flex-wrap items-center justify-between gap-2">
        <span>Illustrative Interface Preview — Built with DASA TECH Design System</span>
        <a href="#product-enquiry" class="text-amber-300 hover:underline font-bold">Request Live Walkthrough →</a>
      </div>
    </div>
    <?php
}
