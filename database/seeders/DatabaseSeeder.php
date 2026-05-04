<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            ['role' => 'user', 'name' => 'User LSP', 'email' => 'user@lsp.com'],
            ['role' => 'staff', 'name' => 'Staff LSP', 'email' => 'staff@lsp.com'],
            ['role' => 'hrd', 'name' => 'HRD LSP', 'email' => 'hrd@lsp.com'],
            ['role' => 'manager', 'name' => 'Manager LSP', 'email' => 'manager@lsp.com'],
        ];

        foreach ($accounts as $account) {
            User::create([
                'name' => $account['name'],
                'email' => $account['email'],
                'role' => $account['role'],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
        }

        $this->call([
            AirlineSeeder::class,
            FlightSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
