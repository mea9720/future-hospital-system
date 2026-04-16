<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $currentHospital = config('app.current_hospital');
        $siteTitle = $currentHospital ? $currentHospital->name : 'نظام العيادة';
        $siteFavicon = $currentHospital && $currentHospital->logo ? asset('storage/' . $currentHospital->logo) : asset('images/logo.png?v=2');
    @endphp
    <title>شاشة العرض - {{ $siteTitle }}</title>
    <link rel="icon" type="image/png" href="{{ $siteFavicon }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-900 font-sans antialiased">
    {{ $slot }}
    @livewireScripts
</body>
</html>