# Reference Inventory — Pinterest-Driven Menu Templates

**Date:** 2026-12-01
**Status:** Stage 2 complete. Stage 3 blocked pending Yekan Bakh font acquisition.
**Method:** Direct visual inspection of uploaded image files.

---

## Reference Summary

| Ref | Name (working) | Style | Primary colors | Status |
|-----|---------------|-------|----------------|--------|
| REF-01 | Asian Digital Menu UI | Mobile UI · Card list + detail view | Navy blue, cream, white | INSPECTED |
| REF-02 | Treatsy Bakery Menu | Printed poster · Instagram story format | Cream, chocolate brown, white | INSPECTED |
| REF-03 | Green Zigzag Restaurant Card | Poster · Geometric column | Dark green, cream | INSPECTED |
| REF-04 | Coffee App UI (Harbani) | Mobile app · Warm beverage | Beige, warm brown, cream | INSPECTED |
| REF-05 | Dark Mode Food Delivery | Mobile UI · Delivery aggregator | Black, dark gray, gold accents | INSPECTED · AI-generated placeholder text |
| REF-06 | Neumorphic Recipe App | Mobile UI · Neumorphism | Cream, soft beige | INSPECTED |
| REF-07 | Full-Bleed Category Bands | Poster · Horizontal bands | Peach, white, orange, pink, mint, dark navy | INSPECTED |
| REF-08 | Resto App (Green) | Mobile UI · Beverage menu | Olive green, khaki, white | INSPECTED · Indonesian UI text |
| REF-09 | Dark Editorial Food UI | Poster · Connected circles | Dark navy, gold | INSPECTED |
| REF-10 | Korean Café Menu Poster | Printed poster · Grid | Cream, dark text | INSPECTED · Korean/English bilingual |
| REF-11 | Lumière European Cuisine | Printed poster · Luxury editorial | White, gold, dark text | INSPECTED |
| REF-12 | Healthy Habits Tracker | **NOT A MENU REFERENCE** | Light blue, cream | FLAGGED · Not a menu design |
| REF-13 | Restaurant UX UI (Grid) | Mobile UI · Meal week grid | Light blue/gray | INSPECTED · AI-generated text ("Breakfarr", "Moohttt") |
| REF-14 | Coffee Split Menu | Printed poster · Wavy split | Brown, cream | INSPECTED |

---

## REF-01 — Asian Digital Menu UI

**Source file:** `Digital menu interface_.jpg`
**Type:** Mobile UI, two-phone composite (list + detail)
**Cuisine implied:** Asian restaurant ("Asia")

### Visual Composition

**Two screens side by side:**

**Left screen (list view):**
- Top bar: time "00:05", restaurant name "Asia" in serif, circular logo, notification badge "2"
- **Primary nav bar:** dark navy blue with 5 category icons + labels (Noodles, Rise, Soup, Salat, Sushi). Soup selected with underline.
- **Sub-nav row:** secondary tabs (Seafood, Veggie, Meat, Poultry). "Veggie" underlined.
- **Product grid:** 2-column, 4 visible cards
  - Each card: dark navy rounded square with circular food photo inside, "Available" tag top-left, price top-right ($4, $5, $6, $3)
  - Below card: product name in italic script, description truncated with "..."
  - Arrow indicator at bottom-right
- Cards: "Yousei no mai jiru", "Kuro kosho jiru", "Take no mori jiru", "Kuro bara jiru"

**Right screen (detail view):**
- Same top bar with back arrow
- Large circular food photo (ramen bowl) on cream background
- Product name "Kuro kosho jiru" in italic script
- Heart icon
- Dark navy info panel:
  - "300ml  359cal" on left, heart + "348" on right
  - Description paragraph
  - Ingredients in smaller text
  - Price "$5" large on right
  - Quantity control (− 1 +) and "order" button

