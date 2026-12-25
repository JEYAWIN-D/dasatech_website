<?php
/**
 * Layout 9: AI & Computer Vision Engineering — Edge Vision vs Private RAG Lab Layout
 */
render_service_breadcrumb($srv);
?>
<div data-service-layout="ai-vision-lab">
  <section class="relative bg-[#0B0910] text-white py-16 sm:py-24 overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
          <?= icon('cpu', 'w-3.5 h-3.5 text-amber-400') ?>
          <span>EDGE COMPUTER VISION &amp; PRIVATE RAG</span>
        </div>
        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-white tracking-tight leading-[1.08]"><?= htmlspecialchars($srv['title']) ?></h1>
        <p class="text-amber-300 text-lg sm:text-2xl font-display font-bold"><?= htmlspecialchars($srv['headline']) ?></p>
        <p class="text-slate-300 text-base sm:text-lg leading-relaxed"><?= htmlspecialchars($srv['intro']) ?></p>
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="#service-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-amber-500 text-[#120D16] font-display font-bold text-sm">
            <span>Discuss Your Project</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/10 border border-white/20 text-white font-mono font-bold text-sm">
            <?= icon('phone', 'w-4 h-4 text-amber-300') ?>
            <span>+91 76399 30148</span>
          </a>
        </div>
      </div>
      <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="rounded-2xl overflow-hidden border border-white/15 aspect-[4/3]">
          <img src="/assets/img/services/ai-vision.jpg" alt="Optical defect inspection camera rig" loading="eager" class="w-full h-full object-cover" />
        </div>
        <div class="rounded-2xl overflow-hidden border border-white/15 aspect-[4/3]">
          <img src="/assets/img/media/ai-computer-vision.jpg" alt="Edge AI computer vision inference" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>
  </section>

  <!-- Dual Track: Optical Vision vs Enterprise RAG -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="rounded-3xl bg-white border border-[#EFE6D8] p-7 space-y-3">
      <span class="font-mono text-xs font-bold text-amber-700">TRACK A — EDGE VISION</span>
      <h2 class="font-display font-black text-2xl text-[#141017]">Optical Defect Inspection</h2>
      <p class="text-sm text-slate-600 leading-relaxed">Local TensorRT/YOLOv8 inference on factory cameras with confidence thresholds and PLC/ERP quality event logging.</p>
    </div>
    <div class="rounded-3xl bg-white border border-[#EFE6D8] p-7 space-y-3">
      <span class="font-mono text-xs font-bold text-emerald-700">TRACK B — PRIVATE RAG</span>
      <h2 class="font-display font-black text-2xl text-[#141017]">Document &amp; SOP Assistants</h2>
      <p class="text-sm text-slate-600 leading-relaxed">Access-controlled retrieval over internal PDFs, manuals, and ERP records with source citations—never training public models on your data.</p>
    </div>
  </section>

  <?php include __DIR__ . '/../architecture-diagram.php'; ?>
  <?php include __DIR__ . '/../deliverables-grid.php'; ?>
  <?php render_service_tail($srv, $SERVICES_CATALOG); ?>
</div>
