
<div class="p-6 max-w-7xl mx-auto" dir="rtl">
    <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6">
        <div>
            <div class="flex items-center gap-4">
                <h1 class="text-4xl font-black text-slate-900 tracking-tight tracking-tighter">إدارة المشفى المركزية</h1>
                @php
                    $hospital = auth()->user()->hospital;
                @endphp
                @if($hospital && $hospital->subscription_end_date)
                    <span class="px-3 py-1 text-sm font-bold rounded-2xl border flex items-center gap-2 {{ $hospital->subscription_end_date->isPast() ? 'bg-red-50 text-red-600 border-red-200' : 'bg-emerald-50 text-emerald-600 border-emerald-200' }}">
                        الترخيص: {{ $hospital->subscription_end_date->isPast() ? 'منتهي' : 'صالح حتى' }} ({{ $hospital->subscription_end_date->format('Y-m-d') }})
                    </span>
                @endif
            </div>
            <p class="text-slate-500 mt-2 font-medium flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                نظرة شاملة على أداء العيادات لليوم: {{ now()->translatedFormat('l, j F Y') }}
            </p>
        </div>
        
        <div class="flex gap-3">
            <button wire:click="downloadDailyReport" class="flex items-center gap-2 bg-white border-2 border-indigo-100 text-indigo-600 px-6 py-3 rounded-2xl font-black hover:bg-indigo-50 transition-all shadow-sm">
                <span>تصدير تقرير اليوم (CSV)</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </button>
        </div>
    </div>

    {{-- Premium Statistics Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-12">
        {{-- Card: Monthly Growth --}}
        <div class="group relative bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-[0_20px_50px_rgba(0,0,0,0.02)] hover:shadow-[0_30px_60px_rgba(79,70,229,0.1)] transition-all duration-500 overflow-hidden">
            <div class="absolute -right-12 -top-12 w-40 h-40 bg-indigo-50 rounded-full opacity-40 group-hover:scale-125 transition-transform duration-700"></div>
            <div class="relative z-10">
                <div class="flex justify-between items-start mb-6">
                    <div class="p-3 bg-indigo-600 shadow-lg shadow-indigo-200 rounded-2xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                    <span class="px-2.5 py-1 bg-indigo-50 text-indigo-600 text-[10px] font-black rounded-lg border border-indigo-100">+{{ $growth }}% نمو</span>
                </div>
                <h3 class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1 italic">جدد هذا الشهر</h3>
                <div class="flex items-baseline gap-1">
                    <span class="text-4xl font-black text-slate-900 tabular-nums">{{ $patientsThisMonth }}</span>
                    <span class="text-slate-400 text-sm font-bold">مريض</span>
                </div>
            </div>
        </div>

        {{-- Card: Doctors --}}
        <div class="group relative bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-[0_20px_50px_rgba(0,0,0,0.02)] hover:shadow-[0_30px_60px_rgba(59,130,246,0.1)] transition-all duration-500 overflow-hidden">
            <div class="absolute -right-12 -top-12 w-40 h-40 bg-blue-50 rounded-full opacity-40 group-hover:scale-125 transition-transform duration-700"></div>
            <div class="relative z-10">
                <div class="flex justify-between items-start mb-6">
                    <div class="p-3 bg-blue-500 shadow-lg shadow-blue-200 rounded-2xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                </div>
                <h3 class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1 italic">إجمالي الأطباء</h3>
                <div class="flex items-baseline gap-1">
                    <span class="text-4xl font-black text-slate-900 tabular-nums">{{ $totalDoctors }}</span>
                    <span class="text-slate-400 text-sm font-bold">دكتور</span>
                </div>
            </div>
        </div>

        {{-- Card: Nurses --}}
        <div class="group relative bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-[0_20px_50px_rgba(0,0,0,0.02)] hover:shadow-[0_30px_60px_rgba(16,185,129,0.1)] transition-all duration-500 overflow-hidden">
            <div class="absolute -right-12 -top-12 w-40 h-40 bg-emerald-50 rounded-full opacity-40 group-hover:scale-125 transition-transform duration-700"></div>
            <div class="relative z-10">
                <div class="flex justify-between items-start mb-6">
                    <div class="p-3 bg-emerald-500 shadow-lg shadow-emerald-200 rounded-2xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                </div>
                <h3 class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1 italic">تمريض المشفى</h3>
                <div class="flex items-baseline gap-1">
                    <span class="text-4xl font-black text-slate-900 tabular-nums">{{ $totalNurses }}</span>
                    <span class="text-slate-400 text-sm font-bold">كادر</span>
                </div>
            </div>
        </div>

        {{-- Card: Completed Cases --}}
        <div class="group relative bg-gradient-to-br from-emerald-600 to-teal-700 p-7 rounded-[2.5rem] shadow-[0_20px_50px_rgba(16,185,129,0.2)] hover:scale-[1.03] transition-all duration-500 overflow-hidden text-white border-2 border-emerald-400/20">
            <div class="absolute -left-10 -bottom-10 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform"></div>
            <div class="relative z-10">
                <div class="flex justify-between items-start mb-6">
                    <div class="p-3 bg-white/20 backdrop-blur-md rounded-2xl text-white shadow-inner">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="px-2 py-0.5 bg-emerald-400/30 text-[8px] font-black rounded-full border border-emerald-300/30">موثق ✅</span>
                </div>
                <h3 class="text-emerald-100 text-xs font-bold uppercase tracking-widest mb-1 opacity-80 italic">إجمالي الحالات المنجزة</h3>
                <div class="text-4xl font-black tabular-nums">{{ $totalCompletedOverall }}</div>
                <p class="text-[9px] text-emerald-200 mt-2 font-medium">تم فحصهم بنجاح منذ التأسيس</p>
            </div>
        </div>

        {{-- Card: Overall Patients --}}
        <div class="group relative bg-slate-900 p-7 rounded-[2.5rem] shadow-2xl shadow-slate-200 hover:shadow-slate-300 transition-all duration-500 overflow-hidden text-white">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-500/10 rounded-full blur-2xl group-hover:scale-150 transition-transform"></div>
            <div class="relative z-10">
                <div class="flex justify-between items-start mb-6">
                    <div class="p-3 bg-slate-800 rounded-2xl text-amber-400 shadow-inner">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                </div>
                <h3 class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-1 italic">مرضى السيستم</h3>
                <div class="flex items-baseline gap-1">
                    <span class="text-4xl font-black text-amber-400 tabular-nums">{{ $totalPatientsOverall }}</span>
                    <span class="text-slate-500 text-sm font-bold">سجل</span>
                </div>
                <div class="mt-2 w-full bg-slate-800 h-1 rounded-full overflow-hidden">
                    <div class="bg-amber-400 h-full w-[80%] rounded-full opacity-40"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- أزرار الوصول السريع --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
        <a href="{{ route('admin.staff') }}" class="group relative overflow-hidden bg-indigo-600 p-8 rounded-[2.5rem] text-white shadow-xl shadow-indigo-100 hover:shadow-2xl transition-all duration-300">
            <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>
            <div class="relative z-10 flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-black mb-2 flex items-center gap-3">
                        <span class="p-3 bg-white/20 rounded-2xl text-2xl">🧑‍⚕️</span>
                        إدارة موظفي المشفى
                    </h3>
                    <p class="text-indigo-100 text-sm font-medium leading-relaxed max-w-sm">تحكم شامل في الأطباء والتمريض: إضافة حكيم، تعديل صلاحيات، أو توزيع الكوادر.</p>
                </div>
                <div class="text-4xl translate-x-4 opacity-50 group-hover:translate-x-0 group-hover:opacity-100 transition-all">←</div>
            </div>
        </a>

        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm flex items-center justify-between group">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center text-2xl font-bold group-hover:rotate-12 transition-transform">📊</div>
                <div>
                    <h3 class="text-xl font-black text-slate-900">تقارير المشفى الذكية</h3>
                    <p class="text-slate-400 text-xs mt-1">اضغط على زر التصدير في الأعلى لتحميل البيانات</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- أداء العيادة --}}
        <div class="lg:col-span-2 bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden shadow-sm">
            <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                <h3 class="font-black text-slate-900 text-xl">تحليل أداء العيادات المباشر</h3>
                <a href="{{ route('admin.staff') }}" class="text-xs text-indigo-600 font-black hover:underline">إدارة الطاقم ←</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-right">
                    <thead>
                        <tr class="bg-white text-slate-400 text-[10px] uppercase font-black tracking-widest border-b border-slate-50">
                            <th class="px-8 py-5">الطبيب / التخصص</th>
                            <th class="px-8 py-5 text-center">حجز اليوم</th>
                            <th class="px-8 py-5 text-center">تم الكشف</th>
                            <th class="px-8 py-5 text-center">في الانتظار</th>
                            <th class="px-8 py-5">نسبة الإنجاز</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($clinicsPerformance as $clinic)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold">🩺</div>
                                        <div>
                                            <div class="font-black text-slate-700 group-hover:text-indigo-600 transition-colors">د. {{ $clinic->name }}</div>
                                            <div class="text-[10px] text-slate-400 font-bold uppercase italic">{{ $clinic->specialization ?? 'عام' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-center font-black text-slate-900">{{ $clinic->total_today }}</td>
                                <td class="px-8 py-5 text-center font-bold text-emerald-600">{{ $clinic->completed_today }}</td>
                                <td class="px-8 py-5 text-center font-bold text-amber-500">{{ $clinic->waiting_today }}</td>
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-2">
                                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden min-w-[80px]">
                                            @php $percent = $clinic->total_today > 0 ? ($clinic->completed_today / $clinic->total_today) * 100 : 0; @endphp
                                            <div class="bg-indigo-600 h-full rounded-full transition-all duration-1000 shadow-[0_0_8px_rgba(79,70,229,0.4)]" style="width: {{ $percent }}%"></div>
                                        </div>
                                        <span class="text-[10px] font-black text-slate-400">{{ round($percent) }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- التحليل الجانبي المنفصل --}}
        <div class="space-y-6">
            {{-- كرت ساعات الذروة اليوم --}}
            <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-xl shadow-slate-200 relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-full h-1 bg-blue-500"></div>
                <h3 class="text-lg font-black mb-6 flex items-center gap-3">
                    <span class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center text-blue-400 text-lg">🕒</span>
                    ذروة ساعات اليوم
                </h3>
                <div class="space-y-4">
                    @forelse($hourlyStats as $stat)
                        <div class="group/item">
                            <div class="flex justify-between items-end mb-1.5 px-1">
                                <span class="text-slate-400 text-[10px] font-black group-hover/item:text-blue-400 transition-colors uppercase">الساعة {{ $stat->hour }}:00</span>
                                <span class="font-black text-white text-[11px]">{{ $stat->count }} حجزاً</span>
                            </div>
                            <div class="h-1 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500 rounded-full shadow-[0_0_8px_rgba(59,130,246,0.5)] transition-all duration-1000" style="width: {{ ($stat->count / (max($hourlyStats->pluck('count')->toArray()) ?: 1)) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-600 text-center py-4 italic text-[10px]">لا توجد بيانات كافية اليوم</p>
                    @endforelse
                </div>
            </div>

            {{-- كرت ذروة أيام الشهر --}}
            <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-xl shadow-slate-200 relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-full h-1 bg-amber-500"></div>
                <h3 class="text-lg font-black mb-6 flex items-center gap-3">
                    <span class="w-8 h-8 bg-amber-500/20 rounded-lg flex items-center justify-center text-amber-400 text-lg">📅</span>
                    أكثر أيام الشهر ازدحاماً
                </h3>
                <div class="space-y-4">
                    @forelse($monthlyPeakDays as $stat)
                        <div class="group/item">
                            <div class="flex justify-between items-end mb-1.5 px-1">
                                <span class="text-slate-400 text-[10px] font-black group-hover/item:text-amber-400 transition-colors uppercase italic">يوم {{ $stat->day }} بالشهر</span>
                                <span class="font-black text-white text-[11px]">{{ $stat->count }} مريضاً</span>
                            </div>
                            <div class="h-1 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-amber-500 rounded-full shadow-[0_0_8px_rgba(245,158,11,0.5)] transition-all duration-1000" style="width: {{ ($stat->count / (max($monthlyPeakDays->pluck('count')->toArray()) ?: 1)) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-600 text-center py-4 italic text-[10px]">بانتظار اكتمال بيانات الشهر</p>
                    @endforelse
                </div>
            </div>

            {{-- كرت أداء شهور السنة --}}
            <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-xl shadow-slate-200 relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-full h-1 bg-emerald-500"></div>
                <h3 class="text-lg font-black mb-6 flex items-center gap-3">
                    <span class="w-8 h-8 bg-emerald-500/20 rounded-lg flex items-center justify-center text-emerald-400 text-lg">📊</span>
                    الأداء السنوي العام
                </h3>
                <div class="space-y-4">
                    @forelse($yearlyPeakMonths as $stat)
                        <div class="group/item">
                            <div class="flex justify-between items-end mb-1.5 px-1">
                                <span class="text-slate-400 text-[10px] font-black group-hover/item:text-emerald-400 transition-colors uppercase italic">{{ \Carbon\Carbon::create(null, $stat->month)->translatedFormat('F') }}</span>
                                <span class="font-black text-white text-[11px]">{{ $stat->count }} حجزاً</span>
                            </div>
                            <div class="h-1 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full shadow-[0_0_8px_rgba(16,185,129,0.5)] transition-all duration-1000" style="width: {{ ($stat->count / (max($yearlyPeakMonths->pluck('count')->toArray()) ?: 1)) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-600 text-center py-4 italic text-[10px]">سيتم عرض تحليل السنة تدريجياً</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-indigo-50 rounded-[2.5rem] p-8 border border-indigo-100 group">
                <h4 class="font-black text-slate-900 text-lg mb-2">الدقة والشفافية</h4>
                <p class="text-slate-500 text-xs leading-relaxed mb-6">يتم توليد هذه التقارير بناءً على العمليات الحقيقية المؤكدة من قبل الأطباء. يمكنك تحميل النسخ الورقية في أي وقت.</p>
                <div class="flex gap-2">
                    <button wire:click="downloadDailyReport" class="flex-1 bg-white border border-indigo-200 text-indigo-600 py-4 rounded-2xl font-black text-xs shadow-md transition-all active:scale-95 flex items-center justify-center gap-2">
                         تقرير اليوم 📥
                    </button>
                    <button wire:click="downloadMonthlyReport" class="flex-1 bg-indigo-600 text-white py-4 rounded-2xl font-black text-xs shadow-md transition-all active:scale-95 flex items-center justify-center gap-2">
                         تقرير الشهر 📊
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
