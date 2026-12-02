import React, { useMemo } from 'react';
import { ArrowLeft, Search, X } from 'lucide-react';
import { useSalon } from '../context/SalonContext';
import { formatToman, toPersianDigits } from '../utils/format';

export function SearchPage() {
  const { searchQuery, setSearchQuery, navigate, activeDataset } = useSalon();

  const q = searchQuery.trim();

  const results = useMemo(() => {
    if (!q) {
      return {
        services: activeDataset.services.slice(0, 3),
        products: activeDataset.products.slice(0, 3),
        portfolio: activeDataset.portfolio.slice(0, 2),
        blog: activeDataset.blog.slice(0, 2),
      };
    }

    return {
      services: activeDataset.services.filter(
        (s) =>
          s.title.includes(q) ||
          s.shortDescription.includes(q) ||
          s.category.includes(q) ||
          s.specialistName.includes(q)
      ),
      products: activeDataset.products.filter(
        (p) =>
          p.title.includes(q) ||
          p.shortDescription.includes(q) ||
          p.category.includes(q)
      ),
      portfolio: activeDataset.portfolio.filter(
        (item) =>
          item.title.includes(q) ||
          item.summary.includes(q) ||
          item.category.includes(q)
      ),
      blog: activeDataset.blog.filter(
        (post) =>
          post.title.includes(q) ||
          post.excerpt.includes(q) ||
          post.category.includes(q)
      ),
    };
  }, [q, activeDataset]);

  const totalMatches =
    results.services.length +
    results.products.length +
    results.portfolio.length +
    results.blog.length;

  return (
    <div className="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
      <div className="space-y-4">
        <p className="text-xs font-medium text-[var(--accent-gold)]">جستجوی یکپارچه</p>
        <h1 className="text-3xl font-bold text-[var(--text-primary)]">
          جستجو در {activeDataset.info.brandName}
        </h1>
      </div>

      {/* Search Input */}
      <div className="space-y-4">
        <div className="relative">
          <Search className="w-5 h-5 text-[var(--text-muted)] absolute right-4 top-1/2 -translate-y-1/2" />
          <input
            type="search"
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            placeholder="نام خدمت، محصول، پروژه یا مقاله را بنویسید..."
            autoFocus
            className="w-full rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] pr-12 pl-12 py-4 text-base text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none focus:border-[var(--accent-primary)] shadow-[var(--shadow-soft)]"
          />
          {searchQuery && (
            <button
              type="button"
              onClick={() => setSearchQuery('')}
              aria-label="پاک کردن عبارت جستجو"
              className="absolute left-3.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg hover:bg-[var(--bg-subtle)] text-[var(--text-muted)] cursor-pointer"
            >
              <X className="w-4 h-4" />
            </button>
          )}
        </div>

        {/* Popular Queries */}
        <div className="flex flex-wrap items-center gap-2 text-xs">
          <span className="text-[var(--text-muted)]">پیشنهادهای پرجستجو:</span>
          {activeDataset.popularQueries.map((term) => (
            <button
              key={term}
              type="button"
              onClick={() => setSearchQuery(term)}
              className="px-3 py-1.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] hover:border-[var(--accent-primary)] hover:text-[var(--accent-primary)] transition-colors cursor-pointer"
            >
              {term}
            </button>
          ))}
        </div>
      </div>

      {/* Status */}
      {q && (
        <p className="text-xs text-[var(--text-secondary)]">
          {totalMatches > 0
            ? `${toPersianDigits(totalMatches)} نتیجه برای «${q}» یافت شد`
            : `نتیجه‌ای برای «${q}» یافت نشد`}
        </p>
      )}

      {q && totalMatches === 0 ? (
        <div className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-12 text-center space-y-4">
          <p className="text-base font-semibold text-[var(--text-primary)]">
            موردی مطابق جستجوی شما پیدا نشد
          </p>
          <p className="text-xs text-[var(--text-secondary)] max-w-md mx-auto leading-relaxed">
            می‌توانید عبارت کوتاه‌تری جستجو کنید یا مستقیماً خدمات و محصولات را مرور نمایید.
          </p>
          <div className="flex justify-center gap-3 pt-2">
            <button
              type="button"
              onClick={() => setSearchQuery('')}
              className="px-4 py-2 rounded-lg bg-[var(--accent-primary)] text-white text-xs font-medium cursor-pointer"
            >
              پاک کردن جستجو
            </button>
            <button
              type="button"
              onClick={() => navigate('/products')}
              className="px-4 py-2 rounded-lg border border-[var(--border-hairline)] text-xs font-medium cursor-pointer"
            >
              مشاهده فروشگاه
            </button>
          </div>
        </div>
      ) : (
        <div className="space-y-10">
          {results.services.length > 0 && (
            <section className="space-y-4">
              <h2 className="text-lg font-bold text-[var(--text-primary)]">
                {activeDataset.navLabels.services} ({toPersianDigits(results.services.length)})
              </h2>
              <div className="divide-y divide-[var(--border-hairline)] rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)]">
                {results.services.map((s) => (
                  <div
                    key={s.id}
                    onClick={() => navigate(`/services/${s.slug}`)}
                    className="p-5 flex items-center justify-between gap-4 hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
                  >
                    <div>
                      <p className="text-xs text-[var(--text-muted)] mb-1">{s.category}</p>
                      <h3 className="text-sm font-bold text-[var(--text-primary)]">{s.title}</h3>
                      <p className="text-xs text-[var(--text-secondary)] mt-1">
                        {s.shortDescription}
                      </p>
                    </div>
                    <ArrowLeft className="w-4 h-4 text-[var(--accent-primary)] shrink-0" />
                  </div>
                ))}
              </div>
            </section>
          )}

          {results.products.length > 0 && (
            <section className="space-y-4">
              <h2 className="text-lg font-bold text-[var(--text-primary)]">
                {activeDataset.navLabels.products} ({toPersianDigits(results.products.length)})
              </h2>
              <div className="divide-y divide-[var(--border-hairline)] rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)]">
                {results.products.map((p) => (
                  <div
                    key={p.id}
                    onClick={() => navigate(`/products/${p.slug}`)}
                    className="p-5 flex items-center justify-between gap-4 hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
                  >
                    <div>
                      <p className="text-xs text-[var(--text-muted)] mb-1">{p.category}</p>
                      <h3 className="text-sm font-bold text-[var(--text-primary)]">{p.title}</h3>
                      <p className="text-xs font-semibold text-[var(--accent-primary)] mt-1 tabular-nums">
                        {formatToman(p.price)}
                      </p>
                    </div>
                    <ArrowLeft className="w-4 h-4 text-[var(--accent-primary)] shrink-0" />
                  </div>
                ))}
              </div>
            </section>
          )}

          {results.portfolio.length > 0 && (
            <section className="space-y-4">
              <h2 className="text-lg font-bold text-[var(--text-primary)]">
                {activeDataset.navLabels.portfolio} ({toPersianDigits(results.portfolio.length)})
              </h2>
              <div className="divide-y divide-[var(--border-hairline)] rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)]">
                {results.portfolio.map((item) => (
                  <div
                    key={item.id}
                    onClick={() => navigate(`/portfolio/${item.slug}`)}
                    className="p-5 flex items-center justify-between gap-4 hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
                  >
                    <div>
                      <p className="text-xs text-[var(--text-muted)] mb-1">
                        {item.category} · {item.dateLabel}
                      </p>
                      <h3 className="text-sm font-bold text-[var(--text-primary)]">
                        {item.title}
                      </h3>
                    </div>
                    <ArrowLeft className="w-4 h-4 text-[var(--accent-primary)] shrink-0" />
                  </div>
                ))}
              </div>
            </section>
          )}

          {results.blog.length > 0 && (
            <section className="space-y-4">
              <h2 className="text-lg font-bold text-[var(--text-primary)]">
                مقالات مجله ({toPersianDigits(results.blog.length)})
              </h2>
              <div className="divide-y divide-[var(--border-hairline)] rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)]">
                {results.blog.map((post) => (
                  <div
                    key={post.id}
                    onClick={() => navigate(`/blog/${post.slug}`)}
                    className="p-5 flex items-center justify-between gap-4 hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
                  >
                    <div>
                      <p className="text-xs text-[var(--text-muted)] mb-1">
                        {post.category} · {post.publishedAt}
                      </p>
                      <h3 className="text-sm font-bold text-[var(--text-primary)]">
                        {post.title}
                      </h3>
                    </div>
                    <ArrowLeft className="w-4 h-4 text-[var(--accent-primary)] shrink-0" />
                  </div>
                ))}
              </div>
            </section>
          )}
        </div>
      )}
    </div>
  );
}
