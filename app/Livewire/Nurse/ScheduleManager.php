<?php

namespace App\Livewire\Nurse;

use Livewire\Component;
use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;

class ScheduleManager extends Component
{
    // متغيرات التحكم
    public $date; 
    public $startTime = "09:00";
    public $endTime = "21:00";
    public $duration = 15; 
    public $selectedDoctorId;

    // متغيرات حجز المريض
    public $selectedAppointmentId;
    public $selectedAppointment; 
    public $patient_name;
    public $patient_phone;
    public $showBookingModal = false;

    protected $messages = [
        'date.required' => 'يرجى تحديد التاريخ.',
        'date.after_or_equal' => 'لا يمكن اختيار تاريخ قديم.',
        'startTime.required' => 'يرجى تحديد وقت البدء.',
        'endTime.required' => 'يرجى تحديد وقت الانتهاء.',
        'endTime.after' => 'وقت الانتهاء يجب أن يكون بعد وقت البدء.',
        'duration.required' => 'يرجى تحديد مدة الكشف.',
        'patient_name.required' => 'اسم المريض مطلوب.',
        'patient_phone.required' => 'رقم الهاتف مطلوب.',
        'patient_phone.digits_between' => 'رقم الهاتف يجب أن يكون بين 8 إلى 15 رقم.',
    ];

    public function mount()
    {
        $user = auth()->user();
        
        // إذا كان المستخدم دكتور، نستخدم المعرف الخاص به
        if ($user->role === 'doctor') {
            $this->selectedDoctorId = $user->id;
        } 
        // إذا كان ممرض، نأخذ معرف الطبيب المرتبط به
        else {
            $this->selectedDoctorId = $user->doctor_id;
            if (!$this->selectedDoctorId) {
                session()->flash('error', 'حسابك غير مرتبط بأي طبيب. يرجى مراجعة مدير النظام.');
            }
        }
        
        $this->date = now()->toDateString();
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $query = Appointment::with('doctor');

        if ($this->selectedDoctorId) {
            $query->where('doctor_id', $this->selectedDoctorId);
        }

        if ($this->date) {
            $query->whereDate('appointment_time', $this->date);
        } else {
            $query->where('appointment_time', '>=', now()->startOfDay());
        }

        return view('livewire.nurse.schedule-manager', [
            'upcomingAppointments' => $query->orderBy('appointment_time', 'asc')->get()
        ]);
    }

    /**
     * حذف موعد محدد (سواء كان متاحاً أو محجوزاً)
     */
    public function deleteSpecificAppointment($id)
        {
        $appointment = Appointment::with('doctor')->find($id);
        
        if ($appointment) {
            // إذا كان الموعد محجوزاً (waiting)، نعيده متاحاً (available)
            if ($appointment->status === 'waiting') {
                $doctorId = $appointment->doctor_id;

                $appointment->update([
                    'patient_name' => null,
                    'patient_phone' => null,
                    'status' => 'available',
                    'queue_number' => null, // تصفير رقم الدور أيضاً
                ]);

                // إرسال تنبيهات للمرضى الذين طلبوا إبلاغهم
                $waitlist = \App\Models\AvailabilityRequest::where('doctor_id', $doctorId)
                    ->where('is_notified', false)
                    ->with('user')
                    ->get();

                foreach ($waitlist as $request) {
                    if ($request->user) {
                        $request->user->notify(new \App\Notifications\AppointmentSlotAvailableNotification($appointment));
                        $request->update(['is_notified' => true]);
                    }
                }

                session()->flash('success', "تم إلغاء الحجز وإعادة الموعد متاحاً وإخطار المسجلين في قائمة الانتظار.");
            } else {
                // إذا كان الموعد متاحاً أصلاً، نحذفه نهائياً من الجدول
                $appointment->delete();
                session()->flash('success', "تم إزالة الخانة الزمنية من الجدول.");
            }
        }
    }

    /**
     * مسح كافة المواعيد "المتاحة فقط" للتاريخ المحدد
     */
    public function deleteAvailableSlots()
    {
        if (!$this->selectedDoctorId || !$this->date) return;

        $deletedCount = Appointment::where('doctor_id', $this->selectedDoctorId)
            ->whereDate('appointment_time', $this->date)
            ->where('status', 'available')
            ->delete();

        if ($deletedCount > 0) {
            session()->flash('success', "تم حذف $deletedCount موعد متاح.");
        } else {
            session()->flash('error', "لا توجد مواعيد متاحة للحذف في هذا التاريخ.");
        }

        $this->dispatch('swal:alert', [
        'type' => 'success',
        'title' => 'تم بنجاح!',
        'message' => 'تم تفريغ المواعيد المتاحة بنجاح.'
    ]);
    }

