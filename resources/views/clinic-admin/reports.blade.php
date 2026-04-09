<div class="p-8 space-y-8">
    <div class="max-w-[1600px] mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-8">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Reports & Analytics</h1>
                <p class="text-slate-500 font-medium tracking-tight">Comprehensive overview of clinic operational and financial performance.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <div class="bg-white px-4 py-2 rounded-xl border border-slate-200 flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-slate-400 text-lg">calendar_today</span>
                    <select class="bg-transparent border-none text-[10px] font-bold text-slate-600 focus:ring-0 cursor-pointer p-0 uppercase tracking-widest">
                        <option>Oct 1, 2023 - Oct 31, 2023</option>
                        <option>Last 30 Days</option>
                        <option>This Quarter</option>
                        <option>This Year</option>
                    </select>
                </div>
                <button class="bg-[#6320ee] hover:bg-[#521abf] text-white px-5 py-2.5 rounded-xl font-bold text-[10px] flex items-center gap-2 shadow-lg shadow-[#6320ee]/20 transition-all uppercase tracking-widest">
                    <span class="material-symbols-outlined text-sm">download</span>
                    Export CSV
                </button>
                <button class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-xl font-bold text-[10px] flex items-center gap-2 shadow-lg shadow-slate-900/20 transition-all uppercase tracking-widest">
                    <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                    Export PDF
                </button>
            </div>
        </div>

        <!-- Metric Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Revenue -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 relative overflow-hidden group">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.15em]">Total Revenue</p>
                    <div class="w-8 h-8 rounded-lg bg-[#6320ee]/10 text-[#6320ee] flex items-center justify-center">
                        <span class="material-symbols-outlined text-lg">monetization_on</span>
                    </div>
                </div>
                <div class="flex items-end gap-2">
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight">$128,430</h3>
                    <span class="text-[9px] font-bold text-emerald-500 flex items-center mb-1 bg-emerald-50 px-1.5 py-0.5 rounded-md">
                        <span class="material-symbols-outlined text-xs">arrow_upward</span>
                        12.4%
                    </span>
                </div>
                <div class="absolute -right-4 -bottom-4 w-16 h-16 bg-[#6320ee]/5 rounded-full blur-2xl"></div>
            </div>

            <!-- Appointments -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 relative overflow-hidden group">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.15em]">Appointments</p>
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center">
                        <span class="material-symbols-outlined text-lg">event_available</span>
                    </div>
                </div>
                <div class="flex items-end gap-2">
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight">1,842</h3>
                    <span class="text-[9px] font-bold text-emerald-500 flex items-center mb-1 bg-emerald-50 px-1.5 py-0.5 rounded-md">
                        <span class="material-symbols-outlined text-xs">arrow_upward</span>
                        8.1%
                    </span>
                </div>
            </div>

            <!-- New Patients -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 relative overflow-hidden group">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.15em]">New Patients</p>
                    <div class="w-8 h-8 rounded-lg bg-violet-50 text-violet-500 flex items-center justify-center">
                        <span class="material-symbols-outlined text-lg">person_add</span>
                    </div>
                </div>
                <div class="flex items-end gap-2">
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight">342</h3>
                    <span class="text-[9px] font-bold text-rose-500 flex items-center mb-1 bg-rose-50 px-1.5 py-0.5 rounded-md">
                        <span class="material-symbols-outlined text-xs">arrow_downward</span>
                        2.4%
                    </span>
                </div>
            </div>

            <!-- Wait Time -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 relative overflow-hidden group">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-[0.15em]">Avg. Wait Time</p>
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center">
                        <span class="material-symbols-outlined text-lg">timer</span>
                    </div>
                </div>
                <div class="flex items-end gap-2">
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight">14m</h3>
                    <span class="text-[9px] font-bold text-emerald-500 flex items-center mb-1 bg-emerald-50 px-1.5 py-0.5 rounded-md">
                        <span class="material-symbols-outlined text-xs">arrow_downward</span>
                        18%
                    </span>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Revenue Trends -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 p-8 flex flex-col">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="font-bold text-slate-900 tracking-tight">Revenue Trends</h3>
                    <select class="text-[9px] font-bold text-slate-400 border border-slate-100 rounded-lg bg-transparent px-2 py-1 uppercase focus:ring-0">
                        <option>Monthly</option>
                        <option>Weekly</option>
                    </select>
                </div>
                <div class="flex-1 flex items-end gap-2 h-48 relative">
                    <!-- Placeholder Chart Bars -->
                    <div class="flex-1 bg-slate-50 rounded-lg relative group transition-all hover:bg-[#6320ee]/10">
                        <div class="absolute bottom-0 left-0 right-0 bg-[#6320ee]/20 rounded-lg group-hover:bg-[#6320ee]/40 transition-all" style="height: 40%"></div>
                    </div>
                    <div class="flex-1 bg-slate-50 rounded-lg relative group transition-all hover:bg-[#6320ee]/10">
                        <div class="absolute bottom-0 left-0 right-0 bg-[#6320ee]/30 rounded-lg group-hover:bg-[#6320ee]/50 transition-all" style="height: 65%"></div>
                    </div>
                    <div class="flex-1 bg-slate-50 rounded-lg relative group transition-all hover:bg-[#6320ee]/10">
                        <div class="absolute bottom-0 left-0 right-0 bg-[#6320ee]/20 rounded-lg group-hover:bg-[#6320ee]/40 transition-all" style="height: 35%"></div>
                    </div>
                    <div class="flex-1 bg-slate-50 rounded-lg relative group transition-all hover:bg-[#6320ee]/10">
                        <div class="absolute bottom-0 left-0 right-0 bg-[#6320ee]/60 rounded-lg group-hover:bg-[#6320ee]/80 transition-all" style="height: 85%"></div>
                    </div>
                </div>
                <div class="flex justify-between mt-4 px-2">
                    <span class="text-[8px] font-bold text-slate-300 uppercase tracking-widest">Week 1</span>
                    <span class="text-[8px] font-bold text-slate-300 uppercase tracking-widest">Week 2</span>
                    <span class="text-[8px] font-bold text-slate-300 uppercase tracking-widest">Week 3</span>
                    <span class="text-[8px] font-bold text-slate-300 uppercase tracking-widest">Week 4</span>
                </div>
            </div>

            <!-- Appointment Growth -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 p-8 flex flex-col relative overflow-hidden">
                <div class="flex justify-between items-center mb-8 relative z-10">
                    <h3 class="font-bold text-slate-900 tracking-tight">Appointment Growth</h3>
                    <button class="material-symbols-outlined text-slate-300 text-lg">more_horiz</button>
                </div>
                <div class="flex-1 flex items-center justify-center relative -mx-8 -my-8 overflow-hidden">
                    <!-- Stylized SVG Chart Placeholder -->
                    <svg viewBox="0 0 400 200" class="w-full h-full transform scale-105 opacity-80">
                        <path d="M0,150 C50,140 100,100 150,110 C200,120 250,60 300,50 C350,40 400,80 400,80" 
                              fill="none" 
                              stroke="#0fbda6" 
                              stroke-width="5" 
                              stroke-linecap="round" 
                              stroke-linejoin="round"
                              class="shadow-lg shadow-[#6320ee]/20" />
                        <path d="M0,150 C50,140 100,100 150,110 C200,120 250,60 300,50 C350,40 400,80 400,80 V200 H0 Z" 
                              fill="url(#gradient)" 
                              class="opacity-10" />
                        <defs>
                            <linearGradient id="gradient" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" style="stop-color:#0fbda6;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#0fbda6;stop-opacity:0" />
                            </linearGradient>
                        </defs>
                    </svg>
                    <!-- Floating Data Node -->
                    <div class="absolute top-1/4 left-3/4 bg-slate-900 text-white text-[8px] font-black px-2 py-1 rounded-lg shadow-xl tracking-tighter">
                        +24.5% Peak
                    </div>
                </div>
                <div class="flex justify-between mt-4 px-2 relative z-10">
                    <span class="text-[8px] font-black text-slate-300 uppercase">Mon</span>
                    <span class="text-[8px] font-black text-slate-300 uppercase">Tue</span>
                    <span class="text-[8px] font-black text-slate-300 uppercase">Wed</span>
                    <span class="text-[8px] font-black text-slate-300 uppercase">Thu</span>
                    <span class="text-[8px] font-black text-slate-300 uppercase">Fri</span>
                    <span class="text-[8px] font-black text-slate-300 uppercase">Sat</span>
                    <span class="text-[8px] font-black text-slate-300 uppercase">Sun</span>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Doctor Performance -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-8">
                <div class="flex justify-between items-center mb-8">
                    <h4 class="font-black text-slate-900 tracking-tight">Doctor Performance</h4>
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">By contribution</span>
                </div>
                <div class="space-y-6">
                    @php
                        $doctors = [
                            ['name' => 'Dr. Sarah Mitchell', 'rev' => '43.2%', 'color' => 'bg-[#6320ee]'],
                            ['name' => 'Dr. Michael Ross', 'rev' => '31.5%', 'color' => 'bg-blue-400'],
                            ['name' => 'Dr. Emily Chen', 'rev' => '15.8%', 'color' => 'bg-amber-400'],
                            ['name' => 'Dr. Robert Fox', 'rev' => '9.5%', 'color' => 'bg-emerald-400'],
                        ];
                    @endphp
                    @foreach($doctors as $doc)
                    <div class="space-y-2">
                        <div class="flex justify-between items-center px-1">
                            <span class="text-[11px] font-black text-slate-600">{{ $doc['name'] }}</span>
                            <span class="text-[11px] font-black text-slate-900">{{ $doc['rev'] }}</span>
                        </div>
                        <div class="h-1.5 w-full bg-slate-50 rounded-full overflow-hidden border border-slate-100/50">
                            <div class="{{ $doc['color'] }} h-full rounded-full shadow-sm shadow-[#6320ee]/30" style="width: {{ $doc['rev'] }}"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Attendance Metrics (Donut/Stats) -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/40 p-8 flex flex-col">
                <div class="flex justify-between items-center mb-8">
                    <h4 class="font-black text-slate-900 tracking-tight">Attendance Metrics</h4>
                    <a class="text-xs font-black text-[#6320ee] hover:underline uppercase tracking-widest" href="#">View All</a>
                </div>
                <div class="flex-1 flex items-center gap-12">
                    <!-- Donut Visual -->
                    <div class="relative w-32 h-32">
                        <svg viewBox="0 0 36 36" class="w-full h-full transform -rotate-90">
                            <circle cx="18" cy="18" r="16" fill="transparent" stroke="#f1f5f9" stroke-width="3"></circle>
                            <circle cx="18" cy="18" r="16" fill="transparent" stroke="#0fbda6" stroke-width="3" stroke-dasharray="82 100"></circle>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-black text-slate-800 tracking-tight">82%</span>
                            <span class="text-[8px] font-bold text-slate-400 uppercase tracking-tighter">Attended</span>
                        </div>
                    </div>
                    <!-- Stats List -->
                    <div class="flex-1 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-2.5 h-2.5 rounded-full bg-[#6320ee] shadow-sm shadow-[#6320ee]/30"></div>
                            <span class="text-[11px] font-medium text-slate-500 uppercase tracking-tight">Completed (822)</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-2.5 h-2.5 rounded-full bg-amber-400 shadow-sm shadow-amber-400/30"></div>
                            <span class="text-[11px] font-medium text-slate-500 uppercase tracking-tight">Cancelled (104)</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-2.5 h-2.5 rounded-full bg-rose-400 shadow-sm shadow-rose-400/30"></div>
                            <span class="text-[11px] font-medium text-slate-500 uppercase tracking-tight">No Show (52)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Revenue Log Table -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
            <div class="p-8 border-b border-slate-50 flex items-center justify-between">
                <h3 class="font-bold text-slate-800 tracking-tight">Detailed Revenue Log</h3>
                <button class="text-[9px] font-black text-slate-400 hover:text-[#6320ee] transition-colors uppercase tracking-widest">View All Transactions</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.15em] border-b border-slate-50">
                            <th class="py-5 px-8 text-left">Date</th>
                            <th class="py-5 px-6 text-left">Patient</th>
                            <th class="py-5 px-6 text-left">Department</th>
                            <th class="py-5 px-6 text-left">Status</th>
                            <th class="py-5 px-8 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @php
                            $logs = [
                                ['date' => 'Oct 24, 2023', 'patient' => 'Alice Thompson', 'dept' => 'Cardiology', 'status' => 'Paid', 'color' => 'bg-emerald-50 text-emerald-600 border-emerald-100', 'amt' => '$450.00'],
                                ['date' => 'Oct 24, 2023', 'patient' => 'Robert Garza', 'dept' => 'General Practice', 'status' => 'Paid', 'color' => 'bg-emerald-50 text-emerald-600 border-emerald-100', 'amt' => '$120.00'],
                                ['date' => 'Oct 23, 2023', 'patient' => 'Lisa Abernathy', 'dept' => 'Neurology', 'status' => 'Refunded', 'color' => 'bg-rose-50 text-rose-600 border-rose-100', 'amt' => '$900.00'],
                                ['date' => 'Oct 23, 2023', 'patient' => 'Mark Wilson', 'dept' => 'Dermatology', 'status' => 'Paid', 'color' => 'bg-emerald-50 text-emerald-600 border-emerald-100', 'amt' => '$215.00'],
                            ];
                        @endphp
                        @foreach($logs as $log)
                        <tr class="hover:bg-slate-50/50 transition-all cursor-pointer">
                            <td class="py-5 px-8 text-[11px] font-medium text-slate-400">{{ $log['date'] }}</td>
                            <td class="py-5 px-6 font-bold text-slate-800 text-[11px] uppercase tracking-tight">{{ $log['patient'] }}</td>
                            <td class="py-5 px-6 italic text-slate-400 text-xs">{{ $log['dept'] }}</td>
                            <td class="py-5 px-6">
                                <span class="px-3 py-1 rounded-lg border {{ $log['color'] }} text-[9px] font-extrabold tracking-widest uppercase shadow-sm">
                                    {{ $log['status'] }}
                                </span>
                            </td>
                            <td class="py-5 px-8 text-right font-black text-slate-900 tracking-tight">{{ $log['amt'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
