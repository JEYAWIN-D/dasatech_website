import { Link } from 'react-router-dom';
import { ArrowRight, ShieldCheck, Layers, Cpu } from 'lucide-react';
import { TEAM_MEMBERS } from '../data/coreCatalog';
import { SITE_CONTACT } from '../data/siteData';
import { usePageSeo } from '../lib/seo';

export function AboutPage() {
  usePageSeo(
    'About DASA TECH — Software Architecture & Engineering Studio',
    'Learn about DASA TECH Software Solutions in Erode, Tamil Nadu: our engineering approach, Founder & CEO Jeyawin D, and our engineering team.'
  );

  return (
    <main className="pt-16 sm:pt-20 bg-ivory text-ink">
      {/* Hero */}
      <section className="bg-ink text-ivory py-16 sm:py-24 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div className="lg:col-span-7 space-y-5">
            <span className="font-mono text-xs uppercase tracking-widest text-champagne">ABOUT DASA TECH</span>
            <h1 className="font-display font-extrabold text-4xl sm:text-5xl lg:text-6xl text-ivory leading-[1.08]">
              An Engineering Partner Built for Operational Clarity.
            </h1>
            <p className="text-lavender text-base sm:text-lg max-w-[65ch] leading-relaxed">
              Based in {SITE_CONTACT.city}, DASA TECH designs custom business software, ERP platforms, connected IoT automation systems, and digital growth architectures for growing enterprises.
            </p>
          </div>
          <div className="lg:col-span-5 rounded-studio overflow-hidden border border-champagne/25 aspect-[16/10]">
            <img src="/assets/img/services/software-development.jpg" alt="DASA TECH software engineering studio" className="w-full h-full object-cover" />
          </div>
        </div>
      </section>

      {/* Mission, Vision, Philosophy */}
      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 sm:py-24 grid grid-cols-1 md:grid-cols-3 gap-6">
        {[
          {
            icon: Layers,
            label: 'MISSION',
            title: 'Replace Operational Friction',
            body: 'Build clean, maintainable software and automation workflows tailored to how Indian businesses actually operate.',
          },
          {
            icon: Cpu,
            label: 'VISION',
            title: 'Connected Software & Hardware',
            body: 'Bridge cloud ERP ledgers, shop-floor machinery, and customer-facing digital channels into unified systems.',
          },
          {
            icon: ShieldCheck,
            label: 'PHILOSOPHY',
            title: 'Honest Scope & Reliability',
            body: 'No inflated claims or bloated templates—every module is backed by clear requirements, audit logs, and transparent deliverables.',
          },
        ].map((item) => (
          <div key={item.label} className="p-7 rounded-studio bg-white border border-ink/15 space-y-3">
            <div className="flex items-center gap-2 font-mono text-xs font-semibold text-bronze">
              <item.icon className="w-4 h-4" />
              <span>{item.label}</span>
            </div>
            <h2 className="font-display font-bold text-xl text-ink">{item.title}</h2>
            <p className="text-sm text-ink/80 leading-relaxed">{item.body}</p>
          </div>
        ))}
      </section>

      {/* Founder & Engineering Family */}
      <section className="bg-white border-y border-ink/10 py-16 sm:py-24">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-12">
          <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div className="space-y-2 max-w-2xl">
              <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">LEADERSHIP &amp; ENGINEERING TEAM</span>
              <h2 className="font-display font-bold text-3xl sm:text-4xl text-ink">Our Engineering Family</h2>
            </div>
            <span className="font-mono text-xs text-ink/60">3D-styled studio portraits</span>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {TEAM_MEMBERS.map((member) => (
              <article key={member.name} className="rounded-studio bg-ivory border border-ink/15 overflow-hidden flex flex-col">
                <div className="aspect-[4/3] bg-ink overflow-hidden">
                  <img
                    src={member.img}
                    alt={`${member.name} — ${member.role}`}
                    loading="lazy"
                    className="w-full h-full object-cover object-top"
                  />
                </div>
                <div className="p-6 space-y-3 flex-1 flex flex-col justify-between">
                  <div className="space-y-2">
                    <span className="inline-block font-mono text-[10px] font-semibold uppercase tracking-wider px-2.5 py-0.5 rounded bg-white border border-ink/15 text-bronze">
                      {member.badge}
                    </span>
                    <h3 className="font-display font-bold text-xl text-ink">{member.name}</h3>
                    <div className="text-xs font-mono text-ink/70">{member.role}</div>
                    <p className="text-sm text-ink/80 leading-relaxed pt-1">{member.bio}</p>
                  </div>
                  <div className="flex flex-wrap gap-1.5 pt-3 border-t border-ink/10">
                    {member.skills.map((sk) => (
                      <span key={sk} className="px-2 py-0.5 rounded bg-white border border-ink/10 font-mono text-[11px] text-ink/80">
                        {sk}
                      </span>
                    ))}
                  </div>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* Strategic Collaborations */}
      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div className="space-y-2 max-w-2xl">
          <span className="font-mono text-xs font-semibold uppercase tracking-widest text-bronze">COLLABORATIONS</span>
          <h2 className="font-display font-bold text-2xl text-ink">Nexomatic &amp; DC Innovision</h2>
          <p className="text-sm text-ink/80 leading-relaxed">
            DASA TECH collaborates with Nexomatic on residential smart home &amp; IoT automation solutions and works alongside DC Innovision on specialized engineering initiatives.
          </p>
        </div>
        <Link to="/contact" className="px-6 py-3.5 rounded-studio bg-ink text-ivory font-display font-semibold text-sm inline-flex items-center gap-2 shrink-0 self-start md:self-auto">
          <span>Discuss Your Project</span>
          <ArrowRight className="w-4 h-4 text-champagne" />
        </Link>
      </section>
    </main>
  );
}
