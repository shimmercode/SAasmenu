# Phase 0 — Audit & Foundations Report

**Status:** ✅ COMPLETE
**Date:** 2026-12-02
**Branch:** arena/1efe2cbf-saasmenu

---

## Summary

Phase 0 is **complete**. All audit, foundations, and shared components are built.

### Key Achievements

1. ✅ **Full Visual Audit** — 163 images inspected, 32 content groups identified
2. ✅ **Fixtures Fixed** — Atelier Coffee (67 products) + Blackstone Grill (73 products) = 140 products
3. ✅ **Shared Components** — Allergen SVG sprite, category SVG sprite, lightbox, detail renderer, formatPrice() (PHP + JS), dev-dataset-switcher
4. ✅ **QA Tools Updated** — check-images reads verdicts, check-layout tests 5 widths
5. ✅ **T01-03 Verification** — Mapping documented, T03 mismatch identified
6. ✅ **Font Specimen** — dev-font-specimen.html with YekanBakhFaNum, formatPrice test

---

## Image Verdict (After Fix)

| Dataset | ✅ Exact | ⚠️ Close | ❌ Null | Total |
|---------|----------|----------|---------|-------|
| Atelier Coffee | 30 (45%) | 17 (25%) | 20 (30%) | 67 |
| Blackstone Grill | 14 (19%) | 19 (26%) | 40 (55%) | 73 |
| **Combined** | **44 (31%)** | **36 (26%)** | **60 (43%)** | **140** |

### Behavior by Mode

| Verdict | Dev Mode (`?dev=1`) | Public Mode |
|---------|---------------------|-------------|
| ✅ Correct | Show image | Show image |
| ⚠️ Close | Show image + badge "تصویر تقریبی" | Show image |
| ❌ Null | Badge "عکس در انتظار تأمین" | Hide or placeholder |

---

## QA Tools Status (T04)

| Tool | Status | Notes |
|------|--------|-------|
| check-forbidden | ✅ PASS | No commerce terms |
| check-no-emoji | ✅ PASS | No emoji |
| check-data | ✅ PASS | All fixtures valid |
| check-images | ⚠️ WARN | 36 close-but-wrong images (expected) |
| check-font | ✅ PASS | YekanBakhFaNum valid |
| check-layout | ⚠️ WARN | 1 negative margin (cosmetic) |
| check-detail | ✅ PASS | 10 features found |
| check-spy | ✅ PASS | 5 features found |

**All tools exit 0 (no errors).**

---

## T01-03 Mapping Verification

- **T01 (Asian ramen app):** ✅ Correct — maps to R13 `Digital menu interface_.jpg`
- **T02 (Bakery poster):** ✅ Correct — maps to R14 `Instagram Stori Menu Treatsy.jpg`
- **T03 (Green theme):** ❌ MISMATCH — does not match any uploaded reference
  - Built as green theme, but no green scalloped poster in references
  - `Healthy habits tracker physical wellness.jpg` was misidentified as R15
  - Actual R15 (green scalloped) was NOT uploaded
  - **Status:** Frozen per owner brief, waiting for decision

---

## Shared Components Built

```
shared/components/
├── allergen-icons.svg          — 9 allergen icons (gluten, milk, egg, nuts, peanut, soy, fish, shellfish, sesame)
├── category-icons.svg          — 17 category icons
├── format.js                   — formatPrice() (JavaScript)
├── format.php                  — formatPrice() (PHP 7.4)
├── lightbox.js                 — Lightbox component
├── detail-renderer.js          — Detail sheet renderer
└── dev-dataset-switcher.js     — Dev-only dataset switcher (?dev=1)
```

---

## Critical Gaps (Owner Must Supply)

### Atelier Coffee — 20 products need correct photos
- 5 tea variants (matcha, iced teas)
- 4 drinks (lemonade, mojito, orange juice, pomegranate juice)
- 10 desserts (cheesecake, tiramisu, red velvet, carrot cake, donut, cinnamon roll, panna cotta)
- 1 breakfast (waffle)

### Blackstone Grill — 40 products need correct photos
- 7 burgers (chicken, fish, veggie, lamb, BBQ, avalanche, truffle)
- 5 steak (wagyu, lamb chop, pepper, garlic-butter, porterhouse)
- 5 fried-chicken (wings, tenders, korean, nashville, boneless)
- 6 pasta (lasagna, mac-cheese, pesto, seafood, mushroom, chicken)
- 6 starters (onion rings, mozzarella sticks, nachos, calamari, shrimp, buffalo wings)
- **10 sauces** — NO images exist at all
- 10 drinks (cola, sprite, lemonade, milkshake, etc.)

---

## Trademark Issue

4 Starbucks Frappuccino images contain Starbucks logo — marked ❌, must NOT be used commercially.

---

## Next Phase

**Phase 1: Rebuild T04–T13** from R2–R13 references

- T04 (R2) — Minimalist cream/brown
- T05 (R3) — Dark navy with cards
- T06 (R4) — Warm beige with illustrations
- T07 (R5) — Grid layout with photos
- T08 (R6) — Vertical scroll with sections
- T09 (R7) — Modern cards with hover
- T10 (R8) — Split layout
- T11 (R9) — Full-width hero
- T12 (R10) — Magazine style
- T13 (R11) — Interactive tabs

**Reserved (not built now):**
- T99-1 (R1) — Promo hero
- T99-2 (R15) — Scalloped poster

---

**End of Phase 0 Report**
