<?php
namespace App\Services\Payment;

class SandboxGateway implements PaymentGatewayInterface {

    private string $callbackUrl;

    public function __construct(string $callbackUrl) {
        $this->callbackUrl = $callbackUrl;
    }

    public function createPayment(array $data): array {
        $transactionId = 'sandbox_' . bin2hex(random_bytes(16));
        $sep = str_contains($this->callbackUrl, '?') ? '&' : '?';

        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'payment_url' => $this->callbackUrl . $sep . 'sandbox_success=1&transaction_id=' . urlencode($transactionId),
            'message' => 'Sandbox payment created (TEST MODE)',
        ];
    }

    public function verifyPayment(string $transactionId, float $amount): array {
        if (!preg_match('/^sandbox_[a-f0-9]{32}$/', $transactionId)) {
            return [
                'success' => false,
                'message' => 'Invalid transaction ID format',
            ];
        }

        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'amount' => $amount,
            'reference_id' => 'REF_' . strtoupper(substr($transactionId, 8, 12)),
            'message' => 'Payment verified (Sandbox)',
        ];
    }

    public function getCallbackUrl(): string {
        return $this->callbackUrl;
    }
}
