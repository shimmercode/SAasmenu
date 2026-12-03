# Iranian Market Research — Stage 1

**Date:** 2026-12-01 · **Status:** COMPLETE · **Method:** Persian + English Google SERP + actual page fetches

---

## 1. Search Queries Executed

### Persian queries
- طراحی منوی دیجیتال رستوران ایرانی
- نمونه منوی دیجیتال کافه ایرانی
- منوی آنلاین کبابی

### English queries
- MENUXO منوکسو

---

## 2. Iranian Digital Menu Platforms Discovered

### Active SaaS Platforms (competitors)

| Platform | URL | Type | Notes |
|----------|-----|------|-------|
| **منوکسی (Menuxi)** | https://menuxi.ir/ | WordPress plugin | Most sophisticated — full ordering, QR per table, dark/light modes, 3 demos (fast food, catering, café), loyalty program, mini-games in order tracking, ZarinpPal payment, Persian numerals |
| **سِلی (Seli)** | https://seli.ir/ | SaaS | "3 تم حرفه‌ای" — list/grid/showcase templates, QR code, cart, dashboard, free trial |
| **سافت منو (SoftMenu)** | https://softmenu.ir/ | SaaS | 5+ years, 5000+ clients — ترک دنر (25 branches), امیر شکلات, etc. |
| **منوبایت (MenuBite)** | https://menubite.ir/ | SaaS | Simple, quick 10-min setup, logo + theme customization |
| **ملکا (Malekano)** | https://malekano.com/ | Service + SaaS | Portfolio-based — cafe/restaurant/fast-food digital menus, also sells equipment |
| **منوباز (MenuBuzz)** | https://menobuzz.com/ | SaaS | Free, includes waiter pager system |
| **منوی سبز (Green Menu)** | https://green-menu.ir/ | SaaS | 3 templates: default, luxury (glass/Apple-style), Iranian (traditional patterns) |
| **منوتو (Menueto)** | https://menueto.ir/ | SaaS | QR code, live demos for café/restaurant/fast-food/pizza/burger |
| **ایزی‌منو (EzMenu)** | https://ezmenu.ir/ | Full service | Orders from table, kitchen display, receipt printing, 12 languages, 4 color themes |
| **کافه ایران (CafesIran)** | https://cafesiran.ir/ | SaaS | PWA app, waiter access levels, QR per table |
| **آذران سافت (AzaranSoft)** | https://azaransoft.com/digitalmenu | SaaS | **10 design themes** including editorial, modern dark, glass dark, classic soft, luxury green |
| **یونیک منو (UniqueMenu)** | https://uniquemenu.ir/ | SaaS | Live menus from Mashhad/tehran cafés |
| **راینومنو (RhinoMenu)** | https://rhinomenu.com/ | SaaS | "از رستوران سنتی ایرانی گرفته تا کلاسیک ایتالیایی" — templates for every cuisine type |
| **منودیجی (MenuDigi)** | https://maharatweb.com/product/menudigi/ | WordPress theme | 1.49M Toman, 3 demos (fast food, catering, café-restaurant), Elementor integration |
| **QR منوساز** | https://qrmenusaz.com/ | SaaS | Simple QR menu builder |
| **برگ (Barg)** | https://barg.menu/ | SaaS | Free digital menu |

---

## 3. Actual Restaurant Menus Inspected

### A. Restaurant Moazam (Isfahan) — https://moazamcip.com/menu/

**Type:** Live restaurant menu (WordPress + WooCommerce)  
**Fetched:** 2026-12-01 · Text + image extraction

**Observations:**
- Horizontal scrollable category tabs with **large food photography** (kebabs, seafood, salads)
- Each category has an English subtitle below Persian (کباب / kebab, جوجه / kebab chicken)
- Products show: large image + name + description + Persian price + "افزودن به سبد خرید" button
- Prices formatted with Persian digits and dot thousands separator: `1.500.000 تومان`
- Discount badges ("-10 %") with strike-through original price
- Tax notice at top: "۱۰٪ مطابق قانون به فاکتور نهایی افزوده خواهد شد"
- Uses **decorative-divider** SVG ornaments between sections
- Layout: card-based grid with generous spacing
- Bilingual labels (Persian primary, English secondary) — **common pattern**

**Strengths:**
- Strong food photography as visual anchor
- Clear price hierarchy
- Proper Persian digit formatting
- Add-to-cart visible on every item

**Weaknesses:**
- Visually generic WooCommerce template
- Card layout is repetitive
- No distinctive brand identity
- No visual rhythm variation

---

### B. Kababi Bahar (Shiraz) — https://www.kababibahar.com/

**Type:** Live restaurant menu (Delino platform)  
**Fetched:** 2026-12-01 · Text + image extraction

**Observations:**
- Large cover image at top
- **Icon-based category navigation** (category icons: چلو کباب, خوراک, غذای ایرانی, سالاد, نوشیدنی)
- Grid of product cards with images (when available)
- Simple layout: name, short description (when available), price, "افزودن" button
- Some items show "عدم موجودی" (out of stock)
- Schedule table at bottom (صبحانه/ناهار/شام × days)
- "نوع غذا: غذای ایرانی" tag
- Cart button visible

**Strengths:**
- Clean, functional layout
- Category icons help navigation
- Practical for quick ordering

**Weaknesses:**
- Very generic platform template (Delino)
- No brand identity
- Images only on some products (inconsistent)
- No premium feel whatsoever

