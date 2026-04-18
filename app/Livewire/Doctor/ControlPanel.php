<?php

namespace App\Livewire\Doctor;

use Livewire\Component;
use App\Models\Appointment;
use App\Models\Patient; // استيراد موديل المريض
use App\Models\User;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;

class ControlPanel extends Component
{
    public $medical_notes = '';
    public $viewDay;

    public function mount()
    {
        $this->viewDay = Carbon::today()->format('Y-m-d');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $selectedDate = Carbon::parse($this->viewDay);
        $doctorId = auth()->id();

        // جلب الإحصائيات مع التركيز على المتبقي لليوم المختار
        $stats = [
            'total_booked' => Appointment::where('doctor_id', $doctorId)
                ->whereDate('appointment_time', $selectedDate)
                ->whereIn('status', ['waiting', 'in_progress', 'completed'])
                ->count(),

            'completed' => Appointment::where('doctor_id', $doctorId)
                ->whereDate('appointment_time', $selectedDate)
                ->where('status', 'completed')
                ->count(),

            'remaining' => Appointment::where('doctor_id', $doctorId)
                ->whereDate('appointment_time', $selectedDate)
                ->whereIn('status', ['waiting', 'in_progress'])
                ->count(),
        ];

        return view('livewire.doctor.control-panel', [
            'currentPatient' => Appointment::where('doctor_id', $doctorId)
                ->whereDate('appointment_time', $selectedDate)
                ->where('status', 'in_progress')
                ->first(),

            'waitingList' => Appointment::where('doctor_id', $doctorId)
                ->whereDate('appointment_time', $selectedDate)
                ->where('status', 'waiting')
                ->orderBy('appointment_time')
                ->get(),

            'stats' => $stats,
            'isToday' => $selectedDate->isToday()
        ]);
    }

    // بدء الفحص
    public function startExamination($id)
    {
        try {
            $appointment = Appointment::where('doctor_id', auth()->id())->findOrFail($id);

            DB::transaction(function () use ($appointment) {
                // 1. إنهاء أي كشف مفتوح حالياً للطبيب لليوم فقط
                Appointment::where('doctor_id', auth()->id())
                    ->whereDate('appointment_time', Carbon::today())
                    ->where('status', 'in_progress')
                    ->update(['status' => 'completed']);

                // 2. التأكد من وجود المريض
                if ($appointment->patient_phone && $appointment->patient_name) {
                    $patient = Patient::firstOrCreate(
                        ['phone' => $appointment->patient_phone],
                        ['name' => $appointment->patient_name]
                    );
                    $appointment->patient_id = $patient->id;
                }

                // 3. تحديث الحالة للبدء
                $appointment->status = 'in_progress';
                $appointment->save();
            });
            
            // تهيئة حقل الملاحظات ليكون فارغاً للمريض الجديد
            $this->medical_notes = $appointment->medical_notes ?? '';

            // إرسال حدث لتحديث الشاشة العامة
            $this->dispatch('patient-called');

            session()->flash('info', "بدأ فحص المريض: {$appointment->patient_name}");
            
        } catch (\Exception $e) {
            session()->flash('error', "حدث خطأ أثناء بدء الفحص: " . $e->getMessage());
        }
    }

    // إنهاء الفحص
    public function finishExamination($id)
    {
        try {
            $appointment = Appointment::where('doctor_id', auth()->id())->findOrFail($id);

            DB::transaction(function () use ($appointment) {
                if ($appointment->patient_phone && $appointment->patient_name) {
                    $patient = Patient::firstOrCreate(
                        ['phone' => $appointment->patient_phone],
                        ['name' => $appointment->patient_name]
                    );
                    $appointment->patient_id = $patient->id;
                }

                // حفظ الملاحظات الطبية
                $appointment->medical_notes = $this->medical_notes;
                $appointment->status = 'completed';
                $appointment->save();
            });
            
            // تفريغ حقل الملاحظات
            $this->medical_notes = '';

            session()->flash('success', "تم إكمال الفحص بنجاح وحفظ السجل الطبي.");

        } catch (\Exception $e) {
            session()->flash('error', "حدث خطأ أثناء إنهاء الفحص: " . $e->getMessage());
        }
    }    
}