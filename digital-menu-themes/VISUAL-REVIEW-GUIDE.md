# Visual Review Guide — Stage 5

**Date:** 2026-12-01  
**Status:** Stage 5 in progress — awaiting owner visual review  
**Dev server:** Running on port 5173 (Vite)

---

## 1. Preview URLs

**Base URL:** `https://5173-i5p4ligvc46po4bl8pd5a.e2b.app`

### Theme Prototypes (V2 Implementation)

| Theme | URL | Status |
|-------|-----|--------|
| **Dark Luxury V2** | https://5173-i5p4ligvc46po4bl8pd5a.e2b.app/prototypes/dark-luxury/ | ✅ Verified (HTTP 200) |
| **Contemporary Minimal V2** | https://5173-i5p4ligvc46po4bl8pd5a.e2b.app/prototypes/contemporary-minimal/ | ✅ Verified (HTTP 200) |
| **Warm Craft V2** | https://5173-i5p4ligvc46po4bl8pd5a.e2b.app/prototypes/warm-craft/ | ✅ Verified (HTTP 200) |

### Gallery

| Page | URL | Status |
|------|-----|--------|
| **Theme Gallery** | https://5173-i5p4ligvc46po4bl8pd5a.e2b.app/gallery/ | ✅ Verified (HTTP 200) |

### Stage 3 Composition Experiments (Reference)

| Experiment | URL | Status |
|------------|-----|--------|
| Dark Luxury A (full-bleed hero) | https://5173-i5p4ligvc46po4bl8pd5a.e2b.app/prototypes/experiments/dark-luxury-a.html | ✅ Verified (HTTP 200) |
| Dark Luxury B (split page) | https://5173-i5p4ligvc46po4bl8pd5a.e2b.app/prototypes/experiments/dark-luxury-b.html | ✅ Verified (HTTP 200) |
| Contemporary A (Swiss grid) | https://5173-i5p4ligvc46po4bl8pd5a.e2b.app/prototypes/experiments/contemporary-a.html | ✅ Verified (HTTP 200) |
| Contemporary B (typographic poster) | https://5173-i5p4ligvc46po4bl8pd5a.e2b.app/prototypes/experiments/contemporary-b.html | ✅ Verified (HTTP 200) |
| Warm Craft A (layered collage) | https://5173-i5p4ligvc46po4bl8pd5a.e2b.app/prototypes/experiments/warm-craft-a.html | ✅ Verified (HTTP 200) |
| Warm Craft B (journal spread) | https://5173-i5p4ligvc46po4bl8pd5a.e2b.app/prototypes/experiments/warm-craft-b.html | ✅ Verified (HTTP 200) |

### Resource Verification (localhost)

All resources verified locally (HTTP 200):
- ✅ CSS bundles (25KB+ per theme)
- ✅ TypeScript entries (302 bytes)
- ✅ Prototype images (59KB+ each)
- ✅ Fonts: Vazirmatn (508 bytes), Noto Naskh Arabic (53KB+)

---

## 2. Recommended Viewport Sizes

Test each theme at these viewports (mobile-first):

### Mobile (Primary Target)
- **320px** — smallest mobile (iPhone SE 1st gen)
- **375px** — standard mobile (iPhone 12/13/14, most Android)
- **390px** — larger mobile (iPhone 14 Pro, iPhone 15)
- **414px** — largest mobile (iPhone 14 Pro Max, iPhone 15 Plus)

### Tablet
- **768px** — tablet portrait (iPad Mini, iPad)

### Desktop
- **1024px** — tablet landscape / small laptop
- **1440px** — standard desktop

**How to test:** Open DevTools (F12) → Toggle device toolbar (Ctrl+Shift+M / Cmd+Shift+M) → Select viewport dimensions.

---

## 3. What to Inspect in Each Theme

### Dark Luxury V2 — "The Tasting Menu"

**Layout architecture:** Full-bleed hero + image-band categories + typographic dish rows

