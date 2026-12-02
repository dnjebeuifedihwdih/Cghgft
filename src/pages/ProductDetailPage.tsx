import React, { useEffect, useState } from 'react';
import { ArrowRight, Check, Minus, Plus, ShoppingBag } from 'lucide-react';
import { MediaFrame } from '../components/MediaFrame';
import { useSalon } from '../context/SalonContext';
import { formatToman, toPersianDigits } from '../utils/format';

export function ProductDetailPage({ slug }: { slug: string }) {
  const { navigate, addToCart, setCartOpen, activeDataset, demoMode } = useSalon();
  const product = activeDataset.products.find((p) => p.slug === slug);

  const [selectedVariantId, setSelectedVariantId] = useState<string>(
    product?.variants[0]?.id ?? ''
  );
  const [quantity, setQuantity] = useState(1);

  useEffect(() => {
    setSelectedVariantId(product?.variants[0]?.id ?? '');
    setQuantity(1);
  }, [slug, demoMode, product]);

  if (!product) {
    return (
      <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center space-y-4">
        <h1 className="text-2xl font-bold">محصول مورد نظر یافت نشد</h1>
        <button
          type="button"
          onClick={() => navigate('/products')}
          className="px-5 py-2.5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] text-white text-sm cursor-pointer"
        >
          بازگشت به فروشگاه
        </button>
      </div>
    );
  }

  const activeVariant =
    product.variants.find((v) => v.id === selectedVariantId) ?? product.variants[0];

  const handleAddAndOpen = () => {
    addToCart(product, activeVariant.id, quantity);
    setCartOpen(true);
  };

  return (
    <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-16">
      <button
        type="button"
        onClick={() => navigate('/products')}
        className="inline-flex items-center gap-1.5 text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--accent-primary)] transition-colors cursor-pointer"
      >
        <ArrowRight className="w-4 h-4" />
        <span>بازگشت به {activeDataset.navLabels.products}</span>
      </button>

      {/* Contiguous Product Gallery + Purchase Module */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
        <div className="lg:col-span-6">
          <div className="aspect-[4/3] rounded-2xl overflow-hidden border border-[var(--border-hairline)]">
            <MediaFrame media={product.media} priority className="w-full h-full" />
          </div>
        </div>

        <div className="lg:col-span-6 space-y-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-6 sm:p-8">
          <div className="space-y-2.5">
            <p className="text-xs text-[var(--text-muted)]">
              {product.category} ·{' '}
              {activeVariant.inStock ? 'موجود و آماده ارسال' : 'در حال تامین موجودی'}
            </p>
            <h1 className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)] leading-snug">
              {product.title}
            </h1>
            <p className="text-sm text-[var(--text-secondary)]">{product.subtitle}</p>
          </div>

          <p className="text-2xl font-bold text-[var(--accent-primary)] tabular-nums">
            {formatToman(activeVariant.price)}
          </p>

          <p className="text-sm leading-relaxed text-[var(--text-secondary)]">
            {product.fullDescription}
          </p>

          {/* Variant Selector */}
          <div className="space-y-2">
            <span className="block text-xs font-semibold text-[var(--text-primary)]">
              {activeDataset.productsSection.variantLabel}
            </span>
            <div className="flex flex-wrap gap-2">
              {product.variants.map((variant) => (
                <button
                  key={variant.id}
                  type="button"
                  onClick={() => setSelectedVariantId(variant.id)}
                  className={`px-4 py-2 rounded-lg text-xs font-medium border transition-colors cursor-pointer ${
                    activeVariant.id === variant.id
                      ? 'bg-[var(--accent-soft)] border-[var(--accent-primary)] text-[var(--accent-primary)]'
                      : 'border-[var(--border-hairline)] bg-[var(--bg-canvas)] text-[var(--text-secondary)]'
                  }`}
                >
                  {variant.label} {!variant.inStock && '(ناموجود)'}
                </button>
              ))}
            </div>
          </div>

          {/* Quantity & Buy CTA */}
          <div className="pt-2 flex flex-wrap items-center gap-3">
            <div className="inline-flex items-center rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] h-11">
              <button
                type="button"
                aria-label="افزایش تعداد"
                onClick={() => setQuantity((q) => q + 1)}
                className="w-10 h-full inline-flex items-center justify-center hover:bg-[var(--bg-subtle)] cursor-pointer"
              >
                <Plus className="w-4 h-4" />
              </button>
              <span className="px-4 text-sm font-semibold tabular-nums">
                {toPersianDigits(quantity)}
              </span>
              <button
                type="button"
                aria-label="کاهش تعداد"
                onClick={() => setQuantity((q) => Math.max(1, q - 1))}
                className="w-10 h-full inline-flex items-center justify-center hover:bg-[var(--bg-subtle)] cursor-pointer"
              >
                <Minus className="w-4 h-4" />
              </button>
            </div>

            <button
              type="button"
              disabled={!activeVariant.inStock}
              onClick={handleAddAndOpen}
              className="flex-1 min-w-[200px] h-11 inline-flex items-center justify-center gap-2 px-6 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] disabled:opacity-50 text-white text-sm font-medium transition-colors cursor-pointer whitespace-nowrap"
            >
              <ShoppingBag className="w-4 h-4" />
              <span>
                {activeVariant.inStock ? 'افزودن به سبد خرید' : 'فعلاً ناموجود است'}
              </span>
            </button>
          </div>
        </div>
      </div>

      {/* Product Specifications */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div className="p-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] space-y-3">
          <h2 className="text-base font-bold text-[var(--text-primary)]">
            {activeDataset.productsSection.specsLabel}
          </h2>
          <ul className="space-y-2">
            {product.keyIngredients.map((ing) => (
              <li
                key={ing}
                className="flex items-center gap-2 text-xs sm:text-sm text-[var(--text-secondary)]"
              >
                <Check className="w-4 h-4 text-[var(--accent-gold)] shrink-0" />
                <span>{ing}</span>
              </li>
            ))}
          </ul>
        </div>

        <div className="p-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] space-y-3">
          <h2 className="text-base font-bold text-[var(--text-primary)]">
            {activeDataset.productsSection.usageLabel}
          </h2>
          <p className="text-xs sm:text-sm leading-relaxed text-[var(--text-secondary)]">
            {product.howToUse}
          </p>
        </div>

        <div className="p-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] space-y-3">
          <h2 className="text-base font-bold text-[var(--text-primary)]">
            {activeDataset.productsSection.suitableLabel}
          </h2>
          <p className="text-xs sm:text-sm leading-relaxed text-[var(--text-secondary)]">
            {product.suitableFor}
          </p>
        </div>
      </div>
    </div>
  );
}
