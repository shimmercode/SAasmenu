# Repository Audit Report — Stage 1

**Date:** 2026-12-01
**Branch:** `arena/1efe2cbf-saasmenu`
**Base commit:** `f9cf0a5` (Initial commit)
**Latest commit:** `ca8bc15` (Add root index redirect to gallery)

---

## 1. Current Repository State

### Git Status
- **Branch:** `arena/1efe2cbf-saasmenu` (active)
- **Commits:** 3 total
  - `f9cf0a5` — Initial commit
  - `eb3f289` — Premium QR digital menu theme subsystem: PHP engine, design system, 3 pilot themes
  - `ca8bc15` — Add root index redirect to gallery (fix 404 on preview root)
- **Uncommitted changes:** 45 modified files (theme V2 implementations)
- **Untracked files:** 7 (design docs, experiments, image-search)

### Directory Structure
```
/home/user/SAasmenu/
├── README.md (10 bytes — placeholder)
├── PROJECT-DISCOVERY.md (Phase 0 report)
├── digital-menu-themes/
│   ├── php/ (10 files — PHP 7.4 theme engine)
│   ├── src/
│   │   ├── core/ (contracts, registry, services, bootstrap)
│   │   ├── design-system/ (tokens, foundations, functional controllers)
│   │   ├── motion/ (motion preferences, reveals, presets)
│   │   ├── themes/ (3 themes: dark-luxury, contemporary-minimal, warm-craft)
│   │   └── entries/ (3 entry points for dynamic loader)
│   ├── contracts/ (3 JSON schemas)
│   ├── tests/ (4 unit tests, 3 Playwright specs)
│   ├── scripts/ (6 build/validation scripts)
│   ├── prototypes/ (3 theme prototypes + 6 experiments)
│   ├── gallery/ (theme preview gallery)
│   ├── design/ (5 design docs)
│   ├── research/ (4 research docs)
│   ├── qa/ (5 QA docs)
│   └── public/themes/ (3 built theme bundles)
└── image-search/ (30 downloaded reference images)
```

---

## 2. Existing Implementation Assessment

### ✅ Completed Work

#### PHP Engine (10 files, PHP 7.4 compatible)
- `ThemeRegistry` — scans theme directories, loads manifests
- `ThemeManifest` — theme metadata (id, name, version, settings schema)
- `ThemeResolver` — allowlisted theme ID resolution
- `ThemeAssetManager` — CSS/JS asset URL generation
- `ThemeConfig` — theme configuration validation
- `MenuDataNormalizer` — normalizes raw menu data to DTOs
- `MenuDataValidator` — validates menu data against schema
- `ThemeRenderer` — renders theme PHP views with normalized data
- `ThemeEngine` — orchestrates the rendering pipeline
- `helpers.php` — escape, format_price, to_persian_digits, etc.

**Assessment:** Solid foundation. These files are well-structured, PHP 7.4 compatible, and follow separation of concerns. They can be reused in the full SaaS architecture.

#### TypeScript/SCSS Build System
- Vite 5.4.10 configuration
- TypeScript 5.6.3 strict mode
- SCSS with design system tokens
- Per-theme build script (`scripts/build-themes.mjs`)
- PostCSS, ESLint, Stylelint, Prettier configured

**Assessment:** Build system is functional and produces isolated per-theme bundles. Can be extended for dashboard + public menu builds.

#### Three Themes (V2 implementations)
- `dark-luxury` — full-bleed hero, GSAP motion, typographic rows
- `contemporary-minimal` — Swiss grid, asymmetric layout, sharp corners
- `warm-craft` — layered collage, scallop dividers, price stamps

**Assessment:** These are V2 redesigns from the previous design direction. Per the new master directive, they must be replaced with 13 reference-based themes. The existing themes demonstrate the technical architecture works but are visually off-target.

#### Shared Frontend (Layer C)
- `src/core/contracts/` — TypeScript interfaces mirroring JSON schemas
- `src/core/registry/` — dynamic theme loader
- `src/core/services/` — menu, category, product, cart, availability services
- `src/core/formatters/` — currency, count, Persian digits
- `src/core/accessibility/` — reduced motion, focus management
- `src/core/utils/` — debounce, throttle, escapeHtml, isRecord
- `src/core/theme-config/` — context, events
- `src/core/theme-runtime.ts` — bootstrap function
- `src/core/bootstrap.ts` — start + startWithInit modes

**Assessment:** Well-structured shared layer. However, it includes **cart functionality** that must be removed per the new directive (no ordering).

#### Functional Controllers
- `product-dialog.ts` — product detail dialog
- `cart-controller.ts` — shopping cart (⚠️ MUST BE REMOVED)
- `category-navigation.ts` — category scroll + active state
- `quantity-controller.ts` — quantity +/− (⚠️ MUST BE REMOVED)
- `image-loader.ts` — lazy image loading
- `motion.ts` — motion preferences + IntersectionObserver reveals

