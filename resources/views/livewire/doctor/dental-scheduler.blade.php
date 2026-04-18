<div class="p-4 md:p-8 bg-[#fdfdfd] min-h-screen font-sans" dir="rtl">
    <div class="max-w-7xl mx-auto">
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-xl shadow-sm border border-emerald-50">🦷</div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight">جدول مواعيد العيادة</h1>
                </div>
                <p class="text-slate-400 font-bold text-sm">نظام إدارة الحجوزات وإجراءات طب الأسنان</p>
            </div>

            <div class="flex items-center gap-4 bg-white p-2 border border-slate-100 rounded-3xl shadow-sm">
                <input type="date" wire:model.live="selectedDate" class="border-0 bg-transparent font-black text-slate-700 focus:ring-0 text-sm py-2">
                <button wire:click="openAddModal" class="bg-slate-900 text-white px-6 py-2.5 rounded-2xl font-black text-xs hover:bg-emerald-600 transition-all active:scale-95 shadow-xl shadow-slate-100">
                    حجز موعد جديد +
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            {{-- Main Timeline Grid --}}
            <div class="lg:col-span-3">
                <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                        <div class="flex gap-2">
                            @foreach([1, 2] as $chair)
                                <button wire:click="$set('selectedChair', {{ $chair }})" class="px-5 py-2 rounded-xl font-black text-xs transition-all {{ $selectedChair == $chair ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-100' : 'bg-white text-slate-400 border border-slate-100 hover:bg-slate-50' }}">
                                    كرسي رقم ({{ $chair }})
                                </button>
                            @endforeach
                        </div>
                        <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest italic">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}</span>
                    </div>

                    <div class="relative overflow-y-auto max-h-[700px] p-6 lg:p-8">
                        {{-- Time Slots --}}
                        <div class="space-y-4">
                            @for($hour = 8; $hour <= 20; $hour++)
                                @php
                                    $hourStart = \Carbon\Carbon::parse($selectedDate . ' ' . sprintf('%02d:00', $hour));
                                    $hourEnd = $hourStart->copy()->addMinutes(59);

                                    // جلب كافة المواعيد التي تبدأ في هذه الساعة أو تغطي جزءاً منها
                                    $hourApps = $appointments->where('dental_chair', $selectedChair)->filter(function($app) use ($hourStart, $hourEnd) {
                                        $appStart = \Carbon\Carbon::parse($app->appointment_time);
                                        $appEnd = $appStart->copy()->addMinutes($app->duration_minutes - 1);
                                        return $appStart <= $hourEnd && $appEnd >= $hourStart;
                                    })->sortBy('appointment_time');

                                    // حساب مجموع الدقائق المحجوزة التي تبدأ في هذه الساعة
                                    $totalBookedInThisHour = $hourApps->filter(function($app) use ($hourStart) {
                                        return \Carbon\Carbon::parse($app->appointment_time)->format('H') == $hourStart->format('H');
                                    })->sum('duration_minutes');

                                    // هل هناك موعد من ساعة سابقة يغطي بداية هذه الساعة؟
                                    $isBlockedByPrevious = $hourApps->first(function($app) use ($hourStart) {
                                        return \Carbon\Carbon::parse($app->appointment_time) < $hourStart;
                                    }) != null;
                                @endphp

                                <div class="flex items-start gap-6 group/row min-h-[120px]">
                                    <div class="w-20 py-6 flex flex-col items-end border-r border-slate-50 relative">
                                        <span class="text-sm font-black text-slate-900">{{ sprintf('%02d:00', $hour) }}</span>
                                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $hour < 12 ? 'AM' : 'PM' }}</span>
                                        <div class="absolute -right-[1px] top-1/2 w-2 h-2 rounded-full bg-slate-100 border border-white"></div>
                                    </div>
                                    
                                    <div class="flex-1 relative border-t border-slate-50 py-6 flex flex-wrap gap-4 items-start">
                                        @if($isBlockedByPrevious)
                                            <div class="w-full mb-2">
                                                <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-50 border border-slate-100 rounded-full text-[9px] font-black text-slate-300 italic">
                                                    <span class="w-1 h-1 bg-slate-300 rounded-full animate-pulse"></span>
                                                    دقيقة مشغول بالموعد السابق...
                                                </div>
                                            </div>
                                        @endif

                                        @foreach($hourApps as $app)
                                            {{-- نعرض فقط المواعيد التي تبدأ في هذه الساعة --}}
                                            @if(\Carbon\Carbon::parse($app->appointment_time)->format('H') == sprintf('%02d', $hour))
                                                @php $heightClass = "w-full max-w-[280px] shrink-0"; @endphp

                                                @if($app->status === 'available')
                                                    <div class="{{ $heightClass }} bg-dashed bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl p-4 transition-all relative group/item">
                                                        <div class="flex justify-between items-center">
                                                            <div>
                                                                <span class="px-2 py-1 bg-slate-200 text-slate-500 rounded-lg text-[8px] font-black uppercase tracking-widest leading-none">{{ $app->duration_minutes }} د 🔓 </span>
                                                                <h4 class="font-black text-slate-400 text-[11px] mt-2 italic">موعد عام متاح</h4>
                                                            </div>
                                                            <button wire:click="deleteAppointment({{ $app->id }})" class="p-1 text-slate-300 hover:text-red-500 rounded-lg transition-all">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="{{ $heightClass }} bg-white border border-slate-100 rounded-2xl p-4 shadow-sm hover:shadow-xl transition-all relative group/item overflow-hidden ring-1 ring-slate-100 hover:ring-emerald-200">
                                                        <div class="absolute right-0 top-0 w-1 h-full bg-emerald-500"></div>
                                                        <div class="flex justify-between items-start mb-2">
                                                            <h4 class="font-black text-slate-800 text-[12px] leading-tight">{{ $app->patient_name }} {{ $app->patient_surname }}</h4>
                                                            <span class="text-[8px] font-black text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-100">
                                                                {{ \Carbon\Carbon::parse($app->appointment_time)->format('H:i') }}
                                                            </span>
                                                        </div>
                                                        <p class="text-[10px] text-slate-400 font-bold mb-3 flex items-center gap-1.5 line-clamp-1">
                                                            {{ $app->dental_procedure }} ({{ $app->duration_minutes }}د)
                                                        </p>
                                                        <div class="flex justify-between items-center">
                                                            @if($app->status !== 'completed')
                                                                <button wire:click="startExamination({{ $app->id }})" class="px-2 py-1 bg-emerald-600 text-white rounded-lg text-[8px] font-black hover:bg-emerald-700 transition-all shadow-md shadow-emerald-100">
                                                                    {{ $app->status === 'in_progress' ? 'متابعة 🏥' : 'بدء 🦷' }}
                                                                </button>
                                                            @else
                                                                <span class="text-emerald-500 font-black text-[8px] flex items-center gap-1">✅ منجز</span>
                                                            @endif
                                                            <button onclick="confirm('إلغاء الموعد؟') || event.stopImmediatePropagation()" wire:click="deleteAppointment({{ $app->id }})" class="p-1 text-slate-200 hover:text-red-500 transition-all">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endif
                                        @endforeach

                                        {{-- خيارات الإضافة: تظهر إذا كان هناك وقت متبقي في الساعة --}}
                                        @if($totalBookedInThisHour < 60)
                                            <div class="flex items-center gap-3 self-center ml-4">
                                                <button wire:click="openAddModal('{{ sprintf('%02d:%02d', $hour, $totalBookedInThisHour) }}')" class="w-10 h-10 bg-slate-50 border-2 border-dashed border-slate-200 rounded-full flex items-center justify-center text-slate-400 hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition-all group/addbtn" title="إضافة موعد في الوقت المتبقي">
                                                    <span class="text-lg font-black group-hover/addbtn:scale-125 transition-all text-center leading-none">+</span>
                                                </button>
                                                @if($totalBookedInThisHour == 0)
                                                     <button wire:click="createAvailableSlot('{{ sprintf('%02d:00', $hour) }}')" class="px-3 py-2 bg-white border border-slate-100 rounded-xl text-[9px] font-black text-slate-400 hover:border-emerald-200 hover:text-emerald-600 transition-all shadow-sm">
                                                        🔓 فتح موعد عام
                                                     </button>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar Stats --}}
            <div class="space-y-6">
                <div class="bg-emerald-600 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-emerald-100 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10 text-center">
                        <div class="text-4xl font-black mb-1 font-sans">{{ $appointments->count() }}</div>
                        <div class="text-[10px] font-black uppercase tracking-widest opacity-80 mb-6">مواعيد اليوم الكلية</div>
                        <div class="w-full bg-white/10 h-1.5 rounded-full overflow-hidden mb-4">
                            <div class="bg-white h-full" style="width: 75%"></div>
                        </div>
                        <p class="text-[10px] font-bold opacity-70">تم إنجاز 75% من المهام</p>
                    </div>
                </div>

                <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm">
                    <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6">الإجراءات الأكثر طلباً</h3>
                    <div class="space-y-4 text-xs font-bold text-slate-700">
                        @foreach(array_slice($procedures, 0, 4) as $name => $dur)
                            <div class="flex items-center justify-between">
                                <span class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    {{ $name }}
                                </span>
                                <span class="text-slate-300">{{ $dur }}m</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Add Appointment Modal --}}
    @if($showAddModal)
        <div class="fixed inset-0 z-[100] overflow-y-auto px-4">
            <div class="flex items-center justify-center min-h-screen">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md" wire:click="$set('showAddModal', false)"></div>

                <div class="bg-white rounded-[3rem] p-8 md:p-10 w-full max-w-lg relative z-10 shadow-3xl animate-in zoom-in-95 duration-300 overflow-hidden">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-emerald-50/50 rounded-full blur-3xl -z-10 -translate-y-1/2 translate-x-1/2"></div>
                    
                    <div class="flex justify-between items-center mb-10">
                        <h2 class="text-2xl font-black text-slate-900 flex items-center gap-3">
                            حجز موعد جديد
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-600 rounded-xl text-[10px] font-black uppercase tracking-widest border border-emerald-200">الكرسي ({{ $selectedChair }})</span>
                        </h2>
                        <button wire:click="$set('showAddModal', false)" class="text-slate-300 hover:text-slate-900 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form wire:submit="saveAppointment" class="space-y-5">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mr-2">اسم المريض</label>
                            <input type="text" wire:model="patient_name" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-emerald-50 transition-all outline-none" placeholder="الاسم الكامل">
                            @error('patient_name') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mr-2">رقم الهاتف</label>
                            <input type="text" wire:model="patient_phone" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-emerald-50 transition-all outline-none" placeholder="0XXXXXXXXX">
                            @error('patient_phone') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mr-2">توقيت الموعد</label>
                                <input type="datetime-local" wire:model="appointment_time" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-emerald-50 transition-all outline-none text-xs">
                                @error('appointment_time') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mr-2">نوع الإجراء</label>
                                <select wire:model.live="dental_procedure" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-emerald-50 transition-all outline-none appearance-none text-xs">
                                    <option value="">اختر الإجراء...</option>
                                    @foreach($procedures as $name => $dur)
                                        <option value="{{ $name }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                                @error('dental_procedure') <span class="text-red-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mr-2">المدة الزمنية (بالدقائق)</label>
                            <input type="number" wire:model="duration_minutes" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-emerald-50 transition-all outline-none" placeholder="30">
                        </div>

                        <button type="submit" class="w-full bg-emerald-600 text-white py-5 rounded-2xl font-black text-base shadow-2xl shadow-emerald-100 hover:bg-slate-900 hover:-translate-y-1 transition-all active:scale-95">
                            تأكيد حجز الموعد ✨
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Examination & Finish Modal --}}
    @if($showExaminationModal && $currentAppointment)
        <div class="fixed inset-0 z-[110] overflow-y-auto px-4">
            <div class="flex items-center justify-center min-h-screen">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md" wire:click="$set('showExaminationModal', false)"></div>

                <div class="bg-white rounded-[3rem] p-8 md:p-10 w-full max-w-2xl relative z-10 shadow-3xl animate-in fade-in zoom-in-95 duration-300">
                    <div class="flex justify-between items-start mb-8">
                        <div>
                            <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-xl text-[9px] font-black uppercase tracking-widest mb-3 inline-block">جلسة علاج قيد التنفيذ</span>
                            <h2 class="text-3xl font-black text-slate-900 tracking-tight">{{ $currentAppointment->patient_name }}</h2>
                            <p class="text-slate-400 font-bold text-sm mt-1">إجراء الموعد: <span class="text-slate-900">{{ $currentAppointment->dental_procedure }}</span></p>
                        </div>
                        <button wire:click="$set('showExaminationModal', false)" class="text-slate-300 hover:text-slate-900 transition-colors mt-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="space-y-6">
                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mr-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                الملاحظات الطبية ونتائج الجلسة
                            </label>
                            <textarea wire:model="medical_notes" rows="6" class="w-full bg-slate-50 border-0 rounded-3xl py-6 px-8 font-bold text-slate-700 focus:ring-4 focus:ring-blue-50 transition-all outline-none" placeholder="اكتب تفاصيل العلاج وما تم إنجازه في هذه الجلسة..."></textarea>
                        </div>

                        <div class="bg-blue-50/50 p-6 rounded-[2rem] border border-blue-50 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-xl shadow-sm">💾</div>
                                <div>
                                    <h4 class="text-sm font-black text-slate-900 italic">حفظ السجل الأبدي</h4>
                                    <p class="text-[10px] text-slate-400 font-bold mt-0.5">سيتم إضافة المريض تلقائياً لسجل عيادتك الدائم.</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <button wire:click="$set('showExaminationModal', false)" class="flex-1 py-5 bg-slate-50 text-slate-500 rounded-2xl font-black hover:bg-slate-100 transition-all">إبقاء الجلسة مفتوحة</button>
                            <button wire:click="finishExamination" class="flex-[2] bg-emerald-600 text-white py-5 rounded-2xl font-black shadow-2xl shadow-emerald-100 hover:bg-slate-900 hover:-translate-y-1 transition-all active:scale-95">
                                إكمال العلاج وحفظ السجل ✅
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
