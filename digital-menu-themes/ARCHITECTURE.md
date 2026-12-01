# ARCHITECTURE.md

## 1. Four layers

### Layer A — SaaS core (external, not in this package)

Authentication, tenants, restaurant accounts, subscriptions/billing, database, menu
management (categories, products, images, options, availability), QR codes, public URLs,
ordering/cart backend. **Source of truth for all business data.**

> At the time of this build the repository contained no application code
> (`../PROJECT-DISCOVERY.md`). Layer A is therefore represented by the integration
> contract below and by fixtures. When the core exists (or is provided), it only needs
> to produce the DTOs in §4 and call the engine. No theme code changes.

### Layer B — Theme rendering engine (`php/`)

| File | Responsibility |
|------|---------------|
| `ThemeEngine.php` | Facade: resolve → normalize → validate → render. The single integration entry point. |
| `ThemeRegistry.php` | Register/discover themes from `theme.json` manifests; metadata lookup; active check. |
| `ThemeResolver.php` | Allowlisted theme resolution for a restaurant; safe default fallback; config merge. Never builds include paths from untrusted input. |
| `ThemeRenderer.php` | Output-buffered PHP template rendering with normalized context; safe fallbacks. |
| `ThemeAssetManager.php` | Resolves `index.css`/`index.js` for a theme from the build manifest; cache-busting URLs. |
| `ThemeConfig.php` | Validates theme config against the theme's declared schema; applies defaults. |
| `ThemeManifest.php` | Typed view over `theme.json` (id, version, capabilities, assets, config schema). |
| `MenuDataNormalizer.php` | Converts raw app arrays → public DTOs (order, images, currency, optional values). |
| `MenuDataValidator.php` | Required-field/type validation, image-URL safety, theme-id validation, safe fallbacks. |
| `helpers.php` | Escaping (`e()`, `url()`, `attr()`), price formatting, image helpers for templates. |

### Layer C — Design system + shared frontend (`src/core`, `src/design-system`, `src/motion`)

Tokens, foundations (reset/typography/spacing/layout/RTL/responsive/accessibility/motion),
utilities, formatters (currency/number/date/text/RTL), accessibility helpers, and
**functional controllers** (product dialog, cart, category nav, quantity, image loading,
motion). Controllers are theme-agnostic; themes style the DOM they operate on.

### Layer D — Themes (`src/themes/<id>/`)

Each theme owns: PHP views, SCSS partials, tokens, TS entry, motion choreography,
interactions, manifest, README. Themes may use Layer C services but must not share visual
templates. A shared visual template across themes is a defect (see
`scripts/check-theme-isolation.mjs`).

## 2. Integration bridge (future SaaS core → engine)

The existing public-menu route (once it exists) does exactly this:

```php
require __DIR__ . '/digital-menu-themes/php/helpers.php';
require __DIR__ . '/digital-menu-themes/php/ThemeManifest.php';
// ... (or a single autoload/include in the host app)

$engine = new ThemeEngine(
    $themeRoot,        // absolute path to digital-menu-themes/src/themes
    $publicBaseUrl,    // e.g. '/themes' (URL prefix for built assets)
    $defaultThemeId    // e.g. 'contemporary-minimal'
);

$html = $engine->render(
    $rawRestaurant,    // array|object from the core (see §4)
    $rawCategories,    // array of category arrays (products nested or via $rawProducts)
    $rawProducts,      // array of product arrays (optional if nested in categories)
    $themeId,          // selected theme id for this restaurant (allowlisted)
    $themeConfig,      // per-restaurant theme config (validated against theme schema)
    $menuSettings      // orderingEnabled, showPrices, showUnavailableProducts, ...
);
echo $html;
```

Guarantees: existing routes, tenant resolution, subscription rules, QR links, cart/order
backend, and permissions are untouched — the engine is a pure function of its inputs.

## 3. Asset resolution

