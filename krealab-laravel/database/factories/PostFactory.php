<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(5);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'category' => 'ia',
            'excerpt' => fake()->sentence(15),
            'body' => "## Introducción\n\n".fake()->paragraphs(3, true),
            'is_published' => true,
            'published_at' => now()->subDay(),
        ];
    }
}
