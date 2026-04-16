@extends('layouts.static')

@section('title', 'شروط الاستخدام')

@section('content')
    <div class="bg-white rounded-[3rem] p-12 shadow-sm border border-slate-100">
        <h1 class="text-4xl font-black text-slate-900 mb-8 flex items-center gap-4">
            <span class="w-2 h-10 bg-emerald-500 rounded-full"></span>
            شروط الاستخدام
        </h1>
        
        <div class="prose prose-slate max-w-none space-y-8 text-slate-600 font-medium leading-relaxed">
            <section>
                <h2 class="text-xl font-black text-slate-800 mb-4">1. قبول الشروط</h2>
                <p>باستخدامكم لهذه المنصة، فإنكم توافقون على الالتزام بكافة الشروط والأحكام المذكورة هنا، والتي تهدف لتنظيم العلاقة بينكم وبين المنشآت الطبية المتاحة عبر النظام.</p>
            </section>

            <section>
                <h2 class="text-xl font-black text-slate-800 mb-4">2. دقة المعلومات</h2>
                <p>يتحمل المستخدم المسؤولية الكاملة عن دقة البيانات الشخصية والطبية التي يدخلها في حسابه، حيث يعتمد الأطباء على هذه المعلومات لاتخاذ قرارات طبية هامة.</p>
            </section>

            <section>
                <h2 class="text-xl font-black text-slate-800 mb-4">3. المواعيد والحجوزات</h2>
                <p>يلتزم المستخدم بالحضور في الموعد المحدد. وفي حال الرغبة في الإلغاء، يجب أن يتم ذلك قبل وقت كافٍ (حسب سياسة كل عيادة) لإتاحة الفرصة لمرضى آخرين.</p>
            </section>

            <section>
                <h2 class="text-xl font-black text-slate-800 mb-4">4. الاستخدام المقبول</h2>
                <p>يُمنع استخدام المنصة لأي أغراض غير قانونية أو محاولة اختراق النظام أو الإضرار بالمنشآت الطبية تحت طائلة المسؤولية القانونية وحظر الحساب فوراً.</p>
            </section>
        </div>
    </div>
@endsection
