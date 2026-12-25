import React, { useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { Menu, Phone, X } from 'lucide-react';
import { CONTACT } from '../../data/siteContent';

const NAV_LINKS = [
  { label: 'Home', to: '/' },
  { label: 'About', to: '/about' },
  { label: 'Services', to: '/services' },
  { label: 'Products', to: '/products' },
  { label: 'Blog', to: '/blog' },
  { label: 'Contact', to: '/contact' },
];

export const Navbar: React.FC = () => {
  const [open, setOpen] = useState(false);
  const { pathname } = useLocation();

  return (
    <header className="fixed top-0 inset-x-0 z-50 bg-[#0E0A12]/90 backdrop-blur-md border-b border-[#F3EEE6]/10">
      <div className="max-w-[1380px] mx-auto px-5 sm:px-10 h-16 sm:h-20 flex items-center justify-between gap-4">
        <Link to="/" className="flex items-center gap-3 shrink-0" onClick={() => setOpen(false)}>
          <img src="/dasa-logo.png" alt="DASA TECH" className="h-9 sm:h-10 w-auto" />
          <span className="font-display-var font-bold text-base sm:text-lg tracking-tight text-[#F3EEE6]">
            DASA TECH
          </span>
        </Link>

        <nav className="hidden md:flex items-center gap-7" aria-label="Primary">
          {NAV_LINKS.map((item) => {
            const active = item.to === '/' ? pathname === '/' : pathname.startsWith(item.to);
            return (
              <Link
                key={item.to}
                to={item.to}
                className={`text-sm font-medium transition-colors ${
                  active ? 'text-[#E8701A]' : 'text-[#F3EEE6]/80 hover:text-[#F3EEE6]'
                }`}
              >
                {item.label}
              </Link>
            );
          })}
        </nav>

        <div className="flex items-center gap-3">
          <a
            href={CONTACT.phoneHref}
            className="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#D9A441]/40 text-xs font-medium text-[#F3EEE6] hover:border-[#E8701A]"
          >
            <Phone className="w-3.5 h-3.5 text-[#D9A441]" />
            <span>{CONTACT.phoneDisplay}</span>
          </a>
          <Link
            to="/contact"
            className="hidden lg:inline-flex items-center px-5 py-2.5 rounded-full bg-[#E8701A] text-[#0E0A12] font-semibold text-xs hover:bg-[#D9A441] transition-colors"
          >
            Discuss your project
          </Link>
          <button
            type="button"
            onClick={() => setOpen((v) => !v)}
            className="md:hidden p-2 rounded-lg border border-[#F3EEE6]/15 text-[#F3EEE6]"
            aria-label="Toggle navigation menu"
            aria-expanded={open}
          >
            {open ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
          </button>
        </div>
      </div>

      {open && (
        <div className="md:hidden bg-[#0E0A12] border-t border-[#F3EEE6]/10 px-5 py-6 space-y-4">
          {NAV_LINKS.map((item) => (
            <Link
              key={item.to}
              to={item.to}
              onClick={() => setOpen(false)}
              className="block text-base font-medium text-[#F3EEE6] py-1.5"
            >
              {item.label}
            </Link>
          ))}
          <div className="pt-3 border-t border-[#F3EEE6]/10 flex flex-col gap-3">
            <a href={CONTACT.phoneHref} className="inline-flex items-center gap-2 text-sm text-[#D9A441] font-medium">
              <Phone className="w-4 h-4" />
              <span>{CONTACT.phoneDisplay}</span>
            </a>
            <Link
              to="/contact"
              onClick={() => setOpen(false)}
              className="inline-flex justify-center px-5 py-3 rounded-full bg-[#E8701A] text-[#0E0A12] font-semibold text-sm"
            >
              Discuss your project
            </Link>
          </div>
        </div>
      )}
    </header>
  );
};
