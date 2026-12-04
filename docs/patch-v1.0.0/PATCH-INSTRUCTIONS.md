# Patch Installation Instructions — `digital-menu-saas-production-fix-v1.0.0.zip`

This is a **minimal surgical patch archive** for cPanel shared hosting (**no SSH, no Composer, no npm required**).
It updates only patched PHP/Apache/test files and leaves `public/build/`, `resources/themes/`, `public/themes-assets/`, `.env`, and `database/migrations/` untouched.

## Pre-Conditions
1. Take a full backup of your existing `saas-platform/` directory and MySQL/MariaDB database in cPanel (**Backup** / **phpMyAdmin -> Export**) before applying any patch.
2. Verify `saas-platform/.env` exists outside the web root (or protected in `saas-platform/`) with:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://your-domain.com`
   - `PLATFORM_DOMAIN=your-domain.com`
   - Valid `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
   - `ZARINPAL_MERCHANT_ID=...` and `ZARINPAL_SANDBOX=false` (or `true` only on staging)
3. Verify your hosting uses **PHP 8.3** or **PHP 8.4** in cPanel -> **MultiPHP Manager** with extensions: `pdo`, `pdo_mysql`, `mbstring`, `json`, `curl`, `fileinfo`, `openssl`, `ctype`, `session`.

## Step-by-Step cPanel Deployment (File Manager)
1. Open cPanel -> **File Manager** and navigate to the parent directory that contains `saas-platform/` (above `public_html` if using document root `saas-platform/public`, or adjust target path to match your layout).
2. Upload `digital-menu-saas-production-fix-v1.0.0.zip` into a temporary folder (e.g., `~/patch-tmp/`), **Extract** it, and review `PATCH-MANIFEST.json`.
3. Copy the extracted `saas-platform/` folder contents over your live `saas-platform/` directory (overwrite matching files only).
   - If your `public/` folder is mapped directly to `public_html/`, also copy `saas-platform/public/index.php`, `saas-platform/public/.htaccess`, `saas-platform/public/admin/index.php`, and `saas-platform/public/uploads/.htaccess` into `public_html/` (ensure `index.php` and `admin/index.php` `require` paths still point to `../bootstrap/app.php` or your private `saas-platform/bootstrap/app.php`).
4. Verify file permissions in cPanel File Manager (**never use `777`**):
   - Directories (`saas-platform/storage`, `saas-platform/storage/logs`, `saas-platform/public/uploads`): `0755`
   - Files (`.php`, `.htaccess`): `0644`
   - Private `.env`: `0600` (or `0640`)
5. **No database migrations are required** by this patch (existing `001`–`017` schema remains unchanged).
6. Smoke-test on staging/production immediately after applying:
   - `GET https://your-domain.com/api/` -> HTTP `200` JSON `{"status":"healthy"}`
   - `GET https://your-domain.com/api/admin/tenants` (logged out) -> HTTP `401`
   - `GET https://your-domain.com/login` -> HTTP `200` HTML with styled CSS from `/build/assets/`
   - `GET https://your-domain.com/.env` -> HTTP `403` Forbidden
   - Delete `public/cpanel-install.php` if installation was already completed.
   - Delete the temporary extraction folder (`~/patch-tmp/`).

## Rollback
Restore the pre-patch backup of `saas-platform/` from Step 1 via cPanel File Manager.
