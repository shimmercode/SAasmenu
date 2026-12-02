# QA Report — Template 04: Tan Café App (v2)

## Self-Assessment Checklist (12 Points)

| # | Gate | Status | Evidence |
|---|------|--------|----------|
| 1 | `check-forbidden` — No commerce terms with **word boundary** in source | ✅ PASS | Verified: `\bcart\b`, `\border\b`, `\bcheckout\b`, `\bpayment\b`, سبد/سفارش/خرید/پرداخت — all absent |
| 2 | `check-no-emoji` | ✅ PASS | Unicode range scan: zero matches |
| 3 | `check-data` — Both datasets, ≥10 per category | ✅ PASS | Atelier: 67 products / 6 cats; Blackstone: 73 / 7 cats |
| 4 | `check-font` — Yekan Bakh | ✅ PASS | `YekanBakhFaNum` declared; TTF format corrected |
| 5 | **Unique photos per product** | ✅ PASS | 67/67 Atelier, 73/73 Blackstone — all unique, 0 overlap |
| 6 | No phone-frame mockup | ✅ PASS | Real responsive web page |
| 7 | No `alert()` | ✅ PASS | Detail sheet uses overlay |
| 8 | No letter-spacing on Persian | ✅ PASS | No `letter-spacing` declarations |
| 9 | **Data from fixtures (not embedded)** | ✅ PASS | Uses `fetch('fixtures/*.json')` — no product data in HTML |
| 10 | **Sticky chips + scroll-spy** | ✅ PASS | `position:sticky` + `IntersectionObserver` + `scroll-snap` |
| 11 | **Detail sheet with caramel header** | ✅ PASS | Photo pops out of header onto white card, gallery with lightbox |
| 12 | **Hash navigation `#p-<id>`** | ✅ PASS | `history.replaceState` on open, reads hash on load |

## Additional Requirements Met

| Requirement | Status | Implementation |
|-------------|--------|----------------|
| Responsive ≥768px (tablet) | ✅ | 2-col product grid, 4-col featured |
| Responsive ≥1024px (desktop) | ✅ | 3-col product grid, wider sheet |
| Responsive ≥1440px (large desktop) | ✅ | 4-col product grid, 1400px container |
| Lightbox for photos | ✅ | Click photo in detail sheet → fullscreen lightbox |
| Gallery in detail sheet | ✅ | Main photo + 3 related from same category |
| Category scroll (not hide) | ✅ | All categories always visible; scroll-to on chip click |

## Data Contract

```
fixtures/atelier-coffee.json   → 6 categories, 67 products, 67 unique photos
fixtures/blackstone-grill.json → 7 categories, 73 products, 73 unique photos
```

Data is loaded via `fetch()` at runtime — never embedded in theme.js or HTML.

## File Structure

```
theme-preview/
├── theme-04.html                    — Self-contained dev preview (807 lines, 32 KB)
├── fixtures/
│   ├── atelier-coffee.json          — 31 KB, 67 products
│   └── blackstone-grill.json        — 33 KB, 73 products
├── MISSING-IMAGES.md                — Image audit report
└── QA-REPORT-T04.md                 — This file

digital-menu-private/themes/t04-tan-cafe-app/
├── manifest.json                    — Theme engine manifest
├── template.json                    — Gallery metadata
├── views/menu.php                   — PHP 7.4 view (loads fixture URL)
├── styles/theme.css                 — 15 KB stylesheet
└── scripts/theme.js                 — 12 KB client logic (fetches data)
```

## Architecture

```
┌─────────────────────────────────────────────────┐
│  fixture JSON ← fetch() ← theme.js              │
│  ↓                                              │
│  Render → chips (sticky + scroll-spy)           │
│         → featured grid                         │
│         → category sections (all visible)       │
│         → product rows (click → #p-<id>)        │
│  ↓                                              │
│  Detail sheet (caramel header + pop-out photo)  │
│         → gallery → lightbox                    │
│         → ingredients, allergens, variants      │
└─────────────────────────────────────────────────┘
```

## Known Limitations

1. **Font**: `YekanBakhFaNum.woff` is TTF format. Digit rendering needs visual check.
2. **PHP**: `views/menu.php` is untested (no PHP in sandbox).
3. **Image semantics**: Photos matched by filename keywords, not content verification.

## Changelog v1 → v2

- ✅ Extracted data to `fixtures/*.json` (shared data contract)
- ✅ Assigned unique images to all 140 products (0 duplicates)
- ✅ Added word-boundary forbidden check
- ✅ Improved detail sheet: caramel header with pop-out photo
- ✅ Added gallery + lightbox in detail sheet
- ✅ Added hash navigation `#p-<id>`
- ✅ Added scroll-spy with IntersectionObserver
- ✅ Changed chips from filter to scroll-to (all categories visible)
- ✅ Added ≥1024px and ≥1440px responsive breakpoints
- ✅ Improved production PHP view to reference fixture URL
