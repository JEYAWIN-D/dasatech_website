<?php
/** Layout 3: Industrial Command & Plant Telemetry (industrial-automation, office-automation, factory-erp) */
?>
  <section class="pe-hero pe-hero--dark">
    <div class="pe-hero-glow"></div>
    <div class="pe-container" style="position:relative;">
      <nav aria-label="Breadcrumb" class="pe-breadcrumb-bar">
        <ol class="pe-breadcrumb-list">
          <li><a href="/">Home</a></li><li aria-hidden="true">/</li>
          <li><a href="/products">Products</a></li><li aria-hidden="true">/</li>
          <li class="pe-breadcrumb-current"><?php echo htmlspecialchars($pd['name']); ?></li>
        </ol>
        <a href="/products" class="pe-back-link">&larr; All 17 Products</a>
      </nav>
      <div class="pe-hero-split">
        <div>
          <div class="pe-badge-row">
            <span class="pe-pill-cat"><?php echo htmlspecialchars($pd['category']); ?></span>
            <span class="pe-pill-status <?php echo $st['pill']; ?>"><span class="pe-dot <?php echo $st['dot']; ?>"></span><?php echo htmlspecialchars($pd['status']); ?></span>
          </div>
          <p class="pe-tagline"><?php echo htmlspecialchars($pd['tagline']); ?></p>
          <h1 class="pe-h1"><?php echo htmlspecialchars($pd['headline']); ?></h1>
          <p class="pe-hero-desc"><?php echo htmlspecialchars($pd['hero_desc']); ?></p>
          <div class="pe-audience-box"><strong>Target Operations:</strong> <?php echo htmlspecialchars($pd['audience']); ?></div>
          <div class="pe-cta-row">
            <a href="#product-enquiry" class="pe-btn-primary">Schedule Plant / Facility Audit</a>
            <a href="#architecture-flow" class="pe-btn-secondary">Inspect Telemetry Architecture</a>
          </div>
        </div>
        <div class="pe-hero-media">
          <img src="<?php echo htmlspecialchars($pd['img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?>" class="pe-hero-img" loading="eager">
          <div class="pe-hero-caption"><strong><?php echo htmlspecialchars($pd['industry']); ?></strong><span>Edge-to-Dashboard</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Architecture Layers Pipeline -->
  <section id="architecture-flow" class="pe-section pe-section--white">
    <div class="pe-container">
      <span class="pe-eyebrow">Engineering Stack</span>
      <h2 class="pe-h2">End-to-End Telemetry &amp; Control Architecture</h2>
      <div class="pe-pipeline">
        <?php $layerIdx = 1; foreach ($pd['architecture'] as $layer => $detail): ?>
        <div class="pe-pipe-node pe-pipe-node--light">
          <span class="pe-pipe-step">Layer 0<?php echo $layerIdx++; ?></span>
          <h3 style="margin:0;font-size:1.02rem;font-weight:800;"><?php echo htmlspecialchars($layer); ?></h3>
          <p style="margin:0.5rem 0 0;font-size:0.86rem;line-height:1.55;color:rgba(20,16,23,0.78);"><?php echo htmlspecialchars($detail); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="pe-chip-list" style="margin-top:1.5rem;">
        <?php foreach ($pd['integrations'] as $intg): ?><span class="pe-chip"><?php echo htmlspecialchars($intg); ?></span><?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Command Console Preview -->
  <section id="interface-preview" class="pe-section pe-section--cream">
    <div class="pe-container">
      <span class="pe-eyebrow">Operator Interface</span>
      <h2 class="pe-h2">Live Command &amp; Metering Console</h2>
      <div class="pe-browser-frame">
        <div class="pe-browser-bar">
          <div class="pe-browser-dots"><span style="background:#FB7185;"></span><span style="background:#FBBF24;"></span><span style="background:#34D399;"></span></div>
          <div class="pe-browser-title"><?php echo htmlspecialchars($pd['name']); ?> — Operations Console</div>
          <div style="font-size:0.72rem;color:rgba(20,16,23,0.55);"><?php echo htmlspecialchars($pd['status']); ?></div>
        </div>
        <div class="pe-browser-body"><?php render_product_interface_preview($pd['id']); ?></div>
      </div>
    </div>
  </section>

  <!-- Modules & Floor Image Split -->
  <section class="pe-section pe-section--white">
    <div class="pe-container">
      <div class="pe-split-feature" style="margin-bottom:2.5rem;">
        <div class="pe-hero-media">
          <img src="<?php echo htmlspecialchars($pd['secondary_img'] ?? $pd['img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?> operations" class="pe-hero-img" loading="lazy">
        </div>
        <div>
          <span class="pe-tag-danger">Operational Bottlenecks</span>
          <h2 class="pe-h2" style="margin-top:0.75rem;">Eliminate Blind Spots on the Floor</h2>
          <p class="pe-sub" style="color:rgba(20,16,23,0.85);"><?php echo htmlspecialchars($pd['solution']); ?></p>
          <ul class="pe-problem-list">
            <?php foreach ($pd['problems'] as $p): ?><li class="pe-problem-item"><span class="pe-problem-icon">!</span><span><?php echo htmlspecialchars($p); ?></span></li><?php endforeach; ?>
          </ul>
        </div>
      </div>
      <div class="pe-grid-3">
        <?php foreach ($pd['modules'] as $idx => $mod): ?>
        <div class="pe-module-card">
          <div class="pe-module-num"><?php echo str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT); ?></div>
          <h3 class="pe-module-title"><?php echo htmlspecialchars($mod[0]); ?></h3>
          <p class="pe-module-desc"><?php echo htmlspecialchars($mod[1]); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Interactive Workflow & Scope -->
  <section id="workflow" class="pe-section pe-section--dark">
    <div class="pe-container">
      <div class="pe-wf-header">
        <div><span class="pe-eyebrow">Execution Sequence</span><h2 class="pe-h2" style="color:#FAF7F2;">Interactive Workflow</h2></div>
        <p style="margin:0;font-size:0.84rem;color:rgba(250,247,242,0.68);">Click each stage to inspect role, action, and output.</p>
      </div>
      <div class="pe-grid-4">
        <?php foreach ($pd['workflow'] as $wIdx => $step): ?>
        <button type="button" data-wf-btn="<?php echo $wIdx; ?>" class="pe-wf-btn <?php echo $wIdx === 0 ? 'is-active' : ''; ?>">
          <div class="pe-wf-btn-top"><span>Stage <?php echo htmlspecialchars($step[0]); ?></span><span>&#9679;</span></div>
          <div class="pe-wf-btn-title"><?php echo htmlspecialchars($step[1]); ?></div>
          <div class="pe-wf-btn-actor"><?php echo htmlspecialchars($step[2]); ?></div>
        </button>
        <?php endforeach; ?>
      </div>
      <div class="pe-wf-panel-box">
        <?php foreach ($pd['workflow'] as $wIdx => $step): ?>
        <div data-wf-panel="<?php echo $wIdx; ?>" class="pe-wf-panel <?php echo $wIdx === 0 ? '' : 'pe-hidden'; ?>">
          <div><div class="pe-wf-label">Actor</div><div class="pe-wf-val" style="font-weight:700;color:#fff;"><?php echo htmlspecialchars($step[2]); ?></div></div>
          <div><div class="pe-wf-label">System Action</div><div class="pe-wf-val"><?php echo htmlspecialchars($step[3]); ?></div></div>
          <div><div class="pe-wf-label pe-wf-label--green">Verified Output</div><div class="pe-wf-val" style="font-weight:600;color:#6EE7B7;"><?php echo htmlspecialchars($step[4]); ?></div></div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="pe-grid-2" style="margin-top:2rem;">
        <div class="pe-pipe-node"><div class="pe-wf-label">Security &amp; Governance</div><p style="margin:0.5rem 0 0;font-size:0.86rem;color:rgba(250,247,242,0.85);"><?php echo htmlspecialchars($pd['security']); ?></p></div>
        <div class="pe-pipe-node"><div class="pe-wf-label pe-wf-label--green">Business Impact</div><p style="margin:0.5rem 0 0;font-size:0.86rem;color:rgba(250,247,242,0.85);"><?php echo htmlspecialchars(implode(' · ', $pd['benefits'])); ?></p></div>
      </div>
    </div>
  </section>
