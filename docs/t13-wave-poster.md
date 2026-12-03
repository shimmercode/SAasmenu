# T13 — wave-poster (Reference R12: brown/cream wavy-split poster)

**Architecture:** poster pages. A dark-brown organic wave runs down the page and splits it: dark zone = cut-out product photos with name+price; cream zone = text list (name, 2–3 line description, price, small thumbnail). Rotated category words follow the wave.
**Mode:** light/warm with a dark zone. **Tags:** روشن، گرم، پوسترگونه، کافه، دسر. **Best dataset:** Atelier Coffee.
**Image kinds:** `cutout` (REQUIRED, real transparent product photos; NOT illustrations) for the dark zone; `photo` / small round `topdown` for list thumbnails.

## Intent
A charming, handmade-feeling printed poster brought to the screen. Strong two-zone composition and a curvy divider; warm cocoa on cream.

## Tokens (sample from R12)
```
--c-bg:#FFF1DF (cream)  --c-brown:#6B4B3E  --c-brown-dark:#523830  --c-ink:#5A4036  --c-muted:#8C6F62
--c-tag-bg:#6B4B3E --c-tag-ink:#FFFFFF  --c-line:rgba(107,75,62,.18)   page backdrop on desktop: #EBD9C2
--r-pill:999  --r-md:18      poster width: 100% (mobile) · 960 (desktop)
```
Type: venue title 44 (mobile 36) brown; category pill 15 on brown; list name 20 ink; description 13 muted line-height 1.9; price 15 ink; dark-zone names 16 cream.

## Layout rule (NOT mirrored in RTL — composition fixed)
The reference has the dark zone at the physical LEFT and the list at the physical RIGHT. In RTL the list on the right is also the natural reading start, so keep the reference orientation exactly: **dark wave zone = left, list = right.**

## Mobile wireframe 390×844 (one “poster page”)
```
┌────────────────────────────────┐
│ ▓▓▓│  آتلیه کافی (title 36)     │
│ ▓▓▓│  ╭──────────────────╮      │  pill: category name on brown
│ ▓▓▓│  │  منوی قهوه گرم    │      │
│ ▓▓╱ ╰──────────────────╯      │
│ ▓╱ [cutout]   اسپرسو   [◐cup] │  list: name, desc (3 lines), thumb at end
│ ▓╲ نام  ۱۵۰      ۹۵٬۰۰۰         │
│ ▓▓╲ [cutout]  لاته     [◐cup] │
│ ▓▓╱ …                          │
│ ▓╱  (rotated «منو» along wave)  │  rotated text follows the curve
│ ▓╲ [cutout]                    │  cut-outs tilted ±6°, overlapping the
│ ▓▓╲ «دسرها» rotated             │  wave edge slightly
├────────────────────────────────┤
│ ‹ دسته قبلی      دسته بعدی ›    │  poster page pager + dots
└────────────────────────────────┘
```
- Wave is an SVG `<path>` generated for the page height (N smooth sine-like segments, 2 crests per ~480px); dark zone = fill left of the path, with subtle ink-texture (tiny noise).
- Dark-zone products: those with `cutout` (max 4 per poster page). List products: the rest, up to 5 per page. Next page continues with the following products. Categories with ≥10 items span ≥2 pages; show page dots.
- Rotated labels: category name + «منو» along the wave, rotated 90°, text on path or CSS rotate; they must remain legible.

## Desktop 1440×900
Poster card 960×(auto) centred on `#EBD9C2` backdrop with soft shadow and paper edge; dark zone width 36%; list font larger; thumbnails 88; same pager. Optionally two posters side by side ≥1600px (not required).

## Detail
Tap a cut-out or list row → cream sheet with the wave as its top edge; large cutout on the dark-wave corner; ingredients, allergens, status, gallery.

## Signature details
SVG wave divider · rotated labels along the wave · tilted cutouts overlapping the wave · tag pill with category name · print-poster feel · page dots.

## Acceptance
- Cut-outs are real photos with transparent backgrounds; no illustrations, no emoji, no rectangles.
- Wave regenerated at every viewport size (no stretched distortion).
- Rotated text readable (screenshot checked) and not clipped.
- Pager works; every product is reachable; none duplicated across pages.
