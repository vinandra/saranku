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
                'nama'  => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin'),
                'role'  => 'admin',
            ],
            [
                'id' => 2,
                'nama'  => 'Dosen',
                'email' => 'dosen@gmail.com',
                'password' => Hash::make('dosen'),
                'role'  => 'dosen',
            ],
            [
                'id' => 3,
                'nama'  => 'Mahasiswa',
                'email' => 'mahasiswa@gmail.com',
                'password' => Hash::make('mahasiswa'),
                'role'  => 'mahasiswa',
            ],
            [
                'id' => 4,
                'nama'  => 'Orangtua',
                'email' => 'oarangtua@gmail.com',
                'password' => Hash::make('orangtua'),
                'role'  => 'orangtua',
            ],
            [
                'id' => 5,
                'nama'  => 'Guest',
                'email' => 'guest@gmail.com',
                'password' => Hash::make('guest'),
                'role'  => 'guest',
            ],
        ];

        foreach ($users as $data) {
            User::create([
                'id'            => $data['id'],
                'nama'          => $data['nama'],
                'email'         => $data['email'],
                'password'      => $data['password'],
                'role'          => $data['role'],
                'jenis_kelamin' => null,
                'tanggal_lahir' => null,
            ]);
        }
    }
}
