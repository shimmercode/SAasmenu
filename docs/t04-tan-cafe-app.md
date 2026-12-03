# T04 — tan-cafe-app (Reference R2: Coffee App UI, Dribbble)

**Architecture:** hero banner → rounded icon chips → featured horizontal cards → vertical list → floating pill nav. Detail = tall tan header with product image overlapping into a white rounded sheet.
**Mode:** light, warm. **Tags:** روشن، کافه، اپلیکیشن‌گونه. **Best dataset:** Atelier Coffee (also works for Blackstone).
**Image kinds:** `photo` (cups on light neutral background, soft daylight, 1:1) + `cutout` for the detail view overlap.

## Intent
Friendly, soft, rounded café app. Warm caramel + cream, generous radii, tiny details (dots, chips). It must feel like a native app on mobile, and like a proper wide web page on desktop (NOT two phones side by side – that was only the reference's presentation).

## Tokens (approximate – sample from R2)
```
--c-bg:#FFFFFF   --c-surface:#FFFFFF   --c-surface-2:#F6EEE8
--c-hero:#CFAA8E (tan)   --c-chip:#EBD7C6   --c-accent:#C98A63 (terracotta text/borders)
--c-cta:#F2C58F (peach pill)   --c-ink:#3B2B24   --c-muted:#9B8C83   --c-line:#EFE6DF   --c-ok:#6AA47C
--r-sm:12  --r-md:18  --r-lg:28  --r-sheet:32  --r-pill:999
--sh-1:0 6px 18px rgba(120,80,50,.10)   --sh-2:0 14px 34px rgba(120,80,50,.16)
```
Type (Yekan Bakh, weight 400 only → hierarchy by size/colour): hero title 28/1.4 ink on tan; section title 20 ink; card name 16 ink; desc 13 muted; price 15 accent; chip label 12.

## Mobile wireframe 390×844 (RTL as rendered)
```
┌────────────────────────────────┐
│▓▓▓▓▓▓▓ TAN HERO h≈210 ▓▓▓▓▓▓▓▓│  radius-bottom 28
│ [info]                  [logo] │
│  امروز چی میل دارید؟   ┌─────┐ │  title 28, right-aligned
│  [مشاهده منو] (peach)   │cover│ │  cover = real photo masked in
│  ● ○ ○ ○ (dots)         │blob │ │  organic blob, overflow top
├────────────────────────────────┤
│ (▢)  (▢)  (▢)  (▢)  (▢)  ←scroll│  chips 56×56 r18, SVG icon
│ گرم  سرد  چای  اسموتی  صبحانه  │  label 12; active: accent ring
│                                │
│ پیشنهاد ویژه             همه ›  │  section header
│ ┌──────────┐ ┌──────────┐ → scroll
│ │  photo   │ │  photo   │      │  card 150w, r24, photo r18 1:1
│ │ Americano│ │ کارامل…  │      │
│ │ توضیح کوتاه ۲ خط      │      │
│ │ ۱۵۰٬۰۰۰ ›              │      │  small chevron (details), no “+”
│ └──────────┘ └──────────┘      │
│ قهوه گرم                       │  category title 20
│ ┌ [img 88 r16] نام            │  list row, divider hairline
│ │               توضیح ۲ خط   │
│ │               ۱۲۰٬۰۰۰       │
│ … (all products, ≥10 / category)│
├────────────────────────────────┤
│ ╭ منو · دسته‌ها · اطلاعات · تماس ╮│ floating white pill, r28, sh-2
└────────────────────────────────┘   active item: tan icon bubble
```
Rules: chips icons are a custom SVG set (bean, iced-cup, tea-glass, smoothie, croissant, cake, burger, steak, fries, pasta, sauce, soda) – no emoji. Category chips drive scroll-spy and sticky chip bar after hero scrolls away.

## Desktop wireframe 1440×900
```
┌ top bar: logo · [منو][دسته‌ها][اطلاعات][تماس]              [search] ┐
├─────────────────────────────────────────────────────────────────────┤
│ ▓▓▓▓▓▓▓▓▓▓▓▓▓ TAN HERO FULL-WIDTH h≈360 ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓│
│  امروز چی میل دارید؟  [مشاهده منو]            ┌──── cover photo ───┐│
│  intro text (max 460)                          │ organic blob mask  ││
├─────────────────────────────────────────────────────────────────────┤
│  (▢) (▢) (▢) (▢) (▢) (▢)     chips centred, 72px, sticky on scroll  │
│  پیشنهاد ویژه      ┌────┐┌────┐┌────┐┌────┐  4 featured cards      │
│  قهوه گرم          ┌────┐┌────┐┌────┐┌────┐  grid 4 cols, gap 24   │
│                    │card││card││card││card│  card = photo + text   │
│                    └────┘└────┘└────┘└────┘                         │
│  …each category as a section with title + 4-col grid…               │
│  footer: venue info, map link, phone, social                        │
└─────────────────────────────────────────────────────────────────────┘
Detail on desktop: centered two-pane modal 880×560: right = tan pane (name, desc, price, product image overlapping into the white pane); left = white pane with ingredients / allergens / variants / gallery.
```

## Detail (mobile = bottom sheet 92% height)
```
┌ tan header ───────────────┐
│ [←]            [share]    │
│ Oreo Latte  (title 24)    │   product image 170px, overlapping the sheet
│ short description         │   top edge on the left (RTL: image on left)
│ ۲۸٬۰۰۰ تومان (price)       │
├╌╌╌╌ white sheet r32 ╌╌╌╌╌╌┤
│ مواد تشکیل‌دهنده  [chips]  │
│ مواد حساسیت‌زا  [icon+label]│
│ وضعیت: ● موجود             │
│ اندازه‌ها: [ریگولار][لارج +۳۰٬۰۰۰]  ← read-only pills
│ گالری: [▢][▢][▢]→ lightbox │
└───────────────────────────┘
```
No quantity, no total bar, no order button. A sheet footer may show «بستن».

## Signature details (must be present)
carousel dots on hero · overlapping product image on detail · rounded-square chips · soft peach CTA pill that scrolls to menu (not an order) · floating pill nav.

## Imagery
Light, creamy, daylight photos; 1:1; cups on pale surfaces; cutouts for detail overlap (fallback: photo masked to rounded square, but then image must still overlap the header edge).

## Acceptance checks (T04-specific)
- Hero uses a real photo (venue cover), no placeholder illustration/SVG girl.
- Chip icons are SVG, zero emoji.
- Detail sheet exists and shows ingredients, allergens, availability, gallery.
- All 60+ Atelier products render with correct photos; list scrolls smoothly; scroll-spy works.
- Desktop is a true wide layout (4-col grid), no phone frame.
