import React, { useEffect, useMemo, useState } from 'react';
import { ArrowLeft, Search } from 'lucide-react';
import { MediaFrame } from '../components/MediaFrame';
import { useSalon } from '../context/SalonContext';
import { toPersianDigits } from '../utils/format';

export function BlogPage() {
  const { navigate, activeDataset, demoMode } = useSalon();
  const [category, setCategory] = useState<string>('همه');
  const [query, setQuery] = useState('');

  useEffect(() => {
    setCategory('همه');
    setQuery('');
  }, [demoMode]);

  const categories = useMemo(
    () => ['همه', ...Array.from(new Set(activeDataset.blog.map((p) => p.category)))],
    [activeDataset.blog]
  );

  const filteredPosts = useMemo(() => {
    const q = query.trim();
    return activeDataset.blog.filter((post) => {
      const matchesCat = category === 'همه' || post.category === category;
      const matchesQuery =
        !q ||
        post.title.includes(q) ||
        post.excerpt.includes(q) ||
        post.category.includes(q);
      return matchesCat && matchesQuery;
    });
  }, [category, query, activeDataset.blog]);

  return (
    <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
      <div className="max-w-3xl space-y-4">
        <p className="text-xs font-medium text-[var(--accent-gold)]">
          {activeDataset.journalSection.pageKicker}
        </p>
        <h1 className="text-3xl sm:text-4xl font-bold text-[var(--text-primary)] text-balance">
          {activeDataset.journalSection.pageTitle}
        </h1>
        <p className="text-base leading-relaxed text-[var(--text-secondary)]">
          {activeDataset.journalSection.pageDesc}
        </p>
      </div>

      {/* Filter & Search Bar */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div className="flex flex-wrap items-center gap-1.5 p-1.5 rounded-xl bg-[var(--bg-subtle)] border border-[var(--border-hairline)] w-fit">
          {categories.map((cat) => (
            <button
              key={cat}
              type="button"
              onClick={() => setCategory(cat)}
              className={`px-3.5 py-2 rounded-lg text-xs font-medium transition-colors cursor-pointer whitespace-nowrap ${
                category === cat
                  ? 'bg-[var(--bg-surface)] text-[var(--accent-primary)] shadow-xs'
                  : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'
              }`}
            >
              {cat}
            </button>
          ))}
        </div>

        <div className="relative w-full md:w-72">
          <Search className="w-4 h-4 text-[var(--text-muted)] absolute right-3.5 top-1/2 -translate-y-1/2" />
          <input
            type="search"
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            placeholder="جستجو در مقالات..."
            className="w-full rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] pr-10 pl-3.5 py-2.5 text-xs text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none focus:border-[var(--accent-primary)]"
          />
        </div>
      </div>

      {filteredPosts.length === 0 ? (
        <div className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-12 text-center space-y-3">
          <p className="text-base font-semibold text-[var(--text-primary)]">
            مقاله‌ای مطابق جستجوی شما یافت نشد
          </p>
          <button
            type="button"
            onClick={() => {
              setCategory('همه');
              setQuery('');
            }}
            className="text-xs font-medium text-[var(--accent-primary)] hover:underline cursor-pointer"
          >
            نمایش همه مقالات
          </button>
        </div>
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
          {filteredPosts.map((post) => (
            <article
              key={post.id}
              onClick={() => navigate(`/blog/${post.slug}`)}
              className="group rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] overflow-hidden hover:-translate-y-0.5 hover:shadow-[var(--shadow-soft)] transition-all duration-200 cursor-pointer flex flex-col"
            >
              <div className="aspect-[4/3] overflow-hidden">
                <MediaFrame
                  media={post.media}
                  className="w-full h-full"
                  imgClassName="group-hover:scale-[1.03]"
                />
              </div>

              <div className="p-6 sm:p-7 flex-1 flex flex-col justify-between space-y-4">
                <div className="space-y-2.5">
                  <div className="flex items-center gap-2 text-xs text-[var(--text-muted)]">
                    <span>{post.category}</span>
                    <span aria-hidden="true">·</span>
                    <span>{post.publishedAt}</span>
                    <span aria-hidden="true">·</span>
                    <span className="tabular-nums">
                      {toPersianDigits(post.readTimeMinutes)} دقیقه مطالعه
                    </span>
                  </div>
                  <h2 className="text-xl font-bold text-[var(--text-primary)] group-hover:text-[var(--accent-primary)] transition-colors leading-snug">
                    {post.title}
                  </h2>
                  <p className="text-sm text-[var(--text-secondary)] leading-relaxed">
                    {post.excerpt}
                  </p>
                </div>

                <div className="pt-4 border-t border-[var(--border-hairline)] flex items-center justify-between text-xs">
                  <span className="text-[var(--text-muted)]">
                    نویسنده: {post.authorName}
                  </span>
                  <span className="inline-flex items-center gap-1 font-medium text-[var(--accent-primary)]">
                    <span>ادامه مطلب</span>
                    <ArrowLeft className="w-3.5 h-3.5" />
                  </span>
                </div>
              </div>
            </article>
          ))}
        </div>
      )}
    </div>
  );
}
