# Font Specimen Report

**Date:** 2026-12-02
**File:** `theme-preview/dev-font-specimen.html`

---

## What the Specimen Shows

### 1. Persian vs Latin Numerals

The specimen demonstrates that YekanBakhFaNum correctly renders:

**Persian digits (۰-۹):**
```
۰ ۱ ۲ ۳ ۴ ۵ ۶ ۷ ۸ ۹
```

**Latin digits (0-9):**
```
0 1 2 3 4 5 6 7 8 9
```

**Visual verification:** If both rows look identical, the font does NOT have Persian numerals. YekanBakhFaNum should show distinct shapes (e.g., ۰ vs 0, ۵ vs 5).

---

### 2. formatPrice() Output

**PHP formatPrice():**
```php
formatPrice(95000)    → "۹۵٬۰۰۰ تومان"
formatPrice(125000)   → "۱۲۵٬۰۰۰ تومان"
formatPrice(1250000)  → "۱٬۲۵۰٬۰۰۰ تومان"
formatPrice(0)        → "۰ تومان"
```

**JavaScript formatPrice():**
```javascript
formatPrice(95000)    → "۹۵٬۰۰۰ تومان"
formatPrice(125000)   → "۱۲۵٬۰۰۰ تومان"
formatPrice(1250000)  → "۱٬۲۵۰٬۰۰۰ تومان"
formatPrice(0)        → "۰ تومان"
```

**Key features:**
- Uses Persian thousands separator (٬) not Latin comma (,)
- Appends "تومان" suffix
- Returns "—" for invalid input

---

### 3. Font Weights

**YekanBakhFaNum:** Only Regular (400) available
**Vazirmatn fallback:** Regular (400), Medium (500), SemiBold (600), Bold (700), Black (900)

**Usage rule:** Do NOT apply fake bold to YekanBakhFaNum. If bold is needed, use Vazirmatn Bold.

---

### 4. Mixed Content Examples

**Product name:**
```
Café Latte — لاته
```

**Description with measurements:**
```
Espresso با شیر بخار داده‌شده و فوم نرم. 240ml
```

**Instagram handle (LTR):**
```
@cafe_example — @example_cafe
```

**Working hours:**
```
شنبه تا چهارشنبه: 8:00 — 22:00
```

---

### 5. Price Display in Menu Context

**Product card example:**
```
نام محصول: کاپوچینو
توضیحات: Espresso + شیر بخار + فوم
قیمت: ۱۲۵٬۰۰۰ تومان
```

**Table example:**
```
#  | نام          | قیمت (تومان)
۱  | اسپرسو       | ۹۵٬۰۰۰
۲  | لاته         | ۱۲۵٬۰۰۰
۳  | کاپوچینو     | ۱۳۵٬۰۰۰
۴  | موکا         | ۱۴۵٬۰۰۰
```

---

## How to Verify Visually

Since browser screenshots cannot be captured in this environment, open the file in a browser:

```bash
open theme-preview/dev-font-specimen.html
# or
xdg-open theme-preview/dev-font-specimen.html
```

**What to check:**
1. Persian digits (۰ ۱ ۲ ۳ ۴ ۵ ۶ ۷ ۸ ۹) should look different from Latin (0 1 2 3 4 5 6 7 8 9)
2. Prices should use Persian thousands separator (٬) not comma (,)
3. Text should be right-to-left (RTL)
4. Font should be YekanBakhFaNum (check DevTools → Computed → font-family)

---

## Technical Notes

- **File format:** YekanBakhFaNum.woff is actually TTF (header: 00010000)
- **CSS declaration:** `format('truetype')` (correct for TTF-in-woff wrapper)
- **font-display:** `swap` — fallback shown until Yekan Bakh loads
- **RTL:** `<html dir="rtl">` ensures correct text direction

---

**End of Font Specimen Report**
