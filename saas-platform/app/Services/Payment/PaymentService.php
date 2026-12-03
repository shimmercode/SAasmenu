<?php
namespace App\Services\Payment;

use App\Models\Subscription;
use App\Models\Payment;
use App\Services\SubscriptionService;

class PaymentService {
    
    private PaymentGatewayInterface $gateway;
    
    public function __construct(PaymentGatewayInterface $gateway) {
        $this->gateway = $gateway;
    }
    
    public function createPayment(Subscription $subscription, string $email = ''): array {
        $plan = \App\Models\Plan::find($subscription->plan_id);
        $amount = $subscription->billing_cycle === 'monthly' 
            ? $plan->price_monthly 
            : $plan->price_yearly;
        
        $result = $this->gateway->createPayment([
            'amount' => $amount,
            'description' => "خرید اشتراک {$plan->name}",
            'email' => $email,
        ]);
        
        if (!$result['success']) {
            return $result;
        }
        
        $payment = Payment::create([
            'tenant_id' => $subscription->tenant_id,
            'subscription_id' => $subscription->id,
            'amount' => $amount,
            'currency' => 'IRR',
            'status' => 'pending',
            'gateway' => get_class($this->gateway),
            'gateway_transaction_id' => $result['transaction_id'],
        ]);
        
        return [
            'success' => true,
            'payment_id' => $payment->id,
            'payment_url' => $result['payment_url'],
            'transaction_id' => $result['transaction_id'],
        ];
    }
    
    public function verifyCallback(string $transactionId, float $amount): array {
        $payment = Payment::where('gateway_transaction_id', $transactionId)[0] ?? null;
        
        if (!$payment) {
            return ['success' => false, 'message' => 'Payment not found'];
        }
        
        $result = $this->gateway->verifyPayment($transactionId, $amount);
        
        if ($result['success']) {
            $payment->status = 'completed';
            $payment->reference_id = $result['reference_id'] ?? null;
            $payment->paid_at = date('Y-m-d H:i:s');
            $payment->save();
            
            $subscriptionService = new SubscriptionService();
            $subscriptionService->activate($payment->subscription_id);
            
            return ['success' => true, 'message' => 'Payment verified'];
        }
        
        $payment->status = 'failed';
        $payment->failed_at = date('Y-m-d H:i:s');
        $payment->save();
        
        return ['success' => false, 'message' => 'Verification failed'];
    }
    
    public function getPaymentHistory(int $tenantId): array {
        return Payment::where('tenant_id', $tenantId);
    }
}
