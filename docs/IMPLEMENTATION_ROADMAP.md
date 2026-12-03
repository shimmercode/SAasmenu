# Implementation Roadmap — Phase 00

**Date:** 2026-12-01  
**Estimated Duration:** 16-20 weeks (4-5 months)  
**Team Size:** 1-2 full-stack developers

---

## Overview

This roadmap provides a **step-by-step implementation plan** to transform the current prototype into a production-ready Digital QR Menu SaaS.

**Phases:**
1. Foundation (Multi-tenancy + Database)
2. Business Logic (Subscription + Billing)
3. User Interfaces (Admin + Customer Dashboard)
4. Domain & Theme System
5. Security & Testing
6. Optimization & Deployment

---

## Phase 1: Foundation (Weeks 1-4)

### Week 1-2: Multi-Tenancy Architecture

**Goal:** Implement complete multi-tenant system with tenant isolation

**Tasks:**

#### Database Migration
```sql
-- Create tenants table
CREATE TABLE tenants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subdomain VARCHAR(63) UNIQUE NOT NULL,
    custom_domain VARCHAR(255) NULL,
    status ENUM('active','suspended','pending') DEFAULT 'pending',
    settings JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Add tenant_id to existing tables
ALTER TABLE users ADD COLUMN tenant_id INT NULL AFTER id;
ALTER TABLE stores ADD COLUMN tenant_id INT NULL AFTER id;
ALTER TABLE categories ADD COLUMN tenant_id INT NULL AFTER id;
ALTER TABLE products ADD COLUMN tenant_id INT NULL AFTER id;
ALTER TABLE product_images ADD COLUMN tenant_id INT NULL AFTER id;
ALTER TABLE themes ADD COLUMN tenant_id INT NULL AFTER id;
ALTER TABLE store_themes ADD COLUMN tenant_id INT NULL AFTER id;
ALTER TABLE qr_codes ADD COLUMN tenant_id INT NULL AFTER id;
ALTER TABLE media_files ADD COLUMN tenant_id INT NULL AFTER id;

-- Add foreign keys
ALTER TABLE users ADD FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE;
ALTER TABLE stores ADD FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE;
ALTER TABLE categories ADD FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE;
ALTER TABLE products ADD FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE;
```

#### Backend Implementation

**Files to create:**
```
app/
├── Models/
│   └── Tenant.php
├── Core/Http/
│   ├── TenantResolver.php
│   └── TenantMiddleware.php
├── Repositories/
│   └── TenantRepository.php
└── Services/
    └── TenantService.php
```

**TenantResolver.php:**
```php
<?php
namespace App\Core\Http;

use App\Models\Tenant;

class TenantResolver
{
    public function resolve(string $host): ?Tenant
    {
        // Extract subdomain from host
        $parts = explode('.', $host);
        if (count($parts) < 3) {
            return null;
        }
        
        $subdomain = $parts[0];
        
        // Check if it's a custom domain
        $tenant = Tenant::where('custom_domain', $host)->first();
        if ($tenant) {
            return $tenant;
        }
        
        // Check if it's a subdomain
        return Tenant::where('subdomain', $subdomain)->first();
    }
    
    public function extractSubdomain(string $host): string
    {
        $parts = explode('.', $host);
        return $parts[0] ?? '';
    }
}
```

**TenantMiddleware.php:**
```php
<?php
namespace App\Core\Http;

use App\Models\Tenant;

class TenantMiddleware
{
    private TenantResolver $resolver;
    
    public function __construct(TenantResolver $resolver)
    {
        $this->resolver = $resolver;
    }
    
    public function handle($request, $next)
    {
        $host = $request->getHost();
        $tenant = $this->resolver->resolve($host);
        
        if (!$tenant) {
            abort(404, 'Tenant not found');
        }
        
        if ($tenant->status !== 'active') {
            abort(403, 'Tenant is not active');
        }
        
        // Set global tenant
        app()->instance('tenant', $tenant);
        
        // Set default tenant for queries
        Tenant::setDefault($tenant->id);
        
        return $next($request);
    }
}
```

