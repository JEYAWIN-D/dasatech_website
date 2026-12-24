export interface IndustrySpec {
  slug: string;
  name: string;
  headline: string;
  overview: string;
  challenges: string[];
  workflows: string[];
  recommendedServices: { slug: string; title: string }[];
  recommendedProducts: { slug: string; name: string }[];
}

export const INDUSTRIES_DETAIL: Record<string, IndustrySpec> = {
  manufacturing: {
    slug: 'manufacturing',
    name: 'Manufacturing & Engineering',
    headline: 'BOM, Production Planning, Quality Control, Packing & Machine Telemetry',
    overview: 'Connects inward raw material GRN, shop-floor work orders, quality inspection, finished goods packing, and GST dispatch with optional machine OEE monitoring.',
    challenges: ['Disconnected Excel BOMs and shift registers', 'Delayed raw material reorder visibility', 'Unmonitored machine idle time'],
    workflows: ['Purchase → Raw Material Stock → Production Planning → Manufacturing → QC → Packing → Dispatch → GST Billing'],
    recommendedServices: [
      { slug: 'custom-erp', title: 'Custom ERP & Enterprise Software' },
      { slug: 'industrial-automation', title: 'Industrial IoT & Automation' },
    ],
    recommendedProducts: [
      { slug: 'factory-erp', name: 'IoT Textile & Factory ERP' },
      { slug: 'warehouse-erp', name: 'DASA WMS Hub' },
    ],
  },
  textile: {
    slug: 'textile',
    name: 'Textile & Garment Units',
    headline: 'Yarn Lot Traceability, Weaving/Dyeing Job-Work, 4-Point QC & Dispatch',
    overview: 'Engineered for South India spinning, weaving, sizing, dyeing, and garment facilities needing cone/bale lot tracking and outward job-work reconciliation.',
    challenges: ['Mixed yarn dye lots across shifts', 'Unreconciled sizing/dyeing shrinkage and wastage', 'Manual piece-rate bundle slips'],
    workflows: ['Purchase → Yarn Lot Stock → Production / Job-Work → 4-Point QC → Packing → Dispatch → GST Billing'],
    recommendedServices: [
      { slug: 'custom-erp', title: 'Custom ERP & Enterprise Software' },
      { slug: 'industrial-automation', title: 'Industrial IoT & Automation' },
    ],
    recommendedProducts: [{ slug: 'factory-erp', name: 'IoT Textile & Factory ERP' }],
  },
  healthcare: {
    slug: 'healthcare',
    name: 'Healthcare & Pharmacy',
    headline: 'Medicine Batch/Expiry Billing, Ward Nurse-Call & OT Environmental Telemetry',
    overview: 'Supports retail pharmacies with FEFO batch billing and hospitals with local-LAN nursing station alerts and OT temperature/humidity monitoring.',
    challenges: ['Near-expiry medicine write-offs', 'Manual OT clipboard temperature logs', 'Unlogged nurse-call response times'],
    workflows: ['Supplier Purchase → Batch/FEFO Stock → Counter Billing / OT Telemetry → Compliance Exports'],
    recommendedServices: [{ slug: 'custom-erp', title: 'Custom ERP & Enterprise Software' }],
    recommendedProducts: [
      { slug: 'pharmacy-erp', name: 'DASA Pharmacy ERP' },
      { slug: 'hospital-automation', name: 'DASA Hospital Automation' },
    ],
  },
  education: {
    slug: 'education',
    name: 'Education & Campuses',
    headline: 'Admissions, Student Information, Attendance, Term Fees & Exam Results',
    overview: 'Unifies school and college administration from student admission and daily attendance to fee receipts, timetables, and printable report cards.',
    challenges: ['Fragmented admission and fee books', 'Manual term concession reconciliation', 'Slow report card generation'],
    workflows: ['Admission → Student SIS → Staff & Attendance → Fees & Transport → Examinations → Reports'],
    recommendedServices: [
      { slug: 'custom-erp', title: 'Custom ERP & Enterprise Software' },
      { slug: 'website-development', title: 'Website Development' },
    ],
    recommendedProducts: [{ slug: 'school-erp', name: 'DASA EduCore Campus ERP' }],
  },
  logistics: {
    slug: 'logistics',
    name: 'Logistics & Warehousing',
    headline: 'Rack & Bin Mapping, Barcode/QR Picking, Packing & Cold-Chain Monitoring',
    overview: 'Provides multi-godown visibility across zones, racks, and bins alongside FIFO/FEFO picking and sub-zero cold storage chamber telemetry.',
    challenges: ['Misplaced pallets across aisles', 'Wrong-SKU manual dispatches', 'Overnight cold-room cooling trips'],
    workflows: ['Inbound GRN → Bin Put-Away → Barcode Picking → Packing Scan → Dispatch → Cycle Count'],
    recommendedServices: [{ slug: 'software-development', title: 'Custom Software & SaaS Development' }],
    recommendedProducts: [
      { slug: 'warehouse-erp', name: 'DASA WMS Hub' },
      { slug: 'cold-storage-automation', name: 'DASA Cold Storage Automation' },
    ],
  },
  retail: {
    slug: 'retail',
    name: 'Retail & E-Commerce',
    headline: 'Branded Online Storefronts, Verified UPI Checkout & Digital Growth',
    overview: 'Helps retail and D2C brands launch owned online storefronts backed by verified payment webhooks, stock sync, and SEO/Reels marketing.',
    challenges: ['Marketplace commission erosion', 'Overselling disconnected counter stock', 'Low organic search visibility'],
    workflows: ['Product Catalogue → Cart & Coupons → Verified Payment → Order Packing → Dispatch & SEO'],
    recommendedServices: [
      { slug: 'ecommerce-development', title: 'E-Commerce Development' },
      { slug: 'digital-marketing', title: 'Digital Marketing & SEO/GEO' },
    ],
    recommendedProducts: [
      { slug: 'ecommerce-engine', name: 'DASA CommerceEngine' },
      { slug: 'dasa-expenses', name: 'DASA EXPENCES' },
    ],
  },
  agriculture: {
    slug: 'agriculture',
    name: 'Agriculture & Cold Storage',
    headline: 'Smart Borewell Pump Protection, Drip Valve Scheduling & Cold-Chain Probes',
    overview: 'Protects submersible motors from dry-run and phase faults while monitoring multi-zone cold storage chambers with defrost-aware alarms.',
    challenges: ['Midnight trips to toggle farm pumps', 'Motor burnouts from phase/dry-run faults', 'Perishable spoilage in cold rooms'],
    workflows: ['Field/Chamber Sensors → Edge Controller → Threshold Protection → Mobile Alerts & Logs'],
    recommendedServices: [{ slug: 'industrial-automation', title: 'Industrial IoT & Automation' }],
    recommendedProducts: [
      { slug: 'cold-storage-automation', name: 'DASA Cold Storage Automation' },
      { slug: 'industrial-automation', name: 'DASA Industrial Automation' },
    ],
  },
  residential: {
    slug: 'residential',
    name: 'Residential Smart Homes',
    headline: 'Nexomatic – In Collaboration with DASA TECH: Lighting, Climate, Tank & Gate',
    overview: 'Retrofit and new-build smart home automation for 1–4+ BHK homes—keeping tactile wall switches and local scenes working even during internet drops.',
    challenges: ['Standby AC/geyser power waste', 'Water tank overflows & open gates', 'Elderly safety monitoring'],
    workflows: ['Free Site Visit → Room-Wise Module Plan → Clean Retrofit Install → App & Scene Handover'],
    recommendedServices: [{ slug: 'home-automation', title: 'Smart Home Automation' }],
    recommendedProducts: [{ slug: 'home-automation', name: 'DASA SmartHome Automation' }],
  },
};
