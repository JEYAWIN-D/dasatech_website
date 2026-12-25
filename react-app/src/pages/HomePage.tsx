import React, { useEffect, useRef, useState } from 'react';
import { Link } from 'react-router-dom';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { ArrowRight, ExternalLink, Plus } from 'lucide-react';
import { ThreadCanvas } from '../components/thread/ThreadCanvas';
import { EnquirySection } from '../components/sections/EnquirySection';
import {
  CLIENT_BOLTS,
  HOME_FAQS,
  PROBLEM_KNOTS,
  PRODUCTS_WEAVE,
  THREE_STRANDS,
  WHY_US_POINTS,
  WORK_STITCHES,
} from '../data/siteContent';

gsap.registerPlugin(ScrollTrigger);

export const HomePage: React.FC = () => {
  const scrollProgressRef = useRef(0);
  const rootRef = useRef<HTMLDivElement>(null);
  const problemsRef = useRef<HTMLDivElement>(null);
  const strandsRef = useRef<HTMLDivElement>(null);
  const productsRef = useRef<HTMLDivElement>(null);
  const productsTrackRef = useRef<HTMLDivElement>(null);

  const [activeKnot, setActiveKnot] = useState(0);
  const [activeStrand, setActiveStrand] = useState(0);
  const [activeBolt, setActiveBolt] = useState(0);
  const [headlineWidth, setHeadlineWidth] = useState(85);

  useEffect(() => {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isDesktop = window.innerWidth >= 768;

    const lenis = new Lenis({ smoothWheel: !reduced });
    lenis.on('scroll', () => {
      ScrollTrigger.update();
    });

    const onTick = (time: number) => {
      lenis.raf(time * 1000);
    };
    gsap.ticker.add(onTick);
    gsap.ticker.lagSmoothing(0);

    const onScroll = () => {
      const max = document.documentElement.scrollHeight - window.innerHeight;
      const p = max > 0 ? Math.max(0, Math.min(1, window.scrollY / max)) : 0;
      scrollProgressRef.current = p;
      // Tighten headline width as the visitor scrolls
      setHeadlineWidth(Math.round(85 + p * 40));
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    const ctx = gsap.context(() => {
      if (reduced || !isDesktop) return;

      // Scene 2: Problems (6 pinned knots)
      if (problemsRef.current) {
        ScrollTrigger.create({
          trigger: problemsRef.current,
          start: 'top top',
          end: '+=1800',
          pin: true,
          scrub: 0.4,
          onUpdate: (self) => {
            const idx = Math.min(PROBLEM_KNOTS.length - 1, Math.floor(self.progress * PROBLEM_KNOTS.length));
            setActiveKnot(idx);
          },
        });
      }

      // Scene 3: Three strands (pinned camera follow)
      if (strandsRef.current) {
        ScrollTrigger.create({
          trigger: strandsRef.current,
          start: 'top top',
          end: '+=1400',
          pin: true,
          scrub: 0.4,
          onUpdate: (self) => {
            const idx = Math.min(THREE_STRANDS.length - 1, Math.floor(self.progress * THREE_STRANDS.length));
            setActiveStrand(idx);
          },
        });
      }

      // Scene 4: Products horizontal scroll
      if (productsRef.current && productsTrackRef.current) {
        const track = productsTrackRef.current;
        const getDist = () => Math.max(0, track.scrollWidth - window.innerWidth + 120);
        gsap.to(track, {
          x: () => -getDist(),
          ease: 'none',
          scrollTrigger: {
            trigger: productsRef.current,
            start: 'top top',
            end: () => `+=${Math.max(900, getDist())}`,
            pin: true,
            scrub: 0.6,
            invalidateOnRefresh: true,
          },
        });
      }
    }, rootRef);

    return () => {
      window.removeEventListener('scroll', onScroll);
      gsap.ticker.remove(onTick);
      ctx.revert();
      lenis.destroy();
    };
  }, []);

  return (
    <div
      ref={rootRef}
      style={{ '--headline-wdth': headlineWidth } as React.CSSProperties}
      className="relative bg-[#0E0A12] text-[#F3EEE6] pt-16 sm:pt-20"
    >
      <ThreadCanvas scrollProgressRef={scrollProgressRef} />

      {/* 1. HERO */}
      <section className="relative z-10 min-h-[86vh] flex items-center py-20 sm:py-28">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 w-full">
          <div className="max-w-4xl space-y-7">
            <p className="text-xs uppercase tracking-[0.22em] text-[#D9A441]">
              DASA TECH Software Solutions • Erode, Tamil Nadu
            </p>
            <h1 className="font-display-var font-bold text-4xl sm:text-6xl lg:text-7xl leading-[1.06] tracking-tight text-[#F3EEE6]">
              Technology that simplifies business. Innovation that moves it forward.
            </h1>
            <p className="text-base sm:text-xl text-[#F3EEE6]/75 max-w-2xl leading-relaxed">
              From scattered spreadsheets and factory blind spots to connected software, automation, and steady online enquiries—woven into one clear system.
            </p>
            <div className="flex flex-wrap items-center gap-4 pt-2">
              <a
                href="#enquiry"
                className="inline-flex items-center gap-2.5 px-7 py-4 rounded-full bg-[#E8701A] text-[#0E0A12] font-semibold text-sm hover:bg-[#D9A441] transition-colors"
              >
                <span>Discuss your project</span>
                <ArrowRight className="w-4 h-4" />
              </a>
              <a
                href="#client-work"
                className="inline-flex items-center gap-2 px-7 py-4 rounded-full border border-[#F3EEE6]/25 text-[#F3EEE6] font-semibold text-sm hover:border-[#E8701A] transition-colors"
              >
                <span>See our work</span>
              </a>
            </div>
          </div>
        </div>
      </section>

      {/* 2. PROBLEMS (PINNED 6 KNOTS) */}
      <section ref={problemsRef} className="relative z-10 min-h-[85vh] flex items-center py-20 border-t border-[#F3EEE6]/10">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 w-full grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
          <div className="lg:col-span-5 space-y-4">
            <p className="text-xs uppercase tracking-[0.2em] text-[#C9576A]">Six loose ends</p>
            <h2 className="font-display-var font-bold text-3xl sm:text-5xl leading-[1.08]">
              Every messy operation starts with a knot.
            </h2>
            <p className="text-sm sm:text-base text-[#F3EEE6]/70 max-w-md leading-relaxed">
              Scroll to untie each bottleneck—or tap any knot directly on mobile.
            </p>
            <div className="flex flex-wrap gap-2 pt-2">
              {PROBLEM_KNOTS.map((k, idx) => (
                <button
                  key={k.id}
                  type="button"
                  onClick={() => setActiveKnot(idx)}
                  className={`px-3.5 py-1.5 rounded-full text-xs font-semibold transition-colors ${
                    activeKnot === idx
                      ? 'bg-[#E8701A] text-[#0E0A12]'
                      : 'border border-[#F3EEE6]/20 text-[#F3EEE6]/70 hover:text-[#F3EEE6]'
                  }`}
                >
                  {k.num}
                </button>
              ))}
            </div>
          </div>

          <div className="lg:col-span-7 space-y-4">
            {PROBLEM_KNOTS.map((k, idx) => {
              const isCurrent = idx === activeKnot;
              return (
                <div
                  key={k.id}
                  onClick={() => setActiveKnot(idx)}
                  className={`cursor-pointer border-l-2 pl-5 py-3 transition-all ${
                    isCurrent
                      ? 'border-[#E8701A] opacity-100'
                      : 'border-[#F3EEE6]/15 opacity-45 hover:opacity-80'
                  }`}
                >
                  <div className="text-xs text-[#D9A441] font-semibold">
                    Knot {k.num} • {k.strand}
                  </div>
                  <h3 className="font-display-var font-bold text-xl sm:text-2xl text-[#F3EEE6] mt-1">
                    {k.problem}
                  </h3>
                  {isCurrent && (
                    <p className="text-sm sm:text-base text-[#F3EEE6]/80 mt-2 max-w-xl leading-relaxed">
                      {k.solution}
                    </p>
                  )}
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* 3. THREE STRANDS (PINNED) */}
      <section ref={strandsRef} className="relative z-10 min-h-[85vh] flex items-center py-20 border-t border-[#F3EEE6]/10">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 w-full space-y-12">
          <div className="max-w-3xl space-y-3">
            <p className="text-xs uppercase tracking-[0.2em] text-[#D9A441]">One thread, three strands</p>
            <h2 className="font-display-var font-bold text-3xl sm:text-5xl leading-[1.08]">
              Build, Automate, and Grow.
            </h2>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-3 gap-10">
            {THREE_STRANDS.map((s, idx) => {
              const focused = idx === activeStrand;
              return (
                <div
                  key={s.id}
                  onMouseEnter={() => setActiveStrand(idx)}
                  className={`border-t-2 pt-6 space-y-4 transition-opacity ${
                    focused ? 'opacity-100' : 'opacity-70 hover:opacity-100'
                  }`}
                  style={{ borderColor: s.color }}
                >
                  <div className="text-xs uppercase tracking-widest font-semibold" style={{ color: s.color }}>
                    Strand 0{idx + 1}
                  </div>
                  <h3 className="font-display-var font-bold text-3xl text-[#F3EEE6]">{s.name}</h3>
                  <p className="text-sm sm:text-base text-[#F3EEE6]/75 leading-relaxed">{s.summary}</p>
                  <ul className="space-y-2 text-sm text-[#F3EEE6]/85 pt-1">
                    {s.offerings.map((item) => (
                      <li key={item}>— {item}</li>
                    ))}
                  </ul>
                  {s.note && <p className="text-xs text-[#C9576A] font-medium pt-1">{s.note}</p>}
                  <Link
                    to={s.link}
                    className="inline-flex items-center gap-2 text-xs font-semibold pt-2"
                    style={{ color: s.color }}
                  >
                    <span>Explore {s.name}</span>
                    <ArrowRight className="w-3.5 h-3.5" />
                  </Link>
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* 4. PRODUCTS (HORIZONTAL ON DESKTOP, VERTICAL ON MOBILE) */}
      <section ref={productsRef} className="relative z-10 py-20 sm:py-28 border-t border-[#F3EEE6]/10 overflow-hidden">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 mb-12 space-y-3">
          <p className="text-xs uppercase tracking-[0.2em] text-[#E8701A]">Woven into products</p>
          <h2 className="font-display-var font-bold text-3xl sm:text-5xl leading-[1.08] max-w-3xl">
            Software ready to run your daily operations.
          </h2>
        </div>

        <div
          ref={productsTrackRef}
          className="px-5 sm:px-10 flex flex-col md:flex-row gap-8 md:w-max"
        >
          {PRODUCTS_WEAVE.map((prod) => (
            <article
              key={prod.id}
              className="w-full md:w-[440px] shrink-0 space-y-4 group"
            >
              <div
                className="overflow-hidden border border-[#F3EEE6]/15 bg-[#16101C] aspect-[16/10] transition-transform duration-500 md:[transform:perspective(900px)_rotateY(-7deg)] group-hover:[transform:perspective(900px)_rotateY(0deg)]"
              >
                <img
                  src={prod.image}
                  alt={prod.name}
                  loading="lazy"
                  className="w-full h-full object-cover"
                />
              </div>
              <div className="space-y-1.5">
                <div className="text-xs uppercase tracking-wider text-[#D9A441]">{prod.category}</div>
                <h3 className="font-display-var font-bold text-2xl text-[#F3EEE6]">{prod.name}</h3>
                <p className="text-sm text-[#F3EEE6]/75 leading-relaxed">{prod.summary}</p>
                {prod.external ? (
                  <a
                    href={prod.href}
                    target="_blank"
                    rel="noreferrer"
                    className="inline-flex items-center gap-1.5 text-xs font-semibold text-[#E8701A] pt-1"
                  >
                    <span>Open {prod.name}</span>
                    <ExternalLink className="w-3.5 h-3.5" />
                  </a>
                ) : (
                  <Link
                    to={prod.href}
                    className="inline-flex items-center gap-1.5 text-xs font-semibold text-[#E8701A] pt-1"
                  >
                    <span>View {prod.name}</span>
                    <ArrowRight className="w-3.5 h-3.5" />
                  </Link>
                )}
              </div>
            </article>
          ))}
        </div>
      </section>

      {/* 5. CLIENT WORK (COTTON #F3EEE6 — 6 BOLTS OF CLOTH) */}
      <section id="client-work" className="relative z-10 bg-[#F3EEE6] text-[#0E0A12] py-24 sm:py-32">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 space-y-12">
          <div className="max-w-3xl space-y-3">
            <p className="text-xs uppercase tracking-[0.2em] text-[#7A1F2B] font-semibold">Client work</p>
            <h2 className="font-display-var font-bold text-3xl sm:text-5xl leading-[1.08]">
              Six bolts of cloth unrolled in production.
            </h2>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div className="lg:col-span-5 divide-y divide-[#0E0A12]/15 border-y border-[#0E0A12]/15">
              {CLIENT_BOLTS.map((c, idx) => {
                const selected = idx === activeBolt;
                return (
                  <button
                    key={c.id}
                    type="button"
                    onClick={() => setActiveBolt(idx)}
                    className={`w-full text-left py-4 px-2 flex items-center justify-between gap-4 transition-colors ${
                      selected ? 'text-[#7A1F2B]' : 'text-[#0E0A12]/70 hover:text-[#0E0A12]'
                    }`}
                  >
                    <div>
                      <div className="font-display-var font-bold text-lg">{c.name}</div>
                      <div className="text-xs text-[#0E0A12]/60">{c.industry}</div>
                    </div>
                    <span className="text-xs font-semibold">{selected ? 'Unrolled' : 'Open'}</span>
                  </button>
                );
              })}
            </div>

            <div className="lg:col-span-7 space-y-6">
              {(() => {
                const c = CLIENT_BOLTS[activeBolt];
                return (
                  <div className="space-y-6">
                    <div className="flex items-center gap-4">
                      <img
                        src={c.logo}
                        alt={`${c.name} logo`}
                        className="h-14 w-auto object-contain bg-white p-2 border border-[#0E0A12]/10"
                      />
                      <div>
                        <h3 className="font-display-var font-bold text-2xl">{c.name}</h3>
                        <p className="text-xs text-[#7A1F2B] font-semibold">{c.industry}</p>
                      </div>
                    </div>
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm leading-relaxed">
                      <div>
                        <div className="text-xs uppercase tracking-wider text-[#0E0A12]/55 font-semibold mb-1">
                          The problem
                        </div>
                        <p className="text-[#0E0A12]/85">{c.problem}</p>
                      </div>
                      <div>
                        <div className="text-xs uppercase tracking-wider text-[#7A1F2B] font-semibold mb-1">
                          What we built
                        </div>
                        <p className="text-[#0E0A12]/85">{c.built}</p>
                      </div>
                    </div>
                    <div className="overflow-hidden border border-[#0E0A12]/15 aspect-[16/9]">
                      <img src={c.screenshot} alt={`${c.name} system view`} loading="lazy" className="w-full h-full object-cover" />
                    </div>
                  </div>
                );
              })()}
            </div>
          </div>
        </div>
      </section>

      {/* 6. HOW WE WORK (4 STITCHES ALONG THE THREAD) */}
      <section className="relative z-10 bg-[#0E0A12] text-[#F3EEE6] py-24 sm:py-28 border-t border-[#F3EEE6]/10">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 space-y-12">
          <div className="max-w-3xl space-y-3">
            <p className="text-xs uppercase tracking-[0.2em] text-[#D9A441]">How we work</p>
            <h2 className="font-display-var font-bold text-3xl sm:text-5xl leading-[1.08]">
              Four steady stitches from call to launch.
            </h2>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 border-t border-[#E8701A]/40 pt-8">
            {WORK_STITCHES.map((st) => (
              <div key={st.step} className="space-y-3">
                <div className="text-xs font-semibold text-[#E8701A]">Stitch {st.step}</div>
                <h3 className="font-display-var font-bold text-2xl">{st.title}</h3>
                <p className="text-sm text-[#F3EEE6]/75 leading-relaxed">{st.desc}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* 7. WHY US & FAQ */}
      <section className="relative z-10 bg-[#0E0A12] text-[#F3EEE6] py-20 sm:py-24 border-t border-[#F3EEE6]/10">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 grid grid-cols-1 lg:grid-cols-12 gap-14">
          <div className="lg:col-span-5 space-y-6">
            <p className="text-xs uppercase tracking-[0.2em] text-[#C9576A]">Why DASA TECH</p>
            <h2 className="font-display-var font-bold text-3xl sm:text-4xl leading-[1.1]">
              Direct engineering, honest numbers.
            </h2>
            <div className="space-y-5 pt-2">
              {WHY_US_POINTS.map((pt) => (
                <div key={pt.title} className="border-l-2 border-[#7A1F2B] pl-4 space-y-1">
                  <h3 className="font-semibold text-base text-[#F3EEE6]">{pt.title}</h3>
                  <p className="text-sm text-[#F3EEE6]/70 leading-relaxed">{pt.desc}</p>
                </div>
              ))}
            </div>
          </div>

          <div className="lg:col-span-7 space-y-6">
            <p className="text-xs uppercase tracking-[0.2em] text-[#D9A441]">Questions</p>
            <h2 className="font-display-var font-bold text-3xl sm:text-4xl leading-[1.1]">
              Straight answers before we start.
            </h2>
            <div className="divide-y divide-[#F3EEE6]/12 border-y border-[#F3EEE6]/12">
              {HOME_FAQS.map((fq) => (
                <details key={fq.q} className="py-4 group">
                  <summary className="flex items-center justify-between gap-4 cursor-pointer list-none font-semibold text-base text-[#F3EEE6]">
                    <span>{fq.q}</span>
                    <Plus className="w-4 h-4 text-[#E8701A] shrink-0" />
                  </summary>
                  <p className="mt-3 text-sm text-[#F3EEE6]/75 leading-relaxed">{fq.a}</p>
                </details>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* FINAL ENQUIRY KNOT */}
      <EnquirySection />
    </div>
  );
};
