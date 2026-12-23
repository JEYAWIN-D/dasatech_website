<?php
/**
 * Layout 5: E-Commerce Development — Conversion-First Storefront & Checkout Architecture
 */
render_service_breadcrumb($srv);
?>
<div data-service-layout="ecommerce-conversion">
  <!-- Clean White & Gold Commerce Hero -->
  <section class="bg-white border-b border-[#EFE6D8] py-14 sm:py-20">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-6 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-mono font-bold uppercase tracking-wider">
          <?= icon('shopping-bag', 'w-3.5 h-3.5 text-emerald-600') ?>
          <span>DIRECT-TO-CUSTOMER &amp; B2B COMMERCE</span>
        </div>
        <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl text-[#141017] tracking-tight leading-[1.08]">
          <?= htmlspecialchars($srv['title']) ?>
        </h1>
        <p class="text-amber-700 text-lg sm:text-2xl font-display font-bold leading-snug"><?= htmlspecialchars($srv['headline']) ?></p>
        <p class="text-slate-600 text-base sm:text-lg leading-relaxed"><?= htmlspecialchars($srv['intro']) ?></p>
        <div class="flex flex-wrap gap-3 pt-2">
          <a href="#service-enquiry" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm shadow-lg">
            <span>Discuss Your Project</span>
            <?= icon('arrow-right', 'w-4 h-4') ?>
          </a>
          <a href="tel:+917639930148" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-[#FAF7F2] border border-[#E5DCCD] text-[#141017] font-mono font-bold text-sm">
            <?= icon('phone', 'w-4 h-4 text-amber-700') ?>
            <span>+91 76399 30148</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-6">
        <div class="rounded-3xl overflow-hidden border border-[#EFE6D8] shadow-2xl aspect-[4/3]">
          <img src="/assets/img/services/ecommerce-development.jpg" alt="<?= htmlspecialchars($srv['img_alt']) ?>" loading="eager" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>
  </section>

  <!-- 4-Quadrant Commerce Funnel + Fulfillment Visual -->
  <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-16 sm:py-20 space-y-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-6 space-y-3">
        <span class="font-mono text-xs font-bold uppercase tracking-widest text-amber-700">STOREFRONT TO FULFILLMENT</span>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Built for Conversion, Checkout Trust &amp; Dispatch</h2>
        <p class="text-slate-600 text-base leading-relaxed"><?= htmlspecialchars($srv['solution']) ?></p>
      </div>
      <div class="lg:col-span-6">
        <div class="rounded-3xl overflow-hidden border border-[#EFE6D8] shadow-lg aspect-[4/3]">
          <img src="/assets/img/services/ecom-warehouse-dispatch.jpg" alt="E-commerce fulfillment team packing orders with shipping labels and dashboard" loading="lazy" class="w-full h-full object-cover" />
        </div>
      </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <?php foreach ([
        ['01. Product Catalogue & Search', 'Structured SKU variants, filters, GST pricing slabs, offers, and rich product pages.'],
        ['02. Mobile Cart & Checkout', 'Frictionless UPI/card/netbanking checkout with coupon validation and address book.'],
        ['03. Order & Inventory Control', 'Real-time stock reservation, GST invoice PDFs, and automated dispatch notifications.'],
        ['04. Admin & Sales Analytics', 'Daily revenue trends, top-selling SKUs, refund tracking, and optional ERP sync.'],
      ] as $q): ?>
        <div class="rounded-3xl bg-white border border-[#EFE6D8] p-7 space-y-2 shadow-sm">
          <h3 class="font-display font-black text-xl text-[#141017]"><?= htmlspecialchars($q[0]) ?></h3>
          <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($q[1]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <?php include __DIR__ . '/../architecture-diagram.php'; ?>
  <?php include __DIR__ . '/../deliverables-grid.php'; ?>
  <?php render_service_tail($srv, $SERVICES_CATALOG); ?>
</div>
