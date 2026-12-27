<?php
/**
 * DASA TECH — DASA EXPENCES
 * Complete Financial Command Centre SaaS Product Page (/products/dasa-expenses)
 */
$de = $deMeta ?? require __DIR__ . '/../../../../app/data/product_details/dasa_expenses_full.php';
?>
<link rel="stylesheet" href="/assets/css/dasa-expenses.css?v=20261227" />

<div class="de-root">
  <!-- SECTION 1 — PREMIUM HERO (FINANCIAL COMMAND CENTRE) -->
  <section class="de-hero">
    <div class="de-container">
      <nav aria-label="Breadcrumb" class="de-breadcrumb">
        <div>
          <a href="/">Home</a> &nbsp;/&nbsp; <a href="/products">Products</a> &nbsp;/&nbsp; <strong style="color:#B45309;">DASA EXPENCES</strong>
        </div>
        <div style="display:flex;gap:0.6rem;flex-wrap:wrap;">
          <a href="/products" style="padding:0.3rem 0.8rem;border-radius:9999px;border:1px solid rgba(20,16,23,0.15);background:#FFFFFF;">All Products</a>
          <a href="/services/custom-erp" style="padding:0.3rem 0.8rem;border-radius:9999px;border:1px solid rgba(20,16,23,0.15);background:#FFFFFF;">Custom ERP</a>
        </div>
      </nav>

      <div class="de-hero-grid">
        <div>
          <span class="de-eyebrow">BUSINESS FINANCE &amp; PROJECT MANAGEMENT PLATFORM</span>
          <h1 class="de-h1">Every Project. Every Payment. Every Rupee. Under Control.</h1>
          <p class="de-hero-desc">
            DASA EXPENCES is a connected financial management platform that helps service businesses manage clients, quotations, project budgets, milestone invoices, payments, expenses, treasury accounts, and project handovers from a centralized system.
          </p>

          <div class="de-val-props">
            <div class="de-val-prop">1. Complete Financial Visibility</div>
            <div class="de-val-prop">2. Connected Project Lifecycle</div>
            <div class="de-val-prop">3. Controlled Client Handover</div>
          </div>

          <div class="de-cta-row">
            <a href="#expenses-enquiry" class="de-btn-primary">Request a Product Demo</a>
            <a href="#expenses-modules" class="de-btn-secondary">Explore Platform Features</a>
            <a href="<?php echo htmlspecialchars($de['live_url']); ?>" target="_blank" rel="noopener noreferrer" class="de-btn-secondary">Launch Live App &#8599;</a>
          </div>
        </div>

        <!-- Realistic HTML/CSS Financial Command Centre Dashboard -->
        <div>
          <div class="de-cmd-frame">
            <div class="de-cmd-bar">
              <strong style="color:#FBBF24;">DASA EXPENCES · Financial Command Centre</strong>
              <span class="de-pill de-pill--sky">Illustrative SaaS View</span>
            </div>
            <div class="de-cmd-body">
              <div class="de-cmd-kpis">
                <div class="de-cmd-kpi"><div class="de-cmd-kpi-lbl">Project Revenue</div><div class="de-cmd-kpi-val">₹24,80,000</div></div>
                <div class="de-cmd-kpi"><div class="de-cmd-kpi-lbl">Collected Amount</div><div class="de-cmd-kpi-val" style="color:#34D399;">₹19,45,000</div></div>
                <div class="de-cmd-kpi"><div class="de-cmd-kpi-lbl">Outstanding</div><div class="de-cmd-kpi-val" style="color:#FBBF24;">₹5,35,000</div></div>
                <div class="de-cmd-kpi"><div class="de-cmd-kpi-lbl">Project Expenses</div><div class="de-cmd-kpi-val" style="color:#FB7185;">₹9,12,400</div></div>
                <div class="de-cmd-kpi"><div class="de-cmd-kpi-lbl">Treasury Balance</div><div class="de-cmd-kpi-val" style="color:#38BDF8;">₹10,32,600</div></div>
                <div class="de-cmd-kpi"><div class="de-cmd-kpi-lbl">Milestone Progress</div><div class="de-cmd-kpi-val">78% Billed</div></div>
              </div>
              <div style="margin-top:0.85rem;padding:0.75rem;border-radius:0.65rem;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);font-size:0.78rem;">
                <div style="display:flex;justify-content:space-between;gap:0.5rem;">
                  <span>Active Project: <strong>PRJ-2026-014 · Enterprise Portal</strong></span>
                  <span class="de-pill de-pill--amber">Milestone 3 Due</span>
                </div>
                <div style="margin-top:0.45rem;height:6px;border-radius:9999px;background:rgba(255,255,255,0.12);overflow:hidden;">
                  <div style="width:78%;height:100%;background:linear-gradient(90deg,#F59E0B,#10B981);"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 2 — THE BUSINESS PROBLEM -->
  <section class="de-sec de-sec--white">
    <div class="de-container">
      <div class="de-g2" style="align-items:center;margin-bottom:2rem;">
        <div>
          <span class="de-tag">Why Scattered Tools Fail</span>
          <h2 class="de-h2">Your Business Finances Shouldn't Be Scattered Across Multiple Tools.</h2>
          <p class="de-lead">From lead capture to quotation, project execution, invoicing, payment collection, expense tracking, treasury management, and final project handover—manage your entire financial lifecycle in one connected platform.</p>
        </div>
        <div style="border-radius:1rem;padding:0.45rem;background:#FAF7F2;border:1px solid rgba(20,16,23,0.12);box-shadow:0 18px 38px -22px rgba(20,16,23,0.2);">
          <img src="/assets/img/services/crm-automation.jpg" alt="DASA EXPENCES centralized CRM, quotation, and project finance workflow" style="display:block;width:100%;height:240px;object-fit:cover;border-radius:0.75rem;" loading="lazy">
        </div>
      </div>

      <div class="de-g2" style="margin-top:2rem;">
        <?php foreach ($de['problems'] as $idx => $pr): ?>
        <div class="de-card">
          <div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;">
            <span class="de-pill de-pill--rose">Gap 0<?php echo $idx + 1; ?></span>
            <span style="font-size:0.72rem;font-weight:700;color:#047857;">Connected Fix</span>
          </div>
          <div style="margin-top:0.45rem;font-weight:700;color:#9F1239;"><?php echo htmlspecialchars($pr[0]); ?></div>
          <div style="margin-top:0.4rem;font-size:0.86rem;color:rgba(20,16,23,0.82);"><?php echo htmlspecialchars($pr[1]); ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- SECTION 3 — ONE CONNECTED FINANCIAL LIFECYCLE -->
  <section class="de-sec de-sec--dark">
    <div class="de-container">
      <span class="de-tag">Connected Client-to-Cash Flow</span>
      <h2 class="de-h2">One Platform. Your Entire Financial Journey.</h2>
      <p class="de-lead">Each stage passes verified commercial and financial data forward—eliminating manual re-entry from lead capture through final handover.</p>

      <div class="de-life-grid">
        <?php foreach ($de['lifecycle'] as $lf): ?>
        <div class="de-life-node">
          <div style="display:flex;justify-content:space-between;align-items:center;">
            <span class="de-pill de-pill--amber">Stage <?php echo htmlspecialchars($lf[0]); ?></span>
            <span style="font-size:0.72rem;color:#34D399;font-weight:700;"><?php echo htmlspecialchars($lf[3]); ?></span>
          </div>
          <h3 style="margin:0.55rem 0 0.25rem;font-size:1rem;font-weight:700;"><?php echo htmlspecialchars($lf[1]); ?></h3>
          <p style="margin:0;font-size:0.82rem;color:rgba(250,247,242,0.78);"><?php echo htmlspecialchars($lf[2]); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- SECTION 4 — CORE PLATFORM MODULES -->
  <section id="expenses-modules" class="de-sec de-sec--cream">
    <div class="de-container">
      <span class="de-tag">9 Integrated Modules</span>
      <h2 class="de-h2">Everything Your Business Needs to Stay Financially Organized.</h2>
      <div class="de-g3" style="margin-top:2rem;">
        <?php foreach ($de['modules'] as $m): ?>
        <div class="de-card">
          <span class="de-pill de-pill--amber">Module <?php echo htmlspecialchars($m[0]); ?></span>
          <h3 style="margin:0.55rem 0 0.6rem;font-size:1.08rem;font-weight:800;"><?php echo htmlspecialchars($m[1]); ?></h3>
          <ul style="margin:0;padding-left:1.1rem;font-size:0.84rem;color:rgba(20,16,23,0.8);display:flex;flex-direction:column;gap:0.35rem;">
            <?php foreach ($m[2] as $bullet): ?>
            <li><?php echo htmlspecialchars($bullet); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- SECTION 5 — QUOTATION TO PROJECT MANAGEMENT (INTERACTIVE TOGGLE) -->
  <section class="de-sec de-sec--white">
    <div class="de-container">
      <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:1rem;">
        <div>
          <span class="de-tag">Zero Re-Entry Conversion</span>
          <h2 class="de-h2">Turn Every Approved Quotation into an Organized Project.</h2>
          <p class="de-lead">Switch between the Quotation Studio proposal and the converted Project Financial Workspace below.</p>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
          <button type="button" class="de-tab-btn is-active" data-q2p-btn="quote">1. Quotation Studio (Rev v2)</button>
          <button type="button" class="de-tab-btn" data-q2p-btn="project">2. Converted Project View</button>
        </div>
      </div>

      <div data-q2p-panel="quote" class="de-card" style="margin-top:1.75rem;">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:0.5rem;margin-bottom:1rem;">
          <div><strong>QT-2026-089 (Rev v2)</strong> · Client: <strong>Apex Retail Pvt Ltd</strong> (GSTIN Verified)</div>
          <span class="de-pill de-pill--green">Approved &rarr; Ready to Convert</span>
        </div>
        <div class="de-table-wrap">
          <table class="de-table">
            <thead><tr><th>Item Description</th><th>Qty</th><th>Unit Price</th><th>Discount</th><th>Tax</th><th>Total</th></tr></thead>
            <tbody>
              <tr><td>Custom Web Platform &amp; Admin Portal</td><td>1</td><td>₹4,50,000</td><td>₹20,000</td><td>18% GST</td><td><strong>₹5,07,400</strong></td></tr>
              <tr><td>Android &amp; iOS Companion App</td><td>1</td><td>₹2,50,000</td><td>—</td><td>18% GST</td><td><strong>₹2,95,000</strong></td></tr>
              <tr><td>Annual Maintenance Contract (AMC)</td><td>1 Yr</td><td>₹80,000</td><td>—</td><td>18% GST</td><td><strong>₹94,400</strong></td></tr>
            </tbody>
          </table>
        </div>
        <div style="margin-top:0.85rem;text-align:right;font-size:0.95rem;">Illustrative Grand Total: <strong>₹8,96,800</strong></div>
      </div>

      <div data-q2p-panel="project" class="de-card de-hidden" style="margin-top:1.75rem;">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:0.5rem;margin-bottom:1rem;">
          <div><strong>PRJ-2026-019 · Apex Retail Platform</strong> (Converted from QT-2026-089)</div>
          <span class="de-pill de-pill--sky">Active Execution</span>
        </div>
        <div class="de-g4">
          <div class="de-card" style="background:#fff;"><div style="font-size:0.72rem;">Project Budget</div><strong style="font-size:1.15rem;">₹8,96,800</strong></div>
          <div class="de-card" style="background:#fff;"><div style="font-size:0.72rem;">Invoiced (2/3 Milestones)</div><strong style="font-size:1.15rem;color:#0369A1;">₹5,90,000</strong></div>
          <div class="de-card" style="background:#fff;"><div style="font-size:0.72rem;">Collected</div><strong style="font-size:1.15rem;color:#047857;">₹4,50,000</strong></div>
          <div class="de-card" style="background:#fff;"><div style="font-size:0.72rem;">Vendor Expenses</div><strong style="font-size:1.15rem;color:#B45309;">₹1,84,000</strong></div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 6 — MILESTONE BILLING & SPLIT PAYMENT + SECTION 7 — PIN AUTHORIZATION -->
  <section class="de-sec de-sec--cream">
    <div class="de-container">
      <div class="de-g2">
        <div class="de-card">
          <span class="de-tag">Milestone Billing &amp; Splits</span>
          <h2 class="de-h2" style="font-size:1.65rem;">Know What You Have Billed, Collected, and Pending.</h2>
          <p style="font-size:0.86rem;color:rgba(20,16,23,0.78);margin:0.6rem 0 1rem;">
            Milestone Created &rarr; Invoice Issued &rarr; Partial/Split Payment Recorded &rarr; Remaining Balance &amp; Treasury Updated. <em>(Illustrative figures)</em>
          </p>
          <div class="de-table-wrap">
            <table class="de-table" style="min-width:340px;">
              <thead><tr><th>Invoice #INV-204 (₹1,50,000)</th><th>Mode</th><th>Amount</th></tr></thead>
              <tbody>
                <tr><td>Tranche 1</td><td>Bank Transfer (NEFT)</td><td><strong>₹85,000</strong></td></tr>
                <tr><td>Tranche 2</td><td>UPI</td><td><strong>₹45,000</strong></td></tr>
                <tr><td>Tranche 3</td><td>Cash</td><td><strong>₹20,000</strong></td></tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="de-card de-card--dark">
          <span class="de-tag">Additional Authorization Layer</span>
          <h2 class="de-h2" style="font-size:1.65rem;">4-Digit PIN-Authorized Financial Transactions.</h2>
          <p style="font-size:0.86rem;color:rgba(248,250,252,0.8);margin:0.6rem 0 1rem;">
            Authorized staff confirm receipt/payment entries with a 4-digit PIN before receipt generation and audit logging. This serves as an additional internal authorization control (not a legally qualified digital signature or biometric authentication).
          </p>
          <div style="padding:1rem;border-radius:0.75rem;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.14);">
            <div style="display:flex;justify-content:space-between;font-size:0.78rem;">
              <span>Authorized User: <strong>Finance Lead</strong></span>
              <span class="de-pill de-pill--green">PIN Verified</span>
            </div>
            <div style="margin:0.75rem 0;letter-spacing:0.45em;font-size:1.25rem;font-weight:800;color:#FBBF24;">● ● ● ●</div>
            <div style="font-size:0.76rem;color:rgba(248,250,252,0.75);">Receipt #RCP-912 generated &amp; recorded in audit history.</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 8 — TREASURY MANAGEMENT -->
  <section class="de-sec de-sec--white">
    <div class="de-container">
      <div class="de-g2" style="align-items:center;">
        <div>
          <span class="de-tag">Treasury &amp; Account Visibility</span>
          <h2 class="de-h2">Know Where Every Rupee Is Held.</h2>
          <p class="de-lead">Maintain centralized visibility over recorded Cash-in-Hand, UPI accounts, Bank account balances, and internal fund transfers. <em>(Treasury balances reflect recorded ledger entries and transfers rather than direct live bank API sync.)</em></p>
        </div>
        <div style="border-radius:1rem;padding:0.45rem;background:#FAF7F2;border:1px solid rgba(20,16,23,0.12);box-shadow:0 18px 38px -22px rgba(20,16,23,0.2);">
          <img src="/assets/img/services/business-automation.jpg" alt="DASA EXPENCES treasury accounts, UPI, cash, and bank balance tracking" style="display:block;width:100%;height:220px;object-fit:cover;border-radius:0.75rem;" loading="lazy">
        </div>
      </div>

      <div class="de-g4" style="margin-top:1.75rem;">
        <div class="de-card"><div style="font-size:0.75rem;">Cash in Hand</div><strong style="font-size:1.3rem;">₹1,18,400</strong><div style="font-size:0.74rem;color:#047857;">Opening: ₹98,400</div></div>
        <div class="de-card"><div style="font-size:0.75rem;">Business UPI Account</div><strong style="font-size:1.3rem;">₹2,84,200</strong><div style="font-size:0.74rem;color:#0369A1;">14 Receipts Logged</div></div>
        <div class="de-card"><div style="font-size:0.75rem;">Primary Current Bank</div><strong style="font-size:1.3rem;">₹6,30,000</strong><div style="font-size:0.74rem;color:#047857;">NEFT + Cheque Settled</div></div>
        <div class="de-card"><div style="font-size:0.75rem;">Internal Transfer Log</div><strong style="font-size:1.05rem;">UPI &rarr; Current Bank</strong><div style="font-size:0.78rem;color:#B45309;">₹1,00,000 Recorded</div></div>
      </div>
    </div>
  </section>

  <!-- SECTION 9 — PROJECT HANDOVER GATEKEEPER (SIGNATURE INTERACTIVE SECTION) -->
  <section class="de-sec de-sec--dark">
    <div class="de-container">
      <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:1rem;">
        <div>
          <span class="de-tag">Signature Governance Control</span>
          <h2 class="de-h2">Don't Close a Project Until the Financials Are Clear.</h2>
          <p class="de-lead">Before a project is handed over, DASA EXPENCES evaluates outstanding dues against your organization's configured handover policy. Toggle the two states below.</p>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
          <button type="button" class="de-tab-btn is-active" data-gate-btn="pending">State A: Clearance Pending</button>
          <button type="button" class="de-tab-btn" data-gate-btn="approved">State B: Clearance Approved</button>
        </div>
      </div>

      <div data-gate-panel="pending" class="de-card de-card--dark" style="margin-top:1.75rem;padding:1.75rem;border-color:rgba(225,29,72,0.45)!important;">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:0.75rem;">
          <strong style="font-size:1.1rem;color:#FB7185;">Financial Clearance Pending — Handover Restricted</strong>
          <span class="de-pill de-pill--rose">Policy Block Active</span>
        </div>
        <div class="de-g3" style="margin-top:1rem;">
          <div style="padding:0.85rem;border-radius:0.7rem;background:rgba(255,255,255,0.05);"><div>Outstanding Dues</div><strong style="font-size:1.2rem;color:#FB7185;">₹1,40,000</strong></div>
          <div style="padding:0.85rem;border-radius:0.7rem;background:rgba(255,255,255,0.05);"><div>Configured Policy Threshold</div><strong style="font-size:1.2rem;">₹0 Permitted</strong></div>
          <div style="padding:0.85rem;border-radius:0.7rem;background:rgba(255,255,255,0.05);"><div>Handover Certificates</div><strong style="color:#FBBF24;">Locked Until Cleared</strong></div>
        </div>
      </div>

      <div data-gate-panel="approved" class="de-card de-card--dark de-hidden" style="margin-top:1.75rem;padding:1.75rem;border-color:rgba(16,185,129,0.45)!important;">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:0.75rem;">
          <strong style="font-size:1.1rem;color:#34D399;">Financial Clearance Approved — Ready for Handover</strong>
          <span class="de-pill de-pill--green">Policy Satisfied</span>
        </div>
        <div class="de-g3" style="margin-top:1rem;">
          <div style="padding:0.85rem;border-radius:0.7rem;background:rgba(255,255,255,0.05);"><div>Clearance Status</div><strong style="font-size:1.1rem;color:#34D399;">100% Dues Settled</strong></div>
          <div style="padding:0.85rem;border-radius:0.7rem;background:rgba(255,255,255,0.05);"><div>Deliverable Docs</div><strong>Completion &amp; Handover Certificates</strong></div>
          <div style="padding:0.85rem;border-radius:0.7rem;background:rgba(255,255,255,0.05);"><div>Post-Project</div><strong>AMC Contract Prepared</strong></div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 10 — BEFORE & AFTER + SECTION 11 — WHO CAN USE -->
  <section class="de-sec de-sec--cream">
    <div class="de-container">
      <span class="de-tag">Operational Shift</span>
      <h2 class="de-h2">Move from Disconnected Records to Connected Business Control.</h2>
      <div class="de-table-wrap" style="margin-top:1.5rem;">
        <table class="de-table">
          <thead><tr><th>Traditional Workflow</th><th>With DASA EXPENCES</th></tr></thead>
          <tbody>
            <?php foreach ($de['comparison'] as $row): ?>
            <tr><td><?php echo htmlspecialchars($row[0]); ?></td><td style="font-weight:600;color:#065F46;"><?php echo htmlspecialchars($row[1]); ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <h3 style="margin:2.75rem 0 1rem;font-size:1.4rem;font-weight:800;">Who Can Use DASA EXPENCES?</h3>
      <div class="de-g2">
        <?php foreach ($de['audiences'] as $aud): ?>
        <div class="de-card" style="background:#FFFFFF;"><strong><?php echo htmlspecialchars($aud[0]); ?></strong><p style="margin:0.3rem 0 0;font-size:0.84rem;color:rgba(20,16,23,0.78);"><?php echo htmlspecialchars($aud[1]); ?></p></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- SECTION 12 — SECURITY & SECTION 13 — PLATFORM ADMINISTRATION -->
  <section class="de-sec de-sec--white">
    <div class="de-container">
      <div class="de-g2">
        <div class="de-card">
          <span class="de-tag">Company-Level Controls</span>
          <h2 class="de-h2" style="font-size:1.6rem;">Designed for Structured Financial Operations.</h2>
          <ul style="margin:1rem 0 0;padding-left:1.1rem;font-size:0.86rem;display:flex;flex-direction:column;gap:0.45rem;">
            <li><strong>Multi-tenant organization separation</strong> and role-based access control</li>
            <li><strong>4-digit PIN authorization</strong> for payment &amp; receipt confirmations</li>
            <li><strong>Audit logging &amp; rate limiting</strong> across financial actions</li>
            <li><strong>Organization-level administration</strong> with backup and recovery capabilities</li>
          </ul>
        </div>
        <div class="de-card">
          <span class="de-tag">SaaS-Level Administration</span>
          <h2 class="de-h2" style="font-size:1.6rem;">Platform-Wide SaaS Governance</h2>
          <p style="font-size:0.85rem;color:rgba(20,16,23,0.76);margin:0.6rem 0;">Distinct from company-level accounting, platform administrators manage multi-tenant operations:</p>
          <ul style="margin:0;padding-left:1.1rem;font-size:0.86rem;display:flex;flex-direction:column;gap:0.45rem;">
            <li>Organization onboarding, subscription plans &amp; trial management</li>
            <li>Platform health monitoring &amp; global audit logs</li>
            <li>Demo requests, marketing pages &amp; tenant settings</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 14 — FAQS -->
  <section class="de-sec de-sec--cream">
    <div class="de-container" style="max-width:56rem;">
      <div style="text-align:center;">
        <span class="de-tag">Common Questions</span>
        <h2 class="de-h2">DASA EXPENCES FAQs</h2>
      </div>
      <div style="margin-top:1.75rem;display:flex;flex-direction:column;gap:0.7rem;">
        <?php foreach ($de['faqs'] as $fi => $faq): ?>
        <details class="de-faq-item" <?php echo $fi === 0 ? 'open' : ''; ?>>
          <summary><span><?php echo htmlspecialchars(($fi + 1) . '. ' . $faq['q']); ?></span><span style="font-weight:800;">+</span></summary>
          <p style="margin:0.65rem 0 0;font-size:0.88rem;color:rgba(20,16,23,0.78);"><?php echo htmlspecialchars($faq['a']); ?></p>
        </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- SECTION 15 — FINAL CONVERSION SECTION -->
  <section id="expenses-enquiry" class="de-sec de-sec--dark" style="border-bottom:none;">
    <div class="de-container">
      <div class="de-g2" style="align-items:center;">
        <div>
          <span class="de-tag">Get Started</span>
          <h2 class="de-h2">Bring Your Business Finances Together.</h2>
          <p class="de-lead">Manage clients, quotations, projects, payments, expenses, and handovers with one connected financial management platform.</p>
          <div style="margin-top:1.5rem;display:flex;flex-wrap:wrap;gap:0.85rem;">
            <a href="/contact" class="de-btn-secondary">Contact DASA TECH</a>
            <a href="<?php echo htmlspecialchars($de['live_url']); ?>" target="_blank" rel="noopener noreferrer" class="de-btn-primary">Launch DASA EXPENCES &#8599;</a>
          </div>
        </div>
        <div>
          <form id="expenses-demo-form" class="de-card" style="background:#FFFFFF;color:#141017;padding:1.75rem;">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken ?? ''); ?>">
            <input type="hidden" name="service" value="DASA EXPENCES">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off" class="de-hidden" aria-hidden="true">
            <div style="font-weight:800;font-size:1.05rem;margin-bottom:1rem;">Request a DASA EXPENCES Demo</div>
            <div class="de-g2" style="gap:0.85rem;">
              <div><label style="font-size:0.75rem;font-weight:700;">Name *</label><input class="de-input" type="text" name="name" required placeholder="Your name"></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Company</label><input class="de-input" type="text" name="company" placeholder="Agency or company name"></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Phone *</label><input class="de-input" type="tel" name="phone" required placeholder="+91 ..."></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Email *</label><input class="de-input" type="email" name="email" required placeholder="you@company.com"></div>
            </div>
            <div style="margin-top:0.85rem;"><label style="font-size:0.75rem;font-weight:700;">Requirements *</label><textarea class="de-textarea" name="message" rows="3" required placeholder="Tell us about your team size, projects, or billing workflow..."></textarea></div>
            <label style="margin-top:0.75rem;display:flex;gap:0.5rem;font-size:0.78rem;"><input type="checkbox" name="consent" required checked><span>I agree to be contacted by DASA TECH regarding DASA EXPENCES.</span></label>
            <div id="expenses-form-status" class="de-hidden" style="margin-top:0.8rem;padding:0.7rem;border-radius:0.6rem;font-size:0.8rem;font-weight:600;"></div>
            <button type="submit" id="expenses-form-submit" class="de-btn-primary" style="width:100%;margin-top:1rem;">Request a Demo</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