### Color Palette
- Primary: dark navy blue `~#1E3A5F`
- Background: cream `~#E8E0D0`
- Card backgrounds: same navy
- Text: white on navy, dark on cream
- Accent: gold underline on selected tabs

### Typography Hierarchy
- Restaurant name: medium serif
- Category labels: small sans
- Product names: italic script/handwritten feel
- Descriptions: small regular
- Price: medium bold

### Distinctive Elements
- Circular food photos inside dark square cards
- Two-level navigation (categories + sub-categories)
- Italic script product names
- "Available" status badges
- Detail view with calorie/nutrition bar
- Heart/favorite indicator

### RTL Adaptation Notes
- Category tabs must reorder RTL
- Sub-tabs RTL
- Detail view: photo on top, info below
- Price moves to opposite side

### Mobile Adaptation
- Already mobile-native design
- 2-column grid collapses to 1-column at narrow widths
- Sub-nav becomes horizontally scrollable

---

## REF-02 — Treatsy Bakery Menu

**Source file:** `Instagram Stori Menu Treatsy.jpg`
**Type:** Printed poster / Instagram Story format (vertical 9:16)
**Cuisine implied:** Bakery / dessert shop

### Visual Composition
- Top: small Treatsy logo (illustrated cookie character + "Treatsy" script)
- Large centered "MENU" title in tall serif display font
- **Products as horizontal cards** alternating image side:
  - **Card 1:** image LEFT (brownies stacked), text RIGHT → "Melveé Brownie", "IDR 22,000 / box of 4", English description + Indonesian translation
  - **Card 2:** image RIGHT (chocolate cookies stacked), text LEFT → "Brown Butter Chocolate Cookies", "IDR 12,000 / Pcs"
  - **Card 3:** image LEFT (puff pastry + strawberries), text RIGHT → "BerryCloud Puff", "IDR 12,000 / Pcs"
  - **Card 4:** image RIGHT (soft cookies stacked), text LEFT → "OG Chocolate Soft Cookie", "IDR 13,000 / Pcs"
  - **Card 5:** image LEFT (cheese tarts), text RIGHT → "Tiny Cheese Tart", "IDR 26,000 / box of 4"
- Each card: rounded rectangle with thin border, divider line under name/price
- Footer: WhatsApp icon + number, Instagram icon + @treatsy_id on dark brown bar

### Color Palette
- Background: warm cream `~#F2E8D5`
- Card borders: dark brown `~#4A3628`
- Text: dark brown/black
- Price number: extra-large bold
- Currency label: smaller uppercase

### Typography Hierarchy
- "MENU" title: very large serif display (Tall/Extended)
- Product name: medium-large serif
- Price number: extra-large bold serif
- Currency + unit: small uppercase
- Description: small regular
- Indonesian translation: smaller, lighter

### Distinctive Elements
- Alternating image-side layout (zigzag reading rhythm)
- Stacked product photography (heroic product shots)
- Rounded rectangle card frames
- Bilingual descriptions (English primary, Indonesian secondary)
- WhatsApp + Instagram footer
- Elegant, vintage bakery feel

### RTL Adaptation Notes
- Alternating layout becomes RTL-mirrored
- First card: image RIGHT, text LEFT (opposite of LTR first card)
- Currency symbol moves appropriately
- Footer icons: WhatsApp and Instagram remain LTR

---

## REF-03 — Green Zigzag Restaurant Card

**Source file:** `Restaurant Menu Card design.jpg`
**Type:** Printed poster (vertical)
**Cuisine implied:** Fast food / casual dining

### Visual Composition
- Background: dark forest green with large faded "FOOD" text
- Top: cloud/chef-hat icon, "OUR MENU" large title
- **Central vertical zigzag/serpentine cream column** running full height
- **Products alternate around this column in circular frames:**
  - Top-left: "Beef Pizza" — circular food photo, title + short description
  - Middle-right: "Black Burger" — circular photo, title + description
  - Middle-left: "Chicken Steak" — circular photo, title + description
  - Bottom-right: "Spaghetti" — circular photo, title + description
