# 00 — MASTER SPEC: QR Digital Menu SaaS (13 templates + Persian gallery)

> Audience: the coding agent. This pack is the single source of truth. Read ALL files before writing code.
> Pack contents: `00-master-spec.md` (this file) + one spec per template (`t04…t13`) + `t01-03-frozen.md` + `t99-reserve.md`.
> The reference images R1–R15 are attached separately. When an image and this text disagree, THE IMAGE WINS, except for the hard rules in section 1.

---

## A. Honesty & process rules (non-negotiable)

1. Open and actually look at every reference image before building its template. If you cannot view one, say so and stop for that template.
2. Never claim a test ran if it did not. Reports must separate **executed tests** from **static review**.
3. Never call partial work finished.
4. Inspect the repository FIRST (code, docs, fixtures, images, fonts). Reuse what exists and is correct. Do not create a parallel architecture. If something is wrong, name it and fix it without damaging approved templates.
5. **The deliverable is a working product, not static HTML mockups.** A template is "done" only if it renders from the shared data layer, with the full dataset, real photos, in a real browser, at mobile and desktop, and has passed the QA gates in section 10.
6. No installing or deploying to the host. Design phase only, until the owner explicitly approves.

---

## 1. Product definition & hard rules

Commercial SaaS for QR digital menus (cafes, restaurants). A customer scans a QR, the menu opens in the mobile browser, no app.

Customer can: browse categories; view products with real photos; read name, price, description, ingredients, allergens; open a photo gallery and zoom; see available/unavailable; see venue info (address, phone, hours, social links).

### FORBIDDEN in every public template (zero tolerance)
cart, basket, checkout, order/“سفارش”, buy/“خرید”, pay/“پرداخت”, add-to-cart/“افزودن به سبد”, quantity stepper (+/−), delivery/takeaway, order history, customer account/login/profile, wallet, inbox, notifications bell, ratings/stars (no rating data exists), “like/favorite” hearts that imply accounts.
Several references contain these. **Take only the visual composition; replace commerce elements** with menu elements (details chevron, allergen icons, availability badge, gallery, info). Do not copy brand logos/trademarks from references, nor the placeholder/garbled text inside them.

Prices are display-only.

Automated guard (section 10) greps templates for these terms in Persian and English.

---

## 2. Reference map

Agent file names (as found in the upload folder) ↔ labels:

| Label | Source file | Composition | Used for |
|---|---|---|---|
| R1 | f217c856…jpg | promo hero, elevated centre card (white/mint/green) | reserve (t99) |
| R2 | Coffee App UI … Dribbble.jpg | tan café app | **T04** |
| R3 | Dark Mode Food Delivery App UI Design.jpg | dark photo grid | **T05** |
| R4 | Creamy Neumorphic UI Design.jpg | cream neumorphic | **T06** |
| R5 | download (2).jpg | full-bleed colour bands | **T07** |
| R6 | UI DESIGN _ Resto App.jpg | green capsule + vertical tabs | **T08** |
| R7 | download (1).jpg | navy + gold winding path | **T09** |
| R8 | menu.jpg | Korean cafe 5-column paper menu | **T10** |
| R9 | Modern European Cuisine Menu Poster.jpg | fine-dining minimal | **T11** |
| R10 | Restaurant UX UI Design.jpg | periwinkle card grid | **T12** |
| R11 | Restaurant Menu Card design.jpg (**verify**) | red/black web grid, plates overlapping cards | T01–03 group (verify) |
| R12 | download.jpg | brown wavy-split poster | **T13** |
| R13 | Digital menu interface_.jpg | navy/cream Asian app | T01–03 group |
| R14 | Instagram Stori Menu Treatsy.jpg | cream bordered row cards | T01–03 group |
| R15 | Healthy habits tracker physical wellness.jpg | **green “OUR MENU” scalloped-spine poster** (misnamed file) | reserve (t99) |

### Verification gate for T01–T03 (do this before anything else)
Three templates (01–03) are owner-approved and FROZEN. The agent previously gave contradictory mappings. Produce a contact sheet: current T01, T02, T03 screenshots side-by-side with the references they were built from. Report which reference each uses with proof (code comments/docs/commit history). Do NOT modify 01–03. If a mapping is uncertain, say so and let the owner decide.

