<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    protected $table = 'departemen';

    protected $fillable = [
        'nama',
    ];

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class);
    }

    public function saran()
    {
        return $this->hasMany(Saran::class);
    }

    public const FASILITAS = 1;
    public const AKADEMIK = 2;
    public const TU = 3;
    public const KEMAHASISWAAN = 4;
    public const KEUANGAN = 5;
}
