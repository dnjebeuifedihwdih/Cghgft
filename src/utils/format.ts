const PERSIAN_DIGITS = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

export function toPersianDigits(input: string | number): string {
  const str = String(input);
  return str.replace(/\d/g, (digit) => PERSIAN_DIGITS[Number(digit)] ?? digit);
}

export function normalizeDigitsToEnglish(input: string): string {
  return input
    .replace(/[۰-۹]/g, (d) => String(d.charCodeAt(0) - 1776))
    .replace(/[٠-٩]/g, (d) => String(d.charCodeAt(0) - 1632));
}

export function formatToman(amount: number): string {
  const formatted = new Intl.NumberFormat('en-US').format(Math.round(amount));
  return `${toPersianDigits(formatted.replace(/,/g, '٬'))} تومان`;
}

export function formatPriceRange(from: number, to: number): string {
  if (from === to) {
    return formatToman(from);
  }
  const fromFmt = toPersianDigits(new Intl.NumberFormat('en-US').format(from).replace(/,/g, '٬'));
  const toFmt = toPersianDigits(new Intl.NumberFormat('en-US').format(to).replace(/,/g, '٬'));
  return `${fromFmt} تا ${toFmt} تومان`;
}

export function isValidIranianMobile(phone: string): boolean {
  const normalized = normalizeDigitsToEnglish(phone).replace(/[\s-]/g, '');
  return /^09\d{9}$/.test(normalized);
}

export function isValidEmail(email: string): boolean {
  if (!email.trim()) return true;
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim());
}

export function isValidPostalCode(code: string): boolean {
  const normalized = normalizeDigitsToEnglish(code).replace(/[\s-]/g, '');
  return /^\d{10}$/.test(normalized);
}

export function generateReferenceCode(prefix: string): string {
  const num = Math.floor(100000 + Math.random() * 899999);
  return `${prefix}-${toPersianDigits(num)}`;
}
