<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ isset($currentHospital) ? $currentHospital->name : 'منصة الشفاء الموحدة - نظام حجز المواعد الطبي المتكامل' }}</title>
    
    <link rel="icon" type="image/png" href="{{ isset($currentHospital) && $currentHospital->logo ? asset('storage/' . $currentHospital->logo) : asset('images/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); }
        
        @php
            $primaryColor = isset($currentHospital) ? ($currentHospital->primary_color ?? '#2563eb') : '#2563eb';
            $fontFamily = isset($currentHospital) ? ($currentHospital->font_family ?? 'Cairo') : 'Cairo';
            $siteName = isset($currentHospital) ? $currentHospital->name : 'منصة الشفاء';
            $siteSubtitle = isset($currentHospital) ? 'عيادة متخصصة' : 'الرعاية الموحدة';
        @endphp

        :root {
            --primary-color: {{ $primaryColor }};
            --font-family: '{{ $fontFamily }}', sans-serif;
        }
        
        body { font-family: var(--font-family) !important; }
        .bg-blue-600 { background-color: var(--primary-color) !important; }
        .text-blue-600 { color: var(--primary-color) !important; }
        .border-blue-600 { border-color: var(--primary-color) !important; }
        .gradient-text { background: linear-gradient(135deg, var(--primary-color) 0%, #4338ca 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body class="font-sans antialiased text-right bg-slate-50 selection:bg-blue-100 overflow-x-hidden" x-data="{ open: false }">
    
    {{-- Navbar --}}
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20 md:h-28">
                <div class="flex items-center gap-3">
                    @if(isset($currentHospital) && $currentHospital->logo)
                        <img src="{{ asset('storage/' . $currentHospital->logo) }}" alt="{{ $siteName }}" class="w-12 h-12 rounded-2xl object-contain drop-shadow-sm bg-white p-1 shrink-0">
                    @else
                        <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-blue-200 italic font-black text-xl shrink-0">
                            {{ mb_substr($siteName, 0, 1, 'UTF-8') }}
                        </div>
                    @endif
                    <div class="flex flex-col">
                        <span class="text-xl md:text-2xl font-black text-slate-900 tracking-tighter leading-none">{{ $siteName }}</span>
                        <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest mt-1">{{ $siteSubtitle }}</span>
                    </div>
                </div>
                
                {{-- Desktop Links --}}
                <div class="hidden md:flex items-center gap-10 text-slate-600 font-black text-sm uppercase tracking-wide">
                    @if(!isset($currentHospital))
                        <a href="#hospitals" class="hover:text-blue-600 transition-colors">المشافي</a>
                    @endif
                    <a href="#doctors" class="hover:text-blue-600 transition-colors">نخبة الأطباء</a>
                    <a href="#how-it-works" class="hover:text-blue-600 transition-colors">كيف يعمل؟</a>
                    <a href="{{ route('login') }}" class="bg-slate-900 text-white px-10 py-4 rounded-2xl hover:bg-blue-600 shadow-2xl shadow-slate-200 transition-all hover:-translate-y-1">دخول النظام</a>
                </div>

                {{-- Mobile Menu --}}
                <div class="md:hidden flex items-center gap-4">
                    <button @click="open = !open" class="p-3 bg-slate-100 rounded-xl text-slate-800 focus:outline-none">
                        <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                        <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>
        
        <div x-show="open" x-cloak @click.away="open = false" class="md:hidden bg-white border-t border-slate-50 p-6 space-y-4">
            @if(!isset($currentHospital))
                <a href="#hospitals" @click="open = false" class="block p-4 bg-slate-50 rounded-2xl font-black text-slate-800">تصفح المشافي 🏥</a>
            @endif
            <a href="#doctors" @click="open = false" class="block p-4 bg-slate-50 rounded-2xl font-black text-slate-800">البحث عن طبيب 👨‍⚕️</a>
            <a href="{{ route('login') }}" class="block p-5 bg-blue-600 text-white rounded-2xl text-center font-black">تسجيل الدخول</a>
        </div>
    </nav>

    {{-- Hero Section --}}
    <main class="relative pt-16 md:pt-32 pb-40 overflow-hidden">
        {{-- Background Decorations --}}
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-100/40 rounded-full blur-[120px] -z-10 translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-indigo-100/40 rounded-full blur-[120px] -z-10 -translate-x-1/2 translate-y-1/2"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center gap-20">
                <div class="w-full lg:w-3/5 text-center lg:text-right">
                    <div class="inline-flex items-center gap-2 px-5 py-2 bg-white rounded-full border border-blue-50 shadow-sm mb-12 animate-in fade-in slide-in-from-top-4 duration-1000">
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest leading-none">
                            @if(isset($currentHospital))
                                عيادة طبية معتمدة عبر النظام الذكي
                            @else
                                أحدث شبكة طبية موحدة في المنطقة
                            @endif
                        </span>
                    </div>

                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-slate-800 leading-[1.6] mb-10">
                        صحتك في <br> 
                        <span class="gradient-text italic underline decoration-blue-100 underline-offset-[15px]">
                            @if(isset($currentHospital)) {{ $siteName }} @else جميع المشافي @endif
                        </span> <br> 
                        بضغطة زر واحدة
                    </h1>
                    
                    <p class="text-lg md:text-xl text-slate-500 font-medium leading-relaxed max-w-xl mx-auto lg:mx-0 mb-12 opacity-90">
                        @if(isset($currentHospital))
                            نظام حجز المواعد الطبي الذكي الخاص بنا. اختر الطبيب، واهتم بصحتك بكل بساطة بموثوقية عالية.
                        @else
                            نظام حجز المواعد الطبي الأول الذي يجمع نخبة المؤسسات الطبية في منصة واحدة. تصفح، اختر الطبيب، واهتم بصحتك بكل بساطة واحترافية.
                        @endif
                    </p>

                    <div class="flex flex-col sm:flex-row items-center gap-5 justify-center lg:justify-start">
                        <a href="{{ route('book') }}" class="group/btn w-full sm:w-auto px-8 py-5 bg-blue-600 text-white rounded-2xl text-lg font-black shadow-xl shadow-blue-200 hover:bg-blue-700 hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                            <span>ابدأ الحجز الآن</span>
                            <svg class="w-5 h-5 group-hover/btn:translate-x-[-4px] transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        </a>
                        @if(!isset($currentHospital))
                            <button onclick="document.getElementById('hospitals').scrollIntoView({behavior: 'smooth'})" class="w-full sm:w-auto px-8 py-5 bg-white text-slate-800 rounded-2xl text-lg font-black border border-slate-100 shadow-sm hover:bg-slate-50 transition-all flex items-center justify-center gap-2">
                                <span>استكشف المشافي</span>
                                <span class="text-xl">🏥</span>
                            </button>
                        @endif
                    </div>

                    <div class="mt-20 grid grid-cols-3 gap-6 pt-10 border-t border-slate-200/50 max-w-lg mx-auto lg:mx-0">
                        <div>
                            <div class="text-3xl font-black text-blue-600 tracking-tighter mb-1">{{ $hospitals->count() }}+</div>
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">مشفى معتمد</div>
                        </div>
                        <div>
                            <div class="text-3xl font-black text-blue-600 tracking-tighter mb-1">{{ $doctors->count() }}+</div>
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">طبيب استشاري</div>
                        </div>
                        <div>
                            <div class="text-3xl font-black text-blue-600 tracking-tighter mb-1">24h</div>
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">خدمة مستمرة</div>
                        </div>
                    </div>
                </div>

                <div class="w-full lg:w-2/5 relative animate-in fade-in zoom-in duration-1000 delay-300">
                    <div class="relative bg-gradient-to-br from-white to-slate-50 rounded-[5rem] p-10 border-4 border-white shadow-2xl overflow-hidden group">
                        <div class="absolute inset-0 bg-blue-600/5 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                        <div class="aspect-[4/5] flex flex-col items-center justify-center text-center gap-8 py-20 relative z-10">
                            <div class="w-40 h-40 bg-white rounded-[3rem] shadow-2xl flex items-center justify-center text-7xl animate-bounce-slow">✨</div>
                            <div>
                                <h3 class="text-3xl font-black text-slate-900 mb-2">رعاية ذكية</h3>
                                <p class="text-slate-400 font-bold px-10">نظام موحد لإدارة جميع مواعيدك الطبية وسجلك الرقمي</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    {{-- Hospitals Grid (Only show if not on a specific hospital domain) --}}
    @if(!isset($currentHospital))
        <section id="hospitals" class="py-32 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-24">
                    <span class="text-[10px] font-black tracking-[0.3em] uppercase text-blue-600 mb-6 block leading-none">The Network</span>
                    <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-6">شبكة المنشآت الطبية المعتمدة</h2>
                    <p class="text-lg text-slate-400 font-medium max-w-2xl mx-auto italic leading-relaxed">نخبة المشافي والمصحات المتصلة بنظامنا لضمان سهولة الوصول إليكم في كل مكان</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                    @foreach($hospitals as $hospital)
                        <div class="group relative bg-slate-50/50 rounded-[4rem] p-10 border border-transparent hover:bg-white hover:border-blue-100 hover:shadow-2xl hover:shadow-blue-50 transition-all duration-700 overflow-hidden flex flex-col">
                            <div class="absolute -right-20 -top-20 w-48 h-48 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-1000"></div>
                            
                            <div class="relative z-10 flex flex-col h-full">
                                <div class="w-20 h-20 bg-white rounded-[2.5rem] flex items-center justify-center text-3xl shadow-xl shadow-slate-100 border-2 border-slate-50 mb-10 group-hover:rotate-6 transition-transform">
                                    🏥
                                </div>
                                
                                <h4 class="text-2xl font-black text-slate-900 mb-3 leading-tight">{{ $hospital->name }}</h4>
                                <p class="text-slate-500 text-sm font-medium mb-10 leading-relaxed">{{ $hospital->address ?? 'تغطية واسعة في كافة المحافظات والمدن الرئيسية لضمان أسرع خدمة' }}</p>
                                
                                <div class="mt-auto">
                                    @php
                                        $hospitalLink = route('book', $hospital->id);
                                        if ($hospital->domain) {
                                            $port = request()->getPort();
                                            $portStr = ($port == 80 || $port == 443) ? '' : ':' . $port;
                                            $hospitalLink = request()->getScheme() . '://' . $hospital->domain . $portStr;
                                        }
                                    @endphp
                                    <a href="{{ $hospitalLink }}" class="w-full py-4 bg-slate-900 text-white rounded-[2rem] font-black text-xs text-center block transition-all hover:bg-blue-600">
                                        تصفح عيادات المشفى
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Top Doctors --}}
    <section id="doctors" class="py-32 bg-slate-50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-24 gap-10">
                <div class="text-right">
                    <h2 class="text-4xl md:text-6xl font-black text-slate-900 mb-6 tracking-tight">نخبة الاستشاريين</h2>
                    <p class="text-xl text-slate-400 font-medium max-w-xl italic">أفضل الأطباء الحاصلين على أعلى تقييمات من آلاف المرضى شهرياً</p>
                </div>
                <button onclick="window.location.href='/book'" class="px-10 py-5 bg-white rounded-3xl font-black text-slate-800 shadow-sm border border-slate-100 hover:bg-slate-50 transition-all">تصفح كافة الأطباء 🔍</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($doctors->take(3) as $doc)
                    <div class="bg-white rounded-[4rem] p-10 border border-white shadow-2xl shadow-slate-200/60 flex flex-col items-center text-center group transition-all hover:-translate-y-4 duration-500 relative overflow-hidden">
                        <div class="absolute inset-0 bg-blue-600/[0.02] opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        
                        <div class="w-36 h-36 bg-slate-50 rounded-[3rem] p-3 mb-10 relative border-2 border-slate-100 shadow-inner">
                            <div class="w-full h-full bg-gradient-to-br from-blue-600 to-indigo-700 rounded-[2.5rem] flex items-center justify-center text-6xl pb-2 shadow-2xl group-hover:rotate-6 transition-transform duration-500">
                                👨‍⚕️
                            </div>
                            <div class="absolute -bottom-3 right-1/2 translate-x-1/2 px-5 py-2 bg-emerald-500 text-white text-xs font-black rounded-full shadow-xl border-4 border-white whitespace-nowrap uppercase tracking-widest">
                                استشاري
                            </div>
                        </div>

                        <h3 class="text-3xl font-black text-slate-900 mb-2 leading-tight tracking-tighter">{{ $doc->name }}</h3>
                        <p class="text-blue-600 font-black text-xs uppercase tracking-[0.2em] mb-8 leading-none italic">{{ $doc->specialization ?? 'طب عام' }}</p>
                        
                        <div class="flex items-center gap-3 mb-10 py-3 px-8 bg-slate-50 rounded-full border border-slate-100 shadow-sm">
                            <span class="text-amber-400 text-xl">★</span>
                            <span class="text-slate-900 font-black text-lg">{{ number_format($doc->rating, 1) }}</span>
                            <span class="h-1.5 w-1.5 bg-slate-300 rounded-full mx-1"></span>
                            <span class="text-slate-400 text-[10px] font-black uppercase tracking-widest">{{ $doc->reviews_count }} تقييم</span>
                        </div>

                        <a href="{{ route('book', $doc->hospital_id) }}" class="w-full py-5 bg-slate-900 text-white rounded-3xl font-black text-sm hover:bg-blue-600 transition-all shadow-xl shadow-slate-200 hover:shadow-blue-200 uppercase tracking-widest">احجز موعد كشف الآن</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How it Works --}}
    <section id="how-it-works" class="py-32 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-24">
                <span class="text-[10px] font-black tracking-[0.3em] uppercase text-blue-600 mb-6 block leading-none">Process</span>
                <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-6">كيف تحصل على رعايتك؟</h2>
                <p class="text-lg text-slate-400 font-medium max-w-2xl mx-auto leading-relaxed">4 خطوات بسيطة تفصلك عن الحصول على أفضل استشارة طبية في المنطقة</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative">
                {{-- Decorative Line --}}
                <div class="hidden lg:block absolute top-1/2 left-0 right-0 h-0.5 border-t-2 border-dashed border-slate-100 -translate-y-1/2 z-0"></div>

                {{-- Step 1 --}}
                <div class="relative z-10 bg-white p-10 rounded-[3rem] border border-slate-50 shadow-xl shadow-slate-100/50 flex flex-col items-center text-center group hover:border-blue-100 transition-all">
                    <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center text-3xl font-black mb-8 group-hover:bg-blue-600 group-hover:text-white transition-all">1</div>
                    <h3 class="text-xl font-black text-slate-900 mb-4">إنشاء حساب</h3>
                    <p class="text-slate-400 text-sm font-medium leading-relaxed">سجل بياناتك مرة واحدة لتدخل عالم الرعاية الذكية</p>
                </div>

                {{-- Step 2 --}}
                <div class="relative z-10 bg-white p-10 rounded-[3rem] border border-slate-50 shadow-xl shadow-slate-100/50 flex flex-col items-center text-center group hover:border-blue-100 transition-all">
                    <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center text-3xl font-black mb-8 group-hover:bg-blue-600 group-hover:text-white transition-all">2</div>
                    <h3 class="text-xl font-black text-slate-900 mb-4">البحث والاختيار</h3>
                    <p class="text-slate-400 text-sm font-medium leading-relaxed">تصفح المشافي وقوائم الأطباء حسب تخصصك</p>
                </div>

                {{-- Step 3 --}}
                <div class="relative z-10 bg-white p-10 rounded-[3rem] border border-slate-50 shadow-xl shadow-slate-100/50 flex flex-col items-center text-center group hover:border-blue-100 transition-all">
                    <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center text-3xl font-black mb-8 group-hover:bg-blue-600 group-hover:text-white transition-all">3</div>
                    <h3 class="text-xl font-black text-slate-900 mb-4">حجز الموعد</h3>
                    <p class="text-slate-400 text-sm font-medium leading-relaxed">اختر الوقت المناسب لك بضغطة واحدة فقط</p>
                </div>

                {{-- Step 4 --}}
                <div class="relative z-10 bg-white p-10 rounded-[3rem] border border-slate-50 shadow-xl shadow-slate-100/50 flex flex-col items-center text-center group hover:border-blue-100 transition-all">
                    <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center text-3xl font-black mb-8 group-hover:bg-blue-600 group-hover:text-white transition-all">4</div>
                    <h3 class="text-xl font-black text-slate-900 mb-4">تأكيد الموعد</h3>
                    <p class="text-slate-400 text-sm font-medium leading-relaxed">احصل على رسالة واتس آب فورية ببيانات حجزك</p>
                </div>
            </div>
            
            <div class="mt-20 text-center">
                <a href="{{ route('register') }}" class="inline-flex items-center gap-3 text-blue-600 font-black tracking-widest uppercase text-xs hover:gap-5 transition-all">
                    <span>ابدأ رحلتك الآن</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-32 bg-blue-600 relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-900/10 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>

        <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
            <h2 class="text-3xl md:text-5xl font-black text-white mb-10 leading-[1.3] tracking-tight">انضم لآلاف العائلات التي تعتمد علينا لرعاية أطفالها وتلقي أفضل الخدمات الطبية</h2>
            <div class="flex flex-col sm:flex-row gap-5 justify-center">
                <a href="{{ route('register') }}" class="px-12 py-5 bg-white text-blue-600 rounded-2xl text-xl font-black shadow-2xl hover:-translate-y-2 transition-all">أنشئ حسابك كـ مريض</a>
                <a href="{{ route('login') }}" class="px-12 py-5 bg-transparent border-2 border-white/30 text-white rounded-2xl text-xl font-black hover:bg-white hover:text-blue-600 transition-all">دخول النظام</a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-20 bg-slate-950 text-white text-center">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-center gap-3 mb-10 opacity-100">
                @if(isset($currentHospital) && $currentHospital->logo)
                    <img src="{{ asset('storage/' . $currentHospital->logo) }}" alt="{{ $siteName }}" class="w-14 h-14 rounded-2xl object-contain drop-shadow-sm bg-white p-1 shrink-0">
                @else
                    <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-blue-900/50 italic font-black text-2xl shrink-0">
                        {{ mb_substr($siteName, 0, 1, 'UTF-8') }}
                    </div>
                @endif
                <div class="text-right">
                    <span class="text-2xl font-black text-white tracking-tighter leading-none block">{{ $siteName }}</span>
                    <span class="text-[10px] font-black text-blue-400 uppercase tracking-[0.3em] mt-2 block">{{ isset($currentHospital) ? 'Digital Clinic' : 'The Medical Network' }}</span>
                </div>
            </div>
            
            <p class="text-slate-500 font-bold max-w-xl mx-auto leading-relaxed text-sm mb-12">
                @if(isset($currentHospital))
                    {{ $currentHospital->custom_footer ?? 'مركز طبي متكامل لتقديم أفضل سبل الرعاية بلمسة احترافية' }}
                @else
                    نحن هنا لنغير مفهوم الرعاية الطبية التقليدي، عبر تقديم حلول تقنية ذكية تربط المريض بأفضل المنشآت الطبية في أسرع وقت ممكن.
                @endif
            </p>

            <div class="flex justify-center gap-10 mb-16 text-slate-500 font-black text-[10px] uppercase tracking-widest">
                <a href="{{ route('privacy') }}" class="hover:text-white transition-colors">سياسة الخصوصية</a>
                <a href="{{ route('terms') }}" class="hover:text-white transition-colors">شروط الاستخدام</a>
                <a href="{{ route('support') }}" class="hover:text-white transition-colors">الدعم الفني</a>
            </div>

            <div class="pt-10 border-t border-slate-900">
                <p class="text-[10px] font-black text-slate-700 tracking-[0.5em] uppercase italic">Unified Healing Platform &copy; {{ date('Y') }}</p>
            </div>
        </div>
    </footer>

    <style>
        body { font-family: 'Cairo', sans-serif; }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-30px); }
        }
        .animate-bounce-slow { animation: float 6s ease-in-out infinite; }
    </style>
</body>
</html>