<?php

namespace App\Livewire\SuperAdmin;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;

class DoctorDirectory extends Component
{
    public $search = '';
    public $hospitalFilter = '';

    #[Layout('layouts.app')]
    public function render()
    {
        $hospitals = \App\Models\Hospital::orderBy('name')->get();

        $doctorsQuery = User::where('role', 'doctor')
            ->with('hospital')
            ->when($this->hospitalFilter, function($q) {
                $q->where('hospital_id', $this->hospitalFilter);
            })
            ->when($this->search, function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('specialization', 'like', '%' . $this->search . '%');
            })
            ->latest();

        $doctors = $doctorsQuery->get()->groupBy('hospital_id');

        return view('livewire.super-admin.doctor-directory', [
            'doctorsGrouped' => $doctors,
            'hospitals' => $hospitals
        ]);
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !($user->is_active ?? true);
        $user->save();
        
        session()->flash('success', 'تم تحديث حالة الطبيب بنجاح.');
    }
}
