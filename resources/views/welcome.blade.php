<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>مشفى المستقبل الذكي - رعاية طبية متكاملة</title>
    
    <!-- Favicon / Site Icon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png?v=2') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo.png?v=2') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png?v=2') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    {{-- إضافة Alpine.js لضمان عمل القائمة في صفحة Blade العادية --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased text-right bg-white selection:bg-blue-100 overflow-x-hidden" x-data="{ open: false }">
    <div class="min-h-screen bg-white">
        
        {{-- Navbar --}}
        <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-50 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16 md:h-24">
                    <x-application-logo imgClass="h-12 md:h-16" />
                    
                    {{-- Desktop Links --}}
                    <div class="hidden md:flex items-center gap-8 text-gray-600 font-bold">
                        <a href="#services" class="hover:text-blue-600 transition-colors">خدماتنا</a>
                        <a href="#clinics" class="hover:text-blue-600 transition-colors">العيادات</a>
                        <a href="#about" class="hover:text-blue-600 transition-colors text-sm border-r border-gray-200 pr-8 mr-2">حولنا</a>
                        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-8 py-3 rounded-2xl hover:bg-blue-700 shadow-xl shadow-blue-100 transition-all active:scale-95">دخول</a>
                    </div>

                    {{-- Mobile Hamburger Button --}}
                    <div class="md:hidden flex items-center gap-4">
                        <a href="{{ route('login') }}" class="text-blue-600 font-black text-sm">دخول</a>
                        <button @click="open = !open" type="button" class="p-2 text-slate-600 hover:bg-slate-50 rounded-xl transition-colors outline-none focus:ring-0">
                            <svg x-show="!open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                            <svg x-show="open" x-cloak class="w-7 h-7 font-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Mobile Menu Overlay --}}
            <div x-show="open" 
                 @click.away="open = false"
                 x-transition:enter-start="opacity-0 -translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-4"
                 class="md:hidden bg-white border-t border-slate-50 shadow-2xl absolute left-0 right-0 p-6 flex flex-col gap-4 font-black text-slate-700 z-40" x-cloak>
                <a @click="open = false" href="#services" class="p-4 bg-slate-50 rounded-2xl flex items-center justify-between group active:bg-blue-50 transition-colors">
                    <span>الخدمات الطبية</span>
                    <span class="text-blue-600 opacity-30 group-active:opacity-100">🩺</span>
                </a>
                <a @click="open = false" href="#clinics" class="p-4 bg-slate-50 rounded-2xl flex items-center justify-between group active:bg-blue-50 transition-colors">
                    <span>العيادات والدكاترة</span>
                    <span class="text-blue-600 opacity-30 group-active:opacity-100">👨‍⚕️</span>
                </a>
                <a @click="open = false" href="#about" class="p-4 bg-slate-50 rounded-2xl flex items-center justify-between group active:bg-blue-50 transition-colors">
                    <span>حول المشفى</span>
                    <span class="text-blue-600 opacity-30 group-active:opacity-100">🏥</span>
                </a>
                <a href="{{ route('login') }}" class="mt-4 p-5 bg-blue-600 text-white rounded-[2rem] text-center shadow-2xl shadow-blue-200 text-xl">
                    تسجيل الدخول 👤
                </a>
            </div>
        </nav>

        {{-- Hero Section --}}
        <main class="relative pt-10 md:pt-20 pb-20 md:pb-32">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-24">
                    
                    {{-- Text Content --}}
                    <div class="w-full lg:w-1/2 text-center lg:text-right order-2 lg:order-1">
                        <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-4 py-2 rounded-full text-[10px] md:text-xs font-black mb-10 animate-pulse border border-blue-100/50 shadow-sm">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                            </span>
                            المشفى يرحب بكم الآن على مدار الساعة ✨
                        </div>
                        
                        <div class="max-w-xl mx-auto lg:mx-0">
                            <h1 class="text-3xl md:text-4xl lg:text-6xl font-black text-slate-900 leading-[1.4] mb-8">
                                رعاية طبية <span class="text-blue-600 italic underline decoration-blue-100 underline-offset-8">شاملة</span> لـلمستقبل الصحي
                            </h1>
                        </div>
                        
                        <p class="text-base md:text-lg text-slate-500 mb-10 md:mb-14 leading-[1.8] max-w-xl mx-auto lg:mx-0 font-medium opacity-90">
                            في مشفى المستقبل، نجمع بين الخبرات الطبية العريقة وأحدث التقنيات العالمية لنقدم لك ولعائلتك تجربة استشفاء آمنة واحترافية.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                            <a href="{{ route('book') }}" 
                               class="w-full sm:w-auto bg-blue-600 text-white px-10 py-5 rounded-2xl text-lg md:text-xl font-black shadow-2xl shadow-blue-200 hover:bg-blue-700 hover:-translate-y-1 transition-all flex items-center justify-center gap-2">
                                <span>احجز موعدك الآن</span>
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </a>
                            <button type="button" 
                                    onclick="document.getElementById('doctorModal').classList.remove('hidden');" 
                                    class="w-full sm:w-auto bg-slate-100/50 text-slate-600 px-10 py-5 rounded-2xl text-lg font-black hover:bg-slate-100 transition-all border border-slate-200/50">
                                شاشة النداء 📺
                            </button>
                        </div>
                        
                        <div class="mt-16 flex flex-col md:flex-row items-center gap-6 justify-center lg:justify-start pt-10 border-t border-slate-100/50">
                            <div class="flex -space-x-3 space-x-reverse">
                                <div class="w-12 h-12 rounded-2xl border-4 border-white bg-blue-600 flex items-center justify-center shadow-lg group-hover:rotate-6 transition-transform">👨‍⚕️</div>
                                <div class="w-12 h-12 rounded-2xl border-4 border-white bg-blue-400 flex items-center justify-center shadow-lg">🏥</div>
                                <div class="w-12 h-12 rounded-2xl border-4 border-white bg-blue-200 flex items-center justify-center shadow-lg group-hover:-rotate-6 transition-transform">🧬</div>
                            </div>
                            <p class="text-xs md:text-sm text-slate-400 font-black uppercase tracking-tight opacity-80">موثوق لدى آلاف المراجعين في المنطقة شهرياً</p>
                        </div>
                    </div>

                    {{-- Hero Image --}}
                    <div class="w-full lg:w-1/2 order-1 lg:order-2 relative px-4 md:px-0 mb-12 lg:mb-0">
                        <div class="absolute -top-10 lg:-top-20 -right-10 lg:-right-20 w-44 lg:w-96 h-44 lg:h-96 bg-blue-100/50 rounded-full blur-[100px] opacity-40"></div>
                        
                        <div class="relative z-10 bg-gradient-to-br from-white/90 to-blue-50/20 backdrop-blur-xl rounded-[4rem] p-8 md:p-14 border-4 border-white shadow-2xl shadow-blue-100/20">
                            <div class="aspect-square bg-white rounded-[3.5rem] flex items-center justify-center overflow-hidden relative shadow-inner group">
                                {{-- Main Logo with floating effect --}}
                                <img src="{{ asset('images/logo.png') }}" 
                                     alt="Future Hospital" 
                                     class="w-[70%] h-[70%] object-contain animate-float drop-shadow-[0_20px_50px_rgba(37,99,235,0.15)] group-hover:scale-105 transition-transform duration-1000">
                                
                                {{-- Floating Badge --}}
                                <div class="absolute bottom-8 right-6 left-6 md:right-10 md:left-10 bg-white/95 backdrop-blur-md p-5 rounded-[2.5rem] shadow-2xl border border-white flex items-center gap-5 translate-y-2">
                                    <div class="w-12 h-12 bg-emerald-500 rounded-3xl flex items-center justify-center text-white text-xl shadow-lg shadow-emerald-100">✔</div>
                                    <div class="text-right">
                                        <div class="font-black text-slate-800 text-sm md:text-lg leading-none mb-1">المواعيد متاحة</div>
                                        <div class="text-[9px] md:text-[10px] text-slate-400 font-black uppercase tracking-widest">احجز موعدك الآن</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
                </div>
            </div>
        </main>

        {{-- Stats Section --}}
        <section class="bg-slate-50 py-12 md:py-20 border-y border-slate-100">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center group border-r border-slate-200 last:border-0 pl-4">
                    <div class="text-3xl md:text-5xl font-black text-blue-600 group-hover:scale-110 transition-transform tracking-tighter mb-2">12+</div>
                    <div class="text-xs md:text-sm font-bold text-slate-500 uppercase">قسم متخصص</div>
                </div>
                <div class="text-center group border-r border-slate-200 last:border-0 pl-4 md:border-r">
                    <div class="text-3xl md:text-5xl font-black text-blue-600 group-hover:scale-110 transition-transform tracking-tighter mb-2">24/7</div>
                    <div class="text-xs md:text-sm font-bold text-slate-500 uppercase">رعاية طوارئ</div>
                </div>
                <div class="text-center group border-r border-slate-200 last:border-0 pl-4 md:border-r">
                    <div class="text-3xl md:text-5xl font-black text-blue-600 group-hover:scale-110 transition-transform tracking-tighter mb-2">100%</div>
                    <div class="text-xs md:text-sm font-bold text-slate-500 uppercase">فريق طبي مرخص</div>
                </div>
                <div class="text-center group border-r-0 pl-4">
                    <div class="text-3xl md:text-5xl font-black text-blue-600 group-hover:scale-110 transition-transform tracking-tighter mb-2">15k+</div>
                    <div class="text-xs md:text-sm font-bold text-slate-500 uppercase">حوزات ناجحة</div>
                </div>
            </div>
        </section>

        {{-- Services Section --}}
        <section id="services" class="py-24 bg-white relative overflow-hidden">
            <div class="absolute -right-20 top-0 w-64 h-64 bg-blue-50/50 rounded-full blur-3xl opacity-50"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-4">خدماتنا الطبية المتميزة</h2>
                    <p class="text-slate-500 font-bold max-w-2xl mx-auto leading-relaxed">نقدم باقة شاملة من الخدمات الطبية المصممة خصيصاً لتلبية احتياجات أطفالنا الصغار وعائلاتهم بأحدث الوسائل التكنولوجية.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    {{-- Service Card 1 --}}
                    <div class="group p-8 bg-slate-50 rounded-[2.5rem] hover:bg-blue-600 hover:-translate-y-2 transition-all duration-500">
                        <div class="w-16 h-16 bg-white text-blue-600 rounded-2xl flex items-center justify-center text-3xl shadow-sm mb-6 group-hover:rotate-6 transition-transform">🩺</div>
                        <h3 class="text-xl font-black mb-3 text-slate-900 group-hover:text-white">الفحص السريري العام</h3>
                        <p class="text-slate-500 text-sm leading-relaxed group-hover:text-blue-50">نقدم فحوصات دورية شاملة للتأكد من نمو طفلك بشكل سليم وصحي في كافة مراحل حياته.</p>
                    </div>

                    {{-- Service Card 2 --}}
                    <div class="group p-8 bg-slate-50 rounded-[2.5rem] hover:bg-blue-600 hover:-translate-y-2 transition-all duration-500 shadow-xl shadow-blue-50">
                        <div class="w-16 h-16 bg-white text-blue-600 rounded-2xl flex items-center justify-center text-3xl shadow-sm mb-6 group-hover:rotate-6 transition-transform">🧪</div>
                        <h3 class="text-xl font-black mb-3 text-slate-900 group-hover:text-white">التحاليل والمختبر</h3>
                        <p class="text-slate-500 text-sm leading-relaxed group-hover:text-blue-50">تجهيزات مخبرية متكاملة داخل المشفى لضمان دقة وسرعة النتائج من أجل تشخيص أسرع.</p>
                    </div>

                    {{-- Service Card 3 --}}
                    <div class="group p-8 bg-slate-50 rounded-[2.5rem] hover:bg-blue-600 hover:-translate-y-2 transition-all duration-500">
                        <div class="w-16 h-16 bg-white text-blue-600 rounded-2xl flex items-center justify-center text-3xl shadow-sm mb-6 group-hover:rotate-6 transition-transform">🧩</div>
                        <h3 class="text-xl font-black mb-3 text-slate-900 group-hover:text-white">النمو والسلوك</h3>
                        <p class="text-slate-500 text-sm leading-relaxed group-hover:text-blue-50">متخصصون في متابعة التطور الحركي والذهني والسلوكي للأطفال بأعلى المعايير العالمية.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Clinics & Doctors Section --}}
        <section id="clinics" class="py-24 bg-white relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-16">
                    <div class="inline-block px-4 py-1.5 bg-blue-50 text-blue-600 rounded-full text-xs font-black mb-4 uppercase tracking-widest italic">النخبة الطبية</div>
                    <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-4">عياداتنا التخصصية</h2>
                    <p class="text-slate-500 font-bold max-w-2xl mx-auto leading-relaxed">نخبة من أمهر الأطباء والاستشاريين في خدمتكم لضمان رعاية طبية متكاملة واحترافية.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        $groupedDoctors = $doctors->groupBy('specialization');
                    @endphp
                    @foreach($groupedDoctors as $specialization => $docs)
                        <a href="{{ route('book') }}" class="group bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl hover:border-blue-200 transition-all duration-500 relative overflow-hidden block cursor-pointer">
                            <div class="absolute -right-6 -top-6 w-20 h-20 bg-blue-50/50 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                            
                            <div class="relative z-10">
                                <div class="w-14 h-14 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-blue-100 mb-6 group-hover:rotate-6 transition-transform">🩺</div>
                                <h3 class="text-xl font-black text-slate-900 mb-2 italic">عيادة {{ $specialization ?? 'عامة' }}</h3>
                                <div class="space-y-3 mb-8">
                                    @foreach($docs as $doc)
                                        <div class="flex items-center gap-2">
                                            <span class="w-1.5 h-1.5 bg-blue-400 rounded-full"></span>
                                            <span class="text-slate-600 font-bold text-sm">د. {{ $doc->name }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="inline-flex items-center gap-2 text-blue-600 font-black text-sm group-hover:gap-3 transition-all">
                                    <span>احجز موعد الآن</span>
                                    <span>←</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- About Us Section --}}
        <section id="about" class="py-24 bg-slate-50 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center gap-16">
                    <div class="w-full lg:w-1/2">
                        <div class="relative group">
                            <div class="absolute -inset-4 bg-blue-100/50 rounded-[3rem] blur-2xl group-hover:bg-blue-200/50 transition-colors"></div>
                            <div class="relative bg-white p-4 rounded-[3rem] shadow-2xl border-b-8 border-blue-600">
                                <div class="aspect-video bg-slate-100 rounded-[2.5rem] flex items-center justify-center overflow-hidden text-7xl italic font-black text-blue-50/50">
                                    FUTURE HOSPITAL
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="w-full lg:w-1/2 text-center lg:text-right">
                        <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-8 items-center flex gap-2 justify-center lg:justify-start">
                            رؤية لمستقبل <span class="text-blue-600">صحي</span>
                        </h2>
                        <p class="text-xl text-slate-600 mb-8 leading-relaxed font-medium">
                            تأسس **مشفى المستقبل** ليكون الوجهة الأولى للأهالي الباحثين عن التميز والرعاية الفائقة. نحن لسنا مجرد مكان للعلاج، بل نحن مجتمع يهتم بكل تفاصيل صحة طفلك النفسية والجسدية.
                        </p>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-6 bg-white rounded-3xl border border-slate-100 shadow-sm">
                                <div class="text-blue-600 text-2xl font-black mb-2">أعلى كفاءة</div>
                                <p class="text-slate-400 text-xs font-bold leading-relaxed">طاقم طبي مختار بعناية من أفضل الكوادر الطبية.</p>
                            </div>
                            <div class="p-6 bg-white rounded-3xl border border-slate-100 shadow-sm">
                                <div class="text-blue-600 text-2xl font-black mb-2">أحدث تقنية</div>
                                <p class="text-slate-400 text-xs font-bold leading-relaxed">أنظمة رقمية متكاملة لراحة المريض وأرشفة ملفاته.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="py-12 bg-white border-t border-slate-100 text-center">
            <div class="max-w-7xl mx-auto px-4">
                <x-application-logo class="flex items-center justify-center gap-2 mb-6" />
                <p class="text-slate-400 text-sm font-medium leading-relaxed">
                    نسعى دوماً لنكون الرائدين في تقديم الرعاية الصحية الحديثة.<br>
                    نظام مشفى المستقبل الذكي &copy; {{ date('Y') }}. جميع الحقوق محفوظة.
                </p>
            </div>
        </footer>

        {{-- Doctor Selector Modal --}}
        <div id="doctorModal" class="hidden fixed inset-0 z-[100] overflow-y-auto px-4" aria-modal="true" role="dialog">
            <div class="flex items-center justify-center min-h-screen">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="document.getElementById('doctorModal').classList.add('hidden')"></div>

                <div class="bg-white rounded-[2.5rem] p-6 md:p-8 w-full max-w-lg relative z-10 shadow-2xl animate-in zoom-in-95 duration-300 border border-white">
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-3xl shadow-inner">👨‍⚕️</div>
                        <h3 class="text-2xl font-black text-slate-900">اختيار لوحة النداء</h3>
                        <p class="text-slate-400 mt-2 font-medium">يرجى تحديد العيادة المطلوبة لفتح شاشة النداء المركزية لمرضاها.</p>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="relative">
                            <select id="doctorSelect" class="block w-full appearance-none bg-slate-50 border-0 rounded-2xl py-5 px-6 font-bold text-lg text-slate-800 focus:ring-4 focus:ring-blue-100 transition-all outline-none">
                                <option value="" disabled selected>-- اختر الطبيب المختص --</option>
                                @foreach($doctors ?? [] as $doctor)
                                    <option value="{{ $doctor->id }}">👨‍⚕️ {{ $doctor->name }} ({{ $doctor->specialization }})</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute left-6 top-1/2 -translate-y-1/2 text-blue-500 font-bold">▾</div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 pt-4">
                            <button onclick="let docId = document.getElementById('doctorSelect').value; if(docId) { window.location.href='/screen/'+docId; } else { alert('يرجى اختيار طبيب أولاً'); }" 
                                    class="flex-1 bg-blue-600 text-white py-4 rounded-xl font-black shadow-xl shadow-blue-100 hover:bg-blue-700 transition-all active:scale-95">
                                فتح الشاشة الآن
                            </button>
                            <button onclick="document.getElementById('doctorModal').classList.add('hidden')" 
                                    class="flex-1 bg-slate-50 text-slate-400 py-4 rounded-xl font-bold hover:bg-slate-100 transition-all">
                                إلغاء
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }

        @keyframes bounce-slow {
            0%, 100% { transform: translateY(-5%); animation-timing-function: cubic-bezier(0.8,0,1,1); }
            50% { transform: none; animation-timing-function: cubic-bezier(0,0,0.2,1); }
        }
        .animate-bounce-slow { animation: bounce-slow 3s infinite; }
    </style>
</body>
</html>