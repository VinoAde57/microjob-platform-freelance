<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransQrisService
{
    private string $baseUrl;
    private string $serverKey;

    public function __construct()
    {
        $isProduction = (bool) config('services.midtrans.is_production', false);
        $this->baseUrl = $isProduction
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
        $this->serverKey = (string) config('services.midtrans.server_key', '');
    }

    /**
     * Membuat transaksi QRIS di Midtrans Core API.
     *
     * @return array<string, mixed>
     */
    public function createQrisCharge(
        string $orderId,
        int $grossAmount,
        string $itemName,
        string $customerName,
        string $customerEmail
    ): array {
        $this->ensureServerKeyConfigured();

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->acceptJson()
                ->asJson()
                ->timeout(20)
                ->post($this->baseUrl . '/v2/charge', [
                    'payment_type' => 'qris',
                    'transaction_details' => [
                        'order_id' => $orderId,
                        'gross_amount' => $grossAmount,
                    ],
                    'item_details' => [
                        [
                            'id' => $orderId,
                            'price' => $grossAmount,
                            'quantity' => 1,
                            'name' => mb_substr($itemName, 0, 50),
                        ],
                    ],
                    'customer_details' => [
                        'first_name' => $customerName,
                        'email' => $customerEmail,
                    ],
                    'qris' => [
                        'acquirer' => 'gopay',
                    ],
                ]);
        } catch (ConnectionException $e) {
            throw new RuntimeException('Gagal terhubung ke server Midtrans: ' . $e->getMessage(), 0, $e);
        }

        $body = $response->json() ?? [];
        $statusCode = (string) ($body['status_code'] ?? $response->status());

        if (! $response->successful() || ! in_array($statusCode, ['200', '201'], true)) {
            $message = (string) ($body['status_message'] ?? 'Gagal membuat transaksi QRIS di Midtrans.');
            throw new RuntimeException($message);
        }

        return $body;
    }

    /**
     * Mengecek status transaksi berdasarkan order_id.
     *
     * @return array<string, mixed>
     */
    public function getTransactionStatus(string $orderId): array
    {
        $this->ensureServerKeyConfigured();

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->acceptJson()
                ->timeout(20)
                ->get($this->baseUrl . '/v2/' . urlencode($orderId) . '/status');
        } catch (ConnectionException $e) {
            throw new RuntimeException('Gagal memeriksa status transaksi ke Midtrans: ' . $e->getMessage(), 0, $e);
        }

        $body = $response->json() ?? [];

        if (! $response->successful()) {
            $message = (string) ($body['status_message'] ?? 'Gagal mengambil status transaksi dari Midtrans.');
            throw new RuntimeException($message);
        }

        return $body;
    }

    /**
     * Memverifikasi signature notifikasi webhook Midtrans.
     */
    public function isValidSignature(
        string $orderId,
        string $statusCode,
        string $grossAmount,
        string $signatureKey
    ): bool {
        $this->ensureServerKeyConfigured();

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        return hash_equals($expected, $signatureKey);
    }

    private function ensureServerKeyConfigured(): void
    {
        if (trim($this->serverKey) === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum diatur di file .env.');
        }
    }
}