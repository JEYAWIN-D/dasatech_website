import { Link } from 'react-router-dom';
import { ArrowRight, Check } from 'lucide-react';
import { SERVICES_LIST } from '../data/coreCatalog';
import { usePageSeo } from '../lib/seo';

export function ServicesPage() {
  usePageSeo(
    'Engineering Services — Custom Software, ERP, IoT & Growth | DASA TECH',
    'Explore DASA TECH services across Build, Automate, and Grow: Custom Software, ERP, Web & Mobile, AI Vision, Industrial IoT, Smart Home, E-Commerce, and Digital Marketing.'
  );

  return (
    <main className="pt-16 sm:pt-20 bg-ivory text-ink">
      {/* Header */}
      <section className="bg-ink text-ivory py-16 sm:py-24 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-5">
          <span className="font-mono text-xs uppercase tracking-widest text-champagne">BUILD • AUTOMATE • GROW</span>
          <h1 className="font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl text-ivory max-w-4xl leading-[1.08]">
            Engineering Services Built Around Operational Outcomes.
          </h1>
          <p className="text-lavender text-base sm:text-lg max-w-[65ch] leading-relaxed">
            Every engagement includes documented requirements, clear system architecture, categorized deliverables, and honest separation of included vs. optional third-party costs.
          </p>
        </div>
      </section>

      {/* Categorized Services Grid */}
      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 sm:py-24">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {SERVICES_LIST.map((srv) => (
            <Link
              key={srv.slug}
              to={`/services/${srv.slug}`}
              className="group rounded-studio bg-white border border-ink/15 hover:border-bronze transition-colors overflow-hidden flex flex-col justify-between"
            >
              <div>
                <div className="aspect-[16/10] bg-ink overflow-hidden">
                  <img
                    src={srv.img}
                    alt={srv.title}
                    loading="lazy"
                    className="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300"
                  />
                </div>
                <div className="p-6 space-y-3">
                  <div className="flex items-center justify-between gap-2">
                    <span className="font-mono text-[10px] font-semibold uppercase tracking-wider text-bronze">{srv.category}</span>
                    <span className="font-mono text-[10px] px-2 py-0.5 rounded bg-ivory border border-ink/15 text-ink">{srv.pillar}</span>
                  </div>
                  <h2 className="font-display font-bold text-xl text-ink group-hover:text-bronze transition-colors">
                    {srv.title}
                  </h2>
                  <p className="text-sm text-ink/75 leading-relaxed">{srv.headline}</p>
                </div>
              </div>

              <div className="px-6 pb-6 pt-3 border-t border-ink/10 space-y-3">
                <ul className="space-y-1">
                  {srv.deliverables.map((del) => (
                    <li key={del} className="flex items-center gap-2 text-xs text-ink/80">
                      <Check className="w-3.5 h-3.5 text-bronze shrink-0" />
                      <span>{del}</span>
                    </li>
                  ))}
                </ul>
                <div className="flex items-center gap-1.5 text-xs font-mono font-semibold text-bronze pt-1">
                  <span>Explore Architecture &amp; Deliverables</span>
                  <ArrowRight className="w-3.5 h-3.5" />
                </div>
              </div>
            </Link>
          ))}
        </div>
      </section>
    </main>
  );
}
