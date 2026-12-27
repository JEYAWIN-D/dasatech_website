<?php
/** Layout 5: Digital Platform, Warehouse WMS & AI Studio (warehouse-erp, ecommerce-engine, snapshare-social) */
?>
  <section class="pe-hero">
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
          <div class="pe-audience-box"><strong>Ideal For:</strong> <?php echo htmlspecialchars($pd['audience']); ?></div>
          <div class="pe-cta-row">
            <a href="#product-enquiry" class="pe-btn-primary">Discuss Platform Setup</a>
            <a href="#interface-preview" class="pe-btn-secondary">Preview Operations UI</a>
          </div>
        </div>
        <div class="pe-hero-media">
          <img src="<?php echo htmlspecialchars($pd['img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?>" class="pe-hero-img" loading="eager">
          <div class="pe-hero-caption"><strong><?php echo htmlspecialchars($pd['industry']); ?></strong><span><?php echo htmlspecialchars($pd['status']); ?></span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Modules Bento Grid -->
  <section class="pe-section pe-section--white">
    <div class="pe-container">
      <span class="pe-eyebrow">Platform Architecture</span>
      <h2 class="pe-h2">Core Capabilities &amp; Workflow</h2>
      <div class="pe-grid-3" style="margin-top:1.75rem;">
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

  <!-- Interactive Workflow -->
  <section id="workflow" class="pe-section pe-section--dark">
    <div class="pe-container">
      <div class="pe-wf-header">
        <div><span class="pe-eyebrow">Fulfillment &amp; Delivery</span><h2 class="pe-h2" style="color:#FAF7F2;">End-to-End Pipeline</h2></div>
        <p style="margin:0;font-size:0.84rem;color:rgba(250,247,242,0.68);">Click any stage to view operational details.</p>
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
          <div><div class="pe-wf-label">Process</div><div class="pe-wf-val"><?php echo htmlspecialchars($step[3]); ?></div></div>
          <div><div class="pe-wf-label pe-wf-label--green">Output</div><div class="pe-wf-val" style="font-weight:600;color:#6EE7B7;"><?php echo htmlspecialchars($step[4]); ?></div></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Live UI Preview -->
  <section id="interface-preview" class="pe-section pe-section--cream">
    <div class="pe-container">
      <span class="pe-eyebrow">Platform Console</span>
      <h2 class="pe-h2">Live Operations Preview</h2>
      <div class="pe-browser-frame">
        <div class="pe-browser-bar">
          <div class="pe-browser-dots"><span style="background:#FB7185;"></span><span style="background:#FBBF24;"></span><span style="background:#34D399;"></span></div>
          <div class="pe-browser-title"><?php echo htmlspecialchars($pd['name']); ?> — Console</div>
          <div style="font-size:0.72rem;color:rgba(20,16,23,0.55);"><?php echo htmlspecialchars($pd['status']); ?></div>
        </div>
        <div class="pe-browser-body"><?php render_product_interface_preview($pd['id']); ?></div>
      </div>
    </div>
  </section>

  <!-- Problems, Stack & Benefits -->
  <section class="pe-section pe-section--white">
    <div class="pe-container">
      <div class="pe-grid-2">
        <div class="pe-card pe-card--problem">
          <span class="pe-tag-danger">Challenges Addressed</span>
          <h2 class="pe-h2" style="margin-top:0.75rem;">Why Upgrade From Manual Workflows</h2>
          <ul class="pe-problem-list">
            <?php foreach ($pd['problems'] as $p): ?><li class="pe-problem-item"><span class="pe-problem-icon">!</span><span><?php echo htmlspecialchars($p); ?></span></li><?php endforeach; ?>
          </ul>
          <p style="margin:1.25rem 0 0;font-size:0.9rem;color:rgba(20,16,23,0.8);"><strong>Solution:</strong> <?php echo htmlspecialchars($pd['solution']); ?></p>
        </div>
        <div class="pe-stack-col">
          <div class="pe-arch-box">
            <span class="pe-eyebrow">Technical Stack &amp; Scope</span>
            <?php foreach ($pd['architecture'] as $k => $v): ?>
            <div class="pe-arch-layer"><div style="font-size:0.72rem;font-weight:700;color:#B45309;"><?php echo htmlspecialchars($k); ?></div><div style="font-size:0.86rem;margin-top:0.15rem;"><?php echo htmlspecialchars($v); ?></div></div>
            <?php endforeach; ?>
            <div class="pe-chip-list"><?php foreach ($pd['integrations'] as $i): ?><span class="pe-chip"><?php echo htmlspecialchars($i); ?></span><?php endforeach; ?></div>
          </div>
          <div class="pe-grid-2">
            <?php foreach ($pd['benefits'] as $b): ?>
            <div class="pe-benefit-card"><div class="pe-benefit-check">&#10003;</div><p style="margin:0;font-size:0.84rem;font-weight:600;"><?php echo htmlspecialchars($b); ?></p></div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
