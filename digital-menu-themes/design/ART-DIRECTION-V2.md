# ART-DIRECTION-V2.md — Stage 2: Three New Visual Concepts

**Date:** 2026-12-01 · **Status:** ✅ **STAGE 4 COMPLETE** — All three themes
rewritten from scratch (v2.0.0) as genuinely distinct layout architectures.
Stage 5 (visual validation) and Stage 6 (owner review) pending.
Each theme is a **layout architecture**, not a skin. Test: recognizable with
colors removed.

---

## A. Dark Luxury V2 — "The Tasting Menu" (culinary editorial)

**Moodboard direction:** printed tasting menus, exclusive hotel restaurants,
candlelit dining rooms, culinary magazines. Deep, atmospheric, quiet confidence.

**Color strategy:** near-black espresso `#0e0c0a` (not pure black), bone `#e8e0d0`,
taupe muted, ONE champagne accent `#c9a86a` used only for rules, numerals, prices.
No gold borders, no gradients, no glow.

**Typography direction:** Noto Naskh display at oversized scale (clamp to 4.5rem)
for section titles; Vazirmatn for body/meta. Mixed system: huge Persian display
+ small Latin caps kickers ("MENU — ۰۱"). Serif prices. Wide leading on dish rows.

**Layout concept (breaks the V1 skeleton):**
- Hero: **full-bleed photographic band** (70vh) with the restaurant title
  **overlapping** the image bottom-left, thin champagne rule above it. No header
  bar over the hero — brand lives in the hero, cart is a minimal text button.
- Category intros: **full-width image bands** with oversized numeral + title
  overlaid on the image (image-led, not text-then-image).
- Featured: **horizontal snap rail** of large 3:4 cards (not stacked blocks).
- Dishes: typographic rows with generous leading, dotted leaders, hairline rules.
- Footer: hairline + centered serif name. No boxes.

**Image treatment:** full-bleed bands + 3:4 rail cards; slow scale settle on
hover; dark gradient overlay for text legibility. Carefully cropped (object-position).

**Component philosophy:** text buttons with underline-grow (no pills); numeral
badges (no pills); serif prices; hairline separators everywhere.

**Motion language:** GSAP entrance — hero title lines rise, image scale settles,
rule draws. Clip-path reveals on category bands. Staggered dish rows (first 6
only). No loops.

**Example compositions:**
- Hero: `image(100vw × 70vh) + title overlapping bottom + rule + meta line`.
- Category: `image band + numeral/title overlay + dishes below`.
- Featured rail: `snap-x cards [3:4 image, name, price]`.

---

## B. Contemporary Minimal V2 — "Swiss Grid" (design-studio editorial)

**Moodboard direction:** Swiss editorial design, contemporary design studios,
architectural minimalism. Confident grid, strong contrast, intentional emptiness.

**Color strategy:** warm white `#fbfaf7`, ink `#141412`, ONE accent (deep green
`#1d4a38`) for numerals/active states only. Sharp corners (radius 0). No shadows
except dialog.

**Typography direction:** Vazirmatn 700 at oversized scale (clamp to 4.5rem) for
section titles; oversized index numerals (۰۱) as section anchors; small caps
micro-labels; bold tabular prices. Huge-vs-small contrast is the system.

**Layout concept (breaks the V1 skeleton):**
- Hero: **asymmetric 12-col grid** — title spans 8 cols, image spans 5 cols
  offset downward with negative-margin overlap. No centered intro.
- Navigation: **vertical numbered index list** (sticky sidebar on desktop,
  horizontal scroll on mobile) — not a pill bar. Numbers are the design.
- Categories: oversized title + hairline; products as **grid-aligned rows**
  (name / description / price on strict columns) with hairlines.
- One **full-bleed image moment** per category intro (image-led, sharp corners).

**Image treatment:** unexpected crops (1:1, 4:5, full-bleed), sharp corners,
subtle grayscale-to-color on hover. No rounded cards.

**Component philosophy:** rectangular ink-fill buttons (radius 0); square badges;
bold sans prices; hairlines as the only separators.

**Motion language:** quiet fades + underline slides + image scale on hover.
No GSAP. No timelines.

**Example compositions:**
- Hero: `grid [title 8col | image 5col offset-down]`.
- Category: `oversized title + full-bleed image + grid rows`.
- Nav: `numbered index list (۰۱ صبحانه / ۰۲ قهوه / ۰۳ دسر)`.

---

## C. Warm Craft V2 — "Artisan Journal" (tactile collage)

**Moodboard direction:** artisan bakery journals, handcrafted packaging, warm
paper, market stamps. Tactile, layered, characterful — but controlled.

**Color strategy:** paper `#f6efe3`, ink brown `#33261a`, terracotta `#a84a24`,
olive `#5f6f3e`, mustard `#c98a2e` (accent roles only). Rich but controlled.

**Typography direction:** Noto Naskh display (warm serif) + Vazirmatn; handcrafted
dashed rules; stamp badges (rotated, bordered circles); scalloped SVG dividers
between categories.

**Layout concept (breaks the V1 skeleton):**
- Hero: **layered collage** — arch image with title overlapping, rotated stamp
  badge ("پخت تازه") overlapping the image corner. Not text-then-image.
- Categories separated by **scalloped SVG dividers** (not whitespace).
- Products in **varied-span grid** (featured spans 2 cols); **price stamps**
  (rotated circles) overlapping image corners; dashed "cut" rules between groups.
- Navigation: warm pills (kept — fits the brand) but with stamp-style active state.

**Image treatment:** arch/blob masks, polaroid-ish frames with slight rotation on
featured, tape-corner detail (restrained). Editorial food photography, warm grade.

**Component philosophy:** stamp badges (circle, rotated, bordered); dashed
buttons; scalloped dividers; price stamps overlapping imagery.

**Motion language:** soft rises; stamp pop on add-to-cart; gentle image settle.
No GSAP.

**Example compositions:**
- Hero: `arch image + overlapping title + rotated stamp`.
- Category: `scallop divider + heading + varied-span grid + price stamps`.
- Featured: `rotated polaroid frame + stamp badge`.

---

## Shared engineering (unchanged)

PHP engine, registry, contracts, asset manager, build, RTL, accessibility,
functional controllers, and data flow are preserved. Only theme visuals change:
SCSS partials, PHP views/components, tokens, motion, and the prototype generator
(which mirrors the views). No framework changes. PHP 7.4 compatible.
