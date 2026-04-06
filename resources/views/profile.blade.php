<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('الملف الشخصي') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            {{-- 1. رأس الصفحة (Header Card) --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 flex flex-col md:flex-row items-center gap-6">
    <div class="relative">
        @php
            // تخصيص لون الخلفية للأفاتار بناءً على الدور
            $bgAvatar = match(auth()->user()->role) {
                'admin'  => '1e293b', // كحلي غامق
                'doctor' => '0ea5e9', // أزرق سماوي
                'nurse'  => '8b5cf6', // بنفسجي
                'patient'=> '10b981', // أخضر
                default  => '6b7280', // رمادي
            };
        @endphp

        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background={{ $bgAvatar }}&color=fff" 
             class="w-24 h-24 rounded-2xl object-cover border-4 border-gray-50 shadow-inner">
    </div>
    
    <div class="text-right flex-1">
        <h1 class="text-2xl font-black text-gray-900">{{ auth()->user()->name }}</h1>
        <div class="mt-2 flex flex-wrap gap-2">
            
            @if(auth()->user()->role == 'admin')
                <span class="px-3 py-1 bg-slate-100 text-slate-700 text-xs font-bold rounded-full border border-slate-200">المدير العام</span>
            
            @elseif(auth()->user()->role == 'doctor')
                <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded-full border border-blue-100">دكتور / ممارس</span>
            
            @elseif(auth()->user()->role == 'nurse')
                <span class="px-3 py-1 bg-purple-50 text-purple-700 text-xs font-bold rounded-full border border-purple-100">طاقم التمريض</span>
            
            @elseif(auth()->user()->role == 'patient')
                <span class="px-3 py-1 bg-green-50 text-green-700 text-xs font-bold rounded-full border border-green-100">مريض</span>
            @endif

            <span class="px-3 py-1 bg-green-50 text-green-600 text-xs font-bold rounded-full border border-green-100">نشط الآن</span>
        </div>
    </div>
</div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- 2. العمود الأيمن: النماذج الأساسية --}}
                <div class="lg:col-span-2 space-y-8">
                    {{-- تعديل المعلومات --}}
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <span class="w-2 h-6 bg-indigo-600 rounded-full"></span>
                            بيانات الحساب
                        </h3>
                        <div class="max-w-xl">
                            <livewire:profile.update-profile-information-form />
                        </div>
                    </div>

                    {{-- تغيير كلمة المرور --}}
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <span class="w-2 h-6 bg-red-500 rounded-full"></span>
                            الأمان وكلمة المرور
                        </h3>
                        <div class="max-w-xl">
                            <livewire:profile.update-password-form />
                        </div>
                    </div>

                    {{-- حذف الحساب (اختياري، يفضل إبقاؤه للشفافية) --}}
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-red-50">
                        <div class="max-w-xl opacity-60 hover:opacity-100 transition">
                            <livewire:profile.delete-user-form />
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</x-app-layout>