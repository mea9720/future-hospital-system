<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DentalProcedure extends Model
{
    protected $fillable = ['name', 'duration_minutes', 'hospital_id'];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
}
