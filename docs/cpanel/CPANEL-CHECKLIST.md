# چک‌لیست آماده‌سازی هاست cPanel (CPANEL-CHECKLIST)

مدیر هاست پیش از شروع نصب یا تأیید محیط Staging/cPanel باید تمامی موارد زیر را کنترل و علامت بزند:

## ۱. نسخه PHP و Extensions (در cPanel -> MultiPHP Manager و Select PHP Version)
- [ ] **نسخه PHP:** روی **PHP 8.3** تنظیم شده باشد (حداقل قابل‌قبول: **PHP 8.2**).
- [ ] **`pdo`** و **`pdo_mysql`** فعال باشند (`nd_pdo_mysql` در CloudLinux/cPanel معادل معتبر است).
- [ ] **`mbstring`** فعال باشد (برای رندر متن فارسی و برش رشته‌های `mb_substr`).
- [ ] **`json`** فعال باشد.
- [ ] **`curl`** فعال باشد (برای درگاه پرداخت و سرویس QR).
- [ ] **`fileinfo`** فعال باشد (`mime_content_type` هنگام آپلود تصویر).
- [ ] **`openssl`** فعال باشد.
- [ ] **`ctype`** و **`session`** فعال باشند.

## ۲. تنظیمات PHP (در cPanel -> MultiPHP INI Editor)
- [ ] `display_errors = Off`
- [ ] `log_errors = On`
- [ ] `upload_max_filesize = 8M` (حداقل بیشتر از محدودیت ۵ مگابایتی برنامه)
- [ ] `post_max_size = 10M`
- [ ] `memory_limit = 128M` یا `256M`
- [ ] `session.cookie_httponly = On`
- [ ] `session.cookie_secure = On` (پس از فعال‌سازی SSL/HTTPS)

## ۳. پایگاه داده (MySQL / MariaDB)
- [ ] نسخه موتور **MySQL 8.0** یا **MariaDB 10.6+** تأیید شده است.
- [ ] دیتابیس با کداست `utf8mb4` و کلایشن `utf8mb4_unicode_ci` ساخته شده است.
- [ ] کاربر دیتابیس مجوزهای لازم (`SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, REFERENCES`) را فقط روی همان دیتابیس دارد.

## ۴. ساختار فایل‌ها و Apache
- [ ] `DocumentRoot` دامنه/ساب‌دامین فقط به پوشهٔ `public/` اشاره می‌کند.
- [ ] فایل `.env` خارج از `public/` و `public_html/` قرار دارد و مجوز آن `0600` است.
- [ ] پوشه‌های `app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `routes/`, `storage/` بیرون از مسیر عمومی وب هستند.
- [ ] فایل `public/.htaccess` موجود و قابل‌خواندن (`0644`) است و ماژول `mod_rewrite` فعال است.
- [ ] فایل‌های Asset ساخته شده (`public/build/` و `public/themes-assets/`) در مسیر صحیح داخل `public/` قرار دارند.
- [ ] هیچ پوشه‌ای مجوز `777` ندارد (`storage/logs` و `public/uploads` با `0750` یا `0755` قابل‌نوشتن هستند).
- [ ] هیچ سرویس Node.js یا فرآیند دائمی روی هاست لازم نیست و فعال نشده است.
- [ ] SSL (AutoSSL / Let's Encrypt) برای دامنه و ساب‌دامین‌ها فعال است.
