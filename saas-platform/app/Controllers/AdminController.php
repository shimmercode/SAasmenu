<?php
namespace App\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Theme;
use App\Models\StoreTheme;
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\Product;
use App\Models\Domain;
use App\Services\ThemeCatalogService;
use App\Services\ThemeRenderer;

class AdminController {

    private function guardSuperAdmin(): ?Response {
        if (!AuthService::check()) {
            return Response::unauthorized('Authentication required');
        }
        if (!AuthService::isSuperAdmin()) {
            return Response::forbidden('Super admin access required');
        }
        return null;
    }

    public function dashboard(): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $db = \App::getInstance()->make('db');

        $revRow = $db->fetch("SELECT COALESCE(SUM(amount), 0) as total, COUNT(*) as cnt FROM payments WHERE status = 'completed'");
        $failedPayRow = $db->fetch("SELECT COUNT(*) as cnt FROM payments WHERE status = 'failed'");

        $recentTenants = $db->fetchAll(
            "SELECT t.id, t.subdomain, t.custom_domain, t.status, t.created_at, r.name as restaurant_name, r.is_published
             FROM tenants t
             LEFT JOIN restaurants r ON r.tenant_id = t.id
             WHERE t.subdomain != 'platform'
             ORDER BY t.id DESC LIMIT 5"
        );

        $recentPayments = $db->fetchAll(
            "SELECT p.id, p.tenant_id, p.amount, p.currency, p.status, p.gateway, p.reference_id, p.paid_at, p.created_at,
                    t.subdomain, r.name as restaurant_name
             FROM payments p
             LEFT JOIN tenants t ON t.id = p.tenant_id
             LEFT JOIN restaurants r ON r.tenant_id = p.tenant_id
             ORDER BY p.id DESC LIMIT 6"
        );

        $recentUsers = $db->fetchAll(
            "SELECT id, tenant_id, name, email, role, is_active, created_at
             FROM users
             ORDER BY id DESC LIMIT 5"
        );

        $activity = [];
        try {
            $logs = $db->fetchAll("SELECT id, tenant_id, user_id, action, description, created_at FROM audit_logs ORDER BY id DESC LIMIT 8");
            $activity = array_map(fn($l) => (array)$l, $logs);
        } catch (\Throwable $e) {
            // Table optional in lightweight test schemas
        }

        $totalTenants = Tenant::count("subdomain != 'platform'");
        $activeTenants = Tenant::count("subdomain != 'platform' AND status = 'active'");
        $inactiveTenants = max(0, $totalTenants - $activeTenants);

        $stats = [
            'total_tenants' => $totalTenants,
            'active_tenants' => $activeTenants,
            'inactive_tenants' => $inactiveTenants,
            'total_restaurants' => Restaurant::count(),
            'published_restaurants' => Restaurant::count('is_published = :p', ['p' => 1]),
            'total_users' => User::count(),
            'active_users' => User::count('is_active = :a', ['a' => 1]),
            'active_subscriptions' => Subscription::count('status = :status', ['status' => 'active']),
            'expired_subscriptions' => Subscription::count('status = :status', ['status' => 'expired']),
            'pending_subscriptions' => Subscription::count('status = :status', ['status' => 'pending']),
            'total_categories' => Category::count(),
            'total_products' => Product::count(),
            'successful_payments' => (int)($revRow->cnt ?? 0),
            'failed_payments' => (int)($failedPayRow->cnt ?? 0),
            'total_revenue' => (float)($revRow->total ?? 0),
            'recent_registrations' => array_map(fn($r) => (array)$r, $recentTenants),
            'recent_payments' => array_map(fn($p) => (array)$p, $recentPayments),
            'recent_users' => array_map(fn($u) => (array)$u, $recentUsers),
            'recent_activity' => $activity,
        ];

