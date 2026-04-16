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
        <title>{{ $siteTitle }}</title>
        
        <!-- Favicon / Site Icon -->
        <link rel="icon" type="image/png" href="{{ $siteFavicon }}">
        <link rel="shortcut icon" href="{{ $siteFavicon }}">
        <link rel="apple-touch-icon" href="{{ $siteFavicon }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        @php
            // الأولوية 1: المشفى المرتبط بالدومين (عن طريق Middleware)
            // الأولوية 2: المشفى المرتبط بالمستخدم المسجل
            $hospital = config('app.current_hospital') ?? (auth()->check() ? auth()->user()->hospital : null);
            
            $primaryColor = $hospital->primary_color ?? '#2563eb';
            $secondaryColor = $hospital->secondary_color ?? '#64748b';
            $fontFamily = $hospital->font_family ?? 'Cairo';
        @endphp

        <style>
            :root {
                --primary-color: {{ $primaryColor }};
                --secondary-color: {{ $secondaryColor }};
                --font-family: '{{ $fontFamily }}', sans-serif;
            }
            body { 
                font-family: var(--font-family) !important; 
            }
            /* Override some common blue classes to use the custom primary color */
            .text-blue-600 { color: var(--primary-color) !important; }
            .bg-blue-600 { background-color: var(--primary-color) !important; }
            .border-blue-600 { border-color: var(--primary-color) !important; }
            .focus\:ring-blue-100:focus { --tw-ring-color: {{ $primaryColor }}20 !important; }
        </style>

        {{-- PWA Meta Tags --}}
        <meta name="theme-color" content="#2563eb">
        <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
        <link rel="manifest" href="/manifest.json">
        
        {{-- 1. أضف هذا السطر هنا --}}
        @livewireStyles
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            
            {{-- تأكد أن مكون التنقل يدعم الزوار، أو أحطه بشرط --}}
            @auth
                <livewire:layout.navigation />
            @endauth

            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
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
                                    // تم العثور على تحديث جديد، نقوم بتحديث الصفحة تلقائياً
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