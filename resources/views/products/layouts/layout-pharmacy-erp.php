<?php
/**
 * DASA TECH — DASA Pharmacy ERP
 * Complete Enterprise Healthcare SaaS Explore Product Page (/products/pharmacy-erp)
 */
$ph = $phMeta ?? require __DIR__ . '/../../../../app/data/product_details/pharmacy_erp_full.php';
?>
<link rel="stylesheet" href="/assets/css/pharmacy-erp.css?v=20261227" />

<div class="ph-root">
  <!-- 3. HERO SECTION -->
  <section class="ph-hero">
    <div class="ph-container">
      <nav aria-label="Breadcrumb" class="ph-breadcrumb">
        <div>
          <a href="/">Home</a> &nbsp;/&nbsp; <a href="/products">Products</a> &nbsp;/&nbsp; <strong style="color:#2563EB;">DASA Pharmacy ERP</strong>
        </div>
        <div style="display:flex;gap:0.6rem;flex-wrap:wrap;">
          <a href="/products" style="padding:0.3rem 0.8rem;border-radius:9999px;border:1px solid rgba(11,22,44,0.14);background:#FFFFFF;">All Products</a>
          <a href="<?php echo htmlspecialchars($ph['live_url']); ?>" target="_blank" rel="noopener noreferrer" style="padding:0.3rem 0.8rem;border-radius:9999px;border:1px solid rgba(37,99,235,0.28);background:#F0F7FF;color:#1D4ED8;font-weight:700;">Live App &#8599;</a>
        </div>
      </nav>

      <div class="ph-hero-grid">
        <div>
          <span class="ph-eyebrow">ENTERPRISE PHARMACY MANAGEMENT SAAS</span>
          <h1 class="ph-h1">Complete Control Over Every Pharmacy Operation.</h1>
          <p class="ph-hero-sub">
            One intelligent platform to manage medicines, inventory, procurement, prescriptions, billing, warehouses, and multiple pharmacy branches — all from one centralized system.
          </p>
          <div class="ph-cta-row">
            <a href="#pharmacy-features" class="ph-btn-primary">Explore Features</a>
            <a href="#pharmacy-enquiry" class="ph-btn-secondary">Request a Demo</a>
            <a href="<?php echo htmlspecialchars($ph['live_url']); ?>" target="_blank" rel="noopener noreferrer" class="ph-btn-secondary">View Platform &#8599;</a>
          </div>
        </div>

        <!-- Interactive 3D Floating Pharmacy ERP Dashboard -->
        <div class="ph-hero-stage">
          <div class="ph-capsule" style="width:44px;height:18px;top:-14px;right:24px;"></div>
          <div class="ph-capsule" style="width:32px;height:14px;bottom:-12px;left:18px;animation-delay:1.4s;"></div>
          <div class="ph-hero-3d-card" id="ph-3d-hero">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:0.75rem 1rem;background:rgba(255,255,255,0.06);border-bottom:1px solid rgba(255,255,255,0.1);font-size:0.75rem;">
              <strong style="color:#22D3EE;">DASA Pharmacy ERP · Live Command View</strong>
              <span class="ph-pill ph-pill--cyan">Illustrative SaaS View</span>
            </div>
            <div style="padding:1.1rem;">
              <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0.65rem;">
                <div style="padding:0.7rem;border-radius:0.65rem;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);"><div style="font-size:0.66rem;opacity:0.7;">TOTAL SALES (DEMO)</div><strong style="font-size:1.1rem;color:#34D399;">₹1,48,920</strong></div>
                <div style="padding:0.7rem;border-radius:0.65rem;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);"><div style="font-size:0.66rem;opacity:0.7;">AVAILABLE STOCK</div><strong style="font-size:1.1rem;color:#60A5FA;">12,480 Units</strong></div>
                <div style="padding:0.7rem;border-radius:0.65rem;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);"><div style="font-size:0.66rem;opacity:0.7;">LOW STOCK ALERTS</div><strong style="font-size:1.1rem;color:#FBBF24;">14 SKUs</strong></div>
                <div style="padding:0.7rem;border-radius:0.65rem;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);"><div style="font-size:0.66rem;opacity:0.7;">EXPIRING MEDICINES</div><strong style="font-size:1.1rem;color:#FB7185;">6 Batches (&lt;60d)</strong></div>
                <div style="padding:0.7rem;border-radius:0.65rem;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);"><div style="font-size:0.66rem;opacity:0.7;">PURCHASE ORDERS</div><strong style="font-size:1.05rem;">4 Open POs</strong></div>
                <div style="padding:0.7rem;border-radius:0.65rem;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);"><div style="font-size:0.66rem;opacity:0.7;">BRANCH PERFORMANCE</div><strong style="font-size:1.05rem;color:#22D3EE;">3 Outlets Synced</strong></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. TRUST AND BUSINESS SCALE -->
  <section class="ph-sec ph-sec--white">
    <div class="ph-container">
      <span class="ph-tag">Scale &amp; Fit</span>
      <h2 class="ph-h2">Built for Every Scale of Pharmacy Business</h2>
      <div class="ph-g4" style="margin-top:1.75rem;">
        <?php foreach ($ph['segments'] as $seg): ?>
        <div class="ph-card" style="padding:0;overflow:hidden;">
          <img src="<?php echo htmlspecialchars($seg[2]); ?>" alt="<?php echo htmlspecialchars($seg[0]); ?>" style="width:100%;height:150px;object-fit:cover;display:block;" loading="lazy">
          <div style="padding:1.1rem;">
            <strong style="font-size:1rem;"><?php echo htmlspecialchars($seg[0]); ?></strong>
            <p style="margin:0.4rem 0 0;font-size:0.83rem;color:rgba(11,22,44,0.75);"><?php echo htmlspecialchars($seg[1]); ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 5. OPERATIONAL CHALLENGES -->
  <section class="ph-sec ph-sec--ice">
    <div class="ph-container">
      <span class="ph-tag">Problem to Solution</span>
      <h2 class="ph-h2">Pharmacy Operations Shouldn't Be Complicated.</h2>
      <div class="ph-g2" style="margin-top:1.75rem;">
        <?php foreach ($ph['challenges'] as $idx => $ch): ?>
        <div class="ph-card">
          <div style="display:flex;justify-content:space-between;align-items:center;">
            <span class="ph-pill ph-pill--rose">Challenge 0<?php echo $idx + 1; ?></span>
            <span class="ph-pill ph-pill--green">DASA Pharmacy Fix</span>
          </div>
          <div style="margin-top:0.5rem;font-weight:700;color:#BE123C;"><?php echo htmlspecialchars($ch[0]); ?></div>
          <div style="margin-top:0.35rem;font-size:0.85rem;color:rgba(11,22,44,0.8);"><?php echo htmlspecialchars($ch[1]); ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 6. COMPLETE 15-MODULE FEATURE EXPLORATION -->
  <section id="pharmacy-features" class="ph-sec ph-sec--white">
    <div class="ph-container">
      <div class="ph-g2" style="align-items:center;margin-bottom:2rem;">
        <div>
          <span class="ph-tag">15 Integrated Modules</span>
          <h2 class="ph-h2">Complete Pharmacy ERP Feature Architecture</h2>
          <p class="ph-lead">Every operational layer—from Medicine Master, Suppliers, Procurement, Cold Storage, and FEFO Dispensing to POS Billing, HR/Payroll, and RBAC Security—works inside one connected database.</p>
        </div>
        <div style="border-radius:1rem;padding:0.45rem;background:#F0F7FF;border:1px solid rgba(37,99,235,0.18);">
          <img src="<?php echo htmlspecialchars($ph['cold_img']); ?>" alt="Cold storage and batch-tracked pharmaceutical inventory" style="width:100%;height:210px;object-fit:cover;border-radius:0.75rem;display:block;" loading="lazy">
        </div>
      </div>

      <div class="ph-g3">
        <?php foreach ($ph['modules'] as $m): ?>
        <div class="ph-card">
          <span class="ph-pill ph-pill--blue">Module <?php echo htmlspecialchars($m[0]); ?></span>
          <h3 style="margin:0.5rem 0 0.55rem;font-size:1.05rem;font-weight:800;"><?php echo htmlspecialchars($m[1]); ?></h3>
          <ul style="margin:0;padding-left:1.1rem;font-size:0.83rem;color:rgba(11,22,44,0.78);display:flex;flex-direction:column;gap:0.3rem;">
            <?php foreach ($m[2] as $item): ?><li><?php echo htmlspecialchars($item); ?></li><?php endforeach; ?>
          </ul>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 7. INTERACTIVE ERP DASHBOARD SHOWCASE -->
  <section class="ph-sec ph-sec--navy">
    <div class="ph-container">
      <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:1rem;">
        <div>
          <span class="ph-tag">Interactive SaaS Workspace</span>
          <h2 class="ph-h2">Explore the DASA Pharmacy ERP Console</h2>
        </div>
        <div class="ph-tabs" role="tablist">
          <button type="button" class="ph-tab is-active" data-ph-tab="dashboard">Dashboard</button>
          <button type="button" class="ph-tab" data-ph-tab="inventory">Inventory</button>
          <button type="button" class="ph-tab" data-ph-tab="procurement">Procurement</button>
          <button type="button" class="ph-tab" data-ph-tab="billing">Billing</button>
          <button type="button" class="ph-tab" data-ph-tab="reports">Reports</button>
        </div>
      </div>

      <div class="ph-card ph-card--navy" style="margin-top:1.75rem;padding:1.5rem;">
        <div data-ph-panel="dashboard">
          <div style="display:flex;justify-content:space-between;margin-bottom:1rem;"><strong style="color:#22D3EE;">Executive Overview (Illustrative Demo Data)</strong><span class="ph-pill ph-pill--green">All Branches Online</span></div>
          <div class="ph-g4">
            <div style="padding:0.9rem;border-radius:0.75rem;background:rgba(255,255,255,0.06);"><div>Daily Sales</div><strong style="font-size:1.2rem;color:#34D399;">₹1,48,920</strong></div>
            <div style="padding:0.9rem;border-radius:0.75rem;background:rgba(255,255,255,0.06);"><div>Active SKUs</div><strong style="font-size:1.2rem;color:#60A5FA;">3,420</strong></div>
            <div style="padding:0.9rem;border-radius:0.75rem;background:rgba(255,255,255,0.06);"><div>Pending Rx</div><strong style="font-size:1.2rem;color:#FBBF24;">19</strong></div>
            <div style="padding:0.9rem;border-radius:0.75rem;background:rgba(255,255,255,0.06);"><div>Near-Expiry Alerts</div><strong style="font-size:1.2rem;color:#FB7185;">6 Batches</strong></div>
          </div>
        </div>
        <div data-ph-panel="inventory" class="ph-hidden">
          <strong style="color:#22D3EE;">Batch &amp; Cold-Storage Stock (FEFO Ready)</strong>
          <div class="ph-table-wrap" style="margin-top:0.85rem;color:#0B162C;">
            <table class="ph-table"><thead><tr><th>Medicine</th><th>Batch</th><th>Expiry</th><th>Rack / Cold Unit</th><th>Qty</th></tr></thead>
            <tbody><tr><td>Amoxicillin 500mg</td><td>AMX-41</td><td>09/2026</td><td>Rack B-04</td><td>420 Strips</td></tr><tr><td>Human Insulin 40IU</td><td>INS-19</td><td>07/2026</td><td>Cold Unit #1 (4.2°C)</td><td>65 Vials</td></tr></tbody></table>
          </div>
        </div>
        <div data-ph-panel="procurement" class="ph-hidden">
          <strong style="color:#22D3EE;">Procurement &amp; GRN Pipeline</strong>
          <div class="ph-table-wrap" style="margin-top:0.85rem;color:#0B162C;">
            <table class="ph-table"><thead><tr><th>Document</th><th>Supplier</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody><tr><td>PO-2026-114</td><td>MedLine Pharma Distributors</td><td>₹2,14,500</td><td><span class="ph-pill ph-pill--blue">Approved</span></td></tr><tr><td>GRN-2026-089</td><td>Apex Healthcare Depot</td><td>₹96,800</td><td><span class="ph-pill ph-pill--green">Batches Created</span></td></tr></tbody></table>
          </div>
        </div>
        <div data-ph-panel="billing" class="ph-hidden">
          <strong style="color:#22D3EE;">POS &amp; FEFO Dispensing Counter</strong>
          <div class="ph-table-wrap" style="margin-top:0.85rem;color:#0B162C;">
            <table class="ph-table"><thead><tr><th>Invoice</th><th>Type</th><th>FEFO Batch</th><th>Payment</th><th>Total</th></tr></thead>
            <tbody><tr><td>INV-9041</td><td>Rx-Linked</td><td>Auto-Picked Earliest Expiry</td><td>UPI + Cash</td><td><strong>₹640.00</strong></td></tr><tr><td>INV-9042</td><td>Walk-In</td><td>Batch B41</td><td>Card</td><td><strong>₹215.00</strong></td></tr></tbody></table>
          </div>
        </div>
        <div data-ph-panel="reports" class="ph-hidden">
          <strong style="color:#22D3EE;">Consolidated Reports &amp; Analytics</strong>
          <div class="ph-g3" style="margin-top:0.85rem;">
            <div style="padding:0.9rem;border-radius:0.75rem;background:rgba(255,255,255,0.06);"><strong>Sales &amp; Monthly Summary</strong><div style="font-size:0.8rem;opacity:0.8;margin-top:0.25rem;">Branch-wise revenue &amp; GST breakdown</div></div>
            <div style="padding:0.9rem;border-radius:0.75rem;background:rgba(255,255,255,0.06);"><strong>Expiry &amp; Low-Stock</strong><div style="font-size:0.8rem;opacity:0.8;margin-top:0.25rem;">Quarantine &amp; reorder threshold logs</div></div>
            <div style="padding:0.9rem;border-radius:0.75rem;background:rgba(255,255,255,0.06);"><strong>GRN &amp; Supplier Payments</strong><div style="font-size:0.8rem;opacity:0.8;margin-top:0.25rem;">Credit notes, returns &amp; settlement status</div></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 8. 12-STEP END-TO-END WORKFLOW -->
  <section class="ph-sec ph-sec--ice">
    <div class="ph-container">
      <span class="ph-tag">Connected Lifecycle</span>
      <h2 class="ph-h2">From Medicine Procurement to Final Billing — One Connected Workflow.</h2>
      <div class="ph-g4" style="margin-top:1.75rem;">
        <?php foreach ($ph['workflow'] as $wf): ?>
        <div class="ph-card">
          <span class="ph-pill ph-pill--cyan">Step <?php echo htmlspecialchars($wf[0]); ?></span>
          <div style="margin-top:0.45rem;font-weight:700;font-size:0.95rem;"><?php echo htmlspecialchars($wf[1]); ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 9. MULTI-BRANCH + 10. RBAC + 11. REPORTING -->
  <section class="ph-sec ph-sec--white">
    <div class="ph-container">
      <div class="ph-g2" style="align-items:center;">
        <div>
          <span class="ph-tag">Multi-Branch Architecture</span>
          <h2 class="ph-h2">One Centralized System. Multiple Pharmacy Locations.</h2>
          <p class="ph-lead">Connect your central warehouse and multiple pharmacy outlets with centralized stock visibility, inter-branch stock transfers, outlet monitoring, and consolidated reporting.</p>
          <div style="margin-top:1.25rem;display:flex;flex-wrap:wrap;gap:0.5rem;">
            <span class="ph-pill ph-pill--blue">Central Warehouse</span>
            <span class="ph-pill ph-pill--cyan">Branch Stock Transfers</span>
            <span class="ph-pill ph-pill--green">Outlet Monitoring</span>
            <span class="ph-pill ph-pill--violet">Consolidated Reports</span>
          </div>
        </div>
        <div class="ph-card" style="text-align:center;">
          <svg viewBox="0 0 420 190" style="width:100%;max-width:420px;height:auto;" role="img" aria-label="Multi-branch warehouse to pharmacy outlet network">
            <rect x="135" y="14" width="150" height="44" rx="10" fill="#0B162C"/>
            <text x="210" y="40" text-anchor="middle" fill="#22D3EE" font-size="12" font-weight="700">Central Warehouse</text>
            <line x1="210" y1="58" x2="70" y2="126" stroke="#2563EB" stroke-width="2" stroke-dasharray="4 4"/>
            <line x1="210" y1="58" x2="210" y2="126" stroke="#2563EB" stroke-width="2" stroke-dasharray="4 4"/>
            <line x1="210" y1="58" x2="350" y2="126" stroke="#2563EB" stroke-width="2" stroke-dasharray="4 4"/>
            <rect x="15" y="126" width="110" height="44" rx="8" fill="#F0F7FF" stroke="#2563EB"/>
            <text x="70" y="152" text-anchor="middle" fill="#0B162C" font-size="11" font-weight="700">Retail Branch 1</text>
            <rect x="155" y="126" width="110" height="44" rx="8" fill="#F0F7FF" stroke="#2563EB"/>
            <text x="210" y="152" text-anchor="middle" fill="#0B162C" font-size="11" font-weight="700">Hospital Unit</text>
            <rect x="295" y="126" width="110" height="44" rx="8" fill="#F0F7FF" stroke="#2563EB"/>
            <text x="350" y="152" text-anchor="middle" fill="#0B162C" font-size="11" font-weight="700">Retail Branch 2</text>
          </svg>
        </div>
      </div>

      <!-- 10. RBAC Selector -->
      <div style="margin-top:3.5rem;">
        <span class="ph-tag">Role-Based Access Control</span>
        <h2 class="ph-h2">Permissions Tailored to Every Pharmacy Role</h2>
        <p class="ph-lead">Module visibility and actions depend on assigned roles (including HR Manager support in the HR module).</p>
        <div class="ph-tabs" style="margin-top:1.25rem;">
          <?php $rIdx = 0; foreach ($ph['roles'] as $rName => $rData): ?>
          <button type="button" class="ph-tab <?php echo $rIdx === 0 ? 'is-active' : ''; ?>" data-role-btn="<?php echo $rIdx++; ?>"><?php echo htmlspecialchars($rName); ?></button>
          <?php endforeach; ?>
        </div>
        <div style="margin-top:1rem;">
          <?php $rIdx = 0; foreach ($ph['roles'] as $rName => $rData): ?>
          <div data-role-panel="<?php echo $rIdx; ?>" class="ph-card <?php echo $rIdx === 0 ? '' : 'ph-hidden'; ?>">
            <strong style="font-size:1.05rem;color:#1D4ED8;"><?php echo htmlspecialchars($rName); ?> Workspace</strong>
            <p style="margin:0.45rem 0 0.85rem;font-size:0.88rem;"><?php echo htmlspecialchars($rData[0]); ?></p>
            <div style="display:flex;flex-wrap:wrap;gap:0.45rem;">
              <?php foreach ($rData[1] as $perm): ?><span class="ph-pill ph-pill--blue"><?php echo htmlspecialchars($perm); ?></span><?php endforeach; ?>
            </div>
          </div>
          <?php $rIdx++; endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- 12. SECURITY & 13. FUTURE-READY CAPABILITIES -->
  <section class="ph-sec ph-sec--ice">
    <div class="ph-container">
      <div class="ph-g2">
        <div class="ph-card">
          <span class="ph-tag">Implemented Security Controls</span>
          <h2 class="ph-h2" style="font-size:1.65rem;">Your Pharmacy Data. Protected and Controlled.</h2>
          <ul style="margin:1rem 0 0;padding-left:1.1rem;font-size:0.86rem;display:flex;flex-direction:column;gap:0.4rem;">
            <li>JWT authentication &amp; rotating refresh tokens</li>
            <li>Role-based authorization (RBAC) across 7+ roles</li>
            <li>Login rate limiting &amp; CORS allowlisting</li>
            <li>Sanitized error logging &amp; comprehensive audit logs</li>
          </ul>
        </div>
        <div class="ph-card" style="border-color:rgba(124,58,237,0.28);">
          <span class="ph-pill ph-pill--violet">Planned / Recommended Next-Phase</span>
          <h2 class="ph-h2" style="font-size:1.65rem;margin-top:0.5rem;">Future-Ready Integrations</h2>
          <p style="margin:0.45rem 0 0.75rem;font-size:0.83rem;color:rgba(11,22,44,0.72);">Clearly separated from currently live capabilities:</p>
          <ul style="margin:0;padding-left:1.1rem;font-size:0.84rem;display:flex;flex-direction:column;gap:0.35rem;">
            <?php foreach ($ph['future_roadmap'] as $fr): ?><li><?php echo htmlspecialchars($fr); ?></li><?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- 14. FINAL CTA & DEMO FORM -->
  <section id="pharmacy-enquiry" class="ph-sec ph-sec--navy" style="border-bottom:none;">
    <div class="ph-container">
      <div class="ph-g2" style="align-items:center;">
        <div>
          <span class="ph-tag">Get Started</span>
          <h2 class="ph-h2">Ready to Transform Your Pharmacy Operations?</h2>
          <p class="ph-lead">Bring your pharmacy operations, inventory, procurement, billing, and business intelligence together with DASA Pharmacy ERP.</p>
          <div class="ph-cta-row">
            <a href="/contact" class="ph-btn-secondary">Talk to Our Team</a>
            <a href="<?php echo htmlspecialchars($ph['live_url']); ?>" target="_blank" rel="noopener noreferrer" class="ph-btn-primary">Launch Live App &#8599;</a>
          </div>
        </div>
        <div>
          <form id="pharmacy-demo-form" class="ph-card" style="background:#FFFFFF;color:#0B162C;padding:1.75rem;">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken ?? ''); ?>">
            <input type="hidden" name="service" value="DASA Pharmacy ERP">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off" class="ph-hidden" aria-hidden="true">
            <div style="font-weight:800;font-size:1.05rem;margin-bottom:1rem;">Request a DASA Pharmacy ERP Demo</div>
            <div class="ph-g2" style="gap:0.85rem;">
              <div><label style="font-size:0.75rem;font-weight:700;">Name *</label><input class="ph-input" type="text" name="name" required placeholder="Your name"></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Pharmacy / Hospital Name</label><input class="ph-input" type="text" name="company" placeholder="Pharmacy or chain name"></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Phone *</label><input class="ph-input" type="tel" name="phone" required placeholder="+91 ..."></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Email *</label><input class="ph-input" type="email" name="email" required placeholder="you@pharmacy.com"></div>
            </div>
            <div style="margin-top:0.85rem;"><label style="font-size:0.75rem;font-weight:700;">Requirements *</label><textarea class="ph-textarea" name="message" rows="3" required placeholder="Number of branches, warehouse needs, or billing workflow..."></textarea></div>
            <label style="margin-top:0.75rem;display:flex;gap:0.5rem;font-size:0.78rem;"><input type="checkbox" name="consent" required checked><span>I agree to be contacted by DASA TECH regarding DASA Pharmacy ERP.</span></label>
            <div id="pharmacy-form-status" class="ph-hidden" style="margin-top:0.8rem;padding:0.7rem;border-radius:0.6rem;font-size:0.8rem;font-weight:600;"></div>
            <button type="submit" id="pharmacy-form-submit" class="ph-btn-primary" style="width:100%;margin-top:1rem;">Request a Demo</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
