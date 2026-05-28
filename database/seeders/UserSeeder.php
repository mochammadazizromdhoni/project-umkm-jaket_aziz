<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Poseidon
        User::create([
            'nama' => 'Administrator Poseidon',
            'email' => 'admin@gmail.com',
            'username' => 'admin',
            'password' => Hash::make('password123'),
            'hp' => '08123456789',
            'alamat' => 'Kantor Poseidon Store',
            'role' => 'admin', // Menggunakan enum admin [cite: 12]
        ]);

        // 2. Akun Pelanggan untuk Coba Belanja
        User::create([
            'nama' => 'Aziz Pelanggan',
            'email' => 'aziz@gmail.com',
            'username' => 'aziz',
            'password' => Hash::make('password123'),
            'hp' => '08987654321',
            'alamat' => 'Jl. Cirebon No. 1',
            'role' => 'pelanggan', // Menggunakan enum pelanggan [cite: 12]
        ]);
    }
}