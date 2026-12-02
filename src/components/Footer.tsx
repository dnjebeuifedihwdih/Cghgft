import React from 'react';
import { Instagram, Mail, MapPin, Phone } from 'lucide-react';
import { useSalon } from '../context/SalonContext';

export function Footer() {
  const { navigate, openBooking, activeDataset } = useSalon();
  const { info, services, navLabels } = activeDataset;

  return (
    <footer className="bg-[var(--bg-subtle)] border-t border-[var(--border-hairline)] mt-24">
      <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8">
          {/* Brand Summary */}
          <div className="lg:col-span-4 space-y-4">
            <a
              href="#/"
              onClick={(e) => {
                e.preventDefault();
                navigate('/');
              }}
              className="inline-block text-lg font-bold text-[var(--text-primary)]"
            >
              {info.brandName}
            </a>
            <p className="text-sm leading-relaxed text-[var(--text-secondary)] max-w-sm">
              {info.shortTagline}
            </p>
            <div className="pt-2 space-y-2 text-xs text-[var(--text-secondary)]">
              <p className="flex items-start gap-2">
                <MapPin className="w-4 h-4 text-[var(--accent-gold)] shrink-0 mt-0.5" />
                <span>{info.address}</span>
              </p>
              <p className="flex items-center gap-2 tabular-nums">
                <Phone className="w-4 h-4 text-[var(--accent-gold)] shrink-0" />
                <span dir="ltr">{info.phoneDisplay}</span>
              </p>
              <p className="flex items-center gap-2">
                <Mail className="w-4 h-4 text-[var(--accent-gold)] shrink-0" />
                <span>{info.email}</span>
              </p>
            </div>
          </div>

          {/* Navigation Column 1 */}
          <div className="lg:col-span-2 space-y-3">
            <h3 className="text-sm font-semibold text-[var(--text-primary)]">
              {navLabels.services}
            </h3>
            <ul className="space-y-2 text-sm text-[var(--text-secondary)]">
              {services.slice(0, 4).map((srv) => (
                <li key={srv.id}>
                  <button
                    type="button"
                    onClick={() => navigate(`/services/${srv.slug}`)}
                    className="hover:text-[var(--accent-primary)] transition-colors cursor-pointer text-right"
                  >
                    {srv.title}
                  </button>
                </li>
              ))}
            </ul>
          </div>

          {/* Navigation Column 2 */}
          <div className="lg:col-span-3 space-y-3">
            <h3 className="text-sm font-semibold text-[var(--text-primary)]">دسترسی سریع</h3>
            <ul className="space-y-2 text-sm text-[var(--text-secondary)]">
              <li>
                <button
                  type="button"
                  onClick={() => navigate('/products')}
                  className="hover:text-[var(--accent-primary)] transition-colors cursor-pointer"
                >
                  {navLabels.products}
                </button>
              </li>
              <li>
                <button
                  type="button"
                  onClick={() => navigate('/portfolio')}
                  className="hover:text-[var(--accent-primary)] transition-colors cursor-pointer"
                >
                  {navLabels.portfolio}
                </button>
              </li>
              <li>
                <button
                  type="button"
                  onClick={() => navigate('/blog')}
                  className="hover:text-[var(--accent-primary)] transition-colors cursor-pointer"
                >
                  {navLabels.blog}
                </button>
              </li>
              <li>
                <button
                  type="button"
                  onClick={() => navigate('/about')}
                  className="hover:text-[var(--accent-primary)] transition-colors cursor-pointer"
                >
                  درباره مجموعه و تیم متخصصان
                </button>
              </li>
              <li>
                <button
                  type="button"
                  onClick={() => navigate('/search')}
                  className="hover:text-[var(--accent-primary)] transition-colors cursor-pointer"
                >
                  جستجو در خدمات و محصولات
                </button>
              </li>
            </ul>
          </div>

          {/* Hours & Booking */}
          <div className="lg:col-span-3 space-y-4">
            <h3 className="text-sm font-semibold text-[var(--text-primary)]">ساعات پاسخگویی</h3>
            <p className="text-xs leading-relaxed text-[var(--text-secondary)]">{info.hours}</p>
            <div className="flex flex-wrap items-center gap-3 pt-1">
              <button
                type="button"
                onClick={() => openBooking()}
                className="px-4 py-2.5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
              >
                {navLabels.bookingCta}
              </button>
              <button
                type="button"
                onClick={() => navigate('/contact')}
                className="px-4 py-2.5 rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-surface)] hover:bg-[var(--bg-canvas)] text-[var(--text-primary)] text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
              >
                تماس با ما
              </button>
            </div>
            <p className="inline-flex items-center gap-1.5 text-xs text-[var(--text-muted)] pt-1">
              <Instagram className="w-3.5 h-3.5" />
              <span dir="ltr">{info.instagramHandle}</span>
            </p>
          </div>
        </div>

        <div className="mt-12 pt-6 border-t border-[var(--border-hairline)] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[var(--text-muted)]">
          <p>{info.copyright}</p>
          <div className="flex flex-wrap items-center gap-4">
            <a
              href="/arka-atelier.zip"
              download="arka-atelier.zip"
              className="text-[var(--accent-primary)] font-medium hover:underline"
            >
              دانلود قالب سه‌دمویی وردپرس و ووکامرس آرکا (.zip)
            </a>
            <span aria-hidden="true">·</span>
            <button
              type="button"
              onClick={() => navigate('/contact')}
              className="hover:text-[var(--text-primary)] transition-colors cursor-pointer"
            >
              قوانین و ضمانت خدمات
            </button>
            <span aria-hidden="true">·</span>
            <button
              type="button"
              onClick={() => navigate('/about')}
              className="hover:text-[var(--text-primary)] transition-colors cursor-pointer"
            >
              استانداردهای کیفی
            </button>
          </div>
        </div>
      </div>
    </footer>
  );
}
