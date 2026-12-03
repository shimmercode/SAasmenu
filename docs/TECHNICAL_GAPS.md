# Technical Gaps Analysis — Phase 00

**Date:** 2026-12-01  
**Priority:** Critical gaps must be addressed before production

---

## Executive Summary

This document identifies **critical technical gaps** between the current implementation and a production-ready Digital QR Menu SaaS.

**Gap severity levels:**
- 🔴 **Critical** — Blocks core functionality
- 🟠 **High** — Major feature missing
- 🟡 **Medium** — Important but not blocking
- 🟢 **Low** — Nice to have

---

## 1. Multi-Tenancy — 🔴 CRITICAL GAP

### Current State
- **0 references** to `tenant_id` in entire codebase
- No tenant model
- No tenant resolver
- No tenant-aware queries
- No tenant isolation tests

### Required Implementation

**Database:**
```sql
CREATE TABLE tenants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subdomain VARCHAR(63) UNIQUE NOT NULL,
    custom_domain VARCHAR(255) NULL,
    status ENUM('active','suspended','pending') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add tenant_id to all existing tables
ALTER TABLE users ADD COLUMN tenant_id INT;
ALTER TABLE stores ADD COLUMN tenant_id INT;
ALTER TABLE categories ADD COLUMN tenant_id INT;
ALTER TABLE products ADD COLUMN tenant_id INT;
-- ... etc
```

**Backend:**
```php
// app/Core/Http/TenantResolver.php
class TenantResolver {
    public function resolve(Request $request): ?Tenant {
        $host = $request->getHost();
        $subdomain = $this->extractSubdomain($host);
        return Tenant::where('subdomain', $subdomain)->first();
    }
}

// app/Middleware/TenantMiddleware.php
class TenantMiddleware {
    public function handle($request, $next) {
        $tenant = $this->resolver->resolve($request);
        if (!$tenant) abort(404);
        
        app()->instance('tenant', $tenant);
        DB::setDefaultTenant($tenant->id);
        
        return $next($request);
    }
}
```

**Tests:**
```php
// tests/Feature/TenantIsolationTest.php
class TenantIsolationTest extends TestCase {
    public function test_tenant_a_cannot_see_tenant_b_products() {
        // Create tenant A and B
        // Create product for tenant B
        // Login as tenant A
        // Assert product is not visible
    }
}
```

**Effort:** 2-3 weeks  
**Priority:** 🔴 MUST DO FIRST

---

## 2. Subscription & Billing — 🔴 CRITICAL GAP

### Current State
- No subscription tables
- No billing logic
- No payment gateway
- No invoice generation
- No pricing management

### Required Implementation

**Database:**
```sql
CREATE TABLE plans (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    price_monthly DECIMAL(10,2) NOT NULL,
    price_yearly DECIMAL(10,2) NOT NULL,
    features JSON NOT NULL,
    limits JSON NOT NULL,
    is_active BOOLEAN DEFAULT TRUE
);

CREATE TABLE subscriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    plan_id INT NOT NULL,
    status ENUM('pending','active','expired','cancelled','suspended') DEFAULT 'pending',
    started_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    cancelled_at TIMESTAMP NULL,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id),
    FOREIGN KEY (plan_id) REFERENCES plans(id)
);

CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    subscription_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'IRR',
    status ENUM('pending','completed','failed','refunded') DEFAULT 'pending',
    gateway VARCHAR(50) NOT NULL,
    transaction_id VARCHAR(255) NULL,
    paid_at TIMESTAMP NULL,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id)
);
```

