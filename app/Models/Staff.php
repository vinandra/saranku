<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class staff extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nip',
        'jenis_staff',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
