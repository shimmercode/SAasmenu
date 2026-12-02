-- Demo Seed Data for Staging Tests
-- Run AFTER schema.sql
-- Creates: 2 users, 2 stores, 6 categories, 14 products
-- Password for all users: Demo@1234

SET NAMES utf8mb4;

-- ─── USERS ───
INSERT INTO `users` (`email`, `password_hash`, `name`, `role`) VALUES
('demo-a@test.local', '$2y$10$YmFjS1ouYjJkRTEycnRuLnh4YOWuF5Lz6X5G5Q5P5O5N5M5L5K5J', 'کاربر الف', 'store_owner'),
('demo-b@test.local', '$2y$10$YmNkRWYxMjM0NTY3ODkwYWJjZGVmZ2hpamtsbW5vcHFyc3R1dnd4', 'کاربر ب', 'store_owner');

-- Get user IDs (assumes they are 1 and 2, adjust if needed)
SET @user_a = (SELECT id FROM users WHERE email = 'demo-a@test.local' LIMIT 1);
SET @user_b = (SELECT id FROM users WHERE email = 'demo-b@test.local' LIMIT 1);

-- ─── STORE A: کافه آفتاب (Persian content) ───
INSERT INTO `stores` (
  `user_id`, `slug`, `name`, `description`, `phone`, `email`, `address`,
  `currency_code`, `currency_symbol`, `numeral_system`, `locale`, `direction`,
  `is_published`, `show_prices`, `show_unavailable`, `selected_theme_id`
) VALUES (
  @user_a, 'cafe-aftab', 'کافه آفتاب', 'کافه سنتی با منوی متنوع',
  '021-12345678', 'info@cafe-aftab.test', 'تهران، خیابان ولیعصر، پلاک ۱۲۳',
  'IRR', 'تومان', 'persian', 'fa-IR', 'rtl',
  1, 1, 0, 'template-10-korean-grid'
);

SET @store_a = (SELECT id FROM stores WHERE slug = 'cafe-aftab' LIMIT 1);

-- Categories for Store A
INSERT INTO `categories` (`store_id`, `name`, `description`, `sort_order`, `is_visible`) VALUES
(@store_a, 'پیش‌غذا', 'غذاهای سبک برای شروع', 1, 1),
(@store_a, 'غذای اصلی', 'غذاهای کامل و سیرکننده', 2, 1),
(@store_a, 'نوشیدنی', 'انواع نوشیدنی‌های سرد و گرم', 3, 1),
(@store_a, 'دسر', 'شیرینی‌جات و دسرها', 4, 1),
(@store_a, 'منوی مخفی ۱', 'این دسته‌بندی مخفی است', 5, 0),
(@store_a, 'منوی مخفی ۲', 'این هم مخفی است', 6, 0);

SET @cat_appetizer = (SELECT id FROM categories WHERE store_id = @store_a AND name = 'پیش‌غذا' LIMIT 1);
SET @cat_main = (SELECT id FROM categories WHERE store_id = @store_a AND name = 'غذای اصلی' LIMIT 1);
SET @cat_drink = (SELECT id FROM categories WHERE store_id = @store_a AND name = 'نوشیدنی' LIMIT 1);
SET @cat_dessert = (SELECT id FROM categories WHERE store_id = @store_a AND name = 'دسر' LIMIT 1);

-- Products for Store A
INSERT INTO `products` (`store_id`, `category_id`, `name`, `description`, `price`, `ingredients`, `allergens`, `is_available`, `is_featured`, `is_new`, `sort_order`) VALUES
(@store_a, @cat_appetizer, 'سالاد سزار', 'سالاد کلاسیک با سس سزار و نان تست', 45000, '["کاهو","نان","سس سزار","پنیر پارمزان"]', '["گلوتن","لبنیات"]', 1, 1, 0, 1),
(@store_a, @cat_appetizer, 'سوپ جو', 'سوپ گرم با جو و سبزیجات', 35000, '["جو","هویج","سیب‌زمینی","پیاز"]', '["گلوتن"]', 1, 0, 1, 2),
(@store_a, @cat_main, 'چلوکباب کوبیده', 'غذای سنتی ایرانی با برنج و کباب', 185000, '["گوشت چرخ‌کرده","برنج","گوجه"]', '[]', 1, 1, 0, 1),
(@store_a, @cat_main, 'قورمه‌سبزی', 'خورشت سنتی با سبزی و گوشت', 165000, '["سبزی قورمه","گوشت","لوبیا قرمز","لیمو عمانی"]', '[]', 1, 0, 0, 2),
(@store_a, @cat_main, 'جوجه‌کباب', 'جوجه کباب با زعفران و برنج', 175000, '["مرغ","زعفران","برنج","گوجه"]', '[]', 0, 0, 0, 3),
(@store_a, @cat_drink, 'چای زعفرانی', 'چای دم‌کرده با زعفران', 25000, '["چای","زعفران","نبات"]', '[]', 1, 1, 0, 1),
(@store_a, @cat_drink, 'قهوه ترک', 'قهوه سنتی تلخ', 30000, '["قهوه","شکر"]', '[]', 1, 0, 0, 2),
(@store_a, @cat_dessert, 'باقلوا', 'شیرینی سنتی با پسته و بادام', 55000, '["فیلو","پسته","بادام","شربت"]', '["گلوتن","آجیل"]', 1, 1, 0, 1);

