<?php
namespace App\Controllers;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Services\Payment\PaymentService;
use App\Services\Payment\SandboxGateway;
use App\Models\Subscription;
use App\Models\Payment;
use App\Core\Auth\AuthService;

class PaymentController {
    
    public function createPayment(Request $request): Response {
        $tenantId = AuthService::tenantId();
        $subscription = Subscription::where('tenant_id', $tenantId)[0] ?? null;
        
        if (!$subscription) {
            return Response::error('No subscription found', 404);
        }
        
        if ($subscription->status === 'active') {
            return Response::error('Subscription already active', 400);
        }
        
        $gateway = new SandboxGateway('/payment/callback');
        $service = new PaymentService($gateway);
        
        $user = AuthService::user();
        $result = $service->createPayment($subscription, $user->email);
        
        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'] ?? 'Payment failed', 400);
    }
    
    public function callback(Request $request): Response {
        $transactionId = $request->input('transaction_id');
        $amount = (float)$request->input('amount');
        
        if (!$transactionId) {
            return Response::error('Missing transaction ID', 400);
        }
        
        $gateway = new SandboxGateway('/payment/callback');
        $service = new PaymentService($gateway);
        
        $result = $service->verifyCallback($transactionId, $amount);
        
        if ($result['success']) {
            return Response::redirect('/dashboard?payment=success');
        }
        
        return Response::redirect('/dashboard?payment=failed');
    }
    
    public function history(): Response {
        $tenantId = AuthService::tenantId();
        
        $payments = Payment::where('tenant_id', $tenantId);
        
        return Response::success([
            'payments' => array_map(fn($p) => $p->toArray(), $payments),
        ]);
    }
}
