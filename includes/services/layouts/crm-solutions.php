<?php
/**
 * Layout 10: CRM & Sales Pipeline Automation — Kanban Funnel & Quote-to-ERP Layout
 */
render_service_breadcrumb($srv);
?>
<div data-service-layout="crm-kanban">
  <section class="bg-[#FAF7F2] py-14 sm:py-20 border-b border-[#EFE6D8]">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-[#E5DCCD] text-amber-800 text-xs font-mono font-bold uppercase tracking-wider">
          <?= icon('users', 'w-3.5 h-3.5 text-amber-600') ?>
          <span>KANBAN PIPELINE &amp; QUOTATION CRM</span>
        </div>
        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-[#141017] tracking-tight leading-[1.08]"><?= htmlspecialchars($srv['title']) ?></h1>
        <p class="text-amber-700 text-lg sm:text-2xl font-display font-bold"><?= htmlspecialchars($srv['headline']) ?></p>
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed"><?= htmlspecialchars($srv['intro']) ?></p>
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="#service-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#141017] text-white font-display font-bold text-sm">
            <span>Discuss Your Project</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white border border-[#E5DCCD] text-[#141017] font-mono font-bold text-sm">
            <?= icon('phone', 'w-4 h-4 text-amber-700') ?>
            <span>+91 76399 30148</span>
          </a>
        </div>
      </div>
      <div class="lg:col-span-6 space-y-4">
        <div class="rounded-3xl overflow-hidden border border-[#EFE6D8] shadow-xl aspect-[4/3]">
          <img src="/assets/img/services/crm-automation.jpg" alt="<?= htmlspecialchars($srv['img_alt']) ?>" loading="eager" class="w-full h-full object-cover" />
        </div>
        <!-- Mini Kanban Stage Bar -->
        <div class="grid grid-cols-4 gap-2 text-center text-[11px] font-mono font-bold">
          <div class="rounded-xl bg-white border border-[#EFE6D8] py-2.5 text-slate-700">1. Lead</div>
          <div class="rounded-xl bg-white border border-[#EFE6D8] py-2.5 text-amber-700">2. Qualified</div>
          <div class="rounded-xl bg-white border border-[#EFE6D8] py-2.5 text-orange-700">3. Quote v2</div>
          <div class="rounded-xl bg-emerald-50 border border-emerald-200 py-2.5 text-emerald-700">4. Won → ERP</div>
        </div>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../architecture-diagram.php'; ?>
  <?php include __DIR__ . '/../deliverables-grid.php'; ?>
  <?php render_service_tail($srv, $SERVICES_CATALOG); ?>
</div>
