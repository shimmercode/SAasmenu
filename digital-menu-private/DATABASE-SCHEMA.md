# Database Schema Documentation

**Version:** 1.0.0  
**Last updated:** 2026-12-01  
**Engine:** InnoDB / utf8mb4_unicode_ci  
**Compatibility:** MySQL 5.7+, PHP 7.4 PDO

---

## Schema Overview

The Digital QR Menu SaaS uses a multi-tenant architecture with store-level data isolation. Every business-owned record includes a `store_id` foreign key scoped to an authenticated user's stores.

### Tables (10 total)

| Table | Purpose | Multi-tenant key |
|-------|---------|------------------|
| `users` | SaaS account holders | N/A (platform-level) |
| `stores` | Restaurant/café businesses | `user_id` |
| `categories` | Menu categories | `store_id` |
| `products` | Menu items | `store_id`, `category_id` |
| `product_images` | Product image gallery | via `products` |
| `themes` | Available theme registry | N/A (platform-level) |
| `qr_codes` | Generated QR codes | `store_id` |
| `media_files` | Upload tracking | `store_id` |
| `password_reset_tokens` | Password recovery | `user_id` |
| `audit_logs` | Change tracking | `user_id`, `store_id` |

---

## Table Details

### 1. `users`

SaaS platform users. Each user can own multiple stores.

**Fields:**
- `id` — INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
- `email` — VARCHAR(255) UNIQUE
- `password_hash` — VARCHAR(255) (bcrypt via password_hash)
- `name` — VARCHAR(120)
- `role` — ENUM('super_admin', 'store_owner', 'store_manager', 'menu_editor')
- `email_verified_at` — DATETIME NULL
- `last_login_at` — DATETIME NULL
- `created_at`, `updated_at` — DATETIME

**Indexes:**
- `uk_users_email` (email)
- `idx_users_role` (role)

**Ownership:** Platform-level. Users are authenticated via session.

---

### 2. `stores`

Restaurant/café businesses. Each store belongs to one user.

**Fields:**
- `id` — INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
- `user_id` — INT UNSIGNED NOT NULL (FK → users)
- `slug` — VARCHAR(120) UNIQUE (URL-safe identifier)
- `name` — VARCHAR(200)
- `description` — TEXT NULL
- `logo_path` — VARCHAR(255) NULL
- `cover_image_path` — VARCHAR(255) NULL
- `phone` — VARCHAR(30) NULL
- `email` — VARCHAR(255) NULL
- `address` — TEXT NULL
- `social_media` — TEXT NULL (JSON: {instagram, telegram, whatsapp})
- `business_hours` — TEXT NULL (JSON: [{day, open, close}])
- `currency_code` — VARCHAR(3) DEFAULT 'IRR'
- `currency_symbol` — VARCHAR(10) DEFAULT 'تومان'
- `numeral_system` — ENUM('persian', 'latin') DEFAULT 'persian'
- `locale` — VARCHAR(10) DEFAULT 'fa-IR'
- `direction` — ENUM('rtl', 'ltr') DEFAULT 'rtl'
- `is_published` — TINYINT(1) DEFAULT 0
- `show_prices` — TINYINT(1) DEFAULT 1
- `show_unavailable` — TINYINT(1) DEFAULT 0
- `selected_theme_id` — VARCHAR(50) NULL (FK → themes.id)
- `theme_settings` — TEXT NULL (JSON: per-theme customization)
- `qr_code_path` — VARCHAR(255) NULL
- `created_at`, `updated_at` — DATETIME

**Indexes:**
- `uk_stores_slug` (slug)
- `idx_stores_user_id` (user_id)
- `idx_stores_published` (is_published)

**Foreign keys:**
- `fk_stores_user_id` → users(id) ON DELETE CASCADE

**Ownership:** `user_id` determines which user can access this store.

---

### 3. `categories`

Menu categories within a store.

**Fields:**
- `id` — INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
- `store_id` — INT UNSIGNED NOT NULL (FK → stores)
- `name` — VARCHAR(200)
- `description` — TEXT NULL
- `image_path` — VARCHAR(255) NULL
- `sort_order` — INT UNSIGNED DEFAULT 0
- `is_visible` — TINYINT(1) DEFAULT 1
- `created_at`, `updated_at` — DATETIME

**Indexes:**
- `idx_categories_store_id` (store_id)
- `idx_categories_sort_order` (sort_order)

