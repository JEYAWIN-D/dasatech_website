import { useState, useEffect } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { ChevronDown, Menu, X, Phone, ArrowUpRight } from 'lucide-react';
import { SERVICES_NAV, PRODUCTS_NAV, SITE_CONTACT } from '../../data/siteData';

export function GlassNavbar() {
  const [openMenu, setOpenMenu] = useState<'services' | 'products' | null>(null);
  const [mobileOpen, setMobileOpen] = useState(false);
  const { pathname } = useLocation();

  useEffect(() => {
    setOpenMenu(null);
    setMobileOpen(false);
  }, [pathname]);

  useEffect(() => {
    const onKey = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        setOpenMenu(null);
        setMobileOpen(false);
      }
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, []);

  const navLinkClass = (path: string) =>
    `px-3 py-2 text-sm font-medium transition-colors rounded-studio focus:outline-none focus-visible:ring-2 focus-visible:ring-champagne ${
      pathname === path ? 'text-champagne' : 'text-ivory/85 hover:text-ivory'
    }`;

  return (
    <header className="fixed top-0 inset-x-0 z-50 glass-nav">
      <div className="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-12 h-16 sm:h-20 flex items-center justify-between gap-4">
        {/* Brand */}
        <Link to="/" className="flex items-center gap-3 shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-champagne rounded-studio">
          <img
            src="/dasa-emblem.png"
            alt="DASA TECH Logo"
            width={36}
            height={36}
            className="w-9 h-9 object-contain"
          />
          <div className="leading-tight">
            <span className="block font-display font-bold text-base tracking-tight text-ivory">DASA TECH</span>
            <span className="block font-mono text-[10px] tracking-widest text-champagne uppercase">Engineered Precision</span>
          </div>
        </Link>

        {/* Desktop Navigation */}
        <nav aria-label="Main Navigation" className="hidden lg:flex items-center gap-1">
          <Link to="/" className={navLinkClass('/')}>Home</Link>
          <Link to="/about" className={navLinkClass('/about')}>About</Link>

          {/* Services MegaMenu Trigger */}
          <div className="relative">
            <button
              type="button"
              aria-expanded={openMenu === 'services'}
              onClick={() => setOpenMenu(openMenu === 'services' ? null : 'services')}
              className="px-3 py-2 text-sm font-medium text-ivory/85 hover:text-ivory inline-flex items-center gap-1 rounded-studio focus:outline-none focus-visible:ring-2 focus-visible:ring-champagne"
            >
              <span>Services</span>
              <ChevronDown className={`w-4 h-4 transition-transform ${openMenu === 'services' ? 'rotate-180 text-champagne' : ''}`} />
            </button>

            {openMenu === 'services' && (
              <div className="absolute left-0 top-full mt-3 w-[640px] rounded-lg bg-charcoal border border-champagne/25 shadow-2xl p-6 grid grid-cols-2 gap-4">
                {SERVICES_NAV.map((s) => (
                  <Link
                    key={s.slug}
                    to={`/services/${s.slug}`}
                    className="p-3 rounded-studio border border-white/10 hover:border-champagne/60 bg-ink/50 transition-colors group"
                  >
                    <div className="flex items-center justify-between gap-2">
                      <span className="font-mono text-[10px] text-champagne uppercase tracking-wider">{s.pillar}</span>
                      <ArrowUpRight className="w-3.5 h-3.5 text-lavender group-hover:text-champagne" />
                    </div>
                    <div className="font-display font-semibold text-sm text-ivory mt-1">{s.title}</div>
                    <p className="text-xs text-lavender/80 mt-1 line-clamp-2">{s.summary}</p>
                  </Link>
                ))}
              </div>
            )}
          </div>

          {/* Products MegaMenu Trigger */}
          <div className="relative">
            <button
              type="button"
              aria-expanded={openMenu === 'products'}
              onClick={() => setOpenMenu(openMenu === 'products' ? null : 'products')}
              className="px-3 py-2 text-sm font-medium text-ivory/85 hover:text-ivory inline-flex items-center gap-1 rounded-studio focus:outline-none focus-visible:ring-2 focus-visible:ring-champagne"
            >
              <span>Products</span>
              <ChevronDown className={`w-4 h-4 transition-transform ${openMenu === 'products' ? 'rotate-180 text-champagne' : ''}`} />
            </button>

            {openMenu === 'products' && (
              <div className="absolute left-0 top-full mt-3 w-[600px] rounded-lg bg-charcoal border border-champagne/25 shadow-2xl p-6 grid grid-cols-2 gap-3">
                {PRODUCTS_NAV.map((p) => (
                  <Link
                    key={p.slug}
                    to={`/products/${p.slug}`}
                    className="p-3 rounded-studio border border-white/10 hover:border-champagne/60 bg-ink/50 transition-colors"
                  >
                    <div className="flex items-center justify-between gap-2">
                      <span className="font-mono text-[10px] text-lavender">{p.category}</span>
                      <span className="font-mono text-[10px] px-1.5 py-0.5 rounded bg-plum text-champagne">{p.status}</span>
                    </div>
                    <div className="font-display font-semibold text-sm text-ivory mt-1">{p.name}</div>
                  </Link>
                ))}
              </div>
            )}
          </div>

          <Link to="/industries/manufacturing" className={navLinkClass('/industries')}>Industries</Link>
          <Link to="/projects" className={navLinkClass('/projects')}>Portfolio</Link>
          <Link to="/blog" className={navLinkClass('/blog')}>Insights</Link>
          <Link to="/contact" className={navLinkClass('/contact')}>Contact</Link>
        </nav>

        {/* Desktop Actions */}
        <div className="hidden lg:flex items-center gap-3">
          <a
            href={SITE_CONTACT.phoneHref}
            className="px-3 py-2 text-xs font-mono text-lavender hover:text-champagne inline-flex items-center gap-1.5"
          >
            <Phone className="w-3.5 h-3.5 text-champagne" />
            <span>{SITE_CONTACT.phoneDisplay}</span>
          </a>
          <Link
            to="/contact"
            className="px-4 py-2.5 rounded-studio bg-champagne text-ink font-display font-semibold text-xs hover:bg-champagne/90 transition-colors"
          >
            Discuss Your Project
          </Link>
        </div>

        {/* Mobile Toggle */}
        <button
          type="button"
          onClick={() => setMobileOpen(!mobileOpen)}
          className="lg:hidden p-2 rounded-studio border border-champagne/30 text-ivory"
          aria-label={mobileOpen ? 'Close navigation menu' : 'Open navigation menu'}
        >
          {mobileOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
        </button>
      </div>

      {/* Mobile Full-Screen Drawer */}
      {mobileOpen && (
        <div className="lg:hidden bg-ink border-t border-champagne/20 px-5 py-6 space-y-4 max-h-[80vh] overflow-y-auto">
          <div className="grid grid-cols-1 gap-2">
            <Link to="/" className="py-2.5 text-base font-display font-semibold text-ivory border-b border-white/10">Home</Link>
            <Link to="/about" className="py-2.5 text-base font-display font-semibold text-ivory border-b border-white/10">About</Link>
            <Link to="/services/custom-erp" className="py-2.5 text-base font-display font-semibold text-ivory border-b border-white/10">Services (Custom ERP Prototype)</Link>
            <Link to="/products/dasa-expenses" className="py-2.5 text-base font-display font-semibold text-ivory border-b border-white/10">Products</Link>
            <Link to="/projects" className="py-2.5 text-base font-display font-semibold text-ivory border-b border-white/10">Portfolio</Link>
            <Link to="/blog" className="py-2.5 text-base font-display font-semibold text-ivory border-b border-white/10">Insights</Link>
            <Link to="/contact" className="py-2.5 text-base font-display font-semibold text-ivory">Contact</Link>
          </div>
          <Link
            to="/contact"
            className="block w-full text-center py-3 rounded-studio bg-champagne text-ink font-display font-bold text-sm"
          >
            Discuss Your Project
          </Link>
        </div>
      )}
    </header>
  );
}
