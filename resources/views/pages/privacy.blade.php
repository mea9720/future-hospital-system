@extends('layouts.static')

@section('title', 'سياسة الخصوصية')

@section('content')
    <div class="bg-white rounded-[3rem] p-12 shadow-sm border border-slate-100">
        <h1 class="text-4xl font-black text-slate-900 mb-8 flex items-center gap-4">
            <span class="w-2 h-10 bg-blue-600 rounded-full"></span>
            سياسة الخصوصية
        </h1>
        
        <div class="prose prose-slate max-w-none space-y-8 text-slate-600 font-medium leading-relaxed">
            <section>
                <h2 class="text-xl font-black text-slate-800 mb-4">1. جمع المعلومات</h2>
                <p>نحن نقوم بجمع المعلومات الضرورية فقط لتقديم خدمة طبية متميزة، بما في ذلك بيانات التعريف الشخصية، أرقام التواصل، والسجلات الطبية التي يتم رفعها من قبلكم أو من قبل أطبائكم.</p>
            </section>

            <section>
                <h2 class="text-xl font-black text-slate-800 mb-4">2. حماية البيانات</h2>
                <p>تعتبر خصوصية بياناتكم أولويتنا القصوى، حيث نستخدم تقنيات التشفير المتقدمة (SSL) وبروتوكولات الأمان الصارمة لضمان عدم وصول أي طرف غير مصرح له إلى ملفاتكم الطبية.</p>
            </section>

            <section>
                <h2 class="text-xl font-black text-slate-800 mb-4">3. مشاركة المعلومات</h2>
                <p>لا نقوم ببيع أو تأجير بياناتكم الشخصية لأطراف ثالثة. تتم مشاركة البيانات فقط مع المنشأة الطبية التي اخترتم التعامل معها لضمان سير العملية العلاجية بشكل صحيح.</p>
            </section>

            <section>
                <h2 class="text-xl font-black text-slate-800 mb-4">4. حقوق المستخدم</h2>
                <p>يحق لكم في أي وقت طلب نسخة من بياناتكم المخزنة لدينا، أو طلب تعديلها أو حذفها بما يتوافق مع القوانين الطبية المعمول بها في تنظيم السجلات الصحية.</p>
            </section>
        </div>
    </div>
@endsection
