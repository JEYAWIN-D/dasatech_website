/**
 * DASA TECH — Hybrid Crawlable 3D Scroll Stage & Interactive 3D Tech Node Canvas
 * Respects prefers-reduced-motion and falls back to 2.5D on mobile for Core Web Vitals.
 */
(function () {
  'use strict';

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isDesktop = () => window.innerWidth >= 1024;

  // 1. Z-Axis 3D Scroll Stage
  const cards = Array.from(document.querySelectorAll('[data-3d-card]'));
  const scrollPctEl = document.getElementById('hud-scroll-pct');
  let ticking = false;

  function update3DCards() {
    ticking = false;
    const vh = window.innerHeight || 800;
    const scrollY = window.scrollY || window.pageYOffset;
    const maxScroll = Math.max(1, document.documentElement.scrollHeight - vh);
    if (scrollPctEl) {
      scrollPctEl.textContent = Math.min(100, Math.round((scrollY / maxScroll) * 100)) + '%';
    }

    if (prefersReduced || !isDesktop()) {
      cards.forEach((c) => {
        c.style.transform = '';
        c.style.opacity = '';
      });
      return;
    }

    cards.forEach((card, idx) => {
      if (card.classList.contains('hidden')) return;
      const rect = card.getBoundingClientRect();
      const center = rect.top + rect.height / 2;
      const norm = (center - vh * 0.5) / (vh * 0.65); // -1 (above) .. 0 (center) .. +1 (below)
      const clamped = Math.max(-1.2, Math.min(1.2, norm));
      const z = -Math.abs(clamped) * 110;
      const rotX = clamped * 6.5;
      const rotY = (idx % 2 === 0 ? 1 : -1) * clamped * 2.5;
      const opacity = Math.max(0.55, 1 - Math.abs(clamped) * 0.35);

      card.style.transform = `perspective(1400px) translateZ(${z.toFixed(1)}px) rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg)`;
      card.style.opacity = opacity.toFixed(2);
    });
  }

  function request3DUpdate() {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(update3DCards);
    }
  }

  if (cards.length) {
    window.addEventListener('scroll', request3DUpdate, { passive: true });
    window.addEventListener('resize', request3DUpdate, { passive: true });
    update3DCards();
  }

  // 2. Category Filter & Search for 3D Blog Hub
  const stage = document.getElementById('blog-3d-stage');
  const searchInput = document.getElementById('blog-search-input');
  const filterBtns = document.querySelectorAll('[data-blog-filter]');
  const countEl = document.getElementById('hud-article-count');
  const nodeLabel = document.getElementById('tech-node-label');
  let currentCat = 'All';
  let activeAccent = '#2563EB';

  const CATEGORY_ACCENTS = {
    'All': { color: '#2563EB', label: 'ERP + IOT + AI MESH' },
    'Industrial IoT & ERP': { color: '#10B981', label: 'RFID + EDGE IOT TELEMETRY' },
    'AI & Voice Automation': { color: '#38BDF8', label: 'MULTILINGUAL ASR + LLM' },
    'Smart Infrastructure': { color: '#F59E0B', label: 'ZIGBEE + SLAB SHIFTING' },
    'FinOps & SaaS': { color: '#6366F1', label: 'QUOTE-TO-CASH LEDGER' },
  };

  function applyBlogFilters() {
    const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    let visible = 0;
    cards.forEach((card) => {
      const cat = card.getAttribute('data-category');
      const text = card.getAttribute('data-search') || '';
      const matchCat = currentCat === 'All' || cat === currentCat;
      const matchQ = !q || text.includes(q);
      const show = matchCat && matchQ;
      card.classList.toggle('hidden', !show);
      if (show) visible++;
    });
    if (countEl) countEl.textContent = String(visible);
    request3DUpdate();
  }

  if (stage) {
    if (searchInput) searchInput.addEventListener('input', applyBlogFilters);
    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        currentCat = btn.getAttribute('data-blog-filter') || 'All';
        filterBtns.forEach((b) => {
          const active = b === btn;
          b.className = active
            ? 'px-4 py-1.5 rounded-full text-xs font-mono font-bold transition-all shrink-0 cursor-pointer bg-[#2563EB] text-white shadow-lg shadow-blue-600/30'
            : 'px-4 py-1.5 rounded-full text-xs font-mono font-bold transition-all shrink-0 cursor-pointer bg-white/[0.05] border border-white/10 text-slate-300 hover:text-white hover:border-[#2563EB]/60';
        });
        const meta = CATEGORY_ACCENTS[currentCat] || CATEGORY_ACCENTS['All'];
        activeAccent = meta.color;
        if (nodeLabel) nodeLabel.textContent = meta.label;
        applyBlogFilters();
      });
    });
  }

  // 3. Lightweight Interactive 3D Tech Node Canvas
  const canvas = document.getElementById('tech-node-3d');
  if (canvas && !prefersReduced) {
    const ctx = canvas.getContext('2d');
    let w = 0, h = 0;
    let rotY = 0.4, rotX = 0.3;
    let dragging = false, lastX = 0, lastY = 0;

    // Generate 3D vertices on a geodesic-like sphere + inner core
    const nodes = [];
    const count = 22;
    const golden = Math.PI * (3 - Math.sqrt(5));
    for (let i = 0; i < count; i++) {
      const y = 1 - (i / (count - 1)) * 2;
      const r = Math.sqrt(Math.max(0, 1 - y * y));
      const theta = golden * i;
      nodes.push({ x: Math.cos(theta) * r, y, z: Math.sin(theta) * r });
    }

    function resize() {
      const rect = canvas.parentElement.getBoundingClientRect();
      w = canvas.width = rect.width * (window.devicePixelRatio || 1);
      h = canvas.height = rect.height * (window.devicePixelRatio || 1);
      ctx.setTransform(window.devicePixelRatio || 1, 0, 0, window.devicePixelRatio || 1, 0, 0);
    }
    resize();
    window.addEventListener('resize', resize);

    canvas.addEventListener('pointerdown', (e) => { dragging = true; lastX = e.clientX; lastY = e.clientY; });
    window.addEventListener('pointerup', () => { dragging = false; });
    window.addEventListener('pointermove', (e) => {
      if (!dragging) return;
      rotY += (e.clientX - lastX) * 0.008;
      rotX += (e.clientY - lastY) * 0.008;
      lastX = e.clientX;
      lastY = e.clientY;
    });

    function project(p, cw, ch) {
      const cosY = Math.cos(rotY), sinY = Math.sin(rotY);
      const cosX = Math.cos(rotX), sinX = Math.sin(rotX);
      const x1 = p.x * cosY - p.z * sinY;
      const z1 = p.z * cosY + p.x * sinY;
      const y2 = p.y * cosX - z1 * sinX;
      const z2 = z1 * cosX + p.y * sinX;
      const scale = Math.min(cw, ch) * 0.34 / (2.4 - z2 * 0.6);
      return { x: cw / 2 + x1 * scale, y: ch / 2 + y2 * scale, z: z2 };
    }

    function frame() {
      const cw = canvas.clientWidth;
      const ch = canvas.clientHeight;
      ctx.clearRect(0, 0, cw, ch);
      if (!dragging) {
        rotY += 0.0045;
        rotX += 0.0015;
      }

      const proj = nodes.map((n) => project(n, cw, ch));

      // Draw edges
      ctx.lineWidth = 1;
      for (let i = 0; i < proj.length; i++) {
        for (let j = i + 1; j < proj.length; j++) {
          const dx = nodes[i].x - nodes[j].x;
          const dy = nodes[i].y - nodes[j].y;
          const dz = nodes[i].z - nodes[j].z;
          const dist = Math.sqrt(dx * dx + dy * dy + dz * dz);
          if (dist < 1.05) {
            ctx.strokeStyle = activeAccent + '44';
            ctx.beginPath();
            ctx.moveTo(proj[i].x, proj[i].y);
            ctx.lineTo(proj[j].x, proj[j].y);
            ctx.stroke();
          }
        }
      }

      // Draw glowing telemetry nodes
      proj.forEach((p, idx) => {
        const radius = Math.max(2, (p.z + 1.5) * 2.2);
        ctx.fillStyle = idx % 4 === 0 ? '#10B981' : activeAccent;
        ctx.beginPath();
        ctx.arc(p.x, p.y, radius, 0, Math.PI * 2);
        ctx.fill();
      });

      window.requestAnimationFrame(frame);
    }
    window.requestAnimationFrame(frame);
  }

  // 4. FAQ Accordion on Blog Detail
  document.querySelectorAll('[data-faq-accordion]').forEach((acc) => {
    const btns = acc.querySelectorAll('[data-faq-btn]');
    const panels = acc.querySelectorAll('[data-faq-panel]');
    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const idx = btn.getAttribute('data-faq-btn');
        const targetPanel = acc.querySelector(`[data-faq-panel="${idx}"]`);
        const isOpen = targetPanel && !targetPanel.classList.contains('hidden');
        panels.forEach((p) => p.classList.add('hidden'));
        btns.forEach((b) => {
          const sym = b.querySelector('span:last-child');
          if (sym) sym.textContent = '+';
        });
        if (!isOpen && targetPanel) {
          targetPanel.classList.remove('hidden');
          const sym = btn.querySelector('span:last-child');
          if (sym) sym.textContent = '−';
        }
      });
    });
  });
})();