- Right edge: vertical email address rotated 90°
- Bottom-left: phone number

### Color Palette
- Background: dark forest green `~#1A3C2A`
- Central column: cream `~#E8DFC0`
- Photo circles: dark (photos on dark plates)
- Text: cream/white

### Typography Hierarchy
- "OUR MENU" title: extra-large bold sans-serif
- Product names: medium-large bold
- Descriptions: small regular
- "FOOD" background text: enormous, ultra-light, low opacity

### Distinctive Elements
- **Serpentine central column** — the defining feature
- Circular product photos alternating left/right
- Large background typography as texture
- Vertical email on edge
- Phone number at bottom
- Cloud/chef-hat icon at top

### RTL Adaptation Notes
- Zigzag pattern mirrors: first product on RIGHT instead of left
- Vertical email rotates to other side
- "OUR MENU" title remains centered

### Mobile Adaptation
- Serpentine column must compress
- Alternating pattern may become single-column at narrow widths
- Circular photos scale down proportionally

---

## REF-04 — Coffee App UI (Harbani)

**Source file:** `Coffee App UI by muhammad harbani on Dribbble.jpg`
**Type:** Mobile app, two-phone composite
**Cuisine implied:** Coffee shop (Indonesian)

### Visual Composition

**Left screen (home):**
- Top: illustration of woman with coffee cup + "Sudah ngopi hari ini?" headline + "PESAN SEKARANG" button
- **Horizontal category pills:** 5 circular icons with labels (Kopi, Non Kopi, Cake, Literan, Bubuk) — beige rounded rects with circle icons inside
- **"Favorit" section:** 2 large cards side by side (Americano, Caramel Macchiato) with heart icons
- **"Cocok untuk mu" row:** 3 small items with heart + plus buttons
- **Bottom nav:** Home, Menu, Scan, Inbox, Profil with icons

**Right screen (detail):**
- Top: back arrow + share icons
- **Split hero:** top half brown, bottom half cream, product image straddles the split
- Product name, description, price "Rp 28.000"
- Options section: Sugar level (Normal/Less), Size (Regular/Large), Ice level, Topping (5 options as icons)
- Bottom bar: Total "Rp 44.000" + "Pesan" (Order) button

### Color Palette
- Primary: warm brown `~#C49B7A`
- Secondary: cream `~#F0E6D3`
- Accent: darker brown for buttons
- Background: very light cream

### Typography Hierarchy
- Headline: bold display (illustration context)
- Section headers: bold medium
- Product names: bold
- Descriptions: regular small
- Price: medium-large bold

### Distinctive Elements
- Illustration-based header (not photographic)
- **Split-color detail hero** (brown top / cream bottom with image bridging)
- Circular category icons
- Favorit section with heart icons
- Options with radio buttons
- Indonesian language

### RTL Adaptation Notes
- Indonesian text → replace with Persian
- Illustration becomes culturally appropriate or photographic
- Split hero: image remains centered, text RTL
- Bottom nav RTL
- Currency: تومان

---

## REF-05 — Dark Mode Food Delivery App

**Source file:** `Dark Mode Food Delivery App UI Design _ Minimalist Mobile Interface.jpg`
**Type:** Mobile UI (food delivery aggregator)
**⚠️ NOTE:** This is a dark-mode food delivery app mockup, not a single-restaurant menu. Adaptation will require converting aggregator UI into single-restaurant menu. AI-generated placeholder text ("Restaurant Plasta", "Delicious Pasta").

### Visual Composition
- **Search bar** at top: "Search for restaurants or dishes" + filter icon
- **Horizontal category circles:** Pizza, Burgers, Sushi, Vegan, Dessert (dark circular backgrounds with emoji icons)
- **2-column product grid:** each card has:
  - Large food photo (rounded corners)
  - "Restaurant" or dish name
  - Star rating (★★★★★)
  - Distance + time (🕐 10m 12m)
  - Price ($2.50, $2.70, $3.90, $1.00)
