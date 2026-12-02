-- Digital QR Menu SaaS — Database Schema
-- MySQL 5.7+ / InnoDB / utf8mb4
-- PHP 7.4 compatible (no JSON columns required, but supported)

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET COLLATION_CONNECTION = 'utf8mb4_unicode_ci';

-- ─────────────────────────────────────────────
-- 1. USERS (SaaS account holders)
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(255) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `role` ENUM('super_admin', 'store_owner', 'store_manager', 'menu_editor') NOT NULL DEFAULT 'store_owner',
  `email_verified_at` DATETIME NULL,
  `last_login_at` DATETIME NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- 2. STORES (restaurants, cafés, etc.)
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `stores` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `description` TEXT NULL,
  `logo_path` VARCHAR(255) NULL,
  `cover_image_path` VARCHAR(255) NULL,
  `phone` VARCHAR(30) NULL,
  `email` VARCHAR(255) NULL,
  `address` TEXT NULL,
  `social_media` TEXT NULL COMMENT 'JSON: {instagram, telegram, whatsapp}',
  `business_hours` TEXT NULL COMMENT 'JSON: [{day, open, close}]',
  `currency_code` VARCHAR(3) NOT NULL DEFAULT 'IRR',
  `currency_symbol` VARCHAR(10) NOT NULL DEFAULT 'تومان',
  `numeral_system` ENUM('persian', 'latin') NOT NULL DEFAULT 'persian',
  `locale` VARCHAR(10) NOT NULL DEFAULT 'fa-IR',
  `direction` ENUM('rtl', 'ltr') NOT NULL DEFAULT 'rtl',
  `is_published` TINYINT(1) NOT NULL DEFAULT 0,
  `show_prices` TINYINT(1) NOT NULL DEFAULT 1,
  `show_unavailable` TINYINT(1) NOT NULL DEFAULT 0,
  `selected_theme_id` VARCHAR(50) NULL,
  `theme_settings` TEXT NULL COMMENT 'JSON: per-theme customization',
  `qr_code_path` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_stores_slug` (`slug`),
  KEY `idx_stores_user_id` (`user_id`),
  KEY `idx_stores_published` (`is_published`),
  CONSTRAINT `fk_stores_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- 3. CATEGORIES
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `store_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `description` TEXT NULL,
  `image_path` VARCHAR(255) NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_categories_store_id` (`store_id`),
  KEY `idx_categories_sort_order` (`sort_order`),
  CONSTRAINT `fk_categories_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- 4. PRODUCTS
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `store_id` INT UNSIGNED NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `description` TEXT NULL,
  `price` INT UNSIGNED NOT NULL COMMENT 'Price in smallest currency unit (e.g., Rials, or Toman if symbol is Toman)',
  `compare_at_price` INT UNSIGNED NULL COMMENT 'Original price for discounts',
  `image_path` VARCHAR(255) NULL,
  `ingredients` TEXT NULL COMMENT 'JSON: ["ingredient1", "ingredient2"]',
  `allergens` TEXT NULL COMMENT 'JSON: ["gluten", "dairy"]',
  `is_available` TINYINT(1) NOT NULL DEFAULT 1,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_new` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_products_store_id` (`store_id`),
  KEY `idx_products_category_id` (`category_id`),
  KEY `idx_products_featured` (`is_featured`),
  KEY `idx_products_sort_order` (`sort_order`),
  CONSTRAINT `fk_products_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_products_category_id` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- 5. PRODUCT IMAGES (gallery support)
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `alt_text` VARCHAR(200) NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_product_images_product_id` (`product_id`),
  CONSTRAINT `fk_product_images_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- 6. THEMES (available theme registry)
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `themes` (
  `id` VARCHAR(50) PRIMARY KEY COMMENT 'theme-01-asian-card, etc.',
  `name` VARCHAR(120) NOT NULL,
  `description` TEXT NULL,
  `preview_image_path` VARCHAR(255) NULL,
  `version` VARCHAR(20) NOT NULL DEFAULT '1.0.0',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `settings_schema` TEXT NULL COMMENT 'JSON: available customization options',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- 7. QR CODES
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `qr_codes` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `store_id` INT UNSIGNED NOT NULL,
  `public_url` VARCHAR(500) NOT NULL,
  `qr_data` VARCHAR(500) NOT NULL COMMENT 'URL encoded in QR',
  `qr_image_path` VARCHAR(255) NULL,
  `qr_svg_path` VARCHAR(255) NULL,
  `format` ENUM('png', 'svg', 'both') NOT NULL DEFAULT 'png',
  `size` INT UNSIGNED NOT NULL DEFAULT 300 COMMENT 'QR code pixel size',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_qr_codes_store_id` (`store_id`),
  CONSTRAINT `fk_qr_codes_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- 8. MEDIA FILES
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `media_files` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `store_id` INT UNSIGNED NOT NULL,
  `original_filename` VARCHAR(255) NOT NULL,
  `stored_filename` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `mime_type` VARCHAR(100) NOT NULL,
  `file_size` INT UNSIGNED NOT NULL,
  `width` INT UNSIGNED NULL,
  `height` INT UNSIGNED NULL,
  `alt_text` VARCHAR(200) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_media_files_store_id` (`store_id`),
  CONSTRAINT `fk_media_files_store_id` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- 9. PASSWORD RESET TOKENS
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `token_hash` VARCHAR(255) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used_at` DATETIME NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_password_reset_user_id` (`user_id`),
  CONSTRAINT `fk_password_reset_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- 10. AUDIT LOGS
-- ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NULL,
  `store_id` INT UNSIGNED NULL,
  `action` VARCHAR(100) NOT NULL COMMENT 'store.created, product.updated, etc.',
  `details` TEXT NULL COMMENT 'JSON: before/after values',
  `ip_address` VARCHAR(45) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_audit_logs_user_id` (`user_id`),
  KEY `idx_audit_logs_store_id` (`store_id`),
  KEY `idx_audit_logs_action` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────
