<?php

namespace App\Services;

use App\Models\Booking;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function configure(): void
    {
        Config::$serverKey = (string) config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
        Config::$curlOptions = [
            CURLOPT_HTTPHEADER => [],
            CURLOPT_CAINFO => base_path('vendor/midtrans/midtrans-php/data/cacert.pem'),
        ];

        if (! (bool) config('services.midtrans.verify_ssl', true)) {
            Config::$curlOptions[CURLOPT_SSL_VERIFYPEER] = false;
            Config::$curlOptions[CURLOPT_SSL_VERIFYHOST] = false;
        }

        $overrideUrl = config('services.midtrans.override_notification_url');
        if ($overrideUrl) {
            Config::$overrideNotifUrl = (string) $overrideUrl;
        }
    }

    public function clientKey(): string
    {
        return (string) config('services.midtrans.client_key');
    }

    /**
     * @return array{token:string,redirect_url:string,order_id:string}
     */
    public function createSnapTransaction(Booking $booking, ?string $returnUrl = null): array
    {
        $this->configure();

        $orderId = $booking->midtrans_order_id ?: $this->generateOrderId($booking);
        $grossAmount = (int) round((float) ($booking->total_amount ?? $booking->flight->price ?? 0));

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

            // GoPay deeplink flow can have its own callback URL.
            $params['gopay'] = [
                'enable_callback' => true,
                'callback_url' => $returnUrl,
            ];
        }

        $transaction = Snap::createTransaction($params);

        return [
            'token' => (string) $transaction->token,
            'redirect_url' => (string) $transaction->redirect_url,
            'order_id' => $orderId,
        ];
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
        return 'BOOK-' . $booking->id . '-' . now()->format('YmdHis');
    }
}
