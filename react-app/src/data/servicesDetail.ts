export interface ArchFlow {
  id: string;
  label: string;
  subtitle: string;
  nodes: { group: string; title: string; sub: string }[];
}

export interface ServiceDeliverable {
  category: string;
  items: string[];
  output: string;
  optional?: string;
}

export interface ServiceDetail {
  slug: string;
  pillar: 'BUILD' | 'AUTOMATE' | 'GROW';
  category: string;
  title: string;
  headline: string;
  intro: string;
  img: string;
  challenges: string[];
  solution: string;
  differentiators: string[];
  flows: ArchFlow[];
  techStack: Record<string, string[]>;
  steps: { step: string; title: string; desc: string }[];
  deliverables: ServiceDeliverable[];
  security: string[];
  industries: string[];
  faqs: { q: string; a: string }[];
}

export const SERVICES_DETAIL: Record<string, ServiceDetail> = {
  'custom-erp': {
    slug: 'custom-erp',
    pillar: 'BUILD',
    category: 'ENTERPRISE RESOURCE PLANNING',
    title: 'Custom ERP & Enterprise Software',
    headline: 'Centralized Manufacturing, Textile, School, Pharmacy & Multi-Branch ERP Platforms',
    intro: 'Replace fragmented spreadsheets and disconnected tools with a role-based ERP tailored to Indian GST workflows, multi-branch inventory, and operational approvals.',
    img: '/assets/img/services/erp-warehouse-tablet.jpg',
    challenges: [
      'Stock, production, billing, and attendance data sits isolated across Excel files and single-PC tools.',
      'Off-the-shelf software charges recurring per-user seat fees when adding factory or branch staff.',
      'Management lacks real-time visibility into pending dispatches, raw material usage, and branch dues.',
    ],
    solution: 'DASA TECH architects modular, ACID-compliant relational ERPs configured around your exact procurement, production, QC, HRMS, and GST billing stages.',
    differentiators: ['Zero per-seat license penalties', 'Multi-branch RBAC permissions', 'Immutable audit trails & GST readiness'],
    flows: [
      {
        id: 'erp-core',
        label: 'Core ERP Architecture',
        subtitle: '8-layer architecture uniting role management, workflow rules, reporting, audit logs, and backups.',
        nodes: [
          { group: 'Access', title: 'User & Role Matrix', sub: 'Branch-scoped RBAC & approval limits' },
          { group: 'UI', title: 'ERP Modules', sub: 'Purchase, Inventory, Production, Billing & HR' },
          { group: 'API', title: 'Validation & API Layer', sub: 'Transactional endpoints & GST formatting' },
          { group: 'Engine', title: 'Workflow Engine', sub: 'PO approvals, BOM & stock reservations' },
          { group: 'Ledger', title: 'Relational DB', sub: 'ACID PostgreSQL/MySQL ledger storage' },
          { group: 'BI', title: 'Reports & Files', sub: 'PDF invoices, Excel exports & MIS views' },
          { group: 'Audit', title: 'Notifications & Logs', sub: 'Tamper-evident user activity audit trail' },
          { group: 'Ops', title: 'Backup & Recovery', sub: 'Encrypted snapshots & external APIs' },
        ],
      },
      {
        id: 'erp-mfg',
        label: 'Manufacturing Flow',
        subtitle: 'Purchase → Raw Material → Planning → Production → QC → Packing → Dispatch → Billing.',
        nodes: [
          { group: 'Supply', title: 'Purchase & GRN', sub: 'Vendor POs & inward inspection' },
          { group: 'Stock', title: 'Raw Material Stock', sub: 'Multi-godown FIFO & reorder alerts' },
          { group: 'Plan', title: 'Production Planning', sub: 'BOM explosion & shift work orders' },
          { group: 'Floor', title: 'Manufacturing', sub: 'Material issue & wastage tracking' },
          { group: 'QA', title: 'Quality Control', sub: 'In-process & final QC sign-off' },
          { group: 'Out', title: 'Packing & Dispatch', sub: 'Carton labels, E-Way & GST billing' },
        ],
      },
      {
        id: 'erp-textile',
        label: 'Textile Flow',
        subtitle: 'Purchase → Yarn Lot → Production → Machine Telemetry → 4-Point QC → Packing → Dispatch → Billing.',
        nodes: [
          { group: 'Yarn', title: 'Yarn Purchase & Lot', sub: 'Cone weights, dye lots & godown stock' },
          { group: 'Floor', title: 'Weaving / Job-Work', sub: 'Beam runs, dyeing & sizing challans' },
          { group: 'Check', title: '4-Point Fabric QC', sub: 'Shade, GSM & defect point scoring' },
          { group: 'Finish', title: 'Bale Packing & GST', sub: 'Roll meterage slips & LR dispatch billing' },
        ],
      },
      {
        id: 'erp-school',
        label: 'School ERP Flow',
        subtitle: 'Admission → Student SIS → Staff → Attendance → Fees → Transport → Exams → Reports.',
        nodes: [
          { group: 'Intake', title: 'Admission & SIS', sub: 'Applications, class allocation & history' },
          { group: 'Daily', title: 'Staff & Attendance', sub: 'Timetables & daily attendance logs' },
          { group: 'Finance', title: 'Fees & Transport', sub: 'Term fee slabs, receipts & bus routes' },
          { group: 'Academics', title: 'Exams & Reports', sub: 'Mark entry, GPA & PDF report cards' },
        ],
      },
    ],
    techStack: {
      Frontend: ['React', 'TypeScript', 'Tailwind CSS'],
      Backend: ['Node.js / Express', 'PHP 8.2+', 'REST APIs'],
      Database: ['PostgreSQL', 'MySQL', 'Redis'],
      Security: ['RBAC Matrix', 'Audit Logs', 'Encrypted Backups'],
    },
    steps: [
      { step: '01', title: 'Process Audit', desc: 'Map purchase, stock, production, and billing approvals.' },
      { step: '02', title: 'Schema & RBAC', desc: 'Approve module specs, ERD schema, and role matrix.' },
      { step: '03', title: 'Build & Pilot', desc: 'Develop workflows and pilot with key department leads.' },
      { step: '04', title: 'Training & Launch', desc: 'Migrate opening balances, train staff, and deploy.' },
    ],
    deliverables: [
      { category: 'ERP Analysis & Role Matrix', items: ['Business requirement analysis', 'Module specification', 'Role permission matrix'], output: 'Approved ERP Blueprint' },
      { category: 'Database & Workflow Design', items: ['Normalized ERD schema', 'Approval state rules', 'Master data import templates'], output: 'Database & Workflow Specs', optional: 'Historical legacy data cleaning per volume' },
      { category: 'ERP Application & Reports', items: ['Responsive ERP interface', 'Backend REST APIs', 'GST invoice & MIS formats'], output: 'Live Multi-Module ERP' },
      { category: 'QA, Training & Backups', items: ['UAT test checklist', 'User training guide', 'Backup & recovery config'], output: 'Production System + Docs', optional: 'Dedicated cloud hosting & annual AMC' },
    ],
    security: ['Branch & role permission boundaries', 'Immutable activity audit trails on edits/approvals', 'Scheduled encrypted database backups'],
    industries: ['Manufacturing Units', 'Textile & Weaving Mills', 'Schools & Colleges', 'Pharmacies & Distributors', 'Multi-Godown Warehouses'],
    faqs: [
      { q: 'Can we phase in ERP modules gradually?', a: 'Yes. Many clients start with Inventory and GST Billing, then activate Production, QC, or HRMS later.' },
      { q: 'Is data migration from Excel or Tally supported?', a: 'Yes. Opening balances, item masters, and party ledgers can be validated and imported as scoped.' },
    ],
  },

  'software-development': {
    slug: 'software-development',
    pillar: 'BUILD',
    category: 'SOFTWARE ENGINEERING',
    title: 'Custom Software & SaaS Development',
    headline: 'Bespoke Web Applications, Multi-Tenant SaaS, REST APIs & Legacy Modernization',
    intro: 'We engineer custom business software, SaaS platforms, APIs, and normalized databases designed around your exact operational workflows.',
    img: '/assets/img/services/software-development.jpg',
    challenges: [
      'Generic tools force teams into awkward manual workarounds.',
      'Legacy desktop software lacks remote access, APIs, and role security.',
      'Unstructured spreadsheets break under concurrent multi-user edits.',
    ],
    solution: 'From functional requirement gathering and database modeling to full-stack TypeScript/Node/PHP builds, we deliver clean, maintainable software.',
    differentiators: ['Signed-off SRS & ERD before build', 'Clean REST APIs & RBAC', 'Long-term maintainability'],
    flows: [
      {
        id: 'sw-arch',
        label: 'Layered Software Architecture',
        subtitle: 'User Interface → Frontend → API Gateway → Auth/RBAC → Domain Logic → Database → Monitoring.',
        nodes: [
          { group: 'UI', title: 'React Frontend', sub: 'Accessible TypeScript web application' },
          { group: 'API', title: 'API Gateway', sub: 'Rate limiting, schema validation & routing' },
          { group: 'Auth', title: 'Auth & RBAC', sub: 'Session/JWT & role permission enforcement' },
          { group: 'Data', title: 'PostgreSQL & Backups', sub: 'ACID persistence, logs & snapshots' },
        ],
      },
    ],
    techStack: {
      Frontend: ['React', 'TypeScript', 'Next.js / Vite', 'Tailwind CSS'],
      Backend: ['Node.js', 'Express', 'PHP 8.2+', 'Prisma'],
      Database: ['PostgreSQL', 'MySQL', 'Redis'],
      Infrastructure: ['Docker', 'Linux / Nginx', 'Automated Backups'],
    },
    steps: [
      { step: '01', title: 'Requirements', desc: 'Business & functional specification sign-off.' },
      { step: '02', title: 'Architecture', desc: 'Database ERD, API contracts & wireframes.' },
      { step: '03', title: 'Engineering', desc: 'Milestone builds with RBAC & integrations.' },
      { step: '04', title: 'QA & Launch', desc: 'Testing, production setup & handover.' },
    ],
    deliverables: [
      { category: 'Specifications & Architecture', items: ['Requirement documentation', 'System architecture & ERD', 'UI/UX wireframes'], output: 'Approved Technical Spec' },
      { category: 'Codebase, APIs & QA', items: ['Frontend & backend build', 'Auth & RBAC controls', 'Test checklist & API docs'], output: 'Deployed Application', optional: 'Source code IP handover & third-party API fees per agreement' },
    ],
    security: ['Parameterized SQL & strict input validation', 'Hashed credentials & RBAC', 'TLS encryption & daily backups'],
    industries: ['Startups & SaaS', 'Manufacturing & Distribution', 'Healthcare & Diagnostics', 'Logistics & Services'],
    faqs: [
      { q: 'How is source code ownership handled?', a: 'Source code IP ownership, hosting, and ongoing SLA maintenance are explicitly defined in your project agreement.' },
    ],
  },

  'website-development': {
    slug: 'website-development',
    pillar: 'BUILD',
    category: 'WEB & DIGITAL PRESENCE',
    title: 'Website Development',
    headline: 'Responsive Corporate Websites, CMS Portals, Landing Pages & Redesigns',
    intro: 'Fast, mobile-first, SEO-structured websites built with clean semantic HTML/React, verified enquiry forms, and transparent scope.',
    img: '/assets/img/services/website-development.jpg',
    challenges: [
      'Slow template sites fail to rank or convert mobile visitors into calls.',
      'Broken enquiry forms and missing metadata waste marketing spend.',
    ],
    solution: 'We engineer lightweight responsive websites with XML sitemaps, JSON-LD schema, GA4 tracking, and spam-protected forms.',
    differentiators: ['Mobile-first 360px+ layouts', 'Technical SEO & schema ready', 'Transparent included vs. optional costs'],
    flows: [
      {
        id: 'web-flow',
        label: 'Web Delivery & Conversion Flow',
        subtitle: 'Frontend UI → CMS/Backend → CSRF Enquiry Engine → SEO & Analytics → SSL Hosting.',
        nodes: [
          { group: 'UI', title: 'Responsive UI', sub: 'Mobile-first layout & WebP media' },
          { group: 'CMS', title: 'Content / CMS', sub: 'Structured pages & blog management' },
          { group: 'Leads', title: 'Enquiry Engine', sub: 'CSRF, honeypot & email/CRM dispatch' },
          { group: 'SEO', title: 'Schema & Hosting', sub: 'XML sitemap, SSL & analytics' },
        ],
      },
    ],
    techStack: {
      Frontend: ['React / TypeScript', 'HTML5 / Tailwind CSS'],
      SEO: ['JSON-LD Schema', 'XML Sitemaps', 'Google Analytics 4'],
      Security: ['HTTPS / HSTS', 'CSRF & Input Validation'],
    },
    steps: [
      { step: '01', title: 'Sitemap', desc: 'Page hierarchy & conversion goals.' },
      { step: '02', title: 'UI/UX', desc: 'Mobile-first wireframes & brand tokens.' },
      { step: '03', title: 'Build & SEO', desc: 'Pages, forms, schema & speed tuning.' },
      { step: '04', title: 'Launch', desc: 'Cross-browser QA & Search Console.' },
    ],
    deliverables: [
      { category: 'Design & Build', items: ['Sitemap & UI/UX wireframes', 'Responsive frontend build', 'Image optimization'], output: 'Staging & Live Website', optional: 'Domain, hosting, premium plugins & copywriting itemized separately' },
      { category: 'SEO & Lead Capture', items: ['Meta tags & JSON-LD', 'Validated enquiry forms', 'Analytics integration'], output: 'Search-Ready Conversion Site' },
    ],
    security: ['Enforced HTTPS & security headers', 'CSRF + honeypot spam protection'],
    industries: ['B2B Manufacturers', 'Clinics & Hospitals', 'Schools', 'Retail & Consultants'],
    faqs: [
      { q: 'Are domain and hosting included?', a: 'Domain registration, hosting renewals, paid plugins, and copywriting are itemized separately unless included in your quotation.' },
    ],
  },

  'web-mobile': {
    slug: 'web-mobile',
    pillar: 'BUILD',
    category: 'MOBILE ENGINEERING',
    title: 'Web & Mobile App Development',
    headline: 'Android, iOS, Flutter & Offline-Capable Business Mobile Applications',
    intro: 'Cross-platform Flutter and native mobile apps backed by REST APIs, encrypted local storage, push notifications, and ERP integration.',
    img: '/assets/img/services/mobile-apps.jpg',
    challenges: [
      'Field teams lose productivity when apps fail in weak-signal zones.',
      'Maintaining separate Android and iOS codebases doubles cost.',
    ],
    solution: 'We engineer Flutter apps with offline SQLite queues, camera/QR/barcode scanning, FCM/APNs push notifications, and clean API sync.',
    differentiators: ['Single-codebase Android & iOS', 'Offline-first sync queues', 'Play Store & App Store submission support'],
    flows: [
      {
        id: 'mob-flow',
        label: 'Mobile App Architecture',
        subtitle: 'Mobile App (SQLite) → API Client → Auth → Backend Services → Database & Push.',
        nodes: [
          { group: 'App', title: 'Flutter Client', sub: 'Android/iOS UI & offline SQLite queue' },
          { group: 'Auth', title: 'API & Token Auth', sub: 'HTTPS REST & refresh token rotation' },
          { group: 'Core', title: 'Backend & DB', sub: 'Business rules & PostgreSQL sync' },
          { group: 'Push', title: 'FCM / APNs & Media', sub: 'Push alerts & signed file storage' },
        ],
      },
    ],
    techStack: {
      Mobile: ['Flutter (Dart)', 'Android (Kotlin)', 'iOS (Swift)'],
      Backend: ['Node.js', 'PHP 8.2+', 'REST APIs'],
      Storage: ['SQLite Offline', 'PostgreSQL', 'Firebase FCM'],
    },
    steps: [
      { step: '01', title: 'Flows', desc: 'Map offline & hardware needs.' },
      { step: '02', title: 'App UI', desc: 'Thumb-friendly mobile prototypes.' },
      { step: '03', title: 'Sync Build', desc: 'App, local storage & backend APIs.' },
      { step: '04', title: 'Release', desc: 'Device QA & store submission support.' },
    ],
    deliverables: [
      { category: 'App UI & Engineering', items: ['Mobile wireframes', 'Android APK/AAB & iOS IPA builds', 'API & push integration'], output: 'Store-Ready App Builds', optional: 'Apple/Google developer account fees & ongoing OS maintenance' },
    ],
    security: ['Android Keystore / iOS Keychain token storage', 'HTTPS-only API communication'],
    industries: ['Field Sales', 'Logistics & Warehousing', 'Healthcare', 'E-Commerce'],
    faqs: [
      { q: 'Can the app work offline?', a: 'Yes, when scoped we implement encrypted local storage that queues entries offline and syncs upon reconnection.' },
    ],
  },

  'ai-solutions': {
    slug: 'ai-solutions',
    pillar: 'BUILD',
    category: 'ARTIFICIAL INTELLIGENCE',
    title: 'AI & Computer Vision Engineering',
    headline: 'Optical Quality Inspection & Private Enterprise RAG Assistants',
    intro: 'Practical AI systems including camera-based optical defect inspection and access-controlled RAG document assistants.',
    img: '/assets/img/services/ai-vision.jpg',
    challenges: [
      'Manual visual inspection misses defects during long shifts.',
      'Public AI tools risk exposing confidential company SOPs and pricing.',
    ],
    solution: 'We train domain vision models for edge inference and build private RAG pipelines with citation guardrails.',
    differentiators: ['Edge inference privacy', 'Confidence threshold guardrails', 'Citation-grounded internal Q&A'],
    flows: [
      {
        id: 'ai-flow',
        label: 'Edge Vision & RAG Pipeline',
        subtitle: 'Cameras / Docs → Preprocessing → Inference Engine → Confidence Guardrails → ERP Logs.',
        nodes: [
          { group: 'Input', title: 'Cameras / SOPs', sub: 'Industrial camera feeds or internal PDFs' },
          { group: 'Model', title: 'Inference Runtime', sub: 'YOLOv8/TensorRT or private RAG LLM' },
          { group: 'Guard', title: 'Confidence Checks', sub: 'Human-review thresholds & citations' },
          { group: 'Log', title: 'ERP / Dashboard', sub: 'Audit logs & pass/reject alerts' },
        ],
      },
    ],
    techStack: {
      Vision: ['Python', 'PyTorch', 'YOLOv8', 'OpenCV', 'TensorRT'],
      Backend: ['FastAPI / Node.js', 'PostgreSQL', 'Vector Indexing'],
    },
    steps: [
      { step: '01', title: 'Feasibility', desc: 'Audit camera lighting or document corpus.' },
      { step: '02', title: 'Benchmark', desc: 'Train & evaluate precision/recall honestly.' },
      { step: '03', title: 'Deploy', desc: 'Integrate edge runtime or RAG API with ERP.' },
    ],
    deliverables: [
      { category: 'Feasibility & AI Service', items: ['Dataset benchmark report', 'Trained inference API', 'ERP/alert integration'], output: 'Verified AI Pipeline', optional: 'Cameras, edge GPUs & LLM API token costs' },
    ],
    security: ['On-premise edge video processing option', 'Role-filtered private document retrieval'],
    industries: ['Manufacturing QC', 'Textiles & Packaging', 'Enterprise Knowledge Teams'],
    faqs: [
      { q: 'Are our private documents used to train public models?', a: 'No. Private RAG systems retrieve only authorized internal context at query time.' },
    ],
  },

  'industrial-automation': {
    slug: 'industrial-automation',
    pillar: 'AUTOMATE',
    category: 'INDUSTRIAL IOT & SCADA',
    title: 'Industrial IoT & Automation',
    headline: 'Factory Telemetry, Textile NFC Workflows, PLC/SCADA & Agricultural LoRaWAN',
    intro: 'Connect plant machinery, PLCs, energy meters, and agricultural pumps to real-time OEE and fault alert dashboards—strictly separated from residential smart homes.',
    img: '/assets/img/services/industrial-iot.jpg',
    challenges: [
      'Manual shift registers hide real-time machine downtime and power waste.',
      'Isolated PLCs and remote borewell pumps lack central fault visibility.',
    ],
    solution: 'Edge gateways bridge sensors and supported PLCs (Modbus/OPC UA/LoRaWAN) over TLS MQTT/HTTP into PostgreSQL dashboards.',
    differentiators: ['Read-only safe PLC telemetry defaults', 'Local buffering during network drops', 'Distinct from residential smart home'],
    flows: [
      {
        id: 'iiot-flow',
        label: 'Industrial Telemetry Pipeline',
        subtitle: 'Sensors/PLCs → Edge Gateway → MQTT/HTTP → Ingestion → PostgreSQL → Dashboard & Alerts.',
        nodes: [
          { group: 'Field', title: 'Sensors & PLCs', sub: 'CT clamps, NFC readers, Modbus/OPC UA' },
          { group: 'Edge', title: 'Edge Gateway', sub: 'Local store-and-forward buffering' },
          { group: 'Ingest', title: 'IoT Backend', sub: 'Authenticated TLS uplinks & OEE calc' },
          { group: 'Monitor', title: 'Dashboard & Alerts', sub: 'Live uptime, kWh & fault alerts' },
        ],
      },
    ],
    techStack: {
      Field: ['Edge Gateways', 'Modbus / OPC UA (where supported)', 'LoRaWAN', 'NFC'],
      Backend: ['MQTT', 'HTTP REST', 'Node.js / Python', 'PostgreSQL'],
    },
    steps: [
      { step: '01', title: 'Site Audit', desc: 'Inspect panels, PLC ports & RF coverage.' },
      { step: '02', title: 'Gateway Spec', desc: 'Select sensors, edge nodes & wiring plan.' },
      { step: '03', title: 'Commission', desc: 'Install, calibrate thresholds & train staff.' },
    ],
    deliverables: [
      { category: 'Site Spec & Telemetry Build', items: ['Site assessment report', 'IoT backend & dashboard', 'Alert configuration'], output: 'Commissioned Telemetry System', optional: 'Industrial hardware, cabling & SIM/data plans' },
    ],
    security: ['Read-only PLC monitoring preserving safety interlocks', 'TLS device authentication & command logs'],
    industries: ['Textile Mills', 'Manufacturing Plants', 'Cold Storage', 'Agriculture & Farms'],
    faqs: [
      { q: 'Do we have to modify existing PLC safety wiring?', a: 'No. Telemetry reads exposed Modbus/OPC UA registers or parallel CT sensors without altering safety interlocks.' },
    ],
  },

  'home-automation': {
    slug: 'home-automation',
    pillar: 'AUTOMATE',
    category: 'SMART HOME (NEXOMATIC COLLABORATION)',
    title: 'Smart Home Automation',
    headline: 'Nexomatic – In Collaboration with DASA TECH: Smart Living. Stronger India.',
    intro: 'Residential smart lighting, switches, AC/TV IR control, curtains, smart gate, water tank automation, and safety sensors for Indian apartments and villas.',
    img: '/assets/img/services/home-automation.jpg',
    challenges: [
      'Forgotten ACs/geysers and water tank overflows waste electricity and water daily.',
      'Families want safety alerts for gas leaks, gates, and elderly parents.',
    ],
    solution: 'Through Nexomatic – In Collaboration with DASA TECH, we provide free site visits, retrofit modules, local hub scenes, and mobile control.',
    differentiators: ['Local switches work without internet', 'Retrofit-friendly installation', 'Starter to Luxury custom quotes'],
    flows: [
      {
        id: 'home-flow',
        label: 'Residential Smart Home Flow',
        subtitle: 'Devices/Sensors → Home Hub → Local Rules (Offline Ready) ↔ Remote App & Alerts.',
        nodes: [
          { group: 'Room', title: 'Switches & Sensors', sub: 'Lights, IR AC/TV, gas/smoke, water & gate' },
          { group: 'Core', title: 'Home Hub', sub: 'Executes local scenes & Nexomatic CCTV' },
          { group: 'Network', title: 'Local & Cloud Sync', sub: 'Wall switches work offline; remote needs net' },
          { group: 'App', title: 'Mobile & Kiosk UI', sub: 'Room control, family access & safety alerts' },
        ],
      },
    ],
    techStack: {
      Collaboration: ['Nexomatic – In Collaboration with DASA TECH'],
      Kits: ['Water Level Controller', 'Smart Gate', 'Nexomatic Hub CCTV', 'Room Kiosk'],
    },
    steps: [
      { step: '01', title: 'Free Site Visit', desc: 'Inspect switchboards, tank & gate.' },
      { step: '02', title: 'Room Plan', desc: 'Configure Starter/Essential/Living/Luxury.' },
      { step: '03', title: 'Install & Handover', desc: 'Clean setup, scenes & app training.' },
    ],
    deliverables: [
      { category: 'Site Plan & Configuration', items: ['Room-wise automation plan', 'Installed smart modules (per quote)', 'App scenes & user guide'], output: 'Live Smart Home Setup', optional: 'Hardware devices & electrical wiring per quotation' },
    ],
    security: ['Owner-controlled family permissions', 'Local wall-switch fallback during internet outages'],
    industries: ['1–3 BHK Apartments', '4+ BHK Villas', 'Homes with Elderly Parents'],
    faqs: [
      { q: 'Does it work if internet goes down?', a: 'Physical switches and supported local hub scenes work locally; remote out-of-home app access requires internet.' },
    ],
  },

  'ecommerce-development': {
    slug: 'ecommerce-development',
    pillar: 'GROW',
    category: 'DIGITAL COMMERCE',
    title: 'E-Commerce Development',
    headline: 'Branded Storefronts, Cart, Verified Payments, Order Management & Inventory Sync',
    intro: 'Own your customer relationships and checkout margins with a fast, mobile-first online store integrated with UPI payments and stock controls.',
    img: '/assets/img/services/ecommerce-development.jpg',
    challenges: [
      'Marketplace commissions reduce margins and hide customer repeat data.',
      'Disconnected store inventory causes overselling.',
    ],
    solution: 'We build conversion-ready catalogues, coupon engines, webhook-verified Razorpay/Stripe checkouts, and admin dispatch dashboards.',
    differentiators: ['Server-side payment verification', 'UPI-first mobile checkout', 'Zero marketplace commissions'],
    flows: [
      {
        id: 'ecom-flow',
        label: 'Commerce Transaction Flow',
        subtitle: 'Catalogue → Cart → Payment Webhook → Atomic Stock → Packing → Dispatch Alerts.',
        nodes: [
          { group: 'Store', title: 'Catalogue & Cart', sub: 'SKUs, variants, coupons & GST slabs' },
          { group: 'Pay', title: 'Payment Gateway', sub: 'UPI/cards with HMAC webhook verification' },
          { group: 'Fulfill', title: 'Orders & Stock', sub: 'Atomic inventory deduction & packing' },
          { group: 'Grow', title: 'Reports & Alerts', sub: 'Order notifications & sales analytics' },
        ],
      },
    ],
    techStack: {
      Frontend: ['React / Next.js', 'Tailwind CSS'],
      Backend: ['Node.js / PHP', 'PostgreSQL / MySQL'],
      Payments: ['Razorpay / Stripe Webhooks'],
    },
    steps: [
      { step: '01', title: 'Catalogue & Tax', desc: 'Define SKUs, variants & GST rules.' },
      { step: '02', title: 'Checkout & Admin', desc: 'Integrate payments, orders & stock.' },
      { step: '03', title: 'QA & Launch', desc: 'Test sandbox/live payments & SEO.' },
    ],
    deliverables: [
      { category: 'Storefront & Checkout', items: ['Responsive store UI', 'Verified payment webhooks', 'Order & admin dashboard'], output: 'Live SSL Storefront', optional: 'Gateway MDR fees, courier charges & hosting' },
    ],
    security: ['Offloaded PCI-aware payment checkout', 'Server-side total & tax validation'],
    industries: ['D2C Brands', 'FMCG & Food', 'Apparel & Retail', 'B2B Wholesale'],
    faqs: [
      { q: 'Are gateway transaction fees included?', a: 'No, gateway MDR charges and shipping courier fees are billed directly by your chosen provider.' },
    ],
  },

  'digital-marketing': {
    slug: 'digital-marketing',
    pillar: 'GROW',
    category: 'GROWTH, SEARCH & MEDIA',
    title: 'Digital Marketing & SEO/GEO',
    headline: 'Reels Production, SEO, GEO, AEO, AIO, SXO, Google Ads, Meta Ads & Analytics',
    intro: 'Combine commercial Reels & product shoots with modern search optimization (SEO, GEO, AEO, AIO, SXO) and transparent monthly reporting.',
    img: '/assets/img/services/digital-marketing.jpg',
    challenges: [
      'Posting graphics without search intent brings likes but zero enquiries.',
      'Opaque retainers hide ad budgets and on-location shoot travel costs.',
    ],
    solution: 'Structured 5-stage growth execution with clear Starter (₹18,000), Growth (₹29,000), and Premium (₹39,000/mo + GST) tiers—with ad spend and travel separate.',
    differentiators: ['Reels With vs. Without Shooting', 'All 5 search disciplines (SEO/GEO/AEO/AIO/SXO)', 'No guaranteed-ranking hype'],
    flows: [
      {
        id: 'dm-flow',
        label: 'Digital Growth Workflow',
        subtitle: 'Audit → Keyword & Content Plan → Reels & Creatives → SEO/GEO/AEO/AIO/SXO → Analytics.',
        nodes: [
          { group: 'Audit', title: 'Discovery & Audit', sub: 'Audience, keywords & competitor gaps' },
          { group: 'Studio', title: 'Reels & Creatives', sub: 'On-location shoots or motion graphics' },
          { group: 'Search', title: '5-Discipline Search', sub: 'SEO, GEO, AEO, AIO & SXO optimization' },
          { group: 'Measure', title: 'GA4 & Reporting', sub: 'Lead tracking & monthly KPI review' },
        ],
      },
    ],
    techStack: {
      Search: ['Google Search Console', 'GA4', 'JSON-LD Schema', 'XML Sitemaps'],
      Media: ['Reels Production', 'Google & Meta Ads', 'Google Business Profile'],
    },
    steps: [
      { step: '01', title: 'Discovery', desc: 'Business goals & market audit.' },
      { step: '02', title: 'Strategy', desc: 'Keywords, calendar & package sign-off.' },
      { step: '03', title: 'Execution', desc: 'Shoots, posters, SEO & campaigns.' },
      { step: '04', title: 'Reporting', desc: 'Monthly GA4 & Search Console review.' },
    ],
    deliverables: [
      { category: 'Creatives & SEO', items: ['Monthly Reels & branded posts', 'SEO audit, meta tags & sitemaps', 'Monthly performance report'], output: 'Scheduled Assets & KPI Report', optional: 'Ad spend budget & on-location shoot travel allowance are separate' },
    ],
    security: ['Client-owned analytics & ad accounts', 'Zero black-hat SEO or fake reviews'],
    industries: ['Retail & D2C', 'B2B Manufacturers', 'Hospitals & Clinics', 'Schools', 'Real Estate'],
    faqs: [
      { q: 'Is paid ad budget included in ₹18k / ₹29k / ₹39k packages?', a: 'No. Ad spend is paid separately directly to Google/Meta, and on-location shoot travel allowance is additional.' },
    ],
  },
};

// Slug aliases
SERVICES_DETAIL['mobile-app-development'] = SERVICES_DETAIL['web-mobile'];
SERVICES_DETAIL['iot-solutions'] = SERVICES_DETAIL['industrial-automation'];
SERVICES_DETAIL['erp-solutions'] = SERVICES_DETAIL['custom-erp'];
