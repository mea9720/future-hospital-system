<div dir="rtl">
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            مرحباً بك، {{ Auth::user()->name }}
        </h2>
    </x-slot>

    <div class="py-12 px-4 max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h3 class="text-3xl font-black text-gray-900">سجلك الطبي ومواعيدك</h3>
                <p class="text-gray-500 mt-2">تابع مواعيدك القادمة واطلع على ملاحظات الطبيب وتفاصيل الفحص</p>
            </div>
            <a href="{{ route('book') }}" wire:navigate class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg hover:shadow-blue-500/30 transition-all flex items-center gap-2">
                <span>حجز موعد جديد</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </a>
        </div>

        @if(!$patient)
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
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($appointments as $appointment)
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden relative group">
                        
                        {{-- حالة الموعد الذكية --}}
                        @php
                            $appointmentTime = \Carbon\Carbon::parse($appointment->appointment_time);
                            $isPast = $appointmentTime->isPast();
                            $isToday = $appointmentTime->isToday();
                            $status = $appointment->status;
                            
                            $displayStatus = match($status) {
                                'completed' => ['text' => 'مكتمل', 'class' => 'bg-emerald-100 text-emerald-700'],
                                'in_progress' => ['text' => 'قيد الكشف', 'class' => 'bg-blue-100 text-blue-700'],
                                'cancelled' => ['text' => 'ملغي', 'class' => 'bg-red-100 text-red-700'],
                                'waiting' => ($isPast ? 
                                    ($isToday ? ['text' => 'متأخر (قيد الانتظار)', 'class' => 'bg-orange-100 text-orange-700 animate-pulse'] 
                                              : ['text' => 'فات الموعد', 'class' => 'bg-slate-100 text-slate-500'])
                                    : ['text' => 'قيد الانتظار', 'class' => 'bg-yellow-100 text-yellow-700']),
                                default => ['text' => 'متاح', 'class' => 'bg-gray-100 text-gray-700'],
                            };
                        @endphp
                        
                        <div class="absolute top-4 left-4 px-3 py-1 text-[10px] md:text-xs font-black rounded-full shadow-sm {{ $displayStatus['class'] }}">
                            {{ $displayStatus['text'] }}
                        </div>

                        <div class="p-6 border-b border-gray-50 flex items-center gap-4">
                            <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl shrink-0 group-hover:scale-110 transition-transform">
                                📅
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($appointment->appointment_time)->translatedFormat('l, F Y') }}</h4>
                                <div class="text-sm font-black text-blue-600 mt-1">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</div>
                            </div>
                        </div>

                        <div class="p-6 bg-gray-50/50 space-y-4">
                            <div class="flex items-center gap-3 text-sm">
                                <span class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">👨‍⚕️</span>
                                <div>
                                    <span class="text-gray-400 block text-xs">الطبيب المعالج</span>
                                    <span class="font-bold text-gray-800">{{ optional($appointment->doctor)->name ?? 'غير محدد' }}</span>
                                </div>
                            </div>

                            @if($appointment->medical_notes)
                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <span class="text-gray-400 block text-xs font-bold mb-2">الملاحظات الطبية والتشخيص:</span>
                                    <p class="text-sm text-gray-700 leading-relaxed bg-white p-4 rounded-xl border border-gray-100 shadow-sm whitespace-pre-wrap">{{ $appointment->medical_notes }}</p>
                                </div>
                            @elseif($appointment->status === 'completed')
                                <div class="mt-4 pt-4 border-t border-gray-200">
                                    <p class="text-xs text-gray-400 italic">لم يقم الطبيب بإضافة ملاحظات مكتوبة.</p>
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
    </div>
</div>
