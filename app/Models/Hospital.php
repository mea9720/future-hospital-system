<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'logo',
        'is_active',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
