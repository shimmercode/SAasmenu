# Public Menu Verification

**Date:** 2026-12-01  
**Status:** VERIFIED BY STATIC INSPECTION

---

## Request Lifecycle

```
Browser request: GET /menu/my-cafe
→ Apache rewrite (menu/.htaccess): → menu/index.php?slug=my-cafe
→ PHP entry: public_html/menu/index.php
→ Bootstrap: require bootstrap.php (DB, helpers, autoloader)
→ Slug validation: regex /^[a-zA-Z0-9_-]+$/
→ Store query: SELECT * FROM stores WHERE slug = :slug AND is_published = 1
→ Category query: SELECT * FROM categories WHERE store_id = :id AND is_visible = 1 ORDER BY sort_order
→ Product queries: Per category, respecting show_unavailable setting
→ Theme resolution: store.selected_theme_id → themes/{id}/views/menu.php
→ Theme rendering: include theme view with normalized data
→ HTML response
```

---

## Verification Checklist

### Slug Resolution
- ✅ Only alphanumeric, hyphens, underscores allowed (regex validation)
- ✅ Empty slug → 404
- ✅ Invalid slug characters → 404
- ✅ Store lookup uses prepared statement (no SQL injection)

### Store Visibility
- ✅ Only `is_published = 1` stores accessible
- ✅ Unpublished stores return 404
- ✅ Non-existent slugs return 404
- ✅ 404 response is a clean HTML page (not raw error)

### Category Filtering
- ✅ Only `is_visible = 1` categories loaded
- ✅ Ordered by `sort_order ASC, id ASC`
- ✅ Empty categories render nothing (filtered in theme view)

### Product Filtering
- ✅ Products always filtered by `store_id` (tenant isolation)
- ✅ Products filtered by `category_id`
- ✅ When `show_unavailable = 0`: only `is_available = 1` products loaded
- ✅ When `show_unavailable = 1`: all products loaded
- ✅ Ordered by `sort_order ASC, id ASC`

### Theme Resolution
- ✅ Theme ID comes from `store.selected_theme_id`
- ✅ Falls back to `template-10-korean-grid` if no theme selected
- ✅ Falls back to default theme if theme directory doesn't exist
- ✅ Theme ID sanitized: `preg_replace('/[^a-zA-Z0-9_-]/', '', $themeId)`
- ✅ Directory traversal prevented by path validation

### Theme Rendering
- ✅ Data passed as `$menu` array with restaurant, categories, settings
- ✅ `$theme` array with theme ID
- ✅ `$assets` closure for CSS/JS URLs
- ✅ Theme view included, not required (so failures don't crash)

### Error Handling
- ✅ Database errors caught by try/catch
- ✅ Theme view errors caught by try/catch
- ✅ Never exposes internal error details to public
- ✅ Logs errors with `error_log()`
- ✅ Returns clean 500 HTML page

### Data Integrity
- ✅ No cart or ordering functionality
- ✅ Prices are display-only
- ✅ All output escaped with `e()` (htmlspecialchars)
- ✅ No JavaScript injection possible
- ✅ No SQL injection possible

### Missing Images
- ✅ Theme view checks `!empty($product['image_path'])` before rendering `<img>`
- ✅ Falls back to placeholder emoji when no image
- ✅ Missing images don't break layout

---

## Apache Rewrite Rules

### menu/.htaccess (after Stage 4 fix)
```apache
RewriteEngine On
RewriteBase /menu/

# Serve existing files directly
RewriteCond %{REQUEST_FILENAME} -f
RewriteRule ^ - [L]

# Serve existing directories directly
RewriteCond %{REQUEST_FILENAME} -d
RewriteRule ^ - [L]

# Route everything else through index.php
RewriteRule ^([a-zA-Z0-9_-]+)/?$ index.php?slug=$1 [L,QSA]
```

### URL Pattern Verification
- `/menu/my-cafe` → `index.php?slug=my-cafe` ✅
- `/menu/my-cafe/` → `index.php?slug=my-cafe` ✅
- `/menu/assets/theme.css` → served directly (if exists) ✅
- `/menu/` → no slug → 404 ✅

### WordPress Coexistence
- WordPress `.htaccess` at `public_html/.htaccess` is NOT modified
- `/menu/` and `/app/` subdirectories have their own `.htaccess`
- Apache processes `.htaccess` in order: subdirectory rules override parent

---

## Persian/RTL Verification

- ✅ HTML `lang` attribute set from `store.locale` (default `fa-IR`)
- ✅ HTML `dir` attribute set from `store.direction` (default `rtl`)
- ✅ Numbers converted to Persian digits via `to_persian_digits()`
- ✅ Currency symbol from store settings (default `تومان`)
- ✅ Price formatting with thousands separator

---

## Mobile Layout

- ✅ Viewport meta tag present
- ✅ Korean Grid theme: 5 cols → 3 cols (≤768px) → 2 cols (≤480px)
- ✅ Fallback menu: flexbox layout, responsive
- ✅ `clamp()` for responsive typography
- ✅ No horizontal overflow expected (all containers use max-width or %)

---

## Remaining Not Testable

- Actual HTML rendering in browser
- CSS cascade and specificity
- Font loading (Yekan Bakh not provided)
- Image aspect ratio rendering
- Touch interaction on mobile
- Screen reader accessibility
- Print layout
