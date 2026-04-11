<div class="p-6 max-w-6xl mx-auto" dir="rtl">
    {{-- 1. طبقة التحميل الاحترافية --}}
    <div wire:loading.delay.longest wire:target="generateSlots, deleteAvailableSlots, deleteSpecificAppointment, bookAppointment, date">
        <div class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm transition-opacity">
            <div class="flex flex-col items-center gap-4 bg-white p-8 rounded-3xl border border-purple-100 shadow-2xl">
                <div class="w-12 h-12 border-4 border-purple-200 border-t-purple-600 rounded-full animate-spin"></div>
                <p class="text-purple-900 font-bold">جاري معالجة البيانات...</p>
            </div>
        </div>
    </div>

    {{-- التنبيهات --}}
    <div class="mb-4">
        @if (session()->has('success'))
            <div class="p-4 bg-green-100 text-green-700 rounded-2xl border border-green-200 shadow-sm flex items-center gap-2 animate-in fade-in slide-in-from-top-2 duration-300">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                {{ session('success') }}
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- قسم الإدارة --}}
        @auth
            @if(auth()->user()->role == 'nurse' || auth()->user()->role == 'doctor')
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 h-fit lg:sticky lg:top-6">
                <div class="flex flex-col gap-4 mb-8">
                    <h2 class="text-xl font-bold text-blue-700">إدارة الجدول اليومي</h2>
                    
                    {{-- زر عرض شاشة النداء --}}
                    @if($selectedDoctorId)
                        <a href="{{ route('public.screen', $selectedDoctorId) }}" target="_blank" class="flex items-center justify-center gap-2 bg-slate-900 text-white px-6 py-4 rounded-2xl font-black text-xs hover:bg-slate-800 transition-all shadow-xl shadow-slate-200">
                            <span>عرض شاشة النداء العامة</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </a>
                    @endif
                </div>
                
                <div class="space-y-4">
                    <div class="p-4 bg-purple-50 rounded-2xl border border-purple-100">
                        <label class="block text-xs font-medium text-blue-500 mb-1">الطبيب المباشر</label>
                        <p class="text-blue-900 font-bold">د. {{ \App\Models\User::find($selectedDoctorId)->name ?? 'غير محدد' }}</p>
                    </div>

                    <div>
    <label class="block text-sm font-medium text-gray-700 mb-1">تاريخ الجدول</label>
    <input type="date" 
           wire:model.live="date" 
           min="{{ now()->format('Y-m-d') }}" 
           class="w-full rounded-xl border-gray-200 focus:ring-purple-500 shadow-sm transition-all">
    
    {{-- إضافة رسالة الخطأ لضمان ظهور التنبيه في حال تم تجاوز القيد --}}
    @error('date') 
        <span class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</span> 
    @enderror
</div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] text-gray-400 block mb-1">وقت البدء</label>
                            <input type="time" wire:model="startTime" class="w-full rounded-xl border-gray-200">
                        </div>
                        <div>
                            <label class="text-[10px] text-gray-400 block mb-1">وقت الانتهاء</label>
                            <input type="time" wire:model="endTime" class="w-full rounded-xl border-gray-200">
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 pt-2">
                        <button wire:click="generateSlots" wire:loading.attr="disabled" class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-purple-100 disabled:opacity-50">
                            توليد مواعيد جديدة
                        </button>

    {{-- زر الحذف الجماعي المطور --}}
<button 
    type="button"
    wire:click="$dispatch('trigger-delete-alert')" 
    wire:loading.attr="disabled"
    class="group relative w-full overflow-hidden rounded-2xl border border-red-200 bg-white p-4 text-sm font-black text-red-600 shadow-sm transition-all duration-300 hover:border-red-300 hover:bg-red-50 hover:shadow-md hover:shadow-red-100 disabled:cursor-not-allowed disabled:opacity-50"
>
    <div class="absolute inset-0 translate-y-full bg-gradient-to-t from-red-100/50 to-transparent transition-transform duration-300 group-hover:translate-y-0"></div>

    <div class="relative flex items-center justify-center gap-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-red-600 transition-transform duration-300 group-hover:rotate-12 group-hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </div>

        <div class="flex flex-col items-start leading-tight text-right">
            <span class="text-base tracking-tight">تفريغ المواعيد المتاحة</span>
            <span class="text-[10px] font-medium text-red-400 opacity-80 group-hover:text-red-500">حذف المواعيد غير المحجوزة فقط</span>
        </div>
    </div>