---

## 3. Repository-first protocol

1. List the tree. Identify: existing data layer, existing template folders, fonts, images, fixtures, gallery code.
2. Write a short `STATE.md` (what exists, what is broken, what is reused). Facts only.
3. Fonts: check magic bytes of every font file. Known issue: `YekanBakhFaNum.woff` is actually TrueType (`00 01 00 00`). Declare `format('truetype')` (or rename the file correctly). After changing shared `fonts.css`, re-screenshot T01–T03 to prove nothing broke.

---

## 4. Architecture (templates are real, data-driven)

Final stack: native PHP 7.4 (no PHP 8 syntax), MySQL/PDO, Apache, sessions, front controller, modular monolith, prebuilt static frontend assets, no Node on host. Independent of WordPress.

**Follow the existing repo structure if one exists.** Otherwise use:

```
app/Menu/MenuRepository (interface)
app/Menu/FixtureMenuRepository   ← reads fixtures/*.json (dev + screenshots)
app/Menu/PdoMenuRepository       ← production (later phase)
templates/<slug>/
  template.json     manifest (see below)
  tokens.css        design tokens (CSS variables) for this theme
  style.css         theme styles (imports tokens.css)
  view.php          renders the menu from $menu (same variables for all templates)
  app.js            progressive enhancement only (search, sheet, lightbox, path drawing)
shared/
  components/ (allergen-icons.svg sprite, lightbox.js, format.js|php, price formatter)
  fonts/ (Yekan Bakh + fonts.css)
fixtures/atelier-coffee.json, fixtures/blackstone-grill.json
tools/qa/ (checks + screenshots)
gallery/  (reads template.json + preview PNGs)
```

Dev server must go through the SAME renderer production will use (e.g. `php -S 127.0.0.1:8080 -t public`), URL pattern `/preview/<template-slug>?menu=atelier-coffee`. If PHP is unavailable in the sandbox, say so and use a JS renderer with the identical data contract, then report that this part is untested on PHP.

### template.json
```json
{
  "slug": "tan-cafe-app", "number": 4, "name_fa": "کافه‌ی کاراملی", "reference": "R2",
  "architecture": "hero-chips-list", "mode": "light",
  "photo_style": "soft-daylight", "image_kinds": ["photo"],
  "tags": ["روشن","کافه","اپلیکیشن‌گونه"],
  "capabilities": ["featured","gallery","detail-sheet"]
}
```
The gallery builds its filters from `tags` and `mode`.

### Data contract (same for all templates)
```json
{
  "venue": {"name":"Atelier Coffee","name_fa":"آتلیه کافی","tagline":"…","logo":"…","cover":"…",
            "address":"…","phone":"…","hours":"…","social":{"instagram":"…","telegram":"…"},"currency":"تومان"},
  "categories": [{"id":"hot-coffee","name":"قهوه گرم","icon":"bean","cover":"img.jpg","note":"۱۰ تا ۱۴"}],
  "products": [{
    "id":"espresso","category_id":"hot-coffee","name":"اسپرسو","name_latin":"Espresso",
    "description":"…","price":95000,"available":true,"featured":false,
    "ingredients":["قهوه","آب"],"allergens":["milk"],"variants":[{"label":"دبل","price_delta":30000}],
    "images":{"photo":"…","cutout":"…png","topdown":"…","gallery":["…","…"]}
  }]
}
```
- `variants` are shown **read-only** (static pills, never radio buttons or steppers).
- Allergen keys (shared icon set, all SVG): `gluten, milk, egg, nuts, peanut, soy, fish, shellfish, sesame` → labels: گلوتن، لبنیات، تخم‌مرغ، آجیل، بادام‌زمینی، سویا، ماهی، سخت‌پوستان، کنجد.
- Datasets: use the full lists from the project instructions (Atelier Coffee: 6 categories; Blackstone: 7 categories; ≥10 products each). Never shrink to samples.

---

## 5. Design system rules (global)

