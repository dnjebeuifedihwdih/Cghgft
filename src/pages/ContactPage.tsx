import React, { useEffect, useState } from 'react';
import {
  AlertCircle,
  CheckCircle2,
  Clock,
  Copy,
  Loader2,
  Mail,
  MapPin,
  Phone,
} from 'lucide-react';
import { useSalon } from '../context/SalonContext';
import {
  generateReferenceCode,
  isValidEmail,
  isValidIranianMobile,
} from '../utils/format';

export function ContactPage() {
  const { showToast, openBooking, activeDataset, demoMode } = useSalon();
  const [name, setName] = useState('');
  const [phone, setPhone] = useState('');
  const [email, setEmail] = useState('');
  const [subject, setSubject] = useState(activeDataset.contactPage.subjects[0] ?? '');
  const [message, setMessage] = useState('');
  const [errors, setErrors] = useState<Record<string, string>>({});
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [sentRef, setSentRef] = useState<string | null>(null);

  useEffect(() => {
    setSubject(activeDataset.contactPage.subjects[0] ?? '');
    setSentRef(null);
    setErrors({});
  }, [demoMode, activeDataset.contactPage.subjects]);

  const handleCopy = async (value: string, label: string) => {
    try {
      await navigator.clipboard.writeText(value);
      showToast({
        type: 'success',
        title: `${label} کپی شد`,
        description: value,
      });
    } catch {
      showToast({
        type: 'info',
        title: label,
        description: value,
      });
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const nextErrors: Record<string, string> = {};

    if (name.trim().length < 3) {
      nextErrors.name = 'لطفاً نام و نام خانوادگی خود را وارد کنید.';
    }
    if (!isValidIranianMobile(phone)) {
      nextErrors.phone = 'شماره موبایل معتبر ۱۱ رقمی با ۰۹ وارد نمایید.';
    }
    if (!isValidEmail(email)) {
      nextErrors.email = 'فرمت ایمیل وارد شده معتبر نیست.';
    }
    if (message.trim().length < 10) {
      nextErrors.message = 'متن پیام باید حداقل ۱۰ کاراکتر باشد.';
    }

    if (Object.keys(nextErrors).length > 0) {
      setErrors(nextErrors);
      return;
    }

    setErrors({});
    setIsSubmitting(true);

    window.setTimeout(() => {
      const code = generateReferenceCode('MSG');
      setSentRef(code);
      setIsSubmitting(false);
      setName('');
      setPhone('');
      setEmail('');
      setMessage('');
      showToast({
        type: 'success',
        title: 'پیام شما ثبت شد',
        description: `کد پیگیری: ${code}`,
      });
    }, 550);
  };

  return (
    <div className="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
      <div className="max-w-3xl space-y-4">
        <p className="text-xs font-medium text-[var(--accent-gold)]">
          {activeDataset.contactPage.kicker}
        </p>
        <h1 className="text-3xl sm:text-4xl font-bold text-[var(--text-primary)] text-balance">
          {activeDataset.contactPage.title}
        </h1>
        <p className="text-base leading-relaxed text-[var(--text-secondary)]">
          {activeDataset.contactPage.subtitle}
        </p>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-12 gap-10">
        {/* Info Cards */}
        <div className="lg:col-span-5 space-y-5">
          <div className="p-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] space-y-5">
            <div className="flex items-start justify-between gap-3">
              <div className="flex items-start gap-3">
                <MapPin className="w-5 h-5 text-[var(--accent-gold)] shrink-0 mt-0.5" />
                <div>
                  <h2 className="text-sm font-bold text-[var(--text-primary)]">
                    {activeDataset.contactPage.addressLabel}
                  </h2>
                  <p className="text-xs sm:text-sm text-[var(--text-secondary)] mt-1 leading-relaxed">
                    {activeDataset.info.address}
                  </p>
                </div>
              </div>
              <button
                type="button"
                onClick={() => handleCopy(activeDataset.info.address, 'نشانی')}
                aria-label="کپی نشانی"
                className="p-2 rounded-lg hover:bg-[var(--bg-subtle)] text-[var(--text-muted)] cursor-pointer shrink-0"
              >
                <Copy className="w-4 h-4" />
              </button>
            </div>

            <div className="pt-4 border-t border-[var(--border-hairline)] flex items-start justify-between gap-3">
              <div className="flex items-start gap-3">
                <Phone className="w-5 h-5 text-[var(--accent-gold)] shrink-0 mt-0.5" />
                <div>
                  <h2 className="text-sm font-bold text-[var(--text-primary)]">
                    {activeDataset.contactPage.phoneLabel}
                  </h2>
                  <p
                    className="text-sm text-[var(--text-secondary)] mt-1 tabular-nums"
                    dir="ltr"
                  >
                    {activeDataset.info.phoneDisplay} · {activeDataset.info.mobileDisplay}
                  </p>
                </div>
              </div>
              <button
                type="button"
                onClick={() => handleCopy(activeDataset.info.phoneRaw, 'شماره تماس')}
                aria-label="کپی شماره تماس"
                className="p-2 rounded-lg hover:bg-[var(--bg-subtle)] text-[var(--text-muted)] cursor-pointer shrink-0"
              >
                <Copy className="w-4 h-4" />
              </button>
            </div>

            <div className="pt-4 border-t border-[var(--border-hairline)] flex items-start gap-3">
              <Mail className="w-5 h-5 text-[var(--accent-gold)] shrink-0 mt-0.5" />
              <div>
                <h2 className="text-sm font-bold text-[var(--text-primary)]">ایمیل رسمی</h2>
                <p className="text-sm text-[var(--text-secondary)] mt-1">
                  {activeDataset.info.email}
                </p>
              </div>
            </div>

            <div className="pt-4 border-t border-[var(--border-hairline)] flex items-start gap-3">
              <Clock className="w-5 h-5 text-[var(--accent-gold)] shrink-0 mt-0.5" />
              <div>
                <h2 className="text-sm font-bold text-[var(--text-primary)]">ساعات کاری</h2>
                <p className="text-xs sm:text-sm text-[var(--text-secondary)] mt-1 leading-relaxed">
                  {activeDataset.info.hours}
                </p>
              </div>
            </div>
          </div>

          <div className="p-6 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-subtle)] space-y-3">
            <h2 className="text-base font-bold text-[var(--text-primary)]">
              {activeDataset.contactPage.quickTitle}
            </h2>
            <p className="text-xs sm:text-sm text-[var(--text-secondary)] leading-relaxed">
              {activeDataset.contactPage.quickDesc}
            </p>
            <button
              type="button"
              onClick={() => openBooking()}
              className="px-5 py-2.5 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] text-white text-xs font-medium transition-colors cursor-pointer"
            >
              {activeDataset.contactPage.quickBtn}
            </button>
          </div>
        </div>

        {/* Contact Form */}
        <div className="lg:col-span-7 rounded-2xl border border-[var(--border-hairline)] bg-[var(--bg-surface)] p-6 sm:p-8">
          {sentRef ? (
            <div className="py-10 space-y-5 text-center max-w-md mx-auto">
              <div className="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 inline-flex items-center justify-center mx-auto">
                <CheckCircle2 className="w-6 h-6" />
              </div>
              <h2 className="text-xl font-bold text-[var(--text-primary)]">
                پیام شما با موفقیت دریافت شد
              </h2>
              <p className="text-sm text-[var(--text-secondary)] leading-relaxed">
                کد پیگیری پیام شما:{' '}
                <strong className="text-[var(--text-primary)] tabular-nums">{sentRef}</strong>. در نسخه متصل به سرور، همکاران پذیرش در ساعات کاری با شما تماس خواهند گرفت.
              </p>
              <button
                type="button"
                onClick={() => setSentRef(null)}
                className="px-5 py-2.5 rounded-[var(--radius-control)] border border-[var(--border-hairline)] text-xs font-medium hover:bg-[var(--bg-subtle)] cursor-pointer"
              >
                ارسال پیام جدید
              </button>
            </div>
          ) : (
            <form onSubmit={handleSubmit} className="space-y-5" noValidate>
              <h2 className="text-xl font-bold text-[var(--text-primary)]">
                ارسال پیام و درخواست مشاوره
              </h2>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label
                    htmlFor="contact-name"
                    className="block text-xs font-semibold text-[var(--text-primary)] mb-1.5"
                  >
                    نام و نام خانوادگی
                  </label>
                  <input
                    id="contact-name"
                    type="text"
                    value={name}
                    onChange={(e) => setName(e.target.value)}
                    placeholder="نام کامل"
                    className="w-full rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[var(--accent-primary)]"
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
                    htmlFor="contact-phone"
                    className="block text-xs font-semibold text-[var(--text-primary)] mb-1.5"
                  >
                    شماره موبایل
                  </label>
                  <input
                    id="contact-phone"
                    type="tel"
                    dir="ltr"
                    value={phone}
                    onChange={(e) => setPhone(e.target.value)}
                    placeholder="09123456789"
                    className="w-full text-left rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2.5 text-sm tabular-nums focus:outline-none focus:border-[var(--accent-primary)]"
                  />
                  {errors.phone && (
                    <p className="mt-1.5 flex items-center gap-1 text-xs text-rose-600 dark:text-rose-400">
                      <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                      <span>{errors.phone}</span>
                    </p>
                  )}
                </div>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label
                    htmlFor="contact-email"
                    className="block text-xs font-semibold text-[var(--text-primary)] mb-1.5"
                  >
                    ایمیل (اختیاری)
                  </label>
                  <input
                    id="contact-email"
                    type="email"
                    dir="ltr"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    placeholder="name@example.com"
                    className="w-full text-left rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[var(--accent-primary)]"
                  />
                  {errors.email && (
                    <p className="mt-1.5 flex items-center gap-1 text-xs text-rose-600 dark:text-rose-400">
                      <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                      <span>{errors.email}</span>
                    </p>
                  )}
                </div>

                <div>
                  <label
                    htmlFor="contact-subject"
                    className="block text-xs font-semibold text-[var(--text-primary)] mb-1.5"
                  >
                    موضوع پیام
                  </label>
                  <select
                    id="contact-subject"
                    value={subject}
                    onChange={(e) => setSubject(e.target.value)}
                    className="w-full rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[var(--accent-primary)]"
                  >
                    {activeDataset.contactPage.subjects.map((sub) => (
                      <option key={sub} value={sub}>
                        {sub}
                      </option>
                    ))}
                  </select>
                </div>
              </div>

              <div>
                <label
                  htmlFor="contact-message"
                  className="block text-xs font-semibold text-[var(--text-primary)] mb-1.5"
                >
                  متن پیام
                </label>
                <textarea
                  id="contact-message"
                  rows={4}
                  value={message}
                  onChange={(e) => setMessage(e.target.value)}
                  placeholder="سوال یا توضیحات خود را بنویسید..."
                  className="w-full rounded-[var(--radius-control)] border border-[var(--border-hairline)] bg-[var(--bg-canvas)] px-3.5 py-2.5 text-sm focus:outline-none focus:border-[var(--accent-primary)]"
                />
                {errors.message && (
                  <p className="mt-1.5 flex items-center gap-1 text-xs text-rose-600 dark:text-rose-400">
                    <AlertCircle className="w-3.5 h-3.5 shrink-0" />
                    <span>{errors.message}</span>
                  </p>
                )}
              </div>

              <button
                type="submit"
                disabled={isSubmitting}
                className="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-[var(--radius-control)] bg-[var(--accent-primary)] hover:bg-[var(--accent-primary-hover)] disabled:opacity-60 text-white text-sm font-medium transition-colors cursor-pointer"
              >
                {isSubmitting && <Loader2 className="w-4 h-4 animate-spin" />}
                <span>{isSubmitting ? 'در حال ارسال...' : 'ارسال پیام'}</span>
              </button>
            </form>
          )}
        </div>
      </div>
    </div>
  );
}
