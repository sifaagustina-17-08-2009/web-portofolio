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
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3), // judul project
            'description' => $this->faker->paragraph(2), // deskripsi project
            'image' => 'project' . $this->faker->numberBetween(1, 10) . '.jpg', // nama gambar contoh
            'link' => $this->faker->url(), // link project
        ];
    }
}