Every template has its OWN `tokens.css`. Shared naming so tooling can read them:

```
--c-bg  --c-surface  --c-surface-2  --c-ink  --c-muted  --c-accent  --c-accent-ink  --c-line  --c-ok  --c-off
--r-sm --r-md --r-lg --r-pill   --sh-1 --sh-2   --sp-1(4) …--sp-8(48)
--fs-xs 12 --fs-sm 14 --fs-md 16 --fs-lg 20 --fs-xl 28 --fs-2xl 40 --fs-3xl 56
--lh-body 1.9  --lh-tight 1.4
--fw-regular 400  --fw-strong 400   /* upgrade --fw-strong ONLY when a real Bold file is added */
```
- Colors in each theme file are approximations from the reference: **sample the real hex values from the reference image** (script or eyedropper), record them in `tokens.css` with a comment `/* sampled from R# at x,y */`.
- Breakpoints: 360, 390, 600, 768, 1024, 1280, 1440. Container max 1200 (specific themes override). Touch targets ≥ 44px. Spacing on a 4px scale. Motion 150–300 ms, disabled under `prefers-reduced-motion`.
- Use CSS logical properties (`margin-inline-start`, `inset-inline-end`) so RTL is native. Wireframes in the theme files are drawn **as rendered in RTL** (final result).
- Contrast ≥ WCAG AA for body text (even on neumorphic/dark themes).

---

## 6. Typography

- UI font: **Yekan Bakh only.** Do not add other fonts and do not download any now.
- Only weights that exist as real files may be declared. If only 400 exists: declare one @font-face (400), set `font-synthesis: none` on `html`, **no faux bold, no `-webkit-text-stroke` tricks, no fake @font-face entries for 500/600/700.** Build hierarchy with size, colour, spacing, rules/ornaments, layout, and contrast.
- **Never apply `letter-spacing` to Persian text** (it breaks letter joining). Wide-tracked uppercase style from references applies **only to Latin labels** (e.g. `CAFE & DESSERT`), set with `lang="en" dir="ltr"`.
- Body line-height 1.8–2.0 for Persian; headings 1.4. Use ZWNJ (‌) correctly in compounds.
- Latin text inside Persian lines: wrap `<bdi>` / `unicode-bidi: isolate`.
- Digits: the file name suggests a "FaNum" build. Build `/dev/font-specimen` showing: Persian text, Latin text, digits `0123456789` and `۰۱۲۳۴۵۶۷۸۹`, prices, thousands separators. Observe what the font really does, then implement ONE central `formatPrice()` that renders correct Persian digits without double-conversion, and use it everywhere. Verify with `document.fonts.check('16px "Yekan Bakh"')` and a screenshot.
- No script/handwriting/serif fonts (some references use them). Get that character via size contrast, hairlines, ornaments (SVG), spacing and layout.

---

## 7. Imagery

- Every product needs a **real, correct, professional photo**. Espresso = espresso. No emoji, icons, gradients or placeholders for food. No illogical repetition across products (hash-check duplicates).
- Image kinds: `photo` (4:3 or 1:1 base), `topdown` (plate from above, 1:1), `cutout` (transparent PNG/WebP, product only, soft contact shadow), `gallery[]`.
- Per-theme requirement is in each theme file. Cutouts must be genuine background-removed photos, not illustrations. If a tool for background removal is unavailable offline, list which products lack cutouts instead of faking.
- Keep an `assets/manifest.json`: product → file, source, license, kind, dimensions. Unknown license = not allowed.
- Optimisation: WebP + JPEG fallback, `srcset` 480/800/1200, explicit `width`/`height`, `loading="lazy"` below fold, meaningful Persian `alt`.
- If a correct image is missing for a product, do NOT substitute a wrong one. Output `MISSING-IMAGES.md` listing product + needed shot.
- Photo style per theme: see each theme file (dark moody vs bright airy vs cutout, etc.).

---

## 8. Shared behaviors (every template)