**Foreign keys:**
- `fk_categories_store_id` → stores(id) ON DELETE CASCADE

**Ownership:** `store_id` → `user_id` via stores table.

---

### 4. `products`

Menu items within a category.

**Fields:**
- `id` — INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
- `store_id` — INT UNSIGNED NOT NULL (FK → stores)
- `category_id` — INT UNSIGNED NOT NULL (FK → categories)
- `name` — VARCHAR(200)
- `description` — TEXT NULL
- `price` — INT UNSIGNED NOT NULL (in smallest currency unit)
- `compare_at_price` — INT UNSIGNED NULL (original price for discounts)
- `image_path` — VARCHAR(255) NULL
- `ingredients` — TEXT NULL (JSON array)
- `allergens` — TEXT NULL (JSON array)
- `is_available` — TINYINT(1) DEFAULT 1
- `is_featured` — TINYINT(1) DEFAULT 0
- `is_new` — TINYINT(1) DEFAULT 0
- `sort_order` — INT UNSIGNED DEFAULT 0
- `created_at`, `updated_at` — DATETIME

**Indexes:**
- `idx_products_store_id` (store_id)
- `idx_products_category_id` (category_id)
- `idx_products_featured` (is_featured)
- `idx_products_sort_order` (sort_order)

**Foreign keys:**
- `fk_products_store_id` → stores(id) ON DELETE CASCADE
- `fk_products_category_id` → categories(id) ON DELETE CASCADE

**Ownership:** `store_id` → `user_id` via stores table.

---

### 5. `product_images`

Product image gallery (multiple images per product).

**Fields:**
- `id` — INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
- `product_id` — INT UNSIGNED NOT NULL (FK → products)
- `image_path` — VARCHAR(255) NOT NULL
- `alt_text` — VARCHAR(200) NULL
- `sort_order` — INT UNSIGNED DEFAULT 0
- `created_at` — DATETIME

**Indexes:**
- `idx_product_images_product_id` (product_id)

**Foreign keys:**
- `fk_product_images_product_id` → products(id) ON DELETE CASCADE

---

### 6. `themes`

Available theme registry (platform-level, not store-owned).

**Fields:**
- `id` — VARCHAR(50) PRIMARY KEY (e.g., 'template-01-asian-card')
- `name` — VARCHAR(120)
- `description` — TEXT NULL
- `preview_image_path` — VARCHAR(255) NULL
- `version` — VARCHAR(20) DEFAULT '1.0.0'
- `is_active` — TINYINT(1) DEFAULT 1
- `settings_schema` — TEXT NULL (JSON: available customization options)
- `created_at`, `updated_at` — DATETIME

**Note:** This is a platform-level table. Themes are not owned by stores; stores reference themes via `stores.selected_theme_id`.

---

### 7. `qr_codes`

Generated QR codes for stores.

**Fields:**
- `id` — INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
- `store_id` — INT UNSIGNED NOT NULL (FK → stores, UNIQUE)
- `public_url` — VARCHAR(500) NOT NULL
- `qr_data` — VARCHAR(500) NOT NULL (URL encoded in QR)
- `qr_image_path` — VARCHAR(255) NULL
- `qr_svg_path` — VARCHAR(255) NULL
- `format` — ENUM('png', 'svg', 'both') DEFAULT 'png'
- `size` — INT UNSIGNED DEFAULT 300
- `created_at`, `updated_at` — DATETIME

**Indexes:**
- `uk_qr_codes_store_id` (store_id) — one QR per store

**Foreign keys:**
- `fk_qr_codes_store_id` → stores(id) ON DELETE CASCADE

---

### 8. `media_files`

Upload tracking for all media (logos, covers, category images, product images).

**Fields:**
- `id` — INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
- `store_id` — INT UNSIGNED NOT NULL (FK → stores)
- `original_filename` — VARCHAR(255) NOT NULL
- `stored_filename` — VARCHAR(255) NOT NULL (sanitized)
- `file_path` — VARCHAR(500) NOT NULL
- `mime_type` — VARCHAR(100) NOT NULL
- `file_size` — INT UNSIGNED NOT NULL
- `width` — INT UNSIGNED NULL
- `height` — INT UNSIGNED NULL
- `alt_text` — VARCHAR(200) NULL
- `created_at` — DATETIME

**Indexes:**
- `idx_media_files_store_id` (store_id)

**Foreign keys:**
- `fk_media_files_store_id` → stores(id) ON DELETE CASCADE

---

### 9. `password_reset_tokens`

