<div class="p-6 max-w-5xl mx-auto" dir="rtl">
    <div class="flex items-center justify-between mb-10 bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
        <div>
            <h1 class="text-3xl font-black text-slate-900 mb-2">إدارة خدمات العيادة</h1>
            <p class="text-slate-500 font-bold italic">حدد الإجراءات الطبية ومددها الزمنية المخصصة لتنظيم جدولك الذكي.</p>
        </div>
        <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-3xl shadow-emerald-100 shadow-inner">🦷</div>
    </div>

    @if (session()->has('success'))
        <div class="mb-8 p-5 bg-emerald-50 border-r-4 border-emerald-500 text-emerald-800 rounded-2xl flex items-center gap-4 animate-in fade-in slide-in-from-top-4">
            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        {{-- نموذج الإضافة/التعديل --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-slate-100 border border-slate-100 sticky top-10">
                <h3 class="text-xl font-black text-slate-800 mb-8 flex items-center gap-3">
                    <span class="w-2 h-8 bg-emerald-500 rounded-full"></span>
                    {{ $editingId ? 'تعديل إجراء حالي' : 'إضافة إجراء جديد' }}
                </h3>

                <form wire:submit.prevent="save" class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-xs font-black text-slate-400 uppercase tracking-widest mr-2">اسم الإجراء الطبي</label>
                        <input type="text" wire:model="name" placeholder="مثلاً: تنظيف أسنان" class="w-full bg-slate-50 border-transparent rounded-2xl py-4 px-5 font-bold focus:ring-4 focus:ring-emerald-50 focus:bg-white focus:border-emerald-500 transition-all outline-none">
                        @error('name') <span class="text-red-500 text-[10px] font-bold mr-2">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-black text-slate-400 uppercase tracking-widest mr-2">المدة الزمنية (بالدقائق)</label>
                        <div class="relative">
                            <input type="number" wire:model="duration_minutes" class="w-full bg-slate-50 border-transparent rounded-2xl py-4 px-5 font-black text-center text-xl focus:ring-4 focus:ring-emerald-50 focus:bg-white focus:border-emerald-500 transition-all outline-none">
                            <span class="absolute left-6 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-400 uppercase tracking-widest">MIN</span>
                        </div>
                        @error('duration_minutes') <span class="text-red-500 text-[10px] font-bold mr-2">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full py-4 bg-emerald-600 text-white font-black rounded-2xl shadow-xl shadow-emerald-100 hover:bg-emerald-700 hover:-translate-y-1 transition-all active:scale-95 flex items-center justify-center gap-3">
                            <span>{{ $editingId ? 'تحديث البيانات' : 'حفظ الإجراء' }}</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </button>
                        @if($editingId)
                            <button type="button" wire:click="$set('editingId', null)" class="w-full mt-3 py-3 text-slate-400 font-bold hover:text-slate-600 transition-all">إلغاء التعديل</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- قائمة الإجراءات --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex justify-between items-center">
                    <h3 class="text-lg font-black text-slate-800">قائمة الخدمات المفعّلة</h3>
                    <span class="bg-white px-4 py-1.5 rounded-full text-[10px] font-black text-emerald-600 border border-emerald-100 shadow-sm">{{ count($procedures) }} خدمة متوفرة الحجز</span>
                </div>

                <div class="divide-y divide-slate-50">
                    @forelse($procedures as $proc)
                        <div class="p-6 flex items-center justify-between hover:bg-slate-50/50 transition-all group">
                            <div class="flex items-center gap-6">
                                <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-lg shadow-sm group-hover:scale-110 transition-transform border border-slate-100">🦷</div>
                                <div>
                                    <h4 class="text-lg font-black text-slate-800">{{ $proc->name }}</h4>
                                    <div class="flex items-center gap-3 mt-1 text-slate-400">
                                        <span class="text-[10px] font-black uppercase tracking-widest flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            مدة الجلسة: <span class="text-emerald-600">{{ $proc->duration_minutes }} دقيقة</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button wire:click="edit({{ $proc->id }})" class="p-3 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button onclick="confirm('هل أنت متأكد من حذف هذا النوع من الإجراءات؟ سيؤدي ذلك لإيقاف حجز أي مريض جديد عليه.') || event.stopImmediatePropagation()" wire:click="delete({{ $proc->id }})" class="p-3 bg-rose-50 text-rose-500 rounded-xl hover:bg-rose-500 hover:text-white transition-all shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="p-20 text-center">
                            <div class="text-4xl mb-6 opacity-20 filter grayscale">📋</div>
                            <h5 class="font-black text-slate-400">لا توجد إجراءات مسجلة بعد</h5>
                            <p class="text-[10px] text-slate-300 mt-2 font-bold italic">استخدم النموذج على اليمين لإضافة قائمة خدماتك الأولى.</p>
                        </div>
                    @endforelse
                </div>
            </div>
            
            <div class="mt-10 p-6 bg-blue-50/50 rounded-3xl border border-dashed border-blue-200">
                <div class="flex items-start gap-4">
                    <span class="text-xl">💡</span>
                    <p class="text-[11px] text-blue-600 font-bold leading-relaxed italic">
                        نصيحة: تحديد الدقائق بدقة يساعد "الجدول الذكي" على توزيع وقتك بكفاءة، فإذا كانت الحشوة الضوئية تستغرق معك فعلياً 40 دقيقة، تأكد من تعديلها هنا لضمان حجز وقت كافٍ للمرضى التاليين.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
