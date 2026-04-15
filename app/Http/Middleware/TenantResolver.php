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
        $baseDomain = config('app.url'); // نطاقك الأساسي
        
        // محاولة العثور على مشفى مرتبط بهذا الدومين
        // إذا لم يكن الدومين هو الأساسي لطلبنا
        $hospital = \App\Models\Hospital::where('domain', $host)
                    ->where('is_active', true)
                    ->first();

        if ($hospital) {
            // تخزين هوية المشفى في الكونفيج للوصول السريع
            config(['app.current_hospital_id' => $hospital->id]);
            config(['app.current_hospital' => $hospital]);
            
            // يمكنك هنا أيضاً تغيير أي إعدادات أخرى مثل اسم الموقع
            config(['app.name' => $hospital->name]);
        }

        return $next($request);
    }
}
