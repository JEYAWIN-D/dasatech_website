import React, { useRef, useState } from 'react';
import { ThreadCanvas } from '../components/thread/ThreadCanvas';
import { EnquirySection } from '../components/sections/EnquirySection';
import { BLOG_POSTS } from '../data/pagesCatalog';

export const BlogPage: React.FC = () => {
  const scrollRef = useRef(0);
  const [selectedId, setSelectedId] = useState(BLOG_POSTS[0].id);
  const activePost = BLOG_POSTS.find((p) => p.id === selectedId) || BLOG_POSTS[0];

  return (
    <div className="relative bg-[#0E0A12] text-[#F3EEE6] pt-16 sm:pt-20">
      <ThreadCanvas scrollProgressRef={scrollRef} lite />

      <section className="relative z-10 py-20 sm:py-28 border-b border-[#F3EEE6]/10">
        <div className="max-w-[1380px] mx-auto px-5 sm:px-10 space-y-6">
          <p className="text-xs uppercase tracking-[0.2em] text-[#C9576A]">Blog</p>
          <h1 className="font-display-var font-bold text-4xl sm:text-6xl leading-[1.06] max-w-4xl">
            Notes from the engineering desk.
          </h1>
        </div>
      </section>

      <section className="relative z-10 max-w-[1380px] mx-auto px-5 sm:px-10 py-16 grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div className="lg:col-span-5 divide-y divide-[#F3EEE6]/12 border-y border-[#F3EEE6]/12">
          {BLOG_POSTS.map((post) => (
            <button
              key={post.id}
              type="button"
              onClick={() => setSelectedId(post.id)}
              className={`w-full text-left py-5 space-y-2 transition-opacity ${
                post.id === selectedId ? 'opacity-100' : 'opacity-65 hover:opacity-100'
              }`}
            >
              <div className="text-xs text-[#D9A441]">{post.category} • {post.date}</div>
              <h2 className="font-display-var font-bold text-xl leading-snug">{post.title}</h2>
              <p className="text-xs text-[#F3EEE6]/70">{post.excerpt}</p>
            </button>
          ))}
        </div>

        <article className="lg:col-span-7 space-y-6">
          <div className="text-xs uppercase tracking-wider text-[#E8701A]">
            {activePost.category} • {activePost.readTime} • {activePost.author}
          </div>
          <h2 className="font-display-var font-bold text-3xl sm:text-4xl leading-tight">{activePost.title}</h2>
          <div className="space-y-4 text-base text-[#F3EEE6]/80 leading-relaxed">
            {activePost.body.map((para, i) => (
              <p key={i}>{para}</p>
            ))}
          </div>
        </article>
      </section>

      <EnquirySection />
    </div>
  );
};
