import React, { useEffect, useMemo, useState } from 'react';
import { ArrowLeft, CalendarCheck } from 'lucide-react';
import { MediaFrame } from '../components/MediaFrame';
import { useSalon } from '../context/SalonContext';
import { ServiceCategory } from '../types';
import { formatPriceRange } from '../utils/format';

export function ServicesPage() {
  const { navigate, openBooking, activeDataset, demoMode } = useSalon();
  const [activeCategory, setActiveCategory] = useState<ServiceCategory>('همه');

  useEffect(() => {
    setActiveCategory('همه');
  }, [demoMode]);

  const categories = activeDataset.servicesSection.categories;

  const filteredServices = useMemo(() => {
    if (activeCategory === 'همه') return activeDataset.services;
    return activeDataset.services.filter((s) => s.category === activeCategory);
  }, [activeCategory, activeDataset.services]);

  return (
    <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
      {/* Header */}
      <div className="max-w-3xl space-y-4">
        <p className="text-xs font-medium text-[var(--accent-gold)]">
          {activeDataset.servicesSection.pageKicker}
        </p>
        <h1 className="text-3xl sm:text-4xl font-bold text-[var(--text-primary)] text-balance">
          {activeDataset.servicesSection.pageTitle}
        </h1>
        <p className="text-base leading-relaxed text-[var(--text-secondary)]">
          {activeDataset.servicesSection.pageDesc}
        </p>
      </div>

      {/* Interactive Category Filter */}
      <div className="flex flex-wrap items-center gap-2 p-1.5 rounded-xl bg-[var(--bg-subtle)] border border-[var(--border-hairline)] w-fit">
        {categories.map((category) => (
          <button
            key={category}
            type="button"
            onClick={() => setActiveCategory(category)}
            className={`px-4 py-2 rounded-lg text-xs font-medium transition-colors cursor-pointer whitespace-nowrap ${
              activeCategory === category
                ? 'bg-[var(--bg-surface)] text-[var(--accent-primary)] shadow-xs'
                : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'
            }`}
          >
            {category}
          </button>
        ))}
      </div>

      {/* Grid */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {filteredServices.map((service) => (
          <article
            key={service.id}
            className="group rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] overflow-hidden hover:-translate-y-0.5 hover:shadow-[var(--shadow-soft)] transition-all duration-200 flex flex-col"
          >
            <div
              onClick={() => navigate(`/services/${service.slug}`)}
              className="aspect-[4/3] overflow-hidden cursor-pointer"
            >
              <MediaFrame
                media={service.media}
                className="w-full h-full"
                imgClassName="group-hover:scale-[1.03]"
              />
            </div>

            <div className="p-6 flex-1 flex flex-col justify-between space-y-5">
              <div
                onClick={() => navigate(`/services/${service.slug}`)}
                className="cursor-pointer space-y-2.5"
              >
                <div className="flex items-center gap-2 text-xs text-[var(--text-muted)]">
                  <span>{service.number}</span>
                  <span aria-hidden="true">·</span>
                  <span>{service.category}</span>
                  <span aria-hidden="true">·</span>
                  <span className="tabular-nums">{service.durationLabel}</span>
                </div>
                <h2 className="text-lg font-bold text-[var(--text-primary)] group-hover:text-[var(--accent-primary)] transition-colors">
                  {service.title}
                </h2>
                <p className="text-sm text-[var(--text-secondary)] leading-relaxed">
                  {service.shortDescription}
                </p>
              </div>

              <div className="pt-4 border-t border-[var(--border-hairline)] space-y-3">
                <div className="flex items-center justify-between text-xs">
                  <span className="text-[var(--text-muted)]">تعرفه تخمینی</span>
                  <span className="font-semibold text-[var(--text-primary)] tabular-nums">
                    {formatPriceRange(service.priceFrom, service.priceTo)}
                  </span>
                </div>

                <div className="flex items-center gap-2.5">
                  <button
                    type="button"
                    onClick={() => openBooking(service.slug)}
                    className="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
                  >
                    <CalendarCheck className="w-3.5 h-3.5" />
                    <span>{demoMode === 'digital' ? 'رزرو مشاوره' : 'رزرو نوبت'}</span>
                  </button>
                  <button
                    type="button"
                    onClick={() => navigate(`/services/${service.slug}`)}
                    className="inline-flex items-center justify-center gap-1 py-2.5 px-3.5 rounded-[var(--radius-control)] border border-[var(--border-hairline)] hover:bg-[var(--bg-subtle)] text-xs font-medium text-[var(--text-primary)] transition-colors cursor-pointer whitespace-nowrap"
                  >
                    <span>جزئیات</span>
                    <ArrowLeft className="w-3.5 h-3.5" />
                  </button>
                </div>
              </div>
            </div>
          </article>
        ))}
      </div>
    </div>
  );
}
