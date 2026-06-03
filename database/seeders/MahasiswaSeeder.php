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
            'user_id' => 9,
            'nim' => 'A11.2222.00000',
            'fakultas' => 'FIK',
            'prodi' => 'Teknik Informatika s1',
            'status_mahasiswa' => 'Aktif',
        ]);
    }
}
