<?php
$pageTitle = 'Enterprise Security & Infrastructure | DASA TECH';
$pageDescription = 'Learn how DASA TECH secures enterprise ERP databases, PostgreSQL double-entry ledgers, and IoT mTLS gateways.';
$canonicalPath = '/security';
include __DIR__ . '/../../layouts/header.php';
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] pt-32 pb-24">
  <div class="max-w-4xl mx-auto px-6 sm:px-10 space-y-8">
    <div class="space-y-3">
      <div class="text-xs font-mono font-bold text-amber-800 uppercase tracking-wider">CYBER-PHYSICAL SECURITY</div>
      <h1 class="font-display font-black text-4xl sm:text-5xl text-[#141017]">Security Architecture</h1>
      <div class="text-xs font-mono text-slate-500">DASA TECH Corporation • Erode, Tamil Nadu, India</div>
    </div>
    <div class="p-8 sm:p-10 rounded-3xl bg-white border border-[#EFE6D8] shadow-sm space-y-6 text-slate-700 text-sm sm:text-base leading-relaxed">
      <section class="space-y-2">
        <h2 class="font-display font-bold text-xl text-[#141017]">1. Transport &amp; Edge Encryption</h2>
        <p>All cloud endpoints enforce TLS 1.3 with HSTS, while industrial IoT gateways authenticate via mutual TLS (mTLS) and hardware-backed cryptographic keys.</p>
      </section>
      <section class="space-y-2">
        <h2 class="font-display font-bold text-xl text-[#141017]">2. Role-Based Access &amp; Immutable Audit Logs</h2>
        <p>Every financial ledger, clinical prescription, and handover verification action is protected by granular RBAC permissions and tamper-evident audit trails.</p>
      </section>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../../layouts/footer.php'; ?>
