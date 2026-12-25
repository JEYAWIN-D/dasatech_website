export const CONTACT = {
  phoneDisplay: '+91 76399 30148',
  phoneHref: 'tel:+917639930148',
  whatsappNumber: '917639930148',
  signal: 'dasatech.99',
  signalHref: 'https://signal.me/#u/dasatech.99',
  location: 'Erode, Tamil Nadu, India',
  founder: 'Jeyawin D',
};

export interface ProblemKnot {
  id: string;
  num: string;
  problem: string;
  solution: string;
  strand: 'Build' | 'Automate' | 'Grow';
}

export const PROBLEM_KNOTS: ProblemKnot[] = [
  {
    id: 'billing',
    num: '01',
    problem: 'Manual billing and scattered spreadsheets',
    solution: 'One clean GST-ready ERP ledger where stock, purchase, and billing stay in sync across branches.',
    strand: 'Build',
  },
  {
    id: 'dues',
    num: '02',
    problem: 'Uncollected dues and expense leakage',
    solution: 'Real-time expense tracking, approval controls, and clear party-wise receivable reminders.',
    strand: 'Build',
  },
  {
    id: 'websites',
    num: '03',
    problem: 'Slow, outdated websites that lose enquiries',
    solution: 'Fast, mobile-first websites engineered to answer buyer questions and route enquiries directly.',
    strand: 'Build',
  },
  {
    id: 'factory',
    num: '04',
    problem: 'Factory floor blind spots',
    solution: 'Live machine monitoring, touchless NFC job tracking, and PLC/SCADA telemetry dashboards.',
    strand: 'Automate',
  },
  {
    id: 'home',
    num: '05',
    problem: 'High home power bills and safety worries',
    solution: 'Smart room controls, water-tank cutoffs, gate automation, and safety sensors with Nexomatic.',
    strand: 'Automate',
  },
  {
    id: 'enquiries',
    num: '06',
    problem: 'No steady flow of online enquiries',
    solution: 'Commercial Reels, search optimization, and measured ad campaigns that bring genuine leads.',
    strand: 'Grow',
  },
];

export interface StrandItem {
  id: 'build' | 'automate' | 'grow';
  name: string;
  color: string;
  summary: string;
  offerings: string[];
  note?: string;
  link: string;
}

export const THREE_STRANDS: StrandItem[] = [
  {
    id: 'build',
    name: 'Build',
    color: '#E8701A',
    summary: 'Software engineered around how your business actually runs, with zero per-seat fees.',
    offerings: [
      'Custom ERP platforms',
      'Business & corporate websites',
      'Android, iOS & Flutter mobile apps',
      'SaaS applications & API integrations',
      'AI & optical computer vision',
    ],
    link: '/services/software-development',
  },
  {
    id: 'automate',
    name: 'Automate',
    color: '#D9A441',
    summary: 'Physical machinery, farms, and homes connected cleanly to live controls and alerts.',
    offerings: [
      'Industrial IoT & machine telemetry',
      'NFC factory floor workflows',
      'PLC & SCADA integration',
      'Agricultural & smart pump automation',
      'Smart home automation with Nexomatic',
    ],
    link: '/services/iot-solutions',
  },
  {
    id: 'grow',
    name: 'Grow',
    color: '#C9576A',
    summary: 'Honest visibility across search, generative AI answers, social video, and paid campaigns.',
    offerings: [
      'Reels production & poster design',
      'SEO, GEO, AEO, AIO & SXO',
      'Local SEO & Google Business Profile',
      'Google Ads & Meta Ads',
    ],
    note: 'Plans from ₹18,000 + GST a month (ad spend and shoot travel separate).',
    link: '/digital-marketing',
  },
];

export interface ProductScreen {
  id: string;
  name: string;
  category: string;
  summary: string;
  image: string;
  href: string;
  external?: boolean;
}

