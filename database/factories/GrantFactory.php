<?php

namespace Database\Factories;

use App\Models\GrantCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Grant>
 */
class GrantFactory extends Factory
{
    public function definition(): array
    {
        $title = ucfirst(fake()->unique()->sentence(4));

        return [
            'category_id' => GrantCategory::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 9999),
            'type' => fake()->randomElement(['penelitian', 'pengabdian']),
            'year' => fake()->year(),
            'quota' => fake()->numberBetween(5, 50),
            'status' => fake()->randomElement(['dibuka', 'segera_ditutup', 'ditutup']),
            'summary' => fake()->paragraph(),
            'thumbnail_url' => null,
            'published_at' => now(),
        ];
    }
}
