/**
 * RTL helpers. Latin numbers, URLs, phone numbers and brand names must be
 * protected from bidirectional reordering with <bdi> or dir attributes.
 */
export function isRtl(locale: string): boolean {
  const lang = locale.toLowerCase().split("-")[0] ?? "";
  return ["fa", "ar", "he", "ur"].includes(lang);
}

export function directionForLocale(locale: string): "rtl" | "ltr" {
  return isRtl(locale) ? "rtl" : "ltr";
}

/** Wrap Latin-only content (phone, URL) so it renders LTR inside RTL text. */
export function wrapLtr(text: string): string {
  return `<bdi dir="ltr">${escapeHtml(text)}</bdi>`;
}

export function escapeHtml(value: string): string {
  return value
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#39;");
}
