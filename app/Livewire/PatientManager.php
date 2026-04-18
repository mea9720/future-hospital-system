<?php

namespace App\Livewire;

use App\Models\Patient;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout; // ضروري لتحديد القالب
use Livewire\Attributes\Url;    // اختياري: لجعل البحث يظهر في رابط المتصفح

class PatientManager extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public $search = '';

    public $showPatientModal = false;
    public $selectedPatient = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function viewPatientFile($id)
    {
        if (auth()->user()->role !== 'doctor') {
            abort(403, 'غير مصرح لك بالوصول لهذه البيانات');
        }

        // تحديد هوية الطبيب (سواء كان المستخدم هو الطبيب نفسه أو ممرضة تتبع له)
        $doctorId = (auth()->user()->role === 'doctor') ? auth()->id() : auth()->user()->doctor_id;

        $this->selectedPatient = Patient::with(['appointments' => function($query) use ($doctorId) {
            $query->where('status', 'completed');
            
            // إذا كان هناك طبيب محدد (طبيب أو ممرضة)، نظهر فقط زياراته
            if ($doctorId) {
                $query->where('doctor_id', $doctorId);
            }
            
            $query->latest('appointment_time');
        }, 'appointments.doctor'])->findOrFail($id);
        
        $this->showPatientModal = true;
    }

    public function closePatientModal()
    {
        $this->showPatientModal = false;
        $this->selectedPatient = null;
    }

    #[Layout('layouts.app')] 
    public function render()
    {
        // تحديد هوية الطبيب المسؤول (إذا كان المستخدم ممرضة، نأخذ معرف الطبيب التابعة له)
        $doctorId = (auth()->user()->role === 'doctor') ? auth()->id() : auth()->user()->doctor_id;

        $patients = Patient::query()
            // في العيادات والمشافي، نظهر المرضى التابعين لنفس المشفى
            ->where('hospital_id', auth()->user()->hospital_id)
            ->when($this->search, function ($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.patient-manager', [
            'patients' => $patients
        ]);
    }
}