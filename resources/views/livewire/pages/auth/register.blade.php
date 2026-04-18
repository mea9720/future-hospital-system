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
    public string $registrationMethod = 'phone'; 

    public function register(): void
    {
        $hospitalId = config('app.current_hospital_id');

        $rules = [
            'name' => ['required', 'string', 'max:255', 'min:3'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ];

        if ($this->registrationMethod === 'email') {
            // التحقق من الإيميل ضمن العيادة الحالية فقط
            $rules['email'] = [
                'required', 'string', 'lowercase', 'email', 'max:255', 
                'unique:users,email,NULL,id,hospital_id,' . ($hospitalId ?? 'NULL'),
                'regex:/^.+@gmail\.com$/i'
            ];
        } else {
            $rules['phone'] = ['required', 'string', 'regex:/^[0-9]{9}$/'];
        }

        $this->validate($rules, [
            'name.required' => 'الاسم مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.unique' => 'هذا البريد مسجل مسبقاً في هذه العيادة.',
            'email.regex' => 'عذراً، يجب تسجيل الحساب باستخدام بريد Gmail فقط.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.regex' => 'رقم الهاتف يجب أن يتكون من 9 أرقام.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.confirmed' => 'كلمات المرور غير متطابقة.',
        ]);

        $userData = [
            'name' => $this->name,
            'password' => Hash::make($this->password),
            'role' => 'patient',
            'hospital_id' => $hospitalId,
        ];

        $fullPhone = null;
        if ($this->registrationMethod === 'phone') {
            $fullPhone = '+963' . $this->phone;
            // التحقق من رقم الهاتف ضمن العيادة الحالية فقط
            $phoneExists = User::where('phone', $fullPhone)
                ->where('hospital_id', $hospitalId)
                ->exists();

            if ($phoneExists) {
                $this->addError('phone', 'رقم الهاتف مسجل مسبقاً في هذه العيادة.');
                return;
            }
            $userData['phone'] = $fullPhone;
        } else {
            $userData['email'] = $this->email;
        }

        $user = User::create($userData);

        Patient::create([
            'phone' => $fullPhone,
            'name' => $this->name,
            'email' => $this->registrationMethod === 'email' ? $this->email : null,
            'hospital_id' => $hospitalId,
        ]);

        event(new Registered($user));
        Auth::login($user);
        $this->redirect(route('dashboard'), navigate: true);
    }
}; ?>

