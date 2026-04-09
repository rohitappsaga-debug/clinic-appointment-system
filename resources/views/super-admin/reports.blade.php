<div>
    {{-- Reports Header --}}
    <div class="flex flex-wrap justify-between items-end gap-4 mb-8">
        <div class="flex flex-col gap-2">
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Reports & Analytics</h1>
            <p class="text-slate-500 font-medium tracking-tight">Comprehensive overview of platform performance and growth metrics.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center bg-white border border-slate-200 rounded-2xl px-5 py-2.5 text-sm font-semibold shadow-sm text-slate-600">
                <span class="material-symbols-outlined text-slate-400 mr-2 text-xl">calendar_today</span>
                <span>{{ $dateRangeLabel }}</span>
                <span class="material-symbols-outlined text-slate-400 ml-2 text-xl">expand_more</span>
            </div>
            <div class="flex gap-3">
                <button class="px-5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-all flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-lg">download</span>
                    Export CSV
                </button>

                <button class="px-5 py-2.5 bg-[#6320ee] text-white rounded-xl text-sm font-bold shadow-lg shadow-[#6320ee]/20 hover:brightness-110 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg">add</span>
                    Manual Entry
                </button>
            </div>
        </div>
    </div>

    <!-- Top Row Widgets -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-6">
                <div class="p-3 rounded-2xl bg-emerald-50 text-emerald-600">
                    <span class="material-symbols-outlined text-2xl">payments</span>
                </div>
                <span class="text-xs font-bold {{ $stats['revenueGrowth'] >= 0 ? 'text-emerald-600 bg-emerald-50' : 'text-rose-600 bg-rose-50' }} px-3 py-1 rounded-full">{{ ($stats['revenueGrowth'] >= 0 ? '+' : '') . $stats['revenueGrowth'] }}%</span>
            </div>
            <p class="text-sm text-slate-400 font-bold uppercase tracking-wider">Total Revenue</p>
            <h3 class="text-3xl font-black mt-2 text-slate-800">${{ number_format($stats['totalRevenue'], 2) }}</h3>
        </div>
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-6">
                <div class="p-3 rounded-2xl bg-[#6320ee]/10 text-[#6320ee]">
                    <span class="material-symbols-outlined text-2xl">add_business</span>
                </div>
                <span class="text-xs font-black text-[#6320ee] bg-[#6320ee]/10 px-3 py-1 rounded-full">{{ ($stats['clinicGrowth'] >= 0 ? '+' : '') . $stats['clinicGrowth'] }}%</span>
            </div>
            <p class="text-sm text-slate-400 font-bold uppercase tracking-wider">New Clinics (MTD)</p>
            <h3 class="text-3xl font-black mt-2 text-slate-800">{{ $stats['newClinics'] }}</h3>
        </div>
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-6">
                <div class="p-3 rounded-2xl bg-blue-50 text-blue-600">
                    <span class="material-symbols-outlined text-2xl">group</span>
                </div>
                <span class="text-xs font-bold {{ $stats['userGrowth'] >= 0 ? 'text-blue-600 bg-blue-50' : 'text-rose-600 bg-rose-50' }} px-3 py-1 rounded-full">{{ ($stats['userGrowth'] >= 0 ? '+' : '') . $stats['userGrowth'] }}%</span>
            </div>
            <p class="text-sm text-slate-400 font-bold uppercase tracking-wider">Active Users</p>
            <h3 class="text-3xl font-black mt-2 text-slate-800">{{ number_format($stats['activeUsers']) }}</h3>
        </div>
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-6">
                <div class="p-3 rounded-2xl bg-purple-50 text-purple-600">
                    <span class="material-symbols-outlined text-2xl">event_available</span>
                </div>
                <span class="text-xs font-bold text-purple-600 bg-purple-50 px-3 py-1 rounded-full">{{ $stats['apptGrowth'] >= 0 ? '+' : '' }}{{ $stats['apptGrowth'] }}%</span>
            </div>
            <p class="text-sm text-slate-400 font-bold uppercase tracking-wider">Total Appointments</p>
            <h3 class="text-3xl font-black mt-2 text-slate-800">{{ number_format($stats['avgAppointments']) }}</h3>
        </div>
    </div>

    {{-- Main Charts Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        {{-- Revenue Growth Area Chart --}}
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h4 class="font-bold text-slate-800 dark:text-white">Revenue Growth</h4>
                    <p class="text-xs text-slate-400 font-medium mt-1">Yearly projection vs actual growth</p>
                </div>
                <select class="bg-slate-50 dark:bg-slate-800 border-none rounded-xl text-xs font-bold text-slate-500 px-4 py-2 focus:ring-0 cursor-pointer">
                    <option>Monthly</option>
                    <option>Weekly</option>
                </select>
            </div>
            <div class="h-64 w-full relative">
                <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="chartGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#10b77f" stop-opacity="0.2" />
                            <stop offset="100%" stop-color="#10b77f" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <path d="M0,80 Q25,75 40,50 T70,30 T100,15 L100,100 L0,100 Z" fill="url(#chartGradient)"></path>
                    <path d="M0,80 Q25,75 40,50 T70,30 T100,15" fill="none" stroke="#10b77f" stroke-width="2" stroke-linecap="round"></path>
                    {{-- Grid lines --}}
                    <line x1="0" y1="20" x2="100" y2="20" stroke="currentColor" stroke-dasharray="2,2" class="text-slate-100 dark:text-slate-800" stroke-width="0.5" />
                    <line x1="0" y1="40" x2="100" y2="40" stroke="currentColor" stroke-dasharray="2,2" class="text-slate-100 dark:text-slate-800" stroke-width="0.5" />
                    <line x1="0" y1="60" x2="100" y2="60" stroke="currentColor" stroke-dasharray="2,2" class="text-slate-100 dark:text-slate-800" stroke-width="0.5" />
                    <line x1="0" y1="80" x2="100" y2="80" stroke="currentColor" stroke-dasharray="2,2" class="text-slate-100 dark:text-slate-800" stroke-width="0.5" />
                </svg>
                <div class="absolute bottom-[-32px] w-full flex justify-between text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em]">
                    <span>Jan</span><span>Mar</span><span>May</span><span>Jul</span><span>Sep</span><span>Nov</span>
                </div>
            </div>
        </div>

        {{-- Clinic Signup Trends --}}
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h4 class="font-bold text-slate-800 dark:text-white">Clinic Signup Trends</h4>
                    <p class="text-xs text-slate-400 font-medium mt-1">Daily registration activity</p>
                </div>
                <div class="flex gap-4">
                    <span class="flex items-center gap-2 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                        <span class="w-2 h-2 rounded-full bg-[#6320ee]/30"></span> Basic
                    </span>
                    <span class="flex items-center gap-2 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                        <span class="w-2 h-2 rounded-full bg-[#6320ee]"></span> Pro
                    </span>
                </div>
            </div>
            <div class="h-64 flex items-end justify-between gap-4 px-2">
                @foreach($signupTrends as $trend)
                    <div class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end">
                        <div class="w-full bg-[#6320ee] rounded-t-lg transition-all hover:brightness-110" style="height: {{ $trend['count'] > 0 ? min(100, $trend['count'] * 10) : 2 }}%;"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 flex justify-between text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em]">
                @foreach($signupTrends as $trend)
                    <span class="flex-1 text-center">{{ $trend['day'] }}</span>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Heatmap Row --}}
    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm mb-8">
        <div class="flex items-center justify-between mb-8">
            <div class="flex flex-col gap-1">
                <h4 class="font-bold text-slate-800">Global Activity Metrics</h4>
                <p class="text-xs text-slate-400 font-medium">Platform engagement density across timezones</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                    Low 
                    <div class="flex gap-1.5">
                        <div class="w-4 h-4 rounded-md bg-[#6320ee]/5 border border-slate-50"></div>
                        <div class="w-4 h-4 rounded-md bg-[#6320ee]/20"></div>
                        <div class="w-4 h-4 rounded-md bg-[#6320ee]/50"></div>
                        <div class="w-4 h-4 rounded-md bg-[#6320ee]"></div>
                    </div> 
                    High
                </div>
            </div>
        </div>
        <div class="flex gap-2 overflow-x-auto pb-4 scrollbar-hide">
            <div class="flex flex-col gap-2 text-[10px] font-bold text-slate-300 pr-4 mt-2">
                <div class="h-4 flex items-center justify-end">Mon</div>
                <div class="h-4"></div>
                <div class="h-4 flex items-center justify-end">Wed</div>
                <div class="h-4"></div>
                <div class="h-4 flex items-center justify-end">Fri</div>
                <div class="h-4"></div>
                <div class="h-4 flex items-center justify-end">Sun</div>
            </div>
            <div class="flex-1 grid grid-cols-24 gap-2 min-w-[800px]">
                @for($col=0; $col<24; $col++)
                    <div class="flex flex-col gap-2">
                        @for($row=0; $row<7; $row++)
                            <div class="aspect-square w-full rounded-md bg-[#6320ee]/5 border border-slate-50 transition-all hover:scale-110 hover:shadow-lg cursor-pointer" 
                                 title="Activity: 0%"></div>
                        @endfor
                        @if($col % 4 == 0)
                            <div class="text-[9px] font-bold text-slate-300 mt-2 text-center uppercase tracking-tighter">
                                {{ str_pad($col, 2, '0', STR_PAD_LEFT) }}:00
                            </div>
                        @else
                            <div class="h-3 mt-2"></div>
                        @endif
                    </div>
                @endfor
            </div>
        </div>
    </div>

    {{-- Detailed Table Section --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50 dark:border-white/5 flex justify-between items-center">
            <div>
                <h4 class="font-bold text-slate-800 dark:text-white">Usage Analytics by Clinic</h4>
                <p class="text-xs text-slate-400 font-medium mt-1">Performance metrics per registered clinic</p>
            </div>
            <button class="text-[#6320ee] text-sm font-black hover:underline px-4 py-2 hover:bg-[#6320ee]/5 rounded-xl transition-all uppercase tracking-widest">View All Clinics</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[11px] font-black text-slate-300 uppercase tracking-[0.2em] border-b border-slate-50 dark:border-white/5">
                        <th class="px-8 py-5">Clinic Name</th>
                        <th class="px-8 py-5 text-center">Plan</th>
                        <th class="px-8 py-5 text-center">Appointments</th>
                        <th class="px-8 py-5 text-right">Revenue</th>
                        <th class="px-8 py-5 text-center">Growth %</th>
                        <th class="px-8 py-5 text-right">Trend</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-white/5">
                    @foreach($clinics as $clinic)
                        <tr class="group hover:bg-slate-50 dark:hover:bg-[#6320ee]/5 transition-all">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-2xl bg-slate-100 dark:bg-white/5 flex items-center justify-center font-black text-xs text-slate-500 group-hover:scale-110 transition-transform">
                                        {{ substr($clinic->name, 0, 2) }}
                                    </div>
                                    <span class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ $clinic->name }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span class="px-3 py-1 rounded-full bg-[#6320ee]/10 text-[#6320ee] text-[10px] font-black tracking-widest uppercase shadow-sm">
                                    {{ $clinic->activeSubscription->plan->name ?? 'NO PLAN' }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span class="text-sm font-bold text-slate-600">{{ number_format($clinic->appointments_count ?? 0) }}</span>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <span class="text-sm font-bold text-slate-800 dark:text-white">${{ number_format($clinic->total_revenue ?? 0, 2) }}</span>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span class="text-sm font-black {{ ($clinic->total_revenue ?? 0) > 0 ? 'text-emerald-500' : 'text-slate-400' }}">{{ ($clinic->total_revenue ?? 0) > 0 ? number_format(($clinic->total_revenue / max($clinic->appointments_count, 1)), 1).'%' : '0%' }}</span>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex justify-end">
                                    <div class="w-24 h-10 flex items-end gap-1 px-2">
                                        @for($i=0; $i<6; $i++)
                                            <div class="w-1.5 bg-[#6320ee]/10 dark:bg-[#6320ee]/5 rounded-full" 
                                                 style="height: 30%;"></div>
                                        @endfor
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if($clinics->isEmpty())
                        <tr>
                            <td colspan="6" class="px-8 py-10 text-center text-slate-400 italic font-medium">No clinic data available.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        @if($clinics->hasPages())
        <div class="px-8 py-6 bg-slate-50/50 dark:bg-[#6320ee]/5 border-t border-slate-50 dark:border-white/5">
            {{ $clinics->links() }}
        </div>
        @endif
    </div>
</div>
