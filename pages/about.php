<?php
$pageTitle = 'About DASA TECH — Enterprise Software Engineering & Innovation';
$pageDescription = 'Learn about DASA TECH: Founder & CEO Jeyawin D, our engineering team, customer success stories, and our mission to build resilient enterprise software and automation across South India.';
$canonicalPath = '/about';
$schemaJson = [
    '@context' => 'https://schema.org',
    '@type' => 'AboutPage',
    'name' => 'About DASA TECH',
    'description' => 'Technology company engineering proprietary enterprise software, custom ERP platforms, and industrial automation.',
    'publisher' => ['@type' => 'Organization', 'name' => 'DASA TECH', 'url' => 'https://dasatech.in']
];

include __DIR__ . '/../includes/header.php';

$teamMembers = [
    ['name' => 'Jeyawin D', 'role' => 'Founder & Chief Executive Officer', 'badge' => 'FOUNDER & CEO', 'img' => '/assets/img/team-3d/jeyawin.jpg', 'bio' => 'Visionary technologist and enterprise systems architect leading DASA TECH from Erode, Tamil Nadu across custom ERPs, AI vision, and industrial automation.', 'skills' => ['Enterprise Architecture', 'Product Strategy', 'Distributed Systems', 'Industrial IoT']],
    ['name' => 'Karthick', 'role' => 'IOT', 'badge' => 'IOT', 'img' => '/assets/img/team-3d/karthick.jpg', 'bio' => 'Director at Nexomatic and strategic collaborator with DASA TECH. Leading intelligent industrial automation, smart robotics, and connected hardware solutions, bridging software architectures with physical production lines.', 'skills' => ['Industrial Automation', 'IoT Architecture', 'Smart Factory Systems', 'Embedded Hardware']],
    ['name' => 'Mithul PR', 'role' => 'Founding Engineer & Architecture Lead', 'badge' => 'ARCHITECTURE LEAD', 'img' => '/assets/img/team-3d/mithul.jpg', 'bio' => 'Lead systems engineer specializing in high-concurrency backend architectures, AI computer vision pipelines, and resilient cloud infrastructure.', 'skills' => ['System Architecture', 'AI Computer Vision', 'PostgreSQL', 'Cloud DevOps']],
    ['name' => 'Naveen', 'role' => 'UI/UX & Frontend Lead', 'badge' => 'DESIGN & UI', 'img' => '/assets/img/team-3d/naveen.jpg', 'bio' => 'Designs crisp, intuitive enterprise user experiences and high-density operational interfaces for POS, clinical, and FinOps applications.', 'skills' => ['UI/UX Systems', 'Design Tokens', 'Tailwind CSS', 'Interactive Prototyping']],
    ['name' => 'Rubitha', 'role' => 'Full-Stack Developer', 'badge' => 'FULL STACK ARCHITECT & ENGINEER', 'img' => '/assets/img/team-3d/rubitha.jpg', 'bio' => 'Full-Stack Developer specialized in building scalable web applications from frontend UI to backend architecture. Passionate about translating complex business logic into clean, efficient, and high-performance code.', 'skills' => ['Scalable Web Apps', 'Frontend UI', 'Backend Architecture', 'High-Performance APIs']],
    ['name' => 'Sanofia', 'role' => 'MERN Stack Developer', 'badge' => 'MERN STACK', 'img' => '/assets/img/team-3d/sanofia.jpg', 'bio' => 'MERN Stack Developer engineering full-stack MongoDB, Express.js, React, and Node.js applications with responsive UIs, RESTful APIs, and scalable cloud-ready workflows.', 'skills' => ['MongoDB', 'Express.js', 'React.js', 'Node.js']],
];
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#17121F] relative overflow-hidden select-none">

  <!-- 1. HERO -->
  <section class="relative pt-32 sm:pt-40 pb-20 sm:pb-28 bg-[#0E0A12] text-white overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-amber-500/15 via-transparent to-rose-600/15 pointer-events-none"></div>
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10 space-y-6">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('sparkles', 'w-3.5 h-3.5 text-amber-400') ?>
        <span>ABOUT DASA TECH CORPORATION</span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl lg:text-7xl text-white tracking-tight leading-[1.08] max-w-4xl">
        Engineering Resilient <span class="text-color-shift">Digital Infrastructure</span> from South India.
      </h1>
      <p class="text-slate-300 text-base sm:text-xl max-w-3xl leading-relaxed">
        Founded in 2025 by <strong>Jeyawin D (Founder &amp; CEO)</strong> in Erode, Tamil Nadu. DASA TECH builds proprietary ERP platforms, FinOps SaaS, AI computer vision, and industrial automation systems for ambitious enterprises.
      </p>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6 border-t border-white/10 max-w-4xl">
        <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10">
          <div class="font-display font-black text-3xl text-amber-400">15+</div>
          <div class="text-xs font-mono text-slate-300 mt-1">Proprietary Platforms</div>
        </div>
        <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10">
          <div class="font-display font-black text-3xl text-amber-400">99.98%</div>
          <div class="text-xs font-mono text-slate-300 mt-1">Production Uptime</div>
        </div>
        <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10">
          <div class="font-display font-black text-3xl text-amber-400">50+</div>
          <div class="text-xs font-mono text-slate-300 mt-1">Active Deployments</div>
        </div>
        <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10">
          <div class="font-display font-black text-3xl text-amber-400">Erode, IN</div>
          <div class="text-xs font-mono text-slate-300 mt-1">Engineering HQ</div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. CORE CAPABILITIES & APPROACH -->
  <section class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-20 space-y-12">
    <div class="max-w-3xl space-y-3">
      <div class="text-xs font-mono font-bold text-amber-800 uppercase tracking-wider">How We Engineer</div>
      <h2 class="font-display font-black text-3xl sm:text-5xl text-[#141017]">
        Four-Stage <span class="text-color-shift">Precision Delivery</span>
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php
      $steps = [
        ['01', 'Discovery & Goal Alignment', 'Understanding Your Business Goals', 'We sit down with your team to map operational bottlenecks, workflows, and long-term business objectives.'],
        ['02', 'Custom Solution Architecture', 'Designing Tailored Systems', 'Our engineering leads design clean database schemas, intuitive UIs, and modular software architectures.'],
        ['03', 'Agile Build & Validation', 'Quality Implementation & Testing', 'Iterative delivery with security audits, load testing, and continuous staging reviews before launch.'],
        ['04', 'Deployment & Growth', 'Seamless Launch & Support', 'Zero-downtime deployment, team training, and continuous technical support for long-term scale.'],
      ];
      foreach ($steps as $st): ?>
        <div class="p-7 rounded-3xl bg-white border border-[#EFE6D8] shadow-sm hover:border-amber-400 hover:shadow-xl transition-all space-y-3">
          <div class="font-mono text-xs font-bold text-amber-700 bg-amber-50 border border-amber-200 inline-block px-3 py-1 rounded-full">PHASE <?= $st[0] ?></div>
          <h3 class="font-display font-black text-xl text-[#141017]"><?= htmlspecialchars($st[2]) ?></h3>
          <div class="text-xs font-mono text-slate-500"><?= htmlspecialchars($st[1]) ?></div>
          <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($st[3]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 3. LEADERSHIP & ENGINEERING TEAM -->
  <section class="py-20 bg-[#0A070D] text-white border-t border-amber-500/20">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 space-y-12">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-3">
          <div class="text-xs font-bold tracking-wider text-amber-400 uppercase font-mono">Team Leadership</div>
          <h2 class="font-display font-black text-3xl sm:text-5xl text-white tracking-tight">
            Our <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-orange-500 to-rose-500">Engineering Family</span>
          </h2>
        </div>
        <a href="/team" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-xs font-mono font-bold text-white transition">
          <span>Full Team Directory</span>
          <?= icon('arrow-right', 'w-4 h-4') ?>
        </a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($teamMembers as $m): ?>
          <div class="group rounded-3xl bg-[#120D16] border border-amber-500/20 hover:border-amber-400 overflow-hidden shadow-2xl transition-all flex flex-col">
            <div class="relative h-72 overflow-hidden bg-[#0E0A12]">
              <img src="<?= htmlspecialchars($m['img']) ?>" alt="<?= htmlspecialchars($m['name']) ?>" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500" />
              <div class="absolute inset-0 bg-gradient-to-t from-[#120D16] via-transparent to-transparent"></div>
              <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-[#120D16]/85 border border-amber-500/40 text-amber-300 text-[10px] font-mono font-bold"><?= htmlspecialchars($m['badge']) ?></span>
            </div>
            <div class="p-6 space-y-3 flex-1 flex flex-col justify-between">
              <div class="space-y-2">
                <h3 class="font-display font-black text-2xl text-white"><?= htmlspecialchars($m['name']) ?></h3>
                <div class="text-xs font-mono text-amber-400 font-semibold"><?= htmlspecialchars($m['role']) ?></div>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed"><?= htmlspecialchars($m['bio']) ?></p>
              </div>
              <div class="flex flex-wrap gap-1.5 pt-2">
                <?php foreach ($m['skills'] as $sk): ?>
                  <span class="px-2.5 py-1 rounded-lg bg-amber-950/40 border border-amber-500/30 text-amber-200 text-[10px] font-mono"><?= htmlspecialchars($sk) ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 4. ENTERPRISE CUSTOMERS -->
  <?php include __DIR__ . '/../includes/sections/customers-showcase.php'; ?>

  <!-- 5. CTA -->
  <?php include __DIR__ . '/../includes/sections/cta.php'; ?>

</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
