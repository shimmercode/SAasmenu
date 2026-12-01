import { toPersianDigits } from "./currency.js";

/** Format a count with Persian numerals (fa-IR grouping). */
export function formatCount(value: number, persian = true): string {
  const grouped = new Intl.NumberFormat(persian ? "fa-IR" : "en-US").format(value);
  return persian ? toPersianDigits(grouped) : grouped;
}
