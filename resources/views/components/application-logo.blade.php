@props(['class' => 'flex items-center gap-2', 'imgClass' => ''])

@php
    $hospital = config('app.current_hospital') ?? (auth()->check() ? auth()->user()->hospital : null);
    $logoUrl = $hospital && $hospital->logo ? asset('storage/' . $hospital->logo) : asset('images/logo.png');
@endphp

<div {{ $attributes->merge(['class' => $class]) }}>
    <img src="{{ $logoUrl }}" 
         alt="Logo" 
         class="{{ $imgClass ?: 'h-8 md:h-10' }} w-auto object-contain drop-shadow-sm transition-transform hover:scale-105 duration-300 shrink-0">
    <span class="text-lg md:text-xl font-black text-blue-600 tracking-tighter whitespace-nowrap">
        @if(config('app.current_hospital'))
            {{ config('app.current_hospital')->name }}
        @elseif(auth()->check() && auth()->user()->hospital_id && auth()->user()->hospital)
            {{ auth()->user()->hospital->name }}
        @else
            منصة الشفاء الموحدة
        @endif
    </span>
</div>