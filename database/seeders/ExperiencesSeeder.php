<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Experience;

class ExperiencesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data pengalaman/experience
        $experiences = [
            [
                'title' => 'Junior Web Developer',
                'company' => 'PT. Tech Solutions',
                'start_date' => '2022-01-01',
                'end_date' => '2023-06-30',
                'description' => 'Mengembangkan website menggunakan Laravel, HTML, CSS, dan JavaScript. Terlibat dalam pembuatan dashboard internal.',
            ],
            [
                'title' => 'Freelance Frontend Developer',
                'company' => 'Self-Project / Freelance',
                'start_date' => '2023-07-01',
                'end_date' => null, // masih berjalan
                'description' => 'Membuat dan mendesain website portfolio dan landing page untuk klien.',
            ],
            [
                'title' => 'UI/UX Designer Internship',
                'company' => 'Creative Studio',
                'start_date' => '2021-06-01',
                'end_date' => '2021-12-31',
                'description' => 'Mendesain mockup dan prototype untuk aplikasi web dan mobile. Berkolaborasi dengan tim developer untuk implementasi.',
            ],
        ];

        // Insert data menggunakan Eloquent
        foreach ($experiences as $exp) {
            Experience::create($exp);
        }
    }
}