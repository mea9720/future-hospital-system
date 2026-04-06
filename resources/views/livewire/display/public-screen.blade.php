<div 
    wire:poll.5s 
    class="min-h-screen bg-[#020617] flex flex-col md:flex-row text-white overflow-hidden font-sans select-none" 
    dir="rtl"
    x-data="{ time: '{{ now()->format('H:i:s') }}' }"
    x-init="setInterval(() => { time = new Date().toLocaleTimeString('ar-EG', {hour12: false}); }, 1000)"
>
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col relative border-l border-white/5 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-blue-900/20 via-[#020617] to-[#020617] overflow-hidden min-h-0">
        
        <!-- Header -->
        <header class="p-4 md:p-6 lg:p-8 flex items-center justify-between bg-white/[0.02] backdrop-blur-xl border-b border-white/5 z-20">
            <div class="flex items-center gap-4 md:gap-6">
                <div class="relative flex h-3 w-3 md:h-4 md:w-4">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 md:h-4 md:w-4 bg-blue-500"></span>
                </div>
                <div class="flex flex-col text-right">
                    <h1 class="text-lg md:text-2xl font-black tracking-tight text-white uppercase italic">لوحة النداء الآلي</h1>
                    <span class="text-sm md:text-lg text-blue-400 font-bold tracking-widest">{{ $doctorName ?? 'عيادة الكرامة' }}</span>
                </div>
            </div>
            
            <div class="px-4 py-2 bg-blue-500/10 rounded-2xl border border-blue-500/20 shadow-xl backdrop-blur-md">
                <div class="text-xl md:text-3xl font-mono font-black text-blue-100" x-text="time"></div>
            </div>
        </header>

        <!-- Current Calling Status -->
        <main class="flex-1 flex flex-col items-center justify-center p-4 md:p-8 lg:p-12 relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10 pointer-events-none"></div>
            
            @if($nowCalling)
                <div class="w-full max-w-5xl animate-in fade-in zoom-in duration-700">
                    <div class="relative group">
                        <div class="absolute -inset-2 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-[3rem] md:rounded-[5rem] blur opacity-25 group-hover:opacity-40 transition duration-1000"></div>
                        
                        <div class="relative bg-slate-900/80 backdrop-blur-3xl rounded-[3rem] md:rounded-[5rem] border border-white/10 p-8 md:p-16 lg:p-20 shadow-2xl flex flex-col items-center">
                            <span class="text-blue-400 font-black text-sm md:text-xl mb-6 md:mb-10 tracking-[0.4em] uppercase text-center drop-shadow-sm">النداء الحالي • CURRENT CALL</span>
                            
                            <!-- Large Ticket ID -->
                            <div class="relative mb-6 md:mb-12">
                                <div class="text-[min(30vh,22rem)] font-black leading-none bg-gradient-to-b from-white via-white to-blue-500 bg-clip-text text-transparent drop-shadow-[0_25px_50px_rgba(0,0,0,0.5)] italic">
                                    {{ str_pad($nowCalling->queue_number, 2, '0', STR_PAD_LEFT) }}
                                </div>
                            </div>
                            
                            <!-- Patient Name -->
                            <div class="bg-gradient-to-br from-blue-600 to-blue-800 px-6 py-4 md:px-12 md:py-8 lg:px-20 lg:py-10 rounded-[2rem] md:rounded-[3rem] shadow-[0_30px_70px_-15px_rgba(25,118,210,0.5)] border-t border-white/30 transform hover:scale-[1.02] transition-all duration-500 w-full max-w-fit border-l border-white/10">
                                <div class="text-2xl md:text-5xl lg:text-7xl font-black text-white drop-shadow-2xl text-center leading-tight">
                                    {{ $nowCalling->patient_name }} {{ $nowCalling->patient_surname }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <audio autoplay id="callingAudio">
                    <source src="{{ asset('notification.mp3') }}" type="audio/mpeg">
                </audio>
            @else
                <!-- Waiting State -->
                <div class="flex flex-col items-center gap-8 animate-pulse">
                    <div class="relative w-32 h-32 md:w-56 md:h-56">
                        <div class="absolute inset-0 rounded-full border-8 border-blue-500/5"></div>
                        <div class="absolute inset-0 rounded-full border-t-8 border-blue-600 animate-[spin_1.5s_linear_infinite]"></div>
                    </div>
                    <div class="text-2xl md:text-4xl font-black text-slate-600 tracking-[0.2em] italic">في انتظار مراجع...</div>
                </div>
            @endif
        </main>

        <!-- Marquee / Ticker -->
        <footer class="h-16 md:h-24 bg-blue-600 border-t border-white/20 flex items-center overflow-hidden z-20 shadow-[0_-10px_40px_rgba(37,99,235,0.2)]">
            <div class="bg-blue-700 h-full px-6 md:px-12 flex items-center z-30 shadow-2xl skew-x-[-15deg] -mr-4 border-l border-white/10">
                <span class="text-sm md:text-2xl font-black whitespace-nowrap skew-x-[15deg]">تـنـبـيـه</span>
            </div>
            <div class="flex-1 whitespace-nowrap overflow-hidden relative">
                <div class="inline-block animate-marquee-fast text-lg md:text-3xl font-bold text-white tracking-widest first-letter:text-4xl" dir="rtl">
                    نرجو من الإخوة المراجعين الكرام الانتظار حتى سماع النداء • يرجى تجهيز تذكرة الحجز • نأسف لأي تأخير خارج عن إرادتنا • مركزنا يتمنى لكم الشفاء العاجل والسعادة الدائمة • 
                </div>
            </div>
        </footer>
    </div>

    <!-- Sidebar Queue -->
    <aside class="w-full md:w-[350px] lg:w-[420px] bg-[#020617] p-6 md:p-8 flex flex-col border-r border-white/5 h-1/2 md:h-full z-10">
        <div class="flex items-center justify-between mb-8 pb-6 border-b border-white/10">
            <div class="flex flex-col">
                <span class="text-xl md:text-2xl font-black text-white">قائمة الانتظار</span>
                <span class="text-[10px] md:text-xs text-slate-500 font-mono tracking-widest uppercase mt-1">Next in Line</span>
            </div>
            <div class="bg-blue-500/10 text-blue-400 px-4 py-1.5 rounded-xl text-xs md:text-sm font-black border border-blue-500/20 glass">
                {{ count($upcoming) }} مرضى
            </div>
        </div>

        <div class="flex-grow flex flex-col gap-4 md:gap-6 overflow-y-auto pr-2 custom-scrollbar">
            @forelse($upcoming as $next)
                <div class="flex items-center justify-between bg-white/[0.03] p-4 md:p-6 rounded-[2rem] border border-white/5 shadow-sm hover:bg-white/[0.06] hover:-translate-x-2 transition-all duration-500 group cursor-default">
                    <div class="flex flex-col gap-2 overflow-hidden">
                        <span class="text-lg md:text-2xl font-bold text-slate-300 group-hover:text-blue-400 transition-colors truncate">
                            {{ $next->patient_name }}
                        </span>
                        <div class="flex items-center gap-2 text-xs text-slate-500 font-bold bg-white/5 px-3 py-1 rounded-full w-fit">
                            <span class="text-blue-500">⏱</span>
                            {{ \Carbon\Carbon::parse($next->appointment_time)->format('H:i') }}
                        </div>
                    </div>
                    
                    <div class="text-2xl md:text-4xl font-black text-slate-500 font-mono bg-black/50 px-4 py-3 md:px-6 md:py-4 rounded-2xl border border-white/10 group-hover:bg-blue-600/20 group-hover:text-blue-400 group-hover:border-blue-500/30 transition-all duration-500 shadow-inner">
                        {{ str_pad($next->queue_number, 2, '0', STR_PAD_LEFT) }}
                    </div>
                </div>
            @empty
                <div class="flex-grow flex flex-col items-center justify-center opacity-30 gap-6 p-12">
                    <div class="w-16 h-16 rounded-full border-2 border-dashed border-slate-500"></div>
                    <p class="text-center font-black text-lg md:text-xl text-slate-400">لا يوجد مراجعين تاليين</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8 pt-6 border-t border-white/5 hidden md:flex flex-col gap-2">
            <div class="flex justify-between text-[10px] text-slate-600 font-black uppercase tracking-tighter">
                <span>Clinic Management System</span>
                <span>V 3.0</span>
            </div>
        </div>
    </aside>

    <style>
        @keyframes marquee-fast {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        .animate-marquee-fast {
            display: inline-block;
            animation: marquee-fast 30s linear infinite;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #0f172a; border-radius: 10px; border: 1px solid rgba(255,255,255,0.05); }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #1e293b; }

        .glass { backdrop-filter: blur(8px); }
        
        @media (max-width: 768px) {
            .animate-marquee-fast { animation-duration: 20s; }
        }
    </style>
</div>