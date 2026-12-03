# DESIGN SPECIFICATIONS — 13 Pinterest Reference Templates

**Date:** 2026-12-01
**Status:** Stage 3 — documentation complete
**Blocking final implementation:** Yekan Bakh font files must be provided as attachments

---

## SHARED TYPOGRAPHY SYSTEM (Yekan Bakh)

All 13 templates share the same Persian typeface with different weight/size usage:

| Role | Weight | Line Height | Letter Spacing | Notes |
|------|--------|-------------|----------------|-------|
| Restaurant name (display) | ExtraBold (800) | 1.2 | -0.02em | Largest text on page |
| Category heading | Bold (700) | 1.3 | 0 | Section dividers |
| Product name | SemiBold (600) | 1.4 | 0 | Primary scanning target |
| Price | Bold (700) | 1.0 | 0 | Tabular-numeric where possible |
| Description | Regular (400) | 1.6 | 0 | Up to 3 lines, then ellipsis |
| Navigation label | Medium (500) | 1.0 | 0 | Category tabs |
| Badge / tag | Bold (700) | 1.0 | 0.02em | Uppercase-like treatment |
| Meta / caption | Regular (400) | 1.4 | 0 | Dates, allergens, weights |
| Script/decorative (where ref uses script) | Light (300) italic | 1.3 | 0 | For REF-11 style only |

**Weights required in the font package:**
- 300 (Light) — decorative/script feel
- 400 (Regular) — body text
- 500 (Medium) — navigation, UI chrome
- 600 (SemiBold) — product names
- 700 (Bold) — prices, category headings
- 800 (ExtraBold) — restaurant name display

**WOFF2 files required:**
```
yekan-bakh-300.woff2
yekan-bakh-400.woff2
yekan-bakh-500.woff2
yekan-bakh-600.woff2
yekan-bakh-700.woff2
yekan-bakh-800.woff2
```

**Asset path:** `digital-menu-themes/assets/fonts/yekan-bakh/`

**@font-face declaration (to be implemented once files received):**
```css
@font-face {
  font-family: "Yekan Bakh";
  src: url("../../assets/fonts/yekan-bakh/yekan-bakh-300.woff2") format("woff2");
  font-weight: 300;
  font-style: normal;
  font-display: swap;
}
/* ... repeated for each weight ... */
```

---

## REF-01 — Asian Card UI

**Reference file:** `Digital menu interface_.jpg`
**Proposed template ID:** `template-01-asian-card`
**Working name:** «منوی کارتی آسیایی»
**Target business type:** کافه رستوران مدرن، رستوران آسیایی، فست‌فود پریمیوم

### Composition Structure

**Two-zone mobile layout:**

```
┌─────────────────────────────┐
│ TIME   Restaurant Name  [2] │  ← Top bar (serif name, logo, cart badge)
├─────────────────────────────┤
│  🍜  🍚  🍲  🥗  🍣         │  ← PRIMARY NAV (5 icon+label, dark navy)
│  Noodles Rise Soup Salat Sushi  ←  (active = gold underline)
├─────────────────────────────┤
│ Seafood  Veggie  Meat Poultry │ ← SECONDARY NAV (text tabs, underline)
├─────────────────────────────┤
│ ┌──────────┐ ┌──────────┐   │
│ │ [FOOD]   │ │ [FOOD]   │   │  ← PRODUCT GRID 2-col
│ │ Available│ │ Available│   │  ← Dark navy cards with circular food photo
│ │      $4  │ │      $5  │   │  ← Status + price top corners
│ └──────────┘ └──────────┘   │
│ Yousei no mai jiru  Kuro...  │  ← Italic script product name
│ Ramen, lotus root...         │  ← Truncated description
│ ┌──────────┐ ┌──────────┐   │
│ │ [FOOD]   │ │ [FOOD]   │   │  ← 4 visible cards, scrollable
│ └──────────┘ └──────────┘   │
└─────────────────────────────┘
```

### Background Treatment
- Full page background: cream `#E8E0D0`
- Primary nav bar: solid dark navy `#1E3A5F`
- Product card backgrounds: same dark navy
- Secondary nav row: cream (no background)

### Color Palette
- Primary: `#1E3A5F` (dark navy)
- Background: `#E8E0D0` (warm cream)
- Accent: `#C9A96E` (gold underline on active)
- Text on navy: `#FFFFFF`
- Text on cream: `#1A1A1A`
- Status badge: white with small green dot

### Typography Hierarchy
| Element | Yekan Bakh weight | Size (mobile) |
|---------|------------------|---------------|
| Restaurant name | 500 | 18px |
| Primary nav label | 400 | 11px |
| Secondary nav | 500 | 13px |
| Product name (italic treatment) | 400 italic | 15px |
| Description | 300 | 12px |
| Price | 600 | 14px |
| Status badge | 400 | 10px |

### Product Image Treatment
- **Shape:** circle (cropped square inside circular mask)
- **Size:** ~120px diameter inside 140px card
- **Placement:** centered in the dark navy card
- **Background:** food photo on dark plate/background fills circle
- **No border** on image; card background acts as frame

### Decorative Elements
- Gold underline (2px) on active nav items
- Small "Available" badge top-left of card with green dot
- Arrow icon bottom-right of card (→) indicating detail view
- Notification badge on cart icon (circle with number)

### Product Information Arrangement
Inside each card:
1. Circular food photo (dominant)
2. Status badge (top-left, small)
3. Price (top-right, gold)
4. Below card: italic product name (1 line)
5. Description truncated (1 line + "...")
6. Arrow indicator

### Category Presentation
- **Primary:** horizontal icon row on dark navy bar (5 categories, scrollable if more)
- **Secondary:** horizontal text tabs below bar
- Active state: gold underline below icon/label
- Icon style: simple line icons (bowl, rice, soup, salad, sushi)

### Mobile Adaptation Strategy
- Already mobile-native — reference is 375px viewport
- At 320px: cards shrink to ~130px wide, 2-col maintained
- At 375-430px: standard 2-col
- At 768px+: optional 3-col or keep 2-col with max-width container

### Desktop Adaptation Strategy
- Max-width container (720px) centered
- Grid becomes 3-col or 4-col
- Primary nav: icons remain horizontal
- Detail view: image on right, info on left (or full-width image + side panel)

### Required Interactive Elements
- **Primary nav tap** → switches category (gold underline animates)
- **Secondary nav tap** → filters within category
- **Card tap** → opens detail view (full-screen modal)
- **Cart badge** → opens cart drawer
- **Heart icon** (detail view) → adds to favorites

### Detail View (per reference right screen)
- Back arrow top-left
- Large circular food photo (diameter ~220px) centered on cream
- Product name in italic script
- Heart icon top-right
- Dark navy info panel below:
  - Nutrition bar: "300ml  359cal" | heart "348"
  - Description paragraph (full)
  - Ingredients list
  - Large price "$5" on right
  - Quantity control (− 1 +) and "order" pill button

### Persian RTL Adaptation
- Restaurant name: right-aligned
- Cart badge: left side (mirrors)
- Primary nav: icon order reverses
- Secondary nav: first tab becomes rightmost
- Card layout: image-center preserved (symmetric)
- Detail view: image centered, text RTL
- Price moves to left side in info panel

### Visual Fidelity Requirements (MUST PRESERVE)
1. **Dark navy primary nav bar with icon labels** — defining feature
2. **Two-level navigation** (categories + sub-categories)
3. **Circular food photos inside dark square cards** — signature composition
4. **Italic script product names** — unique typography voice
5. **Gold underline active state**
6. **"Available" status badge**
7. **Detail view with nutrition bar**

---

## REF-02 — Bakery Poster

**Reference file:** `Instagram Stori Menu Treatsy.jpg`
**Proposed template ID:** `template-02-bakery-poster`
**Working name:** «پوستر شیرینی‌فروشی»
**Target business type:** شیرینی‌فروشی، قنادی، کافه دسر، نانوایی فانتزی

