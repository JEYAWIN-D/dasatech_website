import { useEffect, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { ArrowRight, Check, Layers, Phone, Shield } from 'lucide-react';
import { SERVICES_DETAIL } from '../data/servicesDetail';
import { SITE_CONTACT } from '../data/siteData';
import { usePageSeo } from '../lib/seo';

export function ServiceDetailPage({ forcedSlug }: { forcedSlug?: string }) {
  const { slug } = useParams();
  const key = forcedSlug || slug || 'custom-erp';
  const srv = SERVICES_DETAIL[key] || SERVICES_DETAIL['custom-erp'];

  const [activeFlowIdx, setActiveFlowIdx] = useState(0);
  const [openFaq, setOpenFaq] = useState<number | null>(0);

  useEffect(() => {
    setActiveFlowIdx(0);
    setOpenFaq(0);
  }, [key]);

  usePageSeo(`${srv.title} | DASA TECH`, srv.intro);

  const activeFlow = srv.flows[activeFlowIdx] || srv.flows[0];

  return (
    <main className="pt-16 sm:pt-20 bg-ivory text-ink">
      {/* Breadcrumb */}
      <nav aria-label="Breadcrumb" className="border-b border-ink/10 bg-white">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-3 text-xs font-mono flex flex-wrap items-center justify-between gap-2 text-ink/70">
          <div className="flex items-center gap-2">
            <Link to="/" className="hover:text-bronze">Home</Link>
            <span>/</span>
            <Link to="/services" className="hover:text-bronze">Services</Link>
            <span>/</span>
            <span className="text-ink font-semibold">{srv.title}</span>
          </div>
          <span className="px-2.5 py-0.5 rounded bg-ivory border border-ink/15 text-bronze font-semibold">{srv.pillar} PILLAR</span>
        </div>
      </nav>

      {/* Hero */}
      <section className="bg-ink text-ivory py-14 sm:py-20 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div className="lg:col-span-6 space-y-5">
            <span className="font-mono text-xs uppercase tracking-widest text-champagne">{srv.category}</span>
            <h1 className="font-display font-extrabold text-3xl sm:text-5xl text-ivory leading-tight">{srv.title}</h1>
            <p className="text-champagne text-lg font-display font-semibold">{srv.headline}</p>
            <p className="text-lavender text-base leading-relaxed max-w-[62ch]">{srv.intro}</p>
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
            <img src={srv.img} alt={srv.title} className="w-full h-full object-cover" />
          </div>
        </div>
      </section>

      {/* Challenges vs Solution */}
      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-14 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div className="lg:col-span-6 rounded-studio bg-white border border-ink/15 p-7 space-y-4">
          <span className="font-mono text-xs font-semibold uppercase tracking-widest text-logoCopper">CHALLENGES SOLVED</span>
          <h2 className="font-display font-bold text-2xl text-ink">Common Bottlenecks</h2>
          <ul className="space-y-2.5 text-sm text-ink/85">
            {srv.challenges.map((c) => (
              <li key={c} className="flex items-start gap-2.5">
                <span className="font-mono text-xs font-bold text-logoCopper mt-0.5">!</span>
                <span>{c}</span>
              </li>
            ))}
          </ul>
        </div>
        <div className="lg:col-span-6 rounded-studio bg-charcoal text-ivory border border-champagne/25 p-7 space-y-4">
          <span className="font-mono text-xs font-semibold uppercase tracking-widest text-champagne">OUR APPROACH</span>
          <h2 className="font-display font-bold text-2xl text-ivory">Engineering Solution</h2>
          <p className="text-sm sm:text-base text-lavender leading-relaxed">{srv.solution}</p>
          <div className="flex flex-wrap gap-2 pt-2">
            {srv.differentiators.map((d) => (
              <span key={d} className="px-3 py-1 rounded-studio bg-ink border border-champagne/30 font-mono text-xs text-champagne">
                {d}
              </span>
            ))}
          </div>
        </div>
      </section>

      {/* Interactive Architecture Diagram */}
      {activeFlow && (
        <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 pb-16 sm:pb-20 space-y-6">
          <div className="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div className="space-y-1">
              <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">EXPLORE ARCHITECTURE</span>
              <h2 className="font-display font-bold text-3xl text-ink">System Architecture Blueprint</h2>
            </div>
            {srv.flows.length > 1 && (
              <div className="flex flex-wrap gap-2">
                {srv.flows.map((fl, i) => (
                  <button
                    key={fl.id}
                    type="button"
                    onClick={() => setActiveFlowIdx(i)}
                    className={`px-3.5 py-2 rounded-studio font-mono text-xs font-semibold border transition-colors ${
                      i === activeFlowIdx ? 'bg-ink text-ivory border-ink' : 'bg-white text-ink/80 border-ink/15 hover:border-bronze'
                    }`}
                  >
                    {fl.label}
                  </button>
                ))}
              </div>
            )}
          </div>

          <div className="rounded-lg bg-ink text-ivory border border-champagne/25 p-6 sm:p-8 space-y-5">
            <p className="text-xs sm:text-sm font-mono text-lavender">{activeFlow.subtitle}</p>
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
              {activeFlow.nodes.map((node, idx) => (
                <div key={node.title} className="p-4 rounded-studio bg-charcoal border border-white/10 space-y-2">
                  <div className="flex items-center justify-between font-mono text-[10px] text-champagne">
                    <span>{node.group}</span>
                    <span>0{idx + 1}</span>
                  </div>
                  <h3 className="font-display font-bold text-sm text-ivory">{node.title}</h3>
                  <p className="text-xs text-lavender/85 leading-relaxed">{node.sub}</p>
                </div>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* Deliverables & Tech Stack */}
      <section className="bg-white border-y border-ink/10 py-16 sm:py-20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-12">
          <div className="space-y-6">
            <div className="space-y-1">
              <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">DELIVERABLES</span>
              <h2 className="font-display font-bold text-3xl text-ink">What You Receive</h2>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              {srv.deliverables.map((d) => (
                <div key={d.category} className="p-6 rounded-studio bg-ivory border border-ink/15 space-y-3">
                  <div className="flex items-center justify-between gap-2">
                    <h3 className="font-display font-bold text-lg text-ink">{d.category}</h3>
                    <Layers className="w-4 h-4 text-bronze shrink-0" />
                  </div>
                  <ul className="space-y-1.5">
                    {d.items.map((it) => (
                      <li key={it} className="flex items-center gap-2 text-sm text-ink/85">
                        <Check className="w-4 h-4 text-bronze shrink-0" />
                        <span>{it}</span>
                      </li>
                    ))}
                  </ul>
                  <div className="pt-2 border-t border-ink/10 font-mono text-xs text-bronze font-semibold">Output: {d.output}</div>
                  {d.optional && <div className="text-xs text-ink/70 font-mono">Optional / Separate: {d.optional}</div>}
                </div>
              ))}
            </div>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div className="p-6 rounded-studio bg-ivory border border-ink/15 space-y-4">
              <h3 className="font-display font-bold text-xl text-ink">Technology Stack</h3>
              <div className="space-y-3">
                {Object.entries(srv.techStack).map(([cat, list]) => (
                  <div key={cat} className="space-y-1.5">
                    <div className="font-mono text-[11px] font-semibold uppercase text-bronze">{cat}</div>
                    <div className="flex flex-wrap gap-2">
                      {list.map((t) => (
                        <span key={t} className="px-2.5 py-1 rounded bg-white border border-ink/15 text-xs font-medium text-ink">{t}</span>
                      ))}
                    </div>
                  </div>
                ))}
              </div>
            </div>

            <div className="p-6 rounded-studio bg-ink text-ivory border border-champagne/25 space-y-4">
              <div className="flex items-center gap-2 font-mono text-xs text-champagne uppercase">
                <Shield className="w-4 h-4" />
                <span>Security, Reliability &amp; Industries</span>
              </div>
              <ul className="space-y-2 text-sm text-lavender">
                {srv.security.map((s) => (
                  <li key={s} className="flex items-start gap-2">
                    <Check className="w-4 h-4 text-champagne mt-0.5 shrink-0" />
                    <span>{s}</span>
                  </li>
                ))}
              </ul>
              <div className="pt-3 border-t border-white/10 flex flex-wrap gap-2">
                {srv.industries.map((ind) => (
                  <span key={ind} className="px-2.5 py-1 rounded bg-charcoal border border-white/10 font-mono text-xs text-ivory">{ind}</span>
                ))}
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* FAQs */}
      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 space-y-6">
        <h2 className="font-display font-bold text-2xl sm:text-3xl text-ink">Frequently Asked Questions</h2>
        <div className="space-y-3 max-w-3xl">
          {srv.faqs.map((fq, idx) => (
            <div key={fq.q} className="rounded-studio bg-white border border-ink/15">
              <button
                type="button"
                onClick={() => setOpenFaq(openFaq === idx ? null : idx)}
                className="w-full p-5 text-left font-display font-semibold text-base text-ink flex items-center justify-between gap-4"
              >
                <span>{fq.q}</span>
                <span className="font-mono text-bronze">{openFaq === idx ? '−' : '+'}</span>
              </button>
              {openFaq === idx && <p className="px-5 pb-5 text-sm text-ink/80 leading-relaxed">{fq.a}</p>}
            </div>
          ))}
        </div>
      </section>
    </main>
  );
}
