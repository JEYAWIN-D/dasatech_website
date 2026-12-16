<?php
require_once __DIR__ . '/../data/blog-posts.php';
require_once __DIR__ . '/../includes/seo.php';

$slug = $slug ?? '';
$post = get_blog_article_by_slug($slug);

if (!$post) {
    http_response_code(404);
    include __DIR__ . '/blog.php';
    exit;
}

$pageTitle = $post['seoTitle'];
$pageDescription = $post['metaDescription'];
$pageKeywords = implode(', ', $post['keywords']);
$canonicalPath = '/blog/' . $post['slug'];

$extraSchemas = [
    seo_blog_posting_schema($post),
    seo_breadcrumb_schema([
        ['name' => 'Home', 'url' => 'https://dasatech.in/'],
        ['name' => 'Blog', 'url' => 'https://dasatech.in/blog'],
        ['name' => $post['title'], 'url' => 'https://dasatech.in/blog/' . $post['slug']],
    ]),
    seo_faq_schema($post['faqs']),
];

include __DIR__ . '/../includes/header.php';

// Build Related Articles (3 other posts)
$related = array_values(array_filter($BLOG_ARTICLES, fn($a) => $a['slug'] !== $post['slug']));
$related = array_slice($related, 0, 3);
?>
<main class="min-h-screen bg-[#090B10] text-[#F8FAFC] pt-28 sm:pt-36 pb-24 select-none">

  <!-- 1. 3D PARALLAX HERO HEADER -->
  <header class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 pb-12 space-y-6">
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-mono text-slate-400">
      <a href="/" class="hover:text-white">Home</a>
      <span>/</span>
      <a href="/blog" class="hover:text-white">Engineering Blog</a>
      <span>/</span>
      <span class="text-[#10B981] font-bold"><?= htmlspecialchars($post['category']) ?></span>
    </nav>

    <div class="max-w-4xl space-y-5">
      <div class="flex flex-wrap items-center gap-3 text-xs font-mono">
        <span class="px-3 py-1 rounded-full bg-[#2563EB]/20 border border-[#2563EB]/50 text-blue-300 font-bold"><?= htmlspecialchars($post['category']) ?></span>
        <time datetime="<?= htmlspecialchars($post['isoDate']) ?>" class="text-slate-400"><?= htmlspecialchars($post['date']) ?></time>
        <span class="text-slate-600">•</span>
        <span class="text-[#10B981] font-semibold"><?= htmlspecialchars($post['readTime']) ?></span>
      </div>

      <h1 class="font-display font-black text-3xl sm:text-5xl text-white tracking-tight leading-[1.12]">
        <?= htmlspecialchars($post['title']) ?>
      </h1>

      <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
        <?= htmlspecialchars($post['excerpt']) ?>
      </p>

      <div class="flex items-center gap-3 pt-2">
        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-[#2563EB] to-[#10B981] flex items-center justify-center font-display font-black text-white text-sm">
          <?= htmlspecialchars(substr($post['authorName'], 0, 1)) ?>
        </div>
        <div>
          <div class="font-display font-bold text-sm text-white"><?= htmlspecialchars($post['authorName']) ?></div>
          <div class="text-xs font-mono text-slate-400"><?= htmlspecialchars($post['authorRole']) ?></div>
        </div>
      </div>
    </div>

    <div class="rounded-3xl overflow-hidden border border-white/15 shadow-[0_24px_80px_rgba(37,99,235,0.2)] max-h-[460px]" data-parallax-bg>
      <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" class="w-full h-[320px] sm:h-[440px] object-cover" />
    </div>
  </header>

  <!-- 2. TWO-COLUMN ARTICLE + STICKY TABLE OF CONTENTS -->
  <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

    <!-- Sticky Table of Contents & Internal Product Card -->
    <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-6 order-2 lg:order-1">
      <div class="p-6 rounded-3xl bg-[#111520] border border-white/10 space-y-4">
        <div class="text-xs font-mono font-bold text-[#10B981] uppercase tracking-wider">Table of Contents</div>
        <ul class="space-y-2.5 text-xs font-mono">
          <?php foreach ($post['sections'] as $sec): ?>
            <li>
              <a href="#<?= htmlspecialchars($sec['id']) ?>" class="text-slate-300 hover:text-white hover:pl-1 transition-all block">
                <?= htmlspecialchars($sec['heading']) ?>
              </a>
            </li>
          <?php endforeach; ?>
          <li>
            <a href="#faq-section" class="text-slate-300 hover:text-white hover:pl-1 transition-all block">
              Frequently Asked Questions (4)
            </a>
          </li>
        </ul>
      </div>

      <!-- Automated Internal Product Link Card -->
      <div class="p-6 rounded-3xl bg-gradient-to-br from-[#111827] to-[#0F172A] border border-[#2563EB]/40 space-y-4 shadow-xl">
        <div class="text-[10px] font-mono font-bold text-blue-300 uppercase tracking-wider">RECOMMENDED DASA PLATFORM</div>
        <h3 class="font-display font-black text-lg text-white"><?= htmlspecialchars($post['productLabel']) ?></h3>
        <p class="text-xs text-slate-300 leading-relaxed"><?= htmlspecialchars($post['productSummary']) ?></p>
        <div class="pt-1 flex flex-col gap-2">
          <a
            href="<?= htmlspecialchars($post['productLink']) ?>"
            <?= strpos($post['productLink'], 'http') === 0 ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
            class="w-full py-3 px-4 rounded-xl bg-[#2563EB] hover:bg-blue-500 text-white font-display font-bold text-xs text-center transition shadow-lg shadow-blue-600/25"
          >
            <?= htmlspecialchars($post['productLabel']) ?> →
          </a>
          <a href="/contact" class="w-full py-2.5 px-4 rounded-xl bg-white/5 hover:bg-white/10 border border-white/15 text-slate-200 font-mono font-bold text-xs text-center transition">
            Book Engineering Consultation
          </a>
        </div>
      </div>
    </aside>

    <!-- Main Semantic Article Body -->
    <article class="lg:col-span-8 space-y-12 order-1 lg:order-2">
      <?php foreach ($post['sections'] as $sec): ?>
        <section id="<?= htmlspecialchars($sec['id']) ?>" class="space-y-4 scroll-mt-28">
          <h2 class="font-display font-black text-2xl sm:text-3xl text-white tracking-tight">
            <?= htmlspecialchars($sec['heading']) ?>
          </h2>

          <?php foreach ($sec['paragraphs'] as $p): ?>
            <p class="text-slate-300 text-base leading-relaxed"><?= htmlspecialchars($p) ?></p>
          <?php endforeach; ?>

          <?php if (!empty($sec['callout'])): ?>
            <div class="rounded-2xl bg-[#05070B] border border-[#2563EB]/40 overflow-hidden shadow-xl my-6">
              <div class="px-4 py-2.5 bg-[#111520] border-b border-white/10 flex items-center justify-between text-[11px] font-mono">
                <span class="text-blue-300 font-bold"><?= htmlspecialchars($sec['callout']['title']) ?></span>
                <span class="text-[#10B981] uppercase"><?= htmlspecialchars($sec['callout']['lang']) ?></span>
              </div>
              <pre class="p-4 text-xs font-mono text-emerald-300 overflow-x-auto leading-relaxed"><code><?= htmlspecialchars($sec['callout']['code']) ?></code></pre>
            </div>
          <?php endif; ?>

          <?php if (!empty($sec['table'])): ?>
            <div class="rounded-2xl border border-white/15 overflow-x-auto bg-[#111520] my-6">
              <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                  <tr class="border-b border-white/15 bg-white/[0.04]">
                    <?php foreach ($sec['table']['headers'] as $th): ?>
                      <th class="p-4 font-display font-bold text-white"><?= htmlspecialchars($th) ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                  <?php foreach ($sec['table']['rows'] as $row): ?>
                    <tr class="hover:bg-white/[0.02]">
                      <td class="p-4 font-semibold text-white"><?= htmlspecialchars($row[0]) ?></td>
                      <td class="p-4 text-slate-400"><?= htmlspecialchars($row[1]) ?></td>
                      <td class="p-4 text-[#10B981] font-semibold"><?= htmlspecialchars($row[2]) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </section>
      <?php endforeach; ?>

      <!-- FAQ Accordion (Synced with FAQPage JSON-LD) -->
      <section id="faq-section" class="pt-8 border-t border-white/10 space-y-6 scroll-mt-28">
        <div class="space-y-1">
          <div class="text-xs font-mono font-bold text-[#10B981] uppercase">FREQUENTLY ASKED QUESTIONS</div>
          <h2 class="font-display font-black text-2xl sm:text-3xl text-white">Architecture &amp; Deployment FAQs</h2>
        </div>

        <div class="space-y-3" data-faq-accordion>
          <?php foreach ($post['faqs'] as $fi => $faq): ?>
            <div class="rounded-2xl bg-[#111520] border border-white/10 overflow-hidden">
              <button
                type="button"
                data-faq-btn="<?= $fi ?>"
                class="w-full p-5 text-left flex items-center justify-between gap-4 font-display font-bold text-sm sm:text-base text-white hover:text-blue-300 cursor-pointer"
              >
                <span><?= htmlspecialchars($faq['q']) ?></span>
                <span class="text-[#10B981] font-mono text-lg shrink-0"><?= $fi === 0 ? '−' : '+' ?></span>
              </button>
              <div data-faq-panel="<?= $fi ?>" class="<?= $fi === 0 ? '' : 'hidden' ?> px-5 pb-5 text-sm text-slate-300 leading-relaxed border-t border-white/5 pt-3">
                <?= htmlspecialchars($faq['a']) ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    </article>

  </div>

  <!-- 3. 3D TILT RELATED ENGINEERING ARTICLES -->
  <section class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 pt-20 mt-16 border-t border-white/10 space-y-8">
    <div class="flex items-center justify-between">
      <h2 class="font-display font-black text-2xl sm:text-3xl text-white">Related Engineering Articles</h2>
      <a href="/blog" class="text-xs font-mono font-bold text-blue-400 hover:text-white">View All Articles →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <?php foreach ($related as $rel): ?>
        <a href="/blog/<?= htmlspecialchars($rel['slug']) ?>" class="group p-6 rounded-3xl bg-[#111520] border border-white/10 hover:border-[#2563EB] transition-all hover:-translate-y-1 flex flex-col justify-between space-y-4">
          <div class="space-y-3">
            <span class="px-2.5 py-1 rounded-full bg-[#2563EB]/20 text-blue-300 text-[10px] font-mono font-bold uppercase"><?= htmlspecialchars($rel['category']) ?></span>
            <h3 class="font-display font-bold text-lg text-white group-hover:text-blue-300 leading-snug"><?= htmlspecialchars($rel['title']) ?></h3>
            <p class="text-xs text-slate-400 line-clamp-2"><?= htmlspecialchars($rel['excerpt']) ?></p>
          </div>
          <div class="text-xs font-mono font-bold text-[#10B981] flex items-center gap-1.5">
            <span>Read Paper</span>
            <?= icon('arrow-right', 'w-3.5 h-3.5') ?>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

</main>

<script src="/assets/js/blog3d.js?v=20261216" defer></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
