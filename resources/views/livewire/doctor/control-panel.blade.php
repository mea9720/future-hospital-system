<div class="p-6 max-w-7xl mx-auto" dir="rtl">
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <div class="flex flex-col md:flex-row md:items-center gap-3">
                <h1 class="text-2xl font-bold text-gray-800">لوحة تحكم العيادة</h1>
                @php
                    $hospital = auth()->user()->hospital;
                @endphp
                @if($hospital && $hospital->subscription_end_date)
                    <span class="inline-flex max-w-max px-3 py-1 text-xs font-bold rounded-2xl border {{ $hospital->subscription_end_date->isPast() ? 'bg-red-50 text-red-600 border-red-200' : 'bg-emerald-50 text-emerald-600 border-emerald-200' }}">
                        ترخيص المنشأة: {{ $hospital->subscription_end_date->isPast() ? 'منتهي' : 'صالح حتى' }} ({{ $hospital->subscription_end_date->format('Y-m-d') }})
                    </span>
                @endif
            </div>
            <p class="text-gray-500 mt-1">{{ now()->translatedFormat('l، j F Y') }}</p>
        </div>
        
        <div class="flex flex-wrap gap-3 items-center w-full md:w-auto">
            {{-- زر عرض شاشة النداء --}}
            <a href="{{ route('public.screen', auth()->id()) }}" target="_blank" class="flex-1 md:flex-none flex items-center justify-center gap-2 bg-slate-900 text-white px-6 py-4 rounded-2xl font-black text-xs hover:bg-slate-800 transition-all shadow-xl shadow-slate-200">
                <span>عرض شاشة النداء العامة</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            </a>

            <div class="bg-blue-50 p-4 rounded-2xl border border-blue-100 text-center min-w-[100px] flex-1">
                <span class="block text-blue-600 font-bold text-xl">{{ $stats['total_booked'] }}</span>
                <span class="text-[10px] text-blue-400 font-black uppercase">إجمالي الحجوزات</span>
            </div>

            <div class="bg-green-50 p-4 rounded-2xl border border-green-100 text-center min-w-[100px] flex-1">
                <span class="block text-green-600 font-bold text-xl">{{ $stats['completed'] }}</span>
                <span class="text-[10px] text-green-400 font-black uppercase tracking-tighter">تم فحصهم</span>
            </div>

            <div class="bg-red-50 p-4 rounded-2xl border border-red-100 text-center min-w-[100px] flex-1 ring-2 ring-red-100">
                <span class="block text-red-600 font-bold text-xl">{{ $stats['remaining'] }}</span>
                <span class="text-[10px] text-red-400 font-black uppercase tracking-tighter">المتبقي حالياً</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-1">
            <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-3xl p-6 text-white shadow-xl shadow-blue-200 sticky top-6">
                <h3 class="text-blue-100 text-sm font-medium mb-6 flex items-center gap-2">
                    <span class="w-2 h-2 bg-red-400 rounded-full animate-pulse"></span>
                    قيد الفحص الآن
                </h3>
                
                @if($currentPatient)
                    <div class="space-y-4">
                        <div class="text-2xl font-bold">{{ $currentPatient->patient_name }} {{ $currentPatient->patient_surname }}</div>
                        <div class="flex flex-col gap-1">
                            <span class="text-blue-200 text-sm italic font-mono">وقت الموعد الرسمي: {{ \Carbon\Carbon::parse($currentPatient->appointment_time)->format('H:i') }}</span>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="text-blue-100 text-xs bg-blue-500/30 w-fit px-2 py-0.5 rounded">رقم المعرف الأساسي: #{{ $currentPatient->id }}</span>
                                <span class="text-white text-xs bg-emerald-500 px-3 py-0.5 rounded-full font-black animate-pulse shadow-lg">رقم الدور اليومي: {{ $currentPatient->queue_number }}</span>
                            </div>
                        </div>
                        
                        <div class="pt-4">
                            <label class="block text-sm font-bold text-blue-100 mb-2">الملاحظات الطبية (اختياري)</label>
                            <textarea wire:model="medical_notes" rows="4" class="w-full bg-blue-800/50 border border-blue-400/30 rounded-xl p-3 text-white placeholder-blue-300/50 focus:ring-2 focus:ring-blue-300 outline-none transition-all" placeholder="اكتب التشخيص أو الوصفة الطبية أو أي ملاحظات هنا..."></textarea>
                            <p class="text-[10px] mt-1 text-blue-200 opacity-80">ستحفظ هذه الملاحظة في السجل الخاص بالمريض للرجوع إليها لاحقاً.</p>
                        </div>

                        <div class="pt-4 border-t border-blue-500/30">
                            <button wire:click="finishExamination({{ $currentPatient->id }})" 
                                class="w-full bg-white text-blue-700 py-3 rounded-xl font-bold hover:bg-blue-50 transition shadow-lg flex justify-center items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                إنهاء الكشف وحفظ السجل
                            </button>
                        </div>
                    </div>
                @else
                    <div class="py-12 text-center text-blue-200 italic text-sm border-2 border-dashed border-blue-400/30 rounded-2xl">
                        لا يوجد مريض قيد الفحص
                        <p class="text-[10px] mt-2 opacity-70">قم باستدعاء مريض من القائمة لبدء العمل</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-700 flex items-center gap-2">
                    قائمة الانتظار القادمة
                    <span class="bg-gray-200 text-gray-600 text-[10px] px-2 py-0.5 rounded-full">{{ count($waitingList) }} مريض</span>
                </h3>
            </div>
            
            <div class="divide-y divide-gray-50 max-h-[600px] overflow-y-auto custom-scrollbar text-right">
    @forelse($waitingList as $patient)
        {{-- إضافة wire:key هنا هو السر الذي سيجعل الزر يعمل --}}
        @php
            $isLate = \Carbon\Carbon::parse($patient->appointment_time)->isPast();
        @endphp
        <div wire:key="patient-{{ $patient->id }}" class="p-6 flex flex-col sm:flex-row items-center justify-between hover:bg-blue-50/30 transition gap-4 {{ $isLate ? 'bg-red-50/50' : '' }}">
            <div class="flex items-center gap-4 w-full sm:w-auto">
                <div class="w-14 h-14 rounded-2xl flex flex-col items-center justify-center font-bold shadow-inner {{ $isLate ? 'bg-red-100 text-red-600 border border-red-200' : 'bg-gray-100 text-gray-500' }}">
                    <span class="text-xs">{{ \Carbon\Carbon::parse($patient->appointment_time)->format('H:i') }}</span>
                    @if($isLate)
                        <span class="text-[8px] font-black uppercase">متأخر</span>
                    @endif
                </div>
                <div class="text-right">
                    <div class="font-bold text-gray-800 text-lg leading-tight flex items-center gap-2">
                        {{ $patient->patient_name }}
                        <span class="bg-blue-600 text-white text-[10px] px-2 py-0.5 rounded-full font-black">دور: {{ $patient->queue_number }}</span>
                        @if($isLate)
                            <span class="bg-red-600 text-white text-[9px] px-2 py-0.5 rounded-full font-black animate-pulse">تجاوز الوقت</span>
                        @endif
                    </div>
                    <div class="text-xs text-gray-400 mt-1">هاتف: {{ $patient->patient_phone }}</div>
                </div>
            </div>
            
            <div class="w-full sm:w-auto">
                {{-- استدعاء الدالة مع تمرير الـ ID --}}
                <button wire:click="startExamination({{ $patient->id }})" 
                    class="w-full sm:w-auto bg-blue-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 shadow-md transition-all active:scale-95">
                    استدعاء المريض
                </button>
            </div>
        </div>
    @empty
        <div class="p-20 text-center">
            <div class="text-4xl mb-4 opacity-20 text-gray-400 font-bold">✓</div>
            <div class="text-gray-400 italic">انتهت قائمة الانتظار، لا يوجد مرضى متبقون.</div>
        </div>
    @endforelse
</div>
        </div>
    </div>
</div>