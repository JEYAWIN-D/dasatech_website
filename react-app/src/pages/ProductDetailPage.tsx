import React, { useRef } from 'react';
import { Link, useParams } from 'react-router-dom';
import { ArrowLeft, ArrowRight } from 'lucide-react';
import { ThreadCanvas } from '../components/thread/ThreadCanvas';
import { EnquirySection } from '../components/sections/EnquirySection';
import { PRODUCTS_WEAVE } from '../data/siteContent';

const PRODUCT_SLUG_MAP: Record<string, string> = {
  'dasa-expenses': 'expenses',
  'expense-management': 'expenses',
  'warehouse-erp': 'warehouse-wms',
  'snapshare-social': 'snapflow-studio-ai',
};

export const ProductDetailPage: React.FC = () => {
  const { id } = useParams();
  const key = PRODUCT_SLUG_MAP[id || ''] || id || 'expenses';
  const prod = PRODUCTS_WEAVE.find((p) => p.id === key) || PRODUCTS_WEAVE[0];
  const scrollRef = useRef(0);

  return (
    <div className="relative bg-[#0E0A12] text-[#F3EEE6] pt-16 sm:pt-20">
      <ThreadCanvas scrollProgressRef={scrollRef} lite />

      <section className="relative z-10 py-20 sm:py-28">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 space-y-8">
          <Link to="/products" className="inline-flex items-center gap-2 text-xs text-[#F3EEE6]/70 hover:text-[#E8701A]">
            <ArrowLeft className="w-3.5 h-3.5" />
            <span>Back to products</span>
          </Link>

          <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div className="lg:col-span-6 space-y-5">
              <div className="text-xs uppercase tracking-widest text-[#D9A441]">{prod.category}</div>
              <h1 className="font-display-var font-bold text-4xl sm:text-6xl leading-[1.06]">{prod.name}</h1>
              <p className="text-base sm:text-xl text-[#F3EEE6]/75 leading-relaxed">{prod.summary}</p>
              <a
                href="#enquiry"
                className="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#E8701A] text-[#0E0A12] font-semibold text-sm"
              >
                <span>Request a demo</span>
                <ArrowRight className="w-4 h-4" />
              </a>
            </div>
            <div className="lg:col-span-6 overflow-hidden border border-[#F3EEE6]/15 aspect-[16/10]">
              <img src={prod.image} alt={prod.name} className="w-full h-full object-cover" />
            </div>
          </div>
        </div>
      </section>

      <EnquirySection defaultService={prod.name} />
    </div>
  );
};
