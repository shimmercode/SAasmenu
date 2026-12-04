<?php
namespace App\Services\Payment;

use App\Models\Subscription;
use App\Models\Payment;
use App\Models\Plan;
use App\Services\SubscriptionService;

class PaymentService {

    private PaymentGatewayInterface $gateway;

    public function __construct(PaymentGatewayInterface $gateway) {
        $this->gateway = $gateway;
    }

    public static function resolveGateway(?string $callbackPath = null): PaymentGatewayInterface {
        $baseUrl = rtrim((string)config('app_url', 'http://localhost'), '/');
        $path = $callbackPath ?: '/api/payment/callback';
        $callbackUrl = str_starts_with($path, 'http') ? $path : $baseUrl . '/' . ltrim($path, '/');

        $merchantId = trim((string)config('payment.zarinpal.merchant_id', ''));
        $zarinpalSandbox = (bool)config('payment.zarinpal.sandbox', false);
        $appEnv = strtolower((string)config('app_env', 'production'));

        if ($merchantId !== '') {
            return new ZarinpalGateway($merchantId, $zarinpalSandbox, $callbackUrl);
        }

        if ($zarinpalSandbox || $appEnv !== 'production') {
            return new SandboxGateway($callbackUrl);
        }

        throw new \RuntimeException('Payment gateway is not configured', 503);
    }

    public function createPayment(Subscription $subscription, string $email = '', ?float $overrideAmount = null): array {
        $plan = Plan::find($subscription->plan_id);
        if (!$plan) {
            return ['success' => false, 'message' => 'Plan not found'];
        }

        $amount = $overrideAmount !== null
            ? $overrideAmount
            : ($subscription->billing_cycle === 'monthly' ? (float)$plan->price_monthly : (float)$plan->price_yearly);

        if ($amount <= 0) {
            return ['success' => false, 'message' => 'Free plans do not require gateway payment'];
        }

        // Prevent duplicate pending payments for same transaction intent
        $existingPending = Payment::where('subscription_id', $subscription->id);
        foreach ($existingPending as $p) {
            if ($p->status === 'pending' && (float)$p->amount === $amount && !empty($p->gateway_transaction_id)) {
                return [
                    'success' => true,
                    'payment_id' => (int)$p->id,
                    'payment_url' => $this->gateway instanceof SandboxGateway
                        ? $this->gateway->getCallbackUrl() . '?sandbox_success=1&transaction_id=' . urlencode($p->gateway_transaction_id)
                        : ($p->metadata ? (json_decode((string)$p->metadata, true)['payment_url'] ?? '') : ''),
                    'transaction_id' => $p->gateway_transaction_id,
                    'reused' => true,
                ];
            }
        }

        $result = $this->gateway->createPayment([
            'amount' => $amount,
            'description' => "خرید اشتراک {$plan->name}",
            'email' => $email,
        ]);

        if (!$result['success']) {
            return $result;
        }

        $gatewayName = $this->gateway instanceof ZarinpalGateway ? 'zarinpal' : 'sandbox';

        $payment = Payment::create([
            'tenant_id' => $subscription->tenant_id,
            'subscription_id' => $subscription->id,
            'amount' => $amount,
            'currency' => 'IRR',
            'status' => 'pending',
            'gateway' => $gatewayName,
            'gateway_transaction_id' => $result['transaction_id'],
            'description' => "خرید اشتراک {$plan->name}",
            'metadata' => json_encode([
                'payment_url' => $result['payment_url'],
                'sandbox' => $gatewayName === 'sandbox',
            ], JSON_UNESCAPED_UNICODE),
        ]);

        return [
            'success' => true,
            'payment_id' => (int)$payment->id,
            'payment_url' => $result['payment_url'],
            'transaction_id' => $result['transaction_id'],
        ];
    }

    public function verifyCallback(string $transactionId, ?float $trustedAmount = null, ?string $gatewayStatus = null): array {
        $payment = Payment::where('gateway_transaction_id', $transactionId)[0] ?? null;

        if (!$payment) {
            return ['success' => false, 'message' => 'Payment not found'];
        }

        // Idempotency guard: already completed payments must not be re-processed
        if ($payment->status === 'completed') {
            return [
                'success' => true,
                'already_verified' => true,
                'payment_id' => (int)$payment->id,
                'reference_id' => $payment->reference_id,
                'message' => 'Payment already verified',
            ];
        }

        // If Zarinpal returned Status=NOK (cancelled by user)
        if ($gatewayStatus !== null && strtoupper($gatewayStatus) !== 'OK') {
            $payment->status = 'failed';
            $payment->failed_at = date('Y-m-d H:i:s');
            $payment->save();
            return ['success' => false, 'message' => 'Payment cancelled or failed at gateway'];
        }

        // Always verify against authoritative DB amount, never user-submitted amount
        $dbAmount = (float)$payment->amount;
        $result = $this->gateway->verifyPayment($transactionId, $dbAmount);

        if ($result['success']) {
            $db = \App::getInstance()->make('db');
            $db->transaction(function () use ($payment, $result) {
                $payment->status = 'completed';
                $payment->reference_id = isset($result['reference_id']) ? (string)$result['reference_id'] : null;
                $payment->paid_at = date('Y-m-d H:i:s');
                $payment->save();

                $subscriptionService = new SubscriptionService();
                $subscriptionService->activate((int)$payment->subscription_id);
            });

            return [
                'success' => true,
                'payment_id' => (int)$payment->id,
                'reference_id' => $payment->reference_id,
                'message' => 'Payment verified',
            ];
        }

        $payment->status = 'failed';
        $payment->failed_at = date('Y-m-d H:i:s');
        $payment->save();

        return ['success' => false, 'message' => $result['message'] ?? 'Verification failed'];
    }

    public function getPaymentHistory(int $tenantId): array {
        return Payment::where('tenant_id', $tenantId);
    }
}
