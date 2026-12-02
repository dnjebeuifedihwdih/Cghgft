import React from 'react';
import { ArrowRight, CalendarCheck, Check, Clock, UserCheck } from 'lucide-react';
import { MediaFrame } from '../components/MediaFrame';
import { useSalon } from '../context/SalonContext';
import { formatPriceRange, toPersianDigits } from '../utils/format';

export function ServiceDetailPage({ slug }: { slug: string }) {
  const { navigate, openBooking, activeDataset, demoMode } = useSalon();
  const service = activeDataset.services.find((s) => s.slug === slug);

  if (!service) {
    return (
      <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center space-y-4">
        <h1 className="text-2xl font-bold">خدمت مورد نظر یافت نشد</h1>
        <button
          type="button"
          onClick={() => navigate('/services')}
          className="px-5 py-2.5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] text-white text-sm cursor-pointer"
        >
          بازگشت به لیست خدمات
        </button>
      </div>
    );
  }

  return (
    <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-16">
      {/* Breadcrumb */}
      <button
        type="button"
        onClick={() => navigate('/services')}
        className="inline-flex items-center gap-1.5 text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--accent-primary)] transition-colors cursor-pointer"
      >
        <ArrowRight className="w-4 h-4" />
        <span>بازگشت به {activeDataset.navLabels.services}</span>
      </button>

      {/* Hero Split */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-stretch">
        <div className="lg:col-span-6 space-y-6 flex flex-col justify-between">
          <div className="space-y-4">
            <div className="flex items-center gap-2 text-xs text-[var(--accent-gold)] font-medium">
              <span>{service.number}</span>
              <span aria-hidden="true">·</span>
              <span>{service.category}</span>
            </div>
            <h1 className="text-3xl sm:text-4xl font-bold text-[var(--text-primary)] leading-tight text-balance">
              {service.title}
            </h1>
            <p className="text-base leading-[1.85] text-[var(--text-secondary)]">
              {service.fullDescription}
            </p>
          </div>

          <div className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-6 space-y-4">
            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
              <div>
                <p className="text-[var(--text-muted)] mb-1 flex items-center gap-1">
                  <Clock className="w-3.5 h-3.5 text-[var(--accent-gold)]" />
                  <span>مدت زمان</span>
                </p>
                <p className="font-semibold text-[var(--text-primary)] tabular-nums">
                  {service.durationLabel}
                </p>
              </div>
              <div>
                <p className="text-[var(--text-muted)] mb-1 flex items-center gap-1">
                  <UserCheck className="w-3.5 h-3.5 text-[var(--accent-gold)]" />
                  <span>{activeDataset.bookingModal.specialistLabel}</span>
                </p>
                <p className="font-semibold text-[var(--text-primary)]">
                  {service.specialistName}
                </p>
              </div>
              <div>
                <p className="text-[var(--text-muted)] mb-1">بازه تعرفه</p>
                <p className="font-semibold text-[var(--accent-primary)] tabular-nums">
                  {formatPriceRange(service.priceFrom, service.priceTo)}
                </p>
              </div>
            </div>

            <button
              type="button"
              onClick={() => openBooking(service.slug)}
              className="w-full inline-flex items-center justify-center gap-2 py-3 px-5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-sm font-medium transition-colors cursor-pointer"
            >
              <CalendarCheck className="w-4 h-4" />
              <span>
                {demoMode === 'digital' ? 'رزرو آنلاین مشاوره همین سرویس' : 'رزرو آنلاین همین خدمت'}
              </span>
            </button>
          </div>
        </div>

        <div className="lg:col-span-6">
          <div className="h-full min-h-[300px] lg:min-h-[420px] rounded-2xl overflow-hidden border border-[var(--border-hairline)]">
            <MediaFrame media={service.media} priority className="w-full h-full" />
          </div>
        </div>
      </div>

      {/* Highlights & Steps */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div className="lg:col-span-7 space-y-6">
          <h2 className="text-2xl font-bold text-[var(--text-primary)]">
            {demoMode === 'digital' ? 'مراحل اجرا و تحویل در لابراتوار' : 'مراحل اجرای پروتکل در آتلیه'}
          </h2>
          <div className="space-y-4">
            {service.steps.map((step, index) => (
              <div
                key={step.title}
                className="p-5 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] flex items-start gap-4"
              >
                <span className="w-8 h-8 rounded-lg bg-[var(--bg-subtle)] text-[var(--accent-primary)] text-xs font-bold inline-flex items-center justify-center shrink-0 tabular-nums">
                  {toPersianDigits(index + 1)}
                </span>
                <div className="flex-1 space-y-1">
                  <div className="flex items-center justify-between gap-2">
                    <h3 className="text-base font-bold text-[var(--text-primary)]">
                      {step.title}
                    </h3>
                    <span className="text-xs text-[var(--text-muted)] tabular-nums">
                      {step.duration}
                    </span>
                  </div>
                  <p className="text-sm text-[var(--text-secondary)] leading-relaxed">
                    {step.description}
                  </p>
                </div>
              </div>
            ))}
          </div>
        </div>

        <div className="lg:col-span-5 space-y-6">
          <div className="p-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] space-y-4">
            <h2 className="text-lg font-bold text-[var(--text-primary)]">
              مزایا و استانداردهای این خدمت
            </h2>
            <ul className="space-y-3">
              {service.highlights.map((item) => (
                <li
                  key={item}
                  className="flex items-start gap-2.5 text-sm text-[var(--text-secondary)]"
                >
                  <Check className="w-4 h-4 text-[var(--accent-primary)] shrink-0 mt-1" />
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </div>

          <div className="p-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] space-y-4">
            <h2 className="text-lg font-bold text-[var(--text-primary)]">
              {demoMode === 'digital' ? 'نکات پیش از تحویل و نگهداری' : 'نکات پیش و پس از مراجعه'}
            </h2>
            <ul className="space-y-2.5 text-xs sm:text-sm text-[var(--text-secondary)] leading-relaxed list-disc pr-5">
              {service.careInstructions.map((tip) => (
                <li key={tip}>{tip}</li>
              ))}
            </ul>
          </div>
        </div>
      </div>

      {/* Service FAQs */}
      {service.faqs.length > 0 && (
        <div className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-6 sm:p-8 space-y-5">
          <h2 className="text-xl font-bold text-[var(--text-primary)]">
            پرسش‌های متداول درباره {service.title}
          </h2>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            {service.faqs.map((f) => (
              <div key={f.question} className="space-y-2">
                <h3 className="text-sm font-bold text-[var(--text-primary)]">
                  {f.question}
                </h3>
                <p className="text-xs sm:text-sm text-[var(--text-secondary)] leading-relaxed">
                  {f.answer}
                </p>
              </div>
            ))}
          </div>
        </div>
      )}
    </div>
  );
}
