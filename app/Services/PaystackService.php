<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaystackService
{
    private string $secretKey;
    private string $baseUrl;

    public function __construct()
    {
        $this->secretKey = trim(config('paystack.secret_key'));
        $this->baseUrl   = trim(config('paystack.payment_url'), '/');
    }

    private function client(): PendingRequest
    {
        return Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->secretKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->timeout(30);
    }

    /**
     * Initialize a transaction
     */
    public function initializeTransaction(array $data): array
    {
        $payload = [
            'email' => $data['email'],
            'amount' => (int) round($data['amount'] * 100), // Convert to kobo
            'reference' => $data['reference'],
            'currency' => $data['currency'] ?? 'NGN',
            'metadata' => [
                'order_id' => $data['order_id'] ?? '',
                'order_number' => $data['order_number'] ?? '',
                'customer_name' => $data['customer_name'] ?? '',
                'customer_email' => $data['email'],
            ],
            'callback_url' => route('payment.callback'),
        ];

        try {
            $response = $this->client()->post("{$this->baseUrl}/transaction/initialize", $payload);
            
            if ($response->successful() && $response->json('status') === true) {
                return [
                    'success' => true,
                    'payment_url' => $response->json('data.authorization_url'),
                    'access_code' => $response->json('data.access_code'),
                    'reference' => $response->json('data.reference'),
                ];
            }

            Log::error('Paystack init failed', [
                'response' => $response->json(),
                'order_id' => $data['order_id'] ?? 'unknown',
            ]);

            return [
                'success' => false,
                'message' => $response->json('message', 'Initialization failed')
            ];

        } catch (\Exception $e) {
            Log::error('Paystack init exception', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'Could not connect to payment provider'
            ];
        }
    }

    /**
     * Verify a transaction
     */
    public function verifyTransaction(string $reference): array
    {
        try {
            $response = $this->client()
                ->get("{$this->baseUrl}/transaction/verify/{$reference}");

            if ($response->successful() && $response->json('status') === true) {
                $data = $response->json('data');
                $status = $data['status'];

                return [
                    'success' => true,
                    'paid' => $status === 'success',
                    'status' => $status,
                    'amount' => $data['amount'] / 100,
                    'currency' => $data['currency'],
                    'reference' => $data['reference'],
                    'channel' => $data['channel'],
                    'paid_at' => $data['paid_at'] ?? null,
                    'metadata' => $data['metadata'] ?? [],
                ];
            }

            return [
                'success' => false,
                'paid' => false,
                'message' => 'Verification failed'
            ];

        } catch (\Exception $e) {
            Log::error('Paystack verify exception', [
                'reference' => $reference,
                'error' => $e->getMessage(),
            ]);
            return [
                'success' => false,
                'paid' => false,
                'message' => 'Could not verify payment'
            ];
        }
    }

    /**
     * Verify webhook signature
     */
    public function verifyWebhookSignature(string $payload, string $signature): bool
    {
        $expected = hash_hmac('sha512', $payload, $this->secretKey);
        return hash_equals($expected, $signature);
    }

    /**
     * Format amount for Paystack
     */
    public function formatAmount(float $amount): int
    {
        return (int) round($amount * 100);
    }

    /**
     * Format amount for display
     */
    public function formatAmountDisplay(int $amountInKobo): float
    {
        return $amountInKobo / 100;
    }
}