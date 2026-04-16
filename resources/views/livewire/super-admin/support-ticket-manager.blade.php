<div class="p-6 sm:p-10 space-y-6" dir="rtl">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                <span class="p-3 bg-blue-600 text-white rounded-2xl shadow-lg shadow-blue-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                </span>
                صندوق تذاكر الدعم
            </h1>
            <p class="text-slate-400 text-sm font-bold mt-2 mr-1">إدارة الطلبات بنظام البريد الإلكتروني الذكي</p>
        </div>
        
        <div class="flex items-center gap-4 bg-white p-2 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl border border-emerald-50 bg-emerald-50/30">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span class="text-[10px] font-black text-emerald-700">جديد</span>
            </div>
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl border border-amber-50 bg-amber-50/30">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                <span class="text-[10px] font-black text-amber-700">قيد المعالجة</span>
            </div>
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl border border-blue-50 bg-blue-50/30">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                <span class="text-[10px] font-black text-blue-700">تمت المعالجة</span>
            </div>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="bg-emerald-500 text-white p-4 rounded-2xl flex items-center gap-3 animate-in slide-in-from-top-4 duration-500 shadow-xl shadow-emerald-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span class="font-bold text-xs">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Inbox Container --}}
    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="divide-y divide-slate-50">
            @forelse($tickets as $ticket)
                <div class="group relative flex flex-col md:flex-row items-start md:items-center gap-4 p-5 md:p-6 hover:bg-slate-50/80 transition-all cursor-pointer border-r-4 
                    {{ $ticket->status === 'closed' ? 'border-emerald-500 bg-emerald-50/5' : ($ticket->status === 'processing' ? 'border-amber-500' : 'border-blue-500 opacity-60') }}"
                    wire:click="viewTicket({{ $ticket->id }})">
                    
                    {{-- Avatar / Status Icon --}}
                    <div class="shrink-0 relative">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center font-black text-sm shadow-sm
                            {{ $ticket->status === 'closed' ? 'bg-emerald-100 text-emerald-700' : ($ticket->status === 'processing' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700') }}">
                            {{ mb_substr($ticket->name, 0, 1, 'utf-8') }}
                        </div>
                        @if($ticket->status === 'closed')
                            <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 border-2 border-white rounded-full"></span>
                        @endif
                    </div>

                    {{-- Content Section --}}
                    <div class="flex-1 min-w-0 space-y-1">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-2">
                            <h3 class="text-sm font-black text-slate-800 flex items-center gap-2">
                                {{ $ticket->name }}
                                <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-lg border border-slate-200">
                                    {{ $ticket->hospital ? $ticket->hospital->name : 'زائر خارجي' }}
                                </span>
                            </h3>
                            <span class="text-[10px] font-bold text-slate-400 shrink-0 italic">{{ $ticket->created_at->diffForHumans() }}</span>
                        </div>
                        
                        <div class="flex flex-col">
                            <span class="text-[13px] font-black text-slate-700 truncate">{{ $ticket->subject }}</span>
                            <p class="text-[12px] text-slate-400 line-clamp-1 font-medium">{{ \Illuminate\Support\Str::limit($ticket->message, 120) }}</p>
                        </div>
                    </div>

                    {{-- Actions Section (Hover) --}}
                    <div class="hidden md:flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity pr-4">
                        <button class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all" title="فتح التذكرة">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                        <button wire:click.stop="deleteTicket({{ $ticket->id }})" wire:confirm="حذف؟" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="py-24 text-center">
                    <div class="text-5xl mb-4 opacity-20">📭</div>
                    <p class="text-slate-400 font-bold">لا يوجد رسائل في صندوق الوارد</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Ticket Reader Modal --}}
    @if($selectedTicket)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-md animate-in fade-in duration-300" wire:click="closeTicket"></div>
            <div class="relative w-full max-w-3xl bg-white rounded-[3rem] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
                {{-- Toolbar --}}
                <div class="px-8 py-5 border-b border-slate-50 flex items-center justify-between bg-slate-50/50">
                    <div class="flex items-center gap-4 text-slate-500">
                        <button wire:click="closeTicket" class="hover:text-slate-800 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        </button>
                        <span class="h-4 w-px bg-slate-200"></span>
                        <div class="text-xs font-black uppercase tracking-widest flex items-center gap-2">
                             <span class="w-2 h-2 rounded-full {{ $selectedTicket->status === 'open' ? 'bg-blue-500' : ($selectedTicket->status === 'processing' ? 'bg-amber-500' : 'bg-emerald-500') }}"></span>
                             تذكرة فرعية #{{ $selectedTicket->id }}
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                         <button wire:click="deleteTicket({{ $selectedTicket->id }})" wire:confirm="حذف؟" class="w-10 h-10 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                        <button wire:click="closeTicket" class="w-10 h-10 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Message Header --}}
                <div class="p-10 pb-6 border-b border-slate-50 bg-gradient-to-b from-white to-slate-50/20">
                    <h2 class="text-2xl md:text-3xl font-black text-slate-800 mb-6 leading-tight">{{ $selectedTicket->subject }}</h2>
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-blue-600 text-white rounded-2xl flex items-center justify-center font-black text-xl shadow-lg shadow-blue-100">
                             {{ mb_substr($selectedTicket->name, 0, 1, 'utf-8') }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <h4 class="font-black text-slate-800">{{ $selectedTicket->name }}</h4>
                                <span class="text-[10px] font-bold text-slate-400 bg-white border border-slate-100 px-3 py-1 rounded-full">{{ $selectedTicket->created_at->format('Y/m/d h:i A') }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500 font-bold flex items-center gap-2">
                                <span class="text-blue-600">&lt;{{ $selectedTicket->email }}&gt;</span>
                                <span class="text-slate-300">|</span>
                                🏥 {{ $selectedTicket->hospital ? $selectedTicket->hospital->name : 'زائر غير مسجل' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Message Content --}}
                <div class="p-10 max-h-[400px] overflow-y-auto custom-scrollbar">
                    <div class="text-slate-700 leading-loose whitespace-pre-wrap font-medium text-sm md:text-base selection:bg-blue-100 italic">
                        {{ $selectedTicket->message }}
                    </div>
                </div>

                {{-- Reply/Action Area --}}
                <div class="p-8 bg-slate-50 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3 w-full md:w-auto">
                        @if($selectedTicket->status !== 'open')
                            <button wire:click="updateStatus({{ $selectedTicket->id }}, 'open')" class="w-full md:w-auto bg-blue-600 text-white px-8 py-4 rounded-2xl font-black hover:bg-blue-700 transition-all shadow-xl shadow-blue-100 flex items-center justify-center gap-3 active:scale-95 text-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                آرشفة (تمت المعالجة)
                            </button>
                        @endif
                        <button wire:click="updateStatus({{ $selectedTicket->id }}, 'processing')" class="w-full md:w-auto bg-white border border-slate-200 text-slate-600 px-8 py-4 rounded-2xl font-black hover:bg-amber-50 hover:text-amber-600 hover:border-amber-200 transition-all flex items-center justify-center gap-3 text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            إبقاء قيد المعالجة
                        </button>
                    </div>
                    <div class="text-[10px] text-slate-400 font-black tracking-widest uppercase">
                        ردا على استفسار العميل
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>