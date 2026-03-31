<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@perpustakaan.com'],
            [
                'name' => 'Admin Perpustakaan',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Jl. Admin No. 1',
            ]
        );

        // Petugas
        User::updateOrCreate(
            ['email' => 'petugas@perpustakaan.com'],
            [
                'name' => 'Petugas Perpustakaan',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
                'phone' => '081234567891',
                'address' => 'Jl. Petugas No. 2',
            ]
        );

        // User
        User::updateOrCreate(
            ['email' => 'user@perpustakaan.com'],
            [
                'name' => 'User Perpustakaan',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'phone' => '081234567892',
                'address' => 'Jl. User No. 3',
            ]
        );
    }
}
