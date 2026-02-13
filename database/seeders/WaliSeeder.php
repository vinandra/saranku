<?php

namespace Database\Seeders;

use App\Models\Wali;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class WaliSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Wali::create([
            'user_id' => 10,
            'mahasiswa_id' => 1,
            'hubungan' => 'ibu',
        ]);
    }
}
