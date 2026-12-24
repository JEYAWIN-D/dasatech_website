import { Phone, MessageCircle } from 'lucide-react';
import { SITE_CONTACT } from '../../data/siteData';

export function StickyContactBar() {
  return (
    <div className="md:hidden fixed bottom-0 inset-x-0 z-40 bg-ink/95 border-t border-champagne/30 px-4 py-2.5 flex items-center justify-between gap-2.5">
      <a
        href={SITE_CONTACT.phoneHref}
        className="flex-1 py-2.5 px-3 rounded-studio bg-charcoal border border-champagne/40 text-ivory font-mono text-xs font-semibold flex items-center justify-center gap-1.5"
      >
        <Phone className="w-3.5 h-3.5 text-champagne" />
        <span>Call Now</span>
      </a>
      <a
        href={`${SITE_CONTACT.whatsappBase}?text=${encodeURIComponent('Hello DASA TECH, I would like to discuss a project.')}`}
        target="_blank"
        rel="noopener noreferrer"
        className="flex-1 py-2.5 px-3 rounded-studio bg-champagne text-ink font-display text-xs font-bold flex items-center justify-center gap-1.5"
      >
        <MessageCircle className="w-3.5 h-3.5" />
        <span>WhatsApp</span>
      </a>
    </div>
  );
}
