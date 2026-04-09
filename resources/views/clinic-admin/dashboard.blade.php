<div class="flex-1 overflow-y-auto p-8">
    <div class="max-w-[1400px] mx-auto flex flex-col gap-8">
        <!-- Title & Header -->
        <div class="flex justify-between items-end">
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Clinic Dashboard</h1>
                <p class="text-slate-500 font-medium tracking-tight">Real-time overview of clinic performance, patient flow, and financial health.</p>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="bg-white px-4 py-2.5 rounded-xl border border-slate-200 flex items-center gap-2 text-sm font-black text-slate-600 shadow-sm uppercase tracking-widest">
                    <span class="material-symbols-outlined text-xl text-[#6320ee]">calendar_today</span>
                    {{ now()->format('M d, Y') }}
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="size-10 rounded-xl bg-[#6320ee]/10 flex items-center justify-center text-[#6320ee]">
                        <span class="material-symbols-outlined text-2xl">event_available</span>
                    </div>
                    <span class="text-emerald-500 text-[10px] font-black uppercase">+12%</span>
                </div>
                <p class="text-slate-400 text-[11px] font-black uppercase tracking-widest">Today's Apps</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <h3 class="text-2xl font-black text-slate-900">42</h3>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="size-10 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-500">
                        <span class="material-symbols-outlined text-2xl">patient_list</span>
                    </div>
                    <span class="text-rose-500 text-[10px] font-black uppercase">-2%</span>
                </div>
                <p class="text-slate-400 text-[11px] font-black uppercase tracking-widest">Total Patients</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <h3 class="text-2xl font-black text-slate-900">1,280</h3>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="size-10 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-500">
                        <span class="material-symbols-outlined text-2xl">medical_information</span>
                    </div>
                    <span class="text-slate-300 text-[10px] font-black uppercase">0%</span>
                </div>
                <p class="text-slate-400 text-[11px] font-black uppercase tracking-widest">Total Doctors</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <h3 class="text-2xl font-black text-slate-900">15</h3>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="size-10 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-500">
                        <span class="material-symbols-outlined text-2xl">hourglass_empty</span>
                    </div>
                    <span class="bg-amber-100 text-amber-600 text-[9px] px-2 py-0.5 rounded-full font-black uppercase">Active</span>
                </div>
                <p class="text-slate-400 text-[11px] font-black uppercase tracking-widest">Queue Status</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <h3 class="text-2xl font-black text-slate-900">8 Waiting</h3>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="size-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-500">
                        <span class="material-symbols-outlined text-2xl">payments</span>
                    </div>
                    <span class="text-emerald-500 text-[10px] font-black uppercase">+8%</span>
                </div>
                <p class="text-slate-400 text-[11px] font-black uppercase tracking-widest">Revenue Today</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <h3 class="text-2xl font-black text-slate-900">$1,450</h3>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="size-10 rounded-xl bg-rose-500/10 flex items-center justify-center text-rose-500">
                        <span class="material-symbols-outlined text-2xl">person_off</span>
                    </div>
                    <span class="text-rose-500 text-[10px] font-black uppercase">-1%</span>
                </div>
                <p class="text-slate-400 text-[11px] font-black uppercase tracking-widest">No-show Rate</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <h3 class="text-2xl font-black text-slate-900">4%</h3>
                </div>
            </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-bold text-slate-900">Appointment Trends</h3>
                <select class="bg-slate-50 border-none rounded-lg text-xs font-medium py-1.5 px-3 focus:ring-[#6320ee]/30">
                    <option>Last 7 Days</option>
                    <option>Last 30 Days</option>
                </select>
            </div>
            <div class="h-64 relative">
                <svg class="w-full h-full" viewBox="0 0 400 150">
                    <defs>
                        <linearGradient id="chartGradient" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0%" stop-color="#0fbda6" stop-opacity="0.2"></stop>
                            <stop offset="100%" stop-color="#0fbda6" stop-opacity="0"></stop>
                        </linearGradient>
                    </defs>
                    <path d="M0,120 Q50,110 80,40 T160,60 T240,20 T320,80 T400,30 V150 H0 Z" fill="url(#chartGradient)"></path>
                    <path d="M0,120 Q50,110 80,40 T160,60 T240,20 T320,80 T400,30" fill="none" stroke="#0fbda6" stroke-linecap="round" stroke-width="3"></path>
                </svg>
                <div class="flex justify-between mt-4 px-2">
                    <span class="text-[10px] text-slate-400 font-bold uppercase">Mon</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase">Tue</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase">Wed</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase">Thu</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase">Fri</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase">Sat</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase">Sun</span>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-bold text-slate-900">Revenue Growth</h3>
                <select class="bg-slate-50 border-none rounded-lg text-xs font-medium py-1.5 px-3 focus:ring-[#6320ee]/30">
                    <option>Last 4 Weeks</option>
                    <option>Last 6 Months</option>
                </select>
            </div>
            <div class="h-64 flex items-end gap-6 px-4">
                <div class="flex-1 flex flex-col items-center gap-2">
                    <div class="w-full bg-slate-100 rounded-t-lg relative" style="height: 70%">
                        <div class="absolute bottom-0 w-full bg-[#6320ee]/40 rounded-t-lg" style="height: 100%"></div>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase">Wk 1</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2">
                    <div class="w-full bg-slate-100 rounded-t-lg relative" style="height: 50%">
                        <div class="absolute bottom-0 w-full bg-[#6320ee]/60 rounded-t-lg" style="height: 100%"></div>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase">Wk 2</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2">
                    <div class="w-full bg-slate-100 rounded-t-lg relative" style="height: 90%">
                        <div class="absolute bottom-0 w-full bg-[#6320ee]/80 rounded-t-lg" style="height: 100%"></div>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase">Wk 3</span>
                </div>
                <div class="flex-1 flex flex-col items-center gap-2">
                    <div class="w-full bg-slate-100 rounded-t-lg relative" style="height: 40%">
                        <div class="absolute bottom-0 w-full bg-[#6320ee]/50 rounded-t-lg" style="height: 100%"></div>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase">Wk 4</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white p-10 rounded-3xl border border-slate-100 shadow-sm relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-80 h-80 bg-[#6320ee]/5 rounded-full -mr-32 -mt-32 blur-3xl group-hover:bg-[#6320ee]/10 transition-colors"></div>
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-8">
            <div>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight">Quick Actions</h3>
                <p class="text-slate-500 font-medium mt-1 max-w-md">Access common administrative tasks instantly to speed up your clinical workflow and improve patient care.</p>
            </div>
            <div class="flex gap-4">
                <button class="flex items-center gap-2 px-8 py-4 bg-[#6320ee] text-white rounded-2xl font-black shadow-lg shadow-[#6320ee]/20 hover:scale-[1.02] active:scale-[0.98] transition-all uppercase tracking-widest text-sm">
                    <span class="material-symbols-outlined text-2xl">person_add</span>
                    Add Patient
                </button>
                <button class="flex items-center gap-2 px-8 py-4 bg-white text-slate-900 border border-slate-200 rounded-2xl font-black hover:bg-slate-50 hover:shadow-md transition-all uppercase tracking-widest text-sm">
                    <span class="material-symbols-outlined text-2xl">calendar_month</span>
                    Book Appointment
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 pb-12">
        <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-black text-slate-900 uppercase tracking-widest text-xs">Next Appointments</h3>
                <a class="text-xs font-black text-[#6320ee] hover:underline uppercase tracking-widest" href="#">View All</a>
            </div>
            <div class="divide-y divide-slate-100">
                <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition-colors">
                    <div class="div flex items-center gap-4">
                        <img alt="Patient" class="w-12 h-12 rounded-lg object-cover" style="width: 48px; height: 48px;" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC97Z8flQyFXtdzNOQRAGeuNstKNEiGyFVwmoz1kL3Vor-LrhSNK3v9DNiTmbEevJX3a3sheMt23UEnQ8nVl-3edOeqPDTHBBFj7Z660wg_PXPuvCNl6sMyc8MCfIxtjynNGXkgoQ5uFEdgwm7x0DyINc5fAIUVfUoP7Q2nrsmsZANo6nK8I7RAuD9UL_QhalAfDmINDLW56jr_Jk0STJzmItuJ69Xwb7CCMpYn6EdMQXhiRSpWX6MyQGsbzkyQf371q163jbaFM-kM"/>
                        <div>
                            <p class="font-bold text-sm">Marcus Thompson</p>
                            <p class="text-xs text-slate-500 font-medium">Dental Checkup • Dr. Henderson</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold">10:30 AM</p>
                        <span class="text-[10px] bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded font-bold">Confirmed</span>
                    </div>
                </div>
                <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition-colors">
                    <div class="flex items-center gap-4">
                        <img alt="Patient" class="w-12 h-12 rounded-lg object-cover" style="width: 48px; height: 48px;" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB5eUqi_qT6uoJE_zRHWXddDHxBM7QNgqeJNxgVskagg__RDkjob2KWjP7j894tA2u9W_U5VisNUR601BxLn2IDfhmsS0ZtfQg7Rdiu3ENcl9e3jLzYiXi4uAXlfeX0fJ2b9MdSlhddp5o0g8zoGlnkA3kfMXMTxVLlUq1Tt4HCO7UsEq7Nje9ielllIDLi6aAH56p07sKrC_q3j4XYh2glIjClwys7q55USbiaRxFsZ8d6YR5N18wcwaeRUumspsVW4zsYeaLalPw_"/>
                        <div>
                            <p class="font-bold text-sm">Elena Rodriguez</p>
                            <p class="text-xs text-slate-500 font-medium">Routine Lab Test • Lab A</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold">11:15 AM</p>
                        <span class="text-[10px] bg-amber-100 text-amber-700 px-2 py-0.5 rounded font-bold">Waiting</span>
                    </div>
                </div>
                <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition-colors">
                    <div class="flex items-center gap-4">
                        <img alt="Patient" class="w-12 h-12 rounded-lg object-cover" style="width: 48px; height: 48px;" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDMhCa_zWyv4cTRmSBHnB24HX72afVU1CEKhHiQvt1cjgYsJLYr3BKml90bPqWZJ8XOsKu_2p-SoLEwnEcKD3LL4pZj98UZgQIEf6ILbOphZQNZmI0FMWSOY_hu1sMK3bUzCZ-U90FtADnzSkGwDxP9MqZItm9Ji6pfeyFvDFZ7iofqqo9jMsj4QCHFLktkbY7vnvvDdcZHCEbkX48cMo3TscFbQSjWn2dGUT8pPQVkYAbRw1k13W5SAnnn26clOno07ss-vxY7mVIe"/>
                        <div>
                            <p class="font-bold text-sm">James Wilson</p>
                            <p class="text-xs text-slate-500 font-medium">Consultation • Dr. Sarah Smith</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold">12:00 PM</p>
                        <span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-bold">Scheduled</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="font-bold">Staff On Duty</h3>
            </div>
            <div class="p-6 space-y-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                        <p class="text-sm font-medium">Dr. Robert Chen</p>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Surgeon</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                        <p class="text-sm font-medium">Nurse Amy Lake</p>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">General</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-rose-500"></div>
                        <p class="text-sm font-medium">Dr. Lisa Ray</p>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Off-Shift</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                        <p class="text-sm font-medium">John Doe</p>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Admin</span>
                </div>
                <button class="w-full py-2.5 bg-slate-100 text-slate-600 rounded-lg text-sm font-bold hover:bg-slate-200 transition-colors">
                    Full Staff List
                </button>
            </div>
        </div>
    </div>
    </div>
</div>
