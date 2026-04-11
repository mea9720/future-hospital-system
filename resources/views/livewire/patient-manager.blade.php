<div class="p-6 bg-white rounded-3xl shadow-sm border border-gray-100" dir="rtl">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-black text-gray-800">سجل المرضى</h2>
            <p class="text-sm text-gray-500 mt-1">ابحث عن المريض بالاسم أو رقم الهاتف</p>
        </div>
        
        {{-- حقل البحث الفوري --}}
        <div class="relative w-1/3">
            <input 
                wire:model.live.debounce.300ms="search" 
                type="text" 
                placeholder="ابحث هنا..." 
                class="w-full pr-12 pl-4 py-3 rounded-2xl border-gray-100 bg-gray-50 focus:ring-4 focus:ring-blue-50 transition-all border-none"
            >
            <div class="absolute right-4 top-3.5 text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- جدول البيانات --}}
    <div class="overflow-x-auto">
        <table class="w-full text-right">
            <thead>
                <tr class="text-gray-400 text-xs font-bold uppercase tracking-wider border-b border-gray-50">
                    <th class="px-6 py-4">اسم المريض</th>
                    <th class="px-6 py-4 text-center">رقم الهاتف</th>
                    <th class="px-6 py-4 text-center">تاريخ الانضمام</th>
                    <th class="px-6 py-4 text-left">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($patients as $patient)
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-700 group-hover:text-blue-600 transition-colors">{{ $patient->name }}</div>
                        </td>
                        <td class="px-6 py-4 text-center text-gray-500 font-mono" dir="ltr">
                            {{ $patient->phone }}
                        </td>
                        <td class="px-6 py-4 text-center text-gray-400 text-sm">
                            {{ $patient->created_at->format('Y-m-d') }}
                        </td>
                        <td class="px-6 py-4 text-left">
                            @if(auth()->user()->role === 'doctor')
                                <button wire:click="viewPatientFile({{ $patient->id }})" class="text-blue-500 hover:text-blue-700 font-bold text-sm">عرض الملف</button>
                            @else
                                <span class="text-gray-300 text-xs italic">عرض للقراءة فقط</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                            لا يوجد مرضى مطابقين لهذا البحث.
                        </td>
                    </tr>
                @endforelse {{-- تم تصحيح الوسم هنا --}}
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $patients->links() }}
    </div>

    {{-- النافذة المنبثقة لسجل المريض --}}
    @if($showPatientModal && $selectedPatient)
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl w-full max-w-4xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50 flex-shrink-0">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">السجل الطبي: {{ $selectedPatient->name }}</h2>
                        <p class="text-sm text-gray-500 mt-1">هاتف: {{ $selectedPatient->phone }}</p>
                    </div>
                    <button wire:click="closePatientModal" class="text-gray-400 hover:text-red-500 hover:bg-gray-100 p-2 rounded-full transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                
                <div class="p-6 overflow-y-auto w-full flex-1 bg-slate-50 border-t border-gray-100">
                    <h3 class="text-lg font-bold text-gray-700 mb-4">الزيارات السابقة والملاحظات الطبية</h3>
                    
                    @if($selectedPatient->appointments && $selectedPatient->appointments->count() > 0)
                        <div class="space-y-4">
                            @foreach($selectedPatient->appointments as $appointment)
                                <div class="bg-white border text-right border-gray-200 rounded-2xl p-5 shadow-sm">
                                    <div class="flex justify-between items-center mb-3 pb-3 border-b border-gray-100">
                                        <div class="flex items-center gap-2">
                                            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center font-bold">
                                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('d') }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($appointment->appointment_time)->translatedFormat('l, F Y - H:i') }}</div>
                                                <div class="text-xs text-blue-600 font-medium">بإشراف د. {{ optional($appointment->doctor)->name ?? 'غير معروف' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="pt-2">
                                        <div class="text-sm font-bold text-gray-500 mb-1">الملاحظات والتشخيص:</div>
                                        @if($appointment->medical_notes)
                                            <p class="text-gray-700 whitespace-pre-wrap leading-relaxed">{{ $appointment->medical_notes }}</p>
                                        @else
                                            <p class="text-gray-400 italic">لم يتم كتابة أي ملاحظات طبية لهذه الزيارة.</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-10 bg-white rounded-2xl border border-dashed border-gray-300">
                            <div class="text-gray-400 mb-2">لا يوجد سجلات زيارات سابقة مكتملة أو ملاحظات طبية لهذا المريض.</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>