**Tenant.php:**
```php
<?php
namespace App\Models;

class Tenant
{
    protected static $currentTenant = null;
    
    public static function setDefault(int $tenantId): void
    {
        self::$currentTenant = $tenantId;
    }
    
    public static function getDefault(): ?int
    {
        return self::$currentTenant;
    }
    
    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }
    
    public function categories()
    {
        return $this->hasMany(Category::class);
    }
    
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
```

#### Tests

**Files to create:**
```
tests/
├── Unit/
│   └── TenantResolverTest.php
└── Feature/
    └── TenantIsolationTest.php
```

**TenantIsolationTest.php:**
```php
<?php
namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Product;

class TenantIsolationTest extends TestCase
{
    public function test_tenant_a_cannot_see_tenant_b_products()
    {
        // Arrange
        $tenantA = Tenant::factory()->create(['subdomain' => 'tenant-a']);
        $tenantB = Tenant::factory()->create(['subdomain' => 'tenant-b']);
        
        $userA = User::factory()->create(['tenant_id' => $tenantA->id]);
        $userB = User::factory()->create(['tenant_id' => $tenantB->id]);
        
        $productB = Product::factory()->create([
            'tenant_id' => $tenantB->id,
            'name' => 'Tenant B Product'
        ]);
        
        // Act & Assert
        $this->actingAs($userA)
            ->get('/api/products')
            ->assertDontSee('Tenant B Product');
    }
    
    public function test_tenant_a_cannot_modify_tenant_b_products()
    {
        // Arrange
        $tenantA = Tenant::factory()->create();
        $tenantB = Tenant::factory()->create();
        
        $userA = User::factory()->create(['tenant_id' => $tenantA->id]);
        
        $productB = Product::factory()->create([
            'tenant_id' => $tenantB->id,
            'name' => 'Original Name'
        ]);
        
        // Act
        $response = $this->actingAs($userA)
            ->put("/api/products/{$productB->id}", [
                'name' => 'Hacked Name'
            ]);
        
        // Assert
        $response->assertStatus(403);
        $this->assertEquals('Original Name', $productB->fresh()->name);
    }
}
```

**Acceptance Criteria:**
- ✅ Tenant model exists
- ✅ TenantResolver resolves subdomain and custom domain
- ✅ TenantMiddleware sets global tenant
- ✅ All queries are tenant-scoped
- ✅ Tenant isolation tests pass
- ✅ No data leakage between tenants

---

### Week 3-4: Subscription & Billing Foundation

**Goal:** Implement subscription system with basic payment flow

**Tasks:**

#### Database Migration
```sql
-- Create plans table
CREATE TABLE plans (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT NULL,
    price_monthly DECIMAL(10,2) NOT NULL,
    price_yearly DECIMAL(10,2) NOT NULL,
    features JSON NOT NULL,
    limits JSON NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create subscriptions table
CREATE TABLE subscriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    plan_id INT NOT NULL,
    status ENUM('pending','active','expired','cancelled','suspended') DEFAULT 'pending',
    billing_cycle ENUM('monthly','yearly') DEFAULT 'monthly',
    started_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    cancelled_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES plans(id)
);

-- Create payments table
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    subscription_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'IRR',
    status ENUM('pending','completed','failed','refunded') DEFAULT 'pending',
    gateway VARCHAR(50) NOT NULL,
    transaction_id VARCHAR(255) NULL,
    metadata JSON NULL,
    paid_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id),
    FOREIGN KEY (subscription_id) REFERENCES subscriptions(id)
);

-- Create invoices table
CREATE TABLE invoices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    subscription_id INT NOT NULL,
    payment_id INT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','paid','failed') DEFAULT 'pending',
    issued_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    paid_at TIMESTAMP NULL,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id),
    FOREIGN KEY (subscription_id) REFERENCES subscriptions(id),
    FOREIGN KEY (payment_id) REFERENCES payments(id)
);

-- Seed default plans
INSERT INTO plans (name, slug, price_monthly, price_yearly, features, limits) VALUES
('Basic', 'basic', 99000, 990000, '["Unlimited products","1 theme","Basic support"]', '{"products":100,"themes":1,"storage":500}'),
('Pro', 'pro', 199000, 1990000, '["Unlimited products","All themes","Priority support","Custom domain"]', '{"products":-1,"themes":-1,"storage":5000}'),
('Enterprise', 'enterprise', 399000, 3990000, '["Everything in Pro","API access","Dedicated support"]', '{"products":-1,"themes":-1,"storage":-1}');
```