**Backend:**
```php
// app/Services/SubscriptionService.php
class SubscriptionService {
    public function createSubscription(Tenant $tenant, Plan $plan): Subscription {
        // Create subscription record
        // Set status to pending
        // Return subscription
    }
    
    public function activateSubscription(Subscription $subscription): void {
        $subscription->status = 'active';
        $subscription->started_at = now();
        $subscription->expires_at = now()->addMonth();
        $subscription->save();
    }
    
    public function checkExpiry(): void {
        $expired = Subscription::where('expires_at', '<', now())
            ->where('status', 'active')
            ->get();
        
        foreach ($expired as $sub) {
            $sub->status = 'expired';
            $sub->save();
        }
    }
}

// app/Services/PaymentService.php
class PaymentService {
    public function createPaymentIntent(Subscription $subscription): PaymentIntent {
        // Generate payment URL
        // Create payment record
        // Return payment intent
    }
    
    public function verifyPayment(Payment $payment): bool {
        // Call gateway API
        // Verify transaction
        // Update payment status
        // Activate subscription if successful
    }
}
```

**Payment Gateway:**
```php
// app/PaymentGateways/GatewayInterface.php
interface GatewayInterface {
    public function createPayment(array $data): PaymentResponse;
    public function verify(string $transactionId): VerificationResponse;
    public function getCallbackUrl(): string;
}

// app/PaymentGateways/ZarinpalGateway.php
class ZarinpalGateway implements GatewayInterface {
    // Zarinpal implementation
}

// app/PaymentGateways/IdpayGateway.php
class IdpayGateway implements GatewayInterface {
    // IDPay implementation
}
```

**Cron Job:**
```bash
# Check subscription expiry every hour
0 * * * * php /path/to/artisan subscriptions:check-expiry
```

**Effort:** 2-3 weeks  
**Priority:** 🔴 MUST DO

---

## 3. Domain Management — 🟠 HIGH GAP

### Current State
- No domain tables
- No subdomain routing
- No custom domain support
- No DNS verification

### Required Implementation

**Database:**
```sql
CREATE TABLE domains (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    domain VARCHAR(255) NOT NULL,
    type ENUM('subdomain','custom') NOT NULL,
    status ENUM('pending','verified','failed') DEFAULT 'pending',
    ssl_status ENUM('pending','active','expired') DEFAULT 'pending',
    verified_at TIMESTAMP NULL,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id),
    UNIQUE KEY unique_domain (domain)
);
```

**Backend:**
```php
// app/Services/DomainService.php
class DomainService {
    public function createSubdomain(Tenant $tenant): Domain {
        $subdomain = $this->generateUniqueSubdomain($tenant);
        return Domain::create([
            'tenant_id' => $tenant->id,
            'domain' => $subdomain . '.platform.com',
            'type' => 'subdomain',
            'status' => 'verified'
        ]);
    }
    
    public function addCustomDomain(Tenant $tenant, string $domain): Domain {
        $domainRecord = Domain::create([
            'tenant_id' => $tenant->id,
            'domain' => $domain,
            'type' => 'custom',
            'status' => 'pending'
        ]);
        
        $this->verifyDns($domainRecord);
        
        return $domainRecord;
    }
    
    public function verifyDns(Domain $domain): bool {
        $records = dns_get_record($domain->domain, DNS_CNAME);
        // Check if CNAME points to platform
        // Update status
    }
}
```

**Apache Configuration:**
```apache
# Wildcard subdomain support
<VirtualHost *:80>
    ServerName *.platform.com
    ServerAlias *.platform.com
    DocumentRoot /var/www/public_html
    
    RewriteEngine On
    RewriteCond %{HTTP_HOST} ^([^.]+)\.platform\.com$
    RewriteRule ^(.*)$ /menu/$1 [L]
</VirtualHost>
```

**Effort:** 1-2 weeks  
**Priority:** 🟠 HIGH

---

## 4. Admin Panel — 🟠 HIGH GAP

### Current State
- No admin panel exists
- No super admin authentication
- No platform management UI

### Required Implementation

**Database:**
```sql
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL
);

INSERT INTO roles (name, slug) VALUES
('Super Admin', 'super-admin'),
('Customer', 'customer');

CREATE TABLE role_user (
    user_id INT NOT NULL,
    role_id INT NOT NULL,
    PRIMARY KEY (user_id, role_id)
);
```

