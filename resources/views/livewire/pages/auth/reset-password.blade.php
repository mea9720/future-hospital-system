<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;
use App\Models\User;
use Illuminate\Support\Facades\DB;

new #[Layout('layouts.guest')] class extends Component
{
    #[Locked]
    public string $token = '';
    public string $email = ''; // سيحتوي على الإيميل أو الهاتف
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string'], // أزلنا شرط 'email' لدعم رقم الهاتف
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $isEmail = filter_var($this->email, FILTER_VALIDATE_EMAIL);

        if ($isEmail) {
            $this->handleEmailReset();
        } else {
            $this->handlePhoneReset();
        }
    }

    protected function handleEmailReset()
    {
        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status != Password::PASSWORD_RESET) {
            $this->addError('email', __($status));
            return;
        }

        Session::flash('status', __($status));
        $this->redirectRoute('login', navigate: true);
    }

    protected function handlePhoneReset()
    {
        // التحقق اليدوي من التوكن لرقم الهاتف
        $record = DB::table('password_reset_tokens')
            ->where('email', $this->email)
            ->first();

        if (!$record || !Hash::check($this->token, $record->token)) {
            $this->addError('email', 'رابط استعادة كلمة المرور غير صالح أو منتهي الصلاحية.');
            return;
        }

        // التوكن صحيح، نقوم بتحديث كلمة المرور
        $user = User::where('phone', $this->email)->first();
        
        if ($user) {
            $user->forceFill([
                'password' => Hash::make($this->password),
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
            
            // حذف التوكن بعد الاستخدام
            DB::table('password_reset_tokens')->where('email', $this->email)->delete();

            Session::flash('status', 'تمت إعادة تعيين كلمة المرور بنجاح.');
            $this->redirectRoute('login', navigate: true);
        } else {
            $this->addError('email', 'لم نتمكن من العثور على مستخدم بهذا الهاتف.');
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
                خطوة واحدة <br>
                <span class="text-blue-400">لاستعادة حسابك</span>
            </h1>
            
            <p class="text-slate-400 text-base leading-relaxed mb-10 opacity-80">
                أدخل كلمة المرور الجديدة الخاصة بك وتأكد من حفظها في مكان آمن للوصول لخدماتنا مرة أخرى.
            </p>

            <div class="flex items-center gap-4 p-4 rounded-2xl bg-white/[0.03] border border-white/[0.05]">
                <span class="text-xl">🔑</span>
                <div>
                    <div class="text-white font-bold text-xs mb-1">كلمة مرور قوية</div>
                    <div class="text-slate-500 text-[10px] leading-normal">يفضل أن تحتوي على رموز وأرقام لضمان أعلى مستويات الحماية</div>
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

            <div class="mb-10 text-center lg:text-right">
                <h2 class="text-3xl font-black text-slate-900 mb-3">تحديث بيانات الدخول</h2>
                <p class="text-slate-500 text-sm font-medium">أنت بصدد تعيين كلمة مرور جديدة لهويتك المسجلة.</p>
            </div>

            <form wire:submit="resetPassword" class="space-y-6">
                {{-- Field: Email/Phone (Read-only for clarity) --}}
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 mr-2 uppercase tracking-wider">الهوية الشخصية</label>
                    <input wire:model="email" type="text" readonly
                        class="w-full px-6 py-4 bg-slate-100 border-2 border-slate-200 rounded-2xl font-bold text-slate-400 cursor-not-allowed text-left"
                        dir="ltr">
                    <x-input-error :messages="$errors->get('email')" class="mr-2" />
                </div>

                {{-- Field: Password --}}
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 mr-2 uppercase tracking-wider">كلمة المرور الجديدة</label>
                    <div class="relative group">
                        <input wire:model="password" type="password" required
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-blue-600 focus:bg-white transition-all duration-300 placeholder-slate-300 font-bold"
                            placeholder="••••••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mr-2" />
                </div>

                {{-- Field: Confirm Password --}}
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 mr-2 uppercase tracking-wider">تأكيد كلمة المرور</label>
                    <div class="relative group">
                        <input wire:model="password_confirmation" type="password" required
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-blue-600 focus:bg-white transition-all duration-300 placeholder-slate-300 font-bold"
                            placeholder="••••••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mr-2" />
                </div>

                {{-- Submit Button --}}
                <button type="submit" wire:loading.attr="disabled"
                    class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-base shadow-xl shadow-slate-200 hover:bg-blue-600 hover:-translate-y-1 transition-all active:scale-[0.98] disabled:opacity-80">
                    <span wire:loading.remove>تحديث كلمة المرور والدخول 🔒</span>
                    <span wire:loading class="flex items-center justify-center gap-3">
                        <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>جاري الحفظ...</span>
                    </span>
                </button>
            </form>
        </div>
    </div>
</div>