`npm run build` emits `public/themes/<id>/index.css` + `index.js` (stable names, suitable
for long-lived caching with a version query string). `ThemeAssetManager` appends
`?v=<manifest version>` and returns absolute URLs. PHP templates never hardcode build
filenames; they call `$assets->cssUrl($themeId)` / `$assets->jsUrl($themeId)`.

## 4. Data mapping (future SaaS core)

`MenuDataNormalizer` accepts plain arrays with these keys (snake_case or camelCase both
accepted; output is always the canonical DTO in `contracts/menu-data.schema.json`):

| Canonical field | Accepted raw keys | Notes |
|-----------------|-------------------|-------|
| `restaurant.id` | `id`, `restaurant_id`, `uuid` | required |
| `restaurant.name` | `name`, `title` | required, escaped on output |
| `restaurant.logo` | `logo`, `logo_url`, `logo_path` | URL validated; unsafe → null |
| `restaurant.coverImage` | `cover_image`, `cover`, `banner` | optional |
| `restaurant.description` | `description`, `bio` | optional |
| `restaurant.address` | `address`, `location` | optional |
| `restaurant.phone` | `phone`, `tel`, `mobile` | optional, rendered with `dir="ltr"` |
| `restaurant.openingHours` | `opening_hours`, `work_hours` | optional array |
| `restaurant.socialLinks` | `social_links`, `socials` | optional; only http(s) kept |
| `restaurant.currency` | `currency` (array or code string) | default: IRR/toman, Persian numerals |
| `restaurant.locale` | `locale`, `lang` | default `fa-IR` |
| `restaurant.direction` | `direction`, `dir` | `rtl` unless explicitly `ltr` |
| `category.id/name/sortOrder/isVisible` | `id`, `name`/`title`, `sort_order`/`order`, `is_visible`/`visible` | sorted by `sortOrder`; invisible dropped unless `showUnavailableProducts` |
| `product.id/categoryId/name` | `id`, `category_id`, `name`/`title` | required |
| `product.description` | `description` | optional; empty → omitted |
| `product.image` | `image`, `image_url`, `photo` | optional; validated |
| `product.price` | `price`, `amount` | number; minor units normalized via currency config |
| `product.compareAtPrice` | `compare_at_price`, `old_price`, `discount_price` | optional |
| `product.isAvailable` | `is_available`, `available`, `in_stock` | default true |
| `product.isFeatured/isNew` | `is_featured`/`featured`, `is_new`/`new` | optional flags |
| `product.options` | `options`, `variants` | optional groups (passed through, validated shallowly) |
| `product.sortOrder` | `sort_order`, `order` | sorted within category |

Fields not listed (password hashes, API keys, internal flags, payment data) are **never**
copied into the DTO. The normalizer uses an explicit allowlist.

## 5. Security model

- Theme IDs: allowlist from the registry; `ThemeResolver` never interpolates untrusted
  input into file paths (path traversal impossible by construction).
- Output: `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` everywhere via `e()`; URLs via
  `url()` (http/https/relative only; `javascript:`/`data:` rejected).
- No tenant HTML is rendered as markup; no tenant scripts; no `innerHTML` with data.
- Frontend: no sensitive data in `localStorage` (cart stores only product id + quantity).

## 6. Compatibility

- **PHP 7.4+** syntax ceiling (production version to be confirmed by owner; no PHP 8-only
  syntax anywhere in `php/`).
- **Node/Vite are dev/CI-only.** Production serves prebuilt assets; no Node on the server.
- **Browsers:** modern mobile Safari/Chrome. `<dialog>` with JS fallback; logical CSS
  properties; `scroll-snap`; `clamp()` typography.
- **Fonts:** OFL only (Vazirmatn, Noto Naskh Arabic), self-hosted WOFF2, `swap`.
- **Icons:** Lucide (ISC), locally bundled SVG. No icon fonts, no CDNs.

## 7. Bundle strategy

One theme per page. Each entry imports only its own theme SCSS + its own motion module.
Shared Layer C code is small and tree-shaken per entry. GSAP is imported **only** by
`dark-luxury`. No Swiper (no carousel requirement; featured sections use scroll-snap).
