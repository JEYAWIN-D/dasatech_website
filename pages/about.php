<?php
$pageTitle = 'About DASA TECH — Software Engineering, Mission, Vision & Team';
$pageDescription = 'Meet DASA TECH Software Solutions in Erode, Tamil Nadu: Founder & CEO Jeyawin D, our Engineering Family, Mission, Vision, Core Values, and enterprise customers.';
$canonicalPath = '/about';
$schemaJson = [
    '@context' => 'https://schema.org',
    '@type' => 'AboutPage',
    'name' => 'About DASA TECH Software Solutions',
    'description' => 'Technology company in Erode, Tamil Nadu engineering custom ERPs, websites, mobile apps, industrial IoT, smart home automation, and digital marketing.',
    'publisher' => ['@type' => 'Organization', 'name' => 'DASA TECH Software Solutions', 'url' => 'https://dasatech.in']
];

include __DIR__ . '/../includes/header.php';

$teamMembers = [
    ['name' => 'Jeyawin D', 'role' => 'Founder & Chief Executive Officer', 'badge' => 'FOUNDER & CEO', 'img' => '/assets/img/team-3d/jeyawin.jpg', 'bio' => 'Visionary technologist and enterprise systems architect leading DASA TECH from Erode, Tamil Nadu across custom ERPs, AI vision, industrial IoT, and digital growth.', 'skills' => ['Enterprise Architecture', 'Custom ERP', 'Cloud Infrastructure', 'Industrial IoT']],
    ['name' => 'Karthick', 'role' => 'IOT', 'badge' => 'IOT', 'img' => '/assets/img/team-3d/karthick.jpg?v=2', 'bio' => 'Director at Nexomatic and strategic collaborator with DASA TECH. Leading intelligent industrial automation, smart robotics, and connected hardware solutions bridging software with physical production lines.', 'skills' => ['Industrial Automation', 'IoT Architecture', 'Smart Factory Systems', 'Embedded Hardware']],
    ['name' => 'Mithul PR', 'role' => 'Founding Engineer & Architecture Lead', 'badge' => 'ARCHITECTURE LEAD', 'img' => '/assets/img/team-3d/mithul.jpg?v=2', 'bio' => 'Lead systems engineer specializing in high-concurrency backend architectures, AI computer vision pipelines, and resilient cloud infrastructure.', 'skills' => ['System Architecture', 'AI Computer Vision', 'PostgreSQL', 'Cloud DevOps']],
    ['name' => 'Naveen', 'role' => 'UI/UX & Frontend Lead', 'badge' => 'DESIGN & UI', 'img' => '/assets/img/team-3d/naveen.jpg?v=2', 'bio' => 'Designs crisp, intuitive enterprise user experiences and high-density operational interfaces for POS, clinical, and FinOps applications.', 'skills' => ['UI/UX Systems', 'Design Tokens', 'Tailwind CSS', 'Interactive Prototyping']],
    ['name' => 'Rubitha', 'role' => 'Full-Stack Developer', 'badge' => 'FULL STACK ARCHITECT & ENGINEER', 'img' => '/assets/img/team-3d/rubitha.jpg?v=2', 'bio' => 'Full-Stack Developer specialized in building scalable web applications from frontend UI to backend architecture. Passionate about translating complex business logic into clean, efficient code.', 'skills' => ['Scalable Web Apps', 'Frontend UI', 'Backend Architecture', 'High-Performance APIs']],
    ['name' => 'Sanofia', 'role' => 'MERN Stack Developer', 'badge' => 'MERN STACK', 'img' => '/assets/img/team-3d/sanofia.jpg?v=2', 'bio' => 'MERN Stack Developer engineering full-stack MongoDB, Express.js, React, and Node.js applications with responsive UIs, RESTful APIs, and scalable cloud-ready workflows.', 'skills' => ['MongoDB', 'Express.js', 'React.js', 'Node.js']],
];
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#17121F] relative overflow-hidden select-none">

  <!-- 1. HERO -->
  <section class="relative pt-32 sm:pt-40 pb-20 bg-[#0E0A12] text-white overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="/assets/img/services/software-development.jpg" alt="DASA TECH Software Engineering Lab" class="w-full h-full object-cover opacity-40" />
      <div class="absolute inset-0 bg-gradient-to-t from-[#0E0A12] via-[#0E0A12]/70 to-[#0E0A12]/40"></div>
    </div>
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 relative z-10 space-y-6">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('sparkles', 'w-3.5 h-3.5 text-amber-400') ?>
        <span>ABOUT DASA TECH SOFTWARE SOLUTIONS</span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl text-white tracking-tight leading-[1.08] max-w-4xl">
        Engineering Resilient <span class="text-color-shift">Digital Infrastructure</span> from South India.
      </h1>
      <p class="text-slate-300 text-base sm:text-xl max-w-3xl leading-relaxed">
        Founded in 2025 by <strong>Jeyawin D (Founder &amp; CEO)</strong> in Erode, Tamil Nadu. DASA TECH builds customized ERP platforms, web &amp; mobile applications, industrial IoT automation, smart home systems (in collaboration with Nexomatic), and SEO/GEO digital marketing.
      </p>
    </div>
  </section>

  <!-- 2. MISSION, VISION & CORE VALUES -->
  <section class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-20 space-y-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="p-8 rounded-3xl bg-white border border-[#EFE6D8] shadow-sm space-y-3">
        <div class="text-xs font-mono font-bold text-amber-800 uppercase">Our Mission</div>
        <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">Simplify Complex Operations Through Practical Engineering</h2>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
          To empower startups, SMEs, factories, schools, clinics, and retailers with dependable custom software, physical automation, and transparent digital growth—built around their real workflows without unnecessary complexity.
        </p>
      </div>
      <div class="p-8 rounded-3xl bg-white border border-[#EFE6D8] shadow-sm space-y-3">
        <div class="text-xs font-mono font-bold text-amber-800 uppercase">Our Vision</div>
        <h2 class="font-display font-black text-2xl sm:text-3xl text-[#141017]">A Connected, Automated &amp; Digitally Discoverable India</h2>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
          To become South India's most trusted engineering partner bridging cloud software, industrial IoT, smart residential living, and modern search visibility under one accountable roof.
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php
      $values = [
          ['Direct Founder Accountability', 'Work directly with Jeyawin D and senior engineers from discovery through launch.'],
          ['Honest Engineering', 'No fake promises, no bloated per-seat licensing, and transparent reporting.'],
          ['Security & Reliability', 'Clean server-side validation, ACID databases, and responsive mobile-first design.'],
          ['Long-Term Partnership', 'Ongoing technical support, training, and continuous optimization after go-live.'],
      ];
      foreach ($values as $v): ?>
        <div class="p-6 rounded-2xl bg-white border border-[#EFE6D8] space-y-2">
          <h3 class="font-display font-bold text-lg text-[#141017]"><?= htmlspecialchars($v[0]) ?></h3>
          <p class="text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($v[1]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 3. OUR ENGINEERING FAMILY -->
  <section class="py-20 bg-[#0A070D] text-white border-t border-amber-500/20">
    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 space-y-12">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-3">
          <div class="text-xs font-bold tracking-wider text-amber-400 uppercase font-mono">Team Leadership</div>
          <h2 class="font-display font-black text-3xl sm:text-5xl text-white tracking-tight">
            Our <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-orange-500 to-rose-500">Engineering Family</span>
          </h2>
        </div>
        <a href="/contact" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-xs font-mono font-bold text-white transition">
          <span>Work With Our Team</span>
          <?= icon('arrow-right', 'w-4 h-4') ?>
        </a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($teamMembers as $m): ?>
          <div class="group rounded-3xl bg-[#120D16] border border-amber-500/20 hover:border-amber-400 overflow-hidden shadow-2xl transition-all flex flex-col">
            <div class="relative h-80 overflow-hidden bg-[#0E0A12]">
              <img src="<?= htmlspecialchars($m['img']) ?>" alt="<?= htmlspecialchars($m['name'] . ' — ' . $m['role']) ?>" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500" />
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

  <!-- 4. ENTERPRISE CUSTOMERS & COLLABORATORS -->
  <?php include __DIR__ . '/../includes/sections/customers-showcase.php'; ?>

  <!-- 5. CTA -->
  <?php include __DIR__ . '/../includes/sections/cta.php'; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
