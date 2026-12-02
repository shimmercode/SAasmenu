# Staging Test Plan

**Date:** 2026-12-01  
**Status:** READY FOR EXECUTION on staging server

---

## Pre-requisites

- [ ] cPanel hosting with PHP 7.4+ and MySQL 5.7+
- [ ] Application deployed per CPANEL-STAGING-PACKAGE.md
- [ ] Database imported per STAGING-DATABASE-GUIDE.md
- [ ] diagnostics.php checked — all requirements pass
- [ ] diagnostics.php DELETED after testing

---

## A. Installation and Configuration

### A-01: Environment Diagnostics
| Field | Value |
|-------|-------|
| **Precondition** | diagnostics.php uploaded |
| **Steps** | 1. Visit https://domain.com/diagnostics.php<br>2. Login with admin/CHANGE_ME_NOW<br>3. Review all checks |
| **Expected** | All critical checks show ✅ Pass |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### A-02: Delete Diagnostics File
| Field | Value |
|-------|-------|
| **Precondition** | Diagnostics passed |
| **Steps** | 1. Delete diagnostics.php from server |
| **Expected** | File no longer accessible |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### A-03: Application Entry Point
| Field | Value |
|-------|-------|
| **Precondition** | Application deployed |
| **Steps** | 1. Visit https://domain.com/app/login |
| **Expected** | Login form displays in Persian (RTL) |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## B. Authentication

### B-01: User Registration
| Field | Value |
|-------|-------|
| **Precondition** | Login page visible |
| **Steps** | 1. Click "ثبت‌نام کنید"<br>2. Fill: Name="Test User", Email="test@test.local", Password="Test@1234", Confirm password<br>3. Submit |
| **Expected** | Redirected to dashboard, logged in |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### B-02: Duplicate Email Rejection
| Field | Value |
|-------|-------|
| **Precondition** | Registered with test@test.local |
| **Steps** | 1. Logout<br>2. Register again with same email |
| **Expected** | Error message about existing email |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### B-03: Login with Correct Credentials
| Field | Value |
|-------|-------|
| **Precondition** | User registered |
| **Steps** | 1. Logout<br>2. Login with correct email/password |
| **Expected** | Redirected to dashboard |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### B-04: Login with Wrong Password
| Field | Value |
|-------|-------|
| **Precondition** | User registered |
| **Steps** | 1. Logout<br>2. Login with correct email, wrong password |
| **Expected** | Error message "Invalid email or password" |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### B-05: Session Persistence
| Field | Value |
|-------|-------|
| **Precondition** | Logged in |
| **Steps** | 1. Navigate to dashboard<br>2. Refresh page<br>3. Navigate to stores page |
| **Expected** | Remains logged in across page loads |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### B-06: Logout
| Field | Value |
|-------|-------|
| **Precondition** | Logged in |
| **Steps** | 1. Click logout link |
| **Expected** | Redirected to login page, session cleared |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## C. Store Management

### C-01: Create Store
| Field | Value |
|-------|-------|
| **Precondition** | Logged in, on dashboard |
| **Steps** | 1. Click "ایجاد فروشگاه"<br>2. Fill: Name="Test Restaurant", description, phone, email<br>3. Submit |
| **Expected** | Redirected to store edit page |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### C-02: Store Slug Generated
| Field | Value |
|-------|-------|
| **Precondition** | Store created |
| **Steps** | 1. Check store edit page URL and slug |
| **Expected** | Slug is URL-safe (alphanumeric, hyphens) |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### C-03: Edit Store Settings
| Field | Value |
|-------|-------|
| **Precondition** | Store exists |
| **Steps** | 1. Change store name<br>2. Toggle "انتشار منو"<br>3. Save |
| **Expected** | Changes saved, flash message shown |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### C-04: Delete Store
| Field | Value |
|-------|-------|
| **Precondition** | Store exists |
| **Steps** | 1. Click delete button<br>2. Confirm |
| **Expected** | Store deleted, redirected to store list |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## D. Category Management

### D-01: Create Category
| Field | Value |
|-------|-------|
| **Precondition** | Store exists, on categories page |
| **Steps** | 1. Click "+ دسته‌بندی جدید"<br>2. Fill name, description<br>3. Submit |
| **Expected** | Category created, shown in list |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### D-02: Toggle Category Visibility
| Field | Value |
|-------|-------|
| **Precondition** | Category exists |
| **Steps** | 1. Uncheck "قابل مشاهده"<br>2. Save |
| **Expected** | Category hidden from public menu |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### D-03: Delete Category
| Field | Value |
|-------|-------|
| **Precondition** | Category exists |
| **Steps** | 1. Delete category |
| **Expected** | Category and products removed |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## E. Product Management

