<?php

namespace App\Livewire\Patient;

use Livewire\Component;
use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

class BookingSystem extends Component
{
    public $hospitalId = null;

    // مسار الحجز
    public $step = 1; 
    public $isDentalClinic = false;
    public $selectedDate;
    public $availableSlots = [];
    public $workingHours = [];

    public function updatedSelectedDate($value)
    {
        if ($value) {
            $this->calculateSlots();
        }
    }

    public function getDaysProperty()
    {
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $date = now()->addDays($i);
            $days[] = [
                'full' => $date->format('Y-m-d'),
                'day' => $date->translatedFormat('D'),
                'num' => $date->format('d'),
                'month' => $date->translatedFormat('M'),
            ];
        }
        return $days;
    }

    public function calculateSlots()
    {
        if (!$this->selectedDoctorIdToBook || !$this->selectedDate) return;

        $this->availableSlots = [];

        // جلب المواعيد التي تم فتحها للجمهور فقط (Available Slots)
        $appointments = \App\Models\Appointment::where('doctor_id', $this->selectedDoctorIdToBook)
            ->whereDate('appointment_time', $this->selectedDate)
            ->where('status', 'available')
            ->where('appointment_time', '>', now())
            ->orderBy('appointment_time')
            ->get();

        foreach ($appointments as $app) {
            $this->availableSlots[] = [
                'id' => $app->id,
                'time' => \Carbon\Carbon::parse($app->appointment_time)->format('H:i'),
                'duration' => $app->duration_minutes,
                'is_busy' => false // بما أنها available فهي ليست busy
            ];
        }
    }

    public function mount($hospitalId = null)
    {
        $this->hospitalId = $hospitalId ?? config('app.current_hospital_id');
        $this->selectedDate = now()->format('Y-m-d');
        
        // التحقق من نوع المنشأة
        $hospital = \App\Models\Hospital::find($this->hospitalId);
        if ($hospital && $hospital->type === 'dental_clinic') {
            $this->isDentalClinic = true;
            $this->selectedSpecialization = 'dental'; // قيمة افتراضية للبحث
            // إذا كانت عيادة صغيرة، ننتقل فوراً لاختيار الطبيب أو الموعد
            $this->step = 2; 
        }

        if (Auth::check() && Auth::user()->role === 'patient') {
            $user = Auth::user();
            $parts = explode(' ', $user->name, 2);
            $this->name = $parts[0] ?? '';
            $this->surname = $parts[1] ?? '';
            $this->phone = str_replace('+963', '', $user->phone);
        }
    }

    public $selectedSpecialization = null;
    public $selectedDoctorIdToBook = null;

    // بيانات الحجز
    public $name;
    public $surname;
    public $phone;
    public $selectedAppointmentId;

    // متغيرات التذكرة والنجاح
    public $showTicket = false;
    public $lastBookedAppointment;

    // رسائل الخطأ بالعربية
    protected $messages = [
        'name.required' => 'يرجى إدخال الاسم الأول.',
        'name.min' => 'الاسم يجب أن يكون حرفين على الأقل.',
        'surname.required' => 'يرجى إدخال اللقب.',
        'surname.min' => 'اللقب يجب أن يكون حرفين على الأقل.',
        'phone.required' => 'رقم الهاتف مطلوب.',
        'phone.numeric' => 'رقم الهاتف يجب أن يحتوي على أرقام فقط.',
    ];

    #[Layout('layouts.app')] 
    public function render()
    {
        $specializations = [];
        $doctors = [];
        $availableAppointments = [];

        if ($this->step === 1) {
            $query = User::where('role', 'doctor')
                ->select('specialization')
                ->whereNotNull('specialization')
                ->where('specialization', '!=', '')
                ->distinct();
            
            if ($this->hospitalId) {
                $query->where('hospital_id', $this->hospitalId);
            }
            
            $specializations = $query->pluck('specialization');
        } elseif ($this->step === 2) {
            $query = User::where('role', 'doctor');
                
            if ($this->isDentalClinic) {
                $query->where('hospital_id', $this->hospitalId);
            } else {
                $query->where('specialization', $this->selectedSpecialization);
                if ($this->hospitalId) {
                    $query->where('hospital_id', $this->hospitalId);
                }
            }
            
            $doctors = $query->get();
        } elseif ($this->step === 3) {
            $availableAppointments = Appointment::with('doctor')
                ->where('status', 'available')
                ->where('doctor_id', $this->selectedDoctorIdToBook)
                ->where('appointment_time', '>', now())
                ->orderBy('appointment_time')
                ->get()
                ->groupBy(function($app) {
                    return Carbon::parse($app->appointment_time)->format('Y-m-d');
                });
        }

        return view('livewire.patient.booking-system', [
            'specializations' => $specializations,
            'doctors' => $doctors,
            'availableAppointments' => $availableAppointments,
        ]);
    }

    public function selectSpecialization($specialization)
    {
        $this->selectedSpecialization = $specialization;
        $this->step = 2;
    }

    public function selectDoctor($doctorId)
    {
        $this->selectedDoctorIdToBook = $doctorId;
        $this->step = 3;
    }

    public function goBack()
    {
        if ($this->step > 1) {
            $this->step--;
            if ($this->step === 1) {
                $this->selectedSpecialization = null;
                $this->selectedDoctorIdToBook = null;
            } elseif ($this->step === 2) {
                $this->selectedDoctorIdToBook = null;
                $this->selectedAppointmentId = null;
            }
        }
    }

    public $selectedTime;

    public function requestTime($time)
    {
        $this->selectedTime = $time;
        // البحث عن موعد "مفتوح عام" في هذا الوقت إذا وجد، وإلا سننشئ واحداً جديداً عند التأكيد
        $appointment = Appointment::where('doctor_id', $this->selectedDoctorIdToBook)
            ->whereDate('appointment_time', $this->selectedDate)
            ->whereTime('appointment_time', $time . ':00')
            ->where('status', 'available')
            ->first();

        if ($appointment) {
            $this->selectedAppointmentId = $appointment->id;
        } else {
            // سنقوم بإنشاء الموعد لاحقاً في bookAppointment
            $this->selectedAppointmentId = 'new';
        }
    }

    public function notifyWhenAvailable()
    {
        if (!Auth::check()) {
            session()->flash('error', 'يرجى تسجيل الدخول لتتمكن من تلقي التنبيهات.');
            return;
        }

        \App\Models\AppointmentRequest::firstOrCreate([
            'email' => Auth::user()->email,
            'hospital_id' => $this->hospitalId,
            'requested_date' => $this->selectedDate,
        ]);

        session()->flash('success', 'تم تسجيل طلبك! سنقوم بإرسال رسالة لبريدك الإلكتروني فور توفر مواعيد جديدة. يرجى تفقد بريدك (وقسم الرسائل غير المرغوب فيها Spam) بانتظام.');
    }

    public function selectAppointment($id)
    {
        $this->selectedAppointmentId = $id;
        $this->resetValidation();
    }

    public function bookAppointment()
    {
        $isAuthPatient = Auth::check() && Auth::user()->role === 'patient';

        if (! $isAuthPatient) {
            session()->flash('error', 'يرجى تسجيل الدخول لإتمام الحجز بنجاح.');
            return;
        }

        $fullPhone = Auth::user()->phone;

        // منع الحجز المكرر عند نفس الطبيب بصيغة أكثر تفصيلاً
        $existingActive = Appointment::where('patient_phone', $fullPhone)
            ->where('doctor_id', $this->selectedDoctorIdToBook)
            ->whereIn('status', ['waiting', 'in_progress'])
            ->first();

        if ($existingActive) {
            $appointmentTime = \Carbon\Carbon::parse($existingActive->appointment_time)->format('Y-m-d h:i A');
            session()->flash('error', "عذراً، يوجد بالأساس موعد محجوز باسمك عند هذا الطبيب بتاريخ ($appointmentTime). لا يمكنك حجز أكثر من موعد نشط في آن واحد.");
            return;
        }

        $appointment = null;
        if ($this->selectedAppointmentId === 'new') {
            $appointment = Appointment::create([
                'doctor_id' => $this->selectedDoctorIdToBook,
                'hospital_id' => $this->hospitalId,
                'appointment_time' => $this->selectedDate . ' ' . $this->selectedTime . ':00',
                'status' => 'available',
                'duration_minutes' => 30,
            ]);
        } else {
            $appointment = Appointment::where('id', $this->selectedAppointmentId)
                                      ->where('status', 'available')
                                      ->first();
        }

        if ($appointment) {
            // حل مشكلة مفتاح foreign key
            $fullPhone = $isAuthPatient ? Auth::user()->phone : '+963' . ltrim($this->phone, '0');
            $fullName = $isAuthPatient ? Auth::user()->name : $this->name . ' ' . $this->surname;

            $patient = \App\Models\Patient::firstOrCreate(
                ['phone' => $fullPhone, 'hospital_id' => $appointment->hospital_id],
                ['name' => $fullName]
            );

            // حساب رقم الدور اليومي للطبيب
            $appointmentDay = Carbon::parse($appointment->appointment_time)->toDateString();
            $lastQueueNumber = Appointment::where('doctor_id', $appointment->doctor_id)
                ->whereDate('appointment_time', $appointmentDay)
                ->whereNotNull('queue_number')
                ->max('queue_number') ?? 0;

            $nextQueueNumber = $lastQueueNumber + 1;

            $appointment->update([
                'patient_id'      => $patient->id,
                'patient_name'    => $isAuthPatient ? explode(' ', Auth::user()->name)[0] : $this->name,
                'patient_surname' => $isAuthPatient ? (explode(' ', Auth::user()->name)[1] ?? '') : $this->surname,
                'patient_phone'   => $fullPhone,
                'status'          => 'waiting', 
                'queue_number'    => $nextQueueNumber,
            ]);

            // إرسال الإشعارات للطبيب والممرضات
            $doctor = $appointment->doctor;
            $nurses = \App\Models\User::where('role', 'nurse')
                ->where('doctor_id', $doctor->id)
                ->get();

            // إشعار الطبيب
            $doctor->notify(new \App\Notifications\NewAppointmentNotification($appointment));

            // إشعار الممرضات
            foreach($nurses as $nurse) {
                $nurse->notify(new \App\Notifications\NewAppointmentNotification($appointment));
            }

            // تخزين الموعد لتمريره للتذكرة وتفعيل الظهور
            $this->lastBookedAppointment = $appointment;
            $this->showTicket = true;

            // إرسال إيميل التأكيد للمريض
            try {
                if ($isAuthPatient && Auth::user()->email) {
                    \Illuminate\Support\Facades\Mail::to(Auth::user()->email)->send(new \App\Mail\AppointmentConfirmationMail($appointment));
                }
            } catch (\Exception $e) {
                // تجاهل خطأ الإرسال حالياً
            }

            session()->flash('success', 'تم حجز موعدك بنجاح! تفاصيل الموعد مرسلة إلى بريدك.');
            
            // إعادة تعيين حقول الإدخال مع احترام نوع العيادة
            if ($this->isDentalClinic) {
                $this->reset(['name', 'surname', 'phone', 'selectedAppointmentId', 'selectedDoctorIdToBook']);
                $this->step = 2;
                $this->selectedSpecialization = 'dental';
            } else {
                $this->reset(['name', 'surname', 'phone', 'selectedAppointmentId', 'step', 'selectedSpecialization', 'selectedDoctorIdToBook']);
            }
        } else {
            session()->flash('error', 'عذراً، يبدو أن شخصاً آخر قام بحجز هذا الموعد للتو.');
            $this->selectedAppointmentId = null;
        }
    }

    public function closeTicket()
    {
        $this->showTicket = false;
        $this->lastBookedAppointment = null;
    }
}