    public function generateSlots()
    {
        $this->validate([
            
        // 'date' => 'required|date|after_or_equal:today',

            'date' => ['required', 'date', 'after_or_equal:today'],
    ], [
        'date.after_or_equal' => 'لا يمكن اختيار تاريخ قديم، يرجى اختيار تاريخ اليوم أو يوم مستقبلي.',
    
        
            'startTime' => 'required',
            'endTime' => 'required|after:startTime',
            'duration' => 'required|integer|min:5|max:120',
        ]);

        if (!$this->selectedDoctorId) {
            session()->flash('error', 'لم يتم العثور على طبيب في النظام.');
            return;
        }

        $start = Carbon::parse($this->date . ' ' . $this->startTime);
        $end = Carbon::parse($this->date . ' ' . $this->endTime);
        $slotDuration = (int) $this->duration;

        $existingTimes = Appointment::where('doctor_id', $this->selectedDoctorId)
            ->whereDate('appointment_time', $this->date)
            ->pluck('appointment_time')
            ->map(fn($time) => Carbon::parse($time)->toDateTimeString())
            ->toArray();

        $newSlots = [];
        $currentTime = $start->copy();

        while ($currentTime->copy()->addMinutes($slotDuration) <= $end) {
            $timeString = $currentTime->toDateTimeString();

            if (!in_array($timeString, $existingTimes)) {
                $newSlots[] = [
                    'doctor_id'        => $this->selectedDoctorId,
                    'hospital_id'      => auth()->user()->hospital_id,
                    'appointment_time' => $timeString,
                    'status'           => 'available',
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ];
            }
            $currentTime->addMinutes($slotDuration);
        }

        if (count($newSlots) > 0) {
            DB::transaction(fn() => Appointment::insert($newSlots));
            
            // إخطار المرضى في قائمة الانتظار بتوفر مواعيد جديدة
            $firstSlotTime = Carbon::parse($newSlots[0]['appointment_time'])->format('Y-m-d');
            $doctor = User::find($this->selectedDoctorId);
            
            $waitlist = \App\Models\AvailabilityRequest::where('doctor_id', $this->selectedDoctorId)
                ->where('is_notified', false)
                ->get();

            if ($waitlist->count() > 0) {
                // نأخذ عينة من المواعيد الجديدة للإشعار
                $sampleAppointment = Appointment::where('doctor_id', $this->selectedDoctorId)
                    ->whereDate('appointment_time', $firstSlotTime)
                    ->latest()
                    ->first();

                foreach ($waitlist as $request) {
                    if ($request->user) {
                        $request->user->notify(new \App\Notifications\AppointmentSlotAvailableNotification($sampleAppointment));
                        $request->update(['is_notified' => true]);
                    }
                }
            }

            session()->flash('success', "تم توليد " . count($newSlots) . " موعد جديد وإخطار المسجلين في قائمة الانتظار.");
        } else {
            session()->flash('error', "لا توجد خانات زمنية جديدة متاحة في هذا النطاق.");
        }
    }

    public function selectAppointment($id)
    {
        $this->selectedAppointmentId = $id;
        $this->selectedAppointment = Appointment::find($id);
        
        if ($this->selectedAppointment && $this->selectedAppointment->status === 'available') {
            $this->showBookingModal = true;
            $this->resetValidation();
            $this->reset(['patient_name', 'patient_phone']);
        }
    }

public function bookAppointment()
{
    $this->validate([
        'patient_name' => 'required|min:3|string',
        'patient_phone' => 'required|numeric|digits_between:8,15',
    ]);

    $appointment = Appointment::where('id', $this->selectedAppointmentId)
                    ->where('status', 'available')
                    ->first();
    
    if (!$appointment) {
        session()->flash('error', 'عذراً، الموعد لم يعد متاحاً.');
        $this->showBookingModal = false;
        return;
    }

    try {
        DB::transaction(function () use ($appointment) {
            // 1. إنشاء المريض محصوراً بالمشفى الحالي
            $patient = Patient::firstOrCreate(
                ['phone' => $this->patient_phone, 'hospital_id' => auth()->user()->hospital_id],
                ['name' => $this->patient_name]
            );

            // 2. حساب رقم الدور
            $currentDate = \Carbon\Carbon::parse($appointment->appointment_time)->toDateString();
            $lastQueue = Appointment::where('doctor_id', $appointment->doctor_id)
                ->whereDate('appointment_time', $currentDate)
                ->max('queue_number') ?? 0;

            // 3. التحديث (تأكد أن أسماء الحقول تطابق قاعدة البيانات لديك)
            $appointment->update([
                'patient_id'    => $patient->id,
                'patient_name'  => $this->patient_name,
                'patient_phone' => $this->patient_phone,
                'status'        => 'waiting',
                'queue_number'  => $lastQueue + 1,
            ]);
        });

        $this->showBookingModal = false;
        $this->reset(['patient_name', 'patient_phone', 'selectedAppointmentId', 'selectedAppointment']);
        session()->flash('success', "تم حجز المريض بنجاح.");

    } catch (\Exception $e) {
        // هذا السطر سيظهر لك الخطأ الحقيقي في المتصفح إذا فشل الحفظ
        session()->flash('error', "حدث خطأ أثناء الحفظ: " . $e->getMessage());
    }
}
}