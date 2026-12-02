# Deployment Guide — cPanel

**Version:** 1.0  
**Date:** 2026-12-01  
**Status:** READY FOR DEPLOYMENT (not runtime tested in sandbox)

---

## Overview

This guide walks you through deploying the Digital QR Menu SaaS to a cPanel hosting environment. The entire deployment is done via cPanel File Manager and phpMyAdmin — no SSH or command line required.

**Time required:** ~15 minutes

---

## Prerequisites

Before deploying, ensure your cPanel hosting has:

- ✅ PHP 7.4 or higher
- ✅ MySQL 5.7+ or MariaDB 10.3+
- ✅ PDO MySQL extension enabled
- ✅ GD Library enabled (for image processing and QR generation)
- ✅ Apache with mod_rewrite enabled
- ✅ File upload support (most hosts have this by default)

---

## Step 1: Create the Deployment ZIP

From the repository root, create a ZIP file containing:

```
digital-menu-saas-deploy.zip
├── digital-menu-private/          (all private PHP code)
├── public_html/                   (all public-facing files)
└── docs/                          (this documentation)
```

**Files to include:**
- `digital-menu-private/` — entire directory
- `public_html/` — entire directory
- `database/schema.sql` — database schema

**Files to EXCLUDE:**
- `digital-menu-themes/` — reference files only, not needed
- `node_modules/`, `vendor/` — not used
- `.git/`, `.env` — never include
- Screenshots, images, reference files

---

## Step 2: Upload to cPanel

1. Log in to cPanel
2. Open **File Manager**
3. Navigate to your domain's document root (usually `/public_html/` or `/www/`)
4. Click **Upload** and select `digital-menu-saas-deploy.zip`
5. Right-click the ZIP → **Extract**
6. Ensure the structure is:
   ```
   /public_html/
   ├── app/              (dashboard)
   ├── menu/             (public menu)
   └── digital-menu-private/
   ```

---

## Step 3: Create the Database

1. In cPanel, open **phpMyAdmin**
2. Click **New** → create a database (e.g., `digital_menu`)
3. Create a database user and grant all privileges
4. **Important:** Note the database name, username, and password

---

## Step 4: Import the Schema

1. In phpMyAdmin, select your new database
2. Click **Import** tab
3. Upload `database/schema.sql`
4. Click **Go**
5. Verify 10 tables were created: `users`, `stores`, `categories`, `products`, `product_images`, `themes`, `qr_codes`, `media_files`, `password_reset_tokens`, `audit_logs`

---

## Step 5: Configure the Application

1. In cPanel File Manager, navigate to `digital-menu-private/config/`
2. Right-click `config.php` → **Edit**
3. Update the database section:

```php
'db_host' => 'localhost',
'db_port' => 3306,
'db_name' => 'your_database_name',
'db_user' => 'your_database_user',
'db_pass' => 'your_database_password',
'db_charset' => 'utf8mb4',
```

4. Update the app URL:

```php
'app_url' => 'https://yourdomain.com',
'app_name' => 'منوی دیجیتال',
```

5. Update storage paths (use absolute paths):

```php
'storage_path' => '/home/yourusername/digital-menu-private/storage',
```

6. Save the file

---

## Step 6: Create Storage Directories

In cPanel File Manager, create these directories with **755 permissions**:

```
digital-menu-private/storage/
├── uploads/          (user-uploaded images)
├── cache/            (application cache)
├── logs/             (application logs)
└── sessions/         (PHP session files)
```

**To set permissions:**
1. Right-click each directory → **Change Permissions**
2. Set to **755** (read/write for owner, read/execute for others)
3. Check "Recurse into subdirectories" if available

---

## Step 7: Test the Application

1. Visit `https://yourdomain.com/app/login`
2. You should see the login page
3. Click **ثبت‌نام کنید** (Register)
4. Create your first admin account
5. After login, you'll see the dashboard

---

## Step 8: Create Your First Store

1. Click **ایجاد فروشگاه** (Create Store)
2. Fill in store details:
   - Name: "رستوران من"
   - Description: "منوی دیجیتال"
   - Slug: `my-restaurant`
   - Currency symbol: `تومان`
   - Check "انتشار منو" (Publish Menu)
