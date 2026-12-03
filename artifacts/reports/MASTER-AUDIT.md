# MASTER AUDIT — Digital QR Menu SaaS
## Phase 1: Product & Architecture Audit

**Date:** 2026-12-01
**Branch:** arena/1efe2cbf-saasmenu

---

## 1. COMMERCE VIOLATIONS — CRITICAL

### Forbidden features found in public menu templates:

| Template | Violation | Type | Location |
|----------|-----------|------|----------|
| T01 | Search bar + search input | 🔴 CRITICAL | Header area + search section |
| T04 | Quantity selector (qty-btn/qty-num) | 🔴 CRITICAL | Detail overlay |
| T04 | Heart + Plus buttons (fav-heart, fav-plus) | 🔴 CRITICAL | Favorite cards |
| T04 | Heart + Plus buttons (rec-heart, rec-plus) | 🔴 CRITICAL | Recommendation cards |
| T05 | Search bar (type="search") + filter button | 🔴 CRITICAL | Top of page |
| T05 | "جستجو" in bottom nav | 🔴 CRITICAL | Bottom navigation |
| T06 | Search input (type="search") + filter button | 🔴 CRITICAL | Below hero |
| T09 | "جستجو" in bottom nav | 🔴 CRITICAL | Bottom navigation |
| T09 | "تاریخچه" (order history) in bottom nav | 🔴 CRITICAL | Bottom navigation |
| T09 | "پروفایل" (profile) in bottom nav | 🔴 CRITICAL | Bottom navigation |
| T12 | "افزودن +" button | 🔴 CRITICAL | Product cards |
| T12 | Heart toggle (wishlist) | 🔴 CRITICAL | Product cards |

### Templates CLEAN (no commerce violations):
- ✅ T02 (Bakery Poster)
- ✅ T03 (Green Zigzag)
- ✅ T07 (Color Bands)
- ✅ T08 (Resto Green)
- ✅ T10 (Korean Menu)
- ✅ T11 (Lumière)
- ✅ T13 (Coffee Split)

---

## 2. DATA STATUS

### Shared Data Contract
- File: `theme-preview/data/products.js`
- Products: 70 items across 6 categories
- Categories: breakfast, desserts, hot-coffee, iced-coffee, smoothies, tea

### Images
- Total fixture images: 163
- Location: `theme-preview/images/`

### Reference Images
- 15 reference images in `docs/references/`

---

## 3. ARCHITECTURE STATUS

### Current structure:
- `theme-preview/` — 13 standalone HTML theme previews
- `digital-menu-private/` — PHP backend (Modular Monolith)
- `digital-menu-themes/` — Build system (Vite + TypeScript + SCSS)
- `shared/components/` — Shared Phase 0 components
- `tools/qa/` — QA scripts

### Build system:
- Vite + TypeScript + SCSS for development
- PHP 8.2+ backend with PDO
- MySQL database with multi-tenant isolation
- Apache/cPanel compatible production output

---

## 4. REBUILD PLAN

### Priority 1: Commerce Removal (T01-T13)
### Priority 2: Professional Rebuild T04-T13 (matching reference images)
### Priority 3: Motion Design per template
### Priority 4: Gallery & Landing Page
### Priority 5: Image optimization (WebP)
### Priority 6: Visual QA

---

## 5. FIXES APPLIED

### T04 (Harbani Coffee) — REBUILT
- ✅ Removed: qty-btn, qty-num, qty-row (quantity selector)
- ✅ Removed: fav-heart, fav-plus (heart + plus buttons on cards)
- ✅ Removed: rec-heart, rec-plus (recommendation card buttons)
- ✅ Removed: "سفارش دهید" → replaced with "مشاهده پیشنهادات ویژه"
- ✅ New: View-only detail overlay with ingredients + allergens
- ✅ New: Lightbox for image zoom
- ✅ New: CSS fade-up animations
- ✅ Clean: forbidden + emoji checks pass

### T05 (Dark Food) — REBUILT
- ✅ Removed: Search bar (type="search")
- ✅ Removed: Search filter button
- ✅ Removed: "جستجو" from bottom nav
- ✅ Replaced: Bottom nav → خانه / دسته‌ها / اطلاعات
- ✅ Clean: forbidden + emoji checks pass

### T06 (Neumorphic) — REBUILT
- ✅ Removed: Search bar (type="search")
- ✅ Removed: Search filter button
- ✅ Replaced: Bottom nav → خانه / دسته‌ها / اطلاعات
- ✅ New: Neumorphic press animations
- ✅ Clean: forbidden + emoji checks pass

### T07 (Color Bands) — NO CHANGE NEEDED
- ✅ Clean: No commerce violations, no emoji

### T08 (Resto Green) — FIXED
- ✅ Removed: "کیف" (bag/cart) from bottom nav
- ✅ Removed: "پروفایل" (profile) from bottom nav
- ✅ Removed: "خروج" (logout) from bottom nav
- ✅ Replaced: Bottom nav → خانه / دسته‌ها / اطلاعات / اطلاعات
- ✅ Added: showInfo() function
- ✅ Clean: forbidden + emoji checks pass

