# گزارش ممیزی جامع معماری و باگ‌زدایی — Digital Menu SaaS v1.1.0

**تاریخ:** ۱۴۰۵/۰۹/۱۳ (2026-12-03)  
**نسخه:** v1.1.0 (`arena/e8817c78-saasmenu`)  
**محیط هدف:** cPanel Shared Hosting (PHP 8.4.x + MariaDB + Apache — بدون SSH / Node.js / Git روی سرور)

---

## ۱. خلاصه ریشه‌یابی مشکلات (Root-Cause Analysis)

| مشکل | علت ریشه‌ای (Root Cause) | راه‌حل اعمال‌شده در v1.1.0 |
|---|---|---|
| **صفحه سفید در `/admin/themes` و صفحات SPA** | `resources/js/admin/pages/{Themes,Plans,Subscriptions,Payments,Users}.vue` فاقد پیاده‌سازی یا دارای کامپوننت ناقص بودند؛ همچنین در `vite.config.ts` تنظیم `publicDir` پیش‌فرض باعث کپی شدن فایل‌های PHP داخل `public/build/` و تداخل مسیر می‌شد. | بازنویسی کامل ۷ صفحه پنل سوپرادمین + `AdminApp.vue` + `router.ts` با فونت بومی `Vazirmatn` و تنظیم `publicDir: false`, `base: '/build/'`, `manifest: true` در `vite.config.ts`. |
| **عدم بارگذاری فونت و CSS چانک‌های مشترک Vite** | تابع `render_vite_html()` تنها آرایه `css` مستقیم ورودی اصلی را از `manifest.json` می‌خواند و فایل CSS موجود در `imports` (`preload-helper-*.css` حاوی `@font-face` وزیرمتن) تزریق نمی‌شد. | ارتقای `render_vite_html()` در `app/Support/helpers.php` برای پیمایش بازگشتی `imports` و تزریق کامل و یکتای تگ‌های `<link rel="stylesheet">`. |
| **گالری قالب خالی یا قطع‌شده از ۱۶ قالب واقعی** | جدول `themes` فقط چند رکورد اولیه داشت و هیچ سرویس کشف خودکار قالب‌های دیسک (`resources/themes/theme-01..16`) و پیش‌نمایش ایزوله وجود نداشت. | ایجاد `app/Services/ThemeCatalogService.php` با کشف خودکار همه ۱۶ قالب واقعی دیسک، ادغام با `themes` و `store_themes`، کپی تصاویر پیش‌نمایش `theme-01.jpg..13.jpg` در `public/themes-assets/previews/` و اتصال هروهای `14..16`. |
| **پیش‌نمایش قالب در ادمین و پنل رستوران** | پیش‌نمایش قالب یا رندر نمی‌شد یا به فایل‌های محافظت‌شده متکی بود؛ دو قالب `theme-04` و `theme-10` مستقیماً `__MENU_DATA__` نداشتند اما از طریق `products.js` پل می‌زدند. | افزودن `ThemeRenderer::renderPreview(slug, ?Tenant)` با داده‌های واقعی مستاجر یا منوی نمونه فارسی + روت‌های `GET /api/admin/themes/{slug}/preview` و `GET /api/themes/{slug}/preview` بدون کوچک‌ترین تغییر در ۱۳ قالب محافظت‌شده. |
| **خطای داشبورد مستاجر و ناهماهنگی فرانت‌اند با API** | `resources/js/app/pages/Dashboard.vue` به مسیر `/api/admin/dashboard` درخواست می‌زد و برای کاربران عادی با ۴۰۳ مواجه می‌شد؛ صفحات `Products`, `Categories`, `Themes`, `Domains`, `QrCodes`, `Media`, `Subscription` کلیدهای ناهمخوان می‌خواندند (`image` به جای `image_path`، `data` به جای `data.categories` و غیره). | افزودن `TenantController::dashboard()`, `themes()`, `previewTheme()`, `plans()` و بازنویسی کامل ۱۲ صفحه/کامپوننت پنل رستوران (`resources/js/app/*`) دقیقاً مطابق قرارداد JSON کنترلرها. |
| **دسترسی غیرادمین به `/admin/*` در مرورگر** | `public/admin/index.php` و روت‌های `/admin/*` بدون چک سطح دسترسی `super-admin` پوسته را رندر می‌کردند. | افزودن `AuthService::check()` و `AuthService::isSuperAdmin()` در `public/admin/index.php` و `routes/api.php` (ریدایرکت به `/login` در حالت لاگین‌نبوده، و پاسخ `403` برای غیر سوپرادمین). |

---

## ۲. ماتریس تطابق Frontend ↔ Backend ↔ Database

