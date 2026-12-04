# گزارش کنترل کیفیت و تست‌های خودکار — Digital Menu SaaS v1.1.0

**تاریخ اجرا:** 2026-12-03  
**قانون صداقت گزارش:** تنها تست‌هایی که واقعاً اجرا و پاس شده‌اند با وضعیت `PASS` ثبت شده‌اند؛ مواردی که به زیرساخت سرور زنده cPanel (MariaDB / Apache / مرورگر واقعی کاربر روی دامنه نهایی) وابسته‌اند صراحتاً با وضعیت `BLOCKED` یا `NOT TESTED` ثبت شده‌اند.

---

## ۱. خلاصه نتایج تست‌های اجراشده

| دسته تست | ابزار / محیط | نتیجه | جزئیات عددی | وضعیت |
|---|---|---|---|---|
| **Vite Production Build** | Node 22 + Vite 5.4.21 | ۱۴۸۷ ماژول تبدیل و بسته‌بندی در `public/build/` بدون خطا (`manifest.json` + فونت `Vazirmatn` + CSS/JS) | ۱۰۰٪ موفق | **PASS** |
| **PHP 8.3 Syntax Lint** | `@php-wasm/node` PHP 8.3.33 (`token_get_all(..., TOKEN_PARSE)`) | ۶۲ فایل PHP بررسی شد | ۶۲ / ۶۲ | **PASS** |
| **PHP 8.4 Syntax Lint** | `@php-wasm/node` PHP 8.4.25 (`token_get_all(..., TOKEN_PARSE)`) | ۶۲ فایل PHP بررسی شد (سازگار با PHP 8.4.x هاست cPanel) | ۶۲ / ۶۲ | **PASS** |
| **مجموعه تست جامع PHP 8.3** | `saas-platform/tests/run_audit_suite.php` (PHP 8.3.33 + SQLite PDO) | Router, Auth, RBAC, Onboarding, Multi-Tenant IDOR, Payment Replay, ThemeCatalog (16 قالب), ThemeRenderer, Unrounded Price, Vite Manifest | ۲۴۲ / ۲۴۲ پاس (`0` خطا) | **PASS** |
| **مجموعه تست جامع PHP 8.4** | `saas-platform/tests/run_audit_suite.php` (PHP 8.4.25 + SQLite PDO) | اجرای کامل تمام ۲۴۲ assertion روی PHP 8.4.25 | ۲۴۲ / ۲۴۲ پاس (`0` خطا) | **PASS** |
| **یکپارچگی قالب‌های محافظت‌شده** | `node scripts/verify-protected-themes.mjs` | بررسی SHA-256 هر ۱۳ قالب قفل‌شده و انطباق با انکر | ۱۳ / ۱۳ (`CLEAN_IN_GIT`) | **PASS** |
| **تست بسته‌بندی ZIP و اسکن مسیرهای Sandbox** | `unzip -t` + اسکنر خودکار اسکریپت‌های build | بررسی نبود `.env`، `node_modules`، `.git` و هرگونه مسیر لوکال یا دامنه موقت سندباکس | ۰ خطای ZIP / ۰ نشت | **PASS** |
| **TypeScript `vue-tsc --noEmit`** | `vue-tsc@1.8` + `typescript@5.3+` در `node_modules` | خطای ناسازگاری نسخه `vue-tsc@1.8` با نسخه TypeScript نصب‌شده (`Search string not found`) | خطای ابزار CLI | **FAIL (Tooling mismatch; Vite build PASS)** |
| **اتصال زنده به MariaDB در cPanel** | نیازمند سرور MariaDB واقعی cPanel | در سندباکس، دیتابیس MariaDB زنده وجود ندارد (تست‌ها با SQLite PDO منطبق با مایگریشن‌ها انجام شد) | نیازمند اجرا روی cPanel | **BLOCKED** |
| **Apache `.htaccess` + TLS + Subdomain Wildcard زنده** | نیازمند Apache + DNS واقعی cPanel | قوانین `mod_rewrite` و هدر `Authorization` بازبینی شده‌اند اما روی Apache زنده تست نشده‌اند | نیازمند اجرا روی cPanel | **BLOCKED** |
| **رندر مرورگر Headless E2E (Playwright) روی نسخه v1.1.0** | مرورگر واقعی | بعد از بازسازی Vite در v1.1.0، تست کلیک مرورگر اجرا نشده است | اجرا نشده | **NOT TESTED** |

