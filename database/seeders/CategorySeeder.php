<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Komik', 'Fiksi', 'Musik', 'Travel'] as $name) {
            Category::create(['name' => $name]);
        }
    }
}
