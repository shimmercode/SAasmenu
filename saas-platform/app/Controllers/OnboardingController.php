<?php
namespace App\Controllers;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Services\OnboardingService;
use App\Core\Auth\AuthService;
use App\Models\Subscription;
use App\Models\Restaurant;
use App\Models\StoreTheme;
use App\Models\Domain;

class OnboardingController {

    public function register(Request $request): Response {
        $data = $request->all();

        $service = new OnboardingService();
        $result = $service->startRegistration($data);

        if (!$result['success']) {
            return Response::error('Validation failed', 400, $result['errors']);
        }

        return Response::success($result, 'Registration successful');
    }

    public function selectPlan(Request $request): Response {
        $userId = AuthService::id();
        if (!$userId) {
            return Response::unauthorized('Authentication required');
        }

        $planId = (int)$request->input('plan_id', 0);
        $billingCycle = (string)$request->input('billing_cycle', 'monthly');

        if ($planId <= 0) {
            return Response::error('Valid plan_id is required', 400);
        }

        $service = new OnboardingService();
        $result = $service->selectPlan($userId, $planId, $billingCycle);

        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }

    public function completePayment(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $subs = Subscription::where('tenant_id', $tenantId);
        $subscription = end($subs) ?: null;

        if (!$subscription) {
            return Response::error('No subscription found', 404);
        }

        $service = new OnboardingService();
        $result = $service->completePayment((int)$subscription->id, $tenantId);

        if ($result['success']) {
            return Response::success($result);
        }

        $code = !empty($result['requires_payment']) ? 402 : 400;
        return Response::error($result['message'], $code);
    }

    public function setupRestaurant(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $data = $request->all();
        $service = new OnboardingService();
        $result = $service->setupRestaurant($tenantId, $data);

        if (!$result['success']) {
            return Response::error('Validation failed', 400, $result['errors']);
        }

        return Response::success($result);
    }

    public function selectTheme(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $themeId = (int)$request->input('theme_id', 0);
        $slug = trim((string)$request->input('slug', ''));

        if ($themeId <= 0 && $slug !== '') {
            $catalogItem = (new \App\Services\ThemeCatalogService())->findBySlug($slug, true);
            $themeId = (int)($catalogItem['id'] ?? 0);
        }

        if ($themeId <= 0) {
            return Response::error('Valid theme_id or slug is required', 400);
        }

        $service = new OnboardingService();
        $result = $service->selectTheme($tenantId, $themeId);

        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }

    public function setupSubdomain(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $subdomain = (string)$request->input('subdomain', '');
        $service = new OnboardingService();
        $result = $service->setupSubdomain($tenantId, $subdomain);

        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }

    public function publishMenu(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $service = new OnboardingService();
        $result = $service->publishMenu($tenantId);

        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }

    public function status(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::success([
                'step' => 'plan_selection',
                'has_restaurant' => false,
                'has_subscription' => false,
                'has_theme' => false,
                'has_domain' => false,
                'is_published' => false,
            ]);
        }

        $restaurants = Restaurant::where('tenant_id', $tenantId);
        $hasRestaurant = !empty($restaurants);
        $hasSubscription = !empty(Subscription::where('tenant_id', $tenantId));
        $hasTheme = !empty(StoreTheme::where('tenant_id', $tenantId));
        $hasDomain = !empty(Domain::where('tenant_id', $tenantId));
        $isPublished = $hasRestaurant && (bool)$restaurants[0]->is_published;

        $step = 'plan_selection';
        if ($hasSubscription) $step = 'restaurant_info';
        if ($hasRestaurant) $step = 'theme_selection';
        if ($hasTheme) $step = 'domain_setup';
        if ($hasDomain) $step = 'publish';
        if ($isPublished) $step = 'complete';

        return Response::success([
            'step' => $step,
            'has_restaurant' => $hasRestaurant,
            'has_subscription' => $hasSubscription,
            'has_theme' => $hasTheme,
            'has_domain' => $hasDomain,
            'is_published' => $isPublished,
        ]);
    }
}