        return Response::success($stats);
    }

    public function tenants(): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $db = \App::getInstance()->make('db');
        $rows = $db->fetchAll(
            "SELECT t.id, t.subdomain, t.custom_domain, t.status, t.created_at,
                    r.name as restaurant_name, r.is_published,
                    th.slug as theme_slug, th.name as theme_name,
                    p.name as plan_name, s.status as subscription_status, s.expires_at as subscription_expires_at,
                    (SELECT COUNT(*) FROM categories c WHERE c.tenant_id = t.id) as categories_count,
                    (SELECT COUNT(*) FROM products pr WHERE pr.tenant_id = t.id) as products_count,
                    (SELECT u.email FROM users u WHERE u.tenant_id = t.id ORDER BY u.id ASC LIMIT 1) as owner_email
             FROM tenants t
             LEFT JOIN restaurants r ON r.tenant_id = t.id
             LEFT JOIN store_themes st ON st.tenant_id = t.id AND st.is_active = 1
             LEFT JOIN themes th ON th.id = st.theme_id
             LEFT JOIN subscriptions s ON s.id = (SELECT s2.id FROM subscriptions s2 WHERE s2.tenant_id = t.id ORDER BY (s2.status = 'active') DESC, s2.id DESC LIMIT 1)
             LEFT JOIN plans p ON p.id = s.plan_id
             ORDER BY t.id DESC"
        );

        return Response::success([
            'tenants' => array_map(fn($r) => (array)$r, $rows),
        ]);
    }

    public function tenantDetail(int $id): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $tenant = Tenant::find($id);
        if (!$tenant) {
            return Response::notFound('Tenant not found');
        }

        $restaurant = $tenant->restaurant();
        $subscription = $tenant->subscription();
        $plan = $subscription ? Plan::find($subscription->plan_id) : null;
        $domains = Domain::where('tenant_id', $id);
        $users = User::where('tenant_id', $id);
        $storeTheme = StoreTheme::forTenant($id);
        $theme = $storeTheme ? Theme::find($storeTheme->theme_id) : null;

        return Response::success([
            'tenant' => $tenant->toArray(),
            'restaurant' => $restaurant ? $restaurant->toArray() : null,
            'theme' => $theme ? $theme->toArray() : null,
            'subscription' => $subscription ? $subscription->toArray() : null,
            'plan' => $plan ? $plan->toArray() : null,
            'domains' => array_map(fn($d) => $d->toArray(), $domains),
            'users' => array_map(fn($u) => $u->toArray(), $users),
            'counts' => [
                'categories' => Category::count('tenant_id = :tid', ['tid' => $id]),
                'products' => Product::count('tenant_id = :tid', ['tid' => $id]),
            ],
        ]);
    }

    public function suspendTenant(int $id): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $tenant = Tenant::find($id);
        if (!$tenant) {
            return Response::notFound('Tenant not found');
        }

        if ($tenant->subdomain === 'platform') {
            return Response::error('Cannot suspend platform tenant', 400);
        }

        $db = \App::getInstance()->make('db');
        $db->transaction(function () use ($tenant) {
            $tenant->status = 'suspended';
            $tenant->save();

            $sub = $tenant->subscription();
            if ($sub && $sub->status === 'active') {
                $sub->status = 'suspended';
                $sub->save();
            }
        });

        return Response::success($tenant->toArray(), 'Tenant suspended');
    }

    public function activateTenant(int $id): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $tenant = Tenant::find($id);
        if (!$tenant) {
            return Response::notFound('Tenant not found');
        }

        $db = \App::getInstance()->make('db');
        $db->transaction(function () use ($tenant) {
            $tenant->status = 'active';
            $tenant->save();

            $sub = $tenant->subscription();
            if ($sub && $sub->status === 'suspended') {
                $sub->status = 'active';
                $sub->save();
            }
        });

        return Response::success($tenant->toArray(), 'Tenant activated');
    }

    public function subscriptions(): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $db = \App::getInstance()->make('db');
        $rows = $db->fetchAll(
            "SELECT s.*, t.subdomain, r.name as restaurant_name, p.name as plan_name, p.slug as plan_slug,
                    p.price_monthly, p.price_yearly
             FROM subscriptions s
             LEFT JOIN tenants t ON t.id = s.tenant_id
             LEFT JOIN restaurants r ON r.tenant_id = s.tenant_id
             LEFT JOIN plans p ON p.id = s.plan_id
             ORDER BY s.id DESC"
        );

        return Response::success([
            'subscriptions' => array_map(fn($r) => (array)$r, $rows),
        ]);
    }

    public function toggleSubscriptionStatus(Request $request, int $id): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $sub = Subscription::find($id);
        if (!$sub) {
            return Response::notFound('Subscription not found');
        }

        $target = (string)$request->input('status', '');
        if (!in_array($target, ['active', 'suspended', 'cancelled'], true)) {
            return Response::error('Invalid subscription status', 400);
        }

        $subService = new \App\Services\SubscriptionService();
        $result = match ($target) {
            'active' => $subService->activate($id),
            'suspended' => $subService->suspend($id),
            'cancelled' => $subService->cancel($id),
        };

        return $result['success']
            ? Response::success(Subscription::find($id)?->toArray(), 'Subscription updated')
            : Response::error($result['message'] ?? 'Update failed', 400);
    }

    public function plans(): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $plans = Plan::all();
        return Response::success([
            'plans' => array_map(fn($p) => $p->toArray(), $plans),
        ]);
    }

    public function createPlan(Request $request): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $name = trim((string)$request->input('name', ''));
        $slug = strtolower(trim((string)$request->input('slug', '')));
        $priceMonthly = $request->input('price_monthly');
        $priceYearly = $request->input('price_yearly');

        if ($name === '' || $slug === '') {
            return Response::error('Plan name and slug are required', 400);
        }

        if (!preg_match('/^[a-z0-9-]+$/', $slug)) {
            return Response::error('Invalid slug format', 400);
        }

        if (!empty(Plan::where('slug', $slug))) {
            return Response::error('Plan slug already exists', 409);
        }

        if (!is_numeric($priceMonthly) || (float)$priceMonthly < 0 || !is_numeric($priceYearly) || (float)$priceYearly < 0) {
            return Response::error('Prices must be non-negative numbers', 400);
        }

        $features = $request->input('features', []);
        $limits = $request->input('limits', []);

        $plan = Plan::create([
            'name' => $name,
            'slug' => $slug,
            'description' => $request->input('description'),
            'price_monthly' => (float)$priceMonthly,
            'price_yearly' => (float)$priceYearly,
            'features' => is_string($features) ? $features : json_encode($features, JSON_UNESCAPED_UNICODE),
            'limits' => is_string($limits) ? $limits : json_encode($limits, JSON_UNESCAPED_UNICODE),
            'is_active' => $request->input('is_active', true) ? 1 : 0,
            'is_popular' => $request->input('is_popular', false) ? 1 : 0,
            'sort_order' => (int)$request->input('sort_order', 0),
        ]);

        return Response::success($plan->toArray(), 'Plan created', 201);
    }

    public function updatePlan(Request $request, int $id): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $plan = Plan::find($id);
        if (!$plan) {
            return Response::notFound('Plan not found');
        }

        $data = $request->only([
            'name', 'description', 'price_monthly', 'price_yearly',
            'features', 'limits', 'is_active', 'is_popular', 'sort_order',
        ]);

        if (isset($data['price_monthly']) && (!is_numeric($data['price_monthly']) || (float)$data['price_monthly'] < 0)) {
            return Response::error('Invalid monthly price', 400);
        }
        if (isset($data['price_yearly']) && (!is_numeric($data['price_yearly']) || (float)$data['price_yearly'] < 0)) {
            return Response::error('Invalid yearly price', 400);
        }
        if (isset($data['features']) && is_array($data['features'])) {
            $data['features'] = json_encode($data['features'], JSON_UNESCAPED_UNICODE);
        }
        if (isset($data['limits']) && is_array($data['limits'])) {
            $data['limits'] = json_encode($data['limits'], JSON_UNESCAPED_UNICODE);
        }
        if (array_key_exists('is_active', $data)) {
            $data['is_active'] = $data['is_active'] ? 1 : 0;
        }
        if (array_key_exists('is_popular', $data)) {
            $data['is_popular'] = $data['is_popular'] ? 1 : 0;
        }

        $plan->fill($data);
        $plan->save();

        return Response::success($plan->toArray(), 'Plan updated');
    }

    public function themes(): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $catalog = new ThemeCatalogService();
        $themes = $catalog->listAll(true);

        return Response::success([
            'themes' => $themes,
        ]);
    }

    public function createTheme(Request $request): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $slug = trim((string)$request->input('slug', ''));
        $name = trim((string)$request->input('name', ''));

        if ($slug === '' || $name === '') {
            return Response::error('Theme slug and name are required', 400);
        }

        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $slug)) {
            return Response::error('Invalid theme slug format', 400);
        }

        if (Theme::findBySlug($slug)) {
            return Response::error('Theme slug already exists', 409);
        }

        $theme = Theme::create([
            'slug' => $slug,
            'name' => $name,
            'description' => $request->input('description'),
            'version' => $request->input('version', '1.0.0'),
            'preview_image' => $request->input('preview_image'),
            'is_active' => $request->input('is_active', true) ? 1 : 0,
            'is_premium' => $request->input('is_premium', false) ? 1 : 0,
        ]);

        return Response::success($theme->toArray(), 'Theme created', 201);
    }

    public function toggleTheme(string $id): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $theme = ctype_digit($id) ? Theme::find((int)$id) : Theme::findBySlug($id);
        if (!$theme && !ctype_digit($id)) {
            $catalogItem = (new ThemeCatalogService())->findBySlug($id, true);
            if ($catalogItem && !empty($catalogItem['id'])) {
                $theme = Theme::find((int)$catalogItem['id']);
            }
        }
        if (!$theme) {
            return Response::notFound('Theme not found');
        }

        $theme->is_active = ((bool)$theme->is_active) ? 0 : 1;
        $theme->save();

        $arr = $theme->toArray();
        $arr['is_active'] = (bool)$theme->is_active;
        return Response::success($arr, 'Theme status updated');
    }

    public function updateTheme(Request $request, int $id): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $theme = Theme::find($id);
        if (!$theme) {
            return Response::notFound('Theme not found');
        }

        $data = $request->only(['name', 'description', 'version', 'preview_image', 'is_active', 'is_premium']);
        if (array_key_exists('is_active', $data)) {
            $data['is_active'] = $data['is_active'] ? 1 : 0;
        }
        if (array_key_exists('is_premium', $data)) {
            $data['is_premium'] = $data['is_premium'] ? 1 : 0;
        }

        $theme->fill($data);
        $theme->save();

        return Response::success($theme->toArray(), 'Theme updated');
    }

    public function previewTheme(string $slug): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $renderer = new ThemeRenderer();
        return Response::html($renderer->renderPreview($slug));
    }

    public function allPayments(): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $db = \App::getInstance()->make('db');
        $rows = $db->fetchAll(
            "SELECT p.id, p.tenant_id, p.subscription_id, p.amount, p.currency, p.status,
                    p.gateway, p.gateway_transaction_id, p.reference_id, p.description,
                    p.paid_at, p.failed_at, p.created_at,
                    t.subdomain, r.name as restaurant_name,
                    pl.name as plan_name
             FROM payments p
             LEFT JOIN tenants t ON t.id = p.tenant_id
             LEFT JOIN restaurants r ON r.tenant_id = p.tenant_id
             LEFT JOIN subscriptions s ON s.id = p.subscription_id
             LEFT JOIN plans pl ON pl.id = s.plan_id
             ORDER BY p.id DESC LIMIT 200"
        );
        $sumRow = $db->fetch("SELECT COALESCE(SUM(amount), 0) as total, COUNT(*) as cnt FROM payments WHERE status = 'completed'");
        $failedRow = $db->fetch("SELECT COUNT(*) as cnt FROM payments WHERE status = 'failed'");
        $pendingRow = $db->fetch("SELECT COUNT(*) as cnt FROM payments WHERE status = 'pending'");

        return Response::success([
            'payments' => array_map(fn($r) => (array)$r, $rows),
            'summary' => [
                'completed_total' => (float)($sumRow->total ?? 0),
                'completed_count' => (int)($sumRow->cnt ?? 0),
                'failed_count' => (int)($failedRow->cnt ?? 0),
                'pending_count' => (int)($pendingRow->cnt ?? 0),
            ],
        ]);
    }

    public function users(): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $db = \App::getInstance()->make('db');
        $rows = $db->fetchAll(
            "SELECT u.id, u.tenant_id, u.name, u.email, u.role, u.is_active, u.last_login_at, u.created_at,
                    t.subdomain, r.name as restaurant_name
             FROM users u
             LEFT JOIN tenants t ON t.id = u.tenant_id
             LEFT JOIN restaurants r ON r.tenant_id = u.tenant_id
             ORDER BY u.id DESC"
        );

        return Response::success([
            'users' => array_map(fn($r) => (array)$r, $rows),
        ]);
    }

    public function toggleUser(int $id): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $user = User::find($id);
        if (!$user) {
            return Response::notFound('User not found');
        }

        if ((int)$user->id === (int)AuthService::id()) {
            return Response::error('Cannot deactivate current super-admin account', 400);
        }

        $user->is_active = ((bool)$user->is_active) ? 0 : 1;
        $user->save();

        return Response::success($user->toArray(), 'User status updated');
    }

    public function stats(): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $db = \App::getInstance()->make('db');
        $revRow = $db->fetch("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE status = 'completed'");

        return Response::success([
            'tenants' => [
                'total' => Tenant::count(),
                'active' => Tenant::count('status = :s', ['s' => 'active']),
                'pending' => Tenant::count('status = :s', ['s' => 'pending']),
                'suspended' => Tenant::count('status = :s', ['s' => 'suspended']),
            ],
            'users' => [
                'total' => User::count(),
                'active' => User::count('is_active = :a', ['a' => 1]),
            ],
            'subscriptions' => [
                'active' => Subscription::count('status = :s', ['s' => 'active']),
                'pending' => Subscription::count('status = :s', ['s' => 'pending']),
                'expired' => Subscription::count('status = :s', ['s' => 'expired']),
                'cancelled' => Subscription::count('status = :s', ['s' => 'cancelled']),
            ],
            'catalog' => [
                'restaurants' => Restaurant::count(),
                'published_restaurants' => Restaurant::count('is_published = :p', ['p' => 1]),
                'categories' => Category::count(),
                'products' => Product::count(),
            ],
            'revenue' => [
                'total' => (float)($revRow->total ?? 0),
                'completed_payments' => Payment::count('status = :s', ['s' => 'completed']),
                'failed_payments' => Payment::count('status = :s', ['s' => 'failed']),
            ],
        ]);
    }
}