#### Backend Implementation

**Files to create:**
```
app/
├── Models/
│   ├── Plan.php
│   ├── Subscription.php
│   ├── Payment.php
│   └── Invoice.php
├── Services/
│   ├── SubscriptionService.php
│   └── PaymentService.php
└── PaymentGateways/
    ├── GatewayInterface.php
    └── ZarinpalGateway.php
```

**SubscriptionService.php:**
```php
<?php
namespace App\Services;

use App\Models\Tenant;
use App\Models\Plan;
use App\Models\Subscription;
use Carbon\Carbon;

class SubscriptionService
{
    public function createSubscription(Tenant $tenant, Plan $plan, string $billingCycle = 'monthly'): Subscription
    {
        return Subscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'status' => 'pending',
            'billing_cycle' => $billingCycle,
        ]);
    }
    
    public function activateSubscription(Subscription $subscription): void
    {
        $duration = $subscription->billing_cycle === 'monthly' ? 1 : 12;
        
        $subscription->update([
            'status' => 'active',
            'started_at' => now(),
            'expires_at' => now()->addMonths($duration),
        ]);
    }
    
    public function checkExpiry(): void
    {
        $expired = Subscription::where('status', 'active')
            ->where('expires_at', '<', now())
            ->get();
        
        foreach ($expired as $subscription) {
            $subscription->update(['status' => 'expired']);
        }
    }
    
    public function canAccessFeature(Tenant $tenant, string $feature): bool
    {
        $subscription = $tenant->subscription;
        
        if (!$subscription || $subscription->status !== 'active') {
            return false;
        }
        
        $features = json_decode($subscription->plan->features, true);
        return in_array($feature, $features);
    }
    
    public function getLimit(Tenant $tenant, string $limit): int
    {
        $subscription = $tenant->subscription;
        
        if (!$subscription) {
            return 0;
        }
        
        $limits = json_decode($subscription->plan->limits, true);
        return $limits[$limit] ?? 0;
    }
}
```

**PaymentService.php:**
```php
<?php
namespace App\Services;

use App\Models\Subscription;
use App\Models\Payment;
use App\PaymentGateways\GatewayInterface;

class PaymentService
{
    private GatewayInterface $gateway;
    
    public function __construct(GatewayInterface $gateway)
    {
        $this->gateway = $gateway;
    }
    
    public function createPaymentIntent(Subscription $subscription): array
    {
        $amount = $subscription->billing_cycle === 'monthly'
            ? $subscription->plan->price_monthly
            : $subscription->plan->price_yearly;
        
        $payment = Payment::create([
            'tenant_id' => $subscription->tenant_id,
            'subscription_id' => $subscription->id,
            'amount' => $amount,
            'status' => 'pending',
            'gateway' => get_class($this->gateway),
        ]);
        
        $response = $this->gateway->createPayment([
            'amount' => $amount,
            'callback_url' => route('payment.callback'),
            'description' => "Subscription payment for {$subscription->tenant->subdomain}",
            'metadata' => [
                'payment_id' => $payment->id,
                'subscription_id' => $subscription->id,
            ],
        ]);
        
        $payment->update(['transaction_id' => $response->transactionId]);
        
        return [
            'payment_url' => $response->paymentUrl,
            'payment_id' => $payment->id,
        ];
    }
    
    public function verifyPayment(int $paymentId, string $transactionId): bool
    {
        $payment = Payment::findOrFail($paymentId);
        
        $response = $this->gateway->verify($transactionId, $payment->amount);
        
        if ($response->success) {
            $payment->update([
                'status' => 'completed',
                'paid_at' => now(),
            ]);
            
            // Activate subscription
            $subscriptionService = app(SubscriptionService::class);
            $subscriptionService->activateSubscription($payment->subscription);
            
            return true;
        }
        
        $payment->update(['status' => 'failed']);
        return false;
    }
}
```