<div class="lg:h-screen flex flex-col lg:flex-row font-sans bg-white overflow-hidden" dir="rtl">
    
    {{-- Decorative Side Panel --}}
    <div class="hidden lg:flex lg:w-[38%] bg-slate-950 relative overflow-hidden items-center justify-center p-16">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600/10 via-transparent to-indigo-600/10 animate-pulse"></div>
        <div class="absolute inset-0 opacity-[0.02]" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 24px 24px;"></div>

        <div class="relative z-10 w-full max-w-sm">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/5 backdrop-blur-xl rounded-xl border border-white/10 mb-10">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-black italic text-xs">H</div>
                <span class="text-white font-bold tracking-widest uppercase text-[9px]">{{ config('app.current_hospital') ? 'Digital Clinic' : 'Healing Platform' }}</span>
            </div>

            <h1 class="text-3xl md:text-4xl font-black text-white mb-6 leading-tight text-right">
                أهلاً بك في <br>
                <span class="text-blue-400">مجتمعنا الطبي</span>
            </h1>
            
            <p class="text-slate-400 text-base leading-relaxed mb-10 opacity-80 text-right">
                انضم إلينا الآن لتجربة أسرع وأذكى نظام لحجز المواعيد الطبية في المنطقة.
            </p>

            <div class="space-y-4">
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/[0.03] border border-white/[0.05]">
                    <span class="text-xl">🏥</span>
                    <div class="text-right">
                        <div class="text-white font-bold text-xs mb-1">تغطية شاملة</div>
                        <div class="text-slate-500 text-[10px] leading-normal">الوصول لأفضل المشافي والمستوصفات</div>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/[0.03] border border-white/[0.05]">
                    <span class="text-xl">👩‍⚕️</span>
                    <div class="text-right">
                        <div class="text-white font-bold text-xs mb-1">أطباء متميزون</div>
                        <div class="text-slate-500 text-[10px] leading-normal">تواصل مع أفضل الاستشاريين في كافة المجالات</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Registration Form Panel --}}
    <div class="w-full lg:w-[62%] h-full flex items-center justify-center p-6 md:p-12 lg:p-16 bg-white overflow-y-auto custom-scrollbar">
        <div class="w-full max-w-md py-12">
            
            {{-- Mobile Logo --}}
            <div class="lg:hidden flex items-center justify-center gap-2 mb-10">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-black italic">H</div>
                <span class="text-xl font-black text-slate-800">{{ config('app.current_hospital') ? config('app.current_hospital')->name : 'منصة الشفاء' }}</span>
            </div>

            <div class="mb-10 text-center lg:text-right">
                <h2 class="text-3xl font-black text-slate-900 mb-3 tracking-tight text-center lg:text-right">إنشاء حساب جديد ✨</h2>
                <p class="text-slate-500 text-sm font-medium text-center lg:text-right">قم بتعبئة بياناتك للبدء في حجز مواعيدك الطبية</p>
            </div>

            {{-- Method Selection (Matches Login Feel) --}}
            <div class="flex p-1.5 bg-slate-100 rounded-[1.25rem] mb-10">
                <button type="button" wire:click="$set('registrationMethod', 'phone')" 
                        class="flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-xl font-black text-xs transition-all {{ $registrationMethod === 'phone' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-400 hover:text-slate-600' }}">
                    <span>📱</span> <span>عبر الهاتف</span>
                </button>
                <button type="button" wire:click="$set('registrationMethod', 'email')" 
                        class="flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-xl font-black text-xs transition-all {{ $registrationMethod === 'email' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-400 hover:text-slate-600' }}">
                    <span>📧</span> <span>عبر البريد</span>
                </button>
            </div>

            <form wire:submit="register" class="space-y-6">
                <!-- Name -->
                <div class="space-y-2">
                    <label class="text-xs font-bold text-slate-500 mr-2 uppercase tracking-wider">الاسم الكامل</label>
                    <input wire:model="name" type="text" required autofocus class="w-full px-6 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-blue-600 focus:bg-white transition-all font-bold text-slate-700 shadow-sm" placeholder="أدخل اسمك الثلاثي" />
                    <x-input-error :messages="$errors->get('name')" class="mr-2" />
                </div>

                @if($registrationMethod === 'email')
                    <!-- Email -->
                    <div class="space-y-2 animate-in fade-in slide-in-from-right-2 duration-300">
                        <label class="text-xs font-bold text-slate-500 mr-2 uppercase tracking-wider">البريد الإلكتروني (Gmail)</label>
                        <input wire:model="email" type="email" required class="w-full px-6 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-blue-600 focus:bg-white transition-all font-bold text-slate-700 text-left shadow-sm" dir="ltr" placeholder="example@gmail.com" />
                        <x-input-error :messages="$errors->get('email')" class="mr-2" />
                    </div>
                @else
                    <!-- Phone Number -->
                    <div class="space-y-2 animate-in fade-in slide-in-from-left-2 duration-300">
                        <label class="text-xs font-bold text-slate-500 mr-2 uppercase tracking-wider">رقم الهاتف (الواتس آب)</label>
                        <div class="relative flex items-center">
                            <input wire:model="phone" type="tel" maxlength="9" pattern="[0-9]{9}" oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0, 9);"
                                class="w-full px-6 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-blue-600 focus:bg-white transition-all font-bold text-slate-700 text-left pr-20 shadow-sm" 
                                dir="ltr" required placeholder="9XXXXXXXX" />
                            <div class="absolute right-0 top-0 bottom-0 px-5 bg-blue-50 text-blue-600 font-black flex items-center border-l-2 border-slate-100 rounded-r-2xl" dir="ltr">+963</div>
                        </div>
                        <x-input-error :messages="$errors->get('phone')" class="mr-2" />
                    </div>
                @endif

                <!-- Passwords -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 mr-2 uppercase tracking-wider">كلمة المرور</label>
                        <input wire:model="password" type="password" required class="w-full px-6 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-blue-600 focus:bg-white transition-all font-bold placeholder-slate-200 shadow-sm" placeholder="••••••••" />
                        <x-input-error :messages="$errors->get('password')" class="mr-2" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 mr-2 uppercase tracking-wider">تأكيد الكلمة</label>
                        <input wire:model="password_confirmation" type="password" required class="w-full px-6 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-blue-600 focus:bg-white transition-all font-bold placeholder-slate-200 shadow-sm" placeholder="••••••••" />
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" wire:loading.attr="disabled" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-base shadow-xl shadow-slate-200 hover:bg-blue-600 hover:-translate-y-1 transition-all active:scale-[0.98] disabled:opacity-80">
                        <span wire:loading.remove>تأكيد إنشاء الحساب 🚀</span>
                        <span wire:loading class="flex items-center justify-center gap-3">
                            <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>جاري معالجة الطلب...</span>
                        </span>
                    </button>
                </div>

                <div class="text-center pt-8 border-t border-slate-100">
                    <p class="text-slate-400 text-[11px] font-bold mb-3 uppercase tracking-widest">لديك حساب بالفعل؟</p>
                    <a href="{{ route('login') }}" wire:navigate class="text-blue-600 font-black text-xs hover:underline uppercase tracking-wider">تسجيل الدخول الآن ✨</a>
                </div>
            </form>

            <div class="mt-16 text-center opacity-30">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.3em]">&copy; {{ date('Y') }} {{ config('app.current_hospital') ? config('app.current_hospital')->name : 'Unified Healing Portal' }}</p>
            </div>
        </div>
    </div>
</div>
