<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sinarbahari.com'],
            [
                'name' => 'Admin Sinar Bahari',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@sinarbahari.com'],
            [
                'name' => 'Kasir Sinar Bahari',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'status' => 'active',
            ]
        );
    }
}
