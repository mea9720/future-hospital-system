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
    public $name, $type = 'hospital', $address, $phone, $logo, $domain;
    public $subscription_start_date, $subscription_end_date;
    
    // Admin/Doctor User Data (for new hospital/clinic)
    public $adminName, $adminEmail, $adminPhone, $adminPassword;

    // Domain Confirmation
    public $originalDomain;
    public $confirmPassword;
    public $showDomainConfirmModal = false;

    protected function rules()
    {
        $rules = [
            'name' => 'required|min:3',
            'domain' => 'nullable|string|max:255|unique:hospitals,domain,' . $this->hospitalId,
            'logo' => 'nullable|image|max:1024',
            'subscription_start_date' => 'nullable|date',
            'subscription_end_date' => 'nullable|date|after_or_equal:subscription_start_date',
        ];

        if (!$this->hospitalId) {
            $rules['adminName'] = 'required';
            $rules['adminEmail'] = 'required|email|unique:users,email';
            $rules['adminPhone'] = 'required|unique:users,phone';
            $rules['adminPassword'] = 'required|min:6';
        }

        return $rules;
    }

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
        $this->reset(['hospitalId', 'name', 'address', 'phone', 'logo', 'domain', 'subscription_start_date', 'subscription_end_date', 'adminName', 'adminEmail', 'adminPhone', 'adminPassword', 'originalDomain', 'confirmPassword', 'showDomainConfirmModal']);
        $this->type = 'hospital'; // Default to hospital
        $this->subscription_start_date = now()->format('Y-m-d');
        $this->subscription_end_date = now()->addYear()->format('Y-m-d');
        $this->showModal = true;
    }

    public function openClinicModal()
    {
        $this->openModal();
        $this->type = 'dental_clinic';
    }

    public function editHospital($id)
    {
        $hospital = Hospital::findOrFail($id);
        $this->hospitalId = $hospital->id;
        $this->name = $hospital->name;
        $this->address = $hospital->address;
        $this->phone = $hospital->phone;
        $this->domain = $hospital->domain;
        $this->originalDomain = $hospital->domain;
        $this->subscription_start_date = $hospital->subscription_start_date ? $hospital->subscription_start_date->format('Y-m-d') : null;
        $this->subscription_end_date = $hospital->subscription_end_date ? $hospital->subscription_end_date->format('Y-m-d') : null;
        // Don't fetch admin details unless we plan to edit them too. Here we only edit hospital facts.
        $this->showModal = true;
    }

    public function saveHospital()
    {
        $this->validate();

        if ($this->hospitalId && $this->domain !== $this->originalDomain) {
            $this->showDomainConfirmModal = true;
            return;
        }

        $this->executeSave();
    }

    public function confirmDomainChange()
    {
        $this->validate([
            'confirmPassword' => 'required'
        ]);

        if (!Hash::check($this->confirmPassword, auth()->user()->password)) {
            $this->addError('confirmPassword', 'كلمة المرور غير صحيحة.');
            return;
        }

        $this->showDomainConfirmModal = false;
        $this->executeSave();
    }

    private function executeSave()
    {
        $data = [
            'name' => $this->name,
            'type' => $this->type,
            'address' => $this->address,
            'phone' => $this->phone,
            'domain' => $this->domain,
            'subscription_start_date' => $this->subscription_start_date ?: null,
            'subscription_end_date' => $this->subscription_end_date ?: null,
        ];

        if ($this->logo) {
            $data['logo'] = $this->logo->store('hospitals', 'public');
        }

        if ($this->hospitalId) {
            $hospital = Hospital::findOrFail($this->hospitalId);
            $hospital->update($data);
            $message = 'تم التعديل بنجاح.';
        } else {
            $hospital = Hospital::create($data);

            // Determine role based on type
            $role = ($this->type === 'hospital') ? 'admin' : 'doctor';

            // Create the first user (Manager for hospital, Doctor for clinic)
            User::create([
                'name' => $this->adminName,
                'email' => $this->adminEmail,
                'phone' => $this->adminPhone,
                'password' => Hash::make($this->adminPassword),
                'role' => $role,
                'hospital_id' => $hospital->id,
            ]);
            $message = 'تم الإضافة والتشغيل بنجاح.';
        }

        $this->showModal = false;
        $this->reset(['originalDomain', 'confirmPassword', 'showDomainConfirmModal']);
        session()->flash('success', $message);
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
