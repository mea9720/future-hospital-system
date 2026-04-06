<?php

namespace App\Livewire\Display;

use Livewire\Component;
use App\Models\Appointment;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use Carbon\Carbon;

class PublicScreen extends Component
{
    public $doctorId;

    public function mount($doctorId)
    {
        $this->doctorId = $doctorId;
    }

    #[Layout('layouts.display')] 
    public function render()
    {
        $today = Carbon::today();
        $doctor = \App\Models\User::find($this->doctorId);

        return view('livewire.display.public-screen', [
            'doctorName' => $doctor ? 'د. ' . $doctor->name : 'عيادة عامة',
            
            // جلب المريض الحالي مع التأكد من أنه حجز اليوم
            'nowCalling' => Appointment::where('doctor_id', $this->doctorId)
                            ->whereDate('appointment_time', $today)
                            ->where('status', 'in_progress')
                            ->first(),

            // قائمة الـ 5 مرضى القادمين
            'upcoming' => Appointment::where('doctor_id', $this->doctorId)
                            ->whereDate('appointment_time', $today)
                            ->where('status', 'waiting')
                            ->whereNotNull('patient_name')
                            ->orderBy('appointment_time', 'asc')
                            ->take(5)
                            ->get()
        ]);
    }

    // هذا المستمع مفيد جداً للتحديث اللحظي عند إرسال حدث من لوحة تحكم الطبيب
    #[On('patient-called')] 
    public function refreshScreen()
    {
        // ستقوم Livewire بإعادة الـ render تلقائياً
    }
}