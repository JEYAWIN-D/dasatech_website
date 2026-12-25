import React, { useRef } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, ExternalLink } from 'lucide-react';
import { ThreadCanvas } from '../components/thread/ThreadCanvas';
import { EnquirySection } from '../components/sections/EnquirySection';
import { PRODUCTS_WEAVE } from '../data/siteContent';

export const ProductsPage: React.FC = () => {
  const scrollRef = useRef(0);

  return (
    <div className="relative bg-[#0E0A12] text-[#F3EEE6] pt-16 sm:pt-20">
      <ThreadCanvas scrollProgressRef={scrollRef} lite />

      <section className="relative z-10 py-20 sm:py-28 border-b border-[#F3EEE6]/10">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 space-y-6">
          <p className="text-xs uppercase tracking-[0.2em] text-[#E8701A]">Products</p>
          <h1 className="font-display-var font-bold text-4xl sm:text-6xl leading-[1.06] max-w-4xl">
            Production software suites woven for daily operations.
          </h1>
          <p className="text-base sm:text-xl text-[#F3EEE6]/75 max-w-2xl leading-relaxed">
            Expenses, Pharmacy ERP, School ERP, Warehouse WMS, SnapFlow Studio AI, and Commerce Engine.
          </p>
        </div>
      </section>

      <section className="relative z-10 max-w-[1380px] mx-auto px-5 sm:px-10 py-20 space-y-16">
        {PRODUCTS_WEAVE.map((prod) => (
          <article key={prod.id} className="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center border-b border-[#F3EEE6]/10 pb-14">
            <div className="lg:col-span-6 overflow-hidden border border-[#F3EEE6]/15 aspect-[16/10]">
              <img src={prod.image} alt={prod.name} loading="lazy" className="w-full h-full object-cover" />
            </div>
            <div className="lg:col-span-6 space-y-4">
              <div className="text-xs uppercase tracking-widest text-[#D9A441]">{prod.category}</div>
              <h2 className="font-display-var font-bold text-3xl sm:text-4xl">{prod.name}</h2>
              <p className="text-base text-[#F3EEE6]/75 leading-relaxed">{prod.summary}</p>
              {prod.external ? (
                <a
                  href={prod.href}
                  target="_blank"
                  rel="noreferrer"
                  className="inline-flex items-center gap-2 text-sm font-semibold text-[#E8701A]"
                >
                  <span>Open {prod.name}</span>
                  <ExternalLink className="w-4 h-4" />
                </a>
              ) : (
                <Link
                  to={prod.href}
                  className="inline-flex items-center gap-2 text-sm font-semibold text-[#E8701A]"
                >
                  <span>Explore {prod.name}</span>
                  <ArrowRight className="w-4 h-4" />
                </Link>
              )}
            </div>
          </article>
        ))}
      </section>

      <EnquirySection />
    </div>
  );
};
