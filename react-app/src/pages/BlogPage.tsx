import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';
import { BLOG_POSTS } from '../data/blogData';
import { usePageSeo } from '../lib/seo';

export function BlogPage() {
  usePageSeo(
    'Insights & Engineering Journal | DASA TECH',
    'Technical insights from DASA TECH on custom ERP architectures in South India, industrial IoT, and modern SEO/GEO/AEO/AIO/SXO.'
  );

  return (
    <main className="pt-16 sm:pt-20 bg-ivory text-ink">
      <section className="bg-ink text-ivory py-16 sm:py-24 border-b border-champagne/20">
        <div className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 space-y-4">
          <span className="font-mono text-xs uppercase tracking-widest text-champagne">INSIGHTS &amp; ARCHITECTURE JOURNAL</span>
          <h1 className="font-display font-extrabold text-4xl sm:text-5xl text-ivory max-w-3xl">
            Engineering Insights from DASA TECH.
          </h1>
          <p className="text-lavender text-base sm:text-lg max-w-2xl">
            Practical perspectives on custom ERP systems, industrial telemetry, and search-ready digital architecture.
          </p>
        </div>
      </section>

      <section className="max-w-[1440px] mx-auto px-5 sm:px-8 lg:px-12 py-16 grid grid-cols-1 md:grid-cols-2 gap-8">
        {BLOG_POSTS.map((post) => (
          <article key={post.slug} className="rounded-studio bg-white border border-ink/15 hover:border-bronze overflow-hidden flex flex-col justify-between">
            <div>
              <div className="aspect-[16/9] bg-ink overflow-hidden">
                <img src={post.img} alt={post.title} loading="lazy" className="w-full h-full object-cover" />
              </div>
              <div className="p-6 space-y-3">
                <div className="flex flex-wrap items-center gap-3 font-mono text-[11px] text-bronze">
                  <span>{post.category}</span>
                  <span>•</span>
                  <span>{post.publishedAt}</span>
                  <span>•</span>
                  <span>{post.readTime}</span>
                </div>
                <h2 className="font-display font-bold text-xl text-ink leading-snug">{post.title}</h2>
                <p className="text-sm text-ink/75 leading-relaxed">{post.excerpt}</p>
              </div>
            </div>
            <div className="px-6 pb-6 pt-3 border-t border-ink/10 flex items-center justify-between">
              <span className="font-mono text-xs text-ink/70">By {post.author}</span>
              <Link to={`/blog/${post.slug}`} className="font-mono text-xs font-semibold text-bronze hover:underline inline-flex items-center gap-1">
                <span>Read Article</span>
                <ArrowRight className="w-3.5 h-3.5" />
              </Link>
            </div>
          </article>
        ))}
      </section>
    </main>
  );
}
