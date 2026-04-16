<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $currentHospital = config('app.current_hospital');
        $siteName = $currentHospital ? $currentHospital->name : 'منصة الشفاء الموحدة';
        $siteFavicon = $currentHospital && $currentHospital->logo ? asset('storage/' . $currentHospital->logo) : asset('images/logo.png');
    @endphp
    <title>@yield('title') | {{ $siteName }}</title>
    <link rel="icon" type="image/png" href="{{ $siteFavicon }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">
    {{-- Header --}}
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-[50] border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <a href="/" class="flex items-center gap-3">
                @if($currentHospital && $currentHospital->logo)
                    <img src="{{ asset('storage/' . $currentHospital->logo) }}" class="w-10 h-10 object-contain bg-slate-50 rounded-xl p-1">
                @else
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-black italic shadow-lg shadow-blue-200">
                        {{ mb_substr($siteName, 0, 1, 'UTF-8') }}
                    </div>
                @endif
                <span class="text-xl font-black text-slate-900 tracking-tighter">{{ $siteName }}</span>
            </a>
            <a href="/" class="text-sm font-bold text-slate-500 hover:text-blue-600 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                العودة للرئيسية
            </a>
        </div>
    </nav>

    <main class="py-20 px-6">
        <div class="max-w-4xl mx-auto">
            @yield('content')
        </div>
    </main>

    {{-- Footer Simple --}}
    <footer class="py-12 border-t border-slate-200 text-center">
        <p class="text-xs font-bold text-slate-400 font-sans uppercase tracking-widest">Unified Healing Platform &copy; {{ date('Y') }}</p>
    </footer>
</body>
</html>
