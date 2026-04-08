<?php

use App\Models\User;
use App\Models\Patient;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $registrationMethod = 'phone'; // الافتراضي هو الهاتف

    public function register(): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:255', 'min:3'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ];

        if ($this->registrationMethod === 'email') {
            $rules['email'] = ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class, 'regex:/^.+@gmail\.com$/i'];
        } else {
            $rules['phone'] = ['required', 'string', 'regex:/^[0-9]{9}$/'];
        }

        $this->validate($rules, [
            'name.required' => 'الاسم مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.unique' => 'هذا البريد مسجل مسبقاً لدينا.',
            'email.regex' => 'عذراً، يجب تسجيل الحساب باستخدام بريد Gmail فقط (example@gmail.com).',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.regex' => 'رقم الهاتف يجب أن يتكون من 9 أرقام فقط.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.confirmed' => 'كلمات المرور غير متطابقة.',
        ]);

        $userData = [
            'name' => $this->name,
            'password' => Hash::make($this->password),
            'role' => 'patient',
        ];

        $fullPhone = null;
        if ($this->registrationMethod === 'phone') {
            $fullPhone = '+963' . $this->phone;
            if (User::where('phone', $fullPhone)->exists()) {
                $this->addError('phone', 'رقم الهاتف مسجل مسبقاً لدينا.');
                return;
            }
            $userData['phone'] = $fullPhone;
        } else {
            $userData['email'] = $this->email;
        }

        $user = User::create($userData);

        // إنشاء أو تحديث سجل المريض
        Patient::create([
            'phone' => $fullPhone,
            'name' => $this->name,
            'email' => $this->registrationMethod === 'email' ? $this->email : null,
        ]);

        event(new Registered($user));

        Auth::login($user);

        $this->redirect('/book', navigate: true);
    }
}; ?>

<div class="max-w-md mx-auto" dir="rtl">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-black text-blue-600">إنشاء حساب جديد</h2>
        <p class="text-gray-500 mt-2">اختر الطريقة الأنسب لك لإنشاء حسابك الطبي</p>
    </div>

    {{-- Toggle Method --}}
    <div class="flex p-1 bg-gray-100 rounded-2xl mb-6 shadow-inner">
        <button type="button" @click="$wire.set('registrationMethod', 'phone')" 
                :class="$wire.registrationMethod === 'phone' ? 'bg-white text-blue-600 shadow-md' : 'text-gray-400'"
                class="flex-1 py-3 rounded-xl font-black transition-all flex items-center justify-center gap-2">
            <span>📱</span> <span>رقم الهاتف</span>
        </button>
        <button type="button" @click="$wire.set('registrationMethod', 'email')" 
                :class="$wire.registrationMethod === 'email' ? 'bg-white text-blue-600 shadow-md' : 'text-gray-400'"
                class="flex-1 py-3 rounded-xl font-black transition-all flex items-center justify-center gap-2 text-sm">
            <span>📧</span> <span>البريد الإلكتروني</span>
        </button>
    </div>

    <form wire:submit="register" class="bg-white p-8 rounded-[2rem] shadow-xl shadow-blue-50/50 border border-blue-100">
        <!-- Name -->
        <div class="mb-5">
            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">الاسم الكامل</label>
            <input wire:model="name" id="name" type="text" class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition-all" required autofocus autocomplete="name" placeholder="مثال: أحمد محمد" />
            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        @if($registrationMethod === 'email')
            <!-- Email -->
            <div class="mb-5 animate-in fade-in slide-in-from-right-4 duration-300">
                <label for="email" class="block text-sm font-bold text-gray-700 mb-2">البريد الإلكتروني</label>
                <input wire:model="email" id="email" type="email" class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition-all text-left" dir="ltr" required placeholder="example@mail.com" />
                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        @else
            <!-- Phone Number -->
            <div class="mb-5 animate-in fade-in slide-in-from-left-4 duration-300">
                <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">رقم الهاتف (الواتس آب)</label>
                <div class="flex relative">
                    <input wire:model="phone" id="phone" type="tel" maxlength="9" pattern="[0-9]{9}"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0, 9);"
                        class="w-full rounded-xl border-gray-200 bg-gray-50 pr-4 pl-20 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition-all text-left" 
                        dir="ltr" required placeholder="9X XXXX XXX" />
                    <div class="absolute left-0 top-0 bottom-0 px-4 bg-blue-100 border-y border-l border-gray-200 rounded-l-xl flex items-center justify-center text-blue-800 font-bold" dir="ltr">
                        +963
                    </div>
                </div>
                @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        @endif

        <!-- Password -->
        <div class="mb-5">
            <label for="password" class="block text-sm font-bold text-gray-700 mb-2">كلمة المرور</label>
            <input wire:model="password" id="password" type="password" class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition-all" required autocomplete="new-password" placeholder="••••••••" />
            @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">تأكيد كلمة المرور</label>
            <input wire:model="password_confirmation" id="password_confirmation" type="password" class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition-all" required autocomplete="new-password" placeholder="••••••••" />
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-4 rounded-xl transition-all shadow-lg hover:shadow-blue-500/30 flex justify-center items-center gap-2 group">
            <span wire:loading.remove wire:target="register">إنشاء الحساب</span>
            <span wire:loading wire:target="register">جاري الإنشاء...</span>
            <svg wire:loading.remove class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>

        <div class="text-center mt-6">
            <a class="text-sm font-bold text-gray-500 hover:text-blue-600 transition" href="{{ route('login') }}" wire:navigate>
                لديك حساب مسبقاً؟ تسجيل الدخول
            </a>
        </div>
    </form>
</div>