### E-01: Create Product
| Field | Value |
|-------|-------|
| **Precondition** | Category exists, on products page |
| **Steps** | 1. Click "+ محصول جدید"<br>2. Fill: name, description, price<br>3. Submit |
| **Expected** | Product created, shown in list |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### E-02: Product Image Upload
| Field | Value |
|-------|-------|
| **Precondition** | Product form visible |
| **Steps** | 1. Select JPEG image file<br>2. Submit form |
| **Expected** | Image uploaded, displayed in product |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### E-03: Reject Invalid Upload
| Field | Value |
|-------|-------|
| **Precondition** | Product form visible |
| **Steps** | 1. Try to upload .php file renamed to .jpg |
| **Expected** | Upload rejected |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### E-04: Toggle Product Availability
| Field | Value |
|-------|-------|
| **Precondition** | Product exists |
| **Steps** | 1. Uncheck "موجود"<br>2. Save |
| **Expected** | Product hidden from public menu (if show_unavailable=0) |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## F. Theme Selection

### F-01: View Theme Gallery
| Field | Value |
|-------|-------|
| **Precondition** | Store exists |
| **Steps** | 1. Navigate to /app/themes |
| **Expected** | Theme gallery shows 13 themes |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### F-02: Select Theme for Store
| Field | Value |
|-------|-------|
| **Precondition** | Theme gallery visible |
| **Steps** | 1. Select store from dropdown<br>2. Click "انتخاب این قالب" on a theme |
| **Expected** | Theme selected, flash message shown |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### F-03: Theme Persists
| Field | Value |
|-------|-------|
| **Precondition** | Theme selected |
| **Steps** | 1. Refresh page<br>2. Check public menu |
| **Expected** | Same theme still selected, public menu uses it |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## G. QR Code Generation

### G-01: View QR Page
| Field | Value |
|-------|-------|
| **Precondition** | Store exists and published |
| **Steps** | 1. Navigate to /app/qr |
| **Expected** | QR code displayed for each published store |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### G-02: Download QR PNG
| Field | Value |
|-------|-------|
| **Precondition** | QR code visible |
| **Steps** | 1. Click "دانلود PNG" |
| **Expected** | PNG file downloads |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### G-03: Download QR SVG
| Field | Value |
|-------|-------|
| **Precondition** | QR code visible |
| **Steps** | 1. Click "دانلود SVG" |
| **Expected** | SVG file downloads |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### G-04: QR Code Scannability ⭐ CRITICAL
| Field | Value |
|-------|-------|
| **Precondition** | QR PNG downloaded |
| **Steps** | 1. Open PNG on screen<br>2. Scan with phone camera<br>3. Scan with QR Scanner app #1<br>4. Scan with QR Scanner app #2 |
| **Expected** | All scanners decode correct URL: https://domain.com/menu/{slug} |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## H. Public Menu

### H-01: Public Menu Renders
| Field | Value |
|-------|-------|
| **Precondition** | Store published with categories/products |
| **Steps** | 1. Visit /menu/{slug} |
| **Expected** | Menu renders with store name, categories, products |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### H-02: Hidden Categories Excluded
| Field | Value |
|-------|-------|
| **Precondition** | Store has hidden category |
| **Steps** | 1. Visit public menu |
| **Expected** | Hidden categories not shown |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### H-03: Unavailable Products Excluded
| Field | Value |
|-------|-------|
| **Precondition** | Store has show_unavailable=0, products unavailable |
| **Steps** | 1. Visit public menu |
| **Expected** | Unavailable products not shown |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### H-04: Unpublished Store Returns 404
| Field | Value |
|-------|-------|
| **Precondition** | Store is_published=0 |
| **Steps** | 1. Visit /menu/{slug} |
| **Expected** | 404 page displayed |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### H-05: Persian Text and RTL
| Field | Value |
|-------|-------|
| **Precondition** | Store with Persian content |
| **Steps** | 1. Visit public menu |
| **Expected** | Text in Persian, layout RTL, prices with Persian digits |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## I. Mobile Responsiveness