**GatewayInterface.php:**
```php
<?php
namespace App\PaymentGateways;

interface GatewayInterface
{
    public function createPayment(array $data): PaymentResponse;
    public function verify(string $transactionId, int $amount): VerificationResponse;
    public function getCallbackUrl(): string;
}

class PaymentResponse
{
    public string $transactionId;
    public string $paymentUrl;
}

class VerificationResponse
{
    public bool $success;
    public ?string $referenceId;
}
```

**ZarinpalGateway.php:**
```php
<?php
namespace App\PaymentGateways;

class ZarinpalGateway implements GatewayInterface
{
    private string $merchantId;
    private string $apiUrl = 'https://api.zarinpal.com/pg/v4/payment';
    
    public function __construct()
    {
        $this->merchantId = config('payment.zarinpal.merchant_id');
    }
    
    public function createPayment(array $data): PaymentResponse
    {
        $response = Http::post($this->apiUrl . '/request.json', [
            'merchant_id' => $this->merchantId,
            'amount' => $data['amount'],
            'callback_url' => $data['callback_url'],
            'description' => $data['description'],
            'metadata' => $data['metadata'] ?? [],
        ]);
        
        $result = $response->json();
        
        $paymentResponse = new PaymentResponse();
        $paymentResponse->transactionId = $result['data']['authority'];
        $paymentResponse->paymentUrl = 'https://www.zarinpal.com/pg/StartPay/' . $result['data']['authority'];
        
        return $paymentResponse;
    }
    
    public function verify(string $transactionId, int $amount): VerificationResponse
    {
        $response = Http::post($this->apiUrl . '/verify.json', [
            'merchant_id' => $this->merchantId,
            'amount' => $amount,
            'authority' => $transactionId,
        ]);
        
        $result = $response->json();
        
        $verificationResponse = new VerificationResponse();
        $verificationResponse->success = $result['data']['code'] === 100;
        $verificationResponse->referenceId = $result['data']['ref_id'] ?? null;
        
        return $verificationResponse;
    }
    
    public function getCallbackUrl(): string
    {
        return route('payment.callback');
    }
}
```

#### Cron Job

**File:** `app/Console/Commands/CheckSubscriptionExpiry.php`
```php
<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SubscriptionService;

class CheckSubscriptionExpiry extends Command
{
    protected $signature = 'subscriptions:check-expiry';
    protected $description = 'Check and expire subscriptions';
    
    public function handle(SubscriptionService $service)
    {
        $service->checkExpiry();
        $this->info('Subscription expiry check completed');
    }
}
```

**Cron setup:**
```bash
# Add to crontab
0 * * * * cd /path/to/project && php artisan subscriptions:check-expiry >> /dev/null 2>&1
```

**Acceptance Criteria:**
- ✅ Plans exist in database
- ✅ Subscription can be created
- ✅ Payment intent can be generated
- ✅ Payment callback can be verified
- ✅ Subscription activates after payment
- ✅ Expired subscriptions are marked as expired
- ✅ Tenant cannot access features without active subscription

---

## Phase 2: User Interfaces (Weeks 5-10)

### Week 5-6: Admin Panel Backend

**Goal:** Implement admin panel API endpoints

**Tasks:**

#### Database Migration
```sql
-- Create roles table
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL
);

INSERT INTO roles (name, slug) VALUES
('Super Admin', 'super-admin'),
('Customer', 'customer');

-- Create role_user table
CREATE TABLE role_user (
    user_id INT NOT NULL,
    role_id INT NOT NULL,
    PRIMARY KEY (user_id, role_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
);

-- Create audit_logs table
CREATE TABLE audit_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    tenant_id INT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### Backend Implementation

**Files to create:**
```
app/
├── Http/Controllers/Admin/
│   ├── DashboardController.php
│   ├── TenantController.php
│   ├── SubscriptionController.php
│   ├── PlanController.php
│   ├── PaymentController.php
│   ├── ThemeController.php
│   └── SettingsController.php
├── Services/
│   └── AdminService.php
└── Middleware/
    └── AdminMiddleware.php
