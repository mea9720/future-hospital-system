<?php

namespace App\Livewire\Forms;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;

class LoginForm extends Form
{
    #[Validate('required|string')]
    public string $login = '';

    #[Validate('required|string')]
    public string $password = '';

    #[Validate('boolean')]
    public bool $remember = false;

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // تحديد ما إذا كان المدخل بريداً إلكترونياً أو رقم هاتف
        $loginType = filter_var($this->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $loginValue = $this->login;

        // معالجة رقم الهاتف للمرضى بوضع الكود السوري
        if ($loginType === 'phone') {
            $cleanPhone = ltrim($this->login, '0');
            if (!str_starts_with($cleanPhone, '+963')) {
                $loginValue = '+963' . $cleanPhone;
            } else {
                $loginValue = $cleanPhone;
            }
        }

        if (! Auth::attempt([$loginType => $loginValue, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'form.login' => 'بيانات تسجيل الدخول غير صحيحة.',
            ]);
        }

        // التحقق من حالة تفعيل الحساب
        if (! Auth::user()->is_active) {
            Auth::logout();
            throw ValidationException::withMessages([
                'form.login' => 'عذراً، هذا الحساب معلق حالياً. يرجى مراجعة الإدارة.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'form.login' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->login).'|'.request()->ip());
    }
}