---

## ۲. پوشش دقیق ۲۴۲ Assertion در `run_audit_suite.php`

1. **مسیریابی و HTTP (`TEST GROUP 1`):** Health Check، پاسخ `405` با هدر `Allow`، پاسخ `404`، خطای `400` برای JSON خراب، پارس فرم `PUT x-www-form-urlencoded`.
2. **امنیت احراز هویت و RBAC (`TEST GROUP 2`):** مسدودسازی دسترسی بی‌احراز هویت (`401`)، جلوگیری از Mass-Assignment نقش `super-admin` در ثبت‌نام، جلوگیری از دسترسی ادمین مستاجر (`role=admin`) به روت‌های سوپرادمین (`403`)، مسدودسازی `Origin` متقلبانه CSRF (`403`)، انقضای نشست و رد کاربر غیرفعال در میانه نشست.
3. **فرایند Onboarding و منوی عمومی (`TEST GROUP 3`):** انتخاب پلن و استفاده مجدد از مستاجر pending، مسدودسازی پلن پولی بدون پرداخت (`402`)، Upsert تکراری رستوران و قالب بدون خطای Unique Constraint، ایجاد دسته و محصول، انتشار منو و ساخت QR، رندر منوی عمومی View-Only با ساب‌دامین (شامل حذف پورت از Host) و دامنه اختصاصی تاییدشده، دانلود امن QR با `image/png`.
4. **جداسازی چندمستاجری (`TEST GROUP 4`):** مستاجر B به هیچ‌یک از دسته‌ها، محصولات، QR و دامنه‌های مستاجر A (نمایش/ویرایش/حذف/تایید) دسترسی ندارد (`400`/`404`).
5. **امنیت پرداخت زرین‌پال و تکرار Callback (`TEST GROUP 5`):** نادیده‌گرفتن مبلغ دست‌کاری‌شده Query String و اعمال مبلغ واقعی دیتابیس، Idempotency در Replay، مسدودسازی SandboxGateway در محیط `production` بدون Merchant ID (`503`).
6. **پنل سوپرادمین (`TEST GROUP 6`):** داشبورد، لیست/جزئیات/تعلیق/فعال‌سازی مستاجر، مسدودشدن منوی مستاجر معلق (`403`)، CRUD پلن‌ها، مدیریت قالب‌ها، آمار پرداخت و درآمد واقعی.
7. **سخت‌سازی امنیتی (`TEST GROUP 7`):** جلوگیری از SQLi در `Model::where` و `orderBy`، تشخیص MIME واقعی فایل آپلودشده و رد PHP جعلی با پسوند `.png`، خنثی‌سازی XSS در `ThemeRenderer::renderError`، تست انقضای اشتراک و تعلیق خودکار.
8. **امکانات v1.1.0 (`TEST GROUP 8`):** کشف هر ۱۶ قالب از دیسک + تصویر پیش‌نمایش + سازگاری `ThemeRenderer`، تغییر وضعیت قالب با ID و Slug، رندر پیش‌نمایش ایزوله همه ۱۶ قالب، داده‌های `/api/admin/{dashboard,subscriptions,users,payments}` بدون افشای `password`/`remember_token`/`metadata`، داشبورد مستاجر `/api/dashboard`، انتخاب قالب با `slug`، دقت قیمت اعشاری بدون گردکردن (`145250.5`)، و تزریق CSS فونت وزیرمتن از مانیفست Vite در همه صفحات SPA و Admin.
