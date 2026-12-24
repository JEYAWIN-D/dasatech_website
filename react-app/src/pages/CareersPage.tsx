import { Link } from 'react-router-dom';
import { ArrowRight, Briefcase } from 'lucide-react';
import { SITE_CONTACT } from '../data/siteData';
import { usePageSeo } from '../lib/seo';

const ROLES = [
  {
    title: 'Full-Stack Software Engineer (React / Node / PHP)',
    type: 'Full-Time • Erode, Tamil Nadu',
    summary: 'Build custom ERP modules, REST APIs, and responsive client portals with relational PostgreSQL/MySQL schemas.',
  },
  {
    title: 'Embedded & Industrial IoT Engineer',
    type: 'Full-Time • Erode, Tamil Nadu',
    summary: 'Work on edge telemetry gateways, industrial sensor/PLC integration (Modbus/MQTT), and smart automation deployments.',
  },
  {
    title: 'Software Engineering Intern',
    type: 'Internship • Erode, Tamil Nadu',
    summary: 'Hands-on mentorship across frontend TypeScript, backend APIs, QA testing, and production deployments.',
  },
];

export function CareersPage() {
  usePageSeo(
    'Careers & Internships at DASA TECH | Erode, Tamil Nadu',
    'Join DASA TECH in Erode, Tamil Nadu to build custom ERP platforms, web/mobile apps, and industrial IoT automation systems.'
  );

  return (
    <main className="pt-16 sm:pt-20 bg-ivory text-ink">
      <section className="bg-ink text-ivory py-16 sm:py-24 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-4">
          <span className="font-mono text-xs uppercase tracking-widest text-champagne">CAREERS &amp; INTERNSHIPS</span>
          <h1 className="font-display font-extrabold text-4xl sm:text-5xl text-ivory max-w-3xl">
            Build Real-World Systems in {SITE_CONTACT.city}.
          </h1>
          <p className="text-lavender text-base sm:text-lg max-w-2xl">
            Work directly on enterprise software, ERP workflows, and connected automation platforms.
          </p>
        </div>
      </section>

      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 space-y-6">
        {ROLES.map((r) => (
          <div key={r.title} className="p-7 rounded-studio bg-white border border-ink/15 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div className="space-y-2 max-w-2xl">
              <div className="inline-flex items-center gap-2 font-mono text-xs text-bronze">
                <Briefcase className="w-3.5 h-3.5" />
                <span>{r.type}</span>
              </div>
              <h2 className="font-display font-bold text-xl text-ink">{r.title}</h2>
              <p className="text-sm text-ink/80">{r.summary}</p>
            </div>
            <Link to="/contact" className="px-5 py-3 rounded-studio bg-ink text-ivory font-display text-xs font-semibold inline-flex items-center gap-2 shrink-0 self-start md:self-auto">
              <span>Apply via Contact</span>
              <ArrowRight className="w-3.5 h-3.5 text-champagne" />
            </Link>
          </div>
        ))}
      </section>
    </main>
  );
}
