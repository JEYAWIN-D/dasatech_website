import { useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, ArrowUpRight, Check } from 'lucide-react';
import { PRODUCTS_LIST } from '../data/coreCatalog';
import { usePageSeo } from '../lib/seo';

const CATEGORIES = [
  'All',
  'Business Operations Suites',
  'Smart Automation Solutions',
  'Standalone Platforms',
] as const;

export function ProductsPage() {
  usePageSeo(
    'Products & Enterprise Platforms | DASA TECH Software Solutions',
    'Explore DASA TECH platforms: DASA EXPENCES, DASA Pharmacy ERP, EduCore Campus ERP, WMS Hub, SnapShare/SnapFlow, CommerceEngine, and Smart Automation suites.'
  );

  const [activeGroup, setActiveGroup] = useState<(typeof CATEGORIES)[number]>('All');

  const filtered =
    activeGroup === 'All'
      ? PRODUCTS_LIST
      : PRODUCTS_LIST.filter((p) => p.group === activeGroup);

  return (
    <main className="pt-16 sm:pt-20 bg-ivory text-ink">
      {/* Header */}
      <section className="bg-ink text-ivory py-16 sm:py-24 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-5">
          <span className="font-mono text-xs uppercase tracking-widest text-champagne">PRODUCT PORTFOLIO</span>
          <h1 className="font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl text-ivory max-w-4xl leading-[1.08]">
            Domain Platforms &amp; Connected Automation Suites.
          </h1>
          <p className="text-lavender text-base sm:text-lg max-w-[65ch] leading-relaxed">
            Browse our live standalone SaaS platforms, customisable industry ERPs, and smart building/industrial automation suites—each labeled transparently by deployment status.
          </p>
        </div>
      </section>

      {/* Filter Bar + Grid */}
      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-12 sm:py-20 space-y-10">
        <div className="flex flex-wrap gap-2" role="tablist" aria-label="Filter products by category">
          {CATEGORIES.map((cat) => {
            const active = cat === activeGroup;
            return (
              <button
                key={cat}
                type="button"
                role="tab"
                aria-selected={active}
                onClick={() => setActiveGroup(cat)}
                className={`px-4 py-2 rounded-studio font-mono text-xs font-semibold border transition-colors ${
                  active
                    ? 'bg-ink text-ivory border-ink'
                    : 'bg-white text-ink/80 border-ink/15 hover:border-bronze'
                }`}
              >
                {cat}
              </button>
            );
          })}
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {filtered.map((prod) => (
            <article
              key={prod.slug}
              className="rounded-studio bg-white border border-ink/15 hover:border-bronze transition-colors overflow-hidden flex flex-col justify-between"
            >
              <div>
                <div className="aspect-[16/10] bg-ink overflow-hidden">
                  <img src={prod.img} alt={prod.name} loading="lazy" className="w-full h-full object-cover" />
                </div>
                <div className="p-6 space-y-3">
                  <div className="flex items-center justify-between gap-2">
                    <span className="font-mono text-[10px] font-semibold uppercase text-bronze">{prod.category}</span>
                    <span className="font-mono text-[10px] px-2 py-0.5 rounded bg-ivory border border-ink/15 text-ink font-medium">
                      {prod.status}
                    </span>
                  </div>
                  <h2 className="font-display font-bold text-xl text-ink">{prod.name}</h2>
                  <p className="text-sm text-ink/75 leading-relaxed">{prod.tagline}</p>
                  <ul className="space-y-1.5 pt-2">
                    {prod.capabilities.map((cap) => (
                      <li key={cap} className="flex items-center gap-2 text-xs text-ink/85">
                        <Check className="w-3.5 h-3.5 text-bronze shrink-0" />
                        <span>{cap}</span>
                      </li>
                    ))}
                  </ul>
                </div>
              </div>

              <div className="px-6 pb-6 pt-3 border-t border-ink/10 flex items-center justify-between gap-3">
                <Link
                  to={`/products/${prod.slug}`}
                  className="text-xs font-mono font-semibold text-bronze hover:underline inline-flex items-center gap-1"
                >
                  <span>View Product Details</span>
                  <ArrowRight className="w-3.5 h-3.5" />
                </Link>
                {prod.externalUrl && (
                  <a
                    href={prod.externalUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="text-xs font-mono text-ink/70 hover:text-ink inline-flex items-center gap-1"
                  >
                    <span>Live App</span>
                    <ArrowUpRight className="w-3.5 h-3.5" />
                  </a>
                )}
              </div>
            </article>
          ))}
        </div>
      </section>
    </main>
  );
}
