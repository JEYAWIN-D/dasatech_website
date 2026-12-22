<?php
$pageTitle = 'Smart Home Automation — Nexomatic × DASA TECH | Smart Living. Stronger India.';
$pageDescription = 'Nexomatic in Collaboration with DASA TECH: Intelligent smart home automation for Indian homes and villas. Smart switches, AI energy insights, safety sensors, water level controller, and smart gates.';
$canonicalPath = '/home-automation';
$defaultService = 'Smart Home Automation (Nexomatic × DASA TECH)';

$faqSchema = [
    ['q' => 'What is home automation?', 'a' => 'Home automation connects your lights, fans, ACs, curtains, water tank pumps, gates, CCTV, and safety sensors so you can control and automate them from one app, wall touch panels, or voice assistants.'],
    ['q' => 'Can I control my home remotely and using voice?', 'a' => 'Yes. You can control devices room-wise from the mobile app anywhere with internet access, share family access, and use Alexa voice control where configured.'],
    ['q' => 'Can I automate existing appliances and install in an existing home?', 'a' => 'Yes. Smart switches and IR controllers can automate existing lights, fans, ACs, TVs, and geysers in existing apartments and independent homes.'],
    ['q' => 'Does smart home automation work without internet?', 'a' => 'Where local automation and offline-capable controllers/kiosk tablets are configured, critical local scenes, switches, and safety alarms continue to operate during internet interruptions.'],
    ['q' => 'Can I automate water tanks and monitor elderly parents remotely?', 'a' => 'Yes. The Water Level Controller uses ultrasonic sensing for automatic pump ON/OFF and dry-run protection, while Elderly Care Monitoring sends a no-motion alert if no movement is detected during expected hours.'],
    ['q' => 'How much does smart home automation cost and is a site visit available?', 'a' => 'Pricing depends on your home size (1 BHK to 4+ BHK villa) and chosen sensors/kits. We offer a free site visit and on-site assessment—call or WhatsApp +91 76399 30148 for a custom quote.'],
];

