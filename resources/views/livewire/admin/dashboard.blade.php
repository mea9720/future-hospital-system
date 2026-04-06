



<div class="p-6">
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- ترحيب -->
        <div class="bg-indigo-600 rounded-2xl p-6 text-white shadow-lg shadow-indigo-200">
            <h2 class="text-2xl font-bold mb-2">مرحباً بك في لوحة تحكم المشفى</h2>
            <p class="text-indigo-100">تحكم شامل في الطاقم الطبي والمواعيد من مكان واحد.</p>
        </div>

        <!-- إحصائيات -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:border-indigo-300 transition-colors">
                <div class="text-slate-500 text-sm font-medium mb-1">إجمالي الأطباء</div>
                <div class="text-4xl font-bold text-slate-800">{{ $totalDoctors }}</div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:border-indigo-300 transition-colors">
                <div class="text-slate-500 text-sm font-medium mb-1">إجمالي التمريض</div>
                <div class="text-4xl font-bold text-slate-800">{{ $totalNurses }}</div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:border-indigo-300 transition-colors">
                <div class="text-slate-500 text-sm font-medium mb-1">مواعيد اليوم الكلية</div>
                <div class="text-4xl font-bold text-slate-800">{{ $totalPatientsToday }}</div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:border-indigo-300 transition-colors">
                <div class="text-slate-500 text-sm font-medium mb-1">مرضى قيد الانتظار حالياً</div>
                <div class="text-4xl font-bold text-slate-800">{{ $upcomingAppointments }}</div>
            </div>
        </div>

        <!-- أزرار الإجراءات السريعة -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
            <a href="{{ route('admin.staff') }}" class="block p-6 bg-white border border-slate-100 rounded-2xl shadow-sm hover:shadow-md transition-all group">
                <h3 class="text-xl font-bold text-indigo-700 mb-2 group-hover:text-indigo-800">🧑‍⚕️ إدارة الموظفين</h3>
                <p class="text-slate-600">إضافة أو حذف وتعديل بيانات الأطباء وطاقم التمريض وتوزيع المهام.</p>
            </a>
            
            <a href="#" class="block p-6 bg-white border border-slate-100 rounded-2xl shadow-sm hover:shadow-md transition-all opacity-50 cursor-not-allowed">
                <h3 class="text-xl font-bold text-indigo-700 mb-2">📊 تقارير المشفى (قريباً)</h3>
                <p class="text-slate-600">مشاهدة الإحصائيات الشاملة وتحميل التقارير اليومية والشهرية للعيادات.</p>
            </a>
        </div>
    </div>
</div>
