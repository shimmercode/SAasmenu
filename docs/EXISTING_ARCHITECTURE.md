# Existing Architecture — Phase 00

**Date:** 2026-12-01  
**Current State:** Partial implementation (30% complete)

---

## Overview

The project currently consists of **three separate subsystems** that are not fully integrated:

1. **Backend PHP Application** (`digital-menu-private/`)
2. **Frontend Build System** (`digital-menu-themes/`)
3. **Theme HTML Prototypes** (`theme-preview/`)

These subsystems were developed independently and lack proper integration.

---

## 1. Backend Architecture

### Directory Structure

```
digital-menu-private/
├── app/
│   ├── Core/
│   │   ├── Auth/
│   │   │   └── AuthService.php          # Authentication
│   │   ├── Database/
│   │   │   └── Database.php             # PDO wrapper
│   │   ├── Http/
│   │   │   └── Router.php               # Basic routing
│   │   ├── Security/
│   │   │   ├── CsrfProtection.php       # CSRF tokens
│   │   │   └── QrGenerator.php          # QR code generation
│   │   └── Themes/
│   │       ├── ThemeEngine.php          # Theme orchestration
│   │       ├── ThemeRegistry.php        # Theme discovery
│   │       ├── ThemeRenderer.php        # Theme rendering
│   │       ├── ThemeResolver.php        # Theme selection
│   │       ├── ThemeManifest.php        # Theme metadata
│   │       ├── ThemeConfig.php          # Theme configuration
│   │       ├── ThemeAssetManager.php    # Asset management
│   │       ├── MenuDataNormalizer.php   # Data normalization
│   │       ├── MenuDataValidator.php    # Data validation
│   │       └── helpers.php              # Helper functions
│   │
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── AuthController.php           # Login/Register
│   │   ├── DashboardController.php      # Dashboard view
│   │   ├── StoreController.php          # Store management
│   │   ├── CategoryController.php       # Category CRUD
│   │   ├── ProductController.php        # Product CRUD
│   │   ├── ThemeController.php          # Theme selection
│   │   ├── QrController.php             # QR generation
│   │   └── MediaController.php          # File uploads
│   │
│   ├── Services/
│   │   ├── StoreService.php
│   │   ├── CategoryService.php
│   │   ├── ProductService.php
│   │   └── MediaService.php
│   │
│   ├── Repositories/
│   │   ├── StoreRepository.php
│   │   ├── CategoryRepository.php
│   │   └── ProductRepository.php
│   │
│   ├── Models/                          # ❌ EMPTY
│   ├── Middleware/                      # ❌ EMPTY
│   ├── Helpers/                         # ❌ EMPTY
│   ├── Policies/                        # ❌ EMPTY
│   └── Validators/                      # ❌ EMPTY
│
├── config/
│   └── config.php                       # App configuration
│
├── database/
│   ├── schema.sql                       # Database schema
│   ├── migrations/                      # Migration files
│   └── seeds/                           # Seed data
│
├── storage/
│   ├── cache/
│   ├── logs/
│   ├── sessions/
│   ├── temporary/
│   └── uploads/                         # User uploads
│
├── themes/
│   └── t04-tan-cafe-app/               # Theme config
│
├── vendor/                              # Composer dependencies
├── bootstrap.php                        # App bootstrap
└── .htaccess                            # Apache rules
```

### Architecture Pattern

**Current:** Basic MVC (Model-View-Controller)

**Issues:**
- No Models implemented
- No middleware system
- No authorization policies
- No event system
- No service container

### Database Layer

**Implementation:** Custom PDO wrapper

```php
// digital-menu-private/app/Core/Database/Database.php
class Database {
    private $pdo;
    
    public function __construct($config) {
        $this->pdo = new PDO(...);
    }
    
    public function query($sql, $params = []) { ... }
    public function fetch($sql, $params = []) { ... }
    public function execute($sql, $params = []) { ... }
}
```

**Issues:**
- No query builder
- No ORM
- No migrations system (manual SQL)
- No connection pooling
- No read/write separation

### Authentication

**Implementation:** Session-based authentication

```php
// digital-menu-private/app/Core/Auth/AuthService.php
class AuthService {
    public function register($email, $password, $name) { ... }
    public function login($email, $password) { ... }
    public function logout() { ... }
    public function currentUser() { ... }
    public function isAuthenticated() { ... }
    public function updatePassword($userId, $newPassword) { ... }
}
```

**Features:**
- ✅ Registration
- ✅ Login/Logout
- ✅ Password management
- ✅ Session management

**Missing:**
- ❌ Role-based access control
- ❌ Multi-factor authentication
- ❌ Session invalidation
- ❌ Remember me functionality
- ❌ Password reset (email)
- ❌ Account verification (email)

### Theme Engine

**Implementation:** PHP-based theme rendering