-- SEED: Available themes
-- ─────────────────────────────────────────────
INSERT INTO `themes` (`id`, `name`, `description`, `version`, `is_active`) VALUES
('template-01-asian-card', 'منوی کارتی آسیایی', 'منوی دیجیتال با کارت‌های تیره و عکس‌های دایره‌ای', '1.0.0', 1),
('template-02-bakery-poster', 'پوستر شیرینی‌فروشی', 'منوی پوستر با چیدمان متناوب عکس و متن', '1.0.0', 1),
('template-03-zigzag', 'منوی زیگزاگ', 'منوی پوستر با ستون مارپیچی مرکزی', '1.0.0', 1),
('template-04-coffee-warm', 'اپ کافه گرم', 'منوی کافه با رنگ‌های گرم و قهوه‌ای', '1.0.0', 1),
('template-05-dark-delivery', 'تحویل تاریک', 'منوی تاریک با گرید محصولات', '1.0.0', 1),
('template-06-neumorphic', 'نئومورفیک کرمی', 'منوی نرم با سایه‌های نئومورفیک', '1.0.0', 1),
('template-07-bands', 'نوارهای رنگی', 'منو با نوارهای رنگی تمام‌عرض', '1.0.0', 1),
('template-08-green-beverage', 'نوشیدنی سبز', 'منوی نوشیدنی با تب‌های عمودی', '1.0.0', 1),
('template-09-dark-editorial', 'تحریریه تاریک', 'منوی تحریریه با عکس‌های دایره‌ای و خطوط اتصال', '1.0.0', 1),
('template-10-korean-grid', 'گرید کره‌ای', 'منوی پوستر با گرید ۵ ستونه', '1.0.0', 1),
('template-11-luxury-editorial', 'لوکس تحریریه', 'منوی لوکس با تایپوگرافی اسکریپت', '1.0.0', 1),
('template-12-meal-grid', 'گرید وعده‌ها', 'منو با گرید ۳ ستونه وعده‌ها', '1.0.0', 1),
('template-13-wavy-split', 'اسپلیت موجی', 'منو با تقسیم موجی قهوه‌ای/کرم', '1.0.0', 1);
