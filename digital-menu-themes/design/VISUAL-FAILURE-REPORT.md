# VISUAL-FAILURE-REPORT.md — Stage 1 Diagnosis (V1 pilots, rejected)

**Date:** 2026-12-01 · **Status:** V1 themes rejected by owner. This report analyzes
why, from the actual implementation (structural analysis — no browser rendering was
available in the build sandbox, so no screenshot claims are made).

## The core failure: one skeleton, three skins

All three V1 themes share the **identical page skeleton**:

1. Sticky header: brand left + cart button right.
2. Intro: title + description + meta row + cover image below.
3. Horizontal scrollable category bar (underlined links vs pills — same concept).
4. Featured: stacked blocks (image + text side by side).
5. Categories: heading + product rows.
6. Footer: name + meta + socials.

Only tokens differ (background, accent, font family, radius). The isolation script
checked for identical markup — it passed because class names differed — but the
**composition was identical**. A viewer sees three recolors of one menu, not three
design identities. This is the primary rejection reason.

## Specific failures

### 1. Composition (identical across themes)
- Same section order, same container width, same section rhythm, same alignment.
- No theme has a distinctive compositional idea (no full-bleed moments, no overlap,
  no asymmetric grids, no layered arrangements, no varied density).
- Every section is separated by whitespace only — no dividers, ornaments, texture,
  or surface changes. The page reads as one uniform sheet.

### 2. Product presentation (same concept in all three)
- All three: "name + description + price + two buttons" in the same information order.
- Dark Luxury rows, Minimal lists, and Craft tiles differ only in borders/radii.
- No theme-specific product concept (no tasting-menu rows, no grid-aligned entries,
  no badge-over-image groupings). This violates the "no universal product card" rule
  in spirit, even though the markup differed.

### 3. Navigation (same concept)
- All three: horizontal scrollable bar under the header. Underlines vs pills is a
  skin difference, not a navigation concept.

### 4. Typography (same system, different families)
- All three use the same clamp scale and hierarchy (display → h2 → body → small).
- No oversized numerals, no serif/sans contrast within a theme, no editorial kickers,
  no vertical or mixed-direction type details. Type has no character — it is
  legible but interchangeable.

### 5. Imagery (same treatment)
- All three: rounded-rectangle `object-fit: cover` at the same placements
  (cover below intro, featured media beside text). No full-bleed, no masks,
  no overlap, no varied crops, no image-led section intros.

### 6. Components (SaaS UI patterns)
- Pill/outline buttons with identical labels; small pill badges; inline prices.
- Header cart button, dialog, and cart panel are the same component shapes in all
  three (only colors differ). They read as generic SaaS UI, not bespoke design.

### 7. Motion (same language)
- All three: fade + 10–16px rise reveals with the same timing. The GSAP intro in
  Dark Luxury is brief and does not change the overall impression.
- No theme has a motion personality (no clip reveals, no staggered editorial
  sequences, no stamp pops, no underline choreography beyond the nav).

### 8. Density and rhythm (uniform)
- All three are uniformly low-density with the same padding scale. A professional
  design has rhythm: quiet sections vs dense editorial sections, large vs small
  moments. V1 has none — it is uniformly minimal, which reads as empty.

## Responsible decisions

1. Starting from one skeleton and varying tokens (colors/fonts/radii) instead of
   designing three compositions.
2. Treating "theme" as "skin" rather than "layout architecture".
3. Sharing container/spacing/type scale across themes (Layer C leaked into
   composition decisions).
4. Identical information architecture and component inventory in every theme.
5. Motion reduced to one reveal primitive everywhere.

## What V2 must do differently

- Each theme gets a **layout architecture** (not a skin): different section order,
  different navigation concept, different product concept, different image treatment.
- Recognizable with colors removed (composition + type + imagery alone).
- Deliberate density rhythm: quiet vs dense sections.
- A decorative vocabulary per theme (rules, numerals, stamps, dividers).
- A motion language per theme (not one reveal everywhere).
- See `design/ART-DIRECTION-V2.md` for the three new concepts.
