<div class="px-4 font-sans" dir="rtl">
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('حجز موعد جديد') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-5xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-black text-gray-900 tracking-tight mb-2">اهلا بك في قسم الحجوزات </h1>
            <p class="text-gray-500 max-w-md mx-auto italic">يرجى اتباع الخطوات البسيطة التالية لحجز موعدك مع الطبيب المختص.</p>
        </div>

    {{-- رسائل النظام --}}
    @if (session()->has('success'))
        <div class="mb-10 p-5 bg-emerald-50 border-r-4 border-emerald-500 text-emerald-800 rounded-2xl flex items-center gap-4 animate-in fade-in slide-in-from-top-4">
            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-10 p-5 bg-rose-50 border-r-4 border-rose-500 text-rose-800 rounded-2xl flex items-center gap-4 animate-in fade-in slide-in-from-top-4">
            <svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-bold">{{ session('error') }}</span>
        </div>
    @endif

    {{-- مؤشر الخطوات والعودة --}}
    @if($step > 1)
        <div class="mb-8 flex items-center justify-between bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
            <button wire:click="goBack" class="flex items-center gap-2 text-blue-600 font-bold hover:text-blue-800 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                العودة للخطوة السابقة
            </button>
            <div class="flex gap-2 font-medium text-sm text-gray-400">
                <span class="{{ $step >= 1 ? 'text-blue-600 font-bold' : '' }}">القسم</span> /
                <span class="{{ $step >= 2 ? 'text-blue-600 font-bold' : '' }}">الطبيب</span> /
                <span class="{{ $step == 3 ? 'text-blue-600 font-bold' : '' }}">الموعد</span>
            </div>
        </div>
    @endif

    {{-- الخطوة 1: اختيار القسم (الاختصاص) --}}
    @if($step === 1)
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">اختر القسم الطبي</h2>
            <p class="text-gray-500">يرجى تحديد الاختصاص المطلوب لاستعراض الأطباء المتاحين</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
            @forelse($specializations as $spec)
                <button wire:click="selectSpecialization('{{ $spec }}')" class="bg-white p-8 rounded-[2rem] border-2 border-transparent hover:border-blue-600 shadow-lg hover:shadow-blue-100 transition-all text-center group flex flex-col items-center gap-4">
                    <div class="w-20 h-20 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-4xl group-hover:-translate-y-2 transition-transform">
                        🩺
                    </div>
                    <span class="text-xl font-black text-gray-800">{{ $spec }}</span>
                </button>
            @empty
                <div class="col-span-full py-12 text-center text-gray-400 font-medium">لا توجد أقسام متاحة للحجز حالياً.</div>
            @endforelse
        </div>
    @endif

    {{-- الخطوة 2: اختيار الطبيب --}}
    @if($step === 2)
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">أطباء قسم {{ $selectedSpecialization }}</h2>
            <p class="text-gray-500">اختر الطبيب المناسب لاستعراض مواعيده</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($doctors as $doc)
                <button wire:click="selectDoctor({{ $doc->id }})" class="bg-white p-6 rounded-[2rem] border-2 border-transparent hover:border-blue-600 shadow-lg hover:shadow-blue-100 transition-all text-right group flex items-start gap-5">
                    <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-3xl shrink-0 group-hover:scale-110 transition-transform">
                        👨‍⚕️
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-gray-800 leading-tight mb-1">د. {{ $doc->name }}</h3>
                        <p class="text-sm text-blue-600 font-medium">{{ $doc->specialization }}</p>
                    </div>
                </button>
            @empty
                <div class="col-span-full py-12 text-center text-gray-400 font-medium">عذراً، لا يوجد أطباء متاحين في هذا القسم.</div>
            @endforelse
        </div>
    @endif

    {{-- الخطوة 3: قائمة المواعيد --}}
    @if($step === 3)
    <div class="space-y-10">
        @forelse($availableAppointments as $date => $slots)
            <div class="group" wire:key="date-group-{{ $date }}">
                <div class="flex items-center gap-4 mb-6">
                    <div class="bg-blue-600 text-white p-3 rounded-2xl shadow-lg shadow-blue-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">{{ \Carbon\Carbon::parse($date)->translatedFormat('l j F Y') }}</h3>
                        <p class="text-sm text-blue-500 font-medium">المواعيد المتاحة</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    @foreach($slots as $slot)
                        <button 
                            type="button"
                            wire:key="appointment-{{ $slot->id }}"
                            wire:click="selectAppointment({{ $slot->id }})"
                            class="relative group/btn p-4 rounded-[2rem] border-2 transition-all duration-300 text-center overflow-hidden {{ $selectedAppointmentId == $slot->id ? 'border-blue-600 bg-blue-600 text-white shadow-xl scale-95' : 'border-gray-100 hover:border-blue-300 bg-white hover:bg-blue-50/50 text-gray-700' }}">
                            
                            <span class="block font-black text-2xl tracking-tighter">
                                {{ \Carbon\Carbon::parse($slot->appointment_time)->format('H:i') }}
                            </span>

                            @if($selectedAppointmentId == $slot->id)
                                <div class="absolute top-2 left-2 animate-bounce">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                </div>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-center py-24 bg-gray-50 rounded-[3rem] border-2 border-dashed border-gray-200">
                <div class="bg-white w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-400">نعتذر، لا توجد مواعيد متاحة للطبيب حالياً</h3>
                <p class="text-gray-400 mt-2">يرجى المحاولة مرة أخرى لاحقاً</p>
                
                <div class="mt-8">
                    <button wire:click="notifyWhenAvailable" class="px-6 py-3 bg-blue-600 text-white font-black rounded-2xl shadow-lg shadow-blue-100 hover:bg-blue-700 transition-all active:scale-95 flex items-center gap-2 mx-auto">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        أبلغني عند توفر موعد
                    </button>
                    <p class="text-[10px] text-gray-400 mt-3 font-medium text-center">سنرسل لك تنبيهاً فور إلغاء أي موعد لهذا الطبيب</p>
                </div>
            </div>
        @endforelse
    </div>
    @endif

    {{-- المنبثق (Modal) لتأكيد البيانات --}}
    @if($selectedAppointmentId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-md animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl overflow-hidden animate-in slide-in-from-bottom-8 duration-500" wire:click.stop>
                {{-- Header Modal --}}
                <div class="bg-blue-600 p-8 text-white relative overflow-hidden text-center">
                    <div class="absolute -right-4 -top-4 opacity-10">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/></svg>
                    </div>
                    <h2 class="text-2xl font-black relative z-10">تأكيد بيانات المريض</h2>
                    <p class="text-blue-100 text-sm mt-2 relative z-10">يرجى مراجعة البيانات بعناية قبل الضغط على تأكيد</p>
                </div>

                <div class="p-8 space-y-6">
                    @if (session()->has('error'))
                        <div class="p-4 bg-rose-50 border-r-4 border-rose-500 rounded-2xl flex items-start gap-3 animate-in fade-in zoom-in duration-300">
                            <svg class="w-5 h-5 text-rose-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div class="text-sm font-bold text-rose-800 leading-relaxed">
                                {{ session('error') }}
                            </div>
                        </div>
                    @endif

                    @if(Auth::check() && Auth::user()->role === 'patient')
                        <div class="bg-blue-50 p-4 rounded-2xl flex justify-between items-center border border-blue-100 mb-6">
                            <div>
                                <span class="text-xs text-blue-500 font-bold uppercase block mb-1">الحجز باسم المريض:</span>
                                <div class="font-black text-gray-800 text-lg">{{ Auth::user()->name }}</div>
                                <div class="text-sm font-bold text-gray-500" dir="ltr">{{ Auth::user()->phone }}</div>
                            </div>
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-2xl shadow-sm text-blue-500">
                                👤
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-xs font-bold text-gray-400 mr-2 uppercase tracking-wider">الاسم الأول</label>
                                <input type="text" wire:model.blur="name" placeholder="محمد" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-600 transition-all outline-none font-bold">
                                @error('name') <span class="text-red-500 text-[10px] font-bold mr-2">{{ $message }}</span> @enderror
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-bold text-gray-400 mr-2 uppercase tracking-wider">اسم العائلة</label>
                                <input type="text" wire:model.blur="surname" placeholder="أحمد" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-600 transition-all outline-none font-bold">
                                @error('surname') <span class="text-red-500 text-[10px] font-bold mr-2">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="space-y-1 mt-4">
                            <label class="text-xs font-bold text-gray-400 mr-2 uppercase tracking-wider">رقم الهاتف الذكي</label>
                            <div class="flex relative">
                                <input wire:model="phone" id="phone" type="tel" class="w-full rounded-r-xl border-gray-200 bg-gray-50 pr-4 pl-20 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition-all text-left font-bold" dir="ltr" required placeholder="9X XXXX XXX" />
                                <div class="absolute left-0 top-0 bottom-0 px-4 bg-blue-100 border-y border-l border-gray-200 rounded-l-xl flex items-center justify-center text-blue-800 font-bold" dir="ltr">
                                    +963
                                </div>
                            </div>
                            @error('phone') <span class="text-red-500 text-[10px] font-bold mr-2">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    <div class="flex gap-3 pt-4">
                        <button wire:click="$set('selectedAppointmentId', null)" class="flex-1 py-4 rounded-2xl bg-gray-100 text-gray-500 font-bold hover:bg-gray-200 transition-all active:scale-95">إلغاء</button>
                        <button wire:click="bookAppointment" wire:loading.attr="disabled" class="flex-[2] py-4 rounded-2xl bg-blue-600 text-white font-black shadow-xl shadow-blue-100 hover:bg-blue-700 transition-all active:scale-95 disabled:opacity-50">
                            <span wire:loading.remove>تأكيد الحجز النهائي</span>
                            <span wire:loading>جاري المعالجة...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- تذكرة الحجز (Ticket) --}}
    @if($showTicket && $lastBookedAppointment)
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-blue-900/40 backdrop-blur-lg animate-in zoom-in-95 duration-300">
            <div class="bg-white w-full max-w-sm rounded-[3rem] shadow-2xl overflow-hidden">
                <div id="printableTicket" class="relative p-8">
                    {{-- ثقوب التذكرة الجمالية --}}
                    <div class="absolute top-1/2 -left-4 w-8 h-8 bg-blue-900/40 rounded-full"></div>
                    <div class="absolute top-1/2 -right-4 w-8 h-8 bg-blue-900/40 rounded-full"></div>

                    <div class="text-center border-b-2 border-dashed border-gray-100 pb-6 mb-6">
                        <p class="text-xs font-black text-blue-600 uppercase tracking-widest mb-1">  مركز الامل  </p>
                        <h3 class="text-2xl font-black text-gray-900">تأكيد الموعد</h3>
                    </div>

                    <div class="bg-gray-50 rounded-3xl p-6 mb-6 text-center">
                        <span class="text-[10px] text-gray-400 font-bold uppercase block mb-1">رقم الدور</span>
                        <span class="text-6xl font-black text-blue-600">#{{ $lastBookedAppointment->queue_number }}</span>
                    </div>

                    <div class="space-y-4 px-2">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-xs font-bold uppercase">المريض</span>
                            <span class="text-gray-900 font-black text-sm">{{ $lastBookedAppointment->patient_name }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-xs font-bold uppercase">التوقيت</span>
                            <span class="text-gray-900 font-black text-sm" dir="ltr">
                                {{ \Carbon\Carbon::parse($lastBookedAppointment->appointment_time)->format('Y-m-d | H:i') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 flex gap-2">
                    <button onclick="window.print()" class="flex-1 py-3 bg-white border-2 border-blue-600 text-blue-600 rounded-2xl font-bold hover:bg-blue-50 transition-all">طباعة</button>
                    <button wire:click="closeTicket" class="flex-1 py-3 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-100 transition-all">إغلاق</button>
                </div>
            </div>
        </div>
    @endif
</div>