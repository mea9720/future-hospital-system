<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $fillable = [
        'name',
        'type',
        'domain',
        'address',
        'phone',
        'logo',
        'primary_color',
        'secondary_color',
        'font_family',
        'custom_footer',
        'is_active',
        'subscription_start_date',
        'subscription_end_date',
    ];

    protected $casts = [
        'subscription_start_date' => 'date',
        'subscription_end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
