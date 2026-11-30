<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Format;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->unique()->sentence(3),
            'author' => $this->faker->name(),
            'isbn' => $this->faker->unique()->isbn13(),
            'publisher' => $this->faker->company(),
            'publication_date' => $this->faker->date(),
            'pages' => $this->faker->numberBetween(50, 600),
            'weight_grams' => $this->faker->numberBetween(100, 900),
            'width_cm' => 13.0,
            'length_cm' => 19.0,
            'price' => $this->faker->numberBetween(20, 150) * 1000,
            'stock' => 5,
            'image' => 'images/kpop.jpeg',
            'category_id' => Category::factory(),
            'format_id' => Format::factory(),
        ];
    }
}
