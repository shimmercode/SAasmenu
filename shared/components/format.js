/**
 * formatPrice — Shared price formatter (JS)
 * Identical output to PHP formatPrice() in shared/components/format.php
 *
 * Input: integer price in Iranian Toman
 * Output: Persian-formatted string with thousands separator + "تومان"
 *
 * Examples:
 *   formatPrice(95000)    → "۹۵٬۰۰۰ تومان"
 *   formatPrice(1250000)  → "۱٬۲۵۰٬۰۰۰ تومان"
 *   formatPrice(0)        → "۰ تومان"
 */
function formatPrice(price) {
  if (typeof price !== 'number' || isNaN(price)) return '—';
  // Format with Persian digits and Persian thousands separator
  return price.toLocaleString('fa-IR') + ' تومان';
}

/**
 * formatPriceLatin — Latin-digit variant (for mixed content)
 */
function formatPriceLatin(price) {
  if (typeof price !== 'number' || isNaN(price)) return '—';
  return price.toLocaleString('en-US') + ' Toman';
}

/**
 * toPersianDigits — Convert Latin digits to Persian
 */
function toPersianDigits(str) {
  const persianDigits = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
  return String(str).replace(/\d/g, d => persianDigits[d]);
}

/**
 * toLatinDigits — Convert Persian digits to Latin
 */
function toLatinDigits(str) {
  const map = {'۰':'0','۱':'1','۲':'2','۳':'3','۴':'4','۵':'5','۶':'6','۷':'7','۸':'8','۹':'9'};
  return String(str).replace(/[۰-۹]/g, d => map[d]);
}

// Export for module systems
if (typeof module !== 'undefined') {
  module.exports = { formatPrice, formatPriceLatin, toPersianDigits, toLatinDigits };
}
