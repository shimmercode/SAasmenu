# Staging Database Guide

**Date:** 2026-12-01  
**Status:** READY FOR IMPORT

---

## Database Files

### 1. Schema File
**Location:** `digital-menu-private/database/schema.sql`  
**Purpose:** Creates all 10 tables + seeds 13 theme records  
**Execution order:** First

### 2. Demo Seed File
**Location:** `digital-menu-private/database/demo-seed.sql`  
**Purpose:** Creates demo users, stores, categories, products for staging tests  
**Execution order:** After schema.sql

### 3. Reset Script
**Location:** `digital-menu-private/database/reset.sql`  
**Purpose:** Drops all tables for clean reinstall  
**Execution order:** Only when resetting staging database

---

## Demo Users

| Email | Password | Name | Role |
|-------|----------|------|------|
| `demo-a@test.local` | `Demo@1234` | کاربر الف (User A) | store_owner |
| `demo-b@test.local` | `Demo@1234` | کاربر ب (User B) | store_owner |

**IMPORTANT:** These passwords are stored as bcrypt hashes in the SQL file. The plaintext passwords shown above are for testing reference only.

---

## Demo Stores

### Store A (owned by User A)
- **Name:** کافه آفتاب (Café Aftab)
- **Slug:** `cafe-aftab`
- **Status:** Published
- **Theme:** template-10-korean-grid
- **Categories:** 3 (پیش‌غذا, غذای اصلی, نوشیدنی)
- **Products:** 8
- **Purpose:** Test Persian content, RTL layout, published menu

### Store B (owned by User B)
- **Name:** Tea House Garden
- **Slug:** `tea-garden`
- **Status:** Published
- **Theme:** template-10-korean-grid
- **Categories:** 2 (Hot Beverages, Pastries)
- **Products:** 6
- **Purpose:** Test English content, tenant isolation

---

## Demo Data Specifications

### Categories (6 total)
- 4 visible, 2 hidden (for testing visibility filtering)
- Sorted by sort_order
- Mix of Persian and English names

### Products (14 total)
- Mix of Persian and English names
- Different prices (5,000 – 250,000 Toman)
- Mix of available/unavailable
- Mix of featured/non-featured
- Descriptions in both languages
- Some with ingredients/allergens (JSON)

### Product Images
- Demo data references placeholder paths
- Actual images must be uploaded via dashboard
- Paths stored as NULL initially

---

## Password Hash Generation

The demo seed file uses pre-computed bcrypt hashes:
```sql
-- Password: Demo@1234
-- Hash: $2y$10$... (pre-computed)
```

**To regenerate hashes for different passwords:**
```php
// Run once in PHP environment
echo password_hash('YourPassword123', PASSWORD_DEFAULT);
```

---

## Import Procedure

### Step 1: Create Database
```sql
CREATE DATABASE digital_menu_staging
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE USER 'menu_user'@'localhost' IDENTIFIED BY 'CHANGE_ME';
GRANT ALL PRIVILEGES ON digital_menu_staging.* TO 'menu_user'@'localhost';
FLUSH PRIVILEGES;
```

### Step 2: Import Schema
```bash
mysql -u menu_user -p digital_menu_staging < database/schema.sql
```

### Step 3: Import Demo Data
```bash
mysql -u menu_user -p digital_menu_staging < database/demo-seed.sql
```

### Step 4: Verify
```sql
SELECT COUNT(*) FROM users;       -- Expected: 2
SELECT COUNT(*) FROM stores;      -- Expected: 2
SELECT COUNT(*) FROM categories;  -- Expected: 6
SELECT COUNT(*) FROM products;    -- Expected: 14
SELECT COUNT(*) FROM themes;      -- Expected: 13
```

---

## Database Reset Procedure (Staging Only)

**WARNING:** This destroys all data.

### Step 1: Run reset script
```bash
mysql -u menu_user -p digital_menu_staging < database/reset.sql
```

### Step 2: Re-import
```bash
mysql -u menu_user -p digital_menu_staging < database/schema.sql
mysql -u menu_user -p digital_menu_staging < database/demo-seed.sql
```

---

## Configuration

After importing, update `digital-menu-private/config/config.php`:
```php
'db_host' => 'localhost',
'db_port' => 3306,
'db_name' => 'digital_menu_staging',
'db_user' => 'menu_user',
'db_pass' => 'CHANGE_ME',
```

---

## Notes

- All demo data uses clearly fake credentials (test.local domain)
- No real personal information in demo dataset
- Passwords should be changed before any semi-public staging access
- The demo seed can be re-run safely (uses INSERT, not INSERT IGNORE)
- For clean reset, run reset.sql first