export const PRODUCTS_WEAVE: ProductScreen[] = [
  {
    id: 'expenses',
    name: 'Expenses',
    category: 'FinOps SaaS',
    summary: 'Project expense tracking, multi-level approvals, and budget clarity in real time.',
    image: '/assets/img/services/business-automation.jpg',
    href: 'https://expense.dasatech.in',
    external: true,
  },
  {
    id: 'pharmacy-erp',
    name: 'Pharmacy ERP',
    category: 'Healthcare',
    summary: 'Batch expiry alerts, fast counter billing, GST returns, and multi-store stock.',
    image: '/images/dasa-pharmacy-erp.jpg',
    href: 'https://pharmacy.dasatech.in/',
    external: true,
  },
  {
    id: 'school-erp',
    name: 'School ERP',
    category: 'Education',
    summary: 'Admissions, attendance, term fees, transport routes, and examination reports.',
    image: '/assets/img/services/erp-warehouse-tablet.jpg',
    href: '/products/school-erp',
  },
  {
    id: 'warehouse-wms',
    name: 'Warehouse WMS',
    category: 'Logistics',
    summary: 'Godown bin tracking, barcode dispatch, and live stock movement ledgers.',
    image: '/textile-iot-erp.jpg',
    href: '/products/warehouse-erp',
  },
  {
    id: 'snapflow-studio-ai',
    name: 'SnapFlow Studio AI',
    category: 'AI & Media',
    summary: 'High-speed photo sorting and client delivery powered by computer vision.',
    image: '/assets/img/services/ai-vision.jpg',
    href: '/products/snapshare-social',
  },
  {
    id: 'commerce-engine',
    name: 'Commerce Engine',
    category: 'E-Commerce',
    summary: 'Custom online storefront with UPI checkout, order workflow, and inventory sync.',
    image: '/assets/img/services/ecommerce-development.jpg',
    href: '/products/ecommerce-engine',
  },
];

export interface ClientBolt {
  id: string;
  name: string;
  industry: string;
  logo: string;
  problem: string;
  built: string;
  screenshot: string;
}

export const CLIENT_BOLTS: ClientBolt[] = [
  {
    id: 'nandhi-cattle-feeds',
    name: 'Nandhi Cattle Feeds',
    industry: 'Agro-industrial manufacturing',
    logo: '/assets/img/customers/nandhi-cattle-feeds.jpg',
    problem: 'Grain intake, feed formulation recipes, and dealer credit were tracked across separate registers.',
    built: 'Batch production and dealer supply chain ERP with weighbridge intake and GST billing.',
    screenshot: '/textile-iot-erp.jpg',
  },
  {
    id: 'ltc-gingelly-oil',
    name: 'LTC Gingelly Oil',
    industry: 'Edible oils & FMCG',
    logo: '/assets/img/customers/ltc-gingelly-oil.jpg',
    problem: 'Sesame crushing yields, lab purity logs, and distributor dispatches lacked batch traceability.',
    built: 'Cold-pressed extraction and distribution ERP with barcode lot tracking.',
    screenshot: '/assets/img/services/erp-warehouse-tablet.jpg',
  },
  {
    id: 'apc-agro-foods',
    name: 'APC Agro Food Products',
    industry: 'Grain milling & export',
    logo: '/assets/img/customers/apc-agro-foods.jpg',
    problem: 'Milling yield variance and multi-branch supermarket deliveries took hours to reconcile.',
    built: 'Grain milling and multi-branch distribution engine with automated E-Way bills.',
    screenshot: '/smart-garment-iot-factory.jpg',
  },
  {
    id: 'msm-ghee',
    name: 'MSM Ghee',
    industry: 'Dairy & FMCG (since 1973)',
    logo: '/assets/img/customers/msm-group.png',
    problem: 'Milk fat testing, ghee clarification temperatures, and multi-state dispatch ran in silos.',
    built: 'Batch traceability and FMCG distribution ERP uniting procurement and consolidated ledgers.',
    screenshot: '/assets/img/services/business-automation.jpg',
  },
  {
    id: 'kitco',
    name: 'KITCO',
    industry: 'Global trade & expo',
    logo: '/assets/img/customers/kitco.jpg',
    problem: 'International delegation registrations and B2B member profiles were managed manually.',
    built: 'Trade summit portal, searchable member directory, and delegate badge generation.',
    screenshot: '/assets/img/services/website-development.jpg',
  },
  {
    id: 'dhanvanthiri-foods',
    name: 'Dhanvanthiri Foods',
    industry: 'Food manufacturing & spices',
    logo: '/assets/img/customers/dhanvanthiri-foods.png',
    problem: 'Raw ingredient batches, recipe packaging, and wholesale GST billing needed one system.',
    built: 'Food processing and wholesale billing ERP with stock ageing alerts.',
    screenshot: '/assets/img/services/ecommerce-development.jpg',
  },
];

export const WORK_STITCHES = [
  { step: '01', title: 'Discovery', desc: 'We sit with your team, map how stock, billing, or machines run today, and spot the bottlenecks.' },
  { step: '02', title: 'Architecture', desc: 'We design the database, user roles, screen flows, and hardware bridges before writing code.' },
  { step: '03', title: 'Build and QA', desc: 'We ship working milestones, test with real numbers, and verify every edge case.' },
  { step: '04', title: 'Launch and support', desc: 'We train your staff, configure backups, and stay directly reachable when you need changes.' },
];

