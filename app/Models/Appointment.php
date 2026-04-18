<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospital_id',
        'doctor_id',
        'patient_id',
        'appointment_time',
        'status',
        'queue_number',
        'patient_name',      // تأكد من وجود هذا
        'patient_surname',   // تأكد من وجود هذا
        'patient_phone',
        'medical_notes',
        'dental_procedure',
        'duration_minutes',
        'dental_chair'
    ];

    protected static function booted()
    {
        if (auth()->check() && auth()->user()->hospital_id) {
            static::addGlobalScope('hospital', function (\Illuminate\Database\Eloquent\Builder $builder) {
                $builder->where('hospital_id', auth()->user()->hospital_id);
            });
        }
    }

    // أضف هذه العلاقة هنا:
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    // علاقة إضافية للطبيب (اختياري لكن مفيد)
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }
}