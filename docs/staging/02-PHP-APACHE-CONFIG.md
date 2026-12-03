# راهنمای تنظیم PHP 8.3 FPM و Apache 2.4

## ۱. تنظیم VirtualHost در Apache 2.4

`DocumentRoot` باید **فقط به `public/`** اشاره کند تا دسترسی مستقیم وب به `app/`، `bootstrap/`، `config/`، `database/`، `resources/`، `routes/`، `scripts/`، `storage/` و `.env` از اساس غیرممکن باشد.

ماژول‌های لازم Apache:
```bash
sudo a2enmod rewrite headers proxy_fcgi setenvif access_compat
```
> نکته: فایل `saas-platform/public/.htaccess` از دستور `Order allow,deny` استفاده می‌کند؛ در Apache 2.4 فعال بودن `mod_access_compat` (یا افزودن `<FilesMatch>` با `Require all denied` در VirtualHost) ضروری است.

نمونه `/etc/apache2/sites-available/saasmenu-staging.conf`:

```apache
<VirtualHost *:443>
    ServerName staging-menu.example.com
    ServerAlias *.staging-menu.example.com

    DocumentRoot /var/www/saasmenu-staging/saas-platform/public

    <Directory /var/www/saasmenu-staging/saas-platform/public>
        AllowOverride All
        Options -Indexes +FollowSymLinks
        Require all granted
    </Directory>

    # مسدودسازی مضاعف فایل‌های حساس حتی درون public/
    <FilesMatch "^\.env|\.(env|log|sql|md|sh)$">
        Require all denied
    </FilesMatch>

    # ارسال درخواست‌های PHP به PHP 8.3 FPM
    <FilesMatch \.php$>
        SetHandler "proxy:unix:/run/php/php8.3-fpm-saasmenu.sock|fcgi://localhost"
    </FilesMatch>

    ErrorLog ${APACHE_LOG_DIR}/saasmenu-staging-error.log
    CustomLog ${APACHE_LOG_DIR}/saasmenu-staging-access.log combined
</VirtualHost>
```

---

## ۲. تنظیم PHP 8.3 FPM Pool

فایل `/etc/php/8.3/fpm/pool.d/saasmenu-staging.conf`:

```ini
[saasmenu-staging]
user = www-data
group = www-data
listen = /run/php/php8.3-fpm-saasmenu.sock
listen.owner = www-data
listen.group = www-data
listen.mode = 0660

pm = dynamic
pm.max_children = 20
pm.start_servers = 4
pm.min_spare_servers = 2
pm.max_spare_servers = 8

php_admin_value[display_errors] = Off
php_admin_value[log_errors] = On
php_admin_value[error_log] = /var/www/saasmenu-staging/saas-platform/storage/logs/php-fpm-error.log
php_admin_value[open_basedir] = /var/www/saasmenu-staging/saas-platform:/tmp
php_admin_value[upload_max_filesize] = 6M
php_admin_value[post_max_size] = 8M
php_admin_value[session.cookie_httponly] = 1
php_admin_value[session.cookie_samesite] = Lax

; متغیرهای محیطی خوانده‌شده توسط config/app.php (getenv)
clear_env = no
env[APP_ENV] = staging
env[APP_DEBUG] = false
env[APP_URL] = https://staging-menu.example.com
env[PLATFORM_DOMAIN] = staging-menu.example.com
env[DB_DRIVER] = mysql
env[DB_HOST] = 127.0.0.1
env[DB_PORT] = 3306
env[DB_NAME] = saasmenu_staging
env[DB_USER] = saasmenu_app
env[DB_PASS] = REPLACE_WITH_STAGING_PASSWORD
env[ZARINPAL_SANDBOX] = true
env[IDPAY_SANDBOX] = true
```

---

## ۳. چک‌لیست تست امنیتی و عملیاتی وب‌سرور واقعی

روی Apache + PHP 8.3 FPM تمام موارد زیر باید بررسی و ثبت شوند:

1. **مسیرهای عمومی Menu و رندر قالب (`ThemeRenderer`):**
   - `GET https://<tenant>.staging-menu.example.com/menu` -> `HTTP 200` با HTML قالب مستاجر و بدون نشت داده مستاجر دیگر.
   - `GET https://staging-menu.example.com/` -> پاسخ JSON سلامت (`200`).
2. **نمایش محصولات و Nutrition:** نمایش جزئیات محصول، قیمت و جدول تغذیه بدون خطای PHP یا XSS.
3. **دارایی‌های ایستا (Images / Fonts / CSS / JS):**
   - بارگذاری فایل‌های `/themes-assets/images/*.webp`، `/themes-assets/fonts/YekanBakhFaNum.ttf` و `/themes-assets/styles/*` با `HTTP 200` و MIME Type صحیح.
4. **بسته بودن مسیرهای خصوصی (حتماً `403` یا `404`، هرگز `200`):**
   - `/.env` -> `403` / `404`
   - `/app/Core/Database.php` -> `404`
   - `/config/app.php` -> `404`
   - `/database/migrations/001_create_tenants_table.sql` -> `403` / `404`
   - `/storage/logs/error.log` -> `403` / `404`
   - دایرکتوری خالی یا Listing روی `/themes-assets/images/` -> `403` (`Options -Indexes`)
5. **خطاهای کنترل‌شده:**
   - ساب‌دامین نامعتبر -> `HTTP 404` (`Tenant not found`)
   - `/admin` بدون نشست Super Admin -> `HTTP 403` (`Access denied`)
   - خطای داخلی کنترل‌شده با `APP_DEBUG=false` -> `HTTP 500` بدون Stack Trace یا افشای رمز.
