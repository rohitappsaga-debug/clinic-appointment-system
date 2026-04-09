<div class="max-w-5xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="flex items-end justify-between">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">My Queue</h1>
            <p class="text-slate-500 mt-1">Manage your daily patient flow and consultations</p>
        </div>
        <button class="bg-[#6320ee] text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 hover:bg-[#6320ee]/90 transition-all shadow-lg shadow-[#6320ee]/20">
            <span class="material-symbols-outlined">person_add</span>
            Call Next Patient
        </button>
    </div>

    <!-- Current Patient Banner -->
    <div class="bg-white border border-[#6320ee]/20 rounded-2xl p-6 shadow-sm flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex items-center gap-5">
            <div class="size-16 rounded-full bg-[#6320ee]/10 flex items-center justify-center text-[#6320ee] shrink-0">
                <span class="material-symbols-outlined text-4xl">clinical_notes</span>
            </div>
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase trafocus:ring-[#6320ee] bg-green-100 text-green-700">In consultation</span>
                    <span class="text-xs text-slate-400 font-medium">Started 12 mins ago</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900">Johnathan Doe</h3>
                <p class="text-sm text-slate-500">Regular Check-up • ID: #229340</p>
            </div>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <button class="px-4 py-2 text-slate-600 font-semibold text-sm hover:bg-slate-100 rounded-lg">Pause Session</button>
            <button class="px-6 py-2.5 bg-[#6320ee] text-white font-bold rounded-lg text-sm shadow-md">Complete Session</button>
        </div>
    </div>

    <!-- Queue List Section -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-bold text-lg">Waiting List (4 Patients)</h2>
            <div class="flex gap-2">
                <span class="text-xs text-slate-400">Average wait: 15 mins</span>
            </div>
        </div>
        <div class="divide-y divide-slate-100">
            <!-- Queue Item 1 -->
            <div class="px-6 py-5 flex items-center justify-between hover:bg-slate-50 transition-colors cursor-pointer">
                <div class="flex items-center gap-4">
                    <div class="text-sm font-bold text-[#6320ee] bg-[#6320ee]/5 w-8 h-8 rounded-lg flex items-center justify-center">1</div>
                    <div>
                        <p class="font-bold text-slate-900">Sarah Jenkins</p>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-xs text-slate-500">Wait: 8 mins</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-xs font-semibold text-amber-600">Regular</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button class="p-2 text-slate-400 hover:text-[#6320ee] transition-colors">
                        <span class="material-symbols-outlined">visibility</span>
                    </button>
                    <button class="p-2 text-slate-400 hover:text-[#6320ee] transition-colors">
                        <span class="material-symbols-outlined">more_vert</span>
                    </button>
                </div>
            </div>
            <!-- Queue Item 2 -->
            <div class="px-6 py-5 flex items-center justify-between hover:bg-slate-50 transition-colors cursor-pointer">
                <div class="flex items-center gap-4">
                    <div class="text-sm font-bold text-[#6320ee] bg-[#6320ee]/5 w-8 h-8 rounded-lg flex items-center justify-center">2</div>
                    <div>
                        <p class="font-bold text-slate-900">Michael Thompson</p>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-xs text-slate-500">Wait: 14 mins</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-xs font-semibold text-blue-600">Follow-up</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button class="p-2 text-slate-400 hover:text-[#6320ee] transition-colors">
                        <span class="material-symbols-outlined">visibility</span>
                    </button>
                    <button class="p-2 text-slate-400 hover:text-[#6320ee] transition-colors">
                        <span class="material-symbols-outlined">more_vert</span>
                    </button>
                </div>
            </div>
            <!-- Queue Item 3 -->
            <div class="px-6 py-5 flex items-center justify-between hover:bg-slate-50 transition-colors cursor-pointer">
                <div class="flex items-center gap-4">
                    <div class="text-sm font-bold text-[#6320ee] bg-[#6320ee]/5 w-8 h-8 rounded-lg flex items-center justify-center">3</div>
                    <div>
                        <p class="font-bold text-slate-900">Emily Rodriguez</p>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-xs text-slate-500">Wait: 22 mins</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-xs font-semibold text-amber-600">Regular</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button class="p-2 text-slate-400 hover:text-[#6320ee] transition-colors">
                        <span class="material-symbols-outlined">visibility</span>
                    </button>
                    <button class="p-2 text-slate-400 hover:text-[#6320ee] transition-colors">
                        <span class="material-symbols-outlined">more_vert</span>
                    </button>
                </div>
            </div>
            <!-- Queue Item 4 -->
            <div class="px-6 py-5 flex items-center justify-between hover:bg-slate-50 transition-colors cursor-pointer">
                <div class="flex items-center gap-4">
                    <div class="text-sm font-bold text-[#6320ee] bg-[#6320ee]/5 w-8 h-8 rounded-lg flex items-center justify-center">4</div>
                    <div>
                        <p class="font-bold text-slate-900">Robert Chen</p>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-xs text-slate-500">Wait: 31 mins</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-xs font-semibold text-blue-600">Follow-up</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button class="p-2 text-slate-400 hover:text-[#6320ee] transition-colors">
                        <span class="material-symbols-outlined">visibility</span>
                    </button>
                    <button class="p-2 text-slate-400 hover:text-[#6320ee] transition-colors">
                        <span class="material-symbols-outlined">more_vert</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-sm text-slate-500 font-medium mb-1">Estimated Remaining Time</p>
            <h4 class="text-2xl font-bold">1h 15m</h4>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-sm text-slate-500 font-medium mb-1">Patients Seen Today</p>
            <h4 class="text-2xl font-bold">12 / 18</h4>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-sm text-slate-500 font-medium mb-1">Queue Health</p>
            <div class="flex items-center gap-2 mt-1">
                <span class="size-3 rounded-full bg-green-500"></span>
                <h4 class="text-2xl font-bold">On Schedule</h4>
            </div>
        </div>
    </div>
</div>