| مسیر UI (Vue Route) | اندپوینت API مرتبط | کنترلر / سرویس PHP | جداول دیتابیس | وضعیت |
|---|---|---|---|---|
| `/` و `/login`, `/register` | `POST /api/auth/login`, `POST /api/auth/register`, `GET /api/auth/me` | `AuthController`, `OnboardingController` | `users` | تکمیل و تست‌شده |
| `/dashboard` | `GET /api/dashboard` | `TenantController::dashboard()` | `tenants`, `restaurants`, `categories`, `products`, `store_themes`, `themes`, `subscriptions`, `plans`, `media_files`, `qr_codes` | تکمیل و تست‌شده |
| `/categories` | `GET/POST /api/categories`, `PUT/DELETE /api/categories/{id}` | `CategoryController` | `categories` | تکمیل و تست‌شده |
| `/products` | `GET/POST /api/products`, `PUT/DELETE /api/products/{id}`, `POST /api/media/upload` | `ProductController`, `MediaController` | `products`, `categories`, `media_files` | تکمیل و تست‌شده (قیمت دقیق اعشاری) |
| `/themes` | `GET /api/themes`, `GET /api/themes/{slug}/preview`, `POST /api/onboarding/theme` | `TenantController`, `ThemeCatalogService`, `ThemeRenderer`, `OnboardingController` | `themes`, `store_themes` | تکمیل و تست‌شده (۱۶ قالب) |
| `/restaurant` | `GET/PUT /api/restaurant`, `POST /api/onboarding/subdomain`, `POST /api/onboarding/publish` | `RestaurantController`, `OnboardingController` | `restaurants`, `tenants`, `domains`, `qr_codes` | تکمیل و تست‌شده |
| `/domains` | `GET/POST /api/domains`, `POST /api/domains/{id}/verify` | `DomainController` | `domains`, `tenants` | تکمیل و تست‌شده |
| `/qr` | `GET /api/qr`, `POST /api/qr/generate`, `GET /api/qr/{id}/download` | `QrController`, `QrCodeService` | `qr_codes` | تکمیل و تست‌شده |
| `/media` | `GET /api/media`, `POST /api/media/upload`, `DELETE /api/media/{id}` | `MediaController`, `MediaService` | `media_files` | تکمیل و تست‌شده |
| `/subscription` | `GET /api/plans`, `GET /api/subscription`, `POST /api/onboarding/plan` | `TenantController::plans()`, `SubscriptionController`, `OnboardingController` | `plans`, `subscriptions` | تکمیل و تست‌شده |
| `/admin`, `/admin/dashboard` | `GET /api/admin/dashboard`, `GET /api/admin/stats` | `AdminController` | همه جداول کلیدی پلتفرم | تکمیل و تست‌شده (RBAC) |
| `/admin/themes` | `GET /api/admin/themes`, `POST /api/admin/themes/{idOrSlug}/toggle`, `GET /api/admin/themes/{slug}/preview` | `AdminController`, `ThemeCatalogService`, `ThemeRenderer` | `themes`, `store_themes` | تکمیل و تست‌شده |
| `/admin/tenants`, `/admin/tenants/{id}` | `GET /api/admin/tenants`, `GET /api/admin/tenants/{id}`, `POST /api/admin/tenants/{id}/{suspend,activate}` | `AdminController` | `tenants`, `restaurants`, `subscriptions`, `users`, `domains` | تکمیل و تست‌شده |
| `/admin/plans` | `GET/POST /api/admin/plans`, `PUT /api/admin/plans/{id}` | `AdminController` | `plans` | تکمیل و تست‌شده |
| `/admin/subscriptions` | `GET /api/admin/subscriptions`, `POST /api/admin/subscriptions/{id}/status` | `AdminController`, `SubscriptionService` | `subscriptions`, `plans`, `tenants` | تکمیل و تست‌شده |
| `/admin/payments` | `GET /api/admin/payments` | `AdminController` | `payments`, `tenants`, `subscriptions` | تکمیل و تست‌شده (بدون افشای فیلدهای حساس) |
| `/admin/users` | `GET /api/admin/users`, `POST /api/admin/users/{id}/toggle` | `AdminController` | `users`, `tenants` | تکمیل و تست‌شده (بدون افشای password/token) |

---

## ۳. وضعیت امنیت و یکپارچگی قالب‌های محافظت‌شده

- **محافظت از ۱۳ قالب قفل‌شده:** اسکریپت `scripts/verify-protected-themes.mjs` تایید کرد هر ۱۳ قالب با مانيفست `2c7ceffb03ff6b4fb09eac6daa6965ffccd7ef9cb3e59cdd091d0920edf74b51` مطابقت ۱۰۰٪ دارند.
- **حذف افشای اطلاعات حساس:** خروجی `/api/admin/users` هیچ‌گاه `password` یا `remember_token` برنمی‌گرداند و `/api/admin/payments` فیلد حساس `metadata` را ارسال نمی‌کند.
- **جدا‌سازی کامل مستاجران (Multi-Tenant Isolation):** تمامی عملیات دسته‌بندی، محصول، رسانه، QR و دامنه به `tenant_id` نشست احرازشده محدود هستند و تست‌های IDOR بین مستاجر A و مستاجر B با موفقیت pass شدند.
