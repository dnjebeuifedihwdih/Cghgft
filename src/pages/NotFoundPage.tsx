import React from 'react';
import { ArrowRight, Search } from 'lucide-react';
import { useSalon } from '../context/SalonContext';

export function NotFoundPage() {
  const { navigate } = useSalon();

  return (
    <div className="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center space-y-8">
      {/* Bespoke Minimalist Mirror 404 SVG */}
      <div className="w-48 h-48 mx-auto rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] flex items-center justify-center relative overflow-hidden">
        <svg
          viewBox="0 0 200 200"
          className="w-40 h-40"
          aria-hidden="true"
        >
          <path
            d="M 55 170 L 55 85 A 45 45 0 0 1 145 85 L 145 170"
            fill="none"
            stroke="var(--accent-gold)"
            strokeWidth="1.5"
          />
          <text
            x="100"
            y="112"
            textAnchor="middle"
            fill="var(--accent-primary)"
            fontSize="36"
            fontWeight="700"
          >
            ۴۰۴
          </text>
        </svg>
      </div>

      <div className="space-y-3">
        <h1 className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)]">
          صفحه مورد نظر در دسترس نیست
        </h1>
        <p className="text-sm sm:text-base text-[var(--text-secondary)] max-w-md mx-auto leading-relaxed">
          نشانی وارد شده تغییر کرده یا وجود ندارد. می‌توانید به صفحه اصلی بازگردید یا از جستجوی سایت استفاده کنید.
        </p>
      </div>

      <div className="flex flex-wrap items-center justify-center gap-3">
        <button
          type="button"
          onClick={() => navigate('/')}
          className="inline-flex items-center gap-2 px-5 py-3 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-sm font-medium transition-colors cursor-pointer"
        >
          <ArrowRight className="w-4 h-4" />
          <span>بازگشت به صفحه اصلی</span>
        </button>
        <button
          type="button"
          onClick={() => navigate('/search')}
          className="inline-flex items-center gap-2 px-5 py-3 rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-surface)] hover:bg-[var(--bg-subtle)] text-sm font-medium transition-colors cursor-pointer"
        >
          <Search className="w-4 h-4" />
          <span>جستجو در سایت</span>
        </button>
      </div>
    </div>
  );
}
