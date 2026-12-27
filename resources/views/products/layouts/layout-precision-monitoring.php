<?php
/** Layout 2: Clinical, Agri & Cold-Chain Precision Monitoring */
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
          <div class="pe-audience-box"><strong>Designed For:</strong> <?php echo htmlspecialchars($pd['audience']); ?></div>
          <div class="pe-cta-row">
            <a href="#product-enquiry" class="pe-btn-primary">Request Technical Assessment</a>
            <a href="#interface-preview" class="pe-btn-secondary">Inspect Telemetry Console</a>
          </div>
        </div>
        <div class="pe-hero-media">
          <img src="<?php echo htmlspecialchars($pd['img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?>" class="pe-hero-img" loading="eager">
          <div class="pe-hero-caption"><strong><?php echo htmlspecialchars($pd['industry']); ?></strong><span>Continuous Telemetry</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Live Telemetry Console Immediately Visible -->
  <section id="interface-preview" class="pe-section pe-section--white">
    <div class="pe-container">
      <span class="pe-eyebrow">Live Operational Visibility</span>
      <h2 class="pe-h2">Real-Time Monitoring &amp; Alert Console</h2>
      <div class="pe-browser-frame">
        <div class="pe-browser-bar">
          <div class="pe-browser-dots"><span style="background:#FB7185;"></span><span style="background:#FBBF24;"></span><span style="background:#34D399;"></span></div>
          <div class="pe-browser-title"><?php echo htmlspecialchars($pd['name']); ?> — Telemetry Console</div>
          <div style="font-size:0.72rem;color:rgba(20,16,23,0.55);"><?php echo htmlspecialchars($pd['status']); ?></div>
        </div>
        <div class="pe-browser-body"><?php render_product_interface_preview($pd['id']); ?></div>
      </div>
    </div>
  </section>

  <!-- Risk vs Solution -->
  <section class="pe-section pe-section--cream">
    <div class="pe-container">
      <div class="pe-grid-2">
        <div class="pe-card pe-card--problem">
          <span class="pe-tag-danger">Operational Risks</span>
          <h2 class="pe-h2" style="margin-top:0.75rem;">Why Manual Monitoring Fails</h2>
          <ul class="pe-problem-list">
            <?php foreach ($pd['problems'] as $p): ?><li class="pe-problem-item"><span class="pe-problem-icon">!</span><span><?php echo htmlspecialchars($p); ?></span></li><?php endforeach; ?>
          </ul>
        </div>
        <div class="pe-card pe-card--solution">
          <span class="pe-tag-success">Automated Protection</span>
          <h2 class="pe-h2" style="margin-top:0.75rem;">Continuous Digital Control</h2>
          <p class="pe-sub" style="color:rgba(20,16,23,0.86);"><?php echo htmlspecialchars($pd['solution']); ?></p>
          <div style="margin-top:1.25rem;">
            <?php foreach ($pd['benefits'] as $b): ?>
            <div style="display:flex;align-items:center;gap:0.6rem;margin-top:0.5rem;font-size:0.86rem;font-weight:600;color:#065F46;">
              <span>&#10003;</span><span><?php echo htmlspecialchars($b); ?></span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4-Stage Commissioning Pipeline -->
  <section id="workflow" class="pe-section pe-section--dark">
    <div class="pe-container">
      <span class="pe-eyebrow">Commissioning Flow</span>
      <h2 class="pe-h2" style="color:#FAF7F2;">From Site Survey to 24/7 Monitoring</h2>
      <div class="pe-pipeline">
        <?php foreach ($pd['workflow'] as $step): ?>
        <div class="pe-pipe-node">
          <span class="pe-pipe-step">Stage <?php echo htmlspecialchars($step[0]); ?></span>
          <h3 style="margin:0;font-size:1.05rem;font-weight:700;color:#fff;"><?php echo htmlspecialchars($step[1]); ?></h3>
          <div style="margin-top:0.3rem;font-size:0.76rem;color:#FBBF24;"><?php echo htmlspecialchars($step[2]); ?></div>
          <p style="margin:0.65rem 0 0;font-size:0.84rem;color:rgba(250,247,242,0.8);"><?php echo htmlspecialchars($step[3]); ?></p>
          <div style="margin-top:0.75rem;font-size:0.78rem;font-weight:700;color:#6EE7B7;">&rarr; <?php echo htmlspecialchars($step[4]); ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Modules & Architecture -->
  <section class="pe-section pe-section--white">
    <div class="pe-container">
      <span class="pe-eyebrow">Capabilities &amp; Governance</span>
      <h2 class="pe-h2">System Modules &amp; Architecture</h2>
      <div class="pe-grid-3" style="margin-top:1.75rem;">
        <?php foreach ($pd['modules'] as $idx => $mod): ?>
        <div class="pe-module-card">
          <div class="pe-module-num"><?php echo str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT); ?></div>
          <h3 class="pe-module-title"><?php echo htmlspecialchars($mod[0]); ?></h3>
          <p class="pe-module-desc"><?php echo htmlspecialchars($mod[1]); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="pe-arch-layout" style="margin-top:2.5rem;">
        <div class="pe-arch-box">
          <span class="pe-eyebrow">Technical Stack</span>
          <h3 class="pe-module-title" style="margin:0.35rem 0 1rem;font-size:1.25rem;">Sensors, Protocols &amp; Security</h3>
          <?php foreach ($pd['architecture'] as $k => $v): ?>
          <div class="pe-arch-layer"><div style="font-size:0.72rem;font-weight:700;color:#B45309;"><?php echo htmlspecialchars($k); ?></div><div style="font-size:0.88rem;margin-top:0.2rem;"><?php echo htmlspecialchars($v); ?></div></div>
          <?php endforeach; ?>
          <p style="margin:1rem 0 0;font-size:0.84rem;opacity:0.8;"><strong>Security:</strong> <?php echo htmlspecialchars($pd['security']); ?></p>
        </div>
        <div class="pe-arch-box" style="background:rgba(239,230,216,0.55);">
          <span class="pe-eyebrow">Scope Clarity</span>
          <h3 class="pe-module-title" style="margin:0.35rem 0 1rem;font-size:1.25rem;">Deployment &amp; Integrations</h3>
          <?php foreach ($pd['deployment'] as $k => $v): ?>
          <div class="pe-arch-layer"><div style="font-size:0.76rem;font-weight:700;"><?php echo htmlspecialchars($k); ?></div><div style="font-size:0.82rem;margin-top:0.2rem;"><?php echo htmlspecialchars($v); ?></div></div>
          <?php endforeach; ?>
          <div class="pe-chip-list"><?php foreach ($pd['integrations'] as $i): ?><span class="pe-chip"><?php echo htmlspecialchars($i); ?></span><?php endforeach; ?></div>
        </div>
      </div>
    </div>
  </section>
