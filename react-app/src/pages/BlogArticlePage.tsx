import { Link, useParams } from 'react-router-dom';
import { ArrowLeft } from 'lucide-react';
import { BLOG_POSTS } from '../data/blogData';
import { usePageSeo } from '../lib/seo';

export function BlogArticlePage() {
  const { slug } = useParams();
  const post = BLOG_POSTS.find((p) => p.slug === slug) || BLOG_POSTS[0];

  usePageSeo(`${post.title} | DASA TECH Insights`, post.excerpt);

  return (
    <main className="pt-20 bg-ivory text-ink">
      <article className="max-w-3xl mx-auto px-5 sm:px-8 py-14 sm:py-20 space-y-8">
        <Link to="/blog" className="inline-flex items-center gap-1.5 font-mono text-xs text-bronze hover:underline">
          <ArrowLeft className="w-3.5 h-3.5" />
          <span>Back to Insights</span>
        </Link>

        <header className="space-y-4">
          <div className="flex flex-wrap items-center gap-3 font-mono text-xs text-bronze">
            <span>{post.category}</span>
            <span>•</span>
            <span>Published {post.publishedAt}</span>
            <span>•</span>
            <span>{post.readTime}</span>
          </div>
          <h1 className="font-display font-extrabold text-3xl sm:text-4xl text-ink leading-tight">{post.title}</h1>
          <div className="font-mono text-xs text-ink/70">Author: {post.author}</div>
        </header>

        <div className="rounded-studio overflow-hidden border border-ink/15 aspect-[16/9] bg-ink">
          <img src={post.img} alt={post.title} className="w-full h-full object-cover" />
        </div>

        <div className="space-y-6">
          {post.sections.map((sec) => (
            <section key={sec.heading} className="space-y-2">
              <h2 className="font-display font-bold text-xl text-ink">{sec.heading}</h2>
              <p className="text-base text-ink/85 leading-relaxed">{sec.body}</p>
            </section>
          ))}
        </div>

        <div className="p-6 rounded-studio bg-white border border-ink/15 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div>
            <div className="font-display font-bold text-base text-ink">Planning an ERP or Digital Upgrade?</div>
            <div className="text-xs text-ink/75">Discuss your operational requirements with our Erode engineering team.</div>
          </div>
          <Link to="/contact" className="px-5 py-2.5 rounded-studio bg-ink text-ivory font-display text-xs font-semibold shrink-0">
            Discuss Your Project
          </Link>
        </div>
      </article>
    </main>
  );
}