- **Bottom nav:** Home, Search, Orders, Profile with icons

### Color Palette
- Background: black `~#0D0D0D`
- Cards: dark gray `~#1E1E1E`
- Text: white / light gray
- Accent: gold stars
- Prices: white

### Typography Hierarchy
- Category labels: small sans
- Product name: medium bold
- Meta (stars, distance): small gray
- Price: medium bold

### Distinctive Elements
- Pure dark mode
- Category circles with emoji
- Star ratings on each item
- Distance + time meta
- 2-column grid

### RTL Adaptation Notes
- Category order reverses
- 2-column grid becomes 1-column on narrow
- Meta info RTL

---

## REF-06 — Neumorphic Recipe App

**Source file:** `Creamy Neumorphic UI Design 🧈 _ Aesthetic Recipe & Food App UI Inspiration.jpg`
**Type:** Mobile UI (recipe app)
**Cuisine implied:** Recipe discovery (pancakes featured)

### Visual Composition
- Top: "Let's Cook Something Good." large serif headline + "Discover your next favorite recipe." subtitle
- **Large rounded search bar** with search icon + filter
- **Hero card:** large rounded rectangle with pancake stack image, title "Fluffy Morning Pancakes", "20 min · Easy" meta, bookmark icon button
- **Dot pagination** (4 dots, first active)
- **Category buttons:** Breakfast (selected, gold fill), Lunch, Dinner, Desserts — each with icon
- **"Popular Recipes" section:** horizontal list items with image + title + meta + heart
- **Bottom nav:** Home (gold circle), Explore, Saved, Profile

### Color Palette
- Background: very light cream `~#FAF6EE`
- Cards: slightly darker cream with soft neumorphic shadow
- Accent: soft gold `~#F0C878`
- Text: dark brown `~#3A2E20`
- Selected state: gold fill