```

**DashboardController.php:**
```php
<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\Subscription;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tenants' => Tenant::count(),
            'active_tenants' => Tenant::where('status', 'active')->count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'expired_subscriptions' => Subscription::where('status', 'expired')->count(),
            'revenue_this_month' => Payment::where('status', 'completed')
                ->whereMonth('paid_at', now()->month)
                ->whereYear('paid_at', now()->year)
                ->sum('amount'),
            'revenue_this_year' => Payment::where('status', 'completed')
                ->whereYear('paid_at', now()->year)
                ->sum('amount'),
        ];
        
        return response()->json($stats);
    }
}
```

**TenantController.php:**
```php
<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $tenants = Tenant::with(['subscription.plan', 'user'])
            ->when($request->search, function ($query, $search) {
                $query->where('subdomain', 'like', "%{$search}%");
            })
            ->paginate($request->per_page ?? 20);
        
        return response()->json($tenants);
    }
    
    public function show(Tenant $tenant)
    {
        $tenant->load(['subscription.plan', 'user', 'categories', 'products']);
        return response()->json($tenant);
    }
    
    public function suspend(Tenant $tenant)
    {
        $tenant->update(['status' => 'suspended']);
        
        audit_log('tenant_suspended', "Tenant {$tenant->subdomain} suspended");
        
        return response()->json(['message' => 'Tenant suspended']);
    }
    
    public function activate(Tenant $tenant)
    {
        $tenant->update(['status' => 'active']);
        
        audit_log('tenant_activated', "Tenant {$tenant->subdomain} activated");
        
        return response()->json(['message' => 'Tenant activated']);
    }
}
```

**AdminMiddleware.php:**
```php
<?php
namespace App\Middleware;

use Closure;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!$request->user() || !$request->user()->hasRole('super-admin')) {
            abort(403, 'Unauthorized');
        }
        
        return $next($request);
    }
}
```

**Acceptance Criteria:**
- ✅ Admin can view dashboard stats
- ✅ Admin can list all tenants
- ✅ Admin can view tenant details
- ✅ Admin can suspend/activate tenants
- ✅ Admin-only routes are protected
- ✅ Audit logs are created for admin actions

---

### Week 7-8: Customer Dashboard Backend

**Goal:** Implement customer dashboard API endpoints

**Tasks:**

#### Backend Implementation

**Files to create/modify:**
```
app/Http/Controllers/Api/
├── DashboardController.php
├── CategoryController.php
├── ProductController.php
├── MediaController.php
├── ThemeController.php
├── QrController.php
└── SettingsController.php
```

**CategoryController.php:**
```php
<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $tenant = auth()->user()->tenant;
        
        $categories = $tenant->categories()
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();
        
        return response()->json($categories);
    }
    
    public function store(Request $request)
    {
        $tenant = auth()->user()->tenant;
        
        // Check limit
        $limit = app(SubscriptionService::class)->getLimit($tenant, 'categories');
        if ($limit > 0 && $tenant->categories()->count() >= $limit) {
            return response()->json(['error' => 'Category limit reached'], 403);
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'is_visible' => 'boolean',
        ]);
        
        $category = $tenant->categories()->create($validated);
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store("categories/{$tenant->id}");
            $category->update(['image_path' => $path]);
        }
        
        return response()->json($category, 201);
    }
    
    public function update(Request $request, Category $category)
    {
        $this->authorize('update', $category);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ]);
        
        $category->update($validated);
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store("categories/{$category->tenant_id}");
            $category->update(['image_path' => $path]);
        }
        
        return response()->json($category);
    }
    
    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);
        
        $category->delete();
        
        return response()->json(['message' => 'Category deleted']);
    }
}
```

**ProductController.php:**
```php
<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $tenant = auth()->user()->tenant;
        
        $products = $tenant->products()
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->with('images')
            ->orderBy('sort_order')
            ->paginate($request->per_page ?? 20);
        
        return response()->json($products);
    }
    
    public function store(Request $request)
    {
        $tenant = auth()->user()->tenant;
        
        // Check limit
        $limit = app(SubscriptionService::class)->getLimit($tenant, 'products');
        if ($limit > 0 && $tenant->products()->count() >= $limit) {
            return response()->json(['error' => 'Product limit reached'], 403);
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_visible' => 'boolean',
            'is_available' => 'boolean',
            'ingredients' => 'nullable|array',
            'allergens' => 'nullable|array',
        ]);
        
        $product = $tenant->products()->create($validated);
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store("products/{$tenant->id}");
            $product->images()->create(['path' => $path, 'is_primary' => true]);
        }
        
        return response()->json($product->load('images'), 201);
    }
}
```

**Acceptance Criteria:**
- ✅ Customer can view dashboard stats
- ✅ Customer can CRUD categories
- ✅ Customer can CRUD products
- ✅ Customer can upload images
- ✅ Customer can select themes
- ✅ Customer can download QR codes
- ✅ Limits are enforced based on subscription

---

### Week 9-10: Vue Frontend

**Goal:** Implement Vue 3 frontend for admin and customer dashboards

**Tasks:**

#### Install Vue
```bash
npm install vue@3 vue-router@4 pinia axios
npm install -D @vitejs/plugin-vue
```

#### Component Library
```
resources/js/
├── components/
│   ├── ui/
│   │   ├── Button.vue
│   │   ├── Input.vue
│   │   ├── Modal.vue
│   │   ├── Card.vue
│   │   ├── Table.vue
│   │   ├── Form.vue
│   │   └── Alert.vue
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
    ├── admin/
    │   ├── Dashboard.vue
    │   ├── Tenants.vue
    │   ├── Subscriptions.vue
    │   └── Settings.vue
    └── dashboard/
        ├── Dashboard.vue
        ├── Categories.vue
        ├── Products.vue
        ├── Media.vue
        ├── Themes.vue
        └── Settings.vue
