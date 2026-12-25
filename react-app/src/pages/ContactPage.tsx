import React, { useRef } from 'react';
import { ThreadCanvas } from '../components/thread/ThreadCanvas';
import { EnquirySection } from '../components/sections/EnquirySection';

export const ContactPage: React.FC = () => {
  const scrollRef = useRef(0);

  return (
    <div className="relative bg-[#0E0A12] text-[#F3EEE6] pt-16 sm:pt-20">
      <ThreadCanvas scrollProgressRef={scrollRef} lite />
      <section className="relative z-10 pt-20 pb-8">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 space-y-4">
          <p className="text-xs uppercase tracking-[0.2em] text-[#E8701A]">Contact</p>
          <h1 className="font-display-var font-bold text-4xl sm:text-6xl leading-[1.06] max-w-4xl">
            Start a direct conversation.
          </h1>
        </div>
      </section>
      <EnquirySection />
    </div>
  );
};
