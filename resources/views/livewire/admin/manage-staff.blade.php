<div class="p-6">
    <div class="max-w-7xl mx-auto space-y-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">إدارة الموظفين (الأطباء والممرضين)</h2>

        @if (session()->has('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- نموذج إضافة موظف -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 h-fit">
                <h3 class="text-lg font-bold text-slate-700 mb-4">إضافة موظف جديد</h3>
                
                <form wire:submit="saveStaff" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">الدور الوظيفي</label>
                        <select wire:model.live="role" class="w-full rounded-xl border-slate-200">
                            <option value="doctor">طبيب</option>
                            <option value="nurse">ممرض/ة</option>
                        </select>
                        @error('role') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    @if($role === 'doctor')
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">تخصص الطبيب (القسم)</label>
                        <select wire:model.live="specialization" class="w-full rounded-xl border-slate-200">
                            <option value="">-- اختر القسم --</option>
                            <option value="العيادة العامة">العيادة العامة</option>
                            <option value="الأطفال">الأطفال</option>
                            <option value="الأسنان">الأسنان</option>
                            <option value="العيون">العيون</option>
                            <option value="النسائية">النسائية</option>
                            <option value="العظمية">العظمية</option>
                            <option value="الداخلية">الداخلية</option>
                            <option value="الأذن والأنف والحنجرة">الأذن والأنف والحنجرة</option>
                            <option value="أخرى">أخرى (إضافة تخصص جديد)</option>
                        </select>
                        @error('specialization') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    @if($is_custom)
                    <div class="animate-in fade-in slide-in-from-top-2 duration-300">
                        <label class="block text-sm font-medium text-slate-700 mb-1 font-bold text-indigo-600">اكتب التخصص الجديد</label>
                        <input type="text" wire:model="custom_specialization" class="w-full rounded-xl border-indigo-300 focus:ring-indigo-500 bg-indigo-50" placeholder="مثال: قلبية، جلدية...">
                        @error('custom_specialization') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">سنوات الخبرة</label>
                        <input type="number" wire:model="experience_years" class="w-full rounded-xl border-slate-200" placeholder="مثال: 10" min="0">
                        @error('experience_years') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    @endif

                    @if($role === 'nurse')
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">التابع للطبيب</label>
                        <select wire:model="doctor_id" class="w-full rounded-xl border-slate-200">
                            <option value="">-- اختر الطبيب --</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                            @endforeach
                        </select>
                        @error('doctor_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">الاسم الكامل</label>
                        <input type="text" wire:model="name" class="w-full rounded-xl border-slate-200" placeholder="أدخل اسم الموظف" required>
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">البريد الإلكتروني</label>
                        <input type="email" wire:model="email" class="w-full rounded-xl border-slate-200" placeholder="example@clinic.com" required>
                        @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">كلمة المرور</label>
                        <input type="password" wire:model="password" class="w-full rounded-xl border-slate-200" placeholder="••••••••" required minlength="6">
                        @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl transition-all">
                        <span wire:loading.remove wire:target="saveStaff">إضافة الموظف</span>
                        <span wire:loading wire:target="saveStaff">جاري الإضافة...</span>
                    </button>
                </form>
            </div>

            <!-- قائمة الموظفين -->
            <div class="lg:col-span-2 space-y-6">
                <!-- الأطباء -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold text-slate-700 mb-4 pb-3 border-b">قائمة الأطباء</h3>
                    
                    <div class="space-y-3">
                        @forelse($doctors as $doc)
                            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-100">
                                <div>
                                    <div class="font-bold text-slate-800">{{ $doc->name }}</div>
                                    <div class="text-sm text-slate-500">{{ $doc->email }}</div>
                                    <div class="flex gap-2 mt-1">
                                        <div class="text-xs bg-green-100 text-green-700 w-fit px-2 py-1 rounded">
                                            تخصص: {{ $doc->specialization ?? 'عام' }}
                                        </div>
                                        <div class="text-xs bg-blue-100 text-blue-700 w-fit px-2 py-1 rounded">
                                            الخبرة: {{ $doc->experience_years }} سنة
                                        </div>
                                    </div>
                                </div>
                                <button wire:click="deleteStaff({{ $doc->id }})" wire:confirm="هل أنت متأكد من حذف هذا الحساب؟" class="text-red-500 hover:text-red-700 bg-red-50 p-2 rounded-lg">
                                    حذف
                                </button>
                            </div>
                        @empty
                            <div class="text-center py-6 text-slate-500">لا يوجد أطباء بعد</div>
                        @endforelse
                    </div>
                </div>

                <!-- الممرضين -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold text-slate-700 mb-4 pb-3 border-b">قائمة التمريض</h3>
                    
                    <div class="space-y-3">
                        @forelse($nurses as $nurse)
                            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-100">
                                <div>
                                    <div class="font-bold text-slate-800">{{ $nurse->name }}</div>
                                    <div class="text-sm text-slate-500">{{ $nurse->email }}</div>
                                    <div class="text-xs mt-1 bg-indigo-100 text-indigo-700 w-fit px-2 py-1 rounded">
                                        ممرض لـ: {{ optional($nurse->doctor)->name ?? 'غير محدد' }}
                                    </div>
                                </div>
                                <button wire:click="deleteStaff({{ $nurse->id }})" wire:confirm="هل أنت متأكد من حذف هذا الحساب؟" class="text-red-500 hover:text-red-700 bg-red-50 p-2 rounded-lg">
                                    حذف
                                </button>
                            </div>
                        @empty
                            <div class="text-center py-6 text-slate-500">لا يوجد ممرضين بعد</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