```

**Example Component:**
```vue
<!-- resources/js/components/ui/Button.vue -->
<template>
    <button
        :class="classes"
        :disabled="disabled"
        @click="$emit('click', $event)"
    >
        <slot />
    </button>
</template>

<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{
    variant?: 'primary' | 'secondary' | 'danger'
    size?: 'sm' | 'md' | 'lg'
    disabled?: boolean
}>()

defineEmits(['click'])

const classes = computed(() => {
    return [
        'btn',
        `btn-${props.variant || 'primary'}`,
        `btn-${props.size || 'md'}`,
        { 'btn-disabled': props.disabled }
    ]
})
</script>

<style scoped lang="scss">
.btn {
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    
    &-primary {
        background: #007bff;
        color: white;
        
        &:hover {
            background: #0056b3;
        }
    }
    
    &-disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
}
</style>
```

**Acceptance Criteria:**
- ✅ Vue 3 installed and configured
- ✅ Component library created
- ✅ Admin dashboard pages implemented
- ✅ Customer dashboard pages implemented
- ✅ API integration working
- ✅ Responsive design
- ✅ RTL support
- ✅ Persian font

---

## Phase 3: Domain & Theme System (Weeks 11-14)

### Week 11-12: Domain Management

**Goal:** Implement subdomain and custom domain support

**Tasks:**

#### Database Migration
```sql
CREATE TABLE domains (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    domain VARCHAR(255) NOT NULL,
    type ENUM('subdomain','custom') NOT NULL,
    status ENUM('pending','verified','failed') DEFAULT 'pending',
    ssl_status ENUM('pending','active','expired') DEFAULT 'pending',
    verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    UNIQUE KEY unique_domain (domain)
);
```

#### Backend Implementation
```php
// app/Services/DomainService.php
class DomainService
{
    public function createSubdomain(Tenant $tenant): Domain
    {
        $subdomain = $this->generateUniqueSubdomain($tenant);
        
        return Domain::create([
            'tenant_id' => $tenant->id,
            'domain' => $subdomain . '.platform.com',
            'type' => 'subdomain',
            'status' => 'verified',
            'verified_at' => now(),
        ]);
    }
    
