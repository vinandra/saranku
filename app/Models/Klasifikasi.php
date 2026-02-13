<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Klasifikasi extends Model
{
    protected $table = 'klasifikasi';

    protected $fillable = [
        'saran_id',
        'model',
        'label',
        'sub_label',
        'subsub_label',
        'model_score',
        'sentimen',
    ];

    public function saran()
    {
        return $this->belongsTo(Saran::class);
    }
}
