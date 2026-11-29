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
        User::updateOrCreate(
            ['email' => 'admin@mcbbank.com'],
            ['name' => 'Manager MCB', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'cashier@mcbbank.com'],
            ['name' => 'Cashier MCB', 'password' => Hash::make('password'), 'role' => 'cashier']
        );

        User::updateOrCreate(
            ['email' => 'client@mcbbank.com'],
            ['name' => 'Client MCB', 'password' => Hash::make('password'), 'role' => 'client']
        );
    }
}
