import { Link } from 'react-router-dom';
import { Phone, MessageSquare, Shield } from 'lucide-react';
import { SITE_CONTACT } from '../../data/siteData';

export function Footer() {
  return (
    <footer className="bg-ink text-ivory border-t border-champagne/20 pb-20 md:pb-10">
      <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
        <div className="space-y-4">
          <div className="font-display font-bold text-lg text-ivory">DASA TECH</div>
          <p className="text-sm text-lavender/85 leading-relaxed max-w-xs">
            Engineering business software, custom ERP platforms, connected automation systems, and digital growth solutions from {SITE_CONTACT.city}.
          </p>
          <div className="space-y-2 text-xs font-mono text-champagne">
            <a href={SITE_CONTACT.phoneHref} className="flex items-center gap-2 hover:underline">
              <Phone className="w-3.5 h-3.5" />
              <span>{SITE_CONTACT.phoneDisplay}</span>
            </a>
            <a href={SITE_CONTACT.signalHref} target="_blank" rel="noreferrer" className="flex items-center gap-2 text-lavender hover:text-champagne">
              <MessageSquare className="w-3.5 h-3.5" />
              <span>Signal: {SITE_CONTACT.signalHandle}</span>
            </a>
          </div>
        </div>

        <div className="space-y-3">
          <div className="font-mono text-xs uppercase tracking-widest text-champagne">Services</div>
          <ul className="space-y-2 text-sm text-lavender/85">
            <li><Link to="/services/custom-erp" className="hover:text-ivory">Custom ERP Development</Link></li>
            <li><Link to="/services/software-development" className="hover:text-ivory">Software Engineering</Link></li>
            <li><Link to="/services/web-mobile" className="hover:text-ivory">Web &amp; Mobile Apps</Link></li>
            <li><Link to="/services/industrial-automation" className="hover:text-ivory">Industrial IoT &amp; Automation</Link></li>
            <li><Link to="/services/digital-marketing" className="hover:text-ivory">Digital Marketing &amp; SEO</Link></li>
          </ul>
        </div>

        <div className="space-y-3">
          <div className="font-mono text-xs uppercase tracking-widest text-champagne">Platforms</div>
          <ul className="space-y-2 text-sm text-lavender/85">
            <li><a href="https://expense.dasatech.in" target="_blank" rel="noreferrer" className="hover:text-ivory">DASA EXPENCES</a></li>
            <li><a href="https://pharmacy.dasatech.in/" target="_blank" rel="noreferrer" className="hover:text-ivory">DASA Pharmacy ERP</a></li>
            <li><Link to="/products/school-erp" className="hover:text-ivory">DASA EduCore Campus ERP</Link></li>
            <li><Link to="/products/warehouse-erp" className="hover:text-ivory">DASA WMS Hub</Link></li>
            <li><Link to="/products/snapshare-social" className="hover:text-ivory">DASA SnapShare / SnapFlow</Link></li>
          </ul>
        </div>

        <div className="space-y-3">
          <div className="font-mono text-xs uppercase tracking-widest text-champagne">Trust &amp; Legal</div>
          <ul className="space-y-2 text-sm text-lavender/85">
            <li><Link to="/security" className="hover:text-ivory inline-flex items-center gap-1.5"><Shield className="w-3.5 h-3.5 text-champagne" /> Security Architecture</Link></li>
            <li><Link to="/privacy" className="hover:text-ivory">Privacy Policy</Link></li>
            <li><Link to="/terms" className="hover:text-ivory">Terms &amp; Conditions</Link></li>
            <li><Link to="/contact" className="hover:text-ivory">Discuss Your Project</Link></li>
          </ul>
        </div>
      </div>

      <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs font-mono text-lavender/70">
        <span>© {new Date().getFullYear()} {SITE_CONTACT.company}</span>
        <span>Stage 2 React Architecture Preview — {SITE_CONTACT.city}</span>
      </div>
    </footer>
  );
}
