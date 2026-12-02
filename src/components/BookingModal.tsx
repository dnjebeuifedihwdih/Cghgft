import React, { useEffect, useState } from 'react';
import {
  AlertCircle,
  Calendar,
  CheckCircle2,
  Clock,
  Loader2,
  User,
  X,
} from 'lucide-react';
import { AnimatePresence, motion } from 'motion/react';
import { useSalon } from '../context/SalonContext';
import { BookingRecord } from '../types';
import {
  generateReferenceCode,
  isValidIranianMobile,
  normalizeDigitsToEnglish,
  toPersianDigits,
} from '../utils/format';

const WEEKDAYS = [
  'شنبه ۱۴ آذر',
  'یکشنبه ۱۵ آذر',
  'دوشنبه ۱۶ آذر',
  'سه‌شنبه ۱۷ آذر',
  'چهارشنبه ۱۸ آذر',
  'پنج‌شنبه ۱۹ آذر',
];

const TIME_SLOTS = ['۱۰:۰۰', '۱۱:۳۰', '۱۳:۳۰', '۱۵:۳۰', '۱۷:۳۰'];

export function BookingModal() {
  const {
    isBookingOpen,
    bookingServiceSlug,
    closeBooking,
    bookings,
    addBooking,
    showToast,
    activeDataset,
  } = useSalon();

  const { services, bookingModal } = activeDataset;
  const [selectedSlug, setSelectedSlug] = useState(services[0].slug);
  const [dateLabel, setDateLabel] = useState(WEEKDAYS[0]);
  const [timeSlot, setTimeSlot] = useState(TIME_SLOTS[0]);
  const [customerName, setCustomerName] = useState('');
  const [phone, setPhone] = useState('');
  const [notes, setNotes] = useState('');
  const [errors, setErrors] = useState<{ name?: string; phone?: string }>({});
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [confirmedBooking, setConfirmedBooking] = useState<BookingRecord | null>(null);

  useEffect(() => {
    if (bookingServiceSlug && services.some((s) => s.slug === bookingServiceSlug)) {
      setSelectedSlug(bookingServiceSlug);
    } else {
      setSelectedSlug(services[0].slug);
    }
    setConfirmedBooking(null);
    setErrors({});
  }, [bookingServiceSlug, isBookingOpen, services]);

  const activeService = services.find((s) => s.slug === selectedSlug) ?? services[0];

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const nextErrors: { name?: string; phone?: string } = {};

    if (customerName.trim().length < 3) {
      nextErrors.name = 'لطفاً نام و نام خانوادگی خود را به‌صورت کامل وارد نمایید.';
    }
    if (!isValidIranianMobile(phone)) {
      nextErrors.phone = 'شماره موبایل معتبر ۱۱ رقمی با پیش‌شماره ۰۹ وارد کنید.';
    }

    if (Object.keys(nextErrors).length > 0) {
      setErrors(nextErrors);
      return;
    }

    setErrors({});
    setIsSubmitting(true);

    window.setTimeout(() => {
      const record: BookingRecord = {
        id: `${Date.now()}`,
        referenceCode: generateReferenceCode(bookingModal.refPrefix),
        serviceSlug: activeService.slug,
        serviceTitle: activeService.title,
        specialistName: activeService.specialistName,
        dateLabel,
        timeSlot,
        customerName: customerName.trim(),
        phone: toPersianDigits(normalizeDigitsToEnglish(phone).replace(/[\s-]/g, '')),
        notes: notes.trim(),
        createdAt: new Date().toLocaleDateString('fa-IR'),
      };
      addBooking(record);
      setConfirmedBooking(record);
      setIsSubmitting(false);
      showToast({
        type: 'success',
        title: 'درخواست با موفقیت ثبت شد',
        description: `کد پیگیری: ${record.referenceCode}`,
      });
    }, 550);
  };

  return (
    <AnimatePresence>
      {isBookingOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4">
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            onClick={closeBooking}
            className="fixed inset-0 bg-black/55 backdrop-blur-xs"
          />

          <motion.div
            role="dialog"
            aria-modal="true"
            aria-labelledby="booking-modal-title"
            initial={{ opacity: 0, y: 16, scale: 0.98 }}
            animate={{ opacity: 1, y: 0, scale: 1 }}
            exit={{ opacity: 0, y: 12, scale: 0.98 }}
            transition={{ duration: 0.2, ease: [0.16, 1, 0.3, 1] }}
            className="relative z-10 w-full max-w-xl max-h-[90vh] overflow-y-auto rounded-2xl bg-[var(--bg-surface)] border border-[var(--border-hairline)] shadow-[var(--shadow-soft)] p-6 sm:p-8"
          >
            <div className="flex items-start justify-between gap-4 pb-5 border-b border-[var(--border-hairline)]">
              <div>
                <h2
                  id="booking-modal-title"
                  className="text-xl font-bold text-[var(--text-primary)]"
                >
                  {bookingModal.title}
                </h2>
                <p className="text-xs text-[var(--text-secondary)] mt-1">
                  {bookingModal.subtitle}
                </p>
              </div>
              <button
                type="button"
                onClick={closeBooking}
                aria-label="بستن پنجره رزرو"
                className="w-10 h-10 rounded-lg inline-flex items-center justify-center text-[var(--text-muted)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            {confirmedBooking ? (
              <div className="py-6 space-y-5">
                <div className="flex items-start gap-3 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/25">
                  <CheckCircle2 className="w-6 h-6 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" />
                  <div>
                    <h3 className="text-base font-bold text-[var(--text-primary)]">
                      درخواست شما با موفقیت ثبت شد
                    </h3>
                    <p className="text-xs text-[var(--text-secondary)] mt-1 leading-relaxed">
                      کد پیگیری:{' '}
                      <strong className="text-[var(--text-primary)] tabular-nums">
                        {confirmedBooking.referenceCode}
                      </strong>
                    </p>
                  </div>
                </div>

                <div className="rounded-xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] p-4 space-y-2.5 text-sm">
                  <div className="flex items-center justify-between">
                    <span className="text-[var(--text-muted)]">مورد انتخابی</span>
                    <span className="font-medium text-[var(--text-primary)]">
                      {confirmedBooking.serviceTitle}
                    </span>
                  </div>
                  <div className="flex items-center justify-between">
                    <span className="text-[var(--text-muted)]">{bookingModal.specialistLabel}</span>
                    <span className="font-medium text-[var(--text-primary)]">
                      {confirmedBooking.specialistName}
                    </span>
                  </div>
                  <div className="flex items-center justify-between">
                    <span className="text-[var(--text-muted)]">تاریخ و ساعت</span>
                    <span className="font-medium text-[var(--text-primary)] tabular-nums">
                      {confirmedBooking.dateLabel} · ساعت {confirmedBooking.timeSlot}
                    </span>
                  </div>
                  <div className="flex items-center justify-between">
                    <span className="text-[var(--text-muted)]">شماره تماس</span>
                    <span className="font-medium text-[var(--text-primary)] tabular-nums" dir="ltr">
                      {confirmedBooking.phone}
                    </span>
                  </div>
                </div>

                <div className="flex items-center gap-3 pt-2">
                  <button
                    type="button"
                    onClick={() => setConfirmedBooking(null)}
                    className="flex-1 py-2.5 px-4 rounded-[var(--radius-control)] border border-[var(--border-hairline)] text-sm font-medium hover:bg-[var(--bg-subtle)] transition-colors cursor-pointer"
                  >
                    ثبت درخواست جدید
                  </button>
                  <button
                    type="button"
                    onClick={closeBooking}
                    className="flex-1 py-2.5 px-4 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-sm font-medium transition-colors cursor-pointer"
                  >
                    بازگشت به صفحه
                  </button>
                </div>
              </div>
            ) : (
              <form onSubmit={handleSubmit} className="mt-6 space-y-5" noValidate>
                <div>
                  <label
                    htmlFor="booking-service"
                    className="block text-xs font-semibold text-[var(--text-primary)] mb-2"
                  >
                    {bookingModal.serviceLabel}
                  </label>
                  <select
                    id="booking-service"
                    value={selectedSlug}
                    onChange={(e) => setSelectedSlug(e.target.value)}
                    className="w-full rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] focus:outline-none focus:border-[var(--accent-primary)]"
                  >
                    {services.map((service) => (
                      <option key={service.id} value={service.slug}>
                        {service.title} ({service.specialistName})
                      </option>
                    ))}
                  </select>
                </div>

                <div>
                  <span className="flex items-center gap-1.5 text-xs font-semibold text-[var(--text-primary)] mb-2">
                    <Calendar className="w-3.5 h-3.5 text-[var(--accent-gold)]" />
                    <span>روز پیشنهادی</span>
                  </span>
                  <div className="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    {WEEKDAYS.map((day) => (
                      <button
                        key={day}
                        type="button"
                        onClick={() => setDateLabel(day)}
                        className={`px-3 py-2 rounded-lg text-xs font-medium border transition-colors cursor-pointer whitespace-nowrap ${
                          dateLabel === day
                            ? 'bg-[var(--accent-soft)] border-[var(--accent-primary)] text-[var(--accent-primary)]'
                            : 'border-[var(--border-hairline)] bg-[var(--bg-canvas)] text-[var(--text-secondary)] hover:text-[var(--text-primary)]'
                        }`}
                      >
                        {day}
                      </button>
                    ))}
                  </div>
                </div>

                <div>
                  <span className="flex items-center gap-1.5 text-xs font-semibold text-[var(--text-primary)] mb-2">
                    <Clock className="w-3.5 h-3.5 text-[var(--accent-gold)]" />
                    <span>بازه زمانی</span>
                  </span>
                  <div className="flex flex-wrap gap-2">
                    {TIME_SLOTS.map((slot) => (
                      <button
                        key={slot}
                        type="button"
                        onClick={() => setTimeSlot(slot)}
                        className={`px-3.5 py-2 rounded-lg text-xs font-medium border tabular-nums transition-colors cursor-pointer ${
                          timeSlot === slot
                            ? 'bg-[var(--accent-primary)] border-[var(--accent-primary)] text-white'
                            : 'border-[var(--border-hairline)] bg-[var(--bg-canvas)] text-[var(--text-secondary)] hover:text-[var(--text-primary)]'
                        }`}
                      >
                        {slot}
                      </button>
                    ))}
                  </div>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label
                      htmlFor="booking-name"
                      className="flex items-center gap-1.5 text-xs font-semibold text-[var(--text-primary)] mb-1.5"
                    >
                      <User className="w-3.5 h-3.5 text-[var(--accent-gold)]" />
                      <span>نام و نام خانوادگی</span>
                    </label>
                    <input
                      id="booking-name"
                      type="text"
                      value={customerName}
                      onChange={(e) => setCustomerName(e.target.value)}
                      placeholder="نام کامل"
                      className="w-full rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none focus:border-[var(--accent-primary)]"
                    />
                    {errors.name && (
                      <p className="mt-1.5 flex items-center gap-1 text-xs text-rose-600 dark:text-rose-400">
                        <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                        <span>{errors.name}</span>
                      </p>
                    )}
                  </div>

                  <div>
                    <label
                      htmlFor="booking-phone"
                      className="block text-xs font-semibold text-[var(--text-primary)] mb-1.5"
                    >
                      شماره موبایل
                    </label>
                    <input
                      id="booking-phone"
                      type="tel"
                      dir="ltr"
                      value={phone}
                      onChange={(e) => setPhone(e.target.value)}
                      placeholder="09123456789"
                      className="w-full text-left rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] tabular-nums focus:outline-none focus:border-[var(--accent-primary)]"
                    />
                    {errors.phone && (
                      <p className="mt-1.5 flex items-center gap-1 text-xs text-rose-600 dark:text-rose-400">
                        <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                        <span>{errors.phone}</span>
                      </p>
                    )}
                  </div>
                </div>

                <div>
                  <label
                    htmlFor="booking-notes"
                    className="block text-xs font-semibold text-[var(--text-primary)] mb-1.5"
                  >
                    توضیحات تکمیلی (اختیاری)
                  </label>
                  <textarea
                    id="booking-notes"
                    rows={2}
                    value={notes}
                    onChange={(e) => setNotes(e.target.value)}
                    placeholder={bookingModal.notesPlaceholder}
                    className="w-full rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none focus:border-[var(--accent-primary)]"
                  />
                </div>

                <div className="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-t border-[var(--border-hairline)]">
                  <span className="text-xs text-[var(--text-muted)]">
                    بازه زمانی: {activeService.durationLabel}
                  </span>
                  <button
                    type="submit"
                    disabled={isSubmitting}
                    className="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] disabled:opacity-60 text-white text-sm font-medium transition-colors cursor-pointer whitespace-nowrap"
                  >
                    {isSubmitting && <Loader2 className="w-4 h-4 animate-spin" />}
                    <span>{isSubmitting ? 'در حال ثبت...' : bookingModal.submitLabel}</span>
                  </button>
                </div>

                {bookings.length > 0 && (
                  <div className="pt-3 border-t border-[var(--border-hairline)]">
                    <p className="text-xs font-medium text-[var(--text-secondary)] mb-2">
                      آخرین درخواست‌های ثبت‌شده:
                    </p>
                    <div className="space-y-1.5">
                      {bookings.slice(0, 2).map((b) => (
                        <div
                          key={b.id}
                          className="flex items-center justify-between text-xs px-3 py-2 rounded-lg bg-[var(--bg-subtle)] text-[var(--text-secondary)]"
                        >
                          <span className="truncate">{b.serviceTitle}</span>
                          <span className="tabular-nums shrink-0">{b.referenceCode}</span>
                        </div>
                      ))}
                    </div>
                  </div>
                )}
              </form>
            )}
          </motion.div>
        </div>
      )}
    </AnimatePresence>
  );
}
