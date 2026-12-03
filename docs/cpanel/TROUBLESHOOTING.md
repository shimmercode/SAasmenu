# عیب‌یابی خطاهای متداول نصب روی cPanel (TROUBLESHOOTING)

## ۱. خطای `HTTP 500 Internal Server Error`
- **علت ۱:** ناسازگاری دستور `.htaccess` یا نبود `mod_rewrite` / `mod_headers`.
  - **راه حل:** فایل `public/.htaccess` این بسته برای Apache 2.4 (`Require all denied`) و Apache 2.2 سازگار شده است. در **cPanel -> Errors** یا `storage/logs/error.log` پیام خطای دقیق را ببینید.
- **علت ۲:** نسخه PHP کمتر از `8.2` است (مثلاً PHP 7.4).
  - **راه حل:** از **cPanel -> MultiPHP Manager** نسخه را روی **PHP 8.3** قرار دهید.
- **علت ۳:** فایل `.env` یا مسیر `bootstrap/app.php` در `index.php` پیدا نمی‌شود (اگر فایل‌های `public/` را به `public_html/` منتقل کرده‌اید).
  - **راه حل:** مسیر `require __DIR__ . '/../.../bootstrap/app.php'` را در `public_html/index.php` بررسی کنید.

## ۲. خطای اتصال پایگاه داده (`SQLSTATE[HY000] [1045]` یا `1044` یا `2002`)
- **بررسی ۱:** در cPanel نام دیتابیس و نام کاربر همیشه با پیشوند اکانت cPanel شروع می‌شوند (مثال: `mycpuser_menuapp` نه فقط `menuapp`).
- **بررسی ۲:** در `.env` مقدار `DB_HOST=localhost` باشد (یا در برخی هاست‌ها `127.0.0.1`).
- **بررسی ۳:** در **cPanel -> MySQL Databases** مطمئن شوید کاربر به دیتابیس Add شده و تمام مجوزهای لازم را دارد.
- **بررسی ۴:** اگر رمز عبور دارای علامت `#` یا فاصله است، آن را درون کوتیشن قرار دهید: `DB_PASS="your#pass"`.

## ۳. خطای `404 Not Found` در مسیرهای `/menu` یا `/api/...`
- مطمئن شوید فایل مخفی `public/.htaccess` هنگام Extract یا انتقال حذف نشده است.
- در تنظیمات دامنه در cPanel بررسی کنید **Document Root** به پوشهٔ `public/` اشاره کند نه ریشهٔ بالاتر.

## ۴. خطای `403 Forbidden` هنگام باز کردن سایت یا `cpanel-install.php`
- اگر هنگام باز کردن سایت `403` می‌گیرید: وجود فایل `public/index.php` و مجوز `0755` برای پوشهٔ `public/` و `0644` برای `index.php` را چک کنید.
- اگر هنگام باز کردن `cpanel-install.php` خطای `403` می‌گیرید: این رفتار **عادی و امنیتی** است! یعنی یا `CPANEL_INSTALL_TOKEN` (حداقل ۳۲ کاراکتر) در `.env` ست نشده، یا قبلاً `storage/install.lock` ساخته شده است.

## ۵. عدم نمایش فونت فارسی یا تصاویر قالب‌ها
- بررسی کنید پوشهٔ `public/themes-assets/fonts/` و `public/themes-assets/images/` کامل استخراج شده باشند.
- اگر سایت روی HTTPS است ولی در مرورگر خطای Mixed Content دیده می‌شود، مقدار `APP_URL` در `.env` را با `https://` تنظیم کنید.

## ۶. خطا در آپلود تصاویر منو
- مجوز نوشتن پوشهٔ `public/uploads/` را به `0750` یا `0755` تنظیم کنید (هرگز `777` ندهید).
- از فعال بودن Extension **`fileinfo`** در **Select PHP Version** اطمینان حاصل کنید.
- در **MultiPHP INI Editor** مقدار `upload_max_filesize` و `post_max_size` را حداقل روی `8M` و `10M` بگذارید.

## ۷. توقف Migration با وضعیت `failed` یا `running`
- هیچ رکوردی را بدون بررسی در `schema_migrations` پاک نکنید.
- دستور `php scripts/migrate.php --inspect` (یا دکمهٔ بررسی خطا در `cpanel-install.php`) را اجرا کنید، شماره عبارت خطا (`failed_stmt`) را ببینید و وضعیت جدول مربوطه را در phpMyAdmin اصلاح نمایید.
