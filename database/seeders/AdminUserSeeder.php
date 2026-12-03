<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the default admin account.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'yoga@gmail.com'],
            [
                'name' => 'Admin Portofolio',
                'password' => Hash::make('password'),
            ]
        );
    }
}
