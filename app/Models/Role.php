<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public const ROLE_ADMIN = 1;
    public const ROLE_STAFF = 2;
    public const ROLE_USER = 3;
}
