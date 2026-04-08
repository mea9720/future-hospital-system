<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ auth()->check() ? route('dashboard') : '/' }}" wire:navigate>
                        <x-application-logo />
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex gap-4">
                    @auth
                        {{-- روابط الطبيب فقط --}}
                        @if(auth()->user()->role === 'doctor')
                            <x-nav-link :href="route('doctor.dashboard')" :active="request()->routeIs('doctor.dashboard')" wire:navigate>
                                {{ __('لوحة تحكم الطبيب') }}
                            </x-nav-link>
                            <x-nav-link :href="route('doctor.manage-staff')" :active="request()->routeIs('doctor.manage-staff')" wire:navigate>
                                    {{ __('إدارة طاقم العمل') }}
                            </x-nav-link>

                            <x-nav-link :href="route('doctor.schedule')" :active="request()->routeIs('doctor.schedule')" wire:navigate>
                                      {{ __('جدولة المواعيد') }}
                            </x-nav-link>

                            <x-nav-link :href="route('doctor.patients')" :active="request()->routeIs('doctor.patients')" wire:navigate>
                                 {{ __('سجل المرضى') }}
                            </x-nav-link>
                        @endif
                        
                        {{-- روابط المدير (Admin) --}}
                        @if(auth()->user()->role === 'admin')
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" wire:navigate>
                                {{ __('لوحة إدارة المشفى') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.staff')" :active="request()->routeIs('admin.staff')" wire:navigate>
                                {{ __('إدارة الموظفين') }}
                            </x-nav-link>
                        @endif

                        {{-- روابط الممرض فقط --}}
                        @if(auth()->user()->role === 'nurse')
                            <x-nav-link :href="route('nurse.schedule')" :active="request()->routeIs('nurse.schedule')" wire:navigate>
                                {{ __('إدارة المواعيد') }}
                            </x-nav-link>
                        @endif
                        @if(auth()->user()->role === 'patient')
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                                {{ __('لوحة تحكم المريض') }}
                            </x-nav-link>
                            <x-nav-link :href="route('book')" :active="request()->routeIs('book')" wire:navigate>
                                {{ __('حجز موعد') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                                <div class="ms-1 italic text-xs text-blue-500">({{ __(auth()->user()->role) }})</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile')" wire:navigate>
                                {{ __('الملف الشخصي') }}
                            </x-dropdown-link>

                            <button wire:click="logout" class="w-full text-start">
                                <x-dropdown-link>
                                    {{ __('تسجيل الخروج') }}
                                </x-dropdown-link>
                            </button>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="space-x-4">
                        <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">دخول</a>
                        <a href="{{ route('register') }}" class="text-sm text-gray-700 underline px-4">تسجيل جديد</a>
                    </div>
                @endauth
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                @if(auth()->user()->role === 'doctor')
                    <x-responsive-nav-link :href="route('doctor.dashboard')" :active="request()->routeIs('doctor.dashboard')" wire:navigate>
                        {{ __('لوحة تحكم الطبيب') }}
                    </x-responsive-nav-link>
                        <x-nav-link :href="route('doctor.manage-staff')" :active="request()->routeIs('doctor.manage-staff')" wire:navigate>
                                    {{ __('إدارة طاقم العمل') }}
                            </x-nav-link>

                            <x-nav-link :href="route('doctor.schedule')" :active="request()->routeIs('doctor.schedule')" wire:navigate>
                                      {{ __('جدولة المواعيد') }}
                            </x-nav-link>
                    
                @endif

                @if(auth()->user()->role === 'nurse')
                    <x-responsive-nav-link :href="route('nurse.schedule')" :active="request()->routeIs('nurse.schedule')" wire:navigate>
                        {{ __('إدارة المواعيد') }}
                    </x-responsive-nav-link>
                @endif

                @if(auth()->user()->role === 'admin')
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" wire:navigate>
                        {{ __('لوحة إدارة المشفى') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.staff')" :active="request()->routeIs('admin.staff')" wire:navigate>
                        {{ __('إدارة الموظفين') }}
                    </x-responsive-nav-link>
                @endif
                @if(auth()->user()->role === 'patient')
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('لوحة تحكم المريض') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('book')" :active="request()->routeIs('book')" wire:navigate>
                        {{ __('حجز موعد') }}
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ auth()->user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ auth()->user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile')" wire:navigate>
                        {{ __('الملف الشخصي') }}
                    </x-responsive-nav-link>

                    <button wire:click="logout" class="w-full text-start">
                        <x-responsive-nav-link>
                            {{ __('تسجيل الخروج') }}
                        </x-responsive-nav-link>
                    </button>
                </div>
            @else
                <div class="px-4 space-y-2">
                    <x-responsive-nav-link :href="route('login')">دخول</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')">تسجيل جديد</x-responsive-nav-link>
                </div>
            @endauth
        </div>
    </div>
</nav>