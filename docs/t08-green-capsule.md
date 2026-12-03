# T08 — green-capsule (Reference R6: Resto App, deep green with vertical tabs)

**Architecture:** deep-green rounded header card with overlapping circles → vertical rotated category tabs on the screen edge → product rows (mustard square + green capsule) → bottom green pill bar with raised centre button.
**Mode:** light page, deep green UI. **Tags:** روشن، سبز، نوشیدنی، کافه، متمایز. **Best dataset:** Atelier (drinks) — works with Blackstone.
**Image kinds:** `cutout` (REQUIRED, product overflowing the top of its square) + `photo` for detail.

## Intent
Playful, organic, confident. Layered shapes (circles, capsules, curved tabs) instead of cards. Deep forest greens with an earthy mustard.

## Tokens (sample from R6)
```
--c-bg:#FFFFFF  --c-green:#4A6B47  --c-green-dark:#2F4A33  --c-sage:#8A9A70  --c-mustard:#9C8450
--c-cream:#F4EFE2  --c-ink:#1F2B22  --c-on-green:#FFFFFF  --c-muted-on-green:#D6E0D1  --c-line:rgba(0,0,0,.08)
--r-capsule:64 (pill end)  --r-tab:36  --r-md:20
--sh-1:0 10px 22px rgba(31,43,34,.18)
```
Type: greeting 28 on-green; sub 14 muted-on-green; product name 18 on-green; price 16 on-green; tab label 16 (rotated).

## Mobile wireframe 390×844 (RTL as rendered: tabs on the RIGHT)
```
┌────────────────────────────────┐
│ ╭────────── GREEN HEADER r32 ─╮│  one concave notch at bottom-start corner
│ │ (i)           ◯◯ 3 circles   ││  circles: dark green / sage / mid, overlapping
│ │ خوش آمدید به آتلیه            ││  greeting 28
│ │ جملهٔ کوتاه معرفی…            ││
│ │                  tagline/hours││
│ ╰─────────────────────────────╯│
│┃ ┌────────────┐╭─────────────╮ ││
│┃ │ mustard sq │ │ نام محصول    │ ││  capsule: radius 0 64 64 0 (mirrored)
│┃ │ [cutout]   │ │ ۱۲۰٬۰۰۰ تومان │ ││
│┃ │ overflows  │ │ ◔◔ allergens [›]││  small round “details” button (grey-green)
│┃ └────────────┘╰─────────────╯ ││
│┃  vertical tabs (rotated 90°):   ││
│┃  «قهوه گرم» «قهوه سرد» «چای»…  ││  each tab: green, bulging curve toward
│┃  active tab: lighter + protrudes││  content; active has white inner edge
├────────────────────────────────┤
│ ╭ green pill: [خانه][اطلاعات]  (◉)  [تماس][اینستا] ╮│ centre raised circle = «دسته‌ها»
└────────────────────────────────┘   opens full category sheet (grid of tabs)
```
Tabs are a sticky vertical rail (width 72) with internal scroll; many categories scroll inside the rail. Product list scrolls beside it.

## Desktop 1440×900
```
┌ header card full width (radius 40, circles at start) ──────────────┐
├ tab rail 220 (sticky, rotated labels become horizontal bulged tabs) ┬ product list 2 columns of capsule rows ┐
│ (vertical tabs, active protrudes toward content)                   │ ┌[sq+cutout]╭capsule╮┐ ┌[sq]╭capsule╮┐ │
└────────────────────────────────────────────────────────────────────┴────────────────────────────────────────┘
Desktop tabs: still vertical on the start edge, labels horizontal (no rotation) for readability.
```
## Detail
Sheet slides from the end edge (mobile: bottom): green header with large cutout overlapping a cream sheet; name 24, price; ingredients as mustard chips; allergens icon row; status; gallery; variants read-only.

## Signature details
three overlapping circles in header · notch in header corner · curved vertical tabs · capsule cards with large radius end · product cutout overflowing its mustard square · raised centre button.

## Acceptance
- No plus/add buttons, no wallet/profile/logout/cart, no ratings.
- Cutouts are genuine; product pokes above the square by ≥ 24px.
- Rotated tab text is legible (Persian reads top→bottom with correct rotation; verified in screenshot).
- Greens sampled from the reference, mustard not saturated yellow.
