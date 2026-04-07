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

<div class="fixed inset-0 flex flex-col lg:flex-row font-sans" dir="rtl">
    
    <div class="hidden lg:flex lg:w-1/2 bg-blue-600 relative overflow-hidden items-center justify-center p-12">
        <div class="absolute top-0 right-0 w-96 h-96 bg-blue-500 rounded-full -mr-20 -mt-20 opacity-50 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-400 rounded-full -ml-10 -mb-10 opacity-30 blur-2xl"></div>
        
        <div class="relative z-10 text-center">
            <div class="inline-block p-4 bg-white/10 backdrop-blur-xl rounded-[2.5rem] mb-8 border border-white/20 shadow-2xl">
                <span class="text-8xl block transform -rotate-12 animate-bounce">🩺</span>
            </div>
            <h1 class="text-5xl font-black text-white mb-6 leading-tight">نظام إدارة<br>مشفى المستقبل الذكي</h1>
            <p class="text-blue-100 text-xl max-w-md mx-auto leading-relaxed">
                مرحباً بك في واجهة التحكم. نحن نسهل عليك رعاية أبطالنا الصغار بأحدث التقنيات.
            </p>
        </div>
    </div>

    <div class="w-full lg:w-1/2 bg-gray-50 flex items-center justify-center p-6 md:p-12">
        <div class="w-full max-w-md">
            
            <div class="lg:hidden text-center mb-8 flex justify-center">
                <x-application-logo />
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-blue-100/50 p-8 md:p-10 border border-white">
                <div class="mb-10">
                    <h3 class="text-3xl font-black text-gray-800 mb-2">تسجيل الدخول</h3>
                    <p class="text-gray-400 font-medium">أدخل بياناتك للوصول إلى لوحة التحكم</p>
                </div>

                <x-auth-session-status class="mb-6" :status="session('status')" />

                <form wire:submit="login" class="space-y-6">
                    <div class="space-y-3">
                        <label class="text-sm font-bold text-gray-700 mr-2 flex items-center gap-2">
                            <span>📱</span>
                            <span>رقم الهاتف أو البريد الإلكتروني</span>
                        </label>
                        <div class="relative group">
                            <input wire:model="form.login" type="text" required autofocus
                                class="w-full px-7 py-5 bg-gray-50 border border-gray-100 rounded-[1.5rem] focus:ring-4 focus:ring-blue-100 focus:bg-white transition-all duration-300 placeholder-gray-400 font-medium text-left"
                                dir="ltr"
                                placeholder="9X XXXX XXX  أو  example@mail.com">
                            <div class="absolute inset-y-0 right-5 flex items-center pointer-events-none opacity-20 group-focus-within:opacity-100 transition-opacity">
                                🔍
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('form.login')" class="mr-2" />
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between items-center mr-2">
                            <label class="text-sm font-bold text-gray-600">كلمة المرور</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-bold text-blue-500 hover:text-blue-700 transition-colors">نسيت الكلمة؟</a>
                            @endif
                        </div>
                        <input wire:model="form.password" type="password" required
                            class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-4 focus:ring-blue-100 transition-all duration-300 placeholder-gray-400"
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('form.password')" class="mr-2" />
                    </div>

                    <div class="flex items-center mr-2">
                        <input wire:model="form.remember" id="remember" type="checkbox" 
                            class="w-5 h-5 rounded-lg border-gray-200 text-blue-600 focus:ring-blue-500 transition-all">
                        <label for="remember" class="ms-3 text-sm font-medium text-gray-500 cursor-pointer select-none">ابقَ مسجلاً للدخول</label>
                    </div>

                    <button type="submit" wire:loading.attr="disabled"
                        class="w-full group relative flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white py-5 rounded-2xl font-black text-lg shadow-xl shadow-blue-200 transition-all hover:-translate-y-1 active:scale-[0.98] disabled:opacity-80 disabled:cursor-wait">
                        
                        <span wire:loading.remove>تسجيل الدخول</span>
                        
                        <div wire:loading class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>جاري التحميل...</span>
                        </div>

                        <svg wire:loading.remove class="w-6 h-6 mr-2 transition-transform group-hover:-translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                        </svg>
                    </button>

                    <div class="text-center pt-4">
                        <p class="text-gray-500 font-medium">ليس لديك حساب؟ 
                            <a href="{{ route('register') }}" wire:navigate class="text-blue-600 font-black hover:underline transition-all">إنشاء حساب مريض جديد</a>
                        </p>
                    </div>
                </form>
            </div>

            <p class="text-center mt-10 text-gray-400 text-sm font-medium">
                &copy; {{ date('Y') }} مشفى المستقبل للأطفال. جميع الحقوق محفوظة.
            </p>
        </div>
    </div>
</div>