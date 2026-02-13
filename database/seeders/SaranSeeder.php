<?php

namespace Database\Seeders;

use App\Models\Saran;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Saran::create([
            'id' => 1,
            'user_id' => 9,
            'departemen_id' => 1, 
            'content' => 'AC di ruang kelas panas sekali',
            'status' => 'new',
            'response_text' => 'Baiklah, kami akan segera memperbaiki AC tersebut',
            'photo_proof' => null,
            'response_photo' => null,
        ]);
    }
}