(function () {
  // Quotation-to-Project Toggle
  var qBtns = document.querySelectorAll('[data-q2p-btn]');
  var qPanels = document.querySelectorAll('[data-q2p-panel]');
  qBtns.forEach(function (b) {
    b.addEventListener('click', function () {
      var k = b.getAttribute('data-q2p-btn');
      qBtns.forEach(function (x) { x.classList.toggle('is-active', x.getAttribute('data-q2p-btn') === k); });
      qPanels.forEach(function (p) { p.classList.toggle('de-hidden', p.getAttribute('data-q2p-panel') !== k); });
    });
  });

  // Handover Gatekeeper Toggle
  var gBtns = document.querySelectorAll('[data-gate-btn]');
  var gPanels = document.querySelectorAll('[data-gate-panel]');
  gBtns.forEach(function (b) {
    b.addEventListener('click', function () {
      var k = b.getAttribute('data-gate-btn');
      gBtns.forEach(function (x) { x.classList.toggle('is-active', x.getAttribute('data-gate-btn') === k); });
      gPanels.forEach(function (p) { p.classList.toggle('de-hidden', p.getAttribute('data-gate-panel') !== k); });
    });
  });

  // Demo Form Submission
  var form = document.getElementById('expenses-demo-form');
  var statusBox = document.getElementById('expenses-form-status');
  var submitBtn = document.getElementById('expenses-form-submit');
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
          service: 'DASA EXPENCES',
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
          statusBox.textContent = d.message || 'Thank you! Your DASA EXPENCES demo request has been received.';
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
