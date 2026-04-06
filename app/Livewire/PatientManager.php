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
        $this->selectedPatient = Patient::with(['appointments' => function($query) {
            $query->where('status', 'completed')->latest('appointment_time');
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
        $patients = Patient::query()
            // إذا كان المستخدم دكتور، يرى فقط مرضاه الذين حجزوا عنده مسبقاً
            ->when(auth()->user()->role === 'doctor', function($query) {
                $query->whereHas('appointments', function($q) {
                    $q->where('doctor_id', auth()->id());
                });
            })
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