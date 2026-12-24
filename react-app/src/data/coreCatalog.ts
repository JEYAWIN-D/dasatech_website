import type { ProductStatus } from './siteData';

export interface TeamMember {
  name: string;
  role: string;
  badge: string;
  img: string;
  bio: string;
  skills: string[];
}

export interface ServiceSummary {
  slug: string;
  pillar: 'BUILD' | 'AUTOMATE' | 'GROW';
  category: string;
  title: string;
  headline: string;
  img: string;
  deliverables: string[];
}

export interface ProductSummary {
  slug: string;
  group: 'Business Operations Suites' | 'Smart Automation Solutions' | 'Standalone Platforms';
  category: string;
  name: string;
  status: ProductStatus;
  tagline: string;
  img: string;
  capabilities: [string, string, string];
  externalUrl?: string;
}

export const TEAM_MEMBERS: TeamMember[] = [
  {
    name: 'Jeyawin D',
    role: 'Founder & Chief Executive Officer',
    badge: 'FOUNDER & CEO',
    img: '/assets/img/team-3d/jeyawin.jpg',
    bio: 'Systems architect leading DASA TECH in Erode, Tamil Nadu across custom ERPs, industrial IoT, AI computer vision, and digital growth.',
    skills: ['Enterprise Architecture', 'Custom ERP', 'Cloud Infrastructure', 'Industrial IoT'],
  },
  {
    name: 'Karthick',
    role: 'IoT & Industrial Automation Lead',
    badge: 'IOT & COLLABORATION',
    img: '/assets/img/team-3d/karthick.jpg',
    bio: 'Director at Nexomatic and strategic collaborator with DASA TECH on industrial automation and connected hardware deployments.',
    skills: ['Industrial Automation', 'IoT Architecture', 'Smart Factory Systems', 'Embedded Hardware'],
  },
  {
    name: 'Mithul PR',
    role: 'Founding Engineer & Architecture Lead',
    badge: 'ARCHITECTURE LEAD',
    img: '/assets/img/team-3d/mithul.jpg',
    bio: 'Lead systems engineer focusing on high-concurrency backend architectures, AI computer vision pipelines, and relational data design.',
    skills: ['System Architecture', 'AI Computer Vision', 'PostgreSQL', 'Cloud DevOps'],
  },
  {
    name: 'Naveen',
    role: 'UI/UX & Frontend Lead',
    badge: 'DESIGN & UI',
    img: '/assets/img/team-3d/naveen.jpg',
    bio: 'Designs clean enterprise interfaces and structured operational dashboards across web and mobile applications.',
    skills: ['UI/UX Systems', 'Design Tokens', 'Tailwind CSS', 'Interactive Prototyping'],
  },
  {
    name: 'Rubitha',
    role: 'Full-Stack Developer',
    badge: 'FULL-STACK ENGINEER',
    img: '/assets/img/team-3d/rubitha.jpg',
    bio: 'Builds scalable web applications from frontend user interfaces to backend REST APIs and business logic workflows.',
    skills: ['Scalable Web Apps', 'Frontend UI', 'Backend Architecture', 'REST APIs'],
  },
  {
    name: 'Sanofia',
    role: 'MERN Stack Developer',
    badge: 'MERN STACK',
    img: '/assets/img/team-3d/sanofia.jpg',
    bio: 'Engineers full-stack MongoDB, Express.js, React, and Node.js applications with responsive interfaces and cloud-ready workflows.',
    skills: ['MongoDB', 'Express.js', 'React.js', 'Node.js'],
  },
];