    public function addCustomDomain(Tenant $tenant, string $domain): Domain
    {
        $domainRecord = Domain::create([
            'tenant_id' => $tenant->id,
            'domain' => $domain,
            'type' => 'custom',
            'status' => 'pending',
        ]);
        
        $this->verifyDns($domainRecord);
        
        return $domainRecord;
    }
    
    public function verifyDns(Domain $domain): bool
    {
        $records = dns_get_record($domain->domain, DNS_CNAME);
        
        foreach ($records as $record) {
            if ($record['target'] === 'platform.com') {
                $domain->update([
                    'status' => 'verified',
                    'verified_at' => now(),
                ]);
                return true;
            }
        }
        
        $domain->update(['status' => 'failed']);
        return false;
    }
}
```

#### Apache Configuration
```apache
# Wildcard subdomain
<VirtualHost *:80>
    ServerName *.platform.com
    ServerAlias *.platform.com
    DocumentRoot /var/www/public_html
    
    RewriteEngine On
    RewriteCond %{HTTP_HOST} ^([^.]+)\.platform\.com$
    RewriteRule ^(.*)$ /menu/$1 [L]
</VirtualHost>
```

**Acceptance Criteria:**
- ✅ Subdomain can be created automatically
- ✅ Custom domain can be added
- ✅ DNS verification works
- ✅ Tenant is resolved from subdomain
- ✅ Tenant is resolved from custom domain

---

### Week 13-14: Theme Engine Integration

**Goal:** Connect theme engine to database and render themes dynamically

**Tasks:**

#### Backend Implementation
```php
// app/Core/Themes/ThemeRenderer.php
class ThemeRenderer
{
    public function render(Tenant $tenant): string
    {
        $theme = $tenant->activeTheme;
        $data = $this->loadMenuData($tenant);
        
        return view("themes.{$theme->slug}.index", [
            'restaurant' => $tenant->restaurant,
            'categories' => $data['categories'],
            'products' => $data['products'],
            'settings' => $theme->settings,
        ]);
    }
    
    private function loadMenuData(Tenant $tenant): array
    {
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

**Acceptance Criteria:**
- ✅ Theme is loaded from database
- ✅ Menu data is loaded from database
- ✅ Theme renders with real data
- ✅ Theme can be switched
- ✅ Changes are reflected immediately

---

## Phase 4: Security & Testing (Weeks 15-16)

### Week 15: Security Hardening

**Goal:** Implement comprehensive security measures

**Tasks:**

- Rate limiting
- Input validation
- Output escaping
- Authorization policies
- File upload validation
- CSRF protection (already exists)
- Session security
- SQL injection prevention (already exists with PDO)

### Week 16: Testing

**Goal:** Write comprehensive tests

**Tasks:**

- Unit tests for services
- Feature tests for controllers
- Integration tests for API
- Tenant isolation tests
- Security tests
- Browser tests

---

## Phase 5: Optimization & Deployment (Weeks 17-20)

### Week 17-18: Optimization

**Goal:** Optimize performance and prepare for production

**Tasks:**

- Image optimization (WebP conversion)
- Caching strategy
- Database query optimization
- Asset minification
- CDN integration (optional)
- Lazy loading
- Responsive images

### Week 19-20: Deployment Preparation

**Goal:** Prepare deployment package

**Tasks:**

- Build frontend assets
- Prepare vendor dependencies
- Create database migrations
- Create seeders
- Write deployment documentation
- Test on staging environment
- Prepare cPanel deployment package

---

## Summary

**Total Duration:** 20 weeks (5 months)  
**Total Effort:** ~800-1000 hours

**Deliverables:**
1. ✅ Multi-tenant SaaS platform
2. ✅ Subscription & billing system
3. ✅ Admin panel
4. ✅ Customer dashboard
5. ✅ 13 themes integrated
6. ✅ Domain management
7. ✅ QR code generation
8. ✅ Comprehensive tests
9. ✅ Security hardened
10. ✅ Production-ready

**Next Steps:**
1. Review and approve this roadmap
2. Begin Phase 1 (Week 1)
3. Weekly progress reports
4. Bi-weekly reviews