```php
// digital-menu-private/app/Core/Themes/
ThemeEngine.php          # Main orchestrator
ThemeRegistry.php        # Discover available themes
ThemeResolver.php        # Select theme for request
ThemeRenderer.php        # Render theme with data
ThemeManifest.php        # Theme metadata
ThemeConfig.php          # Theme configuration
ThemeAssetManager.php    # Manage theme assets
MenuDataNormalizer.php   # Normalize menu data
MenuDataValidator.php    # Validate menu data
```

**Status:**
- ✅ Theme discovery
- ✅ Theme resolution
- ✅ Theme rendering structure
- ❌ Not connected to database
- ❌ No dynamic data loading
- ❌ No tenant-aware rendering

### QR Code Generation

**Implementation:** Custom PHP QR generator

```php
// digital-menu-private/app/Core/Security/QrGenerator.php
class QrGenerator {
    public function generateSvg($data, $size = 300) { ... }
    public function generatePng($data, $size = 300) { ... }
    public function save($data, $filePath, $format = 'svg', $size = 300) { ... }
}
```

**Features:**
- ✅ SVG generation
- ✅ PNG generation
- ✅ Custom size
- ✅ Multiple formats

**Missing:**
- ❌ Logo embedding
- ❌ Color customization
- ❌ Error correction level control

---

## 2. Frontend Build System

### Directory Structure

```
digital-menu-themes/
├── src/
│   ├── core/
│   │   ├── contracts/
│   │   │   ├── category.ts
│   │   │   ├── theme.ts
│   │   │   ├── product.ts
│   │   │   ├── menu.ts
│   │   │   ├── restaurant.ts
│   │   │   ├── cart.ts              # ❌ Cart not needed
│   │   │   └── events.ts
│   │   │
│   │   ├── registry/
│   │   │   ├── theme-manifest.ts
│   │   │   ├── theme-registry.ts
│   │   │   └── theme-loader.ts
│   │   │
│   │   ├── services/
│   │   │   ├── availability-service.ts
│   │   │   ├── menu-service.ts
│   │   │   ├── product-service.ts
│   │   │   ├── category-service.ts
│   │   │   ├── analytics-service.ts
│   │   │   └── cart-service.ts      # ❌ Cart not needed
│   │   │
│   │   ├── formatters/
│   │   │   ├── currency.ts
│   │   │   ├── rtl.ts
│   │   │   ├── number.ts
│   │   │   ├── date.ts
│   │   │   └── text.ts
│   │   │
│   │   ├── accessibility/
│   │   │   ├── dialog-accessibility.ts
│   │   │   ├── announcements.ts
│   │   │   ├── reduced-motion.ts
│   │   │   └── focus-management.ts
│   │   │
│   │   └── utils/
│   │       ├── events.ts
│   │       ├── throttle.ts
│   │       ├── image.ts
│   │       ├── validation.ts
│   │       └── debounce.ts
│   │
│   └── themes/
│       ├── contemporary-minimal/
│       │   ├── theme.json
│       │   ├── tokens.scss
│       │   ├── views/
│       │   │   ├── header.php
│       │   │   ├── navigation.php
│       │   │   ├── categories.php
│       │   │   ├── products.php
│       │   │   └── featured.php
│       │   └── styles/
│       │       ├── _header.scss
│       │       ├── _navigation.scss
│       │       ├── _products.scss
│       │       ├── _featured.scss
│       │       ├── _motion.scss
│       │       └── _responsive.scss
│       │
│       ├── dark-luxury/
│       │   └── (similar structure)
│       │
│       └── warm-craft/
│           └── (similar structure)
│
├── contracts/
│   ├── menu-data.schema.json
│   ├── theme-config.schema.json
│   └── theme-manifest.schema.json
│
├── tests/
│   ├── unit/
│   │   ├── menu-service.test.ts
│   │   ├── currency.test.ts
│   │   ├── validation.test.ts
│   │   └── cart-service.test.ts    # ❌ Cart not needed
│   ├── browser/
│   │   └── menu.spec.ts
│   ├── visual/
│   │   └── visual.spec.ts
│   ├── accessibility/
│   │   └── a11y.spec.ts
│   └── fixtures/
│       └── sample-menu.json
│
├── scripts/
│   ├── build-themes.mjs
│   ├── validate-theme-manifests.mjs
│   ├── validate-assets.mjs
│   ├── check-theme-isolation.mjs
│   └── generate-prototypes.mjs
│
├── package.json
├── tsconfig.json
├── vite.config.ts
└── .eslintrc.cjs
```

### Build System

**Stack:**
- Vite 5.x (build tool)
- TypeScript 5.x (type safety)
- SCSS (styling)
- GSAP 3.12.5 (animations)
- Lucide 0.454.0 (icons)

**Build process:**
```bash
npm run build
# Executes: node scripts/build-themes.mjs
# Output: Compiled CSS + JS for each theme
```

