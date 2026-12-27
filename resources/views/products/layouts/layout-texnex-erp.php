<?php
/**
 * DASA TECH — TEXNEX Smart Garments ERP
 * Complete, unique Digital Garment Factory MES & IoT ERP Presentation (/products/factory-erp)
 */
$tx = $txMeta ?? require __DIR__ . '/../../../../app/data/product_details/texnex_erp.php';
?>
<link rel="stylesheet" href="/assets/css/texnex-erp.css?v=20261227b" />

<div class="tx-root">
  <!-- 4. HERO SECTION — THE CONNECTED GARMENT FACTORY -->
  <section class="tx-hero">
    <div class="tx-hero-glow"></div>
    <div class="tx-container" style="position:relative;">
      <nav aria-label="Breadcrumb" class="tx-breadcrumb">
        <div>
          <a href="/">Home</a> &nbsp;/&nbsp; <a href="/products">Products</a> &nbsp;/&nbsp; <strong style="color:#FBBF24;">TEXNEX Smart Garments ERP</strong>
        </div>
        <div style="display:flex;gap:0.6rem;flex-wrap:wrap;">
          <a href="/products" style="padding:0.3rem 0.8rem;border-radius:9999px;border:1px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.06);">All Products</a>
          <a href="/services/custom-erp" style="padding:0.3rem 0.8rem;border-radius:9999px;border:1px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.06);">Custom ERP</a>
        </div>
      </nav>

      <div class="tx-hero-grid">
        <div>
          <span class="tx-eyebrow">SMART GARMENT MANUFACTURING | IoT + MES + ERP</span>
          <h1 class="tx-h1">Smart Garment Manufacturing ERP with Real-Time IoT &amp; NFC Tracking</h1>
          <p class="tx-hero-sub">Your Entire Garment Factory. Connected. Tracked. Intelligent.</p>
          <p class="tx-hero-p">
            From production planning to the final quality inspection, TEXNEX connects operators, machines, NFC bundles, and factory operations through one real-time manufacturing platform. Replace manual bundle tickets, disconnected spreadsheets, and delayed production updates with connected shop-floor execution and complete garment traceability.
          </p>
          <div class="tx-cap-pills">
            <span class="tx-cap-pill">NFC Bundle Tracking</span>
            <span class="tx-cap-pill">Real-Time Production</span>
            <span class="tx-cap-pill">Machine Connectivity</span>
            <span class="tx-cap-pill">Quality Control</span>
            <span class="tx-cap-pill">Factory Analytics</span>
          </div>
          <div class="tx-cta-row">
            <a href="#texnex-enquiry" class="tx-btn-primary">Request a Factory Demo</a>
            <a href="#texnex-lifecycle" class="tx-btn-secondary">Explore Manufacturing Workflow</a>
          </div>
        </div>

        <div>
          <div class="tx-hero-media">
            <img src="<?php echo htmlspecialchars($tx['hero_img']); ?>" alt="Indian garment manufacturing sewing lines connected with TEXNEX Smart Garments ERP" class="tx-hero-img" loading="eager">
            <div class="tx-demo-overlay">
              <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;font-size:0.72rem;">
                <strong style="color:#FBBF24;">TEXNEX Floor Telemetry Preview</strong>
                <span class="tx-pill tx-pill--sky">Illustrative Demo View</span>
              </div>
              <div class="tx-demo-kpis">
                <div class="tx-kpi-box"><div class="tx-kpi-val">1,420</div><div class="tx-kpi-lbl">Demo Pieces Logged</div></div>
                <div class="tx-kpi-box"><div class="tx-kpi-val">48</div><div class="tx-kpi-lbl">Active Operators</div></div>
                <div class="tx-kpi-box"><div class="tx-kpi-val">44 / 48</div><div class="tx-kpi-lbl">Machines Running</div></div>
                <div class="tx-kpi-box"><div class="tx-kpi-val">36</div><div class="tx-kpi-lbl">Bundles in Progress</div></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. PROBLEM VS TEXNEX -->
  <section class="tx-sec tx-sec--white">
    <div class="tx-container">
      <span class="tx-tag">Shop-Floor Reality</span>
      <h2 class="tx-h2">Manual Production Tracking Creates Invisible Manufacturing Gaps.</h2>
      <p class="tx-lead">Traditional paper tickets and end-of-day spreadsheets leave supervisors guessing where bundles are stuck. Connect every step to see what is happening across lines.</p>

      <div class="tx-g2" style="margin-top:2rem;">
        <?php foreach ($tx['challenges'] as $idx => $ch): ?>
        <div class="tx-card" style="display:grid;grid-template-columns:1fr;gap:0.65rem;">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
            <span class="tx-pill tx-pill--rose">Challenge <?php echo str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT); ?></span>
            <span style="font-size:0.72rem;font-weight:700;color:#047857;">TEXNEX Solution</span>
          </div>
          <div style="font-weight:700;font-size:0.95rem;color:#9F1239;"><?php echo htmlspecialchars($ch[0]); ?></div>
          <div style="font-size:0.86rem;color:rgba(20,16,23,0.82);padding-top:0.45rem;border-top:1px dashed rgba(20,16,23,0.12);">
            <?php echo htmlspecialchars($ch[1]); ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 6. WHAT IS TEXNEX + ECOSYSTEM DIAGRAM -->
  <section class="tx-sec tx-sec--cream">
    <div class="tx-container">
      <div class="tx-g2" style="align-items:center;">
        <div>
          <span class="tx-tag">Connected MES + ERP</span>
          <h2 class="tx-h2">One Connected Manufacturing Platform. Every Production Stage in View.</h2>
          <p class="tx-lead">
            Connect Every Machine. Track Every Bundle. Control Every Production Step. Every production order is divided into manageable bundles carrying an NFC identity. Operators tap their NFC cards at assigned machine terminals, and TEXNEX validates attendance, operation sequence, bundle ownership, and production rules before accepting the action.
          </p>
        </div>
        <div style="border-radius:1rem;padding:0.45rem;background:#FFFFFF;border:1px solid rgba(20,16,23,0.12);">
          <img src="<?php echo htmlspecialchars($tx['floor_img']); ?>" alt="Garment sewing floor connected with IoT terminals" class="tx-hero-img" style="height:260px;" loading="lazy">
        </div>
      </div>

      <div class="tx-eco-strip" aria-label="TEXNEX Connected Garment Ecosystem">
        <?php
        $eco = ['Production Order', 'Bundle', 'NFC Tag', 'Operator', 'Machine', 'Operation', 'QC', 'Completed Garment'];
        foreach ($eco as $i => $node):
        ?>
        <span class="tx-eco-node"><?php echo htmlspecialchars($node); ?></span>
        <?php if ($i < count($eco) - 1): ?><span class="tx-eco-arrow" style="align-self:center;">&rarr;</span><?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 7. INTERACTIVE 9-STAGE GARMENT MANUFACTURING LIFECYCLE -->
  <section id="texnex-lifecycle" class="tx-sec tx-sec--dark">
    <div class="tx-container">
      <span class="tx-tag">End-to-End Lifecycle</span>
      <h2 class="tx-h2">From Production Planning to Final Quality Approval.</h2>
      <p class="tx-lead">Select any of the 9 manufacturing stages to inspect responsibilities, system validations, generated records, and next actions.</p>

      <div class="tx-stage-tabs" role="tablist">
        <?php foreach ($tx['lifecycle'] as $sIdx => $st): ?>
        <button type="button" data-tx-stage="<?php echo $sIdx; ?>" class="tx-stage-btn <?php echo $sIdx === 0 ? 'is-active' : ''; ?>">
          <div style="font-size:0.7rem;font-weight:800;color:#FBBF24;">STAGE <?php echo htmlspecialchars($st[0]); ?></div>
          <div style="font-size:0.86rem;font-weight:700;margin-top:0.2rem;"><?php echo htmlspecialchars($st[1]); ?></div>
        </button>
        <?php endforeach; ?>
      </div>

      <div class="tx-stage-panel">
        <?php foreach ($tx['lifecycle'] as $sIdx => $st): ?>
        <div data-tx-stage-panel="<?php echo $sIdx; ?>" class="<?php echo $sIdx === 0 ? '' : 'tx-hidden'; ?>">
          <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:0.75rem;margin-bottom:1rem;padding-bottom:0.75rem;border-bottom:1px solid rgba(255,255,255,0.12);">
            <h3 style="margin:0;font-size:1.2rem;font-weight:800;">Stage <?php echo htmlspecialchars($st[0] . ' — ' . $st[1]); ?></h3>
            <span class="tx-pill tx-pill--amber">Owner: <?php echo htmlspecialchars($st[2]); ?></span>
          </div>
          <div class="tx-g4">
            <div class="tx-card tx-card--dark"><div style="font-size:0.7rem;color:#FBBF24;font-weight:700;">WHAT HAPPENS</div><p style="margin:0.4rem 0 0;font-size:0.84rem;"><?php echo htmlspecialchars($st[3]); ?></p></div>
            <div class="tx-card tx-card--dark"><div style="font-size:0.7rem;color:#38BDF8;font-weight:700;">SYSTEM VALIDATES</div><p style="margin:0.4rem 0 0;font-size:0.84rem;"><?php echo htmlspecialchars($st[4]); ?></p></div>
            <div class="tx-card tx-card--dark"><div style="font-size:0.7rem;color:#34D399;font-weight:700;">RECORDS GENERATED</div><p style="margin:0.4rem 0 0;font-size:0.84rem;"><?php echo htmlspecialchars($st[5]); ?></p></div>
            <div class="tx-card tx-card--dark"><div style="font-size:0.7rem;color:#FDE68A;font-weight:700;">WHAT HAPPENS NEXT</div><p style="margin:0.4rem 0 0;font-size:0.84rem;"><?php echo htmlspecialchars($st[6]); ?></p></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 8. NFC SMART BUNDLE TRACKING + INTERACTIVE SIMULATOR -->
  <section class="tx-sec tx-sec--white">
    <div class="tx-container">
      <span class="tx-tag">NFC Bundle Identity</span>
      <h2 class="tx-h2">Every Bundle Has an Identity. Every Operation Has a History.</h2>
      <p class="tx-lead">Each garment bundle carries an NFC tag assignment. Operators tap their NFC card at the assigned terminal for Scan-IN and Scan-OUT validation—preserving bundle ownership, duplicate-event protection, and full stage timestamps. <em>(Note: NFC validates operator/bundle identity and stage transitions rather than counting physical stitches.)</em></p>

      <div class="tx-eco-strip" style="margin-bottom:2rem;">
        <?php
        $nfcFlow = ['Bundle Created', 'NFC Tag Assigned', 'Operator Identification', 'Operation Validation', 'Bundle Claimed', 'Work Completed', 'Next Operation Released', 'QC Inspection', 'Final Completion'];
        foreach ($nfcFlow as $ni => $nf):
        ?>
        <span class="tx-eco-node" style="background:#FAF7F2;"><?php echo htmlspecialchars($nf); ?></span>
        <?php if ($ni < count($nfcFlow) - 1): ?><span class="tx-eco-arrow" style="align-self:center;">&darr;</span><?php endif; ?>
        <?php endforeach; ?>
      </div>

      <div class="tx-card" style="background:#141017;color:#FAF7F2;padding:1.5rem;">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:0.75rem;margin-bottom:1rem;">
          <div>
            <strong style="color:#FBBF24;">Interactive NFC Tap Simulator (Illustrative Demo)</strong>
            <div style="font-size:0.8rem;color:rgba(250,247,242,0.72);">Simulate how an edge terminal validates an operator NFC card and bundle tag at a sewing station.</div>
          </div>
          <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
            <button type="button" class="tx-btn-primary" style="padding:0.55rem 1rem;font-size:0.8rem;" data-nfc-sim="valid">Simulate Valid Tap</button>
            <button type="button" class="tx-btn-secondary" style="padding:0.55rem 1rem;font-size:0.8rem;" data-nfc-sim="sequence">Test Out-of-Order Block</button>
            <button type="button" class="tx-btn-secondary" style="padding:0.55rem 1rem;font-size:0.8rem;" data-nfc-sim="duplicate">Test Duplicate Tap Guard</button>
          </div>
        </div>
        <div class="tx-g4">
          <div class="tx-card tx-card--dark"><div style="font-size:0.7rem;color:#FBBF24;">OPERATOR CARD</div><div style="font-weight:700;margin-top:0.25rem;" id="nfc-op">OP-112 · Murugan K.</div></div>
          <div class="tx-card tx-card--dark"><div style="font-size:0.7rem;color:#FBBF24;">MACHINE &amp; TERMINAL</div><div style="font-weight:700;margin-top:0.25rem;" id="nfc-mach">SNLS-09 · Edge Term #T09</div></div>
          <div class="tx-card tx-card--dark"><div style="font-size:0.7rem;color:#FBBF24;">BUNDLE TAG</div><div style="font-weight:700;margin-top:0.25rem;" id="nfc-bnd">BND-2026-041-A (Step 03)</div></div>
          <div class="tx-card tx-card--dark"><div style="font-size:0.7rem;color:#34D399;">ERP RESPONSE</div><div style="font-weight:700;margin-top:0.25rem;color:#34D399;" id="nfc-resp">200 OK · Bundle Claimed for Sleeve Attachment</div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- 9. PRODUCTION PLANNING & 10. STEP-WISE EXECUTION -->
  <section class="tx-sec tx-sec--cream">
    <div class="tx-container">
      <span class="tx-tag">Planning &amp; Sequential Controls</span>
      <h2 class="tx-h2">Plan Every Operation Before Production Begins.</h2>
      <p class="tx-lead">Configure buyer orders, styles, colours, sizes, SMV, and bundle splits—then enforce strict sequential execution so production moves forward only when the previous step is complete. <em>(Illustrative operation sequence; configurable per garment style.)</em></p>

      <div class="tx-table-wrap" style="margin-top:1.75rem;">
        <table class="tx-table">
          <thead>
            <tr><th>Seq</th><th>Operation (Sample Style)</th><th>SMV</th><th>Est. Time (50 pcs)</th><th>Assigned Operator</th><th>Machine</th><th>Bundles</th><th>Readiness</th></tr>
          </thead>
          <tbody>
            <?php foreach ($tx['planning_ops'] as $op): ?>
            <tr>
              <td><strong>#<?php echo htmlspecialchars($op[0]); ?></strong></td>
              <td><strong><?php echo htmlspecialchars($op[1]); ?></strong></td>
              <td><?php echo htmlspecialchars($op[2]); ?></td>
              <td><?php echo htmlspecialchars($op[3]); ?></td>
              <td><?php echo htmlspecialchars($op[4]); ?></td>
              <td><?php echo htmlspecialchars($op[5]); ?></td>
              <td><?php echo htmlspecialchars($op[6]); ?></td>
              <td><span class="tx-pill tx-pill--green"><?php echo htmlspecialchars($op[7]); ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <h3 style="margin:2.5rem 0 0.75rem;font-size:1.35rem;font-weight:800;">Step-Wise Sequential Production Execution (Interactive Sample)</h3>
      <p style="margin:0 0 1.25rem;font-size:0.88rem;color:rgba(20,16,23,0.75);">Future operations stay locked until the prior stage completes. Click any step below to inspect its execution record.</p>
      <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:1rem;">
        <?php foreach ($tx['sequential_steps'] as $sqIdx => $sq): ?>
        <button type="button" data-seq-btn="<?php echo $sqIdx; ?>" class="tx-stage-btn <?php echo $sqIdx === 2 ? 'is-active' : ''; ?>" style="background:#FFFFFF;color:#141017;border-color:rgba(20,16,23,0.16);padding:0.6rem 0.9rem;">
          <strong style="color:#B45309;">Step <?php echo htmlspecialchars($sq[0]); ?>:</strong> <?php echo htmlspecialchars($sq[1]); ?>
        </button>
        <?php endforeach; ?>
      </div>
      <?php foreach ($tx['sequential_steps'] as $sqIdx => $sq): ?>
      <div data-seq-panel="<?php echo $sqIdx; ?>" class="tx-card <?php echo $sqIdx === 2 ? '' : 'tx-hidden'; ?>" style="background:#FFFFFF;">
        <div class="tx-g4">
          <div><div style="font-size:0.72rem;font-weight:700;color:#B45309;">OPERATION &amp; BUNDLE</div><strong><?php echo htmlspecialchars($sq[1] . ' · ' . $sq[4]); ?></strong></div>
          <div><div style="font-size:0.72rem;font-weight:700;color:#B45309;">OPERATOR &amp; MACHINE</div><div><?php echo htmlspecialchars($sq[2] . ' @ ' . $sq[3]); ?></div></div>
          <div><div style="font-size:0.72rem;font-weight:700;color:#B45309;">TIMESTAMPS (IST)</div><div>Start: <?php echo htmlspecialchars($sq[6]); ?> · End: <?php echo htmlspecialchars($sq[7]); ?></div></div>
          <div><div style="font-size:0.72rem;font-weight:700;color:#B45309;">RULE STATUS</div><span class="tx-pill <?php echo $sq[5] === 'Completed' ? 'tx-pill--green' : ($sq[5] === 'In Progress' ? 'tx-pill--amber' : 'tx-pill--rose'); ?>"><?php echo htmlspecialchars($sq[5]); ?></span></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 11. QUALITY CONTROL & REWORK MANAGEMENT -->
  <section class="tx-sec tx-sec--white">
    <div class="tx-container">
      <div class="tx-g2" style="align-items:center;">
        <div>
          <span class="tx-tag">Inline QC &amp; Genealogy</span>
          <h2 class="tx-h2">Quality Is Tracked as Part of Production. Not After It.</h2>
          <p class="tx-lead">QC inspectors authenticate via NFC tap (first tap starts the session, second tap completes it) and log piece counts with defect categories. TEXNEX enforces <strong>Total Inspected = Pass + Reject + Rework</strong>.</p>
          <div class="tx-g3" style="margin-top:1.25rem;">
            <div class="tx-card"><span class="tx-pill tx-pill--green">PASS</span><p style="margin:0.45rem 0 0;font-size:0.82rem;">Inspection completed successfully; bundle moves to completion.</p></div>
            <div class="tx-card"><span class="tx-pill tx-pill--amber">REWORK</span><p style="margin:0.45rem 0 0;font-size:0.82rem;">Routes back to the required operation while preserving prior bundle history.</p></div>
            <div class="tx-card"><span class="tx-pill tx-pill--rose">REJECT</span><p style="margin:0.45rem 0 0;font-size:0.82rem;">Classified as rejected under the configured QC process.</p></div>
          </div>
        </div>
        <div class="tx-card" style="background:#FAF7F2;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.85rem;">
            <strong>QC Inspection Tally (Illustrative Demo)</strong>
            <span class="tx-pill tx-pill--sky">Inspector: QC-201</span>
          </div>
          <div class="tx-g4">
            <div class="tx-card" style="background:#fff;padding:0.75rem;"><div style="font-size:0.7rem;">Total Inspected</div><strong style="font-size:1.2rem;">50 pcs</strong></div>
            <div class="tx-card" style="background:#fff;padding:0.75rem;"><div style="font-size:0.7rem;">Pass</div><strong style="font-size:1.2rem;color:#047857;">46 pcs</strong></div>
            <div class="tx-card" style="background:#fff;padding:0.75rem;"><div style="font-size:0.7rem;">Rework</div><strong style="font-size:1.2rem;color:#B45309;">3 pcs</strong></div>
            <div class="tx-card" style="background:#fff;padding:0.75rem;"><div style="font-size:0.7rem;">Reject</div><strong style="font-size:1.2rem;color:#BE123C;">1 pc</strong></div>
          </div>
          <div style="margin-top:0.85rem;font-size:0.8rem;color:rgba(20,16,23,0.75);">Reconciliation Check: <strong>46 + 3 + 1 = 50</strong> · Defect Log: Open Seam (2), Loose Thread (1), Fabric Hole (1)</div>
        </div>
      </div>
    </div>
  </section>

  <!-- 12. LIVE FACTORY CONTROL ROOM & 13. TWO-WAY IOT CONNECTIVITY -->
  <section class="tx-sec tx-sec--dark">
    <div class="tx-container">
      <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:1rem;">
        <div>
          <span class="tx-tag">Control Room &amp; Two-Way IoT</span>
          <h2 class="tx-h2">See What's Happening Across Your Factory. As It Happens.</h2>
        </div>
        <span class="tx-pill tx-pill--sky">Illustrative Demo Data — Not Connected to Live Terminals</span>
      </div>

      <div class="tx-g2" style="margin-top:1.75rem;">
        <div class="tx-card tx-card--dark">
          <strong style="color:#FBBF24;">Floor 1 — Sewing Line A (Workstation Map)</strong>
          <div class="tx-g3" style="margin-top:0.85rem;">
            <div class="tx-card tx-card--dark" style="padding:0.75rem;"><span class="tx-pill tx-pill--green">Running</span><div style="margin-top:0.35rem;font-weight:700;">SNLS-04</div><div style="font-size:0.75rem;opacity:0.75;">Collar · Kavitha M.</div></div>
            <div class="tx-card tx-card--dark" style="padding:0.75rem;"><span class="tx-pill tx-pill--green">Running</span><div style="margin-top:0.35rem;font-weight:700;">SNLS-09</div><div style="font-size:0.75rem;opacity:0.75;">Sleeve · Murugan K.</div></div>
            <div class="tx-card tx-card--dark" style="padding:0.75rem;"><span class="tx-pill tx-pill--amber">Idle</span><div style="margin-top:0.35rem;font-weight:700;">OL-05</div><div style="font-size:0.75rem;opacity:0.75;">Waiting Step 03</div></div>
            <div class="tx-card tx-card--dark" style="padding:0.75rem;"><span class="tx-pill tx-pill--rose">Fault / Stop</span><div style="margin-top:0.35rem;font-weight:700;">FL-03</div><div style="font-size:0.75rem;opacity:0.75;">Maintenance Alert</div></div>
            <div class="tx-card tx-card--dark" style="padding:0.75rem;"><span class="tx-pill tx-pill--green">Running</span><div style="margin-top:0.35rem;font-weight:700;">FIN-02</div><div style="font-size:0.75rem;opacity:0.75;">Finishing · Prakash T.</div></div>
            <div class="tx-card tx-card--dark" style="padding:0.75rem;"><span class="tx-pill tx-pill--sky">QC Active</span><div style="margin-top:0.35rem;font-weight:700;">QC-TBL-01</div><div style="font-size:0.75rem;opacity:0.75;">Meena P.</div></div>
          </div>
        </div>

        <div class="tx-card tx-card--dark">
          <strong style="color:#FBBF24;">IoT Communication Monitor (Socket.IO + HTTP Ingress)</strong>
          <div class="tx-table-wrap" style="margin-top:0.85rem;">
            <table class="tx-table">
              <thead><tr><th>Direction</th><th>Event / Command</th><th>Terminal</th><th>State</th></tr></thead>
              <tbody>
                <tr><td>Device &rarr; ERP</td><td>Terminal Heartbeat</td><td>Edge Term #T09</td><td><span class="tx-pill tx-pill--green">OK</span></td></tr>
                <tr><td>ERP &rarr; Device</td><td>Assign Operator OP-112</td><td>Edge Term #T09</td><td><span class="tx-pill tx-pill--green">ACKNOWLEDGED</span></td></tr>
                <tr><td>Device &rarr; ERP</td><td>Bundle Scan + Start</td><td>Edge Term #T09</td><td><span class="tx-pill tx-pill--sky">PROCESSED</span></td></tr>
                <tr><td>ERP &rarr; Device</td><td>Shift Allocation Sync</td><td>Edge Term #T03</td><td><span class="tx-pill tx-pill--rose">FAILED (Retry Ready)</span></td></tr>
              </tbody>
            </table>
          </div>
          <p style="margin:0.75rem 0 0;font-size:0.78rem;color:rgba(250,247,242,0.75);">Physical terminals never write directly to PostgreSQL; all ingress passes validation, duplicate suppression, and business services.</p>
        </div>
      </div>

      <!-- 13 & 19. Architecture Diagram -->
      <div class="tx-eco-strip" style="margin-top:2rem;">
        <?php
        $arch = ['NFC Cards / Sensors / Edge Terminals', 'Secure HTTP Device Ingress', 'Validation & Event Processing', 'Manufacturing Business Services', 'Prisma ORM', 'PostgreSQL (Neon)', 'Socket.IO Broadcast', 'Live Factory Dashboard'];
        foreach ($arch as $ai => $an):
        ?>
        <span class="tx-eco-node" style="background:rgba(255,255,255,0.08);color:#FAF7F2;border-color:rgba(255,255,255,0.16);"><?php echo htmlspecialchars($an); ?></span>
        <?php if ($ai < count($arch) - 1): ?><span class="tx-eco-arrow" style="align-self:center;">&rarr;</span><?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 14. ANALYTICS & 15. SECURITY -->
  <section class="tx-sec tx-sec--cream">
    <div class="tx-container">
      <span class="tx-tag">Analytics &amp; Governance</span>
      <h2 class="tx-h2">Turn Shop-Floor Activity Into Actionable Production Intelligence.</h2>
      <div class="tx-g3" style="margin-top:1.75rem;">
        <div class="tx-card"><strong>Production &amp; Shift Reports</strong><p style="margin:0.4rem 0 0;font-size:0.85rem;">Order progress, planned vs. completed quantity, bundle progress, and shift output (PDF &amp; Excel).</p></div>
        <div class="tx-card"><strong>Workforce &amp; Machine Reports</strong><p style="margin:0.4rem 0 0;font-size:0.85rem;">Attendance logs, operator production, running/idle/fault history, and terminal heartbeats.</p></div>
        <div class="tx-card"><strong>QC &amp; Full Order Traceability</strong><p style="margin:0.4rem 0 0;font-size:0.85rem;">Order &rarr; Bundle &rarr; NFC Tag &rarr; Operation &rarr; Operator &rarr; Machine &rarr; QC &amp; Rework genealogy.</p></div>
      </div>

      <div class="tx-card" style="margin-top:1.75rem;background:#FFFFFF;">
        <h3 style="margin:0 0 0.75rem;font-size:1.15rem;font-weight:800;">Manufacturing Data Protected by Business Rules</h3>
        <div class="tx-cap-pills" style="margin-top:0;">
          <?php
          $sec = ['JWT Authentication', 'ADMIN / SUPERVISOR / WORKER Roles', 'Admin-Gated Registration', 'Rate-Limited Auth & Ingress', 'NFC Event Deduplication', 'Idempotent Command Ack', 'Atomic DB Transactions', 'PostgreSQL Advisory Locks', 'Masked NFC IDs in Logs', 'Asia/Kolkata (IST) Timestamps'];
          foreach ($sec as $sc):
          ?>
          <span class="tx-cap-pill" style="background:#FAF7F2;color:#141017;border-color:rgba(20,16,23,0.14);"><?php echo htmlspecialchars($sc); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- 16. COMPARISON TABLE -->
  <section class="tx-sec tx-sec--white">
    <div class="tx-container">
      <span class="tx-tag">Operational Comparison</span>
      <h2 class="tx-h2">How a Connected Workflow Improves Factory Visibility</h2>
      <div class="tx-table-wrap" style="margin-top:1.5rem;">
        <table class="tx-table">
          <thead><tr><th>Capability Area</th><th>Traditional Workflows</th><th>TEXNEX Smart Garments ERP</th></tr></thead>
          <tbody>
            <?php foreach ($tx['comparison'] as $row): ?>
            <tr><td><strong><?php echo htmlspecialchars($row[0]); ?></strong></td><td><?php echo htmlspecialchars($row[1]); ?></td><td style="color:#065F46;font-weight:600;"><?php echo htmlspecialchars($row[2]); ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p style="margin:0.85rem 0 0;font-size:0.8rem;color:rgba(20,16,23,0.65);"><em>Note: Capabilities vary by implementation, device integration, and factory configuration.</em></p>
    </div>
  </section>

  <!-- 17. IMPLEMENTATION & 18. WHO BENEFITS -->
  <section class="tx-sec tx-sec--cream">
    <div class="tx-container">
      <span class="tx-tag">Rollout &amp; Stakeholders</span>
      <h2 class="tx-h2">Designed Around Your Factory. Not the Other Way Around.</h2>
      <div class="tx-g4" style="margin-top:1.5rem;">
        <?php foreach ($tx['implementation'] as $imp): ?>
        <div class="tx-card"><span class="tx-pill tx-pill--amber">Step <?php echo htmlspecialchars($imp[0]); ?></span><h3 style="margin:0.5rem 0 0.25rem;font-size:0.98rem;font-weight:700;"><?php echo htmlspecialchars($imp[1]); ?></h3><p style="margin:0;font-size:0.82rem;color:rgba(20,16,23,0.75);"><?php echo htmlspecialchars($imp[2]); ?></p></div>
        <?php endforeach; ?>
      </div>

      <h3 style="margin:2.5rem 0 1rem;font-size:1.35rem;font-weight:800;">Who Benefits From TEXNEX?</h3>
      <div class="tx-g4">
        <?php foreach ($tx['roles'] as $rl): ?>
        <div class="tx-card" style="background:#FFFFFF;"><strong><?php echo htmlspecialchars($rl[0]); ?></strong><p style="margin:0.35rem 0 0;font-size:0.82rem;color:rgba(20,16,23,0.75);"><?php echo htmlspecialchars($rl[1]); ?></p></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 20. FAQS (20 ITEMS) -->
  <section class="tx-sec tx-sec--white">
    <div class="tx-container" style="max-width:56rem;">
      <div style="text-align:center;">
        <span class="tx-tag">Frequently Asked Questions</span>
        <h2 class="tx-h2">TEXNEX Smart Garments ERP FAQs</h2>
      </div>
      <div style="margin-top:1.75rem;display:flex;flex-direction:column;gap:0.7rem;">
        <?php foreach ($tx['faqs'] as $fi => $faq): ?>
        <details class="tx-faq-item" <?php echo $fi === 0 ? 'open' : ''; ?>>
          <summary><span><?php echo htmlspecialchars(($fi + 1) . '. ' . $faq['q']); ?></span><span style="font-weight:800;">+</span></summary>
          <p style="margin:0.65rem 0 0;font-size:0.88rem;color:rgba(20,16,23,0.78);"><?php echo htmlspecialchars($faq['a']); ?></p>
        </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 21. FINAL CONVERSION & FACTORY DEMO FORM -->
  <section id="texnex-enquiry" class="tx-sec tx-sec--dark" style="border-bottom:none;">
    <div class="tx-container">
      <div class="tx-g2" style="align-items:center;">
        <div>
          <span class="tx-tag">Factory Consultation</span>
          <h2 class="tx-h2">Ready to Connect Your Garment Factory?</h2>
          <p class="tx-lead">Discover how TEXNEX can connect your production planning, operators, machines, NFC bundle tracking, and quality operations through one intelligent manufacturing platform.</p>
          <div style="margin-top:1.5rem;display:flex;flex-direction:column;gap:0.75rem;">
            <a href="tel:+917639930148" style="color:#FBBF24;font-weight:700;text-decoration:none;">Call DASA TECH (Erode, Tamil Nadu): +91 76399 30148</a>
            <a href="https://wa.me/917639930148?text=Hi%20DASA%20TECH%2C%20I%20would%20like%20a%20TEXNEX%20Smart%20Garments%20ERP%20Factory%20Demo" target="_blank" rel="noopener noreferrer" style="color:#6EE7B7;font-weight:700;text-decoration:none;">WhatsApp Factory Enquiry &rarr;</a>
          </div>
        </div>
        <div>
          <form id="texnex-demo-form" class="tx-card" style="background:#FFFFFF;color:#141017;padding:1.75rem;">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken ?? ''); ?>">
            <input type="hidden" name="service" value="TEXNEX Smart Garments ERP">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off" class="tx-hidden" aria-hidden="true">
            <div style="font-weight:800;font-size:1.05rem;margin-bottom:1rem;">Schedule a TEXNEX Factory Demo</div>
            <div class="tx-g2" style="gap:0.85rem;">
              <div><label style="font-size:0.75rem;font-weight:700;">Name *</label><input class="tx-input" type="text" name="name" required placeholder="Your name"></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Company Name *</label><input class="tx-input" type="text" name="company" required placeholder="Garment factory / company"></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Phone *</label><input class="tx-input" type="tel" name="phone" required placeholder="+91 ..."></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Email *</label><input class="tx-input" type="email" name="email" required placeholder="you@factory.com"></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Factory Location</label><input class="tx-input" type="text" name="factory_location" placeholder="Tiruppur / Erode / City"></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Approx. Production Capacity (Optional)</label><input class="tx-input" type="text" name="capacity" placeholder="e.g. 2,000 pcs/day"></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Number of Production Lines</label><input class="tx-input" type="text" name="lines" placeholder="e.g. 6 sewing lines"></div>
              <div><label style="font-size:0.75rem;font-weight:700;">Existing Machinery / IoT Setup</label><input class="tx-input" type="text" name="iot_setup" placeholder="SNLS / Overlock / None"></div>
            </div>
            <div style="margin-top:0.85rem;"><label style="font-size:0.75rem;font-weight:700;">Main Operational Challenges &amp; Requirements *</label><textarea class="tx-textarea" name="challenges" rows="3" required placeholder="Tell us about bundle tracking, QC, or floor visibility goals..."></textarea></div>
            <label style="margin-top:0.75rem;display:flex;gap:0.5rem;font-size:0.78rem;"><input type="checkbox" name="consent" required checked><span>I agree to be contacted by DASA TECH regarding TEXNEX Smart Garments ERP.</span></label>
            <div id="texnex-form-status" class="tx-hidden" style="margin-top:0.8rem;padding:0.7rem;border-radius:0.6rem;font-size:0.8rem;font-weight:600;"></div>
            <button type="submit" id="texnex-form-submit" class="tx-btn-primary" style="width:100%;margin-top:1rem;">Schedule a TEXNEX Demo</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
