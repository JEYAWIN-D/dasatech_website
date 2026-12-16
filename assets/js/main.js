/**
 * DASA TECH — Unified Vanilla JS Interactivity
 * Powers navbar, scroll progress, mobile drawer, interactive tabs,
 * FinOps simulators, solution estimator, PHP contact form, and DASA AI Chatbot.
 */
(function () {
  'use strict';

  // 1. Scroll Progress Bar, Navbar Scrolled State & Back-to-Top
  const progressBar = document.getElementById('scroll-progress-bar');
  const navbar = document.getElementById('main-navbar');
  const scrollTopBtn = document.getElementById('scroll-to-top-btn');

  function onScroll() {
    const scrollY = window.scrollY || window.pageYOffset;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    if (progressBar && docHeight > 0) {
      const ratio = Math.min(1, Math.max(0, scrollY / docHeight));
      progressBar.style.transform = `scaleX(${ratio})`;
    }
    if (navbar) {
      if (scrollY > 20) {
        navbar.classList.add('py-2.5', 'sm:py-3.5', 'border-amber-500/15', 'shadow-[0_12px_36px_rgba(0,0,0,0.55)]');
        navbar.classList.remove('py-3', 'sm:py-5', 'border-white/10');
      } else {
        navbar.classList.remove('py-2.5', 'sm:py-3.5', 'border-amber-500/15', 'shadow-[0_12px_36px_rgba(0,0,0,0.55)]');
        navbar.classList.add('py-3', 'sm:py-5', 'border-white/10');
      }
    }
    if (scrollTopBtn) {
      if (scrollY > 400) {
        scrollTopBtn.classList.remove('hidden');
        scrollTopBtn.classList.add('flex');
      } else {
        scrollTopBtn.classList.add('hidden');
        scrollTopBtn.classList.remove('flex');
      }
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (scrollTopBtn) {
    scrollTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // 2. Mobile Drawer Menu
  const menuToggle = document.getElementById('mobile-menu-toggle');
  const mobileDrawer = document.getElementById('mobile-drawer');
  const iconOpen = document.getElementById('mobile-menu-icon-open');
  const iconClose = document.getElementById('mobile-menu-icon-close');

  if (menuToggle && mobileDrawer) {
    menuToggle.addEventListener('click', () => {
      const isHidden = mobileDrawer.classList.contains('hidden');
      mobileDrawer.classList.toggle('hidden', !isHidden);
      mobileDrawer.classList.toggle('flex', isHidden);
      if (iconOpen) iconOpen.classList.toggle('hidden', isHidden);
      if (iconClose) iconClose.classList.toggle('hidden', !isHidden);
      menuToggle.setAttribute('aria-expanded', String(isHidden));
    });
  }

  // 3. Capabilities Scroll Story (Homepage)
  document.querySelectorAll('[data-capabilities-story]').forEach((section) => {
    const items = section.querySelectorAll('[data-cap-item]');
    const stages = section.querySelectorAll('[data-cap-stage]');

    function activateCap(idx) {
      items.forEach((item, i) => {
        const active = String(i) === String(idx);
        item.classList.toggle('bg-[#FDF8EE]', active);
        item.classList.toggle('border-amber-300', active);
        item.classList.toggle('shadow-sm', active);
        item.classList.toggle('bg-white', !active);
        item.classList.toggle('border-transparent', !active);
        const ind = item.querySelector('[data-cap-indicator]');
        if (ind) ind.classList.toggle('hidden', !active);
        const mob = item.querySelector('[data-cap-mobile]');
        if (mob) mob.classList.toggle('hidden', !active);
      });
      stages.forEach((st, i) => {
        const active = String(i) === String(idx);
        st.classList.toggle('flex', active);
        st.classList.toggle('hidden', !active);
      });
    }

    items.forEach((item) => {
      const idx = item.getAttribute('data-cap-item');
      item.addEventListener('mouseenter', () => activateCap(idx));
      item.addEventListener('click', () => activateCap(idx));
    });
  });

  // 4. Customers Showcase Tabs
  document.querySelectorAll('[data-customers-showcase]').forEach((section) => {
    const tabs = section.querySelectorAll('[data-customer-tab]');
    const panels = section.querySelectorAll('[data-customer-panel]');

    tabs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-customer-tab');
        tabs.forEach((t) => {
          const active = t === btn;
          t.classList.toggle('bg-white', active);
          t.classList.toggle('border-amber-400', active);
          t.classList.toggle('shadow-lg', active);
          t.classList.toggle('ring-2', active);
          t.classList.toggle('ring-amber-400/20', active);
          t.classList.toggle('bg-white/70', !active);
          t.classList.toggle('border-[#EFE6D8]', !active);
        });
        panels.forEach((p) => {
          const active = p.getAttribute('data-customer-panel') === target;
          p.classList.toggle('grid', active);
          p.classList.toggle('hidden', !active);
        });
      });
    });
  });

  // 5. Products Page Category Filters
  const productFilterBtns = document.querySelectorAll('[data-product-filter]');
  const productCards = document.querySelectorAll('[data-product-card]');
  const productsCountLabel = document.getElementById('products-count-label');

  if (productFilterBtns.length && productCards.length) {
    productFilterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.getAttribute('data-product-filter');
        productFilterBtns.forEach((b) => {
          const active = b === btn;
          b.className = active
            ? 'px-5 py-2.5 rounded-2xl text-xs font-mono font-bold tracking-wide transition-all duration-300 shrink-0 cursor-pointer bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white shadow-md shadow-amber-500/30'
            : 'px-5 py-2.5 rounded-2xl text-xs font-mono font-bold tracking-wide transition-all duration-300 shrink-0 cursor-pointer text-[#64748B] hover:text-[#141017] bg-white border border-[#EFE6D8] hover:border-amber-300 hover:bg-[#FAF7F2]';
        });
        let count = 0;
        productCards.forEach((card) => {
          const grp = card.getAttribute('data-category-group');
          const show = filter === 'all' || grp === filter;
          card.classList.toggle('hidden', !show);
          if (show) count++;
        });
        if (productsCountLabel) {
          productsCountLabel.textContent = `Showing ${count} Platforms`;
        }
      });
    });
  }

  // 6. Blog Search & Category Filter
  const blogSearch = document.getElementById('blog-search-input');
  const blogFilterBtns = document.querySelectorAll('[data-blog-filter]');
  const blogCards = document.querySelectorAll('[data-blog-card]');
  let activeBlogCat = 'All Topics';

  function filterBlogs() {
    const q = (blogSearch ? blogSearch.value : '').trim().toLowerCase();
    blogCards.forEach((card) => {
      const cat = card.getAttribute('data-category');
      const text = card.getAttribute('data-search') || '';
      const matchCat = activeBlogCat === 'All Topics' || cat === activeBlogCat;
      const matchSearch = !q || text.includes(q);
      card.classList.toggle('hidden', !(matchCat && matchSearch));
    });
  }
  if (blogSearch) {
    blogSearch.addEventListener('input', filterBlogs);
  }
  if (blogFilterBtns.length) {
    blogFilterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        activeBlogCat = btn.getAttribute('data-blog-filter');
        blogFilterBtns.forEach((b) => {
          const active = b === btn;
          b.className = active
            ? 'px-4 py-2 rounded-full text-xs font-mono font-bold transition-all cursor-pointer bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white shadow-md'
            : 'px-4 py-2 rounded-full text-xs font-mono font-bold transition-all cursor-pointer bg-white/95 border border-[#CBD5E1] text-[#0F172A] hover:border-amber-400';
        });
        filterBlogs();
      });
    });
  }

  // 6b. Blog 3D Scroll View / Clean Reader View + Center Focal Snap
  const blogRoot = document.getElementById('blog-page-root');
  const blogToggleBtn = document.getElementById('blog-view-toggle');
  const blogToggleKnob = document.getElementById('blog-toggle-knob');
  const blogLabel3d = document.getElementById('blog-toggle-label-3d');
  const blogLabelClean = document.getElementById('blog-toggle-label-clean');
  const blog3dCards = document.querySelectorAll('[data-blog-3d-card]');

  if (blogRoot && blog3dCards.length) {
    let is3dMode = localStorage.getItem('dasa_blog_view') !== 'clean';
    let rafPending = false;

    function syncToggleUI() {
      const mobile = window.innerWidth < 768;
      blogRoot.classList.toggle('blog-clean-mode', !is3dMode || mobile);

      if (blogToggleBtn) {
        blogToggleBtn.setAttribute('aria-checked', String(is3dMode));
        blogToggleBtn.classList.toggle('bg-amber-500', is3dMode);
        blogToggleBtn.classList.toggle('bg-slate-400', !is3dMode);
      }
      if (blogToggleKnob) {
        blogToggleKnob.style.transform = is3dMode ? 'translateX(0px)' : 'translateX(24px)';
      }
      if (blogLabel3d && blogLabelClean) {
        blogLabel3d.className = is3dMode
          ? 'text-xs font-mono font-bold px-2.5 py-1 rounded-xl bg-[#0F172A] text-[#F8FAFC] transition-colors'
          : 'text-xs font-mono font-bold px-2.5 py-1 rounded-xl text-[#475569] transition-colors';
        blogLabelClean.className = !is3dMode
          ? 'text-xs font-mono font-bold px-2.5 py-1 rounded-xl bg-[#0F172A] text-[#F8FAFC] transition-colors'
          : 'text-xs font-mono font-bold px-2.5 py-1 rounded-xl text-[#475569] transition-colors';
      }
    }

    function updateBlog3dTransforms() {
      rafPending = false;
      const mobile = window.innerWidth < 768;
      if (!is3dMode || mobile) {
        blog3dCards.forEach((card) => {
          card.classList.add('is-focal');
          card.style.transform = 'none';
        });
        return;
      }

      const vh = window.innerHeight || 900;
      const centerY = vh * 0.5;
      const focalBand = vh * 0.24;

      blog3dCards.forEach((card) => {
        if (card.classList.contains('hidden')) return;
        const rect = card.getBoundingClientRect();
        const cardCenter = rect.top + rect.height * 0.5;
        const offset = cardCenter - centerY;

        // Inside center viewport focal zone -> snap 100% flat & razor-sharp (0deg, no scale)
        if (Math.abs(offset) <= focalBand) {
          card.classList.add('is-focal');
          card.style.transform = 'perspective(1400px) rotateX(0deg) rotateY(0deg) translate3d(0, 0, 0)';
        } else {
          card.classList.remove('is-focal');
          const norm = Math.max(-1, Math.min(1, offset / (vh * 0.65)));
          const rotX = (-norm * 5.5).toFixed(2);
          card.style.transform = `perspective(1400px) rotateX(${rotX}deg) rotateY(0deg)`;
        }
      });
    }

    function schedule3dUpdate() {
      if (!rafPending) {
        rafPending = true;
        requestAnimationFrame(updateBlog3dTransforms);
      }
    }

    if (blogToggleBtn) {
      blogToggleBtn.addEventListener('click', () => {
        is3dMode = !is3dMode;
        localStorage.setItem('dasa_blog_view', is3dMode ? '3d' : 'clean');
        syncToggleUI();
        schedule3dUpdate();
      });
    }

    window.addEventListener('scroll', schedule3dUpdate, { passive: true });
    window.addEventListener('resize', () => {
      syncToggleUI();
      schedule3dUpdate();
    }, { passive: true });

    syncToggleUI();
    updateBlog3dTransforms();
  }

  // 7. Generic Tabs Container (DASA EXPENCES Modules)
  document.querySelectorAll('[data-tabs-container]').forEach((container) => {
    const btns = container.querySelectorAll('[data-tab-btn]');
    const panels = container.querySelectorAll('[data-tab-panel]');
    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-tab-btn');
        btns.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('bg-[#120D16]', active);
          b.classList.toggle('text-amber-300', active);
          b.classList.toggle('border-amber-500/50', active);
          b.classList.toggle('shadow-md', active);
          b.classList.toggle('bg-white', !active);
          b.classList.toggle('text-[#475569]', !active);
          b.classList.toggle('border-[#EFE6D8]', !active);
        });
        panels.forEach((p) => {
          const active = p.getAttribute('data-tab-panel') === target;
          p.classList.toggle('grid', active);
          p.classList.toggle('hidden', !active);
        });
      });
    });
  });

  // 8. DASA EXPENCES Split Payment Simulator
  const splitSim = document.getElementById('split-sim');
  if (splitSim) {
    let inv = 50000;
    let cash = 15000;
    let upi = 20000;
    let bank = 15000;

    const slider = document.getElementById('split-invoice-slider');
    const invLabel = document.getElementById('split-invoice-label');
    const cashEl = document.getElementById('split-cash-val');
    const upiEl = document.getElementById('split-upi-val');
    const bankEl = document.getElementById('split-bank-val');
    const badge = document.getElementById('split-badge');
    const statusBox = document.getElementById('split-status-box');
    const statusTitle = document.getElementById('split-status-title');

    function renderSplit() {
      const total = cash + upi + bank;
      const diff = inv - total;
      const balanced = diff === 0;
      if (invLabel) invLabel.textContent = '₹' + inv.toLocaleString('en-IN');
      if (cashEl) cashEl.textContent = '₹' + cash.toLocaleString('en-IN');
      if (upiEl) upiEl.textContent = '₹' + upi.toLocaleString('en-IN');
      if (bankEl) bankEl.textContent = '₹' + bank.toLocaleString('en-IN');
      if (badge) {
        badge.textContent = balanced ? 'BALANCED' : `DIFF: ₹${diff.toLocaleString('en-IN')}`;
        badge.className = balanced
          ? 'px-3 py-1 rounded-full text-xs font-mono font-bold border bg-emerald-950/60 text-emerald-400 border-emerald-500/40'
          : 'px-3 py-1 rounded-full text-xs font-mono font-bold border bg-rose-950/60 text-rose-400 border-rose-500/40';
      }
      if (statusBox && statusTitle) {
        statusBox.className = balanced
          ? 'p-4 rounded-2xl border text-center font-mono text-xs bg-emerald-950/40 border-emerald-500/40 text-emerald-300'
          : 'p-4 rounded-2xl border text-center font-mono text-xs bg-rose-950/40 border-rose-500/40 text-rose-300';
        statusTitle.textContent = balanced
          ? '✓ Single Clean Receipt Issued (No Double Counting)'
          : `⚠ Mismatch: Split totals ₹${total.toLocaleString('en-IN')} vs ₹${inv.toLocaleString('en-IN')}`;
      }
    }

    if (slider) {
      slider.addEventListener('input', (e) => {
        inv = Number(e.target.value);
        cash = Math.round(inv * 0.3);
        upi = Math.round(inv * 0.4);
        bank = inv - cash - upi;
        renderSplit();
      });
    }

    splitSim.querySelectorAll('[data-split-adj]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const [field, deltaStr] = btn.getAttribute('data-split-adj').split(':');
        const delta = Number(deltaStr);
        if (field === 'cash') cash = Math.max(0, cash + delta);
        if (field === 'upi') upi = Math.max(0, upi + delta);
        if (field === 'bank') bank = Math.max(0, bank + delta);
        renderSplit();
      });
    });
  }

  // 9. DASA EXPENCES 6-Point Handover Gate Simulator
  const handoverSim = document.getElementById('handover-sim');
  if (handoverSim) {
    const gateBtns = handoverSim.querySelectorAll('[data-gate-check]');
    const gateBadge = document.getElementById('gate-badge');
    const gateStatusBox = document.getElementById('gate-status-box');

    function renderGate() {
      let allOk = true;
      gateBtns.forEach((b) => {
        if (b.getAttribute('data-checked') !== '1') allOk = false;
      });
      if (gateBadge) {
        gateBadge.textContent = allOk ? 'GATE OPEN' : 'RELEASE BLOCKED';
        gateBadge.className = allOk
          ? 'px-3 py-1 rounded-full text-xs font-mono font-bold border bg-emerald-950/60 text-emerald-400 border-emerald-500/40'
          : 'px-3 py-1 rounded-full text-xs font-mono font-bold border bg-amber-950/60 text-amber-400 border-amber-500/40';
      }
      if (gateStatusBox) {
        gateStatusBox.className = allOk
          ? 'p-4 rounded-2xl border text-center font-mono text-xs bg-emerald-950/60 border-emerald-400 text-emerald-300 font-bold text-sm'
          : 'p-4 rounded-2xl border text-center font-mono text-xs bg-amber-950/40 border-amber-500/40 text-amber-300 font-bold text-sm';
        gateStatusBox.textContent = allOk
          ? 'GATE UNLOCKED: Authorized to Release Deliverables & Handover Certificate'
          : 'GATE LOCKED: Deliverable release blocked until all 6 criteria clear';
      }
    }

    gateBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const checked = btn.getAttribute('data-checked') === '1';
        const next = !checked;
        btn.setAttribute('data-checked', next ? '1' : '0');
        btn.className = next
          ? 'w-full p-3 rounded-xl border text-left transition-all flex items-center justify-between cursor-pointer bg-emerald-950/30 border-emerald-500/40 text-emerald-200'
          : 'w-full p-3 rounded-xl border text-left transition-all flex items-center justify-between cursor-pointer bg-black/40 border-white/10 text-slate-400 hover:border-white/30';
        const box = btn.querySelector('span:last-child');
        if (box) {
          box.textContent = next ? '✓' : '';
          box.className = next
            ? 'w-5 h-5 rounded-md border flex items-center justify-center bg-emerald-500 border-emerald-400 text-black font-bold'
            : 'w-5 h-5 rounded-md border flex items-center justify-center border-white/20';
        }
        renderGate();
      });
    });
  }

  // 10. Contact Solution Estimator
  const estimator = document.querySelector('[data-solution-estimator]');
  if (estimator) {
    const cards = estimator.querySelectorAll('[data-estimator-card]');
    const countLabel = document.getElementById('estimator-count');
    const selected = new Set();

    cards.forEach((card) => {
      card.addEventListener('click', () => {
        const title = card.getAttribute('data-estimator-card');
        const check = card.querySelector('[data-card-check]');
        if (selected.has(title)) {
          selected.delete(title);
          card.classList.remove('border-amber-400', 'ring-2', 'ring-amber-500/40', '-translate-y-1');
          card.classList.add('border-white/10');
          if (check) {
            check.classList.add('hidden');
            check.classList.remove('flex');
          }
        } else {
          selected.add(title);
          card.classList.add('border-amber-400', 'ring-2', 'ring-amber-500/40', '-translate-y-1');
          card.classList.remove('border-white/10');
          if (check) {
            check.classList.remove('hidden');
            check.classList.add('flex');
          }
        }
        if (countLabel) countLabel.textContent = `${selected.size} Selected`;
        const msgBox = document.querySelector('#cta-contact-form textarea[name="message"]');
        if (msgBox && selected.size > 0) {
          const prefix = 'Interested Solutions: ' + Array.from(selected).join(', ') + '\n\n';
          const current = msgBox.value.replace(/^Interested Solutions:.*\n\n/, '');
          msgBox.value = prefix + current;
        }
      });
    });
  }

  // 11. PHP-Backed Contact Form Submission
  const ctaForm = document.getElementById('cta-contact-form');
  if (ctaForm) {
    const sentBox = document.getElementById('cta-status-sent');
    const errBox = document.getElementById('cta-status-error');
    const refSpan = document.getElementById('cta-ref-code');
    const errMsg = document.getElementById('cta-error-msg');
    const submitBtn = document.getElementById('cta-submit-btn');

    ctaForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (sentBox) sentBox.classList.add('hidden');
      if (errBox) errBox.classList.add('hidden');
      if (submitBtn) submitBtn.disabled = true;

      const formData = new FormData(ctaForm);
      const payload = Object.fromEntries(formData.entries());

      try {
        const res = await fetch('/api/contact.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify(payload),
        });
        const json = await res.json().catch(() => ({}));
        if (res.ok && json.success) {
          if (refSpan) refSpan.textContent = json.refCode || 'DASA-REF';
          if (sentBox) sentBox.classList.remove('hidden');
          ctaForm.reset();
        } else {
          throw new Error(json.message || 'Unable to process request.');
        }
      } catch (err) {
        if (errMsg) errMsg.textContent = err.message || 'Please connect directly via Signal: @dasatech.99.';
        if (errBox) errBox.classList.remove('hidden');
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }

  // 12. DASA AI Assistant Chatbot
  const chatToggle = document.getElementById('dasa-chat-toggle');
  const chatClose = document.getElementById('dasa-chat-close');
  const chatWin = document.getElementById('dasa-chat-window');
  const chatForm = document.getElementById('dasa-chat-form');
  const chatInput = document.getElementById('dasa-chat-input');
  const chatMessages = document.getElementById('dasa-chat-messages');

  function appendChatMsg(html, isUser) {
    if (!chatMessages) return;
    const div = document.createElement('div');
    div.className = isUser
      ? 'p-3 rounded-2xl bg-gradient-to-r from-amber-500/25 to-orange-600/25 border border-amber-500/40 text-white ml-8'
      : 'p-3.5 rounded-2xl bg-[#17121F] border border-amber-500/20 text-slate-200 mr-4 space-y-1.5';
    div.innerHTML = html;
    chatMessages.appendChild(div);
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  function replyToQuery(q) {
    const low = q.toLowerCase();
    if (/expense|split|quotation|handover/.test(low)) {
      return '<div class="font-mono text-[10px] font-bold text-amber-400">DASA EXPENCES SAAS</div><p><strong>DASA EXPENCES</strong> manages quotations, advance split payments (Cash + UPI + Bank), custom % milestone billing, and a 6-point handover verification gate.</p><a href="https://expense.dasatech.in" target="_blank" class="inline-block text-amber-300 underline font-bold mt-1">Launch expense.dasatech.in ↗</a>';
    }
    if (/pharmacy|medflow|pharma/.test(low)) {
      return '<div class="font-mono text-[10px] font-bold text-emerald-400">PHARMAPULSE ERP</div><p>Our multi-branch Pharmacy ERP handles sub-second POS billing, FEFO expiry alerts, Schedule H1 registers, and cold-chain telemetry.</p><a href="https://pharmacy.dasatech.in/" target="_blank" class="inline-block text-emerald-300 underline font-bold mt-1">Launch pharmacy.dasatech.in ↗</a>';
    }
    if (/erp|school|factory|warehouse|textile/.test(low)) {
      return '<div class="font-mono text-[10px] font-bold text-amber-400">CUSTOM ENTERPRISE ERPS</div><p>We engineer modular ERPs for Textiles (Loom IoT + NFC), Schools (EduCore), Warehouses (WMS), and Finance with zero per-seat fees.</p><a href="/products" class="inline-block text-amber-300 underline font-bold mt-1">Explore All Products →</a>';
    }
    if (/contact|signal|phone|call|price|quote/.test(low)) {
      return '<div class="font-mono text-[10px] font-bold text-amber-400">DIRECT CHANNELS</div><p>Connect with our engineering team on <strong>Signal: @dasatech.99</strong>, call <strong>+91 76399 30148</strong>, or submit your brief on our <a href="/contact" class="text-amber-300 underline">Consultation Portal</a>.</p>';
    }
    return '<div class="font-mono text-[10px] font-bold text-amber-400">DASA TECH</div><p>We build Custom ERPs, <strong>DASA EXPENCES</strong>, AI Computer Vision, and Industrial IoT systems from Erode, Tamil Nadu. Visit <a href="/products" class="text-amber-300 underline">Products</a> or <a href="/contact" class="text-amber-300 underline">Contact Us</a>.</p>';
  }

  if (chatToggle && chatWin) {
    chatToggle.addEventListener('click', () => {
      const hidden = chatWin.classList.contains('hidden');
      chatWin.classList.toggle('hidden', !hidden);
      chatWin.classList.toggle('flex', hidden);
    });
  }
  if (chatClose && chatWin) {
    chatClose.addEventListener('click', () => {
      chatWin.classList.add('hidden');
      chatWin.classList.remove('flex');
    });
  }
  if (chatForm && chatInput) {
    chatForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const val = chatInput.value.trim();
      if (!val) return;
      appendChatMsg(val.replace(/</g, '&lt;'), true);
      chatInput.value = '';
      setTimeout(() => appendChatMsg(replyToQuery(val), false), 220);
    });
  }
  document.querySelectorAll('[data-chat-prompt]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const p = btn.getAttribute('data-chat-prompt');
      appendChatMsg(p, true);
      setTimeout(() => appendChatMsg(replyToQuery(p), false), 220);
    });
  });
})();
