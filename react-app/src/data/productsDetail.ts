import type { ProductStatus } from './siteData';

export interface ProductModule {
  name: string;
  tier: 'Core Built' | 'Optional / Scoped';
  desc: string;
  functions: string[];
}

export interface ProductDetail {
  slug: string;
  name: string;
  category: string;
  status: ProductStatus;
  externalUrl?: string;
  tagline: string;
  intro: string;
  img: string;
  challenges: string[];
  targetUsers: string[];
  overview: string;
  modules: ProductModule[];
  workflow: { step: string; title: string; desc: string }[];
  screenshots?: { src: string; caption: string; isReal: boolean }[];
  roles: { role: string; scope: string }[];
  integrations: string[];
  security: string[];
  deployment: string;
  faqs: { q: string; a: string }[];
  related: string[];
}

export const PRODUCTS_DETAIL: Record<string, ProductDetail> = {
  'dasa-expenses': {
    slug: 'dasa-expenses',
    name: 'DASA EXPENCES',
    category: 'Project Finance & Expense Management',
    status: 'Live',
    externalUrl: 'https://expense.dasatech.in',
    tagline: 'Quotation Revisions, Split Payments, Milestones & Project Expense Control',
    intro: 'A dedicated project financial management SaaS running at expense.dasatech.in—tracking every rupee from initial quotation revision through split-channel receipts, project expenses, and final handover.',
    img: '/assets/img/services/business-automation.jpg',
    challenges: [
      'Revised client quotations get lost across WhatsApp threads and renamed Word files.',
      'Split payments (part cash, part UPI, part bank transfer) cause reconciliation drift.',
      'Project-wise material and labour expenses blur true profit margins until after completion.',
    ],
    targetUsers: ['Software & Engineering Agencies', 'Interior & Turnkey Contractors', 'Automation Integrators', 'Service Businesses'],
    overview: 'DASA EXPENCES connects commercial quotations directly to active project ledgers, payment milestones, expense approvals, and verified handover records.',
    modules: [
      { name: 'Quotation & Revision Auditing', tier: 'Core Built', desc: 'Itemized quotes with GST, change orders, and Rev 0/1/2 history.', functions: ['Line-item GST calculations', 'Revision snapshots', '1-click project conversion'] },
      { name: 'Split Payment & Milestone Billing', tier: 'Core Built', desc: 'Record Cash + UPI + Bank receipts in one balanced transaction.', functions: ['100% milestone validation', 'Outstanding receivable balance', 'Signed receipt PDFs'] },
      { name: 'Project Expense & Handover Ledger', tier: 'Core Built', desc: 'Track project expenses, net profit, and verified completion records.', functions: ['Project-wise cost logging', 'Final settlement check', 'Handover completion archive'] },
    ],
    workflow: [
      { step: '01', title: 'Quotation', desc: 'Draft itemized quote with GST and revision tracking.' },
      { step: '02', title: 'Approval', desc: 'Client approves final revision and locks scope.' },
      { step: '03', title: 'Project', desc: 'Convert approved quote into an active tracked project.' },
      { step: '04', title: 'Advance', desc: 'Log advance receipt across cash, UPI, or bank.' },
      { step: '05', title: 'Milestones', desc: 'Track scheduled % or fixed stage invoices.' },
      { step: '06', title: 'Expenses', desc: 'Record vendor, material, and team project costs.' },
      { step: '07', title: 'Final Payment', desc: 'Reconcile remaining client balance.' },
      { step: '08', title: 'Handover', desc: 'Archive verified project completion & financial summary.' },
    ],
    roles: [
      { role: 'Business Owner / Admin', scope: 'Full quotation approval, profit & handover control' },
      { role: 'Accounts / Billing', scope: 'Split receipts, milestone invoices & expense verification' },
      { role: 'Project Lead', scope: 'Milestone progress & expense entry' },
    ],
    integrations: ['Live web SaaS at expense.dasatech.in', 'GST-ready PDF print formats'],
    security: ['Role-based financial permissions', 'Audit trail on quotation revisions & receipts', 'Encrypted HTTPS & database backups'],
    deployment: 'Cloud SaaS (expense.dasatech.in) or dedicated enterprise deployment.',
    faqs: [
      { q: 'Can I access the live DASA EXPENCES application right now?', a: 'Yes, DASA EXPENCES is live at https://expense.dasatech.in.' },
      { q: 'Does it support split Cash + UPI + Bank payments?', a: 'Yes, multi-method split receipts are balanced within a single transaction without double counting.' },
    ],
    related: ['finance-accounting', 'warehouse-erp'],
  },

  'pharmacy-erp': {
    slug: 'pharmacy-erp',
    name: 'DASA Pharmacy ERP (MedFlow / PharmaPulse)',
    category: 'Healthcare & Pharmacy Management',
    status: 'Live',
    externalUrl: 'https://pharmacy.dasatech.in/',
    tagline: 'Medicine Inventory, Batch & Expiry Tracking, Supplier Purchases & Counter Billing',
    intro: 'A specialized pharmacy management platform running at pharmacy.dasatech.in—built for retail pharmacies and clinical dispensaries managing batch expiry, purchases, returns, and GST billing.',
    img: '/assets/img/services/software-api-cloud.jpg',
    challenges: [
      'Expired or near-expiry medicine batches cause avoidable write-offs.',
      'Slow billing counters frustrate walk-in patients during peak hours.',
    ],
    targetUsers: ['Retail Pharmacies', 'Hospital Dispensaries', 'Medical Distributors'],
    overview: 'Manages medicine stock by batch and expiry, supplier purchase entries, counter sales, returns, stock alerts, and financial summaries.',
    modules: [
      { name: 'Medicine Batch & Expiry Control', tier: 'Core Built', desc: 'Track stock by batch number, MRP, purchase rate, and expiry date.', functions: ['FEFO expiry alerts', 'Rack/shelf mapping', 'Low-stock reorder alerts'] },
      { name: 'Billing, Purchases & Returns', tier: 'Core Built', desc: 'Fast counter billing alongside supplier purchase & return ledgers.', functions: ['Counter sales receipts', 'Supplier credit/return notes', 'Daily sales & GST summaries'] },
    ],
    workflow: [
      { step: '01', title: 'Supplier Purchase', desc: 'Log inward medicine batches, GST, and expiry dates.' },
      { step: '02', title: 'Stock Alerts', desc: 'Monitor near-expiry and minimum-stock thresholds.' },
      { step: '03', title: 'Counter Billing', desc: 'Bill patients quickly with batch-accurate deduction.' },
      { step: '04', title: 'Returns & Reports', desc: 'Process returns and export GST/sales summaries.' },
    ],
    roles: [
      { role: 'Pharmacist / Cashier', scope: 'Counter billing & stock lookup' },
      { role: 'Store Manager', scope: 'Supplier purchases, expiry returns & reports' },
    ],
    integrations: ['Live web app at pharmacy.dasatech.in', 'Thermal receipt & barcode scanner compatible'],
    security: ['Role-restricted discount & stock edits', 'Automated database backups'],
    deployment: 'Live at https://pharmacy.dasatech.in/ or dedicated multi-branch setup.',
    faqs: [
      { q: 'Where can we preview DASA Pharmacy ERP?', a: 'You can launch the live Pharmacy ERP directly at https://pharmacy.dasatech.in/.' },
    ],
    related: ['hospital-automation', 'warehouse-erp'],
  },

  'school-erp': {
    slug: 'school-erp',
    name: 'DASA EduCore Campus ERP',
    category: 'Education Management',
    status: 'Customisable platform',
    tagline: 'Student SIS, Admissions, Attendance, Fees, Examinations, Timetable & Reports',
    intro: 'A modular campus administration platform unifying student records, admissions, staff management, daily attendance, fee billing, and examination reporting.',
    img: '/assets/img/scholl-erp/img1.png',
    challenges: [
      'Student admission registers, attendance, and fee books live in disconnected files.',
      'Term fee concession tracking and report card publishing require heavy manual work.',
    ],
    targetUsers: ['K–12 Schools', 'Matriculation & CBSE Institutions', 'Colleges & Academies'],
    overview: 'Centralizes student information, office fee receipts, staff timetables, and exam results—with optional hardware/gateway add-ons scoped separately.',
    modules: [
      { name: 'Admissions, SIS & Attendance', tier: 'Core Built', desc: 'Digital student intake, class promotion, and daily attendance.', functions: ['Admission & student profiles', 'Staff & timetable records', 'Daily attendance summaries'] },
      { name: 'Fee Collection & Exams', tier: 'Core Built', desc: 'Term/transport fee receipts, mark entry, and report cards.', functions: ['Term fee slabs & concessions', 'Exam marks & GPA sheets', 'Printable PDF report cards'] },
      { name: 'Biometric / Bus GPS / Online Pay', tier: 'Optional / Scoped', desc: 'Hardware readers, GPS feeds, and UPI gateways integrated when scoped.', functions: ['Biometric gate attendance', 'Transport route GPS', 'Online parent fee portal'] },
    ],
    workflow: [
      { step: '01', title: 'Admission', desc: 'Capture enquiry and admit student into class/section.' },
      { step: '02', title: 'Attendance', desc: 'Record daily student and staff attendance.' },
      { step: '03', title: 'Fees', desc: 'Collect term/transport fees and issue receipts.' },
      { step: '04', title: 'Exams & Reports', desc: 'Publish marks, report cards, and management summaries.' },
    ],
    screenshots: [
      { src: '/assets/img/scholl-erp/img1.png', caption: 'EduCore Campus Executive & Admissions View (Application Screenshot)', isReal: true },
      { src: '/assets/img/scholl-erp/img2.png', caption: 'Student Information & Class Management (Application Screenshot)', isReal: true },
      { src: '/assets/img/scholl-erp/img3.png', caption: 'Fee Structure & Receipt Tracking (Application Screenshot)', isReal: true },
    ],
    roles: [
      { role: 'Principal / Management', scope: 'Campus summaries & concession approvals' },
      { role: 'Office & Accounts', scope: 'Admissions, fees, receipts & certificates' },
      { role: 'Teachers', scope: 'Attendance & exam mark entry' },
    ],
    integrations: ['CSV student data import', 'Optional UPI payment gateway & biometric/GPS hardware'],
    security: ['Teacher vs. office fee role isolation', 'Audit logs on fee concessions & mark edits'],
    deployment: 'Cloud or campus server deployment tailored to institution size.',
    faqs: [
      { q: 'Are biometric gates and bus GPS included by default?', a: 'Core SIS, Attendance, Fees, Timetables, and Exams are standard; biometric readers, GPS trackers, and online payment gateways are integrated when scoped.' },
    ],
    related: ['finance-accounting', 'dasa-expenses'],
  },

  'warehouse-erp': {
    slug: 'warehouse-erp',
    name: 'DASA WMS Hub',
    category: 'Warehouse & Logistics Management',
    status: 'Customisable platform',
    tagline: 'Warehouse Layout, Rack/Bin Mapping, Barcode Scanning, Picking, Packing & Dispatch',
    intro: 'Built for multi-godown distributors and manufacturing stores needing exact rack-and-bin stock accuracy from receiving through cycle counting.',
    img: '/assets/img/services/erp-warehouse-tablet.jpg',
    challenges: [
      'Unmapped racks cause picking delays and wrong-SKU shipments.',
      'Physical stock counts take days of manual tallying.',
    ],
    targetUsers: ['Wholesale Distributors', '3PL Warehouses', 'Factory Finished-Goods Stores'],
    overview: 'Tracks zones, racks, bins, inbound GRN, barcode/QR moves, FIFO/FEFO picking, packing verification, inter-depot transfers, and cycle counts.',
    modules: [
      { name: 'Layout, Racks & Bin Inventory', tier: 'Core Built', desc: 'Map zones, aisles, racks, and bin stock capacities.', functions: ['Multi-godown zone mapping', 'Batch & expiry bin tracking', 'Reorder level alerts'] },
      { name: 'Receiving, Picking & Dispatch', tier: 'Core Built', desc: 'PO-verified GRN, guided picking, packing scans & dispatch.', functions: ['Barcode/QR scan receiving', 'FIFO/FEFO pick-lists', 'Inter-warehouse transfers'] },
      { name: 'Cycle Counting & PDA App', tier: 'Optional / Scoped', desc: 'Blind bin audits and dedicated Android PDA sync.', functions: ['Rolling cycle count logs', 'Android handheld scanner sync'] },
    ],
    workflow: [
      { step: '01', title: 'Receiving (GRN)', desc: 'Verify inward goods against PO and print labels.' },
      { step: '02', title: 'Bin Put-Away', desc: 'Scan item into assigned rack and bin.' },
      { step: '03', title: 'Picking & Packing', desc: 'Pick by FIFO/FEFO sequence and scan-verify cartons.' },
      { step: '04', title: 'Dispatch & Cycle Count', desc: 'Confirm loading manifest and run rolling bin audits.' },
    ],
    roles: [
      { role: 'Receiving / Put-Away', scope: 'GRN intake & bin placement' },
      { role: 'Picker / Packer', scope: 'Pick-lists & packing verification' },
      { role: 'Warehouse Manager', scope: 'Zone setup, transfers & cycle count sign-off' },
    ],
    integrations: ['USB/Bluetooth barcode & QR scanners', 'Thermal label printers', 'Optional DASA ERP sync'],
    security: ['Manager-approved stock adjustments', 'Per-bin movement audit logs'],
    deployment: 'Web console + tablet/handheld interface on cloud or local server.',
    faqs: [
      { q: 'Can we start with standard barcode scanners?', a: 'Yes. Standard USB/Bluetooth barcode scanners and tablets work immediately without proprietary hardware lock-in.' },
    ],
    related: ['factory-erp', 'cold-storage-automation'],
  },

  'snapshare-social': {
    slug: 'snapshare-social',
    name: 'DASA SnapShare / SnapFlow',
    category: 'Photography Studio & Event Management',
    status: 'Customisable platform',
    tagline: 'Event Galleries, QR Access, Client Proofing, Studio Billing & AI Photo Search',
    intro: 'An event and studio platform built for photographers—combining client/event management, QR gallery sharing, digital proofing, studio billing, and AI photo search where enabled.',
    img: '/assets/img/snapshare/img1.png',
    challenges: [
      'Sharing generic Drive folders hurts studio presentation and guest discovery.',
      'Album selection over WhatsApp screenshots delays delivery by weeks.',
    ],
    targetUsers: ['Wedding Photography Studios', 'Corporate Event Agencies', 'Commercial Photo Houses'],
    overview: 'Organizes shoots, event QR galleries, client album shortlisting, milestone billing, and delivery unlock workflows.',
    modules: [
      { name: 'Event, Client & Studio Billing', tier: 'Core Built', desc: 'Manage shoots, contracts, packages, advances, and balances.', functions: ['Event & client schedules', 'Studio billing & receipts', 'Delivery checklist'] },
      { name: 'QR Galleries & Digital Proofing', tier: 'Core Built', desc: 'Branded QR event access and browser album selection.', functions: ['Venue QR landing pages', 'Watermarked client proofing', 'Filename shortlist export'] },
      { name: 'AI Selfie Photo Search', tier: 'Optional / Scoped', desc: 'Face-matching guest discovery when AI indexing is enabled.', functions: ['Selfie-based event lookup (when GPU/AI tier enabled)'] },
    ],
    workflow: [
      { step: '01', title: 'Book Event', desc: 'Create client event, contract, and advance receipt.' },
      { step: '02', title: 'Upload Gallery', desc: 'Upload edited photos into watermarked event albums.' },
      { step: '03', title: 'QR & Proofing', desc: 'Share QR access and collect client album selections.' },
      { step: '04', title: 'Billing & Delivery', desc: 'Settle final balance and unlock full-res downloads.' },
    ],
    screenshots: [
      { src: '/assets/img/snapshare/img1.png', caption: 'SnapShare Studio Event Hub (Application Screenshot)', isReal: true },
      { src: '/assets/img/snapshare/img2.jpeg', caption: 'QR Event Gallery Access Flow (Application Screenshot)', isReal: true },
      { src: '/assets/img/snapshare/img3.jpeg', caption: 'Client Album Selection & Proofing (Application Screenshot)', isReal: true },
    ],
    roles: [
      { role: 'Studio Owner', scope: 'Events, contracts, billing & storage' },
      { role: 'Editor', scope: 'Uploads, proofing exports & album prep' },
      { role: 'Client / Guest', scope: 'PIN/QR gallery browsing & photo shortlisting' },
    ],
    integrations: ['QR code generation', 'S3/MinIO-compatible object storage'],
    security: ['PIN-protected galleries & watermark controls', 'Signed media URLs'],
    deployment: 'Dedicated studio domain with S3-compatible object storage.',
    faqs: [
      { q: 'Is AI selfie search included in every deployment?', a: 'QR galleries, proofing, and studio billing are standard; AI face-matching search is enabled on GPU/AI-configured tiers.' },
    ],
    related: ['dasa-expenses', 'ecommerce-engine'],
  },

  'ecommerce-engine': {
    slug: 'ecommerce-engine',
    name: 'DASA CommerceEngine',
    category: 'E-Commerce & Retail Technology',
    status: 'Customisable platform',
    tagline: 'Branded Online Storefront, Cart, Checkout, Orders, Payments & Inventory',
    intro: 'A custom e-commerce platform giving retail and D2C brands full ownership of their product catalogue, checkout flow, customer database, and sales reports.',
    img: '/assets/img/services/ecommerce-development.jpg',
    challenges: [
      'High marketplace fees and generic templates limit repeat customer retention.',
      'Manual order confirmation and disconnected stock cause overselling.',
    ],
    targetUsers: ['D2C Brands', 'FMCG & Food Producers', 'Retailers & Wholesale Portals'],
    overview: 'Single-brand storefront with category/SKU management, cart, coupons, Razorpay/Stripe checkout, order tracking, and sales reporting (multi-vendor built only when scoped).',
    modules: [
      { name: 'Catalogue, Cart & Verified Checkout', tier: 'Core Built', desc: 'Variant SKUs, coupons, GST slabs, and webhook-verified payments.', functions: ['Product & category filters', 'UPI/card checkout', 'Coupon & shipping rules'] },
      { name: 'Order, Inventory & Sales Reports', tier: 'Core Built', desc: 'Order fulfillment states, stock deduction, and revenue reports.', functions: ['Order lifecycle tracking', 'Atomic stock updates', 'Admin sales summaries'] },
      { name: 'Multi-Vendor Seller Portal', tier: 'Optional / Scoped', desc: 'Built only when multi-vendor marketplace scope is contracted.', functions: ['Vendor onboarding & split settlements (custom scope)'] },
    ],
    workflow: [
      { step: '01', title: 'Catalogue', desc: 'Browse categories, variants, and offers.' },
      { step: '02', title: 'Cart & Pay', desc: 'Apply coupons and pay via verified gateway.' },
      { step: '03', title: 'Fulfill', desc: 'Deduct inventory, pack, and attach tracking.' },
    ],
    roles: [
      { role: 'Shopper', scope: 'Account, cart, checkout & order tracking' },
      { role: 'Store Admin', scope: 'SKUs, orders, offers & sales analytics' },
    ],
    integrations: ['Razorpay / Stripe webhooks', 'GA4 e-commerce events'],
    security: ['Server-side cart & tax verification', 'Offloaded gateway card/UPI handling'],
    deployment: 'Cloud storefront + admin console.',
    faqs: [
      { q: 'Does CommerceEngine include multi-vendor functionality out of the box?', a: 'Single-brand stores are standard; multi-vendor workflows are implemented only when explicitly scoped.' },
    ],
    related: ['warehouse-erp', 'dasa-expenses'],
  },

  'factory-erp': {
    slug: 'factory-erp',
    name: 'IoT Textile & Factory ERP',
    category: 'Textile & Manufacturing',
    status: 'Customisable platform',
    tagline: 'Yarn Lot Traceability, Production, 4-Point QC, Packing, Dispatch & GST Billing',
    intro: 'Tailored for spinning, weaving, dyeing, and manufacturing units—unifying purchase, raw material stock, production, quality control, packing, and billing.',
    img: '/textile-iot-erp.jpg',
    challenges: ['Yarn lot mixing across shifts', 'Unreconciled outward dyeing/sizing job-work wastage'],
    targetUsers: ['Textile Mills', 'Weaving & Garment Units', 'Engineering Manufacturers'],
    overview: 'Tracks yarn/raw materials through production, 4-point QC, packing, dispatch, and GST billing—with optional loom/NFC hardware telemetry.',
    modules: [
      { name: 'Yarn / Material Lot & BOM', tier: 'Core Built', desc: 'Lot-wise inward GRN, godown stock, and production issue.', functions: ['Lot/cone tracking', 'Job-work challan reconciliation', 'GST billing'] },
      { name: 'Optional Machine / NFC Telemetry', tier: 'Optional / Scoped', desc: 'Connect looms or NFC readers when shop-floor hardware is scoped.', functions: ['Loom stoppage telemetry', 'NFC bundle tracking'] },
    ],
    workflow: [
      { step: '01', title: 'Purchase', desc: 'Inward yarn/raw material lot GRN.' },
      { step: '02', title: 'Production', desc: 'Issue lots to weaving/manufacturing & job-work.' },
      { step: '03', title: 'QC & Pack', desc: '4-point inspection, roll/bale packing.' },
      { step: '04', title: 'Dispatch & Bill', desc: 'Challan, E-Way bill & GST invoice.' },
    ],
    roles: [
      { role: 'Store Keeper', scope: 'GRN & material issue' },
      { role: 'Supervisor', scope: 'Shift logs & QC' },
      { role: 'Accounts', scope: 'Dispatch & GST billing' },
    ],
    integrations: ['Barcode label printers', 'Optional PLC/NFC gateways'],
    security: ['Department RBAC', 'Audit trails & daily backups'],
    deployment: 'Cloud or plant server.',
    faqs: [{ q: 'Can we run it without IoT sensors first?', a: 'Yes, the software ERP runs standalone and hardware telemetry can be added later.' }],
    related: ['warehouse-erp', 'industrial-automation'],
  },

  'finance-accounting': {
    slug: 'finance-accounting',
    name: 'DASA LedgerFlow',
    category: 'Finance & Accounting',
    status: 'Customisable platform',
    tagline: 'Double-Entry General Ledger, Bank Statement Matching & GST Return Summaries',
    intro: 'Structured multi-branch accounting and GST billing built for distributors and manufacturers.',
    img: '/assets/img/services/crm-automation.jpg',
    challenges: ['Manual voucher reconciliation across branches', 'Delayed GST summary preparation'],
    targetUsers: ['SME Finance Teams', 'Multi-Branch Traders'],
    overview: 'Provides balanced double-entry vouchers, bank CSV/PDF matching, receivables ageing, and GSTR summaries.',
    modules: [
      { name: 'General Ledger & GST', tier: 'Core Built', desc: 'Journal, receipt, payment vouchers & GST exports.', functions: ['Double-entry balancing', 'Bank matching', '30/60/90-day ageing'] },
    ],
    workflow: [
      { step: '01', title: 'Opening Setup', desc: 'Chart of accounts & opening balances.' },
      { step: '02', title: 'Vouchers & Match', desc: 'Daily billing & bank statement reconciliation.' },
      { step: '03', title: 'GST & P&L', desc: 'Export GSTR summaries & branch P&L.' },
    ],
    roles: [{ role: 'Accounts', scope: 'Vouchers & bank matching' }, { role: 'Manager / CA', scope: 'Period lock & GST review' }],
    integrations: ['CSV/Excel bank imports', 'PDF tax invoices'],
    security: ['Creator vs. approver separation', 'Immutable audit logs'],
    deployment: 'Cloud or private server.',
    faqs: [{ q: 'Can opening balances be imported?', a: 'Yes, verified Excel trial balances can be imported during onboarding.' }],
    related: ['dasa-expenses', 'factory-erp'],
  },

  'home-automation': {
    slug: 'home-automation',
    name: 'DASA SmartHome Automation',
    category: 'Smart Home (Nexomatic Collaboration)',
    status: 'Customisable platform',
    tagline: 'Nexomatic – In Collaboration with DASA TECH: Switches, AC/TV, Tank, Gate & Safety',
    intro: 'Residential smart living delivered in collaboration with Nexomatic—combining local wall switches, energy awareness, water tank control, smart gates, and safety sensors.',
    img: '/assets/img/services/home-automation.jpg',
    challenges: ['High AC/geyser bills', 'Water tank overflows & forgotten gates', 'Elderly safety awareness'],
    targetUsers: ['1–3 BHK Apartments', '4+ BHK Villas', 'Existing Homes (Retrofit)'],
    overview: 'Local-first room controls paired with mobile remote access and Nexomatic Hub kits.',
    modules: [
      { name: 'Switches, Scenes & IR Climate', tier: 'Core Built', desc: 'Lights, fans, curtains, and AC/TV IR schedules.', functions: ['Retrofit switch modules', 'Local scenes (offline capable)'] },
      { name: 'Tank, Gate, CCTV & Safety Kits', tier: 'Optional / Scoped', desc: 'Ultrasonic tank cutoff, smart gate, CCTV & gas/smoke sensors.', functions: ['Overflow & dry-run cutoff', 'Gas/smoke & elderly alerts'] },
    ],
    workflow: [
      { step: '01', title: 'Site Visit', desc: 'Free on-site electrical & Wi-Fi survey.' },
      { step: '02', title: 'Install & App', desc: 'Clean retrofit setup & scene handover.' },
    ],
    roles: [{ role: 'Homeowner', scope: 'Full setup & family access' }, { role: 'Family', scope: 'Room switches & app scenes' }],
    integrations: ['Nexomatic Hub & Kiosk Tablet', 'Voice assistants (requires internet)'],
    security: ['Local switch fallback during internet drops', 'Family access controls'],
    deployment: 'On-site residential installation (Starter / Essential / Smart Living / Luxury).',
    faqs: [{ q: 'Does it work without internet?', a: 'Physical switches and supported local hub scenes work locally; remote out-of-home control requires internet.' }],
    related: ['industrial-automation', 'iot-telemetry'],
  },

  'industrial-automation': {
    slug: 'industrial-automation',
    name: 'DASA Industrial Automation',
    category: 'Smart Automation Solutions',
    status: 'Customisable platform',
    tagline: 'Machine OEE Telemetry, PLC/SCADA Gateways, Energy Metering & NFC Tracking',
    intro: 'Purpose-built factory telemetry connecting plant machines, supported PLCs, and kWh meters to live operational dashboards.',
    img: '/assets/img/services/industrial-iot.jpg',
    challenges: ['Unmeasured shift downtime', 'Isolated PLC islands'],
    targetUsers: ['Factories', 'Textile Mills', 'Engineering Plants'],
    overview: 'Non-intrusive read telemetry over MQTT/HTTP from edge gateways supporting Modbus/OPC UA where available.',
    modules: [
      { name: 'OEE & Energy Telemetry', tier: 'Core Built', desc: 'Run/idle tracking, kWh sub-metering, and fault alerts.', functions: ['Shift uptime charts', 'Edge buffering', 'ERP sync ready'] },
    ],
    workflow: [
      { step: '01', title: 'Panel Audit', desc: 'Inspect PLCs & electrical circuits.' },
      { step: '02', title: 'Gateway & Dashboard', desc: 'Install gateways & calibrate fault alerts.' },
    ],
    roles: [{ role: 'Supervisor', scope: 'Live machine status' }, { role: 'Engineer', scope: 'Thresholds & diagnostics' }],
    integrations: ['MQTT / HTTP APIs', 'Modbus / OPC UA where supported'],
    security: ['Read-only monitoring defaults', 'TLS gateway auth'],
    deployment: 'Plant edge gateways + cloud or local server.',
    faqs: [{ q: 'Are machine safety interlocks altered?', a: 'No, telemetry reads signals safely without modifying safety interlocks.' }],
    related: ['factory-erp', 'iot-telemetry'],
  },

  'hospital-automation': {
    slug: 'hospital-automation',
    name: 'DASA Hospital Automation',
    category: 'Smart Automation Solutions',
    status: 'Customisable platform',
    tagline: 'Nursing Station Call Desks, OT Environmental Logging & Ward Energy Control',
    intro: 'Local-LAN clinical workflow support for bedside nurse-call visibility and Operation Theatre temperature/humidity/pressure logging.',
    img: '/assets/img/services/ai-vision.jpg',
    challenges: ['Unlogged nurse-call response times', 'Manual OT clipboard temperature logs'],
    targetUsers: ['Hospitals', 'Surgical Centers', 'Diagnostic Clinics'],
    overview: 'Runs on internal hospital LANs for reliable ward alerts and continuous environmental audit logs.',
    modules: [
      { name: 'Nurse Call & OT Telemetry', tier: 'Core Built', desc: 'Nursing desk console & continuous OT temp/RH/DP logs.', functions: ['Response timestamp logs', 'Threshold alarms'] },
    ],
    workflow: [
      { step: '01', title: 'Zone Audit', desc: 'Map OTs, wards & nursing stations.' },
      { step: '02', title: 'Deploy & Log', desc: 'Commission sensors & daily log exports.' },
    ],
    roles: [{ role: 'Nursing Desk', scope: 'Ward call acknowledgement' }, { role: 'Facility Engineer', scope: 'OT telemetry & HVAC' }],
    integrations: ['Local LAN consoles', 'CSV/PDF environmental logs'],
    security: ['Internal LAN resilience', 'Immutable timestamped logs'],
    deployment: 'On-premise hospital LAN.',
    faqs: [{ q: 'Does it replace certified medical life-support equipment?', a: 'No, it is a monitoring and workflow support system alongside primary clinical equipment.' }],
    related: ['cold-storage-automation', 'pharmacy-erp'],
  },

  'cold-storage-automation': {
    slug: 'cold-storage-automation',
    name: 'DASA Cold Storage Automation',
    category: 'Smart Automation Solutions',
    status: 'Customisable platform',
    tagline: 'Sub-Zero Multi-Zone Telemetry, Door-Open Alarms & Defrost-Aware Alerts',
    intro: '24/7 chamber temperature monitoring, door-open timers, and audit log exports for cold storages, dairy chillers, and pharma stores.',
    img: '/assets/img/services/ecom-warehouse-dispatch.jpg',
    challenges: ['Overnight cooling trips', 'False alarms during scheduled defrost cycles'],
    targetUsers: ['Cold Storages', 'Dairy & Food Plants', 'Pharma Warehouses'],
    overview: 'UPS-backed edge gateways log calibrated chamber probes and alert operators immediately on genuine excursions.',
    modules: [
      { name: 'Thermal & Door Telemetry', tier: 'Core Built', desc: 'Multi-zone probes with defrost grace windows.', functions: ['Door-open alerts', 'PDF/CSV audit exports'] },
    ],
    workflow: [
      { step: '01', title: 'Chamber Map', desc: 'Place probes & door switches.' },
      { step: '02', title: 'Calibrate', desc: 'Set safe thermal bands & defrost windows.' },
    ],
    roles: [{ role: 'Operator', scope: 'Live chambers & alerts' }, { role: 'Quality Manager', scope: 'Audit exports' }],
    integrations: ['Sub-zero probes', 'Optional gas leak sensors'],
    security: ['Read-only probe telemetry', 'Immutable temperature logs'],
    deployment: 'On-site edge gateway + web/mobile dashboard.',
    faqs: [{ q: 'Will defrost cycles spam alerts?', a: 'No, configurable defrost grace windows prevent routine defrost false alarms.' }],
    related: ['warehouse-erp', 'industrial-automation'],
  },
};

// Slug aliases
PRODUCTS_DETAIL['expense-management'] = PRODUCTS_DETAIL['dasa-expenses'];
PRODUCTS_DETAIL['iot-telemetry'] = PRODUCTS_DETAIL['industrial-automation'];
PRODUCTS_DETAIL['office-automation'] = PRODUCTS_DETAIL['home-automation'];
PRODUCTS_DETAIL['hotel-automation'] = PRODUCTS_DETAIL['home-automation'];
PRODUCTS_DETAIL['agri-automation'] = PRODUCTS_DETAIL['industrial-automation'];