**Key visual elements to check:**
1. **Hero (72vh full-bleed)**
   - Does the cover image fill the viewport?
   - Does the title overlap the image bottom-left?
   - Is the champagne rule visible above the title?
   - Does the GSAP entrance animation play? (title rises, image settles)
   - Are the meta items (address, phone) readable?

2. **Navigation (sticky text bar)**
   - Are numerals (۰۱, ۰۲, ۰۳) visible in champagne accent?
   - Does the active state show an underline?
   - Does horizontal scroll work on mobile?

3. **Category intros (image bands)**
   - Do full-bleed images fill the width?
   - Is the clip-path reveal animation visible on scroll?
   - Are the oversized numerals + titles overlaid correctly?

4. **Dish rows (typographic)**
   - Are dotted leaders visible between name and price?
   - Are hairline rules between dishes visible?
   - Are index numerals (۰۱, ۰۲) in champagne accent?
   - Is the typography refined (Naskh display + Vazirmatn body)?

5. **Featured rail (horizontal scroll)**
   - Are 3:4 portrait cards visible?
   - Does scroll-snap work on touch?
   - Are card images properly cropped?

6. **Overall feel**
   - Does it feel like a culinary editorial / tasting menu?
   - Is the champagne accent used sparingly?
   - Does it feel premium and atmospheric?

### Contemporary Minimal V2 — "Swiss Grid"

**Layout architecture:** Grid hero + sidebar nav + grid-aligned rows

**Key visual elements to check:**
1. **Hero (asymmetric 12-col grid)**
   - Does the title span 8 columns on desktop?
   - Is the cover image offset downward (negative margin)?
   - Are sharp corners visible (no border-radius)?
   - Is the deep green accent used sparingly?

2. **Navigation (vertical index)**
   - On desktop: is the nav a sticky sidebar?
   - On mobile: does it become horizontal scroll?
   - Are numerals (۰۱, ۰۲, ۰۳) visible in deep green?
   - Does the active state highlight in deep green?

3. **Categories (oversized titles + full-bleed images)**
   - Are titles oversized (clamp 2rem to 3.25rem)?
   - Are category images full-bleed (edge-to-edge)?
   - Are hairline rules visible under titles?

4. **Product rows (grid-aligned)**
   - Are products in strict columns (name / price)?
   - Are hairlines between rows visible?
   - Are prices bold sans-serif?
   - Do images have grayscale-to-color hover?

5. **Overall feel**
   - Does it feel like Swiss editorial design?
   - Is there confident use of whitespace?
   - Does huge-vs-small typography contrast work?
   - Do sharp corners feel intentional (not broken)?

### Warm Craft V2 — "Artisan Journal"

**Layout architecture:** Layered collage hero + scallops + price stamps

**Key visual elements to check:**
1. **Hero (layered collage)**
   - Is the cover image in an arch shape (rounded top)?
   - Does the title overlap the image?
   - Is the rotating stamp badge visible ("پخت تازه هر روز")?
   - Does it feel tactile and characterful?

2. **Navigation (warm pills)**
   - Are navigation items pill-shaped?
   - Does the active state use terracotta fill?
   - Are borders dashed?

3. **Scalloped dividers**
   - Are scalloped SVG dividers visible between categories?
   - Do they feel craft-like (not generic)?

4. **Product grid (varied-span)**
   - Does the first product span 2 columns on desktop?
   - Are price stamps (rotated circles) overlapping images?
   - Do stamps feel playful but controlled?

5. **Featured frames (rotated polaroids)**
   - Are featured items rotated slightly (-1deg, +1deg)?
   - Do they feel like polaroid photos?
   - Are stamp badges visible?

6. **Overall feel**
   - Does it feel like an artisan journal / handcrafted?
   - Is the terracotta accent warm and inviting?
   - Do scallops + stamps feel distinctive (not generic)?

---

## 4. Important Interactions to Test