### I-01: Dashboard Mobile View
| Field | Value |
|-------|-------|
| **Precondition** | Logged in |
| **Steps** | 1. Resize browser to 375px width |
| **Expected** | Layout adapts, no horizontal overflow |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### I-02: Public Menu Mobile View
| Field | Value |
|-------|-------|
| **Precondition** | Public menu visible |
| **Steps** | 1. Resize browser to 375px, 768px, 1024px |
| **Expected** | Grid adapts: 2 cols → 3 cols → 5 cols |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## J. Error Handling

### J-01: Invalid URL Returns 404
| Field | Value |
|-------|-------|
| **Precondition** | Logged in |
| **Steps** | 1. Visit /app/nonexistent |
| **Expected** | 404 response |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### J-02: Unauthenticated Access Redirects
| Field | Value |
|-------|-------|
| **Precondition** | Logged out |
| **Steps** | 1. Visit /app/dashboard |
| **Expected** | Redirected to login |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### J-03: Database Error Handled
| Field | Value |
|-------|-------|
| **Precondition** | N/A |
| **Steps** | 1. Temporarily set wrong DB password in config<br>2. Visit app |
| **Expected** | "Database connection error" (not stack trace) |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## K. Tenant Isolation (Cross-Account)

### K-01: User A Cannot Edit User B's Store
| Field | Value |
|-------|-------|
| **Precondition** | User A logged in, knows User B's store ID |
| **Steps** | 1. Visit /app/stores/{B's store ID}/edit |
| **Expected** | "فروشگاه یافت نشد" + redirect |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### K-02: User A Cannot Submit to User B's Store
| Field | Value |
|-------|-------|
| **Precondition** | User A logged in |
| **Steps** | 1. POST to /app/stores/{B's store ID} via devtools |
| **Expected** | Redirect to stores with error |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### K-03: User A Cannot Delete User B's Category
| Field | Value |
|-------|-------|
| **Precondition** | User A logged in |
| **Steps** | 1. POST to /app/stores/{B's store ID}/categories/{B's cat ID}/delete |
| **Expected** | Redirect with error |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### K-04: User A Cannot Access User B's QR
| Field | Value |
|-------|-------|
| **Precondition** | User A logged in |
| **Steps** | 1. Visit /app/qr/{B's store ID}/download |
| **Expected** | Redirect with error |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### K-05: User A Cannot Upload to User B's Store
| Field | Value |
|-------|-------|
| **Precondition** | User A logged in |
| **Steps** | 1. POST image to /app/stores/{B's store ID}/media |
| **Expected** | JSON error 404 |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## L. WordPress Coexistence

### L-01: WordPress Homepage Accessible
| Field | Value |
|-------|-------|
| **Precondition** | WordPress installed at root |
| **Steps** | 1. Visit https://domain.com/ |
| **Expected** | WordPress homepage loads |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### L-02: WordPress Admin Accessible
| Field | Value |
|-------|-------|
| **Precondition** | WordPress installed |
| **Steps** | 1. Visit https://domain.com/wp-admin/ |
| **Expected** | WordPress admin login |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### L-03: App Dashboard Does Not Conflict
| Field | Value |
|-------|-------|
| **Precondition** | Both apps deployed |
| **Steps** | 1. Visit https://domain.com/app/login |
| **Expected** | App login (not WordPress) |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

### L-04: Public Menu Does Not Conflict
| Field | Value |
|-------|-------|
| **Precondition** | Both apps deployed |
| **Steps** | 1. Visit https://domain.com/menu/{slug} |
| **Expected** | Digital menu (not WordPress) |
| **Actual** | |
| **Result** | ☐ Pass ☐ Fail |

---

## Test Summary

| Section | Tests | Pass | Fail | Skip |
|---------|-------|------|------|------|
| A. Installation | 3 | | | |
| B. Authentication | 6 | | | |
| C. Store Management | 4 | | | |
| D. Category Management | 3 | | | |
| E. Product Management | 4 | | | |
| F. Theme Selection | 3 | | | |
| G. QR Code | 4 | | | |
| H. Public Menu | 5 | | | |
| I. Mobile | 2 | | | |
| J. Error Handling | 3 | | | |
| K. Tenant Isolation | 5 | | | |
| L. WordPress | 4 | | | |
| **TOTAL** | **46** | | | |

---

## Post-Test Actions

If all tests pass:
- [ ] Set `app_debug => false` in config
- [ ] Change demo passwords if applicable
- [ ] Verify HTTPS on all pages
- [ ] Mark MVP as staging-validated

If any critical test fails:
- [ ] Document failure details
- [ ] Fix and re-test
- [ ] Do NOT proceed to production
