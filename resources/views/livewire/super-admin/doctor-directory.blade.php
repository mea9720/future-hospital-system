<div class="p-8 bg-slate-50 min-h-screen" dir="rtl">
    <div class="max-w-7xl mx-auto">
        {{-- Header & Filters --}}
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-12 gap-8 bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm">
            <div class="pr-4 border-r-4 border-blue-600">
                <h1 class="text-3xl font-black text-slate-900 leading-none">دليل الأطباء المنظم</h1>
                <p class="text-slate-400 font-bold mt-2 text-sm">إدارة الكوادر الطبية حسب المنشأة</p>
            </div>
            
            <div class="flex flex-col md:flex-row gap-4 w-full lg:w-auto">
                {{-- Hospital Filter --}}
                <div class="relative group">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 text-blue-600 z-10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <select wire:model.live="hospitalFilter" class="w-full md:w-64 bg-slate-50 border-2 border-transparent focus:border-blue-100 focus:bg-white rounded-2xl py-4 pr-12 pl-10 font-black text-slate-700 shadow-sm transition-all outline-none appearance-none cursor-pointer">
                        <option value="">جميع المشافي</option>
                        @foreach($hospitals as $hosp)
                            <option value="{{ $hosp->id }}">{{ $hosp->name }}</option>
                        @endforeach
                    </select>
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>

                {{-- Search Input --}}
                <div class="relative md:w-80 group">
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" wire:model.live="search" placeholder="ابحث عن اسم الطبيب..." class="w-full bg-slate-50 border-2 border-transparent focus:border-blue-100 focus:bg-white rounded-2xl py-4 pr-12 pl-6 font-black text-slate-700 shadow-sm transition-all outline-none">
                </div>
            </div>
        </div>

        @if (session()->has('success'))
            <div class="mb-8 p-4 bg-emerald-100 text-emerald-700 rounded-2xl border border-emerald-200 flex items-center gap-3 shadow-sm">
                <span class="text-xl">✅</span>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Grouped Content --}}
        <div class="space-y-16">
            @forelse($doctorsGrouped as $hospitalId => $staff)
                @php $hospital = $hospitals->firstWhere('id', $hospitalId); @endphp
                
                <div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
                    {{-- Hospital Heading --}}
                    <div class="flex items-center gap-4 mb-8">
                        <div class="h-10 w-2 bg-blue-600 rounded-full"></div>
                        <h2 class="text-2xl font-black text-slate-800">{{ $hospital->name ?? 'أطباء غير محددين للمشفى' }}</h2>
                        <span class="bg-blue-50 text-blue-600 px-4 py-1.5 rounded-full text-xs font-black">{{ $staff->count() }} طبيب</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($staff as $doctor)
                            <div class="bg-white rounded-[2.5rem] p-6 border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col group relative overflow-hidden">
                                <div class="absolute -right-8 -top-8 w-32 h-32 bg-slate-50 rounded-full group-hover:scale-150 transition-transform duration-700"></div>

                                <div class="relative z-10">
                                    <div class="flex justify-between items-start mb-6">
                                        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner border border-white">
                                            👨‍⚕️
                                        </div>
                                        <button wire:click="toggleStatus({{ $doctor->id }})" class="px-3 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest border {{ ($doctor->is_active ?? true) ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-red-50 text-red-600 border-red-100' }}">
                                            {{ ($doctor->is_active ?? true) ? 'نشط' : 'معلق' }}
                                        </button>
                                    </div>

                                    <h3 class="text-xl font-black text-slate-900 mb-1">د. {{ $doctor->name }}</h3>
                                    <p class="text-blue-600 font-bold text-[10px] uppercase tracking-widest mb-4">{{ $doctor->specialization ?? 'تخصص عام' }}</p>

                                    <div class="flex items-center gap-4 py-3 border-t border-slate-50 mb-6">
                                        <div class="text-right">
                                            <div class="text-xs font-black text-slate-700">⭐ {{ number_format($doctor->rating, 1) }}</div>
                                            <div class="text-[8px] text-slate-400 font-bold uppercase">التقييم</div>
                                        </div>
                                        <div class="h-6 w-px bg-slate-100"></div>
                                        <div class="text-right">
                                            <div class="text-xs font-black text-slate-700">📅 {{ $doctor->experience_years ?? '--' }}</div>
                                            <div class="text-[8px] text-slate-400 font-bold uppercase">الخبرة</div>
                                        </div>
                                    </div>

                                    <button wire:click="toggleStatus({{ $doctor->id }})" class="w-full py-3 {{ ($doctor->is_active ?? true) ? 'bg-amber-50 text-amber-600 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' }} rounded-xl font-black text-[10px] transition-all flex items-center justify-center gap-2">
                                        <span>{{ ($doctor->is_active ?? true) ? 'تعليق الطبيب' : 'تنشيط الطبيب' }}</span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="py-20 text-center bg-white rounded-[4rem] border-2 border-dashed border-slate-100">
                    <div class="text-6xl mb-6">🏥</div>
                    <h3 class="text-2xl font-black text-slate-900 mb-2">لا يوجد بيانات لعرضها</h3>
                    <p class="text-slate-400 font-medium italic">يرجى تعديل الفلاتر أو البحث عن اسم طبيب آخر</p>
                </div>
            @endforelse
        </div>
    </div>

    <style>
        select {
            background-image: none !important;
        }
    </style>
</div>
