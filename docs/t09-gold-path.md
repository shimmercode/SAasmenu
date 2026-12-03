# T09 — gold-path (Reference R7: navy canvas with winding gold line)

**Architecture:** dark storytelling scroll. Round black plates alternate left/right, connected by a thin gold winding line (real SVG path). Text panels beside plates.
**Mode:** dark. **Tags:** تیره، لوکس، رستوران، داستان‌گو. **Best dataset:** Blackstone (pasta, steak, starters) — works with Atelier.
**Image kinds:** `topdown` (REQUIRED, plate from above on dark/black plate, 1:1, circular crop) + `cutout` garnish decorations (basil, tomato, chili).

## Intent
An elegant dark journey: the eye follows the gold line from dish to dish. Calm, expensive, slow.

## Tokens (sample from R7)
```
--c-bg:#1E232D  --c-surface:#262C38  --c-plate:#0F1115  --c-gold:#F0C987  --c-ink:#F3EEE4  --c-muted:#9AA0AD
--c-ring:rgba(240,201,135,.16)  --c-line:rgba(240,201,135,.35)
Plate diameter: 150 (mobile) · 280 (desktop)   rings at r+14 and r+34 (1px)
```
Type: item title 26 ink (big), subtitle 14 muted (same line stack, lighter colour), description 12 muted line-height 2, price tag 12 on gold, «جزئیات» link 12 gold with a short line + arrow. No tracking on Persian.

## Mobile wireframe 390×844
```
┌────────────────────────────────┐
│  logo  Blackstone Grill   [i]  │
│ [پاستا][استیک][مرغ][پیش‌غذا]→   │  sticky pill nav, gold underline active
│ ─ پاستا ───────────────────    │  category title: gold, hairline rule
│        ╭─ ring ─╮               │
│  ╭────╮ ◜ ● ◝   ┃نام (26)       │
│  │PLATE│ gold dot┃زیرعنوان       │  text panel surface, 1px gold-ish border
│  │ 150 │◟     ◞  ┃توضیح ۳ خط     │
│  ╰────╯[۴۸۰۰۰۰]  ┃جزئیات ──→     │  gold price tag stuck to plate edge
│       ╲                         │
│         ╲  gold curve ╱         │  SVG path through plate centres,
│           ╲_________╱           │  smooth cubic Bézier, 1.5px gold
│                  ┃نام  ╭────╮   │
│  ┃…              ┃…    │PLATE│   │  alternate sides each item
│                        ╰────╯   │
│  ✿ basil garnish cutouts (decor, sparse, no overlap with text)
```
**Path construction:** after layout, measure plate centres and build `<path>` with cubic Béziers so the line leaves one plate, loops around the outside and enters the next at its edge dot (as in R7). Recompute on resize/orientation; before JS runs, plates and text still render (progressive enhancement). Path stays behind content (z-index) and never crosses text.

## Desktop 1440×900
Container 1100; plate 280; text panel 420 wide; line is a wide S-curve; items 360px apart vertically; category pill nav sticky; decorative garnish more present. Detail opens as a centered modal with big plate left, info right.

## Detail
Dark modal/sheet: large plate (circular) with rings, name 30, price gold tag, description, ingredients chips (outline gold), allergens icons (gold line style), status, gallery of circular thumbs.

## Signature details
winding gold line with nodes · concentric faint rings around plates · gold price tags on plate edge · garnish cutouts · surface panels with thin borders · «جزئیات» link with line+arrow.

## Acceptance
- Path is real SVG computed from DOM positions and visible on mobile and desktop.
- Plates are circular top-down photos on dark plates; no bright white backgrounds.
- No text overlap with path/garnish. Gold used sparingly (lines, tags, links only).
- 10+ products per category render without breaking the alternation.
