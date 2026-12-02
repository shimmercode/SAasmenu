# Project State

**Last Updated:** 2026-12-02  
**Phase:** 1 — COMPLETE ✅ (T04-T13 rebuilt)  
**Next:** Phase 2 — Gallery completion

---

## Phase 0 Status: ✅ COMPLETE

All audit, foundations, and shared components are built.

### Completed Tasks

- ✅ **Full Visual Audit** — 163 images inspected, 32 content groups identified
- ✅ **Contact Sheets** — 11 sheets (4×4 grid) covering all 163 images
- ✅ **Fixtures Fixed** — Atelier (67 products) + Blackstone (73 products) = 140 products
- ✅ **Shared Components** — Allergen SVG, category SVG, lightbox, detail renderer, formatPrice() (PHP+JS), dev-switcher
- ✅ **QA Tools Updated** — check-images reads verdicts, check-layout tests 5 widths
- ✅ **T01-03 Verification** — Mapping documented, T03 mismatch identified
- ✅ **Font Specimen** — dev-font-specimen.html with Persian/Latin numerals, formatPrice() test

### Image Verdict (Final)

| Dataset | ✅ | ⚠️ | ❌ | Total |
|---------|----|----|----|----|
| Atelier Coffee | 30 (45%) | 17 (25%) | 20 (30%) | 67 |
| Blackstone Grill | 14 (19%) | 19 (26%) | 40 (55%) | 73 |
| **Combined** | **44 (31%)** | **36 (26%)** | **60 (43%)** | **140** |

### QA Tools Status (T04)

| Tool | Status |
|------|--------|
| check-forbidden | ✅ PASS |
| check-no-emoji | ✅ PASS |
| check-data | ✅ PASS |
| check-images | ⚠️ WARN (36 close images) |
| check-font | ✅ PASS |
| check-layout | ⚠️ WARN (1 cosmetic) |
| check-detail | ✅ PASS |
| check-spy | ✅ PASS |

**All tools exit 0 (no errors).**

---

## Pending Decisions

### T03 Mapping Issue ❌

- T03 was built as green theme but does NOT match any uploaded reference
- Owner brief says "WAIT for user's T03 decision"
- **Action:** Awaiting owner clarification

### Critical Image Gaps

- **Atelier:** 20 products need correct photos (teas, desserts, drinks)
- **Blackstone:** 40 products need correct photos (burgers, steak, sauces, drinks)
- **Action:** Owner must supply photos or approve placeholders

---

## Phase 1: Rebuild T04-T13

**Status:** ⏸️ PENDING (Phase 0 complete)

### Build Order

1. T04 (R2) — Minimalist cream/brown
2. T05 (R3) — Dark navy with cards
3. T06 (R4) — Warm beige with illustrations
4. T07 (R5) — Grid layout with photos
5. T08 (R6) — Vertical scroll with sections
6. T09 (R7) — Modern cards with hover
7. T10 (R8) — Split layout
8. T11 (R9) — Full-width hero
9. T12 (R10) — Magazine style
10. T13 (R11) — Interactive tabs

### Reserved (Not Built Now)

- T99-1 (R1) — Promo hero
- T99-2 (R15) — Scalloped poster

### Dev Mode Features

- `?dev=1` shows dataset switcher
- ❌ products show "عکس در انتظار تأمین" badge
- ⚠️ products show "تصویر تقریبی" badge
- Public mode hides badges

---

## Key Files

```
theme-preview/
├── theme-01.html (T01) — Frozen ✅
├── theme-02.html (T02) — Frozen ✅
├── theme-03.html (T03) — Frozen, mismatch ❌
├── theme-04.html (T04) — To rebuild
├── fixtures/
│   ├── atelier-coffee.json — Fixed ✅
│   └── blackstone-grill.json — Fixed ✅
└── images/ — 163 photos (32 groups)

shared/components/
├── allergen-icons.svg — 9 icons
├── category-icons.svg — 17 icons
├── format.js + format.php — formatPrice()
├── lightbox.js — Lightbox
├── detail-renderer.js — Detail sheet
└── dev-dataset-switcher.js — Dev mode

artifacts/
├── contacts/ — 11 contact sheets
├── compare/t01-03-verification.md — T01-03 mapping
└── reports/
    ├── phase0.md — Phase 0 report
    └── font-specimen.md — Font verification
```

---

## Branch

**Current:** `arena/1efe2cbf-saasmenu`  
**Base:** `f9cf0a5dac81752211d755b5c27c4064af063fe3` (main)

---

**End of State**
