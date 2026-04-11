<div class="p-8 bg-slate-50 min-h-screen" dir="rtl">
    <div class="max-w-7xl mx-auto">
        {{-- Header Section --}}
        <div class="mb-10 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-black text-slate-900 mb-2">إدارة حسابات المدراء</h1>
                <p class="text-slate-500 font-medium">التحكم في صلاحيات مدراء المشافي وحالاتهم الوظيفية</p>
            </div>
            <a href="{{ route('super.hospitals') }}" wire:navigate class="px-6 py-3 bg-white border border-slate-100 rounded-2xl font-black text-slate-600 hover:bg-slate-50 transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>إدارة المشافي</span>
            </a>
        </div>

        @if (session()->has('success'))
            <div class="mb-8 p-4 bg-emerald-100 text-emerald-700 rounded-2xl border border-emerald-200 flex items-center gap-3 shadow-sm animate-in fade-in slide-in-from-top-2">
                <span class="text-xl">✅</span>
                <span class="font-bold font-sans">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Admins Table --}}
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest leading-none">اسم المدير</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest leading-none">البريد الإلكتروني</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest leading-none">المشفى التابع</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest leading-none">حالة الحساب</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-400 uppercase tracking-widest leading-none text-left">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($admins as $admin)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-black">
                                        {{ mb_substr($admin->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-black text-slate-800">{{ $admin->name }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                @if($editingAdminId == $admin->id)
                                    <div class="flex items-center gap-2">
                                        <input type="email" wire:model="newEmail" class="text-xs font-bold px-4 py-2 bg-white border border-blue-500 rounded-xl outline-none focus:ring-2 focus:ring-blue-100" />
                                        <button wire:click="updateEmail" class="text-emerald-500 hover:text-emerald-700 font-black text-[10px] uppercase">حفظ</button>
                                        <button wire:click="cancelEditing" class="text-slate-400 hover:text-red-500 font-black text-[10px] uppercase">إلغاء</button>
                                    </div>
                                    @error('newEmail') <div class="text-[10px] text-red-500 font-bold mt-1">{{ $message }}</div> @enderror
                                @else
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold text-slate-500 font-sans tracking-wide">{{ $admin->email }}</span>
                                        <button wire:click="startEditing({{ $admin->id }})" class="opacity-0 group-hover:opacity-100 transition-opacity text-blue-500 hover:text-blue-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </button>
                                    </div>
                                @endif
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-slate-700">{{ $admin->hospital->name ?? 'مشفى المستقبل' }}</span>
                                    <span class="w-2 h-2 rounded-full {{ ($admin->hospital->is_active ?? true) ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                @php $isActive = $admin->is_active ?? true; @endphp
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $isActive ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-red-50 text-red-600 border-red-100' }}">
                                    {{ $isActive ? 'نشط' : 'معلق' }}
                                </span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-left">
                                <div class="flex items-center justify-end gap-3 translate-x-4">
                                    <button wire:click="toggleStatus({{ $admin->id }})" class="px-4 py-2 {{ ($admin->is_active ?? true) ? 'bg-amber-50 text-amber-600 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' }} rounded-xl font-black text-[10px] uppercase transition-all">
                                        {{ ($admin->is_active ?? true) ? 'تعليق العمل' : 'تفعيل الحساب' }}
                                    </button>
                                    <button wire:click="deleteAdmin({{ $admin->id }})" 
                                            onclick="confirm('هل أنت متأكد من حذف هذا الحساب نهائياً؟') || event.stopImmediatePropagation()"
                                            class="p-2 border border-slate-100 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-12 text-center text-slate-400 font-bold italic">لا يوجد مدراء مشافي مسجلين حالياً.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