Password recovery tokens.

**Fields:**
- `id` — INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
- `user_id` — INT UNSIGNED NOT NULL (FK → users)
- `token_hash` — VARCHAR(255) NOT NULL (hashed, not plaintext)
- `expires_at` — DATETIME NOT NULL
- `used_at` — DATETIME NULL
- `created_at` — DATETIME

**Indexes:**
- `idx_password_reset_user_id` (user_id)

**Foreign keys:**
- `fk_password_reset_user_id` → users(id) ON DELETE CASCADE

---

### 10. `audit_logs`

Change tracking for security and compliance.

**Fields:**
- `id` — INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
- `user_id` — INT UNSIGNED NULL
- `store_id` — INT UNSIGNED NULL
- `action` — VARCHAR(100) NOT NULL (e.g., 'store.created', 'product.updated')
- `details` — TEXT NULL (JSON: before/after values)
- `ip_address` — VARCHAR(45) NULL
- `created_at` — DATETIME

**Indexes:**
- `idx_audit_logs_user_id` (user_id)
- `idx_audit_logs_store_id` (store_id)
- `idx_audit_logs_action` (action)

---

## Design Decisions

### Why `stores` combines menu settings

The `stores` table includes `show_prices`, `show_unavailable`, `selected_theme_id`, and `theme_settings`. This is intentional because:

1. **One menu per store** — The product spec (Section 1.1) describes a single public menu per restaurant, not multiple menus.
2. **Simplified UX** — Restaurant owners manage one menu, not a menu hierarchy.
3. **Reduced joins** — Theme settings are accessed on every public menu render.

If multi-menu support is needed later, a separate `menus` table can be added with a 1:N relationship to stores.

### Why no separate `store_members` table

The current schema uses `stores.user_id` for ownership. This is sufficient for the MVP where each store has one owner.

**Future enhancement:** If team collaboration is needed (managers, editors), add:
```sql
CREATE TABLE store_members (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  store_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  role ENUM('owner', 'manager', 'editor') NOT NULL DEFAULT 'editor',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uk_store_members (store_id, user_id)
);
```

### Why `ingredients` and `allergens` are JSON fields

- **Flexibility** — Different restaurants have different ingredient structures.
- **No N+1 queries** — Ingredients are read with the product, no separate join.
- **Simple updates** — Update product row, not multiple ingredient rows.

**Trade-off:** Cannot easily query "all products with gluten allergen" without JSON functions (MySQL 5.7+ supports `JSON_CONTAINS`).

### Why `product_images` is separate from `products.image_path`

- `products.image_path` — Primary display image (fast access, no join).
- `product_images` — Gallery support (multiple images, optional).

This allows themes to show a single image or a gallery without schema changes.

---

## Data Isolation Strategy

### Tenant isolation

Every store-owned record includes `store_id`. Authorization checks follow this pattern:

```php
// In controller
$store = $storeRepo->findByIdAndUserId($storeId, $currentUserId);

if (!$store) {
    // 403 Forbidden — store doesn't exist or user doesn't own it
    http_response_code(403);
    return;
}

// Now safe to query categories, products, etc. for this store
$categories = $categoryRepo->findByStoreId($storeId);
```

### Repository-level scoping

Repositories enforce `store_id` in all queries:

```php
// CategoryRepository.php
public function findByStoreId(int $storeId): array
{
    $stmt = $this->db->prepare(
        "SELECT * FROM categories WHERE store_id = :store_id ORDER BY sort_order ASC"
    );
    $stmt->execute([':store_id' => $storeId]);
    return $stmt->fetchAll();
}
```

### Database-level constraints

Foreign keys with `ON DELETE CASCADE` ensure orphaned records are cleaned up. However, application-level authorization is still required (don't rely on FK alone for security).

---

## Migration Strategy

The schema is provided as a single `schema.sql` file for initial installation.

**Future migrations:** Use versioned SQL files:
```
database/migrations/
├── 001_initial_schema.sql
├── 002_add_store_members.sql
├── 003_add_menu_tables.sql
└── ...
```

Each migration is idempotent (uses `IF NOT EXISTS` or checks before altering).

---

## Seed Data

The schema includes seed data for the `themes` table (13 themes).

**Development seeds:** A separate `seeds/dev_seeds.sql` file can populate test users, stores, categories, and products.

**Production:** Never use dev seeds in production. The installer creates a super_admin user and empty themes table.

---

**End of Schema Documentation**
