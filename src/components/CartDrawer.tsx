import React, { useState } from 'react';
import {
  AlertCircle,
  CheckCircle2,
  Loader2,
  Minus,
  Plus,
  ShoppingBag,
  Trash2,
  X,
} from 'lucide-react';
import { AnimatePresence, motion } from 'motion/react';
import { useSalon } from '../context/SalonContext';
import { OrderRecord } from '../types';
import {
  formatToman,
  generateReferenceCode,
  isValidIranianMobile,
  isValidPostalCode,
  normalizeDigitsToEnglish,
  toPersianDigits,
} from '../utils/format';
import { MediaFrame } from './MediaFrame';

export function CartDrawer() {
  const {
    cart,
    cartSubtotal,
    isCartOpen,
    setCartOpen,
    updateCartQuantity,
    removeFromCart,
    clearCart,
    addOrder,
    showToast,
    navigate,
    activeDataset,
  } = useSalon();

  const freeThreshold = activeDataset.freeShippingThreshold;
  const standardShipping = activeDataset.standardShipping;

  const [step, setStep] = useState<'cart' | 'checkout' | 'receipt'>('cart');
  const [customerName, setCustomerName] = useState('');
  const [phone, setPhone] = useState('');
  const [address, setAddress] = useState('');
  const [postalCode, setPostalCode] = useState('');
  const [errors, setErrors] = useState<Record<string, string>>({});
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [lastOrder, setLastOrder] = useState<OrderRecord | null>(null);

  const shippingCost =
    cartSubtotal >= freeThreshold || cartSubtotal === 0 ? 0 : standardShipping;
  const total = cartSubtotal + shippingCost;
  const remainingForFreeShipping = Math.max(0, freeThreshold - cartSubtotal);

  const handleClose = () => {
    setCartOpen(false);
    if (step === 'receipt') {
      setStep('cart');
    }
  };

  const handleCheckoutSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const nextErrors: Record<string, string> = {};

    if (customerName.trim().length < 3) {
      nextErrors.name = 'نام و نام خانوادگی گیرنده را وارد کنید.';
    }
    if (!isValidIranianMobile(phone)) {
      nextErrors.phone = 'شماره موبایل معتبر ۱۱ رقمی (۰۹...) وارد نمایید.';
    }
    if (address.trim().length < 10) {
      nextErrors.address = 'لطفاً نشانی کامل پستی را وارد کنید.';
    }
    if (!isValidPostalCode(postalCode)) {
      nextErrors.postalCode = 'کد پستی باید دقیقاً ۱۰ رقم باشد.';
    }

    if (Object.keys(nextErrors).length > 0) {
      setErrors(nextErrors);
      return;
    }

    setErrors({});
    setIsSubmitting(true);

    window.setTimeout(() => {
      const order: OrderRecord = {
        id: `${Date.now()}`,
        orderNumber: generateReferenceCode('ORD'),
        customerName: customerName.trim(),
        phone: toPersianDigits(normalizeDigitsToEnglish(phone).replace(/[\s-]/g, '')),
        address: address.trim(),
        postalCode: toPersianDigits(normalizeDigitsToEnglish(postalCode).replace(/[\s-]/g, '')),
        items: [...cart],
        subtotal: cartSubtotal,
        shippingCost,
        total,
        createdAt: new Date().toLocaleDateString('fa-IR'),
      };
      addOrder(order);
      clearCart();
      setLastOrder(order);
      setIsSubmitting(false);
      setStep('receipt');
      showToast({
        type: 'success',
        title: 'سفارش شما ثبت شد',
        description: `شماره سفارش: ${order.orderNumber}`,
      });
    }, 600);
  };

  return (
    <AnimatePresence>
      {isCartOpen && (
        <div className="fixed inset-0 z-50">
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            onClick={handleClose}
            className="fixed inset-0 bg-black/50 backdrop-blur-xs"
          />

          <motion.aside
            initial={{ x: '-100%' }}
            animate={{ x: 0 }}
            exit={{ x: '-100%' }}
            transition={{ duration: 0.24, ease: [0.16, 1, 0.3, 1] }}
            aria-label="سبد خرید"
            className="fixed top-0 left-0 bottom-0 w-full max-w-md bg-[var(--bg-surface)] border-r border-[var(--border-hairline)] shadow-[var(--shadow-soft)] flex flex-col"
          >
            <div className="px-6 py-5 border-b border-[var(--border-hairline)] flex items-center justify-between">
              <div className="flex items-center gap-2.5">
                <ShoppingBag className="w-5 h-5 text-[var(--accent-primary)]" />
                <h2 className="text-base font-bold text-[var(--text-primary)]">
                  {step === 'cart' && 'سبد خرید'}
                  {step === 'checkout' && 'تکمیل اطلاعات ارسال'}
                  {step === 'receipt' && 'رسید ثبت سفارش'}
                </h2>
              </div>
              <button
                type="button"
                onClick={handleClose}
                aria-label="بستن سبد خرید"
                className="w-10 h-10 rounded-lg inline-flex items-center justify-center text-[var(--text-muted)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] cursor-pointer"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <div className="flex-1 overflow-y-auto px-6 py-5">
              {step === 'receipt' && lastOrder ? (
                <div className="space-y-5">
                  <div className="flex items-start gap-3 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/25">
                    <CheckCircle2 className="w-6 h-6 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" />
                    <div>
                      <p className="text-sm font-bold text-[var(--text-primary)]">
                        سفارش {lastOrder.orderNumber} ثبت شد
                      </p>
                      <p className="text-xs text-[var(--text-secondary)] mt-1">
                        آماده‌سازی و هماهنگی ارسال اختصاصی در {activeDataset.info.brandName}
                      </p>
                    </div>
                  </div>

                  <div className="rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] p-4 space-y-2.5 text-xs">
                    <div className="flex justify-between">
                      <span className="text-[var(--text-muted)]">گیرنده</span>
                      <span className="font-medium text-[var(--text-primary)]">
                        {lastOrder.customerName}
                      </span>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-[var(--text-muted)]">موبایل</span>
                      <span className="font-medium text-[var(--text-primary)] tabular-nums" dir="ltr">
                        {lastOrder.phone}
                      </span>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-[var(--text-muted)]">جمع نهایی</span>
                      <span className="font-bold text-[var(--accent-primary)] tabular-nums">
                        {formatToman(lastOrder.total)}
                      </span>
                    </div>
                  </div>
                </div>
              ) : cart.length === 0 ? (
                <div className="h-full flex flex-col items-center justify-center text-center py-16">
                  <div className="w-16 h-16 rounded-2xl bg-[var(--bg-subtle)] flex items-center justify-center mb-4">
                    <ShoppingBag className="w-7 h-7 text-[var(--text-muted)]" strokeWidth={1.5} />
                  </div>
                  <p className="text-base font-semibold text-[var(--text-primary)]">
                    سبد خرید شما خالی است
                  </p>
                  <p className="text-xs text-[var(--text-secondary)] mt-1.5 max-w-xs leading-relaxed">
                    برای انتخاب محصولات {activeDataset.info.brandName}، از فروشگاه بازدید کنید.
                  </p>
                  <button
                    type="button"
                    onClick={() => {
                      handleClose();
                      navigate('/products');
                    }}
                    className="mt-5 px-5 py-2.5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-xs font-medium transition-colors cursor-pointer"
                  >
                    مشاهده محصولات
                  </button>
                </div>
              ) : step === 'cart' ? (
                <div className="space-y-5">
                  <div className="p-3.5 rounded-xl bg-[var(--bg-subtle)] border border-[var(--border-hairline)]">
                    <p className="text-xs text-[var(--text-secondary)]">
                      {remainingForFreeShipping === 0
                        ? `سفارش شما مشمول ارسال رایگان اختصاصی ${activeDataset.info.brandName} شد.`
                        : `تنها ${formatToman(remainingForFreeShipping)} دیگر تا ارسال رایگان باقی مانده است.`}
                    </p>
                    <div className="mt-2 h-1.5 rounded-full bg-[var(--border-hairline)] overflow-hidden">
                      <div
                        className="h-full bg-[var(--accent-primary)] transition-all duration-300"
                        style={{
                          width: `${Math.min(100, (cartSubtotal / freeThreshold) * 100)}%`,
                        }}
                      />
                    </div>
                  </div>

                  <div className="divide-y divide-[var(--border-hairline)]">
                    {cart.map((item) => (
                      <div
                        key={`${item.productId}-${item.variantId}`}
                        className="py-4 flex items-start gap-3.5"
                      >
                        <MediaFrame
                          media={item.media}
                          className="w-20 h-20 rounded-xl shrink-0 border border-[var(--border-hairline)]"
                        />
                        <div className="flex-1 min-w-0">
                          <h3 className="text-sm font-semibold text-[var(--text-primary)] leading-snug">
                            {item.title}
                          </h3>
                          <p className="text-xs text-[var(--text-muted)] mt-0.5">
                            {item.variantLabel}
                          </p>
                          <p className="text-xs font-semibold text-[var(--accent-primary)] mt-1.5 tabular-nums">
                            {formatToman(item.price * item.quantity)}
                          </p>

                          <div className="mt-3 flex items-center justify-between">
                            <div className="inline-flex items-center rounded-lg border border-[var(--border-hairline)] bg-[var(--bg-canvas)]">
                              <button
                                type="button"
                                aria-label="افزایش تعداد"
                                onClick={() =>
                                  updateCartQuantity(
                                    item.productId,
                                    item.variantId,
                                    item.quantity + 1
                                  )
                                }
                                className="w-8 h-8 inline-flex items-center justify-center hover:bg-[var(--bg-subtle)] cursor-pointer"
                              >
                                <Plus className="w-3.5 h-3.5" />
                              </button>
                              <span className="px-2.5 text-xs font-medium tabular-nums">
                                {toPersianDigits(item.quantity)}
                              </span>
                              <button
                                type="button"
                                aria-label="کاهش تعداد"
                                onClick={() =>
                                  updateCartQuantity(
                                    item.productId,
                                    item.variantId,
                                    item.quantity - 1
                                  )
                                }
                                className="w-8 h-8 inline-flex items-center justify-center hover:bg-[var(--bg-subtle)] cursor-pointer"
                              >
                                <Minus className="w-3.5 h-3.5" />
                              </button>
                            </div>

                            <button
                              type="button"
                              aria-label="حذف از سبد"
                              onClick={() => removeFromCart(item.productId, item.variantId)}
                              className="p-1.5 text-[var(--text-muted)] hover:text-rose-600 transition-colors cursor-pointer"
                            >
                              <Trash2 className="w-4 h-4" />
                            </button>
                          </div>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>
              ) : (
                <form id="checkout-form" onSubmit={handleCheckoutSubmit} className="space-y-4" noValidate>
                  <div>
                    <label
                      htmlFor="order-name"
                      className="block text-xs font-semibold text-[var(--text-primary)] mb-1.5"
                    >
                      نام و نام خانوادگی گیرنده
                    </label>
                    <input
                      id="order-name"
                      type="text"
                      value={customerName}
                      onChange={(e) => setCustomerName(e.target.value)}
                      placeholder="نام کامل"
                      className="w-full rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[var(--accent-primary)]"
                    />
                    {errors.name && (
                      <p className="mt-1 flex items-center gap-1 text-xs text-rose-600 dark:text-rose-400">
                        <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                        <span>{errors.name}</span>
                      </p>
                    )}
                  </div>

                  <div>
                    <label
                      htmlFor="order-phone"
                      className="block text-xs font-semibold text-[var(--text-primary)] mb-1.5"
                    >
                      شماره موبایل
                    </label>
                    <input
                      id="order-phone"
                      type="tel"
                      dir="ltr"
                      value={phone}
                      onChange={(e) => setPhone(e.target.value)}
                      placeholder="09123456789"
                      className="w-full text-left rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2.5 text-sm tabular-nums focus:outline-none focus:border-[var(--accent-primary)]"
                    />
                    {errors.phone && (
                      <p className="mt-1 flex items-center gap-1 text-xs text-rose-600 dark:text-rose-400">
                        <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                        <span>{errors.phone}</span>
                      </p>
                    )}
                  </div>

                  <div>
                    <label
                      htmlFor="order-address"
                      className="block text-xs font-semibold text-[var(--text-primary)] mb-1.5"
                    >
                      نشانی دقیق ارسال
                    </label>
                    <textarea
                      id="order-address"
                      rows={3}
                      value={address}
                      onChange={(e) => setAddress(e.target.value)}
                      placeholder="استان، شهر، خیابان، پلاک، واحد"
                      className="w-full rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2 text-sm focus:outline-none focus:border-[var(--accent-primary)]"
                    />
                    {errors.address && (
                      <p className="mt-1 flex items-center gap-1 text-xs text-rose-600 dark:text-rose-400">
                        <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                        <span>{errors.address}</span>
                      </p>
                    )}
                  </div>

                  <div>
                    <label
                      htmlFor="order-postal"
                      className="block text-xs font-semibold text-[var(--text-primary)] mb-1.5"
                    >
                      کد پستی ۱۰ رقمی
                    </label>
                    <input
                      id="order-postal"
                      type="text"
                      dir="ltr"
                      value={postalCode}
                      onChange={(e) => setPostalCode(e.target.value)}
                      placeholder="1965432100"
                      className="w-full text-left rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2.5 text-sm tabular-nums focus:outline-none focus:border-[var(--accent-primary)]"
                    />
                    {errors.postalCode && (
                      <p className="mt-1 flex items-center gap-1 text-xs text-rose-600 dark:text-rose-400">
                        <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                        <span>{errors.postalCode}</span>
                      </p>
                    )}
                  </div>
                </form>
              )}
            </div>

            {cart.length > 0 && step !== 'receipt' && (
              <div className="px-6 py-5 border-t border-[var(--border-hairline)] bg-[var(--bg-subtle)] space-y-3">
                <div className="space-y-1.5 text-xs">
                  <div className="flex justify-between text-[var(--text-secondary)]">
                    <span>جمع کالاها</span>
                    <span className="tabular-nums">{formatToman(cartSubtotal)}</span>
                  </div>
                  <div className="flex justify-between text-[var(--text-secondary)]">
                    <span>هزینه ارسال</span>
                    <span className="tabular-nums">
                      {shippingCost === 0 ? 'رایگان' : formatToman(shippingCost)}
                    </span>
                  </div>
                  <div className="flex justify-between text-sm font-bold text-[var(--text-primary)] pt-2 border-t border-[var(--border-hairline)]">
                    <span>مبلغ قابل پرداخت</span>
                    <span className="tabular-nums">{formatToman(total)}</span>
                  </div>
                </div>

                {step === 'cart' ? (
                  <button
                    type="button"
                    onClick={() => setStep('checkout')}
                    className="w-full py-3 px-4 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-sm font-medium transition-colors cursor-pointer"
                  >
                    ادامه و ثبت اطلاعات ارسال
                  </button>
                ) : (
                  <div className="flex items-center gap-2.5">
                    <button
                      type="button"
                      onClick={() => setStep('cart')}
                      className="px-4 py-3 rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-surface)] text-xs font-medium cursor-pointer"
                    >
                      بازگشت
                    </button>
                    <button
                      type="submit"
                      form="checkout-form"
                      disabled={isSubmitting}
                      className="flex-1 inline-flex items-center justify-center gap-2 py-3 px-4 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] disabled:opacity-60 text-white text-sm font-medium transition-colors cursor-pointer"
                    >
                      {isSubmitting && <Loader2 className="w-4 h-4 animate-spin" />}
                      <span>{isSubmitting ? 'در حال ثبت سفارش...' : 'تایید و ثبت سفارش'}</span>
                    </button>
                  </div>
                )}
              </div>
            )}
          </motion.aside>
        </div>
      )}
    </AnimatePresence>
  );
}
