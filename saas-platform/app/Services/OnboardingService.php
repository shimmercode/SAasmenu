<?php
namespace App\Services;

use App\Models\Tenant;
use App\Models\User;
use App\Models\Restaurant;
use App\Models\Subscription;
use App\Models\Domain;
use App\Core\Auth\AuthService;

class OnboardingService {
    
    public function startRegistration(array $data): array {
        $errors = $this->validateRegistration($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
            'role' => 'customer',
            'is_active' => true,
        ]);
        
        AuthService::login($user);
        
        return [
            'success' => true,
            'user_id' => $user->id,
            'step' => 'plan_selection',
        ];
    }
    
    public function selectPlan(int $userId, int $planId, string $billingCycle): array {
        $user = User::find($userId);
        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }
        
        $tenant = Tenant::create([
            'subdomain' => 'pending_' . $user->id,
            'status' => 'pending',
        ]);
        
        $user->tenant_id = $tenant->id;
        $user->save();
        
        $subscriptionService = new SubscriptionService();
        $subscription = $subscriptionService->create($tenant->id, $planId, $billingCycle);
        
        return [
            'success' => true,
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id,
            'step' => 'payment',
        ];
    }
    
    public function completePayment(int $subscriptionId): array {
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
        
        $restaurant = Restaurant::create([
            'tenant_id' => $tenantId,
            'name' => $data['name'],
            'name_en' => $data['name_en'] ?? null,
            'description' => $data['description'] ?? null,
            'address' => $data['address'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
        ]);
        
        return [
            'success' => true,
            'restaurant_id' => $restaurant->id,
            'step' => 'theme_selection',
        ];
    }
    
    public function selectTheme(int $tenantId, int $themeId): array {
        $storeTheme = \App\Models\StoreTheme::create([
            'tenant_id' => $tenantId,
            'theme_id' => $themeId,
            'is_active' => true,
            'activated_at' => date('Y-m-d H:i:s'),
        ]);
        
        return [
            'success' => true,
            'step' => 'create_menu',
        ];
    }
    
    public function setupSubdomain(int $tenantId, string $subdomain): array {
        $domainService = new DomainService();
        $result = $domainService->createSubdomain(
            Tenant::find($tenantId),
            $subdomain
        );
        
        if (!$result['success']) {
            return $result;
        }
        
        $tenant = Tenant::find($tenantId);
        $tenant->subdomain = $subdomain;
        $tenant->save();
        
        return [
            'success' => true,
            'url' => "https://{$subdomain}.menusaas.ir",
            'step' => 'complete',
        ];
    }
    
    public function publishMenu(int $tenantId): array {
        $restaurant = Restaurant::where('tenant_id', $tenantId)[0] ?? null;
        if (!$restaurant) {
            return ['success' => false, 'message' => 'Restaurant not found'];
        }
        
        $restaurant->is_published = true;
        $restaurant->published_at = date('Y-m-d H:i:s');
        $restaurant->save();
        
        $qrService = new QrCodeService();
        $url = "https://{$tenant->subdomain}.menusaas.ir";
        $qr = $qrService->generate(Tenant::find($tenantId), $url);
        
        return [
            'success' => true,
            'menu_url' => $url,
            'qr_id' => $qr->id,
            'qr_url' => $qr->file_path,
            'step' => 'complete',
        ];
    }
    
    private function validateRegistration(array $data): array {
        $errors = [];
        
        if (empty($data['name'])) {
            $errors['name'] = 'نام الزامی است';
        }
        
        if (empty($data['email'])) {
            $errors['email'] = 'ایمیل الزامی است';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'ایمیل معتبر نیست';
        }
        
        $existing = User::findByEmail($data['email']);
        if ($existing) {
            $errors['email'] = 'این ایمیل قبلاً ثبت شده است';
        }
        
        if (empty($data['password'])) {
            $errors['password'] = 'رمز عبور الزامی است';
        } elseif (strlen($data['password']) < 8) {
            $errors['password'] = 'رمز عبور باید حداقل ۸ کاراکتر باشد';
        }
        
        return $errors;
    }
    
    private function validateRestaurant(array $data): array {
        $errors = [];
        
        if (empty($data['name'])) {
            $errors['name'] = 'نام رستوران الزامی است';
        }
        
        return $errors;
    }
}
