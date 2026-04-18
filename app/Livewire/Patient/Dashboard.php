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
            $userPhone = Auth::user()->phone;
            
            // جلب جميع ملفات المريض المرتبطة برقم هاتفه في كل المشافي
            $patientIds = \App\Models\Patient::where('phone', $userPhone)->pluck('id');
            
            if ($patientIds->isNotEmpty()) {
                // سحب المواعيد المرتبطة بهذه الملفات مع تصفيتها حسب العيادة الحالية فقط للعزل
                $query = \App\Models\Appointment::whereIn('patient_id', $patientIds)
                    ->with(['doctor', 'review', 'hospital'])
                    ->latest('appointment_time');

                if (config('app.current_hospital_id')) {
                    $query->where('hospital_id', config('app.current_hospital_id'));
                }

                $allAppointments = $query->get();
                
                // تقسيم المواعيد
                $appointments = $allAppointments->whereIn('status', ['waiting', 'in_progress'])
                    ->where('appointment_time', '>=', now()->startOfDay());
                    
                $pastAppointments = $allAppointments->whereIn('status', ['completed', 'cancelled'])
                    ->merge($allAppointments->where('appointment_time', '<', now()->startOfDay()))
                    ->unique('id')
                    ->sortByDesc('appointment_time');
                
                $patient = true; // للعرض في الواجهة
            }
        }

        $hospitalsQuery = \App\Models\Hospital::where('is_active', true);
        if (config('app.current_hospital_id')) {
            $hospitalsQuery->where('id', config('app.current_hospital_id'));
        }

        return view('livewire.patient.dashboard', [
            'patient' => $patient,
            'appointments' => $appointments,
            'pastAppointments' => $pastAppointments ?? collect(),
            'hospitals' => $hospitalsQuery->get(),
            'currentHospital' => config('app.current_hospital')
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
