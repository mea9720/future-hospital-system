<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentRequest extends Model
{
    protected $fillable = ['email', 'requested_date', 'hospital_id', 'notified'];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
}
