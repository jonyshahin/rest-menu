<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);
        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . fake()->unique()->numberBetween(10, 999),
            'description' => fake()->sentence(12),
            'base_price' => fake()->randomFloat(2, 2, 20),
            'is_active' => true,
            'tags_json' => ['spicy', 'popular'][fake()->numberBetween(0, 1)] ? ['spicy'] : [],
        ];
    }
}
