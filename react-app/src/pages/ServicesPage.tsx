import React, { useRef } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';
import { ThreadCanvas } from '../components/thread/ThreadCanvas';
import { EnquirySection } from '../components/sections/EnquirySection';
import { SERVICES_LIST } from '../data/pagesCatalog';

export const ServicesPage: React.FC = () => {
  const scrollRef = useRef(0);

  return (
    <div className="relative bg-[#0E0A12] text-[#F3EEE6] pt-16 sm:pt-20">
      <ThreadCanvas scrollProgressRef={scrollRef} lite />

      <section className="relative z-10 py-20 sm:py-28 border-b border-[#F3EEE6]/10">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 space-y-6">
          <p className="text-xs uppercase tracking-[0.2em] text-[#E8701A]">Services</p>
          <h1 className="font-display-var font-bold text-4xl sm:text-6xl leading-[1.06] max-w-4xl">
            Three strands of engineering: Build, Automate, and Grow.
          </h1>
          <p className="text-base sm:text-xl text-[#F3EEE6]/75 max-w-2xl leading-relaxed">
            Select any capability below to inspect its system architecture, technology stack, and concrete deliverables.
          </p>
        </div>
      </section>

      <section className="relative z-10 max-w-[1380px] mx-auto px-5 sm:px-10 py-20 divide-y divide-[#F3EEE6]/12">
        {SERVICES_LIST.map((srv) => (
          <article key={srv.id} className="py-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div className="lg:col-span-5 overflow-hidden border border-[#F3EEE6]/15 aspect-[16/10]">
              <img src={srv.image} alt={srv.title} loading="lazy" className="w-full h-full object-cover" />
            </div>
            <div className="lg:col-span-7 space-y-4">
              <div className="text-xs uppercase tracking-widest font-semibold" style={{ color: srv.strandColor }}>
                {srv.strand}
              </div>
              <h2 className="font-display-var font-bold text-2xl sm:text-4xl">{srv.title}</h2>
              <p className="text-sm sm:text-base text-[#F3EEE6]/75 leading-relaxed max-w-2xl">{srv.summary}</p>
              <Link
                to={`/services/${srv.id}`}
                className="inline-flex items-center gap-2 text-sm font-semibold pt-1"
                style={{ color: srv.strandColor }}
              >
                <span>Explore architecture and deliverables</span>
                <ArrowRight className="w-4 h-4" />
              </Link>
            </div>
          </article>
        ))}
      </section>

      <EnquirySection />
    </div>
  );
};
