<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $currentHospital = config('app.current_hospital');
            $siteTitle = $currentHospital ? $currentHospital->name : config('app.name', 'منصة الشفاء الموحدة');
            $siteFavicon = $currentHospital && $currentHospital->logo ? asset('storage/' . $currentHospital->logo) : asset('images/logo.png?v=2');
        @endphp
        <title>{{ $siteTitle }} - بوابة الوصول</title>

        <!-- Favicon / Site Icon -->
        <link rel="icon" type="image/png" href="{{ $siteFavicon }}">
        <link rel="shortcut icon" href="{{ $siteFavicon }}">
        <link rel="apple-touch-icon" href="{{ $siteFavicon }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="manifest" href="/manifest.json">
        <meta name="theme-color" content="#2563eb">

        @php
            // الأولوية للمشفى المرتبط بالدومين للسماح بالـ Branding قبل تسجيل الدخول
            $hospital = config('app.current_hospital') ?? (auth()->check() ? auth()->user()->hospital : null);
            $primaryColor = $hospital->primary_color ?? '#2563eb';
            $fontFamily = $hospital->font_family ?? 'Cairo';
        @endphp

        <style>
            :root {
                --primary-color: {{ $primaryColor }};
                --font-family: '{{ $fontFamily }}', sans-serif;
            }
            body { font-family: var(--font-family) !important; }
            .bg-blue-600 { background-color: var(--primary-color) !important; }
            .text-blue-600 { color: var(--primary-color) !important; }
        </style>

        {{-- 1. إضافة الأنماط الخاصة بـ Livewire --}}
        @livewireStyles

        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-white">
        <div class="min-h-screen">
            {{ $slot }}
        </div>

        {{-- PWA Service Worker Registration --}}
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js').then(reg => {
                        reg.onupdatefound = () => {
                            const installingWorker = reg.installing;
                            installingWorker.onstatechange = () => {
                                if (installingWorker.state === 'installed' && navigator.serviceWorker.controller) {
                                    window.location.reload();
                                }
                            };
                        };
                    });
                });
            }
        </script>
    </body>
</html>