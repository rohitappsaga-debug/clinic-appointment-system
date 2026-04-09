<div class="p-8 space-y-8">
    <div class="max-w-[1600px] mx-auto">
        <!-- Header Section -->
        <div class="flex justify-between items-end mb-8">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Queue Overview</h1>
                <p class="text-slate-500 font-medium tracking-tight">Real-time patient flow management and token monitoring.</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="relative w-80 group">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-[#6320ee] transition-colors">search</span>
                    <input class="w-full bg-white border border-slate-200 rounded-2xl pl-12 pr-4 py-3.5 text-sm font-medium focus:ring-4 focus:ring-[#6320ee]/10 focus:border-[#6320ee] transition-all shadow-sm"
                        placeholder="Find patient in queue..." />
                </div>
                <div class="flex items-center gap-3">
                    <button class="p-3.5 bg-white border border-slate-200 rounded-2xl text-slate-500 hover:text-[#6320ee] transition-all shadow-sm hover:shadow-md">
                        <span class="material-symbols-outlined">notifications</span>
                    </button>
                    <button class="p-3.5 bg-white border border-slate-200 rounded-2xl text-slate-500 hover:text-[#6320ee] transition-all shadow-sm hover:shadow-md">
                        <span class="material-symbols-outlined">settings</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-8">
            <!-- Left Panel: Serving & Waiting List -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Now Serving Hero -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 p-8 relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="bg-[#6320ee]/10 text-[#6320ee] text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">Live status</span>
                        </div>
                        <div class="flex justify-between items-end">
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-2">Currently Serving</p>
                                <div class="flex items-baseline gap-4">
                                    <h2 class="text-7xl font-black text-[#6320ee] tracking-tighter">#TK-084</h2>
                                    <h3 class="text-3xl font-black text-slate-900 tracking-tight">James Harrison</h3>
                                </div>
                                <p class="text-xs text-slate-400 font-black mt-4 flex items-center gap-2 uppercase tracking-widest">
                                    <span class="material-symbols-outlined text-lg text-[#6320ee]">timer</span>
                                    In Session: 12 mins • Room 302
                                </p>
                            </div>
                            <div class="flex items-center gap-4">
                                <button class="bg-[#6320ee] text-white px-10 py-5 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-[#6320ee]/30 transition-all hover:brightness-110 active:scale-95 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-2xl">fast_forward</span>
                                    Next Patient
                                </button>
                                <button class="p-5 bg-slate-50 border border-slate-100 rounded-2xl text-slate-400 hover:text-slate-600 transition-all hover:bg-white hover:shadow-md">
                                    <span class="material-symbols-outlined">more_vert</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Subtle background decoration -->
                    <div class="absolute -right-16 -top-16 w-64 h-64 bg-[#6320ee]/5 rounded-full blur-3xl"></div>
                </div>

                <!-- Active Waiting List -->
                <div class="space-y-6">
                    <div class="flex justify-between items-center px-2">
                        <h4 class="font-bold text-slate-800 flex items-center gap-2">
                            Active Waiting List
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        </h4>
                        <button class="text-[10px] font-black text-[#6320ee] uppercase tracking-widest hover:underline transition-all">View All</button>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 overflow-hidden">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.15em] border-b border-slate-50">
                                    <th class="py-5 px-8 text-left">Token ID</th>
                                    <th class="py-5 px-6 text-left">Patient Name</th>
                                    <th class="py-5 px-6 text-left">Status</th>
                                    <th class="py-5 px-6 text-left">Est. Wait</th>
                                    <th class="py-5 px-8 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @php
                                    $queue = [
                                        ['id' => '#TK-085', 'name' => 'Robert Downey Jr.', 'status' => 'Next Up', 'wait' => '4 mins', 'color' => 'bg-emerald-50 text-emerald-600 border-emerald-100'],
                                        ['id' => '#TK-086', 'name' => 'Scarlett Johansson', 'status' => 'Waiting', 'wait' => '12 mins', 'color' => 'bg-slate-50 text-slate-600 border-slate-100'],
                                        ['id' => '#TK-087', 'name' => 'Mark Ruffalo', 'status' => 'Priority', 'wait' => '7 mins', 'color' => 'bg-rose-50 text-rose-600 border-rose-100', 'priority' => true],
                                        ['id' => '#TK-088', 'name' => 'Chris Evans', 'status' => 'Waiting', 'wait' => '22 mins', 'color' => 'bg-slate-50 text-slate-600 border-slate-100'],
                                        ['id' => '#TK-089', 'name' => 'Elizabeth Olsen', 'status' => 'Waiting', 'wait' => '28 mins', 'color' => 'bg-slate-50 text-slate-600 border-slate-100'],
                                    ];
                                @endphp

                                @foreach($queue as $q)
                                <tr class="hover:bg-slate-50/50 transition-colors group cursor-pointer">
                                    <td class="py-5 px-8">
                                        <p class="font-black {{ isset($q['priority']) ? 'text-rose-500' : 'text-slate-700' }} group-hover:text-[#6320ee] transition-colors tracking-tight">{{ $q['id'] }}</p>
                                    </td>
                                    <td class="py-5 px-6">
                                        <div class="flex items-center gap-2">
                                            <p class="font-bold text-slate-600 uppercase text-[11px] tracking-tight">{{ $q['name'] }}</p>
                                            @if(isset($q['priority']))
                                                <span class="material-symbols-outlined text-rose-500 text-base">error</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-5 px-6">
                                        <span class="px-3 py-1 rounded-lg border {{ $q['color'] }} text-[9px] font-extrabold tracking-widest uppercase">
                                            {{ $q['status'] }}
                                        </span>
                                    </td>
                                    <td class="py-5 px-6">
                                        <p class="text-xs font-black text-slate-500 tracking-tight">{{ $q['wait'] }}</p>
                                    </td>
                                    <td class="py-5 px-8 text-right">
                                        <button class="material-symbols-outlined text-slate-300 hover:text-[#6320ee] transition-colors text-lg">call_made</button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="p-4 bg-slate-50/50 flex justify-center border-t border-slate-100">
                            <span class="text-[9px] font-black text-slate-300 uppercase tracking-[0.4em]">End of current queue batch</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Stats & New Token -->
            <div class="lg:col-span-4 space-y-8 flex flex-col">
                <!-- Stats Section -->
                <div class="grid grid-cols-1 gap-4">
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-6 flex items-center justify-between group hover:border-[#6320ee]/30 transition-all cursor-pointer">
                        <div>
                            <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Total Waiting</p>
                            <h4 class="text-2xl font-black text-slate-800">12 Patients</h4>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center transition-transform group-hover:scale-110">
                            <span class="material-symbols-outlined text-2xl">group_add</span>
                        </div>
                    </div>
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-6 flex items-center justify-between group hover:border-[#6320ee]/30 transition-all cursor-pointer">
                        <div>
                            <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Avg. Wait Time</p>
                            <h4 class="text-2xl font-black text-slate-800">18 Mins</h4>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center transition-transform group-hover:scale-110">
                            <span class="material-symbols-outlined text-2xl">history</span>
                        </div>
                    </div>
                </div>

                <!-- Issue New Token Panel -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-8 flex flex-col">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 rounded-xl bg-[#6320ee]/10 text-[#6320ee] flex items-center justify-center">
                            <span class="material-symbols-outlined text-xl">confirmation_number</span>
                        </div>
                        <h4 class="font-black text-slate-900">Issue New Token</h4>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-3 block px-1">Patient Search / ID</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg">person_search</span>
                                <input class="w-full bg-slate-50 border-transparent rounded-2xl pl-10 pr-4 py-3.5 text-sm font-medium focus:ring-2 focus:ring-[#6320ee] focus:bg-white transition-all shadow-inner"
                                    placeholder="Start typing name..." />
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-3 block px-1">Service Category</label>
                            <select class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-3.5 text-sm font-black text-slate-700 focus:ring-2 focus:ring-[#6320ee] focus:bg-white transition-all appearance-none shadow-inner">
                                <option>General Consultation</option>
                                <option>Pediatrics</option>
                                <option>Cardiology</option>
                                <option>Checkup</option>
                            </select>
                        </div>

                        <div class="p-4 bg-rose-50 rounded-2xl border border-rose-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-500 flex items-center justify-center animate-pulse">
                                    <span class="material-symbols-outlined text-lg">vital_signs</span>
                                </div>
                                <div>
                                    <p class="text-[11px] font-extrabold text-rose-800 uppercase tracking-tight">Emergency Case</p>
                                    <p class="text-[9px] text-rose-600 font-medium">Jumps to top of queue</p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-500 shadow-sm"></div>
                            </label>
                        </div>

                        <button class="w-full bg-[#6320ee] text-white py-5 rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-[#6320ee]/30 transition-all hover:brightness-110 active:scale-95 flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-2xl">add_circle</span>
                            Generate Token #TK-090
                        </button>
                    </div>
                </div>

                <!-- Queue Insights -->
                <div class="bg-[#6320ee] rounded-3xl p-8 shadow-2xl shadow-[#6320ee]/40 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 transition-transform group-hover:scale-110"></div>
                    <div class="flex items-center justify-between relative z-10">
                        <div>
                            <p class="text-[9px] font-black text-white/60 uppercase tracking-widest mb-1">Queue Insights</p>
                            <h4 class="text-3xl font-black text-white">94%</h4>
                            <p class="text-[10px] text-white/80 font-medium mt-1">Efficiency score today</p>
                        </div>
                        <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center backdrop-blur-md">
                            <span class="material-symbols-outlined text-3xl text-white">bar_chart</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
