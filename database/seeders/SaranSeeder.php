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
            'user_id' => 3,
            'content' => 'AC di ruang kelas panas sekali',
            'label' => 'Fasilitas',
            'svm_score' => 0.57219328433,
            'departemen' => 'Fasilitas',
            'sentimen' => 'negatif',
            'sub_label' => 'AC',
            'subsub_label' => 'Rusak',
            'api_id' => 3,
            'photo_proof' => null,
        ]);
    }
}
