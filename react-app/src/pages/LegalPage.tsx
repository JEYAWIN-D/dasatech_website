import React from 'react';
import { EnquirySection } from '../components/sections/EnquirySection';

export const LegalPage: React.FC<{ title: string; summary: string }> = ({ title, summary }) => (
  <div className="bg-[#0E0A12] text-[#F3EEE6] pt-28 pb-16">
    <div className="max-w-[1000px] mx-auto px-5 sm:px-10 space-y-6 pb-16">
      <h1 className="font-display-var font-bold text-4xl sm:text-5xl">{title}</h1>
      <p className="text-base text-[#F3EEE6]/80 leading-relaxed">{summary}</p>
    </div>
    <EnquirySection />
  </div>
);
