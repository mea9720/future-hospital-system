
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<div class="min-h-screen bg-white font-sans text-right" dir="rtl">
    
    <nav class="flex justify-between items-center px-8 py-6 max-w-7xl mx-auto">
        <div class="flex items-center gap-2">
            <span class="text-3xl">👶</span>
            <span class="text-2xl font-black text-blue-600">عيادة الأمل</span>
        </div>
        <div class="hidden md:flex gap-8 text-gray-600 font-medium">
            <a href="#services" class="hover:text-blue-600">خدماتنا</a>
            <a href="#about" class="hover:text-blue-600">عن العيادة</a>
            <a href="{{ route('login') }}" class="hover:text-blue-600 text-sm border-r pr-8">دخول الأطباء</a>
        </div>
    </nav>

    <section class="max-w-7xl mx-auto px-8 py-16 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <span class="bg-blue-50 text-blue-600 px-4 py-2 rounded-full text-sm font-bold mb-6 inline-block">
                فتحت العيادة أبوابها لاستقبال أبطالنا الصغار ✨
            </span>
            <h1 class="text-5xl lg:text-7xl font-black text-gray-900 leading-tight mb-8">
                رعاية صحية <span class="text-blue-600 italic">بلمسة حب</span> لأطفالكم
            </h1>
            <p class="text-xl text-gray-500 mb-10 leading-relaxed max-w-lg">
                نحن هنا لنجعل زيارة الطبيب تجربة ممتعة وخالية من الخوف. نوفر أحدث طرق الفحص في بيئة صديقة للطفل.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('book') }}" 
                   class="bg-blue-600 text-white px-10 py-5 rounded-2xl text-xl font-bold hover:bg-blue-700 shadow-xl shadow-blue-200 transition-all hover:-translate-y-1 text-center">
                    احجز موعد الآن 🗓️
                </a>
                <button type="button" onclick="document.getElementById('doctorModal').classList.remove('hidden');" class="bg-gray-50 text-gray-600 px-10 py-5 rounded-2xl text-xl font-bold hover:bg-gray-100 text-center transition-all">
                    عرض شاشة النداء
                </button>
            </div>
            
            <div class="mt-12 flex items-center gap-4">
                <div class="flex -space-x-4 space-x-reverse">
                    <div class="w-12 h-12 rounded-full border-4 border-white bg-yellow-400 flex items-center justify-center text-xl">🧸</div>
                    <div class="w-12 h-12 rounded-full border-4 border-white bg-blue-400 flex items-center justify-center text-xl">🎈</div>
                    <div class="w-12 h-12 rounded-full border-4 border-white bg-green-400 flex items-center justify-center text-xl">🍭</div>
                </div>
                <p class="text-sm text-gray-400 font-medium">أكثر من +500 عائلة تثق بنا شهرياً</p>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -top-20 -right-20 w-64 h-64 bg-blue-100 rounded-full blur-3xl opacity-50"></div>
            <div class="bg-blue-50 rounded-[4rem] aspect-square flex items-center justify-center overflow-hidden border-8 border-white shadow-2xl relative z-10">
                <span class="text-[12rem] animate-bounce">👩‍⚕️</span>
            </div>
            <div class="absolute -bottom-10 -left-10 bg-white p-6 rounded-3xl shadow-xl z-20 flex items-center gap-4 border border-blue-50">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center text-2xl font-bold">✓</div>
                <div>
                    <div class="font-bold text-gray-800">مواعيد متاحة اليوم</div>
                    <div class="text-xs text-gray-400 italic">احجز دورك قبل الازدحام</div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-gray-50 py-20">
        <div class="max-w-7xl mx-auto px-8 grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-4xl font-black text-blue-600 mb-2">10+</div>
                <div class="text-gray-500 font-medium">سنوات خبرة</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-black text-blue-600 mb-2">24/7</div>
                <div class="text-gray-500 font-medium">دعم طوارئ</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-black text-blue-600 mb-2">100%</div>
                <div class="text-gray-500 font-medium">رعاية آمنة</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-black text-blue-600 mb-2">5⭐</div>
                <div class="text-gray-500 font-medium">تقييم الأهل</div>
            </div>
        </div>
    </section>

    <!-- Modal اختيار الطبيب لشاشة النداء -->
    <div id="doctorModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- الخلفية الداكنة -->
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="document.getElementById('doctorModal').classList.add('hidden')"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-3xl text-right overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-100 relative">
                <div class="absolute top-0 right-0 w-full h-2 bg-gradient-to-r from-blue-400 to-blue-600"></div>
                <div class="bg-white px-6 pt-8 pb-6">
                    <div class="sm:flex sm:items-start flex-col">
                        <div class="mt-3 text-center sm:mt-0 sm:text-right w-full">
                            <h3 class="text-2xl leading-6 font-black text-gray-900 mb-4 flex items-center gap-2" id="modal-title">
                                <span>اختيار العيادة لشاشة النداء</span>
                                📺
                            </h3>
                            <div class="mt-4 relative">
                                <p class="text-sm text-gray-500 mb-5 font-medium">
                                    يرجى اختيار الطبيب من القائمة السفلية لفتح الشاشة المركزية المخصصة لمرضاه.
                                </p>
                                
                                <div class="relative">
                                    <select id="doctorSelect" class="block w-full rounded-2xl border-gray-200 text-lg py-4 px-5 focus:ring-blue-500 focus:border-blue-500 shadow-sm cursor-pointer hover:bg-gray-50 transition-colors appearance-none bg-white">
                                        <option value="" disabled selected>-- اضغط لاختيار الطبيب --</option>
                                        @foreach($doctors ?? [] as $doctor)
                                            <option value="{{ $doctor->id }}">👨‍⚕️ د. {{ $doctor->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center px-6 text-blue-600">
                                        <svg class="fill-current h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50/80 px-6 py-4 flex flex-row-reverse gap-3 rounded-b-3xl">
                    <button type="button" onclick="let docId = document.getElementById('doctorSelect').value; if(docId) { window.location.href='/screen/'+docId; } else { alert('يرجى اختيار طبيب من القائمة أولاً'); }" class="flex-1 inline-flex justify-center items-center rounded-2xl border border-transparent shadow-sm px-6 py-3.5 bg-blue-600 text-base font-bold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                        فتح شاشة العيادة
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                    </button>
                    <button type="button" onclick="document.getElementById('doctorModal').classList.add('hidden')" class="flex-1 inline-flex justify-center items-center rounded-2xl border border-gray-300 shadow-sm px-6 py-3.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-all duration-200">
                        إلغاء
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>