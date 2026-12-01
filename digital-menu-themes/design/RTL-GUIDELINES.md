# RTL-GUIDELINES.md

## Rules

1. Pages are `<html lang="fa" dir="rtl">` for Persian.
2. Use logical CSS properties everywhere: `margin-inline`, `padding-inline`,
   `inset-inline`, `border-inline`, `text-align: start`. No layout `left/right`.
3. No letter-spacing on Persian text (breaks joined glyphs).
4. Persian line heights: 1.35 tight / 1.7 normal / 1.9 relaxed.
5. Protect Latin content (phone, URL, brand) with `<bdi dir="ltr">` or `.dm-ltr`.
6. Persian numerals via `Intl.NumberFormat("fa-IR")` + تومان symbol.
7. Icons: directional arrows mirror via `.dm-icon-directional`; clock/phone/cart do not mirror.
8. Category nav uses native scrolling (scroll-snap) — RTL-safe by default.
9. Test: long Persian names, mixed FA/EN text, half-space, punctuation, 320px width.
