<?php

namespace Database\Seeders;

use App\Models\Departemen;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DepartemenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departemen = [
            [
                'id' => 1,
                'nama' => 'Fasilitas',
            ],
            [
                'id' => 2,
                'nama' => 'Akademik',
            ],
            [
                'id' => 3,
                'nama' => 'TU',
            ],
            [
                'id' => 4,
                'nama' => 'Kemahasiswaan',
            ],
            [
                'id' => 5,
                'nama' => 'Keuangan',
            ],
        ];

        foreach ($departemen as $data) {
            Departemen::create([
                'id' => $data['id'],
                'nama' => $data['nama'],
            ]);
        };
    }
}
