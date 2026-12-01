# Digital Menu Themes

Premium multi-tenant QR digital menu **theme subsystem**: PHP rendering engine (Layer B),
shared design system + functional frontend (Layer C), and three independently art-directed
themes (Layer D). RTL-first Persian (`fa`), mobile-first, self-hosted fonts, no runtime CDNs.

> The SaaS core (Layer A — auth, tenants, billing, DB, admin) is **not** part of this
> package. It integrates through one documented call: `ThemeEngine::render(...)`.
> See [`ARCHITECTURE.md`](./ARCHITECTURE.md). The repository this package was built from
> contained no application code (see `../PROJECT-DISCOVERY.md`), so integration is
> demonstrated against fixtures and prototypes until the core exists.

## Themes

| ID | Name | Direction | Preview |
|----|------|-----------|---------|
| `dark-luxury` | Dark Luxury Editorial | Premium steakhouse / fine dining | `/prototypes/dark-luxury/` |
| `contemporary-minimal` | Contemporary Minimal | Specialty coffee / brunch | `/prototypes/contemporary-minimal/` |
| `warm-craft` | Warm Craft | Artisan bakery / patisserie / café | `/prototypes/warm-craft/` |

## Quick start (development / review)

```bash
npm install
npm run prototypes   # generate static prototype pages from fixtures
npm run dev          # Vite dev server → http://localhost:5173
npm run build        # production bundles → public/themes/<theme-id>/{index.css,index.js}
npm run typecheck
npm run lint
npm run lint:styles
npm run test         # unit tests (node:test via tsx)
npm run validate:themes
npm run validate:assets
npm run validate:isolation
```

Review surfaces:

- **Gallery:** `/gallery/` — lists all themes with metadata and live preview links.
- **Prototypes:** `/prototypes/<theme-id>/` — static, fixture-driven renderings of each
  theme (same class names and structure as the PHP views; production rendering is PHP).
- **Production:** PHP serves `public/themes/<theme-id>/index.css|index.js` for the active
  theme only, resolved via `php/ThemeAssetManager.php`.

## Architecture at a glance

```
Layer A  SaaS core (external) ── normalized DTOs ──▶ Layer B  php/ engine
Layer B  registry / resolver / renderer / normalizer / validator / asset manager
Layer C  src/core + src/design-system + src/motion  (shared function, not shared look)
Layer D  src/themes/<id>/  (independent views, styles, motion, entry)
```

## Rules that are never broken

1. Themes never query the database or own business logic. They render normalized data.
2. No universal product-card template. Each theme designs its own product presentation.
3. All dynamic output is escaped; theme IDs are allowlisted; no `javascript:` URLs.
4. No runtime CDN dependencies. Fonts, icons, JS, CSS are all local.
5. Persian RTL is first-class: logical CSS properties, `dir="rtl"`, Persian numerals.
6. Reduced motion is respected in CSS **and** JS. No forced smooth scrolling.
7. Only the active theme's assets load on a public menu page.

See [`CONTRIBUTING.md`](./CONTRIBUTING.md) for how to add a theme, and
[`design/DESIGN-SYSTEM.md`](./design/DESIGN-SYSTEM.md) for tokens and foundations.
