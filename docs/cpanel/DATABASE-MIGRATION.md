# راهنمای دیتابیس، Migration، Baseline و Ledger (DATABASE-MIGRATION)

## ۱. ساختار کلی ۱۷ Migration

بسته شامل ۱۷ فایل SQL استاندارد در پوشهٔ `database/migrations/` است (`001` تا `017`):
- `001` تا `015`: ساخت ۱۵ جدول اصلی با موتور `InnoDB`، کداست `utf8mb4_unicode_ci`، کلیدهای خارجی (`ON DELETE CASCADE / RESTRICT / SET NULL`)، بذر اولیه `platform` tenant (بدون وابستگی به `id = 1`)، `super-admin` و ۳ پلن اشتراک.
- `016`: ثبت ۱۶ قالب و ارتقای متادیتای `theme-05`، `theme-07` و `theme-12` به نسخه `3.0.0`.
- `017`: افزودن ستون `nutrition_info` به جدول `products` با روش سازگار با هر دو موتور MySQL 8.0 و MariaDB.

> **یادآوری:** هیچ‌یک از ۱۷ فایل Migration فعلی شامل Trigger یا Stored Procedure نیستند.

---

## ۲. روش‌های امن اجرای Migration روی cPanel

### روش اول: از طریق Terminal در cPanel (یا Cron Job یک‌باره)
```bash
cd /home/YOUR_CPANEL_USER/saasmenu

# ۱. بررسی وضعیت فعلی (بدون تغییر دیتابیس)
php scripts/migrate.php --status

# ۲. شبیه‌سازی پیش‌اجرا (Dry-Run)
php scripts/migrate.php --dry-run

# ۳. اجرای واقعی Migrationها
php scripts/migrate.php
```
- اگر cPanel دسترسی Terminal را بسته بود، می‌توانید در **cPanel -> Cron Jobs** یک کار موقت با دستور `php /home/YOUR_CPANEL_USER/saasmenu/scripts/migrate.php >> /home/YOUR_CPANEL_USER/saasmenu/storage/logs/migrate.log 2>&1` ثبت کرده، پس از یک دقیقه خروجی لاگ را ببینید و Cron Job را حذف کنید.

### روش دوم: نصب‌کنندهٔ وب قفل‌شده با توکن (بدون CLI)
اگر نه Terminal و نه Cron دارید، فقط برای زمان نصب مقدار `CPANEL_INSTALL_TOKEN` (حداقل ۳۲ کاراکتر تصادفی) را در `.env` قرار دهید، از طریق `https://yourdomain.com/cpanel-install.php` اجرا کنید و بلافاصله `public/cpanel-install.php` را **حذف کنید**.

> **ممنوعیت قطعی:** هیچ URL عمومی بدون احراز هویت برای اجرای Migration وجود ندارد و نباید ایجاد شود.

---

## ۳. استفاده از `--baseline` برای دیتابیس‌های قدیمی (Pre-existing DB)

اگر دیتابیس از قبل دارای ۱۵ جدول پایه باشد اما جدول `schema_migrations` را نداشته باشد:
1. ابتدا از دیتابیس بکاپ کامل (`Export` در phpMyAdmin) بگیرید.
2. دستور Baseline را اجرا کنید:
   ```bash
   php scripts/migrate.php --baseline
   ```
3. `BaselineValidator` به‌صورت خودکار تمام ستون‌ها، انواع، کلیدهای خارجی، ایندکس‌های یکتا/مرکب، وجود `platform` tenant فعال، `super-admin` متصل و وضعیت دقیق قالب‌ها (`016`) و ستون تغذیه (`017`) را چک می‌کند. در صورت وجود نقص یا اسکیمای نصفه‌کاره، عملیات متوقف می‌شود و تغییری ثبت نمی‌گردد.
4. سپس `php scripts/migrate.php` را برای اعمال مهاجرت‌های باقی‌مانده اجرا کنید.

---

## ۴. بررسی خطا و Migration Ledger (`--status` و `--inspect`)

- اگر مهاجرتی در وضعیت `failed` یا `running` متوقف شود، Runner هرگز آن را خودکار دوباره اجرا نمی‌کند (چون دستورات DDL در MySQL/MariaDB باعث Commit خودکار می‌شوند).
- برای مشاهدهٔ دقیق شماره دستور خطا و پیام سانسورشده:
  ```bash
  php scripts/migrate.php --inspect
  ```
- پس از بررسی وضعیت جدول‌ها در **phpMyAdmin** و رفع مشکل دستی، وضعیت Ledger را با `--status` چک کنید.
