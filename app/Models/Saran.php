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
        'response_text',
        'photo_proof',
        'response_photo',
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

    public function klasifikasiTerbaru()
    {
        return $this->hasOne(Klasifikasi::class)->latestOfMany();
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
