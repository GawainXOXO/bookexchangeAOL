<?php

namespace Database\Seeders;

use App\Models\Format;
use Illuminate\Database\Seeder;

class FormatSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Soft Cover', 'Hard Cover', 'Digital'] as $name) {
            Format::create(['name' => $name]);
        }
    }
}