(function () {
  // Subtle desktop 3D tilt on hero dashboard (respects reduced-motion & mobile)
  var card = document.getElementById('ph-3d-hero');
  if (card && window.innerWidth >= 1024 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    card.addEventListener('mousemove', function (e) {
      var r = card.getBoundingClientRect();
      var x = (e.clientX - r.left) / r.width - 0.5;
      var y = (e.clientY - r.top) / r.height - 0.5;
      card.style.transform = 'rotateY(' + (x * 7).toFixed(2) + 'deg) rotateX(' + (-y * 7).toFixed(2) + 'deg)';
    });
    card.addEventListener('mouseleave', function () { card.style.transform = 'none'; });
  }

  // Interactive ERP Dashboard Tabs
  var tBtns = document.querySelectorAll('[data-ph-tab]');
  var tPanels = document.querySelectorAll('[data-ph-panel]');
  tBtns.forEach(function (b) {
    b.addEventListener('click', function () {
      var k = b.getAttribute('data-ph-tab');
      tBtns.forEach(function (x) { x.classList.toggle('is-active', x.getAttribute('data-ph-tab') === k); });
      tPanels.forEach(function (p) { p.classList.toggle('ph-hidden', p.getAttribute('data-ph-panel') !== k); });
    });
  });

  // RBAC Role Selector
  var rBtns = document.querySelectorAll('[data-role-btn]');
  var rPanels = document.querySelectorAll('[data-role-panel]');
  rBtns.forEach(function (b) {
    b.addEventListener('click', function () {
      var k = b.getAttribute('data-role-btn');
      rBtns.forEach(function (x) { x.classList.toggle('is-active', x.getAttribute('data-role-btn') === k); });
      rPanels.forEach(function (p) { p.classList.toggle('ph-hidden', p.getAttribute('data-role-panel') !== k); });
    });
  });

  // Demo Form
  var form = document.getElementById('pharmacy-demo-form');
  var statusBox = document.getElementById('pharmacy-form-status');
  var submitBtn = document.getElementById('pharmacy-form-submit');
  if (form && statusBox && submitBtn) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = new FormData(form);
      submitBtn.disabled = true;
      var orig = submitBtn.textContent;
      submitBtn.textContent = 'Sending Request...';
      fetch('/api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: fd.get('name') || '',
          company: fd.get('company') || '',
          phone: fd.get('phone') || '',
          email: fd.get('email') || '',
          service: 'DASA Pharmacy ERP',
          message: fd.get('message') || '',
          consent: !!fd.get('consent'),
          csrf_token: fd.get('csrf_token') || '',
          website_url: fd.get('website_url') || ''
        })
      }).then(function (r) { return r.json(); })
      .then(function (d) {
        statusBox.className = '';
        if (d && (d.success || d.ok)) {
          statusBox.style.cssText = 'margin-top:0.8rem;padding:0.7rem;border-radius:0.6rem;font-size:0.8rem;font-weight:600;background:rgba(16,185,129,0.14);color:#065F46;';
          statusBox.textContent = d.message || 'Thank you! Your DASA Pharmacy ERP demo request has been received.';
          form.reset();
        } else {
          statusBox.style.cssText = 'margin-top:0.8rem;padding:0.7rem;border-radius:0.6rem;font-size:0.8rem;font-weight:600;background:rgba(225,29,72,0.12);color:#9F1239;';
          statusBox.textContent = (d && d.error) || 'Could not submit right now. Please call +91 76399 30148.';
        }
      }).catch(function () {
        statusBox.className = '';
        statusBox.style.cssText = 'margin-top:0.8rem;padding:0.7rem;border-radius:0.6rem;font-size:0.8rem;font-weight:600;background:rgba(225,29,72,0.12);color:#9F1239;';
        statusBox.textContent = 'Network error. Please call or WhatsApp +91 76399 30148.';
      }).finally(function () {
        submitBtn.disabled = false;
        submitBtn.textContent = orig;
      });
    });
  }
})();
</script>