### Composition Structure

```
┌─────────────────────────────┐
│         [Treatsy logo]      │  ← Small illustrated logo centered
│           M E N U           │  ← Large serif display title
├─────────────────────────────┤
│ ┌────┐  Melveé Brownie      │  ← Card 1: image LEFT, text RIGHT
│ │IMG │  IDR 22,000 /box of 4│
│ └────┘  Fudgy chocolate...  │
│         Brownies dengan...   │
├─────────────────────────────┤
│ Brown Butter...  ┌────┐     │  ← Card 2: image RIGHT, text LEFT (ALTERNATES)
│ IDR 12,000 / Pcs │ IMG │    │
│ Chewy chocolate..└────┘     │
├─────────────────────────────┤
│ ┌────┐  BerryCloud Puff     │  ← Card 3: image LEFT again
│ │IMG │  IDR 12,000 / Pcs    │
│ └────┘  Crispy puff...      │
├─────────────────────────────┤
│ OG Chocolate...  ┌────┐     │  ← Card 4: image RIGHT
│ IDR 13,000 / Pcs │ IMG │    │
├─────────────────────────────┤
│ ┌────┐  Tiny Cheese Tart    │  ← Card 5: image LEFT
│ │IMG │  IDR 26,000 /box of 4│
│ └────┘  Soft and creamy...  │
├─────────────────────────────┤
│  📞 082152265495  @treatsy_id │  ← Dark brown footer bar
└─────────────────────────────┘
```

### Background Treatment
- Full page: warm cream `#F2E8D5`
- Card borders: thin dark brown `#4A3628` (rounded rectangle, ~12px radius)
- Footer: solid dark brown `#3C2A1E`
- Thin horizontal divider under product name/price inside cards

### Color Palette
- Background: `#F2E8D5` (warm cream, parchment feel)
- Card border: `#4A3628` (dark chocolate brown)
- Text primary: `#2A1A10` (near-black brown)
- Footer background: `#3C2A1E`
- Footer text/icon: `#F2E8D5`
- Price number: `#2A1A1A` extra bold

### Typography Hierarchy
| Element | Yekan Bakh weight | Size | Style |
|---------|------------------|------|-------|
| "MENU" title | 800 | 48px | Tall display |
| Product name | 600 | 20px | Serif-like |
| Price number | 800 | 36px | Extra large |
| Currency/unit | 500 | 11px | Uppercase |
| Description primary | 400 | 13px | |
| Description secondary (translation) | 300 | 11px | lighter |

### Product Image Treatment
- **Shape:** rounded rectangle (~8px radius)
- **Size:** ~140×140px square
- **Placement:** alternates LEFT / RIGHT on each card
- **Background:** clean white/light with stacked product photography
- **Style:** stacked/heroic product shots (multiple items stacked vertically)

### Decorative Elements
- Thin horizontal divider under name/price (full card width)
- Rounded card borders (not heavy, just subtle)
- Small illustrated logo at top (in reference: cookie character)
- WhatsApp icon + phone number on footer
- Instagram icon + handle on footer

### Product Information Arrangement
Per card:
1. Image on alternating side (140×140)
2. Product name (top, large)
3. Price line: currency + large number + unit
4. Thin divider
5. Primary description (1-2 lines)
6. Secondary description (smaller, lighter — bilingual in reference)

### Category Presentation
- **Single-section menu** in reference (no visible categories)
- For multi-category adaptation: category heading with decorative divider between sections
- Category title: large serif, centered, with thin horizontal rules on sides

### Mobile Adaptation Strategy
- Reference is Instagram Story format (9:16, ~400×700)
- At 320px: cards reduce padding, image ~110px
- At 375-430px: standard
- At 768px+: 2-col cards (alternating pattern per column) or keep single-col with max-width 500px

### Desktop Adaptation Strategy
- Max-width 560px centered (poster feel preserved)
- OR: 2-col layout maintaining alternating pattern
- Image-text alternation preserved per card regardless of column

### Required Interactive Elements
- Card tap → product detail modal
- Price and description visible on card (no hidden info)
- Footer contact buttons (WhatsApp, Instagram) → external links
- Optional "افزودن به سبد" button below each card (subtle, not breaking poster feel)

### Persian RTL Adaptation
- Alternating pattern mirrors: first card has image RIGHT (not LEFT)
- Price number: Persian digits (۲۲٬۰۰۰)
- Currency: تومان (no IDR)
- Footer: phone + Instagram handle remain LTR for numbers/handles
- Bilingual descriptions: Persian primary, optional English secondary

### Visual Fidelity Requirements (MUST PRESERVE)
1. **Large centered "MENU" display title**
2. **Alternating image-side layout** — zigzag reading rhythm
3. **Stacked product photography** (heroic food shots)
4. **Rounded rectangle cards with thin borders**
5. **Extra-large price numbers** (dominant over product name)
6. **Bilingual description pattern** (Persian primary + smaller secondary)
7. **WhatsApp + Instagram footer**
8. **Warm cream parchment background**

---

## REF-03 — Green Zigzag Restaurant Card

**Reference file:** `Restaurant Menu Card design.jpg`
**Proposed template ID:** `template-03-zigzag`
**Working name:** «منوی زیگزاگ»
**Target business type:** فست‌فود، رستوران کژوال، برگرشاپ، پیتزافروشی

### Composition Structure

```
┌─────────────────────────────┐
│          ☁️                  │  ← Cloud/chef icon
│       OUR MENU               │  ← Large title
│                              │
│  [BEEF PIZZA]    Beef Pizza  │  ← Product 1: image LEFT of column
│  (circle)        Social...   │     text RIGHT
│         ╲                    │  ← Serpentine column
│          ╲  Black Burger     │  ← Product 2: image RIGHT
│             (circle)         │     text LEFT
│  Chicken    ╱                │
│  Steak  ╱  (circle)          │  ← Product 3: image LEFT
│         ╲                    │
│          ╲  Spaghetti        │  ← Product 4: image RIGHT
│            (circle)          │     text LEFT
│                              │
│ mdahos.unhabibrohan@...      │  ← Vertical email on right edge
│ +8801324399538               │  ← Phone bottom-left
└─────────────────────────────┘
```

### Background Treatment
- Full page: dark forest green `#1A3C2A`
- Background texture: large faded "FOOD" text at low opacity
- Central column: cream `#E8DFC0` serpentine path

### Color Palette
- Background: `#1A3C2A` (dark forest green)
- Serpentine column: `#E8DFC0` (cream)
- Product photos: circular, dark plates
- Title text: `#E8DFC0`
- Product name: `#FFFFFF`
- Description: `#C0D0C0` (muted green-white)
- Background "FOOD" text: `#FFFFFF` at 5-8% opacity

### Typography Hierarchy
| Element | Yekan Bakh weight | Size | Style |
|---------|------------------|------|-------|
| Background "FOOD" | 800 | 200px | Ultra light opacity |
| "OUR MENU" title | 800 | 48px | Bold sans |
| Product name | 700 | 22px | Bold |
| Description | 400 | 13px | Regular |
| Email (vertical) | 400 | 11px | Rotated |
| Phone | 500 | 14px | |

### Product Image Treatment
- **Shape:** perfect circle
- **Size:** ~120px diameter
- **Placement:** alternates LEFT/RIGHT of serpentine column
- **Background:** food on dark plate, circular crop
- **Effect:** slight drop shadow to separate from green background

### Decorative Elements
- **Serpentine/curved central column** — THE defining feature
- Large faded "FOOD" text as background texture
- Cloud/chef-hat icon at top
- Vertical email address on right edge (rotated 90°)
- Phone number at bottom-left

### Product Information Arrangement
Per product:
1. Circular food image (alternating side)
2. Product name (bold, 22px)
3. Short description (2-3 lines, muted color)
- Name and description always on the OPPOSITE side of the image
- The serpentine column visually separates them

