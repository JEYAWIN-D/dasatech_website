import React, { useState } from 'react';
import { Phone, MessageSquare, ArrowRight } from 'lucide-react';
import { CONTACT } from '../../data/siteContent';

interface EnquirySectionProps {
  defaultService?: string;
}

export const EnquirySection: React.FC<EnquirySectionProps> = ({ defaultService = 'Custom ERP Development' }) => {
  const [name, setName] = useState('');
  const [phone, setPhone] = useState('');
  const [email, setEmail] = useState('');
  const [company, setCompany] = useState('');
  const [service, setService] = useState(defaultService);
  const [message, setMessage] = useState('');
  const [consent, setConsent] = useState(false);
  const [websiteUrl, setWebsiteUrl] = useState(''); // honeypot
  const [status, setStatus] = useState<'idle' | 'submitting' | 'success' | 'error'>('idle');
  const [feedback, setFeedback] = useState('');

  const waHref = `https://wa.me/${CONTACT.whatsappNumber}?text=${encodeURIComponent(
    `Hello DASA TECH, I am interested in ${service}. Please contact me.`
  )}`;

  const onSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (status === 'submitting') return;
    setStatus('submitting');
    setFeedback('');

    try {
      const res = await fetch('/api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name,
          phone,
          email,
          company,
          service,
          message,
          consent,
          website_url: websiteUrl,
        }),
      });
      const data = await res.json();
      if (res.ok && data.success) {
        setStatus('success');
        setFeedback(`Enquiry saved (Ref: ${data.refCode || 'CONFIRMED'}). We will reach out shortly.`);
        setName('');
        setPhone('');
        setEmail('');
        setCompany('');
        setMessage('');
        setConsent(false);
      } else {
        setStatus('error');
        setFeedback(data.message || 'Please check your details and try again.');
      }
    } catch {
      setStatus('error');
      setFeedback('Could not reach the server. Please call or WhatsApp +91 76399 30148 directly.');
    }
  };

  return (
    <section id="enquiry" className="relative z-10 bg-[#0E0A12] text-[#F3EEE6] py-24 sm:py-32 border-t border-[#F3EEE6]/10">
      <div className="max-w-[1380px] mx-auto px-5 sm:px-10 grid grid-cols-1 lg:grid-cols-12 gap-14 items-start">
        <div className="lg:col-span-5 space-y-6">
          <p className="text-xs uppercase tracking-[0.2em] text-[#D9A441]">Tie the final knot</p>
          <h2 className="font-display-var font-bold text-3xl sm:text-5xl leading-[1.08] tracking-tight">
            Tell us what needs sorting out.
          </h2>
          <p className="text-base text-[#F3EEE6]/75 leading-relaxed max-w-md">
            Send a short note below or speak directly with founder {CONTACT.founder}. No sales script, just a practical conversation about your workflow.
          </p>

          <div className="space-y-3 pt-2 text-sm">
            <a
              href={CONTACT.phoneHref}
              className="flex items-center gap-3 p-4 rounded-xl border border-[#F3EEE6]/15 hover:border-[#E8701A] transition-colors"
            >
              <Phone className="w-4 h-4 text-[#D9A441]" />
              <span>Call {CONTACT.phoneDisplay}</span>
            </a>
            <a
              href={waHref}
              target="_blank"
              rel="noreferrer"
              className="flex items-center gap-3 p-4 rounded-xl border border-[#F3EEE6]/15 hover:border-[#25D366] transition-colors"
            >
              <MessageSquare className="w-4 h-4 text-[#25D366]" />
              <span>WhatsApp {CONTACT.phoneDisplay}</span>
            </a>
            <a
              href={CONTACT.signalHref}
              target="_blank"
              rel="noreferrer"
              className="block p-4 rounded-xl border border-[#F3EEE6]/15 hover:border-[#C9576A] transition-colors text-[#F3EEE6]/85"
            >
              Signal: <span className="text-[#D9A441] font-semibold">{CONTACT.signal}</span>
            </a>
          </div>
        </div>

        <form onSubmit={onSubmit} className="lg:col-span-7 space-y-5 bg-[#16101C]/90 border border-[#F3EEE6]/12 p-6 sm:p-10 rounded-2xl">
          <input
            type="text"
            name="website_url"
            value={websiteUrl}
            onChange={(e) => setWebsiteUrl(e.target.value)}
            tabIndex={-1}
            autoComplete="off"
            className="hidden"
            aria-hidden="true"
          />

          <div className="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <label className="block space-y-1.5 text-xs">
              <span className="text-[#F3EEE6]/75">Your name *</span>
              <input
                required
                value={name}
                onChange={(e) => setName(e.target.value)}
                placeholder="Full name"
                className="w-full rounded-lg bg-[#0E0A12] border border-[#F3EEE6]/20 px-4 py-3 text-sm text-[#F3EEE6]"
              />
            </label>
            <label className="block space-y-1.5 text-xs">
              <span className="text-[#F3EEE6]/75">Phone / WhatsApp *</span>
              <input
                required
                value={phone}
                onChange={(e) => setPhone(e.target.value)}
                placeholder="+91 98765 43210"
                className="w-full rounded-lg bg-[#0E0A12] border border-[#F3EEE6]/20 px-4 py-3 text-sm text-[#F3EEE6]"
              />
            </label>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <label className="block space-y-1.5 text-xs">
              <span className="text-[#F3EEE6]/75">Email address</span>
              <input
                type="email"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                placeholder="you@company.in"
                className="w-full rounded-lg bg-[#0E0A12] border border-[#F3EEE6]/20 px-4 py-3 text-sm text-[#F3EEE6]"
              />
            </label>
            <label className="block space-y-1.5 text-xs">
              <span className="text-[#F3EEE6]/75">Company name (optional)</span>
              <input
                value={company}
                onChange={(e) => setCompany(e.target.value)}
                placeholder="Business or factory name"
                className="w-full rounded-lg bg-[#0E0A12] border border-[#F3EEE6]/20 px-4 py-3 text-sm text-[#F3EEE6]"
              />
            </label>
          </div>

          <label className="block space-y-1.5 text-xs">
            <span className="text-[#F3EEE6]/75">What do you need? *</span>
            <select
              value={service}
              onChange={(e) => setService(e.target.value)}
              className="w-full rounded-lg bg-[#0E0A12] border border-[#F3EEE6]/20 px-4 py-3 text-sm text-[#F3EEE6]"
            >
              <option>Custom ERP Development</option>
              <option>Custom Software Development</option>
              <option>Website Development</option>
              <option>Mobile Application Development</option>
              <option>E-Commerce Development</option>
              <option>Industrial IoT &amp; Automation</option>
              <option>Smart Home Automation (Nexomatic)</option>
              <option>Digital Marketing &amp; SEO</option>
            </select>
          </label>

          <label className="block space-y-1.5 text-xs">
            <span className="text-[#F3EEE6]/75">Project requirements *</span>
            <textarea
              required
              rows={4}
              value={message}
              onChange={(e) => setMessage(e.target.value)}
              placeholder="Briefly describe your workflow, number of branches or machines, or goals."
              className="w-full rounded-lg bg-[#0E0A12] border border-[#F3EEE6]/20 px-4 py-3 text-sm text-[#F3EEE6]"
            />
          </label>

          <label className="flex items-start gap-3 text-xs text-[#F3EEE6]/75 cursor-pointer">
            <input
              type="checkbox"
              required
              checked={consent}
              onChange={(e) => setConsent(e.target.checked)}
              className="mt-0.5 accent-[#E8701A]"
            />
            <span>I consent to DASA TECH contacting me by phone, WhatsApp, or email regarding this enquiry.</span>
          </label>

          {feedback && (
            <div
              role="status"
              className={`p-3.5 rounded-lg text-xs font-medium ${
                status === 'success'
                  ? 'bg-emerald-950/70 border border-emerald-500/40 text-emerald-200'
                  : 'bg-rose-950/70 border border-rose-500/40 text-rose-200'
              }`}
            >
              {feedback}
            </div>
          )}

          {/* Thread-knotted Submit Button */}
          <div className="relative pt-2">
            <button
              type="submit"
              disabled={status === 'submitting'}
              className="relative inline-flex items-center gap-3 px-8 py-4 rounded-full bg-[#E8701A] text-[#0E0A12] font-semibold text-sm hover:bg-[#D9A441] transition-colors disabled:opacity-60"
            >
              <span>{status === 'submitting' ? 'Sending...' : 'Send project enquiry'}</span>
              <ArrowRight className="w-4 h-4" />
            </button>
          </div>
        </form>
      </div>
    </section>
  );
};
