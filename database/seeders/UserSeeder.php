<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Default Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'email_verified_at' => now(),
            'password' => Hash::make('admin123'),
            'remember_token' => Str::random(10),
            'role' => 'admin',
            'alamat' => 'Alamat',
            'telepon' => '08999999999',
        ]);

        // Default Customer
        User::create([
            'name' => 'Customer User',
            'email' => 'customer@test.com',
            'email_verified_at' => now(),
            'password' => Hash::make('customer123'),
            'remember_token' => Str::random(10),
            'role' => 'customer',
            'alamat' => 'Alamat',
            'telepon' => '08111111111',
        ]);
    }
}
