import type { CurrencyConfig } from "../contracts/restaurant.js";

const PERSIAN_DIGITS = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹"];

export function toPersianDigits(value: string): string {
  return value.replace(/[0-9]/g, (d) => PERSIAN_DIGITS[Number(d)] ?? d);
}

/**
 * Format a price with Persian numerals + currency symbol (e.g. «۴۸۵٬۰۰۰ تومان»).
 * Uses Intl for grouping, then converts digits when numeralSystem is persian.
 */
export function formatPrice(amount: number, currency: CurrencyConfig): string {
  const locale = currency.numeralSystem === "persian" ? "fa-IR" : "en-US";
  const grouped = new Intl.NumberFormat(locale, {
    maximumFractionDigits: 0,
    minimumFractionDigits: 0
  }).format(amount);
  const number = currency.numeralSystem === "persian" ? toPersianDigits(grouped) : grouped;
  return `${number} ${currency.symbol}`.trim();
}

export function formatPriceParts(amount: number, currency: CurrencyConfig): { number: string; symbol: string } {
  const formatted = formatPrice(amount, currency);
  const symbol = currency.symbol;
  const number = formatted.replace(symbol, "").trim();
  return { number, symbol };
}