### Typography Hierarchy
- Headline: large serif (Let's Cook Something Good)
- Section headers: medium bold serif
- Product names: medium serif
- Meta: small regular

### Distinctive Elements
- **Neumorphic soft shadows** (extruded/inset)
- Large rounded corners throughout
- Serif typography (not typical app sans)
- Gold accent color
- Bookmark hearts
- Large hero card with pagination

### RTL Adaptation Notes
- Text aligns right
- Search bar icon moves right
- Heart icons move to right side
- Bottom nav RTL

---

## REF-07 — Full-Bleed Category Bands

**Source file:** `download (2).jpg`
**Type:** Mobile menu (category navigation as full-width bands)
**Cuisine implied:** Casual restaurant

### Visual Composition
- **Full-width horizontal bands stacked vertically**, each with alternating composition:
  - **FISH** (top, partially visible): fish photo left, dark blue band
  - **BREAKFAST**: peach/salmon band, "BREAKFAST" wide-tracked letters right of center, pancake stack photo far right
  - **PASTA**: white band, "PASTA" centered, mussels photo far left
  - **PIZZA**: orange band, "PIZZA" centered, pizza photo far right
  - **LUNCH**: light pink band, "LUNCH" centered, egg dish photo far left
  - **COFFEE**: mint green band, "COFFEE" centered, coffee cup + beans far right
  - **COCKTAILS**: dark navy band, "COCKTAILS" centered, cocktail far left
- Each band is a **full-bleed image + color block combination**
- Category names in wide-tracked uppercase letters

### Color Palette
- Peach `~#F0B894` (breakfast)
- White `#FFFFFF` (pasta)
- Orange `~#E8935A` (pizza)
- Light pink `~#F0E0E0` (lunch)
- Mint `~#7CC8A8` (coffee)
- Dark navy `~#2A3040` (cocktails)

### Typography Hierarchy
- Category names: extra-large wide-tracked uppercase
- No product detail visible in this reference

### Distinctive Elements
- **Full-bleed colored bands as category navigation**
- Alternating image position (left/right)
- Wide-tracked letter spacing
- Each category has its own signature color
- Extremely visual, almost poster-like

### RTL Adaptation Notes
- Image positions mirror (left becomes right)
- Wide-tracked letter spacing still works RTL
- This is primarily a navigation/composition pattern

---

## REF-08 — Resto App (Green)

**Source file:** `UI DESIGN _ Resto App.jpg`
**Type:** Mobile app (beverage menu)
**⚠️ NOTE:** Original is in Indonesian ("Es Cendol Enak", "Makanan", "Minuman", "Cemilan"). Will be translated to Persian.

### Visual Composition
- Top: green header with notification bell (badge "1"), "Hello, Gaes" greeting + small text
- **Overlapping circular green shapes** in upper-right as decoration
- **Vertical rounded-tab navigation on LEFT side** (rotated 90°): "Makanan", "Minuman", "Cemilan"
- **Product cards:** rounded rectangles with curved cutouts on right side, khaki/olive background
  - Each has: square image with rounded corners, product name, price "Rp. Xx", star rating + number, circular "+" button
  - "Es Cendol Enak" (8.5★) and "Es Teh Manis" (8.0★) visible
- **Bottom nav:** home, wallet, bag (center, large), person, exit icons

### Color Palette
- Primary: olive green `~#3D5C40`
- Secondary: khaki `~#B8A872`
- Accent: white text, gold stars
- Background: white

### Typography Hierarchy
- Greeting: large bold white
- Product name: bold white on green
- Price: medium
- Rating: small with gold star

### Distinctive Elements
- **Vertical rotated tab navigation on left edge**
- **Overlapping circular shapes as decoration**
- Curved card cutouts
- Large center bottom-nav button
- Greeting header

### RTL Adaptation Notes
- Vertical tabs move to RIGHT edge (RTL)
- Curved card cutouts mirror
- Bottom nav RTL
- Indonesian text → Persian

---

## REF-09 — Dark Editorial Food UI

**Source file:** `download (1).jpg`
**Type:** Poster / editorial composition
**Cuisine implied:** Italian / pasta restaurant

### Visual Composition
- Background: dark navy `~#1E2330`
- **Four food photos in circular frames** arranged asymmetrically:
  - Top-left: pasta bowl with "500 CAL" badge
  - Middle-right: spaghetti with tomatoes, "410 CAL" badge
  - Middle-left: green pasta (pesto), "450 CAL" badge
  - Bottom-right: seafood pasta, "370 CAL" badge
- **Thin curved lines connecting** the circles (decorative path)
- **Text blocks** next to each photo:
  - Title in serif: "Spaghetti", "Taco"
  - Subtitle: "meat frying", "with Olive Oil", "Soup Recipe"
  - Description paragraph
  - "catalog —" link
- Small decorative elements: basil leaves, tomatoes, milk drop

### Color Palette
- Background: dark navy `~#1E2330`
- Text: white / cream
- Accent: gold for calorie badges `~#D4A94A`
- Thin lines: cream/gold `~#C0B080`

### Typography Hierarchy
- Title: large serif italic
- Subtitle: medium serif
- Description: small regular
- Calorie badge: small bold gold on dark badge

### Distinctive Elements
- **Thin connecting curved lines between food circles**
- Calorie badges as gold rectangles
- Asymmetric photo placement
- Editorial text blocks (not cards)
- Decorative food elements (leaves, tomatoes)
- Dark luxury feel

### RTL Adaptation Notes
- Text blocks mirror
- Connecting lines may need to redraw for RTL flow
- Asymmetric layout carefully mirrored

---

## REF-10 — Korean Café Menu Poster

**Source file:** `menu.jpg`
**Type:** Printed menu poster (vertical)
**Cuisine implied:** Korean café ("맛나당" / Mat Na Dang)

### Visual Composition
- Top: Korean title "맛나당" in large Korean script + "• CAFE & DESSERT •" subtitle
- Decorative leaf illustration top-right
- **Three sections, each a 5-column grid:**
  - **BRUNCH** (10.00 – 14.00 ONLY): 5 numbered items (01-05) with name, English description, food photo, price
    - Avocado Egg Toast, Creamy Mushroom Toast, Chicken Katsu Sando, Scrambled Croissant, Korean Beef Rice Bowl
    - Photos at bottom of column, prices below photos
  - **DESSERT** (with decorative leaf divider): 5 items, same layout
    - Burnt Cheesecake, Matcha Tiramisu, Chocolate Lava Cake, Strawberry Shortcake, Vanilla Panna Cotta
  - **DRINKS** (with decorative leaf divider): 5 items
    - Spanish Latte, Matcha Latte, Strawberry Milk, Peach Iced Tea, Dark Chocolate
    - "Hot / Iced" option noted
- **Signature Recommendation** bar at bottom: 2 featured combos with small images

### Color Palette
- Background: warm cream `~#F5EDE0`
- Text: dark brown/black
- Section headers: large serif dark
- Time label: gold/beige box
- Decorative leaves: muted brown

### Typography Hierarchy
- Korean title: very large Korean display
- Section headers: large serif (BRUNCH, DESSERT, DRINKS)
- Time label: small uppercase in box
- Item numbers: medium (01, 02...)
- Item names: medium bold
- Descriptions: small italic
- Prices: medium

### Distinctive Elements
- **5-column uniform grid** (very structured)
- Numbered items (01-05)
- Photos aligned at bottom of each column
- Prices below photos
- Decorative leaf dividers between sections
- Signature Recommendation featured bar at bottom
- Time restriction note

### RTL Adaptation Notes
- Korean → Persian
- 5-column grid reverses (item 01 becomes rightmost)
- Leaf decorations mirror
- Time format adapts (24h → Persian)

---

## REF-11 — Lumière European Cuisine

**Source file:** `Modern European Cuisine Menu Poster with Avocado Soup Risotto Carpaccio and Grilled Octopus.jpg`
**Type:** Printed menu poster (luxury editorial)
**Cuisine implied:** Fine dining European

### Visual Composition
- Top: "LUMIÈRE" wide-tracked + "MODERN EUROPEAN CUISINE" subtitle
- **Four dishes arranged asymmetrically** on white wood background:
  - Top-left: Avocado Soup in white bowl (circular plate outline)
  - Middle-right: Green Risotto with poached egg
  - Middle-left: Beef Carpaccio with micro greens
  - Bottom-right: Grilled Octopus
- Each dish has **thin circular outline** around the plate
- **Script font titles** next to each dish: "Avocado Soup", "Green Risotto", "Beef Carpaccio", "Grilled Octopus"
- **Small-caps descriptions** below each title
- **Gold prices** (12.50, 16.50, 15.50, 18.50)
- Bottom: "LUMIÈRE — WHERE INGREDIENTS TELL A STORY"

### Color Palette
- Background: white/light wood `~#F5F0E8`
- Text: dark `~#1A1A1A`
- Accent: gold `~#C9A96E`
- Plate outlines: thin light gray

### Typography Hierarchy
- "LUMIÈRE" header: extra-wide tracked sans
- Dish titles: **italic script/handwritten** (primary visual character)
- Descriptions: small all-caps sans
- Prices: medium gold
- Tagline: small tracked sans

### Distinctive Elements
- **Top-down food photography** on white wood
- **Thin circular outlines** around plates
- **Script/handwritten dish titles** (defining feature)
- All-caps descriptions
- Gold prices
- Asymmetric composition
- Luxury editorial feel

### RTL Adaptation Notes
- Script titles work for Persian with appropriate Naskh italic
- Asymmetric layout carefully mirrored
- Plate outlines remain
- Gold accent preserved

---

## REF-12 — Healthy Habits Tracker ⚠️

**Source file:** `Healthy habits tracker physical wellness.jpg`
**Type:** Wellness/fitness tracker UI
**⚠️ NOT A MENU REFERENCE**

### Decision
**This image is a wellness tracker (water, sleep, exercise, meals tracking), not a restaurant menu.** It has no relevance to the digital menu product.

**Action:** Excluded from template implementation. Documented for record only.

---

## REF-13 — Restaurant UX UI Design (Grid)

**Source file:** `Restaurant UX UI Design (menu section UX UI Design).jpg`
**Type:** Mobile UI (weekly meal grid)
**⚠️ NOTE:** Contains AI-generated placeholder text ("Breakfarr", "Breakfast", "Meal", "Dinch", "Moohttt", "Cfesnourts", "Brefofire"). Layout pattern is usable but text is nonsense.

### Visual Composition
- Top: "Week" header, meal type pills (Breakfarr, Breakfast, Lunch, Lunch, Dinner, Moohttt)
- Search bar
- **3-column card grid:** each card has image on left + text on right
  - Card: rounded rectangle, light background
  - Image: rounded square on left
  - Title: bold
  - Subtitle: orange
  - Description: smaller gray text
- "+" buttons top-right of each card

### Color Palette
- Background: light blue-gray `~#D8DEE4`
- Cards: white
- Text: dark
- Accent: orange for subtitles
- Selected pill: white

### Typography Hierarchy
- "Week" header: extra-large bold
- Card titles: bold
- Subtitles: medium orange
- Meta: small gray

### Distinctive Elements
- **3-column meal card grid**
- Pill-based meal type filter
- Image-left, text-right card pattern
- "+" add buttons
- Search bar

### RTL Adaptation Notes
- Pill order reverses
- Card layout: image moves to right, text to left (RTL)
- 3-column grid adapts to 2-col or 1-col on mobile

---

## REF-14 — Coffee Split Menu

**Source file:** `download.jpg`
**Type:** Printed poster (split composition)
**Cuisine implied:** Coffee shop with desserts

### Visual Composition
- **Wavy/curved vertical divider** splitting the poster into two halves
- **Left side (brown background):**
  - "waffle" with illustration + "Php 150"
  - "cake" with pink cake illustration + "Php 150"
  - "pancake" with pancakes + strawberry + "Php 150"
  - "cookies" with cookie illustrations + "Php 150"
- **Right side (cream background):**
  - "Shop Name" large title + "Coffee Menu" subtitle
  - Coffee items listed vertically:
    - "cappuccino" — description — "Php 150" + latte art illustration
    - "espresso" — description — "Php 120" + espresso illustration
    - "latte" — description — "Php 150" + latte illustration
    - "americano" — description — "Php 150" + iced americano illustration
    - "frappe" — description — "Php 150" + frappe illustration
- **Central wavy text:** "menu" written along the divider
- **Side text:** "desserts" written vertically along the wavy divider

### Color Palette
- Left: rich brown `~#5C4434`
- Right: cream `~#F0E6D5`
- Text: white on brown, dark brown on cream
- Illustrations: colorful

### Typography Hierarchy
- "Shop Name": extra-large bold serif
- Coffee names: medium bold lowercase
- "menu" divider text: large italic along curve
- Descriptions: small regular
- Prices: medium

### Distinctive Elements
- **Wavy/curved vertical divider** (defining feature)
- **"menu" written along the curve**
- **Illustrations instead of photos**
- Split brown/cream composition
- Desserts on left, drinks on right
- Vertical "desserts" text along curve

### RTL Adaptation Notes
- Split reverses: drinks on RIGHT, desserts on LEFT
- Wavy curve direction mirrors
- "menu" text along curve mirrors

---

## Reference-to-Template Mapping

| Ref | Template ID (proposed) | Working Name | Status |
|-----|----------------------|--------------|--------|
| REF-01 | `template-01` | Asian Card UI | Pending font |
| REF-02 | `template-02` | Bakery Poster | Pending font |
| REF-03 | `template-03` | Green Zigzag | Pending font |
| REF-04 | `template-04` | Coffee App Warm | Pending font |
| REF-05 | `template-05` | Dark Delivery | Pending font |
| REF-06 | `template-06` | Neumorphic Cream | Pending font |
| REF-07 | `template-07` | Color Bands Nav | Pending font |
| REF-08 | `template-08` | Green Beverage | Pending font |
| REF-09 | `template-09` | Dark Editorial | Pending font |
| REF-10 | `template-10` | Korean Grid Poster | Pending font |
| REF-11 | `template-11` | Luxury Editorial | Pending font |
| REF-12 | — | (excluded — not a menu) | Excluded |
| REF-13 | `template-12` | Weekly Meal Grid | Pending font |
| REF-14 | `template-13` | Coffee Wavy Split | Pending font |

**Total references received:** 14
**Usable as menu templates:** 13
**Excluded (not menu):** 1 (REF-12)

---

## Observations and Flags

### Design Diversity
The 13 usable references span **13 distinct visual languages:**
1. Dark navy card UI
2. Vintage bakery poster
3. Geometric zigzag poster
4. Warm coffee app
5. Dark delivery UI
6. Neumorphic soft UI
7. Full-bleed color bands
8. Green organic app
9. Dark editorial connected circles
10. Structured Korean grid poster
11. Luxury white editorial
12. Light blue meal grid
13. Wavy split illustrated menu

This is the diversity the directive requires. No two references share the same composition.

### References Requiring Significant Adaptation
- **REF-05** (Dark Delivery): This is an aggregator UI, not a single-restaurant menu. Must be converted while preserving visual language.
- **REF-13** (Weekly Grid): Contains AI-generated nonsense text. Layout pattern is usable.
- **REF-04, REF-08**: Indonesian UI text — fully replaceable with Persian.

### References That Translate Naturally to Persian Menus
- **REF-02** (Bakery): Natural fit for Iranian bakeries/shirini-forushi
- **REF-07** (Color Bands): Natural for category-heavy menus
- **REF-10** (Korean Grid): Directly adaptable to Iranian café menus
- **REF-11** (Luxury Editorial): Natural fit for Iranian fine dining
- **REF-14** (Coffee Split): Natural for Iranian coffee shops

### Visual Patterns to Preserve
The directive requires preserving these patterns per reference:
- Circular food photos (REF-01, REF-03, REF-09)
- Alternating image-side layout (REF-02)
- Serpentine central column (REF-03)
- Two-level navigation (REF-01)
- Script/handwritten titles (REF-11)
- Thin connecting lines (REF-09)
- 5-column structured grid (REF-10)
- Full-bleed color bands (REF-07)
- Vertical rotated tabs (REF-08)
- Wavy split divider (REF-14)
- Neumorphic soft shadows (REF-06)
- Wide-tracked letter category names (REF-07, REF-11)
- Gold calorie/price badges (REF-09, REF-11)

---

## Next Steps (Blocked)

**Stage 3 (Design Specifications):** Blocked — requires Yekan Bakh for typography planning
**Stage 4 (Font and Localization):** Blocked — Yekan Bakh requires purchase (see previous report)
**Stage 5 (Template Implementation):** Blocked — depends on font
**Stage 6-9:** Blocked — depends on font

**Waiting for:**
1. Yekan Bakh font files (licensed), OR
2. Authorization to purchase from fontiran.com

---

## What Can Proceed Without the Font

The following work does NOT require the font files:
- Reference inventory (✅ complete)
- Design specifications (planning only — no code)
- Architecture planning for 13-template system
- Fixture data preparation (Persian restaurant content)
- Gallery structure design

The following work DOES require the font:
- Any rendered HTML/CSS/SCSS
- Any prototype generation
- Any visual validation

---

**End of Reference Inventory**
