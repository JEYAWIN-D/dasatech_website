import React from 'react';
import { Link } from 'react-router-dom';
import { MessageSquare, Phone } from 'lucide-react';
import { CONTACT } from '../../data/siteContent';

export const Footer: React.FC = () => {
  const waHref = `https://wa.me/${CONTACT.whatsappNumber}?text=${encodeURIComponent(
    'Hello DASA TECH, I would like to discuss a project.'
  )}`;

  return (
    <footer className="relative z-10 bg-[#0E0A12] text-[#F3EEE6] border-t border-[#F3EEE6]/10 pb-20 md:pb-12">
      <div className="max-w-[1380px] mx-auto px-5 sm:px-10 py-14 grid grid-cols-1 md:grid-cols-12 gap-10">
        <div className="md:col-span-5 space-y-4">
          <div className="flex items-center gap-3">
            <img src="/dasa-logo.png" alt="DASA TECH" className="h-9 w-auto" />
            <span className="font-display-var font-bold text-lg">DASA TECH Software Solutions</span>
          </div>
          <p className="text-sm text-[#F3EEE6]/70 max-w-md leading-relaxed">
            Custom software, ERP platforms, websites, mobile apps, industrial automation, smart homes with Nexomatic, and digital growth from Erode, Tamil Nadu.
          </p>
          <div className="text-sm text-[#F3EEE6]/80 space-y-1">
            <div>Phone &amp; WhatsApp: <a href={CONTACT.phoneHref} className="text-[#E8701A] font-semibold">{CONTACT.phoneDisplay}</a></div>
            <div>Signal: <a href={CONTACT.signalHref} target="_blank" rel="noreferrer" className="text-[#D9A441] font-semibold">{CONTACT.signal}</a></div>
            <div>Location: {CONTACT.location}</div>
          </div>
        </div>

        <div className="md:col-span-3 space-y-3 text-sm">
          <div className="text-xs uppercase tracking-wider text-[#F3EEE6]/50">Company</div>
          <ul className="space-y-2 text-[#F3EEE6]/80">
            <li><Link to="/about" className="hover:text-[#E8701A]">About</Link></li>
            <li><Link to="/services" className="hover:text-[#E8701A]">Services</Link></li>
            <li><Link to="/products" className="hover:text-[#E8701A]">Products</Link></li>
            <li><Link to="/blog" className="hover:text-[#E8701A]">Blog</Link></li>
            <li><Link to="/contact" className="hover:text-[#E8701A]">Contact</Link></li>
          </ul>
        </div>

        <div className="md:col-span-4 space-y-3 text-sm">
          <div className="text-xs uppercase tracking-wider text-[#F3EEE6]/50">Strands &amp; Legal</div>
          <ul className="space-y-2 text-[#F3EEE6]/80">
            <li><Link to="/services/software-development" className="hover:text-[#E8701A]">Build — Software &amp; ERP</Link></li>
            <li><Link to="/services/iot-solutions" className="hover:text-[#D9A441]">Automate — Industrial &amp; Home</Link></li>
            <li><Link to="/digital-marketing" className="hover:text-[#C9576A]">Grow — Search &amp; Media</Link></li>
            <li><Link to="/privacy" className="hover:text-[#F3EEE6]">Privacy policy</Link></li>
            <li><Link to="/terms" className="hover:text-[#F3EEE6]">Terms and conditions</Link></li>
          </ul>
        </div>
      </div>

      {/* Mobile sticky bar */}
      <div className="md:hidden fixed bottom-0 inset-x-0 z-50 bg-[#0E0A12]/95 border-t border-[#F3EEE6]/15 px-4 py-2.5 grid grid-cols-3 gap-2">
        <a href={CONTACT.phoneHref} className="inline-flex items-center justify-center gap-1.5 py-2.5 rounded-full bg-[#F3EEE6]/10 text-xs font-semibold text-[#F3EEE6]">
          <Phone className="w-3.5 h-3.5 text-[#D9A441]" />
          <span>Call</span>
        </a>
        <a href={waHref} target="_blank" rel="noreferrer" className="inline-flex items-center justify-center gap-1.5 py-2.5 rounded-full bg-[#25D366] text-xs font-semibold text-[#052e16]">
          <MessageSquare className="w-3.5 h-3.5" />
          <span>WhatsApp</span>
        </a>
        <Link to="/contact" className="inline-flex items-center justify-center py-2.5 rounded-full bg-[#E8701A] text-xs font-semibold text-[#0E0A12]">
          Enquire
        </Link>
      </div>
    </footer>
  );
};
