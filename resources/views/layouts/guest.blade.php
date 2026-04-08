<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - حجز المواعيد</title>

        <!-- Favicon / Site Icon -->
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png?v=2') }}">
        <link rel="shortcut icon" href="{{ asset('images/logo.png?v=2') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/logo.png?v=2') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="manifest" href="/manifest.json">
        <meta name="theme-color" content="#2563eb">

        {{-- 1. إضافة الأنماط الخاصة بـ Livewire --}}
        @livewireStyles

        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-50">
        <div class="min-h-screen flex flex-col items-center pt-6 sm:pt-0">
            
            <div class="mt-10 mb-6 text-center">
                <a href="/" wire:navigate class="flex flex-col items-center gap-2">
                    <div class="p-3 bg-blue-600 rounded-2xl shadow-lg shadow-blue-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h1 class="text-2xl font-black text-gray-800 mt-2">نظام الحجز الإلكتروني</h1>
                </a>
            </div>

            <div class="w-full sm:max-w-4xl mt-6 px-6 py-8 bg-white shadow-xl shadow-gray-200/50 overflow-hidden sm:rounded-3xl border border-gray-100">
                {{ $slot }}
            </div>

            <div class="mt-8 mb-10 text-gray-400 text-sm">
                &copy; {{ date('Y') }} جميع الحقوق محفوظة للعيادة
            </div>
        </div>

        {{-- PWA Service Worker Registration --}}
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js');
                });
            }
        </script>
    </body>
</html>