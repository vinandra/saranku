<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'id' => 1,
                'role_id' => 1,
                'nama'  => 'Admin',
                'email' => 'admin@gmail.com',
            ],
            [
                'id' => 2,
                'role_id' => 3,
                'nama'  => 'Dosen',
                'email' => 'dosen@gmail.com',
            ],
            [
                'id' =>3,
                'role_id' => 2,
                'nama'  => 'StaffFasilitas',
                'email' => 'fasilitas@gmail.com',
            ],
            [
                'id' => 4,
                'role_id' => 2,
                'nama'  => 'StaffAkademik',
                'email' => 'akademik@gmail.com',
            ],
            [
                'id' => 5,
                'role_id' => 2,
                'nama'  => 'StaffTU',
                'email' => 'tu@gmail.com',
            ],
            [
                'id' => 6,
                'role_id' => 2,
                'nama'  => 'StaffKemahasiswaan',
                'email' => 'kemahasiswaan@gmail.com',
            ],
            [
                'id' => 7,
                'role_id' => 2,
                'nama'  => 'StaffKeuangan',
                'email' => 'keuangan@gmail.com',
            ],
            [
                'id' => 8,
                'role_id' => 3,
                'nama'  => 'StaffUmum',
                'email' => 'umum@gmail.com',
            ],
            [
                'id' => 9,
                'role_id' => 3,
                'nama'  => 'Mahasiswa',
                'email' => 'mahasiswa@gmail.com',
            ],
            [
                'id' => 10,
                'role_id' => 3,
                'nama'  => 'Orangtua',
                'email' => 'orangtua@gmail.com',
            ],
            [
                'id' => 11,
                'role_id' => 3,
                'nama'  => 'Guest',
                'email' => 'guest@gmail.com',
            ],
            [
                'id' => 12,
                'role_id' => 3,
                'nama' => 'Anonim',
                'email' => 'anonim@gmail.com',
            ]
        ];

        foreach ($users as $data) {
            User::create([
                'id'            => $data['id'],
                'role_id'       => $data['role_id'],
                'nama'          => $data['nama'],
                'email'         => $data['email'],
                'jenis_kelamin' => null,
                'tanggal_lahir' => null,
            ]);
        }
    }
}
