<?php
namespace App\Controllers;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Services\OnboardingService;
use App\Core\Auth\AuthService;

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
        $planId = (int)$request->input('plan_id');
        $billingCycle = $request->input('billing_cycle', 'monthly');
        
        $service = new OnboardingService();
        $result = $service->selectPlan($userId, $planId, $billingCycle);
        
        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }
    
    public function completePayment(): Response {
        $tenantId = AuthService::tenantId();
        $subscription = \App\Models\Subscription::where('tenant_id', $tenantId)[0] ?? null;
        
        if (!$subscription) {
            return Response::error('No subscription found', 404);
        }
        
        $service = new OnboardingService();
        $result = $service->completePayment($subscription->id);
        
        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }
    
    public function setupRestaurant(Request $request): Response {
        $tenantId = AuthService::tenantId();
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
        $themeId = (int)$request->input('theme_id');
        
        $service = new OnboardingService();
        $result = $service->selectTheme($tenantId, $themeId);
        
        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }
    
    public function setupSubdomain(Request $request): Response {
        $tenantId = AuthService::tenantId();
        $subdomain = $request->input('subdomain');
        
        $service = new OnboardingService();
        $result = $service->setupSubdomain($tenantId, $subdomain);
        
        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }
    
    public function publishMenu(): Response {
        $tenantId = AuthService::tenantId();
        
        $service = new OnboardingService();
        $result = $service->publishMenu($tenantId);
        
        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }
    
    public function status(): Response {
        $tenantId = AuthService::tenantId();
        $tenant = \App\Models\Tenant::find($tenantId);
        
        $hasRestaurant = !empty(\App\Models\Restaurant::where('tenant_id', $tenantId));
        $hasSubscription = !empty(\App\Models\Subscription::where('tenant_id', $tenantId));
        $hasTheme = !empty(\App\Models\StoreTheme::where('tenant_id', $tenantId));
        $hasDomain = !empty(\App\Models\Domain::where('tenant_id', $tenantId));
        $isPublished = $hasRestaurant && \App\Models\Restaurant::where('tenant_id', $tenantId)[0]->is_published;
        
        $step = 'initial';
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