**Features:**
- ✅ TypeScript compilation
- ✅ SCSS compilation
- ✅ Asset bundling
- ✅ Source maps (dev)
- ✅ Minification (prod)

**Issues:**
- ❌ No Vue/React integration
- ❌ No component library
- ❌ No state management
- ❌ No API client

### Theme Contracts

**Defined contracts:**
- `menu-data.schema.json` — Menu data structure
- `theme-config.schema.json` — Theme configuration
- `theme-manifest.schema.json` — Theme metadata

**Status:**
- ✅ Schemas defined
- ✅ TypeScript types generated
- ❌ Not enforced in runtime

### Tests

**Test types:**
- Unit tests (menu-service, currency, validation)
- Browser tests (Playwright)
- Visual regression tests
- Accessibility tests

**Status:**
- ✅ Test structure exists
- ✅ Some unit tests written
- ❌ No backend tests
- ❌ No integration tests
- ❌ No tenant isolation tests

---

## 3. Theme HTML Prototypes

### Directory Structure

```
theme-preview/
├── theme-01.html      # Asian Card
├── theme-02.html      # Bakery Poster
├── theme-03.html      # Green Zigzag
├── theme-04.html      # Harbani Coffee
├── theme-05.html      # Dark Food
├── theme-06.html      # Neumorphic
├── theme-07.html      # Color Bands
├── theme-08.html      # Resto Green
├── theme-09.html      # Dark Editorial
├── theme-10.html      # Korean Menu
├── theme-11.html      # Lumière
├── theme-12.html      # YumGo
├── theme-13.html      # Coffee Split
├── theme-14.html      # Reserve
│
├── data/
│   ├── products.js    # 70 products, 6 categories
│   └── all-products.json
│
├── images/            # 163 food photos
├── fonts/
│   └── fonts.css      # Yekan Bakh
│
├── gallery.html       # Theme gallery
├── index.html         # Landing page
└── generate-previews.html
```

### Theme Architecture

Each theme is a **standalone HTML file** with:
- Inline CSS (in `<style>` tag)
- Inline JavaScript (in `<script>` tag)
- Shared data (`data/products.js`)
- Shared images (`images/`)

**Features:**
- ✅ Unique design per theme
- ✅ Responsive (360-1440px)
- ✅ Persian RTL
- ✅ Yekan Bakh font
- ✅ Detail overlay
- ✅ Lightbox
- ✅ Category navigation
- ✅ Pass commerce audit

**Issues:**
- ❌ No backend integration
- ❌ Static HTML only
- ❌ No dynamic data loading
- ❌ No PHP rendering
- ❌ No theme engine connection

---

## 4. Public Entry Points

### Directory Structure

```
public_html/
├── app/
│   ├── index.php          # Dashboard entry
│   ├── .htaccess          # Apache rules
│   └── assets/
│       ├── css/
│       │   └── dashboard.css
│       └── js/
│           └── dashboard.js
│
└── menu/
    ├── index.php          # Public menu entry
    └── .htaccess          # Apache rules
```

### Dashboard Entry

**File:** `public_html/app/index.php`

**Status:**
- ✅ Entry point exists
- ✅ .htaccess configured
- ❌ No actual dashboard UI
- ❌ No authentication check
- ❌ No tenant resolution

### Public Menu Entry

**File:** `public_html/menu/index.php`

**Status:**
- ✅ Entry point exists
- ✅ .htaccess configured
- ❌ No theme rendering
- ❌ No data loading
- ❌ No tenant resolution

---

## 5. Integration Status

### What's Connected:
✅ Backend PHP ↔ MySQL database  
✅ Frontend build ↔ Theme prototypes (via contracts)  
✅ Theme previews ↔ Shared data/images  

### What's NOT Connected:
❌ Backend ↔ Frontend (no API)  
❌ Backend ↔ Theme engine (no dynamic rendering)  
❌ Theme engine ↔ Database (no data loading)  
❌ Public menu ↔ Backend (no tenant resolution)  
❌ Dashboard ↔ Backend (no real dashboard UI)  
❌ Landing page ↔ Backend (no registration/login)  

---

## 6. Data Flow (Current)

### Registration Flow:
```
User → Register form → AuthController → AuthService → Database
```

### Menu Display Flow:
```
User → menu/index.php → (nothing happens) → ❌ No theme rendering
```

### Theme Selection Flow:
```
User → Dashboard → ThemeController → (no UI) → ❌ No theme switch
```

---

## 7. Conclusion

The existing architecture provides a **foundation** but lacks:

1. **Multi-tenancy** — No tenant isolation
2. **Integration** — Subsystems are disconnected
3. **UI** — No real dashboard or admin panel
4. **Business logic** — No subscription/billing
5. **Domain management** — No subdomain/custom domain
6. **Tests** — No backend tests, no integration tests

**Recommendation:** Rebuild with proper integration, multi-tenancy, and business logic.