export const SERVICES_LIST: ServiceSummary[] = [
  {
    slug: 'software-development',
    pillar: 'BUILD',
    category: 'SOFTWARE ENGINEERING',
    title: 'Custom Software & SaaS Development',
    headline: 'Bespoke enterprise web apps, SaaS platforms, REST APIs, and legacy modernization.',
    img: '/assets/img/services/software-development.jpg',
    deliverables: ['SRS & Functional Specs', 'Database Schema & APIs', 'RBAC & QA Testing'],
  },
  {
    slug: 'custom-erp',
    pillar: 'BUILD',
    category: 'ENTERPRISE RESOURCE PLANNING',
    title: 'Custom ERP Development',
    headline: 'Modular Manufacturing, Textile, School, Pharmacy & Multi-Branch ERP platforms.',
    img: '/assets/img/services/erp-warehouse-tablet.jpg',
    deliverables: ['Role & Permission Matrix', 'Workflow & Ledger Engine', 'GST Reports & Training'],
  },
  {
    slug: 'website-development',
    pillar: 'BUILD',
    category: 'WEB & DIGITAL PRESENCE',
    title: 'Website Development',
    headline: 'High-converting corporate websites, CMS platforms, and landing pages.',
    img: '/assets/img/services/website-development.jpg',
    deliverables: ['Sitemap & UI/UX Design', 'Responsive Codebase', 'SEO Schema & Forms'],
  },
  {
    slug: 'web-mobile',
    pillar: 'BUILD',
    category: 'MOBILE ENGINEERING',
    title: 'Mobile App Development',
    headline: 'Android, iOS, and Flutter cross-platform business apps with offline sync.',
    img: '/assets/img/services/mobile-apps.jpg',
    deliverables: ['Mobile UI/UX Prototype', 'APK/AAB & IPA Builds', 'Store Submission Support'],
  },
  {
    slug: 'ai-solutions',
    pillar: 'BUILD',
    category: 'ARTIFICIAL INTELLIGENCE',
    title: 'AI & Computer Vision Engineering',
    headline: 'Optical quality inspection on edge cameras and private enterprise RAG assistants.',
    img: '/assets/img/services/ai-vision.jpg',
    deliverables: ['Feasibility Benchmark', 'Trained Inference Service', 'ERP/Dashboard Integration'],
  },
  {
    slug: 'iot-solutions',
    pillar: 'AUTOMATE',
    category: 'INDUSTRIAL IOT & SCADA',
    title: 'Industrial IoT & Automation',
    headline: 'Factory telemetry, textile NFC workflows, PLC/SCADA gateways, and agricultural LoRa.',
    img: '/assets/img/services/industrial-iot.jpg',
    deliverables: ['Site & Hardware Spec', 'MQTT/HTTP Telemetry Backend', 'OEE Dashboards & Alerts'],
  },
  {
    slug: 'home-automation',
    pillar: 'AUTOMATE',
    category: 'SMART HOME (NEXOMATIC COLLABORATION)',
    title: 'Smart Home Automation',
    headline: 'Nexomatic – In Collaboration with DASA TECH for residential switches, gates & safety.',
    img: '/assets/img/services/home-automation.jpg',
    deliverables: ['Free Site Assessment', 'Room-Wise Configuration', 'App & Scene Handover'],
  },
  {
    slug: 'ecommerce-development',
    pillar: 'GROW',
    category: 'DIGITAL COMMERCE',
    title: 'E-Commerce Development',
    headline: 'Branded online storefronts, UPI/card checkout webhooks, and inventory control.',
    img: '/assets/img/services/ecommerce-development.jpg',
    deliverables: ['Storefront & SKU Setup', 'Verified Payment Checkout', 'Order & Admin Panel'],
  },
  {
    slug: 'digital-marketing',
    pillar: 'GROW',
    category: 'GROWTH, SEARCH & MEDIA',
    title: 'Digital Marketing & SEO/GEO',
    headline: 'Reels production, SEO, GEO, AEO, AIO, SXO, Google Ads, Meta Ads & analytics.',
    img: '/assets/img/services/digital-marketing.jpg',
    deliverables: ['Reels & Brand Posters', 'SEO/GEO Audit & Sitemaps', 'Monthly KPI Reports'],
  },
];

