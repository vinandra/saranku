<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Saran extends Model
{
    protected $table = 'saran';

    protected $fillable = [
        'user_id',
        'departemen_id',
        'content',
        'status',
        'label',
        'svm_score',
        'sentimen',
        'sub_label',
        'subsub_label',
        'api_id',
        'photo_proof',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function departemen()
    {
        return $this->belongsTo(Departemen::class);
    }

    public function klasifikasi()
    {
        return $this->hasMany(Klasifikasi::class);
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status){
            'new' => 'Baru',
            'processing' => 'Sedang Diproses',
            'completed' => 'Selesai',
            default => 'Tidak Diketahui',
        };
    }
}