### Category Presentation
- Single-section menu in reference
- For adaptation: category title centered above serpentine, with decorative horizontal rule

### Mobile Adaptation Strategy
- At 320px: serpentine column narrows, circles shrink to ~90px
- Alternating pattern: may need to collapse to single-column at very narrow widths
- At 375px+: full serpentine pattern preserved

### Desktop Adaptation Strategy
- Max-width 600px centered
- Serpentine column can widen slightly
- OR: keep mobile composition (it's poster-like, works at any width)
- Vertical email moves to far right edge

### Required Interactive Elements
- Circle image tap → product detail
- Product name tap → product detail
- Subtle "افزودن" button below each description (doesn't break composition)

### Persian RTL Adaptation
- Serpentine column direction: same (it's symmetric)
- First product: image on RIGHT (mirrors reference)
- Vertical email rotates to LEFT edge
- Phone stays bottom-RIGHT
- "OUR MENU" → title in Persian (e.g., "منوی ما")

### Visual Fidelity Requirements (MUST PRESERVE)
1. **Serpentine/curved central cream column** — non-negotiable signature
2. **Circular food photos alternating left/right**
3. **Large faded background typography** ("FOOD" or Persian equivalent)
4. **Dark forest green + cream color pairing**
5. **Vertical rotated email on edge**
6. **Cloud/chef icon at top**
7. **Text always opposite to image across the column**

---

## REF-04 — Coffee App UI (Harbani)

**Reference file:** `Coffee App UI by muhammad harbani on Dribbble.jpg`
**Proposed template ID:** `template-04-coffee-warm`
**Working name:** «اپ کافه گرم»
**Target business type:** کافه، قهوه‌خانه، کافی‌شاپ مدرن

### Composition Structure

**Home screen:**
```
┌─────────────────────────────┐
│  [Illustration: woman+cup]  │  ← Top illustration area
│  Sudah ngopi hari ini?      │  ← Headline
│  [PESAN SEKARANG]           │  ← CTA button
├─────────────────────────────┤
│  ☕  🧋  🥐  🍶  🍞          │  ← Category pills (5 round icons)
│  Kopi  Non  Cake  Lit  Bubuk│
├─────────────────────────────┤
│  Favorit                    │  ← Section heading
│  ┌─────┐  ┌─────┐           │
│  │AMR♡+│  │CAR♡+│           │  ← 2 large favorite cards
│  │Americano Caramel │       │
│  │Rp15.000  Rp28.000│       │
│  └─────┘  └─────┘           │
│  Cocok untuk mu             │
│  [item1+] [item2+] [item3+] │  ← Horizontal recommendations
├─────────────────────────────┤
│  🏠  🍽  📷  ✉  👤          │  ← Bottom nav (5 icons)
└─────────────────────────────┘
```

**Detail screen:**
```
┌─────────────────────────────┐
│  ←           ⋯  ⊕           │  ← Top nav
├─────────────────────────────┤
│   ╭─────────────────╮       │
│   │  BROWN TOP HALF  │       │  ← Split hero: brown top
│   │  [LATTE IMAGE]   │       │  ← Image straddles the split
│   │  CREAM BOT HALF  │       │  ← Cream bottom
│   ╰─────────────────╯       │
├─────────────────────────────┤
│  Oreo Latte                 │  ← Product name
│  Espresso, susu, sirup...   │  ← Description
│  Rp 28.000                  │  ← Price
├─────────────────────────────┤
│  Sugar level  ○Normal Less  │  ← Options section
│  Size  ○Regular Large(+3000)│
│  Ice level  Normal Less No  │
│  Topping                    │
│  ☕  🍬  ⚫  🟠  🍪          │  ← Topping icons with prices
├─────────────────────────────┤
│  Total Rp 44.000    [Pesan] │  ← Bottom bar with total + order
└─────────────────────────────┘
```

### Background Treatment
- Home: very light cream `#FAF5EE`
- Category pills: beige rounded rectangles with circle icons inside
- Detail top half: warm brown `#C49B7A`
- Detail bottom half: cream `#F0E6D3`
- Bottom bar: white with subtle shadow

### Color Palette
- Primary brown: `#C49B7A` (warm latte brown)
- Cream background: `#FAF5EE`
- Cream panel: `#F0E6D3`
- Text dark: `#2A1E14`
- Text muted: `#8A7A6A`
- Accent: darker brown `#8B6B4F` (buttons)
- Selected state: `#C49B7A` (brown fill)

### Typography Hierarchy
| Element | Yekan Bakh weight | Size |
|---------|------------------|------|
| Headline (home top) | 700 | 22px |
| Section header | 700 | 18px |
| Category label | 500 | 11px |
| Product name | 700 | 16px |
| Price | 700 | 18px |
| Description | 400 | 13px |
| Option label | 600 | 14px |
| Option choice | 400 | 13px |
| Bottom bar total | 700 | 18px |

### Product Image Treatment
- **Home cards:** rounded rectangle with food image inside (~120×120)
- **Detail hero:** large image straddling the brown/cream split (~240×240)
- **Shape:** rounded rectangle (~16px radius)
- **Style:** realistic food photography, centered

### Decorative Elements
- Top illustration (woman with coffee cup) — will be replaced with photographic hero or illustration
- Circular category icons inside rounded rectangles
- Heart icons on favorite cards (♡ filled/unfilled)
- Plus icons for quick add
- Bottom nav with home icon highlighted (rounded rectangle background)

### Product Information Arrangement
Home card:
1. Image (rounded rect)
2. Heart icon top-right
3. Plus icon bottom-right
4. Product name below
5. Description (1 line)
6. Price

Detail view:
1. Split-color hero (brown top / cream bottom)
2. Image centered across split
3. Product name, description, price
4. Options sections (radio buttons)
5. Topping row (circular icons with prices)
6. Bottom bar: total + order button

### Category Presentation
- **Horizontal circular icon pills** with labels below
- Active state: brown fill
- Inactive: beige fill
- 5 categories visible, horizontally scrollable

### Mobile Adaptation Strategy
- Reference is mobile-native (375px)
- At 320px: category pills shrink, cards stack narrower
- Favorite cards: keep 2-col, shrink images

### Desktop Adaptation Strategy
- Max-width 480px centered (mobile app feel preserved)
- OR: expand to 2-col home grid
- Detail view: image left (split hero), options right

### Required Interactive Elements
- Category pill tap → filter products
- Favorite card tap → detail view
- Plus icon tap → quick add to cart (with animation)
- Heart tap → toggle favorite
- Option radio buttons → update price
- Topping tap → toggle topping (with price update)
- Bottom bar "Pesan" → add configured item to cart
- Bottom nav → home/menu/scan/inbox/profile

### Persian RTL Adaptation
- Headline: right-aligned Persian (e.g., "امروز قهوه خوردی؟")
- Category pills: order reverses
- Bottom nav: RTL order
- Detail view: split hero preserved (symmetric)
- Options: labels RTL, radio buttons RTL
- Currency: تومان with Persian digits

### Visual Fidelity Requirements (MUST PRESERVE)
1. **Illustration/photo top section with headline + CTA**
2. **Circular category icon pills**
3. **Split-color detail hero** (brown top / cream bottom with image bridging)
4. **Favorite cards with heart + plus**
5. **Options with radio buttons** (sugar, size, ice)
6. **Topping row with circular icons**
7. **Bottom bar with total + order button**
8. **Warm brown + cream color system**

---

## REF-05 — Dark Mode Food Delivery

**Reference file:** `Dark Mode Food Delivery App UI Design _ Minimalist Mobile Interface.jpg`
**Proposed template ID:** `template-05-dark-delivery`
**Working name:** «تحویل تاریک»
**Target business type:** رستوران با منوی گسترده، فست‌فود، مجموعه‌های چند شعبه‌ای

### Composition Structure

```
┌─────────────────────────────┐
│ 9:41              📶 🔋     │
├─────────────────────────────┤
│ 🔍 Search restaurants...  ≡ │  ← Search bar
├─────────────────────────────┤
│  🍕   🍔   🍣   🌿   🧁     │  ← Category circles
│ Pizza Burg Sushi Vegan Dess  │
├─────────────────────────────┤
│ ┌────────┐ ┌────────┐       │
│ │ [FOOD] │ │ [FOOD] │       │  ← 2-column product grid
│ │Restaurant Restaurant│    │
│ │★★★★★  ★★★★☆│       │
│ │🕐10m $2.50 🕐10m $2.70│  │
│ └────────┘ └────────┘       │
│ ┌────────┐ ┌────────┐       │
│ │ [FOOD] │ │ [FOOD] │       │
│ └────────┘ └────────┘       │
├─────────────────────────────┤
│  🏠   🔍   📋   👤          │  ← Bottom nav
│ Home  Search Orders Profile  │
└─────────────────────────────┘
```

### Background Treatment
- Full page: pure black `#0D0D0D`
- Cards: dark gray `#1E1E1E` with subtle border
- Search bar: slightly lighter gray `#1A1A1A`
- Bottom nav: same black with separator line

### Color Palette
- Background: `#0D0D0D` (near-black)
- Card: `#1E1E1E` (dark gray)
- Search bar: `#1A1A1A`
- Text primary: `#FFFFFF`
- Text secondary: `#8A8A8A`
- Accent: gold `#D4A94A` (stars)
- Price: `#FFFFFF`
- Category circles: `#2A2A2A`

### Typography Hierarchy
| Element | Yekan Bakh weight | Size |
|---------|------------------|------|
| Search placeholder | 400 | 15px |
| Category label | 500 | 11px |
| Product name | 700 | 15px |
| Meta (stars, distance) | 400 | 12px |
| Price | 700 | 16px |
| Bottom nav label | 500 | 11px |

### Product Image Treatment
- **Shape:** rounded rectangle (~12px radius)
- **Size:** full card width (~160px), height ~120px
- **Aspect ratio:** 4:3
- **Style:** realistic food photography
- **No border** on image

### Decorative Elements
- Gold star ratings (★★★★★)
- Clock icon + distance for delivery time
- Category circles with emoji inside
- Filter icon on search bar

### Product Information Arrangement
Per card:
1. Food image (4:3, top)
2. Product/restaurant name (bold, white)
3. Star rating row (gold stars)
4. Meta: clock icon + distance + price (right-aligned)

### Category Presentation
- **Horizontal circle row** with emoji icons
- Circle background: `#2A2A2A`
- Emoji centered in circle
- Label below circle (small, white)
- Scrollable if more than 5

### Mobile Adaptation Strategy
- 2-col grid at all mobile widths
- At 320px: cards shrink but remain 2-col
- Category circles: fixed ~60px diameter, scrollable

### Desktop Adaptation Strategy
- Max-width 480px (mobile app preserved)
- OR: 3-col or 4-col grid on desktop
- Category circles remain horizontal

### Required Interactive Elements
- Search bar → filter products
- Category circle tap → filter by category
- Card tap → product detail modal
- Star ratings (display only)
- Bottom nav navigation

### Persian RTL Adaptation
- Search bar: icon moves to right
- Category order reverses
- 2-col grid: preserved (symmetric)
- Price + meta: RTL layout
- Bottom nav: RTL

### Visual Fidelity Requirements (MUST PRESERVE)
1. **Pure dark mode (near-black)**
2. **Search bar at top**
3. **Category circles with emoji**
4. **2-column product grid**
5. **Star ratings on each card**
6. **Distance + time meta**
7. **Bottom navigation bar**

---

## REF-06 — Neumorphic Recipe App

**Reference file:** `Creamy Neumorphic UI Design 🧈 _ Aesthetic Recipe & Food App UI Inspiration.jpg`
**Proposed template ID:** `template-06-neumorphic`
**Working name:** «نئومورفیک کرمی»
**Target business type:** کافه دنج، رستوران خانگی، منوی صبحانه و برانچ

### Composition Structure

```
┌─────────────────────────────┐
│ Let's Cook Something Good.  │  ← Large serif headline
│ Discover your next...       │  ← Subtitle
├─────────────────────────────┤
│ 🔍 Search delicious...    ≡ │  ← Rounded search bar (neumorphic)
├─────────────────────────────┤
│ ┌───────────────────────┐   │
│ │   [PANCAKE IMAGE]     │   │  ← Hero card (neumorphic)
│ │  Fluffy Morning Panc. │   │
│ │  🕐 20 min · Easy  📑  │   │
│ │      ● ○ ○ ○          │   │  ← Dot pagination
│ └───────────────────────┘   │
├─────────────────────────────┤
│  ☕     🍜    🍽    🧁       │  ← Category buttons
│Breakfast Lunch Dinner Dessert│
├─────────────────────────────┤
│  Popular Recipes         >  │
│  ┌─────────────────────┐    │
│  │ [IMG] Creamy Garlic  ♡  │  ← List item
│  │       25 min Medium  │    │
│  └─────────────────────┘    │
│  ┌─────────────────────┐    │
│  │ [IMG] Avocado Power  ♡  │
│  └─────────────────────┘    │
├─────────────────────────────┤
│  🏠   🔍   ♡   👤          │  ← Bottom nav (home = gold circle)
└─────────────────────────────┘
```

### Background Treatment
- Full page: very light cream `#FAF6EE`
- All cards/elements: slightly raised with **neumorphic shadows**
- Neumorphic shadow: light shadow top-left, dark shadow bottom-right

### Color Palette
- Background: `#FAF6EE` (very light cream)
- Element surface: `#F5EDDF` (slightly darker cream)
- Shadow light: `#FFFFFF`
- Shadow dark: `#E0D8C8`
- Accent: soft gold `#F0C878`
- Text primary: `#3A2E20` (dark brown)
- Text secondary: `#8A7A68`

### Typography Hierarchy
| Element | Yekan Bakh weight | Size | Style |
|---------|------------------|------|-------|
| Headline | 700 | 32px | Serif feel |
| Subtitle | 400 | 15px | |
| Section header | 700 | 20px | Serif |
| Product name | 600 | 17px | |
| Meta (time, difficulty) | 400 | 13px | |
| Category label | 500 | 13px | |

### Product Image Treatment
- **Hero card:** large image (~320×200) with rounded corners (~20px radius)
- **List items:** small square image (~80×80) with rounded corners (~12px radius)
- **Style:** realistic food photography with natural light

### Decorative Elements
- **Neumorphic soft shadows** on all elements (raised effect)
- Large rounded corners throughout (16-24px)
- Gold dot pagination under hero card
- Bookmark/heart icons on list items
- Selected category: gold fill with icon
- Home nav icon: gold circle background

### Product Information Arrangement
Hero card:
1. Large image (top, full width)
2. Product name (bold, below image)
3. Meta: time + difficulty (with icons)
4. Bookmark icon (right)
5. Dot pagination (bottom)

List item:
1. Small square image (left)
2. Product name + meta (right of image)
3. Heart icon (far right)

### Category Presentation
- **Horizontal row of 4 rounded-square buttons**
- Each: icon on top, label below
- Inactive: neumorphic raised cream
- Active: gold fill with dark icon

### Mobile Adaptation Strategy
- Mobile-native reference
- Neumorphic shadows must remain subtle at all sizes
- Hero card full width
- List items full width

### Desktop Adaptation Strategy
- Max-width 480px centered (mobile app feel)
- OR: 2-col popular recipes list
- Category buttons: may expand to 4-col row

### Required Interactive Elements
- Search bar → filter
- Hero card swipe (dot pagination)
- Category button tap → filter
- List item tap → detail view
- Heart tap → toggle favorite
- Bottom nav navigation

### Persian RTL Adaptation
- Headline: right-aligned Persian
- Search icon: right side
- Heart icons: right side of list items
- Category order reverses
- Bottom nav RTL

### Visual Fidelity Requirements (MUST PRESERVE)
1. **Neumorphic soft shadows** on all elements — defining feature
2. **Large rounded corners** throughout
3. **Serif-style Persian typography**
4. **Gold accent color**
5. **Large hero card with pagination**
6. **Category buttons with icons**
7. **Very light cream background**
8. **Bookmark hearts on list items**

---

## REF-07 — Full-Bleed Category Bands

**Reference file:** `download (2).jpg`
**Proposed template ID:** `template-07-bands`
**Working name:** «نوارهای رنگی»
**Target business type:** رستوران با دسته‌بندی متنوع، کافه رستوران، منوی چند بخشی

### Composition Structure

```
┌─────────────────────────────┐
│  [FISH - partial top band]  │  ← Band 1: dark blue
├─────────────────────────────┤
│  BREAKFAST          [pancak]│  ← Band 2: peach
│                    [stack]  │
├─────────────────────────────┤
│ [mussels]   PASTA           │  ← Band 3: white
├─────────────────────────────┤
│        PIZZA         [pizza]│  ← Band 4: orange
├─────────────────────────────┤
│ [eggs]  LUNCH               │  ← Band 5: pink
├─────────────────────────────┤
│        COFFEE    [coffee ☕] │  ← Band 6: mint
├─────────────────────────────┤
│ [cocktail] COCKTAILS         │  ← Band 7: dark navy
└─────────────────────────────┘
```

### Background Treatment
- **Each band is a full-width color block** — no unified page background
- Bands alternate image position (left/right)

### Color Palette (per band)
| Band | Color | Text color |
|------|-------|-----------|
| Breakfast | `#F0B894` (peach) | `#2A2A2A` |
| Pasta | `#FFFFFF` (white) | `#2A2A2A` |
| Pizza | `#E8935A` (orange) | `#FFFFFF` |
| Lunch | `#F0E0E0` (pink) | `#2A2A2A` |
| Coffee | `#7CC8A8` (mint) | `#2A2A2A` |
| Cocktails | `#2A3040` (dark navy) | `#FFFFFF` |

### Typography Hierarchy
| Element | Yekan Bakh weight | Size | Style |
|---------|------------------|------|-------|
| Category name | 800 | 28px | Wide-tracked uppercase |
| (Letter-spacing: 0.3em) | | | |

### Product Image Treatment
- **Shape:** full-bleed within band (no crop shape)
- **Size:** ~120×120px within band
- **Placement:** alternates LEFT / RIGHT on each band
- **Style:** realistic food photography, no background removal

### Decorative Elements
- **Wide-tracked letter spacing** on category names (0.2-0.3em)
- Alternating image position creates zigzag rhythm
- Each band has a signature color

### Product Information Arrangement
- Band = category section
- Category name: wide-tracked uppercase centered or offset
- Food image: opposite side of name
- For multi-product bands: image represents the category

### Category Presentation
- **Categories ARE the full-bleed bands** — no separate navigation
- Tapping a band navigates to that category's products
- Each band has its own signature color

### Mobile Adaptation Strategy
- Bands are naturally mobile-friendly (full-width)
- At 320px: category name font reduces, image shrinks
- Band height: ~100px each (7 bands = 700px total)

### Desktop Adaptation Strategy
- Max-width 480px centered (poster feel)
- OR: bands can expand to full desktop width
- Category names can grow larger

### Required Interactive Elements
- Band tap → navigate to category section
- Image tap → category preview or detail
- Scroll through bands (natural scroll)

### Persian RTL Adaptation
- Category names: Persian, wide-tracked (letter-spacing works for Persian too)
- Image positions mirror: first band image on RIGHT
- Category order reverses (top band becomes first RTL)

### Visual Fidelity Requirements (MUST PRESERVE)
1. **Full-bleed colored horizontal bands** — THE defining feature
2. **Each band has a unique signature color**
3. **Wide-tracked category names**
4. **Alternating image position** (left/right zigzag)
5. **No unified page background** — bands are the page

---

## REF-08 — Resto App (Green Beverage)

**Reference file:** `UI DESIGN _ Resto App.jpg`
**Proposed template ID:** `template-08-green-beverage`
**Working name:** «نوشیدنی سبز»
**Target business type:** آبمیوه‌فروشی، کافه نوشیدنی، بستر نوشیدنی سرد

### Composition Structure

```
┌─────────────────────────────┐
│  🔔①  Hello, Gaes           │  ← Greeting header (green)
│  Panas-panas gini...        │  ← Subtitle
│         ●● (overlapping     │  ← Decorative circles
│            circles top-right)│
├─────────────────────────────┤
│ ┌───┐                       │
│ │ M │   ┌──────────────┐    │  ← Vertical tab LEFT
│ │ a │   │ [IMG] Es Cend│   │  ← Product card with curve cutout
│ │ k │   │ Es Cendol Enak│   │
│ │ a │   │ Rp. Xx   8.5 +│   │
│ │ n │   └──────────────┘    │
│ │ a │   ┌──────────────┐    │
│ │ n │   │ [IMG] Es Teh │   │
│ └───┘   │ Es Teh Manis  │   │
│ ┌───┐   │ Rp. Xx   8.0 +│   │
│ │ M │   └──────────────┘    │
│ │ i │                       │
│ │ n │                       │
│ │ u │                       │
│ │ m │                       │
│ │ a │                       │
│ │ n │                       │
│ └───┘                       │
│ ┌───┐                       │
│ │ C │                       │
│ │ e │                       │
│ │ m │                       │
│ │ i │                       │
│ │ l │                       │
│ │ a │                       │
│ │ n │                       │
│ └───┘                       │
├─────────────────────────────┤
│  🏠  💼  [👜]  👤  🚪      │  ← Bottom nav (bag = large center)
└─────────────────────────────┘
```

### Background Treatment
- Page background: white
- Header: olive green `#3D5C40` with overlapping circle decoration
- Product cards: khaki/olive `#B8A872` with curved right-side cutouts

### Color Palette
- Primary olive: `#3D5C40`
- Khaki: `#B8A872`
- Accent: gold stars `#FFC107`
- Text on green: `#FFFFFF`
- Text on khaki: `#FFFFFF`
- Background: `#FFFFFF`

### Typography Hierarchy
| Element | Yekan Bakh weight | Size |
|---------|------------------|------|
| Greeting | 800 | 24px |
| Subtitle | 400 | 13px |
| Vertical tab label | 700 | 14px (rotated) |
| Product name | 700 | 16px |
| Price | 600 | 14px |
| Rating | 600 | 12px |

### Product Image Treatment
- **Shape:** rounded rectangle (~8px radius)
- **Size:** ~100×100px inside card
- **Placement:** left side of card
- **Style:** realistic beverage photography

### Decorative Elements
- **Overlapping circles** in header (olive green, different opacities)
- **Curved cutouts** on right side of product cards
- **Vertical rotated tabs** on left edge
- Notification badge on bell icon
- Star ratings

### Product Information Arrangement
Per card:
1. Square image (left)
2. Product name (right, top)
3. Price (right, middle)
4. Star rating + number (right, bottom-left)
5. Circular "+" button (far right)

### Category Presentation
- **Vertical rotated tabs on left edge**
- Each tab: rounded rectangle with text rotated 90°
- Active tab: highlighted background
- 3 categories visible

### Mobile Adaptation Strategy
- Vertical tabs take ~40px on left
- Cards fill remaining width
- At 320px: cards compress but maintain layout

### Desktop Adaptation Strategy
- Max-width 480px (mobile app feel)
- OR: vertical tabs move to left sidebar on desktop
- Cards expand to fill available width

### Required Interactive Elements
- Vertical tab tap → switch category
- Card tap → product detail
- "+" button tap → quick add to cart
- Bottom nav navigation
- Large center bag button → open cart

### Persian RTL Adaptation
- Vertical tabs move to RIGHT edge (RTL)
- Curved cutouts mirror to left side
- Bottom nav RTL
- Greeting: right-aligned Persian
- Indonesian text → Persian (e.g., "سلام، دوست عزیز")

### Visual Fidelity Requirements (MUST PRESERVE)
1. **Vertical rotated side tabs** — defining feature
2. **Overlapping circular shapes in header**
3. **Curved card cutouts** on one side
4. **Large center bottom-nav button** (bag icon)
5. **Olive green + khaki color pairing**
6. **Greeting header with notification bell**

---

## REF-09 — Dark Editorial Food UI

**Reference file:** `download (1).jpg`
**Proposed template ID:** `template-09-dark-editorial`
**Working name:** «تحریریه تاریک»
**Target business type:** رستوران ایتالیایی، رستوران پریمیوم، منوی هنری

### Composition Structure

```
┌─────────────────────────────┐
│  ╭──[pasta]──╮              │
│  │ 500 CAL   │  Spaghetti   │  ← Product 1: top-left
│  ╰───────────╯  meat frying │
│                  Welcome...  │
│                  catalog —   │
│                              │
│         ╭──[spaghetti]──╮    │
│  Spaghetti  │  410 CAL    │   │  ← Product 2: middle-right
│  with Olive  ╰────────────╯  │
│  Oil          Welcome...     │
│                              │
│  ╭──[pesto]──╮               │
│  │ 450 CAL   │  Taco        │  ← Product 3: middle-left
│  ╰───────────╯  Soup Recipe │
│                  Welcome...  │
│                              │
│               ╭──[seafood]──╮│
│  Spaghetti     │  370 CAL   ││  ← Product 4: bottom-right
│  with Olive    ╰────────────╯│
│  Oil            Welcome...   │
└─────────────────────────────┘
```

### Background Treatment
- Full page: dark navy `#1E2330`
- Thin curved connecting lines between food circles (decorative)
- Small scattered decorative elements (basil leaves, tomatoes)

### Color Palette
- Background: `#1E2330` (dark navy)
- Text primary: `#FFFFFF`
- Text secondary: `#A0A8B8`
- Accent: gold `#D4A94A` (calorie badges)
- Connecting lines: `#C0B080` (muted gold)
- Circle outlines: subtle `#3A4050`

### Typography Hierarchy
| Element | Yekan Bakh weight | Size | Style |
|---------|------------------|------|-------|
| Product title | 400 italic | 28px | Script feel |
| Subtitle | 500 | 16px | |
| Description | 300 | 13px | |
| Calorie badge | 700 | 10px | Gold on dark |
| "catalog —" link | 400 | 11px | |

### Product Image Treatment
- **Shape:** perfect circle
- **Size:** ~140px diameter
- **Placement:** asymmetric (top-left, middle-right, middle-left, bottom-right)
- **Background:** food in dark bowls/plates
- **Effect:** subtle circular outline around each

### Decorative Elements
- **Thin curved lines connecting food circles** (like a constellation)
- **Gold calorie badges** (small rectangles)
- Scattered basil leaves, tomatoes, milk drops
- "catalog —" links with arrow

### Product Information Arrangement
Per product:
1. Circular food image (asymmetric placement)
2. Gold calorie badge (small rectangle near image)
3. Product title in italic (large)
4. Subtitle
5. Description paragraph
6. "catalog —" link

### Category Presentation
- Single-section editorial in reference
- For adaptation: category as section with editorial intro text

### Mobile Adaptation Strategy
- At 320px: circles shrink to ~100px, layout compresses
- Asymmetric placement preserved but tighter
- At 375px+: full composition

### Desktop Adaptation Strategy
- Can expand to larger asymmetric layout
- More products visible
- Connecting lines become more prominent

### Required Interactive Elements
- Circle image tap → product detail
- Title tap → product detail
- "catalog —" link → category view

### Persian RTL Adaptation
- Italic script treatment: use Yekan Bakh Light (300) for similar feel
- Asymmetric layout mirrors
- Connecting lines redraw for RTL flow
- Calorie badges remain

### Visual Fidelity Requirements (MUST PRESERVE)
1. **Thin curved connecting lines between food circles** — signature
2. **Asymmetric circular photo placement**
3. **Gold calorie badges**
4. **Italic script product titles** (large)
5. **Dark navy background**
6. **Scattered decorative food elements**
7. **Editorial text blocks (not cards)**

---

## REF-10 — Korean Café Menu Poster

**Reference file:** `menu.jpg`
**Proposed template ID:** `template-10-korean-grid`
**Working name:** «گرید کره‌ای»
**Target business type:** کافه مدرن، کافه دسر، برانچ کافه

### Composition Structure

```
┌─────────────────────────────┐
│        맛나당                 │  ← Large Korean title
│     • CAFE & DESSERT •      │  ← Subtitle
│                      🌿     │  ← Leaf decoration
├─────────────────────────────┤
│  BRUNCH                     │  ← Section header
│  [10.00 – 14.00 ONLY]       │  ← Time label (gold box)
├─────┬─────┬─────┬─────┬─────┤
│ 01  │ 02  │ 03  │ 04  │ 05  │  ← Numbered columns
│Avoca│Crea │Chick│Scram│Korea│
│Egg  │Mush │Katsu|Croi │Beef │
│Toast|room |Sand |ssant|Rice │
│Sourd|Toast|Japa |Butter|Stea│
│ough,|with |nese |scram|med  │
│smash|crea │milk |bled |rice │
│     │my   │bread|egg  │bowl │
│     │     │     │     │     │
│[IMG]│[IMG]│[IMG]│[IMG]│[IMG]│  ← Photos at bottom
│Rp38K│Rp35K│Rp42K│Rp39K│Rp45K│  ← Prices below photos
├─────┴─────┴─────┴─────┴─────┤
│  DESSERT          🌿        │  ← Section + leaf divider
├─────┬─────┬─────┬─────┬─────┤
│ (same 5-column pattern)     │
├─────┴─────┴─────┴─────┴─────┤
│  DRINKS           🌿        │
├─────┬─────┬─────┬─────┬─────┤
│ (same 5-column pattern)     │
├─────┴─────┴─────┴─────┴─────┤
│  SIGNATURE RECOMMENDATION   │  ← Featured bar
│  [Chicken Katsu + Latte]    │
│  [Cheesecake + Matcha]      │
└─────────────────────────────┘
```

### Background Treatment
- Full page: warm cream `#F5EDE0`
- Section dividers: decorative leaf illustrations
- Time label: gold/beige box

### Color Palette
- Background: `#F5EDE0` (warm cream)
- Text primary: `#1A1410` (dark brown)
- Text secondary: `#6A5A4A`
- Time label box: `#E8D8B8` (gold/beige)
- Leaf decorations: `#8A7A5A` (muted brown-green)

### Typography Hierarchy
| Element | Yekan Bakh weight | Size |
|---------|------------------|------|
| Main title | 800 | 48px |
| Subtitle | 500 | 14px (tracked) |
| Section header | 800 | 28px |
| Time label | 600 | 11px |
| Item number | 500 | 13px |
| Item name | 700 | 14px |
| Description | 300 italic | 12px |
| Price | 600 | 14px |

### Product Image Treatment
- **Shape:** rounded rectangle (~8px radius)
- **Size:** ~100×80px (wider than tall)
- **Placement:** bottom of each column
- **Style:** top-down food photography on white/light plates
- **Consistent:** all photos similar style and size

### Decorative Elements
- Leaf branch illustrations as section dividers
- Top-right leaf decoration
- Numbered items (01-05)
- Time label in colored box

### Product Information Arrangement
Per column:
1. Number (01, 02...)
2. Item name (bold)
3. Description (italic, 2-3 lines)
4. Food photo
5. Price (below photo)

### Category Presentation
- **5-column uniform grid per section**
- Section headers with decorative leaf dividers
- Time restriction note for BRUNCH section

### Mobile Adaptation Strategy
- At 320px: 5-col too tight → 3-col or 2-col with wrap
- At 375px: 5-col possible with small text
- Alternative: 2-col with items stacking vertically

### Desktop Adaptation Strategy
- Full 5-column grid preserved
- Max-width 900px
- Photos can grow larger

### Required Interactive Elements
- Column tap → product detail
- Signature recommendation tap → combo detail

### Persian RTL Adaptation
- 5-column grid reverses (01 becomes rightmost)
- Korean → Persian
- Leaf decorations mirror
- Time format adapts

### Visual Fidelity Requirements (MUST PRESERVE)
1. **5-column uniform grid** — signature structure
2. **Numbered items (01-05)**
3. **Photos aligned at bottom of columns**
4. **Prices below photos**
5. **Decorative leaf dividers between sections**
6. **Time restriction label in box**
7. **Signature Recommendation featured bar**

---

## REF-11 — Luxury European Cuisine

**Reference file:** `Modern European Cuisine Menu Poster with Avocado Soup Risotto Carpaccio and Grilled Octopus.jpg`
**Proposed template ID:** `template-11-luxury-editorial`
**Working name:** «لوکس تحریریه»
**Target business type:** رستوران لوکس، فاین داینینگ، رستوران اروپایی

### Composition Structure

```
┌─────────────────────────────┐
│        L U M I È R E         │  ← Wide-tracked name
│   MODERN EUROPEAN CUISINE    │  ← Subtitle
├─────────────────────────────┤
│  ╭────[soup]────╮            │
│  │  (avocado)   │  Avocado   │  ← Dish 1: top-left
│  ╰──────────────╯   Soup     │
│                  CREAMY...   │
│                  12.50       │
│                              │
│              ╭────[risotto]─╮│
│  Green       │  (pea risotto││  ← Dish 2: middle-right
│  Risotto     ╰──────────────╯│
│  BASIL...                    │
│  16.50                       │
│                              │
│  ╭────[carpaccio]╮           │
│  │  (raw beef)   │  Beef     │  ← Dish 3: middle-left
│  ╰───────────────╯  Carpaccio│
│                  BEEF...     │
│                  15.50       │
│                              │
│               ╭────[octopus]╮│
│  Grilled      │  (octopus)  ││  ← Dish 4: bottom-right
│  Octopus      ╰─────────────╯│
│  GRILLED...                  │
│  18.50                       │
│                              │
│    LUMIÈRE                   │
│    WHERE INGREDIENTS         │
│    TELL A STORY              │
└─────────────────────────────┘
```

### Background Treatment
- Full page: white wood texture `#F5F0E8`
- Thin circular outlines around each plate (subtle, light gray)

### Color Palette
- Background: `#F5F0E8` (white wood)
- Text primary: `#1A1A1A` (near-black)
- Accent: gold `#C9A96E`
- Plate outlines: `#E0D8C8`

### Typography Hierarchy
| Element | Yekan Bakh weight | Size | Style |
|---------|------------------|------|-------|
| "LUMIÈRE" header | 500 | 32px | Wide-tracked |
| Subtitle | 400 | 11px | Tracked |
| Dish title | 300 italic | 36px | Script feel |
| Description | 500 | 11px | All-caps |
| Price | 600 | 18px | Gold |
| Tagline | 400 | 10px | Tracked |

### Product Image Treatment
- **Shape:** circular (plate outline)
- **Size:** ~180px diameter
- **Placement:** asymmetric (alternating left/right)
- **Style:** top-down food photography on white plates
- **Effect:** thin circular outline around plate

### Decorative Elements
- **Thin circular outlines** around each plate
- **Script/italic dish titles** — defining feature
- Gold prices
- All-caps small descriptions
- Wide-tracked header
- Bottom tagline

### Product Information Arrangement
Per dish:
1. Circular food image (asymmetric)
2. Thin circular outline around image
3. Script title next to image
4. All-caps description below title
5. Gold price below description

### Category Presentation
- Single-section in reference (4 dishes)
- For adaptation: section header with wide-tracked title + subtitle

### Mobile Adaptation Strategy
- At 320px: circles shrink to ~120px
- Asymmetric layout preserved but tighter
- Script titles scale down proportionally

### Desktop Adaptation Strategy
- Can expand to larger asymmetric layout
- More dishes visible
- Max-width 700px

### Required Interactive Elements
- Plate image tap → dish detail
- Title tap → dish detail

### Persian RTL Adaptation
- Script titles: use Yekan Bakh Light (300) italic for similar feel
- Asymmetric layout mirrors
- Wide-tracked header works for Persian
- Gold prices remain
- All-caps descriptions → Persian uppercase treatment

### Visual Fidelity Requirements (MUST PRESERVE)
1. **Script/italic dish titles** — THE defining feature
2. **Top-down food photography on white plates**
3. **Thin circular outlines** around plates
4. **Gold prices**
5. **All-caps small descriptions**
6. **Wide-tracked restaurant header**
7. **Asymmetric composition**
8. **White wood background**

---

## REF-13 — Weekly Meal Grid

**Reference file:** `Restaurant UX UI Design (menu section UX UI Design).jpg`
**Proposed template ID:** `template-12-meal-grid`
**Working name:** «گرید وعده‌ها»
**Target business type:** رستوران با منوی متنوع، کترینگ، سرویس غذا

### Composition Structure

```
┌─────────────────────────────┐
│  Week              PERSIAN  │  ← Header
│ ┌────┐ ┌─────┐ ┌────┐ ┌───┐│  ← Meal type pills
│ │Brk │ │Brkft│ │Lun │ │Din││
├─────────────────────────────┤
│  🔍 Search                  │  ← Search bar
├─────────────────────────────┤
│ ┌────────┐ ┌────────┐ ┌───┐│
│ │[IMG] Br│ │[IMG] Ml│ │[IM││  ← 3-column card grid
│ │eakfast │ │eal     │ │Brs││
│ │Brillo  │ │Laimie  │ │Cif││
│ │Pitren  │ │Melt    │ │Mau││
│ └────────┘ └────────┘ └───┘│
│ ┌────────┐ ┌────────┐ ┌───┐│
│ │[IMG] Br│ │[IMG] Br│ │[IM││
│ │eakfast │ │Break C │ │Din││
│ └────────┘ └────────┘ └───┘│
│ (more rows...)              │
└─────────────────────────────┘
```

### Background Treatment
- Full page: light blue-gray `#D8DEE4`
- Cards: white with subtle shadow
- Selected pill: white with shadow

### Color Palette
- Background: `#D8DEE4` (light blue-gray)
- Cards: `#FFFFFF`
- Text primary: `#1A1A1A`
- Text secondary: `#6A7A8A`
- Accent: orange `#E87A3A` (subtitles)
- Selected pill: white

### Typography Hierarchy
| Element | Yekan Bakh weight | Size |
|---------|------------------|------|
| "Week" header | 800 | 32px |
| Card title | 700 | 16px |
| Card subtitle | 600 | 12px (orange) |
| Card meta | 400 | 11px (gray) |
| Pill label | 500 | 13px |

### Product Image Treatment
- **Shape:** rounded square (~10px radius)
- **Size:** ~80×80px
- **Placement:** left side of card
- **Style:** realistic food photography

### Decorative Elements
- "+" buttons top-right of cards
- Selected pill has shadow/raised effect
- Search bar with search icon

### Product Information Arrangement
Per card:
1. Square image (left)
2. Title (bold, top-right)
3. Subtitle (orange, below title)
4. Meta description (small gray)
5. "+" button (top-right corner)

### Category Presentation
- **Horizontal meal-type pills** (Breakfast, Lunch, Dinner, etc.)
- Selected: white with shadow
- Inactive: transparent

### Mobile Adaptation Strategy
- 3-col at 375px+
- 2-col at 320px
- Pills horizontally scrollable

### Desktop Adaptation Strategy
- 3-col or 4-col grid
- Max-width 720px

### Required Interactive Elements
- Pill tap → filter by meal type
- Card tap → product detail
- "+" tap → quick add
- Search → filter

### Persian RTL Adaptation
- Header: right-aligned
- Pill order reverses
- Card layout: image moves RIGHT, text LEFT (RTL)
- "+" button moves to top-left

### Visual Fidelity Requirements (MUST PRESERVE)
1. **3-column meal card grid**
2. **Pill-based meal type filter**
3. **Image-left, text-right card pattern**
4. **"+" add buttons on cards**
5. **Light blue-gray background**
6. **Orange subtitles**

---

## REF-14 — Coffee Wavy Split

**Reference file:** `download.jpg`
**Proposed template ID:** `template-13-wavy-split`
**Working name:** «اسپلیت موجی»
**Target business type:** کافه، کافی‌شاپ، کافه دسر

### Composition Structure

```
┌─────────────────────────────┐
│ waffle  ╭╮  Shop Name       │  ← Title on right
│ Php 150 ╰╯  Coffee Menu     │
│         ╭╮                  │  ← Wavy divider
│  cake   ╰╯  cappuccino  Php │  ← Left: desserts
│ Php 150 ╭╮  A creamy...  150│  ← Right: drinks
│         ╰╯  [latte img]     │
│pancake  ╭╮                  │
│ Php 150 ╰╯  espresso    Php │
│         ╭╮  A single...  120│
│cookies  ╰╯  [espresso img]  │
│ Php 150 ╭╮                  │
│         ╰╯  latte  Php 150  │
│  menu   ╭╮  [latte img]     │
│         ╰╮                  │
│desserts ╭╯  americano  Php  │
│         ╰╮  A bold...  150  │
│         ╭╯  [americano img] │
│         ╰╮                  │
│         ╭╯  frappe  Php 150 │
│         ╰╮  [frappe img]    │
└─────────────────────────────┘
```

### Background Treatment
- **Split by wavy vertical curve:**
  - Left half: rich brown `#5C4434`
  - Right half: cream `#F0E6D5`
- Wavy curve runs full height

### Color Palette
- Left: `#5C4434` (rich brown)
- Right: `#F0E6D5` (cream)
- Text on brown: `#FFFFFF`
- Text on cream: `#3C2A1E`
- "menu" text along curve: `#5C4434` on cream side
- "desserts" vertical text along curve

### Typography Hierarchy
| Element | Yekan Bakh weight | Size | Style |
|---------|------------------|------|-------|
| "Shop Name" | 800 | 40px | Bold serif |
| "Coffee Menu" subtitle | 500 | 14px | |
| Drink name | 700 | 20px | Lowercase bold |
| "menu" along curve | 700 italic | 32px | Along path |
| "desserts" vertical | 700 | 20px | Rotated |
| Dessert name (left) | 700 | 18px | Lowercase |
| Description | 400 | 12px | |
| Price | 600 | 16px | |

### Product Image Treatment
- **Left side (desserts):** illustrations (waffle, cake, pancake, cookies)
- **Right side (drinks):** illustrations (latte, espresso, americano, frappe)
- **Size:** ~80×80px
- **Style:** colorful illustrations (not photos) in reference — for implementation, use food photography with similar composition

### Decorative Elements
- **Wavy vertical curve divider** — THE defining feature
- "menu" text written along the curve
- "desserts" vertical text along curve
- Illustrations on both sides

### Product Information Arrangement
Left side (desserts):
1. Illustration
2. Name (lowercase bold)
3. Price

Right side (drinks):
1. Name (lowercase bold, large)
2. Description (2-3 lines)
3. Price (right)
4. Illustration

### Category Presentation
- Two implicit categories: desserts (left) and drinks (right)
- Separated by the wavy curve

### Mobile Adaptation Strategy
- At 320px: wavy curve narrows, items stack
- May become single column with curve as visual accent
- At 375px+: full split preserved

### Desktop Adaptation Strategy
- Full split preserved
- Max-width 700px
- Items can grow larger

### Required Interactive Elements
- Dessert item tap → detail
- Drink item tap → detail

### Persian RTL Adaptation
- **Split reverses:** drinks on RIGHT, desserts on LEFT
- Wavy curve direction mirrors
- "menu" text along curve mirrors
- Persian names replace English

### Visual Fidelity Requirements (MUST PRESERVE)
1. **Wavy vertical curve divider** — THE signature feature
2. **"menu" text along the curve**
3. **Split brown/cream composition**
4. **Desserts on one side, drinks on other**
5. **Vertical "desserts" text along curve**
6. **Illustration-style product images** (or photography in same style)

---

## SHARED FUNCTIONALITY vs. TEMPLATE-SPECIFIC PRESENTATION

### Shared (implemented once, used by all 13 templates)
- Menu data contract (restaurant, categories, products, settings)
- PHP rendering engine (ThemeEngine, ThemeRenderer, ThemeRegistry)
- Theme isolation (allowlisted IDs, no cross-contamination)
- Cart service (add/remove/update, totals, persistence)
- Product dialog controller (open/close, quantity, options)
- Category navigation controller (scroll, active state)
- Image loader controller (lazy loading, fallback)
- Accessibility (RTL, reduced motion, keyboard nav, ARIA)
- Persian number formatting utility
- Currency formatting (تومان with Persian digits)
- GSAP library (loaded only when a template uses it)

### Template-specific (per template)
- Layout HTML structure (PHP views)
- SCSS styles (tokens, partials, responsive)
- Typography scale (which Yekan Bakh weights where)
- Color palette
- Image shapes, sizes, crops
- Decorative elements (SVG, shapes, patterns)
- Motion behavior (entrance, reveals, interactions)
- Category presentation (tabs, pills, bands, vertical, grid)
- Product card composition
- Cart drawer style
- Dialog style
- Responsive breakpoints behavior

---

## YEKAN BAKH FONT ACQUISITION REQUIREMENTS

### Required files
```
yekan-bakh-300.woff2   (Light)
yekan-bakh-400.woff2   (Regular)
yekan-bakh-500.woff2   (Medium)
yekan-bakh-600.woff2   (SemiBold)
yekan-bakh-700.woff2   (Bold)
yekan-bakh-800.woff2   (ExtraBold)
```

### Target directory
```
digital-menu-themes/assets/fonts/yekan-bakh/
```

### Source
User-provided link: https://padhosha.ir/SourceInformation/download-Yekan-Bakh-font
(Sandbox cannot download — files must be uploaded as attachments)

### Integration plan (pending files)
1. Place WOFF2 files in `assets/fonts/yekan-bakh/`
2. Create `assets/fonts/yekan-bakh/_font-face.scss` with @font-face declarations
3. Update `tokens.scss` shared defaults to use `font-family: "Yekan Bakh", system-ui, sans-serif`
4. Update `package.json` if any font-related build steps needed
5. Verify font loads in dev server preview
6. Document in `design/FONT-INTEGRATION.md`

---

## IMPLEMENTATION DEPENDENCIES & BLOCKERS

### Currently blocking implementation
| Blocker | Status | Resolution |
|---------|--------|-----------|
| Yekan Bakh WOFF2 files | **BLOCKED** | User must upload files as attachments |
| Sandbox network restrictions | **BLOCKED** | Cannot download from padhosha.ir |

### Dependencies (sequential)
1. Font files received → `FONT-INTEGRATION.md` + `@font-face` implementation
2. Font integrated → 13 template implementations can begin
3. Templates implemented → Visual verification (Stage 7)
4. Visual verification passed → Final owner approval (Stage 8)

### What can proceed NOW (no font needed)
- ✅ Reference inventory (complete)
- ✅ Design specifications (this document)
- ✅ Fixture data preparation (Persian restaurant content)
- ✅ Architecture planning for 13-template registry
- ✅ Gallery structure design

### What requires font files
- ❌ Any rendered HTML/CSS/SCSS
- ❌ Prototype generation
- ❌ Visual validation
- ❌ Final implementation

---

**End of Design Specifications**
