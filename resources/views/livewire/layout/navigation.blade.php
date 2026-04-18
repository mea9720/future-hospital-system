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

    public function getUnreadNotificationsProperty()
    {
        return auth()->user() ? auth()->user()->unreadNotifications : collect();
    }

    public function markAsRead($id)
    {
        if ($id === 'all') {
            auth()->user()->unreadNotifications->markAsRead();
        } else {
            auth()->user()->notifications()->findOrFail($id)->markAsRead();
        }
    }

    public function viewNotification($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        
        // التوجيه بناءً على نوع الإشعار
        if (isset($notification->data['type']) && $notification->data['type'] === 'support_ticket') {
            return $this->redirect(route('super.tickets'), navigate: true);
        }

        $user = auth()->user();
        if ($user->role === 'doctor') {
            $route = 'doctor.patients';
        } elseif ($user->role === 'nurse') {
            $route = 'nurse.schedule';
        } else {
            $route = 'book';
        }
        
        return $this->redirect(route($route), navigate: true);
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
                        {{-- روابط المشرف العام --}}
                        @if(auth()->user()->role === 'super_admin')
                            <x-nav-link :href="route('super.hospitals')" :active="request()->routeIs('super.hospitals')" wire:navigate>
                                {{ __('إدارة المشافي') }}
                            </x-nav-link>
                            <x-nav-link :href="route('super.doctors')" :active="request()->routeIs('super.doctors')" wire:navigate>
                                {{ __('دليل الأطباء') }}
                            </x-nav-link>
                            <x-nav-link :href="route('super.admins')" :active="request()->routeIs('super.admins')" wire:navigate>
                                {{ __('إدارة المدراء') }}
                            </x-nav-link>
                            <x-nav-link :href="route('super.tickets')" :active="request()->routeIs('super.tickets')" wire:navigate>
                                {{ __('تذاكر الدعم') }}
                            </x-nav-link>
                        @endif

                        {{-- روابط الطبيب فقط --}}
                        @if(auth()->user()->role === 'doctor')
                            <x-nav-link :href="route('doctor.dashboard')" :active="request()->routeIs('doctor.dashboard')" wire:navigate>
                                {{ __('لوحة تحكم الطبيب') }}
                            </x-nav-link>
                            <x-nav-link :href="route('doctor.manage-staff')" :active="request()->routeIs('doctor.manage-staff')" wire:navigate>
                                    {{ __('إدارة طاقم العمل') }}
                            </x-nav-link>
                            @if(auth()->user()->hospital && auth()->user()->hospital->type === 'dental_clinic')
                                <x-nav-link :href="route('doctor.dental-schedule')" :active="request()->routeIs('doctor.dental-schedule')" wire:navigate>
                                        {{ __('جدولة مواعيد الأسنان 🦷') }}
                                </x-nav-link>
                            @else
                                <x-nav-link :href="route('doctor.schedule')" :active="request()->routeIs('doctor.schedule')" wire:navigate>
                                        {{ __('جدولة المواعيد') }}
                                </x-nav-link>
                            @endif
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
                            <x-nav-link :href="route('admin.settings')" :active="request()->routeIs('admin.settings')" wire:navigate>
                                {{ __('إعدادات الهوية') }}
                            </x-nav-link>
                        @endif

                        {{-- روابط الممرض فقط --}}
                        @if(auth()->user()->role === 'nurse')
                            @if(auth()->user()->hospital && auth()->user()->hospital->type === 'dental_clinic')
                                <x-nav-link :href="route('nurse.dental-schedule')" :active="request()->routeIs('nurse.dental-schedule')" wire:navigate>
                                    {{ __('مواعيد العيادة 🦷') }}
                                </x-nav-link>
                            @else
                                <x-nav-link :href="route('nurse.schedule')" :active="request()->routeIs('nurse.schedule')" wire:navigate>
                                    {{ __('إدارة المواعيد') }}
                                </x-nav-link>
                            @endif
                        @endif
                        
                        @if(auth()->user()->role === 'patient')
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                                {{ __('لوحة تحكم المريض') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center gap-4">
                {{-- جرس الإشعارات --}}
                @auth
                    <div class="relative flex items-center">
                        <x-dropdown align="left" width="64">
                            <x-slot name="trigger">
                                <button class="relative p-2 text-slate-400 hover:text-blue-600 hover:bg-slate-50 rounded-xl transition-all focus:outline-none" wire:poll.30s>
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                    @if($this->unreadNotifications->count() > 0)
                                        <span class="absolute top-2.5 right-2.5 w-2.5 h-2.5 bg-red-500 border-2 border-white rounded-full"></span>
                                    @endif
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="w-80 md:w-96 bg-white overflow-hidden text-right border-0 shadow-2xl rounded-3xl" dir="rtl">
                                    {{-- Header --}}
                                    <div class="px-5 py-4 bg-slate-50/50 border-b border-slate-100 flex justify-between items-center">
                                        <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">مركز التنبيهات</span>
                                        @if($this->unreadNotifications->count() > 0)
                                            <button wire:click="markAsRead('all')" class="text-[10px] text-blue-600 hover:underline font-bold">تحديد الكل كمقروء</button>
                                        @endif
                                    </div>

                                {{-- List --}}
                                <div class="max-h-96 overflow-y-auto custom-scrollbar">
                                    @forelse($this->unreadNotifications as $notification)
                                        <div class="relative group px-4 py-4 hover:bg-blue-50/40 transition-all border-b border-gray-50 last:border-0">
                                            <div class="flex items-start gap-3">
                                                {{-- Icon --}}
                                                @if(isset($notification->data['type']) && $notification->data['type'] === 'support_ticket')
                                                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 shadow-sm border border-indigo-100 transition-transform group-hover:scale-110">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                                    </div>
                                                @else
                                                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 shadow-sm border border-blue-100 transition-transform group-hover:scale-110">
                                                        @if(isset($notification->data['doctor_name'])) ✨ @else 🗓️ @endif
                                                    </div>
                                                @endif
                                                
                                                {{-- Content --}}
                                                <div class="flex-1 min-w-0 pr-2">
                                                    <div class="flex justify-between items-start mb-1">
                                                        <h4 class="text-sm font-black text-slate-900 truncate">
                                                            @if(isset($notification->data['type']) && $notification->data['type'] === 'support_ticket')
                                                                تذكرة دعم جديدة
                                                            @else
                                                                {{ isset($notification->data['doctor_name']) ? 'توفر موعد جديد' : 'موعد جديد محجوز' }}
                                                            @endif
                                                        </h4>
                                                        <div class="flex items-center gap-2">
                                                            <span class="text-[9px] font-bold text-slate-400 shrink-0 bg-slate-100 px-1.5 py-0.5 rounded uppercase">{{ $notification->created_at->diffForHumans() }}</span>
                                                            <button wire:click="markAsRead('{{ $notification->id }}')" class="text-slate-300 hover:text-emerald-500 transition-colors" title="إخفاء">
                                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <p class="text-[13px] text-slate-600 leading-relaxed">
                                                        {{ $notification->data['message'] ?? 'يوجد تحديث جديد في جدول المواعيد' }}
                                                    </p>
                                                    
                                                    <div class="mt-3">
                                                        @if(auth()->user()->role === 'super_admin' && isset($notification->data['type']) && $notification->data['type'] === 'support_ticket')
                                                            <button wire:click="viewNotification('{{ $notification->id }}')" class="w-full py-2 bg-indigo-600 text-white text-[10px] font-black rounded-lg hover:bg-indigo-700 transition-all shadow-sm flex items-center justify-center gap-2">
                                                                <span>الانتقال لمركز الدعم</span>
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                            </button>
                                                        @elseif(auth()->user()->role === 'doctor')
                                                            <button wire:click="viewNotification('{{ $notification->id }}')" class="w-full py-2 bg-blue-600 text-white text-[10px] font-black rounded-lg hover:bg-blue-700 transition-all shadow-sm flex items-center justify-center gap-2">
                                                                <span>فتح سجل المعاينة</span>
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                            </button>
                                                        @elseif(auth()->user()->role === 'patient')
                                                            <button wire:click="viewNotification('{{ $notification->id }}')" class="w-full py-2 bg-emerald-600 text-white text-[10px] font-black rounded-lg hover:bg-emerald-700 transition-all shadow-sm flex items-center justify-center gap-2">
                                                                <span>احجز الموعد المتاح الآن</span>
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                                            </button>
                                                        @else
                                                            <button wire:click="markAsRead('{{ $notification->id }}')" class="w-full py-2 bg-slate-100 text-slate-500 text-[10px] font-black rounded-lg hover:bg-slate-200 transition-all">
                                                                تحديد كمقروء
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @empty
                                            <div class="py-12 flex flex-col items-center justify-center opacity-40 text-center">
                                                <div class="text-5xl mb-4">📭</div>
                                                <p class="text-sm font-bold text-slate-500 italic">لا توجد إشعارات حالياً</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @endauth

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div class="flex flex-col items-end">
                                <div class="flex items-center gap-2">
                                    <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name" class="font-black text-slate-800"></div>
                                    <div class="italic text-[10px] text-blue-500 bg-blue-50 px-2 py-0.5 rounded-full font-black uppercase">({{ __(auth()->user()->role) }})</div>
                                </div>
                                @if(auth()->user()->hospital_id && auth()->user()->hospital)
                                    <div class="text-[10px] font-black text-slate-400 mt-0.5 flex items-center gap-1">
                                        <span>🏥</span>
                                        <span class="truncate max-w-[150px]">{{ auth()->user()->hospital->name }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')" wire:navigate>
                            {{ __('الملف الشخصي') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <button wire:click="logout" class="w-full text-start">
                            <x-dropdown-link>
                                {{ __('تسجيل الخروج') }}
                            </x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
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

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                @if(auth()->user()->role === 'doctor')
                    <x-responsive-nav-link :href="route('doctor.dashboard')" :active="request()->routeIs('doctor.dashboard')" wire:navigate>
                        {{ __('لوحة تحكم الطبيب') }}
                    </x-responsive-nav-link>
                @endif
                @if(auth()->user()->role === 'nurse')
                    <x-responsive-nav-link :href="route('nurse.schedule')" :active="request()->routeIs('nurse.schedule')" wire:navigate>
                        {{ __('إدارة المواعيد') }}
                    </x-responsive-nav-link>
                @endif
                @if(auth()->user()->role === 'patient')
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('لوحة تحكم المريض') }}
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                <div class="font-medium text-sm text-gray-500">{{ auth()->user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile')" wire:navigate>
                    {{ __('الملف الشخصي') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <button wire:click="logout" class="w-full text-start">
                    <x-responsive-nav-link>
                        {{ __('تسجيل الخروج') }}
                    </x-responsive-nav-link>
                </button>
            </div>
        </div>
    </div>
</nav>