include __DIR__ . '/../includes/header.php';
?>
<div class="min-h-screen bg-[#FAF7F2] text-[#141017] select-none pt-16 sm:pt-20">

  <!-- HERO -->
  <section class="relative bg-[#0E0A12] text-white py-20 sm:py-28 overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="/assets/img/services/home-automation.jpg" alt="Nexomatic x DASA TECH Smart Home Automation" class="w-full h-full object-cover opacity-40" />
      <div class="absolute inset-0 bg-gradient-to-t from-[#0E0A12] via-[#0E0A12]/70 to-[#0E0A12]/40"></div>
    </div>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 relative z-10 space-y-6">
      <div class="inline-flex flex-wrap items-center gap-2 px-4 py-1.5 rounded-full bg-amber-500/15 border border-amber-400/40 text-amber-300 text-xs font-mono font-bold uppercase tracking-wider">
        <?= icon('home', 'w-3.5 h-3.5 text-amber-400') ?>
        <span>Nexomatic – In Collaboration with DASA TECH</span>
      </div>
      <h1 class="font-display font-black text-4xl sm:text-6xl text-white tracking-tight max-w-4xl leading-[1.08]">
        Smart Living. <span class="text-color-shift">Stronger India.</span>
      </h1>
      <p class="text-slate-300 text-base sm:text-xl max-w-3xl leading-relaxed">
        Intelligent home automation designed to make everyday living safer, more comfortable, energy-efficient and connected—tailored for Indian apartments, independent homes, and luxury villas.
      </p>
      <div class="flex flex-wrap items-center gap-4 pt-2">
        <a href="tel:+917639930148" class="px-7 py-3.5 rounded-full bg-gradient-to-r from-amber-500 via-orange-500 to-rose-600 text-white font-display font-bold text-sm inline-flex items-center gap-2 shadow-xl">
          <?= icon('phone', 'w-4 h-4') ?>
          <span>Book Free Site Visit (+91 76399 30148)</span>
        </a>
        <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20I%20would%20like%20a%20Smart%20Home%20Automation%20quote%20(Nexomatic%20x%20DASA%20TECH)." target="_blank" rel="noopener noreferrer" class="px-6 py-3.5 rounded-full bg-[#25D366] text-[#052e16] font-display font-bold text-sm inline-flex items-center gap-2">
          <?= whatsapp_icon('w-4 h-4') ?>
          <span>Request Custom Quote</span>
        </a>
        <a href="/industrial-automation" class="px-5 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-xs font-mono text-slate-200">
          Looking for Industrial / Factory IoT? →
        </a>
      </div>
    </div>
  </section>

  <!-- SECTION 1 & 2: ONE APP CONTROL + SAMPLE AI ENERGY DASHBOARD -->
  <section class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
    <div class="lg:col-span-6 space-y-6">
      <div class="text-xs font-mono font-bold text-amber-800 uppercase">One App • Complete Home Control</div>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Every Device. Every Room. One Smart App.</h2>
      <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
        Control smart lighting, switches, fans, AC &amp; TV IR control, geysers, curtains, smart scenes, family access, room-wise schedules, touch panels, and Alexa voice control seamlessly.
      </p>
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-medium text-[#141017]">
        <?php foreach (['Smart Lighting & Switches', 'Fan & Geyser Control', 'AC & TV IR Control', 'Curtain Automation', 'Smart Scenes & Voice', 'Room & Family Access'] as $ctrl): ?>
          <div class="p-3 rounded-xl bg-white border border-[#EFE6D8] flex items-center gap-2">
            <?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0') ?>
            <span><?= htmlspecialchars($ctrl) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Illustrative Sample Energy Dashboard (Explicitly Labeled Sample Data) -->
    <div class="lg:col-span-6 p-6 sm:p-8 rounded-3xl bg-[#0E0A12] text-white border border-amber-500/30 shadow-2xl space-y-5">
      <div class="flex items-center justify-between border-b border-white/10 pb-3">
        <div>
          <div class="text-xs font-mono font-bold text-amber-400 uppercase">AI-Powered Energy Dashboard</div>
          <div class="text-sm font-display font-bold text-white">Consumption, Device Health &amp; Bill Projection</div>
        </div>
        <span class="px-2.5 py-1 rounded-full bg-amber-500/20 border border-amber-400/40 text-amber-300 text-[10px] font-mono font-bold">SAMPLE ILLUSTRATIVE DATA</span>
      </div>
      <div class="grid grid-cols-3 gap-3 text-center">
        <div class="p-3.5 rounded-2xl bg-[#17121F] border border-white/10">
          <div class="text-[10px] font-mono text-slate-400">Sample Usage</div>
          <div class="font-display font-black text-xl text-white">320.2 kWh</div>
        </div>
        <div class="p-3.5 rounded-2xl bg-[#17121F] border border-white/10">
          <div class="text-[10px] font-mono text-slate-400">Sample Cost</div>
          <div class="font-display font-black text-xl text-amber-400">₹1,650</div>
        </div>
        <div class="p-3.5 rounded-2xl bg-[#17121F] border border-white/10">
          <div class="text-[10px] font-mono text-slate-400">Projected Bill</div>
          <div class="font-display font-black text-xl text-emerald-400">₹2,240</div>
        </div>
      </div>
      <div class="text-xs text-slate-300 leading-relaxed">
        Includes daily/weekly/monthly usage trends, device-wise breakdown (AC, Lights, Heater, Others), smart cost-saving tips, device health checks, and multi-home monitoring. <em>(Values shown above are sample brochure illustrations, not actual customer readings.)</em>
      </div>
    </div>
  </section>

  <!-- SECTION 3 & 4: SMART SENSORS & COMFORT / AIR QUALITY -->
  <section class="bg-white border-y border-[#EFE6D8] py-20">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 space-y-12">
      <div class="max-w-3xl space-y-2">
        <div class="text-xs font-mono font-bold text-amber-800 uppercase">Smart Sensors, Comfort &amp; Safety</div>
        <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Total Awareness for Every Room</h2>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <?php
        $sensors = [
            ['Gas Leak Detection', 'Senses LPG/PNG/Methane leaks and triggers buzzer + app alert.', 'flame'],
            ['Air Quality (AQI)', 'Tracks PM2.5, CO2 & VOC to automate air purifiers.', 'wind'],
            ['Motion & Ambient Light', 'PIR presence + Lux sensing for auto-on & daylight dimming.', 'sun'],
            ['Temp & Humidity', 'Auto-runs AC, exhaust, or dehumidifier by comfort level.', 'thermometer'],
            ['Water Level Control', 'Ultrasonic tank sensing with auto pump ON/OFF & dry-run protection.', 'droplets'],
            ['Elderly Care Monitoring', 'Sends no-motion alert if expected activity isn’t detected.', 'activity'],
            ['CCTV Integration', 'Multi-camera viewing, motion clips & NVR recording.', 'eye'],
            ['Gate Automation', 'App, IR remote, FASTag (where supported) & auto-close.', 'lock'],
            ['Smoke & Fire Alert', 'Photoelectric early smoke warning with all-house local alarm.', 'shield-check'],
            ['Door / Window & Wireless', 'Real-time open/close tamper alerts + wireless scene button.', 'radio'],
        ];
        foreach ($sensors as $s): ?>
          <div class="p-5 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] space-y-2">
            <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center"><?= icon($s[2], 'w-4 h-4') ?></div>
            <h3 class="font-display font-bold text-sm text-[#141017]"><?= htmlspecialchars($s[0]) ?></h3>
            <p class="text-xs text-slate-600 leading-relaxed"><?= htmlspecialchars($s[1]) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- SECTION 5: 4 SMART HOME CONFIGURATIONS (NO INVENTED PRICES) -->
  <section class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 py-20 space-y-10">
    <div class="max-w-3xl space-y-2">
      <div class="text-xs font-mono font-bold text-amber-800 uppercase">Smart Home Setups</div>
      <h2 class="font-display font-black text-3xl sm:text-4xl text-[#141017]">Choose a Smart Setup for Your Home</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <?php
      $configs = [
          ['Starter', 'Ideal for 1 BHK', ['Smart switches', 'Basic safety sensors', 'IR control for AC/TV', 'Professional installation']],
          ['Essential', 'Ideal for 2 BHK', ['More room coverage', 'Safety sensors', 'AC/TV control', 'Power usage tracking', 'Voice control']],
          ['Smart Living', 'Ideal for 2–3 BHK', ['AI energy features', 'Advanced sensors', 'Curtain automation', 'Smart lighting', 'Detailed power insights']],
          ['Luxury', 'Ideal for 4+ BHK Villas', ['Gate automation', 'CCTV integration', 'Water tank automation', 'Full sensor suite', 'Priority support & custom rules']],
      ];
      foreach ($configs as $cfg): ?>
        <div class="p-7 rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-sm flex flex-col justify-between space-y-6">
          <div class="space-y-4">
            <div>
              <div class="text-xs font-mono font-bold text-amber-700 uppercase"><?= htmlspecialchars($cfg[1]) ?></div>
              <h3 class="font-display font-black text-2xl text-[#141017] mt-1"><?= htmlspecialchars($cfg[0]) ?></h3>
            </div>
            <ul class="space-y-2 text-xs sm:text-sm text-slate-700">
              <?php foreach ($cfg[2] as $item): ?>
                <li class="flex items-start gap-2"><?= icon('check-circle-2', 'w-4 h-4 text-amber-600 shrink-0 mt-0.5') ?><span><?= htmlspecialchars($item) ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <a href="https://wa.me/917639930148?text=Hello%20DASA%20TECH%2C%20please%20share%20a%20custom%20quote%20for%20the%20<?= rawurlencode($cfg[0]) ?>%20Smart%20Home%20setup." target="_blank" rel="noopener noreferrer" class="w-full py-3 rounded-full bg-[#141017] hover:bg-amber-700 text-white font-display font-bold text-xs text-center transition">Request Custom Quote</a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- SECTION 6 & 8: AUTOMATION KITS + INDIAN HOME PROBLEMS -->
  <section class="bg-white border-y border-[#EFE6D8] py-20">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-10 lg:px-16 space-y-14">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $kits = [
            ['Water Level Controller', 'Ultrasonic level sensing, automatic pump ON/OFF, dry-run protection, and overflow alerts.'],
            ['Smart Gate Automation', 'App control, IR remote, FASTag integration where supported, entry logs, and automatic closing.'],
            ['Nexomatic Hub – CCTV', 'IP camera integration, NVR multi-camera viewing, motion clips, remote viewing, and edge AI detection where supported.'],
            ['Per-Room Kiosk Tablet', 'Wall-mounted room tablet with one-tap scenes, lights, shades, AC control, and offline operation where supported.'],
        ];
        foreach ($kits as $k): ?>
          <div class="p-6 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8] space-y-2">
            <h3 class="font-display font-bold text-lg text-[#141017]"><?= htmlspecialchars($k[0]) ?></h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($k[1]) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="max-w-4xl space-y-6">
        <h2 class="font-display font-black text-3xl text-[#141017]">Smart Home FAQs</h2>
        <div class="space-y-3">
          <?php foreach ($faqSchema as $faq): ?>
            <details class="p-5 rounded-2xl bg-[#FAF7F2] border border-[#EFE6D8]">
              <summary class="font-display font-bold text-base text-[#141017] cursor-pointer flex items-center justify-between gap-4 list-none">
                <span><?= htmlspecialchars($faq['q']) ?></span>
                <?= icon('chevron-down', 'w-4 h-4 text-amber-700 shrink-0') ?>
              </summary>
              <p class="mt-3 pt-3 border-t border-[#EFE6D8] text-sm text-slate-600 leading-relaxed"><?= htmlspecialchars($faq['a']) ?></p>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <?php
  require_once __DIR__ . '/../includes/services/catalog.php';
  $srv = $SERVICES_CATALOG['home-automation'];
  include __DIR__ . '/../includes/services/architecture-diagram.php';
  include __DIR__ . '/../includes/services/deliverables-grid.php';
  ?>

  <div id="service-enquiry">
    <?php include __DIR__ . '/../includes/sections/cta.php'; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
