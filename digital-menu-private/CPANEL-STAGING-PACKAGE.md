# cPanel Staging Package Guide

**Date:** 2026-12-01  
**ZIP Generated:** NO — sandbox cannot create ZIP files  
**Package Structure:** PREPARED — ready for manual ZIP creation

---

## Package Structure

### Directory Layout on cPanel Server

```
/home/username/
├── digital-menu-private/          ← OUTSIDE public_html
│   ├── app/                       ← Application code
│   │   ├── Controllers/
│   │   ├── Core/
│   │   ├── Helpers/
│   │   ├── Repositories/
│   │   ├── Services/
│   │   └── Views/
│   ├── config/
│   │   └── config.php             ← EDIT: database credentials
│   ├── database/
│   │   ├── schema.sql
│   │   ├── demo-seed.sql
│   │   └── reset.sql
│   ├── storage/                   ← CREATE: 755 permissions
│   │   ├── cache/
│   │   ├── logs/
│   │   ├── sessions/
│   │   └── uploads/
│   ├── themes/
│   │   └── template-10-korean-grid/
│   ├── bootstrap.php
│   └── .htaccess                  ← DENY ALL ACCESS
│
└── public_html/
    ├── app/                       ← Dashboard entry point
    │   ├── assets/
    │   │   ├── css/dashboard.css
    │   │   └── js/dashboard.js
    │   ├── index.php
    │   └── .htaccess
    │
    ├── menu/                      ← Public menu entry point
    │   ├── index.php
    │   └── .htaccess
    │
    ├── .htaccess                  ← WORDPRESS (DO NOT MODIFY)
    ├── wp-admin/                  ← WORDPRESS
    ├── wp-content/                ← WORDPRESS
    ├── wp-includes/               ← WORDPRESS
    └── index.php                  ← WORDPRESS
```

---

## What Goes Where

### Outside public_html (Private)
- `digital-menu-private/` — entire directory
- Contains: application code, config, storage, themes
- Protected by `.htaccess` denying all access
- NOT accessible via web browser

### Inside public_html (Public)
- `public_html/app/` — Dashboard entry point only
- `public_html/menu/` — Public menu entry point only
- Static assets (CSS, JS) served directly
- All routing handled by `.htaccess`

### WordPress (Untouched)
- Root `public_html/.htaccess` — NOT modified
- WordPress files — NOT modified
- WordPress database — NOT modified

---

## Deployment Procedure

### Step 1: Prepare ZIP File

Create ZIP with this structure:
```
digital-menu-deploy.zip
└── (contents extracted to home directory)
    ├── digital-menu-private/
    └── public_html/
```

**Command to create ZIP (local machine):**
```bash
cd /path/to/SAasmenu
zip -r digital-menu-deploy.zip \
  digital-menu-private/ \
  public_html/ \
  -x "*.git*" "*.DS_Store" "node_modules/*"
```

### Step 2: Upload to cPanel

1. Log in to cPanel
2. Open File Manager
3. Navigate to home directory (NOT public_html)
4. Click Upload → select `digital-menu-deploy.zip`
5. Right-click ZIP → Extract
6. Verify structure matches diagram above

### Step 3: Configure Database

1. In cPanel, open phpMyAdmin
2. Create database: `digital_menu_staging`
3. Create user: `menu_user` with password
4. Grant all privileges on database
5. Import `digital-menu-private/database/schema.sql`
6. Import `digital-menu-private/database/demo-seed.sql` (optional)

### Step 4: Edit Configuration

Edit `digital-menu-private/config/config.php`:
```php
// Update these values:
'db_host' => 'localhost',
'db_name' => 'digital_menu_staging',
'db_user' => 'menu_user',
'db_pass' => 'YOUR_ACTUAL_PASSWORD',
'app_url' => 'https://yourdomain.com',
```

### Step 5: Set Permissions

```bash
# Via SSH (if available) or cPanel File Manager
chmod 755 digital-menu-private/storage/
chmod 755 digital-menu-private/storage/cache/
chmod 755 digital-menu-private/storage/logs/
chmod 755 digital-menu-private/storage/sessions/
chmod 755 digital-menu-private/storage/uploads/
```