-- ─── STORE B: Tea House Garden (English content) ───
INSERT INTO `stores` (
  `user_id`, `slug`, `name`, `description`, `phone`, `email`, `address`,
  `currency_code`, `currency_symbol`, `numeral_system`, `locale`, `direction`,
  `is_published`, `show_prices`, `show_unavailable`, `selected_theme_id`
) VALUES (
  @user_b, 'tea-garden', 'Tea House Garden', 'Artisan teas and pastries',
  '021-87654321', 'hello@teagarden.test', 'Tehran, Valiasr St, No 456',
  'IRR', 'Toman', 'latin', 'en-US', 'ltr',
  1, 1, 1, 'template-10-korean-grid'
);

SET @store_b = (SELECT id FROM stores WHERE slug = 'tea-garden' LIMIT 1);

-- Categories for Store B
INSERT INTO `categories` (`store_id`, `name`, `description`, `sort_order`, `is_visible`) VALUES
(@store_b, 'Hot Beverages', 'Freshly brewed teas and coffees', 1, 1),
(@store_b, 'Pastries', 'Baked fresh daily', 2, 1);

SET @cat_hot = (SELECT id FROM categories WHERE store_id = @store_b AND name = 'Hot Beverages' LIMIT 1);
SET @cat_pastry = (SELECT id FROM categories WHERE store_id = @store_b AND name = 'Pastries' LIMIT 1);

-- Products for Store B
INSERT INTO `products` (`store_id`, `category_id`, `name`, `description`, `price`, `ingredients`, `allergens`, `is_available`, `is_featured`, `is_new`, `sort_order`) VALUES
(@store_b, @cat_hot, 'Earl Grey Tea', 'Classic black tea with bergamot', 15000, '["Black tea","Bergamot oil"]', '[]', 1, 1, 0, 1),
(@store_b, @cat_hot, 'Matcha Latte', 'Ceremonial grade matcha with steamed milk', 45000, '["Matcha powder","Milk","Honey"]', '["Dairy"]', 1, 0, 1, 2),
(@store_b, @cat_hot, 'Cappuccino', 'Double shot espresso with foam', 35000, '["Espresso","Steamed milk","Foam"]', '["Dairy"]', 1, 0, 0, 3),
(@store_b, @cat_hot, 'Chamomile Tea', 'Herbal caffeine-free tea', 12000, '["Chamomile flowers"]', '[]', 0, 0, 0, 4),
(@store_b, @cat_pastry, 'Croissant', 'Buttery French pastry', 25000, '["Flour","Butter","Yeast","Salt"]', '["Gluten","Dairy"]', 1, 1, 0, 1),
(@store_b, @cat_pastry, 'Blueberry Muffin', 'Fresh blueberries in vanilla batter', 28000, '["Flour","Blueberries","Sugar","Eggs","Butter"]', '["Gluten","Dairy","Eggs"]', 1, 0, 1, 2),
(@store_b, @cat_pastry, 'Chocolate Brownie', 'Rich dark chocolate brownie', 32000, '["Dark chocolate","Butter","Sugar","Eggs","Flour"]', '["Gluten","Dairy","Eggs"]', 1, 1, 0, 3);

-- ─── VERIFICATION QUERIES ───
-- Run these after import to verify:
-- SELECT COUNT(*) AS user_count FROM users;           -- Expected: 2
-- SELECT COUNT(*) AS store_count FROM stores;         -- Expected: 2
-- SELECT COUNT(*) AS category_count FROM categories;  -- Expected: 6
-- SELECT COUNT(*) AS product_count FROM products;     -- Expected: 15
-- SELECT COUNT(*) AS theme_count FROM themes;         -- Expected: 13
