import React, { useEffect, useMemo, useState } from 'react';
import { ArrowLeft } from 'lucide-react';
import { MediaFrame } from '../components/MediaFrame';
import { useSalon } from '../context/SalonContext';
import { PortfolioCategory } from '../types';

export function PortfolioPage() {
  const { navigate, activeDataset, demoMode } = useSalon();
  const [activeCategory, setActiveCategory] = useState<PortfolioCategory>('همه');

  useEffect(() => {
    setActiveCategory('همه');
  }, [demoMode]);

  const categories = activeDataset.portfolioSection.categories;

  const items = useMemo(() => {
    if (activeCategory === 'همه') return activeDataset.portfolio;
    return activeDataset.portfolio.filter((item) => item.category === activeCategory);
  }, [activeCategory, activeDataset.portfolio]);

  return (
    <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
      <div className="max-w-3xl space-y-4">
        <p className="text-xs font-medium text-[var(--accent-gold)]">
          {activeDataset.portfolioSection.pageKicker}
        </p>
        <h1 className="text-3xl sm:text-4xl font-bold text-[var(--text-primary)] text-balance">
          {activeDataset.portfolioSection.pageTitle}
        </h1>
        <p className="text-base leading-relaxed text-[var(--text-secondary)]">
          {activeDataset.portfolioSection.pageDesc}
        </p>
      </div>

      {/* Category Filter */}
      <div className="flex flex-wrap items-center gap-1.5 p-1.5 rounded-xl bg-[var(--bg-subtle)] border border-[var(--border-hairline)] w-fit">
        {categories.map((category) => (
          <button
            key={category}
            type="button"
            onClick={() => setActiveCategory(category)}
            className={`px-3.5 py-2 rounded-lg text-xs font-medium transition-colors cursor-pointer whitespace-nowrap ${
              activeCategory === category
                ? 'bg-[var(--bg-surface)] text-[var(--accent-primary)] shadow-xs'
                : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'
            }`}
          >
            {category}
          </button>
        ))}
      </div>

      {/* Portfolio Grid */}
      <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
        {items.map((item) => (
          <article
            key={item.id}
            onClick={() => navigate(`/portfolio/${item.slug}`)}
            className="group rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] overflow-hidden hover:-translate-y-0.5 hover:shadow-[var(--shadow-soft)] transition-all duration-200 cursor-pointer flex flex-col"
          >
            <div className="aspect-[4/3] overflow-hidden">
              <MediaFrame
                media={item.media}
                className="w-full h-full"
                imgClassName="group-hover:scale-[1.03]"
              />
            </div>

            <div className="p-6 sm:p-7 flex-1 flex flex-col justify-between space-y-4">
              <div className="space-y-2">
                <div className="flex items-center gap-2 text-xs text-[var(--text-muted)]">
                  <span>{item.category}</span>
                  <span aria-hidden="true">·</span>
                  <span>{item.dateLabel}</span>
                  <span aria-hidden="true">·</span>
                  <span>{item.artistName}</span>
                </div>
                <h2 className="text-xl font-bold text-[var(--text-primary)] group-hover:text-[var(--accent-primary)] transition-colors">
                  {item.title}
                </h2>
                <p className="text-sm text-[var(--text-secondary)] leading-relaxed">
                  {item.summary}
                </p>
              </div>

              <div className="pt-4 border-t border-[var(--border-hairline)] flex items-center justify-between gap-4">
                <span className="text-xs font-medium text-[var(--accent-gold)]">
                  {item.outcomeMetric}
                </span>
                <span className="inline-flex items-center gap-1 text-xs font-medium text-[var(--accent-primary)] shrink-0">
                  <span>مطالعه جزئیات</span>
                  <ArrowLeft className="w-3.5 h-3.5" />
                </span>
              </div>
            </div>
          </article>
        ))}
      </div>
    </div>
  );
}