### T09 (Dark Editorial) — REBUILT
- ✅ Removed: "جستجو" from bottom nav
- ✅ Removed: "تاریخچه" from bottom nav
- ✅ Removed: "پروفایل" from bottom nav
- ✅ Replaced: Bottom nav → خانه / دسته‌ها / اطلاعات
- ✅ Replaced: ✦ emoji with ◆ (U+25C6)
- ✅ Clean: forbidden + emoji checks pass

### T10 (Korean Menu) — NO CHANGE NEEDED
- ✅ Clean: No commerce violations, no emoji

### T11 (Lumière) — NO CHANGE NEEDED
- ✅ Clean: No commerce violations, no emoji

### T12 (YumGo) — REBUILT
- ✅ Removed: "افزودن +" button from product cards
- ✅ Removed: Heart toggle (wishlist) from product cards
- ✅ Replaced: ✦ emoji with ◆
- ✅ Clean: forbidden + emoji checks pass

### T13 (Coffee Split) — NO CHANGE NEEDED
- ✅ Clean: No commerce violations, no emoji

### T01 (Asian Card) — NOT MODIFIED (APPROVED)
- ⚠️ Documented: Contains search bar + search input
- ⚠️ Documented: Contains 🔍 and 🔔 emoji
- User approved — awaiting decision on whether to fix

### T02 (Bakery Poster) — NOT MODIFIED (APPROVED)
- ⚠️ Documented: Contains emoji characters
- User approved — awaiting decision

### T03 (Green Zigzag) — NOT MODIFIED (APPROVED)
- ⚠️ Documented: Contains emoji characters
- User approved — awaiting decision

---

## 6. DESIGN SPECIFICATIONS PER THEME

### T01 — Asian Card
- Status: APPROVED (minor search issue documented)
- Issue: Contains search bar — needs removal

### T02 — Bakery Poster
- Status: APPROVED
- Clean: No commerce violations

### T03 — Green Zigzag
- Status: APPROVED
- Clean: No commerce violations

### T04 — Harbani Coffee
- Reference: Coffee App UI by Harbani (Dribbble)
- Colors: bg #DCE8E0, hero #C9A87C, brown #5C4033, tan cards
- Layout: Girl hero + 5-7 category circles + favorites 2-col + recommendations scroll
- Needs: Remove qty, heart, plus buttons. Add proper view-only interactions
- Motion: Soft fade-in, gentle hover scale, scroll-reveal

### T05 — Dark Food
- Reference: Dark Mode Food Delivery App
- Colors: bg #1A1D24, cards #242830, gold #F5A623
- Layout: Dark theme, food-image cat circles, 2-col grid
- Needs: Remove search bar, search nav item
- Motion: Card reveal stagger, gold glow pulse on active

### T06 — Neumorphic
- Reference: Creamy Neumorphic UI Design
- Colors: bg #F5EDE5, card #FFF8F0, gold #D4A04A
- Layout: Soft shadows, pancake hero, 4 cat buttons, recipe rows
- Needs: Remove search bar
- Motion: Neumorphic press effects, smooth scroll

### T07 — Color Bands
- Reference: Full-Bleed Bands design
- Colors: 6 distinct band colors
- Layout: Full-width colored sections, image+text alternating
- Clean: No violations
- Motion: Band slide-in, image mask reveal

### T08 — Resto Green
- Reference: UI DESIGN Resto App
- Colors: bg #2D6B4F, dark #1E4A35, tan #C4A265
- Layout: Vertical tabs, capsule product cards, bottom nav
- Clean: No violations
- Motion: Tab slide transition, card stagger

### T09 — Dark Editorial
- Reference: download (1).jpg — Dark Timeline
- Colors: bg #2C2C2C, gold #D4A94A
- Layout: SVG curved path, circular food images, alternating
- Needs: Remove "جستجو", "تاریخچه", "پروفایل" from nav
- Motion: Path drawing animation, staggered reveal

### T10 — Korean Menu
- Reference: menu.jpg — Korean Café
- Colors: bg #FAF6EE, text #2C1810, accent #A07B5A
- Layout: 5-col grid, numbered items, signature combos
- Clean: No violations
- Motion: Number count-up, leaf SVG animation

### T11 — Lumière
- Reference: Modern European Cuisine Menu Poster
- Colors: bg #F5F2ED, wood texture
- Layout: Alternating left/right items, 220px circular frames, italic titles
- Clean: No violations
- Motion: Frame reveal, text slide-in

### T12 — YumGo
- Reference: Restaurant UX UI Design (YumCo)
- Colors: bg #F0EEEC, accent #C41E2A
- Layout: 4-col cards, circular food photos
- Needs: Remove "افزودن +" button, heart toggle
- Motion: Card hover lift, image zoom

### T13 — Coffee Split
- Reference: f217c85698e9f8953ca829bb97a45803.jpg
- Colors: left brown #5C4033, right cream #F5EDE0
- Layout: Split panel, wavy SVG divider
- Clean: No violations
- Motion: Wave animation, panel slide
