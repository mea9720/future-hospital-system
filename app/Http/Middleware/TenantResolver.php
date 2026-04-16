<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantResolver
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $baseDomainUrl = config('app.url'); // e.g. https://clinic.maseerdev.com
        $baseHost = parse_url($baseDomainUrl, PHP_URL_HOST) ?? 'clinic.maseerdev.com';
        
        // محاولة العثور على مشفى مرتبط بهذا الدومين
        // إذا لم يكن الدومين هو الأساسي لطلبنا
        if ($host !== $baseHost && $host !== 'localhost' && $host !== '127.0.0.1') {
            $hospital = \App\Models\Hospital::where('domain', $host)->first();

            if ($hospital) {
                $isExpired = $hospital->subscription_end_date && $hospital->subscription_end_date->isPast();

                if (!$hospital->is_active || $isExpired) {
                    // إذا كان الحساب موقوفاً أو منتهياً
                    // نسمح فقط بمسارات محددة للإداري لكي يسجل الدخول ويرى التنبيه
                    $allowedPaths = ['suspended', 'login', 'logout', 'admin*', 'livewire*'];
                    if (!$request->is($allowedPaths)) {
                        return redirect('/suspended');
                    }
                }

                // تخزين هوية المشفى في الكونفيج للوصول السريع
                config(['app.current_hospital_id' => $hospital->id]);
                config(['app.current_hospital' => $hospital]);
                
                // يمكنك هنا أيضاً تغيير أي إعدادات أخرى مثل اسم الموقع
                config(['app.name' => $hospital->name]);
            }
        }

        return $next($request);
    }
}
