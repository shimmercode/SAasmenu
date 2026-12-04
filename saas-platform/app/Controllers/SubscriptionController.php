<?php
namespace App\Controllers;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Services\SubscriptionService;
use App\Services\Payment\PaymentService;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\Tenant;
use App\Core\Auth\AuthService;

class SubscriptionController {

    public function index(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $tenant = Tenant::find($tenantId);
        $subscription = $tenant ? $tenant->subscription() : null;

        if (!$subscription) {
            return Response::success(['subscription' => null, 'plan' => null]);
        }

        $plan = Plan::find($subscription->plan_id);

        return Response::success([
            'subscription' => $subscription->toArray(),
            'plan' => $plan ? $plan->toArray() : null,
        ]);
    }

    public function changePlan(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $tenant = Tenant::find($tenantId);
        $subscription = $tenant ? $tenant->subscription() : null;

        if (!$subscription) {
            return Response::error('No subscription found', 404);
        }

        $newPlanId = (int)$request->input('plan_id', 0);
        if ($newPlanId <= 0) {
            return Response::error('Plan ID required', 400);
        }

        $newPlan = Plan::find($newPlanId);
        if (!$newPlan || !(bool)$newPlan->is_active) {
            return Response::error('Plan not found or inactive', 404);
        }

        $price = $subscription->billing_cycle === 'monthly'
            ? (float)$newPlan->price_monthly
            : (float)$newPlan->price_yearly;

        if ($price > 0) {
            return Response::error('Paid plan changes require payment verification', 402, [
                'requires_payment' => 'true',
                'plan_id' => (string)$newPlanId,
                'amount' => (string)$price,
            ]);
        }

        $service = new SubscriptionService();
        $result = $service->upgrade((int)$subscription->id, $newPlanId);

        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }

    public function cancel(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $tenant = Tenant::find($tenantId);
        $subscription = $tenant ? $tenant->subscription() : null;

        if (!$subscription) {
            return Response::error('No active subscription', 404);
        }

        $service = new SubscriptionService();
        $result = $service->cancel((int)$subscription->id);

        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }

    public function renew(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $tenant = Tenant::find($tenantId);
        $subscription = $tenant ? $tenant->subscription() : null;

        if (!$subscription) {
            return Response::error('No subscription found', 404);
        }

        $plan = Plan::find($subscription->plan_id);
        $price = $plan
            ? ($subscription->billing_cycle === 'monthly' ? (float)$plan->price_monthly : (float)$plan->price_yearly)
            : 0.0;

        if ($price > 0) {
            try {
                $gateway = PaymentService::resolveGateway('/api/payment/callback');
                $payService = new PaymentService($gateway);
                $user = AuthService::user();
                $payment = $payService->createPayment($subscription, $user ? (string)$user->email : '');
                return Response::error('Renewal requires payment verification', 402, [
                    'requires_payment' => 'true',
                    'payment_url' => (string)($payment['payment_url'] ?? ''),
                ]);
            } catch (\Throwable $e) {
                return Response::error('Renewal requires payment gateway configuration', 503);
            }
        }

        $service = new SubscriptionService();
        $result = $service->renew((int)$subscription->id);

        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }
}
