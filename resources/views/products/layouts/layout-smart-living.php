<?php
/** Layout 1: Smart Living & Hospitality Showcase (home-automation, hotel-automation) */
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

      <div class="pe-hero-centered">
        <div class="pe-badge-row pe-badge-row--center">
          <span class="pe-pill-cat"><?php echo htmlspecialchars($pd['category']); ?></span>
          <span class="pe-pill-status <?php echo $st['pill']; ?>"><span class="pe-dot <?php echo $st['dot']; ?>"></span><?php echo htmlspecialchars($pd['status']); ?></span>
        </div>
        <p class="pe-tagline"><?php echo htmlspecialchars($pd['tagline']); ?></p>
        <h1 class="pe-h1"><?php echo htmlspecialchars($pd['headline']); ?></h1>
        <p class="pe-hero-desc"><?php echo htmlspecialchars($pd['hero_desc']); ?></p>
        <div class="pe-cta-row pe-cta-row--center">
          <a href="#product-enquiry" class="pe-btn-primary">Book Site Consultation</a>
          <a href="#interface-preview" class="pe-btn-secondary">Try Interactive Panel</a>
        </div>
      </div>

      <div class="pe-hero-media pe-hero-media--wide">
        <img src="<?php echo htmlspecialchars($pd['img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?>" class="pe-hero-img" loading="eager">
        <div class="pe-hero-caption">
          <strong><?php echo htmlspecialchars($pd['audience']); ?></strong>
          <span><?php echo htmlspecialchars($pd['industry']); ?></span>
        </div>
      </div>
    </div>
  </section>

  <!-- Interactive Room / Suite Control Console -->
  <section id="interface-preview" class="pe-section pe-section--white">
    <div class="pe-container">
      <div class="pe-wf-header" style="margin-bottom:0;">
        <div>
          <span class="pe-eyebrow">Interactive Control Experience</span>
          <h2 class="pe-h2">Room &amp; Scene Simulation</h2>
          <p class="pe-sub">Toggle lights, fans, AC, or inspect live room statuses directly in this illustrative console.</p>
        </div>
        <span class="pe-chip">Interactive Preview</span>
      </div>
      <div class="pe-browser-frame">
        <div class="pe-browser-bar">
          <div class="pe-browser-dots"><span style="background:#FB7185;"></span><span style="background:#FBBF24;"></span><span style="background:#34D399;"></span></div>
          <div class="pe-browser-title"><?php echo htmlspecialchars($pd['name']); ?> — Control Console</div>
          <div style="font-size:0.72rem;color:rgba(20,16,23,0.55);"><?php echo htmlspecialchars($pd['status']); ?></div>
        </div>
        <div class="pe-browser-body"><?php render_product_interface_preview($pd['id']); ?></div>
      </div>
    </div>
  </section>

  <!-- Alternating Visual Feature & Challenges -->
  <section class="pe-section pe-section--cream">
    <div class="pe-container">
      <div class="pe-split-feature">
        <div>
          <span class="pe-tag-success">The DASA TECH Approach</span>
          <h2 class="pe-h2" style="margin-top:0.75rem;">Designed Around Real Daily Comfort</h2>
          <p class="pe-sub" style="color:rgba(20,16,23,0.85);"><?php echo htmlspecialchars($pd['solution']); ?></p>
          <ul class="pe-problem-list">
            <?php foreach ($pd['problems'] as $problem): ?>
            <li class="pe-problem-item"><span class="pe-problem-icon">!</span><span><?php echo htmlspecialchars($problem); ?></span></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="pe-hero-media">
          <img src="<?php echo htmlspecialchars($pd['secondary_img'] ?? $pd['img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?> interior" class="pe-hero-img" loading="lazy">
        </div>
      </div>
    </div>
  </section>

  <!-- Modules -->
  <section class="pe-section pe-section--white">
    <div class="pe-container">
      <span class="pe-eyebrow">Smart Ecosystem</span>
      <h2 class="pe-h2">Included Automation Modules</h2>
      <div class="pe-grid-3" style="margin-top:2rem;">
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
        <div><span class="pe-eyebrow">Installation to Handover</span><h2 class="pe-h2" style="color:#FAF7F2;">Deployment Journey</h2></div>
        <p style="margin:0;font-size:0.84rem;color:rgba(250,247,242,0.68);">Select each stage to view responsibilities and outcomes.</p>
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
          <div><div class="pe-wf-label">Action</div><div class="pe-wf-val"><?php echo htmlspecialchars($step[3]); ?></div></div>
          <div><div class="pe-wf-label pe-wf-label--green">Outcome</div><div class="pe-wf-val" style="font-weight:600;color:#6EE7B7;"><?php echo htmlspecialchars($step[4]); ?></div></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Architecture, Deployment & Benefits -->
  <section class="pe-section pe-section--cream">
    <div class="pe-container">
      <div class="pe-arch-layout">
        <div class="pe-arch-box" style="background:#FFFFFF;">
          <span class="pe-eyebrow">System Architecture</span>
          <h2 class="pe-h2" style="margin-bottom:1.25rem;">Hardware, Gateway &amp; App Stack</h2>
          <?php foreach ($pd['architecture'] as $layer => $detail): ?>
          <div class="pe-arch-layer" style="background:#FAF7F2;">
            <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;color:#B45309;"><?php echo htmlspecialchars($layer); ?></div>
            <div style="margin-top:0.2rem;font-size:0.88rem;"><?php echo htmlspecialchars($detail); ?></div>
          </div>
          <?php endforeach; ?>
          <div class="pe-chip-list" style="margin-top:1.25rem;">
            <?php foreach ($pd['integrations'] as $intg): ?><span class="pe-chip"><?php echo htmlspecialchars($intg); ?></span><?php endforeach; ?>
          </div>
        </div>
        <div class="pe-stack-col">
          <div class="pe-arch-box" style="background:#FFFFFF;">
            <span class="pe-eyebrow">Availability Scope</span>
            <h3 class="pe-module-title" style="margin-top:0.35rem;">Deployment Breakdown</h3>
            <div style="margin-top:0.85rem;">
              <?php foreach ($pd['deployment'] as $scope => $desc): ?>
              <div class="pe-arch-layer" style="background:#FAF7F2;">
                <div style="font-size:0.76rem;font-weight:700;"><?php echo htmlspecialchars($scope); ?></div>
                <div style="margin-top:0.2rem;font-size:0.8rem;opacity:0.8;"><?php echo htmlspecialchars($desc); ?></div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="pe-grid-2">
            <?php foreach ($pd['benefits'] as $benefit): ?>
            <div class="pe-benefit-card"><div class="pe-benefit-check">&#10003;</div><p style="margin:0;font-size:0.85rem;font-weight:500;"><?php echo htmlspecialchars($benefit); ?></p></div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
