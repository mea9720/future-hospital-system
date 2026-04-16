<div>
    @if($success)
        <div class="bg-emerald-50 border border-emerald-100 rounded-[2.5rem] p-10 text-center animate-in zoom-in-95 duration-500">
            <div class="w-20 h-20 bg-emerald-500 text-white rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-emerald-100">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h3 class="text-2xl font-black text-slate-900 mb-2">تم استلام طلبك بنجاح!</h3>
            <p class="text-slate-500 font-medium mb-8">شكراً لتواصلك معنا. سيقوم فريق الدعم الفني بمراجعة طلبك والرد عليك عبر البريد الإلكتروني في أقرب وقت ممكن.</p>
            <button wire:click="$set('success', false)" class="text-blue-600 font-black text-sm hover:underline underline-offset-4 tracking-tighter italic">إرسال طلب آخر؟</button>
        </div>
    @else
        <form wire:submit.prevent="submit" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">الاسم الكامل</label>
                    <input type="text" wire:model="name" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none @error('name') ring-2 ring-red-100 @enderror" placeholder="اكتب اسمك هنا">
                    @error('name') <span class="text-red-500 text-[10px] font-bold mt-1 block mr-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">البريد الإلكتروني / رقم الهاتف</label>
                    <input type="text" wire:model="email" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none @error('email') ring-2 ring-red-100 @enderror" placeholder="example@email.com أو 0500000000">
                    @error('email') <span class="text-red-500 text-[10px] font-bold mt-1 block mr-1">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">نوع المشكلة</label>
                <div class="relative">
                    <select wire:model="subject" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none appearance-none @error('subject') ring-2 ring-red-100 @enderror">
                        <option value="">اختر نوع المشكلة...</option>
                        <option value="مشكلة في تسجيل الدخول">مشكلة في تسجيل الدخول</option>
                        <option value="استفسار عن التراخيص">استفسار عن التراخيص</option>
                        <option value="اقتراح تحسين للمنظومة">اقتراح تحسين للمنظومة</option>
                        <option value="أخرى">أخرى</option>
                    </select>
                    <div class="absolute inset-y-0 left-6 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
                @error('subject') <span class="text-red-500 text-[10px] font-bold mt-1 block mr-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 mr-1">تفاصيل الرسالة</label>
                <textarea wire:model="message" rows="5" class="w-full bg-slate-50 border-0 rounded-2xl py-4 px-6 font-bold text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none @error('message') ring-2 ring-red-100 @enderror" placeholder="اشرح لنا المشكلة بالتفصيل..."></textarea>
                @error('message') <span class="text-red-500 text-[10px] font-bold mt-1 block mr-1">{{ $message }}</span> @enderror
            </div>

            <button type="submit" wire:loading.attr="disabled" class="w-full py-5 bg-blue-600 text-white rounded-2xl font-black shadow-2xl shadow-blue-100 hover:bg-blue-700 transition-all active:scale-95 flex items-center justify-center gap-3 disabled:opacity-50 disabled:cursor-not-allowed">
                <span wire:loading.remove>إرسال طلب الدعم</span>
                <span wire:loading>جاري الإرسال...</span>
                <svg wire:loading.remove class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        </form>
    @endif
</div>
