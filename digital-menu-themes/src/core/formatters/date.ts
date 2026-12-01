/** Format a date in Persian (Jalali) calendar via Intl. */
export function formatPersianDate(date: Date, locale = "fa-IR"): string {
  return new Intl.DateTimeFormat(locale, {
    calendar: "persian",
    weekday: "long",
    day: "numeric",
    month: "long",
    year: "numeric"
  }).format(date);
}