**Assessment:** Controllers are well-implemented but cart + quantity must be removed. Product dialog, category navigation, image loader, and motion can be retained.

#### Design Documentation
- `REFERENCE-INVENTORY.md` — 13 references inspected and documented
- `DESIGN-SPECIFICATIONS.md` — 13 detailed theme specifications
- `IRANIAN-MARKET-RESEARCH.md` — Iranian market analysis
- `VISUAL-FAILURE-REPORT.md` — V1 rejection diagnosis
- `ART-DIRECTION-V2.md` — V2 art direction (now obsolete)
- `VISUAL-REVIEW-GUIDE.md` — visual review guide

**Assessment:** Reference inventory and design specifications are excellent and directly usable for the 13-theme implementation. Market research provides business context. V2 art direction is obsolete and should be archived.

#### Contracts and Schemas
- `contracts/menu-data.schema.json` — menu data structure
- `contracts/theme-manifest.schema.json` — theme manifest structure
- `contracts/theme-config.schema.json` — theme configuration structure

**Assessment:** Solid foundation. These schemas can be extended for the full SaaS (add store, user, category, product schemas).

---

## 3. Critical Conflicts with New Directive

### ❌ Cart and Ordering Functionality

**Problem:** The current implementation includes:
- `src/design-system/functional/cart-controller.ts` — full shopping cart
- `src/design-system/functional/quantity-controller.ts` — quantity +/−
- Cart views in all 3 themes (`views/cart.php`)
- "Add to cart" buttons in product views
- Order submission logic

**Directive requirement:** Section 1.2 explicitly states:
> "This is NOT: An online store. An e-commerce system. A shopping cart application. An online ordering system."
> "The public customer-facing menu must not contain: Add to cart. Shopping cart. Checkout. Online payment. Order submission."

**Resolution:** Remove all cart, quantity-purchase, and ordering controllers. Retain only viewing interactions (product detail dialog, image enlargement, category navigation).

### ❌ Only 3 Themes, Need 13

**Problem:** Current implementation has 3 themes (dark-luxury, contemporary-minimal, warm-craft) from the V2 design direction.

**Directive requirement:** Section 6 requires 13 distinct themes based on the Pinterest references documented in `REFERENCE-INVENTORY.md`.

**Resolution:** Implement 13 new themes per the design specifications. The existing 3 themes can serve as technical references but their visual designs must be replaced.

### ❌ No Database, No Multi-Tenancy

**Problem:** The current implementation has no database layer. All menu data comes from a static JSON fixture (`tests/fixtures/sample-menu.json`).

**Directive requirement:** Sections 9-11 require a full MySQL database with multi-tenant architecture, users, stores, categories, products, themes, QR codes, etc.

**Resolution:** Design and implement a complete MySQL schema with PDO, migrations, and multi-tenant isolation.

### ❌ No Authentication, No Dashboard

**Problem:** No user authentication, no dashboard, no store management UI.

**Directive requirement:** Sections 8-9 require a full SaaS dashboard with registration, login, store management, menu management, theme selection, QR generation, etc.

**Resolution:** Build a complete authentication system and dashboard UI.

### ❌ No QR Code Generation

**Problem:** No QR code generation functionality.

**Directive requirement:** Section 9.7 requires QR code generation without external APIs.

**Resolution:** Implement a PHP QR code library or standalone generator compatible with PHP 7.4.

### ❌ No cPanel Deployment Architecture

**Problem:** The current implementation is a development subsystem, not a deployable SaaS.

**Directive requirement:** Sections 2, 21 require a cPanel-compatible deployment with ZIP installation, phpMyAdmin setup, WordPress coexistence, etc.

**Resolution:** Restructure the application for cPanel deployment with separate public/private directories.

---

## 4. Architectural Conflicts

### Current Architecture
```
digital-menu-themes/          ← Development subsystem only
├── php/                      ← Theme rendering engine (no database)
├── src/                      ← TypeScript/SCSS source
├── public/themes/            ← Built theme bundles
└── prototypes/               ← Static HTML prototypes
```

### Required Architecture (per directive Section 12)
```
digital-menu-private/         ← Private application code
├── app/                      ← Controllers, Services, Models, etc.
├── config/                   ← Configuration
├── database/migrations/      ← Database migrations
├── themes/                   ← 13 theme implementations
├── storage/                  ← Uploads, cache, logs, sessions
├── vendor/                   ← Composer dependencies
├── bootstrap.php             ← Application bootstrap
└── .env                      ← Environment configuration

public_html/                  ← Public directory
├── app/                      ← Dashboard entry point
│   ├── index.php             ← Front controller
│   ├── .htaccess             ← Apache rewrite rules
│   └── assets/               ← Compiled CSS/JS
└── menu/                     ← Public menu entry point
    └── .htaccess             ← Apache rewrite rules
```

**Conflict:** The current `digital-menu-themes/` directory is a development workspace, not a production-ready structure. The entire application must be restructured.

---

## 5. Missing Functionality (Priority Order)

