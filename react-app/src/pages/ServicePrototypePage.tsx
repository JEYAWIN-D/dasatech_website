import { useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, Check, Shield, Layers, Phone } from 'lucide-react';
import { SITE_CONTACT } from '../data/siteData';

const ARCHITECTURE_LAYERS = [
  { id: '01', name: 'Role-Scoped UI', desc: 'Department screens for stores, production, accounts, and HR.', comm: 'HTTPS JSON APIs' },
  { id: '02', name: 'API & RBAC Gateway', desc: 'Validates tokens, branch permissions, and GST formats.', comm: 'Parameterized DB calls' },
  { id: '03', name: 'Workflow & Ledger Engine', desc: 'Enforces multi-level PO approvals and atomic stock moves.', comm: 'ACID transactions' },
  { id: '04', name: 'Audit, Reports & Backups', desc: 'Immutable activity logs, MIS views, and encrypted snapshots.', comm: 'Scheduled storage' },
];

const DELIVERABLES = [
  { title: 'ERP Analysis & RBAC Matrix', output: 'Signed-off SRS & Role Permission Matrix', items: ['Department workflow audit', 'Module specification', 'Approval limit rules'] },
  { title: 'Database & Workflow Schema', output: 'Normalized ERD & Migration Rules', items: ['Relational ledger design', 'Stock movement state rules', 'Master import templates'] },
  { title: 'Application & Reporting Build', output: 'Live Multi-Module Web ERP', items: ['Responsive ERP modules', 'REST API layer', 'GST print formats & MIS'] },
  { title: 'QA, Training & Recovery', output: 'Verified Release & Backup Setup', items: ['UAT test checklist', 'Staff onboarding guide', 'Automated backup config'] },
];

export function ServicePrototypePage() {
  const [openFaq, setOpenFaq] = useState<number | null>(0);
  const faqs = [
    { q: 'Can the ERP be tailored to manufacturing, textile, or school workflows?', a: 'Yes. Modules and approval rules are configured around your exact operational stages during Discovery.' },
    { q: 'Are source code ownership and cloud hosting included by default?', a: 'IP handover, hosting, and ongoing maintenance terms are itemized clearly in the approved quotation.' },
  ];

  return (
    <main className="pt-16 sm:pt-20 bg-ivory text-ink">
      {/* Breadcrumb */}
      <nav aria-label="Breadcrumb" className="border-b border-ink/10 bg-white">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-3 text-xs font-mono flex items-center gap-2 text-ink/70">
          <Link to="/" className="hover:text-bronze">Home</Link>
          <span>/</span>
          <span>Services</span>
          <span>/</span>
          <span className="text-ink font-semibold">Custom ERP &amp; Enterprise Software</span>
        </div>
      </nav>

      {/* Split Hero */}
      <section className="bg-ink text-ivory py-16 sm:py-24 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div className="lg:col-span-6 space-y-5">
            <span className="font-mono text-xs uppercase tracking-widest text-champagne">STAGE 2 SERVICE PROTOTYPE • BUILD PILLAR</span>
            <h1 className="font-display font-extrabold text-3xl sm:text-5xl text-ivory leading-tight">
              Custom ERP &amp; Enterprise Software
            </h1>
            <p className="text-lavender text-base sm:text-lg leading-relaxed max-w-[60ch]">
              Replace fragmented spreadsheets and rigid per-seat tools with an ACID-compliant, role-based ERP engineered around your procurement, inventory, production, and GST billing rules.
            </p>
            <div className="flex flex-wrap gap-3 pt-2">
              <Link to="/contact" className="px-6 py-3.5 rounded-studio bg-champagne text-ink font-display font-bold text-sm inline-flex items-center gap-2">
                <span>Discuss Your Project</span>
                <ArrowRight className="w-4 h-4" />
              </Link>
              <a href={SITE_CONTACT.phoneHref} className="px-5 py-3.5 rounded-studio border border-champagne/40 text-ivory font-mono text-sm inline-flex items-center gap-2">
                <Phone className="w-4 h-4 text-champagne" />
                <span>{SITE_CONTACT.phoneDisplay}</span>
              </a>
            </div>
          </div>
          <div className="lg:col-span-6 rounded-studio overflow-hidden border border-champagne/25 aspect-[16/10]">
            <img src="/assets/img/services/erp-warehouse-tablet.jpg" alt="Custom ERP operations dashboard" className="w-full h-full object-cover" />
          </div>
        </div>
      </section>

      {/* Architecture Blueprint (Responsive 360px -> Desktop) */}
      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 sm:py-24 space-y-8">
        <div className="space-y-2 max-w-2xl">
          <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">EXPLORE ARCHITECTURE</span>
          <h2 className="font-display font-bold text-3xl text-ink">Layered ERP System Blueprint</h2>
        </div>

        <div className="rounded-lg bg-ink text-ivory p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 border border-champagne/25">
          {ARCHITECTURE_LAYERS.map((ly) => (
            <div key={ly.id} className="p-5 rounded-studio bg-charcoal border border-white/10 space-y-2">
              <div className="flex items-center justify-between font-mono text-xs text-champagne">
                <span>LAYER {ly.id}</span>
                <Layers className="w-4 h-4" />
              </div>
              <h3 className="font-display font-bold text-base text-ivory">{ly.name}</h3>
              <p className="text-xs text-lavender/90 leading-relaxed">{ly.desc}</p>
              <div className="pt-2 border-t border-white/10 font-mono text-[11px] text-champagne">{ly.comm}</div>
            </div>
          ))}
        </div>
      </section>

      {/* Categorized Deliverables */}
      <section className="bg-white border-y border-ink/10 py-16 sm:py-24">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-8">
          <div className="space-y-2">
            <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">DELIVERABLES</span>
            <h2 className="font-display font-bold text-3xl text-ink">Tangible Project Outputs</h2>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            {DELIVERABLES.map((d) => (
              <div key={d.title} className="p-6 rounded-studio bg-ivory border border-ink/15 space-y-4">
                <div className="flex items-center justify-between gap-2">
                  <h3 className="font-display font-bold text-lg text-ink">{d.title}</h3>
                  <Shield className="w-4 h-4 text-bronze shrink-0" />
                </div>
                <ul className="space-y-1.5">
                  {d.items.map((it) => (
                    <li key={it} className="flex items-center gap-2 text-sm text-ink/85">
                      <Check className="w-4 h-4 text-bronze shrink-0" />
                      <span>{it}</span>
                    </li>
                  ))}
                </ul>
                <div className="pt-3 border-t border-ink/10 font-mono text-xs text-bronze font-semibold">
                  Output: {d.output}
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* FAQs */}
      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 space-y-6">
        <h2 className="font-display font-bold text-2xl sm:text-3xl text-ink">Frequently Asked Questions</h2>
        <div className="space-y-3 max-w-3xl">
          {faqs.map((fq, idx) => (
            <div key={fq.q} className="rounded-studio bg-white border border-ink/15">
              <button
                type="button"
                onClick={() => setOpenFaq(openFaq === idx ? null : idx)}
                className="w-full p-5 text-left font-display font-semibold text-base text-ink flex items-center justify-between gap-4"
              >
                <span>{fq.q}</span>
                <span className="font-mono text-bronze">{openFaq === idx ? '−' : '+'}</span>
              </button>
              {openFaq === idx && (
                <p className="px-5 pb-5 text-sm text-ink/80 leading-relaxed">{fq.a}</p>
              )}
            </div>
          ))}
        </div>
      </section>
    </main>
  );
}
