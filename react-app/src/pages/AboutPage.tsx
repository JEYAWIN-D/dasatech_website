import React, { useRef } from 'react';
import { ThreadCanvas } from '../components/thread/ThreadCanvas';
import { EnquirySection } from '../components/sections/EnquirySection';
import { TEAM_MEMBERS } from '../data/siteContent';

export const AboutPage: React.FC = () => {
  const scrollRef = useRef(0);

  return (
    <div className="relative bg-[#0E0A12] text-[#F3EEE6] pt-16 sm:pt-20">
      <ThreadCanvas scrollProgressRef={scrollRef} lite />

      {/* Hero */}
      <section className="relative z-10 py-20 sm:py-28 border-b border-[#F3EEE6]/10">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 space-y-6">
          <p className="text-xs uppercase tracking-[0.2em] text-[#D9A441]">About DASA TECH</p>
          <h1 className="font-display-var font-bold text-4xl sm:text-6xl leading-[1.06] max-w-4xl">
            Engineering resilient digital infrastructure from Erode, Tamil Nadu.
          </h1>
          <p className="text-base sm:text-xl text-[#F3EEE6]/75 max-w-3xl leading-relaxed">
            Founded in 2025 by Jeyawin D, DASA TECH Software Solutions builds customized ERP platforms, websites, mobile applications, industrial IoT, smart home systems with Nexomatic, and SEO/GEO digital marketing.
          </p>
        </div>
      </section>

      {/* Mission, Vision, Values */}
      <section className="relative z-10 bg-[#F3EEE6] text-[#0E0A12] py-20">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 grid grid-cols-1 md:grid-cols-3 gap-10">
          <div className="border-t-2 border-[#E8701A] pt-5 space-y-2">
            <h2 className="font-display-var font-bold text-2xl">Mission</h2>
            <p className="text-sm text-[#0E0A12]/80 leading-relaxed">
              Give growing businesses practical software, automation, and online visibility without bloated per-seat costs or buzzwords.
            </p>
          </div>
          <div className="border-t-2 border-[#D9A441] pt-5 space-y-2">
            <h2 className="font-display-var font-bold text-2xl">Vision</h2>
            <p className="text-sm text-[#0E0A12]/80 leading-relaxed">
              Connect South India’s factories, pharmacies, schools, warehouses, and homes with reliable engineering built for daily reality.
            </p>
          </div>
          <div className="border-t-2 border-[#7A1F2B] pt-5 space-y-2">
            <h2 className="font-display-var font-bold text-2xl">Values</h2>
            <p className="text-sm text-[#0E0A12]/80 leading-relaxed">
              Plain-spoken honesty, direct founder accountability, clean architecture, and long-term support.
            </p>
          </div>
        </div>
      </section>

      {/* TEAM AND FOUNDER SECTION — PRESERVED EXACTLY AS EXISTING DESIGN */}
      <section className="relative z-10 bg-[#FAF7F2] text-[#17121F] py-20 sm:py-28 border-t border-[#EFE6D8]">
        <div className="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 space-y-12">
          <div className="space-y-3 max-w-3xl">
            <div className="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-mono font-bold uppercase tracking-wider">
              <span>OUR ENGINEERING FAMILY</span>
            </div>
            <h2 className="font-display font-black text-3xl sm:text-5xl text-[#141017] tracking-tight">
              Leadership &amp; Engineering Team
            </h2>
            <p className="text-slate-600 text-base sm:text-lg leading-relaxed">
              The architects, developers, designers, and IoT specialists behind DASA TECH.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {TEAM_MEMBERS.map((member) => (
              <div
                key={member.name}
                className="rounded-3xl bg-white border border-[#EFE6D8] hover:border-amber-400 shadow-sm hover:shadow-xl transition-all overflow-hidden flex flex-col"
              >
                <div className="relative h-80 bg-[#120D16] overflow-hidden">
                  <img
                    src={member.img}
                    alt={`${member.name} — ${member.role}`}
                    loading="lazy"
                    className="w-full h-full object-cover object-top"
                  />
                  <span className="absolute top-4 left-4 px-3 py-1 rounded-full bg-[#120D16]/85 border border-white/20 text-amber-300 text-[10px] font-mono font-bold uppercase tracking-wider">
                    {member.badge}
                  </span>
                </div>
                <div className="p-7 space-y-4 flex-1 flex flex-col justify-between">
                  <div className="space-y-2">
                    <h3 className="font-display font-black text-2xl text-[#141017]">{member.name}</h3>
                    <p className="text-xs font-mono font-bold uppercase tracking-wider text-amber-700">
                      {member.role}
                    </p>
                    <p className="text-sm text-slate-600 leading-relaxed pt-1">{member.bio}</p>
                  </div>
                  <div className="flex flex-wrap gap-1.5 pt-2">
                    {member.skills.map((skill) => (
                      <span
                        key={skill}
                        className="text-[10px] font-mono font-bold text-amber-900 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200/80"
                      >
                        {skill}
                      </span>
                    ))}
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      <EnquirySection />
    </div>
  );
};
