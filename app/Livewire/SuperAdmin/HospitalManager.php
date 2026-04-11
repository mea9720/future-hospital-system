<?php

namespace App\Livewire\SuperAdmin;

use App\Models\Hospital;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

class HospitalManager extends Component
{
    use WithFileUploads;

    public $hospitals;
    public $showModal = false;
    
    // Hospital Data
    public $hospitalId = null;
    public $name, $address, $phone, $logo;
    
    // Admin User Data (for new hospital)
    public $adminName, $adminEmail, $adminPhone, $adminPassword;

    protected $rules = [
        'name' => 'required|min:3',
        'adminName' => 'required_without:hospitalId',
        'adminEmail' => 'required_without:hospitalId|email|unique:users,email',
        'adminPhone' => 'required_without:hospitalId|unique:users,phone',
        'adminPassword' => 'required_without:hospitalId|min:6',
    ];

    #[Layout('layouts.app')]
    public function render()
    {
        $this->hospitals = Hospital::withCount(['users' => function($q) {
            $q->where('role', 'doctor');
        }])->get();

        return view('livewire.super-admin.hospital-manager');
    }

    public function openModal()
    {
        $this->reset(['hospitalId', 'name', 'address', 'phone', 'logo', 'adminName', 'adminEmail', 'adminPhone', 'adminPassword']);
        $this->showModal = true;
    }

    public function saveHospital()
    {
        $this->validate();

        $hospital = Hospital::create([
            'name' => $this->name,
            'address' => $this->address,
            'phone' => $this->phone,
        ]);

        // Create the Hospital Manager
        User::create([
            'name' => $this->adminName,
            'email' => $this->adminEmail,
            'phone' => $this->adminPhone,
            'password' => Hash::make($this->adminPassword),
            'role' => 'admin',
            'hospital_id' => $hospital->id,
        ]);

        $this->showModal = false;
        session()->flash('success', 'تم إضافة المشفى ومدير النظام بنجاح.');
    }

    public $showStatsModal = false;
    public $selectedHospitalStats = null;

    public function viewStats($id)
    {
        $hospital = Hospital::findOrFail($id);
        
        // Fetch workers (Doctors and Nurses)
        $workers = User::where('hospital_id', $id)
            ->whereIn('role', ['doctor', 'nurse'])
            ->get();

        $this->selectedHospitalStats = [
            'id' => $hospital->id,
            'name' => $hospital->name,
            'doctors_count' => User::where('hospital_id', $id)->where('role', 'doctor')->count(),
            'nurses_count' => User::where('hospital_id', $id)->where('role', 'nurse')->count(),
            'appointments_count' => \App\Models\Appointment::where('hospital_id', $id)->count(),
            'completed_appointments' => \App\Models\Appointment::where('hospital_id', $id)->where('status', 'completed')->count(),
            'patients_count' => \App\Models\Patient::where('hospital_id', $id)->count(),
            'workers' => $workers,
        ];
        
        $this->showStatsModal = true;
    }

    public function toggleUserStatus($userId)
    {
        $user = User::findOrFail($userId);
        // Assuming we might need to add is_active to users, or using a workaround.
        // For now, let's assume is_active exists or we'll add it.
        $user->is_active = !($user->is_active ?? true);
        $user->save();
        
        // Refresh stats
        $this->viewStats($this->selectedHospitalStats['id']);
    }

    public function deleteUser($userId)
    {
        $user = User::findOrFail($userId);
        $user->delete();
        
        // Refresh stats
        $this->viewStats($this->selectedHospitalStats['id']);
        session()->flash('success', 'تم حذف العضو بنجاح.');
    }

    public function toggleStatus($id)
    {
        $hospital = Hospital::findOrFail($id);
        $hospital->is_active = !$hospital->is_active;
        $hospital->save();
    }
}
