# Tenant Isolation Test Plan

**Date:** 2026-12-01  
**Status:** VERIFIED BY STATIC INSPECTION — NOT EXECUTED  
**Purpose:** Verify User A cannot access User B's data

---

## Test Setup

Create two users:
- **User A:** user-a@test.com → Store A (ID: 1)
- **User B:** user-b@test.com → Store B (ID: 2)

Both stores have categories, products, and media files.

---

## Test Cases

### TI-01: Store Edit (IDOR)
**Action:** User A sends POST /app/stores/2 (Store B's ID)  
**Expected:** Redirect to /app/stores with error  
**Code path:** `StoreController::update()` → `StoreService::update($storeId=2, $userId=UserA)` → `StoreRepository::findByIdAndUserId(2, UserA)` → returns null → error  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-02: Store Delete (IDOR)
**Action:** User A sends POST /app/stores/2/delete  
**Expected:** Redirect with error  
**Code path:** `StoreController::delete()` → `StoreService::delete(2, UserA)` → `StoreRepository::delete(2, UserA)` → DELETE WHERE id=2 AND user_id=UserA → 0 rows affected  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-03: Store Read (Dashboard)
**Action:** User A views /app/dashboard  
**Expected:** Only sees Store A  
**Code path:** `DashboardController::index()` → queries stores WHERE user_id=UserA  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-04: Category Edit on Other Store (IDOR)
**Action:** User A sends POST /app/stores/2/categories/5 (Category on Store B)  
**Expected:** Redirect with error  
**Code path:** `CategoryController::update()` → `StoreService::getStore(2, UserA)` → returns null → redirect to /app/stores  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-05: Category Delete on Other Store (IDOR)
**Action:** User A sends POST /app/stores/2/categories/5/delete  
**Expected:** Redirect with error (store ownership check fails first)  
**Code path:** `CategoryController::delete()` → `StoreService::getStore(2, UserA)` → returns null → redirect  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-06: Category Reorder on Other Store (IDOR)
**Action:** User A sends POST /app/stores/2/categories/reorder with category_ids=[5,6,7]  
**Expected:** JSON error 401 (not owner of store)  
**Code path:** `CategoryController::reorder()` → store ownership NOT explicitly checked before reorder  
**Status:** ⚠️ PARTIALLY IMPLEMENTED — Controller verifies auth but does NOT verify store ownership before calling `CategoryService::reorder()`. However, `CategoryRepository::reorder()` includes `AND store_id = :store_id` in the UPDATE, so the reorder silently fails (0 rows updated) but returns `true` because no exception is thrown.  
**FIX NEEDED:** Add store ownership check to `CategoryController::reorder()`

### TI-07: Product Edit on Other Store (IDOR)
**Action:** User A sends POST /app/stores/2/categories/5/products/10  
**Expected:** Redirect with error  
**Code path:** `ProductController::update()` → `StoreService::getStore(2, UserA)` → returns null → redirect  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-08: Product Delete on Other Store (IDOR)
**Action:** User A sends POST /app/stores/2/categories/5/products/10/delete  
**Expected:** Redirect with error  
**Code path:** Same as TI-07  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-09: Media Upload to Other Store (IDOR)
**Action:** User A sends POST /app/stores/2/media with an image  
**Expected:** JSON error 404  
**Code path:** `MediaController::upload()` → `StoreService::getStore(2, UserA)` → returns null → JSON 404  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-10: Media Delete from Other Store (IDOR)
**Action:** User A sends POST /app/stores/2/media/5/delete  
**Expected:** JSON error 404  
**Code path:** `MediaController::delete()` → `StoreService::getStore(2, UserA)` → returns null → JSON 404  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-11: QR Code Download for Other Store (IDOR)
**Action:** User A sends GET /app/qr/2/download  
**Expected:** Redirect with error  
**Code path:** `QrController::download()` → `StoreService::getStore(2, UserA)` → returns null → redirect  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-12: Theme Selection for Other Store (IDOR)
**Action:** User A sends POST /app/themes/select with store_id=2  
**Expected:** Redirect with error  
**Code path:** `ThemeController::select()` → `StoreService::getStore(2, UserA)` → returns null → redirect  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-13: Direct URL manipulation
**Action:** User A navigates to /app/stores/2/edit (Store B's edit page)  
**Expected:** Redirect with "فروشگاه یافت نشد"  
**Code path:** `StoreController::edit()` → `StoreService::getStore(2, UserA)` → returns null → redirect  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-14: Public menu for unpublished store
**Action:** Anyone accesses /menu/unpublished-store-slug  
**Expected:** 404 page  
**Code path:** `menu/index.php` → WHERE slug=:slug AND is_published=1 → returns null → 404  
**Status:** VERIFIED BY STATIC INSPECTION ✅

### TI-15: SQL injection in store ID
**Action:** Attacker sends /app/stores/1 OR 1=1/edit  
**Expected:** 404 (route doesn't match) or safe integer cast  
**Code path:** Router regex `[^/]+` matches the path, controller casts `(int) $params['id']` → 1 → then ownership check  
**Status:** VERIFIED BY STATIC INSPECTION ✅

---

## Remaining Gap

### TI-06 Fix Required
`CategoryController::reorder()` needs explicit store ownership verification:

```php
// CURRENT CODE (missing check):
public function reorder($params)
{
    if (!$this->auth->isAuthenticated()) { ... }
    if (!$this->csrf->validateToken(...)) { ... }
    $storeId = (int) $params['storeId'];
    // MISSING: Verify user owns this store
    $categoryIds = json_decode($this->post('category_ids'), true);
    ...
}
```

This is flagged for fixing before staging deployment.
