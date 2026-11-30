<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: buku butuh kategori & format yang sudah ada.
        $this->call([
            CategorySeeder::class,
            FormatSeeder::class,
            BookSeeder::class,
        ]);
    }
}
