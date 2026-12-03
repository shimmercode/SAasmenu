# راهنمای نصب و آماده‌سازی Staging (Digital Menu SaaS)

**قانون قطعی Document Root:** وب‌سرور Apache باید **فقط و منحصراً** به پوشه `saas-platform/public/` اشاره کند. پوشه‌های `app/`، `bootstrap/`، `config/`، `database/`، `resources/`، `routes/`، `scripts/`، `storage/` و فایل `.env` هرگز نباید داخل مسیر عمومی وب قرار بگیرند.

---

## ۱. پیش‌نیازهای PHP 8.3 و فهرست Extensions

- **نسخه PHP:** `PHP 8.3.x` (`php8.3-fpm` + `php8.3-cli`)
- **Extensions الزامی:**

| Extension | کاربرد در پروژه |
|---|---|
| `pdo` | لایه اتصال پایگاه داده (`App\Core\Database` و Migration Runner) |
| `pdo_mysql` | درایور MySQL 8.0 / MariaDB |
| `mbstring` | پردازش رشته‌های چندبایتی فارسی/RTL در `ThemeRenderer` (`mb_substr`) |
| `json` | رمزگشایی و اعتبارسنجی JSON در `ThemeRenderer`, `ProductController`, `BaselineValidator` |
| `curl` | ارتباط با درگاه پرداخت (`ZarinpalGateway`) و سرویس QR (`QrCodeService`) |
| `fileinfo` | تشخیص نوع MIME فایل آپلودشده (`mime_content_type` در `MediaService`) |
| `openssl` | امنیت نشست‌ها، تولید توکن تصادفی و رمزنگاری HTTPS |
| `ctype` | تحلیل نحوی کاراکترها در `SqlStatementSplitter` |
| `session` | مدیریت نشست‌های احراز هویت در `bootstrap/app.php` |

> **تذکر:** برای تست یکپارچگی قالب‌های محافظت‌شده (`verify-protected-themes.mjs`) و اسکریپت Playwright روی ماشین آزمایشی، `Node.js >= 20 LTS` و `playwright` نیز لازم است.

---

## ۲. فهرست مجوزهای پایگاه داده (Database Privileges)

### الف) کاربر اجرای برنامه (Runtime App User — حداقل دسترسی)
روی دیتابیس اصلی برنامه (`DB_NAME`):
- `SELECT, INSERT, UPDATE, DELETE` (فقط روی جداول همین دیتابیس)
- **بدون** `DROP`, `ALTER`, `CREATE DATABASE`, `SUPER`, `FILE`, `GRANT OPTION`

### ب) کاربر اجرای Migration (`migrate.php` در زمان استقرار)
روی دیتابیس هدف Staging:
- `SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, REFERENCES`
- استفاده از `GET_LOCK` / `RELEASE_LOCK` در MySQL/MariaDB (بدون نیاز به مجوز سطح سرور)

### ج) کاربر اجرای `staging-verify.php` (فقط محیط آزمایشی)
- برای اجرای خودکار روی دیتابیس‌های موقت ایزوله (`__saasmenu_ephemeral_verify_*`): `CREATE`, `DROP`, `CREATE TABLE`, `ALTER`, `INDEX`, `REFERENCES`, `SELECT`, `INSERT`, `UPDATE`, `DELETE` **فقط** روی دیتابیس‌های با الگوی `__saasmenu_ephemeral_verify_*` (یا ۳ دیتابیس خالی از پیش ساخته‌شده).
- اگر محیط Hosting (مانند cPanel) اجازه `CREATE DATABASE` ندهد، اسکریپت بدون تغییر هیچ دیتابیسی متوقف می‌شود و روش ساخت دستی ۳ دیتابیس خالی را چاپ می‌کند.

---

## ۳. فهرست کامل متغیرهای محیطی (Environment Variables)

فایل `bootstrap/app.php` و `config/app.php` مقادیر را از طریق `getenv()` می‌خوانند؛ بنابراین باید از طریق محیط PHP-FPM (`env[...]`)، دستور `SetEnv` در Apache یا `export` در شل CLI (قبل از اجرای `migrate.php`) تنظیم شوند:

