# راهنمای اجرای Migration و ماتریس آزمون واقعی پایگاه داده

## ۱. مستندسازی وضعیت Trigger / Procedure و Splitter

- **پارس ۱۷ فایل مهاجرت (`001` تا `017`):** هیچ‌یک از ۱۷ فایل Migration فعلی شامل `CREATE TRIGGER`، `CREATE PROCEDURE` یا `CREATE FUNCTION` نیستند (`0` Trigger / `0` Procedure).
- **دستورهای Client مانند `DELIMITER`:** کلاس `SqlStatementSplitter` دستور `DELIMITER` را فقط برای تغییر جداکننده در حافظه مصرف می‌کند و **هرگز** آن را به `PDO::exec()` ارسال نمی‌کند. در تست واحد، بدنه چنددستوری `CREATE TRIGGER ... BEGIN ...; ...; END//` به‌صورت یک عبارت واحد استخراج شد.
- **حفظ SQL Mode و کامنت‌های شرطی:** قبل از اجرا، `MigrationRunner::detectSqlModeFlags()` مقدار `@@SESSION.sql_mode` را برای `NO_BACKSLASH_ESCAPES` و `ANSI_QUOTES` می‌خواند و کامنت‌های اجرایی `/*! ... */` را حفظ می‌کند.

---

## ۲. ترتیب ایمن اجرای Migrationها

> **هشدار:** هرگز پیش از تهیه نسخه پشتیبان کامل (`mysqldump --single-transaction --routines --triggers`) از دیتابیس Staging، مهاجرت‌ها را اجرا نکنید.

### الف) پیش‌بررسی وضعیت و Dry-Run (بدون تغییر دیتابیس)
```bash
php saas-platform/scripts/migrate.php --status
php saas-platform/scripts/migrate.php --dry-run
```

### ب) برای دیتابیس خالی (Fresh Install)
```bash
php saas-platform/scripts/migrate.php
php saas-platform/scripts/migrate.php --status   # باید 17/17 completed نشان دهد
php saas-platform/scripts/migrate.php            # اجرای مجدد باید همه را skipped اعلام کند
```

### ج) برای دیتابیس قدیمی بدون جدول `schema_migrations`
ابتدا اعتبارسنجی صریح و ثبت Baseline:
```bash
php saas-platform/scripts/migrate.php --baseline
php saas-platform/scripts/migrate.php --dry-run
php saas-platform/scripts/migrate.php
```
- `BaselineValidator` هرگونه وضعیت نیمه‌کاره (نبود یکی از ۱۵ جدول، نوع/طول/Nullability غلط، ترتیب معکوس ایندکس مرکب، قانون غلط `ON DELETE`/`ON UPDATE`، غیبت یا غیرفعال بودن `platform` tenant، ارتباط نداشتن `super-admin` به `platform`، وضعیت ناقص `016` یا JSON نامعتبر) را رد می‌کند و بدون تغییر جدول، کد خروج `1` می‌دهد.

### د) هنگام بروز خطا (`failed` یا `running`)
`MigrationRunner` **هرگز** Migration خراب یا نیمه‌کاره را خودکار دوباره اجرا نمی‌کند. ابتدا با دستور خواندنی `--inspect` بررسی کنید:
```bash
php saas-platform/scripts/migrate.php --inspect
```
پس از بررسی `failed_stmt` و تطبیق دستی آبجکت‌های دیتابیس (به دلیل Implicit Commit بودن DDL در MySQL/MariaDB)، تعمیر دستی انجام دهید و سپس ادامه دهید.

---

## ۳. ماتریس آزمون واقعی دیتابیس (MySQL 8.0 و MariaDB)

این ماتریس باید در محیط واقعی به‌صورت مستقل روی **هر دو موتور `MySQL 8.0`** و **`MariaDB (با ثبت نسخه دقیق SELECT VERSION())`** اجرا و ثبت شود. (`staging-verify.php` بخش عمدهٔ این سناریوها را به‌صورت خودکار روی ۳ دیتابیس موقت ایزوله اجرا می‌کند.)

