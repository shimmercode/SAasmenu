# Theme Data Contract

**Version:** 1.0.0  
**Date:** 2026-12-01  
**Purpose:** Define the normalized data structure passed to all 13 menu themes

---

## Overview

Every theme receives the same normalized data structure from the `ThemeRenderer`. Themes may extend presentation options via `theme_settings` but must not alter the underlying business data model.

This contract ensures:
- All themes render the same core data
- Theme switching preserves all menu content
- Public menu performance (single query set)
- Type safety across PHP → JSON → TypeScript boundary

---

## 1. Store Data

```php
array(
    'id' => int,
    'slug' => string,           // URL-safe identifier
    'name' => string,           // Restaurant name
    'description' => string|null,
    'logo' => array|null,       // { src, alt, width, height }
    'coverImage' => array|null, // { src, alt, width, height }
    'phone' => string|null,
    'email' => string|null,
    'address' => string|null,
    'socialMedia' => array|null, // { instagram, telegram, whatsapp }
    'businessHours' => array|null, // [{ day, open, close }]
    'currency' => array,         // { code, symbol, displayName, minorUnit, numeralSystem }
    'locale' => string,          // 'fa-IR'
    'direction' => string,       // 'rtl' | 'ltr'
)
```

**Notes:**
- `logo` and `coverImage` are normalized to `{ src, alt, width, height }` structure
- `currency.minorUnit` is 0 for Toman (no decimals), 2 for USD
- `currency.numeralSystem` is 'persian' or 'latin'

---

## 2. Menu Data (Top-Level Container)

```php
array(
    'id' => string,              // Unique menu identifier
    'restaurant' => array,       // Store data (see above)
    'categories' => array,       // Array of Category data
    'featuredProducts' => array, // Array of Product data (cross-category featured)
    'settings' => array,         // { showPrices, showUnavailable, orderingEnabled }
)
```

**Notes:**
- `featuredProducts` is a flat array of products marked `is_featured = 1` across all categories
- `settings` includes publication flags, not theme-specific settings

---

## 3. Category Data

```php
array(
    'id' => string,              // Category ID (slug or UUID)
    'name' => string,
    'description' => string|null,
    'image' => array|null,       // { src, alt, width, height }
    'sortOrder' => int,
    'isVisible' => bool,
    'products' => array,         // Array of Product data
)
```

**Notes:**
- `products` is nested within category for efficient rendering
- Categories are pre-sorted by `sort_order`

---

## 4. Product Data

```php
array(
    'id' => string,              // Product ID (slug or UUID)
    'categoryId' => string,
    'name' => string,
    'description' => string|null,
    'price' => int,              // In smallest currency unit (e.g., 185000 for 185,000 Toman)
    'compareAtPrice' => int|null, // Original price for discounts
    'image' => array|null,       // { src, alt, width, height }
    'gallery' => array,          // Array of { src, alt, width, height }
    'ingredients' => array,      // ['ingredient1', 'ingredient2']
    'allergens' => array,        // ['gluten', 'dairy']
    'isAvailable' => bool,
    'isFeatured' => bool,
    'isNew' => bool,
    'sortOrder' => int,
)
```

**Notes:**
- `price` is integer, never float (avoid floating-point issues)
- `gallery` includes the main image as first element (themes can choose to show gallery or single image)
- `ingredients` and `allergens` are arrays, not strings

---

## 5. Theme ID and Settings

```php
array(
    'themeId' => string,         // e.g., 'template-01-asian-card'
    'themeSettings' => array,    // Theme-specific customization
)
```

**Theme settings example:**
```php
array(
    'primaryColor' => '#1E3A5F',
    'secondaryColor' => '#E8E0D0',
    'backgroundColor' => '#FAF6EE',
    'showHeroImage' => true,
    'productImageShape' => 'circle', // 'circle' | 'square' | 'rounded'
    'categoryNavigation' => 'horizontal', // 'horizontal' | 'vertical' | 'bands'
)
```

**Notes:**
- Theme settings are validated against the theme's `settings_schema` in the `themes` table
- Invalid settings are ignored (theme uses defaults)
- Settings do not affect business data (prices, names, etc.)

---

## 6. Publication State

```php
array(
    'isPublished' => bool,       // Store is published
    'isVisible' => bool,         // Category/product is visible
    'isAvailable' => bool,       // Product is available for ordering (informational only)
)
```

**Notes:**
- `isPublished` (store level) — determines if public menu is accessible
- `isVisible` (category level) — determines if category appears in menu
- `isAvailable` (product level) — determines if product shows "ناموجود" label
- Unavailable products are hidden if `settings.showUnavailable = false`

---

