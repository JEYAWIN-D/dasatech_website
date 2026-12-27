<?php
/**
 * DASA TECH — Illustrative Product Interface Previews (HTML/CSS)
 * Uses deterministic .pm-* layout classes from assets/css/product-experience.css.
 */
function render_product_interface_preview(string $productId): void {
    switch ($productId) {
        case 'home-automation':
            ?>
            <div class="pm-shell pm-shell--dark">
              <div class="pm-top">
                <div><strong>Nexomatic SmartHome Console</strong> <span style="opacity:0.65;">· Offline-First Local Hub</span></div>
                <span class="pm-tag pm-tag--green">Local Gateway Online</span>
              </div>
              <div class="pm-grid-4">
                <div class="pm-box">
                  <div class="pm-kv"><strong>Living Room</strong><span class="pm-tag pm-tag--amber">Evening Scene</span></div>
                  <div style="opacity:0.78;">Warm Lights 75% · Fan Spd 3</div>
                </div>
                <div class="pm-box">
                  <div class="pm-kv"><strong>Master AC</strong><span class="pm-tag pm-tag--sky">24°C IR Sync</span></div>
                  <div style="opacity:0.78;">Eco Sleep Schedule: 10:30 PM</div>
                </div>
                <div class="pm-box">
                  <div class="pm-kv"><strong>Overhead Tank</strong><span class="pm-tag pm-tag--green">88% Full</span></div>
                  <div style="opacity:0.78;">Pump Auto-Cutoff Armed</div>
                </div>
                <div class="pm-box">
                  <div class="pm-kv"><strong>Safety &amp; Gate</strong><span class="pm-tag pm-tag--green">All Clear</span></div>
                  <div style="opacity:0.78;">Gas: 0 ppm · Gate Closed</div>
                </div>
              </div>
            </div>
            <?php
            break;

        case 'hospital-automation':
            ?>
            <div class="pm-shell pm-shell--light">
              <div class="pm-top">
                <strong>Central Nurse &amp; Clinical Environment Console</strong>
                <span class="pm-tag pm-tag--sky">Facility Monitoring Only</span>
              </div>
              <div class="pm-grid-3">
                <div class="pm-box">
                  <div class="pm-kv"><strong>IP Nurse Call — Ward 2</strong><span class="pm-tag pm-tag--rose">Bed 204 Active</span></div>
                  <div>00:18s elapsed · Duty Station Alerted</div>
                </div>
                <div class="pm-box">
                  <div class="pm-kv"><strong>OT-1 Climate</strong><span class="pm-tag pm-tag--green">Within Range</span></div>
                  <div>20.4°C · 48% RH · +15 Pa Pressure</div>
                </div>
                <div class="pm-box">
                  <div class="pm-kv"><strong>Medical Gas Manifold</strong><span class="pm-tag pm-tag--green">Normal</span></div>
                  <div>O₂: 4.2 bar · Vacuum: -520 mmHg</div>
                </div>
              </div>
            </div>
            <?php
            break;

        case 'office-automation':
            ?>
            <div class="pm-shell pm-shell--dark">
              <div class="pm-top">
                <strong>Workplace Facility &amp; Energy Console</strong>
                <span class="pm-tag pm-tag--green">Occupancy Auto-Cutoff On</span>
              </div>
              <div class="pm-grid-3">
                <div class="pm-box">
                  <div class="pm-kv"><strong>Boardroom A</strong><span class="pm-tag pm-tag--amber">Presentation Scene</span></div>
                  <div>Lights 40% · Blinds Down · AC 23°C</div>
                </div>
                <div class="pm-box">
                  <div class="pm-kv"><strong>Workstation Bay 2</strong><span class="pm-tag pm-tag--sky">12/24 Occupied</span></div>
                  <div>CO₂ 610 ppm · Fresh Air Balanced</div>
                </div>
                <div class="pm-box">
                  <div class="pm-kv"><strong>Floor 3 After-Hours</strong><span class="pm-tag pm-tag--green">Standby Saved</span></div>
                  <div>Unoccupied bays powered down</div>
                </div>
              </div>
            </div>
            <?php
            break;

        case 'hotel-automation':
            ?>
            <div class="pm-shell pm-shell--dark">
              <div class="pm-top">
                <strong>GRMS Front-Desk &amp; Room Scene Console</strong>
                <span class="pm-tag pm-tag--amber">42 Rooms Connected</span>
              </div>
              <div class="pm-grid-3">
                <div class="pm-box">
                  <div class="pm-kv"><strong>Suite 301</strong><span class="pm-tag pm-tag--green">Welcome Scene</span></div>
                  <div>Occupied · AC 22°C · Curtains Open</div>
                </div>
                <div class="pm-box">
                  <div class="pm-kv"><strong>Room 302</strong><span class="pm-tag pm-tag--rose">DND Active</span></div>
                  <div>Corridor DND LED On · Bell Muted</div>
                </div>
                <div class="pm-box">
                  <div class="pm-kv"><strong>Room 305</strong><span class="pm-tag pm-tag--sky">MUR Requested</span></div>
                  <div>Housekeeping Task Dispatched</div>
                </div>
              </div>
            </div>
            <?php
            break;

        case 'industrial-automation':
            ?>
            <div class="pm-shell pm-shell--dark">
              <div class="pm-top">
                <strong>Plant Telemetry &amp; Energy Console</strong>
                <span class="pm-tag pm-tag--green">PLC / Modbus Live</span>
              </div>
              <div class="pm-grid-4">
                <div class="pm-box"><div style="opacity:0.65;">Loom Bank A</div><strong style="font-size:1.1rem;color:#34D399;">94.2% Run</strong></div>
                <div class="pm-box"><div style="opacity:0.65;">Compressor 2</div><strong style="font-size:1.1rem;color:#FBBF24;">38.4 kW</strong></div>
                <div class="pm-box"><div style="opacity:0.65;">Boiler Pressure</div><strong style="font-size:1.1rem;color:#38BDF8;">6.8 bar</strong></div>
                <div class="pm-box"><div style="opacity:0.65;">Fault Alerts</div><strong style="font-size:1.1rem;color:#FB7185;">1 Bearing Temp</strong></div>
              </div>
            </div>
            <?php
            break;

        case 'agri-automation':
            ?>
            <div class="pm-shell pm-shell--light">
              <div class="pm-top">
                <strong>AgriSmart Farm Zone &amp; Borewell Controller</strong>
                <span class="pm-tag pm-tag--green">LoRaWAN Link Active</span>
              </div>
              <div class="pm-grid-3">
                <div class="pm-box">
                  <div class="pm-kv"><strong>Borewell Pump 1</strong><span class="pm-tag pm-tag--green">Running (415V)</span></div>
                  <div>Dry-Run Guard Active · 3-Phase OK</div>
                </div>
                <div class="pm-box">
                  <div class="pm-kv"><strong>Drip Zone B</strong><span class="pm-tag pm-tag--sky">Moisture 44%</span></div>
                  <div>Valve Open · 25 mins remaining</div>
                </div>
                <div class="pm-box">
                  <div class="pm-kv"><strong>Fertigation Tank</strong><span class="pm-tag pm-tag--amber">Scheduled 6 AM</span></div>
                  <div>EC 1.4 mS/cm · Solar VFD Ready</div>
                </div>
              </div>
            </div>
            <?php
            break;

        case 'cold-storage-automation':
            ?>
            <div class="pm-shell pm-shell--dark">
              <div class="pm-top">
                <strong>Cold-Chain Chamber &amp; Compressor Monitor</strong>
                <span class="pm-tag pm-tag--green">Audit Log Recording</span>
              </div>
              <div class="pm-grid-3">
                <div class="pm-box"><div style="opacity:0.65;">Deep Freeze Chamber 1</div><strong style="font-size:1.15rem;color:#38BDF8;">-18.4°C</strong><div>Door Closed · 0 Alerts</div></div>
                <div class="pm-box"><div style="opacity:0.65;">Chiller Bay 2</div><strong style="font-size:1.15rem;color:#34D399;">+3.2°C</strong><div>62% RH · Defrost Complete</div></div>
                <div class="pm-box"><div style="opacity:0.65;">Compressor Rack</div><strong style="font-size:1.15rem;color:#FBBF24;">24.1 kW</strong><div>Head Pressure Normal</div></div>
              </div>
            </div>
            <?php
            break;

        case 'dasa-expenses':
            ?>
            <div class="pm-shell pm-shell--light">
              <div class="pm-top">
                <strong>DASA EXPENCES — Project FinOps Ledger</strong>
                <span class="pm-tag pm-tag--green">Live SaaS Platform</span>
              </div>
              <div class="pm-grid-3">
                <div class="pm-box"><div>Quotation Value</div><strong style="font-size:1.1rem;">₹12,40,000</strong><div style="opacity:0.7;">Rev v3 Approved</div></div>
                <div class="pm-box"><div>Site Expenses Logged</div><strong style="font-size:1.1rem;color:#B45309;">₹7,85,400</strong><div style="opacity:0.7;">Vendor + Labour + Material</div></div>
                <div class="pm-box"><div>Net Project Margin</div><strong style="font-size:1.1rem;color:#047857;">₹4,54,600</strong><div style="opacity:0.7;">Milestone 2 Settled</div></div>
              </div>
            </div>
            <?php
            break;

        case 'pharmacy-erp':
            ?>
            <div class="pm-shell pm-shell--light">
              <div class="pm-top">
                <strong>PharmaPulse — Fast Counter POS &amp; Batch Stock</strong>
                <span class="pm-tag pm-tag--green">Live Retail ERP</span>
              </div>
              <div class="pm-grid-2">
                <div class="pm-box">
                  <strong>Active Counter Bill #INV-4092</strong>
                  <div class="pm-kv"><span>Paracetamol 650mg (Batch B41 · Exp 08/27)</span><strong>₹42.00</strong></div>
                  <div class="pm-kv"><span>Azithromycin 500mg (FIFO Strip)</span><strong>₹118.50</strong></div>
                  <div class="pm-kv" style="border-top:1px solid rgba(20,16,23,0.1);margin-top:0.35rem;padding-top:0.45rem;"><strong>Total Payable</strong><strong style="color:#047857;">₹160.50</strong></div>
                </div>
                <div class="pm-box">
                  <strong>Expiry &amp; Reorder Watch</strong>
                  <div class="pm-kv"><span>Near-Expiry (&lt;60 days)</span><span class="pm-tag pm-tag--rose">6 Batches</span></div>
                  <div class="pm-kv"><span>Low Stock Reorder Queue</span><span class="pm-tag pm-tag--amber">14 SKUs</span></div>
                </div>
              </div>
            </div>
            <?php
            break;

        case 'finance-accounting':
            ?>
            <div class="pm-shell pm-shell--light">
              <div class="pm-top">
                <strong>DASA LedgerFlow — Double-Entry &amp; GST Workspace</strong>
                <span class="pm-tag pm-tag--sky">Finance Suite</span>
              </div>
              <div class="pm-grid-3">
                <div class="pm-box"><div>Receivables (&gt;30 Days)</div><strong style="font-size:1.1rem;color:#BE123C;">₹3,42,000</strong></div>
                <div class="pm-box"><div>Bank Statement Sync</div><strong style="font-size:1.1rem;color:#047857;">98.5% Matched</strong></div>
                <div class="pm-box"><div>GST Summary (GSTR-1/3B)</div><strong style="font-size:1.1rem;color:#0369A1;">Ready for Review</strong></div>
              </div>
            </div>
            <?php
            break;

        case 'factory-erp':
            ?>
            <div class="pm-shell pm-shell--dark">
              <div class="pm-top">
                <strong>IoT Textile ERP — Loom Floor &amp; Yarn Lot Traceability</strong>
                <span class="pm-tag pm-tag--amber">NFC + PLC Telemetry</span>
              </div>
              <div class="pm-grid-3">
                <div class="pm-box"><div class="pm-kv"><strong>Yarn Lot #YL-882</strong><span class="pm-tag pm-tag--green">Allocated</span></div><div>40s Combed Cotton · 1,250 kg</div></div>
                <div class="pm-box"><div class="pm-kv"><strong>NFC Bundle #BN-194</strong><span class="pm-tag pm-tag--sky">Stitching</span></div><div>Operator Tap Verified · 120 pcs</div></div>
                <div class="pm-box"><div class="pm-kv"><strong>Shift A Output</strong><span class="pm-tag pm-tag--amber">91.4% Target</span></div><div>4,820 meters woven</div></div>
              </div>
            </div>
            <?php
            break;

        case 'warehouse-erp':
            ?>
            <div class="pm-shell pm-shell--light">
              <div class="pm-top">
                <strong>DASA WMS Hub — Bin Map &amp; PDA Picking</strong>
                <span class="pm-tag pm-tag--sky">Multi-Godown Sync</span>
              </div>
              <div class="pm-grid-3">
                <div class="pm-box"><strong>Bin A-04-R2</strong><div>1,420 units · Barcode Verified</div></div>
                <div class="pm-box"><strong>Wave Pick #WP-77</strong><div>18/20 lines picked · PDA #03</div></div>
                <div class="pm-box"><strong>Dispatch Dock 2</strong><div>E-Way Bill &amp; Packing Slip Ready</div></div>
              </div>
            </div>
            <?php
            break;

        case 'ecommerce-engine':
            ?>
            <div class="pm-shell pm-shell--light">
              <div class="pm-top">
                <strong>DASA CommerceEngine — Storefront &amp; Order Hub</strong>
                <span class="pm-tag pm-tag--green">D2C + B2B Catalog</span>
              </div>
              <div class="pm-grid-3">
                <div class="pm-box"><strong>Today's Orders</strong><div style="font-size:1.1rem;font-weight:800;">64 Paid</div><div>UPI + Card Settlement Synced</div></div>
                <div class="pm-box"><strong>Live Inventory</strong><div style="font-size:1.1rem;font-weight:800;">412 SKUs</div><div>Low-stock variants auto-hidden</div></div>
                <div class="pm-box"><strong>Courier Dispatch</strong><div style="font-size:1.1rem;font-weight:800;">AWB Synced</div><div>WhatsApp tracking active</div></div>
              </div>
            </div>
            <?php
            break;

        case 'snapshare-social':
            ?>
            <div class="pm-shell pm-shell--dark">
              <div class="pm-top">
                <strong>DASA SnapFlow Studio AI — Event Gallery &amp; Face Match</strong>
                <span class="pm-tag pm-tag--amber">QR Guest Selfies</span>
              </div>
              <div class="pm-grid-3">
                <div class="pm-box"><strong>Event Album #WED-209</strong><div>2,480 RAW/JPG indexed</div></div>
                <div class="pm-box"><strong>Guest QR Selfie Lookup</strong><div>18 matched photos in &lt;2s</div></div>
                <div class="pm-box"><strong>Studio Watermark</strong><div>Branded HD downloads active</div></div>
              </div>
            </div>
            <?php
            break;

        case 'school-erp':
        default:
            ?>
            <div class="pm-shell pm-shell--light">
              <div class="pm-top">
                <strong>DASA EduCore — Campus Administration Console</strong>
                <span class="pm-tag pm-tag--green">Live Campus ERP</span>
              </div>
              <div class="pm-grid-4">
                <div class="pm-box"><div>Attendance Today</div><strong style="font-size:1.1rem;color:#047857;">96.4%</strong></div>
                <div class="pm-box"><div>Fee Receipts</div><strong style="font-size:1.1rem;">₹2,18,500</strong></div>
                <div class="pm-box"><div>Bus Routes</div><strong style="font-size:1.1rem;color:#0369A1;">14 Active</strong></div>
                <div class="pm-box"><div>Term Exams</div><strong style="font-size:1.1rem;color:#B45309;">Marks Published</strong></div>
              </div>
            </div>
            <?php
            break;
    }
}
