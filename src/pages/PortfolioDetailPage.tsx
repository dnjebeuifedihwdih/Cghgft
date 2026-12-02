import React from 'react';
import { ArrowRight, CalendarCheck, Check } from 'lucide-react';
import { MediaFrame } from '../components/MediaFrame';
import { useSalon } from '../context/SalonContext';

export function PortfolioDetailPage({ slug }: { slug: string }) {
  const { navigate, openBooking, activeDataset, demoMode } = useSalon();
  const item = activeDataset.portfolio.find((p) => p.slug === slug);

  if (!item) {
    return (
      <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center space-y-4">
        <h1 className="text-2xl font-bold">پروژه یا نمونه‌کار مورد نظر یافت نشد</h1>
        <button
          type="button"
          onClick={() => navigate('/portfolio')}
          className="px-5 py-2.5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] text-white text-sm cursor-pointer"
        >
          بازگشت به گالری
        </button>
      </div>
    );
  }

  return (
    <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
      <button
        type="button"
        onClick={() => navigate('/portfolio')}
        className="inline-flex items-center gap-1.5 text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--accent-primary)] transition-colors cursor-pointer"
      >
        <ArrowRight className="w-4 h-4" />
        <span>بازگشت به {activeDataset.navLabels.portfolio}</span>
      </button>

      <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 items-stretch">
        <div className="lg:col-span-6 space-y-6 flex flex-col justify-between">
          <div className="space-y-4">
            <div className="flex items-center gap-2 text-xs text-[var(--accent-gold)] font-medium">
              <span>{item.category}</span>
              <span aria-hidden="true">·</span>
              <span>{item.dateLabel}</span>
            </div>
            <h1 className="text-3xl font-bold text-[var(--text-primary)] leading-snug text-balance">
              {item.title}
            </h1>
            <p className="text-base leading-relaxed text-[var(--text-secondary)]">
              {item.summary}
            </p>
          </div>

          <div className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-6 space-y-4">
            <div className="grid grid-cols-2 gap-4 text-xs">
              <div>
                <p className="text-[var(--text-muted)] mb-1">
                  {activeDataset.bookingModal.specialistLabel}
                </p>
                <p className="font-semibold text-[var(--text-primary)]">{item.artistName}</p>
              </div>
              <div>
                <p className="text-[var(--text-muted)] mb-1">زمان اجرا / تحویل</p>
                <p className="font-semibold text-[var(--text-primary)] tabular-nums">
                  {item.durationLabel}
                </p>
              </div>
            </div>
            <div className="pt-3 border-t border-[var(--border-hairline)]">
              <p className="text-xs text-[var(--text-muted)] mb-1">دستاورد مستند</p>
              <p className="text-sm font-semibold text-[var(--accent-primary)]">
                {item.outcomeMetric}
              </p>
            </div>
            <button
              type="button"
              onClick={() => openBooking()}
              className="w-full inline-flex items-center justify-center gap-2 py-3 px-5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-sm font-medium transition-colors cursor-pointer"
            >
              <CalendarCheck className="w-4 h-4" />
              <span>{demoMode === 'digital' ? 'سفارش ستاپ مشابه' : 'رزرو سبک مشابه'}</span>
            </button>
          </div>
        </div>

        <div className="lg:col-span-6">
          <div className="h-full min-h-[300px] rounded-2xl overflow-hidden border border-[var(--border-hairline)]">
            <MediaFrame media={item.media} priority className="w-full h-full" />
          </div>
        </div>
      </div>

      {/* Breakdown */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div className="p-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] space-y-2.5">
          <h2 className="text-base font-bold text-[var(--text-primary)]">وضعیت اولیه و چالش</h2>
          <p className="text-sm leading-relaxed text-[var(--text-secondary)]">{item.challenge}</p>
        </div>
        <div className="p-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] space-y-2.5">
          <h2 className="text-base font-bold text-[var(--text-primary)]">
            {demoMode === 'digital' ? 'معماری و راه‌حل فنی' : 'تکنیک اجراشده'}
          </h2>
          <p className="text-sm leading-relaxed text-[var(--text-secondary)]">{item.technique}</p>
        </div>
        <div className="p-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] space-y-2.5">
          <h2 className="text-base font-bold text-[var(--text-primary)]">
            {demoMode === 'digital' ? 'قطعات و تجهیزات به‌کاررفته' : 'متریال و محصولات'}
          </h2>
          <ul className="space-y-2">
            {item.productsUsed.map((p) => (
              <li
                key={p}
                className="flex items-center gap-2 text-sm text-[var(--text-secondary)]"
              >
                <Check className="w-4 h-4 text-[var(--accent-gold)] shrink-0" />
                <span>{p}</span>
              </li>
            ))}
          </ul>
        </div>
      </div>

      {/* Client Quote */}
      <blockquote className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] p-6 sm:p-8 space-y-2">
        <p className="text-base sm:text-lg leading-relaxed text-[var(--text-primary)]">
          «{item.clientQuote}»
        </p>
        <p className="text-xs font-medium text-[var(--text-muted)]">
          — {item.clientFirstName} · {item.dateLabel}
        </p>
      </blockquote>
    </div>
  );
}
