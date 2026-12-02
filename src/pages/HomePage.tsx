import React, { useEffect, useMemo, useState } from 'react';
import {
  ArrowLeft,
  ChevronDown,
  ChevronLeft,
  ChevronRight,
  Clock,
  Cpu,
  MapPin,
  Phone,
  Plus,
  Search,
  ShieldCheck,
  Sparkles,
  Stethoscope,
  ThermometerSnowflake,
  Truck,
  Wrench,
} from 'lucide-react';
import { AnimatePresence, motion } from 'motion/react';
import { AnimatedCounter } from '../components/AnimatedCounter';
import { MediaFrame } from '../components/MediaFrame';
import { TechStories } from '../components/TechStories';
import { useSalon } from '../context/SalonContext';
import { PHARMACY_MODERN_STOREFRONT } from '../data/pharmacyDemoData';
import { formatPriceRange, formatToman, toPersianDigits } from '../utils/format';

export function HomePage() {
  const { demoMode } = useSalon();
  if (demoMode === 'digital') return <DigitalHomeLayout />;
  if (demoMode === 'pharmacy') return <PharmacyHomeLayout />;
  return <BeautyHomeLayout />;
}

/* ============================================================================
   DEMO 1 (PRIMARY): ARKA BEAUTY ATELIER — EDITORIAL SALON ARCHITECTURE
   ============================================================================ */
