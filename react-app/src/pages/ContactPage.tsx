import { FormEvent, useState } from 'react';
import { Phone, MessageCircle, MessageSquare, CheckCircle2, AlertCircle, MapPin } from 'lucide-react';
import { SITE_CONTACT } from '../data/siteData';
import { SERVICES_LIST, PRODUCTS_LIST } from '../data/coreCatalog';
import { enquirySchema, submitEnquiry, EnquiryFormValues } from '../lib/enquiry';
import { usePageSeo } from '../lib/seo';

const INITIAL_VALUES: EnquiryFormValues = {
  name: '',
  phone: '',
  email: '',
  company: '',
  industry: '',
  service: 'Custom ERP Development',
  budget: '',
  timeline: '',
  message: '',
  consent: true,
};

export function ContactPage() {
  usePageSeo(
    'Contact DASA TECH — Discuss Your Software, ERP or Automation Project',
    'Connect with DASA TECH in Erode, Tamil Nadu (+91 76399 30148, Signal @dasatech.99) to discuss custom ERP, software, IoT, or digital marketing.'
  );

  const [values, setValues] = useState<EnquiryFormValues>(INITIAL_VALUES);
  const [submitting, setSubmitting] = useState(false);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [successRef, setSuccessRef] = useState<string | null>(null);

  const serviceOptions = [
    ...SERVICES_LIST.map((s) => s.title),
    ...PRODUCTS_LIST.map((p) => p.name),
    'General Consultation',
  ];

  async function handleSubmit(e: FormEvent) {
    e.preventDefault();
    setErrorMsg(null);
    setSuccessRef(null);

    const parsed = enquirySchema.safeParse(values);
    if (!parsed.success) {
      setErrorMsg(parsed.error.issues[0]?.message || 'Please check the required fields.');
      return;
    }

    setSubmitting(true);
    try {
      const res = await submitEnquiry(parsed.data);
      setSuccessRef(res.refCode || 'SUBMITTED');
    } catch (err) {
      setErrorMsg(err instanceof Error ? err.message : 'Submission failed.');
    } finally {
      setSubmitting(false);
    }
  }

  const inputClass =
    'w-full px-3.5 py-2.5 rounded-studio bg-ivory border border-ink/20 focus:border-bronze focus:outline-none text-sm text-ink';

  return (
    <main className="pt-16 sm:pt-20 bg-ivory text-ink">
      <section className="bg-ink text-ivory py-16 sm:py-20 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-4">
          <span className="font-mono text-xs uppercase tracking-widest text-champagne">PROJECT CONSULTATION</span>
          <h1 className="font-display font-extrabold text-4xl sm:text-5xl text-ivory max-w-3xl">
            Let&apos;s Build Something That Moves Your Business Forward.
          </h1>
          <p className="text-lavender text-base sm:text-lg max-w-2xl">
            Share your requirements below or reach our Erode engineering team directly via phone, WhatsApp, or Signal.
          </p>
        </div>
      </section>

      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-14 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10">
        {/* Direct Channels */}
        <aside className="lg:col-span-4 space-y-4">
          <a href={SITE_CONTACT.phoneHref} className="block p-5 rounded-studio bg-white border border-ink/15 hover:border-bronze">
            <div className="font-mono text-[11px] text-bronze uppercase">Phone / Click-to-Call</div>
            <div className="font-mono font-bold text-base text-ink mt-1 flex items-center gap-2">
              <Phone className="w-4 h-4 text-bronze" />
              <span>{SITE_CONTACT.phoneDisplay}</span>
            </div>
          </a>

          <a
            href={`${SITE_CONTACT.whatsappBase}?text=${encodeURIComponent(`Hello DASA TECH, I am interested in ${values.service}.`)}`}
            target="_blank"
            rel="noopener noreferrer"
            className="block p-5 rounded-studio bg-white border border-ink/15 hover:border-bronze"
          >
            <div className="font-mono text-[11px] text-bronze uppercase">WhatsApp Enquiry</div>
            <div className="font-display font-bold text-base text-ink mt-1 flex items-center gap-2">
              <MessageCircle className="w-4 h-4 text-bronze" />
              <span>Chat on WhatsApp</span>
            </div>
          </a>

          <a
            href={SITE_CONTACT.signalHref}
            target="_blank"
            rel="noreferrer"
            className="block p-5 rounded-studio bg-white border border-ink/15 hover:border-bronze"
          >
            <div className="font-mono text-[11px] text-bronze uppercase">Signal Channel</div>
            <div className="font-mono font-bold text-base text-ink mt-1 flex items-center gap-2">
              <MessageSquare className="w-4 h-4 text-bronze" />
              <span>{SITE_CONTACT.signalHandle}</span>
            </div>
          </a>

          <div className="p-5 rounded-studio bg-white border border-ink/15 space-y-1">
            <div className="font-mono text-[11px] text-bronze uppercase flex items-center gap-1.5">
              <MapPin className="w-3.5 h-3.5" />
              <span>Location</span>
            </div>
            <div className="text-sm font-medium text-ink">{SITE_CONTACT.city}</div>
          </div>
        </aside>

        {/* DPDP-Aligned Enquiry Form */}
        <div className="lg:col-span-8 rounded-studio bg-white border border-ink/15 p-6 sm:p-10">
          {successRef ? (
            <div className="p-6 rounded-studio bg-ivory border border-bronze/40 space-y-3" role="status">
              <div className="flex items-center gap-2 text-bronze font-display font-bold text-xl">
                <CheckCircle2 className="w-6 h-6" />
                <span>Enquiry Saved Successfully</span>
              </div>
              <p className="text-sm text-ink/85">
                Your enquiry has been logged for our engineering team. Reference code: <strong className="font-mono">{successRef}</strong>.
              </p>
              <button
                type="button"
                onClick={() => {
                  setValues(INITIAL_VALUES);
                  setSuccessRef(null);
                }}
                className="px-4 py-2 rounded-studio bg-ink text-ivory text-xs font-mono"
              >
                Submit Another Enquiry
              </button>
            </div>
          ) : (
            <form onSubmit={handleSubmit} className="space-y-5" noValidate>
              {errorMsg && (
                <div className="p-4 rounded-studio bg-logoCopper/10 border border-logoCopper/40 text-logoCopper text-sm flex items-center gap-2" role="alert">
                  <AlertCircle className="w-4 h-4 shrink-0" />
                  <span>{errorMsg}</span>
                </div>
              )}

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label htmlFor="enq-name" className="block font-mono text-xs text-ink/75 mb-1">Full Name *</label>
                  <input id="enq-name" type="text" required value={values.name} onChange={(e) => setValues({ ...values, name: e.target.value })} className={inputClass} />
                </div>
                <div>
                  <label htmlFor="enq-phone" className="block font-mono text-xs text-ink/75 mb-1">Phone / WhatsApp *</label>
                  <input id="enq-phone" type="tel" required value={values.phone} onChange={(e) => setValues({ ...values, phone: e.target.value })} className={inputClass} />
                </div>
                <div>
                  <label htmlFor="enq-email" className="block font-mono text-xs text-ink/75 mb-1">Email (Optional)</label>
                  <input id="enq-email" type="email" value={values.email || ''} onChange={(e) => setValues({ ...values, email: e.target.value })} className={inputClass} />
                </div>
                <div>
                  <label htmlFor="enq-company" className="block font-mono text-xs text-ink/75 mb-1">Company / Business (Optional)</label>
                  <input id="enq-company" type="text" value={values.company || ''} onChange={(e) => setValues({ ...values, company: e.target.value })} className={inputClass} />
                </div>
                <div>
                  <label htmlFor="enq-service" className="block font-mono text-xs text-ink/75 mb-1">Service or Product *</label>
                  <select id="enq-service" value={values.service} onChange={(e) => setValues({ ...values, service: e.target.value })} className={inputClass}>
                    {serviceOptions.map((opt) => (
                      <option key={opt} value={opt}>{opt}</option>
                    ))}
                  </select>
                </div>
                <div>
                  <label htmlFor="enq-industry" className="block font-mono text-xs text-ink/75 mb-1">Industry (Optional)</label>
                  <input id="enq-industry" type="text" value={values.industry || ''} onChange={(e) => setValues({ ...values, industry: e.target.value })} className={inputClass} />
                </div>
              </div>

              <div>
                <label htmlFor="enq-msg" className="block font-mono text-xs text-ink/75 mb-1">Project Requirements *</label>
                <textarea id="enq-msg" rows={4} required value={values.message} onChange={(e) => setValues({ ...values, message: e.target.value })} className={inputClass} placeholder="Describe your workflow, users, branches, or automation goals..." />
              </div>

              <label className="flex items-start gap-2.5 text-xs text-ink/80 cursor-pointer">
                <input
                  type="checkbox"
                  checked={values.consent}
                  onChange={(e) => setValues({ ...values, consent: e.target.checked as true })}
                  className="mt-0.5 accent-bronze"
                />
                <span>
                  I consent to DASA TECH contacting me regarding this enquiry in line with our Privacy Policy (DPDP Act 2023).
                </span>
              </label>

              <button
                type="submit"
                disabled={submitting}
                className="px-7 py-3.5 rounded-studio bg-ink text-ivory font-display font-bold text-sm hover:bg-plum transition-colors disabled:opacity-60"
              >
                {submitting ? 'Submitting Enquiry...' : 'Submit Project Enquiry'}
              </button>
            </form>
          )}
        </div>
      </section>
    </main>
  );
}
