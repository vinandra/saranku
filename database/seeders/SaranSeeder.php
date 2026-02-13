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
            'user_id' => 9,
            'departemen_id' => 1, 
            'content' => 'AC di ruang kelas panas sekali',
            'status' => 'new',
            'label' => 'Fasilitas',
            'svm_score' => 0.57219328433,
            'sentimen' => 'negatif',
            'sub_label' => 'AC',
            'subsub_label' => 'Rusak',
            'api_id' => null,
            'photo_proof' => null,
        ]);
    }
}