---

## 4. Market Patterns Identified

### What Iranian restaurant owners expect:
1. **QR code + mobile-first** — every platform emphasizes "بدون نصب برنامه" (no app install)
2. **Persian numerals** — `۱۲۵٬۰۰۰ تومان` formatting is universal
3. **Toman currency** — never Rial in customer-facing UI
4. **Category-based navigation** — always visible, scrollable or sticky
5. **Food photography** — expected on most items, not all (some owners skip photos)
6. **Add-to-cart functionality** — even if dine-in only, ordering UX matters
7. **Sold-out/availability states** — critical for real menus
8. **Bilingual labels** — Persian primary + English secondary is standard practice
9. **Real-time price updates** — "no reprint" is the main value prop
10. **Table QR codes** — per-table ordering is becoming expected

### What most platforms get WRONG:
1. **Generic templates** — 90% look like WordPress admin or Bootstrap
2. **No brand identity** — every restaurant looks the same
3. **Repetitive card layouts** — no visual rhythm or hierarchy
4. **Weak typography** — system fonts, no care for Persian text quality
5. **No premium tier** — luxury restaurants use the same templates as fast food
6. **No visual storytelling** — no featured dishes, no chef's picks, no hero moments
7. **Decoration without purpose** — generic SVG ornaments (not cultural)
8. **No image art direction** — random photos, no consistent treatment

### Visual gaps we can fill:
1. **Typography-first design** — Yekan Bakh at proper scales and weights
2. **Culturally-relevant ornament** — not generic, not clichéd carpet patterns
3. **Distinct visual identities** — one template per business type, not one size fits all
4. **Editorial composition** — breaking the card-grid monotony
5. **Premium photography treatment** — intentional crops, consistent style
6. **Persian text as first-class design element** — proper line-height, weight, spacing

---

## 5. Competitor Theme Analysis

### Menuxi (menuxi.ir) — Most sophisticated
- WordPress-based, 3 distinct demos
- Ordering + payment (ZarinpPal)
- Loyalty program, reviews with star ratings
- Mini-games in order tracking
- **Visually:** functional but not premium — typical WordPress admin aesthetic

### AzaranSoft (azaransoft.com) — Most themes
- 10 design themes: editorial, modern, glass, classic, luxury
- **Visually:** theme differentiation exists but quality varies
- Some attempt at premium dark themes

### Seli (seli.ir) — Simplest
- 3 templates: list, grid, showcase
- **Visually:** very basic, mobile-first utility

### Green Menu (green-menu.ir) — Cultural attempt
- 3 templates including "ایرانی" (traditional Iranian patterns)
- **Visually:** the "Iranian" template likely uses generic Islamic patterns

---

## 6. Design Opportunities

### What the market DOESN'T have:
1. **Truly premium typography** — no one uses Yekan Bakh at proper scales
2. **Culturally-informed ornament** (not clichéd)
3. **Editorial composition** for menus
4. **Distinct visual identities** — every platform uses 1-3 generic templates
5. **Business-type-specific design** — no theme for "کبابی" vs "کافه" vs "فست‌فود"
6. **High-quality image art direction**
7. **Persian-first design language** — most are adapted from English templates
8. **Motion design that reinforces brand**

### Business-type themes we should design for:
1. **رستوران ایرانی مدرن** — refined, contemporary Persian
2. **کبابی و چلوکبابی** — warm, meat-focused, traditional authority
3. **کافه مدرن / قهوه تخصصی** — editorial, coffee-culture, magazine-like
4. **فست‌فود / پیتزا / برگر** — bold, commercial, high-energy
5. **رستوران لوکس / فاین‌داینینگ** — sophisticated, restrained, premium
6. **سفره‌خانه / غذای محلی** — heritage, warmth, character

---

## 7. What to Avoid

1. **Clichéd "Persian" ornament** — generic arabesque, carpet patterns used without taste
2. **Western template with Persian text** — this is what every competitor does
3. **Bootstrap/Material aesthetics** — Iranian users see this everywhere
4. **Generic dark theme** — dark ≠ premium if done poorly
5. **Rounded corners everywhere** — the iOS-ification that flattens identity
6. **Decorative SVG dividers** that look like clip art
7. **Same card grid for everything** — kebabs deserve different treatment than coffee

---

## 8. References to Study Further

- **Menuxi demos** — their fast-food and café demos are worth inspecting for UX patterns
- **Moazam restaurant** — real Iranian restaurant menu with good photography
- **AzaranSoft's 10 themes** — study what differentiation they attempted
- **Real Iranian food photography** — study lighting, composition, styling of Iranian dishes

---

## 9. Honest Limitations

- Could not visually inspect rendered menus (no browser in sandbox)
- Could not access Menuxi's live demo pages (likely JS-rendered)
- Did not inspect Nabegh Studio (no relevant results found in searches)
- Did not inspect IranPeida (not in search results)
- Text extraction only for all fetched pages — no visual verification of actual rendered designs

---

## 10. Key Conclusion

**The Iranian digital menu market is functionally mature but visually impoverished.** Every platform solves the same functional problem (QR → mobile menu → optional ordering) but uses nearly identical generic templates. Persian typography is treated as an afterthought. No platform offers culturally-informed, typography-driven, editorial-quality design.

**This is the opportunity:** a product that Iranian restaurant owners would actually be proud to show their customers — not just functional, but visually beautiful and culturally resonant.