### Category Navigation
- [ ] Click a category in the navigation
- [ ] Verify the page scrolls to that category
- [ ] Verify the active state updates (underline / highlight)
- [ ] Test keyboard navigation (Tab through nav items)

### Product Detail Dialog
- [ ] Click "جزئیات" (Details) button on any product
- [ ] Verify the dialog opens with product image, name, description, price
- [ ] Verify the quantity controls (+/−) work
- [ ] Click "افزودن به سبد" (Add to cart)
- [ ] Close the dialog (X button or Escape key)
- [ ] Verify the dialog closes

### Cart Interactions
- [ ] Click the cart button (سبد خرید)
- [ ] Verify the cart drawer opens
- [ ] Verify the added product appears in the cart
- [ ] Verify the total updates
- [ ] Click + to increase quantity
- [ ] Verify the total updates
- [ ] Click − to decrease quantity
- [ ] Verify the total updates
- [ ] Close the cart drawer

### Sold-Out Behavior
- [ ] Find the sold-out product (آیس لته in "قهوه و نوشیدنی")
- [ ] Verify it appears grayed out / marked as unavailable
- [ ] Verify the "افزودن" (Add) button is hidden or disabled
- [ ] Verify the "ناموجود" (Unavailable) label is visible

### Keyboard Navigation
- [ ] Press Tab to navigate through interactive elements
- [ ] Verify focus indicators are visible
- [ ] Press Escape to close dialogs/cart
- [ ] Verify focus returns to the triggering element

### Reduced Motion
- [ ] Enable `prefers-reduced-motion: reduce` in DevTools (Rendering tab)
- [ ] Reload the page
- [ ] Verify animations are disabled (no GSAP entrance, no clip-path reveals, no fades)
- [ ] Verify content is still readable and functional

---

## 5. Known Technical Limitations

### Cannot Be Verified in This Sandbox
- ❌ Actual browser screenshots (no Playwright browsers installed)
- ❌ Horizontal overflow behavior (must test in real browser)
- ❌ Font loading performance (WOFF2 files verified, but rendering not tested)
- ❌ GSAP animation smoothness (code verified, but rendering not tested)
- ❌ Clip-path animation performance (code verified, but rendering not tested)
- ❌ Touch interactions (swipe, tap) on real devices
- ❌ Real device testing (iOS Safari, Android Chrome)

### Potential Issues to Watch For
1. **Dark Luxury featured rail** — scroll-snap may feel sticky on touch devices
2. **Warm Craft stamps** — may clip at viewport edges on 320px (position: absolute + transform: rotate)
3. **Contemporary grid** — 12-col grid may compress on 320px
4. **All themes** — `clamp()` font sizes should scale gracefully, but test at extremes
5. **RTL layout** — verify all elements are correctly mirrored (flex-direction, text-align, etc.)

### Verified (Code-Level)
- ✅ No fixed pixel widths (responsive-friendly)
- ✅ Max-width constraints on all sections
- ✅ Media queries at 768px and 1024px
- ✅ Touch targets ≥ 44px
- ✅ Accessibility attributes (aria-expanded, aria-controls, aria-current, etc.)
- ✅ All interaction controllers initialized
- ✅ Data attributes wired correctly

---

## 6. Comparison Checklist

Use this checklist to compare the three themes side-by-side:

### Distinctiveness
- [ ] Each theme has a unique layout architecture (not a skin)
- [ ] Each theme is recognizable with colors removed
- [ ] No universal product card or template across themes
- [ ] Each theme has a memorable identity

### Visual Quality
- [ ] Composition feels intentional (not generic)
- [ ] Visual hierarchy is clear (title → category → product)
- [ ] Typography is premium (not system fonts, not characterless)
- [ ] Image treatment is refined (not just "cover" on everything)
- [ ] Visual density and rhythm feel balanced
- [ ] Responsive art direction (not just "stack on mobile")

