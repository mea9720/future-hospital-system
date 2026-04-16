<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * إرسال رمز التحقق عبر الواتساب
     */
    public function sendOTP($phone, $otp)
    {
        $message = "مرحباً بك في منصة الشفاء.\n\nرمز التحقق الخاص بك هو: $otp\n\nيرجى استخدامه لإعادة تعيين كلمة المرور الخاصة بك. الرمز صالح لمدة 15 دقيقة.";

        // تسجيل في السجلات للمعاينة الحالية
        Log::info("WhatsApp OTP sent to $phone: $otp");

        // مستقبلاً: $this->api->send($phone, $message);
        
        return true;
    }
}
