import { Link, useParams } from 'react-router-dom';
import { ArrowRight, Check } from 'lucide-react';
import { INDUSTRIES_DETAIL } from '../data/industriesDetail';
import { INDUSTRIES_LIST } from '../data/siteData';
import { usePageSeo } from '../lib/seo';

export function IndustryDetailPage() {
  const { slug } = useParams();
  const ind = INDUSTRIES_DETAIL[slug || 'manufacturing'] || INDUSTRIES_DETAIL.manufacturing;

  usePageSeo(`${ind.name} Solutions | DASA TECH`, ind.overview);

  return (
    <main className="pt-16 sm:pt-20 bg-ivory text-ink">
      {/* Industry Switcher Bar */}
      <nav aria-label="Industries" className="border-b border-ink/10 bg-white">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-3 flex items-center gap-2 overflow-x-auto">
          {INDUSTRIES_LIST.map((item) => {
            const active = item.slug === ind.slug;
            return (
              <Link
                key={item.slug}
                to={`/industries/${item.slug}`}
                className={`px-3.5 py-1.5 rounded-studio font-mono text-xs shrink-0 border transition-colors ${
                  active ? 'bg-ink text-ivory border-ink' : 'bg-ivory text-ink/80 border-ink/15 hover:border-bronze'
                }`}
              >
                {item.name}
              </Link>
            );
          })}
        </div>
      </nav>

      <section className="bg-ink text-ivory py-14 sm:py-20 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-5">
          <span className="font-mono text-xs uppercase tracking-widest text-champagne">INDUSTRY SOLUTIONS</span>
          <h1 className="font-display font-extrabold text-3xl sm:text-5xl text-ivory max-w-4xl">{ind.name}</h1>
          <p className="text-champagne text-lg font-display font-semibold max-w-3xl">{ind.headline}</p>
          <p className="text-lavender text-base max-w-[65ch] leading-relaxed">{ind.overview}</p>
        </div>
      </section>

      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div className="lg:col-span-6 p-7 rounded-studio bg-white border border-ink/15 space-y-4">
          <span className="font-mono text-xs font-semibold uppercase text-logoCopper">INDUSTRY CHALLENGES</span>
          <h2 className="font-display font-bold text-2xl text-ink">Operational Bottlenecks</h2>
          <ul className="space-y-2.5 text-sm text-ink/85">
            {ind.challenges.map((c) => (
              <li key={c} className="flex items-start gap-2.5">
                <Check className="w-4 h-4 text-bronze mt-0.5 shrink-0" />
                <span>{c}</span>
              </li>
            ))}
          </ul>
          <div className="pt-3 border-t border-ink/10">
            <div className="font-mono text-[11px] font-semibold uppercase text-bronze mb-1">TYPICAL WORKFLOW</div>
            <p className="text-xs font-mono text-ink/80 leading-relaxed">{ind.workflows[0]}</p>
          </div>
        </div>

        <div className="lg:col-span-6 p-7 rounded-studio bg-white border border-ink/15 space-y-5">
          <span className="font-mono text-xs font-semibold uppercase text-bronze">RECOMMENDED ARCHITECTURE</span>
          <h2 className="font-display font-bold text-2xl text-ink">Relevant Services &amp; Platforms</h2>
          <div className="space-y-2.5">
            {ind.recommendedServices.map((s) => (
              <Link key={s.slug} to={`/services/${s.slug}`} className="p-3.5 rounded-studio bg-ivory border border-ink/15 hover:border-bronze flex items-center justify-between text-sm font-display font-semibold">
                <span>Service: {s.title}</span>
                <ArrowRight className="w-4 h-4 text-bronze" />
              </Link>
            ))}
            {ind.recommendedProducts.map((p) => (
              <Link key={p.slug} to={`/products/${p.slug}`} className="p-3.5 rounded-studio bg-ivory border border-ink/15 hover:border-bronze flex items-center justify-between text-sm font-display font-semibold">
                <span>Platform: {p.name}</span>
                <ArrowRight className="w-4 h-4 text-bronze" />
              </Link>
            ))}
          </div>
        </div>
      </section>
    </main>
  );
}
