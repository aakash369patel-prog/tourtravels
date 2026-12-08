<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;

class RazorpayGateway
{
    public function createOrder(int $amountPaise, string $receipt, string $currency = 'INR'): array
    {
        $response = Http::withBasicAuth(
            config('payments.razorpay.key_id'),
            config('payments.razorpay.key_secret'),
        )->post('https://api.razorpay.com/v1/orders', [
            'amount' => $amountPaise,
            'currency' => $currency,
            'receipt' => $receipt,
            'payment_capture' => 1,
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Razorpay order error: '.$response->body());
        }

        return $response->json();
    }

    public function verifyPaymentSignature(string $orderId, string $paymentId, string $signature): bool
    {
        $secret = (string) config('payments.razorpay.key_secret');
        $payload = $orderId.'|'.$paymentId;
        $expected = hash_hmac('sha256', $payload, $secret);

        return hash_equals($expected, $signature);
    }
}