<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patient extends Model
{
    use HasFactory;

    // هذا السطر هو "تصريح الدخول" للبيانات. بدونه، الجدول سيبقى فارغاً دائماً.
    protected $fillable = [
        'hospital_id',
        'name',
        'phone',
        'email',
        'dob',
        'medical_history'
    ];

    protected static function booted()
    {
        if (auth()->check() && auth()->user()->hospital_id) {
            static::addGlobalScope('hospital', function (\Illuminate\Database\Eloquent\Builder $builder) {
                $builder->where('hospital_id', auth()->user()->hospital_id);
            });
        }
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}