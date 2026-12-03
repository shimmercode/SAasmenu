<?php
namespace App\Services\Payment;

interface PaymentGatewayInterface {
    public function createPayment(array $data): array;
    public function verifyPayment(string $transactionId, float $amount): array;
    public function getCallbackUrl(): string;
}
