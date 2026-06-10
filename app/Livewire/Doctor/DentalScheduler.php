<?php

namespace App\Livewire\Doctor;

use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;

class DentalScheduler extends Component
{
    public $selectedDate;
    public $selectedChair = 1;
    public $showAddModal = false;
    public $showExaminationModal = false;
    public $currentAppointmentId = null;
    public $currentAppointment = null; // نستخدم هذا للعرض في الـ Blade
    public $medical_notes = '';
    
    // Form fields
    public $patient_name, $patient_surname, $patient_phone, $dental_procedure, $appointment_time, $duration_minutes = 30;

    public $procedures = [];

    public function mount()
    {
        $user = auth()->user();
        if (!$user->hospital || $user->hospital->type !== 'dental_clinic') {
            abort(403, 'هذه الصفحة مخصصة لعيادات الأسنان فقط.');
        }

        $this->selectedDate = now()->format('Y-m-d');
        $this->loadProcedures();
    }

    public function loadProcedures()
    {
        $hospitalId = auth()->user()->hospital_id;
        $doctorId = (auth()->user()->role === 'doctor') ? auth()->id() : auth()->user()->doctor_id;

        // 1. جلب كافة الإجراءات المعرفة للعيادة
        $allProcedures = \App\Models\DentalProcedure::where('hospital_id', $hospitalId)
            ->pluck('duration_minutes', 'name')
            ->toArray();

        // 2. حساب تكرار كل إجراء في جدول المواعيد لهذا الطبيب
        $usageStats = \App\Models\Appointment::where('doctor_id', $doctorId)
            ->whereNotNull('dental_procedure')
            ->select('dental_procedure', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('dental_procedure')
            ->pluck('total', 'dental_procedure')
            ->toArray();

        // 3. ترتيب الإجراءات بناءً على الاستخدام (الأكثر استخداماً أولاً)
        uksort($allProcedures, function($a, $b) use ($usageStats) {
            $countA = $usageStats[$a] ?? 0;
            $countB = $usageStats[$b] ?? 0;
            return $countB <=> $countA; // ترتيب تنازلي
        });

        $this->procedures = $allProcedures;
        
        if (empty($this->procedures)) {
             $this->procedures = [
                'تنظيف أسنان' => 30,
                'حشوة ضوئية' => 45,
                'سحب عصب' => 60,
                'خلع بسيط' => 20,
            ];
        }
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $doctorId = (auth()->user()->role === 'doctor') ? auth()->id() : auth()->user()->doctor_id;

        $appointments = Appointment::where('doctor_id', $doctorId)
            ->whereDate('appointment_time', $this->selectedDate)
            ->orderBy('appointment_time')
            ->get();

        return view('livewire.doctor.dental-scheduler', [
            'appointments' => $appointments,
        ]);
    }

    public function updatedDentalProcedure($value)
    {
        if (isset($this->procedures[$value])) {
            $this->duration_minutes = $this->procedures[$value];
        }
    }

    public function openAddModal($time = null)
    {
        $this->reset(['patient_name', 'patient_phone', 'dental_procedure', 'duration_minutes']);
        if ($time) {
            $this->appointment_time = Carbon::parse($this->selectedDate . ' ' . $time)->format('Y-m-d\TH:i');
        } else {
            $this->appointment_time = Carbon::parse($this->selectedDate . ' ' . now()->format('H:i'))->format('Y-m-d\TH:i');
        }
        $this->showAddModal = true;
    }



    public function deleteAppointment($id)
    {
        $doctorId = (auth()->user()->role === 'doctor') ? auth()->id() : auth()->user()->doctor_id;
        Appointment::where('doctor_id', $doctorId)->findOrFail($id)->delete();
        session()->flash('success', 'تم إلغاء الموعد.');
    }

    public function createAvailableSlot($time)
    {
        $doctorId = (auth()->user()->role === 'doctor') ? auth()->id() : auth()->user()->doctor_id;
        $hospitalId = auth()->user()->hospital_id;
        $appointmentTime = Carbon::parse($this->selectedDate . ' ' . $time)->format('Y-m-d H:i:s');

        // منع التكرار
        $exists = Appointment::where('doctor_id', $doctorId)
            ->where('appointment_time', $appointmentTime)
            ->where('dental_chair', $this->selectedChair)
            ->exists();

        if ($exists) {
            session()->flash('error', 'عذراً، هذه الساعة مشغولة بالفعل بموعد آخر.');
            return;
        }

        $appointment = Appointment::create([
            'doctor_id' => $doctorId,
            'hospital_id' => $hospitalId,
            'appointment_time' => $appointmentTime,
            'status' => 'available',
            'dental_chair' => $this->selectedChair,
            'duration_minutes' => 30,
        ]);

        // إشعار المرضى اللذين طلبوا تنبيهاً لهذا التاريخ
        $requests = \App\Models\AppointmentRequest::where('hospital_id', $hospitalId)
            ->where('requested_date', Carbon::parse($appointmentTime)->toDateString())
            ->where('notified', false)
            ->get();

        foreach ($requests as $req) {
            try {
                \Illuminate\Support\Facades\Mail::to($req->email)->send(new \App\Mail\NewSlotAvailableMail($appointment->hospital, $req->requested_date));
                $req->update(['notified' => true]);
            } catch (\Exception $e) {
                // تجاهل خطأ الإرسال حالياً
            }
        }

        session()->flash('success', 'تم فتح خانة موعد متاحة للمرضى وإرسال التنبيهات للراغبين.');
    }

    public function saveAppointment()
    {
        $doctorId = (auth()->user()->role === 'doctor') ? auth()->id() : auth()->user()->doctor_id;
        $hospitalId = auth()->user()->hospital_id;
        $appointmentTime = Carbon::parse($this->appointment_time)->format('Y-m-d H:i:s');

        // منع التكرار
        $exists = Appointment::where('doctor_id', $doctorId)
            ->where('appointment_time', $appointmentTime)
            ->where('dental_chair', $this->selectedChair)
            ->exists();

        if ($exists) {
            session()->flash('error', 'عذراً، لا يمكن إضافة الموعد لأن هذه الساعة مشغولة بالفعل.');
            return;
        }

        $fullName = $this->patient_name . ' ' . $this->patient_surname;
        $fullPhone = '+963' . ltrim($this->patient_phone, '0');

        $patient = \App\Models\Patient::firstOrCreate(
            ['phone' => $fullPhone, 'hospital_id' => $hospitalId],
            ['name' => $fullName]
        );

        Appointment::create([
            'doctor_id' => $doctorId,
            'hospital_id' => $hospitalId,
            'patient_id' => $patient->id,
            'patient_name' => $this->patient_name,
            'patient_surname' => $this->patient_surname,
            'patient_phone' => $fullPhone,
            'appointment_time' => $appointmentTime,
            'dental_procedure' => $this->dental_procedure,
            'dental_chair' => $this->selectedChair,
            'duration_minutes' => $this->duration_minutes,
            'status' => 'waiting',
        ]);

        $this->showAddModal = false;
        $this->reset(['patient_name', 'patient_surname', 'patient_phone', 'dental_procedure']);
        session()->flash('success', 'تم حجز الموعد وربطه بملف المريض.');
    }

    public function startExamination($id)
    {
        $doctorId = (auth()->user()->role === 'doctor') ? auth()->id() : auth()->user()->doctor_id;
        $appointment = Appointment::where('doctor_id', $doctorId)->findOrFail($id);
        
        $appointment->update(['status' => 'in_progress']);
        
        $this->currentAppointmentId = $id;
        $this->currentAppointment = $appointment; // للتوافق مع الـ Blade
        $this->medical_notes = $appointment->medical_notes ?? '';
        $this->showExaminationModal = true;
    }

    public function finishExamination()
    {
        if (!$this->currentAppointmentId) return;

        $doctorId = (auth()->user()->role === 'doctor') ? auth()->id() : auth()->user()->doctor_id;
        $appointment = Appointment::where('doctor_id', $doctorId)->findOrFail($this->currentAppointmentId);
        
        try {
            $hospitalId = auth()->user()->hospital_id ?? $appointment->hospital_id;
            
            \Illuminate\Support\Facades\Log::info("Attempting to finish dental exam. Hospital ID: $hospitalId, Notes length: " . strlen($this->medical_notes));

            DB::transaction(function () use ($appointment, $hospitalId) {
                // 1. جلب المريض أو إنشاؤه (نتجاهل النطاقات العالمية للبحث بدقة)
                $patient = \App\Models\Patient::withoutGlobalScopes()
                                            ->where('phone', $appointment->patient_phone)
                                            ->where('hospital_id', $hospitalId)
                                            ->first();

                if (!$patient) {
                    $patient = new \App\Models\Patient();
                    $patient->phone = $appointment->patient_phone;
                    $patient->hospital_id = $hospitalId;
                }

                $patient->name = $appointment->patient_name;
                $patient->hospital_id = $hospitalId; // تأكيد إضافي
                
                // تحديث السجل التاريخي بشكل تراكمي
                $dateStr = now()->format('Y-m-d H:i');
                $noteEntry = "\n[$dateStr] - {$appointment->dental_procedure}:\n{$this->medical_notes}\n" . str_repeat('-', 20);
                $patient->medical_history = ($patient->medical_history ?? '') . $noteEntry;
                
                $patient->save();

                // 2. تحديث الموعد بشكل قطعي
                $appointment = \App\Models\Appointment::find($appointment->id);
                $appointment->update([
                    'status' => 'completed',
                    'medical_notes' => $this->medical_notes,
                    'patient_id' => $patient->id,
                    'hospital_id' => $hospitalId // التأكد من ثبات الهوية
                ]);

                \Illuminate\Support\Facades\Log::info("Dental exam saved and status set to completed for Appointment: " . $appointment->id);
            });

            $this->reset(['showExaminationModal', 'currentAppointmentId', 'currentAppointment', 'medical_notes']);
            session()->flash('success', 'تم إنهاء الجلسة وحفظ الملاحظات بنجاح.');
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Dental Finish Error: " . $e->getMessage());
            session()->flash('error', 'حدث خطأ أثناء الحفظ: ' . $e->getMessage());
        }
    }
}
