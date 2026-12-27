<?php
/**
 * Shared Footer Band for Product Detail Experiences:
 * Related Products + Product FAQs + Product-Identified Enquiry Form + Interactive JS.
 */
?>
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

  // Interactive Scene / Switch Pills inside mockups & layouts
  document.querySelectorAll('[data-scene-group]').forEach(function (group) {
    var btns = group.querySelectorAll('[data-scene-btn]');
    var panels = group.querySelectorAll('[data-scene-panel]');
    btns.forEach(function (b) {
      b.addEventListener('click', function () {
        var key = b.getAttribute('data-scene-btn');
        btns.forEach(function (x) { x.classList.toggle('is-active', x.getAttribute('data-scene-btn') === key); });
        panels.forEach(function (p) { p.classList.toggle('pe-hidden', p.getAttribute('data-scene-panel') !== key); });
      });
    });
  });

  // Interactive Hardware Toggle Buttons inside SmartHome / Hotel mockups
  document.querySelectorAll('.pm-switch-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      btn.classList.toggle('is-on');
      var stateEl = btn.querySelector('.pm-switch-state');
      if (stateEl) {
        var isOn = btn.classList.contains('is-on');
        stateEl.textContent = isOn ? 'ON' : 'OFF';
        stateEl.className = 'pm-switch-state pm-tag ' + (isOn ? 'pm-tag--green' : 'pm-tag--rose');
      }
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
