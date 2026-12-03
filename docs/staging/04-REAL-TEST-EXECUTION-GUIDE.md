# راهنمای اجرای تست‌های واقعی روی Staging (Real Test Execution Guide)

این راهنما تنها باید در محیط **Staging ایزوله** (و **هرگز** در Production) اجرا شود.

---

## گام ۱: راستی‌آزمایی یکپارچگی قالب‌های محافظت‌شده (Protected Themes)

مرجع مستقل Hash مانیفست:
- **مقدار SHA-256 مورد انتظار:** `2c7ceffb03ff6b4fb09eac6daa6965ffccd7ef9cb3e59cdd091d0920edf74b51`
- **منبع خارج از Workspace:** فایل ثبت‌شده در Google Drive (`saasmenu-protected-themes-manifest-anchor-20261203.txt`)

اجرا روی بستهٔ Staging (فقط فایل‌های SaaS) یا مخزن کامل:
```bash
# روی بستهٔ Staging:
node scripts/verify-protected-themes.mjs --saas-only \
  --expected-manifest-sha256=2c7ceffb03ff6b4fb09eac6daa6965ffccd7ef9cb3e59cdd091d0920edf74b51

# یا روی مخزن کامل (شامل theme-preview):
node scripts/verify-protected-themes.mjs \
  --expected-manifest-sha256=2c7ceffb03ff6b4fb09eac6daa6965ffccd7ef9cb3e59cdd091d0920edf74b51
```
- در صورت دست‌کاری هم‌زمان فایل قالب و Manifest، این اسکریپت با کد خروج `1` متوقف می‌شود (زیرا مقدار مرجع در اسکریپت نیز قفل شده و با منبع بیرونی مقایسه می‌شود).
- وضعیت تاریخی ۱۳ قالب همچنان `NOT PROVEN` باقی می‌ماند.

---

## گام ۲: اجرای تست ایزوله دیتابیس روی MySQL 8.0 و MariaDB

برای هر موتور (ابتدا با اتصال به نمونه `MySQL 8.0` و سپس با اتصال به نمونه `MariaDB` و ثبت خروجی `SELECT VERSION()`):

```bash
export DB_DRIVER=mysql
export DB_HOST=127.0.0.1
export DB_PORT=3306
export DB_NAME=saasmenu_staging
export DB_USER=saasmenu_verify_runner
export DB_PASS='REPLACE_WITH_VERIFY_PASSWORD'

ALLOW_STAGING_VERIFY=1 php saas-platform/scripts/staging-verify.php
```

**تضمین‌های امنیتی `staging-verify.php`:**
1. روی `DB_NAME` هیچ تغییری انجام نمی‌دهد.
2. تنها ۳ دیتابیس موقت با الگوی `__saasmenu_ephemeral_verify_<timestamp>_<hex>_{a,b,c}` می‌سازد.
3. داخل هر دیتابیس موقت جدول `__ephemeral_owner` را با توکن رمزنگاری‌شده `run_token` این اجرا ثبت می‌کند و پیش از `DROP DATABASE` مالکیت همان اجرا را بررسی می‌کند.
4. در صورت نداشتن مجوز `CREATE DATABASE`، با صفر تغییر متوقف شده و دستور دستی را چاپ می‌کند.
5. رمز عبور، نام کاربری، هاست، پورت و نام دیتابیس در خروجی خطا سانسور می‌شوند.

---

## گام ۳: اجرای تست‌های زنده وب‌سرور Apache + PHP 8.3 FPM

پس از استقرار و تنظیم VirtualHost مطابق `02-PHP-APACHE-CONFIG.md`:

```bash
BASE="https://staging-menu.example.com"
TENANT_BASE="https://demo.staging-menu.example.com"

# ۱. سلامت عمومی و رندر منوی مستاجر
curl -fsS "$BASE/" | head -c 300
curl -fsS -o /dev/null -w "menu:%{http_code}\n" "$TENANT_BASE/menu"

# ۲. دارایی‌های ایستا
curl -fsS -o /dev/null -w "font:%{http_code}\n" "$TENANT_BASE/themes-assets/fonts/YekanBakhFaNum.ttf"
curl -fsS -o /dev/null -w "img:%{http_code}\n" "$TENANT_BASE/themes-assets/images/hero-night-grill-flames.webp"

# ۳. عدم دسترسی به مسیرهای خصوصی (باید 403 یا 404 باشد)
for p in "/.env" "/app/Core/Database.php" "/config/app.php" "/database/migrations/001_create_tenants_table.sql" "/storage/logs/error.log" "/themes-assets/images/"; do
  code=$(curl -sS -o /dev/null -w "%{http_code}" "$BASE$p")
  echo "$p -> HTTP $code"
done

# ۴. مسیر ادمین بدون نشست و ساب‌دامین نامعتبر
curl -sS -o /dev/null -w "admin_unauth:%{http_code}\n" "$BASE/admin/"
curl -sS -o /dev/null -w "unknown_tenant:%{http_code}\n" "https://nonexistent999.staging-menu.example.com/menu"
```

---

## گام ۴: اجرای تست بصری Chromium / Playwright (۴۵ Screenshot واقعی)

روی ماشینی که Chromium / Playwright نصب است:
```bash
npm install --no-save playwright
npx playwright install chromium
node scripts/playwright-staging-audit.mjs \
  --base-url=https://staging-menu.example.com \
  --tenant-url=https://demo.staging-menu.example.com \
  --out-dir=/tmp/saasmenu-playwright-report
```
خروجی این اسکریپت ۴۵ فایل PNG واقعی به همراه فایل JSON و Markdown گزارش کامل (زمان رندر، Console، Network، 404، CLS، Responsive، لمس و `prefers-reduced-motion`) تولید می‌کند.
