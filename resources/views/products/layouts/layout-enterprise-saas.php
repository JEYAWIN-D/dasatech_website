<?php
/** Layout 4: Enterprise SaaS, FinOps, Retail POS & Campus ERP (dasa-expenses, pharmacy-erp, finance-accounting, school-erp) */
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
          <div class="pe-cta-row">
            <?php if (!empty($pd['live_url'])): ?>
            <a href="<?php echo htmlspecialchars($pd['live_url']); ?>" target="_blank" rel="noopener noreferrer" class="pe-btn-primary">
              Launch Live Application <span aria-hidden="true">&#8599;</span>
            </a>
            <a href="#product-enquiry" class="pe-btn-secondary">Request Guided Demo</a>
            <?php else: ?>
            <a href="#product-enquiry" class="pe-btn-primary">Request Product Demo</a>
            <a href="#interface-preview" class="pe-btn-secondary">Explore App Workspace</a>
            <?php endif; ?>
          </div>
        </div>
        <div class="pe-hero-media">
          <img src="<?php echo htmlspecialchars($pd['img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?>" class="pe-hero-img" loading="eager">
          <div class="pe-hero-caption"><strong><?php echo htmlspecialchars($pd['audience']); ?></strong><span><?php echo htmlspecialchars($pd['status']); ?></span></div>
        </div>
      </div>

      <!-- Embedded App Workspace Preview inside Hero Band -->
      <div id="interface-preview" class="pe-browser-frame" style="margin-top:2.75rem;">
        <div class="pe-browser-bar">
          <div class="pe-browser-dots"><span style="background:#FB7185;"></span><span style="background:#FBBF24;"></span><span style="background:#34D399;"></span></div>
          <div class="pe-browser-title"><?php echo htmlspecialchars($pd['name']); ?> — Interactive Workspace</div>
          <div style="font-size:0.72rem;color:rgba(20,16,23,0.55);"><?php echo !empty($pd['live_url']) ? 'Live SaaS Product' : 'Illustrative UI'; ?></div>
        </div>
        <div class="pe-browser-body"><?php render_product_interface_preview($pd['id']); ?></div>
      </div>
    </div>
  </section>

  <!-- Bento Problem-to-Solution Grid -->
  <section class="pe-section pe-section--white">
    <div class="pe-container">
      <div class="pe-bento-grid">
        <div class="pe-bento-7 pe-card pe-card--solution">
          <span class="pe-tag-success">Unified Platform</span>
          <h2 class="pe-h2" style="margin-top:0.75rem;">Built for Real Operational Control</h2>
          <p class="pe-sub" style="color:rgba(20,16,23,0.86);"><?php echo htmlspecialchars($pd['solution']); ?></p>
          <div class="pe-grid-2" style="margin-top:1.5rem;">
            <?php foreach ($pd['benefits'] as $b): ?>
            <div class="pe-benefit-card"><div class="pe-benefit-check">&#10003;</div><p style="margin:0;font-size:0.84rem;font-weight:600;"><?php echo htmlspecialchars($b); ?></p></div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="pe-bento-5 pe-card pe-card--problem">
          <span class="pe-tag-danger">What It Replaces</span>
          <h3 class="pe-module-title" style="margin-top:0.75rem;font-size:1.35rem;">Common Pain Points Solved</h3>
          <ul class="pe-problem-list">
            <?php foreach ($pd['problems'] as $p): ?><li class="pe-problem-item"><span class="pe-problem-icon">!</span><span><?php echo htmlspecialchars($p); ?></span></li><?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Modules -->
  <section class="pe-section pe-section--cream">
    <div class="pe-container">
      <span class="pe-eyebrow">Software Modules</span>
      <h2 class="pe-h2">Everything Included in <?php echo htmlspecialchars($pd['name']); ?></h2>
      <div class="pe-grid-3" style="margin-top:1.75rem;">
        <?php foreach ($pd['modules'] as $idx => $mod): ?>
        <div class="pe-module-card" style="background:#FFFFFF;">
          <div class="pe-module-num"><?php echo str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT); ?></div>
          <h3 class="pe-module-title"><?php echo htmlspecialchars($mod[0]); ?></h3>
          <p class="pe-module-desc"><?php echo htmlspecialchars($mod[1]); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Role-Based Interactive Workflow -->
  <section id="workflow" class="pe-section pe-section--dark">
    <div class="pe-container">
      <div class="pe-wf-header">
        <div><span class="pe-eyebrow">Day-to-Day Operations</span><h2 class="pe-h2" style="color:#FAF7F2;">Role-Based Workflow</h2></div>
        <p style="margin:0;font-size:0.84rem;color:rgba(250,247,242,0.68);">Click any stage to see how teams collaborate inside the app.</p>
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
          <div><div class="pe-wf-label">Role</div><div class="pe-wf-val" style="font-weight:700;color:#fff;"><?php echo htmlspecialchars($step[2]); ?></div></div>
          <div><div class="pe-wf-label">Workflow Action</div><div class="pe-wf-val"><?php echo htmlspecialchars($step[3]); ?></div></div>
          <div><div class="pe-wf-label pe-wf-label--green">Verified Result</div><div class="pe-wf-val" style="font-weight:600;color:#6EE7B7;"><?php echo htmlspecialchars($step[4]); ?></div></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Architecture & Scope -->
  <section class="pe-section pe-section--white">
    <div class="pe-container">
      <div class="pe-arch-layout">
        <div class="pe-arch-box">
          <span class="pe-eyebrow">SaaS Architecture</span>
          <h2 class="pe-h2" style="margin-bottom:1.25rem;">Security, Stack &amp; Integrations</h2>
          <?php foreach ($pd['architecture'] as $k => $v): ?>
          <div class="pe-arch-layer"><div style="font-size:0.72rem;font-weight:700;color:#B45309;"><?php echo htmlspecialchars($k); ?></div><div style="font-size:0.88rem;margin-top:0.2rem;"><?php echo htmlspecialchars($v); ?></div></div>
          <?php endforeach; ?>
          <p style="margin:1rem 0 0;font-size:0.84rem;opacity:0.85;"><strong>Security:</strong> <?php echo htmlspecialchars($pd['security']); ?></p>
        </div>
        <div class="pe-stack-col">
          <div class="pe-arch-box" style="background:rgba(239,230,216,0.55);">
            <span class="pe-eyebrow">Availability</span>
            <h3 class="pe-module-title" style="margin:0.35rem 0 1rem;font-size:1.2rem;">Deployment Breakdown</h3>
            <?php foreach ($pd['deployment'] as $k => $v): ?>
            <div class="pe-arch-layer"><div style="font-size:0.76rem;font-weight:700;"><?php echo htmlspecialchars($k); ?></div><div style="font-size:0.82rem;margin-top:0.2rem;"><?php echo htmlspecialchars($v); ?></div></div>
            <?php endforeach; ?>
          </div>
          <div class="pe-arch-box">
            <span class="pe-eyebrow">Connected Ecosystem</span>
            <div class="pe-chip-list"><?php foreach ($pd['integrations'] as $i): ?><span class="pe-chip"><?php echo htmlspecialchars($i); ?></span><?php endforeach; ?></div>
          </div>
        </div>
      </div>
    </div>
  </section>
