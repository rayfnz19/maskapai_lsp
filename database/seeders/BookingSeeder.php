<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Flight;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@lsp.com')->first();
        if (! $user) {
            return;
        }

        $flights = Flight::orderBy('id')->take(4)->get();
        if ($flights->count() < 4) {
            return;
        }

        $bookings = [
            [
                'flight' => $flights[0],
                'booking_code' => 'BK-SEED-0001',
                'status' => 'pending',
                'midtrans_status' => null,
                'midtrans_order_id' => null,
                'paid_at' => null,
            ],
            [
                'flight' => $flights[1],
                'booking_code' => 'BK-SEED-0002',
                'status' => 'paid',
                'midtrans_status' => 'settlement',
                'midtrans_order_id' => 'BOOK-SEED-PAID-0002',
                'paid_at' => now()->subDay(),
            ],
            [
                'flight' => $flights[2],
                'booking_code' => 'BK-SEED-0003',
                'status' => 'canceled',
                'midtrans_status' => 'cancel',
                'midtrans_order_id' => 'BOOK-SEED-CANCEL-0003',
                'paid_at' => null,
            ],
            [
                'flight' => $flights[3],
                'booking_code' => 'BK-SEED-0004',
                'status' => 'pending',
                'midtrans_status' => null,
                'midtrans_order_id' => null,
                'paid_at' => null,
            ],
        ];

        foreach ($bookings as $item) {
            /** @var \App\Models\Flight $flight */
            $flight = $item['flight'];

            Booking::create([
                'user_id' => $user->id,
                'flight_id' => $flight->id,
                'booking_code' => $item['booking_code'],
                'passenger_name' => $user->name,
                'status' => $item['status'],
                'total_amount' => $flight->price,
                'midtrans_order_id' => $item['midtrans_order_id'],
                'midtrans_status' => $item['midtrans_status'],
                'paid_at' => $item['paid_at'],
            ]);

            if ($item['status'] !== 'canceled' && $flight->stock > 0) {
                $flight->decrement('stock');
            }
        }
    }
}

