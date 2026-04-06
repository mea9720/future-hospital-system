<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // أضفنا هذا السطر
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // استخدام Auth::check() بدلاً من auth()->check() يحل مشكلة التنبيه في VS Code
        if (!Auth::check() || Auth::user()->role !== $role) {
            
            return redirect('/dashboard')->with('error', 'عذراً، لا تملك صلاحية الوصول لهذه الصفحة.');
        }

        return $next($request);
    }
}