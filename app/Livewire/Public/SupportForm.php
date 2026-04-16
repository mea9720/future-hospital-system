<?php

namespace App\Livewire\Public;

use Livewire\Component;

use App\Models\SupportTicket;

class SupportForm extends \Livewire\Component
{
    public $name, $email, $subject, $message;
    public $success = false;

    public function mount()
    {
        if (auth()->check()) {
            $this->name = auth()->user()->name;
            // استخدام البريد الإلكتروني إذا وجد، وإلا نستخدم رقم الهاتف
            $this->email = auth()->user()->email ?? auth()->user()->phone;
        }
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required', // يمكن أن يكون بريداً إلكترونياً أو رقم هاتف
            'subject' => 'required',
            'message' => 'required|min:10',
        ], [
            'email.required' => 'حقل البريد الإلكتروني أو رقم الهاتف مطلوب.',
        ]);

        $ticket = SupportTicket::create([
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
            'status' => 'closed',
            'hospital_id' => config('app.current_hospital_id'),
        ]);

        // إرسال إشعار للمشرفين العامين
        $superAdmins = \App\Models\User::where('role', 'super_admin')->get();
        \Illuminate\Support\Facades\Notification::send($superAdmins, new \App\Notifications\NewSupportTicketNotification($ticket));

        $this->reset(['subject', 'message']);
        if (!auth()->check()) {
            $this->reset(['name', 'email']);
        }
        
        $this->success = true;
    }

    public function render()
    {
        return view('livewire.public.support-form');
    }
}
