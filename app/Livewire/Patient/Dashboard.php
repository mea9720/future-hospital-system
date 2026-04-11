<?php

namespace App\Livewire\Patient;

use Livewire\Component;
use App\Models\Patient;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public $selectedAppointmentId = null;
    public $rating = 5;
    public $comment = '';

    #[Layout('layouts.app')]
    public function render()
    {
        $appointments = collect();
        $patient = null;

        if (Auth::check()) {
            $patient = Patient::where('phone', Auth::user()->phone)->first();
            if ($patient) {
                // سحب المواعيد مع التحقق من وجود تقييم مسبق
                $appointments = $patient->appointments()
                    ->with(['doctor', 'review'])
                    ->latest('appointment_time')
                    ->get();
            }
        }

        return view('livewire.patient.dashboard', [
            'patient' => $patient,
            'appointments' => $appointments,
            'hospitals' => \App\Models\Hospital::where('is_active', true)->get()
        ]);
    }

    public function openRatingModal($appointmentId)
    {
        $this->selectedAppointmentId = $appointmentId;
        $this->reset(['rating', 'comment']);
    }

    public function submitRating()
    {
        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $appointment = \App\Models\Appointment::findOrFail($this->selectedAppointmentId);

        // إنشاء التقييم
        \App\Models\Review::create([
            'user_id' => Auth::id(),
            'doctor_id' => $appointment->doctor_id,
            'appointment_id' => $appointment->id,
            'rating' => $this->rating,
            'comment' => $this->comment,
        ]);

        // تحديث إحصائيات الطبيب
        $doctor = $appointment->doctor;
        $ratings = \App\Models\Review::where('doctor_id', $doctor->id)->get();
        
        $doctor->update([
            'rating' => $ratings->avg('rating'),
            'reviews_count' => $ratings->count(),
        ]);

        $this->selectedAppointmentId = null;
        session()->flash('message', 'شكراً لك! تم إرسال تقييمك بنجاح.');
    }
}