- **Detail view** (sheet / modal / drawer / page — theme decides) with: name, price, description, ingredients, allergen icons+labels, availability badge, variants (read-only), gallery with swipe/arrows + fullscreen lightbox (pinch/zoom, ESC, focus trap).
- Deep link: `#p-<product-id>` opens the detail (shareable).
- Unavailable products: dimmed photo (grayscale 70%), badge «ناموجود», still readable; never hidden unless filter says so.
- Client-side search (where the theme shows a search bar) filters by name/ingredients; filter sheet can exclude allergens and show only available. This is menu browsing, not ordering.
- Venue info section: address (map link), phone (tel:), hours, social links.
- Empty / loading / error states designed, not default.
- Print stylesheet is a bonus for T10/T11 (menus get printed).

---

## 9. Persian gallery

Fully Persian, RTL, Yekan Bakh. A card per template with a **real screenshot** of that template (Playwright/headless browser) – never gradients, emoji or other templates' images. Filters from `template.json` tags (روشن/تیره، مینیمال/پوسترگونه، کافه/رستوران/دسر). Preview button opens the live template (`/preview/<slug>`). Mobile & desktop correct. Gallery is built AFTER at least a few templates pass the gates, but the screenshot pipeline is built first.

---

## 10. QA gates (a template cannot be reported "done" unless ALL pass)

Create `tools/qa/` with scripts you actually run:

1. `check-forbidden`: grep templates/views/css/js for `cart|basket|checkout|order|buy|pay|quantity|login|profile|wallet|inbox|سبد|سفارش|خرید|پرداخت|ورود|حساب` (allowlist for harmless words, document exceptions).
2. `check-no-emoji`: regex for emoji ranges in all view/data/CSS content = 0 hits.
3. `check-data`: Atelier = 6 categories, Blackstone = 7, every category ≥ 10 products, every product has name/desc/price/ingredients/allergens/image.
4. `check-images`: every referenced image loads (no 404), no duplicate hashes across different products, every product has the image kinds the theme needs.
5. `check-font`: `document.fonts.check` true; computed font-family is Yekan Bakh on body and headings; no declared fake weights; font file loads with 200.
6. `check-layout`: for viewports 360, 390, 768, 1024, 1440: no horizontal overflow (`scrollWidth == clientWidth`), no console errors, no overlapping text (visually reviewed).
7. `screenshots`: for each template × dataset × viewport (390×844 and 1440×900, plus full-page) → `artifacts/screens/<slug>/<dataset>-<viewport>.png`.
8. `compare`: `artifacts/compare/<slug>.png` = reference | mobile | desktop on one sheet.
9. **Self-review** against the reference, written honestly in `artifacts/review/<slug>.md`:
   - structure matches reference? proportions? navigation?
   - own architecture or recolored sibling?
   - density rich enough?
   - photos real/correct/non-repeating?
   - commerce elements = 0?
   - mobile truly designed (not shrunken desktop)? desktop truly designed (not stretched phone, **no phone frame mockups**)?
   - Yekan Bakh applied, no fake weights?
   Any "no" → fix before reporting.

Report format per batch: real changes; file paths; screenshots; remaining problems; tests executed (list) vs static checks (list); anything incomplete labelled incomplete.

---

## 11. Phases & gates

0. Repo audit + `STATE.md` + T01–T03 verification contact sheet + font specimen + screenshot/compare pipeline + data fixtures (full datasets) + shared components.
1. **Pilot: T04 only.** Full QA gates. Report. **STOP and wait for owner review of the pilot.**
2. After pilot approval: T05–T13 in batches (T05–T07, T08–T10, T11–T13). Each batch passes all gates; report with contact sheets; continue to the next batch without asking permission unless blocked.
3. Gallery with real screenshots.
4. Owner review of all 13 (mobile + desktop). **No deployment before the owner explicitly approves.**
5. (Only after approval) connect to core system, DB, uploads, QR, tenant isolation, security, PHP 7.4 compatibility, cPanel package, host install and tests.

---

## 12. Anti-patterns (instant fail)

Static HTML pages posing as templates · one shared layout recoloured · phone-frame mockups inside the page · emoji for icons/photos · placeholder SVG instead of imagery · samples with 6 products · `alert()` as a feature · fake font weights · letter-spacing on Persian · commerce UI · untested claims · skipping the reference.
