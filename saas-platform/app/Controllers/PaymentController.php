<?php
namespace App\Controllers;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Services\Payment\PaymentService;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\Tenant;
use App\Core\Auth\AuthService;

class PaymentController {

    public function createPayment(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $tenant = Tenant::find($tenantId);
        $subscription = $tenant ? $tenant->subscription() : null;

        if (!$subscription) {
            return Response::error('No subscription found', 404);
        }

        if ($subscription->status === 'active' && !$request->input('renew')) {
            return Response::error('Subscription already active', 400);
        }

        try {
            $gateway = PaymentService::resolveGateway('/api/payment/callback');
        } catch (\Throwable $e) {
            return Response::error($e->getMessage(), 503);
        }

        $service = new PaymentService($gateway);
        $user = AuthService::user();
        $result = $service->createPayment($subscription, $user ? (string)$user->email : '');

        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'] ?? 'Payment failed', 400);
    }

    public function callback(Request $request): Response {
        $transactionId = trim((string)($request->input('Authority') ?? $request->input('transaction_id') ?? ''));
        $gatewayStatus = $request->input('Status');
        if ($gatewayStatus === null && $request->input('sandbox_success') !== null) {
            $gatewayStatus = ((string)$request->input('sandbox_success') === '1') ? 'OK' : 'NOK';
        }

        if ($transactionId === '') {
            return Response::error('Missing transaction ID', 400);
        }

        try {
            $gateway = PaymentService::resolveGateway('/api/payment/callback');
        } catch (\Throwable $e) {
            return Response::error($e->getMessage(), 503);
        }

        $service = new PaymentService($gateway);
        $result = $service->verifyCallback($transactionId, null, $gatewayStatus !== null ? (string)$gatewayStatus : null);

        if ($request->wantsJson()) {
            return $result['success']
                ? Response::success($result, $result['message'] ?? 'Payment verified')
                : Response::error($result['message'] ?? 'Verification failed', 400);
        }

        if ($result['success']) {
            return Response::redirect('/dashboard?payment=success');
        }

        return Response::redirect('/dashboard?payment=failed');
    }

    public function history(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $payments = Payment::where('tenant_id', $tenantId);

        return Response::success([
            'payments' => array_map(fn($p) => $p->toArray(), $payments),
        ]);
    }
}
