# دستور نصب، ارتقا (Patch) و Rollback در cPanel — نسخه v1.2.0

**پیش‌نیاز هاست:** cPanel با **PHP 8.3 یا 8.4 (پیشنهادی 8.4.x)**، **MariaDB / MySQL** و **Apache (`mod_rewrite`)** — بدون نیاز به SSH، Node.js یا Git روی سرور.

---

## ۱. کدام فایل را دانلود کنم؟

- **نصب تازه یا جایگزینی کامل:** `dist/digital-menu-saas-public-v1.2.0.zip` (شامل کل کدهای سرور، ۱۶ قالب، تصاویر پیش‌نمایش و فایل‌های کامپایل‌شده `public/build/`).
- **ارتقای سریع از v1.0.0 یا v1.1.0 به v1.2.0:** `dist/digital-menu-saas-v1.2.0-patch.zip` (شامل فقط فایل‌های تغییرکرده PHP، ویو و `public/build/`).

---

## ۲. نصب تازه با ZIP کامل

1. فایل `digital-menu-saas-public-v1.2.0.zip` را در یک پوشه خصوصی خارج از `public_html` (مثلاً `/home/USERNAME/saasmenu`) Extract کنید.
2. فایل `.env.example` را به `.env` تغییر نام دهید و تنظیمات دیتابیس (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`)، `APP_URL`, `PLATFORM_DOMAIN` و `APP_ENV=production` را وارد کنید.
3. از بخش **Domains** در cPanel، مسیر DocumentRoot دامنه اصلی و زیردامنه وایلدکارد `*.yourdomain.com` را دقیقاً به پوشه `.../saasmenu/public` متصل کنید.
4. فایل‌های `database/migrations/001` تا `017` را به ترتیب در phpMyAdmin ایمپورت کنید (از جمله `007` و `016` تا هر ۱۶ قالب در جدول `themes` ثبت شوند).
5. سطح دسترسی پوشه‌های `storage/logs`, `storage/cache`, `storage/app/public` و `public/uploads` را روی `0755` قرار دهید.

---

## ۳. ارتقا با Patch مستقل (`v1.2.0-patch.zip`)

1. **قبل از هر تغییر بکاپ بگیرید:** از پوشه‌های `app/`, `routes/`, `resources/views/`, `public/build/` و دیتابیس MariaDB بکاپ بگیرید.
2. فایل پچ را در ریشه پروژه Extract کنید (محتویات پوشه `saas-platform/` داخل پچ روی `app/`, `routes/`, `resources/views/`, `public/build/` با Overwrite جایگزین شود).
3. نیازی به تغییر `.env` یا اجرای مجدد Migrationها نیست (مگر این‌که مایگریشن `016_register_expanded_themes.sql` قبلاً اجرا نشده باشد).

---

## ۴. فهرست تست‌هایی که پس از آپلود باید روی هاست واقعی تأیید شوند

1. باز کردن `https://yourdomain.com/` بدون ورود → نمایش لندینگ عمومی با فونت Yekan Bakh و موکاپ زنده موبایل.
2. باز کردن `https://yourdomain.com/themes` بدون ورود → نمایش هر ۱۶ قالب با تصویر پیش‌نمایش و فیلترها.
3. باز کردن `https://yourdomain.com/demo/theme-01` و `/demo/theme-14` بدون ورود → لود صحیح iframe دمو از `/demo/{slug}/render` با داده نمونه.
4. کلیک روی «استفاده از این قالب» → هدایت به `/register?theme=...` → تکمیل `/onboarding` → ثبت در MariaDB و مشاهده تغییر ظاهر منو در زیردامنه واقعی (`https://teststore.yourdomain.com`).
5. ورود به `/admin/themes` با حساب `super-admin` → غیرفعال‌کردن موقت یک قالب، بررسی حذف آن از `/themes` و باقی‌ماندن منوی مستاجر فعلی، سپس فعال‌سازی مجدد.
6. بررسی لاگ `storage/logs/error.log` و عدم وجود خطای PHP یا خطای `404` در Network مرورگر.

---

## ۵. روش بازگشت (Rollback)

در صورت بروز هرگونه خطا روی هاست:
1. فایل‌های بکاپ `app/`, `routes/`, `resources/views/` و `public/build/` را روی هاست بازگردانی (Restore) کنید.
2. از آن‌جا که v1.2.0 هیچ تغییری در ساختار جدول‌های دیتابیس (Schema) نداده است، دیتابیس بدون نیاز به تغییرات بازگشت همچنان سازگار باقی می‌ماند.
