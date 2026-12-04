<?php
namespace App\Services;

use App\Models\Tenant;
use App\Models\User;
use App\Models\Restaurant;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\Theme;
use App\Models\StoreTheme;
use App\Models\Payment;
use App\Core\Auth\AuthService;

class OnboardingService {

    public function startRegistration(array $data): array {
        $errors = $this->validateRegistration($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $user = AuthService::register([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        AuthService::login($user);

        return [
            'success' => true,
            'user_id' => (int)$user->id,
            'user' => [
                'id' => (int)$user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'tenant_id' => $user->tenant_id,
            ],
            'step' => 'plan_selection',
        ];
    }

    public function selectPlan(int $userId, int $planId, string $billingCycle = 'monthly'): array {
        $user = User::find($userId);
        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }

        if (!in_array($billingCycle, ['monthly', 'yearly'], true)) {
            return ['success' => false, 'message' => 'Invalid billing cycle'];
        }

        $plan = Plan::find($planId);
        if (!$plan || !(bool)$plan->is_active) {
            return ['success' => false, 'message' => 'Plan not found or inactive'];
        }

        $db = \App::getInstance()->make('db');

        try {
            $result = $db->transaction(function () use ($user, $plan, $billingCycle) {
                $tenant = $user->tenant_id ? Tenant::find($user->tenant_id) : null;

                if (!$tenant) {
                    $tenant = Tenant::create([
                        'subdomain' => 'pending-' . $user->id . '-' . bin2hex(random_bytes(3)),
                        'status' => 'pending',
                    ]);
                    $user->tenant_id = $tenant->id;
                    $user->save();
                    if (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] === (int)$user->id) {
                        $_SESSION['tenant_id'] = (int)$tenant->id;
                        AuthService::resetCache();
                    }
                }

                $existingSubs = Subscription::where('tenant_id', $tenant->id);
                foreach ($existingSubs as $existing) {
                    if ($existing->status === 'active') {
                        throw new \RuntimeException('Tenant already has an active subscription');
                    }
                    if ($existing->status === 'pending') {
                        $existing->plan_id = $plan->id;
                        $existing->billing_cycle = $billingCycle;
                        $existing->save();
                        return ['tenant' => $tenant, 'subscription' => $existing];
                    }
                }

                $subscriptionService = new SubscriptionService();
                $subscription = $subscriptionService->create((int)$tenant->id, (int)$plan->id, $billingCycle);

                return ['tenant' => $tenant, 'subscription' => $subscription];
            });
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }

        $price = $billingCycle === 'monthly' ? (float)$plan->price_monthly : (float)$plan->price_yearly;

        return [
            'success' => true,
            'tenant_id' => (int)$result['tenant']->id,
            'subscription_id' => (int)$result['subscription']->id,
            'requires_payment' => $price > 0,
            'amount' => $price,
            'step' => $price > 0 ? 'payment' : 'payment',
        ];
    }

    public function completePayment(int $subscriptionId, ?int $tenantId = null): array {
        $sub = Subscription::find($subscriptionId);
        if (!$sub || ($tenantId !== null && (int)$sub->tenant_id !== $tenantId)) {
            return ['success' => false, 'message' => 'Subscription not found'];
        }

        if ($sub->status === 'active') {
            return [
                'success' => true,
                'already_active' => true,
                'step' => 'restaurant_info',
            ];
        }

        $plan = Plan::find($sub->plan_id);
        if (!$plan) {
            return ['success' => false, 'message' => 'Plan not found'];
        }

        $price = $sub->billing_cycle === 'monthly' ? (float)$plan->price_monthly : (float)$plan->price_yearly;
        if ($price > 0) {
            $payments = Payment::where('subscription_id', $sub->id);
            $hasCompletedPayment = false;
            foreach ($payments as $p) {
                if ($p->status === 'completed' && (float)$p->amount >= $price) {
                    $hasCompletedPayment = true;
                    break;
                }
            }
            if (!$hasCompletedPayment) {
                return [
                    'success' => false,
                    'message' => 'Payment verification required via payment gateway',
                    'requires_payment' => true,
                ];
            }
        }

        $subscriptionService = new SubscriptionService();
        $result = $subscriptionService->activate($subscriptionId);

        if (!$result['success']) {
            return $result;
        }

        return [
            'success' => true,
            'step' => 'restaurant_info',
        ];
    }

    public function setupRestaurant(int $tenantId, array $data): array {
        $errors = $this->validateRestaurant($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $existing = Restaurant::where('tenant_id', $tenantId)[0] ?? null;
        $payload = [
            'tenant_id' => $tenantId,
            'name' => trim((string)$data['name']),
            'name_en' => isset($data['name_en']) ? trim((string)$data['name_en']) : null,
            'description' => $data['description'] ?? null,
            'address' => $data['address'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
        ];

        if ($existing) {
            unset($payload['tenant_id']);
            $existing->fill($payload);
            $existing->save();
            $restaurant = $existing;
        } else {
            $restaurant = Restaurant::create($payload);
        }

        return [
            'success' => true,
            'restaurant_id' => (int)$restaurant->id,
            'step' => 'theme_selection',
        ];
    }

    public function selectTheme(int $tenantId, int $themeId): array {
        $theme = Theme::find($themeId);
        if (!$theme || !(bool)$theme->is_active) {
            return ['success' => false, 'message' => 'Theme not found or inactive'];
        }

        $existing = StoreTheme::where('tenant_id', $tenantId)[0] ?? null;
        if ($existing) {
            $existing->theme_id = (int)$theme->id;
            $existing->is_active = 1;
            $existing->activated_at = date('Y-m-d H:i:s');
            $existing->save();
        } else {
            StoreTheme::create([
                'tenant_id' => $tenantId,
                'theme_id' => (int)$theme->id,
                'is_active' => 1,
                'activated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return [
            'success' => true,
            'theme_id' => (int)$theme->id,
            'slug' => (string)$theme->slug,
            'step' => 'create_menu',
        ];
    }

    public function setupSubdomain(int $tenantId, string $subdomain): array {
        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            return ['success' => false, 'message' => 'Tenant not found'];
        }

        $domainService = new DomainService();
        $result = $domainService->createSubdomain($tenant, $subdomain);

        if (!$result['success']) {
            return $result;
        }

        $tenant = Tenant::find($tenantId);

        return [
            'success' => true,
            'subdomain' => $tenant->subdomain,
            'url' => tenant_menu_url($tenant),
            'step' => 'publish',
        ];
    }

    public function publishMenu(int $tenantId): array {
        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            return ['success' => false, 'message' => 'Tenant not found'];
        }

        $restaurant = Restaurant::where('tenant_id', $tenantId)[0] ?? null;
        if (!$restaurant) {
            return ['success' => false, 'message' => 'Restaurant not found'];
        }

        $storeTheme = StoreTheme::forTenant($tenantId);
        if (!$storeTheme) {
            return ['success' => false, 'message' => 'Please select a theme before publishing'];
        }

        $db = \App::getInstance()->make('db');
        $url = tenant_menu_url($tenant);

        $qr = $db->transaction(function () use ($restaurant, $tenant, $url) {
            $restaurant->is_published = 1;
            $restaurant->published_at = date('Y-m-d H:i:s');
            $restaurant->save();

            $qrService = new QrCodeService();
            return $qrService->generate($tenant, $url);
        });

        return [
            'success' => true,
            'menu_url' => $url,
            'qr_id' => (int)$qr->id,
            'qr_url' => $qr->file_path,
            'step' => 'complete',
        ];
    }

    private function validateRegistration(array $data): array {
        $errors = [];

        if (empty(trim((string)($data['name'] ?? '')))) {
            $errors['name'] = 'نام الزامی است';
        }

        $email = strtolower(trim((string)($data['email'] ?? '')));
        if ($email === '') {
            $errors['email'] = 'ایمیل الزامی است';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'ایمیل معتبر نیست';
        } elseif (User::findByEmail($email)) {
            $errors['email'] = 'این ایمیل قبلاً ثبت شده است';
        }

        $password = (string)($data['password'] ?? '');
        if ($password === '') {
            $errors['password'] = 'رمز عبور الزامی است';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'رمز عبور باید حداقل ۸ کاراکتر باشد';
        } elseif (array_key_exists('password_confirmation', $data) && $password !== (string)$data['password_confirmation']) {
            $errors['password_confirmation'] = 'تکرار رمز عبور مطابقت ندارد';
        }

        return $errors;
    }

    private function validateRestaurant(array $data): array {
        $errors = [];

        if (empty(trim((string)($data['name'] ?? '')))) {
            $errors['name'] = 'نام رستوران الزامی است';
        }

        return $errors;
    }
}
