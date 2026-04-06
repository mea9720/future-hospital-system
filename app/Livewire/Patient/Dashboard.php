<?php

namespace App\Livewire\Patient;

use Livewire\Component;
use App\Models\Patient;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    #[Layout('layouts.app')]
    public function render()
    {
        $appointments = collect();
        $patient = null;

        if (Auth::check()) {
            $patient = Patient::where('phone', Auth::user()->phone)->first();
            if ($patient) {
                $appointments = $patient->appointments()->with('doctor')->latest('appointment_time')->get();
            }
        }

        return view('livewire.patient.dashboard', [
            'patient' => $patient,
            'appointments' => $appointments
        ]);
    }
}
