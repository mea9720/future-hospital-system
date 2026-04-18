<?php

use Illuminate\Support\Facades\Route;

// استيراد المكونات
use App\Livewire\Patient\BookingSystem;
use App\Livewire\Doctor\ControlPanel;
use App\Livewire\Doctor\ManageStaff;
use App\Livewire\Nurse\ScheduleManager;
use App\Livewire\Display\PublicScreen;
use App\Livewire\PatientManager;
use App\Livewire\TestClick;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\ManageStaff as AdminStaff;

/*
|--------------------------------------------------------------------------
| المسارات العامة (Public Routes)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $currentHospital = config('app.current_hospital');

    if ($currentHospital) {
        $doctors = \App\Models\User::where('role', 'doctor')
            ->where('hospital_id', $currentHospital->id)
            ->orderBy('rating', 'desc')
            ->get();
        // Since it's a specific hospital, we don't need to show all hospitals
        $hospitals = collect([$currentHospital]);
    } else {
        $doctors = \App\Models\User::where('role', 'doctor')
            ->orderBy('rating', 'desc')
            ->get();
        $hospitals = \App\Models\Hospital::where('is_active', true)->get();
    }
    
    return view('welcome', compact('doctors', 'hospitals', 'currentHospital'));
});

Route::get('/screen/{doctorId}', PublicScreen::class)->name('public.screen');
Route::get('/test-livewire', TestClick::class);
Route::view('/suspended', 'suspended')->name('suspended');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/support', 'pages.support')->name('support');

/*
|--------------------------------------------------------------------------
| المسارات المحمية (Protected Routes)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    // الملف الشخصي متاح للجميع
    Route::view('profile', 'profile')->name('profile');

    // توجيه المستخدم للوحة التحكم المناسبة بناءً على دوره
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'super_admin') {
            return redirect()->route('super.hospitals');
        }
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if (auth()->user()->role === 'doctor') {
            return redirect()->route('doctor.dashboard');
        }
        if (auth()->user()->role === 'nurse') {
            if (auth()->user()->hospital && auth()->user()->hospital->type === 'dental_clinic') {
                return redirect()->route('nurse.dental-schedule');
            }
            return redirect()->route('nurse.schedule');
        }
        // الافتراضي للمريض هو الدخول للوحة المرضى
        return redirect()->route('patient.dashboard');
    })->name('dashboard');

    /*
    |--- مسارات المشرف العام (Super Admin Only) ---
    */
    Route::middleware(['role:super_admin'])->group(function () {
        Route::get('/super-admin/hospitals', \App\Livewire\SuperAdmin\HospitalManager::class)->name('super.hospitals');
        Route::get('/super-admin/admins', \App\Livewire\SuperAdmin\AdminManager::class)->name('super.admins');
        Route::get('/super-admin/doctors', \App\Livewire\SuperAdmin\DoctorDirectory::class)->name('super.doctors');
        Route::get('/super-admin/tickets', \App\Livewire\SuperAdmin\SupportTicketManager::class)->name('super.tickets');
    });

    /*
    |--- مسارات المريض (Patient Only) ---
    */
    Route::middleware(['role:patient'])->group(function () {
        Route::get('/patient/dashboard', \App\Livewire\Patient\Dashboard::class)->name('patient.dashboard');
        Route::get('/book/{hospitalId?}', BookingSystem::class)->name('book');
    });

    /*
    |--- مسارات المدير (Admin Only) ---
    */
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/dashboard', AdminDashboard::class)->name('admin.dashboard');
        Route::get('/admin/manage-staff', AdminStaff::class)->name('admin.staff');
        Route::get('/admin/settings', \App\Livewire\Admin\HospitalSettings::class)->name('admin.settings');
    });

    /*
    |--- مسارات الطبيب (Doctor Only) ---
    */
    Route::middleware(['role:doctor'])->group(function () {
        Route::get('/doctor/dashboard', ControlPanel::class)->name('doctor.dashboard');
        Route::get('/doctor/staff', ManageStaff::class)->name('doctor.staff');
        Route::get('/doctor/manage-staff', ManageStaff::class)->name('doctor.manage-staff');
        Route::get('/doctor/schedule', ScheduleManager::class)->name('doctor.schedule');
        Route::get('/doctor/dental-schedule', \App\Livewire\Doctor\DentalScheduler::class)->name('doctor.dental-schedule');
        Route::get('/doctor/patients', PatientManager::class)->name('doctor.patients');
        Route::get('/doctor/procedures', \App\Livewire\Doctor\ManageProcedures::class)->name('doctor.procedures');
        });

    /*
    |--- مسارات الممرضة (Nurse Only) ---
    */
    Route::middleware(['role:nurse'])->group(function () {
        // تم تغيير الاسم هنا من schedules إلى schedule ليتطابق مع ملف navigation.blade.php
        Route::get('/nurse/schedules', ScheduleManager::class)->name('nurse.schedule');
        Route::get('/nurse/dental-schedule', \App\Livewire\Doctor\DentalScheduler::class)->name('nurse.dental-schedule');
        Route::get('/nurse/patients', PatientManager::class)->name('nurse.patients');
    });
});

require __DIR__.'/auth.php';