<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $fillable = [
        'name',
        'domain',
        'address',
        'phone',
        'logo',
        'primary_color',
        'secondary_color',
        'font_family',
        'custom_footer',
        'is_active',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
