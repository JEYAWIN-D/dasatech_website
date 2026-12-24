export interface BlogPost {
  slug: string;
  title: string;
  excerpt: string;
  category: string;
  author: string;
  publishedAt: string;
  readTime: string;
  img: string;
  sections: { heading: string; body: string }[];
}

export const BLOG_POSTS: BlogPost[] = [
  {
    slug: 'current-erp-situation-south-india',
    title: 'The Current State of ERP in South India: Why Traditional Systems Are Failing and the Shift Toward Custom Cloud-IoT Architectures',
    excerpt: 'An engineering analysis of why manufacturing, textile, school, and retail businesses across Tamil Nadu are moving from fragmented desktop files to modular web ERPs.',
    category: 'Enterprise ERP',
    author: 'Jeyawin D',
    publishedAt: '2026-11-10',
    readTime: '8 min read',
    img: '/assets/img/services/erp-warehouse-tablet.jpg',
    sections: [
      {
        heading: '1. The Fragmented Spreadsheet & Single-PC Bottleneck',
        body: 'Across Erode, Tirupur, Coimbatore, and Madurai, many mid-sized factories and distributors still split accounting, godown stock, and shift production across disconnected Excel files and single-user desktop tools. Owners wait until evening or week-end just to reconcile stock balances and party dues.',
      },
      {
        heading: '2. Why Per-Seat SaaS & Rigid Templates Struggle',
        body: 'Generic global ERPs often charge steep per-user licenses that discourage companies from giving floor supervisors, storekeepers, and branch staff direct system access. Meanwhile, rigid templates fail to model textile job-work shrinkage, split cash/UPI/bank receipts, or Indian GST rules cleanly.',
      },
      {
        heading: '3. Modular Relational ERPs with Clear Audit Trails',
        body: 'Modern browser-based ERPs built on ACID relational databases (PostgreSQL/MySQL) let businesses start with Inventory and GST Billing, enforce role-based approvals, and add Production, QC, or optional PLC/NFC telemetry when ready.',
      },
    ],
  },
  {
    slug: 'seo-geo-aeo-aio-sxo-explained',
    title: 'Understanding SEO, GEO, AEO, AIO & SXO: How Modern Search Discovery Works Together',
    excerpt: 'A practical guide for business owners on how traditional search rankings, generative AI answers, structured schema, and landing-page UX connect to enquiries.',
    category: 'Digital Growth',
    author: 'DASA TECH Engineering Team',
    publishedAt: '2026-12-22',
    readTime: '6 min read',
    img: '/assets/img/services/dm-seo-analytics.jpg',
    sections: [
      {
        heading: '1. Beyond Keywords Alone',
        body: 'While traditional SEO focuses on crawlability, sitemaps, and search intent, modern buyers also ask direct questions to voice assistants and generative AI tools. Clear factual service definitions, honest scope explanations, and structured JSON-LD schema help both search engines and AI systems interpret your business accurately.',
      },
      {
        heading: '2. Why SXO Closes the Loop',
        body: 'Search Experience Optimization (SXO) ensures that once a buyer clicks through on mobile, the page loads fast, answers their question without hype, and offers frictionless click-to-call, WhatsApp, and validated enquiry forms.',
      },
    ],
  },
];
