<?php
namespace App\Controllers;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Services\SubscriptionService;
use App\Models\Subscription;
use App\Core\Auth\AuthService;

class SubscriptionController {
    
    public function index(): Response {
        $tenantId = AuthService::tenantId();
        $subscription = Subscription::where('tenant_id', $tenantId)[0] ?? null;
        
        if (!$subscription) {
            return Response::success(['subscription' => null]);
        }
        
        $plan = \App\Models\Plan::find($subscription->plan_id);
        
        return Response::success([
            'subscription' => $subscription->toArray(),
            'plan' => $plan->toArray(),
        ]);
    }
    
    public function changePlan(Request $request): Response {
        $tenantId = AuthService::tenantId();
        $subscription = Subscription::where('tenant_id', $tenantId)[0] ?? null;
        
        if (!$subscription) {
            return Response::error('No active subscription', 404);
        }
        
        $newPlanId = (int)$request->input('plan_id');
        if (!$newPlanId) {
            return Response::error('Plan ID required', 400);
        }
        
        $service = new SubscriptionService();
        $result = $service->upgrade($subscription->id, $newPlanId);
        
        return $result['success'] 
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }
    
    public function cancel(): Response {
        $tenantId = AuthService::tenantId();
        $subscription = Subscription::where('tenant_id', $tenantId)[0] ?? null;
        
        if (!$subscription) {
            return Response::error('No active subscription', 404);
        }
        
        $service = new SubscriptionService();
        $result = $service->cancel($subscription->id);
        
        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }
    
    public function renew(): Response {
        $tenantId = AuthService::tenantId();
        $subscription = Subscription::where('tenant_id', $tenantId)[0] ?? null;
        
        if (!$subscription) {
            return Response::error('No subscription found', 404);
        }
        
        $service = new SubscriptionService();
        $result = $service->renew($subscription->id);
        
        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }
}
