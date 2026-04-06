<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patient extends Model
{
    use HasFactory;

    // هذا السطر هو "تصريح الدخول" للبيانات. بدونه، الجدول سيبقى فارغاً دائماً.
    protected $fillable = [
        'name',
        'phone',
        'email',
        'dob',
        'medical_history'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}