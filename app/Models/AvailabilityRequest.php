<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvailabilityRequest extends Model
{
    protected $fillable = ['user_id', 'doctor_id', 'hospital_id', 'is_notified'];

    protected static function booted()
    {
        if (auth()->check() && auth()->user()->hospital_id) {
            static::addGlobalScope('hospital', function (\Illuminate\Database\Eloquent\Builder $builder) {
                $builder->where('hospital_id', auth()->user()->hospital_id);
            });
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