function BeautyHomeLayout() {
  const { navigate, openBooking, addToCart, activeDataset } = useSalon();
  const [openFaqId, setOpenFaqId] = useState<string>(activeDataset.faqs[0]?.id ?? '');

  useEffect(() => {
    setOpenFaqId(activeDataset.faqs[0]?.id ?? '');
  }, [activeDataset.faqs]);

  const primaryServices = activeDataset.services.slice(0, 3);
  const secondaryServices = activeDataset.services.slice(3);
  const featuredProducts = activeDataset.products.filter((p) => p.isFeatured).slice(0, 3);
  const featuredPortfolio = activeDataset.portfolio.slice(0, 3);
  const latestPosts = activeDataset.blog.slice(0, 3);

  return (
    <div className="space-y-24 sm:space-y-28 pb-10">
      {/* 1. Split Editorial Hero + Full-Width 4-Column Metrics Strip */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10">
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-stretch">
          <motion.div
            initial={{ opacity: 0, y: 14 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.4, ease: [0.16, 1, 0.3, 1] }}
            className="lg:col-span-5 flex flex-col justify-between py-2 lg:py-6"
          >
            <div className="space-y-6">
              <p className="text-xs font-medium text-[var(--accent-gold)] tracking-wide">
                {activeDataset.hero.kicker}
              </p>

              <h1
                className="font-bold text-[var(--text-primary)] leading-[1.22] text-balance"
                style={{ fontSize: 'clamp(2.1rem, 3.6vw, 3.35rem)' }}
              >
                {activeDataset.hero.title}
              </h1>

              <p className="text-base leading-[1.85] text-[var(--text-secondary)] max-w-xl">
                {activeDataset.hero.subtitle}
              </p>

              <div className="flex flex-wrap items-center gap-4 pt-2">
                <button
                  type="button"
                  onClick={() => openBooking()}
                  className="px-6 py-3.5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-sm font-medium transition-colors cursor-pointer whitespace-nowrap"
                >
                  {activeDataset.hero.primaryCta}
                </button>
                <button
                  type="button"
                  onClick={() => navigate('/services')}
                  className="inline-flex items-center gap-2 px-5 py-3.5 rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-surface)] hover:bg-[var(--bg-subtle)] text-sm font-medium text-[var(--text-primary)] transition-colors cursor-pointer whitespace-nowrap"
                >
                  <span>{activeDataset.hero.secondaryCta}</span>
                  <ArrowLeft className="w-4 h-4" />
                </button>
              </div>
            </div>

            <div className="mt-10 pt-6 border-t border-[var(--border-hairline)] flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-[var(--text-muted)]">
              {activeDataset.hero.trustItems.map((item, idx) => (
                <React.Fragment key={item}>
                  {idx > 0 && <span aria-hidden="true">·</span>}
                  <span>{item}</span>
                </React.Fragment>
              ))}
            </div>
          </motion.div>

          <motion.div
            initial={{ opacity: 0, scale: 0.99 }}
            animate={{ opacity: 1, scale: 1 }}
            transition={{ duration: 0.45, ease: [0.16, 1, 0.3, 1] }}
            className="lg:col-span-7"
          >
            <div className="relative h-full min-h-[300px] sm:min-h-[420px] lg:min-h-[520px] rounded-2xl overflow-hidden border border-[var(--border-hairline)]">
              <MediaFrame
                priority
                media={activeDataset.hero.media}
                className="w-full h-full lg:h-full"
              />
            </div>
          </motion.div>
        </div>

        {/* Full-Width 4-Column Metrics Strip */}
        <div className="mt-10 grid grid-cols-2 lg:grid-cols-4 border border-[var(--border-hairline)] rounded-2xl bg-[var(--bg-surface)] divide-y sm:divide-y-0 sm:divide-x sm:divide-x-reverse divide-[var(--border-hairline)]">
          {activeDataset.metrics.map((metric) => (
            <div key={metric.label} className="p-6 text-center sm:text-right">
              <p className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)]">
                <AnimatedCounter target={metric.value} suffix={metric.suffix} />
              </p>
              <p className="text-xs sm:text-sm text-[var(--text-secondary)] mt-1.5">
                {metric.label}
              </p>
            </div>
          ))}
        </div>
      </section>

      {/* 2. Core Services Asymmetric Bento + Editorial Tariff Index */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
          <div>
            <p className="text-xs font-medium text-[var(--accent-gold)] mb-2">
              {activeDataset.servicesSection.kicker}
            </p>
            <h2 className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)] text-balance">
              {activeDataset.servicesSection.title}
            </h2>
          </div>
          <button
            type="button"
            onClick={() => navigate('/services')}
            className="inline-flex items-center gap-1.5 text-sm font-medium text-[var(--accent-primary)] hover:underline cursor-pointer self-start sm:self-auto"
          >
            <span>{activeDataset.servicesSection.allLabel}</span>
            <ArrowLeft className="w-4 h-4" />
          </button>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
          {primaryServices.map((service, idx) => {
            const isHeroService = idx === 0;
            return (
              <article
                key={service.id}
                onClick={() => navigate(`/services/${service.slug}`)}
                className={`group rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] overflow-hidden transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[var(--shadow-soft)] cursor-pointer flex flex-col ${
                  isHeroService ? 'lg:col-span-6' : 'lg:col-span-3'
                }`}
              >
                <div className="aspect-[4/3] overflow-hidden">
                  <MediaFrame
                    media={service.media}
                    className="w-full h-full"
                    imgClassName="group-hover:scale-[1.03]"
                  />
                </div>
                <div className="p-6 flex-1 flex flex-col justify-between space-y-4">
                  <div>
                    <div className="flex items-center gap-2 text-xs text-[var(--text-muted)] mb-2">
                      <span>{service.number}</span>
                      <span aria-hidden="true">·</span>
                      <span>{service.category}</span>
                      <span aria-hidden="true">·</span>
                      <span className="tabular-nums">{service.durationLabel}</span>
                    </div>
                    <h3 className="text-lg font-bold text-[var(--text-primary)] group-hover:text-[var(--accent-primary)] transition-colors">
                      {service.title}
                    </h3>
                    <p className="text-sm text-[var(--text-secondary)] mt-2 leading-relaxed">
                      {service.shortDescription}
                    </p>
                  </div>

                  <div className="pt-4 border-t border-[var(--border-hairline)] flex items-center justify-between gap-3">
                    <span className="text-xs font-semibold text-[var(--text-primary)] tabular-nums">
                      از {formatToman(service.priceFrom)}
                    </span>
                    <span className="inline-flex items-center gap-1 text-xs font-medium text-[var(--accent-primary)]">
                      <span>جزئیات و رزرو</span>
                      <ArrowLeft className="w-3.5 h-3.5" />
                    </span>
                  </div>
                </div>
              </article>
            );
          })}
        </div>

        <div className="mt-8 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] divide-y divide-[var(--border-hairline)]">
          {secondaryServices.map((service) => (
            <div
              key={service.id}
              onClick={() => navigate(`/services/${service.slug}`)}
              className="p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
            >
              <div className="flex items-start gap-4">
                <span className="text-sm font-bold text-[var(--accent-gold)] tabular-nums pt-0.5">
                  {service.number}
                </span>
                <div>
                  <h3 className="text-base font-bold text-[var(--text-primary)]">
                    {service.title}
                  </h3>
                  <p className="text-sm text-[var(--text-secondary)] mt-1">
                    {service.shortDescription}
                  </p>
                </div>
              </div>

              <div className="flex items-center justify-between md:justify-end gap-6 shrink-0">
                <span className="text-xs text-[var(--text-muted)] tabular-nums">
                  {formatPriceRange(service.priceFrom, service.priceTo)}
                </span>
                <span className="inline-flex items-center gap-1 text-xs font-medium text-[var(--accent-primary)] whitespace-nowrap">
                  <span>مشاهده</span>
                  <ArrowLeft className="w-3.5 h-3.5" />
                </span>
              </div>
            </div>
          ))}
        </div>
      </section>

      {/* 3. Founder Philosophy Band */}
      <section className="bg-[var(--bg-subtle)] border-y border-[var(--border-hairline)] py-16 sm:py-24">
        <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
          <div className="lg:col-span-5">
            <div className="aspect-[3/4] max-w-md mx-auto rounded-2xl overflow-hidden border border-[var(--border-hairline)]">
              <MediaFrame
                media={activeDataset.philosophyBand.media}
                className="w-full h-full"
              />
            </div>
          </div>

          <div className="lg:col-span-7 space-y-8">
            <div className="space-y-4">
              <p className="text-xs font-medium text-[var(--accent-gold)]">
                {activeDataset.philosophyBand.kicker}
              </p>
              <h2 className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)] leading-snug text-balance">
                {activeDataset.philosophyBand.title}
              </h2>
              <p className="text-base leading-[1.85] text-[var(--text-secondary)]">
                {activeDataset.philosophyBand.description}
              </p>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
              {activeDataset.philosophyBand.pillars.map((item) => (
                <div
                  key={item.title}
                  className="p-5 rounded-xl bg-[var(--bg-surface)] border border-[var(--border-hairline)] space-y-2"
                >
                  <div className="flex items-center gap-2 text-sm font-bold text-[var(--text-primary)]">
                    <ShieldCheck className="w-4 h-4 text-[var(--accent-gold)] shrink-0" />
                    <span>{item.title}</span>
                  </div>
                  <p className="text-xs leading-relaxed text-[var(--text-secondary)]">
                    {item.desc}
                  </p>
                </div>
              ))}
            </div>

            <div>
              <button
                type="button"
                onClick={() => navigate('/about')}
                className="inline-flex items-center gap-2 text-sm font-medium text-[var(--accent-primary)] hover:underline cursor-pointer"
              >
                <span>{activeDataset.philosophyBand.linkLabel}</span>
                <ArrowLeft className="w-4 h-4" />
              </button>
            </div>
          </div>
        </div>
      </section>

      {/* 4. Portfolio Showcase + Client Testimonials */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        <div>
          <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
              <p className="text-xs font-medium text-[var(--accent-gold)] mb-2">
                {activeDataset.portfolioSection.kicker}
              </p>
              <h2 className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)] text-balance">
                {activeDataset.portfolioSection.title}
              </h2>
            </div>
            <button
              type="button"
              onClick={() => navigate('/portfolio')}
              className="inline-flex items-center gap-1.5 text-sm font-medium text-[var(--accent-primary)] hover:underline cursor-pointer self-start sm:self-auto"
            >
              <span>{activeDataset.portfolioSection.allLabel}</span>
              <ArrowLeft className="w-4 h-4" />
            </button>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            {featuredPortfolio.map((item) => (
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
                <div className="p-6 flex-1 flex flex-col justify-between space-y-4">
                  <div>
                    <div className="flex items-center gap-2 text-xs text-[var(--text-muted)] mb-2">
                      <span>{item.category}</span>
                      <span aria-hidden="true">·</span>
                      <span>{item.dateLabel}</span>
                    </div>
                    <h3 className="text-base font-bold text-[var(--text-primary)] group-hover:text-[var(--accent-primary)] transition-colors">
                      {item.title}
                    </h3>
                    <p className="text-xs text-[var(--text-secondary)] mt-2 leading-relaxed">
                      {item.summary}
                    </p>
                  </div>

                  <p className="pt-3 border-t border-[var(--border-hairline)] text-xs font-medium text-[var(--accent-gold)]">
                    {item.outcomeMetric}
                  </p>
                </div>
              </article>
            ))}
          </div>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          {activeDataset.testimonials.map((t) => (
            <blockquote
              key={t.id}
              className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-6 flex flex-col justify-between space-y-5"
            >
              <div className="space-y-3">
                <p className="text-xs text-[var(--accent-gold)] font-medium">
                  {t.serviceTitle}
                </p>
                <p className="text-sm leading-relaxed text-[var(--text-primary)]">
                  «{t.quote}»
                </p>
              </div>
              <div className="pt-4 border-t border-[var(--border-hairline)] space-y-1 text-xs">
                <p className="font-bold text-[var(--text-primary)]">{t.clientName}</p>
                <p className="text-[var(--text-muted)]">نتیجه: {t.outcomeNote}</p>
              </div>
            </blockquote>
          ))}
        </div>
      </section>

      {/* 5. Boutique Care Products */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
          <div>
            <p className="text-xs font-medium text-[var(--accent-gold)] mb-2">
              {activeDataset.productsSection.kicker}
            </p>
            <h2 className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)] text-balance">
              {activeDataset.productsSection.title}
            </h2>
          </div>
          <button
            type="button"
            onClick={() => navigate('/products')}
            className="inline-flex items-center gap-1.5 text-sm font-medium text-[var(--accent-primary)] hover:underline cursor-pointer self-start sm:self-auto"
          >
            <span>{activeDataset.productsSection.allLabel}</span>
            <ArrowLeft className="w-4 h-4" />
          </button>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          {featuredProducts.map((product) => (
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
                  className="cursor-pointer"
                >
                  <p className="text-xs text-[var(--text-muted)] mb-1.5">
                    {product.category} · {product.variants[0]?.label}
                  </p>
                  <h3 className="text-base font-bold text-[var(--text-primary)] group-hover:text-[var(--accent-primary)] transition-colors">
                    {product.title}
                  </h3>
                  <p className="text-xs text-[var(--text-secondary)] mt-2 leading-relaxed">
                    {product.shortDescription}
                  </p>
                </div>

                <div className="pt-4 border-t border-[var(--border-hairline)] flex items-center justify-between gap-3">
                  <span className="text-sm font-bold text-[var(--text-primary)] tabular-nums">
                    {formatToman(product.price)}
                  </span>
                  <button
                    type="button"
                    onClick={() => addToCart(product, product.variants[0]?.id, 1)}
                    className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[var(--bg-subtle)] hover:bg-[var(--accent-primary)] text-[var(--text-primary)] hover:text-white text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
                  >
                    <Plus className="w-3.5 h-3.5" />
                    <span>افزودن به سبد</span>
                  </button>
                </div>
              </div>
            </article>
          ))}
        </div>
      </section>

      {/* 6. Editorial Journal List + FAQ */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div className="lg:col-span-6 space-y-6">
          <div className="flex items-end justify-between gap-4">
            <div>
              <p className="text-xs font-medium text-[var(--accent-gold)] mb-1.5">
                {activeDataset.journalSection.kicker}
              </p>
              <h2 className="text-2xl font-bold text-[var(--text-primary)]">
                {activeDataset.journalSection.title}
              </h2>
            </div>
            <button
              type="button"
              onClick={() => navigate('/blog')}
              className="text-xs font-medium text-[var(--accent-primary)] hover:underline cursor-pointer whitespace-nowrap"
            >
              {activeDataset.journalSection.archiveLabel}
            </button>
          </div>

          <div className="divide-y divide-[var(--border-hairline)] rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)]">
            {latestPosts.map((post) => (
              <article
                key={post.id}
                onClick={() => navigate(`/blog/${post.slug}`)}
                className="p-5 hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer space-y-2"
              >
                <div className="flex items-center gap-2 text-xs text-[var(--text-muted)]">
                  <span>{post.category}</span>
                  <span aria-hidden="true">·</span>
                  <span>{post.publishedAt}</span>
                  <span aria-hidden="true">·</span>
                  <span className="tabular-nums">
                    {toPersianDigits(post.readTimeMinutes)} دقیقه مطالعه
                  </span>
                </div>
                <h3 className="text-base font-bold text-[var(--text-primary)]">
                  {post.title}
                </h3>
                <p className="text-xs text-[var(--text-secondary)] leading-relaxed">
                  {post.excerpt}
                </p>
              </article>
            ))}
          </div>
        </div>

        <div className="lg:col-span-6 space-y-6">
          <div>
            <p className="text-xs font-medium text-[var(--accent-gold)] mb-1.5">
              {activeDataset.faqSection.kicker}
            </p>
            <h2 className="text-2xl font-bold text-[var(--text-primary)]">
              {activeDataset.faqSection.title}
            </h2>
          </div>

          <div className="divide-y divide-[var(--border-hairline)] rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)]">
            {activeDataset.faqs.map((faq) => {
              const isOpen = openFaqId === faq.id;
              return (
                <div key={faq.id} className="p-5">
                  <button
                    type="button"
                    aria-expanded={isOpen}
                    onClick={() => setOpenFaqId(isOpen ? '' : faq.id)}
                    className="w-full flex items-center justify-between gap-4 text-right text-sm font-semibold text-[var(--text-primary)] cursor-pointer"
                  >
                    <span>{faq.question}</span>
                    <ChevronDown
                      className={`w-4 h-4 shrink-0 text-[var(--text-muted)] transition-transform duration-200 ${
                        isOpen ? 'rotate-180 text-[var(--accent-primary)]' : ''
                      }`}
                    />
                  </button>
                  {isOpen && (
                    <p className="mt-3 text-xs sm:text-sm leading-relaxed text-[var(--text-secondary)]">
                      {faq.answer}
                    </p>
                  )}
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* 7. Final Conversion CTA */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
        <div className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] p-8 sm:p-12 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
          <div className="space-y-3 max-w-2xl">
            <div className="inline-flex items-center gap-2 text-xs font-medium text-[var(--accent-gold)]">
              <Sparkles className="w-4 h-4" />
              <span>{activeDataset.ctaBanner.kicker}</span>
            </div>
            <h2 className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)] text-balance">
              {activeDataset.ctaBanner.title}
            </h2>
            <p className="text-sm leading-relaxed text-[var(--text-secondary)]">
              {activeDataset.ctaBanner.subtitle}
            </p>
          </div>

          <div className="flex flex-wrap items-center gap-3 shrink-0">
            <button
              type="button"
              onClick={() => openBooking()}
              className="px-6 py-3.5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-sm font-medium transition-colors cursor-pointer whitespace-nowrap"
            >
              {activeDataset.ctaBanner.primaryBtn}
            </button>
            <button
              type="button"
              onClick={() => navigate('/contact')}
              className="px-6 py-3.5 rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-surface)] hover:bg-[var(--bg-canvas)] text-sm font-medium text-[var(--text-primary)] transition-colors cursor-pointer whitespace-nowrap"
            >
              {activeDataset.ctaBanner.secondaryBtn}
            </button>
          </div>
        </div>
      </section>
    </div>
  );
}

