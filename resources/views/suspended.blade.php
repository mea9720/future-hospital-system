<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>حساب معلق | العيادة غير متاحة</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6">
    <div class="max-w-xl w-full bg-white rounded-[3rem] p-12 text-center border border-red-100 shadow-2xl shadow-red-50/50 relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-red-50 rounded-full opacity-50 blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-slate-100 rounded-full opacity-50 blur-3xl"></div>
        
        <div class="relative z-10">
            <div class="w-32 h-32 bg-red-50 text-red-500 rounded-[2.5rem] flex items-center justify-center mx-auto mb-8 shadow-inner shadow-red-100">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            
            <h1 class="text-3xl font-black text-slate-900 mb-4">العيادة غير متاحة حالياً</h1>
            <p class="text-slate-500 font-bold mb-8 leading-relaxed">
                عذراً، هذه العيادة متوقفة حالياً إما بسبب انتهاء صلاحية الترخيص السنوي أو لظروف إدارية مؤقتة. إذا كنت من إدارة العيادة، يرجى التواصل مع الدعم الفني بالمنصة المركزية لتجديد الترخيص.
            </p>
            
            <a href="https://clinic.maseerdev.com" class="inline-flex py-4 px-10 bg-slate-900 text-white rounded-2xl font-black hover:bg-slate-800 transition-all shadow-xl shadow-slate-200">
                العودة للمنصة الرئيسية
            </a>

            @if(request()->getHost() !== 'clinic.maseerdev.com')
            <div class="mt-8 pt-8 border-t border-slate-100">
                <a href="/login" class="text-sm font-bold text-blue-600 hover:text-blue-700 underline underline-offset-4">دخول خاص بمدير العيادة</a>
            </div>
            @endif
        </div>
    </div>
</body>
</html>
