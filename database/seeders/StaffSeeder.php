<?php

namespace Database\Seeders;


use App\Models\User;
use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staffUsers = [
            [
                'nama'        => 'Staff Fasilitas',
                'email'       => 'fasilitas@gmail.com',
                'password'    => Hash::make('fasilitas'),
                'jenis_staff' => 'staff_fasilitas',
                'nip'         => 'NIPF001',
            ],
            [
                'nama'        => 'Staff Akademik',
                'email'       => 'akademik@gmail.com',
                'password'    => Hash::make('akademik'),
                'jenis_staff' => 'staff_akademik',
                'nip'         => 'NIPA001',
            ],
            [
                'nama'        => 'Staff TU',
                'email'       => 'tu@gmail.com',
                'password'    => Hash::make('tu'),
                'jenis_staff' => 'staff_tu',
                'nip'         => 'NIPT001',
            ],
            [
                'nama'        => 'Staff Kemahasiswaan',
                'email'       => 'kemahasiswaan@gmail.com',
                'password'    => Hash::make('kemahasiswaan'),
                'jenis_staff' => 'staff_kemahasiswaan',
                'nip'         => 'NIPK001',
            ],
            [
                'nama'        => 'Staff Keuangan',
                'email'       => 'keuangan@gmail.com',
                'password'    => Hash::make('keuangan'),
                'jenis_staff' => 'staff_keuangan',
                'nip'         => 'NIPKEU001',
            ],
            [
                'nama'        => 'Staff Umum',
                'email'       => 'umum@gmail.com',
                'password'    => Hash::make('umum'),
                'jenis_staff' => 'staff_umum',
                'nip'         => 'NIPU001',
            ],
        ];

        foreach ($staffUsers as $data) {
            $user = User::create([
                'nama'          => $data['nama'],
                'email'         => $data['email'],
                'password'      => $data['password'],
                'role'          => 'staff',              
                'jenis_kelamin' => null,
                'tanggal_lahir' => null,
            ]);

            
            Staff::create([
                'user_id'    => $user->id,
                'nip'        => $data['nip'],
                'jenis_staff'=> $data['jenis_staff'],
            ]);
        }
    }
}
