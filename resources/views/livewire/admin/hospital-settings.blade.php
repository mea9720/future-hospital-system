<div class="p-8 bg-slate-50 min-h-screen" dir="rtl">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h1 class="text-4xl font-black text-slate-900 mb-2">تخصيص الهوية البصرية</h1>
                <p class="text-slate-500 font-medium">اجعل العيادة تعكس علامتك التجارية الخاصة وأضف الدومين الخاص بك</p>
            </div>
        </div>

        @if (session()->has('success'))
            <div class="mb-8 p-4 bg-emerald-100 text-emerald-700 rounded-2xl border border-emerald-200 flex items-center gap-3 shadow-sm animate-in fade-in slide-in-from-top-2">
                <span class="text-xl">✨</span>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-2 space-y-8">
                {{-- الأساسية --}}
                <div class="bg-white rounded-[3rem] p-8 shadow-sm border border-slate-100">
                    <h3 class="text-xl font-black text-slate-800 mb-8 flex items-center gap-3">
                        <span class="w-2 h-8 bg-blue-600 rounded-full"></span>
                        المعلومات الأساسية
                    </h3>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">اسم العيادة / المشفى</label>
                                <input type="text" wire:model="name" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none">
                            </div>
                            
                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">الدومين المخصص (Custom Domain)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9h14"/></svg>
                                    </div>
                                    <input type="text" wire:model="domain" placeholder="clinic.com" class="w-full bg-slate-50 border-0 rounded-2xl py-4 pr-12 pl-6 font-sans text-left text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none" dir="ltr">
                                </div>
                                <p class="text-[9px] text-slate-400 mt-2 font-bold px-1">بدون (http://) فقط الدومين المباشر</p>
                                @error('domain') <span class="text-red-500 text-[10px] font-bold mt-1 block px-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">اللون الرئيسي (Primary)</label>
                                <div class="flex items-center gap-3">
                                    <input type="color" wire:model="primary_color" class="w-16 h-14 bg-slate-50 border-0 rounded-2xl cursor-pointer">
                                    <input type="text" wire:model="primary_color" class="flex-1 bg-slate-50 border-0 rounded-2xl py-4 px-6 font-mono text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">اللون الثانوي (Secondary)</label>
                                <div class="flex items-center gap-3">
                                    <input type="color" wire:model="secondary_color" class="w-16 h-14 bg-slate-50 border-0 rounded-2xl cursor-pointer">
                                    <input type="text" wire:model="secondary_color" class="flex-1 bg-slate-50 border-0 rounded-2xl py-4 px-6 font-mono text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">نوع الخط العربي (Font Family)</label>
                            <select wire:model="font_family" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none appearance-none">
                                <option value="Cairo">Cairo (كود العيادة الحالي)</option>
                                <option value="Tajawal">Tajawal (تجول)</option>
                                <option value="Almarai">Almarai (المراعي)</option>
                                <option value="Dubai">Dubai (دبي)</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">شعار العيادة الحالي والمقترح (اختياري)</label>
                            <div class="flex items-center gap-4">
                                @if ($logo)
                                    <div class="w-16 h-16 rounded-2xl overflow-hidden bg-slate-50 border border-slate-100 shrink-0 shadow-sm">
                                        <img src="{{ $logo->temporaryUrl() }}" class="w-full h-full object-cover">
                                    </div>
                                @elseif ($existingLogo)
                                    <div class="w-16 h-16 rounded-2xl overflow-hidden bg-slate-50 border border-slate-100 shrink-0 shadow-sm flex items-center justify-center p-2">
                                        <img src="{{ asset('storage/' . $existingLogo) }}" class="w-full h-full object-contain">
                                    </div>
                                @endif
                                <div class="flex-1 w-full relative group">
                                    <input type="file" wire:model="logo" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer text-sm" accept="image/*">
                                    <div class="w-full bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl py-4 px-6 font-bold text-slate-500 group-hover:border-blue-300 group-hover:bg-blue-50/30 transition-all flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>انقر لتحديث الشعار</span>
                                    </div>
                                </div>
                            </div>
                            @error('logo') <span class="text-red-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                            <div wire:loading wire:target="logo" class="text-blue-500 text-[10px] font-bold mt-2">جاري الرفع...</div>
                        </div>
                    </div>
                </div>

                {{-- التذييل --}}
                <div class="bg-white rounded-[3rem] p-8 shadow-sm border border-slate-100">
                    <h3 class="text-xl font-black text-slate-800 mb-8 flex items-center gap-3">
                        <span class="w-2 h-8 bg-emerald-500 rounded-full"></span>
                        تخصيص التذييل (Footer)
                    </h3>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">نص التذييل الخاص</label>
                        <textarea wire:model="custom_footer" rows="4" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-emerald-100 transition-all outline-none" placeholder="مثلاً: جميع الحقوق محفوظة لعيادة الشفاء © 2024"></textarea>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                {{-- المعاينة --}}
                <div class="bg-slate-900 rounded-[3rem] p-8 text-white shadow-2xl relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(var(--primary-color) 1px, transparent 1px); background-size: 20px 20px;"></div>
                    <div class="relative z-10">
                        <h4 class="text-xs font-black uppercase tracking-[0.3em] mb-4 text-blue-400">Live Preview</h4>
                        <div class="space-y-4">
                            <div class="h-10 w-full rounded-xl bg-white/10 flex items-center px-4">
                                <div class="w-3 h-3 rounded-full mr-auto" style="background-color: {{ $primary_color }}"></div>
                            </div>
                            <h5 class="text-xl font-black" style="font-family: '{{ $font_family }}'; color: {{ $primary_color }}">دليل حجز المواعيد</h5>
                            <button class="w-full py-3 rounded-xl font-black text-xs" style="background-color: {{ $primary_color }}">احجز الآن</button>
                            <div class="pt-4 border-t border-white/5 text-[9px] text-white/40 italic">
                                {{ $custom_footer ?: 'نص الحقوق الافتراضي...' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[3.5rem] p-4 shadow-sm border border-slate-100">
                    <button wire:click="save" class="w-full py-6 bg-slate-900 text-white rounded-[3rem] font-black shadow-xl hover:bg-slate-800 transition-all active:scale-95 flex items-center justify-center gap-3">
                        <span>حفظ التغييرات ✨</span>
                        <div wire:loading wire:target="save">
                            <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
