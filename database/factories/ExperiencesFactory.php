<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Experience>
 */
class ExperienceFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $companies = ['PT. Tech Solutions', 'Creative Studio', 'Freelance', 'Startup Dev'];
        $titles = ['Junior Web Developer', 'Frontend Developer', 'UI/UX Designer', 'Internship'];

        $startDate = $this->faker->dateTimeBetween('-5 years', '-1 year');
        $endDate = $this->faker->boolean(70) ? $this->faker->dateTimeBetween($startDate, 'now') : null; // 70% ada end date

        return [
            'title' => $this->faker->randomElement($titles),
            'company' => $this->faker->randomElement($companies),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate ? $endDate->format('Y-m-d') : null,
            'description' => $this->faker->paragraph(2),
        ];
    }
}