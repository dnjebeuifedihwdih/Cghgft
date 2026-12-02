import React, { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import { DIGITAL_DEMO_DATASET } from '../data/digitalDemoData';
import { PHARMACY_DEMO_DATASET } from '../data/pharmacyDemoData';
import { BEAUTY_DEMO_DATASET } from '../data/salonData';
import {
  BookingRecord,
  CartItem,
  DemoDataset,
  DemoMode,
  OrderRecord,
  ProductItem,
  ToastMessage,
} from '../types';

type ThemeMode = 'light' | 'dark';

interface SalonContextValue {
  currentPath: string;
  navigate: (path: string) => void;
  demoMode: DemoMode;
  setDemoMode: (mode: DemoMode) => void;
  activeDataset: DemoDataset;
  theme: ThemeMode;
  toggleTheme: () => void;
  cart: CartItem[];
  cartCount: number;
  cartSubtotal: number;
  isCartOpen: boolean;
  setCartOpen: (open: boolean) => void;
  addToCart: (product: ProductItem, variantId?: string, quantity?: number) => void;
  updateCartQuantity: (productId: string, variantId: string, quantity: number) => void;
  removeFromCart: (productId: string, variantId: string) => void;
  clearCart: () => void;
  orders: OrderRecord[];
  addOrder: (order: OrderRecord) => void;
  isBookingOpen: boolean;
  bookingServiceSlug: string | undefined;
  openBooking: (serviceSlug?: string) => void;
  closeBooking: () => void;
  bookings: BookingRecord[];
  addBooking: (booking: BookingRecord) => void;
  toasts: ToastMessage[];
  showToast: (toast: Omit<ToastMessage, 'id'>) => void;
  dismissToast: (id: string) => void;
  searchQuery: string;
  setSearchQuery: (q: string) => void;
}

const SalonContext = createContext<SalonContextValue | null>(null);

function normalizeHashPath(hash: string): string {
  const cleaned = hash.replace(/^#/, '').trim();
  if (!cleaned) return '/';
  return cleaned.startsWith('/') ? cleaned : `/${cleaned}`;
}

export function SalonProvider({ children }: { children: React.ReactNode }) {
  const [currentPath, setCurrentPath] = useState<string>(() => {
    if (typeof window === 'undefined') return '/';
    if (window.location.hash) {
      return normalizeHashPath(window.location.hash);
    }
    const pathname = window.location.pathname;
    return pathname && pathname !== '/' ? pathname : '/';
  });

  const [demoMode, setDemoModeState] = useState<DemoMode>(() => {
    if (typeof window === 'undefined') return 'beauty';
    const saved = localStorage.getItem('arka_active_demo');
    if (saved === 'digital' || saved === 'pharmacy') return saved;
    return 'beauty';
  });

  const [theme, setTheme] = useState<ThemeMode>(() => {
    if (typeof window === 'undefined') return 'light';
    const saved = localStorage.getItem('ff_salon_theme');
    if (saved === 'dark' || saved === 'light') return saved;
    return 'light';
  });

  const [cart, setCart] = useState<CartItem[]>(() => {
    if (typeof window === 'undefined') return [];
    try {
      const saved = localStorage.getItem('ff_salon_cart');
      return saved ? (JSON.parse(saved) as CartItem[]) : [];
    } catch {
      return [];
    }
  });

  const [orders, setOrders] = useState<OrderRecord[]>(() => {
    if (typeof window === 'undefined') return [];
    try {
      const saved = localStorage.getItem('ff_salon_orders');
      return saved ? (JSON.parse(saved) as OrderRecord[]) : [];
    } catch {
      return [];
    }
  });

  const [bookings, setBookings] = useState<BookingRecord[]>(() => {
    if (typeof window === 'undefined') return [];
    try {
      const saved = localStorage.getItem('ff_salon_bookings');
      return saved ? (JSON.parse(saved) as BookingRecord[]) : [];
    } catch {
      return [];
    }
  });

  const [isCartOpen, setCartOpen] = useState(false);
  const [isBookingOpen, setBookingOpen] = useState(false);
  const [bookingServiceSlug, setBookingServiceSlug] = useState<string | undefined>(undefined);
  const [toasts, setToasts] = useState<ToastMessage[]>([]);
  const [searchQuery, setSearchQuery] = useState('');

  const activeDataset = useMemo<DemoDataset>(() => {
    if (demoMode === 'digital') return DIGITAL_DEMO_DATASET;
    if (demoMode === 'pharmacy') return PHARMACY_DEMO_DATASET;
    return BEAUTY_DEMO_DATASET;
  }, [demoMode]);

  useEffect(() => {
    const root = document.documentElement;
    if (theme === 'dark') {
      root.classList.add('dark');
    } else {
      root.classList.remove('dark');
    }
    localStorage.setItem('ff_salon_theme', theme);
  }, [theme]);

  useEffect(() => {
    const root = document.documentElement;
    root.classList.remove('demo-digital', 'demo-pharmacy');
    if (demoMode === 'digital') {
      root.classList.add('demo-digital');
      document.title = 'فروشگاه کالای دیجیتال آرکا | طراحی لیکویید گلس';
    } else if (demoMode === 'pharmacy') {
      root.classList.add('demo-pharmacy');
      document.title = 'داروخانه آنلاین و کلینیکی آرکا | مشاوره داروساز و درموکازمتیک';
    } else {
      document.title = 'مجموعه زیبایی آرکا | آتلیه تخصصی میکاپ، مو و مراقبت پوست';
    }
    localStorage.setItem('arka_active_demo', demoMode);
  }, [demoMode]);

  useEffect(() => {
    localStorage.setItem('ff_salon_cart', JSON.stringify(cart));
  }, [cart]);

  useEffect(() => {
    localStorage.setItem('ff_salon_orders', JSON.stringify(orders));
  }, [orders]);

  useEffect(() => {
    localStorage.setItem('ff_salon_bookings', JSON.stringify(bookings));
  }, [bookings]);

  useEffect(() => {
    const handleHashChange = () => {
      setCurrentPath(normalizeHashPath(window.location.hash));
      window.scrollTo({ top: 0, behavior: 'smooth' });
    };
    window.addEventListener('hashchange', handleHashChange);
    return () => window.removeEventListener('hashchange', handleHashChange);
  }, []);

  const navigate = useCallback((path: string) => {
    const target = path.startsWith('/') ? path : `/${path}`;
    window.location.hash = `#${target}`;
    setCurrentPath(target);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }, []);

  const dismissToast = useCallback((id: string) => {
    setToasts((prev) => prev.filter((item) => item.id !== id));
  }, []);

  const showToast = useCallback(
    (toast: Omit<ToastMessage, 'id'>) => {
      const id = `${Date.now()}-${Math.random().toString(36).slice(2, 7)}`;
      setToasts((prev) => [...prev, { ...toast, id }]);
      window.setTimeout(() => {
        dismissToast(id);
      }, 4200);
    },
    [dismissToast]
  );

  const setDemoMode = useCallback(
    (mode: DemoMode) => {
      if (mode === demoMode) return;
      setDemoModeState(mode);
      setCart([]);
      setSearchQuery('');
      navigate('/');
      const titleMap: Record<DemoMode, string> = {
        beauty: 'دموی اصلی مجموعه زیبایی آرکا فعال شد',
        digital: 'دموی فروشگاه کالای دیجیتال آرکا فعال شد',
        pharmacy: 'دموی داروخانه آنلاین و کلینیکی آرکا فعال شد',
      };
      const descMap: Record<DemoMode, string> = {
        beauty: 'طراحی لوکس آتلیه زیبایی، خدمات عروس و محصولات مراقبتی بارگذاری شدند.',
        digital: 'طراحی لیکویید گلس، کاتالوگ سخت‌افزار و ستاپ‌های تخصصی بارگذاری شدند.',
        pharmacy: 'طراحی کلینیکی داروخانه آرکا، خدمات دکتر داروساز، درموکازمتیک و زنجیره سرد بارگذاری شدند.',
      };
      showToast({
        type: 'info',
        title: titleMap[mode],
        description: descMap[mode],
      });
    },
    [demoMode, navigate, showToast]
  );

  const toggleTheme = useCallback(() => {
    setTheme((prev) => (prev === 'light' ? 'dark' : 'light'));
  }, []);

  const addToCart = useCallback(
    (product: ProductItem, variantId?: string, quantity = 1) => {
      const selectedVariant =
        product.variants.find((v) => v.id === variantId) ?? product.variants[0];
      if (!selectedVariant || !selectedVariant.inStock) {
        showToast({
          type: 'error',
          title: 'موجودی این گزینه به پایان رسیده است',
          description: 'لطفاً مدل یا ظرفیت دیگری از محصول را انتخاب نمایید.',
        });
        return;
      }

      setCart((prev) => {
        const existingIdx = prev.findIndex(
          (item) => item.productId === product.id && item.variantId === selectedVariant.id
        );
        if (existingIdx >= 0) {
          const updated = [...prev];
          updated[existingIdx] = {
            ...updated[existingIdx],
            quantity: updated[existingIdx].quantity + quantity,
          };
          return updated;
        }
        return [
          ...prev,
          {
            productId: product.id,
            variantId: selectedVariant.id,
            variantLabel: selectedVariant.label,
            title: product.title,
            price: selectedVariant.price,
            quantity,
            media: product.media,
          },
        ];
      });

      showToast({
        type: 'success',
        title: 'به سبد خرید اضافه شد',
        description: `${product.title} (${selectedVariant.label})`,
      });
    },
    [showToast]
  );

  const updateCartQuantity = useCallback((productId: string, variantId: string, quantity: number) => {
    if (quantity <= 0) {
      setCart((prev) =>
        prev.filter((item) => !(item.productId === productId && item.variantId === variantId))
      );
      return;
    }
    setCart((prev) =>
      prev.map((item) =>
        item.productId === productId && item.variantId === variantId
          ? { ...item, quantity }
          : item
      )
    );
  }, []);

  const removeFromCart = useCallback((productId: string, variantId: string) => {
    setCart((prev) =>
      prev.filter((item) => !(item.productId === productId && item.variantId === variantId))
    );
  }, []);

  const clearCart = useCallback(() => {
    setCart([]);
  }, []);

  const addOrder = useCallback((order: OrderRecord) => {
    setOrders((prev) => [order, ...prev]);
  }, []);

  const openBooking = useCallback((serviceSlug?: string) => {
    setBookingServiceSlug(serviceSlug);
    setBookingOpen(true);
  }, []);

  const closeBooking = useCallback(() => {
    setBookingOpen(false);
  }, []);

  const addBooking = useCallback((booking: BookingRecord) => {
    setBookings((prev) => [booking, ...prev]);
  }, []);

  const cartCount = useMemo(
    () => cart.reduce((acc, item) => acc + item.quantity, 0),
    [cart]
  );

  const cartSubtotal = useMemo(
    () => cart.reduce((acc, item) => acc + item.price * item.quantity, 0),
    [cart]
  );

  const value = useMemo<SalonContextValue>(
    () => ({
      currentPath,
      navigate,
      demoMode,
      setDemoMode,
      activeDataset,
      theme,
      toggleTheme,
      cart,
      cartCount,
      cartSubtotal,
      isCartOpen,
      setCartOpen,
      addToCart,
      updateCartQuantity,
      removeFromCart,
      clearCart,
      orders,
      addOrder,
      isBookingOpen,
      bookingServiceSlug,
      openBooking,
      closeBooking,
      bookings,
      addBooking,
      toasts,
      showToast,
      dismissToast,
      searchQuery,
      setSearchQuery,
    }),
    [
      currentPath,
      navigate,
      demoMode,
      setDemoMode,
      activeDataset,
      theme,
      toggleTheme,
      cart,
      cartCount,
      cartSubtotal,
      isCartOpen,
      addToCart,
      updateCartQuantity,
      removeFromCart,
      clearCart,
      orders,
      addOrder,
      isBookingOpen,
      bookingServiceSlug,
      openBooking,
      closeBooking,
      bookings,
      addBooking,
      toasts,
      showToast,
      dismissToast,
      searchQuery,
    ]
  );

  return <SalonContext.Provider value={value}>{children}</SalonContext.Provider>;
}

export function useSalon() {
  const ctx = useContext(SalonContext);
  if (!ctx) {
    throw new Error('useSalon must be used inside SalonProvider');
  }
  return ctx;
}
