# T07 — color-bands (Reference R5: full-bleed colour stripes)

**Architecture:** home = stack of full-width horizontal bands (one per category). Each band: big category name + cut-out plate cropped off one edge, alternating sides. Tap a band → category page.
**Mode:** light/colourful. **Tags:** روشن، رنگارنگ، پوسترگونه، کافه، رستوران. **Both datasets work (6–7 categories = 6–7 bands).**
**Image kinds:** `cutout` (REQUIRED, real background-removed plates/cups with soft shadow) + `photo` for product lists.

## Intent
Bold, graphic, instantly scannable. The home screen is the menu's "table of contents" as a poster of stripes. Strong colour blocks, no card chrome.

## Tokens
```
Band palette (cycle, sample from R5): #F9C98E peach · #FFFFFF white · #EF9F52 orange · #F6EFF0 blush · #6FCF9F mint · #262C37 charcoal
--c-ink:#2C3442 (on light bands)  --c-ink-inverse:#FFFFFF (on charcoal band)
--c-bg:#FFFFFF  --c-line:rgba(0,0,0,.08)
--r-lg:0 (bands are square)  product rows r20
Band height: 120 (mobile) · 220 (desktop) · expanded header 72
```
Type: band label Persian 28 (mobile) / 44 (desktop), colour ink; under it a small Latin subtitle `lang=en` UPPERCASE with `letter-spacing:.35em` (Latin only!), 11px. Persian text never tracked.

## Mobile wireframe 390×844 — Home
```
┌────────────────────────────────┐
│ ☰ (info drawer)   logo   🔍(SVG)│  56px, charcoal or transparent over first band
├────────────────────────────────┤
│▓▓▓ PEACH ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓│ 120
│      صبحانه          ╭─────╮   │  cutout plate overflowing the edge
│    B R E A K F A S T │ ◐◐◐ │›  │  (cropped 30–40% off-screen)
├────────────────────────────────┤
│ ░░ WHITE ░░░░░░░░░░░░░░░░░░░░░│
│ ╭─────╮      پاستا            │  image on opposite side now
│ │ ◐◐◐ │      P A S T A        │
├────────────────────────────────┤
│▓▓▓ ORANGE ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓│  … blush, mint, charcoal, repeat
```
## Category page (after tap) — band shrinks into sticky header
```
┌ sticky band 72 (same colour, name, back arrow ›, cutout small) ┐
│ tinted background (band colour at 12% opacity)                  │
│ ┌─────────────────────────────────────────────┐                │
│ │ (◯ photo 72)  نام محصول                       │ rows 96 high,   │
│ │               توضیح ۲ خط                     │ white r20, sh-1 │
│ │               ۱۲۰٬۰۰۰ تومان      [›]          │                │
│ └─────────────────────────────────────────────┘                │
│ …all products (≥10)…                                            │
└─────────────────────────────────────────────────────────────────┘
Transition: band height animates 120→72 (≤300ms, reduced-motion = instant), URL hash `#c-<category-id>`.
```
## Desktop 1440×900
Bands full-viewport width, height 220–260, text block centred inside a 1100 container, plate crop large (360px) hugging the viewport edge; 6–7 bands scroll vertically. Category page: sticky shrunk band + 3-column product grid (cards: photo circle 96 + text), side anchor list.
Info drawer (☰) slides from the start edge: address, hours, phone, social.

## Detail
Mobile bottom sheet, colour-matched header strip in the band colour; large cutout 200px overflowing the sheet top; ingredients, allergens, status, gallery. Desktop modal centred.

## Signature details
alternating cropped plate cut-outs · letter-spaced Latin subtitles · colour cycle · band-to-header transition · zero cards on the home screen.

## Acceptance
- Every category has a REAL transparent cut-out (generated/provided). If cutouts cannot be produced, list them in MISSING-IMAGES.md; do not substitute rectangles or emoji.
- Colour contrast of label on each band ≥ AA (white on mint fails → use ink).
- Home shows ONLY bands (no cards, no tabs).
- Works with 6 and 7 categories (palette cycles, no two adjacent identical colours).
