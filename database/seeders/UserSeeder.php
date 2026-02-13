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
                'password' => Hash::make('admin'),
            ],
            [
                'id' => 2,
                'role_id' => 3,
                'nama'  => 'Dosen',
                'email' => 'dosen@gmail.com',
                'password' => Hash::make('dosen'),
            ],
            [
                'id' =>3,
                'role_id' => 2,
                'nama'  => 'StaffFasilitas',
                'email' => 'fasilitas@gmail.com',
                'password' => Hash::make('fasilitas'),
            ],
            [
                'id' => 4,
                'role_id' => 2,
                'nama'  => 'StaffAkademik',
                'email' => 'akademik@gmail.com',
                'password' => Hash::make('akademik'),
            ],
            [
                'id' => 5,
                'role_id' => 2,
                'nama'  => 'StaffTU',
                'email' => 'tu@gmail.com',
                'password' => Hash::make('tu'),
            ],
            [
                'id' => 6,
                'role_id' => 2,
                'nama'  => 'StaffKemahasiswaan',
                'email' => 'kemahasiswaan@gmail.com',
                'password' => Hash::make('kemahasiswaan'),
            ],
            [
                'id' => 7,
                'role_id' => 2,
                'nama'  => 'StaffKeuangan',
                'email' => 'keuangan@gmail.com',
                'password' => Hash::make('keuangan'),
            ],
            [
                'id' => 8,
                'role_id' => 3,
                'nama'  => 'StaffUmum',
                'email' => 'umum@gmail.com',
                'password' => Hash::make('umum'),
            ],
            [
                'id' => 9,
                'role_id' => 3,
                'nama'  => 'Mahasiswa',
                'email' => 'mahasiswa@gmail.com',
                'password' => Hash::make('mahasiswa'),
            ],
            [
                'id' => 10,
                'role_id' => 3,
                'nama'  => 'Orangtua',
                'email' => 'oarangtua@gmail.com',
                'password' => Hash::make('orangtua'),
            ],
            [
                'id' => 11,
                'role_id' => 3,
                'nama'  => 'Guest',
                'email' => 'guest@gmail.com',
                'password' => Hash::make('guest'),
            ],
        ];

        foreach ($users as $data) {
            User::create([
                'id'            => $data['id'],
                'role_id'       => $data['role_id'],
                'nama'          => $data['nama'],
                'email'         => $data['email'],
                'password'      => $data['password'],
                'jenis_kelamin' => null,
                'tanggal_lahir' => null,
            ]);
        }
    }
}