| متغیر | مقدار نمونه Staging | اجباری | توضیح |
|---|---|---|---|
| `APP_NAME` | `"Digital Menu SaaS"` | خیر | نام نمایشی برنامه |
| `APP_URL` | `https://staging-menu.example.com` | بله | آدرس پایه Staging |
| `APP_ENV` | `staging` (یا `production`) | بله | تعیین `session.secure` روی `production` |
| `APP_DEBUG` | `false` | بله | در محیط تست/عملیاتی حتماً `false` تا جزئیات خطا افشا نشود |
| `DB_DRIVER` | `mysql` | بله | درایور PDO |
| `DB_HOST` | `127.0.0.1` | بله | آدرس سرور MySQL/MariaDB |
| `DB_PORT` | `3306` | بله | پورت پایگاه داده |
| `DB_NAME` | `saasmenu_staging` | بله | نام دیتابیس Staging (توسط `staging-verify.php` دست‌نخورده می‌ماند) |
| `DB_USER` | `saasmenu_app` | بله | نام کاربری دیتابیس |
| `DB_PASS` | `(محرمانه)` | بله | گذرواژه دیتابیس |
| `SESSION_LIFETIME` | `120` | خیر | زمان نشست (دقیقه) |
| `PLATFORM_DOMAIN` | `staging-menu.example.com` | بله | دامنه اصلی ساب‌دامین‌های مستاجران |
| `ZARINPAL_MERCHANT_ID` | `sandbox-merchant` | برای پرداخت | شناسه زرین‌پال |
| `ZARINPAL_SANDBOX` | `true` | بله (Staging) | فعال‌سازی Sandbox پرداخت |
| `IDPAY_API_KEY` | `sandbox-key` | برای پرداخت | کلید API آیدی‌پی |
| `IDPAY_SANDBOX` | `true` | بله (Staging) | فعال‌سازی Sandbox آیدی‌پی |
| `UPLOAD_MAX_SIZE` | `5242880` | خیر | حداکثر حجم آپلود (۵ مگابایت) |
| `ALLOW_STAGING_VERIFY` | `1` (فقط هنگام تست) | فقط برای `staging-verify.php` | محافظ اجرای تصادفی اسکریپت تست |

---

## ۴. مراحل نصب بستهٔ Staging

1. **بررسی صحت بسته با SHA-256:**
   ```bash
   sha256sum -c SHA256SUMS.txt
   ```
2. **استقرار در مسیر سرور (خارج از DocumentRoot):**
   ```bash
   sudo mkdir -p /var/www/saasmenu-staging
   sudo tar -xzf saasmenu-staging-release-20261203.tar.gz -C /var/www/saasmenu-staging
   cd /var/www/saasmenu-staging
   ```
3. **آماده‌سازی دایرکتوری‌های قابل‌نوشتن:**
   ```bash
   mkdir -p saas-platform/storage/logs saas-platform/storage/app/public saas-platform/public/uploads
   chown -R www-data:www-data saas-platform/storage saas-platform/public/uploads
   chmod 750 saas-platform/storage saas-platform/storage/logs saas-platform/public/uploads
   ```
4. **پیکربندی محیط (`.env` خارج از `public/` + متغیرهای PHP-FPM/Apache):** از `.env.example` کپی بگیرید و مقادیر را در PHP-FPM Pool و فایل env شل CLI (با مجوز `chmod 600`) قرار دهید.
5. **قفل قالب‌های محافظت‌شده (داخل بستهٔ Staging):**
   ```bash
   node scripts/verify-protected-themes.mjs --saas-only \
     --expected-manifest-sha256=2c7ceffb03ff6b4fb09eac6daa6965ffccd7ef9cb3e59cdd091d0920edf74b51
   ```
6. **تست ایزوله پایگاه داده و مهاجرت‌ها:** طبق `03-MIGRATION-RUNBOOK.md` و `04-REAL-TEST-EXECUTION-GUIDE.md` پیش بروید.
