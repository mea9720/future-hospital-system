<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

new #[Layout('layouts.guest')] class extends Component
{
    public string $login = '';
    public string $otpInput = '';
    public string $password = '';
    public string $password_confirmation = '';
    
    public int $step = 1; // 1: المدخل، 2: كود الواتساب، 3: كلمة المرور الجديدة

    /**
     * الخطوة 1: معالجة المدخل الأول
     */
    public function submitLogin(WhatsAppService $whatsapp): void
    {
        $this->validate(['login' => 'required|string']);

        $isEmail = filter_var($this->login, FILTER_VALIDATE_EMAIL);
        
        if ($isEmail) {
            $this->handleEmailFlow();
        } else {
            $this->handleWhatsAppFlow($whatsapp);
        }
    }

    protected function handleEmailFlow()
    {
        $status = Password::sendResetLink(['email' => $this->login]);

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('login', __($status));
            return;
        }

        session()->flash('status', 'تم إرسال رابط الاستعادة إلى بريدك الإلكتروني بنجاح.');
    }

    protected function handleWhatsAppFlow($whatsapp)
    {
        $user = User::where('phone', $this->login)->first();

        if (!$user) {
            $this->addError('login', 'عذراً، لم نجد حساباً مرتباً برقم الهاتف هذا.');
            return;
        }

        // توليد كود من 6 أرقام
        $otp = rand(100000, 999999);
        
        // حفظ الكود في جدول التوكنات (نخزنه كتجزئة للأمان)
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $this->login],
            [
                'token' => Hash::make($otp),
                'created_at' => now()
            ]
        );

        // إرسال عبر الواتساب
        $whatsapp->sendOTP($this->login, $otp);

        $this->step = 2; // الانتقال لخطوة الكود
    }

    /**
     * الخطوة 2: التحقق من كود الواتساب
     */
    public function verifyOTP(): void
    {
        $this->validate(['otpInput' => 'required|numeric|digits:6']);

        $record = DB::table('password_reset_tokens')->where('email', $this->login)->first();

        if (!$record || !Hash::check($this->otpInput, $record->token)) {
            $this->addError('otpInput', 'كود التحقق غير صحيح، يرجى المحاولة مرة أخرى.');
            return;
        }

        $this->step = 3; // الانتقال لتغيير كلمة المرور
    }

    /**
     * الخطوة 3: تغيير كلمة المرور النهائية
     */
    public function resetPassword(): void
    {
        $this->validate([
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::where('phone', $this->login)->first();
        
        if ($user) {
            $user->forceFill([
                'password' => Hash::make($this->password),
                'remember_token' => Str::random(60),
            ])->save();

            // مسح الكود المستعمل
            DB::table('password_reset_tokens')->where('email', $this->login)->delete();

            session()->flash('status', 'تم تغيير كلمة المرور بنجاح. يمكنك الآن تسجيل الدخول.');
            $this->redirectRoute('login', navigate: true);
        }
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
                <span class="text-white font-bold tracking-widest uppercase text-[9px]">Healing Platform</span>
            </div>

            <h1 class="text-3xl md:text-4xl font-black text-white mb-6 leading-tight">
                @if($step == 1) استعادة الوصول @elseif($step == 2) تحقق من هويتك @else تعيين الأمان @endif <br>
                <span class="text-blue-400">بكل أمان وموثوقية</span>
            </h1>
            
            <p class="text-slate-400 text-base leading-relaxed mb-10 opacity-80">
                @if($step == 1) نحن هنا لمساعدتك للعودة لحسابك بأسرع وقت. أدخل هويتك وسنقوم بإرسال رابط الاستعادة فوراً. @elseif($step == 2) أرسلنا كوداً من 6 أرقام إلى حساب الواتساب الخاص بك. يرجى إدخاله للمتابعة. @else أدخل كلمة المرور الجديدة لإكمال عملية التأمين والعودة للمنظومة. @endif
            </p>

            <div class="space-y-4">
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/[0.03] border border-white/[0.05]">
                    <span class="text-xl">🛡️</span>
                    <div>
                        <div class="text-white font-bold text-xs mb-1">حماية فائقة</div>
                        <div class="text-slate-500 text-[10px] leading-normal">نستخدم أعلى معايير التشفير والتحقق الثنائي لضمان سلامة بياناتك.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Panel --}}
    <div class="w-full lg:w-[62%] flex items-center justify-center p-8 md:p-16 overflow-y-auto">
        <div class="w-full max-w-md my-auto">
            
            <div class="lg:hidden flex items-center justify-center gap-2 mb-10">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-black italic">H</div>
                <span class="text-xl font-black text-slate-800">منصة الشفاء</span>
            </div>

            @if (session('status'))
                <div class="mb-8 bg-emerald-50 text-emerald-600 p-4 rounded-2xl border border-emerald-100 flex items-center gap-3 animate-in slide-in-from-top duration-500">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-xs font-bold">{{ session('status') }}</span>
                </div>
            @endif

            {{-- Step 1: Input Login --}}
            @if($step == 1)
                <div class="mb-10 text-center lg:text-right">
                    <h2 class="text-3xl font-black text-slate-900 mb-3">نسيت كلمة المرور؟</h2>
                    <p class="text-slate-500 text-sm font-medium">أدخل بريدك الإلكتروني أو رقم هاتفك وسنرسل لك طريقة الاستعادة.</p>
                </div>

                <form wire:submit="submitLogin" class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 mr-2 uppercase tracking-wider">الهوية الشخصية</label>
                        <input wire:model="login" type="text" required autofocus
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-blue-600 focus:bg-white transition-all duration-300 placeholder-slate-300 font-black text-slate-700 text-left"
                            dir="ltr" placeholder="email or phone">
                        <x-input-error :messages="$errors->get('login')" class="mr-2" />
                    </div>
                    <button type="submit" wire:loading.attr="disabled" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-base shadow-xl shadow-slate-200 hover:bg-blue-600 hover:-translate-y-1 transition-all active:scale-[0.98]">
                        إرسال كود/رابط التحقق ✨
                    </button>
                </form>

            {{-- Step 2: Input OTP --}}
            @elseif($step == 2)
                <div class="mb-10 text-center lg:text-right">
                    <div class="inline-flex items-center justify-center w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <h2 class="text-3xl font-black text-slate-900 mb-3">أدخل كود التحقق</h2>
                    <p class="text-slate-500 text-sm font-medium">تم إرسال كود لمرة واحدة إلى واتساب الرقم: <span class="text-slate-900 font-black" dir="ltr">{{ $login }}</span></p>
                </div>

                <form wire:submit="verifyOTP" class="space-y-6">
                    <div class="space-y-2 text-center">
                        <input wire:model="otpInput" type="text" maxlength="6" required autofocus
                            class="w-full max-w-[280px] mx-auto bg-slate-50 border-2 border-slate-100 rounded-2xl py-5 px-4 text-center text-3xl font-black tracking-[0.5em] text-blue-600 focus:ring-0 focus:border-blue-600 focus:bg-white transition-all outline-none"
                            placeholder="000000">
                        <x-input-error :messages="$errors->get('otpInput')" class="mt-2 text-center" />
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-5 rounded-2xl font-black text-base shadow-xl shadow-blue-100 hover:bg-slate-900 hover:-translate-y-1 transition-all">
                        تحقق ومتابعة الحساب 🔒
                    </button>
                    <button type="button" wire:click="$set('step', 1)" class="w-full text-slate-400 font-bold text-xs hover:text-slate-900 transition-colors">تغيير رقم الهاتف؟</button>
                </form>

            {{-- Step 3: New Password --}}
            @else
                <div class="mb-10 text-center lg:text-right">
                    <h2 class="text-3xl font-black text-slate-900 mb-3">كلمة مرور جديدة</h2>
                    <p class="text-slate-500 text-sm font-medium">قم بتعيين كلمة مرور قوية يسهل عليك تذكرها.</p>
                </div>

                <form wire:submit="resetPassword" class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 mr-2 uppercase tracking-wider">كلمة المرور الجديدة</label>
                        <input wire:model="password" type="password" required class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-blue-600 focus:bg-white font-bold" placeholder="••••••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mr-2" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 mr-2 uppercase tracking-wider">تأكيد كلمة المرور</label>
                        <input wire:model="password_confirmation" type="password" required class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-blue-600 focus:bg-white font-bold" placeholder="••••••••••••">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mr-2" />
                    </div>
                    <button type="submit" class="w-full bg-emerald-600 text-white py-5 rounded-2xl font-black text-base shadow-xl shadow-emerald-100 hover:bg-emerald-700 hover:-translate-y-1 transition-all">
                        تحديث كلمة المرور والدخول 🚀
                    </button>
                </form>
            @endif

            <div class="text-center pt-10">
                <a href="{{ route('login') }}" wire:navigate class="text-slate-400 font-bold text-xs hover:text-slate-900 transition-colors uppercase tracking-wider flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    العودة لصفحة الدخول
                </a>
            </div>
        </div>
    </div>
</div>