| دسته | سناریو | خروجی مورد انتظار | وضعیت فعلی در Sandbox |
|---|---|---|---|
| **دیتابیس خالی** | اجرای `001` تا `017` | کد خروج `0`، اجرای کامل بدون خطا | `NOT EXECUTED` (Sandbox فاقد MySQL/MariaDB) |
| **دیتابیس خالی** | بررسی جدول `schema_migrations` | ۱۷ رکورد `status = 'completed'` با SHA-256 معتبر | `NOT EXECUTED` |
| **دیتابیس خالی** | بررسی ۱۶ قالب در `themes` | ۱۶ ردیف (`theme-01`..`theme-16`)؛ `05/07/12` در `3.0.0` | `NOT EXECUTED` |
| **دیتابیس خالی** | بررسی `platform` tenant و `super-admin` | ۱ ردیف `platform` فعال و ۱ `super-admin` متصل به همان `id` | `NOT EXECUTED` |
| **دیتابیس خالی** | بررسی `plans` | ۳ پلن معتبر با JSON صحیح | `NOT EXECUTED` |
| **دیتابیس خالی** | اجرای مجدد `migrate.php` | ۱۷/۱۷ `skipped` بدون تغییر داده | `NOT EXECUTED` |
| **دیتابیس قدیمی** | Baseline معتبر (`platform id=7`، پیش از `016`) | پذیرش ۱۵ مهاجرت پایه + تشخیص `016, 017` به‌عنوان pending | `NOT EXECUTED` |
| **دیتابیس قدیمی** | Baseline ناقص (فقدان جدول، FK اشتباه، `016` ناقص) | رد با exit code 1 بدون نوشتن در `schema_migrations` | `NOT EXECUTED` |
| **دیتابیس قدیمی** | حفظ پلن‌های سفارشی (`price_monthly = 444000`) | قیمت سفارشی پس از `009` / `--baseline` تغییر نکند | `NOT EXECUTED` |
| **دیتابیس قدیمی** | بررسی ۱۳ قالب قدیمی و وضعیت `016` و `017` | ۱۳ قالب بدون تغییر؛ اجرای `016` و `017` بدون خطا | `NOT EXECUTED` |
| **سناریوهای خطا** | Foreign Key نامعتبر (`1452`) | رد با `PDOException` | `NOT EXECUTED` |
| **سناریوهای خطا** | JSON نامعتبر در `plans` / `products` | رد در MySQL/MariaDB `CHECK`/`JSON` یا `BaselineValidator` | `NOT EXECUTED` |
| **سناریوهای خطا** | `DECIMAL(10,2)` خارج از محدوده (`999999999999.99`) | رد در Strict SQL Mode | `NOT EXECUTED` |
| **سناریوهای خطا** | Data too long (`subdomain` 100 کاراکتری) | رد در Strict SQL Mode | `NOT EXECUTED` |
| **سناریوهای خطا** | نقض `NOT NULL` | رد با خطای `1048` | `NOT EXECUTED` |
| **سناریوهای خطا** | Lock هم‌زمان (`GET_LOCK` توسط اتصال دوم) | رد فوری با exit code 1 | `NOT EXECUTED` |
| **سناریوهای خطا** | قطع اتصال / کرش در وضعیت `running` | توقف با پیام `--inspect` در اجرای بعدی | `NOT EXECUTED` |
| **سناریوهای خطا** | شکست در میانهٔ DDL | ثبت `failed_statement_index` + اخطار Implicit Commit | `NOT EXECUTED` |
| **سناریوهای خطا** | شکست ثبت `Completed` در Ledger | ماندن رکورد در `running` و جلوگیری از اجرای خودکار بعدی | `NOT EXECUTED` |