export const WHY_US_POINTS = [
  { title: 'Work directly with founder Jeyawin D', desc: 'No layers of account managers between your problem and the engineer solving it.' },
  { title: 'No per-seat fees', desc: 'Add factory supervisors, billing counters, or branch staff without recurring user-license penalties.' },
  { title: 'One partner for software, automation and growth', desc: 'Your ERP, floor sensors, website, and search visibility work as one connected system.' },
  { title: 'Honest reporting', desc: 'Clear scope, transparent optional costs, and real numbers—never inflated claims.' },
];

export const HOME_FAQS = [
  { q: 'How quickly can we start a custom software or ERP project?', a: 'We begin with a focused discovery session in Erode or over a call on +91 76399 30148, followed by a written scope and architecture plan.' },
  { q: 'Do you charge per-user monthly license fees for Custom ERP?', a: 'No. Our custom ERP deployments are built without per-seat penalties so your whole team can use the system.' },
  { q: 'Can you connect our existing factory machines or PLCs?', a: 'Yes, where your hardware supports standard interfaces such as Modbus, OPC UA, or parallel sensors, we connect them safely to live dashboards.' },
  { q: 'How does smart home automation work with Nexomatic?', a: 'Nexomatic – In Collaboration with DASA TECH provides residential smart switches, water-level cutoffs, smart gates, CCTV, and safety sensors, starting with a free site visit.' },
  { q: 'What is included in Digital Marketing plans from ₹18,000 + GST?', a: 'Monthly plans cover strategy, Reels, posters, and search optimization by tier. Paid ad budgets and on-location shoot travel allowances are billed separately.' },
];

export const TEAM_MEMBERS = [
  {
    name: 'Jeyawin D',
    role: 'Founder & Chief Executive Officer',
    badge: 'FOUNDER & CEO',
    img: '/assets/img/team-3d/jeyawin.jpg',
    bio: 'Visionary technologist and enterprise systems architect leading DASA TECH from Erode, Tamil Nadu across custom ERPs, AI vision, industrial IoT, and digital growth.',
    skills: ['Enterprise Architecture', 'Custom ERP', 'Cloud Infrastructure', 'Industrial IoT'],
  },
  {
    name: 'Karthick',
    role: 'IOT',
    badge: 'IOT',
    img: '/assets/img/team-3d/karthick.jpg?v=2',
    bio: 'Director at Nexomatic and strategic collaborator with DASA TECH. Leading intelligent industrial automation, smart robotics, and connected hardware solutions bridging software with physical production lines.',
    skills: ['Industrial Automation', 'IoT Architecture', 'Smart Factory Systems', 'Embedded Hardware'],
  },
  {
    name: 'Mithul PR',
    role: 'Founding Engineer & Architecture Lead',
    badge: 'ARCHITECTURE LEAD',
    img: '/assets/img/team-3d/mithul.jpg?v=2',
    bio: 'Lead systems engineer specializing in high-concurrency backend architectures, AI computer vision pipelines, and resilient cloud infrastructure.',
    skills: ['System Architecture', 'AI Computer Vision', 'PostgreSQL', 'Cloud DevOps'],
  },
  {
    name: 'Naveen',
    role: 'UI/UX & Frontend Lead',
    badge: 'DESIGN & UI',
    img: '/assets/img/team-3d/naveen.jpg?v=2',
    bio: 'Designs crisp, intuitive enterprise user experiences and high-density operational interfaces for POS, clinical, and FinOps applications.',
    skills: ['UI/UX Systems', 'Design Tokens', 'Tailwind CSS', 'Interactive Prototyping'],
  },
  {
    name: 'Rubitha',
    role: 'Full-Stack Developer',
    badge: 'FULL STACK ARCHITECT & ENGINEER',
    img: '/assets/img/team-3d/rubitha.jpg?v=2',
    bio: 'Full-Stack Developer specialized in building scalable web applications from frontend UI to backend architecture. Passionate about translating complex business logic into clean, efficient code.',
    skills: ['Scalable Web Apps', 'Frontend UI', 'Backend Architecture', 'High-Performance APIs'],
  },
  {
    name: 'Sanofia',
    role: 'MERN Stack Developer',
    badge: 'MERN STACK',
    img: '/assets/img/team-3d/sanofia.jpg?v=2',
    bio: 'MERN Stack Developer engineering full-stack MongoDB, Express.js, React, and Node.js applications with responsive UIs, RESTful APIs, and scalable cloud-ready workflows.',
    skills: ['MongoDB', 'Express.js', 'React.js', 'Node.js'],
  },
];
