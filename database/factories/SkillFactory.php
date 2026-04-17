<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Skill>
 */
class SkillFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $levels = ['Beginner', 'Intermediate', 'Expert'];

        return [
            'name' => $this->faker->unique()->word(),  // nama skill acak
            'level' => $this->faker->randomElement($levels), // level acak dari Beginner, Intermediate, Expert
        ];
    }
}