## 7. Normalization Rules

### Image Normalization

All images are normalized to:
```php
array(
    'src' => string,             // Public URL
    'alt' => string,             // Alt text (fallback to product/category name)
    'width' => int|null,         // Intrinsic width
    'height' => int|null,        // Intrinsic height
)
```

If `alt` is empty, the renderer uses the product/category name.

### Price Formatting

Prices are stored as integers in the smallest currency unit. Themes receive the raw integer and format it using the provided `CurrencyFormatter`:

```php
// Example: 185000 Toman with Persian numerals
formatPrice(185000, 'تومان', 'persian') → '۱۸۵٬۰۰۰ تومان'
```

### Text Escaping

All text is escaped for HTML output:
```php
htmlspecialchars($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')
```

Themes must not output raw user input.

---

## 8. Data Flow

```
┌─────────────────┐
│   Database       │
│ (MySQL tables)   │
└────────┬─────────┘
         │
         ▼
┌─────────────────┐
│   Repositories   │
│ (raw DB rows)    │
└────────┬─────────┘
         │
         ▼
┌─────────────────┐
│   Services       │
│ (business logic) │
└────────┬─────────┘
         │
         ▼
┌─────────────────┐
│ Normalizer       │ ← Converts to contract structure
│ (MenuDataNormalizer)│
└────────┬─────────┘
         │
         ▼
┌─────────────────┐
│   ThemeRenderer  │ ← Passes to theme PHP views
└────────┬─────────┘
         │
         ▼
┌─────────────────┐
│   Theme Views    │ ← Render HTML
│ (13 themes)      │
└─────────────────┘
```

---

## 9. Example: Complete Menu Data

```json
{
  "id": "cafe-noor-menu",
  "restaurant": {
    "id": 1,
    "slug": "cafe-noor",
    "name": "کافه نور",
    "description": "کافه‌ای دنج در قلب تهران",
    "logo": null,
    "coverImage": {
      "src": "/uploads/stores/1/cover.jpg",
      "alt": "کافه نور",
      "width": 1200,
      "height": 800
    },
    "phone": "+982188776655",
    "email": "info@cafenoor.ir",
    "address": "تهران، خیابان ولیعصر",
    "socialMedia": {
      "instagram": "@cafenoor",
      "telegram": "@cafenoor",
      "whatsapp": "+989123456789"
    },
    "businessHours": [
      { "day": "شنبه تا پنجشنبه", "open": "۸:۰۰", "close": "۲۳:۰۰" },
      { "day": "جمعه", "open": "۹:۰۰", "close": "۲۳:۰۰" }
    ],
    "currency": {
      "code": "IRR",
      "symbol": "تومان",
      "displayName": "تومان",
      "minorUnit": 0,
      "numeralSystem": "persian"
    },
    "locale": "fa-IR",
    "direction": "rtl"
  },
  "categories": [
    {
      "id": "breakfast",
      "name": "صبحانه و برانچ",
      "description": "شروع روز با طعم‌های تازه",
      "image": null,
      "sortOrder": 1,
      "isVisible": true,
      "products": [
        {
          "id": "avocado-toast",
          "categoryId": "breakfast",
          "name": "تست آووکادو با تخم‌مرغ",
          "description": "نان تست خمیرترش، آووکادوی تازه، تخم‌مرغ عسلی",
          "price": 185000,
          "compareAtPrice": 220000,
          "image": {
            "src": "/uploads/products/1/avocado.jpg",
            "alt": "تست آووکادو",
            "width": 800,
            "height": 600
          },
          "gallery": [],
          "ingredients": ["نان تست", "آووکادو", "تخم‌مرغ"],
          "allergens": ["گلوتن", "تخم‌مرغ"],
          "isAvailable": true,
          "isFeatured": true,
          "isNew": false,
          "sortOrder": 1
        }
      ]
    }
  ],
  "featuredProducts": [
    {
      "id": "avocado-toast",
      "name": "تست آووکادو با تخم‌مرغ",
      "price": 185000
    }
  ],
  "settings": {
    "showPrices": true,
    "showUnavailable": false,
    "orderingEnabled": false
  }
}
```

---

## 10. Theme-Specific Extensions

Themes may define additional settings in `themes.settings_schema`:

```json
{
  "type": "object",
  "properties": {
    "primaryColor": { "type": "string", "format": "color" },
    "showHeroImage": { "type": "boolean", "default": true },
    "productImageShape": {
      "type": "string",
      "enum": ["circle", "square", "rounded"],
      "default": "circle"
    }
  }
}
```

The `ThemeConfig` validator validates user-provided settings against this schema before rendering.

---

**End of Theme Data Contract**
