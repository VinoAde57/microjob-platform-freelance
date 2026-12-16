<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Payment;
use App\Services\MidtransQrisService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class QrisPaymentController extends Controller
{
    public function __construct(
        private readonly MidtransQrisService $midtransQrisService
    ) {}

    /**
     * Membuat transaksi QRIS setelah hasil pekerjaan disetujui owner.
     */
    public function create(Contract $contract): RedirectResponse
    {
        $userId = (int) Auth::id();
        $ownerId = (int) ($contract->owner_id ?? $contract->jobListing?->user_id);

        abort_unless($userId === $ownerId, 403, 'Hanya owner kontrak yang dapat melakukan pembayaran.');

        abort_unless(
            in_array($contract->status, [
                Contract::STATUS_APPROVED,
                Contract::STATUS_AWAITING_PAYMENT,
            ], true),
            422,
            'Pembayaran QRIS hanya dapat dibuat setelah hasil pekerjaan disetujui oleh owner.'
        );

        // Jika sudah ada transaksi pending yang belum kedaluwarsa, arahkan langsung ke halaman QRIS.
        $existingPending = Payment::where('contract_id', $contract->id)
            ->where('status', Payment::STATUS_PENDING)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest()
            ->first();

        if ($existingPending) {
            return redirect()->route('contracts.qris.show', $contract);
        }

        $grossAmount = (int) round((float) $contract->amount);
        if ($grossAmount <= 0) {
            return back()->withErrors([
                'payment' => 'Nominal kontrak tidak valid untuk pembayaran QRIS.',
            ]);
        }

        $orderId = 'CONTRACT-' . $contract->id . '-' . now()->format('YmdHis') . '-' . random_int(100, 999);
        $itemName = 'Kontrak #' . $contract->id . ' - ' . ($contract->jobListing->title ?? 'Pekerjaan');
        $ownerName = $contract->owner?->name ?? Auth::user()?->name ?? 'Owner';
        $ownerEmail = $contract->owner?->email ?? Auth::user()?->email ?? 'owner@example.com';

        try {
            $gatewayResponse = $this->midtransQrisService->createQrisCharge(
                orderId: $orderId,
                grossAmount: $grossAmount,
                itemName: $itemName,
                customerName: $ownerName,
                customerEmail: $ownerEmail
            );
        } catch (Throwable $e) {
            return back()->withErrors([
                'payment' => $e->getMessage(),
            ]);
        }

        $qrUrl = $this->extractQrUrl($gatewayResponse);
        $qrString = $gatewayResponse['qr_string'] ?? null;
        $expiresAt = ! empty($gatewayResponse['expiry_time'])
            ? Carbon::parse($gatewayResponse['expiry_time'])
            : now()->addMinutes(15);

        DB::transaction(function () use (
            $contract,
            $userId,
            $orderId,
            $grossAmount,
            $qrString,
            $qrUrl,
            $expiresAt,
            $gatewayResponse
        ) {
            Payment::create([
                'contract_id' => $contract->id,
                'payer_id' => $userId,
                'order_id' => $orderId,
                'gateway' => 'midtrans',
                'payment_method' => 'qris',
                'gateway_transaction_id' => $gatewayResponse['transaction_id'] ?? null,
                'amount' => $grossAmount,
                'qr_string' => is_string($qrString) ? $qrString : null,
                'qr_url' => $qrUrl,
                'status' => Payment::STATUS_PENDING,
                'expires_at' => $expiresAt,
                'raw_response' => $gatewayResponse,
            ]);

            if ($contract->status !== Contract::STATUS_PAID) {
                $contract->update([
                    'status' => Contract::STATUS_AWAITING_PAYMENT,
                ]);
            }
        });

        return redirect()
            ->route('contracts.qris.show', $contract)
            ->with('success', 'Kode QRIS berhasil dibuat. Silakan scan untuk menyelesaikan pembayaran.');
    }

    /**
     * Menampilkan halaman kode QRIS dan status pembayaran.
     */
    public function show(Contract $contract): View
    {
        $userId = (int) Auth::id();
        $ownerId = (int) ($contract->owner_id ?? $contract->jobListing?->user_id);
        $workerId = (int) ($contract->worker_id ?? $contract->application?->user_id);

        abort_unless(
            in_array($userId, [$ownerId, $workerId], true),
            403,
            'Anda tidak memiliki akses ke halaman pembayaran kontrak ini.'
        );

        $contract->load(['jobListing', 'owner', 'worker']);

        $payment = Payment::where('contract_id', $contract->id)
            ->latest()
            ->first();

        $isOwner = $userId === $ownerId;

        return view('contracts.qris', compact('contract', 'payment', 'isOwner'));
    }

    /**
     * Mengecek status transaksi terbaru ke Midtrans dan memperbarui database jika sudah lunas.
     */
    public function checkStatus(Contract $contract): RedirectResponse
    {
        $userId = (int) Auth::id();
        $ownerId = (int) ($contract->owner_id ?? $contract->jobListing?->user_id);
        $workerId = (int) ($contract->worker_id ?? $contract->application?->user_id);

        abort_unless(
            in_array($userId, [$ownerId, $workerId], true),
            403,
            'Anda tidak memiliki akses ke pembayaran kontrak ini.'
        );

        $payment = Payment::where('contract_id', $contract->id)
            ->latest()
            ->first();

        if (! $payment) {
            return redirect()
                ->route('contracts.show', $contract)
                ->withErrors(['payment' => 'Transaksi pembayaran QRIS belum dibuat.']);
        }

        if ($payment->status === Payment::STATUS_PAID) {
            return redirect()
                ->route('contracts.qris.show', $contract)
                ->with('success', 'Pembayaran QRIS sudah lunas.');
        }

        try {
            $statusResponse = $this->midtransQrisService->getTransactionStatus($payment->order_id);
        } catch (Throwable $e) {
            return back()->withErrors([
                'payment' => $e->getMessage(),
            ]);
        }

        $this->applyGatewayStatus($payment, $statusResponse);

        return redirect()
            ->route('contracts.qris.show', $contract)
            ->with('success', 'Status pembayaran berhasil diperbarui: ' . strtoupper($payment->fresh()->status));
    }

    /**
     * Menerima notifikasi webhook dari Midtrans.
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        /** @var array<string, mixed> $payload */
        $payload = $request->all();

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return response()->json(['message' => 'Payload tidak lengkap.'], 422);
        }

        if (! $this->midtransQrisService->isValidSignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $payment = Payment::where('order_id', $orderId)->first();
        if (! $payment) {
            return response()->json(['message' => 'Transaksi tidak ditemukan.'], 404);
        }

        try {
            $this->applyGatewayStatus($payment, $payload);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Gagal memproses notifikasi: ' . $e->getMessage()], 500);
        }

        return response()->json(['message' => 'OK']);
    }

    /**
     * Menyelaraskan status Payment dan Contract berdasarkan status transaksi gateway.
     *
     * @param  array<string, mixed>  $gatewayData
     */
    private function applyGatewayStatus(Payment $payment, array $gatewayData): void
    {
        $transactionStatus = (string) ($gatewayData['transaction_status'] ?? '');
        $fraudStatus = (string) ($gatewayData['fraud_status'] ?? 'accept');

        DB::transaction(function () use ($payment, $gatewayData, $transactionStatus, $fraudStatus) {
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            $contract = Contract::whereKey($lockedPayment->contract_id)->lockForUpdate()->firstOrFail();

            $newPaymentStatus = $lockedPayment->status;
            $paidAt = $lockedPayment->paid_at;

            if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
                $newPaymentStatus = Payment::STATUS_PAID;
                $paidAt = $paidAt ?? now();
            } elseif (in_array($transactionStatus, ['expire'], true)) {
                if ($lockedPayment->status !== Payment::STATUS_PAID) {
                    $newPaymentStatus = Payment::STATUS_EXPIRED;
                }
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'failure'], true)) {
                if ($lockedPayment->status !== Payment::STATUS_PAID) {
                    $newPaymentStatus = Payment::STATUS_FAILED;
                }
            }

            $lockedPayment->update([
                'gateway_transaction_id' => $gatewayData['transaction_id'] ?? $lockedPayment->gateway_transaction_id,
                'status' => $newPaymentStatus,
                'paid_at' => $paidAt,
                'raw_response' => $gatewayData,
            ]);

            if ($newPaymentStatus === Payment::STATUS_PAID) {
                $contract->update([
                    'status' => Contract::STATUS_PAID,
                    'paid_at' => $contract->paid_at ?? $paidAt ?? now(),
                ]);
            } elseif ($newPaymentStatus === Payment::STATUS_EXPIRED && $contract->status === Contract::STATUS_AWAITING_PAYMENT) {
                $contract->update([
                    'status' => Contract::STATUS_APPROVED,
                ]);
            }
        });
    }

    /**
     * Mengambil URL gambar QRIS dari respons Midtrans.
     *
     * @param  array<string, mixed>  $response
     */
    private function extractQrUrl(array $response): ?string
    {
        if (! empty($response['actions']) && is_array($response['actions'])) {
            foreach ($response['actions'] as $action) {
                if (! is_array($action)) {
                    continue;
                }

                $name = (string) ($action['name'] ?? '');
                $url = $action['url'] ?? null;

                if (is_string($url) && in_array($name, ['generate-qr-code', 'qr-code'], true)) {
                    return $url;
                }
            }

            foreach ($response['actions'] as $action) {
                if (is_array($action) && isset($action['url']) && is_string($action['url'])) {
                    return $action['url'];
                }
            }
        }

        return null;
    }
}