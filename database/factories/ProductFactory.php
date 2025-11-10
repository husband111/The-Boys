<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $availableImages = [
            'card7.jpg',
            'card9.jpg',
            'card11.jpg',
            'card12.jpg',
            'card13.jpg',
            'card14.jpg',
        ];

        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph,
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'image' => Arr::random($availableImages),
            'sizes' => '36, 37, 38, 39, 40, 41, 42, 43, 44',
            'category_id' => \App\Models\Category::factory(),
        ];
    }
}
