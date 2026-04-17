<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            ['name' => 'HTML', 'level' => 'Expert'],
            ['name' => 'CSS', 'level' => 'Expert'],
            ['name' => 'JavaScript', 'level' => 'Intermediate'],
            ['name' => 'PHP', 'level' => 'Intermediate'],
            ['name' => 'Laravel', 'level' => 'Intermediate'],
            ['name' => 'MySQL', 'level' => 'Intermediate'],
            ['name' => 'Bootstrap', 'level' => 'Expert'],
            ['name' => 'UI/UX Design', 'level' => 'Beginner'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}