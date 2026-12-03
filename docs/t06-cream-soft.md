# T06 — cream-soft (Reference R4: Creamy Neumorphic)

**Architecture:** big two-line heading (gold accent word) → inset search pill → big featured card with dots → 4 pill category tiles → thumbnail list → floating pill bar.
**Mode:** light, warm neumorphic. **Tags:** روشن، کافه، نرم و مینیمال. **Best dataset:** Atelier (brunch/desserts shine) — works with Blackstone.
**Image kinds:** `photo` — warm bright natural light, linen/wood props, 3:2 for featured, 1:1 thumbs.

## Intent
Soft, tactile, premium-calm. Everything looks gently raised from or pressed into a cream surface. Accessibility trap: neumorphism has poor contrast → keep ink dark and use shadows only for shape, never for text legibility.

## Tokens (sample from R4)
```
--c-bg:#F6EEDE  --c-surface:#F6EEDE  --c-ink:#2C1F16  --c-muted:#A4957E  --c-accent:#F2C14E (gold)  --c-accent-ink:#3A2A10
--sh-raised: 8px 8px 20px rgba(196,174,134,.45), -8px -8px 20px rgba(255,255,255,.95)
--sh-inset: inset 5px 5px 12px rgba(196,174,134,.40), inset -5px -5px 12px rgba(255,255,255,.9)
--r-md:22 --r-lg:32 --r-pill:999
```
Gold active state: fill gold + soft glow `0 8px 20px rgba(242,193,78,.45)`.
Type: hero heading 40/1.4 ink with ONE word in gold; sub 16 muted; card title 20; list name 16; meta 13 muted.

## Mobile wireframe 390×844
```
┌────────────────────────────────┐
│ (venue logo bubble raised)  🍃 │  botanical leaf PNG/SVG, corner, subtle
│ بیایید چیزی خوشمزه              │  heading, 2 lines, last word gold
│ بنوشیم.                         │
│ همین امروز منوی ما را ببینید    │
│ ╭ 🔍 جستجوی منو…        ≡ ╮    │  inset pill 56 (SVG icons)
│ ┏━━━━━━━━━━━━━━━━━━━━━━━━━┓   │
│ ┃ [ FEATURED PHOTO 3:2 r24 ]┃   │  raised card r32
│ ┃ نام محصول ویژه             ┃   │
│ ┃ ⏱ ملایم · ☕ گرم   [info◯]  ┃   │  meta chips from data (no time/difficulty
│ ┃        ▬ ● ○ ○ (dots)      ┃   │  unless in data); round info button
│ ┗━━━━━━━━━━━━━━━━━━━━━━━━━┛   │
│ ┌────┐ ┌────┐ ┌────┐ ┌────┐   │  4 tiles r22, SVG line icon + label
│ │گرم │ │سرد │ │چای │ │کیک │   │  active = gold fill; others raised
│ └────┘ └────┘ └────┘ └────┘   │  (scroll horizontally if >4)
│ محبوب‌ترین‌ها            همه ›  │
│ ┌────────────────────────────┐ │  list row raised r24
│ │[img72 r18] نام        [›]  │ │
│ │            meta · ۱۲۰٬۰۰۰  │ │
│ └────────────────────────────┘ │
├────────────────────────────────┤
│ ╭──── منو · دسته‌ها · جستجو · اطلاعات ──╮│ floating pill, raised, active=gold bubble
└────────────────────────────────┘
```
## Desktop 1440×900
```
12-column grid, container 1200
┌ col 1–5 ───────────────────┬ col 6–12 ─────────────────────────────┐
│ heading (56px) + sub        │ featured carousel (big raised card)    │
│ search pill                 │ ──────────────────────────────────────│
│ category tiles 2×3 grid     │ list grid 2 columns of raised rows      │
│ venue info raised card      │ (sticky left column while right scrolls)│
└─────────────────────────────┴───────────────────────────────────────┘
Floating bar becomes a centred top pill nav (sticky).
```
## Detail
Mobile: raised sheet from bottom (r32), photo 3:2 raised, then inset chip groups for ingredients, raised icons for allergens, inset status pill. Desktop: centred raised modal 820 wide, photo left, info right.

## Signature details
dual-shadow neumorphism (raised & inset) · gold accent word in heading · carousel dots · botanical corner leaves (subtle, real PNG/SVG, low opacity) · floating pill bar.

## Acceptance
- Text contrast ≥ AA (check ink on cream, muted on cream ≥ 4.5 for body sizes; use ink for essential text).
- Raised/inset shadows consistent (single light source: top-start).
- No bookmark/profile/“saved”. Featured carousel works with swipe + dots.
- Screenshots: no flat/boring default cards anywhere.
