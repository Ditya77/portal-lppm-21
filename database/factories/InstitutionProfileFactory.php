<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InstitutionProfile>
 */
class InstitutionProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'key' => 'lppm-'.fake()->unique()->slug(2),
            'chairman_name' => fake()->name(),
            'greeting' => fake()->paragraph(),
            'vision' => fake()->sentence(),
            'missions' => [fake()->sentence(), fake()->sentence()],
            'study_programs' => ['Teknik Sipil', 'Teknik Elektro'],
            'facilities' => ['Laboratorium Penelitian', 'Ruang Serbaguna'],
        ];
    }
}
