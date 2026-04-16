@extends('layouts.static')

@section('title', 'الدعم الفني')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        {{-- Contact Info --}}
        <div class="space-y-6">
            <div class="bg-blue-600 rounded-[2.5rem] p-8 text-white shadow-xl shadow-blue-100">
                <h2 class="text-2xl font-black mb-4">تواصل معنا المباشر</h2>
                <p class="text-blue-100 font-medium mb-8 text-sm leading-relaxed">فريقنا متاح للرد على استفساراتكم التقنية وإدارة اشتراكاتكم خلال ساعات العمل الرسمية.</p>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-4 group">
                        <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center group-hover:bg-white/20 transition-all">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <span class="font-bold text-sm">support@maseerdev.com</span>
                    </div>
                    <div class="flex items-center gap-4 group">
                        <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center group-hover:bg-white/20 transition-all">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <span class="font-bold text-sm" dir="ltr">+963 (0) 900 000 000</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm">
                <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-6 italic">الأسئلة الشائعة</h3>
                <div class="space-y-4">
                    <div class="p-4 bg-slate-50 rounded-2xl">
                        <p class="font-black text-slate-800 text-xs mb-1">كيف أجدد ترخيص عيادتي؟</p>
                        <p class="text-[10px] text-slate-500 font-medium">عبر التواصل مع الدعم الفني وتزويدنا بكود العيادة.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Help Form --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-[3rem] p-10 md:p-12 shadow-sm border border-slate-100">
                <h1 class="text-3xl font-black text-slate-900 mb-2">كيف يمكننا مساعدتك اليوم؟</h1>
                <p class="text-slate-500 font-medium mb-10">يرجى تعبئة النموذج أدناه وسيقوم فريق المختصين بالرد عليك في أقرب وقت.</p>

                <livewire:public.support-form />
            </div>
        </div>
    </div>
@endsection
