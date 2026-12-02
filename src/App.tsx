import React from 'react';
import { MonitorSmartphone, Pill, Sparkles } from 'lucide-react';
import { BackToTop } from './components/BackToTop';
import { BookingModal } from './components/BookingModal';
import { CartDrawer } from './components/CartDrawer';
import { Footer } from './components/Footer';
import { Header } from './components/Header';
import { ToastContainer } from './components/ToastContainer';
import { SalonProvider, useSalon } from './context/SalonContext';
import { AboutPage } from './pages/AboutPage';
import { BlogDetailPage } from './pages/BlogDetailPage';
import { BlogPage } from './pages/BlogPage';
import { ContactPage } from './pages/ContactPage';
import { HomePage } from './pages/HomePage';
import { NotFoundPage } from './pages/NotFoundPage';
import { PortfolioDetailPage } from './pages/PortfolioDetailPage';
import { PortfolioPage } from './pages/PortfolioPage';
import { ProductDetailPage } from './pages/ProductDetailPage';
import { ProductsPage } from './pages/ProductsPage';
import { SearchPage } from './pages/SearchPage';
import { ServiceDetailPage } from './pages/ServiceDetailPage';
import { ServicesPage } from './pages/ServicesPage';

function DemoSwitcherBar() {
  const { demoMode, setDemoMode } = useSalon();

  return (
    <div className="border-b border-[var(--border-hairline)] bg-[var(--bg-subtle)]/70">
      <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex flex-wrap items-center justify-between gap-3">
        <span className="text-xs font-medium text-[var(--text-secondary)]">
          پیش‌نمایش ۳ دموی رسمی قالب وردپرس و ووکامرس آرکا:
        </span>

        <div
          role="group"
          aria-label="انتخاب دمو"
          className="flex flex-wrap items-center gap-1 p-1 rounded-xl bg-[var(--bg-surface)] border border-[var(--border-hairline)]"
        >
          <button
            type="button"
            onClick={() => setDemoMode('beauty')}
            className={`inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors cursor-pointer whitespace-nowrap ${
              demoMode === 'beauty'
                ? 'bg-[var(--accent-primary)] text-white'
                : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'
            }`}
          >
            <Sparkles className="w-3.5 h-3.5" />
            <span>دموی اصلی: مجموعه زیبایی آرکا</span>
          </button>
          <button
            type="button"
            onClick={() => setDemoMode('digital')}
            className={`inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors cursor-pointer whitespace-nowrap ${
              demoMode === 'digital'
                ? 'bg-[var(--accent-primary)] text-white'
                : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'
            }`}
          >
            <MonitorSmartphone className="w-3.5 h-3.5" />
            <span>کالای دیجیتال (لیکویید گلس)</span>
          </button>
          <button
            type="button"
            onClick={() => setDemoMode('pharmacy')}
            className={`inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors cursor-pointer whitespace-nowrap ${
              demoMode === 'pharmacy'
                ? 'bg-[var(--accent-primary)] text-white'
                : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'
            }`}
          >
            <Pill className="w-3.5 h-3.5" />
            <span>داروخانه آنلاین و کلینیکی آرکا</span>
          </button>
        </div>
      </div>
    </div>
  );
}

function PageRouter() {
  const { currentPath } = useSalon();

  if (currentPath === '/' || currentPath === '') {
    return <HomePage />;
  }
  if (currentPath === '/services') {
    return <ServicesPage />;
  }
  if (currentPath.startsWith('/services/')) {
    const slug = decodeURIComponent(currentPath.replace('/services/', '').split('/')[0]);
    return <ServiceDetailPage slug={slug} />;
  }
  if (currentPath === '/products') {
    return <ProductsPage />;
  }
  if (currentPath.startsWith('/products/')) {
    const slug = decodeURIComponent(currentPath.replace('/products/', '').split('/')[0]);
    return <ProductDetailPage slug={slug} />;
  }
  if (currentPath === '/portfolio') {
    return <PortfolioPage />;
  }
  if (currentPath.startsWith('/portfolio/')) {
    const slug = decodeURIComponent(currentPath.replace('/portfolio/', '').split('/')[0]);
    return <PortfolioDetailPage slug={slug} />;
  }
  if (currentPath === '/blog') {
    return <BlogPage />;
  }
  if (currentPath.startsWith('/blog/')) {
    const slug = decodeURIComponent(currentPath.replace('/blog/', '').split('/')[0]);
    return <BlogDetailPage slug={slug} />;
  }
  if (currentPath === '/about') {
    return <AboutPage />;
  }
  if (currentPath === '/contact') {
    return <ContactPage />;
  }
  if (currentPath === '/search') {
    return <SearchPage />;
  }

  return <NotFoundPage />;
}

export function App() {
  return (
    <SalonProvider>
      <div className="min-h-screen flex flex-col bg-[var(--bg-canvas)] text-[var(--text-primary)]">
        <Header />
        <main className="flex-1">
          <DemoSwitcherBar />
          <PageRouter />
        </main>
        <Footer />
        <CartDrawer />
        <BookingModal />
        <ToastContainer />
        <BackToTop />
      </div>
    </SalonProvider>
  );
}

export default App;