### Step 6: Verify PHP Extensions

Upload `digital-menu-private/diagnostics.php` to home directory.  
Visit: `https://yourdomain.com/diagnostics.php` (temporarily)  
Check all requirements are met.  
**DELETE diagnostics.php after testing.**

### Step 7: Test Application

1. Visit `https://yourdomain.com/app/login`
2. Register new account (or use demo credentials)
3. Create test store
4. Add categories and products
5. Test public menu at `/menu/{slug}`
6. Test QR code generation

---

## Security Checklist

- ✅ `digital-menu-private/.htaccess` denies all access
- ✅ `storage/uploads/.htaccess` blocks PHP execution
- ✅ `config/config.php` has no hardcoded credentials in repo
- ✅ Session cookies have httponly + secure flags
- ✅ CSRF protection on all state-changing operations
- ✅ SQL injection prevented via prepared statements
- ✅ XSS prevented via `e()` escaping function
- ✅ Tenant isolation enforced at DB level

---

## Configuration Reference

### config/config.php

| Setting | Description | Example |
|---------|-------------|---------|
| `app_url` | Base URL (no trailing slash) | `'https://yourdomain.com'` |
| `db_host` | MySQL host | `'localhost'` |
| `db_name` | Database name | `'digital_menu_staging'` |
| `db_user` | Database user | `'menu_user'` |
| `db_pass` | Database password | `'YOUR_PASSWORD'` |
| `app_debug` | Show errors (staging only) | `true` or `false` |
| `app_env` | Environment name | `'staging'` or `'production'` |

### Apache Requirements

- mod_rewrite enabled
- AllowOverride All (for .htaccess)
- PHP 7.4+ with required extensions (see PHP-74-FINAL-AUDIT.md)

### MySQL Requirements

- MySQL 5.7+ or MariaDB 10.3+
- InnoDB engine support
- utf8mb4 charset support

---

## Rollback Procedure

If deployment fails:

### Step 1: Remove Application Files
```bash
rm -rf digital-menu-private/
rm -rf public_html/app/
rm -rf public_html/menu/
```

### Step 2: Restore WordPress (if modified)
- WordPress files were NOT modified — no restore needed
- WordPress database was NOT modified — no restore needed
- WordPress `.htaccess` was NOT modified — no restore needed

### Step 3: Drop Database (optional)
```sql
DROP DATABASE digital_menu_staging;
```

---

## Troubleshooting

### Issue: 404 on /app/login
**Cause:** Apache mod_rewrite not enabled or AllowOverride disabled  
**Fix:** Contact hosting support to enable mod_rewrite

### Issue: Database connection error
**Cause:** Incorrect credentials in config.php  
**Fix:** Verify db_host, db_name, db_user, db_pass in config.php

### Issue: 500 Internal Server Error
**Cause:** PHP error (check error log)  
**Fix:** Set `app_debug => true` temporarily, check `storage/logs/`

### Issue: Images not uploading
**Cause:** GD extension missing or storage directory not writable  
**Fix:** Check PHP extensions, verify storage/permissions

### Issue: QR codes not generating
**Cause:** GD extension missing  
**Fix:** Enable GD in cPanel PHP settings

---

## Post-Deployment

After successful staging tests:

1. **Disable debug mode:** Set `app_debug => false`
2. **Delete diagnostics.php** (if uploaded)
3. **Change demo passwords** (if using demo seed)
4. **Test HTTPS** (ensure app_url uses https://)
5. **Backup database** before production use

---

## Files NOT Included

- `.git/` — Version control (not needed on server)
- `node_modules/` — Not used (no Node.js)
- `vendor/` — Not used (no Composer dependencies)
- Screenshots, documentation images — Not needed
- This deployment guide — Not needed on server

---

## Support

If deployment issues persist:

1. Check `digital-menu-private/storage/logs/` for errors
2. Verify PHP version and extensions via diagnostics.php
3. Verify database credentials and connectivity
4. Verify Apache mod_rewrite is enabled
5. Verify file permissions on storage/ directories
