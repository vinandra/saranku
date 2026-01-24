<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mahasiswa::create([
            'id' => 1,
            'user_id' => 3,
            'nim' => 'A11.2022.14024',
            'fakultas' => 'FIK',
            'prodi' => 'Teknik Informatika',
            'status_mahasiswa' => 'aktif',
        ]);
    }
}
