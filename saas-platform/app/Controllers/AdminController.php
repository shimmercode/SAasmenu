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
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\Product;
use App\Models\Domain;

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
        $revRow = $db->fetch("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE status = 'completed'");

        $stats = [
            'total_tenants' => Tenant::count(),
            'active_tenants' => Tenant::count('status = :status', ['status' => 'active']),
            'total_users' => User::count(),
            'active_subscriptions' => Subscription::count('status = :status', ['status' => 'active']),
            'total_revenue' => (float)($revRow->total ?? 0),
        ];

        return Response::success($stats);
    }

    public function tenants(): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $tenants = Tenant::all();

        return Response::success([
            'tenants' => array_map(fn($t) => $t->toArray(), $tenants),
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

        return Response::success([
            'tenant' => $tenant->toArray(),
            'restaurant' => $restaurant ? $restaurant->toArray() : null,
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

        $themes = Theme::all();
        return Response::success([
            'themes' => array_map(fn($t) => $t->toArray(), $themes),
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

    public function allPayments(): Response {
        if ($err = $this->guardSuperAdmin()) {
            return $err;
        }

        $db = \App::getInstance()->make('db');
        $rows = $db->fetchAll("SELECT * FROM payments ORDER BY id DESC LIMIT 200");
        $sumRow = $db->fetch("SELECT COALESCE(SUM(amount), 0) as total, COUNT(*) as cnt FROM payments WHERE status = 'completed'");

        return Response::success([
            'payments' => array_map(fn($r) => (array)$r, $rows),
            'summary' => [
                'completed_total' => (float)($sumRow->total ?? 0),
                'completed_count' => (int)($sumRow->cnt ?? 0),
            ],
        ]);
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
            ],
        ]);
    }
}
