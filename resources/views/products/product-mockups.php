<?php
/**
 * DASA TECH — Rich Interactive & Domain-Authentic Product Interface Previews
 * Renders realistic SaaS, ERP, POS, IoT, and Studio UIs for each of the 15 /products/<slug> routes.
 */
function render_product_interface_preview(string $productId): void {
    switch ($productId) {
        case 'home-automation':
            ?>
            <div class="pm-shell pm-shell--dark" data-scene-group="smarthome">
              <div class="pm-top">
                <div><strong>Nexomatic SmartHome Hub</strong> <span style="opacity:0.65;">· Offline-First Local Gateway</span></div>
                <span class="pm-tag pm-tag--green">Local Mesh Online</span>
              </div>
              <div class="pm-app-frame">
                <div class="pm-sidebar">
                  <div class="pm-nav-item is-active">Living Room</div>
                  <div class="pm-nav-item">Master Bedroom</div>
                  <div class="pm-nav-item">Overhead Tank &amp; Gate</div>
                  <div class="pm-nav-item">Safety &amp; AQI</div>
                </div>
                <div>
                  <div style="margin-bottom:0.75rem;display:flex;flex-wrap:wrap;gap:0.45rem;">
                    <button type="button" class="pe-scene-pill is-active" data-scene-btn="evening">Evening Scene</button>
                    <button type="button" class="pe-scene-pill" data-scene-btn="away">Away Lock</button>
                    <button type="button" class="pe-scene-pill" data-scene-btn="sleep">Goodnight</button>
                  </div>
                  <div class="pm-grid-2">
                    <button type="button" class="pm-switch-btn is-on">
                      <span>Chandelier &amp; Cove Lights</span>
                      <span class="pm-switch-state pm-tag pm-tag--green">ON</span>
                    </button>
                    <button type="button" class="pm-switch-btn is-on">
                      <span>Ceiling Fan (Speed 3)</span>
                      <span class="pm-switch-state pm-tag pm-tag--green">ON</span>
                    </button>
                    <button type="button" class="pm-switch-btn is-on">
                      <span>Split AC (24°C IR Sync)</span>
                      <span class="pm-switch-state pm-tag pm-tag--green">ON</span>
                    </button>
                    <button type="button" class="pm-switch-btn">
                      <span>Motorised Sheer Curtains</span>
                      <span class="pm-switch-state pm-tag pm-tag--rose">OFF</span>
                    </button>
                  </div>
                  <div class="pm-box" style="margin-top:0.75rem;">
                    <div class="pm-kv"><span>Overhead Water Tank</span><span class="pm-tag pm-tag--green">86% · Pump Cut-Off Armed</span></div>
                    <div class="pm-kv"><span>Main Compound Gate &amp; Gas Sensor</span><span class="pm-tag pm-tag--sky">Closed · 0 ppm Gas</span></div>
                  </div>
                </div>
              </div>
            </div>
            <?php
            break;

        case 'hotel-automation':
            ?>
            <div class="pm-shell pm-shell--dark">
              <div class="pm-top">
                <div><strong>DASA GRMS Front-Desk &amp; Bedside Master Console</strong></div>
                <span class="pm-tag pm-tag--amber">42 Rooms Active</span>
              </div>
              <div class="pm-table-wrap">
                <table class="pm-table">
                  <thead>
                    <tr><th>Room</th><th>Occupancy</th><th>Scene / HVAC</th><th>Corridor Indicator</th><th>Housekeeping</th></tr>
                  </thead>
                  <tbody>
                    <tr><td><strong>Suite 301</strong></td><td><span class="pm-tag pm-tag--green">Occupied</span></td><td>Welcome Scene · 22°C</td><td>Clear</td><td>Checked In</td></tr>
                    <tr><td><strong>Room 302</strong></td><td><span class="pm-tag pm-tag--green">Occupied</span></td><td>Relax Dim · 23°C</td><td><span class="pm-tag pm-tag--rose">DND Active</span></td><td>Bell Muted</td></tr>
                    <tr><td><strong>Room 305</strong></td><td><span class="pm-tag pm-tag--sky">Vacant</span></td><td>Eco Setback · 27°C</td><td><span class="pm-tag pm-tag--amber">MUR Requested</span></td><td>Staff Dispatched</td></tr>
                  </tbody>
                </table>
              </div>
            </div>
            <?php
            break;

        case 'hospital-automation':
            ?>
            <div class="pm-shell pm-shell--light">
              <div class="pm-top">
                <strong>Central Clinical Facility &amp; IP Nurse-Call Console</strong>
                <span class="pm-tag pm-tag--sky">Facility Monitoring (Non-Diagnostic)</span>
              </div>
              <div class="pm-table-wrap">
                <table class="pm-table">
                  <thead>
                    <tr><th>Zone / Ward</th><th>Parameter / Event</th><th>Live Reading</th><th>Status</th><th>Escalation</th></tr>
                  </thead>
                  <tbody>
                    <tr><td><strong>Ward 2 · Bed 204</strong></td><td>IP Nurse Call</td><td>00:18s elapsed</td><td><span class="pm-tag pm-tag--rose">Awaiting Ack</span></td><td>Duty Desk Alerted</td></tr>
                    <tr><td><strong>Operation Theatre 1</strong></td><td>Temp / RH / Pressure</td><td>20.4°C · 48% · +15 Pa</td><td><span class="pm-tag pm-tag--green">In Range</span></td><td>Auto-Logged</td></tr>
                    <tr><td><strong>Medical Gas Manifold</strong></td><td>O₂ &amp; Vacuum Line</td><td>O₂ 4.2 bar · Vac -520</td><td><span class="pm-tag pm-tag--green">Normal</span></td><td>24/7 Telemetry</td></tr>
                  </tbody>
                </table>
              </div>
            </div>
            <?php
            break;

        case 'agri-automation':
            ?>
            <div class="pm-shell pm-shell--light">
              <div class="pm-top">
                <strong>AgriSmart Borewell &amp; Drip Zone Controller</strong>
                <span class="pm-tag pm-tag--green">LoRaWAN Link Active</span>
              </div>
              <div class="pm-app-frame">
                <div class="pm-sidebar">
                  <div class="pm-nav-item is-active">Pump &amp; Phase Guard</div>
                  <div class="pm-nav-item">Drip Zone Schedule</div>
                  <div class="pm-nav-item">Soil Moisture Logs</div>
                </div>
                <div class="pm-table-wrap">
                  <table class="pm-table">
                    <thead><tr><th>Asset / Zone</th><th>Telemetry</th><th>Protection</th><th>Schedule</th></tr></thead>
                    <tbody>
                      <tr><td><strong>Borewell Pump 1</strong></td><td>415V 3-Phase · 11.2A</td><td><span class="pm-tag pm-tag--green">Dry-Run Guard OK</span></td><td>Running (25m left)</td></tr>
                      <tr><td><strong>Drip Block B (Coconut)</strong></td><td>Moisture 44% (30cm)</td><td><span class="pm-tag pm-tag--sky">Solenoid Open</span></td><td>Auto Cutoff @ 55%</td></tr>
                      <tr><td><strong>Fertigation Tank</strong></td><td>EC 1.4 mS/cm</td><td><span class="pm-tag pm-tag--amber">Solar VFD Ready</span></td><td>Next: 06:00 AM</td></tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <?php
            break;

        case 'cold-storage-automation':
            ?>
            <div class="pm-shell pm-shell--dark">
              <div class="pm-top">
                <strong>Cold-Chain Chamber &amp; Compressor Rack Monitor</strong>
                <span class="pm-tag pm-tag--green">Continuous Audit Log</span>
              </div>
              <div class="pm-table-wrap">
                <table class="pm-table">
                  <thead><tr><th>Chamber / Rack</th><th>Temp / Humidity</th><th>Door &amp; Defrost</th><th>Power Draw</th><th>Alert State</th></tr></thead>
                  <tbody>
                    <tr><td><strong>Deep Freeze 1</strong></td><td><strong style="color:#38BDF8;">-18.4°C</strong> · 54% RH</td><td>Closed (08:12)</td><td>14.2 kW</td><td><span class="pm-tag pm-tag--green">Normal</span></td></tr>
                    <tr><td><strong>Chiller Bay 2</strong></td><td><strong style="color:#34D399;">+3.2°C</strong> · 62% RH</td><td>Defrost Complete</td><td>9.9 kW</td><td><span class="pm-tag pm-tag--green">Normal</span></td></tr>
                    <tr><td><strong>Dispatch Ante-Room</strong></td><td><strong style="color:#FBBF24;">+10.8°C</strong></td><td>Open (2m 10s)</td><td>3.1 kW</td><td><span class="pm-tag pm-tag--amber">Door Timer Watch</span></td></tr>
                  </tbody>
                </table>
              </div>
            </div>
            <?php
            break;

        case 'industrial-automation':
        case 'office-automation':
        case 'factory-erp':
            $isTextile = ($productId === 'factory-erp');
            $isOffice = ($productId === 'office-automation');
            ?>
            <div class="pm-shell pm-shell--dark">
              <div class="pm-top">
                <strong><?php echo $isTextile ? 'IoT Textile ERP — Loom &amp; NFC Bundle Console' : ($isOffice ? 'Office Facility &amp; HVAC Energy Console' : 'Plant Telemetry, PLC/SCADA &amp; Energy Console'); ?></strong>
                <span class="pm-tag pm-tag--green"><?php echo $isOffice ? 'Occupancy Rules On' : 'PLC / Edge Live'; ?></span>
              </div>
              <div class="pm-table-wrap">
                <table class="pm-table">
                  <thead>
                    <tr>
                      <th><?php echo $isOffice ? 'Floor / Zone' : 'Machine / Line'; ?></th>
                      <th><?php echo $isTextile ? 'Yarn Lot / Bundle' : ($isOffice ? 'Occupancy / IAQ' : 'Live Telemetry'); ?></th>
                      <th>Energy Draw</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if ($isOffice): ?>
                    <tr><td><strong>Boardroom A</strong></td><td>8 / 12 Seats · CO₂ 580 ppm</td><td>4.2 kW</td><td><span class="pm-tag pm-tag--amber">Presentation Scene</span></td></tr>
                    <tr><td><strong>Engineering Bay 2</strong></td><td>19 / 24 Seats · 23.5°C</td><td>11.4 kW</td><td><span class="pm-tag pm-tag--green">HVAC Balanced</span></td></tr>
                    <tr><td><strong>Floor 3 Wing B</strong></td><td>0 Seats (18m empty)</td><td>0.4 kW</td><td><span class="pm-tag pm-tag--sky">Auto Standby</span></td></tr>
                    <?php elseif ($isTextile): ?>
                    <tr><td><strong>Airjet Loom Bank A</strong></td><td>Yarn Lot #YL-882 (40s Combed)</td><td>42.6 kW</td><td><span class="pm-tag pm-tag--green">94.2% Efficiency</span></td></tr>
                    <tr><td><strong>Sewing Line 3</strong></td><td>NFC Bundle #BN-194 (120 pcs)</td><td>8.4 kW</td><td><span class="pm-tag pm-tag--sky">Operator Verified</span></td></tr>
                    <tr><td><strong>Dyeing Vessel 2</strong></td><td>Batch #DV-44 · 118°C / 3.2 bar</td><td>29.0 kW</td><td><span class="pm-tag pm-tag--amber">Cycle 78%</span></td></tr>
                    <?php else: ?>
                    <tr><td><strong>CNC / Loom Bay 1</strong></td><td>Spindle 1,420 RPM · 0 Stops</td><td>38.4 kW</td><td><span class="pm-tag pm-tag--green">Running (94.6%)</span></td></tr>
                    <tr><td><strong>Main Compressor 2</strong></td><td>7.1 bar · Bearing 68°C</td><td>24.8 kW</td><td><span class="pm-tag pm-tag--amber">Temp Watch</span></td></tr>
                    <tr><td><strong>Sub-Station Feeder</strong></td><td>PF 0.98 · 414V Balanced</td><td>112.0 kW</td><td><span class="pm-tag pm-tag--green">Within Demand</span></td></tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
            <?php
            break;

        case 'dasa-expenses':
        case 'finance-accounting':
        case 'pharmacy-erp':
        case 'school-erp':
            ?>
            <div class="pm-shell pm-shell--light">
              <div class="pm-top">
                <strong><?php
                  echo $productId === 'dasa-expenses' ? 'DASA EXPENCES — Project FinOps &amp; Milestone Ledger' :
                       ($productId === 'pharmacy-erp' ? 'PharmaPulse — Fast Counter Billing &amp; Batch Expiry' :
                       ($productId === 'school-erp' ? 'DASA EduCore — Campus Fees, Attendance &amp; Transport' :
                       'DASA LedgerFlow — Double-Entry &amp; GST Reconciliation'));
                ?></strong>
                <span class="pm-tag pm-tag--green"><?php echo $productId === 'finance-accounting' ? 'GST &amp; Bank Sync' : 'Live Workspace'; ?></span>
              </div>
              <div class="pm-app-frame">
                <div class="pm-sidebar">
                  <?php if ($productId === 'dasa-expenses'): ?>
                  <div class="pm-nav-item is-active">Project P&amp;L</div>
                  <div class="pm-nav-item">Quotations (v3)</div>
                  <div class="pm-nav-item">Vendor Payouts</div>
                  <div class="pm-nav-item">Milestone Handover</div>
                  <?php elseif ($productId === 'pharmacy-erp'): ?>
                  <div class="pm-nav-item is-active">Counter POS (#4092)</div>
                  <div class="pm-nav-item">Batch &amp; FIFO Stock</div>
                  <div class="pm-nav-item">Expiry Watch (6)</div>
                  <div class="pm-nav-item">Supplier GRN</div>
                  <?php elseif ($productId === 'school-erp'): ?>
                  <div class="pm-nav-item is-active">Fee &amp; Dues Desk</div>
                  <div class="pm-nav-item">Biometric Attendance</div>
                  <div class="pm-nav-item">Bus Routes (14)</div>
                  <div class="pm-nav-item">Exam Marks</div>
                  <?php else: ?>
                  <div class="pm-nav-item is-active">General Ledger</div>
                  <div class="pm-nav-item">AR Aging (&gt;30d)</div>
                  <div class="pm-nav-item">Bank Reconciliation</div>
                  <div class="pm-nav-item">GSTR-1 / 3B</div>
                  <?php endif; ?>
                </div>
                <div class="pm-table-wrap">
                  <table class="pm-table">
                    <?php if ($productId === 'dasa-expenses'): ?>
                    <thead><tr><th>Project / Cost Head</th><th>Quoted / Budget</th><th>Actual Spend</th><th>Status</th></tr></thead>
                    <tbody>
                      <tr><td><strong>Erode Plant Automation</strong></td><td>₹12,40,000</td><td>₹7,85,400</td><td><span class="pm-tag pm-tag--green">+36.6% Margin</span></td></tr>
                      <tr><td><strong>Site Material &amp; Panel</strong></td><td>₹5,20,000</td><td>₹4,98,200</td><td><span class="pm-tag pm-tag--sky">Vouchers Verified</span></td></tr>
                      <tr><td><strong>Milestone 2 Invoice</strong></td><td>₹4,50,000</td><td>₹4,50,000 Paid</td><td><span class="pm-tag pm-tag--green">Settled (UPI/NEFT)</span></td></tr>
                    </tbody>
                    <?php elseif ($productId === 'pharmacy-erp'): ?>
                    <thead><tr><th>Medicine / SKU</th><th>Batch &amp; Expiry</th><th>Qty</th><th>Line Total</th></tr></thead>
                    <tbody>
                      <tr><td><strong>Paracetamol 650mg</strong></td><td>B41 · Exp 08/27</td><td>2 Strips</td><td>₹42.00</td></tr>
                      <tr><td><strong>Azithromycin 500mg</strong></td><td>AZ9 · Exp 11/26</td><td>1 Strip</td><td>₹118.50</td></tr>
                      <tr><td><strong>Expiry Alert Watch</strong></td><td>&lt;60 Days Stock</td><td>6 Batches</td><td><span class="pm-tag pm-tag--rose">Return Queue</span></td></tr>
                    </tbody>
                    <?php elseif ($productId === 'school-erp'): ?>
                    <thead><tr><th>Department / Metric</th><th>Today's Summary</th><th>Pending</th><th>Status</th></tr></thead>
                    <tbody>
                      <tr><td><strong>Student Attendance</strong></td><td>1,428 / 1,481 Present</td><td>53 Absent SMS Sent</td><td><span class="pm-tag pm-tag--green">96.4%</span></td></tr>
                      <tr><td><strong>Term 2 Fee Desk</strong></td><td>₹2,18,500 Collected</td><td>18 Dues Alerts</td><td><span class="pm-tag pm-tag--sky">Receipts Issued</span></td></tr>
                      <tr><td><strong>Transport Fleet</strong></td><td>14 Buses Active</td><td>0 Delays</td><td><span class="pm-tag pm-tag--green">All Checked In</span></td></tr>
                    </tbody>
                    <?php else: ?>
                    <thead><tr><th>Ledger / Voucher</th><th>Amount</th><th>Tax / GST</th><th>Reconciliation</th></tr></thead>
                    <tbody>
                      <tr><td><strong>Sales Invoice #GS-904</strong></td><td>₹1,85,000</td><td>18% IGST</td><td><span class="pm-tag pm-tag--green">GSTR-1 Ready</span></td></tr>
                      <tr><td><strong>HDFC Bank Feed</strong></td><td>42 Entries</td><td>Matched 41/42</td><td><span class="pm-tag pm-tag--amber">1 Pending Review</span></td></tr>
                      <tr><td><strong>Receivables &gt;30 Days</strong></td><td>₹3,42,000</td><td>6 Parties</td><td><span class="pm-tag pm-tag--rose">Reminder Queued</span></td></tr>
                    </tbody>
                    <?php endif; ?>
                  </table>
                </div>
              </div>
            </div>
            <?php
            break;

        case 'warehouse-erp':
        case 'ecommerce-engine':
        case 'snapshare-social':
        default:
            $isDark = ($productId === 'snapshare-social');
            ?>
            <div class="pm-shell <?php echo $isDark ? 'pm-shell--dark' : 'pm-shell--light'; ?>">
              <div class="pm-top">
                <strong><?php
                  echo $productId === 'warehouse-erp' ? 'DASA WMS Hub — Bin Map &amp; PDA Wave Picking' :
                       ($productId === 'ecommerce-engine' ? 'DASA CommerceEngine — Storefront &amp; Order Hub' :
                       'DASA SnapFlow Studio AI — Event Gallery &amp; QR Face Match');
                ?></strong>
                <span class="pm-tag pm-tag--amber"><?php echo $productId === 'snapshare-social' ? 'AI Face Indexing' : 'Real-Time Sync'; ?></span>
              </div>
              <div class="pm-table-wrap">
                <table class="pm-table">
                  <?php if ($productId === 'warehouse-erp'): ?>
                  <thead><tr><th>Godown / Bin</th><th>SKU / Batch</th><th>Pick Task</th><th>Status</th></tr></thead>
                  <tbody>
                    <tr><td><strong>Aisle A · Bin 04-R2</strong></td><td>1,420 Units · Barcode OK</td><td>PDA #03 Assigned</td><td><span class="pm-tag pm-tag--green">Verified</span></td></tr>
                    <tr><td><strong>Wave Pick #WP-77</strong></td><td>20 Order Lines</td><td>18 / 20 Picked</td><td><span class="pm-tag pm-tag--sky">In Progress</span></td></tr>
                    <tr><td><strong>Dispatch Dock 2</strong></td><td>E-Way Bill #EWB-902</td><td>Packing Slip Ready</td><td><span class="pm-tag pm-tag--amber">Ready to Load</span></td></tr>
                  </tbody>
                  <?php elseif ($productId === 'ecommerce-engine'): ?>
                  <thead><tr><th>Order / SKU</th><th>Channel</th><th>Payment &amp; Stock</th><th>Fulfillment</th></tr></thead>
                  <tbody>
                    <tr><td><strong>Order #ORD-8821</strong></td><td>D2C Storefront</td><td>₹2,490 · UPI Paid</td><td><span class="pm-tag pm-tag--green">AWB Generated</span></td></tr>
                    <tr><td><strong>Cotton Kurta (L)</strong></td><td>Catalog Sync</td><td>14 Left (Auto-Reserve)</td><td><span class="pm-tag pm-tag--sky">In Stock</span></td></tr>
                    <tr><td><strong>Wholesale B2B Cart</strong></td><td>Dealer Portal</td><td>₹48,500 · GST Invoice</td><td><span class="pm-tag pm-tag--amber">Dispatched</span></td></tr>
                  </tbody>
                  <?php else: ?>
                  <thead><tr><th>Event Album / Action</th><th>Media Count</th><th>Match Speed</th><th>Delivery</th></tr></thead>
                  <tbody>
                    <tr><td><strong>Wedding #WED-209</strong></td><td>2,480 RAW/JPG</td><td>Indexed</td><td><span class="pm-tag pm-tag--green">QR Live</span></td></tr>
                    <tr><td><strong>Guest Selfie Lookup</strong></td><td>18 Matched Photos</td><td>&lt; 2 seconds</td><td><span class="pm-tag pm-tag--sky">Watermarked HD</span></td></tr>
                    <tr><td><strong>Client Selection</strong></td><td>120 Album Picks</td><td>Synced to Studio</td><td><span class="pm-tag pm-tag--amber">Ready for Print</span></td></tr>
                  </tbody>
                  <?php endif; ?>
                </table>
              </div>
            </div>
            <?php
            break;
    }
}
