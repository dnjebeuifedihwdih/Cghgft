import React from 'react';
import { ArrowLeft, ArrowRight, Share2 } from 'lucide-react';
import { MediaFrame } from '../components/MediaFrame';
import { useSalon } from '../context/SalonContext';
import { formatToman, toPersianDigits } from '../utils/format';

export function BlogDetailPage({ slug }: { slug: string }) {
  const { navigate, showToast, openBooking, activeDataset } = useSalon();
  const post = activeDataset.blog.find((p) => p.slug === slug);

  if (!post) {
    return (
      <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center space-y-4">
        <h1 className="text-2xl font-bold">مقاله مورد نظر یافت نشد</h1>
        <button
          type="button"
          onClick={() => navigate('/blog')}
          className="px-5 py-2.5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] text-white text-sm cursor-pointer"
        >
          بازگشت به {activeDataset.navLabels.blog}
        </button>
      </div>
    );
  }

  const relatedService = activeDataset.services.find((s) => s.slug === post.relatedServiceSlug);
  const relatedProduct = activeDataset.products.find((p) => p.slug === post.relatedProductSlug);

  const handleCopyLink = async () => {
    try {
      await navigator.clipboard.writeText(window.location.href);
      showToast({
        type: 'success',
        title: 'لینک مقاله کپی شد',
        description: 'اکنون می‌توانید آن را با دوستان خود به اشتراک بگذارید.',
      });
    } catch {
      showToast({
        type: 'info',
        title: 'آماده اشتراک‌گذاری',
        description: 'آدرس مقاله از نوار مرورگر قابل کپی است.',
      });
    }
  };

  return (
    <article className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
      <div className="flex items-center justify-between gap-4">
        <button
          type="button"
          onClick={() => navigate('/blog')}
          className="inline-flex items-center gap-1.5 text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--accent-primary)] transition-colors cursor-pointer"
        >
          <ArrowRight className="w-4 h-4" />
          <span>بازگشت به {activeDataset.navLabels.blog}</span>
        </button>

        <button
          type="button"
          onClick={handleCopyLink}
          className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-xs font-medium hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
        >
          <Share2 className="w-3.5 h-3.5" />
          <span>اشتراک‌گذاری</span>
        </button>
      </div>

      <header className="space-y-4">
        <div className="flex flex-wrap items-center gap-2 text-xs text-[var(--text-muted)]">
          <span className="text-[var(--accent-gold)] font-medium">{post.category}</span>
          <span aria-hidden="true">·</span>
          <span>{post.publishedAt}</span>
          <span aria-hidden="true">·</span>
          <span className="tabular-nums">
            {toPersianDigits(post.readTimeMinutes)} دقیقه مطالعه
          </span>
        </div>

        <h1 className="text-2xl sm:text-4xl font-bold text-[var(--text-primary)] leading-snug text-balance">
          {post.title}
        </h1>

        <p className="text-sm text-[var(--text-secondary)]">
          تالیف: <strong className="text-[var(--text-primary)]">{post.authorName}</strong> ·{' '}
          {post.authorRole}
        </p>
      </header>

      <div className="aspect-[16/9] rounded-2xl overflow-hidden border border-[var(--border-hairline)]">
        <MediaFrame media={post.media} priority className="w-full h-full" />
      </div>

      <div className="space-y-8 text-base leading-[1.95] text-[var(--text-secondary)]">
        <p className="text-lg font-medium text-[var(--text-primary)] leading-relaxed">
          {post.excerpt}
        </p>

        {post.sections.map((section) => (
          <section key={section.heading} className="space-y-3">
            <h2 className="text-xl font-bold text-[var(--text-primary)]">
              {section.heading}
            </h2>
            {section.paragraphs.map((para, i) => (
              <p key={i}>{para}</p>
            ))}
          </section>
        ))}
      </div>

      {/* Related Service / Product */}
      {(relatedService || relatedProduct) && (
        <aside className="pt-8 border-t border-[var(--border-hairline)] space-y-4">
          <h2 className="text-lg font-bold text-[var(--text-primary)]">
            پیشنهادهای مرتبط در {activeDataset.info.brandName}
          </h2>
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-5">
            {relatedService && (
              <div className="p-5 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] flex flex-col justify-between space-y-4">
                <div>
                  <p className="text-xs text-[var(--accent-gold)] mb-1">خدمت مرتبط</p>
                  <h3 className="text-base font-bold text-[var(--text-primary)]">
                    {relatedService.title}
                  </h3>
                  <p className="text-xs text-[var(--text-secondary)] mt-1.5 leading-relaxed">
                    {relatedService.shortDescription}
                  </p>
                </div>
                <div className="flex items-center justify-between pt-2">
                  <button
                    type="button"
                    onClick={() => openBooking(relatedService.slug)}
                    className="px-4 py-2 rounded-lg bg-[var(--accent-primary)] text-white text-xs font-medium cursor-pointer"
                  >
                    رزرو وقت
                  </button>
                  <button
                    type="button"
                    onClick={() => navigate(`/services/${relatedService.slug}`)}
                    className="inline-flex items-center gap-1 text-xs font-medium text-[var(--accent-primary)] cursor-pointer"
                  >
                    <span>جزئیات</span>
                    <ArrowLeft className="w-3.5 h-3.5" />
                  </button>
                </div>
              </div>
            )}

            {relatedProduct && (
              <div className="p-5 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] flex flex-col justify-between space-y-4">
                <div>
                  <p className="text-xs text-[var(--accent-gold)] mb-1">محصول مکمل</p>
                  <h3 className="text-base font-bold text-[var(--text-primary)]">
                    {relatedProduct.title}
                  </h3>
                  <p className="text-xs text-[var(--text-secondary)] mt-1.5 leading-relaxed">
                    {relatedProduct.shortDescription}
                  </p>
                </div>
                <div className="flex items-center justify-between pt-2">
                  <span className="text-xs font-bold tabular-nums text-[var(--text-primary)]">
                    {formatToman(relatedProduct.price)}
                  </span>
                  <button
                    type="button"
                    onClick={() => navigate(`/products/${relatedProduct.slug}`)}
                    className="inline-flex items-center gap-1 text-xs font-medium text-[var(--accent-primary)] cursor-pointer"
                  >
                    <span>مشاهده محصول</span>
                    <ArrowLeft className="w-3.5 h-3.5" />
                  </button>
                </div>
              </div>
            )}
          </div>
        </aside>
      )}
    </article>
  );
}
