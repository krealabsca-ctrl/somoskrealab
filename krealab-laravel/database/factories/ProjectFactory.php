<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->words(2, true),
            'client' => fake()->company(),
            'category' => fake()->randomElement(['Branding', 'Web', 'Marketing', '3D']),
            'year' => 2025,
            'description' => fake()->sentence(),
            'is_published' => true,
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }
}
