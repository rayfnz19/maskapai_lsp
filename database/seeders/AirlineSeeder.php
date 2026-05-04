<?php

namespace Database\Seeders;

use App\Models\Airline;
use Illuminate\Database\Seeder;

class AirlineSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $airlines = [
            ['name' => 'Garuda Indonesia', 'code' => 'GA', 'logo' => null],
            ['name' => 'Citilink', 'code' => 'QG', 'logo' => null],
            ['name' => 'Lion Air', 'code' => 'JT', 'logo' => null],
            ['name' => 'Batik Air', 'code' => 'ID', 'logo' => null],
            ['name' => 'AirAsia Indonesia', 'code' => 'QZ', 'logo' => null],
        ];

        foreach ($airlines as $item) {
            Airline::updateOrCreate(
                ['code' => $item['code']],
                $item
            );
        }
    }
}
