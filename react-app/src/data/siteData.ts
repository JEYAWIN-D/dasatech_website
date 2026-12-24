export type ProductStatus = 'Live' | 'Customisable platform' | 'In development' | 'Concept';

export interface NavServiceItem {
  slug: string;
  title: string;
  pillar: 'BUILD' | 'AUTOMATE' | 'GROW';
  summary: string;
}

export interface NavProductItem {
  slug: string;
  name: string;
  category: string;
  status: ProductStatus;
  externalUrl?: string;
}

export const SITE_CONTACT = {
  company: 'DASA TECH Software Solutions',
  city: 'Erode, Tamil Nadu, India',
  phoneDisplay: '+91 76399 30148',
  phoneHref: 'tel:+917639930148',
  whatsappBase: 'https://wa.me/917639930148',
  signalHandle: '@dasatech.99',
  signalHref: 'https://signal.me/#u/dasatech.99',
};

export const SERVICES_NAV: NavServiceItem[] = [
  { slug: 'custom-erp', title: 'Custom ERP & Enterprise Software', pillar: 'BUILD', summary: 'Modular multi-branch ERP, RBAC, and relational ledgers.' },
  { slug: 'software-development', title: 'Software & API Engineering', pillar: 'BUILD', summary: 'Web apps, SaaS platforms, APIs, and legacy modernization.' },
  { slug: 'web-mobile', title: 'Web & Mobile App Development', pillar: 'BUILD', summary: 'Responsive corporate sites, Android, iOS, and Flutter apps.' },
  { slug: 'ai-solutions', title: 'AI & Computer Vision', pillar: 'BUILD', summary: 'Optical inspection pipelines and private enterprise RAG.' },
  { slug: 'industrial-automation', title: 'Industrial IoT & Automation', pillar: 'AUTOMATE', summary: 'Factory telemetry, PLC/SCADA gateways, and agricultural LoRa.' },
  { slug: 'home-automation', title: 'Smart Home Automation', pillar: 'AUTOMATE', summary: 'Nexomatic collaboration for residential living & safety.' },
  { slug: 'ecommerce-development', title: 'E-Commerce Development', pillar: 'GROW', summary: 'Branded storefronts, checkout webhooks, and inventory sync.' },
  { slug: 'digital-marketing', title: 'Digital Marketing & SEO/GEO', pillar: 'GROW', summary: 'Reels production, SEO, GEO, AEO, AIO, SXO, and ads.' },
];

export const PRODUCTS_NAV: NavProductItem[] = [
  { slug: 'dasa-expenses', name: 'DASA EXPENCES', category: 'Project FinOps SaaS', status: 'Live', externalUrl: 'https://expense.dasatech.in' },
  { slug: 'pharmacy-erp', name: 'DASA Pharmacy ERP', category: 'Healthcare & Pharma', status: 'Live', externalUrl: 'https://pharmacy.dasatech.in/' },
  { slug: 'school-erp', name: 'DASA EduCore Campus ERP', category: 'Education', status: 'Customisable platform' },
  { slug: 'warehouse-erp', name: 'DASA WMS Hub', category: 'Logistics & Supply Chain', status: 'Customisable platform' },
  { slug: 'snapshare-social', name: 'DASA SnapShare / SnapFlow', category: 'Photography & Events', status: 'Customisable platform' },
  { slug: 'ecommerce-engine', name: 'DASA CommerceEngine', category: 'E-Commerce & Retail', status: 'Customisable platform' },
  { slug: 'factory-erp', name: 'IoT Textile & Factory ERP', category: 'Manufacturing & Textile', status: 'Customisable platform' },
  { slug: 'finance-accounting', name: 'DASA LedgerFlow', category: 'Finance & Accounting', status: 'Customisable platform' },
];

export const PROBLEMS_INDEX = [
  { code: '01', problem: 'Disconnected spreadsheets & Tally silos across branches', solution: 'Centralized Custom ERP', to: '/services/custom-erp' },
  { code: '02', problem: 'Manual quotation revisions, split payments & project leakages', solution: 'DASA EXPENCES FinOps', to: '/products/dasa-expenses' },
  { code: '03', problem: 'Zero real-time visibility into factory machines or farm pumps', solution: 'Industrial IoT Telemetry', to: '/services/iot-solutions' },
  { code: '04', problem: 'Outdated websites & low visibility on Google or AI search', solution: 'SEO, GEO, AEO & Web Engineering', to: '/services/digital-marketing' },
  { code: '05', problem: 'Warehouse picking errors & unmapped rack inventory', solution: 'DASA WMS Hub', to: '/products/warehouse-erp' },
];

export const ENGINEERING_PROCESS = [
  { step: '01', title: 'Discovery', desc: 'Understand business bottlenecks, users, and operational constraints.' },
  { step: '02', title: 'Architecture', desc: 'Define database schemas, API contracts, security, and hosting.' },
  { step: '03', title: 'Design', desc: 'Craft clean wireframes and accessible desktop/mobile interfaces.' },
  { step: '04', title: 'Build', desc: 'Develop modular frontend, backend, and hardware integrations.' },
  { step: '05', title: 'Test', desc: 'Verify functional flows, security rules, and responsive breakpoints.' },
  { step: '06', title: 'Launch', desc: 'Deploy to hardened production with backups and documentation.' },
  { step: '07', title: 'Support', desc: 'Monitor uptime and evolve modules alongside business growth.' },
];

export const INDUSTRIES_LIST = [
  { slug: 'manufacturing', name: 'Manufacturing', focus: 'BOM, production planning, QC & machine telemetry' },
  { slug: 'textile', name: 'Textile & Garments', focus: 'Yarn lot tracking, weaving/dyeing job-work & NFC' },
  { slug: 'healthcare', name: 'Healthcare & Pharmacy', focus: 'Clinical billing, FEFO expiry & OT telemetry' },
  { slug: 'education', name: 'Education', focus: 'Admissions, SIS, fee receipts, exams & timetables' },
  { slug: 'logistics', name: 'Logistics & Warehousing', focus: 'Rack/bin mapping, barcode picking & dispatch' },
  { slug: 'retail', name: 'Retail & E-Commerce', focus: 'Branded storefronts, UPI checkout & stock sync' },
  { slug: 'agriculture', name: 'Agriculture & Cold Storage', focus: 'Pump protection, LoRaWAN & sub-zero monitoring' },
  { slug: 'residential', name: 'Residential Smart Homes', focus: 'Nexomatic collaboration for lighting, safety & gates' },
];