/* ============================================================================
   DEMO 2: ARKA DIGITAL STOREFRONT — LIQUID GLASS + STORIES + DISTINCT LAYOUT
   ============================================================================ */
function DigitalHomeLayout() {
  const { navigate, openBooking, addToCart, activeDataset } = useSalon();
  const [selectedProductCat, setSelectedProductCat] = useState<string>('همه');
  const [openFaqId, setOpenFaqId] = useState<string>(activeDataset.faqs[0]?.id ?? '');

  useEffect(() => {
    setOpenFaqId(activeDataset.faqs[0]?.id ?? '');
    setSelectedProductCat('همه');
  }, [activeDataset.faqs]);

  const filteredProducts = useMemo(() => {
    if (selectedProductCat === 'همه') return activeDataset.products.slice(0, 5);
    return activeDataset.products.filter((p) => p.category === selectedProductCat);
  }, [activeDataset.products, selectedProductCat]);

  const flagshipProduct = filteredProducts[0];
  const shelfProducts = filteredProducts.slice(1, 5);

  const spotlightSetup = activeDataset.portfolio[0];
  const stackedSetups = activeDataset.portfolio.slice(1, 4);
  const labServices = activeDataset.services.slice(0, 4);
  const guidePosts = activeDataset.blog.slice(0, 3);

  return (
    <div className="space-y-20 sm:space-y-24 pb-12">
      {/* 1. Interactive Tech & Unboxing Stories Strip */}
      <TechStories stories={activeDataset.stories ?? []} onNavigate={navigate} />

      {/* 2. Centered Panoramic Showroom Hero + Side Express Guarantees Stack */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
        <motion.div
          initial={{ opacity: 0, y: 12 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.38, ease: [0.16, 1, 0.3, 1] }}
          className="text-center max-w-3xl mx-auto space-y-5 mb-10"
        >
          <p className="text-xs font-semibold text-[var(--accent-gold)] tracking-wide">
            {activeDataset.hero.kicker}
          </p>
          <h1
            className="font-bold text-[var(--text-primary)] leading-[1.24] text-balance"
            style={{ fontSize: 'clamp(2.05rem, 3.8vw, 3.4rem)' }}
          >
            {activeDataset.hero.title}
          </h1>
          <p className="text-sm sm:text-base leading-[1.85] text-[var(--text-secondary)]">
            {activeDataset.hero.subtitle}
          </p>

          <div className="flex flex-wrap items-center justify-center gap-3 pt-1">
            <button
              type="button"
              onClick={() => navigate('/products')}
              className="px-6 py-3.5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-sm font-medium transition-colors cursor-pointer whitespace-nowrap"
            >
              {activeDataset.hero.secondaryCta}
            </button>
            <button
              type="button"
              onClick={() => openBooking()}
              className="inline-flex items-center gap-2 px-5 py-3.5 rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-surface)] hover:bg-[var(--bg-subtle)] text-sm font-medium text-[var(--text-primary)] transition-colors cursor-pointer whitespace-nowrap"
            >
              <span>{activeDataset.hero.primaryCta}</span>
              <ArrowLeft className="w-4 h-4" />
            </button>
          </div>
        </motion.div>

        {/* Asymmetric 8/4 Split: Wide 16:9 Panoramic Showroom + Vertical Telemetry Highlights */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
          <div className="lg:col-span-8">
            <div className="relative h-full min-h-[280px] sm:min-h-[380px] lg:min-h-[430px] rounded-2xl overflow-hidden border border-[var(--border-hairline)] shadow-[var(--shadow-soft)]">
              <MediaFrame priority media={activeDataset.hero.media} className="w-full h-full" />
            </div>
          </div>

          <div className="lg:col-span-4 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] divide-y divide-[var(--border-hairline)] flex flex-col justify-between shadow-[var(--shadow-soft)]">
            {activeDataset.metrics.map((m) => (
              <div key={m.label} className="p-5 flex items-center justify-between gap-4">
                <span className="text-xs sm:text-sm font-medium text-[var(--text-secondary)]">
                  {m.label}
                </span>
                <span className="text-xl sm:text-2xl font-bold text-[var(--accent-primary)] tabular-nums shrink-0">
                  <AnimatedCounter target={m.value} suffix={m.suffix} />
                </span>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* 3. Storefront-First Interactive Product Showcase with Category Tabs */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div className="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
          <div>
            <p className="text-xs font-semibold text-[var(--accent-gold)] mb-2">
              {activeDataset.productsSection.kicker}
            </p>
            <h2 className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)] text-balance">
              {activeDataset.productsSection.title}
            </h2>
          </div>

          {/* Interactive Store Category Filter Controls */}
          <div className="flex items-center gap-1.5 p-1 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] overflow-x-auto max-w-full">
            {activeDataset.productsSection.categories.map((cat) => {
              const isAct = selectedProductCat === cat;
              return (
                <button
                  key={cat}
                  type="button"
                  onClick={() => setSelectedProductCat(cat)}
                  className={`px-3.5 py-2 rounded-lg text-xs font-medium whitespace-nowrap shrink-0 transition-colors cursor-pointer ${
                    isAct
                      ? 'bg-[var(--bg-surface)] text-[var(--accent-primary)] shadow-sm'
                      : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'
                  }`}
                >
                  {cat}
                </button>
              );
            })}
          </div>
        </div>

        {/* Asymmetric Store Grid: 1 Horizontal Flagship Hero Card + 2-Column Hardware Shelf */}
        {flagshipProduct && (
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <article className="lg:col-span-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] overflow-hidden flex flex-col justify-between hover:shadow-[var(--shadow-soft)] transition-all">
              <div
                onClick={() => navigate(`/products/${flagshipProduct.slug}`)}
                className="aspect-[16/10] overflow-hidden cursor-pointer"
              >
                <MediaFrame
                  media={flagshipProduct.media}
                  className="w-full h-full"
                  imgClassName="hover:scale-[1.03]"
                />
              </div>

              <div className="p-6 sm:p-7 space-y-4">
                <div
                  onClick={() => navigate(`/products/${flagshipProduct.slug}`)}
                  className="cursor-pointer space-y-2"
                >
                  <p className="text-xs text-[var(--accent-gold)] font-medium">
                    منتخب ویژه · {flagshipProduct.category}
                  </p>
                  <h3 className="text-xl font-bold text-[var(--text-primary)] hover:text-[var(--accent-primary)] transition-colors">
                    {flagshipProduct.title}
                  </h3>
                  <p className="text-sm text-[var(--text-secondary)] leading-relaxed">
                    {flagshipProduct.shortDescription}
                  </p>
                </div>

                <div className="pt-4 border-t border-[var(--border-hairline)] flex flex-wrap items-center justify-between gap-4">
                  <span className="text-lg font-bold text-[var(--text-primary)] tabular-nums">
                    {formatToman(flagshipProduct.price)}
                  </span>
                  <div className="flex items-center gap-2">
                    <button
                      type="button"
                      onClick={() => navigate(`/products/${flagshipProduct.slug}`)}
                      className="px-4 py-2.5 rounded-[var(--radius-control)] border border-[var(--border-hairline)] text-xs font-medium text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
                    >
                      مشخصات فنی
                    </button>
                    <button
                      type="button"
                      onClick={() => addToCart(flagshipProduct, flagshipProduct.variants[0]?.id, 1)}
                      className="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-xs font-medium transition-colors cursor-pointer"
                    >
                      <Plus className="w-3.5 h-3.5" />
                      <span>افزودن به سبد</span>
                    </button>
                  </div>
                </div>
              </div>
            </article>

            <div className="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
              {shelfProducts.map((product) => (
                <article
                  key={product.id}
                  className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] overflow-hidden flex flex-col justify-between hover:-translate-y-0.5 hover:shadow-[var(--shadow-soft)] transition-all"
                >
                  <div
                    onClick={() => navigate(`/products/${product.slug}`)}
                    className="aspect-[4/3] overflow-hidden cursor-pointer"
                  >
                    <MediaFrame
                      media={product.media}
                      className="w-full h-full"
                      imgClassName="hover:scale-[1.03]"
                    />
                  </div>
                  <div className="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3">
                    <div
                      onClick={() => navigate(`/products/${product.slug}`)}
                      className="cursor-pointer"
                    >
                      <p className="text-[11px] text-[var(--text-muted)] mb-1">
                        {product.category}
                      </p>
                      <h3 className="text-sm font-bold text-[var(--text-primary)] line-clamp-2 hover:text-[var(--accent-primary)] transition-colors">
                        {product.title}
                      </h3>
                    </div>

                    <div className="pt-3 border-t border-[var(--border-hairline)] flex items-center justify-between gap-2">
                      <span className="text-xs sm:text-sm font-bold text-[var(--text-primary)] tabular-nums">
                        {formatToman(product.price)}
                      </span>
                      <button
                        type="button"
                        onClick={() => addToCart(product, product.variants[0]?.id, 1)}
                        className="w-9 h-9 rounded-lg bg-[var(--bg-subtle)] hover:bg-[var(--accent-primary)] text-[var(--text-primary)] hover:text-white inline-flex items-center justify-center transition-colors cursor-pointer shrink-0"
                        aria-label={`افزودن ${product.title} به سبد خرید`}
                        title="افزودن به سبد خرید"
                      >
                        <Plus className="w-4 h-4" />
                      </button>
                    </div>
                  </div>
                </article>
              ))}
            </div>
          </div>
        )}

        <div className="flex justify-end">
          <button
            type="button"
            onClick={() => navigate('/products')}
            className="inline-flex items-center gap-1.5 text-sm font-medium text-[var(--accent-primary)] hover:underline cursor-pointer"
          >
            <span>{activeDataset.productsSection.allLabel}</span>
            <ArrowLeft className="w-4 h-4" />
          </button>
        </div>
      </section>

      {/* 4. Engineering Lab Matrix (2-Col Split: Standards + Compact 2x2 Lab Services) */}
      <section className="bg-[var(--bg-subtle)] border-y border-[var(--border-hairline)] py-16 sm:py-20">
        <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
          {/* Standards & Lab Guarantees */}
          <div className="lg:col-span-5 space-y-6">
            <div>
              <p className="text-xs font-semibold text-[var(--accent-gold)] mb-2">
                {activeDataset.philosophyBand.kicker}
              </p>
              <h2 className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)] leading-snug text-balance">
                {activeDataset.philosophyBand.title}
              </h2>
              <p className="text-sm leading-[1.85] text-[var(--text-secondary)] mt-3">
                {activeDataset.philosophyBand.description}
              </p>
            </div>

            <div className="divide-y divide-[var(--border-hairline)] rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)]">
              {activeDataset.philosophyBand.pillars.map((pillar) => (
                <div key={pillar.title} className="p-4 sm:p-5 flex items-start gap-3">
                  <ShieldCheck className="w-4 h-4 text-[var(--accent-primary)] shrink-0 mt-1" />
                  <div>
                    <h3 className="text-sm font-bold text-[var(--text-primary)]">
                      {pillar.title}
                    </h3>
                    <p className="text-xs text-[var(--text-secondary)] mt-1 leading-relaxed">
                      {pillar.desc}
                    </p>
                  </div>
                </div>
              ))}
            </div>
          </div>

          {/* 2x2 Compact Engineering Lab Services Grid */}
          <div className="lg:col-span-7 space-y-6">
            <div className="flex items-end justify-between gap-4">
              <div>
                <p className="text-xs font-semibold text-[var(--accent-gold)] mb-1">
                  {activeDataset.servicesSection.kicker}
                </p>
                <h2 className="text-xl sm:text-2xl font-bold text-[var(--text-primary)]">
                  {activeDataset.servicesSection.title}
                </h2>
              </div>
              <button
                type="button"
                onClick={() => navigate('/services')}
                className="inline-flex items-center gap-1 text-xs sm:text-sm font-medium text-[var(--accent-primary)] hover:underline cursor-pointer whitespace-nowrap"
              >
                <span>{activeDataset.servicesSection.allLabel}</span>
                <ArrowLeft className="w-4 h-4" />
              </button>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-5">
              {labServices.map((srv) => (
                <article
                  key={srv.id}
                  onClick={() => navigate(`/services/${srv.slug}`)}
                  className="group rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-5 sm:p-6 flex flex-col justify-between space-y-4 hover:-translate-y-0.5 hover:shadow-[var(--shadow-soft)] transition-all cursor-pointer"
                >
                  <div className="space-y-3">
                    <div className="flex items-center justify-between text-xs text-[var(--text-muted)]">
                      <span className="inline-flex items-center gap-1.5 text-[var(--accent-primary)] font-semibold">
                        <Wrench className="w-3.5 h-3.5" />
                        <span>{srv.category}</span>
                      </span>
                      <span className="tabular-nums">{srv.durationLabel}</span>
                    </div>
                    <h3 className="text-base font-bold text-[var(--text-primary)] group-hover:text-[var(--accent-primary)] transition-colors">
                      {srv.title}
                    </h3>
                    <p className="text-xs text-[var(--text-secondary)] leading-relaxed">
                      {srv.shortDescription}
                    </p>
                  </div>

                  <div className="pt-3 border-t border-[var(--border-hairline)] flex items-center justify-between text-xs">
                    <span className="font-bold text-[var(--text-primary)] tabular-nums">
                      از {formatToman(srv.priceFrom)}
                    </span>
                    <span className="text-[var(--accent-primary)] font-medium inline-flex items-center gap-1">
                      <span>جزئیات</span>
                      <ArrowLeft className="w-3.5 h-3.5" />
                    </span>
                  </div>
                </article>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* 5. Case Study Spotlight + Compact Benchmark Stack (Distinct from Beauty 3-Col Grid) */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
          <div>
            <p className="text-xs font-semibold text-[var(--accent-gold)] mb-2">
              {activeDataset.portfolioSection.kicker}
            </p>
            <h2 className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)] text-balance">
              {activeDataset.portfolioSection.title}
            </h2>
          </div>
          <button
            type="button"
            onClick={() => navigate('/portfolio')}
            className="inline-flex items-center gap-1.5 text-sm font-medium text-[var(--accent-primary)] hover:underline cursor-pointer self-start sm:self-auto"
          >
            <span>{activeDataset.portfolioSection.allLabel}</span>
            <ArrowLeft className="w-4 h-4" />
          </button>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
          {spotlightSetup && (
            <article
              onClick={() => navigate(`/portfolio/${spotlightSetup.slug}`)}
              className="lg:col-span-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] overflow-hidden flex flex-col justify-between cursor-pointer hover:shadow-[var(--shadow-soft)] transition-all"
            >
              <div className="aspect-[16/10] overflow-hidden">
                <MediaFrame
                  media={spotlightSetup.media}
                  className="w-full h-full"
                  imgClassName="hover:scale-[1.03]"
                />
              </div>
              <div className="p-6 space-y-3">
                <p className="text-xs text-[var(--text-muted)]">
                  {spotlightSetup.category} · {spotlightSetup.artistName}
                </p>
                <h3 className="text-lg font-bold text-[var(--text-primary)]">
                  {spotlightSetup.title}
                </h3>
                <p className="text-sm text-[var(--text-secondary)] leading-relaxed">
                  {spotlightSetup.summary}
                </p>
                <p className="pt-3 border-t border-[var(--border-hairline)] text-xs font-semibold text-[var(--accent-primary)]">
                  دستاورد بنچمارک: {spotlightSetup.outcomeMetric}
                </p>
              </div>
            </article>
          )}

          <div className="lg:col-span-6 flex flex-col justify-between gap-4">
            {stackedSetups.map((item) => (
              <article
                key={item.id}
                onClick={() => navigate(`/portfolio/${item.slug}`)}
                className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-4 sm:p-5 flex items-center gap-4 hover:shadow-[var(--shadow-soft)] transition-all cursor-pointer"
              >
                <div className="w-24 h-24 sm:w-28 sm:h-24 rounded-xl overflow-hidden shrink-0">
                  <MediaFrame media={item.media} className="w-full h-full" />
                </div>
                <div className="min-w-0 flex-1 space-y-1.5">
                  <p className="text-[11px] text-[var(--text-muted)]">
                    {item.category} · {item.dateLabel}
                  </p>
                  <h3 className="text-sm sm:text-base font-bold text-[var(--text-primary)] line-clamp-1">
                    {item.title}
                  </h3>
                  <p className="text-xs text-[var(--accent-primary)] font-medium line-clamp-1">
                    {item.outcomeMetric}
                  </p>
                </div>
              </article>
            ))}

            {activeDataset.testimonials[0] && (
              <blockquote className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] p-5 space-y-2">
                <p className="text-xs sm:text-sm text-[var(--text-primary)] leading-relaxed">
                  «{activeDataset.testimonials[0].quote}»
                </p>
                <p className="text-xs text-[var(--text-muted)]">
                  {activeDataset.testimonials[0].clientName} —{' '}
                  {activeDataset.testimonials[0].outcomeNote}
                </p>
              </blockquote>
            )}
          </div>
        </div>
      </section>

      {/* 6. Photo-Backed 3-Column Tech Buying Guides (Unlike Beauty Text-Only List) */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div className="flex items-end justify-between gap-4">
          <div>
            <p className="text-xs font-semibold text-[var(--accent-gold)] mb-1.5">
              {activeDataset.journalSection.kicker}
            </p>
            <h2 className="text-2xl sm:text-3xl font-bold text-[var(--text-primary)]">
              {activeDataset.journalSection.title}
            </h2>
          </div>
          <button
            type="button"
            onClick={() => navigate('/blog')}
            className="inline-flex items-center gap-1.5 text-sm font-medium text-[var(--accent-primary)] hover:underline cursor-pointer whitespace-nowrap"
          >
            <span>{activeDataset.journalSection.archiveLabel}</span>
            <ArrowLeft className="w-4 h-4" />
          </button>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          {guidePosts.map((post) => (
            <article
              key={post.id}
              onClick={() => navigate(`/blog/${post.slug}`)}
              className="group rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] overflow-hidden hover:-translate-y-0.5 hover:shadow-[var(--shadow-soft)] transition-all cursor-pointer flex flex-col"
            >
              <div className="aspect-[16/10] overflow-hidden">
                <MediaFrame
                  media={post.media}
                  className="w-full h-full"
                  imgClassName="group-hover:scale-[1.03]"
                />
              </div>
              <div className="p-5 flex-1 flex flex-col justify-between space-y-3">
                <div>
                  <p className="text-xs text-[var(--text-muted)] mb-2">
                    {post.category} · {toPersianDigits(post.readTimeMinutes)} دقیقه مطالعه
                  </p>
                  <h3 className="text-base font-bold text-[var(--text-primary)] group-hover:text-[var(--accent-primary)] transition-colors">
                    {post.title}
                  </h3>
                  <p className="text-xs text-[var(--text-secondary)] mt-2 leading-relaxed">
                    {post.excerpt}
                  </p>
                </div>
                <span className="text-xs font-medium text-[var(--accent-primary)] inline-flex items-center gap-1 pt-2">
                  <span>مطالعه بررسی فنی</span>
                  <ArrowLeft className="w-3.5 h-3.5" />
                </span>
              </div>
            </article>
          ))}
        </div>
      </section>

      {/* 7. Asymmetric 7/5 FAQ Accordion + Showroom Engineering Advisory Box */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div className="lg:col-span-7 space-y-5">
          <div>
            <p className="text-xs font-semibold text-[var(--accent-gold)] mb-1">
              {activeDataset.faqSection.kicker}
            </p>
            <h2 className="text-2xl font-bold text-[var(--text-primary)]">
              {activeDataset.faqSection.title}
            </h2>
          </div>

          <div className="divide-y divide-[var(--border-hairline)] rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)]">
            {activeDataset.faqs.map((faq) => {
              const isOpen = openFaqId === faq.id;
              return (
                <div key={faq.id} className="p-5">
                  <button
                    type="button"
                    aria-expanded={isOpen}
                    onClick={() => setOpenFaqId(isOpen ? '' : faq.id)}
                    className="w-full flex items-center justify-between gap-4 text-right text-sm font-semibold text-[var(--text-primary)] cursor-pointer"
                  >
                    <span>{faq.question}</span>
                    <ChevronDown
                      className={`w-4 h-4 shrink-0 text-[var(--text-muted)] transition-transform duration-200 ${
                        isOpen ? 'rotate-180 text-[var(--accent-primary)]' : ''
                      }`}
                    />
                  </button>
                  {isOpen && (
                    <p className="mt-3 text-xs sm:text-sm leading-relaxed text-[var(--text-secondary)]">
                      {faq.answer}
                    </p>
                  )}
                </div>
              );
            })}
          </div>
        </div>

        <aside className="lg:col-span-5 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-6 sm:p-8 space-y-5 shadow-[var(--shadow-soft)]">
          <div className="inline-flex items-center gap-2 text-xs font-semibold text-[var(--accent-primary)]">
            <Cpu className="w-4 h-4" />
            <span>{activeDataset.ctaBanner.kicker}</span>
          </div>
          <h2 className="text-xl sm:text-2xl font-bold text-[var(--text-primary)] text-balance">
            {activeDataset.ctaBanner.title}
          </h2>
          <p className="text-xs sm:text-sm leading-relaxed text-[var(--text-secondary)]">
            {activeDataset.ctaBanner.subtitle}
          </p>

          <div className="pt-4 border-t border-[var(--border-hairline)] space-y-2.5 text-xs text-[var(--text-secondary)]">
            <p className="flex items-start gap-2">
              <MapPin className="w-4 h-4 text-[var(--accent-primary)] shrink-0 mt-0.5" />
              <span>{activeDataset.info.address}</span>
            </p>
            <p className="flex items-center gap-2">
              <Phone className="w-4 h-4 text-[var(--accent-primary)] shrink-0" />
              <span className="tabular-nums" dir="ltr">
                {activeDataset.info.phoneDisplay}
              </span>
            </p>
          </div>

          <div className="flex flex-col sm:flex-row gap-3 pt-2">
            <button
              type="button"
              onClick={() => openBooking()}
              className="flex-1 py-3 px-4 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-xs sm:text-sm font-medium transition-colors cursor-pointer whitespace-nowrap"
            >
              {activeDataset.ctaBanner.primaryBtn}
            </button>
            <button
              type="button"
              onClick={() => navigate('/contact')}
              className="py-3 px-4 rounded-[var(--radius-control)] border border-[var(--border-hairline)] hover:bg-[var(--bg-subtle)] text-xs sm:text-sm font-medium text-[var(--text-primary)] transition-colors cursor-pointer whitespace-nowrap"
            >
              تماس با شووروم
            </button>
          </div>
        </aside>
      </section>
    </div>
  );
}

/* ============================================================================
   DEMO 3: ARKA CLINICAL PHARMACY — MODERN E-COMMERCE PHARMACY ARCHITECTURE
   ============================================================================ */
function PharmacyHomeLayout() {
  const { navigate, openBooking, addToCart, activeDataset, setSearchQuery } = useSalon();
  const [openFaqId, setOpenFaqId] = useState<string>(activeDataset.faqs[0]?.id ?? '');
  const [rxTerm, setRxTerm] = useState('');
  const [slideIndex, setSlideIndex] = useState(0);
  const [isSliderPaused, setIsSliderPaused] = useState(false);
  const [aboutExpanded, setAboutExpanded] = useState(false);
  const [secondsLeft, setSecondsLeft] = useState(5 * 3600 + 42 * 60 + 19);

  const slides = PHARMACY_MODERN_STOREFRONT.heroSlides;
  const activeSlide = slides[slideIndex % slides.length] ?? slides[0];

  useEffect(() => {
    setOpenFaqId(activeDataset.faqs[0]?.id ?? '');
  }, [activeDataset.faqs]);

  // Smooth hero carousel auto-advance
  useEffect(() => {
    if (isSliderPaused || slides.length <= 1) return;
    const timer = window.setInterval(() => {
      setSlideIndex((prev) => (prev + 1) % slides.length);
    }, 6000);
    return () => window.clearInterval(timer);
  }, [isSliderPaused, slides.length]);

  // Live flash-deals countdown timer
  useEffect(() => {
    const timer = window.setInterval(() => {
      setSecondsLeft((prev) => (prev > 1 ? prev - 1 : 6 * 3600));
    }, 1000);
    return () => window.clearInterval(timer);
  }, []);

  const hoursLeft = Math.floor(secondsLeft / 3600);
  const minsLeft = Math.floor((secondsLeft % 3600) / 60);
  const secsLeft = secondsLeft % 60;
  const pad2 = (n: number) => toPersianDigits(String(n).padStart(2, '0'));

  const flashDeals = activeDataset.products.slice(0, 4);
  const dermocosmeticShelf = useMemo(
    () =>
      activeDataset.products.filter(
        (p) => p.category === 'مراقبت پوست و ضدآفتاب' || p.category === 'سرم و درمان تخصصی'
      ),
    [activeDataset.products]
  );
  const wellnessShelf = useMemo(
    () =>
      activeDataset.products.filter(
        (p) => p.category === 'ویتامین و مکمل' || p.category === 'تجهیزات پزشکی خانگی'
      ),
    [activeDataset.products]
  );

  const clinicalServices = activeDataset.services.slice(0, 3);
  const journalPosts = activeDataset.blog.slice(0, 3);

  const handleQuickSearch = (e: React.FormEvent) => {
    e.preventDefault();
    const cleaned = rxTerm.trim();
    if (!cleaned) {
      navigate('/search');
      return;
    }
    setSearchQuery(cleaned);
    navigate('/search');
  };

  const handleQuickCategoryClick = (item: { category?: string; route?: string }) => {
    if (item.route) {
      navigate(item.route);
      return;
    }
    if (item.category) {
      setSearchQuery(item.category);
      navigate('/products');
    }
  };

  return (
    <div className="space-y-12 sm:space-y-16 pb-10">
      {/* 1. Slim Pharmacy Announcement Ribbon + Clean E-Commerce Search & Quick Departments */}
      <section className="space-y-4">
        <div className="bg-[var(--accent-primary)] text-white text-[11px] sm:text-xs">
          <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <p className="font-medium truncate">{PHARMACY_MODERN_STOREFRONT.announcement}</p>
            <button
              type="button"
              onClick={() => openBooking()}
              className="underline-offset-4 hover:underline font-semibold whitespace-nowrap shrink-0 cursor-pointer"
            >
              گفتگو با دکتر داروساز ←
            </button>
          </div>
        </div>

        <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
          {/* Storefront Command Search + Category Strip */}
          <div className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-3.5 sm:p-4 shadow-[var(--shadow-soft)] flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
            <form onSubmit={handleQuickSearch} className="flex-1 flex items-center gap-2">
              <div className="relative flex-1">
                <Search className="w-4 h-4 text-[var(--text-muted)] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input
                  id="pharmacy-store-search"
                  type="search"
                  value={rxTerm}
                  onChange={(e) => setRxTerm(e.target.value)}
                  placeholder="جستجوی دارو، سرم نیاسینامید، ضدآفتاب مینرال، امگا ۳ یا فشارسنج..."
                  className="w-full pr-10 pl-4 py-2.5 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] text-xs sm:text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none focus:border-[var(--accent-primary)]"
                />
              </div>
              <button
                type="submit"
                className="px-4 sm:px-5 py-2.5 rounded-xl bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-xs sm:text-sm font-medium transition-colors cursor-pointer whitespace-nowrap shrink-0"
              >
                جستجو
              </button>
            </form>

            <div className="flex items-center gap-2 overflow-x-auto no-scrollbar pt-1 lg:pt-0">
              {PHARMACY_MODERN_STOREFRONT.quickCategories.slice(0, 4).map((cat) => (
                <button
                  key={cat.label}
                  type="button"
                  onClick={() => handleQuickCategoryClick(cat)}
                  className="px-3 py-2 rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] hover:border-[var(--accent-primary)] hover:text-[var(--accent-primary)] text-xs font-medium text-[var(--text-secondary)] transition-colors whitespace-nowrap shrink-0 cursor-pointer"
                >
                  {cat.short}
                </button>
              ))}
              <button
                type="button"
                onClick={() => openBooking()}
                className="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-[var(--accent-soft)] text-[var(--accent-primary)] text-xs font-semibold whitespace-nowrap shrink-0 cursor-pointer"
              >
                <Stethoscope className="w-3.5 h-3.5" />
                <span>مشاوره رایگان</span>
              </button>
            </div>
          </div>

          {/* Wide Modern Hero Campaign Slider (Matches Reference Top Banner, Elevated Style) */}
          <div
            onMouseEnter={() => setIsSliderPaused(true)}
            onMouseLeave={() => setIsSliderPaused(false)}
            className={`relative rounded-2xl border border-[var(--border-hairline)] bg-gradient-to-l ${activeSlide.surfaceTint} overflow-hidden shadow-[var(--shadow-soft)]`}
          >
            <AnimatePresence mode="wait">
              <motion.div
                key={activeSlide.id}
                initial={{ opacity: 0.35 }}
                animate={{ opacity: 1 }}
                exit={{ opacity: 0.35 }}
                transition={{ duration: 0.25 }}
                className="grid grid-cols-1 lg:grid-cols-12 items-stretch min-h-[300px] sm:min-h-[360px]"
              >
                <div className="lg:col-span-6 p-6 sm:p-10 lg:p-12 flex flex-col justify-center space-y-4">
                  <div className="flex flex-wrap items-center gap-2 text-xs">
                    <span className="font-semibold text-[var(--accent-primary)]">
                      {activeSlide.kicker}
                    </span>
                    <span aria-hidden="true" className="text-[var(--text-muted)]">·</span>
                    <span className="font-medium text-[var(--accent-gold)]">
                      {activeSlide.discountNote}
                    </span>
                  </div>

                  <h1
                    className="font-bold text-[var(--text-primary)] leading-[1.24] text-balance"
                    style={{ fontSize: 'clamp(1.55rem, 2.9vw, 2.55rem)' }}
                  >
                    {activeSlide.title}
                  </h1>

                  <p className="text-xs sm:text-sm leading-[1.85] text-[var(--text-secondary)] max-w-xl">
                    {activeSlide.subtitle}
                  </p>

                  <div className="flex flex-wrap items-center gap-3 pt-1">
                    <button
                      type="button"
                      onClick={() =>
                        activeSlide.openBooking
                          ? openBooking()
                          : navigate(activeSlide.targetPath)
                      }
                      className="inline-flex items-center gap-2 px-5 py-3 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-xs sm:text-sm font-medium transition-colors cursor-pointer whitespace-nowrap"
                    >
                      <span>{activeSlide.ctaLabel}</span>
                      <ArrowLeft className="w-4 h-4" />
                    </button>
                    <button
                      type="button"
                      onClick={() => navigate('/products')}
                      className="px-4 py-3 rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-surface)]/90 hover:bg-[var(--bg-surface)] text-xs sm:text-sm font-medium text-[var(--text-primary)] transition-colors cursor-pointer whitespace-nowrap"
                    >
                      فروشگاه داروخانه
                    </button>
                  </div>
                </div>

                <div className="lg:col-span-6 relative min-h-[220px] sm:min-h-[300px] lg:min-h-full p-4 sm:p-6 flex items-center justify-center">
                  <div className="w-full h-full max-h-[340px] rounded-2xl overflow-hidden border border-[var(--border-hairline)] shadow-sm">
                    <MediaFrame
                      media={{ src: activeSlide.image, alt: activeSlide.imageAlt }}
                      priority
                      className="w-full h-full"
                    />
                  </div>
                </div>
              </motion.div>
            </AnimatePresence>

            {/* Slider Controls */}
            <div className="px-6 sm:px-10 pb-4 flex items-center justify-between gap-4">
              <div className="flex items-center gap-2">
                {slides.map((s, idx) => (
                  <button
                    key={s.id}
                    type="button"
                    aria-label={`اسلاید ${toPersianDigits(idx + 1)}`}
                    onClick={() => setSlideIndex(idx)}
                    className={`h-2 rounded-full transition-all cursor-pointer ${
                      idx === slideIndex
                        ? 'w-7 bg-[var(--accent-primary)]'
                        : 'w-2 bg-[var(--border-hairline)] hover:bg-[var(--text-muted)]'
                    }`}
                  />
                ))}
              </div>
              <div className="flex items-center gap-1.5">
                <button
                  type="button"
                  aria-label="اسلاید قبلی"
                  onClick={() => setSlideIndex((prev) => (prev - 1 + slides.length) % slides.length)}
                  className="w-8 h-8 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] hover:bg-[var(--bg-subtle)] text-[var(--text-primary)] inline-flex items-center justify-center transition-colors cursor-pointer"
                >
                  <ChevronRight className="w-4 h-4" />
                </button>
                <button
                  type="button"
                  aria-label="اسلاید بعدی"
                  onClick={() => setSlideIndex((prev) => (prev + 1) % slides.length)}
                  className="w-8 h-8 rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-surface)] hover:bg-[var(--bg-subtle)] text-[var(--text-primary)] inline-flex items-center justify-center transition-colors cursor-pointer"
                >
                  <ChevronLeft className="w-4 h-4" />
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* 2. Full-Bleed Circular Stories & Category Highlights Strip (Matches Row Below Hero) */}
      {activeDataset.stories && activeDataset.stories.length > 0 && (
        <TechStories
          stories={activeDataset.stories}
          onNavigate={navigate}
          title="استوری‌های تخصصی داروساز و منتخب‌های روز"
          accentVariant="pharmacy"
        />
      )}

      {/* 3. Modernized Clinical Ruby Flash Deals ("به وقت تخفیف داروخانه") with Live Countdown */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
        <div className="rounded-2xl bg-gradient-to-l from-[#e11d48] to-[#be123c] dark:from-[#9f1239] dark:to-[#881337] p-5 sm:p-6 shadow-[var(--shadow-soft)]">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
            {/* Deals Header & Countdown Column */}
            <div className="lg:col-span-3 text-white flex flex-col justify-between gap-5 py-2 px-1">
              <div className="space-y-2.5">
                <div className="inline-flex items-center gap-1.5 text-xs font-medium text-rose-100">
                  <Clock className="w-4 h-4" />
                  <span>پیشنهاد محدود داروخانه آرکا</span>
                </div>
                <h2 className="text-2xl sm:text-3xl font-bold leading-snug text-balance">
                  به وقت تخفیف داروخانه
                </h2>
                <p className="text-xs leading-relaxed text-rose-100/90">
                  تامین مستقیم با تاریخ انقضای بلندمدت و تاییدیه اصالت TTAC
                </p>
              </div>

              {/* Tabular Countdown Boxes */}
              <div className="space-y-4">
                <div dir="ltr" className="flex items-center justify-end gap-2 tabular-nums">
                  <div className="w-12 h-12 rounded-xl bg-white/15 backdrop-blur-sm border border-white/20 flex flex-col items-center justify-center">
                    <span className="text-base font-bold leading-none">{pad2(hoursLeft)}</span>
                    <span className="text-[10px] text-rose-100 mt-1">ساعت</span>
                  </div>
                  <span className="text-lg font-bold text-white/80">:</span>
                  <div className="w-12 h-12 rounded-xl bg-white/15 backdrop-blur-sm border border-white/20 flex flex-col items-center justify-center">
                    <span className="text-base font-bold leading-none">{pad2(minsLeft)}</span>
                    <span className="text-[10px] text-rose-100 mt-1">دقیقه</span>
                  </div>
                  <span className="text-lg font-bold text-white/80">:</span>
                  <div className="w-12 h-12 rounded-xl bg-white/15 backdrop-blur-sm border border-white/20 flex flex-col items-center justify-center">
                    <span className="text-base font-bold leading-none">{pad2(secsLeft)}</span>
                    <span className="text-[10px] text-rose-100 mt-1">ثانیه</span>
                  </div>
                </div>

                <button
                  type="button"
                  onClick={() => navigate('/products')}
                  className="w-full py-2.5 px-4 rounded-xl bg-white text-[#be123c] hover:bg-rose-50 text-xs sm:text-sm font-bold inline-flex items-center justify-center gap-1.5 transition-colors cursor-pointer"
                >
                  <span>مشاهده همه تخفیف‌ها</span>
                  <ArrowLeft className="w-4 h-4" />
                </button>
              </div>
            </div>

            {/* 4 Flash-Deal Product Cards */}
            <div className="lg:col-span-9 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5">
              {flashDeals.map((product) => (
                <article
                  key={product.id}
                  className="group rounded-2xl bg-[var(--bg-surface)] border border-white/20 overflow-hidden flex flex-col justify-between transition-transform duration-200 hover:-translate-y-0.5"
                >
                  <div
                    onClick={() => navigate(`/products/${product.slug}`)}
                    className="aspect-[4/3] overflow-hidden cursor-pointer bg-[var(--bg-subtle)]"
                  >
                    <MediaFrame
                      media={product.media}
                      className="w-full h-full"
                      imgClassName="group-hover:scale-[1.04]"
                    />
                  </div>

                  <div className="p-3.5 flex-1 flex flex-col justify-between gap-3">
                    <div
                      onClick={() => navigate(`/products/${product.slug}`)}
                      className="cursor-pointer space-y-1"
                    >
                      <div className="flex items-center justify-between gap-2 text-[11px]">
                        <span className="text-[var(--text-muted)] truncate">{product.category}</span>
                        {product.discountPercent && (
                          <span className="font-bold text-[#e11d48] dark:text-[#fb7185] shrink-0 tabular-nums">
                            {toPersianDigits(product.discountPercent)}٪ تخفیف
                          </span>
                        )}
                      </div>
                      <h3 className="text-xs sm:text-sm font-bold text-[var(--text-primary)] line-clamp-2 group-hover:text-[var(--accent-primary)] transition-colors">
                        {product.title}
                      </h3>
                    </div>

                    <div className="pt-2.5 border-t border-[var(--border-hairline)] flex items-end justify-between gap-2">
                      <div>
                        {product.originalPrice && (
                          <p className="text-[11px] text-[var(--text-muted)] line-through tabular-nums">
                            {formatToman(product.originalPrice)}
                          </p>
                        )}
                        <p className="text-xs sm:text-sm font-bold text-[var(--text-primary)] tabular-nums">
                          {formatToman(product.price)}
                        </p>
                      </div>
                      <button
                        type="button"
                        onClick={() => addToCart(product, product.variants[0]?.id, 1)}
                        aria-label={`افزودن ${product.title} به سبد خرید`}
                        className="w-8 h-8 rounded-lg bg-[var(--accent-soft)] hover:bg-[var(--accent-primary)] text-[var(--accent-primary)] hover:text-white inline-flex items-center justify-center transition-colors cursor-pointer shrink-0"
                      >
                        <Plus className="w-4 h-4" />
                      </button>
                    </div>
                  </div>
                </article>
              ))}
            </div>
          </div>
        </div>
      </section>

      {/* 4. 4-Column Curated Collection Promo Cards + Slim Botanical Bundle Banner */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          {PHARMACY_MODERN_STOREFRONT.promoCards.map((card) => (
            <button
              key={card.id}
              type="button"
              onClick={() => {
                setSearchQuery(card.category);
                navigate('/products');
              }}
              className="group relative rounded-2xl overflow-hidden border border-[var(--border-hairline)] aspect-[16/11] text-right cursor-pointer shadow-sm"
            >
              <img
                src={card.image}
                alt={card.title}
                referrerPolicy="no-referrer"
                className="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.04]"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent" />
              <div className="absolute inset-x-0 bottom-0 p-4 text-white space-y-1">
                <p className="text-[11px] font-medium text-emerald-300">{card.tag}</p>
                <h3 className="text-sm sm:text-base font-bold leading-snug">{card.title}</h3>
                <p className="text-[11px] text-white/80 line-clamp-1">{card.subtitle}</p>
              </div>
            </button>
          ))}
        </div>

        {/* Modernized Quick-Pick Savings Bar (Refined Version of Screenshot Yellow Bar) */}
        <div className="rounded-2xl border border-[#d97706]/25 bg-[#fef9ec] dark:bg-[#1f1a10] p-4 sm:px-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div className="space-y-0.5">
            <p className="text-xs font-semibold text-[#b45309] dark:text-[#fbbf24]">
              تخفیف‌های سبد اقتصادی داروخانه
            </p>
            <p className="text-sm sm:text-base font-bold text-[var(--text-primary)]">
              پکیج‌های منتخب سرم، ضدآفتاب و مکمل با ارسال رایگان بالای ۲٬۵۰۰٬۰۰۰ تومان
            </p>
          </div>

          <div className="flex items-center gap-3 overflow-x-auto no-scrollbar">
            <div className="flex items-center -space-x-2 space-x-reverse">
              {activeDataset.products.slice(0, 5).map((prd) => (
                <button
                  key={prd.id}
                  type="button"
                  onClick={() => navigate(`/products/${prd.slug}`)}
                  title={prd.title}
                  className="w-11 h-11 rounded-xl border-2 border-white dark:border-[#1f1a10] overflow-hidden bg-white shadow-xs shrink-0 hover:scale-105 transition-transform cursor-pointer"
                >
                  <img
                    src={prd.media.src}
                    alt={prd.media.alt}
                    referrerPolicy="no-referrer"
                    className="w-full h-full object-cover"
                  />
                </button>
              ))}
            </div>

            <button
              type="button"
              onClick={() => navigate('/products')}
              className="px-4 py-2 rounded-xl bg-[#b45309] hover:bg-[#92400e] text-white text-xs font-medium whitespace-nowrap shrink-0 cursor-pointer transition-colors"
            >
              مشاهده پکیج‌ها ←
            </button>
          </div>
        </div>
      </section>

      {/* 5. Category Shelf Row 1: Dermocosmetics & Skin Treatments (Editorial Poster + Product Row) */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <div className="flex items-end justify-between gap-4">
          <div>
            <p className="text-xs font-semibold text-[var(--accent-gold)] mb-1">
              پیشنهاد متخصصان پوست داروخانه آرکا
            </p>
            <h2 className="text-xl sm:text-2xl font-bold text-[var(--text-primary)]">
              محبوب‌ترین‌های درموکازمتیک، سرم و ضدآفتاب
            </h2>
          </div>
          <button
            type="button"
            onClick={() => navigate('/products')}
            className="inline-flex items-center gap-1 text-xs sm:text-sm font-medium text-[var(--accent-primary)] hover:underline cursor-pointer whitespace-nowrap"
          >
            <span>مشاهده همه</span>
            <ArrowLeft className="w-4 h-4" />
          </button>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
          {/* Spotlight Poster Column */}
          <div className="lg:col-span-3 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] p-5 flex flex-col justify-between gap-4">
            <div className="space-y-2">
              <span className="text-xs font-semibold text-[var(--accent-primary)]">روتین تخصصی</span>
              <h3 className="text-lg font-bold text-[var(--text-primary)] leading-snug">
                مراقبت علمی پوست با فرمولاسیون فاقد اسانس
              </h3>
              <p className="text-xs text-[var(--text-secondary)] leading-relaxed">
                سرم نیاسینامید، ویتامین C پایدار و ضدآفتاب مینرال تاییدشده توسط دکتر داروساز.
              </p>
            </div>
            <div className="aspect-[4/3] rounded-xl overflow-hidden border border-[var(--border-hairline)]">
              <img
                src="/images/pharmacy/pharmacy-serum-vitamin.jpg"
                alt="سرم درموکازمتیک آرکا"
                referrerPolicy="no-referrer"
                className="w-full h-full object-cover"
              />
            </div>
            <button
              type="button"
              onClick={() => openBooking('dermocosmetic-routine-design')}
              className="w-full py-2.5 px-3 rounded-xl bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-xs font-medium transition-colors cursor-pointer"
            >
              دریافت روتین پوست رایگان
            </button>
          </div>

          {/* 3-Column Product Shelf */}
          <div className="lg:col-span-9 grid grid-cols-1 sm:grid-cols-3 gap-5">
            {dermocosmeticShelf.slice(0, 3).map((product) => (
              <article
                key={product.id}
                className="group rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] overflow-hidden flex flex-col justify-between hover:-translate-y-0.5 hover:shadow-[var(--shadow-soft)] transition-all"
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
                <div className="p-4 flex-1 flex flex-col justify-between gap-3">
                  <div
                    onClick={() => navigate(`/products/${product.slug}`)}
                    className="cursor-pointer space-y-1"
                  >
                    <p className="text-[11px] text-[var(--text-muted)]">
                      {product.category} · {product.variants[0]?.label}
                    </p>
                    <h3 className="text-sm font-bold text-[var(--text-primary)] line-clamp-2 group-hover:text-[var(--accent-primary)] transition-colors">
                      {product.title}
                    </h3>
                  </div>

                  <div className="pt-3 border-t border-[var(--border-hairline)] flex items-center justify-between gap-2">
                    <div>
                      {product.originalPrice && (
                        <p className="text-[11px] text-[var(--text-muted)] line-through tabular-nums">
                          {formatToman(product.originalPrice)}
                        </p>
                      )}
                      <p className="text-sm font-bold text-[var(--text-primary)] tabular-nums">
                        {formatToman(product.price)}
                      </p>
                    </div>
                    <button
                      type="button"
                      onClick={() => addToCart(product, product.variants[0]?.id, 1)}
                      className="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-[var(--accent-soft)] hover:bg-[var(--accent-primary)] text-[var(--accent-primary)] hover:text-white text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
                    >
                      <Plus className="w-3.5 h-3.5" />
                      <span>افزودن</span>
                    </button>
                  </div>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* 6. 6 Quick Department Mini-Cards Strip (Matches Category Tile Row in Reference) */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
          {PHARMACY_MODERN_STOREFRONT.quickCategories.map((item) => (
            <button
              key={item.label}
              type="button"
              onClick={() => handleQuickCategoryClick(item)}
              className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] hover:border-[var(--accent-primary)] p-4 text-right transition-all hover:-translate-y-0.5 cursor-pointer space-y-1.5"
            >
              <p className="text-xs sm:text-sm font-bold text-[var(--text-primary)] truncate">
                {item.short}
              </p>
              <p className="text-[11px] text-[var(--accent-primary)] font-medium">{item.count}</p>
            </button>
          ))}
        </div>
      </section>

      {/* 7. Category Shelf Row 2: Supplements & Home Medical Devices */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <div className="flex items-end justify-between gap-4">
          <div>
            <p className="text-xs font-semibold text-[var(--accent-gold)] mb-1">
              ویتامین‌ها، مکمل‌های تغذیه‌ای و تجهیزات کلینیکی
            </p>
            <h2 className="text-xl sm:text-2xl font-bold text-[var(--text-primary)]">
              پرفروش‌ترین مکمل‌ها و تجهیزات پایش سلامت
            </h2>
          </div>
          <button
            type="button"
            onClick={() => navigate('/products')}
            className="inline-flex items-center gap-1 text-xs sm:text-sm font-medium text-[var(--accent-primary)] hover:underline cursor-pointer whitespace-nowrap"
          >
            <span>همه مکمل‌ها</span>
            <ArrowLeft className="w-4 h-4" />
          </button>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
          <div className="lg:col-span-3 rounded-2xl bg-[#0f4c46] dark:bg-[#0d2c28] text-white p-5 flex flex-col justify-between gap-4">
            <div className="space-y-2">
              <span className="text-xs font-medium text-emerald-200">اصالت لیبل سلامت TTAC</span>
              <h3 className="text-lg font-bold leading-snug">
                مکمل‌های خالص و تجهیزات کالیبره‌شده منزل
              </h3>
              <p className="text-xs text-emerald-100/85 leading-relaxed">
                انبار کنترل‌دمای ۲۴ ساعته و بررسی تداخل دارویی پیش از ارسال توسط داروساز.
              </p>
            </div>
            <div className="aspect-[4/3] rounded-xl overflow-hidden border border-white/15">
              <img
                src="/images/pharmacy/pharmacy-supplements-jar.jpg"
                alt="مکمل‌های تغذیه‌ای داروخانه آرکا"
                referrerPolicy="no-referrer"
                className="w-full h-full object-cover"
              />
            </div>
            <button
              type="button"
              onClick={() => openBooking('clinical-supplement-bloodwork')}
              className="w-full py-2.5 px-3 rounded-xl bg-white text-[#0f4c46] hover:bg-emerald-50 text-xs font-bold transition-colors cursor-pointer"
            >
              تنظیم مکمل بر اساس آزمایش
            </button>
          </div>

          <div className="lg:col-span-9 grid grid-cols-1 sm:grid-cols-3 gap-5">
            {wellnessShelf.slice(0, 3).map((product) => (
              <article
                key={product.id}
                className="group rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] overflow-hidden flex flex-col justify-between hover:-translate-y-0.5 hover:shadow-[var(--shadow-soft)] transition-all"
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
                <div className="p-4 flex-1 flex flex-col justify-between gap-3">
                  <div
                    onClick={() => navigate(`/products/${product.slug}`)}
                    className="cursor-pointer space-y-1"
                  >
                    <p className="text-[11px] text-[var(--text-muted)]">
                      {product.category} · {product.variants[0]?.label}
                    </p>
                    <h3 className="text-sm font-bold text-[var(--text-primary)] line-clamp-2 group-hover:text-[var(--accent-primary)] transition-colors">
                      {product.title}
                    </h3>
                  </div>

                  <div className="pt-3 border-t border-[var(--border-hairline)] flex items-center justify-between gap-2">
                    <div>
                      {product.originalPrice && (
                        <p className="text-[11px] text-[var(--text-muted)] line-through tabular-nums">
                          {formatToman(product.originalPrice)}
                        </p>
                      )}
                      <p className="text-sm font-bold text-[var(--text-primary)] tabular-nums">
                        {formatToman(product.price)}
                      </p>
                    </div>
                    <button
                      type="button"
                      onClick={() => addToCart(product, product.variants[0]?.id, 1)}
                      className="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-[var(--accent-soft)] hover:bg-[var(--accent-primary)] text-[var(--accent-primary)] hover:text-white text-xs font-medium transition-colors cursor-pointer whitespace-nowrap"
                    >
                      <Plus className="w-3.5 h-3.5" />
                      <span>افزودن</span>
                    </button>
                  </div>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      {/* 8. Dual Wide Editorial Feature Banners + Partner Brands Strip */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-5">
          {PHARMACY_MODERN_STOREFRONT.dualBanners.map((b) => (
            <div
              key={b.id}
              onClick={() =>
                b.action === 'booking'
                  ? openBooking('pharmacist-interaction-review')
                  : navigate('/services/cold-chain-prescription-care')
              }
              className="group relative rounded-2xl overflow-hidden border border-[var(--border-hairline)] min-h-[220px] sm:min-h-[240px] flex items-end cursor-pointer shadow-sm"
            >
              <img
                src={b.image}
                alt={b.title}
                referrerPolicy="no-referrer"
                className="absolute inset-0 w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-black/85 via-black/45 to-black/10" />
              <div className="relative z-10 p-6 text-white space-y-2 max-w-lg">
                <p className="text-xs font-medium text-emerald-300">{b.kicker}</p>
                <h3 className="text-lg sm:text-xl font-bold leading-snug">{b.title}</h3>
                <p className="text-xs text-white/85 leading-relaxed">{b.desc}</p>
                <span className="inline-flex items-center gap-1.5 text-xs font-semibold text-white pt-1 group-hover:underline">
                  <span>{b.cta}</span>
                  <ArrowLeft className="w-3.5 h-3.5" />
                </span>
              </div>
            </div>
          ))}
        </div>

        {/* Partner Clinical Brands Row */}
        <div className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-5">
          <p className="text-xs font-medium text-[var(--text-muted)] text-center mb-4">
            تامین رسمی از لابراتوارها و برندهای معتبر درموکازمتیک و تجهیزات پزشکی
          </p>
          <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            {PHARMACY_MODERN_STOREFRONT.brandPartners.map((bp) => (
              <div
                key={bp.name}
                className="rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3 py-3 text-center"
              >
                <p className="text-xs font-bold text-[var(--text-primary)] tracking-tight" dir="ltr">
                  {bp.name}
                </p>
                <p className="text-[11px] text-[var(--text-muted)] mt-0.5">{bp.fa}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* 9. Clinical Services & Health Journal Preview */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
          {clinicalServices.map((srv) => (
            <article
              key={srv.id}
              onClick={() => navigate(`/services/${srv.slug}`)}
              className="group rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] overflow-hidden flex flex-col justify-between hover:-translate-y-0.5 hover:shadow-[var(--shadow-soft)] transition-all cursor-pointer"
            >
              <div className="aspect-[16/10] overflow-hidden">
                <MediaFrame
                  media={srv.media}
                  className="w-full h-full"
                  imgClassName="group-hover:scale-[1.03]"
                />
              </div>
              <div className="p-5 flex-1 flex flex-col justify-between gap-3">
                <div className="space-y-1.5">
                  <p className="text-xs text-[var(--accent-primary)] font-medium">
                    {srv.category} · {srv.durationLabel}
                  </p>
                  <h3 className="text-sm sm:text-base font-bold text-[var(--text-primary)] group-hover:text-[var(--accent-primary)] transition-colors">
                    {srv.title}
                  </h3>
                  <p className="text-xs text-[var(--text-secondary)] leading-relaxed line-clamp-2">
                    {srv.shortDescription}
                  </p>
                </div>
                <div className="pt-3 border-t border-[var(--border-hairline)] flex items-center justify-between text-xs">
                  <span className="font-bold text-[var(--text-primary)] tabular-nums">
                    از {formatToman(srv.priceFrom)}
                  </span>
                  <span className="text-[var(--accent-primary)] font-semibold">مشاهده خدمت ←</span>
                </div>
              </div>
            </article>
          ))}
        </div>

        {/* Collapsible Trust Info + FAQ Split */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <div className="lg:col-span-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-6 space-y-3">
            <h2 className="text-lg font-bold text-[var(--text-primary)]">
              داروخانه آنلاین و شبانه‌روزی آرکا
            </h2>
            <p className="text-xs sm:text-sm leading-relaxed text-[var(--text-secondary)]">
              {activeDataset.aboutPage.p1}
              {aboutExpanded && ` ${activeDataset.aboutPage.p2}`}
            </p>
            <button
              type="button"
              onClick={() => setAboutExpanded((prev) => !prev)}
              className="text-xs font-semibold text-[var(--accent-primary)] hover:underline cursor-pointer"
            >
              {aboutExpanded ? 'بستن توضیحات ↑' : 'مطالعه بیشتر درباره مجوزها و زنجیره سرد ↓'}
            </button>

            <div className="pt-3 border-t border-[var(--border-hairline)] grid grid-cols-1 sm:grid-cols-3 gap-3">
              {journalPosts.map((post) => (
                <button
                  key={post.id}
                  type="button"
                  onClick={() => navigate(`/blog/${post.slug}`)}
                  className="text-right rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-canvas)] p-3 hover:border-[var(--accent-primary)] transition-colors cursor-pointer"
                >
                  <p className="text-[11px] text-[var(--text-muted)]">{post.category}</p>
                  <p className="text-xs font-bold text-[var(--text-primary)] line-clamp-2 mt-1">
                    {post.title}
                  </p>
                </button>
              ))}
            </div>
          </div>

          <div className="lg:col-span-6 divide-y divide-[var(--border-hairline)] rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)]">
            {activeDataset.faqs.map((faq) => {
              const isOpen = openFaqId === faq.id;
              return (
                <div key={faq.id} className="p-4 sm:p-5">
                  <button
                    type="button"
                    aria-expanded={isOpen}
                    onClick={() => setOpenFaqId(isOpen ? '' : faq.id)}
                    className="w-full flex items-center justify-between gap-4 text-right text-xs sm:text-sm font-semibold text-[var(--text-primary)] cursor-pointer"
                  >
                    <span>{faq.question}</span>
                    <ChevronDown
                      className={`w-4 h-4 shrink-0 text-[var(--text-muted)] transition-transform duration-200 ${
                        isOpen ? 'rotate-180 text-[var(--accent-primary)]' : ''
                      }`}
                    />
                  </button>
                  {isOpen && (
                    <p className="mt-2.5 text-xs leading-relaxed text-[var(--text-secondary)]">
                      {faq.answer}
                    </p>
                  )}
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* 10. 4 Storefront Trust Guarantees Bar above Footer (Matches Reference Bottom Icons Strip) */}
      <section className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
        <div className="rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x sm:divide-x-reverse divide-[var(--border-hairline)]">
          {PHARMACY_MODERN_STOREFRONT.trustGuarantees.map((item, idx) => {
            const Icons = [Truck, ShieldCheck, Stethoscope, ThermometerSnowflake];
            const Icon = Icons[idx % Icons.length];
            return (
              <div key={item.title} className="p-5 flex items-start gap-3.5">
                <span className="w-10 h-10 rounded-xl bg-[var(--accent-soft)] text-[var(--accent-primary)] inline-flex items-center justify-center shrink-0">
                  <Icon className="w-5 h-5" />
                </span>
                <div>
                  <h3 className="text-xs sm:text-sm font-bold text-[var(--text-primary)]">
                    {item.title}
                  </h3>
                  <p className="text-[11px] sm:text-xs text-[var(--text-secondary)] mt-1 leading-relaxed">
                    {item.desc}
                  </p>
                </div>
              </div>
            );
          })}
        </div>
      </section>
    </div>
  );
}

