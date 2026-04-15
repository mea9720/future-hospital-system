<?php
use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();
        $this->form->authenticate();
        Session::regenerate();
        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="fixed inset-0 flex flex-col lg:flex-row font-sans bg-white" dir="rtl">
    
    {{-- Side Panel --}}
    <div class="hidden lg:flex lg:w-[38%] bg-slate-950 relative overflow-hidden items-center justify-center p-16">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600/10 via-transparent to-indigo-600/10 animate-pulse"></div>
        <div class="absolute inset-0 opacity-[0.02]" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 24px 24px;"></div>

        <div class="relative z-10 w-full max-w-sm">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/5 backdrop-blur-xl rounded-xl border border-white/10 mb-10">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-black italic text-xs">H</div>
                <span class="text-white font-bold tracking-widest uppercase text-[9px]">{{ config('app.current_hospital') ? 'Digital Clinic' : 'Healing Platform' }}</span>
            </div>

            <h1 class="text-3xl md:text-4xl font-black text-white mb-6 leading-tight">
                مستقبل الرعاية الصحية <br>
                <span class="text-blue-400">يبدأ من هنا</span>
            </h1>
            
            <p class="text-slate-400 text-base leading-relaxed mb-10 opacity-80">
                سجل دخولك للوصول إلى شبكة طبية موحدة تضع صحة الإنسان في المقام الأول دائماً.
            </p>

            <div class="space-y-4">
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/[0.03] border border-white/[0.05]">
                    <span class="text-xl">🛡️</span>
                    <div>
                        <div class="text-white font-bold text-xs mb-1">تشفير متطور</div>
                        <div class="text-slate-500 text-[10px] leading-normal">حماية كاملة لبيانات المرضى والسجلات الطبية</div>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/[0.03] border border-white/[0.05]">
                    <span class="text-xl">⚡</span>
                    <div>
                        <div class="text-white font-bold text-xs mb-1">أداء فوري</div>
                        <div class="text-slate-500 text-[10px] leading-normal">إدارة سريعة للمواعيد والتقارير الطبية</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Panel --}}
    <div class="w-full lg:w-[62%] flex items-center justify-center p-8 md:p-16">
        <div class="w-full max-w-md">
            
            <div class="lg:hidden flex items-center justify-center gap-2 mb-10">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-black italic">H</div>
                <span class="text-xl font-black text-slate-800">{{ config('app.current_hospital') ? config('app.current_hospital')->name : 'منصة الشفاء' }}</span>
            </div>

            <div class="mb-10 text-center lg:text-right">
                <h2 class="text-3xl font-black text-slate-900 mb-3">مرحباً بك مجدداً</h2>
                <p class="text-slate-500 text-sm font-medium">أدخل بياناتك للمتابعة والوصول إلى لوحة التحكم</p>
            </div>

            <x-auth-session-status class="mb-8" :status="session('status')" />

            <form wire:submit="login" class="space-y-6">
                {{-- Field: Login --}}
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 mr-2 uppercase tracking-wider">اسم المستخدم / البريد</label>
                    <div class="relative group">
                        <input wire:model="form.login" type="text" required autofocus
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-blue-600 focus:bg-white transition-all duration-300 placeholder-slate-300 font-bold text-slate-700 text-left"
                            dir="ltr"
                            placeholder="username or email">
                    </div>
                    <x-input-error :messages="$errors->get('form.login')" class="mr-2" />
                </div>

                {{-- Field: Password --}}
                <div class="space-y-2">
                    <div class="flex justify-between items-center mr-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">كلمة المرور</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[10px] font-bold text-blue-500 hover:text-blue-700">نسيت الكلمة؟</a>
                        @endif
                    </div>
                    <div class="relative group">
                        <input wire:model="form.password" type="password" required
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-blue-600 focus:bg-white transition-all duration-300 placeholder-slate-300 font-bold"
                            placeholder="••••••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('form.password')" class="mr-2" />
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center px-1">
                    <input wire:model="form.remember" id="remember" type="checkbox" 
                        class="w-5 h-5 rounded-md border-slate-200 text-blue-600 focus:ring-blue-500/20 cursor-pointer">
                    <label for="remember" class="ms-3 text-xs font-bold text-slate-400 cursor-pointer select-none">تذكرني على هذا الجهاز</label>
                </div>

                {{-- Login Button --}}
                <button type="submit" wire:loading.attr="disabled"
                    class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-base shadow-xl shadow-slate-200 hover:bg-blue-600 hover:-translate-y-1 transition-all active:scale-[0.98] disabled:opacity-80">
                    <span wire:loading.remove>دخول النظام الآمن 🔒</span>
                    <span wire:loading class="flex items-center justify-center gap-3">
                        <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>جاري الدخول...</span>
                    </span>
                </button>

                <div class="text-center pt-6">
                    <p class="text-slate-400 text-[11px] font-bold mb-3 uppercase tracking-widest">ليس لديك حساب؟</p>
                    <a href="{{ route('register') }}" wire:navigate class="text-blue-600 font-black text-xs hover:underline uppercase tracking-wider">إنشاء حساب مريض جديد ✨</a>
                </div>
            </form>

            <div class="mt-20 text-center opacity-30">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.3em]">&copy; {{ date('Y') }} {{ config('app.current_hospital') ? config('app.current_hospital')->name : 'Unified Healing Portal' }}</p>
            </div>
        </div>
    </div>
</div>