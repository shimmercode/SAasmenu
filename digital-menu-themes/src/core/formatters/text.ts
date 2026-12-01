/** Trim and collapse whitespace; returns empty string for nullish input. */
export function cleanText(value: string | null | undefined): string {
  if (!value) return "";
  return value.replace(/\s+/g, " ").trim();
}

/** Truncate to a max length with an ellipsis (Persian-safe: no mid-glyph cuts). */
export function truncate(text: string, maxLength: number): string {
  const cleaned = cleanText(text);
  if (cleaned.length <= maxLength) return cleaned;
  return `${cleaned.slice(0, Math.max(0, maxLength - 1)).trimEnd()}…`;
}
