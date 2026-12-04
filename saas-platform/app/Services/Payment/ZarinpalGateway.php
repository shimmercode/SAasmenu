<?php
namespace App\Services\Payment;

class ZarinpalGateway implements PaymentGatewayInterface {

    private string $merchantId;
    private bool $sandbox;
    private string $callbackUrl;
    private string $apiUrl;

    public function __construct(string $merchantId, bool $sandbox, string $callbackUrl) {
        $this->merchantId = trim($merchantId);
        $this->sandbox = $sandbox;
        $this->callbackUrl = $callbackUrl;
        $this->apiUrl = $sandbox
            ? 'https://sandbox.zarinpal.com/pg/v4/payment'
            : 'https://api.zarinpal.com/pg/v4/payment';
    }

    public function createPayment(array $data): array {
        if ($this->merchantId === '') {
            return ['success' => false, 'message' => 'Zarinpal merchant ID is not configured'];
        }

        $payload = [
            'merchant_id' => $this->merchantId,
            'amount' => (int)round((float)$data['amount']),
            'callback_url' => $this->callbackUrl,
            'description' => $data['description'] ?? 'پرداخت اشتراک',
            'metadata' => array_filter([
                'email' => $data['email'] ?? '',
                'mobile' => $data['mobile'] ?? '',
            ], fn($v) => $v !== ''),
        ];

        $response = $this->httpPost($this->apiUrl . '/request.json', $payload);

        if (!$response || !isset($response['data']['authority'])) {
            return [
                'success' => false,
                'message' => 'Failed to create payment',
                'error' => $response['errors'] ?? 'Gateway request failed',
            ];
        }

        $authority = (string)$response['data']['authority'];
        $paymentUrl = $this->sandbox
            ? "https://sandbox.zarinpal.com/pg/StartPay/{$authority}"
            : "https://www.zarinpal.com/pg/StartPay/{$authority}";

        return [
            'success' => true,
            'transaction_id' => $authority,
            'payment_url' => $paymentUrl,
        ];
    }

    public function verifyPayment(string $transactionId, float $amount): array {
        if ($this->merchantId === '') {
            return ['success' => false, 'message' => 'Zarinpal merchant ID is not configured'];
        }

        $payload = [
            'merchant_id' => $this->merchantId,
            'amount' => (int)round($amount),
            'authority' => $transactionId,
        ];

        $response = $this->httpPost($this->apiUrl . '/verify.json', $payload);

        if (!$response || !isset($response['data']['code'])) {
            return [
                'success' => false,
                'message' => 'Verification failed',
            ];
        }

        $code = (int)$response['data']['code'];
        // 100 = newly verified, 101 = already verified
        if ($code === 100 || $code === 101) {
            return [
                'success' => true,
                'transaction_id' => $transactionId,
                'reference_id' => $response['data']['ref_id'] ?? null,
                'amount' => $amount,
                'code' => $code,
            ];
        }

        return [
            'success' => false,
            'message' => 'Payment not successful',
            'error_code' => $code,
        ];
    }

    public function getCallbackUrl(): string {
        return $this->callbackUrl;
    }

    private function httpPost(string $url, array $data): ?array {
        if (!function_exists('curl_init')) {
            return null;
        }
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);

        $response = curl_exec($ch);
        if ($response === false) {
            error_log('Zarinpal cURL error: ' . curl_error($ch));
            curl_close($ch);
            return null;
        }
        curl_close($ch);

        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : null;
    }
}
