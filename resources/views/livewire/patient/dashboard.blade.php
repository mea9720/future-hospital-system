<div dir="rtl">
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            مرحباً بك، {{ Auth::user()->name }}
        </h2>
    </x-slot>

    <div class="py-12 px-4 max-w-7xl mx-auto">
        {{-- قسم المشافي المتوفرة --}}
        <div class="mb-20">
            <div class="flex flex-col mb-10">
                <div class="flex items-center gap-3 mb-2">
                    <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-widest">
                        {{ isset($currentHospital) ? 'Clinic' : 'Network' }}
                    </span>
                    <div class="h-px flex-1 bg-slate-100 italic"></div>
                </div>
                <h3 class="text-4xl font-black text-slate-900">
                    @if(isset($currentHospital))
                        احجز موعدك الآن
                    @else
                        المشافي المتوفرة
                    @endif
                </h3>
                <p class="text-slate-400 font-medium mt-2">
                    @if(isset($currentHospital))
                        اختر القسم والطبيب المناسب لك للبدء بحجز موعد داخل العيادة.
                    @else
                        اختر المشفى الأقرب إليك لبدء حجز موعدك الطبي
                    @endif
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($hospitals as $hospital)
                    <div class="group relative bg-white rounded-[3.5rem] p-8 border border-slate-100 shadow-sm hover:shadow-2xl hover:border-blue-100 transition-all duration-500 overflow-hidden flex flex-col">
                        <div class="absolute -right-20 -top-20 w-64 h-64 bg-slate-50 rounded-full group-hover:bg-blue-50/50 transition-colors duration-700 -z-0"></div>
                        
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="flex justify-between items-start mb-8">
                                <div class="w-20 h-20 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-[2.5rem] flex items-center justify-center text-4xl shadow-xl shadow-blue-100 border-4 border-white group-hover:scale-110 transition-transform duration-500">
                                    <span class="filter drop-shadow-md">🏥</span>
                                </div>
                                <div class="w-3 h-3 rounded-full bg-emerald-500 ring-4 ring-emerald-50 shadow-sm animate-pulse"></div>
                            </div>

                            <h4 class="text-2xl font-black text-slate-900 mb-2 leading-tight">{{ $hospital->name }}</h4>
                            <div class="flex items-start gap-2 text-slate-400 mb-8 min-h-[40px]">
                                <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <p class="text-xs font-bold leading-relaxed">{{ $hospital->address ?? 'دمشق، المنطقة المركزية' }}</p>
                            </div>

                            <div class="mt-auto">
                                <a href="{{ route('book', $hospital->id) }}" wire:navigate class="group/btn relative w-full py-5 bg-slate-900 text-white rounded-3xl font-black text-sm flex items-center justify-center gap-3 overflow-hidden transition-all hover:bg-blue-600 shadow-xl shadow-slate-200 hover:shadow-blue-200">
                                    <span class="relative z-10">احجز الآن</span>
                                    <svg class="w-5 h-5 relative z-10 group-hover/btn:translate-x-[-4px] transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                </a>
                                <div class="flex justify-center mt-4">
                                    <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">متاح 24/7</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- قسم المواعيد القادمة --}}
        <div class="flex flex-col mb-12">
            <h3 class="text-3xl font-black text-gray-900 flex items-center gap-3">
                <span class="w-2 h-8 bg-blue-600 rounded-full"></span>
                مواعيدك القادمة
            </h3>
            <p class="text-gray-500 mt-2">المواعيد التي تم حجزها وبانتظار موعد الزيارة.</p>
        </div>

        @if(!$patient || $appointments->isEmpty())
            <div class="col-span-full py-12 bg-white rounded-[3rem] border-2 border-dashed border-slate-100 text-center mb-16">
                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">⚡</div>
                <h4 class="font-bold text-slate-400">لا يوجد مواعيد قادمة حالياً</h4>
                <p class="text-slate-300 text-sm mt-1">احجز موعدك الآن من قائمة العيادات المتاحة أعلاه.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-20">
                @foreach($appointments as $appointment)
                    <div class="group bg-white rounded-[3rem] shadow-sm hover:shadow-2xl transition-all duration-500 border border-slate-100 p-8 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50/30 rounded-full -translate-y-1/2 translate-x-1/2 -z-0"></div>
                        
                        <div class="relative z-10">
                            <div class="flex justify-between items-start mb-6">
                                <div class="px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-blue-100">
                                    {{ $appointment->status === 'in_progress' ? 'قيد الكشف الآن 🏥' : 'موعد قادم 🗓️' }}
                                </div>
                                <span class="text-xs font-black text-slate-400 italic">#{{ $appointment->queue_number }}</span>
                            </div>

                            <h4 class="text-xl font-black text-slate-900 mb-1">{{ \Carbon\Carbon::parse($appointment->appointment_time)->translatedFormat('l, d F') }}</h4>
                            <div class="text-blue-600 font-black text-sm mb-6 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                            </div>

                            <div class="space-y-3 bg-slate-50 p-5 rounded-3xl border border-white">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-white rounded-xl shadow-sm flex items-center justify-center text-sm">👨‍⚕️</div>
                                    <span class="text-sm font-bold text-slate-700">{{ $appointment->doctor->name }}</span>
                                </div>
                                @if($appointment->dental_procedure)
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-white rounded-xl shadow-sm flex items-center justify-center text-sm">🦷</div>
                                        <span class="text-sm font-bold text-emerald-600">{{ $appointment->dental_procedure }}</span>
                                    </div>
                                @endif
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-white rounded-xl shadow-sm flex items-center justify-center text-sm">📍</div>
                                    <span class="text-[11px] font-bold text-slate-400">{{ $appointment->hospital->name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- قسم السجل الطبي --}}
        <div class="flex flex-col mb-12">
            <h3 class="text-3xl font-black text-gray-900 flex items-center gap-3">
                <span class="w-2 h-8 bg-emerald-500 rounded-full"></span>
                السجل الطبي التاريخي
            </h3>
            <p class="text-gray-500 mt-2">مراجعة المواعيد السابقة وتفاصيل العلاجات التي تمت لكل زيارة.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($pastAppointments as $appointment)
                <div class="bg-slate-50/50 rounded-[3rem] p-8 border border-white shadow-sm hover:bg-white transition-all duration-500">
                    <div class="flex justify-between items-start mb-6">
                        <span class="px-3 py-1 bg-slate-200 text-slate-500 rounded-full text-[9px] font-black uppercase tracking-widest leading-none">زيارة منتهية ✅</span>
                        <span class="text-[10px] font-bold text-slate-300">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d') }}</span>
                    </div>

                    <h4 class="text-lg font-black text-slate-800 mb-4">{{ $appointment->doctor->name }}</h4>
                    
                    @if($appointment->dental_procedure)
                        <div class="mb-4 inline-block px-4 py-1.5 bg-emerald-50 text-emerald-600 rounded-2xl text-[11px] font-black border border-emerald-100">
                            الإجراء: {{ $appointment->dental_procedure }}
                        </div>
                    @endif

                    <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm mb-6">
                        <div class="flex items-center gap-2 mb-3">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">ملاحظات المعاينة:</span>
                        </div>
                        <p class="text-xs text-slate-600 font-bold leading-relaxed">
                            {{ $appointment->medical_notes ?: 'لم يتم تسجيل ملاحظات طبية لهذه الجلسة.' }}
                        </p>
                    </div>

                    {{-- قسم التقييم للمواعيد المنتهية --}}
                    @if($appointment->status === 'completed')
                        @if(!$appointment->review)
                            <button wire:click="openRatingModal({{ $appointment->id }})" class="w-full py-4 bg-slate-900 text-white font-black rounded-2xl text-[10px] hover:bg-blue-600 transition-all flex items-center justify-center gap-2">
                                ⭐ تقييم الخدمة
                            </button>
                        @else
                            <div class="flex justify-center gap-1">
                                @for($i=1; $i<=5; $i++)
                                    <span class="text-xs {{ $i <= $appointment->review->rating ? 'text-amber-400' : 'text-slate-200' }}">★</span>
                                @endfor
                            </div>
                        @endif
                    @endif
                </div>
            @empty
                <div class="col-span-full py-16 bg-white rounded-3xl border border-dashed border-gray-200 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl italic">📚</div>
                    <h4 class="font-bold text-xl text-gray-800">سجل طبي نظيف</h4>
                    <p class="text-gray-400 mt-2">لا تتوفر سجلات طبية قديمة حالياً.</p>
                </div>
            @endforelse
        </div>

        {{-- مودال التقييم --}}
        @if($selectedAppointmentId)
            <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" wire:click="$set('selectedAppointmentId', null)"></div>

                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                    <div class="inline-block align-bottom bg-white rounded-[3rem] text-right overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full p-8 border-4 border-blue-50">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl shadow-inner">⭐️</div>
                            <h3 class="text-2xl font-black text-gray-900 mb-2">كيف كانت تجربتك؟</h3>
                            <p class="text-gray-500 font-bold mb-8">رأيك يهمنا ويساعدنا في تحسين جودة الخدمة الطبية.</p>

                            <div class="space-y-6">
                                {{-- اختيار النجوم --}}
                                <div class="flex justify-center gap-2 items-center">
                                    @for($i=1; $i<=5; $i++)
                                        <button wire:click="$set('rating', {{ $i }})" class="text-4xl transition-all hover:scale-125 {{ $rating >= $i ? 'text-amber-400' : 'text-gray-200' }}">
                                            ★
                                        </button>
                                    @endfor
                                </div>

                                {{-- كتابة تعليق --}}
                                <div>
                                    <textarea wire:model="comment" rows="4" class="w-full rounded-3xl border-gray-100 bg-gray-50 focus:border-blue-500 focus:ring-blue-500 font-bold text-sm" placeholder="أخبرنا بالمزيد عن تجربتك (اختياري)..."></textarea>
                                </div>

                                <div class="flex gap-4">
                                    <button wire:click="submitRating" class="flex-1 py-4 bg-blue-600 text-white font-black rounded-2xl shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all">إرسال التقييم</button>
                                    <button wire:click="$set('selectedAppointmentId', null)" class="px-6 py-4 bg-gray-100 text-gray-500 font-black rounded-2xl hover:bg-gray-200 transition-all">إلغاء</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
