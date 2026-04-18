<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;

class ManageStaff extends Component
{
    public $name;
    public $email;
    public $password;
    public $role = 'doctor';
    public $doctor_id = null;
    public $specialization = '';
    public $custom_specialization = '';
    public $is_custom = false;
    public $experience_years = 0;

    public function updatedSpecialization($value)
    {
        $this->is_custom = ($value === 'أخرى');
        if (!$this->is_custom) {
            $this->custom_specialization = '';
        }
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.manage-staff', [
            'doctors' => User::where('role', 'doctor')
                ->where('hospital_id', auth()->user()->hospital_id)
                ->get(),
            'nurses' => User::where('role', 'nurse')
                ->where('hospital_id', auth()->user()->hospital_id)
                ->with('doctor')->get(),
        ]);
    }

    public function saveStaff()
    {
        $rules = [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:doctor,nurse',
        ];

        if ($this->role === 'nurse') {
            $rules['doctor_id'] = 'required|exists:users,id';
        }

        if ($this->role === 'doctor') {
            $rules['specialization'] = 'required';
            if ($this->is_custom) {
                $rules['custom_specialization'] = 'required|min:3';
            }
            $rules['experience_years'] = 'required|numeric|min:0';
        }

        $this->validate($rules);

        $finalSpecialization = $this->is_custom ? $this->custom_specialization : $this->specialization;

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'doctor_id' => $this->role === 'nurse' ? $this->doctor_id : null,
            'hospital_id' => auth()->user()->hospital_id,
            'specialization' => $this->role === 'doctor' ? $finalSpecialization : null,
            'experience_years' => $this->role === 'doctor' ? $this->experience_years : 0,
        ]);

        $this->reset(['name', 'email', 'password', 'doctor_id', 'specialization', 'custom_specialization', 'is_custom', 'experience_years']);
        session()->flash('success', 'تم إضافة الموظف بنجاح.');
    }

    public function deleteStaff($id)
    {
        User::findOrFail($id)->delete();
        session()->flash('success', 'تم حذف الحساب بنجاح.');
    }
}
