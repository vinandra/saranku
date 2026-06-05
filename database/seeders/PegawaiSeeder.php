<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pegawai = [
            [
                'user_id' => 1,
                'departemen_id' => null,
                'nip' => '1234567888',
                'jenis_pegawai' => 'staff',
            ],
            [
                'user_id' => 2,
                'departemen_id' => null,
                'nip' => '1234567890',
                'jenis_pegawai' => 'dosen',
            ],
            [
                'user_id' => 3,
                'departemen_id' => 1,
                'nip' => '1234567891',
                'jenis_pegawai' => 'staff',
            ],
            [
                'user_id' => 4,
                'departemen_id' => 2,
                'nip' => '1234567892',
                'jenis_pegawai' => 'staff',
            ],
            [
                'user_id' => 5,
                'departemen_id' => 3,
                'nip' => '1234567893',
                'jenis_pegawai' => 'staff',
            ],
            [
                'user_id' => 6,
                'departemen_id' => 4,
                'nip' => '1234567894',
                'jenis_pegawai' => 'staff',
            ],
            [
                'user_id' => 7,
                'departemen_id' => 5,
                'nip' => '1234567895',
                'jenis_pegawai' => 'staff',
            ],
            [
                'user_id' => 8,
                'departemen_id' => null,
                'nip' => '1234567896',
                'jenis_pegawai' => 'staff',
            ]
        ];

        foreach ($pegawai as $data) {
            Pegawai::create([
                'user_id' => $data['user_id'],
                'departemen_id' => $data['departemen_id'],
                'nip' => $data['nip'],
                'jenis_pegawai' => $data['jenis_pegawai'],
            ]);
        }
    }
}
