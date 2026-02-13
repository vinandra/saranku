<?php

namespace Database\Seeders;

use App\Models\Klasifikasi;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KlasifikasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Klasifikasi::create([
            'id' => 1,
            'saran_id' => 1,
            'model' => 'SVM',
            'label' => 'Fasilitas',
            'sub_label' => 'AC',
            'subsub_label' => 'Rusak',
            'model_score' => 0.57219328433,
            'sentimen' => 'positif',
        ]);
    }
}
