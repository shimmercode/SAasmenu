# cPanel Requirements Checklist

**Date:** 2026-12-01  
**Status:** VERIFIED BY STATIC INSPECTION

---

## PHP Version & Extensions

| Requirement | Status | Details |
|-------------|--------|---------|
| PHP 7.4+ | REQUIRED | Code verified for PHP 7.4 compatibility |
| PDO MySQL | REQUIRED | All DB access via PDO |
| GD Library | REQUIRED (for QR PNG + image re-encoding) | QR PNG generation + image upload re-encoding |
| Fileinfo | REQUIRED | Server-side MIME type detection |
| Mbstring | REQUIRED | `mb_strlen()`, `mb_substr()` in helpers |
| JSON | REQUIRED | JSON encode/decode for settings |
| Session | REQUIRED | User authentication |
| OpenSSL | OPTIONAL | For HTTPS (server-level, not PHP) |
| cURL | NOT REQUIRED | No external API calls |
| Zip | NOT REQUIRED | Deployment via File Manager |

---

## PHP Syntax Compliance (PHP 7.4)

| PHP 8+ Feature | Used? | Status |
|----------------|-------|--------|
| Typed properties (`private int $x`) | ❌ Not used | ✅ Compliant |
| Arrow functions (`fn() =>`) | ❌ Not used | ✅ Compliant |
| Match expressions | ❌ Not used | ✅ Compliant |
| Named arguments | ❌ Not used | ✅ Compliant |
| Nullsafe operator (`?->`) | ❌ Not used | ✅ Compliant |
| Union types (`int\|string`) | ❌ Not used | ✅ Compliant |
| Constructor property promotion | ❌ Not used | ✅ Compliant |
| Enums | ❌ Not used | ✅ Compliant |
| Readonly properties | ❌ Not used | ✅ Compliant |
| Fiber | ❌ Not used | ✅ Compliant |
| `intdiv()` (PHP 7.0+) | ✅ Used in QR generator | ✅ Compliant |

---

## Apache Requirements

| Requirement | Status | Details |
|-------------|--------|---------|
| mod_rewrite | REQUIRED | URL routing via .htaccess |
| AllowOverride | REQUIRED | .htaccess must be honored |
| WordPress coexistence | VERIFIED | Subdirectory .htaccess files don't conflict |

---

## Database Requirements

| Requirement | Status | Details |
|-------------|--------|---------|
| MySQL 5.7+ or MariaDB 10.3+ | REQUIRED | InnoDB, utf8mb4, foreign keys |
| InnoDB engine | REQUIRED | All tables use InnoDB |
| utf8mb4 charset | REQUIRED | Full Unicode support |
| Foreign key support | REQUIRED | CASCADE deletes |

---

## Directory Structure & Permissions

| Path | Required Permission | Purpose |
|------|-------------------|---------|
| `digital-menu-private/` | 755 (read by web server) | Private code |
| `digital-menu-private/storage/` | 755, writable | Application data |
| `digital-menu-private/storage/uploads/` | 755, writable | User uploads |
| `digital-menu-private/storage/cache/` | 755, writable | Cache files |
| `digital-menu-private/storage/logs/` | 755, writable | Error logs |
| `digital-menu-private/storage/sessions/` | 755, writable | Session files |
| `public_html/` | 755 | Public web root |
| `public_html/app/` | 755 | Dashboard entry point |
| `public_html/menu/` | 755 | Public menu entry point |

---

## PHP Configuration (php.ini)

| Setting | Recommended Value | Reason |
|---------|-------------------|--------|
| `upload_max_filesize` | 10M | Image uploads up to 5MB + overhead |
| `post_max_size` | 12M | Form posts with file uploads |
| `memory_limit` | 128M | Image processing with GD |
| `max_execution_time` | 30 | Reasonable for most operations |
| `file_uploads` | On | Required for image uploads |
| `session.gc_maxlifetime` | 7200 | Matches app session_lifetime |
| `display_errors` | Off (production) | Security — errors go to log |
| `log_errors` | On | Debugging capability |
| `error_log` | (set path) | Where errors are logged |

---

## HTTPS Requirements

| Requirement | Status | Details |
|-------------|--------|---------|
| SSL certificate | REQUIRED | Session cookies have `secure` flag when HTTPS detected |
| HTTPS redirect | RECOMMENDED | Prevents session hijacking over HTTP |
| HSTS | RECOMMENDED | Additional security layer |

---

## WordPress Coexistence

| Concern | Status | Notes |
|---------|--------|-------|
| Root .htaccess | ✅ NOT MODIFIED | Application only modifies `/app/` and `/menu/` subdirectories |
| WordPress database | ✅ INDEPENDENT | Uses separate database/tables |
| WordPress PHP files | ✅ INDEPENDENT | No shared code |
| URL routing | ✅ COMPATIBLE | Subdirectory `.htaccess` files take precedence |
| Session conflicts | ✅ COMPATIBLE | Custom session name `digital_menu_session` |

---

## Deployment Steps Summary

1. ✅ Upload ZIP via cPanel File Manager
2. ✅ Extract to document root
3. ✅ Create MySQL database via cPanel
4. ✅ Import `database/schema.sql` via phpMyAdmin
5. ✅ Edit `config/config.php` with DB credentials
6. ✅ Create storage directories with 755 permissions
7. ✅ Verify PHP extensions (PDO, GD, Fileinfo, Mbstring)
8. ✅ Visit `/app/login` — should see login page
9. ✅ Register account
10. ✅ Create first store
11. ✅ Test full workflow

---

## Not Required

| Item | Status | Reason |
|------|--------|--------|
| SSH access | NOT REQUIRED | All operations via File Manager + phpMyAdmin |
| Node.js | NOT REQUIRED | Pure PHP application |
| Composer | NOT REQUIRED | No dependencies — self-contained |
| Docker | NOT REQUIRED | Direct cPanel deployment |
| Redis | NOT REQUIRED | No caching layer |
| PM2 | NOT REQUIRED | No persistent processes |
| Cron jobs | NOT REQUIRED | No scheduled tasks in MVP |

---

## Compatibility Confirmed

- ✅ PHP 7.4 (all code reviewed)
- ✅ MySQL 5.7+ (standard InnoDB + utf8mb4)
- ✅ Apache 2.4+ (mod_rewrite)
- ✅ cPanel shared hosting
- ✅ WordPress coexistence
- ✅ No external API dependencies
- ✅ No persistent background processes
- ✅ No SSH required for deployment or operation
