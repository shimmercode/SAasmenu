# راهنمای کامل نصب SaaS Digital Menu روی هاست cPanel

این راهنما برای مدیر هاست تهیه شده است و به **هیچ ابزار توسعه‌ای** (مانند Git، Node.js، npm، SSH یا Build) روی سرور نیاز ندارد. تمام فایل‌های PHP، ۱۷ فایل Migration، ۱۶ قالب منو و دارایی‌های ساخته‌شده داخل بسته آماده هستند.

---

## پیش‌نیازهای خلاصه

- **PHP:** نسخه **8.3** توصیه‌شده (حداقل نسخه قابل‌قبول: **PHP 8.2** به دلیل استفاده کد از ویژگی‌های PHP 8.x مانند Typed Properties و توابع `str_starts_with`/`str_contains`)
- **دیتابیس:** **MySQL 8.0** یا **MariaDB 10.6+**
- **وب‌سرور:** Apache با `mod_rewrite` و `mod_headers`
- **عدم نیاز به Node.js:** روی هاست cPanel هیچ سرویس پس‌زمینه (Daemon) یا Node.js لازم نیست.

---

## گام ۱: آپلود و استخراج بستهٔ ZIP خارج از `public_html`

> **قاعده طلایی امنیتی:** فایل‌های اصلی پروژه (`app/`, `bootstrap/`, `config/`, `database/`, `resources/`, `routes/`, `.env`) **هرگز** نباید داخل `public_html` و در دسترس عموم باشند. تنها پوشهٔ `public/` باید Document Root وب باشد.

### روش الف (توصیه‌شده — دامنه/ساب‌دامین با Document Root دلخواه)
1. وارد **cPanel -> File Manager** شوید.
2. به مسیر ریشه اکانت (`/home/YOUR_CPANEL_USER/`) بروید (یک سطح بالاتر از `public_html`).
3. یک پوشه با نام `saasmenu` بسازید، فایل `saasmenu-cpanel-v1.0.0-rc1.zip` را داخل آن Upload و سپس Extract کنید.
4. وارد بخش **cPanel -> Domains** شوید و روی دامنه یا ساب‌دامین مورد نظر **Manage** بزنید و **Document Root** را روی مسیر زیر تنظیم کنید:
   ```text
   /home/YOUR_CPANEL_USER/saasmenu/public
   ```
5. با این روش هیچ نیازی به جابه‌جایی فایل یا ویرایش کد نیست.

### روش ب (فقط اگر هاست اجازه تغییر Document Root دامنه اصلی را نمی‌دهد)
1. کل بسته را در `/home/YOUR_CPANEL_USER/saasmenu-private/` Extract کنید.
2. محتویات داخل پوشهٔ `public/` را به `/home/YOUR_CPANEL_USER/public_html/` منتقل کنید (فایل مخفی `.htaccess` را نیز حتماً منتقل کنید؛ برای دیدنش در File Manager گزینه **Settings -> Show Hidden Files** را فعال کنید).
3. دو فایل زیر را در `public_html` ویرایش کنید تا به پوشهٔ خصوصی اشاره کنند:
   - در `public_html/index.php`:
     ```php
     require __DIR__ . '/../saasmenu-private/bootstrap/app.php';
     ```
   - در `public_html/admin/index.php`:
     ```php
     require __DIR__ . '/../../saasmenu-private/bootstrap/app.php';
     ```
   - و اگر از نصب‌کننده وب استفاده می‌کنید در `public_html/cpanel-install.php`:
     ```php
     require __DIR__ . '/../saasmenu-private/bootstrap/app.php';
     ```

---

## گام ۲: ساخت دیتابیس و کاربر در cPanel

1. وارد **cPanel -> MySQL® Databases** شوید.
2. یک دیتابیس جدید بسازید (مثال: `cpaneluser_digital_menu`).
3. یک کاربر دیتابیس جدید با رمز عبور قوی بسازید (مثال: `cpaneluser_menuapp`).
4. در بخش **Add User to Database**، کاربر را به دیتابیس متصل کنید و تیک مجوزهای زیر را بزنید (در cPanel معمولاً مجوزهای لازم داخل همین دیتابیس انتخاب می‌شوند):
   - `SELECT`, `INSERT`, `UPDATE`, `DELETE`
   - `CREATE`, `ALTER`, `INDEX`, `REFERENCES` (برای اجرای Migrationها)

---

