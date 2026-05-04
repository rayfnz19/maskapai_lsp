<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = ['user', 'staff', 'hrd', 'manager'];

        foreach ($roles as $role) {
            User::updateOrCreate(
                ['email' => "{$role}@lsp.com"],
                [
                    'name' => strtoupper($role),
                    'role' => $role,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
