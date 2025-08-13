<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph(20),
            'short_description' => $this->faker->paragraph(6),
            'image' => $this->faker->imageUrl,
            'link' => $this->faker->url,
            'youtube' => $this->faker->url,
            'type_id' => random_int(1, 3),
            'status' => $this->faker->randomElement(['active', 'inactive', 'completed', 'in progress']),
            'github' => $this->faker->url,
        ];
    }
}
