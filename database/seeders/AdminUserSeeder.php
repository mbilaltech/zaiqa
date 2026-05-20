<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(




            ['email' => 'admin@zaiqa.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Shop Boy
        User::updateOrCreate(
            ['email' => 'shopboy@zaiqa.com'],
            [
                'name' => 'Shop Boy',
                'password' => Hash::make('password'),
                'role' => 'shop_boy',
            ]
        );

        // Stakeholder
        User::updateOrCreate(
            ['email' => 'stakeholder@zaiqa.com'],
            [
                'name' => 'Stakeholder',
                'password' => Hash::make('password'),
                'role' => 'stakeholder',
            ]
        );
    }
}
