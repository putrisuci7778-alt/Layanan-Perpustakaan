<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Memanggil UserSeeder agar dijalankan
        $this->call([
            UserSeeder::class,
            // Kalau kamu punya seeder Buku atau Anggota, taruh di sini juga ya beb
        ]);
    }
}