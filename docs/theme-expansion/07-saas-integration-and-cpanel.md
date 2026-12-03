# یکپارچه‌سازی پلتفرم SaaS و آمادگی استقرار cPanel

این سند یکپارچه‌سازی کامل هر ۱۶ قالب در بخش Laravel-style PHP SaaS (`saas-platform/`)، مسیرهای asset، مهاجرت‌های پایگاه‌داده و سازگاری با میزبانی اشتراکی cPanel را ثبت می‌کند.

---

## ۱. همگام‌سازی خودکار (`scripts/sync-themes.mjs`)

اسکریپت `scripts/sync-themes.mjs` به‌روزرسانی شد تا تمام منابع را به صورت یکپارچه از `theme-preview/` به `saas-platform/` منتقل و بازنویسی کند:
- **`theme-01.html` .. `theme-16.html`** ➔ `saas-platform/resources/themes/theme-{01..16}/index.html`
- بازنویسی خودکار مسیرهای نسبی `fonts/`, `styles/`, `images/`, و `data/products.js` به پیشوند یکسان **`/themes-assets/...`**
- کپی کامل `theme-preview/fonts/`, `theme-preview/styles/`, `theme-preview/images/` (شامل ۱۱۱ فایل `.webp` بهینه), و `theme-preview/data/products.js` به `saas-platform/public/themes-assets/`

---

## ۲. ثبت در پایگاه‌داده (`saas-platform/database/migrations/`)

1. **`007_create_themes_table.sql`**: فهرست اولیه قالب‌ها به **۱۶ ردیف کامل (`theme-01` تا `theme-16`)** به‌روزرسانی شد (همراه با به‌روزرسانی نسخه و توصیف `theme-11` و `theme-13` و افزودن `theme-14` خانه ایرانی، `theme-15` ایوان فیروزه‌ای، و `theme-16` سفره‌خانه اصیل).
2. **`009_register_persian_themes.sql`**: مهاجرت idempotent با `INSERT ... ON DUPLICATE KEY UPDATE` برای نصب‌های موجود که قبلاً migration `007` را اجرا کرده‌اند، افزوده شد.

---

## ۳. رندرر PHP و قرارداد داده (`ThemeRenderer.php`)

- فایل `saas-platform/app/Services/ThemeRenderer.php` مسیر قالب را بر اساس `theme->slug` به شکل امن (`basename` + regex `[a-zA-Z0-9_-]+`) از `/resources/themes/{slug}/index.html` بارگذاری می‌کند و داده زنده رستوران، دسته‌ها، محصولات و تنظیمات را به صورت JSON ایمن (`JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | ...`) داخل `window.__MENU_DATA__` تزریق می‌نماید.
- تمامی ۱۶ قالب در هر دو محیط (پیش‌نمایش مستقل در `theme-preview/` و رندر SaaS زیر `saas-platform/`) قرارداد یکسان `window.__MENU_DATA__` را پشتیبانی می‌کنند و دارای توابع escaping (`esc()`), هندل کردن `image: null`, وضعیت `ناموجود`, و دسته‌بندی خالی هستند.

---

## ۴. سازگاری کامل با هاست اشتراکی cPanel

- **صفر وابستگی Node.js در محیط اجرا (Production)**: پروژه PHP است و هیچ فرآیند Node/SSR در زمان اجرا روی سرور تولید نیاز ندارد. (`scripts/sync-themes.mjs` صرفاً یک ابزار ساخت/همگام‌سازی پیش از استقرار است.)
- **صفر وابستگی CDN خارجی**: تمام فونت‌ها، استایل‌ها (`menu-tokens.css` و `fonts.css`) و ۱۱۱ تصویر WebP به‌صورت لوکال در `public/themes-assets/` میزبانی می‌شوند.
- **حفظ کامل مسیرها و گالری پیش‌نمایش**: `theme-preview/index.html` و `theme-preview/gallery.html` نیز برای نمایش و فیلتر هر ۱۶ قالب (شامل فیلتر «سنتی ایرانی») به‌روز شده‌اند.
