@props(['class' => 'flex items-center gap-2', 'imgClass' => ''])

<div {{ $attributes->merge(['class' => $class]) }}>
    <img src="{{ asset('images/logo.png') }}" 
         alt="Logo" 
         class="{{ $imgClass ?: 'h-8 md:h-10' }} w-auto object-contain drop-shadow-sm transition-transform hover:scale-105 duration-300 shrink-0">
    <span class="text-lg md:text-xl font-black text-blue-600 tracking-tighter whitespace-nowrap">
        @if(auth()->check() && auth()->user()->hospital_id && auth()->user()->hospital)
            {{ auth()->user()->hospital->name }}
        @else
            منصة الشفاء الموحدة
        @endif
    </span>
</div>