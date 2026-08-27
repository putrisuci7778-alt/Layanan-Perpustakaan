<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
User::create([
    'name' => 'Admin Perpus',
    'username' => 'admin',
    'password' => bcrypt('admin123'),
    'role' => 'admin',
]);

User::create([
    'name' => 'Kepala Perpustakaan',
    'username' => 'kepala',
    'password' => bcrypt('kepala123'),
    'role' => 'kepala',
]);

User::create([
    'name' => 'Siswa Peminjam',
    'username' => '23012',
    'nis' => '23012',
    'password' => bcrypt('password123'),
    'role' => 'peminjam',
]);

        // 1. Akun Admin
        // User::create([
        //     'name' => 'Admin Perpus',
        //     'email' => 'admin@gmail.com',
        //     'password' => bcrypt('password'),
        //     'role' => 'admin',
        // ]);

        // // 2. Akun Kepala Perpus
        // User::create([
        //     'name' => 'Kepala Perpustakaan',
        //     'email' => 'kepala@gmail.com',
        //     'password' => bcrypt('password123'),
        //     'role' => 'kepala',
        // ]);

        // User::create([
        //     'name' => 'Siswa Peminjam',
        //     'email' => 'siswa@gmail.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'peminjam', // Role baru
        // ]);
    }
}