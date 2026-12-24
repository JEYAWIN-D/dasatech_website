import { useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { ArrowRight, ArrowUpRight, Check, Shield, Phone } from 'lucide-react';
import { PRODUCTS_DETAIL } from '../data/productsDetail';
import { SITE_CONTACT } from '../data/siteData';
import { usePageSeo } from '../lib/seo';

export function ProductDetailPage() {
  const { slug } = useParams();
  const prod = PRODUCTS_DETAIL[slug || 'dasa-expenses'] || PRODUCTS_DETAIL['dasa-expenses'];
  const [openFaq, setOpenFaq] = useState<number | null>(0);

  usePageSeo(`${prod.name} | DASA TECH`, prod.intro);

  return (
    <main className="pt-16 sm:pt-20 bg-ivory text-ink">
      {/* Breadcrumb */}
      <nav aria-label="Breadcrumb" className="border-b border-ink/10 bg-white">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-3 text-xs font-mono flex flex-wrap items-center justify-between gap-2 text-ink/70">
          <div className="flex items-center gap-2">
            <Link to="/" className="hover:text-bronze">Home</Link>
            <span>/</span>
            <Link to="/products" className="hover:text-bronze">Products</Link>
            <span>/</span>
            <span className="text-ink font-semibold">{prod.name}</span>
          </div>
          <span className="px-2.5 py-0.5 rounded bg-ivory border border-ink/15 text-bronze font-semibold">Status: {prod.status}</span>
        </div>
      </nav>

      {/* Product Hero */}
      <section className="bg-ink text-ivory py-14 sm:py-20 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div className="lg:col-span-6 space-y-5">
            <div className="flex flex-wrap items-center gap-2">
              <span className="font-mono text-xs uppercase tracking-widest text-champagne">{prod.category}</span>
              <span className="font-mono text-[11px] px-2.5 py-0.5 rounded bg-plum text-champagne border border-champagne/30">{prod.status}</span>
            </div>
            <h1 className="font-display font-extrabold text-3xl sm:text-5xl text-ivory leading-tight">{prod.name}</h1>
            <p className="text-champagne text-lg font-display font-semibold">{prod.tagline}</p>
            <p className="text-lavender text-base leading-relaxed max-w-[62ch]">{prod.intro}</p>
            <div className="flex flex-wrap gap-3 pt-2">
              <Link to="/contact" className="px-6 py-3.5 rounded-studio bg-champagne text-ink font-display font-bold text-sm inline-flex items-center gap-2">
                <span>Request a Demo</span>
                <ArrowRight className="w-4 h-4" />
              </Link>
              {prod.externalUrl && (
                <a href={prod.externalUrl} target="_blank" rel="noopener noreferrer" className="px-5 py-3.5 rounded-studio border border-champagne/40 text-ivory font-display font-semibold text-sm inline-flex items-center gap-2">
                  <span>Open Live App</span>
                  <ArrowUpRight className="w-4 h-4 text-champagne" />
                </a>
              )}
              <a href={SITE_CONTACT.phoneHref} className="px-5 py-3.5 rounded-studio border border-white/20 text-ivory font-mono text-sm inline-flex items-center gap-2">
                <Phone className="w-4 h-4 text-champagne" />
                <span>{SITE_CONTACT.phoneDisplay}</span>
              </a>
            </div>
          </div>

          <div className="lg:col-span-6 rounded-studio overflow-hidden border border-champagne/25 aspect-[16/10] bg-charcoal">
            <img src={prod.img} alt={prod.name} className="w-full h-full object-cover" />
          </div>
        </div>
      </section>

      {/* Challenges & Target Users */}
      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-14 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div className="lg:col-span-6 rounded-studio bg-white border border-ink/15 p-7 space-y-4">
          <span className="font-mono text-xs font-semibold uppercase tracking-widest text-logoCopper">BUSINESS CHALLENGES</span>
          <h2 className="font-display font-bold text-2xl text-ink">Problems Addressed</h2>
          <ul className="space-y-2.5 text-sm text-ink/85">
            {prod.challenges.map((c) => (
              <li key={c} className="flex items-start gap-2.5">
                <span className="font-mono text-xs font-bold text-logoCopper mt-0.5">!</span>
                <span>{c}</span>
              </li>
            ))}
          </ul>
        </div>

        <div className="lg:col-span-6 rounded-studio bg-white border border-ink/15 p-7 space-y-4">
          <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">OVERVIEW &amp; TARGET USERS</span>
          <h2 className="font-display font-bold text-2xl text-ink">Who Uses {prod.name}</h2>
          <p className="text-sm text-ink/80 leading-relaxed">{prod.overview}</p>
          <div className="flex flex-wrap gap-2 pt-2">
            {prod.targetUsers.map((u) => (
              <span key={u} className="px-3 py-1 rounded-studio bg-ivory border border-ink/15 font-mono text-xs text-ink">{u}</span>
            ))}
          </div>
        </div>
      </section>

      {/* Modules (Core Built vs Optional) */}
      <section className="bg-white border-y border-ink/10 py-16 sm:py-20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-8">
          <div className="space-y-1">
            <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">MODULE BREAKDOWN</span>
            <h2 className="font-display font-bold text-3xl text-ink">Capabilities &amp; Scope Transparency</h2>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {prod.modules.map((mod) => (
              <div key={mod.name} className="p-6 rounded-studio bg-ivory border border-ink/15 space-y-3">
                <div className="flex items-center justify-between gap-2">
                  <h3 className="font-display font-bold text-lg text-ink">{mod.name}</h3>
                  <span className="font-mono text-[10px] px-2 py-0.5 rounded bg-white border border-ink/15 text-bronze shrink-0">{mod.tier}</span>
                </div>
                <p className="text-sm text-ink/80 leading-relaxed">{mod.desc}</p>
                <ul className="space-y-1.5 pt-1">
                  {mod.functions.map((f) => (
                    <li key={f} className="flex items-center gap-2 text-xs text-ink/85">
                      <Check className="w-3.5 h-3.5 text-bronze shrink-0" />
                      <span>{f}</span>
                    </li>
                  ))}
                </ul>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* End-to-End Workflow */}
      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 sm:py-20 space-y-8">
        <div className="space-y-1">
          <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">END-TO-END WORKFLOW</span>
          <h2 className="font-display font-bold text-3xl text-ink">Operational Flow</h2>
        </div>

        <div className="rounded-lg bg-ink text-ivory p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 border border-champagne/25">
          {prod.workflow.map((wf) => (
            <div key={wf.step} className="p-4 rounded-studio bg-charcoal border border-white/10 space-y-1.5">
              <div className="font-mono text-xs text-champagne font-semibold">STEP {wf.step}</div>
              <h3 className="font-display font-bold text-base text-ivory">{wf.title}</h3>
              <p className="text-xs text-lavender/90 leading-relaxed">{wf.desc}</p>
            </div>
          ))}
        </div>
      </section>

      {/* Real Application Screenshots (where available) */}
      {prod.screenshots && prod.screenshots.length > 0 && (
        <section className="bg-white border-y border-ink/10 py-16 sm:py-20">
          <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-8">
            <div className="space-y-1">
              <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">APPLICATION SCREENSHOTS</span>
              <h2 className="font-display font-bold text-3xl text-ink">Product Interface Previews</h2>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
              {prod.screenshots.map((sc) => (
                <figure key={sc.src} className="rounded-studio bg-ivory border border-ink/15 overflow-hidden">
                  <div className="aspect-[16/10] bg-ink overflow-hidden">
                    <img src={sc.src} alt={sc.caption} loading="lazy" className="w-full h-full object-cover" />
                  </div>
                  <figcaption className="p-3.5 text-xs font-mono text-ink/80">{sc.caption}</figcaption>
                </figure>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* Roles, Security & Deployment */}
      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div className="p-7 rounded-studio bg-white border border-ink/15 space-y-4">
          <h2 className="font-display font-bold text-2xl text-ink">User Roles &amp; Integrations</h2>
          <div className="space-y-2.5">
            {prod.roles.map((r) => (
              <div key={r.role} className="p-3 rounded-studio bg-ivory border border-ink/10 flex items-center justify-between gap-3 text-xs">
                <span className="font-display font-bold text-ink">{r.role}</span>
                <span className="font-mono text-bronze">{r.scope}</span>
              </div>
            ))}
          </div>
          <div className="pt-2 text-xs text-ink/80">
            <strong>Deployment:</strong> {prod.deployment}
          </div>
        </div>

        <div className="p-7 rounded-studio bg-ink text-ivory border border-champagne/25 space-y-4">
          <div className="flex items-center gap-2 font-mono text-xs text-champagne uppercase">
            <Shield className="w-4 h-4" />
            <span>Security &amp; Reliability</span>
          </div>
          <ul className="space-y-2.5 text-sm text-lavender">
            {prod.security.map((s) => (
              <li key={s} className="flex items-start gap-2">
                <Check className="w-4 h-4 text-champagne mt-0.5 shrink-0" />
                <span>{s}</span>
              </li>
            ))}
          </ul>
        </div>
      </section>

      {/* FAQs & Related */}
      <section className="bg-white border-t border-ink/10 py-16">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-10">
          <div className="lg:col-span-7 space-y-4">
            <h2 className="font-display font-bold text-2xl text-ink">Product FAQs</h2>
            {prod.faqs.map((fq, idx) => (
              <div key={fq.q} className="rounded-studio bg-ivory border border-ink/15">
                <button
                  type="button"
                  onClick={() => setOpenFaq(openFaq === idx ? null : idx)}
                  className="w-full p-4 text-left font-display font-semibold text-sm text-ink flex items-center justify-between gap-4"
                >
                  <span>{fq.q}</span>
                  <span className="font-mono text-bronze">{openFaq === idx ? '−' : '+'}</span>
                </button>
                {openFaq === idx && <p className="px-4 pb-4 text-xs sm:text-sm text-ink/80">{fq.a}</p>}
              </div>
            ))}
          </div>

          <div className="lg:col-span-5 space-y-4">
            <h2 className="font-display font-bold text-2xl text-ink">Related Platforms</h2>
            <div className="space-y-3">
              {prod.related.map((rSlug) => {
                const rel = PRODUCTS_DETAIL[rSlug];
                if (!rel) return null;
                return (
                  <Link key={rel.slug} to={`/products/${rel.slug}`} className="block p-4 rounded-studio bg-ivory border border-ink/15 hover:border-bronze">
                    <div className="font-mono text-[10px] text-bronze uppercase">{rel.category}</div>
                    <div className="font-display font-bold text-base text-ink mt-0.5">{rel.name}</div>
                  </Link>
                );
              })}
            </div>
          </div>
        </div>
      </section>
    </main>
  );
}
