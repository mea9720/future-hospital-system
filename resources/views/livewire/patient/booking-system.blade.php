<div class="px-4 font-sans" dir="rtl">
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('حجز موعد جديد') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-5xl mx-auto">
        <div class="text-center mb-12">
            @if($isDentalClinic)
                <div class="inline-block p-4 bg-emerald-50 rounded-3xl mb-4">
                    <span class="text-4xl">🦷</span>
                </div>
                <h1 class="text-4xl font-black text-gray-900 tracking-tight mb-2">أهلاً بك في عيادة الأسنان التخصصية</h1>
                <p class="text-gray-500 max-w-md mx-auto italic">يمكنك حجز موعد جلسة علاجك القادمة الآن بكل سهولة.</p>
            @else
                <h1 class="text-3xl font-black text-gray-900 tracking-tight mb-2">اهلا بك في قسم الحجوزات </h1>
                <p class="text-gray-500 max-w-md mx-auto italic">يرجى اتباع الخطوات البسيطة التالية لحجز موعدك مع الطبيب المختص.</p>
            @endif
        </div>

    {{-- إشعار طافٍ للنجاح (Floating Toast) --}}
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
            class="fixed top-10 left-1/2 -translate-x-1/2 z-[100] w-full max-w-md px-4 animate-in fade-in slide-in-from-top-10 duration-700">
            <div class="bg-emerald-600 text-white p-6 rounded-[2rem] shadow-2xl shadow-emerald-200 border border-emerald-500/30 flex items-center gap-5 relative overflow-hidden group">
                {{-- خلفية متحركة جمالية --}}
                <div class="absolute -right-4 -top-4 w-16 h-16 bg-white/10 rounded-full group-hover:scale-150 transition-transform duration-1000"></div>
                
                {{-- أيقونة الجرس المتحرك --}}
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center text-3xl animate-bounce">
                    🔔
                </div>
                
                <div class="flex-1">
                    <h4 class="font-black text-lg leading-tight mb-1">تم تسجيل طلبك!</h4>
                    <p class="text-emerald-50 text-xs font-bold italic leading-relaxed">
                        {{ session('success') }}
                    </p>
                </div>

                <button @click="show = false" class="text-white/60 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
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
                @if(!$isDentalClinic)
                    <span class="{{ $step >= 1 ? 'text-blue-600 font-bold' : '' }}">القسم</span> /
                @endif
                <span class="{{ $step >= 2 ? 'text-blue-600 font-bold' : '' }}"> الطبيب المختص </span> /
                <span class="{{ $step == 3 ? 'text-blue-600 font-bold' : '' }}"> خانة الموعد </span>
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
            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                {{ $isDentalClinic ? 'اختر طبيب الأسنان' : 'أطباء قسم ' . $selectedSpecialization }}
            </h2>
            <p class="text-gray-500">اختر الطبيب المناسب لاستعراض مواعيده المتاحة</p>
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

    {{-- الخطوة 3: اختيار الموعد (نظام ذكي للمخطط الزمني) --}}
    @if($step === 3)
    <div class="space-y-10 animate-in fade-in slide-in-from-bottom-6 duration-1000">
        {{-- الترويسة الجديدة والمنسقة --}}
        <div class="text-center space-y-4">
            <h3 class="text-3xl font-black text-slate-900 leading-tight">متى تود زيارتنا؟</h3>
            <p class="text-slate-400 font-bold italic text-sm">اختر يوماً من القائمة السريعة أو حدد تاريخاً مخصصاً لظهور المواعيد المفتوحة.</p>
        </div>

        {{-- شريط الأيام السريع - تصميم بريميوم --}}
        <div class="bg-white p-6 rounded-[2.5rem] shadow-xl shadow-blue-50/50 border border-blue-50 overflow-x-auto custom-scrollbar">
            <div class="flex items-center gap-4 min-w-max px-2 h-24">
                @foreach($this->days as $day)
                    <button 
                        wire:click="$set('selectedDate', '{{ $day['full'] }}')"
                        class="flex flex-col items-center justify-center min-w-[80px] h-20 rounded-2xl transition-all duration-300 gap-1
                        {{ $selectedDate == $day['full'] 
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-200 scale-105' 
                            : 'bg-slate-50 text-slate-400 hover:bg-blue-50 hover:text-blue-600' 
                        }}">
                        <span class="text-[10px] font-black uppercase">{{ $day['day'] }}</span>
                        <span class="text-xl font-black">{{ $day['num'] }}</span>
                        <span class="text-[9px] font-bold">{{ $day['month'] }}</span>
                    </button>
                @endforeach

                <div class="w-px h-12 bg-slate-100 mx-2"></div>

                {{-- خانة التاريخ المخصص --}}
                <div class="relative group">
                    <input type="date" wire:model.live="selectedDate" min="{{ date('Y-m-d') }}" 
                        class="w-40 bg-slate-50 border-transparent rounded-2xl py-4 pr-10 pl-4 font-black text-xs text-slate-600 focus:ring-4 focus:ring-blue-100 focus:bg-white transition-all outline-none cursor-pointer">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300">📅</span>
                </div>
            </div>
        </div>

        @if($selectedDate)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @forelse($availableSlots as $slot)
                    <div class="relative group">
                        <button 
                            wire:click="selectAppointment('{{ $slot['id'] }}')"
                            class="w-full p-6 rounded-[2.5rem] border-2 transition-all duration-300 text-right flex flex-col gap-3 relative overflow-hidden
                            {{ $selectedAppointmentId == $slot['id']
                                ? 'bg-blue-600 border-blue-600 shadow-2xl shadow-blue-200 scale-95' 
                                : 'bg-white border-blue-50 hover:border-blue-600 hover:shadow-xl hover:shadow-blue-100 cursor-pointer group-hover:-translate-y-2' 
                            }}">
                            
                            <div class="flex justify-between items-center w-full">
                                <span class="text-2xl font-black tracking-tighter {{ $selectedAppointmentId == $slot['id'] ? 'text-white' : 'text-slate-900' }}">
                                    {{ $slot['time'] }}
                                </span>
                                <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-xl text-[9px] font-black uppercase tracking-widest border border-emerald-100">مفتوح عام ✅</span>
                            </div>

                            <div class="h-1.5 w-16 rounded-full {{ $selectedAppointmentId == $slot['id'] ? 'bg-white/40' : 'bg-blue-600' }} mt-2"></div>
                            
                            <p class="text-[10px] font-bold leading-relaxed {{ $selectedAppointmentId == $slot['id'] ? 'text-blue-50' : 'text-slate-400' }}">
                                مدة الجلسة: {{ $slot['duration'] }} دقيقة
                            </p>
                            
                            @if($selectedAppointmentId == $slot['id'])
                                <div class="absolute top-2 left-2 animate-bounce">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                </div>
                            @endif
                        </button>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center bg-white rounded-[3rem] border-2 border-dashed border-blue-100">
                        <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl shadow-inner italic">📅</div>
                        <h4 class="text-2xl font-black text-slate-900 mb-2">لا توجد مواعيد عامة متاحة اليوم</h4>
                        <p class="text-slate-500 font-bold mb-8">لم يقم الطبيب بفتح خانات حجز عامة لهذا التاريخ بعد.</p>
                        <button wire:click="notifyWhenAvailable" class="px-8 py-4 bg-blue-600 text-white font-black rounded-2xl shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all">أبلغني عند توفر موعد</button>
                    </div>
                @endforelse
            </div>
        @endif

        <div class="flex justify-center pt-10">
            <button wire:click="goBack" class="px-10 py-4 bg-slate-900 text-white font-black rounded-[2rem] hover:bg-blue-600 transition-all shadow-xl shadow-slate-200 flex items-center gap-3 group">
                <svg class="w-5 h-5 group-hover:translate-x-[5px] transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                <span>العودة لاختيار طبيب آخر</span>
            </button>
        </div>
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