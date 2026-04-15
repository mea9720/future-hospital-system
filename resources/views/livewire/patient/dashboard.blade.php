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
                        {{-- تأثيرات خلفية فنية --}}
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

        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h3 class="text-3xl font-black text-gray-900">سجلك الطبي ومواعيدك</h3>
                <p class="text-gray-500 mt-2">تابع مواعيدك القادمة واطلع على ملاحظات الطبيب وتفاصيل الفحص</p>
            </div>
        </div>

        @if(!$patient)
            {{-- ... (保持原有的 layout) --}}
            <div class="bg-yellow-50 border-r-4 border-yellow-400 p-6 rounded-2xl flex items-start gap-4">
                <div class="text-yellow-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-yellow-800 text-lg">لا يوجد لديك سجل طبي بعد</h4>
                    <p class="text-yellow-700 mt-1">بمجرد أن تقوم بحجز موعدك الأول، سيتم فتح سجل طبي خاص بك تلقائياً، وستتمكن من متابعة كل شيء من هنا.</p>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($appointments as $appointment)
                    <div class="group bg-white rounded-[3rem] shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 border border-slate-50 overflow-hidden relative flex flex-col h-full ring-1 ring-slate-100/50">
                        
                        {{-- خلفية جمالية علوية --}}
                        <div class="absolute top-0 left-0 right-0 h-32 bg-gradient-to-br from-blue-50/50 to-indigo-50/30 -z-0 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

                        {{-- حالة الموعد الذكية --}}
                        @php
                            $appointmentTime = \Carbon\Carbon::parse($appointment->appointment_time);
                            $isPast = $appointmentTime->isPast();
                            $isToday = $appointmentTime->isToday();
                            $status = $appointment->status;
                            
                            $displayStatus = match($status) {
                                'completed' => ['text' => 'تمت الزيارة', 'class' => 'bg-emerald-50 text-emerald-600 ring-emerald-100'],
                                'in_progress' => ['text' => 'قيد الكشف الآن', 'class' => 'bg-blue-50 text-blue-600 ring-blue-100 animate-pulse'],
                                'cancelled' => ['text' => 'ملغي', 'class' => 'bg-red-50 text-red-500 ring-red-100'],
                                'waiting' => ($isPast ? 
                                    ($isToday ? ['text' => 'بانتظار دورك', 'class' => 'bg-amber-50 text-amber-600 ring-amber-100 animate-bounce'] 
                                               : ['text' => 'موعد سابق', 'class' => 'bg-slate-50 text-slate-400 ring-slate-100'])
                                    : ['text' => 'موعد قادم', 'class' => 'bg-indigo-50 text-indigo-600 ring-indigo-100']),
                                default => ['text' => 'متاح', 'class' => 'bg-gray-50 text-gray-500 ring-gray-100'],
                            };
                        @endphp
                        
                        <div class="relative z-10 p-8">
                            <div class="flex justify-between items-start mb-6">
                                <div class="w-16 h-16 bg-gradient-to-br from-white to-slate-50 rounded-3xl flex items-center justify-center text-3xl shadow-sm border border-white ring-1 ring-slate-100">
                                    🗓️
                                </div>
                                <div class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider ring-1 shadow-sm {{ $displayStatus['class'] }}">
                                    {{ $displayStatus['text'] }}
                                </div>
                            </div>

                            <div class="space-y-1 mb-8">
                                <h4 class="text-xl font-black text-slate-900 group-hover:text-blue-600 transition-colors">{{ \Carbon\Carbon::parse($appointment->appointment_time)->translatedFormat('l, d F') }}</h4>
                                <div class="flex items-center gap-2 text-slate-400 font-bold text-sm italic">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                </div>
                            </div>

                            <div class="bg-slate-50/50 rounded-[2rem] p-6 space-y-4 border border-white group-hover:bg-white group-hover:shadow-inner transition-all duration-500">
                                {{-- معلومات الطبيب --}}
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm font-black shadow-lg shadow-blue-100 italic">Dr</div>
                                    <div>
                                        <span class="text-[10px] text-slate-400 font-black uppercase tracking-tighter block mb-0.5">الطبيب المتابع</span>
                                        <span class="text-sm font-black text-slate-700">{{ optional($appointment->doctor)->name ?? 'جاري التعيين...' }}</span>
                                    </div>
                                </div>

                                {{-- معلومات المشفى --}}
                                <div class="flex items-center gap-4 pt-4 border-t border-slate-100">
                                    <div class="w-10 h-10 rounded-xl bg-slate-200 text-slate-500 flex items-center justify-center text-lg">🏥</div>
                                    <div>
                                        <span class="text-[10px] text-slate-400 font-black uppercase tracking-tighter block mb-0.5">مكان الزيارة</span>
                                        <span class="text-sm font-bold text-slate-600">{{ $appointment->hospital->name ?? 'مشفى المستقبل' }}</span>
                                    </div>
                                </div>
                            </div>

                            @if($appointment->medical_notes)
                                <div class="mt-6 p-5 bg-blue-50/30 rounded-3xl border border-blue-100/50 group-hover:bg-blue-50/50 transition-colors">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>
                                        <span class="text-[10px] font-black text-blue-600 uppercase">تشخيص الطبيب</span>
                                    </div>
                                    <p class="text-xs text-slate-600 font-bold leading-relaxed line-clamp-3">{{ $appointment->medical_notes }}</p>
                                </div>
                            @endif

                            {{-- قسم التقييم --}}
                            @if($appointment->status === 'completed')
                                <div class="mt-8">
                                    @if(!$appointment->review)
                                        <button wire:click="openRatingModal({{ $appointment->id }})" class="w-full py-4 bg-slate-900 text-white font-black rounded-2xl text-xs hover:bg-blue-600 transition-all shadow-xl shadow-slate-200 hover:shadow-blue-200 flex items-center justify-center gap-2">
                                            <span>⭐</span>
                                            <span>تقييم تجربة الكشف</span>
                                        </button>
                                    @else
                                        <div class="flex items-center justify-center gap-1.5 py-4 bg-amber-50 rounded-2xl border border-amber-100">
                                            @for($i=1; $i<=5; $i++)
                                                <span class="text-sm {{ $i <= $appointment->review->rating ? 'text-amber-400' : 'text-slate-200' }}">★</span>
                                            @endfor
                                            <span class="text-[10px] font-black text-amber-700 mr-2 uppercase tracking-tighter">تم تقديم التقييم</span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 bg-white rounded-3xl border border-dashed border-gray-200 text-center">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl">
                            🗓️
                        </div>
                        <h4 class="font-bold text-xl text-gray-800">لا يوجد مواعيد سابقة</h4>
                        <p class="text-gray-400 mt-2">ابدأ بحجز موعدك الأول ليتم عرض تفاصيله هنا</p>
                    </div>
                @endforelse
            </div>
        @endif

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