## گام ۳: تنظیم فایل `.env` در پوشهٔ خصوصی

1. در پوشهٔ خصوصی پروژه (هم‌سطح `app/` و `config/`، بیرون از `public_html`) فایل `.env.example` را کپی کرده و به `.env` تغییر نام دهید.
2. مجوز فایل `.env` را روی **`0600`** (فقط قابل‌خواندن توسط کاربر اکانت) بگذارید.
3. فایل `.env` را باز کرده و اطلاعات زیر را پر کنید:
   ```ini
   APP_NAME="Digital Menu SaaS"
   APP_URL=https://yourdomain.com
   APP_ENV=production
   APP_DEBUG=false

   DB_DRIVER=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_NAME=cpaneluser_digital_menu
   DB_USER=cpaneluser_menuapp
   DB_PASS=YOUR_STRONG_PASSWORD

   SESSION_LIFETIME=120
   PLATFORM_DOMAIN=yourdomain.com
   UPLOAD_MAX_SIZE=5242880
   ```
   > برنامه به‌صورت خودکار `.env` را از `bootstrap/app.php` بارگذاری می‌کند و نیازی به ویرایش تنظیمات سرور Apache نیست.

---

## گام ۴: تنظیم سطح دسترسی پوشه‌ها (هرگز از `777` استفاده نکنید)

| مسیر | مجوز مجاز | توضیح |
|---|---|---|
| پوشه‌های کد (`app/`, `config/`, `database/`, `public/`) | `0755` | استاندارد cPanel |
| فایل‌های PHP و استاتیک | `0644` | استاندارد cPanel |
| فایل `.env` | `0600` | محافظت از رمز دیتابیس |
| `storage/`, `storage/logs/`, `storage/app/public/` | `0750` (یا `0755` اگر PHP تحت کاربر اکانت اجرا می‌شود) | محل لاگ و فایل‌ها |
| `public/uploads/` | `0750` (یا `0755`) | محل آپلود تصاویر منو |

---

## گام ۵: اجرای Migrationها (توصیه به `DATABASE-MIGRATION.md` مراجعه کنید)

### روش اول (ترجیحی — اگر cPanel Terminal یا Cron Job فعال است):
در **cPanel -> Terminal** اجرا کنید:
```bash
cd /home/YOUR_CPANEL_USER/saasmenu
php scripts/migrate.php --dry-run
php scripts/migrate.php
php scripts/migrate.php --status
```

### روش دوم (اگر Terminal در cPanel بسته است — نصب‌کنندهٔ قفل‌شده با توکن):
1. یک توکن تصادفی حداقل ۳۲ کاراکتری در `.env` قرار دهید:
   ```ini
   CPANEL_INSTALL_TOKEN=9f4a8c12e7b03d5561a9c4e28f70b13d8a22c4f6
   ```
2. آدرس `https://yourdomain.com/cpanel-install.php` را باز کنید.
3. توکن را وارد کرده و دکمهٔ **۱. بررسی پیش‌نیازها** سپس **۳. پیش‌نمایش** و سپس **۵. اجرای Migrationها** را بزنید.
4. **بلافاصله پس از اتمام:** فایل `public/cpanel-install.php` را از File Manager **حذف کنید** و خط `CPANEL_INSTALL_TOKEN=` را در `.env` خالی کنید.

---

## گام ۶: بررسی نمایش اولین منوی رستوران و ادمین

1. برای بررسی سلامت سرویس، آدرس `https://yourdomain.com/` را باز کنید؛ باید پاسخ JSON سلامت (`"status": "healthy"`) برگردد.
2. از طریق پنل ادمین (`/admin/`) یا API ثبت‌نام مستاجر، اولین رستوران خود را با یک ساب‌دامین (مثلاً `demo.yourdomain.com`) ایجاد کنید، دسته‌بندی و محصول اضافه کنید و یکی از ۱۶ قالب را فعال کنید.
3. در **cPanel -> Domains** یک ساب‌دامین wildcard (`*.yourdomain.com`) یا ساب‌دامین `demo.yourdomain.com` را به همان Document Root (`.../public`) متصل کنید.
4. آدرس `https://demo.yourdomain.com/menu` را باز کنید؛ منوی فارسی RTL بدون سبد خرید (View-Only) همراه با فونت و تصاویر نمایش داده می‌شود.
5. رمز پیش‌فرض Super Admin (`admin@platform.com`) را بلافاصله پس از اولین ورود تغییر دهید!
