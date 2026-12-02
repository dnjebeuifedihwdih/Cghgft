import React, { useEffect, useMemo, useState } from 'react';
import { ArrowLeft, Plus } from 'lucide-react';
import { MediaFrame } from '../components/MediaFrame';
import { useSalon } from '../context/SalonContext';
import { ProductCategory } from '../types';
import { formatToman } from '../utils/format';

type SortOption = 'popular' | 'price-asc' | 'price-desc';

export function ProductsPage() {
  const { navigate, addToCart, activeDataset, demoMode } = useSalon();
  const [activeCategory, setActiveCategory] = useState<ProductCategory>('همه');
  const [sortBy, setSortBy] = useState<SortOption>('popular');

  useEffect(() => {
    setActiveCategory('همه');
    setSortBy('popular');
  }, [demoMode]);

  const categories = activeDataset.productsSection.categories;

  const filteredProducts = useMemo(() => {
    const base =
      activeCategory === 'همه'
        ? [...activeDataset.products]
        : activeDataset.products.filter((p) => p.category === activeCategory);

    if (sortBy === 'price-asc') {
      return base.sort((a, b) => a.price - b.price);
    }
    if (sortBy === 'price-desc') {
      return base.sort((a, b) => b.price - a.price);
    }
    return base.sort((a, b) => a.salesRank - b.salesRank);
  }, [activeCategory, sortBy, activeDataset.products]);

  return (
    <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
      {/* Header */}
      <div className="max-w-3xl space-y-4">
        <p className="text-xs font-medium text-[var(--accent-gold)]">
          {activeDataset.productsSection.pageKicker}
        </p>
        <h1 className="text-3xl sm:text-4xl font-bold text-[var(--text-primary)] text-balance">
          {activeDataset.productsSection.pageTitle}
        </h1>
        <p className="text-base leading-relaxed text-[var(--text-secondary)]">
          {activeDataset.productsSection.pageDesc}
        </p>
      </div>

      {/* Filters & Sorting Bar */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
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

        <div className="flex items-center gap-2.5">
          <label
            htmlFor="product-sort"
            className="text-xs text-[var(--text-muted)] whitespace-nowrap"
          >
            مرتب‌سازی:
          </label>
          <select
            id="product-sort"
            value={sortBy}
            onChange={(e) => setSortBy(e.target.value as SortOption)}
            className="rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] px-3 py-2 text-xs font-medium text-[var(--text-primary)] focus:outline-none focus:border-[var(--accent-primary)]"
          >
            <option value="popular">محبوب‌ترین</option>
            <option value="price-asc">ارزان‌ترین</option>
            <option value="price-desc">گران‌ترین</option>
          </select>
        </div>
      </div>

      {/* Product Grid */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        {filteredProducts.map((product) => (
          <article
            key={product.id}
            className="group rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] overflow-hidden hover:-translate-y-0.5 hover:shadow-[var(--shadow-soft)] transition-all duration-200 flex flex-col"
          >
            <div
              onClick={() => navigate(`/products/${product.slug}`)}
              className="aspect-[4/3] overflow-hidden cursor-pointer"
            >
              <MediaFrame
                media={product.media}
                className="w-full h-full"
                imgClassName="group-hover:scale-[1.03]"
              />
            </div>

            <div className="p-6 flex-1 flex flex-col justify-between space-y-4">
              <div
                onClick={() => navigate(`/products/${product.slug}`)}
                className="cursor-pointer space-y-2"
              >
                <div className="flex items-center gap-2 text-xs text-[var(--text-muted)]">
                  <span>{product.category}</span>
                  <span aria-hidden="true">·</span>
                  <span>{product.inStock ? 'موجود در انبار' : 'ناموجود'}</span>
                </div>
                <h2 className="text-base font-bold text-[var(--text-primary)] group-hover:text-[var(--accent-primary)] transition-colors">
                  {product.title}
                </h2>
                <p className="text-xs text-[var(--text-secondary)] leading-relaxed">
                  {product.shortDescription}
                </p>
              </div>

              <div className="pt-4 border-t border-[var(--border-hairline)] flex items-center justify-between gap-2">
                <span className="text-sm font-bold text-[var(--text-primary)] tabular-nums">
                  {formatToman(product.price)}
                </span>

                <div className="flex items-center gap-2">
                  <button
                    type="button"
                    onClick={() => navigate(`/products/${product.slug}`)}
                    aria-label={`مشاهده ${product.title}`}
                    className="p-2 rounded-lg border border-[var(--border-hairline)] hover:bg-[var(--bg-subtle)] text-[var(--text-secondary)] transition-colors cursor-pointer"
                  >
                    <ArrowLeft className="w-4 h-4" />
                  </button>
                  <button
                    type="button"
                    onClick={() => addToCart(product, product.variants[0]?.id, 1)}
                    className="inline-flex items-center gap-1 px-3.5 py-2 rounded-lg bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
                  >
                    <Plus className="w-3.5 h-3.5" />
                    <span>خرید</span>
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