3. Click **ذخیره** (Save)

---

## Step 9: Add Categories and Products

1. Click your store → **دسته‌بندی‌ها** (Categories)
2. Click **+ دسته‌بندی جدید** (New Category)
3. Add categories like "پیش‌غذا", "غذای اصلی", "نوشیدنی"
4. Click **محصولات** (Products) for each category
5. Add products with name, description, price, and images

---

## Step 10: Test the Public Menu

1. Click **مشاهده منو** (View Menu) from your store card
2. Or visit: `https://yourdomain.com/menu/my-restaurant`
3. You should see the Korean Grid theme rendering your menu

---

## Step 11: Download QR Code

1. From dashboard, click **QR کد** (QR Code) in sidebar
2. Find your store
3. Click **دانلود PNG** or **دانلود SVG**
4. Print the QR code and place it on tables

---

## Troubleshooting

### Error: "Database connection failed"
- Verify database credentials in `config/config.php`
- Check that the database user has proper permissions
- Ensure the database exists in phpMyAdmin

### Error: "File not found" or 404 errors
- Verify `.htaccess` files were uploaded
- In cPanel File Manager, check that `.htaccess` is visible (it's a hidden file)
- Ensure mod_rewrite is enabled (ask your host if needed)

### Error: "Permission denied" on upload
- Check storage directory permissions (should be 755)
- Verify the `storage_path` in config.php is an absolute path
- Ensure the web server user (usually `nobody` or `www-data`) can write to the directory

### Images not showing
- Check that GD Library is enabled (ask your host if unsure)
- Verify uploaded images are JPEG, PNG, or WebP
- Check file size (max 5MB per image)

### QR code not generating
- Ensure GD Library is enabled
- Check storage directory is writable
- Verify the store is published (`is_published = 1`)

### Menu not loading theme
- Check that the theme directory exists: `digital-menu-private/themes/template-10-korean-grid/`
- Verify the theme view file exists: `views/menu.php`
- Check error log in `storage/logs/`

---

## WordPress Coexistence

If WordPress is already installed at your domain root:

### Dashboard at /app/
- The `/app/` subdirectory is independent from WordPress
- No changes to WordPress needed
- Dashboard runs from `public_html/app/index.php`

### Public Menu at /menu/
- The `/menu/` subdirectory is independent from WordPress
- No changes to WordPress `.htaccess` needed
- Menu runs from `public_html/menu/index.php`

### WordPress at Root
- WordPress remains at `https://yourdomain.com/`
- Dashboard at `https://yourdomain.com/app/`
- Menu at `https://yourdomain.com/menu/{slug}`

**No conflicts.** The `.htaccess` files in `/app/` and `/menu/` override WordPress's rewrite rules for those paths only.

---

## Security Checklist

- ✅ Change default admin password after first login
- ✅ Keep `digital-menu-private/` outside `public_html` if possible (advanced)
- ✅ Ensure storage directories are not web-accessible
- ✅ Enable HTTPS (most hosts offer free Let's Encrypt)
- ✅ Regular database backups via phpMyAdmin
- ✅ Keep PHP updated (ask your host)

---

## Updating the Application

To update to a newer version:

1. Download the new ZIP from the release
2. **Backup your database** (phpMyAdmin → Export)
3. **Backup** `config/config.php` (your database credentials)
4. **Backup** `storage/uploads/` (user images)
5. Delete old files (except `config/config.php` and `storage/`)
6. Extract new ZIP
7. Restore your `config/config.php`
8. Check release notes for any database migrations
9. Test the application

---

## Support

If you encounter issues:

1. Check the troubleshooting section above
2. Review error logs in `storage/logs/`
3. Verify PHP version and extensions (ask your host)
4. Check database connection and permissions

---

## Performance Tips

- Enable PHP OPcache (ask your host)
- Use a CDN for static assets (optional)
- Optimize uploaded images before uploading
- Enable browser caching (most hosts have this by default)

---

**Deployment complete. Your digital menu SaaS is live.**
