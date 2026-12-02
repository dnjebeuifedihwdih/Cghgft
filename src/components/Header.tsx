import React, { useEffect, useRef, useState } from 'react';
import {
  ChevronDown,
  Menu,
  Moon,
  Search,
  ShoppingBag,
  Sun,
  X,
} from 'lucide-react';
import { AnimatePresence, motion } from 'motion/react';
import { useSalon } from '../context/SalonContext';
import { toPersianDigits } from '../utils/format';

export function Header() {
  const {
    currentPath,
    navigate,
    activeDataset,
    theme,
    toggleTheme,
    cartCount,
    setCartOpen,
    openBooking,
  } = useSalon();

  const [isScrolled, setIsScrolled] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);
  const [openDropdown, setOpenDropdown] = useState<'services' | 'about' | null>(null);
  const navRef = useRef<HTMLDivElement | null>(null);

  const { info, navLabels, services } = activeDataset;

  useEffect(() => {
    const onScroll = () => setIsScrolled(window.scrollY > 18);
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  useEffect(() => {
    const handleClickOutside = (e: MouseEvent) => {
      if (navRef.current && !navRef.current.contains(e.target as Node)) {
        setOpenDropdown(null);
      }
    };
    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);

  const handleNav = (path: string) => {
    setOpenDropdown(null);
    setMobileOpen(false);
    navigate(path);
  };

  const isActive = (prefix: string) =>
    prefix === '/' ? currentPath === '/' : currentPath.startsWith(prefix);

  return (
    <>
      <header
        className={`sticky top-0 z-40 transition-all duration-200 border-b ${
          isScrolled
            ? 'bg-[var(--bg-canvas)]/85 backdrop-blur-xl border-[var(--border-hairline)] shadow-sm'
            : 'bg-[var(--bg-canvas)]/90 backdrop-blur-lg border-transparent'
        }`}
      >
        <div
          ref={navRef}
          className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4 lg:gap-8"
        >
          {/* Zone 1: Single-element Brand Wordmark */}
          <a
            href="#/"
            onClick={(e) => {
              e.preventDefault();
              handleNav('/');
            }}
            className="text-base sm:text-lg font-bold tracking-tight text-[var(--text-primary)] hover:text-[var(--accent-primary)] transition-colors whitespace-nowrap shrink-0 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--accent-primary)] rounded-sm"
          >
            {info.brandName}
          </a>

          {/* Zone 2: 5 concise single-line nav links with dropdowns */}
          <nav
            aria-label="منوی اصلی"
            className="hidden lg:flex items-center gap-6 text-sm font-medium text-[var(--text-secondary)]"
          >
            {/* Services Dropdown */}
            <div className="relative">
              <button
                type="button"
                onClick={() =>
                  setOpenDropdown((prev) => (prev === 'services' ? null : 'services'))
                }
                aria-expanded={openDropdown === 'services'}
                className={`inline-flex items-center gap-1 py-2 whitespace-nowrap shrink-0 transition-colors cursor-pointer ${
                  isActive('/services')
                    ? 'text-[var(--accent-primary)]'
                    : 'hover:text-[var(--text-primary)]'
                }`}
              >
                <span>{navLabels.services}</span>
                <ChevronDown
                  className={`w-3.5 h-3.5 transition-transform duration-200 ${
                    openDropdown === 'services' ? 'rotate-180' : ''
                  }`}
                />
              </button>

              <AnimatePresence>
                {openDropdown === 'services' && (
                  <motion.div
                    initial={{ opacity: 0, y: 6 }}
                    animate={{ opacity: 1, y: 0 }}
                    exit={{ opacity: 0, y: 6 }}
                    transition={{ duration: 0.16 }}
                    className="absolute right-0 top-full mt-2 w-72 rounded-xl bg-[var(--bg-surface)] border border-[var(--border-hairline)] shadow-[var(--shadow-soft)] p-2 z-50"
                  >
                    <button
                      type="button"
                      onClick={() => handleNav('/services')}
                      className="w-full text-right px-3 py-2.5 rounded-lg text-sm font-semibold text-[var(--accent-primary)] hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
                    >
                      مشاهده همه {navLabels.services}
                    </button>
                    <div className="my-1 border-t border-[var(--border-hairline)]" />
                    {services.map((service) => (
                      <button
                        key={service.id}
                        type="button"
                        onClick={() => handleNav(`/services/${service.slug}`)}
                        className="w-full text-right px-3 py-2 rounded-lg text-xs text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] transition-colors flex items-center justify-between gap-2 cursor-pointer"
                      >
                        <span className="truncate">{service.title}</span>
                        <span className="text-[11px] text-[var(--text-muted)] shrink-0">
                          {service.number}
                        </span>
                      </button>
                    ))}
                  </motion.div>
                )}
              </AnimatePresence>
            </div>

            <a
              href="#/products"
              onClick={(e) => {
                e.preventDefault();
                handleNav('/products');
              }}
              className={`py-2 whitespace-nowrap shrink-0 transition-colors ${
                isActive('/products')
                  ? 'text-[var(--accent-primary)]'
                  : 'hover:text-[var(--text-primary)]'
              }`}
            >
              {navLabels.products}
            </a>

            <a
              href="#/portfolio"
              onClick={(e) => {
                e.preventDefault();
                handleNav('/portfolio');
              }}
              className={`py-2 whitespace-nowrap shrink-0 transition-colors ${
                isActive('/portfolio')
                  ? 'text-[var(--accent-primary)]'
                  : 'hover:text-[var(--text-primary)]'
              }`}
            >
              {navLabels.portfolio}
            </a>

            <a
              href="#/blog"
              onClick={(e) => {
                e.preventDefault();
                handleNav('/blog');
              }}
              className={`py-2 whitespace-nowrap shrink-0 transition-colors ${
                isActive('/blog')
                  ? 'text-[var(--accent-primary)]'
                  : 'hover:text-[var(--text-primary)]'
              }`}
            >
              {navLabels.blog}
            </a>

            {/* About & Contact Dropdown */}
            <div className="relative">
              <button
                type="button"
                onClick={() =>
                  setOpenDropdown((prev) => (prev === 'about' ? null : 'about'))
                }
                aria-expanded={openDropdown === 'about'}
                className={`inline-flex items-center gap-1 py-2 whitespace-nowrap shrink-0 transition-colors cursor-pointer ${
                  isActive('/about') || isActive('/contact')
                    ? 'text-[var(--accent-primary)]'
                    : 'hover:text-[var(--text-primary)]'
                }`}
              >
                <span>{navLabels.aboutMenu}</span>
                <ChevronDown
                  className={`w-3.5 h-3.5 transition-transform duration-200 ${
                    openDropdown === 'about' ? 'rotate-180' : ''
                  }`}
                />
              </button>

              <AnimatePresence>
                {openDropdown === 'about' && (
                  <motion.div
                    initial={{ opacity: 0, y: 6 }}
                    animate={{ opacity: 1, y: 0 }}
                    exit={{ opacity: 0, y: 6 }}
                    transition={{ duration: 0.16 }}
                    className="absolute right-0 top-full mt-2 w-52 rounded-xl bg-[var(--bg-surface)] border border-[var(--border-hairline)] shadow-[var(--shadow-soft)] p-2 z-50"
                  >
                    <button
                      type="button"
                      onClick={() => handleNav('/about')}
                      className="w-full text-right px-3 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
                    >
                      درباره مجموعه
                    </button>
                    <button
                      type="button"
                      onClick={() => handleNav('/contact')}
                      className="w-full text-right px-3 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
                    >
                      تماس با ما و آدرس
                    </button>
                    <button
                      type="button"
                      onClick={() => handleNav('/search')}
                      className="w-full text-right px-3 py-2 rounded-lg text-sm text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
                    >
                      جستجو در سایت
                    </button>
                  </motion.div>
                )}
              </AnimatePresence>
            </div>
          </nav>

          {/* Zone 3: Utility Icons + Primary Action */}
          <div className="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <button
              type="button"
              onClick={() => handleNav('/search')}
              aria-label="جستجو"
              title="جستجو"
              className="w-10 h-10 inline-flex items-center justify-center rounded-lg text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
            >
              <Search className="w-[18px] h-[18px]" strokeWidth={1.75} />
            </button>

            <button
              type="button"
              onClick={toggleTheme}
              aria-label={theme === 'dark' ? 'تغییر به حالت روشن' : 'تغییر به حالت تیره'}
              title={theme === 'dark' ? 'حالت روشن' : 'حالت تیره'}
              className="w-10 h-10 inline-flex items-center justify-center rounded-lg text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
            >
              {theme === 'dark' ? (
                <Sun className="w-[18px] h-[18px]" strokeWidth={1.75} />
              ) : (
                <Moon className="w-[18px] h-[18px]" strokeWidth={1.75} />
              )}
            </button>

            <button
              type="button"
              onClick={() => setCartOpen(true)}
              aria-label="سبد خرید"
              title="سبد خرید"
              className="relative w-10 h-10 inline-flex items-center justify-center rounded-lg text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
            >
              <ShoppingBag className="w-[18px] h-[18px]" strokeWidth={1.75} />
              {cartCount > 0 && (
                <span className="absolute -top-0.5 -left-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[var(--accent-primary)] text-white text-[11px] font-medium inline-flex items-center justify-center tabular-nums">
                  {toPersianDigits(cartCount)}
                </span>
              )}
            </button>

            <button
              type="button"
              onClick={() => openBooking()}
              className="hidden sm:inline-flex items-center justify-center px-4 py-2.5 text-xs font-medium text-white bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] rounded-[var(--radius-control)] transition-colors whitespace-nowrap shrink-0 cursor-pointer"
            >
              {navLabels.bookingCta}
            </button>

            <button
              type="button"
              onClick={() => setMobileOpen(true)}
              aria-label="باز کردن منو"
              className="lg:hidden w-11 h-11 inline-flex items-center justify-center rounded-lg text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
            >
              <Menu className="w-5 h-5" strokeWidth={1.75} />
            </button>
          </div>
        </div>
      </header>

      {/* Mobile Slide-Over Navigation Drawer */}
      <AnimatePresence>
        {mobileOpen && (
          <div className="fixed inset-0 z-50 lg:hidden">
            <motion.div
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              exit={{ opacity: 0 }}
              onClick={() => setMobileOpen(false)}
              className="fixed inset-0 bg-black/50 backdrop-blur-xs"
            />
            <motion.aside
              initial={{ x: '100%' }}
              animate={{ x: 0 }}
              exit={{ x: '100%' }}
              transition={{ duration: 0.22, ease: [0.16, 1, 0.3, 1] }}
              aria-label="منوی موبایل"
              className="fixed top-0 right-0 bottom-0 w-[85%] max-w-sm bg-[var(--bg-surface)] border-l border-[var(--border-hairline)] p-6 flex flex-col justify-between overflow-y-auto"
            >
              <div>
                <div className="flex items-center justify-between pb-5 border-b border-[var(--border-hairline)]">
                  <span className="text-base font-bold text-[var(--text-primary)]">
                    {info.brandName}
                  </span>
                  <button
                    type="button"
                    onClick={() => setMobileOpen(false)}
                    aria-label="بستن منو"
                    className="w-11 h-11 inline-flex items-center justify-center rounded-lg hover:bg-[var(--bg-subtle)] cursor-pointer"
                  >
                    <X className="w-5 h-5" />
                  </button>
                </div>

                <nav className="mt-6 flex flex-col gap-1">
                  {[
                    { label: 'صفحه اصلی', path: '/' },
                    { label: navLabels.services, path: '/services' },
                    { label: navLabels.products, path: '/products' },
                    { label: navLabels.portfolio, path: '/portfolio' },
                    { label: navLabels.blog, path: '/blog' },
                    { label: 'درباره مجموعه', path: '/about' },
                    { label: 'تماس با ما', path: '/contact' },
                    { label: 'جستجو', path: '/search' },
                  ].map((item) => (
                    <button
                      key={item.path}
                      type="button"
                      onClick={() => handleNav(item.path)}
                      className={`w-full text-right px-4 py-3 rounded-xl text-sm font-medium transition-colors cursor-pointer ${
                        isActive(item.path)
                          ? 'bg-[var(--accent-soft)] text-[var(--accent-primary)]'
                          : 'text-[var(--text-primary)] hover:bg-[var(--bg-subtle)]'
                      }`}
                    >
                      {item.label}
                    </button>
                  ))}
                </nav>
              </div>

              <div className="pt-6 border-t border-[var(--border-hairline)] space-y-3">
                <button
                  type="button"
                  onClick={() => {
                    setMobileOpen(false);
                    openBooking();
                  }}
                  className="w-full py-3 px-4 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-sm font-medium transition-colors cursor-pointer"
                >
                  {navLabels.bookingCta}
                </button>
              </div>
            </motion.aside>
          </div>
        )}
      </AnimatePresence>
    </>
  );
}
