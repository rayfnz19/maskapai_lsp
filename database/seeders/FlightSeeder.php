<?php

namespace Database\Seeders;

use App\Models\Airline;
use App\Models\Flight;
use Illuminate\Database\Seeder;

class FlightSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $baseDate = now()->addDay()->startOfDay();

        $airlineCodes = Airline::pluck('id', 'code');

        $flights = [
            ['code' => 'GA', 'origin' => 'Jakarta (CGK)', 'destination' => 'Bali (DPS)', 'depart_hour' => 7, 'duration_min' => 115, 'price' => 1450000, 'stock' => 24],
            ['code' => 'GA', 'origin' => 'Jakarta (CGK)', 'destination' => 'Surabaya (SUB)', 'depart_hour' => 9, 'duration_min' => 95, 'price' => 980000, 'stock' => 36],
            ['code' => 'QG', 'origin' => 'Jakarta (CGK)', 'destination' => 'Yogyakarta (YIA)', 'depart_hour' => 10, 'duration_min' => 80, 'price' => 720000, 'stock' => 18],
            ['code' => 'JT', 'origin' => 'Jakarta (CGK)', 'destination' => 'Medan (KNO)', 'depart_hour' => 11, 'duration_min' => 140, 'price' => 1280000, 'stock' => 28],
            ['code' => 'ID', 'origin' => 'Jakarta (CGK)', 'destination' => 'Makassar (UPG)', 'depart_hour' => 13, 'duration_min' => 155, 'price' => 1560000, 'stock' => 32],
            ['code' => 'QZ', 'origin' => 'Bali (DPS)', 'destination' => 'Jakarta (CGK)', 'depart_hour' => 15, 'duration_min' => 115, 'price' => 1175000, 'stock' => 22],
            ['code' => 'QG', 'origin' => 'Surabaya (SUB)', 'destination' => 'Bali (DPS)', 'depart_hour' => 16, 'duration_min' => 65, 'price' => 560000, 'stock' => 16],
            ['code' => 'GA', 'origin' => 'Medan (KNO)', 'destination' => 'Jakarta (CGK)', 'depart_hour' => 19, 'duration_min' => 140, 'price' => 1325000, 'stock' => 30],
        ];

        foreach ($flights as $item) {
            $airlineId = $airlineCodes[$item['code']] ?? null;
            if (! $airlineId) {
                continue;
            }

            $departure = $baseDate->copy()->addHours($item['depart_hour']);
            $arrival = $departure->copy()->addMinutes($item['duration_min']);

            Flight::updateOrCreate(
                [
                    'airline_id' => $airlineId,
                    'origin' => $item['origin'],
                    'destination' => $item['destination'],
                    'departure_time' => $departure,
                ],
                [
                    'arrival_time' => $arrival,
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                ]
            );
        }
    }
}
