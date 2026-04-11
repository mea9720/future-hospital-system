<?php

namespace App\Livewire\SuperAdmin;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;

class AdminManager extends Component
{
    public $admins;
    public $editingAdminId = null;
    public $newEmail = '';

    #[Layout('layouts.app')]
    public function render()
    {
        $this->admins = User::where('role', 'admin')->with('hospital')->get();
        return view('livewire.super-admin.admin-manager');
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();
        
        session()->flash('success', 'تم تحديث حالة الحساب بنجاح.');
    }

    public function startEditing($id)
    {
        $this->editingAdminId = $id;
        $this->newEmail = User::findOrFail($id)->email;
    }

    public function cancelEditing()
    {
        $this->editingAdminId = null;
        $this->newEmail = '';
    }

    public function updateEmail()
    {
        $this->validate([
            'newEmail' => 'required|email|unique:users,email,' . $this->editingAdminId,
        ], [
            'newEmail.required' => 'يرجى إدخال البريد الإلكتروني.',
            'newEmail.email' => 'البريد الإلكتروني غير صحيح.',
            'newEmail.unique' => 'هذا البريد مسجل مسبقاً لمستخدم آخر.',
        ]);

        $user = User::findOrFail($this->editingAdminId);
        $user->email = $this->newEmail;
        $user->save();

        $this->cancelEditing();
        session()->flash('success', 'تم تحديث البريد الإلكتروني بنجاح.');
    }

    public function deleteAdmin($id)
    {
        $user = User::findOrFail($id);
        
        // منع حذف المشرف إذا كان هو المدير الوحيد للمشفى (اختياري حسب سياسة العمل)
        // في هذا الإصدار سنسمح بالحذف ولكن يفضل تعطيل المشفى أيضاً 
        
        $user->delete();
        session()->flash('success', 'تم حذف حساب المدير بنجاح.');
    }
}