**Backend:**
```php
// app/Http/Controllers/Admin/DashboardController.php
class AdminDashboardController extends Controller {
    public function index() {
        $stats = [
            'total_tenants' => Tenant::count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'revenue_this_month' => Payment::where('status', 'completed')
                ->whereMonth('paid_at', now()->month)
                ->sum('amount'),
        ];
        
        return view('admin.dashboard', compact('stats'));
    }
}

// app/Http/Controllers/Admin/TenantController.php
class AdminTenantController extends Controller {
    public function index() {
        $tenants = Tenant::with('subscription', 'domain')->paginate(20);
        return view('admin.tenants.index', compact('tenants'));
    }
    
    public function suspend(Tenant $tenant) {
        $tenant->status = 'suspended';
        $tenant->save();
        
        return redirect()->back()->with('success', 'Tenant suspended');
    }
}
```

**Frontend (Vue):**
```vue
<!-- resources/js/pages/admin/Dashboard.vue -->
<template>
    <AdminLayout>
        <div class="stats-grid">
            <StatCard title="Total Tenants" :value="stats.total_tenants" />
            <StatCard title="Active Subscriptions" :value="stats.active_subscriptions" />
            <StatCard title="Revenue" :value="formatCurrency(stats.revenue)" />
        </div>
    </AdminLayout>
</template>
```

**Pages needed:**
1. Admin Dashboard
2. Tenant Management
3. Subscription Management
4. Plan Management
5. Payment Management
6. Domain Management
7. Theme Management
8. Platform Settings

**Effort:** 3-4 weeks  
**Priority:** 🟠 HIGH

---

## 5. Customer Dashboard — 🟠 HIGH GAP

### Current State
- Only CSS/JS files exist
- No actual dashboard UI
- No Vue components
- No API integration

### Required Implementation

**Backend API:**
```php
// app/Http/Controllers/Api/DashboardController.php
class ApiDashboardController extends Controller {
    public function stats() {
        $tenant = auth()->user()->tenant;
        
        return response()->json([
            'categories_count' => $tenant->categories()->count(),
            'products_count' => $tenant->products()->count(),
            'storage_used' => $tenant->getStorageUsed(),
            'subscription' => $tenant->subscription,
        ]);
    }
}

// app/Http/Controllers/Api/CategoryController.php
class ApiCategoryController extends Controller {
    public function index() {
        $categories = auth()->user()->tenant->categories()
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();
        
        return response()->json($categories);
    }
    
    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);
        
        $category = auth()->user()->tenant->categories()->create($validated);
        
        return response()->json($category, 201);
    }
}
```

**Frontend (Vue):**
```vue
<!-- resources/js/pages/dashboard/Dashboard.vue -->
<template>
    <DashboardLayout>
        <div class="dashboard-grid">
            <StatCard title="Categories" :value="stats.categories_count" />
            <StatCard title="Products" :value="stats.products_count" />
            <StatCard title="Storage" :value="formatBytes(stats.storage_used)" />
        </div>
        
        <CategoryList :categories="categories" />
        <QuickActions />
    </DashboardLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import axios from 'axios'

const stats = ref({})
const categories = ref([])

onMounted(async () => {
    const { data } = await axios.get('/api/dashboard/stats')
    stats.value = data
    
    const { data: cats } = await axios.get('/api/categories')
    categories.value = cats
})
</script>
```

**Pages needed:**
1. Dashboard Overview
2. Restaurant Profile
3. Category Management
4. Product Management
5. Media Library
6. Theme Selection
7. QR Code Download
8. Domain Settings
9. Subscription Management

**Effort:** 3-4 weeks  
**Priority:** 🟠 HIGH

---

## 6. Vue/React Frontend — 🟠 HIGH GAP

### Current State
- No Vue or React components
- Only vanilla JavaScript in theme previews
- No component library
- No state management

### Required Implementation

**Install Vue:**
```bash
npm install vue@3 vue-router@4 pinia axios
npm install -D @vitejs/plugin-vue
```

