<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use RuntimeException;
use Throwable;

class MidtransService
{
    public function configure(): void
    {
        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum diisi di file .env');
        }

        Config::$serverKey = $serverKey;
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
        Config::$curlOptions = [
            CURLOPT_HTTPHEADER => [],
            CURLOPT_CAINFO => base_path('vendor/midtrans/midtrans-php/data/cacert.pem'),
            // Force direct connection to Midtrans (some local setups inject 127.0.0.1 proxy).
            CURLOPT_PROXY => '',
            CURLOPT_NOPROXY => '*',
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
        ];

        if (! (bool) config('services.midtrans.verify_ssl', true)) {
            Config::$curlOptions[CURLOPT_SSL_VERIFYPEER] = false;
            Config::$curlOptions[CURLOPT_SSL_VERIFYHOST] = false;
        }

        $overrideUrl = (string) config('services.midtrans.override_notification_url');
        if (
            $overrideUrl !== '' &&
            ! app()->environment('local') &&
            ! $this->isLocalhostUrl($overrideUrl)
        ) {
            Config::$overrideNotifUrl = $overrideUrl;
        }
    }

    public function clientKey(): string
    {
        return (string) config('services.midtrans.client_key');
    }

    /**
     * @return array{token:string,redirect_url:string,order_id:string}
     */
    public function createSnapTransaction(Booking $booking, ?string $returnUrl = null, bool $forceNewOrderId = false): array
    {
        $this->configure();

        $clientKey = $this->clientKey();
        if ($clientKey === '') {
            throw new RuntimeException('MIDTRANS_CLIENT_KEY belum diisi di file .env');
        }

        $grossAmount = (int) round((float) ($booking->total_amount ?? $booking->flight->price ?? 0));
        $maxAttempts = $forceNewOrderId ? 5 : 3;
        $lastException = null;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $useExistingOrderId = ! $forceNewOrderId && $attempt === 1 && ! empty($booking->midtrans_order_id);
            $orderId = $useExistingOrderId
                ? (string) $booking->midtrans_order_id
                : $this->generateOrderId($booking);

            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $grossAmount,
                ],
                'item_details' => [[
                    'id' => 'FLIGHT-' . $booking->flight_id,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => 'Tiket ' . ($booking->flight->origin ?? '-') . ' - ' . ($booking->flight->destination ?? '-'),
                ]],
                'customer_details' => [
                    'first_name' => $booking->user->name,
                    'email' => $booking->user->email,
                ],
            ];

            if ($returnUrl) {
                $params['callbacks'] = [
                    'finish' => $returnUrl,
                    'unfinish' => $returnUrl,
                    'error' => $returnUrl,
                ];

                $params['gopay'] = [
                    'enable_callback' => true,
                    'callback_url' => $returnUrl,
                ];
            }

            try {
                $transaction = Snap::createTransaction($params);

                return [
                    'token' => (string) $transaction->token,
                    'redirect_url' => (string) $transaction->redirect_url,
                    'order_id' => $orderId,
                ];
            } catch (Throwable $e) {
                $lastException = $e;
                if (! $this->isDuplicateOrderIdError($e)) {
                    throw $e;
                }
            }
        }

        if ($lastException instanceof Throwable) {
            throw $lastException;
        }

        throw new RuntimeException('Gagal membuat transaksi Midtrans.');
    }

    /**
     * @return array<string, mixed>
     */
    public function getTransactionStatus(string $orderId): array
    {
        $this->configure();

        $status = Transaction::status($orderId);

        return json_decode(json_encode($status), true) ?: [];
    }

    private function generateOrderId(Booking $booking): string
    {
        return 'BOOK-' . $booking->id . '-' . now()->format('YmdHisv') . '-' . Str::lower(Str::random(8));
    }

    private function isLocalhostUrl(string $url): bool
    {
        $host = parse_url($url, PHP_URL_HOST);
        if (! is_string($host)) {
            return false;
        }

        return in_array($host, ['127.0.0.1', 'localhost'], true);
    }

    private function isDuplicateOrderIdError(Throwable $exception): bool
    {
        $message = strtolower($exception->getMessage());

        return str_contains($message, 'order_id sudah digunakan')
            || str_contains($message, 'order id has been paid')
            || str_contains($message, 'already been taken')
            || str_contains($message, 'already exists')
            || str_contains($message, 'duplicate order');
    }
}
