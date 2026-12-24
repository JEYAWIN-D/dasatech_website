import { SITE_CONTACT } from '../data/siteData';
import { usePageSeo } from '../lib/seo';

export function LegalPage({ mode }: { mode: 'privacy' | 'terms' }) {
  const isPrivacy = mode === 'privacy';
  usePageSeo(
    `${isPrivacy ? 'Privacy Policy' : 'Terms & Conditions'} | DASA TECH`,
    `${isPrivacy ? 'DPDP Act 2023 aligned privacy practices' : 'Service terms and quotation conditions'} for ${SITE_CONTACT.company}.`
  );

  return (
    <main className="pt-20 bg-ivory text-ink">
      <div className="max-w-3xl mx-auto px-5 sm:px-8 py-16 space-y-6">
        <span className="font-mono text-xs uppercase tracking-widest text-bronze">LEGAL DOCUMENTATION</span>
        <h1 className="font-display font-extrabold text-3xl sm:text-4xl text-ink">
          {isPrivacy ? 'Privacy Policy (DPDP Act 2023 Aligned)' : 'Terms & Conditions'}
        </h1>
        <div className="p-7 rounded-studio bg-white border border-ink/15 space-y-4 text-sm text-ink/85 leading-relaxed">
          {isPrivacy ? (
            <>
              <p>
                <strong>{SITE_CONTACT.company}</strong> ({SITE_CONTACT.city}) collects enquiry information (name, phone/WhatsApp, optional email, company, and project requirements) solely with your explicit consent to respond to your consultation request.
              </p>
              <p>
                We do not sell personal contact records to third parties. To request review or deletion of your enquiry details, contact {SITE_CONTACT.phoneDisplay}.
              </p>
            </>
          ) : (
            <>
              <p>
                All custom software, ERP, automation hardware, and digital marketing deliverables are governed strictly by the signed project quotation and scope agreement.
              </p>
              <p>
                Source code IP transfer, domain/hosting renewals, third-party API/gateway fees, paid advertising budgets, and on-location travel allowances are itemized separately unless explicitly included in writing.
              </p>
            </>
          )}
        </div>
      </div>
    </main>
  );
}
