<?php
/**
 * Layout 2: Custom ERP Development — Executive Split Hero, Multi-Industry ERP Suite & Interactive Workflows
 */
render_service_breadcrumb($srv);
?>
<div data-service-layout="erp-executive">
  <!-- Executive Light-on-Cream Split Hero -->
  <section class="bg-white border-b border-[#EFE6D8]">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-14 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-mono font-bold uppercase tracking-wider">
          <?= icon('database', 'w-3.5 h-3.5 text-amber-600') ?>
          <span>ENTERPRISE RESOURCE PLANNING</span>
        </div>
        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-[#141017] tracking-tight leading-[1.08]">
          <?= htmlspecialchars($srv['title']) ?>
        </h1>
        <p class="text-amber-700 text-lg sm:text-xl font-display font-bold leading-snug"><?= htmlspecialchars($srv['headline']) ?></p>
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed"><?= htmlspecialchars($srv['intro']) ?></p>
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="#service-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#141017] text-white font-display font-bold text-sm hover:bg-amber-700 transition-colors">
            <span>Discuss Your Project</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a href="#explore-architecture" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-[#FAF7F2] border border-[#E5DCCD] text-[#141017] font-display font-bold text-sm hover:border-amber-400">
            <span>View ERP Workflows</span>
          </a>
          <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full bg-amber-50 border border-amber-200 text-amber-900 font-mono font-bold text-sm">
            <?= icon('phone', 'w-4 h-4') ?>
            <span>+91 76399 30148</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-6 space-y-4">
        <div class="rounded-3xl overflow-hidden border border-[#EFE6D8] shadow-2xl aspect-[4/3] bg-[#141017]">
          <img src="/assets/img/media/textile-iot-erp.jpg" alt="Enterprise ERP manufacturing and inventory dashboard" loading="eager" class="w-full h-full object-cover" />
        </div>
        <div class="grid grid-cols-3 gap-3 text-center">
          <div class="rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] p-3.5">
            <div class="font-display font-black text-base text-[#141017]">Zero</div>
            <div class="text-[11px] text-slate-600">Per-Seat Penalty</div>
          </div>
          <div class="rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] p-3.5">
            <div class="font-display font-black text-base text-[#141017]">Multi-Branch</div>
            <div class="text-[11px] text-slate-600">Role-Based Sync</div>
          </div>
          <div class="rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] p-3.5">
            <div class="font-display font-black text-base text-[#141017]">GST Ready</div>
            <div class="text-[11px] text-slate-600">E-Invoice &amp; Audit</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ERP Categories Showcase -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 space-y-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-5 space-y-4">
        <div class="rounded-3xl overflow-hidden border border-[#EFE6D8] shadow-lg aspect-[4/3]">
          <img src="/assets/img/services/erp-warehouse-tablet.jpg" alt="Enterprise warehouse and inventory manager reviewing stock analytics on tablet" loading="lazy" class="w-full h-full object-cover" />
        </div>
        <div class="rounded-3xl overflow-hidden border border-[#EFE6D8] shadow-lg aspect-[4/3]">
          <img src="/assets/img/media/smart-garment-iot-factory.jpg" alt="Industrial and textile ERP floor management" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
      <div class="lg:col-span-7 space-y-5">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">DEDICATED ERP VERTICALS</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">One Architecture, Tailored to Each Industry</h2>
        <p class="text-slate-600 text-base leading-relaxed"><?= htmlspecialchars($srv['solution']) ?></p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
          <?php foreach ([
            ['Manufacturing ERP', 'BOM, raw material FIFO, production planning, QC & dispatch.'],
            ['Textile ERP', 'Yarn/cone lots, weaving/dyeing job-work, loom monitoring & 4-point QC.'],
            ['School ERP', 'Admissions, student records, attendance, fees, transport & exams.'],
            ['Pharmacy & Warehouse ERP', 'Batch expiry, GST billing, multi-godown & reorder automation.'],
            ['HRMS & Payroll', 'Biometric attendance, shifts, leave approvals & statutory payroll.'],
            ['Procurement & Billing', 'Multi-level PO approvals, GRN, E-Way bills & party ledgers.'],
          ] as $v): ?>
            <div class="rounded-2xl bg-white border border-[#EFE6D8] p-4 space-y-1">
              <div class="font-display font-bold text-sm text-[#141017]"><?= htmlspecialchars($v[0]) ?></div>
              <p class="text-xs text-slate-600"><?= htmlspecialchars($v[1]) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../architecture-diagram.php'; ?>
  <?php include __DIR__ . '/../deliverables-grid.php'; ?>
  <?php render_service_tail($srv, $SERVICES_CATALOG); ?>
</div>
