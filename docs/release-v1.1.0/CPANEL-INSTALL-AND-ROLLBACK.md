# راهنمای نصب، به‌روزرسانی و بازگشت (Rollback) در cPanel — نسخه v1.1.0

این بسته برای هاست اشتراکی **cPanel (PHP 8.4.x + MariaDB + Apache)** بدون نیاز به SSH، Node.js، Git یا اجرای Build روی سرور آماده شده است. تمام فایل‌های فرانت‌اند (`public/build/`) از قبل کامپایل شده‌اند.

---

## بخش الف: دو فایل خروجی ارائه‌شده

1. **فایل کامل (`digital-menu-saas-admin-dashboard-themes-v1.1.0.zip`):** مناسب نصب تازه یا جایگزینی کامل کدهای برنامه و قالب‌ها.
2. **فایل پچ کمینه (`digital-menu-saas-v1.1.0-patch.zip`):** مناسب سرورهایی که از قبل **نسخه v1.0.0** روی آن‌ها نصب است و فقط می‌خواهند تغییرات v1.1.0 (کنترلرها، سرویس‌ها، صفحات Vue کامپایل‌شده و تصاویر پیش‌نمایش ۱۶ قالب) را روی هاست بریزند.

---

## بخش ب: پیش‌نیازهای cPanel

- نسخه PHP در MultiPHP Manager برابر **8.3 یا 8.4** (پیشنهادی: **PHP 8.4.x**) با اکستنشن‌های `pdo_mysql`, `mbstring`, `json`, `fileinfo`, `gd`, `curl`, `openssl`.
- دیتابیس **MariaDB / MySQL** ایجادشده از بخش **MySQL® Databases**.
- تنظیم **DocumentRoot** دامنه اصلی (و زیردامنه‌های وایلدکارد `*.yourdomain.com`) به پوشه **`public/`** (نه ریشه پروژه!).

---

## بخش ج: مراحل نصب تازه (Full ZIP)

1. از فایل منیجر cPanel یک پوشه خارج از `public_html` بسازید (مثلاً `/home/USERNAME/saasmenu`) یا فایل را در مسیر پروژه آپلود و Extract کنید.
2. **تنظیم `.env`:** فایل `.env.example` را به `.env` کپی کرده و مقادیر واقعی را وارد کنید:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://yourdomain.com`
   - `PLATFORM_DOMAIN=yourdomain.com`
   - `DB_HOST=127.0.0.1`، `DB_DATABASE=...`، `DB_USERNAME=...`، `DB_PASSWORD=...`
   - `ZARINPAL_MERCHANT_ID=...` و `ZARINPAL_SANDBOX=false` (در محیط تولید)
3. **اتصال DocumentRoot:** دامنه را به مسیر `.../saasmenu/public` متصل کنید (یا محتویات `public/` را در `public_html` بگذارید و در `public_html/index.php` و `public_html/admin/index.php` مسیر `require_once` را به مسیر واقعی `bootstrap/app.php` اصلاح کنید).
4. **اجرای مایگریشن‌ها و Seed:**
   - فایل‌های `database/migrations/001..017` را به ترتیب در phpMyAdmin اجرا کنید **یا** از نصب‌کننده وب `public/cpanel-install.php` (در صورت باز بودن موقت) استفاده کنید و بلافاصله بعد از اتمام، فایل `storage/install.lock` ایجاد یا `cpanel-install.php` را حذف نمایید.
5. **سطح دسترسی پوشه‌ها:**
   - پوشه‌های `storage/logs`، `storage/cache`، `storage/app/public` و `public/uploads` سطح دسترسی `0755` داشته باشند (هرگز `0777` ندهید).

---

## بخش د: مراحل نصب پچ روی v1.0.0 (Patch ZIP)

1. **ابتدا بکاپ بگیرید:**
   - از پوشه‌های `app/`, `routes/`, `resources/views/`, `public/build/`, `public/themes-assets/` و دیتابیس MariaDB در cPanel بکاپ بگیرید.
2. فایل `digital-menu-saas-v1.1.0-patch.zip` را در پوشه `saas-platform` (محلی که `app/`, `bootstrap/`, `public/` قرار دارند) آپلود و Extract کنید (با گزینه Overwrite).
   - **توجه:** فایل پچ شامل پوشه داخلی `saas-platform/` است؛ اگر فایل منیجر داخل ریشه ریپو extract می‌کند همان‌جا باز کنید، و اگر مستقیماً داخل ریشه هاست آپلود می‌کنید محتویات داخل `saas-platform/` را روی مسیر معادل جایگزین کنید.
3. فایل `.env` و اطلاعات اتصال دیتابیس شما دست‌نخورده باقی می‌ماند.
4. اگر مرورگر کش قدیمی JS/CSS را نگه داشته بود، یک بار Ctrl+F5 بزنید (فایل‌های Vite با `manifest.json` نسخه جدید دارند).

---

## بخش هـ: چک‌لیست بررسی پس از استقرار (Smoke Test روی سرور)

1. باز کردن `https://yourdomain.com/` → نمایش صفحه فرود بدون خطای کنسول و با فونت وزیرمتن.
2. باز کردن `https://yourdomain.com/login` → ورود با حساب سوپرادمین و هدایت خودکار به `/admin`.
3. باز کردن `https://yourdomain.com/admin/themes` → مشاهده هر **۱۶ قالب** با تصویر پیش‌نمایش، دکمه **پیش‌نمایش زنده** (موبایل/دسکتاپ) و تغییر وضعیت فعال/غیرفعال.
4. باز کردن `https://yourdomain.com/admin/tenants` و `/admin/plans` و `/admin/payments` و `/admin/users` → تایید نمایش داده‌های واقعی دیتابیس (یا وضعیت خالی تمیز در صورت صفر بودن).
5. ورود با حساب یک رستوران (`/dashboard`) → ساخت دسته‌بندی، ساخت محصول با قیمت دقیق و آپلود تصویر، انتخاب یکی از ۱۶ قالب از `/themes` و باز کردن منوی عمومی.
6. بررسی لاگ سرور `storage/logs/error.log` → عدم وجود خطای PHP Fatal یا Warning.

---

## بخش و: روش بازگشت سریع (Rollback)

در صورت بروز هرگونه خطای غیرمنتظره روی هاست:
1. فایل‌های بکاپ گرفته‌شده در مرحله ۱ (پوشه‌های `app/`, `routes/`, `resources/views/`, `public/build/`, `public/admin/`) را دوباره روی هاست Extract / Restore کنید.
2. فایل `public/build/` را با نسخه قبلی جایگزین کنید تا `manifest.json` با کد قبلی هم‌تراز شود.
3. از آن‌جا که نسخه v1.1.0 هیچ تغییر مخرب در ساختار جدول‌های دیتابیس (Schema Breaking Change) ایجاد نکرده است، دیتابیس شما بدون نیاز به Downgrade باقی می‌ماند (در صورت نیاز می‌توانید Dump قبلی MariaDB را در phpMyAdmin ایمپورت کنید).
