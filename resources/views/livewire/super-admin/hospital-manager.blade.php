<div class="p-8 bg-slate-50 min-h-screen" dir="rtl">
    <div class="max-w-7xl mx-auto">
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
            <div>
                <h1 class="text-4xl font-black text-slate-900 mb-2">الإدارة العامة للمنظومة</h1>
                <p class="text-slate-500 font-medium">إدارة المنشآت الطبية الملحقة وتعيين مدراء النظام</p>
            </div>
            <div class="flex flex-wrap gap-4">
                <button wire:click="openModal" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-3xl font-black shadow-xl shadow-blue-100 transition-all active:scale-95 flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>إضافة مشفى عام</span>
                </button>
                <button wire:click="openClinicModal" class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-4 rounded-3xl font-black shadow-xl shadow-emerald-100 transition-all active:scale-95 flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                    <span>إضافة عيادة تخصصية</span>
                </button>
            </div>
        </div>

        @if (session()->has('success'))
            <div class="mb-8 p-4 bg-emerald-100 text-emerald-700 rounded-2xl border border-emerald-200 flex items-center gap-3 shadow-sm animate-in fade-in slide-in-from-top-2">
                <span class="text-xl">✅</span>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Statistics Summary --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 flex items-center gap-6">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-3xl shadow-inner">🏥</div>
                <div>
                    <div class="text-3xl font-black text-slate-900">{{ $hospitals->count() }}</div>
                    <div class="text-sm font-bold text-slate-400 uppercase tracking-wider">إجمالي المشافي</div>
                </div>
            </div>
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 flex items-center gap-6">
                <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-3xl shadow-inner">👨‍⚕️</div>
                <div>
                    <div class="text-3xl font-black text-slate-900">{{ $hospitals->sum('users_count') }}</div>
                    <div class="text-sm font-bold text-slate-400 uppercase tracking-wider">إجمالي الأطباء</div>
                </div>
            </div>
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 flex items-center gap-6">
                <div class="w-16 h-16 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-3xl shadow-inner">✨</div>
                <div>
                    <div class="text-3xl font-black text-slate-900">{{ \App\Models\User::where('role', 'patient')->count() }}</div>
                    <div class="text-sm font-bold text-slate-400 uppercase tracking-wider">إجمالي المرضى</div>
                </div>
            </div>
        </div>

        {{-- Hospitals Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($hospitals as $hospital)
                <div class="group bg-white rounded-[3rem] p-8 border border-slate-100 shadow-sm hover:shadow-2xl hover:border-blue-100 transition-all duration-500 flex flex-col relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-slate-50 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                    
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-8 gap-4">
                            <div class="w-16 h-16 {{ $hospital->type === 'hospital' ? 'bg-blue-50 text-blue-600' : 'bg-emerald-50 text-emerald-600' }} rounded-2xl flex items-center justify-center text-3xl shadow-sm border border-white shrink-0">
                                {{ $hospital->type === 'hospital' ? '🏥' : '🦷' }}
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                <div class="flex items-center gap-2">
                                    <button wire:click="editHospital({{ $hospital->id }})" class="p-2 transition-all hover:bg-blue-50 text-slate-400 hover:text-blue-600 rounded-xl" title="تعديل بيانات المنشأة">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <button wire:click="toggleStatus({{ $hospital->id }})" class="px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $hospital->is_active ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-red-50 text-red-600 border-red-100' }}">
                                        {{ $hospital->is_active ? 'نشط' : 'متوقف' }}
                                    </button>
                                </div>
                                <span class="px-2 py-1 rounded-lg text-[9px] font-black uppercase {{ $hospital->type === 'hospital' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $hospital->type === 'hospital' ? 'مشفى عام' : 'عيادة تخصصية' }}
                                </span>
                            </div>
                        </div>

                        <h3 class="text-xl font-black text-slate-900 mb-2">{{ $hospital->name }}</h3>
                        <p class="text-slate-400 text-sm font-medium mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $hospital->address ?? 'العنوان غير محدد' }}
                        </p>

                        <div class="mb-6 p-3 rounded-2xl border flex items-center gap-3 {{ $hospital->subscription_end_date && $hospital->subscription_end_date->isPast() ? 'bg-red-50 border-red-100 text-red-600' : 'bg-blue-50/50 border-blue-50 text-blue-600' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <div class="text-xs font-bold w-full">
                                <div class="flex justify-between items-center w-full">
                                    <span>الترخيص السنوي:</span>
                                    <span>
                                        @if(!$hospital->subscription_end_date)
                                            <span class="text-slate-400">غير محدد</span>
                                        @elseif($hospital->subscription_end_date->isPast())
                                            منتهي ({{ $hospital->subscription_end_date->format('Y-m-d') }})
                                        @else
                                            صالح ({{ $hospital->subscription_end_date->format('Y-m-d') }})
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 pt-6 border-t border-slate-50 mb-8">
                            <div class="text-center">
                                <div class="text-xl font-black text-slate-700">{{ $hospital->users_count }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase">كادر طبي</div>
                            </div>
                            <div class="text-center">
                                <div class="text-xl font-black text-slate-700">--</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase">تقييم المشفى</div>
                            </div>
                        </div>

                        <div class="mt-auto space-y-3">
                            <button wire:click="viewStats({{ $hospital->id }})" class="w-full py-4 bg-slate-900 text-white rounded-2xl font-black text-sm hover:bg-slate-800 transition-all flex items-center justify-center gap-2">
                                <span>إحصائيات المشفى</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Detailed Stats Modal --}}
    @if($showStatsModal && $selectedHospitalStats)
        <div class="fixed inset-0 z-[110] overflow-y-auto px-4 py-8">
            <div class="flex items-center justify-center min-h-screen">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md transition-opacity" wire:click="$set('showStatsModal', false)"></div>

                <div class="bg-white rounded-[4rem] p-10 w-full max-w-5xl relative z-10 shadow-2xl animate-in zoom-in-95 duration-500 overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50/50 rounded-full blur-3xl -z-10 -translate-y-1/2 translate-x-1/2"></div>
                    
                    <div class="flex justify-between items-start mb-12">
                        <div>
                            <span class="text-blue-600 font-black text-[10px] uppercase tracking-[0.3em] mb-2 block font-sans">Business Intelligence</span>
                            <h2 class="text-4xl font-black text-slate-900 leading-tight">{{ $selectedHospitalStats['name'] }}</h2>
                            <p class="text-slate-400 font-bold mt-2">نظرة شاملة على أداء المنشأة وإدارة الكوادر</p>
                        </div>
                        <button wire:click="$set('showStatsModal', false)" class="p-5 bg-slate-50 rounded-[2rem] text-slate-400 hover:text-red-500 hover:bg-red-50 transition-all border border-slate-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-12">
                        <div class="bg-blue-600 p-6 rounded-[2.5rem] text-white shadow-xl shadow-blue-100">
                            <div class="text-3xl font-black mb-1 font-sans">{{ $selectedHospitalStats['doctors_count'] }}</div>
                            <div class="text-[10px] font-black uppercase tracking-widest opacity-80">الأطباء</div>
                        </div>
                        <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm">
                            <div class="text-3xl font-black text-slate-900 mb-1 font-sans">{{ $selectedHospitalStats['nurses_count'] }}</div>
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">الممرضين</div>
                        </div>
                        <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm">
                            <div class="text-3xl font-black text-slate-900 mb-1 font-sans">{{ $selectedHospitalStats['patients_count'] }}</div>
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">المرضى</div>
                        </div>
                        <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm">
                            <div class="text-3xl font-black text-slate-900 mb-1 font-sans">{{ $selectedHospitalStats['appointments_count'] }}</div>
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">الحجوزات</div>
                        </div>
                        <div class="bg-emerald-500 p-6 rounded-[2.5rem] text-white shadow-xl shadow-emerald-100 flex flex-col justify-center">
                            <div class="text-2xl font-black mb-1 font-sans">{{ $selectedHospitalStats['completed_appointments'] }}</div>
                            <div class="text-[10px] font-black uppercase tracking-widest opacity-90">مكتملة ✅</div>
                        </div>
                    </div>

                    {{-- Staff Section --}}
                    <div>
                        <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-100">
                            <h3 class="text-xl font-black text-slate-900 flex items-center gap-3">
                                <span class="w-2 h-8 bg-blue-600 rounded-full"></span>
                                إدارة الكادر الطبي والموظفين
                            </h3>
                            <span class="px-4 py-2 bg-slate-50 text-slate-500 rounded-full text-xs font-black">{{ count($selectedHospitalStats['workers']) }} إجمالي الموظفين</span>
                        </div>

                        <div class="overflow-hidden bg-white rounded-[2.5rem] border border-slate-100">
                            <table class="w-full text-right border-collapse">
                                <thead class="bg-slate-50/50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                                    <tr>
                                        <th class="p-6">الموظف</th>
                                        <th class="p-6">الدور الوظيفي</th>
                                        <th class="p-6">الحالة</th>
                                        <th class="p-6 text-left">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @foreach($selectedHospitalStats['workers'] as $worker)
                                        <tr class="group hover:bg-slate-50/30 transition-colors">
                                            <td class="p-6 font-bold text-slate-800">{{ $worker->name }}</td>
                                            <td class="p-6">
                                                <span class="px-3 py-1 rounded-full text-[10px] font-black {{ $worker->role === 'doctor' ? 'bg-blue-50 text-blue-600' : 'bg-indigo-50 text-indigo-600' }}">
                                                    {{ $worker->role === 'doctor' ? '👨‍⚕️ طبيب' : '👩‍⚕️ ممرض' }}
                                                </span>
                                            </td>
                                            <td class="p-6">
                                                <span class="inline-flex items-center gap-1.5 {{ ($worker->is_active ?? true) ? 'text-emerald-500' : 'text-red-500' }} font-bold text-sm">
                                                    <span class="w-2 h-2 rounded-full bg-current"></span>
                                                    {{ ($worker->is_active ?? true) ? 'نشط' : 'معلق' }}
                                                </span>
                                            </td>
                                            <td class="p-6 text-left">
                                                <div class="flex items-center justify-end gap-2">
                                                    <button 
                                                        wire:click="toggleUserStatus({{ $worker->id }})" 
                                                        class="p-3 {{ ($worker->is_active ?? true) ? 'bg-amber-50 text-amber-600 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' }} rounded-xl transition-all shadow-sm"
                                                        title="{{ ($worker->is_active ?? true) ? 'تعليق الحساب' : 'تنشيط الحساب' }}">
                                                        @if(($worker->is_active ?? true))
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                        @else
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                        @endif
                                                    </button>
                                                    <button 
                                                        onclick="confirm('هل أنت متأكد من حذف هذا الموظف نهائياً؟') || event.stopImmediatePropagation()"
                                                        wire:click="deleteUser({{ $worker->id }})" 
                                                        class="p-3 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-xl transition-all shadow-sm">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(count($selectedHospitalStats['workers']) === 0)
                                <div class="p-12 text-center text-slate-400 font-bold italic">لا يوجد موظفين مسجلين في هذا المشفى حالياً.</div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-12 text-center">
                        <button wire:click="$set('showStatsModal', false)" class="px-16 py-5 bg-slate-900 text-white rounded-[2rem] font-black hover:bg-slate-800 transition-all shadow-xl shadow-slate-200">إغلاق التقرير الإداري</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Add Hospital Modal --}}
    @if($showModal)
        <div class="fixed inset-0 z-[100] overflow-y-auto px-4">
            <div class="flex items-center justify-center min-h-screen">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md transition-opacity" wire:click="$set('showModal', false)"></div>

                <div class="bg-white rounded-[3rem] p-8 md:p-12 w-full max-w-4xl relative z-10 shadow-2xl animate-in zoom-in-95 duration-300 border border-white">
                    <div class="flex justify-between items-center mb-10">
                        <div>
                            <h2 class="text-3xl font-black text-slate-900">{{ $hospitalId ? 'تعديل بيانات المنشأة الطبية' : 'إضافة منشأة طبية جديدة' }}</h2>
                            <p class="text-slate-500 font-medium mt-1">{{ $hospitalId ? 'يرجى تحديث بيانات المشفى بدقة' : 'يرجى تعبئة بيانات المشفى وبيانات مدير النظام' }}</p>
                        </div>
                        <button wire:click="$set('showModal', false)" class="p-4 bg-slate-50 rounded-full text-slate-400 hover:text-red-500 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                        {{-- Facility Info --}}
                        <div class="space-y-6">
                            <div class="pb-4 border-b border-slate-100">
                                <h3 class="text-lg font-black text-blue-600 mb-1">بيانات المنشأة</h3>
                                <p class="text-[10px] text-slate-400 font-bold uppercase">المعلومات الأساسية للمركز الطبي</p>
                            </div>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">نوع المنشأة</label>
                                    <select wire:model="type" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none appearance-none">
                                        <option value="hospital">مشفى عام 🏥</option>
                                        <option value="dental_clinic">عيادة أسنان تخصصية 🦷</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">اسم المنشأة</label>
                                    <input type="text" wire:model="name" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none" placeholder="اكتب اسم المركز...">
                                    @error('name') <span class="text-red-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">الدومين / النطاق الخاص (اختياري)</label>
                                    <input type="text" wire:model="domain" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none" placeholder="example.com">
                                    @error('domain') <span class="text-red-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">العنوان التفصيلي</label>
                                    <input type="text" wire:model="address" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none" placeholder="المدينة، الشارع">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">بدء الاشتراك</label>
                                        <input type="date" wire:model="subscription_start_date" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">انتهاء الاشتراك</label>
                                        <input type="date" wire:model="subscription_end_date" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">شعار المركز (اختياري)</label>
                                    <div class="flex items-center gap-4">
                                        <div class="flex-1 w-full relative group">
                                            <input type="file" wire:model="logo" id="logoUpload" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer text-sm" accept="image/*">
                                            <div class="w-full bg-white border-2 border-dashed border-slate-200 rounded-2xl py-4 px-6 font-bold text-slate-500 group-hover:border-blue-300 group-hover:bg-blue-50/30 transition-all flex items-center justify-center gap-2 text-center text-[10px]">
                                                <span>انقر لرفع الشعار الخاص</span>
                                            </div>
                                        </div>
                                    </div>
                                    @error('logo') <span class="text-red-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Admin/Doctor Info --}}
                        @if(!$hospitalId)
                        <div class="space-y-6">
                            <div class="pb-4 border-b border-slate-100">
                                <h3 class="text-lg font-black {{ $type === 'hospital' ? 'text-emerald-600' : 'text-blue-600' }} mb-1">
                                    {{ $type === 'hospital' ? 'بيانات مدير النظام' : 'بيانات طبيب العيادة' }}
                                </h3>
                                <p class="text-[10px] text-slate-400 font-bold uppercase">صلاحيات الإدارة والوصول الكامل</p>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">اسم الشخص المسؤول</label>
                                    <input type="text" wire:model="adminName" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 {{ $type === 'hospital' ? 'focus:ring-emerald-100' : 'focus:ring-blue-100' }} transition-all outline-none" placeholder="الاسم الكامل">
                                    @error('adminName') <span class="text-red-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">البريد الإلكتروني للوصول</label>
                                    <input type="email" wire:model="adminEmail" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 {{ $type === 'hospital' ? 'focus:ring-emerald-100' : 'focus:ring-blue-100' }} transition-all outline-none" placeholder="login@example.com">
                                    @error('adminEmail') <span class="text-red-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">رقم الهاتف المختصر</label>
                                    <input type="text" wire:model="adminPhone" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 {{ $type === 'hospital' ? 'focus:ring-emerald-100' : 'focus:ring-blue-100' }} transition-all outline-none" placeholder="05XXXXXXXX">
                                    @error('adminPhone') <span class="text-red-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">كلمة المرور الافتراضية</label>
                                    <input type="password" wire:model="adminPassword" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 {{ $type === 'hospital' ? 'focus:ring-emerald-100' : 'focus:ring-blue-100' }} transition-all outline-none" placeholder="••••••••">
                                    @error('adminPassword') <span class="text-red-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="flex justify-end gap-4 mt-12 pt-8 border-t border-slate-100">
                        <button wire:click="$set('showModal', false)" class="px-10 py-5 bg-slate-50 text-slate-500 rounded-2xl font-black hover:bg-slate-100 transition-all">إلغاء</button>
                        <button wire:click="saveHospital" class="px-16 py-5 bg-blue-600 text-white rounded-2xl font-black shadow-2xl shadow-blue-100 hover:bg-blue-700 transition-all active:scale-95">{{ $hospitalId ? 'حفظ التعديلات' : 'حفظ وتفعيل المشفى ✨' }}</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
    {{-- Domain Change Confirmation Modal --}}
    @if($showDomainConfirmModal)
        <div class="fixed inset-0 z-[120] overflow-y-auto px-4">
            <div class="flex items-center justify-center min-h-screen">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md transition-opacity" wire:click="$set('showDomainConfirmModal', false)"></div>

                <div class="bg-white rounded-[3rem] p-8 md:p-12 w-full max-w-md relative z-10 shadow-2xl animate-in zoom-in-95 duration-300 border border-red-100">
                    <div class="text-center mb-8">
                        <div class="w-20 h-20 bg-red-50 text-red-500 rounded-[2rem] flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <h2 class="text-3xl font-black text-slate-900 mb-2">تنبيه أمني هام!</h2>
                        <p class="text-slate-500 font-medium">أنت على وشك تغيير النطاق (الدومين) الخاص بهذا المشفى. هذا الإجراء قد يؤدي إلى انقطاع الخدمة عن المرضى والكوادر الطبية إذا لم يتم توجيه  ال DNS الجديد مسبقاً.</p>
                    </div>

                    <div class="bg-amber-50 rounded-2xl p-4 mb-8">
                        <p class="text-center text-sm font-bold text-amber-700">الدومين القديم: <span class="font-mono text-amber-900" dir="ltr">{{ $originalDomain ?: 'بدون دومين' }}</span></p>
                        <p class="text-center text-sm font-bold text-amber-700 mt-2">الدومين الجديد: <span class="font-mono text-amber-900" dir="ltr">{{ $domain ?: 'بدون دومين' }}</span></p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 text-center">أدخل كلمة مرور (المشرف العام) للتأكيد</label>
                            <input type="password" wire:model="confirmPassword" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 text-center focus:ring-4 focus:ring-red-100 transition-all outline-none" placeholder="••••••••">
                            @error('confirmPassword') <span class="text-red-500 text-[10px] font-bold mt-1 block text-center">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 mt-8">
                        <button wire:click="confirmDomainChange" class="w-full py-5 bg-red-500 text-white rounded-2xl font-black shadow-xl shadow-red-100 hover:bg-red-600 transition-all active:scale-95">فهمت المخاطر، قم بالتغيير</button>
                        <button wire:click="$set('showDomainConfirmModal', false)" class="w-full py-5 bg-slate-50 text-slate-500 rounded-2xl font-black hover:bg-slate-100 transition-all">إلغاء الأمر والتراجع</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
