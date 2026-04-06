<?php

namespace App\Livewire\Doctor;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;

class ManageStaff extends Component
{
    // تعريف المتغيرات لربطها بالمدخلات (Input Fields)
    public $name;
    public $email;
    public $password;

    // استخدام قالب التطبيق الأساسي
    #[Layout('layouts.app')] 
    public function render()
    {
        return view('livewire.doctor.manage-staff', [
            // جلب قائمة المستخدمين الذين رتبتهم ممرضة فقط
            'nurses' => User::where('role', 'nurse')->get()
        ]);
    }

    // دالة حفظ ممرضة جديدة
    public function saveNurse()
    {
        // 1. التحقق من البيانات
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ], [
            'name.required' => 'يرجى إدخال اسم الممرضة',
            'email.unique' => 'هذا البريد الإلكتروني مستخدم مسبقاً',
            'password.min' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
        ]);

        // 2. إنشاء الحساب في قاعدة البيانات
        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'nurse', // تعيين الرتبة ممرضة
        ]);

        // 3. تصفير الحقول وإرسال رسالة نجاح
        $this->reset(['name', 'email', 'password']);
        session()->flash('success', 'تم إنشاء حساب الممرضة بنجاح، يمكنها الآن تسجيل الدخول.');
    }

    // دالة اختيارية لحذف ممرضة
    public function deleteNurse($id)
    {
        User::findOrFail($id)->delete();
        session()->flash('success', 'تم حذف الحساب بنجاح.');
    }
}