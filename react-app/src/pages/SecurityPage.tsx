import { Shield, Lock, Database, CheckCircle2 } from 'lucide-react';
import { SITE_CONTACT } from '../data/siteData';
import { usePageSeo } from '../lib/seo';

export function SecurityPage() {
  usePageSeo(
    'Trust, Security & Engineering Practices | DASA TECH',
    'Overview of DASA TECH engineering security practices: RBAC, HTTPS/TLS, input validation, backups, DPDP Act 2023 enquiry handling, and engagement models.'
  );

  return (
    <main className="pt-16 sm:pt-20 bg-ivory text-ink">
      <section className="bg-ink text-ivory py-16 sm:py-24 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-4">
          <span className="font-mono text-xs uppercase tracking-widest text-champagne">TRUST &amp; SECURITY</span>
          <h1 className="font-display font-extrabold text-4xl sm:text-5xl text-ivory max-w-3xl">
            Engineering Security &amp; Reliability Practices.
          </h1>
          <p className="text-lavender text-base sm:text-lg max-w-[65ch]">
            Practical software security, access governance, and DPDP-aligned data handling built into every DASA TECH engagement—presented without unverified certification claims.
          </p>
        </div>
      </section>

      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 grid grid-cols-1 md:grid-cols-3 gap-6">
        {[
          {
            icon: Lock,
            title: 'Access & Transport Security',
            points: ['Enforced HTTPS / TLS with security headers', 'Role-Based Access Control (RBAC) across modules', 'CSRF protection, rate limiting & honeypot spam filters'],
          },
          {
            icon: Database,
            title: 'Database & API Hygiene',
            points: ['Parameterized SQL queries preventing injection', 'Server-side input validation & sanitization', 'Activity audit logs on financial & stock edits'],
          },
          {
            icon: Shield,
            title: 'Backups & DPDP 2023 Alignment',
            points: ['Automated scheduled database snapshots', 'Consent-gated enquiry collection & retention', 'Clear quotation terms on IP, hosting & SLA support'],
          },
        ].map((card) => (
          <div key={card.title} className="p-7 rounded-studio bg-white border border-ink/15 space-y-4">
            <card.icon className="w-5 h-5 text-bronze" />
            <h2 className="font-display font-bold text-xl text-ink">{card.title}</h2>
            <ul className="space-y-2 text-sm text-ink/80">
              {card.points.map((pt) => (
                <li key={pt} className="flex items-start gap-2">
                  <CheckCircle2 className="w-4 h-4 text-bronze mt-0.5 shrink-0" />
                  <span>{pt}</span>
                </li>
              ))}
            </ul>
          </div>
        ))}
      </section>

      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 pb-16">
        <div className="p-7 rounded-studio bg-white border border-ink/15 space-y-2">
          <div className="font-mono text-xs font-semibold uppercase text-bronze">VERIFIED CONTACT FOR SECURITY OR DATA REQUESTS</div>
          <p className="text-sm text-ink/80">
            For security disclosures or DPDP data access/deletion enquiries, reach {SITE_CONTACT.company} ({SITE_CONTACT.city}) at {SITE_CONTACT.phoneDisplay} or Signal {SITE_CONTACT.signalHandle}.
          </p>
        </div>
      </section>
    </main>
  );
}
