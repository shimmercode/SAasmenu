# T05 — midnight-grid (Reference R3: Dark Mode Food App)

**Architecture:** sticky search+filter → circular category chips → 2-column photo cards with dark info panel → in-page bottom nav.
**Mode:** dark. **Tags:** تیره، رستوران، فست‌فود، اپلیکیشن‌گونه. **Best dataset:** Blackstone Burger & Grill.
**Image kinds:** `photo` — dark moody, top-down or 45°, dark slate/wood surfaces, rich highlights, 4:3 crop.

## Intent
Cinematic dark UI where the food photos glow. High-contrast photos on charcoal surfaces, minimal chrome.

## Tokens (sample from R3)
```
--c-bg:#1B1D22  --c-surface:#262930  --c-surface-2:#2F333B  --c-ink:#F3F4F6  --c-muted:#9AA0AB
--c-accent:#F5A524 (amber: price, active chip ring)  --c-line:#363A43  --c-ok:#4CC38A  --c-off:#6B7280
--r-sm:10 --r-md:16 --r-lg:22 --r-pill:999   --sh-1:0 10px 24px rgba(0,0,0,.35)
```
Type: name 16, price 15 amber, meta 12 muted, section 20. No weights beyond 400; contrast by colour/size.

## Mobile wireframe 390×844
```
┌────────────────────────────────┐
│ [logo]  Blackstone Grill   [i] │  slim top row 56
│ ┌──────────────────────┐ ┌──┐ │
│ │ 🔍 جستجو در منو…      │ │≡ │ │  search 48 r16 + filter btn (SVG icons!)
│ └──────────────────────┘ └──┘ │  (the 🔍 shown is an SVG icon, not emoji)
│  ◯    ◯    ◯    ◯    ◯  →scroll│  circles 64, REAL photo crop of the
│ برگر استیک مرغ پاستا پیش‌غذا … │  category's first product, ring on active
│ ┌──────────┐ ┌──────────┐      │
│ │  photo   │ │  photo   │      │  card: photo 4:3 (r16 top)
│ ├──────────┤ ├──────────┤      │
│ │ نام       │ │ نام       │      │  panel surface-2
│ │ ◔گلوتن ◔لبنیات │ ...         │  tiny allergen SVG icons
│ │ ● موجود  ۳۲۰٬۰۰۰│            │  availability dot + price amber
│ └──────────┘ └──────────┘      │
│  … infinite list of the active   │
│    category, then next category  │
├────────────────────────────────┤
│  منو · دسته‌ها · جستجو · اطلاعات │  bottom bar, in-page anchors only
└────────────────────────────────┘
```
Filter sheet (bottom): toggles «فقط موجود»; allergen exclusion checkboxes (hide products containing selected allergens); «اعمال». Search is instant client-side.

## Desktop 1440×900
```
┌ left rail 280 (sticky) ──┬──────────────────────────────────────────┐
│ logo + venue             │ [search ......................] [filters] │
│ search                    │ 3–4 col grid, cards as above              │
│ vertical category list    │ ┌────┐┌────┐┌────┐┌────┐                  │
│  (photo thumb + name)     │ │    ││    ││    ││    │                  │
│ info: hours/phone/social  │ └────┘└────┘└────┘└────┘ …                 │
└──────────────────────────┴──────────────────────────────────────────┘
Detail: right-side drawer 520px with large hero photo (gradient to surface), then info blocks.
```

## Detail (mobile = full-screen sheet)
Hero photo 4:3 full-bleed with bottom gradient; back arrow top-left (RTL: top-right); name 24, price amber; blocks: description, ingredients chips, allergens (icon+label), status, gallery strip, variants (read-only).

## Signature details
Circular photo category chips · amber accents only (one accent colour) · glow-free dark surfaces (no pure black) · soft shadows · bottom in-page nav.

## Acceptance
- Category chips use real photos, no emoji, no pizza-slice icons.
- No ratings/stars/delivery time/profile tab.
- Search + allergen filter actually work and are tested (executed).
- Photos are visually consistent (dark, moody); no bright white-background photos in this theme.