export const PRODUCTS_LIST: ProductSummary[] = [
  {
    slug: 'dasa-expenses',
    group: 'Standalone Platforms',
    category: 'Project FinOps SaaS',
    name: 'DASA EXPENCES',
    status: 'Live',
    tagline: 'Quotation revisions, split-channel payment reconciliation, milestones, and project expense tracking.',
    img: '/assets/img/services/business-automation.jpg',
    capabilities: ['Versioned GST Quotations', 'Split Cash/UPI/Bank Receipts', 'Milestone & Handover Ledgers'],
    externalUrl: 'https://expense.dasatech.in',
  },
  {
    slug: 'pharmacy-erp',
    group: 'Business Operations Suites',
    category: 'Healthcare & Pharma',
    name: 'DASA Pharmacy ERP',
    status: 'Live',
    tagline: 'Keyboard-first POS billing, FEFO batch expiry prevention, and GST return automation.',
    img: '/assets/img/services/software-api-cloud.jpg',
    capabilities: ['FEFO Expiry & Batch Control', 'Fast Counter POS Billing', 'Supplier & GST Summaries'],
    externalUrl: 'https://pharmacy.dasatech.in/',
  },
  {
    slug: 'factory-erp',
    group: 'Business Operations Suites',
    category: 'Textile & Manufacturing',
    name: 'IoT Textile & Factory ERP',
    status: 'Customisable platform',
    tagline: 'Yarn lot traceability, shift production, 4-point QC, job-work challans, and GST dispatch.',
    img: '/assets/img/services/industrial-iot.jpg',
    capabilities: ['Yarn Lot & BOM Tracking', '4-Point QC & Job-Work', 'Optional Loom/NFC Telemetry'],
  },
  {
    slug: 'warehouse-erp',
    group: 'Business Operations Suites',
    category: 'Logistics & Supply Chain',
    name: 'DASA WMS Hub',
    status: 'Customisable platform',
    tagline: 'Rack & bin location mapping, barcode/QR picking, packing verification, and cycle counts.',
    img: '/assets/img/services/erp-warehouse-tablet.jpg',
    capabilities: ['Rack & Bin Mapping', 'FIFO/FEFO Wave Picking', 'Scan-Verified Dispatch'],
  },
  {
    slug: 'school-erp',
    group: 'Business Operations Suites',
    category: 'Education & Academics',
    name: 'DASA EduCore Campus ERP',
    status: 'Customisable platform',
    tagline: 'Admissions, student SIS, attendance, fee receipts, timetables, exams, and transport.',
    img: '/assets/img/services/web-uiux-studio.jpg',
    capabilities: ['Student SIS & Admissions', 'Term Fee & Concession Billing', 'Exams & Report Cards'],
  },
  {
    slug: 'snapshare-social',
    group: 'Standalone Platforms',
    category: 'Photography & Events',
    name: 'DASA SnapShare / SnapFlow',
    status: 'Customisable platform',
    tagline: 'Event QR galleries, client album proofing, studio billing, and optional AI face search.',
    img: '/assets/img/services/dm-product-shoot.jpg',
    capabilities: ['QR Event Galleries', 'Client Album Proofing', 'Studio Billing & AI Search'],
  },
  {
    slug: 'ecommerce-engine',
    group: 'Business Operations Suites',
    category: 'E-Commerce & Retail',
    name: 'DASA CommerceEngine',
    status: 'Customisable platform',
    tagline: 'Branded online storefront, coupons, verified UPI/card checkout, and order tracking.',
    img: '/assets/img/services/ecommerce-development.jpg',
    capabilities: ['SKU & Variant Catalogue', 'Webhook-Verified Checkout', 'Order & Stock Control'],
  },
  {
    slug: 'finance-accounting',
    group: 'Business Operations Suites',
    category: 'Finance & Accounting',
    name: 'DASA LedgerFlow',
    status: 'Customisable platform',
    tagline: 'Double-entry general ledger, bank statement matching, receivables ageing, and GST exports.',
    img: '/assets/img/services/crm-automation.jpg',
    capabilities: ['Double-Entry Ledgers', 'Bank Statement Matching', 'GSTR-1 & 3B Summaries'],
  },
  {
    slug: 'home-automation',
    group: 'Smart Automation Solutions',
    category: 'Residential (Nexomatic Collaboration)',
    name: 'DASA SmartHome Automation',
    status: 'Customisable platform',
    tagline: 'Retrofit smart switches, AC/TV IR, curtains, water tank, smart gate, and safety sensors.',
    img: '/assets/img/services/home-automation.jpg',
    capabilities: ['Local Wall & Scene Control', 'Water Tank & Gate Kits', 'Gas, Smoke & Elderly Alerts'],
  },
  {
    slug: 'industrial-automation',
    group: 'Smart Automation Solutions',
    category: 'Factory & Plant Telemetry',
    name: 'DASA Industrial Automation',
    status: 'Customisable platform',
    tagline: 'Machine OEE telemetry, PLC/Modbus gateways, energy sub-metering, and NFC tracking.',
    img: '/assets/img/services/industrial-iot.jpg',
    capabilities: ['Machine Run/Idle OEE', 'kWh & Power Factor Logs', 'Safe Read-Only PLC Bridge'],
  },
  {
    slug: 'hospital-automation',
    group: 'Smart Automation Solutions',
    category: 'Healthcare Facilities',
    name: 'DASA Hospital Automation',
    status: 'Customisable platform',
    tagline: 'Nursing station call desks, OT environmental telemetry, and ward HVAC scheduling.',
    img: '/assets/img/services/ai-vision.jpg',
    capabilities: ['Nurse-Call Desk Logs', 'OT Temp/RH/DP Monitoring', 'Local Hospital LAN Alerts'],
  },
  {
    slug: 'cold-storage-automation',
    group: 'Smart Automation Solutions',
    category: 'Cold-Chain & Dairy',
    name: 'DASA Cold Storage Automation',
    status: 'Customisable platform',
    tagline: 'Sub-zero multi-zone temperature logging, door-open alarms, and compressor load tracking.',
    img: '/assets/img/services/ecom-warehouse-dispatch.jpg',
    capabilities: ['Multi-Zone Sub-Zero Probes', 'Defrost-Aware Alarms', 'Audit Temperature Exports'],
  },
];
