<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Appointment;
use Carbon\Carbon;
use Livewire\Attributes\Layout;

class Dashboard extends Component
{
    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'totalDoctors' => User::where('role', 'doctor')->count(),
            'totalNurses' => User::where('role', 'nurse')->count(),
            'totalPatientsToday' => Appointment::whereDate('appointment_time', Carbon::today())
                                    ->whereNotNull('patient_id')
                                    ->count(),
            'upcomingAppointments' => Appointment::whereDate('appointment_time', Carbon::today())
                                    ->where('status', 'waiting')
                                    ->count(),
        ]);
    }
}