</button>
                    </div>
                </div>
            </div>
            @endif
        @endauth

        {{-- جدول المواعيد --}}
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800">تفاصيل المواعيد ({{ $date }})</h3>
                    <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">إجمالي: {{ $upcomingAppointments->count() }}</span>
                </div>

                <div class="space-y-3">
                    @forelse($upcomingAppointments as $appointment)
                        <div class="flex items-center justify-between p-4 rounded-2xl border transition-all {{ $appointment->status == 'available' ? 'border-green-100 bg-green-50/30' : 'border-blue-100 bg-blue-50/30' }}">
                            <div class="flex items-center gap-4">
                                <div class="bg-white p-2 rounded-lg shadow-sm font-mono font-bold text-purple-700">
                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                                </div>
                                <div>
                                    @if($appointment->status == 'available')
                                        <p class="text-sm font-bold text-green-600">موعد متاح</p>
                                    @else
                                        <p class="text-sm font-bold text-blue-700">محجوز: {{ $appointment->patient_name }}</p>
                                        <div class="flex gap-2 items-center">
                                            <span class="text-[10px] bg-blue-100 text-blue-600 px-2 py-0.5 rounded">دور رقم: {{ $appointment->queue_number }}</span>
                                            <span class="text-[10px] text-blue-400">{{ $appointment->patient_phone }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                @if($appointment->status == 'available')
                                    <button wire:click="selectAppointment({{ $appointment->id }})" class="px-4 py-2 bg-green-500 text-white text-xs font-bold rounded-xl hover:bg-green-600 transition shadow-sm">
                                        حجز مريض
                                    </button>
                                @endif

                                {{-- زر الإجراء المزدوج (إلغاء حجز أو حذف وقت) --}}
                                <button 
                                    wire:click="deleteSpecificAppointment({{ $appointment->id }})" 
                                    wire:confirm="{{ $appointment->status != 'available' ? 'هل أنتِ متأكدة من إلغاء حجز المريض وإعادة الموعد متاحاً للجميع؟' : 'هل أنتِ متأكدة من حذف هذا الوقت نهائياً من الجدول؟' }}" 
                                    class="p-2 rounded-xl transition {{ $appointment->status != 'available' ? 'text-orange-500 hover:bg-orange-50' : 'text-red-400 hover:bg-red-50 hover:text-red-600' }}" 
                                    title="{{ $appointment->status != 'available' ? 'إلغاء الحجز' : 'حذف الموعد' }}"
                                >
                                    @if($appointment->status != 'available')
                                        {{-- أيقونة التراجع/الإلغاء --}}
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    @else
                                        {{-- أيقونة السلة للحذف النهائي --}}
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-16">
                            <p class="text-gray-400 font-medium">لا توجد مواعيد مدرجة لهذا التاريخ</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- مودال الحجز --}}
    @if($showBookingModal)
    <div class="fixed inset-0 z-[110] overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4 text-center">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" wire:click="$set('showBookingModal', false)"></div>
            <div class="relative bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl border border-purple-50 animate-in zoom-in-95 duration-200" dir="rtl">
                <div class="text-right mb-6">
                    <h3 class="text-xl font-extrabold text-gray-900">حجز دور مريض جديد</h3>
                    <p class="text-sm text-gray-500 mt-1">الموعد: {{ \Carbon\Carbon::parse($selectedAppointment->appointment_time)->format('H:i') }}</p>
                </div>
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">اسم المريض</label>
                        <input type="text" wire:model="patient_name" placeholder="أدخل الاسم الثلاثي" class="w-full rounded-2xl border-gray-200 focus:ring-2 focus:ring-purple-500 transition-all text-sm py-3">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">رقم الهاتف</label>
                        <input type="text" wire:model="patient_phone" placeholder="05XXXXXXXX" class="w-full rounded-2xl border-gray-200 focus:ring-2 focus:ring-purple-500 transition-all text-sm py-3 text-left" dir="ltr">
                    </div>
                    <div class="flex gap-3 pt-4">
                        <button wire:click="bookAppointment" class="flex-1 bg-purple-600 text-white py-3 rounded-2xl font-bold hover:bg-purple-700 transition shadow-lg shadow-purple-100">تأكيد الحجز</button>
                        <button wire:click="$set('showBookingModal', false)" class="flex-1 bg-gray-50 text-gray-600 py-3 rounded-2xl font-bold hover:bg-gray-100 transition border border-gray-100">إلغاء</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@script
<script>
    $wire.on('trigger-delete-alert', () => {
        Swal.fire({
            title: '<span class="text-xl font-bold text-gray-800">تأكيد الحذف الجماعي</span>',
            html: '<p class="text-gray-600">تحذير: سيتم حذف جميع المواعيد المتاحة (غير المحجوزة) لهذا اليوم فقط. هل أنتِ متأكدة؟</p>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', // Red-500
            cancelButtonColor: '#6b7280',  // Gray-500
            confirmButtonText: 'نعم، قم بالحذف',
            cancelButtonText: 'تراجع',
            reverseButtons: true, // لجعل زر التأكيد على اليمين في RTL
            customClass: {
                popup: 'rounded-3xl border-none shadow-2xl',
                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                cancelButton: 'rounded-xl px-6 py-3 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // استدعاء دالة الحذف الفعلية في كلاس Livewire
                $wire.call('deleteAvailableSlots');
            }
        });
    });
</script>
@endscript