<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class MidtransController extends Controller
{
    public function __construct(
        private readonly MidtransService $midtransService
    ) {
    }

    public function pay(Request $request, Booking $booking): JsonResponse
    {
        if ((int) $booking->user_id !== (int) Auth::id()) {
            abort(Response::HTTP_FORBIDDEN);
        }

        if ($booking->status === 'paid') {
            return response()->json(['message' => 'Booking ini sudah dibayar.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if ($booking->status === 'canceled') {
            return response()->json(['message' => 'Booking ini sudah dibatalkan.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $booking->loadMissing(['flight.airline', 'user']);
        if (! $booking->flight) {
            return response()->json(['message' => 'Data penerbangan tidak ditemukan.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $booking->forceFill([
            'total_amount' => $booking->total_amount ?? $booking->flight->price,
        ])->save();

        $returnPath = route('my.bookings', [], false);
        $returnUrl = rtrim($request->getSchemeAndHttpHost(), '/') . $returnPath;
        $snap = $this->midtransService->createSnapTransaction($booking, $returnUrl);

        $booking->forceFill([
            'midtrans_order_id' => $snap['order_id'],
            'midtrans_snap_token' => $snap['token'],
            'midtrans_redirect_url' => $snap['redirect_url'],
            'midtrans_status' => 'pending',
        ])->save();

        return response()->json([
            'token' => $snap['token'],
            'client_key' => $this->midtransService->clientKey(),
        ]);
    }

    public function notification(Request $request): JsonResponse
    {
        $payload = $request->all();

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $serverKey = (string) config('services.midtrans.server_key');

        if (! $orderId || ! $signatureKey) {
            return response()->json(['message' => 'Payload not valid'], Response::HTTP_BAD_REQUEST);
        }

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if (! hash_equals($expectedSignature, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], Response::HTTP_UNAUTHORIZED);
        }

        $booking = Booking::where('midtrans_order_id', $orderId)->first();
        if (! $booking) {
            return response()->json(['message' => 'Booking not found'], Response::HTTP_NOT_FOUND);
        }

        $transactionStatus = (string) ($payload['transaction_status'] ?? 'pending');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');
        $this->applyMidtransStatusUpdate($booking, $payload, $transactionStatus, $fraudStatus);

        return response()->json(['message' => 'ok']);
    }

    public function checkStatus(Booking $booking): JsonResponse
    {
        if ((int) $booking->user_id !== (int) Auth::id()) {
            abort(Response::HTTP_FORBIDDEN);
        }

        if (! $booking->midtrans_order_id) {
            return response()->json([
                'message' => 'Booking ini belum punya transaksi Midtrans. Klik tombol bayar dulu.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $payload = $this->midtransService->getTransactionStatus($booking->midtrans_order_id);
            $transactionStatus = (string) ($payload['transaction_status'] ?? 'pending');
            $fraudStatus = (string) ($payload['fraud_status'] ?? '');
            $this->applyMidtransStatusUpdate($booking, $payload, $transactionStatus, $fraudStatus);
        } catch (Throwable $e) {
            $message = $e->getMessage();
            $code = (int) $e->getCode();
            $isNotFound = $code === 404 || str_contains($message, '"status_code":"404"');

            if ($isNotFound) {
                return response()->json([
                    'message' => 'Transaksi Midtrans belum ditemukan. Biasanya karena belum memilih metode bayar. Klik "Bayar Midtrans" lalu lanjutkan pembayaran.',
                    'status' => $booking->status,
                    'midtrans_status' => $booking->midtrans_status,
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            return response()->json([
                'message' => 'Gagal cek status Midtrans: ' . $message,
            ], Response::HTTP_BAD_GATEWAY);
        }

        return response()->json([
            'message' => 'Status Midtrans berhasil diperbarui.',
            'status' => $booking->fresh()->status,
            'midtrans_status' => $booking->fresh()->midtrans_status,
        ]);
    }

    public function bookingStatuses(Request $request): JsonResponse
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->orderByDesc('id')
            ->get(['id', 'status', 'midtrans_status', 'updated_at']);

        return response()->json([
            'bookings' => $bookings,
            'server_time' => now()->toDateTimeString(),
        ]);
    }

    private function applyMidtransStatusUpdate(
        Booking $booking,
        array $payload,
        string $transactionStatus,
        string $fraudStatus
    ): void {
        $mappedStatus = $this->mapBookingStatus($transactionStatus, $fraudStatus);
        $previousStatus = $booking->status;

        DB::transaction(function () use ($booking, $mappedStatus, $payload, $transactionStatus, $previousStatus): void {
            $booking->forceFill([
                'status' => $mappedStatus,
                'midtrans_status' => $transactionStatus,
                'midtrans_transaction_id' => $payload['transaction_id'] ?? $booking->midtrans_transaction_id,
                'midtrans_payment_type' => $payload['payment_type'] ?? $booking->midtrans_payment_type,
                'paid_at' => $mappedStatus === 'paid' ? ($booking->paid_at ?? now()) : $booking->paid_at,
            ])->save();

            if ($mappedStatus === 'canceled' && $previousStatus === 'pending' && $booking->flight) {
                $booking->flight()->increment('stock');
            }
        });
    }

    private function mapBookingStatus(string $transactionStatus, string $fraudStatus): string
    {
        if ($transactionStatus === 'capture') {
            return $fraudStatus === 'accept' ? 'paid' : 'pending';
        }

        if (in_array($transactionStatus, ['settlement'], true)) {
            return 'paid';
        }

        if (in_array($transactionStatus, ['cancel', 'deny', 'expire', 'failure'], true)) {
            return 'canceled';
        }

        return 'pending';
    }
}