**Vite Config:**
```typescript
// vite.config.ts
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
    plugins: [vue()],
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
})
```

**Component Library:**
```
resources/js/
├── components/
│   ├── ui/
│   │   ├── Button.vue
│   │   ├── Input.vue
│   │   ├── Modal.vue
│   │   ├── Card.vue
│   │   ├── Table.vue
│   │   └── Form.vue
│   ├── layout/
│   │   ├── Sidebar.vue
│   │   ├── Header.vue
│   │   └── Footer.vue
│   └── dashboard/
│       ├── StatCard.vue
│       ├── CategoryList.vue
│       └── ProductGrid.vue
├── composables/
│   ├── useAuth.ts
│   ├── useApi.ts
│   └── useNotification.ts
├── stores/
│   ├── auth.ts
│   └── tenant.ts
└── pages/
    ├── dashboard/
    └── admin/
```

**Effort:** 2-3 weeks  
**Priority:** 🟠 HIGH

---

## 7. Backend Tests — 🟡 MEDIUM GAP

### Current State
- No backend tests exist
- Only frontend unit tests
- No integration tests
- No tenant isolation tests

### Required Implementation

**Test Framework:**
```bash
composer require --dev phpunit/phpunit
composer require --dev mockery/mockery
```

**Test Structure:**
```
tests/
├── Unit/
│   ├── Services/
│   │   ├── AuthServiceTest.php
│   │   ├── SubscriptionServiceTest.php
│   │   └── PaymentServiceTest.php
│   └── Models/
│       ├── TenantTest.php
│       └── ProductTest.php
├── Feature/
│   ├── Auth/
│   │   ├── RegisterTest.php
│   │   └── LoginTest.php
│   ├── Dashboard/
│   │   ├── CategoryCrudTest.php
│   │   └── ProductCrudTest.php
│   └── Tenant/
│       └── TenantIsolationTest.php
└── Integration/
    ├── PaymentGatewayTest.php
    └── DomainVerificationTest.php
```

**Example Test:**
```php
// tests/Feature/Tenant/TenantIsolationTest.php
class TenantIsolationTest extends TestCase {
    public function test_tenant_a_cannot_see_tenant_b_products() {
        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create();
        
        $userA = User::factory()->create(['tenant_id' => $tenantA->id]);
        $userB = User::factory()->create(['tenant_id' => $tenantB->id]);
        
        $productB = Product::factory()->create(['tenant_id' => $tenantB->id]);
        
        $this->actingAs($userA)
            ->get('/api/products')
            ->assertDontSee($productB->name);
    }
}
```

**Effort:** 1-2 weeks  
**Priority:** 🟡 MEDIUM

---

## 8. Security Hardening — 🟡 MEDIUM GAP

### Current State
- ✅ CSRF protection
- ✅ PDO (prepared statements)
- ❌ No rate limiting
- ❌ No input validation
- ❌ No authorization checks
- ❌ No file upload validation
- ❌ No tenant isolation enforcement

### Required Implementation

**Rate Limiting:**
```php
// app/Middleware/RateLimitMiddleware.php
class RateLimitMiddleware {
    public function handle($request, $next) {
        $key = 'rate_limit:' . $request->ip();
        $attempts = Cache::get($key, 0);
        
        if ($attempts > 60) {
            abort(429, 'Too Many Requests');
        }
        
        Cache::put($key, $attempts + 1, 60);
        
        return $next($request);
    }
}
```

**Input Validation:**
```php
// app/Http/Requests/StoreProductRequest.php
class StoreProductRequest extends FormRequest {
    public function rules() {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'category_id' => 'required|exists:categories,id',
        ];
    }
}
```

**Authorization:**
```php
// app/Policies/ProductPolicy.php
class ProductPolicy {
    public function update(User $user, Product $product) {
        return $user->tenant_id === $product->tenant_id;
    }
    
    public function delete(User $user, Product $product) {
        return $user->tenant_id === $product->tenant_id;
    }
}
```

