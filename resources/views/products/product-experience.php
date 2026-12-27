<?php
/**
 * DASA TECH — Unified Enterprise Product Experience Template
 * Renders complete, product-specific presentation pages for all 15 /products/<slug> routes.
 */
require_once __DIR__ . '/product-mockups.php';

$statusMap = [
    'Live' => ['pill' => 'pe-pill-status--live', 'dot' => 'pe-dot--live'],
    'In Development' => ['pill' => 'pe-pill-status--dev', 'dot' => 'pe-dot--dev'],
    'Architecture / Concept' => ['pill' => 'pe-pill-status--arch', 'dot' => 'pe-dot--arch'],
];
$st = $statusMap[$pd['status']] ?? $statusMap['Architecture / Concept'];

$layoutStyle = $pd['layout_style'] ?? 'editorial-split';
$isDarkHero = in_array($layoutStyle, ['industrial-telemetry', 'cold-chain', 'textile-iot', 'commercial-dark'], true);
$isCenteredHero = in_array($layoutStyle, ['clinical-grid', 'hospitality-luxury', 'ai-studio'], true);
?>
<link rel="stylesheet" href="/assets/css/product-experience.css?v=20261227" />

<div class="pe-root">
  <!-- HERO SECTION -->
  <section class="pe-hero <?php echo $isDarkHero ? 'pe-hero--dark' : ''; ?>">
    <div class="pe-hero-glow"></div>
    <div class="pe-container" style="position:relative;">
      <nav aria-label="Breadcrumb" class="pe-breadcrumb-bar">
        <ol class="pe-breadcrumb-list">
          <li><a href="/">Home</a></li>
          <li aria-hidden="true">/</li>
          <li><a href="/products">Products</a></li>
          <li aria-hidden="true">/</li>
          <li class="pe-breadcrumb-current"><?php echo htmlspecialchars($pd['name']); ?></li>
        </ol>
        <a href="/products" class="pe-back-link">
          <span aria-hidden="true">&larr;</span> All 17 Products
        </a>
      </nav>

      <?php if ($isCenteredHero): ?>
      <div class="pe-hero-centered">
        <div class="pe-badge-row pe-badge-row--center">
          <span class="pe-pill-cat"><?php echo htmlspecialchars($pd['category']); ?></span>
          <span class="pe-pill-status <?php echo $st['pill']; ?>">
            <span class="pe-dot <?php echo $st['dot']; ?>"></span>
            <?php echo htmlspecialchars($pd['status']); ?>
          </span>
        </div>
        <p class="pe-tagline"><?php echo htmlspecialchars($pd['tagline']); ?></p>
        <h1 class="pe-h1"><?php echo htmlspecialchars($pd['headline']); ?></h1>
        <p class="pe-hero-desc"><?php echo htmlspecialchars($pd['hero_desc']); ?></p>
        <div class="pe-cta-row pe-cta-row--center">
          <?php if (!empty($pd['live_url'])): ?>
          <a href="<?php echo htmlspecialchars($pd['live_url']); ?>" target="_blank" rel="noopener noreferrer" class="pe-btn-primary">
            Launch Live Application <span aria-hidden="true">&#8599;</span>
          </a>
          <a href="#product-enquiry" class="pe-btn-secondary">Request Product Demo</a>
          <?php else: ?>
          <a href="#product-enquiry" class="pe-btn-primary">Request Product Demo</a>
          <a href="#workflow" class="pe-btn-secondary">Explore Workflow</a>
          <?php endif; ?>
        </div>
        <div class="pe-audience-box" style="display:inline-block;">
          <strong>Built for:</strong> <?php echo htmlspecialchars($pd['audience']); ?>
        </div>
      </div>
      <div class="pe-hero-media pe-hero-media--wide">
        <img src="<?php echo htmlspecialchars($pd['img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?>" class="pe-hero-img" loading="eager">
      </div>
      <?php else: ?>
      <div class="pe-hero-split">
        <div>
          <div class="pe-badge-row">
            <span class="pe-pill-cat"><?php echo htmlspecialchars($pd['category']); ?></span>
            <span class="pe-pill-status <?php echo $st['pill']; ?>">
              <span class="pe-dot <?php echo $st['dot']; ?>"></span>
              <?php echo htmlspecialchars($pd['status']); ?>
            </span>
          </div>
          <p class="pe-tagline"><?php echo htmlspecialchars($pd['tagline']); ?></p>
          <h1 class="pe-h1"><?php echo htmlspecialchars($pd['headline']); ?></h1>
          <p class="pe-hero-desc"><?php echo htmlspecialchars($pd['hero_desc']); ?></p>
          <div class="pe-audience-box">
            <strong>Ideal For:</strong> <?php echo htmlspecialchars($pd['audience']); ?>
          </div>
          <div class="pe-cta-row">
            <?php if (!empty($pd['live_url'])): ?>
            <a href="<?php echo htmlspecialchars($pd['live_url']); ?>" target="_blank" rel="noopener noreferrer" class="pe-btn-primary">
              Launch Live Application <span aria-hidden="true">&#8599;</span>
            </a>
            <a href="#product-enquiry" class="pe-btn-secondary">Request Product Demo</a>
            <?php else: ?>
            <a href="#product-enquiry" class="pe-btn-primary">Request Product Demo</a>
            <a href="#interface-preview" class="pe-btn-secondary">View Interface Preview</a>
            <?php endif; ?>
          </div>
        </div>
        <div>
          <div class="pe-hero-media">
            <img src="<?php echo htmlspecialchars($pd['img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?>" class="pe-hero-img" loading="eager">
            <div class="pe-hero-caption">
              <strong><?php echo htmlspecialchars($pd['industry']); ?></strong>
              <span>DASA TECH Platform</span>
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- PROBLEMS VS SOLUTION -->
  <section class="pe-section pe-section--cream">
    <div class="pe-container">
      <div class="pe-grid-2">
        <div class="pe-card pe-card--problem">
          <span class="pe-tag-danger">Operational Challenges</span>
          <h2 class="pe-h2">Problems Without <?php echo htmlspecialchars($pd['name']); ?></h2>
          <ul class="pe-problem-list">
            <?php foreach ($pd['problems'] as $problem): ?>
            <li class="pe-problem-item">
              <span class="pe-problem-icon">!</span>
              <span><?php echo htmlspecialchars($problem); ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="pe-card pe-card--solution">
          <span class="pe-tag-success">The DASA TECH Solution</span>
          <h2 class="pe-h2">How It Transforms Operations</h2>
          <p class="pe-sub" style="color:rgba(20,16,23,0.86);"><?php echo htmlspecialchars($pd['solution']); ?></p>
          <?php if (!empty($pd['secondary_img'])): ?>
          <div class="pe-secondary-img-wrap">
            <img src="<?php echo htmlspecialchars($pd['secondary_img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?> operational view" class="pe-secondary-img" loading="lazy">
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- CORE MODULES -->
  <section class="pe-section pe-section--white">
    <div class="pe-container">
      <div>
        <span class="pe-eyebrow">Platform Capabilities</span>
        <h2 class="pe-h2">Core Modules &amp; Features</h2>
        <p class="pe-sub">Every module is engineered around practical day-to-day workflows rather than generic templates.</p>
      </div>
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

  <!-- INTERACTIVE WORKFLOW -->
  <section id="workflow" class="pe-section pe-section--dark">
    <div class="pe-container">
      <div class="pe-wf-header">
        <div>
          <span class="pe-eyebrow">End-to-End Operations</span>
          <h2 class="pe-h2" style="color:#FAF7F2;">Interactive Operational Workflow</h2>
        </div>
        <p style="margin:0;font-size:0.84rem;color:rgba(250,247,242,0.68);">Click any stage below to inspect the actor, action, and verified outcome.</p>
      </div>

      <div class="pe-grid-4" role="tablist" aria-label="Product workflow stages">
        <?php foreach ($pd['workflow'] as $wIdx => $step): ?>
        <button type="button"
                data-wf-btn="<?php echo $wIdx; ?>"
                aria-selected="<?php echo $wIdx === 0 ? 'true' : 'false'; ?>"
                class="pe-wf-btn <?php echo $wIdx === 0 ? 'is-active' : ''; ?>">
          <div class="pe-wf-btn-top">
            <span>Stage <?php echo htmlspecialchars($step[0]); ?></span>
            <span>&#9679;</span>
          </div>
          <div class="pe-wf-btn-title"><?php echo htmlspecialchars($step[1]); ?></div>
          <div class="pe-wf-btn-actor"><?php echo htmlspecialchars($step[2]); ?></div>
        </button>
        <?php endforeach; ?>
      </div>

      <div class="pe-wf-panel-box">
        <?php foreach ($pd['workflow'] as $wIdx => $step): ?>
        <div data-wf-panel="<?php echo $wIdx; ?>" class="pe-wf-panel <?php echo $wIdx === 0 ? '' : 'pe-hidden'; ?>">
          <div>
            <div class="pe-wf-label">Responsible Role / Actor</div>
            <div class="pe-wf-val" style="font-weight:700;color:#FFFFFF;"><?php echo htmlspecialchars($step[2]); ?></div>
          </div>
          <div>
            <div class="pe-wf-label">System &amp; Team Action</div>
            <div class="pe-wf-val"><?php echo htmlspecialchars($step[3]); ?></div>
          </div>
          <div>
            <div class="pe-wf-label pe-wf-label--green">Verified Output</div>
            <div class="pe-wf-val" style="font-weight:600;color:#6EE7B7;"><?php echo htmlspecialchars($step[4]); ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ILLUSTRATIVE INTERFACE PREVIEW -->
  <section id="interface-preview" class="pe-section pe-section--cream">
    <div class="pe-container">
      <div class="pe-wf-header" style="margin-bottom:0;">
        <div>
          <span class="pe-eyebrow">Interface Experience</span>
          <h2 class="pe-h2">Live Interface Preview</h2>
        </div>
        <span class="pe-chip">Illustrative Product UI Mockup</span>
      </div>

      <div class="pe-browser-frame">
        <div class="pe-browser-bar">
          <div class="pe-browser-dots">
            <span style="background:#FB7185;"></span>
            <span style="background:#FBBF24;"></span>
            <span style="background:#34D399;"></span>
          </div>
          <div class="pe-browser-title"><?php echo htmlspecialchars($pd['name']); ?> — Workspace Preview</div>
          <div style="font-size:0.72rem;color:rgba(20,16,23,0.55);"><?php echo htmlspecialchars($pd['status']); ?></div>
        </div>
        <div class="pe-browser-body">
          <?php render_product_interface_preview($pd['id']); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ARCHITECTURE, INTEGRATIONS, SECURITY & DEPLOYMENT -->
  <section class="pe-section pe-section--white">
    <div class="pe-container">
      <div class="pe-arch-layout">
        <div class="pe-arch-box">
          <span class="pe-eyebrow">System Architecture</span>
          <h2 class="pe-h2" style="margin-bottom:1.25rem;">Technical Stack &amp; Layers</h2>
          <div>
            <?php foreach ($pd['architecture'] as $layer => $detail): ?>
            <div class="pe-arch-layer">
              <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#B45309;"><?php echo htmlspecialchars($layer); ?></div>
              <div style="margin-top:0.25rem;font-size:0.9rem;color:rgba(20,16,23,0.82);"><?php echo htmlspecialchars($detail); ?></div>
            </div>
            <?php endforeach; ?>
          </div>
          <div style="margin-top:1.5rem;">
            <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:rgba(20,16,23,0.6);">Supported Integrations</div>
            <div class="pe-chip-list">
              <?php foreach ($pd['integrations'] as $intg): ?>
              <span class="pe-chip"><?php echo htmlspecialchars($intg); ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div class="pe-stack-col">
          <div class="pe-arch-box">
            <span class="pe-eyebrow">Security &amp; Governance</span>
            <h3 class="pe-module-title" style="margin-top:0.35rem;font-size:1.2rem;">Access Control &amp; Data Protection</h3>
            <p class="pe-module-desc" style="margin-top:0.6rem;"><?php echo htmlspecialchars($pd['security']); ?></p>
          </div>

          <div class="pe-arch-box" style="background:rgba(239,230,216,0.55);">
            <span class="pe-eyebrow">Deployment &amp; Scope Clarity</span>
            <h3 class="pe-module-title" style="margin-top:0.35rem;font-size:1.2rem;">Availability Breakdown</h3>
            <div style="margin-top:0.9rem;">
              <?php foreach ($pd['deployment'] as $scope => $desc): ?>
              <div class="pe-arch-layer">
                <div style="font-size:0.76rem;font-weight:700;color:#141017;"><?php echo htmlspecialchars($scope); ?></div>
                <div style="margin-top:0.2rem;font-size:0.8rem;color:rgba(20,16,23,0.75);"><?php echo htmlspecialchars($desc); ?></div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <?php if (!empty($pd['tertiary_img'])): ?>
          <div class="pe-secondary-img-wrap" style="margin-top:0;">
            <img src="<?php echo htmlspecialchars($pd['tertiary_img']); ?>" alt="<?php echo htmlspecialchars($pd['name']); ?> deployment" class="pe-secondary-img" loading="lazy">
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- BUSINESS BENEFITS -->
  <section class="pe-section pe-section--cream">
    <div class="pe-container">
      <div>
        <span class="pe-eyebrow">Measurable Value</span>
        <h2 class="pe-h2">Business Benefits</h2>
      </div>
      <div class="pe-grid-4" style="margin-top:1.75rem;">
        <?php foreach ($pd['benefits'] as $benefit): ?>
        <div class="pe-benefit-card">
          <div class="pe-benefit-check">&#10003;</div>
          <p style="margin:0;font-size:0.9rem;line-height:1.55;font-weight:500;color:rgba(20,16,23,0.86);"><?php echo htmlspecialchars($benefit); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- RELATED PRODUCTS -->
  <?php if (!empty($pd['related']) && !empty($PD_ALL)): ?>
  <section class="pe-section pe-section--white">
    <div class="pe-container">
      <div class="pe-wf-header" style="margin-bottom:1.75rem;">
        <div>
          <span class="pe-eyebrow">Continue Exploring</span>
          <h2 class="pe-h2">Related DASA TECH Platforms</h2>
        </div>
        <a href="/products" style="font-size:0.85rem;font-weight:700;color:#B45309;text-decoration:none;">View All 17 Products &rarr;</a>
      </div>
      <div class="pe-grid-3">
        <?php foreach ($pd['related'] as $relId):
          if (empty($PD_ALL[$relId])) continue;
          $rel = $PD_ALL[$relId];
        ?>
        <a href="/products/<?php echo htmlspecialchars($rel['id']); ?>" class="pe-rel-card">
          <img src="<?php echo htmlspecialchars($rel['img']); ?>" alt="<?php echo htmlspecialchars($rel['name']); ?>" class="pe-rel-img" loading="lazy">
          <div class="pe-rel-body">
            <div style="display:flex;justify-content:space-between;gap:0.5rem;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#B45309;">
              <span><?php echo htmlspecialchars($rel['category']); ?></span>
              <span style="color:rgba(20,16,23,0.55);"><?php echo htmlspecialchars($rel['status']); ?></span>
            </div>
            <h3 class="pe-module-title" style="margin-top:0.5rem;"><?php echo htmlspecialchars($rel['name']); ?></h3>
            <p class="pe-module-desc" style="margin-bottom:0.85rem;"><?php echo htmlspecialchars($rel['hero_desc']); ?></p>
            <div style="margin-top:auto;font-size:0.78rem;font-weight:700;color:#B45309;">Explore Product &rarr;</div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- PRODUCT FAQS -->
  <?php if (!empty($pd['faqs'])): ?>
  <section class="pe-section pe-section--cream">
    <div class="pe-container">
      <div class="pe-faq-wrap">
        <div style="text-align:center;">
          <span class="pe-eyebrow">Common Questions</span>
          <h2 class="pe-h2"><?php echo htmlspecialchars($pd['name']); ?> FAQs</h2>
        </div>
        <div class="pe-faq-list">
          <?php foreach ($pd['faqs'] as $fIdx => $faq): ?>
          <details class="pe-faq-item" <?php echo $fIdx === 0 ? 'open' : ''; ?>>
            <summary>
              <span><?php echo htmlspecialchars($faq['q']); ?></span>
              <span class="pe-faq-plus">+</span>
            </summary>
            <p style="margin:0.75rem 0 0;font-size:0.9rem;line-height:1.6;color:rgba(20,16,23,0.78);"><?php echo htmlspecialchars($faq['a']); ?></p>
          </details>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- PRODUCT-IDENTIFIED ENQUIRY SECTION -->
  <section id="product-enquiry" class="pe-section pe-section--dark" style="border-bottom:none;">
    <div class="pe-container">
      <div class="pe-enquiry-grid">
        <div>
          <span class="pe-eyebrow">Schedule a Consultation</span>
          <h2 class="pe-h2" style="color:#FAF7F2;">Discuss <?php echo htmlspecialchars($pd['name']); ?> With Our Engineering Team</h2>
          <p style="margin:0.9rem 0 0;font-size:0.96rem;line-height:1.65;color:rgba(250,247,242,0.78);">
            Share your operational requirements, branch count, or integration needs. Our Erode engineering team will prepare a tailored walkthrough and implementation plan.
          </p>
          <div style="margin-top:1.5rem;display:flex;flex-direction:column;gap:0.75rem;">
            <a href="tel:+917639930148" class="pe-contact-link">
              <strong style="color:#FBBF24;">Call:</strong>
              <span>+91 76399 30148</span>
            </a>
            <a href="https://wa.me/917639930148?text=<?php echo rawurlencode('Hi DASA TECH, I would like a demo of ' . $pd['name']); ?>" target="_blank" rel="noopener noreferrer" class="pe-contact-link pe-contact-link--wa">
              <strong>WhatsApp:</strong>
              <span>Chat directly about <?php echo htmlspecialchars($pd['name']); ?></span>
            </a>
          </div>
        </div>

        <div>
          <form id="product-demo-form" class="pe-form-card">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken ?? ''); ?>">
            <input type="hidden" name="service" value="<?php echo htmlspecialchars($pd['name']); ?>">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off" class="pe-hidden" aria-hidden="true">

            <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:0.5rem;padding-bottom:0.85rem;margin-bottom:1.15rem;border-bottom:1px solid rgba(20,16,23,0.1);">
              <strong style="font-size:0.95rem;">Product Demo / Enquiry</strong>
              <span class="pe-pill-cat"><?php echo htmlspecialchars($pd['name']); ?></span>
            </div>

            <div class="pe-form-grid">
              <div>
                <label class="pe-label">Your Name *</label>
                <input type="text" name="name" required placeholder="Full name" class="pe-input">
              </div>
              <div>
                <label class="pe-label">Company / Organization</label>
                <input type="text" name="company" placeholder="Business or institution name" class="pe-input">
              </div>
              <div>
                <label class="pe-label">Phone / WhatsApp *</label>
                <input type="tel" name="phone" required placeholder="+91 ..." class="pe-input">
              </div>
              <div>
                <label class="pe-label">Email Address *</label>
                <input type="email" name="email" required placeholder="you@company.com" class="pe-input">
              </div>
            </div>

            <div style="margin-top:1rem;">
              <label class="pe-label">Requirements *</label>
              <textarea name="message" rows="3" required placeholder="Tell us about your current workflow, number of users/sites, or timeline..." class="pe-textarea"></textarea>
            </div>

            <label style="margin-top:0.9rem;display:flex;align-items:flex-start;gap:0.55rem;font-size:0.78rem;color:rgba(20,16,23,0.75);">
              <input type="checkbox" name="consent" required checked style="margin-top:0.15rem;">
              <span>I agree to be contacted by DASA TECH regarding <?php echo htmlspecialchars($pd['name']); ?>.</span>
            </label>

            <div id="product-form-status" class="pe-hidden" style="margin-top:0.9rem;padding:0.75rem;border-radius:0.65rem;font-size:0.8rem;font-weight:600;"></div>

            <button type="submit" id="product-form-submit" class="pe-btn-primary" style="width:100%;margin-top:1.15rem;">
              Request <?php echo htmlspecialchars($pd['name']); ?> Demo
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
(function () {
  var wfBtns = document.querySelectorAll('.pe-wf-btn');
  var wfPanels = document.querySelectorAll('.pe-wf-panel');
  wfBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = btn.getAttribute('data-wf-btn');
      wfBtns.forEach(function (b) {
        var active = b.getAttribute('data-wf-btn') === target;
        b.setAttribute('aria-selected', active ? 'true' : 'false');
        b.classList.toggle('is-active', active);
      });
      wfPanels.forEach(function (p) {
        p.classList.toggle('pe-hidden', p.getAttribute('data-wf-panel') !== target);
      });
    });
  });

  var form = document.getElementById('product-demo-form');
  var statusBox = document.getElementById('product-form-status');
  var submitBtn = document.getElementById('product-form-submit');
  if (form && statusBox && submitBtn) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = new FormData(form);
      var payload = {
        name: fd.get('name') || '',
        company: fd.get('company') || '',
        phone: fd.get('phone') || '',
        email: fd.get('email') || '',
        service: fd.get('service') || '',
        message: fd.get('message') || '',
        consent: !!fd.get('consent'),
        csrf_token: fd.get('csrf_token') || '',
        website_url: fd.get('website_url') || ''
      };
      submitBtn.disabled = true;
      var origText = submitBtn.textContent;
      submitBtn.textContent = 'Sending Request...';
      statusBox.className = 'pe-hidden';

      fetch('/api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (data && (data.success || data.ok)) {
          statusBox.className = '';
          statusBox.style.cssText = 'margin-top:0.9rem;padding:0.75rem;border-radius:0.65rem;font-size:0.8rem;font-weight:600;background:rgba(16,185,129,0.14);color:#065F46;border:1px solid rgba(16,185,129,0.3);';
          statusBox.textContent = data.message || 'Thank you! Your enquiry has been received by our engineering team.';
          form.reset();
        } else {
          statusBox.className = '';
          statusBox.style.cssText = 'margin-top:0.9rem;padding:0.75rem;border-radius:0.65rem;font-size:0.8rem;font-weight:600;background:rgba(225,29,72,0.12);color:#9F1239;border:1px solid rgba(225,29,72,0.3);';
          statusBox.textContent = (data && data.error) || 'Could not submit right now. Please call +91 76399 30148.';
        }
      })
      .catch(function () {
        statusBox.className = '';
        statusBox.style.cssText = 'margin-top:0.9rem;padding:0.75rem;border-radius:0.65rem;font-size:0.8rem;font-weight:600;background:rgba(225,29,72,0.12);color:#9F1239;border:1px solid rgba(225,29,72,0.3);';
        statusBox.textContent = 'Network error. Please call or WhatsApp +91 76399 30148.';
      })
      .finally(function () {
        submitBtn.disabled = false;
        submitBtn.textContent = origText;
      });
    });
  }
})();
</script>
