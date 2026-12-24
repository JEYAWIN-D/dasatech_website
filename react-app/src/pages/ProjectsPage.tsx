import { Link } from 'react-router-dom';
import { ArrowUpRight, ArrowRight, ShieldAlert } from 'lucide-react';
import { usePageSeo } from '../lib/seo';

export function ProjectsPage() {
  usePageSeo(
    'Portfolio & Reference Architectures | DASA TECH',
    'Inspect DASA TECH live proprietary platforms and reference engineering architectures across ERP, industrial automation, and cloud systems.'
  );

  return (
    <main className="pt-16 sm:pt-20 bg-ivory text-ink">
      <section className="bg-ink text-ivory py-16 sm:py-24 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-5">
          <span className="font-mono text-xs uppercase tracking-widest text-champagne">PORTFOLIO &amp; CASE STUDIES</span>
          <h1 className="font-display font-extrabold text-4xl sm:text-5xl text-ivory max-w-4xl">
            Live Platforms &amp; Reference Engineering Work.
          </h1>
          <p className="text-lavender text-base sm:text-lg max-w-[65ch]">
            In line with our strict accuracy policy, only verified live platforms are shown below while client-specific case studies await written publication approval.
          </p>
        </div>
      </section>

      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 space-y-10">
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div className="p-7 rounded-studio bg-white border border-ink/15 space-y-4">
            <span className="font-mono text-[11px] px-2.5 py-0.5 rounded bg-ivory border border-ink/15 text-bronze font-semibold">VERIFIED LIVE PLATFORM</span>
            <h2 className="font-display font-bold text-2xl text-ink">DASA EXPENCES (Project FinOps)</h2>
            <p className="text-sm text-ink/80 leading-relaxed">
              Live project finance platform managing itemized quotation revisions, split-channel receipts, payment milestones, and handover ledgers.
            </p>
            <div className="flex flex-wrap gap-4 pt-2">
              <a href="https://expense.dasatech.in" target="_blank" rel="noopener noreferrer" className="text-xs font-mono font-semibold text-bronze hover:underline inline-flex items-center gap-1">
                <span>expense.dasatech.in</span>
                <ArrowUpRight className="w-3.5 h-3.5" />
              </a>
              <Link to="/products/dasa-expenses" className="text-xs font-mono text-ink hover:underline inline-flex items-center gap-1">
                <span>View Architecture</span>
                <ArrowRight className="w-3.5 h-3.5" />
              </Link>
            </div>
          </div>

          <div className="p-7 rounded-studio bg-white border border-ink/15 space-y-4">
            <span className="font-mono text-[11px] px-2.5 py-0.5 rounded bg-ivory border border-ink/15 text-bronze font-semibold">VERIFIED LIVE PLATFORM</span>
            <h2 className="font-display font-bold text-2xl text-ink">DASA Pharmacy ERP</h2>
            <p className="text-sm text-ink/80 leading-relaxed">
              Live pharmacy management platform handling batch/expiry medicine inventory, supplier purchases, returns, and counter billing.
            </p>
            <div className="flex flex-wrap gap-4 pt-2">
              <a href="https://pharmacy.dasatech.in/" target="_blank" rel="noopener noreferrer" className="text-xs font-mono font-semibold text-bronze hover:underline inline-flex items-center gap-1">
                <span>pharmacy.dasatech.in</span>
                <ArrowUpRight className="w-3.5 h-3.5" />
              </a>
              <Link to="/products/pharmacy-erp" className="text-xs font-mono text-ink hover:underline inline-flex items-center gap-1">
                <span>View Architecture</span>
                <ArrowRight className="w-3.5 h-3.5" />
              </Link>
            </div>
          </div>
        </div>

        {/* Truth & Integrity Notice for Unconfirmed Client Case Studies */}
        <div className="p-6 rounded-studio bg-white border border-bronze/35 flex items-start gap-3.5">
          <ShieldAlert className="w-5 h-5 text-bronze shrink-0 mt-0.5" />
          <div className="space-y-1">
            <div className="font-display font-bold text-base text-ink">Client Case Studies — Pending Section 0 Approval</div>
            <p className="text-sm text-ink/80 leading-relaxed">
              Specific third-party client deployment metrics from the legacy site were intentionally withheld here until written client publication consent and verified outcome figures are confirmed in Section 0.
            </p>
          </div>
        </div>
      </section>
    </main>
  );
}
