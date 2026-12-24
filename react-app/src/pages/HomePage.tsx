import { lazy, Suspense } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, ArrowUpRight, Layers, Cpu, TrendingUp, Phone } from 'lucide-react';
import {
  PROBLEMS_INDEX,
  PRODUCTS_NAV,
  ENGINEERING_PROCESS,
  INDUSTRIES_LIST,
  SITE_CONTACT,
} from '../data/siteData';

const HeroSculpture = lazy(() =>
  import('../components/3d/HeroSculpture').then((m) => ({ default: m.HeroSculpture }))
);

export function HomePage() {
  return (
    <main className="pt-16 sm:pt-20">
      {/* 1. CINEMATIC 3D HERO */}
      <section className="bg-ink text-ivory border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 sm:py-24 lg:py-28 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
          <div className="lg:col-span-7 space-y-6">
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-studio border border-champagne/35 bg-plum/60 font-mono text-[11px] text-champagne uppercase tracking-widest">
              <span>BUILD</span>
              <span aria-hidden="true">•</span>
              <span>AUTOMATE</span>
              <span aria-hidden="true">•</span>
              <span>GROW</span>
            </div>

            <h1 className="font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl xl:text-[68px] text-ivory leading-[1.06]">
              We engineer technology that moves businesses forward.
            </h1>

            <p className="text-lavender text-base sm:text-lg max-w-[65ch] leading-relaxed">
              DASA TECH designs and develops intelligent business software, custom ERP platforms, digital products, AI-enabled solutions and connected automation systems for businesses ready to operate smarter and grow.
            </p>

            <div className="flex flex-wrap items-center gap-3.5 pt-2">
              <Link
                to="/contact"
                className="px-6 py-3.5 rounded-studio bg-champagne text-ink font-display font-bold text-sm hover:bg-champagne/90 transition-colors inline-flex items-center gap-2"
              >
                <span>Discuss Your Project</span>
                <ArrowRight className="w-4 h-4" />
              </Link>
              <Link
                to="/services/custom-erp"
                className="px-6 py-3.5 rounded-studio border border-champagne/40 text-ivory font-display font-semibold text-sm hover:border-champagne transition-colors"
              >
                Explore Our Work
              </Link>
            </div>
          </div>

          <div className="lg:col-span-5 h-[300px] sm:h-[380px] lg:h-[440px]">
            <Suspense
              fallback={
                <div className="w-full h-full rounded-lg border border-champagne/25 bg-charcoal/80 flex items-center justify-center font-mono text-xs text-lavender">
                  Loading Architecture Core...
                </div>
              }
            >
              <HeroSculpture />
            </Suspense>
          </div>
        </div>
      </section>

      {/* 2. WHO WE ARE (Ivory + Bronze) */}
      <section className="bg-ivory text-ink py-20 lg:py-28 border-b border-ink/10">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
          <div className="lg:col-span-5 space-y-3">
            <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">WHO WE ARE</span>
            <h2 className="font-display font-bold text-3xl sm:text-4xl text-ink leading-tight">
              Engineering the digital foundation of modern businesses.
            </h2>
          </div>
          <div className="lg:col-span-7 space-y-5 max-w-[68ch] text-ink/85">
            <p>
              Operating from Erode, Tamil Nadu, DASA TECH partners with founders, manufacturers, healthcare operators, and institutions to replace fragmented spreadsheets and manual bottlenecks with unified software and automation systems.
            </p>
            <p>
              Every engagement starts with operational discovery, normalized relational architecture, and clear deliverable milestones—bridging cloud software, edge hardware, and digital growth under one engineering team.
            </p>
          </div>
        </div>
      </section>

      {/* 3. PROBLEMS WE SOLVE (Editorial Index) */}
      <section className="bg-ivory text-ink py-20 lg:py-24 border-b border-ink/10">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-10">
          <div className="space-y-2 max-w-2xl">
            <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">OPERATIONAL CHALLENGES</span>
            <h2 className="font-display font-bold text-3xl sm:text-4xl text-ink">Problems We Solve</h2>
          </div>

          <div className="divide-y divide-ink/15 border-y border-ink/15">
            {PROBLEMS_INDEX.map((item) => (
              <Link
                key={item.code}
                to={item.to}
                className="py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 group hover:bg-ink/[0.02] px-2 transition-colors"
              >
                <div className="flex items-baseline gap-4">
                  <span className="font-mono text-xs text-bronze font-semibold">{item.code}</span>
                  <span className="font-display font-semibold text-lg text-ink group-hover:text-bronze transition-colors">
                    {item.problem}
                  </span>
                </div>
                <span className="font-mono text-xs text-bronze inline-flex items-center gap-1.5 shrink-0">
                  <span>{item.solution}</span>
                  <ArrowUpRight className="w-3.5 h-3.5" />
                </span>
              </Link>
            ))}
          </div>
        </div>
      </section>

      {/* 4. THREE CORE PILLARS (Distinct Layouts) */}
      <section className="bg-charcoal text-ivory py-20 lg:py-28 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-16">
          <div className="space-y-2 max-w-2xl">
            <span className="font-mono text-xs uppercase tracking-widest text-champagne">THREE CORE PILLARS</span>
            <h2 className="font-display font-bold text-3xl sm:text-4xl text-ivory">Build. Automate. Grow.</h2>
          </div>

          {/* Pillar 1: BUILD (Split Screen) */}
          <div className="rounded-lg border border-champagne/25 bg-ink p-7 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div className="lg:col-span-6 space-y-4">
              <div className="inline-flex items-center gap-2 font-mono text-xs text-champagne">
                <Layers className="w-4 h-4" />
                <span>01 / BUILD</span>
              </div>
              <h3 className="font-display font-bold text-2xl sm:text-3xl text-ivory">Custom Software, ERP &amp; AI Systems</h3>
              <p className="text-sm sm:text-base text-lavender leading-relaxed">
                Tailored ERP platforms, multi-branch web portals, Android/iOS Flutter apps, and practical AI computer vision or private RAG pipelines engineered around your business rules.
              </p>
              <Link to="/services/custom-erp" className="inline-flex items-center gap-2 text-xs font-mono text-champagne hover:underline">
                <span>Explore Custom ERP Prototype</span>
                <ArrowRight className="w-3.5 h-3.5" />
              </Link>
            </div>
            <div className="lg:col-span-6 rounded-studio overflow-hidden border border-white/10 aspect-[16/10]">
              <img src="/assets/img/services/software-api-cloud.jpg" alt="Software and API architecture engineering" className="w-full h-full object-cover" loading="lazy" />
            </div>
          </div>

          {/* Pillar 2: AUTOMATE (Sensor-to-Dashboard Flow) */}
          <div className="rounded-lg border border-white/15 bg-plum/40 p-7 sm:p-10 space-y-6">
            <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
              <div className="space-y-1">
                <div className="inline-flex items-center gap-2 font-mono text-xs text-champagne">
                  <Cpu className="w-4 h-4" />
                  <span>02 / AUTOMATE</span>
                </div>
                <h3 className="font-display font-bold text-2xl sm:text-3xl text-ivory">Industrial IoT &amp; Smart Home Collaboration</h3>
              </div>
              <span className="font-mono text-xs text-lavender">Sensors → Edge Gateway → Dashboard → Alerts</span>
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
              {[
                ['01. Field Layer', 'Machinery sensors, PLCs, energy meters, or residential smart switches.'],
                ['02. Edge Gateway', 'Local buffering and protocol bridging (MQTT, HTTP, Modbus where supported).'],
                ['03. Control & Rules', 'Threshold monitoring, local scenes, and equipment safety cutoffs.'],
                ['04. Live Visibility', 'Unified plant OEE dashboards or mobile home alerts.'],
              ].map(([t, d]) => (
                <div key={t} className="p-4 rounded-studio bg-ink/80 border border-champagne/20 space-y-1.5">
                  <div className="font-mono text-xs font-semibold text-champagne">{t}</div>
                  <p className="text-xs text-lavender/90 leading-relaxed">{d}</p>
                </div>
              ))}
            </div>
          </div>

          {/* Pillar 3: GROW */}
          <div className="rounded-lg border border-white/15 bg-ink p-7 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div className="lg:col-span-5 rounded-studio overflow-hidden border border-white/10 aspect-[16/10]">
              <img src="/assets/img/services/dm-seo-analytics.jpg" alt="SEO and digital growth analytics" className="w-full h-full object-cover" loading="lazy" />
            </div>
            <div className="lg:col-span-7 space-y-4">
              <div className="inline-flex items-center gap-2 font-mono text-xs text-champagne">
                <TrendingUp className="w-4 h-4" />
                <span>03 / GROW</span>
              </div>
              <h3 className="font-display font-bold text-2xl sm:text-3xl text-ivory">Digital Marketing, SEO, GEO, AEO, AIO &amp; SXO</h3>
              <p className="text-sm sm:text-base text-lavender leading-relaxed">
                Commercial Reels production, product photography, technical SEO, generative search optimization, and conversion-focused e-commerce storefronts built to generate qualified enquiries.
              </p>
            </div>
          </div>
        </div>
      </section>

      {/* 5. FEATURED PRODUCTS WITH EXPLICIT STATUS */}
      <section className="bg-ivory text-ink py-20 lg:py-28 border-b border-ink/10">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-10">
          <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div className="space-y-2">
              <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">PROPRIETARY PLATFORMS</span>
              <h2 className="font-display font-bold text-3xl sm:text-4xl text-ink">Products &amp; Domain Suites</h2>
            </div>
            <span className="font-mono text-xs text-bronze">Statuses labeled transparently</span>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            {PRODUCTS_NAV.slice(0, 4).map((p) => (
              <div key={p.slug} className="rounded-studio bg-white border border-ink/15 p-5 flex flex-col justify-between gap-4">
                <div className="space-y-2">
                  <div className="flex items-center justify-between gap-2">
                    <span className="font-mono text-[11px] text-bronze uppercase">{p.category}</span>
                    <span className="font-mono text-[10px] px-2 py-0.5 rounded bg-ivory border border-ink/15 text-ink font-medium">{p.status}</span>
                  </div>
                  <h3 className="font-display font-bold text-lg text-ink">{p.name}</h3>
                </div>
                {p.externalUrl ? (
                  <a href={p.externalUrl} target="_blank" rel="noreferrer" className="text-xs font-mono font-semibold text-bronze hover:underline inline-flex items-center gap-1">
                    <span>Open Platform</span>
                    <ArrowUpRight className="w-3.5 h-3.5" />
                  </a>
                ) : (
                  <Link to={`/products/${p.slug}`} className="text-xs font-mono font-semibold text-bronze hover:underline inline-flex items-center gap-1">
                    <span>View Specifications</span>
                    <ArrowRight className="w-3.5 h-3.5" />
                  </Link>
                )}
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* 6. INDUSTRIES INDEX & 7. ENGINEERING PROCESS */}
      <section className="bg-ivory text-ink py-20 lg:py-24 border-b border-ink/10">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-12">
          <div className="lg:col-span-6 space-y-6">
            <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">INDUSTRIES SERVED</span>
            <h2 className="font-display font-bold text-3xl text-ink">Domain-Specific Systems</h2>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
              {INDUSTRIES_LIST.map((ind) => (
                <div key={ind.slug} className="p-4 rounded-studio bg-white border border-ink/15 space-y-1">
                  <div className="font-display font-bold text-sm text-ink">{ind.name}</div>
                  <p className="text-xs text-ink/75">{ind.focus}</p>
                </div>
              ))}
            </div>
          </div>

          <div className="lg:col-span-6 space-y-6">
            <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">ENGINEERING PROCESS</span>
            <h2 className="font-display font-bold text-3xl text-ink">Structured Delivery Lifecycle</h2>
            <div className="space-y-2.5">
              {ENGINEERING_PROCESS.map((ep) => (
                <div key={ep.step} className="p-3.5 rounded-studio bg-white border border-ink/15 flex items-baseline gap-4">
                  <span className="font-mono text-xs font-bold text-bronze shrink-0">{ep.step}</span>
                  <div>
                    <span className="font-display font-bold text-sm text-ink">{ep.title} — </span>
                    <span className="text-xs text-ink/75">{ep.desc}</span>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* 8. FINAL CTA */}
      <section className="bg-plum text-ivory py-20 lg:py-24">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
          <div className="space-y-3 max-w-2xl">
            <span className="font-mono text-xs uppercase tracking-widest text-champagne">START A CONVERSATION</span>
            <h2 className="font-display font-bold text-3xl sm:text-4xl text-ivory">
              Have a business challenge? Let&apos;s engineer the solution.
            </h2>
          </div>
          <div className="flex flex-wrap items-center gap-3.5">
            <Link to="/contact" className="px-6 py-3.5 rounded-studio bg-champagne text-ink font-display font-bold text-sm hover:bg-champagne/90">
              Discuss Your Project
            </Link>
            <a href={SITE_CONTACT.phoneHref} className="px-6 py-3.5 rounded-studio border border-champagne/40 text-ivory font-mono text-sm inline-flex items-center gap-2">
              <Phone className="w-4 h-4 text-champagne" />
              <span>{SITE_CONTACT.phoneDisplay}</span>
            </a>
          </div>
        </div>
      </section>
    </main>
  );
}