### Critical (Blocks all other work)
1. **MySQL database schema** — users, stores, categories, products, themes, QR codes
2. **PDO database layer** — connection, prepared statements, migrations
3. **Authentication system** — registration, login, logout, sessions, CSRF
4. **PHP front controller + router** — clean URLs, Apache rewrite
5. **Basic dashboard framework** — layout, navigation, session checks

### High Priority (Core SaaS features)
6. **Store management** — CRUD, slug generation, publication status
7. **Category management** — CRUD, reordering, images
8. **Product management** — CRUD, images, ingredients, availability
9. **Theme engine integration** — connect 13 themes to database
10. **Theme gallery + selection** — browse, preview, select, customize

### Medium Priority (Public menu)
11. **Public menu routes** — `/menu/{store-slug}`
12. **Public theme rendering** — render selected theme with store data
13. **QR code generation** — PHP library, PNG/SVG download
14. **Image upload + processing** — validation, resizing, safe filenames

### Lower Priority (Polish)
15. **Password reset** — email tokens
16. **Role-based permissions** — owner, manager, editor
17. **Audit logs** — track changes
18. **File-based caching** — theme config, menu data
19. **Advanced theme customization** — per-theme settings UI

---

## 6. Recommended Implementation Strategy

### Phase 1: Backend Foundation (Stages 2-3)
- MySQL schema + migrations
- PDO layer + database connection
- PHP front controller + router
- Authentication (register, login, logout, sessions, CSRF)
- Basic dashboard layout

### Phase 2: Core CRUD (Stage 4)
- Store management (CRUD + slug)
- Category management (CRUD + reorder)
- Product management (CRUD + images)
- Menu publishing workflow

### Phase 3: Theme Engine (Stage 5)
- Port existing PHP engine to new structure
- Implement 13 themes per design specifications
- Theme registry + resolver + renderer
- Theme gallery + selection UI

### Phase 4: Public Menu + QR (Stages 6-7)
- Public menu routes
- Theme rendering with database data
- QR code generation
- Preview mode

### Phase 5: Production (Stages 8-9)
- Security audit
- Performance optimization
- cPanel packaging
- Deployment guide

### Phase 6: QA + Release (Stage 10)
- Test plan execution
- Final report
- Release package

---

## 7. Preservation Plan

### Keep and Reuse
- ✅ PHP engine files (ThemeRegistry, ThemeManifest, ThemeResolver, ThemeRenderer, ThemeEngine, helpers.php)
- ✅ Menu data contracts (extend for database)
- ✅ Shared frontend utilities (formatters, accessibility, utils)
- ✅ Product dialog controller (remove cart references)
- ✅ Category navigation controller
- ✅ Image loader controller
- ✅ Motion controllers
- ✅ Design specifications and reference inventory
- ✅ Build system (Vite, TypeScript, SCSS)

### Modify and Retain
- ⚠️ `bootstrap.ts` — remove cart/quantity imports
- ⚠️ `theme-runtime.ts` — remove cart initialization
- ⚠️ All 3 existing themes — replace with 13 new themes (keep as technical reference)
- ⚠️ `MenuDataNormalizer.php` — extend for database integration

### Remove Completely
- ❌ `cart-controller.ts` — ordering not permitted
- ❌ `quantity-controller.ts` — no purchase quantity
- ❌ All `views/cart.php` files
- ❌ All "add to cart" buttons in views
- ❌ Cart-related SCSS partials

---

## 8. Risk Assessment

### Technical Risks
1. **PHP 7.4 compatibility** — must avoid PHP 8+ syntax (arrow functions, typed properties, match expressions)
2. **cPanel limitations** — no SSH, no Node.js, no Composer on server
3. **WordPress coexistence** — must not conflict with existing WordPress routing
4. **13 themes complexity** — each theme is a significant implementation effort
5. **QR code generation** — must work without external APIs

### Mitigation
- Use only PHP 7.4 syntax (verify with `php -l`)
- Build all frontend assets locally, deploy compiled files only
- Use separate URL paths (`/app/`, `/menu/`) to avoid WordPress conflicts
- Implement themes incrementally (3 at a time)
- Use a standalone PHP QR library (e.g., endroid/qr-code or chillerlan/php-qrcode)

---

## 9. Next Steps

1. **Create production directory structure** — `digital-menu-private/` + `public_html/`
2. **Design MySQL schema** — users, stores, categories, products, themes, QR codes
3. **Implement PDO layer** — connection, prepared statements, base repository
4. **Build authentication** — registration, login, sessions, CSRF protection
5. **Create dashboard framework** — layout, navigation, session middleware
6. **Implement store CRUD** — create, edit, publish stores
7. **Implement category CRUD** — with reordering
8. **Implement product CRUD** — with image upload
9. **Port theme engine** — integrate with database
10. **Implement 13 themes** — per design specifications
11. **Build public menu** — routes, rendering, QR codes
12. **Package for cPanel** — ZIP, installer, deployment guide

---

**Audit complete. Proceeding to Stage 2 (Backend Foundation).**
