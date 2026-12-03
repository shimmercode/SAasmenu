# T11 — lumiere (Reference R9: Modern European fine dining poster)

**Architecture:** airy poster-like composition. Round white plates with thin hand-drawn rings, deliberately zig-zagged, with generous whitespace. Dish name large, short gold underline, small description, gold price.
**Mode:** light, minimal, luxury. **Tags:** روشن، مینیمال، لوکس، رستوران. **Best dataset:** Blackstone (steak/pasta/starters) — also fine for Atelier desserts.
**Image kinds:** `topdown` on pure white plates, bright, airy, minimal props, light textured white surface, 1:1 crop with plate centred.

## Intent
Restraint. Whitespace is a feature but the page must feel composed and rich, not empty: rings, gold hairlines, plates scale and stagger do the work.

## Tokens (sample from R9)
```
--c-bg:#F6F5F2 (very light warm white; add subtle texture)  --c-ink:#1F1F1F  --c-muted:#6F6A62
--c-gold:#B08D57  --c-ring:#CFC8BA  --c-line:#E4DFD5     container 1100
```
Type: venue mark: Latin wordmark `lang=en` uppercase tracking .4em 24px + Persian name beneath 14 muted + gold tagline 12; dish name 28 ink (large), underline 40×1 gold; description 12 muted line-height 2; price 16 gold. No tracking on Persian.

## Mobile wireframe 390×844 (one category per “page”)
```
┌────────────────────────────────┐
│          L U M I È R E         │  Latin wordmark centred
│   آشپزی مدرن اروپایی (gold)    │
│  پیش‌غذا  استیک  پاستا  دسر  →   │  text tabs, gold underline active
│                                │
│   ╭──────────────────╮         │
│  ◜│  PLATE ≈ 62% w   │◝        │  ring 1: imperfect hand-drawn SVG circle
│  ◟│  (top-down photo)│◞        │  ring 2 offset, 1px #CFC8BA
│   ╰──────────────────╯         │
│            نام غذا (28)         │  text block sits on the OPPOSITE side
│            ▬▬ (gold 40px)       │  of the plate, below it
│            توضیح ۳ خط           │
│            ۱۸۰٬۰۰۰              │
│                                │
│ ╭────────────────╮             │  next plate on the other side
│ │  PLATE         │             │
│ ╰────────────────╯  نام …      │
│                                │
│        ◯ emblem + tagline      │
│   [‹ دسته قبلی]  [دسته بعدی ›]  │
└────────────────────────────────┘
```
One category at a time keeps the whitespace composition; prev/next arrows move between categories with a soft cross-fade.

## Desktop 1440×900
```
container 1100, 2-column staggered (masonry offset 120px):
 start column items sit higher, end column lower
 plate 320 + rings, text beside the plate (not below)
 ┌────────────────────────────────────────────────────┐
 │ L U M I È R E  (centred)                           │
 │ ─── text tabs ───                                  │
 │   ◜PLATE◝  نام            نام      ◜PLATE◝          │
 │   ◟    ◞   ▬ توضیح         ▬ توضیح  ◟    ◞         │
 │            ۱۸۰٬۰۰۰                                  │
 │ (offset)       ◜PLATE◝ …                           │
 └────────────────────────────────────────────────────┘
```
## Detail
Full-page light overlay: huge plate (60vh) with rings, name 40, gold rule, description paragraph, ingredients as a line of dot-separated words, allergens as thin-line icons, status, gallery as small round thumbs. Close = thin ✕ (SVG).

## Signature details
imperfect SVG ring drawings (two per plate) · gold short rules · Latin wordmark with tracking · whitespace rhythm · prev/next category footer · circular emblem at bottom.

## Acceptance
- Rings are drawn SVG (slightly irregular, stroke 1px), not borders.
- No heavy boxes, cards or shadows anywhere. Only plates, rings, hairlines, type.
- All text legible on texture (contrast ≥ AA).
- Desktop stagger works with odd/even counts without large holes.
