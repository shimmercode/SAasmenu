<?php
namespace App\Services\Payment;

class ZarinpalGateway implements PaymentGatewayInterface {
    
    private string $merchantId;
    private bool $sandbox;
    private string $callbackUrl;
    private string $apiUrl;
    
    public function __construct(string $merchantId, bool $sandbox, string $callbackUrl) {
        $this->merchantId = $merchantId;
        $this->sandbox = $sandbox;
        $this->callbackUrl = $callbackUrl;
        $this->apiUrl = $sandbox 
            ? 'https://sandbox.zarinpal.com/pg/v4/payment'
            : 'https://api.zarinpal.com/pg/v4/payment';
    }
    
    public function createPayment(array $data): array {
        $payload = [
            'merchant_id' => $this->merchantId,
            'amount' => $data['amount'],
            'callback_url' => $this->callbackUrl,
            'description' => $data['description'] ?? 'پرداخت اشتراک',
            'metadata' => [
                'email' => $data['email'] ?? '',
                'mobile' => $data['mobile'] ?? '',
            ],
        ];
        
        $response = $this->httpPost($this->apiUrl . '/request.json', $payload);
        
        if (!$response || !isset($response['data']['authority'])) {
            return [
                'success' => false,
                'message' => 'Failed to create payment',
                'error' => $response['errors'] ?? 'Unknown error',
            ];
        }
        
        $authority = $response['data']['authority'];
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
        $payload = [
            'merchant_id' => $this->merchantId,
            'amount' => $amount,
            'authority' => $transactionId,
        ];
        
        $response = $this->httpPost($this->apiUrl . '/verify.json', $payload);
        
        if (!$response || !isset($response['data']['code'])) {
            return [
                'success' => false,
                'message' => 'Verification failed',
            ];
        }
        
        if ($response['data']['code'] === 100) {
            return [
                'success' => true,
                'transaction_id' => $transactionId,
                'reference_id' => $response['data']['ref_id'] ?? null,
                'amount' => $amount,
            ];
        }
        
        return [
            'success' => false,
            'message' => 'Payment not successful',
            'error_code' => $response['data']['code'],
        ];
    }
    
    public function getCallbackUrl(): string {
        return $this->callbackUrl;
    }
    
    private function httpPost(string $url, array $data): ?array {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return $response ? json_decode($response, true) : null;
    }
}
