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
    public string $phone = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255', 'min:3'],
            'phone' => ['required', 'string', 'min:9', 'max:10'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required' => 'الاسم مطلوب.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.min' => 'رقم الهاتف يجب أن يتكون من 9 أرقام على الأقل.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.confirmed' => 'كلمات المرور غير متطابقة.',
        ]);

        // التعامل مع الرقم
        $cleanPhone = ltrim($this->phone, '0');
        $fullPhone = '+963' . $cleanPhone;

        if (User::where('phone', $fullPhone)->exists()) {
            $this->addError('phone', 'رقم الهاتف مسجل مسبقاً لدينا.');
            return;
        }

        $user = User::create([
            'name' => $this->name,
            'phone' => $fullPhone,
            'password' => Hash::make($this->password),
            'role' => 'patient', // إجبار الدور أن يكون مريض
        ]);

        // إنشاء أو تحديث سجل المريض
        Patient::firstOrCreate(
            ['phone' => $fullPhone],
            ['name' => $this->name]
        );

        event(new Registered($user));

        Auth::login($user);

        // توجيه لصفحة المرضى أو الرئيسية لحجز موعد
        $this->redirect('/book', navigate: true);
    }
}; ?>

<div class="max-w-md mx-auto" dir="rtl">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-black text-blue-600">إنشاء حساب جديد</h2>
        <p class="text-gray-500 mt-2">قم بإنشاء حسابك الخاص لسهولة حجز المواعيد ومتابعتها</p>
    </div>

    <form wire:submit="register" class="bg-white p-8 rounded-[2rem] shadow-xl shadow-blue-50/50 border border-blue-100">
        <!-- Name -->
        <div class="mb-5">
            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">الاسم الكامل (أو اسم المستخدم)</label>
            <input wire:model="name" id="name" type="text" class="w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition-all" required autofocus autocomplete="name" placeholder="مثال: أحمد محمد" />
            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <!-- Phone Number -->
        <div class="mb-5">
            <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">رقم الهاتف (الواتس آب)</label>
            <div class="flex relative">
                <input wire:model="phone" id="phone" type="tel" class="w-full rounded-r-xl border-gray-200 bg-gray-50 pr-4 pl-20 py-3 focus:ring-2 focus:ring-blue-500 outline-none transition-all text-left" dir="ltr" required placeholder="9X XXXX XXX" />
                <div class="absolute left-0 top-0 bottom-0 px-4 bg-blue-100 border-y border-l border-gray-200 rounded-l-xl flex items-center justify-center text-blue-800 font-bold" dir="ltr">
                    +963
                </div>
            </div>
            @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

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

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 px-4 rounded-xl transition-all shadow-lg hover:shadow-blue-500/30 flex justify-center items-center gap-2">
            <span wire:loading.remove wire:target="register">إنشاء الحساب</span>
            <span wire:loading wire:target="register">جاري الإنشاء...</span>
        </button>

        <div class="text-center mt-6">
            <a class="text-sm font-bold text-gray-500 hover:text-blue-600 transition" href="{{ route('login') }}" wire:navigate>
                لديك حساب مسبقاً؟ تسجيل الدخول
            </a>
        </div>
    </form>
</div>