**File Upload:**
```php
// app/Services/FileUploadService.php
class FileUploadService {
    public function upload(UploadedFile $file, string $path): string {
        // Validate MIME type
        $mimeType = $file->getMimeType();
        if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'])) {
            throw new InvalidFileException('Invalid file type');
        }
        
        // Generate safe filename
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        
        // Store file
        $file->storeAs($path, $filename);
        
        return $path . '/' . $filename;
    }
}
```

**Effort:** 1 week  
**Priority:** 🟡 MEDIUM

---

## 9. Theme Engine Integration — 🟡 MEDIUM GAP

### Current State
- Theme engine structure exists
- Not connected to database
- No dynamic data loading
- No tenant-aware rendering

### Required Implementation

**Backend:**
```php
// app/Core/Themes/ThemeRenderer.php
class ThemeRenderer {
    public function render(Tenant $tenant): string {
        $theme = $tenant->activeTheme;
        $data = $this->loadMenuData($tenant);
        
        return view("themes.{$theme->slug}.index", [
            'restaurant' => $tenant->restaurant,
            'categories' => $data['categories'],
            'products' => $data['products'],
            'settings' => $theme->settings,
        ]);
    }
    
    private function loadMenuData(Tenant $tenant): array {
        $categories = $tenant->categories()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get();
        
        $products = $tenant->products()
            ->where('is_visible', true)
            ->with('images')
            ->get()
            ->groupBy('category_id');
        
        return compact('categories', 'products');
    }
}
```

**Effort:** 1 week  
**Priority:** 🟡 MEDIUM

---

## 10. Image Optimization — 🟢 LOW GAP

### Current State
- 379 images (JPG/PNG)
- No WebP conversion
- No image optimization
- No CDN integration

### Required Implementation

**Image Processing:**
```php
// app/Services/ImageService.php
class ImageService {
    public function optimize(string $path): string {
        $image = Image::make($path);
        
        // Resize if needed
        $image->resize(1200, null, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        
        // Convert to WebP
        $webpPath = str_replace('.jpg', '.webp', $path);
        $image->save($webpPath, 80, 'webp');
        
        return $webpPath;
    }
    
    public function generateThumbnails(string $path): array {
        $sizes = [
            'thumb' => [150, 150],
            'medium' => [600, 600],
            'large' => [1200, 1200],
        ];
        
        $thumbnails = [];
        foreach ($sizes as $name => [$width, $height]) {
            $thumbPath = $this->generateThumbnail($path, $name, $width, $height);
            $thumbnails[$name] = $thumbPath;
        }
        
        return $thumbnails;
    }
}
```

**Effort:** 3-5 days  
**Priority:** 🟢 LOW

---

## Gap Summary

| Gap | Severity | Effort | Priority |
|-----|----------|--------|----------|
| Multi-Tenancy | 🔴 Critical | 2-3 weeks | P0 |
| Subscription & Billing | 🔴 Critical | 2-3 weeks | P0 |
| Domain Management | 🟠 High | 1-2 weeks | P1 |
| Admin Panel | 🟠 High | 3-4 weeks | P1 |
| Customer Dashboard | 🟠 High | 3-4 weeks | P1 |
| Vue/React Frontend | 🟠 High | 2-3 weeks | P1 |
| Backend Tests | 🟡 Medium | 1-2 weeks | P2 |
| Security Hardening | 🟡 Medium | 1 week | P2 |
| Theme Engine Integration | 🟡 Medium | 1 week | P2 |
| Image Optimization | 🟢 Low | 3-5 days | P3 |

**Total estimated effort:** 16-24 weeks (4-6 months)

---

## Recommendation

**Phase 1 (Weeks 1-6):** Multi-tenancy + Subscription + Billing  
**Phase 2 (Weeks 7-12):** Admin Panel + Customer Dashboard + Vue Frontend  
**Phase 3 (Weeks 13-16):** Domain Management + Theme Integration + Security  
**Phase 4 (Weeks 17-20):** Tests + Optimization + Documentation