(function () {
  // 9-Stage Lifecycle Switcher
  var stBtns = document.querySelectorAll('[data-tx-stage]');
  var stPanels = document.querySelectorAll('[data-tx-stage-panel]');
  stBtns.forEach(function (b) {
    b.addEventListener('click', function () {
      var k = b.getAttribute('data-tx-stage');
      stBtns.forEach(function (x) { x.classList.toggle('is-active', x.getAttribute('data-tx-stage') === k); });
      stPanels.forEach(function (p) { p.classList.toggle('tx-hidden', p.getAttribute('data-tx-stage-panel') !== k); });
    });
  });

  // 7-Step Sequential Switcher
  var sqBtns = document.querySelectorAll('[data-seq-btn]');
  var sqPanels = document.querySelectorAll('[data-seq-panel]');
  sqBtns.forEach(function (b) {
    b.addEventListener('click', function () {
      var k = b.getAttribute('data-seq-btn');
      sqBtns.forEach(function (x) {
        var on = x.getAttribute('data-seq-btn') === k;
        x.style.borderColor = on ? '#EA580C' : 'rgba(20,16,23,0.16)';
        x.style.background = on ? '#EFE6D8' : '#FFFFFF';
      });
      sqPanels.forEach(function (p) { p.classList.toggle('tx-hidden', p.getAttribute('data-seq-panel') !== k); });
    });
  });

  // NFC Tap Simulator
  var respEl = document.getElementById('nfc-resp');
  document.querySelectorAll('[data-nfc-sim]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var mode = btn.getAttribute('data-nfc-sim');
      if (!respEl) return;
      if (mode === 'valid') {
        respEl.style.color = '#34D399';
        respEl.textContent = '200 OK · Bundle Claimed for Sleeve Attachment';
      } else if (mode === 'sequence') {
        respEl.style.color = '#FB7185';
        respEl.textContent = '409 BLOCKED · Step 03 must finish before Step 04 Side Seam';
      } else {
        respEl.style.color = '#FBBF24';
        respEl.textContent = 'DEDUPLICATED · Duplicate NFC tap ignored safely';
      }
    });
  });

  // Factory Demo Form
  var form = document.getElementById('texnex-demo-form');
  var statusBox = document.getElementById('texnex-form-status');
  var submitBtn = document.getElementById('texnex-form-submit');
  if (form && statusBox && submitBtn) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = new FormData(form);
      var msg = [
        'Location: ' + (fd.get('factory_location') || 'N/A'),
        'Capacity: ' + (fd.get('capacity') || 'Not specified'),
        'Lines: ' + (fd.get('lines') || 'Not specified'),
        'Existing Setup: ' + (fd.get('iot_setup') || 'Not specified'),
        'Challenges: ' + (fd.get('challenges') || '')
      ].join(' | ');
      submitBtn.disabled = true;
      var orig = submitBtn.textContent;
      submitBtn.textContent = 'Submitting Demo Request...';
      fetch('/api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: fd.get('name') || '',
          company: fd.get('company') || '',
          phone: fd.get('phone') || '',
          email: fd.get('email') || '',
          service: 'TEXNEX Smart Garments ERP',
          message: msg,
          consent: !!fd.get('consent'),
          csrf_token: fd.get('csrf_token') || '',
          website_url: fd.get('website_url') || ''
        })
      }).then(function (r) { return r.json(); })
      .then(function (d) {
        statusBox.className = '';
        if (d && (d.success || d.ok)) {
          statusBox.style.cssText = 'margin-top:0.8rem;padding:0.7rem;border-radius:0.6rem;font-size:0.8rem;font-weight:600;background:rgba(16,185,129,0.14);color:#065F46;';
          statusBox.textContent = d.message || 'Thank you! Our TEXNEX engineering team will contact you shortly.';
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
