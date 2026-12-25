import React, { useRef } from 'react';
import { Link, useParams } from 'react-router-dom';
import { ArrowLeft, ArrowRight, Check } from 'lucide-react';
import { ThreadCanvas } from '../components/thread/ThreadCanvas';
import { EnquirySection } from '../components/sections/EnquirySection';
import { SERVICES_LIST } from '../data/pagesCatalog';

const SLUG_ALIASES: Record<string, string> = {
  'mobile-app-development': 'web-mobile',
  'erp-solutions': 'custom-erp',
  'industrial-automation': 'iot-solutions',
  'ai-development': 'ai-solutions',
  'ecommerce': 'ecommerce-development',
  'erp-development': 'custom-erp',
  'textile-erp': 'custom-erp',
};

export const ServiceDetailPage: React.FC<{ forcedSlug?: string }> = ({ forcedSlug }) => {
  const { id } = useParams();
  const rawSlug = forcedSlug || id || 'software-development';
  const resolvedSlug = SLUG_ALIASES[rawSlug] || rawSlug;
  const srv = SERVICES_LIST.find((s) => s.id === resolvedSlug) || SERVICES_LIST[0];
  const scrollRef = useRef(0);

  return (
    <div className="relative bg-[#0E0A12] text-[#F3EEE6] pt-16 sm:pt-20">
      <ThreadCanvas scrollProgressRef={scrollRef} lite />

      <section className="relative z-10 py-16 sm:py-24 border-b border-[#F3EEE6]/10">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 space-y-8">
          <Link to="/services" className="inline-flex items-center gap-2 text-xs text-[#F3EEE6]/70 hover:text-[#E8701A]">
            <ArrowLeft className="w-3.5 h-3.5" />
            <span>Back to services</span>
          </Link>

          <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div className="lg:col-span-6 space-y-5">
              <div className="text-xs uppercase tracking-widest font-semibold" style={{ color: srv.strandColor }}>
                {srv.strand} strand
              </div>
              <h1 className="font-display-var font-bold text-4xl sm:text-5xl leading-[1.06]">{srv.title}</h1>
              <p className="text-lg text-[#F3EEE6]/85 leading-relaxed">{srv.headline}</p>
              <p className="text-sm sm:text-base text-[#F3EEE6]/70 leading-relaxed">{srv.summary}</p>
              <a
                href="#enquiry"
                className="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#E8701A] text-[#0E0A12] font-semibold text-sm"
              >
                <span>Discuss your project</span>
                <ArrowRight className="w-4 h-4" />
              </a>
            </div>
            <div className="lg:col-span-6 overflow-hidden border border-[#F3EEE6]/15 aspect-[16/10]">
              <img src={srv.image} alt={srv.title} className="w-full h-full object-cover" />
            </div>
          </div>
        </div>
      </section>

      {/* Problem vs Solution */}
      <section className="relative z-10 bg-[#F3EEE6] text-[#0E0A12] py-16 sm:py-20">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 grid grid-cols-1 md:grid-cols-2 gap-10">
          <div className="border-l-2 border-[#7A1F2B] pl-5 space-y-2">
            <div className="text-xs uppercase tracking-wider font-semibold text-[#7A1F2B]">The problem</div>
            <p className="text-base text-[#0E0A12]/85 leading-relaxed">{srv.problem}</p>
          </div>
          <div className="border-l-2 border-[#E8701A] pl-5 space-y-2">
            <div className="text-xs uppercase tracking-wider font-semibold text-[#E8701A]">How we solve it</div>
            <p className="text-base text-[#0E0A12]/85 leading-relaxed">{srv.solution}</p>
          </div>
        </div>
      </section>

      {/* Architecture & Deliverables */}
      <section className="relative z-10 max-w-[1380px] mx-auto px-5 sm:px-10 py-20 space-y-16">
        <div className="space-y-6">
          <p className="text-xs uppercase tracking-[0.2em] text-[#D9A441]">System architecture</p>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {srv.layers.map((ly, i) => (
              <div key={ly.name} className="border-t-2 border-[#E8701A] pt-4 space-y-2">
                <div className="text-xs text-[#D9A441]">Layer 0{i + 1}</div>
                <h2 className="font-display-var font-bold text-xl">{ly.name}</h2>
                <p className="text-sm text-[#F3EEE6]/75 leading-relaxed">{ly.role}</p>
              </div>
            ))}
          </div>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 border-t border-[#F3EEE6]/10 pt-12">
          <div className="lg:col-span-5 space-y-4">
            <p className="text-xs uppercase tracking-[0.2em] text-[#C9576A]">Technology stack</p>
            <div className="flex flex-wrap gap-2">
              {srv.stack.map((t) => (
                <span key={t} className="px-3.5 py-1.5 border border-[#F3EEE6]/20 text-xs font-medium">
                  {t}
                </span>
              ))}
            </div>
          </div>

          <div className="lg:col-span-7 space-y-4">
            <p className="text-xs uppercase tracking-[0.2em] text-[#E8701A]">Deliverables</p>
            <ul className="space-y-3">
              {srv.deliverables.map((d) => (
                <li key={d} className="flex items-start gap-3 text-sm sm:text-base text-[#F3EEE6]/85">
                  <Check className="w-4 h-4 text-[#D9A441] mt-1 shrink-0" />
                  <span>{d}</span>
                </li>
              ))}
            </ul>
          </div>
        </div>
      </section>

      <EnquirySection defaultService={srv.title} />
    </div>
  );
};
