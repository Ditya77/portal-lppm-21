<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = ucfirst(fake()->unique()->sentence(4));

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 9999),
            'type' => fake()->randomElement(['berita', 'pengumuman']),
            'content' => fake()->paragraphs(3, true),
            'thumbnail_url' => null,
            'published_at' => now(),
        ];
    }
}
