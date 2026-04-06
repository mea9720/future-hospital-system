<?php

namespace App\Livewire\Doctor;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;

class ManageStaff extends Component
{
    public $name, $email, $password;

    #[Layout('layouts.app')] 
    public function render()
    {
        return view('livewire.doctor.manage-staff', [
            'nurses' => User::where('role', 'nurse')->get()
        ]);
    }

    public function saveNurse()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'nurse',
        ]);

        $this->reset(['name', 'email', 'password']);
        session()->flash('success', 'تم إنشاء حساب الممرضة بنجاح.');
    }
}