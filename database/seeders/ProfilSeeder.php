<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ProfilSeeder extends Seeder
{
    public function run()
    {
        // Isi data profil
        DB::table('profiles')->insert([
            [
                'name' => 'Sifa Agustina',
                'username' => 'sifa123',
                'email' => 'sifa@gmail.com',
                'bio' => 'Saya seorang pengembang web dan pelajar.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Ahmad Ramadhan',
                'username' => 'ahmad456',
                'email' => 'ahmad@gmail.com',
                'bio' => 'Saya seorang designer UI/UX.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}