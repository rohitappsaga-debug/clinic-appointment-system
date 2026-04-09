<div>
    <div class="mb-8">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">System Overview</h1>
        <p class="text-slate-500 font-medium mt-1">Welcome back, Dr. Hunt. Here's a summary of today's activities.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Today Appointments -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                    <span class="material-symbols-outlined text-2xl">event_available</span>
                </div>
                <span class="text-emerald-600 text-xs font-bold flex items-center gap-1 bg-emerald-50 px-2.5 py-1 rounded-full">
                    <span class="material-symbols-outlined text-sm font-bold">trending_up</span> +5%
                </span>
            </div>
            <p class="text-slate-500 text-sm font-semibold mb-1 uppercase tracking-wider">Today's Appointments</p>
            <p class="text-3xl font-extrabold text-slate-900">24</p>
        </div>

        <!-- Upcoming -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                    <span class="material-symbols-outlined text-2xl">upcoming</span>
                </div>
                <span class="text-rose-600 text-xs font-bold flex items-center gap-1 bg-rose-50 px-2.5 py-1 rounded-full">
                    <span class="material-symbols-outlined text-sm font-bold">trending_down</span> -2%
                </span>
            </div>
            <p class="text-slate-500 text-sm font-semibold mb-1 uppercase tracking-wider">Upcoming Sessions</p>
            <p class="text-3xl font-extrabold text-slate-900">8</p>
        </div>

        <!-- Completed Today -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                    <span class="material-symbols-outlined text-2xl">check_circle</span>
                </div>
                <span class="text-emerald-600 text-xs font-bold flex items-center gap-1 bg-emerald-50 px-2.5 py-1 rounded-full">
                    <span class="material-symbols-outlined text-sm font-bold">trending_up</span> +10%
                </span>
            </div>
            <p class="text-slate-500 text-sm font-semibold mb-1 uppercase tracking-wider">Completed Today</p>
            <p class="text-3xl font-extrabold text-slate-900">12</p>
        </div>

        <!-- Pending Prescriptions -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                    <span class="material-symbols-outlined text-2xl">pill</span>
                </div>
                <span class="text-slate-400 text-xs font-bold bg-slate-50 px-2.5 py-1 rounded-full">
                    0%
                </span>
            </div>
            <p class="text-slate-500 text-sm font-semibold mb-1 uppercase tracking-wider">Pending Orders</p>
            <p class="text-3xl font-extrabold text-slate-900">3</p>
        </div>
    </div>

    <!-- Tables Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <div class="xl:col-span-2 space-y-8">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-slate-900 text-lg">Today's Appointments</h3>
                        <p class="text-slate-400 text-xs font-medium mt-0.5">Showing scheduled patients for today</p>
                    </div>
                    <button class="text-[#6320ee] text-sm font-bold hover:bg-[#6320ee]/5 px-4 py-2 rounded-xl transition-colors">View Schedule</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th class="px-8 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-[0.1em]">Patient Detail</th>
                                <th class="px-8 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-[0.1em]">Time slot</th>
                                <th class="px-8 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-[0.1em]">Status</th>
                                <th class="px-8 py-4 text-[11px] font-bold text-slate-400 uppercase tracking-[0.1em]">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr class="hover:bg-slate-50/50 transition-colors text-slate-700 border-b border-slate-50 last:border-0">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-xs text-slate-400">
                                            JD
                                        </div>
                                        <span class="text-sm font-semibold text-slate-900">John Doe</span>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-sm text-slate-500 font-medium">09:00 AM</td>
                                <td class="px-8 py-5">
                                    <span class="px-4 py-1.5 bg-emerald-50 text-emerald-600 text-[11px] font-bold rounded-full">Confirmed</span>
                                </td>
                                <td class="px-8 py-5">
                                    <button class="text-[#5200cc] text-sm font-bold hover:underline">View</button>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/50 transition-colors text-slate-700">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-xs text-slate-600">
                                            JS
                                        </div>
                                        <span class="text-sm font-bold text-slate-900">Jane Smith</span>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-sm">10:30 AM</td>
                                <td class="px-8 py-5">
                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 text-[10px] font-bold rounded-full">In Progress</span>
                                </td>
                                <td class="px-8 py-5">
                                    <button class="text-[#6320ee] text-sm font-bold hover:underline">View</button>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/50 transition-colors text-slate-700">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-xs text-slate-600">
                                            RB
                                        </div>
                                        <span class="text-sm font-bold text-slate-900">Robert Brown</span>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-sm">11:15 AM</td>
                                <td class="px-8 py-5">
                                    <span class="px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-bold rounded-full">Pending</span>
                                </td>
                                <td class="px-8 py-5">
                                    <button class="text-[#6320ee] text-sm font-bold hover:underline">View</button>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/50 transition-colors text-slate-700">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-xs text-slate-600">
                                            ML
                                        </div>
                                        <span class="text-sm font-bold text-slate-900">Maria Lopez</span>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-sm">01:45 PM</td>
                                <td class="px-8 py-5">
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-full">Confirmed</span>
                                </td>
                                <td class="px-8 py-5">
                                    <button class="text-[#6320ee] text-sm font-bold hover:underline">View</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Side: Upcoming -->
        <div class="xl:col-span-1">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden h-full">
                <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-900 text-lg">Upcoming Appointments</h3>
                    <button class="p-2 hover:bg-slate-50 rounded-xl">
                        <span class="material-symbols-outlined text-slate-400">more_vert</span>
                    </button>
                </div>
                <div class="p-6 space-y-6">
                    <div class="flex gap-4 items-start pb-6 border-b border-slate-50">
                        <div class="bg-[#6320ee]/10 text-[#6320ee] p-3 rounded-lg flex flex-col items-center min-w-[50px]">
                            <span class="text-xs font-bold uppercase">Oct</span>
                            <span class="text-lg font-bold">12</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900">David Miller</p>
                            <p class="text-xs text-slate-500 font-medium">Cardiology Follow-up</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="material-symbols-outlined text-xs text-slate-400">schedule</span>
                                <span class="text-xs text-slate-400">09:30 AM</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start pb-6 border-b border-slate-50">
                        <div class="bg-[#6320ee]/10 text-[#6320ee] p-3 rounded-lg flex flex-col items-center min-w-[50px]">
                            <span class="text-xs font-bold uppercase">Oct</span>
                            <span class="text-lg font-bold">14</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Sarah Jenkins</p>
                            <p class="text-xs text-slate-500 font-medium">New Consultation</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="material-symbols-outlined text-xs text-slate-400">schedule</span>
                                <span class="text-xs text-slate-400">11:00 AM</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start pb-6 border-b border-slate-50">
                        <div class="bg-[#6320ee]/10 text-[#6320ee] p-3 rounded-lg flex flex-col items-center min-w-[50px]">
                            <span class="text-xs font-bold uppercase">Oct</span>
                            <span class="text-lg font-bold">14</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Kevin White</p>
                            <p class="text-xs text-slate-500 font-medium">Heart Scan Review</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="material-symbols-outlined text-xs text-slate-400">schedule</span>
                                <span class="text-xs text-slate-400">02:30 PM</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start">
                        <div class="bg-[#6320ee]/10 text-[#6320ee] p-3 rounded-lg flex flex-col items-center min-w-[50px]">
                            <span class="text-xs font-bold uppercase">Oct</span>
                            <span class="text-lg font-bold">15</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Linda Wu</p>
                            <p class="text-xs text-slate-500 font-medium">General Checkup</p>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="material-symbols-outlined text-xs text-slate-400">schedule</span>
                                <span class="text-xs text-slate-400">08:00 AM</span>
                            </div>
                        </div>
                    </div>
                    <button class="w-full py-2 bg-slate-50 text-slate-600 text-sm font-bold rounded-lg hover:bg-slate-100 transition-colors">
                        Show Monthly Calendar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