### Premium Perception
- [ ] Does each theme feel like a premium restaurant menu?
- [ ] Does each theme feel like it belongs to a distinct brand?
- [ ] Are there any generic SaaS dashboard elements?
- [ ] Are there any Bootstrap/Tailwind default styles?
- [ ] Does the motion feel polished (not janky or excessive)?

### Functional Quality
- [ ] All interactions work (nav, dialog, cart, quantity)
- [ ] Keyboard navigation works (Tab, Escape)
- [ ] Accessibility attributes are correct
- [ ] Reduced motion is respected
- [ ] No horizontal overflow at any viewport
- [ ] No text clipping or overlapping
- [ ] No unreadable prices (contrast, size)
- [ ] No broken images or missing fonts

### Responsive Quality
- [ ] Mobile (320px-414px): no overflow, readable text, usable controls
- [ ] Tablet (768px): layout adapts, sidebar nav appears (Contemporary)
- [ ] Desktop (1024px-1440px): full layout, no wasted space

---

## 7. Test Data Summary

All three themes use the **same fixture** (`tests/fixtures/sample-menu.json`):

**Restaurant:** کافه نور (Café Noor)
- No logo (tests no-logo scenario)
- Cover image: latte-top.jpg
- Description: 87 characters (Persian)
- Address: تهران، خیابان ولیعصر...
- Phone: +982188776655
- Opening hours: شنبه تا پنجشنبه ۸:۰۰ – ۲۳:۰۰

**Categories (3):**
1. صبحانه و برانچ (Breakfast & Brunch) — 4 products
2. قهوه و نوشیدنی (Coffee & Drinks) — 4 products
3. غذای اصلی و دسر (Main & Dessert) — 4 products

**Products (12 total):**
- Short names: لته کلاسیک, کاپوچینو
- Long name: استیک گریل‌شده با سس قارچ
- With descriptions: 10/12
- Without descriptions: 2/12
- With images: 11/12
- Without images: 1/12 (املت سبزیجات با نان تست)
- Featured: 4 products
- Sold-out: 1 product (آیس لته)
- New: 2 products (اسموتی توت‌فرنگی, کرواسان بادامی)
- With options: 1 product (لته کلاسیک — size options)
- Compare-at price: 1 product (تست آووکادو: 220,000 → 185,000)
- Price range: 80,000 → 485,000 تومان

---

## 8. Next Steps

**After you review the live prototypes:**

1. **Provide feedback** on each theme:
   - Does it meet the acceptance criteria?
   - Are there visual issues to fix?
   - Does it feel premium and distinct?

2. **Decision points:**
   - ✅ Approve all three → proceed to Phase 9 (15 additional themes)
   - ⚠️ Request adjustments → refine these three further
   - ❌ Reject art direction → reconsider from scratch (Stage 2 again)

3. **Do not proceed to Phase 9** until all three themes are visually approved.

---

## 9. Technical Notes

**Dev server:** Vite 5.4.10 on `0.0.0.0:5173`  
**Preview domain:** `https://5173-{sandboxId}.e2b.app`  
**Sandbox ID:** `i5p4ligvc46po4bl8pd5a`

**All routes verified locally (HTTP 200):**
- `/` → redirects to `/gallery/`
- `/gallery/` → theme gallery
- `/prototypes/{dark-luxury,contemporary-minimal,warm-craft}/` → V2 prototypes
- `/prototypes/experiments/*` → Stage 3 composition studies

**All resources verified locally (HTTP 200):**
- CSS bundles (25KB+ per theme)
- TypeScript entries
- Prototype images (59KB+ each)
- Fonts: Vazirmatn, Noto Naskh Arabic

**Build status:** All green
- `npm run typecheck` — clean
- `npm run lint` — clean
- `npm run lint:styles` — clean
- `npm run build` — per-theme bundles isolated
- `npm run test` — 21/21 pass
- `npm run validate:themes` — all 3 valid (v2.0.0)
- `npm run validate:assets` — clean
- `npm run validate:isolation` — no shared markup

---

**End of Visual Review Guide**
