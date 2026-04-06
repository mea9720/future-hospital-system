<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 mb-8 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                إضافة ممرضة جديدة للنظام
            </h3>

            <form wire:submit.prevent="saveNurse" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">الاسم الكامل</label>
                    <input type="text" wire:model="name" class="w-full border-gray-200 rounded-2xl bg-gray-50 focus:ring-blue-500">
                    @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">البريد الإلكتروني</label>
                    <input type="email" wire:model="email" class="w-full border-gray-200 rounded-2xl bg-gray-50 focus:ring-blue-500">
                    @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">كلمة المرور</label>
                    <input type="password" wire:model="password" class="w-full border-gray-200 rounded-2xl bg-gray-50 focus:ring-blue-500">
                    @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-3">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-2xl font-bold transition shadow-lg shadow-blue-200">
                        حفظ بيانات الممرضة
                    </button>
                </div>
            </form>

            @if (session()->has('success'))
                <div class="mt-6 p-4 bg-green-50 text-green-700 rounded-2xl border border-green-100 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100">
            <div class="p-6 border-b border-gray-50">
                <h3 class="font-bold text-gray-800">قائمة الممرضات المسجلات</h3>
            </div>
            <table class="w-full text-right">
                <thead class="bg-gray-50 text-gray-500 text-sm">
                    <tr>
                        <th class="px-6 py-4">الاسم</th>
                        <th class="px-6 py-4">البريد الإلكتروني</th>
                        <th class="px-6 py-4">تاريخ الإضافة</th>
                        <th class="px-6 py-4">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($nurses as $nurse)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium">{{ $nurse->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $nurse->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-400">{{ $nurse->created_at->format('Y-m-d') }}</td>
                            <td class="px-6 py-4">
                                <button onclick="confirm('هل أنت متأكد؟') || event.stopImmediatePropagation()" 
                                        wire:click="deleteNurse({{ $nurse->id }})" 
                                        class="text-red-500 hover:text-red-700 font-bold text-sm">
                                    حذف
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">لا يوجد ممرضات مسجلات حالياً</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>