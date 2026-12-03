# T12 — periwinkle-grid (Reference R10: Restaurant UX/UI, pale blue card grid)

**Architecture:** pale-blue canvas, pill filters, search, grid of horizontal white cards (photo on one side, text on the other).
**Mode:** light, cool. **Tags:** روشن، آبی، رستوران، شبکه‌ای، کاربردی. **Best dataset:** Blackstone (many items) — works with Atelier.
**Image kinds:** `photo` — top-down plates on varied backgrounds are fine, but crops must be tall-ish (3:4) to fit the card's photo side.

## Intent
Practical, dense, readable. A clean information-rich grid for large menus; the colour (periwinkle + orange) is fresh and quick.

## Tokens (sample from R10)
```
--c-bg:#DDE6F4  --c-surface:#FFFFFF  --c-ink:#101828  --c-muted:#667085  --c-accent:#F28C28 (orange: sub-label, active, price)
--c-pill:#FFFFFF  --c-pill-active-bg:#101828 --c-pill-active-ink:#FFFFFF  --c-line:#C8D3E8  --c-ok:#2EAF7D  --c-off:#98A2B3
--r-card:22  --r-photo:18  --r-pill:999   --sh-1:0 6px 18px rgba(30,50,90,.08)
```
Type: card title 17 ink; sub-label 13 orange (category/tag); meta 12 muted; price 16 ink; filter pill 14.

## Mobile wireframe 390×844 (single column of horizontal cards)
```
┌────────────────────────────────┐
│ [logo] Blackstone Grill   [i]  │
│ ┌─────────────────────┐ ┌───┐  │
│ │ جستجو در منو… (SVG)  │ │ ≡ │  │  search 44, filter btn
│ └─────────────────────┘ └───┘  │
│ ( همه )(برگر)(استیک)(مرغ)→      │  pills, sticky, active dark
│ ┌────────────────────────────┐ │
│ │ ┌──────┐ برگر دبل چدار     │ │  card: photo on START side 40% width,
│ │ │ photo│ برگرهای تخصصی (orange)│ │  inset 6px r18, full card height
│ │ │ 3:4  │ ۲ ماده اول · ◔◔     │ │  meta = first ingredients + allergens
│ │ │      │ ● موجود  ۳۲۰٬۰۰۰    │ │  availability dot + price bottom
│ │ └──────┘                    │ │
│ └────────────────────────────┘ │
│ … cards (gap 12)               │
└────────────────────────────────┘
```
Breakpoints: <600 → 1 column; 600–1023 → 2 columns; ≥1024 → 3 columns (as in the reference).

## Desktop 1440×900
```
┌ top bar: logo · search (wide) · filters · [اطلاعات] ────────────────┐
│ ( همه )( برگر )( استیک )( مرغ ) … sticky pill row                   │
│ ┌────card────┐ ┌────card────┐ ┌────card────┐                       │
│ │[photo][txt]│ │[photo][txt]│ │[photo][txt]│   3 cols, container 1200 │
│ └────────────┘ └────────────┘ └────────────┘                       │
│ … sections by category with title rows, count badges                │
└─────────────────────────────────────────────────────────────────────┘
Detail on desktop: right-side drawer 560 (large photo top, info below). Mobile: bottom sheet.
```
## Filter sheet
Toggle «فقط موجود»; allergen exclusion checkboxes; clear/apply. Search filters in place (names + ingredients).

## Signature details
pale-blue canvas · white rounded cards with inset side photo · orange sub-labels · pill filters · dense but airy meta lines · count badges per category.

## Acceptance
- Photo is inset (6px) with its own radius, full card height, never stretched (object-fit cover; faces of dishes centred).
- No “+” buttons, no ratings, no times; the real data fills meta.
- 3-col desktop grid aligns at all breakpoints; no card height jumps (use consistent line clamps: title 1, meta 2).
