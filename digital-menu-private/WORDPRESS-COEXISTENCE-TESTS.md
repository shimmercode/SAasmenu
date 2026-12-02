# WordPress Coexistence Tests

**Date:** 2026-12-01  
**Status:** READY FOR EXECUTION

---

## Architecture

```
public_html/
├── .htaccess              ← WordPress (NOT modified by this app)
├── index.php              ← WordPress
├── wp-admin/              ← WordPress
├── wp-content/            ← WordPress
├── wp-includes/           ← WordPress
│
├── app/                   ← Digital Menu Dashboard
│   ├── .htaccess          ← App routing
│   ├── index.php          ← App front controller
│   └── assets/            ← CSS, JS
│
└── menu/                  ← Digital Menu Public
    ├── .htaccess          ← Menu routing
    └── index.php          ← Menu front controller
```

---

## Key Principle

The Digital Menu SaaS operates in **two subdirectories only** (`/app/` and `/menu/`). It never modifies:
- WordPress root `.htaccess`
- WordPress PHP files
- WordPress database tables
- WordPress authentication
- WordPress plugins or themes

---

## Test Cases

### WP-01: WordPress Homepage Unchanged
| Field | Value |
|-------|-------|
| **Precondition** | WordPress installed and working at domain root |
| **Steps** | 1. Visit https://domain.com/<br>2. Check page loads normally |
| **Expected** | WordPress homepage renders normally |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### WP-02: WordPress Admin Unchanged
| Field | Value |
|-------|-------|
| **Precondition** | WordPress installed |
| **Steps** | 1. Visit https://domain.com/wp-admin/<br>2. Login with WordPress credentials |
| **Expected** | WordPress admin works normally |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### WP-03: WordPress Permalinks Work
| Field | Value |
|-------|-------|
| **Precondition** | WordPress with permalinks enabled |
| **Steps** | 1. Visit an existing WordPress page/post URL |
| **Expected** | Page loads normally |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### WP-04: WordPress Static Assets Load
| Field | Value |
|-------|-------|
| **Precondition** | WordPress installed |
| **Steps** | 1. Visit WordPress page<br>2. Check CSS/JS/images load |
| **Expected** | All WordPress assets load correctly |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### WP-05: App Login Does Not Intercept WordPress
| Field | Value |
|-------|-------|
| **Precondition** | Both apps deployed |
| **Steps** | 1. Visit https://domain.com/app/login |
| **Expected** | Digital Menu login form (NOT WordPress) |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### WP-06: App CSS Does Not Affect WordPress
| Field | Value |
|-------|-------|
| **Precondition** | Both apps deployed |
| **Steps** | 1. Visit WordPress homepage<br>2. Inspect CSS loaded |
| **Expected** | Only WordPress CSS loaded, no dashboard.css |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### WP-07: App Routes Don't Conflict with WordPress
| Field | Value |
|-------|
| **Precondition** | Both apps deployed |
| **Steps** | 1. Visit https://domain.com/about-us/ (WordPress page)<br>2. Visit https://domain.com/app/dashboard (App route) |
| **Expected** | WordPress page renders normally; App dashboard loads |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### WP-08: Menu Routes Don't Conflict with WordPress
| Field | Value |
|-------|-------|
| **Precondition** | Both apps deployed |
| **Steps** | 1. Visit https://domain.com/menu/{slug} |
| **Expected** | Digital Menu renders (NOT WordPress) |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### WP-09: WordPress Upload Directory Unaffected
| Field | Value |
|-------|-------|
| **Precondition** | WordPress installed |
| **Steps** | 1. Visit https://domain.com/wp-content/uploads/ |
| **Expected** | WordPress uploads accessible, app uploads separate |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### WP-10: Session Isolation
| Field | Value |
|-------|-------|
| **Precondition** | Logged into WordPress admin |
| **Steps** | 1. Open Digital Menu app<br>2. Check that WordPress session doesn't auto-login to app |
| **Expected** | App has separate session, no auto-login |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### WP-11: WordPress .htaccess Not Modified
| Field | Value |
|-------|-------|
| **Precondition** | WordPress installed |
| **Steps** | 1. Compare root .htaccess before and after app deployment |
| **Expected** | Root .htaccess unchanged |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### WP-12: Database Independence
| Field | Value |
|-------|-------|
| **Precondition** | Both apps deployed |
| **Steps** | 1. Check WordPress database tables<br>2. Check app database |
| **Expected** | Separate databases OR separate table prefixes, no overlap |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## Conflict Resolution Guide

### If WordPress Routes Are Broken

**Symptom:** WordPress pages return 404 after app deployment.

**Cause:** App `.htaccess` in subdirectory is not self-contained.

**Fix:** Verify `public_html/app/.htaccess` and `public_html/menu/.htaccess` have `RewriteBase` set correctly and don't use `RewriteRule ^(.*)$` patterns that match parent paths.

### If App Routes Are Broken

**Symptom:** /app/login returns WordPress 404.

**Cause:** WordPress `.htaccess` is catching all routes.

**Fix:** WordPress `.htaccess` should have `RewriteCond %{REQUEST_URI} !^/app/` and `RewriteCond %{REQUEST_URI} !^/menu/` before its catch-all rule. If you cannot modify WordPress `.htaccess`, the subdirectory `.htaccess` files should handle routing independently (which they do with `RewriteBase`).

### If Styles Conflict

**Symptom:** WordPress styles broken when app is active.

**Cause:** App CSS leaking into WordPress.

**Fix:** App CSS is scoped to `body.dashboard` class, so it should not affect WordPress. If conflict occurs, check that WordPress pages don't accidentally include `dashboard.css`.

---

## Deployment Rules

1. **NEVER** modify `public_html/.htaccess` (WordPress root)
2. **NEVER** modify WordPress PHP files
3. **NEVER** share database tables between apps
4. **ALWAYS** use separate database for Digital Menu
5. **ALWAYS** test WordPress functionality after deploying app
6. **ALWAYS** keep app in subdirectories only (/app/, /menu/)
